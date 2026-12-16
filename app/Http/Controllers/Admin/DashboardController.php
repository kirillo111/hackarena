<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StatisticsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** «Огляд» — стартова сторінка адміністратора. */
    public function index(StatisticsService $stats): View
    {
        return view('admin.dashboard', [
            'totals' => $stats->totals(),
            'upcoming' => $stats->upcoming(5),
            'latest' => $stats->latestApplications(8),
        ]);
    }
}
