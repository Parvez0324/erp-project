<?php
use Illuminate\Support\Facades\Route;
Route::prefix('kan/settings/approval-workflows')->middleware(['auth','verified','throttle:60,1'])->group(function(){
    Route::get('/','KanWorkflowController@settings')->name('kan.workflow.settings');
    Route::post('/{module}','KanWorkflowController@save')->name('kan.workflow.save');
});
Route::prefix('kan/workflows')->middleware(['auth','verified','throttle:60,1'])->group(function(){
    Route::post('/submit/{module}/{id}','KanWorkflowController@submit')->where('id','[0-9]+')->name('kan.workflow.submit');
    Route::get('/','KanWorkflowController@queue')->name('kan.workflow.queue');
    Route::get('/{id}','KanWorkflowController@show')->where('id','[0-9]+')->name('kan.workflow.show');
    Route::post('/{id}/decide','KanWorkflowController@decide')->where('id','[0-9]+')->name('kan.workflow.decide');
    Route::post('/{id}/post','KanWorkflowController@postDocument')->where('id','[0-9]+')->name('kan.workflow.post');
    Route::post('/{id}/withdraw','KanWorkflowController@withdraw')->where('id','[0-9]+')->name('kan.workflow.withdraw');
});
