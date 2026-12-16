<?php

use App\Models\Item;

dataset('admin pages', [
    '/admin',
    '/admin/items',
    '/admin/items/create',
    '/admin/statistics',
    '/admin/users',
    '/admin/tickets',
]);

it('перенаправляє гостя з адмінки на сторінку входу', function (string $url) {
    $this->get($url)->assertRedirect(route('login'));
})->with('admin pages');

it('повертає учаснику 403 на всіх сторінках адмінки', function (string $url) {
    $this->actingAs(participant())->get($url)
        ->assertForbidden()
        ->assertSee('Розділ доступний лише адміністраторам.');
})->with('admin pages');

it('відкриває адмінку адміністратору', function (string $url) {
    makeEvent();

    $this->actingAs(admin())->get($url)->assertOk();
})->with('admin pages');

it('блокує прямі запити учасника на зміну подій', function () {
    $item = makeEvent();
    $user = participant();

    $this->actingAs($user)->post(route('admin.items.store'), ['title' => 'Злам'])->assertForbidden();
    $this->actingAs($user)->put(route('admin.items.update', $item), ['title' => 'Злам'])->assertForbidden();
    $this->actingAs($user)->delete(route('admin.items.destroy', $item))->assertForbidden();

    expect(Item::count())->toBe(1)->and($item->fresh()->title)->not->toBe('Злам');
});

it('показує пункт «Адмін-панель» лише адміністратору', function () {
    $this->actingAs(participant())->get('/')->assertDontSee('Адмін-панель');
    $this->actingAs(admin())->get('/')->assertSee('Адмін-панель');
});
