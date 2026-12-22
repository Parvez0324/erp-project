<?php
use Illuminate\Support\Facades\Route;
Route::prefix('kan/einvoice')->middleware(['auth','verified','throttle:30,1'])->group(function(){
    Route::get('/', 'KanEInvoiceController@index')->name('kan.einvoice.index');
    Route::get('/{id}', 'KanEInvoiceController@review')->where('id','[0-9]+')->name('kan.einvoice.review');
    Route::post('/{id}/prepare', 'KanEInvoiceController@prepare')->where('id','[0-9]+')->name('kan.einvoice.prepare');
    Route::post('/{id}/submit', 'KanEInvoiceController@submit')->where('id','[0-9]+')->name('kan.einvoice.submit');
    Route::post('/{id}/status', 'KanEInvoiceController@status')->where('id','[0-9]+')->name('kan.einvoice.status');
    Route::post('/{id}/cancel', 'KanEInvoiceController@cancel')->where('id','[0-9]+')->name('kan.einvoice.cancel');
    Route::get('/{id}/download','KanEInvoiceController@download')->where('id','[0-9]+')->name('kan.einvoice.download');
});

Route::prefix('kan/approvals')->middleware(['auth','verified','throttle:60,1'])->group(function(){
    Route::get('/', 'KanInvoiceApprovalController@queue')->name('kan.approvals.queue');
    Route::get('/settings', 'KanInvoiceApprovalController@settings')->name('kan.approvals.settings');
    Route::post('/settings', 'KanInvoiceApprovalController@saveSettings')->name('kan.approvals.settings.save');
    Route::get('/request/{id}', 'KanInvoiceApprovalController@show')->where('id','[0-9]+')->name('kan.approvals.show');
    Route::get('/invoice/{id}', 'KanInvoiceApprovalController@invoice')->where('id','[0-9]+')->name('kan.approvals.invoice');
    Route::post('/invoice/{sale}/submit', 'KanInvoiceApprovalController@submit')->where('sale','[0-9]+')->name('kan.approvals.submit');
    Route::post('/request/{id}/decide', 'KanInvoiceApprovalController@decide')->where('id','[0-9]+')->name('kan.approvals.decide');
    Route::post('/request/{id}/withdraw', 'KanInvoiceApprovalController@withdraw')->where('id','[0-9]+')->name('kan.approvals.withdraw');
});
Route::prefix('kan/integrations/einvoice')->middleware(['auth','verified','throttle:30,1'])->group(function(){
    Route::get('/', 'KanEInvoiceSettingsController@index')->name('kan.einvoice.settings');
    Route::post('/save', 'KanEInvoiceSettingsController@save')->name('kan.einvoice.settings.save');
    Route::post('/test', 'KanEInvoiceSettingsController@test')->name('kan.einvoice.settings.test');
    Route::post('/disable', 'KanEInvoiceSettingsController@disable')->name('kan.einvoice.settings.disable');
});
