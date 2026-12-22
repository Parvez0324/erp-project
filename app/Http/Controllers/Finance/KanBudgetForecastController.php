<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;

class KanBudgetForecastController extends Controller
{
    private const PAGES = [
        'overview', 'budgets', 'forecasts',
        'comparisons', 'scenario-planning', 'reports',
    ];

    public function show(string $page = 'overview')
    {
        // An allowlist is intentionally used; never resolve arbitrary request paths as views.
        abort_unless(in_array($page, self::PAGES, true), 404);

        return view('kan-budget-forecast.pages.' . $page, [
            'page' => $page,
        ]);
    }
}
