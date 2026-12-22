<?php
use Illuminate\Support\Facades\Route;
Route::prefix('kan/integrations/eway')->middleware(['auth','verified','throttle:30,1'])->group(function(){
    Route::get('/','KanEWayController@settings')->name('kan.eway.settings');
    Route::post('/save','KanEWayController@save')->name('kan.eway.save');
    Route::post('/test','KanEWayController@test')->name('kan.eway.test');
    Route::post('/disable','KanEWayController@disable')->name('kan.eway.disable');
    Route::get('/invoices','KanEWayController@invoices')->name('kan.eway.invoices');
    Route::get('/invoice/{sale}','KanEWayController@create')->where('sale','[0-9]+')->name('kan.eway.create');
    Route::post('/invoice/{sale}/prepare','KanEWayController@prepare')->where('sale','[0-9]+')->name('kan.eway.prepare');
    Route::get('/register','KanEWayController@register')->name('kan.eway.register');
    Route::get('/bill/{id}','KanEWayController@show')->where('id','[0-9]+')->name('kan.eway.show');
    Route::post('/bill/{id}/submit','KanEWayController@submit')->where('id','[0-9]+')->name('kan.eway.submit');
    Route::post('/bill/{id}/status','KanEWayController@status')->where('id','[0-9]+')->name('kan.eway.status');
    Route::post('/bill/{id}/cancel','KanEWayController@cancel')->where('id','[0-9]+')->name('kan.eway.cancel');
    Route::post('/bill/{id}/vehicle','KanEWayController@vehicle')->where('id','[0-9]+')->name('kan.eway.vehicle');
    Route::get('/bill/{id}/download','KanEWayController@download')->where('id','[0-9]+')->name('kan.eway.download');
});
