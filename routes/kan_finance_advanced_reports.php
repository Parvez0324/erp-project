<?php
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('kan/reports/analysis')->name('kan.reports.finance.advanced.')->group(function(){
    Route::get('open/{module}','\\App\\Http\\Controllers\\KanAdvancedReportsController@open')->where('module','forecast|pnl')->name('open');
    Route::get('{company}/{module}/{page}','\\App\\Http\\Controllers\\KanAdvancedReportsController@screen')
        ->where('module','forecast|pnl')->where('page','summary|details|department|cost-center|project|trends')->name('screen');
});
