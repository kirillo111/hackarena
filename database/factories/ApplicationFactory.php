<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Application>
 */
class ApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'item_id' => Item::factory(),
            'status' => Application::STATUS_ACTIVE,
            'ticket_code' => Application::generateTicketCode(),
        ];
    }

    public function cancelled(): static
    {
        return $this->state([
            'status' => Application::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);
    }
}
