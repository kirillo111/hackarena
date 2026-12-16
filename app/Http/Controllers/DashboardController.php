<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Особистий кабінет: лише заявки поточного користувача ($user->applications()). */
    public function index(Request $request): View
    {
        $user = $request->user();

        $applications = $user->applications()
            ->with('item.category')
            ->get()
            // Спершу майбутні (найближчі вгорі), далі минулі й скасовані (новіші вгорі)
            ->sortBy(fn (Application $a) => [
                $a->isActive() && ! $a->item->hasStarted() ? 0 : 1,
                $a->isActive() && ! $a->item->hasStarted() ? $a->item->starts_at->timestamp : -$a->item->starts_at->timestamp,
            ])
            ->values();

        $upcoming = $applications->filter(fn (Application $a) => $a->isActive() && ! $a->item->hasStarted());

        return view('dashboard.index', [
            'user' => $user,
            'applications' => $applications,
            'next' => $upcoming->first(),
            'counters' => [
                'upcoming' => $upcoming->count(),
                'attended' => $applications->filter(fn (Application $a) => $a->isActive() && $a->item->hasStarted())->count(),
                'cancelled' => $applications->filter->isCancelled()->count(),
            ],
        ]);
    }
}
