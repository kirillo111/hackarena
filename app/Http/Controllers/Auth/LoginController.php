<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(Request $request): View
    {
        self::rememberBackUrl($request);

        // Кнопки швидкого входу: локально (для захисту курсової) і в демо-версії
        $demo = (app()->isLocal() || config('hackarena.demo')) ? [
            ['label' => 'Адміністратор', 'email' => 'admin@hackarena.test'],
            ['label' => 'Учасник', 'email' => 'user@hackarena.test'],
        ] : [];

        return view('auth.login', ['demo' => $demo, 'demoPassword' => config('hackarena.demo_password')]);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        /** @var User $user */
        $user = $request->user();
        $default = $user->isAdmin() ? route('admin.dashboard') : route('dashboard');

        return redirect()->intended($default)->with('success', "Вітаємо, {$user->name}!");
    }

    /** Вихід лише POST-запитом з CSRF-токеном. */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Ви вийшли з акаунта.');
    }

    /**
     * ?back=/items/6 — після входу повернути користувача на цю сторінку.
     * Приймаємо лише внутрішні адреси (захист від open redirect).
     */
    public static function rememberBackUrl(Request $request): void
    {
        $back = $request->query('back');

        if (is_string($back) && str_starts_with($back, '/') && ! str_starts_with($back, '//') && ! str_contains($back, '\\')) {
            redirect()->setIntendedUrl(url($back));
        }
    }
}
