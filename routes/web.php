<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ItemApplicationsController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\TicketCheckController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Публічна частина (гість)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{item}', [ItemController::class, 'show'])->whereNumber('item')->name('items.show');

/*
|--------------------------------------------------------------------------
| Реєстрація і вхід — лише для гостей
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| Авторизований користувач
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Подати / скасувати заявку. Номера заявки в адресі немає —
    // користувач працює лише зі своєю заявкою на цю подію.
    Route::post('/items/{item}/application', [ApplicationController::class, 'store'])
        ->whereNumber('item')->name('applications.store');
    Route::delete('/items/{item}/application', [ApplicationController::class, 'destroy'])
        ->whereNumber('item')->name('applications.destroy');

    Route::get('/applications/{application}/ticket', [TicketController::class, 'show'])
        ->whereNumber('application')->name('applications.ticket');
});

/*
|--------------------------------------------------------------------------
| Адмін-панель: доступ лише для ролі admin (middleware EnsureAdmin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('items', AdminItemController::class)->whereNumber('item');

    Route::get('/items/{item}/applications.csv', [ItemApplicationsController::class, 'export'])
        ->whereNumber('item')->name('items.applications.export');

    Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    Route::get('/tickets', [TicketCheckController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{code}', [TicketCheckController::class, 'show'])
        ->where('code', '[A-Za-z0-9\-]{4,20}')->name('tickets.show');
});
