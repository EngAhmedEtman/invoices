<?php

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceAttachmentsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InvoicesDetailsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->middleware('verified')->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resources
    Route::get('invoices/export/', [InvoiceController::class, 'export'])->name('invoices.export');
    Route::get('/invoices/exportReport', [InvoiceController::class, 'exportReport'])->name('invoices.exportReport');
    Route::resource('invoices', InvoiceController::class);
    Route::resource('sections', SectionController::class);
    Route::resource('products', ProductController::class);
    Route::resource('InvoiceAttachments', InvoiceAttachmentsController::class);

    // Invoice Details & Attachments
    Route::controller(InvoicesDetailsController::class)->group(function () {
        Route::get('/InvoicesDetails/{id}', 'edit');
        Route::get('/View_file/{invoice_number}/{file_name}', 'view_file')->name('view.file');
        Route::get('/download/{invoice_number}/{file_name}', 'download')->name('download');
        Route::delete('/invoice/{invoice_number}', 'destroy')->name('InvoicesDetails');
    });

    // Validated Resource Routes (specific methods)
    Route::get('/sections/{id}/products', [InvoiceController::class, 'getProducts']);


    Route::get('/Print_invoice/{id}', [InvoiceController::class, 'Print_invoice'])->name('Print_invoice');

    Route::get('/Status_show/{id}', [InvoiceController::class, 'Status_show'])->name('Status_show');
    Route::post('/Status_Update/{id}', [InvoiceController::class, 'Status_Update'])->name('Status_Update');

    Route::get('/invoices/{id}', [InvoiceController::class, 'show'])->name('invoices.show');

    Route::get('/makeAsReadAll', [InvoiceController::class, 'makeAsReadAll'])->name('makeAsReadAll');
    Route::get('/makeAsReadOne/{id}', [InvoiceController::class, 'makeAsReadOne'])->name('makeAsReadOne');
    // Route::get('/makeAsUnReadAll', [InvoiceController::class, 'makeAsUnReadAll'])->name('makeAsUnReadAll');
    // Route::get('/makeAsUnReadOne/{id}', [InvoiceController::class, 'makeAsUnReadOne'])->name('makeAsUnReadOne');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread', [NotificationController::class, 'getUnreadNotifications'])->name('notifications.get');


    // Invoices Report
    Route::get('invoices_report', [App\Http\Controllers\InvoicesReportController::class, 'index']);
    Route::post('Search_invoices', [App\Http\Controllers\InvoicesReportController::class, 'Search_invoices']);

    Route::get('customers_report', [App\Http\Controllers\CustomersReportController::class, 'index']);
    Route::post('Search_customers', [App\Http\Controllers\CustomersReportController::class, 'Search_customers']);





    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
});

require __DIR__ . '/auth.php';
