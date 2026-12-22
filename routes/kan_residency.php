<?php
use Illuminate\Support\Facades\Route;
Route::middleware(['web','auth'])->prefix('kan/data-residency')->name('kan.residency.')->group(function(){
 Route::get('open','\\App\\Http\\Controllers\\KanResidencyController@open')->name('open');
 Route::get('{tenant}/{page?}','\\App\\Http\\Controllers\\KanResidencyController@screen')->where('page','overview|connections|policies|activity|governance')->name('screen');
 Route::post('{tenant}/actions/{action}','\\App\\Http\\Controllers\\KanResidencyController@action')->where('action','profile|policy|approve|reject|retire|receipt')->name('action');
});
