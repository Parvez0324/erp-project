<?php
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('kan/finance/bank-cash')->name('kan.finance.bank.')->group(function(){
    Route::get('open','\\App\\Http\\Controllers\\KanFinanceBankController@open')->name('open');
    Route::get('{company}/{page}','\\App\\Http\\Controllers\\KanFinanceBankController@screen')
        ->where('page','overview|bank-accounts|cash-accounts|transactions|reconciliation|feeds|reports')->name('screen');
});
