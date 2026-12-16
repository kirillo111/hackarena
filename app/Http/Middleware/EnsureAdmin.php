<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Пропускає далі лише адміністратора.
 * Перевірка виконується на сервері, тому прихована кнопка в меню —
 * не єдиний захист: прямий запит до /admin від учасника отримає 403.
 */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdmin()) {
            abort(403, 'Розділ доступний лише адміністраторам.');
        }

        return $next($request);
    }
}
