<?php

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->admin = admin();
    $this->category = Category::factory()->create();
});

function validItemData(array $overrides = []): array
{
    return array_merge([
        'title' => 'Новий воркшоп з безпеки API',
        'description' => 'Детальний опис нового воркшопу щонайменше на двадцять символів.',
        'category_id' => Category::first()->id,
        'type' => 'workshop',
        'level' => 'beginner',
        'format' => 'online',
        'location' => 'Онлайн · Zoom',
        'starts_at' => now()->addDays(10)->format('Y-m-d\TH:i'),
        'ends_at' => now()->addDays(10)->addHours(2)->format('Y-m-d\TH:i'),
        'capacity' => 25,
        'status' => Item::STATUS_PUBLISHED,
    ], $overrides);
}

it('створює подію, а автором записує поточного адміністратора', function () {
    $response = $this->actingAs($this->admin)->post(route('admin.items.store'), validItemData(['user_id' => 999]));

    $item = Item::firstWhere('title', 'Новий воркшоп з безпеки API');

    $response->assertRedirect(route('admin.items.show', $item))->assertSessionHas('success');
    expect($item->user_id)->toBe($this->admin->id)->and($item->capacity)->toBe(25);
});

it('перевіряє обов\'язкові поля й показує помилки українською', function () {
    $this->actingAs($this->admin)->from(route('admin.items.create'))
        ->post(route('admin.items.store'), ['title' => 'Аб'])
        ->assertRedirect(route('admin.items.create'))
        ->assertSessionHasErrors(['title', 'description', 'category_id', 'type', 'level', 'format', 'starts_at', 'capacity', 'status']);

    $this->actingAs($this->admin)->followingRedirects()->from(route('admin.items.create'))
        ->post(route('admin.items.store'), ['title' => 'Аб'])
        ->assertSee('Виправте помилки у формі')
        ->assertSee('Поле «опис» обов&#039;язкове.', false);
});

it('не приймає минулу дату, неправильне завершення і офлайн без місця', function () {
    $this->actingAs($this->admin)->post(route('admin.items.store'), validItemData([
        'starts_at' => now()->subDay()->format('Y-m-d\TH:i'),
        'ends_at' => now()->subDays(2)->format('Y-m-d\TH:i'),
        'format' => 'offline',
        'location' => '',
        'capacity' => 0,
    ]))->assertSessionHasErrors(['starts_at', 'ends_at', 'location', 'capacity']);
});

it('редагує подію і не дає зменшити місця нижче активних заявок', function () {
    $item = makeEvent(['capacity' => 10]);
    fillSeats($item, 4);

    $this->actingAs($this->admin)->put(route('admin.items.update', $item), validItemData(['capacity' => 3]))
        ->assertSessionHasErrors(['capacity' => 'Кількість місць не може бути меншою за кількість активних заявок (4).']);

    $this->actingAs($this->admin)->put(route('admin.items.update', $item), validItemData(['capacity' => 4, 'title' => 'Оновлена назва']))
        ->assertRedirect(route('admin.items.show', $item));

    expect($item->fresh())->capacity->toBe(4)->title->toBe('Оновлена назва');
});

it('дозволяє зберегти минулу дату без змін, але не змінити її на іншу минулу', function () {
    $item = Item::factory()->past()->create(['category_id' => $this->category->id]);
    $past = $item->starts_at->format('Y-m-d\TH:i');

    $this->actingAs($this->admin)->put(route('admin.items.update', $item), validItemData(['starts_at' => $past, 'ends_at' => null]))
        ->assertSessionHasNoErrors();

    $this->actingAs($this->admin)->put(route('admin.items.update', $item), validItemData([
        'starts_at' => now()->subDays(3)->format('Y-m-d\TH:i'), 'ends_at' => null,
    ]))->assertSessionHasErrors('starts_at');
});

it('видаляє подію без заявок', function () {
    $item = makeEvent();

    $this->actingAs($this->admin)->delete(route('admin.items.destroy', $item))
        ->assertRedirect(route('admin.items.index'))
        ->assertSessionHas('success');

    expect(Item::find($item->id))->toBeNull();
});

it('архівує, а не видаляє подію, на яку вже є заявки', function () {
    $item = makeEvent();
    Application::factory()->cancelled()->for($item)->create();

    $this->actingAs($this->admin)->delete(route('admin.items.destroy', $item))
        ->assertSessionHas('warning');

    expect($item->fresh()->status)->toBe(Item::STATUS_ARCHIVED);
});

it('завантажує обкладинку у storage з випадковою назвою', function () {
    $this->actingAs($this->admin)->post(route('admin.items.store'), validItemData([
        'image' => UploadedFile::fake()->image('cover.jpg', 1200, 600)->size(300),
    ]))->assertSessionHasNoErrors();

    $item = Item::first();

    expect($item->image_path)->toStartWith('items/')->not->toContain('cover');
    Storage::disk('public')->assertExists($item->image_path);
});

it('відхиляє файл із підробленим розширенням і завеликий файл', function () {
    // Справжній файл з PHP-кодом під назвою .jpg: тип визначається за вмістом
    $path = tempnam(sys_get_temp_dir(), 'shell');
    file_put_contents($path, '<?php system($_GET["c"]); ?>');
    $fakeJpg = new UploadedFile($path, 'shell.jpg', null, null, true);

    $this->actingAs($this->admin)->post(route('admin.items.store'), validItemData(['image' => $fakeJpg]))
        ->assertSessionHasErrors('image');

    $this->actingAs($this->admin)->post(route('admin.items.store'), validItemData([
        'image' => UploadedFile::fake()->image('big.png')->size(2049),
    ]))->assertSessionHasErrors(['image' => 'Зображення не може бути більшим за 2 МБ.']);

    expect(Item::count())->toBe(0);
    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});

it('замінює та видаляє обкладинку, прибираючи старі файли', function () {
    $this->actingAs($this->admin)->post(route('admin.items.store'), validItemData([
        'image' => UploadedFile::fake()->image('one.png'),
    ]));
    $item = Item::first();
    $old = $item->image_path;

    $this->actingAs($this->admin)->put(route('admin.items.update', $item), validItemData([
        'image' => UploadedFile::fake()->image('two.webp'),
    ]))->assertSessionHasNoErrors();

    $new = $item->fresh()->image_path;
    Storage::disk('public')->assertMissing($old);
    Storage::disk('public')->assertExists($new);

    $this->actingAs($this->admin)->put(route('admin.items.update', $item), validItemData(['remove_image' => 1]));

    expect($item->fresh()->image_path)->toBeNull();
    Storage::disk('public')->assertMissing($new);
});

it('видаляє файл події разом із подією', function () {
    $this->actingAs($this->admin)->post(route('admin.items.store'), validItemData(['image' => UploadedFile::fake()->image('c.png')]));
    $item = Item::first();

    $this->actingAs($this->admin)->delete(route('admin.items.destroy', $item));

    Storage::disk('public')->assertMissing($item->image_path);
});

it('не залишає файл на диску, якщо запис у базу не вдався', function () {
    Item::saving(fn () => throw new RuntimeException('DB down'));

    $this->withoutExceptionHandling();

    expect(fn () => $this->actingAs($this->admin)->post(route('admin.items.store'), validItemData([
        'image' => UploadedFile::fake()->image('c.png'),
    ])))->toThrow(RuntimeException::class);

    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});

it('фільтрує таблицю подій за статусом і назвою', function () {
    makeEvent(['title' => 'Опублікований CTF']);
    makeEvent(['title' => 'Чорновий воркшоп', 'status' => Item::STATUS_DRAFT]);

    $this->actingAs($this->admin)->get(route('admin.items.index', ['status' => 'draft']))
        ->assertSee('Чорновий воркшоп')->assertDontSee('Опублікований CTF');

    $this->actingAs($this->admin)->get(route('admin.items.index', ['q' => 'CTF']))
        ->assertSee('Опублікований CTF')->assertDontSee('Чорновий воркшоп');
});

it('вивантажує учасників події у CSV з BOM і захистом від формул', function () {
    $item = makeEvent();
    Application::factory()->for($item)->for(participant(['name' => '=HYPERLINK("x")']))->create();

    $response = $this->actingAs($this->admin)->get(route('admin.items.applications.export', $item));
    $csv = $response->streamedContent();

    $response->assertOk()->assertDownload();
    expect($csv)->toStartWith("\xEF\xBB\xBF")
        ->toContain('Учасник')
        ->toContain("'=HYPERLINK");
});
