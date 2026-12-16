<?php

use App\Models\Category;
use App\Models\Item;

it('шукає за назвою, а % і _ шукає буквально', function () {
    makeEvent(['title' => 'SQL Injection воркшоп']);
    makeEvent(['title' => 'OSINT тренінг']);
    makeEvent(['title' => 'Знижка 100% на все']);

    $this->get('/items?q=sql')->assertSee('SQL Injection воркшоп')->assertDontSee('OSINT тренінг');
    $this->get('/items?q='.urlencode('%'))->assertSee('Знижка 100% на все')->assertDontSee('SQL Injection воркшоп');
    $this->get('/items?q=_')->assertSee('Нічого не знайдено');
});

it('фільтрує за категорією, типом і наявністю місць', function () {
    $web = Category::factory()->create(['slug' => 'web-security']);
    $osint = Category::factory()->create(['slug' => 'osint']);

    makeEvent(['title' => 'Веб CTF', 'category_id' => $web->id, 'type' => 'ctf']);
    makeEvent(['title' => 'Веб воркшоп', 'category_id' => $web->id, 'type' => 'workshop']);
    $full = makeEvent(['title' => 'Повний OSINT', 'category_id' => $osint->id, 'type' => 'ctf', 'capacity' => 2]);
    fillSeats($full, 2);

    $this->get('/items?category=web-security')->assertSee('Веб CTF')->assertSee('Веб воркшоп')->assertDontSee('Повний OSINT');
    $this->get('/items?type=ctf')->assertSee('Веб CTF')->assertSee('Повний OSINT')->assertDontSee('Веб воркшоп');
    $this->get('/items?type=ctf&free=1')->assertSee('Веб CTF')->assertDontSee('Повний OSINT');
    $this->get('/items?category=web-security&type=ctf')->assertSee('Веб CTF')->assertDontSee('Веб воркшоп');
});

it('фільтрує за діапазоном дат включно з межами', function () {
    makeEvent(['title' => 'Подія 10-го', 'starts_at' => now()->addDays(10)->setTime(18, 0)]);
    makeEvent(['title' => 'Подія 20-го', 'starts_at' => now()->addDays(20)->setTime(18, 0)]);

    $day = now()->addDays(10)->format('Y-m-d');

    $this->get("/items?date_from={$day}&date_to={$day}")
        ->assertSee('Подія 10-го')
        ->assertDontSee('Подія 20-го');
});

it('ігнорує некоректні параметри без помилки 500', function () {
    makeEvent(['title' => 'Будь-яка подія']);

    $this->get('/items?date_from=abc&category=nope&type=hack&sort=random')
        ->assertOk()
        ->assertSee('Будь-яка подія')
        ->assertSee('Деякі умови не застосовано');
});

it('попереджає, якщо «дата до» раніша за «дату від»', function () {
    $this->get('/items?date_from=2027-02-10&date_to=2027-01-01')
        ->assertOk()
        ->assertSee('Дата «до» не може бути раніше за дату «від».');
});

it('ділить каталог на сторінки по 9 і зберігає параметри пошуку', function () {
    Item::factory()->count(14)->sequence(fn ($s) => ['title' => 'CTF '.$s->index])->create();

    $first = $this->get('/items?q=CTF&sort=popular')->assertOk();
    expect($first->viewData('items')->count())->toBe(9)
        ->and($first->viewData('items')->total())->toBe(14);

    $first->assertSee('q=CTF', false)->assertSee('sort=popular', false);

    $this->get('/items?q=CTF&page=2')->assertSee('Показано')->assertSeeText('10–14');
});

it('відкриває останню сторінку, якщо номер сторінки завеликий', function () {
    Item::factory()->count(10)->create();

    $response = $this->get('/items?page=99')->assertOk();

    expect($response->viewData('items')->currentPage())->toBe(2)
        ->and($response->viewData('items')->count())->toBe(1);
});

it('сортує за популярністю та вільними місцями', function () {
    $popular = makeEvent(['title' => 'Популярна', 'capacity' => 50]);
    $quiet = makeEvent(['title' => 'Тиха', 'capacity' => 10]);
    fillSeats($popular, 8);

    $titles = fn ($sort) => $this->get('/items?sort='.$sort)->viewData('items')->pluck('title')->all();

    expect($titles('popular'))->toBe(['Популярна', 'Тиха'])
        ->and($titles('free'))->toBe(['Популярна', 'Тиха']); // 42 вільних > 10

    fillSeats($popular, 40);
    expect($titles('free'))->toBe(['Тиха', 'Популярна']); // 2 вільних < 10
});

it('показує чипи активних фільтрів і кнопку скидання', function () {
    $category = Category::factory()->create(['slug' => 'osint', 'name' => 'OSINT']);
    makeEvent(['category_id' => $category->id]);

    $this->get('/items?category=osint&free=1')
        ->assertSee('Фільтри:')
        ->assertSee('Є вільні місця')
        ->assertSee('Скинути');
});
