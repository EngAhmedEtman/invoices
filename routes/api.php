<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\AuthController;



Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'

], function ($router) {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('me', [AuthController::class, 'me']);
}); 

// , 'checkApi'
Route::group(['middleware' => ['api']], function () {
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('index');
    Route::get('/invoice/{invoice}', [InvoiceController::class ,'show'])->name('show');
    Route::post('/invoices', [InvoiceController::class, 'Store'])->name('Store');
}); 

