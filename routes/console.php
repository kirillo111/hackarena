<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;

/*
 * Відновлення демоданих публічної версії: перестворює базу з сидерів
 * і видаляє завантажені обкладинки. Поза демо-режимом питає підтвердження.
 */
Artisan::command('hackarena:reset-demo', function () {
    if (! config('hackarena.demo') && ! $this->confirm('Демо-режим вимкнено. Усе одно перестворити базу з демоданими?')) {
        $this->warn('Скасовано.');

        return 1;
    }

    Storage::disk('public')->deleteDirectory('items');
    $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
    $this->info('Демодані відновлено.');

    return 0;
})->purpose('Перестворити базу з демоданими й видалити завантажені обкладинки');

Schedule::command('hackarena:reset-demo')
    ->dailyAt('04:00')
    ->when(fn () => config('hackarena.demo'));
