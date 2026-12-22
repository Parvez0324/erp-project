<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KanInvoiceStudioController;

// The existing Sale create/store routes are deliberately left in place.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('kan/sales-invoice-studio', [KanInvoiceStudioController::class, 'show'])->name('kan.invoice.studio');
    Route::get('kan/sales-invoice-studio/new', [KanInvoiceStudioController::class, 'create'])->name('kan.invoice.studio.new');
    Route::get('kan/settings/sales-invoice/templates', [KanInvoiceStudioController::class, 'templates'])->name('kan.invoice.settings.templates');
    Route::get('kan/settings/sales-invoice/integration-preview', [KanInvoiceStudioController::class, 'integration'])->name('kan.invoice.settings.integration');
});
