<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Category;
use App\Policies\ApplicationPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Строгий режим Eloquent під час розробки: помилка при «лінивому»
        // завантаженні зв'язків (N+1) і при спробі записати поле поза Fillable.
        Model::shouldBeStrict(! $this->app->isProduction());

        Gate::policy(Application::class, ApplicationPolicy::class);

        Paginator::defaultView('partials.pagination');

        // Футер на кожній сторінці показує напрями з бази даних
        View::composer('partials.footer', function ($view) {
            $view->with('footerCategories', Category::query()->orderBy('name')->get(['id', 'name', 'slug', 'code', 'color']));
        });
    }
}
