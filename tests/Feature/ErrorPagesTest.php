<?php

use Illuminate\Support\Facades\Route;

beforeEach(function () {
    config(['app.debug' => false]);

    Route::middleware('web')->group(function () {
        Route::post('/_test/expired', fn () => abort(419));
        Route::get('/_test/abort/{code}', fn (int $code) => abort($code));
        Route::get('/_test/boom', fn () => throw new RuntimeException('boom'));
    });
});

it('показує українські сторінки помилок', function (int $code, string $title) {
    $this->get('/_test/abort/'.$code)
        ->assertStatus($code)
        ->assertSee($title)
        ->assertSee('HackArena');
})->with([
    [403, 'Доступ заборонено'],
    [404, 'Сторінку не знайдено'],
    [429, 'Забагато запитів'],
    [503, 'Технічні роботи'],
]);

it('показує сторінку 500 без технічних подробиць', function () {
    $this->get('/_test/boom')
        ->assertStatus(500)
        ->assertSee('Щось зламалося на сервері')
        ->assertDontSee('RuntimeException');
});

it('при застарілій сесії (419) повертає до форми зі збереженими даними', function () {
    $this->from('/register')
        ->post('/_test/expired', ['name' => 'Тарас', 'email' => 'taras@example.com', 'password' => 'secret123'])
        ->assertRedirect('/register')
        ->assertSessionHas('warning', fn ($m) => str_contains($m, 'сесія застаріла'))
        ->assertSessionHasInput('name', 'Тарас')
        ->assertSessionMissing('_old_input.password');
});

it('для API-запитів залишає 419 у форматі JSON', function () {
    $this->postJson('/_test/expired')->assertStatus(419)->assertJsonStructure(['message']);
});
