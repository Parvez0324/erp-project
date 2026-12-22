<?php

use Illuminate\Support\Facades\Route;

// Dedicated view-only routes. Do not replace transactional Purchase module routes.
Route::middleware(['auth'])
    ->prefix('purchase/workspace')
    ->name('kan.purchase.')
    ->group(function () {
        Route::get('/{page?}', '\App\Http\Controllers\Purchase\KanPurchaseViewController@show')
            ->where('page', 'purchase-orders|purchase-receipts|payments')
            ->name('show');
    });
