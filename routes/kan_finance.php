<?php
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('kan/finance')->name('kan.finance.')->group(function () {
    Route::get('/', '\App\Http\Controllers\KanFinanceController@home')->name('home');
    Route::get('{company}/{page}', '\App\Http\Controllers\KanFinanceController@screen')
        ->where('page','dashboard|payables|receivables|ledger|journals|trial|accounts|opening|reports')->name('screen');
    Route::post('{company}/action/{action}', '\App\Http\Controllers\KanFinanceController@action')
        ->where('action','initialize|account|deactivate|period|close-period|journal|post|discard|reverse|document|settle|opening')->name('action');
    Route::get('{company}/export/{report}', '\App\Http\Controllers\KanFinanceController@export')->name('export');
});
