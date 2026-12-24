<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'purchase', 'middleware'=>['auth']], function (){
    Route::get('/dashboard', 'PurchaseOrderController@dashboard')->name('purchase.dashboard');
    Route::get('/dashboard/data', 'PurchaseOrderController@dashboardData')->name('purchase.dashboard.data');
    Route::get('/vendors', '\Modules\Contact\Http\Controllers\ContactController@supplier')->name('purchase.vendors');
    Route::get('/bills', 'PurchaseOrderController@index')->name('bills.index');
    Route::get('/bills/create', 'PurchaseOrderController@create')->name('bills.create');
    Route::get('/bills/{id}/edit', 'PurchaseOrderController@edit')->name('bills.edit');

    //Purchase Order
    Route::middleware('permission')->group(function(){
        Route::get('/purchase_order', 'PurchaseOrderController@purchaseOrdersIndex')->name('purchase_order.index');
        Route::get('/purchase_order/create', 'PurchaseOrderController@purchaseOrdersCreate')->name('purchase_order.create');
        Route::get('/purchase_order/export', 'PurchaseOrderController@purchaseOrdersExport')->name('purchase_order.export');
        Route::post('/purchase_order', 'PurchaseOrderController@purchaseOrdersStore')->name('purchase_order.store');
        Route::get('/purchase_order/{id}/edit', 'PurchaseOrderController@purchaseOrdersEdit')->name('purchase_order.edit');
        Route::put('/purchase_order/{id}', 'PurchaseOrderController@purchaseOrdersUpdate')->name('purchase_order.update');
        Route::delete('/purchase_order/{id}', 'PurchaseOrderController@purchaseOrdersDestroy')->name('purchase_order.destroy');
        Route::get('/purchase-order-delete-modal/{id}', 'PurchaseOrderController@purchaseOrdersDestroy')->name('purchase.order.destroy');
        Route::post('/purchase_order_details', 'PurchaseOrderController@orderDetails')->name('get_purchase_details');

        Route::get('/suggested-list', 'PurchaseOrderController@suggestList')->name('purchase.suggest');
        Route::get('/add-suggest/{id}', 'PurchaseOrderController@suggestCreate')->name('suggest.create');
        Route::get('/convert-to-purchase', 'PurchaseOrderController@convertSuggest')->name('convert.purchase');
        Route::post('/purchase-payment', 'PurchaseOrderController@purchasePayment')->name('purchase.modal.payment');
        Route::post('/supplier-purchase/details', 'PurchaseOrderController@purchaseDetails')->name('supplier.purchase.details');
    });


    Route::post('/add-to-stock', 'PurchaseOrderController@add_to_stock_store')->name('purchase_order.add_to_stock');
    Route::get('purchase-return-details/{id}', 'PurchaseOrderController@return_details')->name('purchase_order.return_detail_show');

    Route::get('/purchase-payments/{id}', 'PurchaseOrderController@payments')->name('purchase.payment');
    Route::post('/purchase-save-payments/{id}', 'PurchaseOrderController@savePayment')->name('purchase.store.payment');
    Route::get('/purchase-order-pdf/{id}', 'PurchaseOrderController@getPdf')->name('purchase.order.pdf');
    Route::get('/purchase-order-print-view/{id}', 'PurchaseOrderController@print_view')->name('purchase.order.print_view');
    Route::get('/purchase-order/mail/{id}', 'PurchaseOrderController@send_mail')->name('purchase.mail');
    Route::get('/purchase-order-fileDownload/{document}', 'PurchaseOrderController@fileDownload')->name('purchase.order.download');
    Route::get('/purchase-order-excelExport', 'PurchaseOrderController@fileExport')->name('purchase.order.excel');
    Route::get('/purchase_approve_modal/{id}', 'PurchaseOrderController@approve')->name('purchase.approve');
    Route::get('/purchase-add-to-stock/{id}', 'PurchaseOrderController@addToStock')->name('purchase.add.stock');
    Route::post('/purchase/receive/{id}', 'PurchaseOrderController@receiveProducts')->name('purchase.receive.update');
    Route::get('/purchase/receive-list/{id}', 'PurchaseOrderController@receiveProductList')->name('purchase.receive.products');
    Route::post('purchase-multiple-payment', 'PurchaseOrderController@multiple_payment_modal')->name('purchase_multiple_payment');

    //Purchase Return List
    Route::middleware('permission')->group(function(){
        Route::get('/purchase-return-approve/{id}', 'PurchaseOrderController@returnApprove')->name('return.purchase.approve');
        Route::get('/purchase-return-list', 'PurchaseOrderController@returnList')->name('purchase.return.index');

    });
    Route::post('/purchase-return-update/{id}', 'PurchaseOrderController@returnItem')->name('purchase.return.update');
    Route::get('/purchase-return/{id}', 'PurchaseOrderController@purchaseReturn')->name('purchase.order.return');
    Route::get('/purchase-return-excelExport', 'PurchaseOrderController@returnExport')->name('purchase.return.excel');


    Route::get('/purchase-return-list-create', 'PurchaseOrderController@purchase_return_list')->name('purchases.purchase_return_list');
    //Purchase Order Product Calculation
    Route::post('/product_add','PurchaseOrderController@storeProduct')->name('order.product.add');
    Route::post('/combo_product_add','PurchaseOrderController@storeComboProduct')->name('order.combo_product.add');
    Route::post('/product_details','PurchaseOrderController@productDetails')->name('order.product.details');
    Route::post('/product_quantity','PurchaseOrderController@productQuantity')->name('order.product.quantity');
    Route::post('/product_discount','PurchaseOrderController@productDiscount')->name('order.product.discount');
    Route::post('/product_tax','PurchaseOrderController@productTax')->name('order.product.tax');
    Route::post('/product_delete','PurchaseOrderController@itemDelete')->name('order.product.delete');
    Route::post('/product_delete_model','PurchaseOrderController@itemDestroy')->name('order.product.destroy');

    //Purchase
    Route::resource('/cnf', 'CNFController');
    Route::post('/cnf-edit-modal', 'CNFController@edit')->name('cnf.edit.modal');
    Route::get('/cnf-destroy/{id}', 'CNFController@destroy')->name('cnf.delete');
});

Route::get('/inventory/purchase-order-recieve', 'PurchaseOrderController@purchaseReceiptsIndex')->name('purchase_order.recieve.index');
Route::prefix('purchase')->middleware(['auth'])->group(function () {
    Route::get('/receipts', 'PurchaseOrderController@purchaseReceiptsIndex')->name('purchase_receipt.index');
    Route::get('/receipts/create', 'PurchaseOrderController@purchaseReceiptsCreate')->name('purchase_receipt.create');
    Route::get('/receipts/export', 'PurchaseOrderController@purchaseReceiptsExport')->name('purchase_receipt.export');
    Route::post('/receipts', 'PurchaseOrderController@purchaseReceiptsStore')->name('purchase_receipt.store');
    Route::get('/receipts/{id}/edit', 'PurchaseOrderController@purchaseReceiptsEdit')->name('purchase_receipt.edit');
    Route::put('/receipts/{id}', 'PurchaseOrderController@purchaseReceiptsUpdate')->name('purchase_receipt.update');
    Route::delete('/receipts/{id}', 'PurchaseOrderController@purchaseReceiptsDestroy')->name('purchase_receipt.destroy');
    Route::get('/payments', 'PurchaseOrderController@purchasePaymentsIndex')->name('purchase_payment.index');
    Route::get('/payments/create', 'PurchaseOrderController@purchasePaymentsCreate')->name('purchase_payment.create');
    Route::get('/payments/export', 'PurchaseOrderController@purchasePaymentsExport')->name('purchase_payment.export');
    Route::post('/payments', 'PurchaseOrderController@purchasePaymentsStore')->name('purchase_payment.store');
    Route::get('/payments/{id}/edit', 'PurchaseOrderController@purchasePaymentsEdit')->name('purchase_payment.edit');
    Route::put('/payments/{id}', 'PurchaseOrderController@purchasePaymentsUpdate')->name('purchase_payment.update');
    Route::delete('/payments/{id}', 'PurchaseOrderController@purchasePaymentsDestroy')->name('purchase_payment.destroy');
    Route::get('/expenses', 'PurchaseOrderController@expensesIndex')->name('purchase_expense.index');
    Route::get('/expenses/create', 'PurchaseOrderController@expensesCreate')->name('purchase_expense.create');
    Route::get('/expenses/export', 'PurchaseOrderController@expensesExport')->name('purchase_expense.export');
    Route::get('/expenses/attachment/{filename}', 'PurchaseOrderController@expensesAttachment')->where('filename', '[A-Za-z0-9._-]+')->name('purchase_expense.attachment');
    Route::post('/expenses/accounts', 'PurchaseOrderController@expenseAccountStore')->name('purchase_expense.accounts.store');
    Route::post('/expenses/vendors', 'PurchaseOrderController@expenseVendorStore')->name('purchase_expense.vendors.store');
    Route::post('/expenses/gstin-lookup', 'PurchaseOrderController@expenseGstinLookup')->name('purchase_expense.gstin_lookup');
    Route::post('/expenses', 'PurchaseOrderController@expensesStore')->name('purchase_expense.store');
    Route::get('/expenses/{id}/clone', 'PurchaseOrderController@expensesClone')->name('purchase_expense.clone');
    Route::get('/expenses/{id}/edit', 'PurchaseOrderController@expensesEdit')->name('purchase_expense.edit');
    Route::post('/expenses/{id}', 'PurchaseOrderController@expensesUpdate')->name('purchase_expense.update');
    Route::delete('/expenses/{id}', 'PurchaseOrderController@expensesDestroy')->name('purchase_expense.destroy');
});
Route::post('/product-modal-for-select', 'PurchaseOrderController@product_modal_for_select')->name('purchase.product_modal_for_select');
Route::post('/product-filter/supplier', 'PurchaseOrderController@filterProduct')->name('filter.product.supplier');
