<?php

/*
|--------------------------------------------------------------------------
| Сценарії для демонстрації на захисті
|--------------------------------------------------------------------------
|
| Кожен сценарій — окремий тест, який повторює дії користувача в браузері.
| Запустити лише їх:   php artisan test --filter=Сценарій
|
*/

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use App\Services\StatisticsService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

function scenarioItemData(array $overrides = []): array
{
    return array_merge([
        'title' => 'Воркшоп: безпека REST API',
        'description' => 'Розбираємо типові вразливості API на практичних прикладах.',
        'category_id' => Category::factory()->create()->id,
        'type' => 'workshop',
        'level' => 'intermediate',
        'format' => 'offline',
        'location' => 'Київ, KPI Cyber Lab',
        'starts_at' => now()->addWeeks(2)->setTime(18, 0)->format('Y-m-d\TH:i'),
        'ends_at' => now()->addWeeks(2)->setTime(21, 0)->format('Y-m-d\TH:i'),
        'capacity' => 30,
        'status' => Item::STATUS_PUBLISHED,
    ], $overrides);
}

test('Сценарій 01 — гість бачить у каталозі лише опубліковані майбутні події', function () {
    makeEvent(['title' => 'Опублікований CTF']);
    Item::factory()->draft()->create(['title' => 'Чернетка']);
    Item::factory()->archived()->create(['title' => 'Архівна']);
    Item::factory()->past()->create(['title' => 'Минула']);

    foreach (['/', '/items'] as $url) {
        $this->get($url)->assertOk()
            ->assertSee('Опублікований CTF')
            ->assertDontSee('Чернетка')->assertDontSee('Архівна')->assertDontSee('Минула');
    }
});

test('Сценарій 02 — гість відкриває сторінку події, а неіснуюча подія дає 404', function () {
    $item = makeEvent(['title' => 'OSINT-тренінг', 'capacity' => 40]);
    fillSeats($item, 16);

    $this->get(route('items.show', $item))->assertOk()
        ->assertSee('OSINT-тренінг')
        ->assertSeeText('24 з 40')
        ->assertSee('До старту');

    $this->get('/items/999999')->assertNotFound()->assertSee('Сторінку не знайдено');
});

test('Сценарій 03 — реєстрація створює учасника з хешованим паролем', function () {
    $this->post('/register', [
        'name' => 'Марко Вовчок',
        'email' => 'marko@example.com',
        'password' => 'cyber2026',
        'password_confirmation' => 'cyber2026',
        'role' => 'admin',
    ])->assertRedirect(route('dashboard'));

    $user = User::firstWhere('email', 'marko@example.com');

    expect($user->role)->toBe(User::ROLE_USER)
        ->and(Hash::check('cyber2026', $user->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);
});

test('Сценарій 04 — вхід із неправильним і правильним паролем, вихід', function () {
    $user = participant(['email' => 'olena@example.com']);

    $this->post('/login', ['email' => 'olena@example.com', 'password' => 'wrong-pass'])->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post('/login', ['email' => 'olena@example.com', 'password' => 'password'])->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);

    $this->post('/logout')->assertRedirect('/');
    $this->assertGuest();
});

test('Сценарій 05 — гість не може подати заявку й потрапляє на сторінку входу', function () {
    $item = makeEvent();

    $this->get(route('items.show', $item))->assertSee('Потрібен вхід');
    $this->post(route('applications.store', $item))->assertRedirect(route('login'));

    expect(Application::count())->toBe(0);
});

test('Сценарій 06 — контрольний приклад: 20 місць, 15 заявок → 5 вільних, після заявки 4', function () {
    $item = makeEvent(['capacity' => 20]);
    fillSeats($item, 15);

    $this->get(route('items.show', $item))->assertSeeText('5 з 20');

    $this->actingAs(participant())->post(route('applications.store', $item))
        ->assertSessionHas('success', fn ($message) => str_contains($message, 'Вільних місць залишилося: 4'));

    expect($item->freeSeats())->toBe(4);
});

test('Сценарій 07 — повторна заявка на ту саму подію відхиляється', function () {
    $item = makeEvent();
    $user = participant();

    $this->actingAs($user)->post(route('applications.store', $item));
    $this->actingAs($user)->post(route('applications.store', $item))
        ->assertSessionHas('error', 'Ви вже зареєстровані на цю подію.');

    expect(Application::where('user_id', $user->id)->count())->toBe(1);
});

test('Сценарій 08 — на заповнену подію заявку подати неможливо', function () {
    $item = makeEvent(['capacity' => 12]);
    fillSeats($item, 12);

    $this->actingAs(participant())->get(route('items.show', $item))->assertSee('Місць немає');
    $this->actingAs(participant())->post(route('applications.store', $item))
        ->assertSessionHas('error', 'На жаль, вільних місць не залишилося.');

    expect($item->activeApplications()->count())->toBe(12);
});

test('Сценарій 09 — на минулу, архівну чи неопубліковану подію заявку не прийнято', function () {
    $user = participant();

    foreach ([Item::factory()->past()->create(), Item::factory()->archived()->create(), Item::factory()->draft()->create()] as $item) {
        $this->actingAs($user)->post(route('applications.store', $item))->assertSessionHas('error');
    }

    expect(Application::count())->toBe(0);
});

test('Сценарій 10 — скасування звільняє місце, повторна заявка відновлює той самий квиток', function () {
    $item = makeEvent(['capacity' => 5]);
    $user = participant();

    $this->actingAs($user)->post(route('applications.store', $item));
    $code = Application::first()->ticket_code;
    expect($item->freeSeats())->toBe(4);

    $this->actingAs($user)->delete(route('applications.destroy', $item))->assertSessionHas('success');
    expect($item->freeSeats())->toBe(5)
        ->and(Application::first()->status)->toBe(Application::STATUS_CANCELLED);

    $this->actingAs($user)->post(route('applications.store', $item));
    expect(Application::count())->toBe(1)
        ->and(Application::first())->status->toBe(Application::STATUS_ACTIVE)->ticket_code->toBe($code);
});

test('Сценарій 11 — кабінет показує лише власні заявки, чужий квиток закритий', function () {
    $user = participant();
    $mine = Application::factory()->for($user)->for(makeEvent(['title' => 'Моя подія']))->create();
    $foreign = Application::factory()->for(makeEvent(['title' => 'Чужа подія']))->create();

    $this->actingAs($user)->get('/dashboard')->assertSee('Моя подія')->assertDontSee('Чужа подія');
    $this->actingAs($user)->get(route('applications.ticket', $mine))->assertOk()->assertSee($mine->ticket_code);
    $this->actingAs($user)->get(route('applications.ticket', $foreign))->assertForbidden();
});

test('Сценарій 12 — учасник отримує 403 в адмін-панелі, гість — сторінку входу', function () {
    $this->get('/admin/items')->assertRedirect(route('login'));
    $this->actingAs(participant())->get('/admin/items')->assertForbidden();
    $this->actingAs(participant())->post(route('admin.items.store'), scenarioItemData())->assertForbidden();

    expect(Item::count())->toBe(0);
});

test('Сценарій 13 — адміністратор створює подію, і вона з\'являється в каталозі', function () {
    $admin = admin();

    $this->actingAs($admin)->post(route('admin.items.store'), scenarioItemData(['title' => 'Аб', 'capacity' => 0]))
        ->assertSessionHasErrors(['title' => 'Поле «назва» має містити щонайменше 3 символів.', 'capacity']);

    $this->actingAs($admin)->post(route('admin.items.store'), scenarioItemData())->assertSessionHasNoErrors();

    $this->get('/items')->assertSee('Воркшоп: безпека REST API');
    expect(Item::first()->user_id)->toBe($admin->id);
});

test('Сценарій 14 — обкладинка JPEG/PNG/WebP до 2 МБ зберігається, інші файли відхиляються', function () {
    Storage::fake('public');
    $admin = admin();

    $this->actingAs($admin)->post(route('admin.items.store'), scenarioItemData([
        'image' => UploadedFile::fake()->create('programme.pdf', 100, 'application/pdf'),
    ]))->assertSessionHasErrors('image');

    $this->actingAs($admin)->post(route('admin.items.store'), scenarioItemData([
        'image' => UploadedFile::fake()->image('cover.webp', 1200, 600)->size(500),
    ]))->assertSessionHasNoErrors();

    Storage::disk('public')->assertExists(Item::first()->image_path);
    $this->get(route('items.show', Item::first()))->assertSee('/storage/'.Item::first()->image_path, false);
});

test('Сценарій 15 — місткість не можна зменшити нижче кількості активних заявок', function () {
    $item = makeEvent(['capacity' => 20]);
    fillSeats($item, 15);

    $this->actingAs(admin())->put(route('admin.items.update', $item), scenarioItemData(['capacity' => 10]))
        ->assertSessionHasErrors(['capacity' => 'Кількість місць не може бути меншою за кількість активних заявок (15).']);

    expect($item->fresh()->capacity)->toBe(20);
});

test('Сценарій 16 — подія без заявок видаляється, а з заявками переходить в архів', function () {
    $admin = admin();
    $empty = makeEvent();
    $popular = makeEvent();
    fillSeats($popular, 3);

    $this->actingAs($admin)->delete(route('admin.items.destroy', $empty))->assertSessionHas('success');
    $this->actingAs($admin)->delete(route('admin.items.destroy', $popular))->assertSessionHas('warning');

    expect(Item::find($empty->id))->toBeNull()
        ->and($popular->fresh()->status)->toBe(Item::STATUS_ARCHIVED)
        ->and($popular->applications()->count())->toBe(3);
});

test('Сценарій 17 — пошук, категорія, діапазон дат і пагінація по 9 працюють разом', function () {
    $web = Category::factory()->create(['slug' => 'web-security']);
    $osint = Category::factory()->create(['slug' => 'osint']);
    $from = now()->addDays(5)->startOfDay();

    Item::factory()->count(12)->sequence(fn ($s) => [
        'title' => 'Web CTF #'.$s->index,
        'category_id' => $web->id,
        'starts_at' => $from->copy()->addDays($s->index)->setTime(18, 0),
    ])->create();
    makeEvent(['title' => 'OSINT CTF', 'category_id' => $osint->id, 'starts_at' => $from->copy()->addDay()]);
    makeEvent(['title' => 'Web CTF пізній', 'category_id' => $web->id, 'starts_at' => now()->addMonths(5)]);

    $query = ['q' => 'ctf', 'category' => 'web-security', 'date_from' => $from->format('Y-m-d'), 'date_to' => $from->copy()->addDays(30)->format('Y-m-d')];

    $page1 = $this->get(route('items.index', $query))->assertOk();
    expect($page1->viewData('items')->total())->toBe(12)
        ->and($page1->viewData('items')->count())->toBe(9);
    $page1->assertDontSee('OSINT CTF')->assertDontSee('Web CTF пізній');

    $page2 = $this->get(route('items.index', $query + ['page' => 2]));
    expect($page2->viewData('items')->count())->toBe(3);
});

test('Сценарій 18 — статистика й список учасників події збігаються з базою даних', function () {
    $admin = admin();
    [$first, $second] = Item::factory()->count(2)->create();
    fillSeats($first, 6);
    fillSeats($second, 2);
    Application::factory()->cancelled()->for($second)->create();

    $totals = app(StatisticsService::class)->totals();

    expect($totals['active'])->toBe(Application::where('status', 'active')->count())
        ->and($totals['cancelled'])->toBe(1)
        ->and(app(StatisticsService::class)->topItems(5)->first()->id)->toBe($first->id);

    $this->actingAs($admin)->get(route('admin.statistics'))->assertOk()->assertSee($first->title);

    $show = $this->actingAs($admin)->get(route('admin.items.show', $first))->assertOk();
    $first->applications->each(fn (Application $a) => $show->assertSee($a->ticket_code));
});
