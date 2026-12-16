<?php

use Illuminate\Support\Facades\Route;

Route::prefix('sale')->middleware('auth')->group(function() {
    Route::get('/', 'SaleController@index')->name('sale.index');
    Route::get('/dashboard', 'SaleController@dashboard')->name('sale.dashboard');
    Route::get('/dashboard/data', 'SaleController@dashboardData')->name('sale.dashboard.data');
    Route::get('/dashboard/export', 'SaleController@dashboardExport')->name('sale.dashboard.export');
    Route::get('/orders', 'SaleController@ordersIndex')->name('sale.orders.index');
    Route::get('/orders/create', 'SaleController@ordersCreate')->name('sale.orders.create');
    Route::post('/orders/store', 'SaleController@ordersStore')->name('sale.orders.store');
    Route::get('/orders/{id}/edit', 'SaleController@ordersEdit')->name('sale.orders.edit');
    Route::post('/orders/{id}/update', 'SaleController@ordersUpdate')->name('sale.orders.update');
    Route::delete('/orders/{id}', 'SaleController@ordersDestroy')->name('sale.orders.destroy');
    Route::get('/orders-export', 'SaleController@ordersExport')->name('sale.orders.export');
    Route::get('/quotations', 'SaleController@quotationsIndex')->name('sale.quotations.index');
    Route::get('/quotations/create', 'SaleController@quotationsCreate')->name('sale.quotations.create');
    Route::post('/quotations/store', 'SaleController@quotationsStore')->name('sale.quotations.store');
    Route::get('/quotations/{id}/edit', 'SaleController@quotationsEdit')->name('sale.quotations.edit');
    Route::post('/quotations/{id}/update', 'SaleController@quotationsUpdate')->name('sale.quotations.update');
    Route::delete('/quotations/{id}', 'SaleController@quotationsDestroy')->name('sale.quotations.destroy');
    Route::post('/quotations/{id}/convert', 'SaleController@quotationsConvertToOrder')->name('sale.quotations.convert');
    Route::get('/quotations-export', 'SaleController@quotationsExport')->name('sale.quotations.export');
    Route::get('/credit-notes', 'SaleController@creditNotesIndex')->name('sale.credit_notes.index');
    Route::get('/credit-notes/create', 'SaleController@creditNotesCreate')->name('sale.credit_notes.create');
    Route::post('/credit-notes/store', 'SaleController@creditNotesStore')->name('sale.credit_notes.store');
    Route::get('/credit-notes/{id}/edit', 'SaleController@creditNotesEdit')->name('sale.credit_notes.edit');
    Route::post('/credit-notes/{id}/update', 'SaleController@creditNotesUpdate')->name('sale.credit_notes.update');
    Route::delete('/credit-notes/{id}', 'SaleController@creditNotesDestroy')->name('sale.credit_notes.destroy');
    Route::get('/credit-notes-export', 'SaleController@creditNotesExport')->name('sale.credit_notes.export');
    Route::get('/invoice/create', 'SaleController@create')->name('invoice.create');
    Route::get('/invoices/{id}/edit', 'SaleController@edit')->name('invoices.edit');
    Route::get('/invoice/{id}/edit', 'SaleController@edit')->name('invoice.edit');
    Route::get('/invoices', 'SaleController@index')->name('invoices.index');
    Route::get('/invoice', 'SaleController@index')->name('invoice.index');

    Route::middleware('permission')->group(function() {
        Route::resource('sale','SaleController');
        Route::post('/invoice-details', 'SaleController@invoiceDetails')->name('invoice.details');
        Route::post('/quotation-to-store', 'SaleController@quotation_to_store')->name('sale.quotation_to_store');
        Route::post('/store-shipping', 'SaleController@storeShipping')->name('store.shipping');
        Route::get('/sale-delete-modal/{id}', 'SaleController@destroy')->name('sale.delete');
    });

    Route::post('/sale_order_details', 'SaleController@orderDetails')->name('get_sale_details');
    Route::get('sale-return-create', 'SaleController@make_return_list')->name('sale.sale_return_list');
    Route::get('sale-return-details/{id}', 'SaleController@return_details')->name('sale.return_detail_show');
    Route::get('sale-print-view/{id}', 'SaleController@print_view')->name('sale.print_view');
    Route::get('sale-challan-print-view/{id}', 'SaleController@challan_print_view')->name('sale.challan_print_view');

    Route::get('/sale-pdf/{id}', 'SaleController@getPdf')->name('sale.pdf');
    Route::get('/pdf/{id}', 'SaleController@getPdf')->name('sale.direct_pdf');
    Route::get('/sale/pdf/{id}', 'SaleController@getPdf');
    Route::get('/sale-challan-pdf/{id}', 'SaleController@getChallanPdf')->name('sale.challan_pdf');

    Route::get('/sale-configurations', 'SaleController@saleConfiguration')->name('sale.configurations');
    //Purchase Return List
    Route::post('/product_add','SaleController@storeProduct')->name('sale.product.add');
    Route::get('/sale-return-list', 'SaleController@returnList')->name('sale.return.index')->middleware('permission');
    Route::get('/sale-return/{id}', 'SaleController@saleReturn')->name('sale.return');
    Route::post('/sale-return-update/{id}', 'SaleController@returnItem')->name('sale.return.update');
    Route::get('/sale-return-excelExport', 'SaleController@fileExport')->name('sale.excel');
    Route::post('/customer-details', 'SaleController@customerDetails')->name('customer.details');
    Route::get('/sale-payments/{id}', 'SaleController@payments')->name('sale.payment');
    Route::post('/sale-payments-details', 'SaleController@payments_details_sale')->name('sale.get_sale_payment_details');
    Route::get('/sale-clone/{id}', 'SaleController@cloneSale')->name('sale.clone');
	Route::post('/sale-order-preview', 'SaleController@getPreview')->name('sale.order.preview');
    Route::post('/sale-store-payments/{id}', 'SaleController@savePayment')->name('sale.store.payment');
    Route::get('/sale-send-mail/{id}', 'SaleController@send_mail_quotation')->name('sale.send_mail');
    Route::get('/sale-quotation-convert/{id}','SaleController@convertToQuotation')->name('sale.convertTosale');
    Route::get('/sale-due-list','SaleController@dueList')->name('sale.due.list');
    Route::post('/item-session-delete','SaleController@itemSessionDelete')->name('item.session.delete');

    //Conditional Sale
    Route::get('/conditional-sales-approve/{id}', 'SaleController@statusChange')->name('conditional.sale.approve');
    Route::get('/return-sales-approve/{id}', 'SaleController@returnApprove')->name('return.sale.approve');
    Route::post('/order-sales-receive', 'SaleController@saleOrder')->name('sale.order.receive');
    Route::post('/sale-shipping_info', 'SaleController@shippingInfo')->name('sale.shipping_info');
    Route::post('/sale-item_delete', 'SaleController@itemDestroy')->name('item.delete');
    Route::get('/due/invoice-list', 'SaleController@invoiceList')->name('due.invoice.list');

    Route::post('/product-modal-for-select', 'SaleController@product_modal_for_select')->name('sale.product_modal_for_select');
});
    Route::get('/conditional-sales', 'SaleController@conditionalSale')->name('conditional.sale.index')->middleware('permission');
    Route::resource('conditional-sale','SaleController');
