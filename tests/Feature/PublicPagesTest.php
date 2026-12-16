<?php

use App\Models\Category;
use App\Models\Item;

it('показує головну з найближчими подіями та напрямами', function () {
    $item = makeEvent(['title' => 'Тестовий воркшоп з XSS']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Тренуйся')
        ->assertSee('Тестовий воркшоп з XSS')
        ->assertSee($item->category->name);
});

it('працює з порожньою базою', function () {
    $this->get('/')->assertOk()->assertSee('Подій поки не заплановано');
    $this->get('/items')->assertOk()->assertSee('Нічого не знайдено');
});

it('показує в каталозі лише опубліковані майбутні події', function () {
    makeEvent(['title' => 'Опублікована подія']);
    makeEvent(['title' => 'Чернетка події', 'status' => Item::STATUS_DRAFT]);
    makeEvent(['title' => 'Архівна подія', 'status' => Item::STATUS_ARCHIVED]);
    Item::factory()->past()->create(['title' => 'Минула подія']);

    $this->get('/items')
        ->assertOk()
        ->assertSee('Опублікована подія')
        ->assertDontSee('Чернетка події')
        ->assertDontSee('Архівна подія')
        ->assertDontSee('Минула подія');
});

it('показує детальну сторінку події з вільними місцями', function () {
    $item = makeEvent(['title' => 'Детальна подія', 'capacity' => 10]);
    fillSeats($item, 3);

    $this->get(route('items.show', $item))
        ->assertOk()
        ->assertSee('Детальна подія')
        ->assertSee('Вільно')
        ->assertSeeText('7 з 10');
});

it('повертає 404 для неіснуючої події та некоректної адреси', function (string $url) {
    $this->get($url)->assertNotFound()->assertSee('Сторінку не знайдено');
})->with(['/items/999', '/items/abc', '/items/0', '/nonexistent']);

it('ховає від відвідувачів чернетки й архівні події (404)', function (string $status) {
    $item = makeEvent(['status' => $status]);

    $this->get(route('items.show', $item))->assertNotFound();
    $this->actingAs(participant())->get(route('items.show', $item))->assertNotFound();
})->with([Item::STATUS_DRAFT, Item::STATUS_ARCHIVED]);

it('дозволяє адміністратору переглянути чернетку', function () {
    $item = makeEvent(['status' => Item::STATUS_DRAFT]);

    $this->actingAs(admin())->get(route('items.show', $item))->assertOk()->assertSee('Подія не відображається в каталозі.');
});

it('бере напрями у футері з бази даних', function () {
    Category::factory()->create(['name' => 'Напрям із бази']);

    $this->get('/')->assertSee('Напрям із бази');
});

it('правильно відмінює кількість місць українською', function (int $n, string $expected) {
    expect(trans_choice('plurals.seats', $n))->toBe($expected);
})->with([[1, 'місце'], [2, 'місця'], [5, 'місць'], [11, 'місць'], [12, 'місць'], [21, 'місце'], [22, 'місця']]);
