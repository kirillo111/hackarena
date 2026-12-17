<?php

/*
|--------------------------------------------------------------------------
| Обов'язкові сценарії перевірки (методичка, розділ 7)
|--------------------------------------------------------------------------
|
| Сценарії 01–18 повторюють таблицю методички один до одного — у тому ж
| порядку й з тим самим очікуваним результатом. Кожен працює з реальною
| базою даних (у тестах — SQLite у пам'яті), а не зі статичними макетами.
|
| Запустити лише їх:   php artisan test --filter=Сценарій
|
| Після них — додаткові перевірки правил із розділів 5–8 методички.
|
*/

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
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

test('Сценарій 01 — відкрити головну сторінку: відображається головна з актуальними подіями', function () {
    makeEvent(['title' => 'Майбутній CTF']);
    makeEvent(['title' => 'Майбутній воркшоп']);
    makeEvent(['title' => 'Майбутній тренінг']);
    Item::factory()->draft()->create(['title' => 'Чернетка']);
    Item::factory()->past()->create(['title' => 'Минула подія']);

    $this->get('/')->assertOk()
        ->assertSee('HackArena')
        ->assertSee(['Майбутній CTF', 'Майбутній воркшоп', 'Майбутній тренінг'])
        ->assertDontSee('Чернетка')->assertDontSee('Минула подія')
        ->assertSee(route('items.index'), false)
        ->assertSee(['Увійти', 'Реєстрація']);
});

test('Сценарій 02 — перейти до каталогу: відображаються лише опубліковані події', function () {
    makeEvent(['title' => 'Опублікований CTF']);
    Item::factory()->draft()->create(['title' => 'Чернетка']);
    Item::factory()->archived()->create(['title' => 'Архівна']);

    $response = $this->get('/items')->assertOk()
        ->assertSee('Опублікований CTF')
        ->assertDontSee('Чернетка')->assertDontSee('Архівна');

    expect($response->viewData('items')->pluck('status')->unique()->all())->toBe([Item::STATUS_PUBLISHED]);
});

test('Сценарій 03 — застосувати пошук: виводяться події, назви яких відповідають запиту', function () {
    makeEvent(['title' => 'SQL Injection: від основ до обходу WAF']);
    makeEvent(['title' => 'OSINT-тренінг: пошук за фото']);

    $this->get(route('items.index', ['q' => 'injection']))->assertOk()
        ->assertSee('SQL Injection: від основ до обходу WAF')
        ->assertDontSee('OSINT-тренінг: пошук за фото');
});

test('Сценарій 04 — застосувати категорію: відображаються події обраної категорії', function () {
    $web = Category::factory()->create(['name' => 'Web Security', 'slug' => 'web-security']);
    $osint = Category::factory()->create(['name' => 'OSINT', 'slug' => 'osint']);
    makeEvent(['title' => 'Веб-воркшоп', 'category_id' => $web->id]);
    makeEvent(['title' => 'Розвідка з відкритих джерел', 'category_id' => $osint->id]);

    $response = $this->get(route('items.index', ['category' => 'web-security']))->assertOk()
        ->assertSee('Веб-воркшоп')
        ->assertDontSee('Розвідка з відкритих джерел');

    expect($response->viewData('items')->pluck('category_id')->unique()->all())->toBe([$web->id]);
});

test('Сценарій 05 — створити обліковий запис: новий користувач з\'являється в БД із роллю user', function () {
    $this->post('/register', [
        'name' => 'Марко Вовчок',
        'email' => 'marko@example.com',
        'password' => 'cyber2026',
        'password_confirmation' => 'cyber2026',
        'role' => 'admin', // спроба підмінити роль ігнорується
    ])->assertRedirect(route('dashboard'));

    $this->assertDatabaseHas('users', ['email' => 'marko@example.com', 'role' => User::ROLE_USER]);
    expect(Hash::check('cyber2026', User::firstWhere('email', 'marko@example.com')->password))->toBeTrue();
});

test('Сценарій 06 — виконати вхід: користувач отримує доступ до особистого кабінету', function () {
    $user = participant(['name' => 'Олена Коваль', 'email' => 'olena@example.com']);

    $this->get('/dashboard')->assertRedirect(route('login'));

    $this->post('/login', ['email' => 'olena@example.com', 'password' => 'password'])
        ->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);

    $this->get('/dashboard')->assertOk()->assertSee('Олена Коваль')->assertSee('olena@example.com');
});

test('Сценарій 07 — подати заявку: у БД створюється активна заявка', function () {
    $item = makeEvent(['capacity' => 20]);
    $user = participant();

    $this->actingAs($user)->post(route('applications.store', $item))->assertSessionHas('success');

    $this->assertDatabaseHas('applications', [
        'user_id' => $user->id,
        'item_id' => $item->id,
        'status' => Application::STATUS_ACTIVE,
    ]);
});

test('Сценарій 08 — повторно подати ту саму заявку: дублікат не створюється', function () {
    $item = makeEvent();
    $user = participant();

    $this->actingAs($user)->post(route('applications.store', $item));
    $this->actingAs($user)->post(route('applications.store', $item))
        ->assertSessionHas('error', 'Ви вже зареєстровані на цю подію.');

    expect(Application::where('user_id', $user->id)->where('item_id', $item->id)->count())->toBe(1);
});

test('Сценарій 09 — скасувати заявку: статус змінюється, місце звільняється', function () {
    $item = makeEvent(['capacity' => 5]);
    $user = participant();

    $this->actingAs($user)->post(route('applications.store', $item));
    expect($item->freeSeats())->toBe(4);

    $this->actingAs($user)->delete(route('applications.destroy', $item))->assertSessionHas('success');

    expect(Application::first()->status)->toBe(Application::STATUS_CANCELLED)
        ->and($item->freeSeats())->toBe(5);
});

test('Сценарій 10 — увійти як адміністратор: відкривається адміністративна панель', function () {
    admin()->forceFill(['email' => 'boss@example.com'])->save();

    $this->post('/login', ['email' => 'boss@example.com', 'password' => 'password'])
        ->assertRedirect(route('admin.dashboard'));

    $this->get('/admin')->assertOk()->assertSee('Огляд');
});

test('Сценарій 11 — створити подію: нова подія з\'являється в адміністративній таблиці', function () {
    $admin = admin();

    $this->actingAs($admin)->post(route('admin.items.store'), scenarioItemData())
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    $this->actingAs($admin)->get(route('admin.items.index'))->assertOk()->assertSee('Воркшоп: безпека REST API');
    expect(Item::first()->user_id)->toBe($admin->id);
});

test('Сценарій 12 — опублікувати подію: вона стає доступною в публічному каталозі', function () {
    $admin = admin();
    $item = Item::factory()->draft()->create(['title' => 'Воркшоп: безпека REST API']);

    expect($this->get('/items')->viewData('items')->pluck('id'))->not->toContain($item->id);
    $this->get(route('items.show', $item))->assertNotFound();

    $this->actingAs($admin)->put(route('admin.items.update', $item), scenarioItemData([
        'category_id' => $item->category_id,
        'status' => Item::STATUS_PUBLISHED,
    ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.items.show', $item));

    auth()->logout();
    expect($this->get('/items')->viewData('items')->pluck('id'))->toContain($item->id);
    $this->get(route('items.show', $item))->assertOk()->assertSee('Воркшоп: безпека REST API');
});

test('Сценарій 13 — ввести помилкові дані: система відображає помилки валідації', function () {
    $admin = admin();

    $this->actingAs($admin)->from(route('admin.items.create'))->post(route('admin.items.store'), scenarioItemData([
        'title' => 'Аб',
        'description' => 'Коротко',
        'capacity' => 0,
        'starts_at' => now()->subDay()->format('Y-m-d\TH:i'),
    ]))->assertRedirect(route('admin.items.create'))
        ->assertSessionHasErrors([
            'title' => 'Поле «назва» має містити щонайменше 5 символів.',
            'description', 'capacity',
            'starts_at' => 'Дата початку має бути в майбутньому.',
        ]);

    $this->actingAs($admin)->followingRedirects()->from(route('admin.items.create'))
        ->post(route('admin.items.store'), scenarioItemData(['title' => 'Аб']))
        ->assertSee('Виправте помилки у формі')
        ->assertSee('Поле «назва» має містити щонайменше 5 символів.');

    expect(Item::count())->toBe(0);
});

test('Сценарій 14 — завантажити зображення: воно зберігається й відображається', function () {
    Storage::fake('public');
    $admin = admin();

    $this->actingAs($admin)->post(route('admin.items.store'), scenarioItemData([
        'image' => UploadedFile::fake()->image('cover.webp', 1200, 600)->size(500),
    ]))->assertSessionHasNoErrors();

    $item = Item::first();
    Storage::disk('public')->assertExists($item->image_path);

    $this->get(route('items.show', $item))->assertSee('/storage/'.$item->image_path, false);
    $this->get('/items')->assertSee('/storage/'.$item->image_path, false);
});

test('Сценарій 15 — переглянути статистику: показники відповідають даним БД', function () {
    $admin = admin();
    [$first, $second] = Item::factory()->count(2)->create();
    Item::factory()->draft()->create();
    fillSeats($first, 6);
    fillSeats($second, 2);
    Application::factory()->cancelled()->for($second)->create();

    $response = $this->actingAs($admin)->get(route('admin.statistics'))->assertOk()->assertSee($first->title);
    $totals = $response->viewData('totals');

    expect($totals['items'])->toBe(Item::count())
        ->and($totals['published'])->toBe(Item::where('status', 'published')->count())
        ->and($totals['users'])->toBe(User::count())
        ->and($totals['active'])->toBe(Application::where('status', 'active')->count())
        ->and($totals['cancelled'])->toBe(1)
        ->and($response->viewData('top')->first()->id)->toBe($first->id);
});

test('Сценарій 16 — відкрити адмінсторінку як звичайний користувач: доступ заборонено', function () {
    $this->actingAs(participant())->get('/admin')->assertForbidden();
    $this->actingAs(participant())->get('/admin/items')->assertForbidden();
    $this->actingAs(participant())->post(route('admin.items.store'), scenarioItemData())->assertForbidden();

    auth()->logout();
    $this->get('/admin/items')->assertRedirect(route('login'));

    expect(Item::count())->toBe(0);
});

test('Сценарій 17 — заповнити всі місця: подання нових заявок блокується', function () {
    $item = makeEvent(['capacity' => 12]);
    fillSeats($item, 12);

    $this->actingAs(participant())->get(route('items.show', $item))->assertSee('Місць немає');
    $this->actingAs(participant())->post(route('applications.store', $item))
        ->assertSessionHas('error', 'На жаль, вільних місць не залишилося.');

    expect($item->activeApplications()->count())->toBe(12);
});

test('Сценарій 18 — відкрити неіснуючу подію: система повертає HTTP 404', function () {
    $this->get('/items/999999')->assertNotFound()->assertSee('Сторінку не знайдено');
});

/*
|--------------------------------------------------------------------------
| Додаткові перевірки правил методички
|--------------------------------------------------------------------------
*/

test('Додатково — контрольний приклад: 20 місць, 15 заявок → 5 вільних, після заявки 4', function () {
    $item = makeEvent(['capacity' => 20]);
    fillSeats($item, 15);

    $this->get(route('items.show', $item))->assertSeeText('5 з 20');

    $this->actingAs(participant())->post(route('applications.store', $item))
        ->assertSessionHas('success', fn ($message) => str_contains($message, 'Вільних місць залишилося: 4'));

    expect($item->freeSeats())->toBe(4);
});

test('Додатково — повторне подання після скасування активує ту саму заявку', function () {
    $item = makeEvent();
    $user = participant();

    $this->actingAs($user)->post(route('applications.store', $item));
    $code = Application::first()->ticket_code;
    $this->actingAs($user)->delete(route('applications.destroy', $item));
    $this->actingAs($user)->post(route('applications.store', $item));

    expect(Application::count())->toBe(1)
        ->and(Application::first())->status->toBe(Application::STATUS_ACTIVE)->ticket_code->toBe($code);
});

test('Додатково — гість не може подати заявку й потрапляє на сторінку входу', function () {
    $item = makeEvent();

    $this->get(route('items.show', $item))->assertSee('Потрібен вхід');
    $this->post(route('applications.store', $item))->assertRedirect(route('login'));

    expect(Application::count())->toBe(0);
});

test('Додатково — на минулу, архівну чи неопубліковану подію заявку не прийнято', function () {
    $user = participant();

    foreach ([Item::factory()->past()->create(), Item::factory()->archived()->create(), Item::factory()->draft()->create()] as $item) {
        $this->actingAs($user)->post(route('applications.store', $item))->assertSessionHas('error');
    }

    expect(Application::count())->toBe(0);
});

test('Додатково — кабінет показує лише власні заявки, чужий квиток закритий', function () {
    $user = participant();
    $mine = Application::factory()->for($user)->for(makeEvent(['title' => 'Моя подія']))->create();
    $foreign = Application::factory()->for(makeEvent(['title' => 'Чужа подія']))->create();

    $this->actingAs($user)->get('/dashboard')->assertSee('Моя подія')->assertDontSee('Чужа подія');
    $this->actingAs($user)->get(route('applications.ticket', $mine))->assertOk()->assertSee($mine->ticket_code);
    $this->actingAs($user)->get(route('applications.ticket', $foreign))->assertForbidden();
});

test('Додатково — зображення лише JPEG/PNG/WebP до 2 МБ, інші файли відхиляються', function () {
    Storage::fake('public');
    $admin = admin();

    $this->actingAs($admin)->post(route('admin.items.store'), scenarioItemData([
        'image' => UploadedFile::fake()->create('programme.pdf', 100, 'application/pdf'),
    ]))->assertSessionHasErrors('image');

    $this->actingAs($admin)->post(route('admin.items.store'), scenarioItemData([
        'image' => UploadedFile::fake()->image('huge.png')->size(2049),
    ]))->assertSessionHasErrors(['image' => 'Зображення не може бути більшим за 2 МБ.']);

    expect(Item::count())->toBe(0);
});

test('Додатково — місткість від 1 до 10 000 і не менша за кількість активних заявок', function () {
    $admin = admin();

    $this->actingAs($admin)->post(route('admin.items.store'), scenarioItemData(['capacity' => 10001]))
        ->assertSessionHasErrors('capacity');
    $this->actingAs($admin)->post(route('admin.items.store'), scenarioItemData(['capacity' => 10000]))
        ->assertSessionHasNoErrors();

    $item = makeEvent(['capacity' => 20]);
    fillSeats($item, 15);

    $this->actingAs($admin)->put(route('admin.items.update', $item), scenarioItemData(['capacity' => 10]))
        ->assertSessionHasErrors(['capacity' => 'Кількість місць не може бути меншою за кількість активних заявок (15).']);

    expect($item->fresh()->capacity)->toBe(20);
});

test('Додатково — подія без заявок видаляється, а з заявками переходить в архів', function () {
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

test('Додатково — пошук, категорія, діапазон дат і пагінація по 9 працюють разом', function () {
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

test('Додатково — список учасників події в адмін-панелі збігається з базою даних', function () {
    $admin = admin();
    $item = makeEvent();
    fillSeats($item, 4);
    Application::factory()->cancelled()->for($item)->create();

    $show = $this->actingAs($admin)->get(route('admin.items.show', $item))->assertOk();
    $item->applications()->with('user')->get()->each(fn (Application $a) => $show->assertSee($a->user->name)->assertSee($a->ticket_code));
});
