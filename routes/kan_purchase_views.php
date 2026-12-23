<?php

use Illuminate\Support\Facades\Route;

// Dedicated view-only routes. Do not replace transactional Purchase module routes.
Route::middleware(['auth'])
    ->prefix('purchase/workspace')
    ->name('kan.purchase.')
    ->group(function () {
        Route::get('/purchase-orders', function () {
            return redirect()->route('purchase_order.index');
        });
        Route::get('/purchase-receipts', function () {
            return redirect()->route('purchase_receipt.index');
        });
        Route::get('/payments', function () {
            return redirect()->route('purchase_payment.index');
        });
        Route::get('/{page?}', function () {
            return redirect()->route('purchase_order.index');
        })->name('show');
    });
