<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

//For Downloading Files
Route::get('/file-download/{fileName}','HomeController@fileDownload')->name('file.download');


Route::get('/','FrontendController@index')->name('main.page');

Auth::routes(['verify' => true, 'register' => true]);

Route::post('/resend', '\App\Http\Controllers\Auth\VerificationController@resend_mail')->name('verification_mail_resend');
Route::group(['middleware' => ['auth']], function(){
    Route::view('team-html', 'team');
    Route::view('project-default', 'project-default');
    Route::view('project-html', 'project');
    Route::get('/home', 'HomeController@index')->name('home');
    Route::get('/dashboard', 'HomeController@index')->name('dashboard');
    Route::get('/master-data/vendor-customer', '\Modules\Contact\Http\Controllers\ContactController@vendorCustomer')->name('master_data.vendor_customer');
    Route::post('/master-data/vendor-customer/store', '\Modules\Contact\Http\Controllers\ContactController@storeVendorCustomer')->name('master_data.vendor_customer.store');
    Route::get('/purchase/vendors', '\Modules\Contact\Http\Controllers\ContactController@supplier')->name('purchase.vendors');
    Route::get('/sale/customers', '\Modules\Contact\Http\Controllers\ContactController@customer')->name('sale.customers');
    Route::get('/contact/supplier', function() { return redirect('/purchase/vendors'); });
    Route::get('/contact/customer', function() { return redirect('/sale/customers'); });
    Route::post('/menu-search', 'HomeController@menuSearch')->name('menu.search');

    /* =========================================================================
       ADMINISTRATION SUITE (Users, Roles & Permissions, Branding & Signatures)
       ========================================================================= */
    Route::prefix('admin')->name('admin.')->group(function() {
        // Users
        Route::get('/users', 'AdministrationController@usersIndex')->name('users.index');
        Route::post('/users/store', 'AdministrationController@userStore')->name('users.store');
        Route::post('/users/{id}/update', 'AdministrationController@userUpdate')->name('users.update');
        Route::post('/users/{id}/toggle-status', 'AdministrationController@userToggleStatus')->name('users.toggle_status');
        Route::post('/users/{id}/delete', 'AdministrationController@userDestroy')->name('users.destroy');

        // Roles & Permissions
        Route::get('/roles', 'AdministrationController@rolesIndex')->name('roles.index');
        Route::post('/roles/store', 'AdministrationController@roleStore')->name('roles.store');
        Route::post('/roles/{id}/update', 'AdministrationController@roleUpdate')->name('roles.update');
        Route::post('/roles/{id}/permissions', 'AdministrationController@roleUpdatePermissions')->name('roles.update_permissions');
        Route::post('/roles/{id}/delete', 'AdministrationController@roleDestroy')->name('roles.destroy');

        // Company & Branding (Logos & Signatures)
        Route::get('/branding', 'AdministrationController@brandingIndex')->name('branding.index');
        Route::post('/branding/update', 'AdministrationController@brandingUpdate')->name('branding.update');
    });

    Route::middleware('permission')->prefix('hr')->group(function(){
        Route::resource('staffs', 'StaffController')->except('destroy');
        Route::post('/staff-status-update', 'StaffController@status_update')->name('staffs.update_active_status')->middleware('prohibited.demo.mode');
        Route::get('/staff/view/{id}', 'StaffController@show')->name('staffs.view');
        Route::get('/staff/report-print/{id}', 'StaffController@report_print')->name('staffs.report_print');
        Route::get('/staff/destroy/{id}', 'StaffController@destroy')->name('staffs.destroy');

        Route::get('/staff/csv-upload-page', 'StaffController@csv_upload')->name('staffs.csv_upload');
        Route::post('/staff/csv-upload-store', 'StaffController@csv_upload_store')->name('staffs.csv_upload_store');
    });


    Route::post('/staff-document/store', 'StaffController@document_store')->name('staff_document.store');
    Route::get('/staff-document/destroy/{id}', 'StaffController@document_destroy')->name('staff_document.destroy');
    Route::get('/profile-view', function () {
        return redirect()->route('admin.users.index', ['edit_user' => auth()->id()]);
    })->name('profile_view');
    Route::post('/profile-edit', 'StaffController@profile_edit')->name('profile_edit_modal');
    Route::post('/profile-update/{id}', 'StaffController@profile_update')->name('profile.update');
    Route::get('/company_info', function () {
        return redirect()->route('admin.branding.index');
    })->name('company_info');
    Route::post('/dashboard-cards-info/{type}', 'HomeController@dashboardCards')->name('dashboard.card.info');
    Route::post('/notification/update', 'HomeController@notificationUpdate')->name('notification.update');

    Route::get('notification-lists', 'HomeController@notification_list')->name('all_notifications');
    Route::get('notification-read-all', 'HomeController@notification_read_all')->name('mark_notifications');
    Route::post('notification-read-all', 'HomeController@post_notification_read_all');

    Route::get('/change-password', function () {
        return redirect()->route('admin.users.index', ['reset_password' => auth()->id()]);
    })->name('change_password');
    Route::post('/change-password', 'HomeController@post_change_password');
});

// KAN_EINVOICE_ROUTES
require __DIR__ . '/kan_einvoice.php';

// KAN_EWAY_ROUTES_V1
require __DIR__ . '/kan_eway.php';
require __DIR__.'/kan_finance.php';
require __DIR__ . '/kan_finance_advanced_reports.php';
require __DIR__ . '/kan_finance_budget.php';
require __DIR__ . '/kan_finance_bank.php';

// KAN ERP Budget & Forecast views
require __DIR__ . '/kan_budget_forecast.php';

// KAN ERP Inventory workspace routes
require __DIR__ . '/kan_inventory_views.php';

// KAN ERP Purchase workspace routes
require __DIR__ . '/kan_purchase_views.php';
// KAN EXPENSES V1
require __DIR__ . '/kan_expenses.php';

// KAN ERP Reports workspace routes
require __DIR__ . '/kan_reports_workspace.php';

// KAN Invoice Studio preview route
require __DIR__ . '/kan_invoice_studio.php';
require __DIR__ . '/kan_residency.php';

// KAN_WORKFLOW_ROUTES_V1
require __DIR__ . '/kan_workflow.php';
