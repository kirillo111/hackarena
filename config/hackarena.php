<?php

/*
|--------------------------------------------------------------------------
| Налаштування предметної області HackArena
|--------------------------------------------------------------------------
|
| Тут зібрані довідники (типи, рівні, формати, статуси), кольори напрямів
| і дані розробника для футера. Ключі масивів зберігаються в базі даних,
| а значення — це підписи, які бачить користувач.
|
*/

return [

    'per_page' => 9,

    'admin_per_page' => 15,

    'types' => [
        'ctf' => 'CTF-змагання',
        'workshop' => 'Воркшоп',
        'training' => 'Тренінг',
        'lecture' => 'Лекція',
    ],

    'levels' => [
        'beginner' => 'Початковий',
        'intermediate' => 'Середній',
        'advanced' => 'Просунутий',
    ],

    'formats' => [
        'online' => 'Онлайн',
        'offline' => 'Офлайн',
    ],

    'statuses' => [
        'draft' => 'Чернетка',
        'published' => 'Опубліковано',
        'archived' => 'Архів',
    ],

    'application_statuses' => [
        'active' => 'Активна',
        'cancelled' => 'Скасована',
    ],

    'roles' => [
        'user' => 'учасник',
        'admin' => 'адміністратор',
    ],

    'sorts' => [
        'soon' => 'Спершу найближчі',
        'popular' => 'Спершу популярні',
        'free' => 'Більше вільних місць',
    ],

    'developer' => [
        'name' => 'Кирило Шарудило',
        'group' => 'С-54',
        'linkedin' => env('HACKARENA_LINKEDIN_URL'),
        'github' => env('HACKARENA_GITHUB_URL', 'https://github.com/kirillo111'),
    ],

    'demo_password' => env('HACKARENA_DEMO_PASSWORD', 'password'),

    // Демо-режим публічної версії: кнопки швидкого входу на сторінці входу,
    // банер «демо» і щонічне відновлення демоданих (команда hackarena:reset-demo).
    'demo' => (bool) env('HACKARENA_DEMO', false),

];
