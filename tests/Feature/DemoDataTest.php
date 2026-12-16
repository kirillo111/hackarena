<?php

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;

it('сидери створюють демодані за вимогами методички і не дублюють їх', function () {
    $this->seed();

    $snapshot = fn () => [User::count(), Item::count(), Application::count()];
    $first = $snapshot();

    expect(User::where('role', 'admin')->count())->toBe(1)
        ->and(User::where('role', 'user')->count())->toBeGreaterThanOrEqual(2)
        ->and(Category::count())->toBeGreaterThanOrEqual(3)
        ->and(Item::count())->toBeGreaterThanOrEqual(15)
        ->and(Item::where('status', 'published')->count())->toBeGreaterThanOrEqual(12)
        ->and(Application::where('status', 'active')->count())->toBeGreaterThanOrEqual(10)
        ->and(Application::where('status', 'cancelled')->count())->toBeGreaterThanOrEqual(2)
        ->and(Item::published()->withActiveCount()->get()->filter->isFull()->count())->toBeGreaterThanOrEqual(1);

    // Жодна подія не переповнена
    Item::withActiveCount()->get()->each(fn (Item $item) => expect($item->activeCount())->toBeLessThanOrEqual($item->capacity));

    $this->seed();
    expect($snapshot())->toBe($first);
});

it('усі сторінки відкриваються з демоданими для кожної ролі', function () {
    $this->seed();
    $item = Item::published()->first();
    $user = User::firstWhere('email', 'user@hackarena.test');
    $application = $user->applications()->first();

    foreach (['/', '/items', '/items/'.$item->id, '/login', '/register'] as $url) {
        $this->get($url)->assertOk();
    }

    foreach (['/dashboard', '/items/'.$item->id, '/applications/'.$application->id.'/ticket'] as $url) {
        $this->actingAs($user)->get($url)->assertOk();
    }

    $this->actingAs(User::firstWhere('role', 'admin'));
    foreach (['/admin', '/admin/items', '/admin/items/create', '/admin/items/'.$item->id, '/admin/items/'.$item->id.'/edit',
        '/admin/statistics', '/admin/users', '/admin/tickets', '/admin/tickets/'.$application->ticket_code] as $url) {
        $this->get($url)->assertOk();
    }
});
