<?php

use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

/*
|--------------------------------------------------------------------------
| Допоміжні функції для тестів
|--------------------------------------------------------------------------
*/

function admin(): User
{
    return User::factory()->admin()->create();
}

function participant(array $attributes = []): User
{
    return User::factory()->create($attributes);
}

/** Опублікована майбутня подія. */
function makeEvent(array $attributes = []): Item
{
    return Item::factory()->create($attributes);
}

/** Активні заявки інших учасників на подію. */
function fillSeats(Item $item, int $count): void
{
    Application::factory()->count($count)->for($item)->create();
}
