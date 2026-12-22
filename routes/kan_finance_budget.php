<?php
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('kan/reports/finance')->name('kan.reports.finance.')->group(function(){
    Route::get('open/{page}','\\App\\Http\\Controllers\\KanBudgetReportController@open')->where('page','landing|summary')->name('open');
    Route::get('{company}/{page}','\\App\\Http\\Controllers\\KanBudgetReportController@screen')
        ->where('page','landing|summary|details|department|cost-center|project|trends')->name('screen');
});
