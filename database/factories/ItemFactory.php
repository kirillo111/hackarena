<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * За замовчуванням — опублікована майбутня подія на 20 місць.
 *
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    public function definition(): array
    {
        $startsAt = now()->addDays(fake()->numberBetween(3, 60))->setTime(18, 0);

        return [
            'category_id' => Category::factory(),
            'user_id' => User::factory()->admin(),
            'title' => 'Подія '.fake()->unique()->bothify('??-###'),
            'description' => fake()->paragraphs(2, true),
            'type' => fake()->randomElement(array_keys(config('hackarena.types'))),
            'level' => fake()->randomElement(array_keys(config('hackarena.levels'))),
            'format' => 'online',
            'location' => 'Онлайн',
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHours(3),
            'capacity' => 20,
            'status' => Item::STATUS_PUBLISHED,
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => Item::STATUS_DRAFT]);
    }

    public function archived(): static
    {
        return $this->state(['status' => Item::STATUS_ARCHIVED]);
    }

    public function past(): static
    {
        return $this->state(function () {
            $startsAt = now()->subDays(10)->setTime(18, 0);

            return ['starts_at' => $startsAt, 'ends_at' => $startsAt->copy()->addHours(3)];
        });
    }

    public function capacity(int $seats): static
    {
        return $this->state(['capacity' => $seats]);
    }
}
