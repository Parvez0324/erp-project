<?php
use Illuminate\Support\Facades\Route;
Route::middleware(['auth','verified'])->prefix('purchase/expenses')->group(function(){
    Route::get('/', '\App\Http\Controllers\KanExpensesController@index')->name('kan.expenses.index');
    Route::get('/rates', '\App\Http\Controllers\KanExpensesController@rates')->name('kan.expenses.rates');
    Route::post('/rates', '\App\Http\Controllers\KanExpensesController@saveRate')->name('kan.expenses.rates.save');
    Route::get('/rate-quote', '\App\Http\Controllers\KanExpensesController@rateQuote')->middleware('throttle:60,1')->name('kan.expenses.rate.quote');
    Route::get('/export', '\App\Http\Controllers\KanExpensesController@export')->name('kan.expenses.export');
    Route::post('/upload', '\App\Http\Controllers\KanExpensesController@upload')->middleware('throttle:6,1')->name('kan.expenses.upload');
    Route::post('/new', '\App\Http\Controllers\KanExpensesController@manual')->name('kan.expenses.manual');
    Route::get('/receipt/{id}', '\App\Http\Controllers\KanExpensesController@review')->where('id','[0-9]+')->name('kan.expenses.review');
    Route::get('/receipt/{id}/file', '\App\Http\Controllers\KanExpensesController@download')->where('id','[0-9]+')->name('kan.expenses.file');
    Route::post('/receipt/{id}/save', '\App\Http\Controllers\KanExpensesController@save')->where('id','[0-9]+')->name('kan.expenses.save');
    Route::post('/receipt/{id}/discard', '\App\Http\Controllers\KanExpensesController@discard')->where('id','[0-9]+')->name('kan.expenses.discard');
});
