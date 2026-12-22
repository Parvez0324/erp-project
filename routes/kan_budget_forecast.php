<?php

use Illuminate\Support\Facades\Route;

// Compatible with KAN ERP's Laravel 7 RouteServiceProvider controller namespace.
// The leading backslash prevents the provider from prefixing App\Http\Controllers twice.
Route::middleware(['auth'])
    ->prefix('finance/budget-forecast')
    ->name('kan.budget-forecast.')
    ->group(function () {
        Route::get('/{page?}', '\App\Http\Controllers\Finance\KanBudgetForecastController@show')
            ->where('page', 'overview|budgets|forecasts|comparisons|scenario-planning|reports')
            ->name('show');
    });
