<?php

use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use App\Services\StatisticsService;

it('рахує показники, що збігаються з базою даних', function () {
    $admin = admin();
    $items = Item::factory()->count(3)->create();
    Item::factory()->draft()->create();
    fillSeats($items[0], 5);
    fillSeats($items[1], 2);
    Application::factory()->cancelled()->for($items[2])->create();

    $totals = app(StatisticsService::class)->totals();

    expect($totals['items'])->toBe(Item::count())
        ->and($totals['published'])->toBe(3)
        ->and($totals['users'])->toBe(User::count())
        ->and($totals['active'])->toBe(7)
        ->and($totals['cancelled'])->toBe(1);

    $this->actingAs($admin)->get(route('admin.statistics'))
        ->assertOk()
        ->assertSee('Топ-5 подій')
        ->assertSee('Активні заявки за напрямами')
        ->assertSee('Подано заявок за тижнями');
});

it('впорядковує топ-5 за кількістю активних заявок', function () {
    [$a, $b, $c] = Item::factory()->count(3)->create();
    fillSeats($b, 4);
    fillSeats($c, 2);

    $top = app(StatisticsService::class)->topItems(5);

    expect($top->pluck('id')->take(3)->all())->toBe([$b->id, $c->id, $a->id]);
});

it('сума заявок за тижнями дорівнює кількості заявок', function () {
    $item = makeEvent();
    Application::factory()->count(3)->for($item)->create(['created_at' => now()->subWeeks(3)]);
    Application::factory()->count(2)->for($item)->create(['created_at' => now()]);

    $weekly = app(StatisticsService::class)->weekly(12);

    expect($weekly->sum('total'))->toBe(5)
        ->and($weekly->last()['total'])->toBe(2);
});

it('шукає користувачів за ім\'ям або поштою', function () {
    participant(['name' => 'Ірина Ткаченко', 'email' => 'iryna@example.net']);
    participant(['name' => 'Андрій Мельник', 'email' => 'andrii@example.net']);

    $this->actingAs(admin())->get(route('admin.users.index', ['q' => 'iryna']))
        ->assertSee('Ірина Ткаченко')->assertDontSee('Андрій Мельник');
});
