<?php

use App\Models\Item;
use Illuminate\Console\Scheduling\Schedule;

it('ховає кнопки демо-входу й банер поза демо-режимом', function () {
    config(['hackarena.demo' => false]);

    $this->get('/login')->assertOk()->assertDontSee('Демо-доступ');
    $this->get('/')->assertDontSee('Демо-версія курсової роботи');
});

it('показує кнопки демо-входу й банер у публічній демо-версії', function () {
    config(['hackarena.demo' => true]);

    $this->get('/login')->assertSee('Демо-доступ · дані скидаються автоматично');
    $this->get('/')->assertSee('Демо-версія курсової роботи');
});

it('не скидає базу без демо-режиму, якщо не підтвердити', function () {
    config(['hackarena.demo' => false]);
    makeEvent(['title' => 'Важлива подія']);

    $this->artisan('hackarena:reset-demo')
        ->expectsConfirmation('Демо-режим вимкнено. Усе одно перестворити базу з демоданими?', 'no')
        ->assertExitCode(1);

    expect(Item::where('title', 'Важлива подія')->exists())->toBeTrue();
});

it('планує відновлення демоданих щоночі о 04:00', function () {
    $event = collect(app(Schedule::class)->events())
        ->first(fn ($e) => str_contains($e->command ?? '', 'hackarena:reset-demo'));

    expect($event)->not->toBeNull()
        ->and($event->expression)->toBe('0 4 * * *');
});

it('додає теги Open Graph для прев\'ю посилань', function () {
    $item = makeEvent(['title' => 'Blue Team: виявлення атак']);

    $this->get('/')
        ->assertSee('<meta property="og:image" content="'.asset('og-image.png').'">', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);

    $this->get(route('items.show', $item))
        ->assertSee('<meta property="og:title" content="Blue Team: виявлення атак — HackArena', false);
});
