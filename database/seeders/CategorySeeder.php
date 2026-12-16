<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public const CATEGORIES = [
        ['slug' => 'web-security', 'name' => 'Web Security', 'code' => 'WEB', 'color' => '#4cc9f0',
            'description' => 'Вразливості вебзастосунків: SQL-ін\'єкції, XSS, SSRF, обхід автентифікації.'],
        ['slug' => 'osint', 'name' => 'OSINT', 'code' => 'OSN', 'color' => '#9d8cff',
            'description' => 'Розвідка з відкритих джерел: геолокація, соцмережі, метадані, витоки.'],
        ['slug' => 'forensics', 'name' => 'Цифрова криміналістика', 'code' => 'DFR', 'color' => '#ffb020',
            'description' => 'Розслідування інцидентів: артефакти ОС, дампи пам\'яті, таймлайни.'],
        ['slug' => 'cryptography', 'name' => 'Криптографія', 'code' => 'CRY', 'color' => '#ff6ec7',
            'description' => 'Шифри, протоколи й атаки на них — від шифру Цезаря до RSA.'],
        ['slug' => 'reverse-engineering', 'name' => 'Реверс-інжиніринг', 'code' => 'REV', 'color' => '#ff8a3d',
            'description' => 'Аналіз бінарних файлів і шкідливого ПЗ: дизасемблери, дебагери, розпакування.'],
        ['slug' => 'network-defense', 'name' => 'Мережевий захист', 'code' => 'NET', 'color' => '#3ee8a5',
            'description' => 'Захист мереж і робота SOC: аналіз трафіку, SIEM, виявлення атак.'],
    ];

    public function run(): void
    {
        foreach (self::CATEGORIES as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
