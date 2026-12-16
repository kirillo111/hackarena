<?php

use App\Models\Application;
use App\Models\Item;

it('вимагає входу для кабінету', function () {
    $this->get('/dashboard')->assertRedirect(route('login'));
});

it('показує в кабінеті лише власні заявки та лічильники', function () {
    $user = participant(['name' => 'Олена Коваль']);
    Application::factory()->for($user)->for(makeEvent(['title' => 'Моя майбутня']))->create();
    Application::factory()->for($user)->for(Item::factory()->past()->archived()->create(['title' => 'Моя минула']))->create();
    Application::factory()->cancelled()->for($user)->for(makeEvent(['title' => 'Моя скасована']))->create();
    Application::factory()->for(makeEvent(['title' => 'Чужа подія']))->create();

    $response = $this->actingAs($user)->get('/dashboard')->assertOk()
        ->assertSee('Моя майбутня')->assertSee('Моя минула')->assertSee('Моя скасована')
        ->assertDontSee('Чужа подія')
        ->assertSee('Найближча подія');

    expect($response->viewData('counters'))->toBe(['upcoming' => 1, 'attended' => 1, 'cancelled' => 1]);
});

it('показує порожній стан, якщо заявок немає', function () {
    $this->actingAs(participant())->get('/dashboard')
        ->assertSee('У вас ще немає заявок')
        ->assertSee('Перейти до каталогу');
});

it('показує власнику квиток із QR-кодом', function () {
    $application = Application::factory()->create();

    $this->actingAs($application->user)->get(route('applications.ticket', $application))
        ->assertOk()
        ->assertSee($application->ticket_code)
        ->assertSee('<svg', false)
        ->assertSee('Зберегти / надрукувати');
});

it('забороняє відкривати чужий квиток і повертає 404 для неіснуючого', function () {
    $application = Application::factory()->create();

    $this->actingAs(participant())->get(route('applications.ticket', $application))->assertForbidden();
    $this->actingAs(participant())->get('/applications/9999/ticket')->assertNotFound();
});

it('позначає скасований квиток як недійсний без QR-коду', function () {
    $application = Application::factory()->cancelled()->create();

    $this->actingAs($application->user)->get(route('applications.ticket', $application))
        ->assertSee('НЕДІЙСНИЙ')
        ->assertDontSee('<svg xmlns="http://www.w3.org/2000/svg" version="1.1"', false);
});

it('перевіряє квиток в адмінці: дійсний, недійсний, не знайдено', function () {
    $admin = admin();
    $valid = Application::factory()->create(['ticket_code' => 'HA-ABCD-EF23']);
    $cancelled = Application::factory()->cancelled()->create(['ticket_code' => 'HA-NB6S-G85B']);

    $this->actingAs($admin)->get(route('admin.tickets.show', $valid->ticket_code))->assertSee('Квиток дійсний');
    $this->actingAs($admin)->get(route('admin.tickets.show', $cancelled->ticket_code))->assertSee('Квиток недійсний');
    $this->actingAs($admin)->get(route('admin.tickets.show', 'HA-ZZZZ-ZZZZ'))->assertSee('Квиток не знайдено');
});

it('нормалізує код квитка, введений вручну', function () {
    $this->actingAs(admin())->get(route('admin.tickets.index', ['code' => 'hanb6sg85b']))
        ->assertRedirect(route('admin.tickets.show', 'HA-NB6S-G85B'));

    expect(Application::normalizeTicketCode('ha nb6s g85b'))->toBe('HA-NB6S-G85B');
});
