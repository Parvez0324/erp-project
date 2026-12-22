<?php

use Illuminate\Support\Facades\Route;

// A dedicated prefix avoids replacing the native transactional Inventory module routes.
// KAN ERP uses a Laravel 7 RouteServiceProvider with an implicit controller namespace.
Route::middleware(['auth'])
    ->prefix('inventory/workspace')
    ->name('kan.inventory.')
    ->group(function () {
        Route::get('/reports/{report}', '\App\Http\Controllers\Inventory\KanInventoryViewController@report')
            ->where('report', 'stock-summary|stock-aging|low-stock|warehouse-performance|movement-analysis')
            ->name('report');

        Route::get('/{page?}', '\App\Http\Controllers\Inventory\KanInventoryViewController@show')
            ->where('page', 'dashboard|items|stock-management|stock-movements|stock-adjustments|warehouses|reports')
            ->name('show');
    });
