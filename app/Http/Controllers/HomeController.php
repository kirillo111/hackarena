<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Головна: найближчі події, напрями, цифри платформи. */
    public function index(): View
    {
        $upcoming = Item::actual()
            ->with('category')
            ->withActiveCount()
            ->orderBy('starts_at')
            ->limit(12)
            ->get();

        $categories = Category::query()
            ->withCount(['items as actual_items_count' => fn ($query) => $query->actual()])
            ->orderBy('id')
            ->get();

        $stats = [
            'events' => Item::actual()->count(),
            'categories' => $categories->count(),
            'participants' => User::where('role', User::ROLE_USER)->count(),
            'applications' => Application::where('status', Application::STATUS_ACTIVE)->count(),
        ];

        return view('pages.home', [
            'featured' => $upcoming->take(6),
            'ticker' => $upcoming,
            'next' => $upcoming->first(),
            'categories' => $categories,
            'stats' => $stats,
        ]);
    }
}
