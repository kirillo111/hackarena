<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Демодані: php artisan migrate:fresh --seed
 * Повторний запуск (db:seed) нічого не дублює.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            UserSeeder::class,
            ItemSeeder::class,
            ApplicationSeeder::class,
        ]);
    }
}
