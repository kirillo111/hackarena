<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StatisticsService;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    public function index(StatisticsService $stats): View
    {
        return view('admin.statistics', [
            'totals' => $stats->totals(),
            'top' => $stats->topItems(5),
            'byCategory' => $stats->byCategory(),
            'weekly' => $stats->weekly(12),
        ]);
    }
}
