<?php

use App\Http\Controllers\Customer\CustomerController;
use Illuminate\Support\Facades\Route;

Route::prefix('customers')->middleware(['session.timeout'])->group(function () {
    // List / Search customers
    Route::get('/', [CustomerController::class, 'index'])
        ->middleware('permission:customer.read');

    // Create customer
    Route::post('/', [CustomerController::class, 'store'])
        ->middleware('permission:customer.create');

    // Get customer profile
    Route::get('/{customerId}', [CustomerController::class, 'show'])
        ->middleware('permission:customer.read');

    // Update customer
    Route::put('/{customerId}', [CustomerController::class, 'update'])
        ->middleware('permission:customer.update');

    // Verify KYC
    Route::post('/{customerId}/verify-kyc', [CustomerController::class, 'verifyKyc'])
        ->middleware('permission:customer.update');

    // Check if customer can transact
    Route::get('/{customerId}/can-transact', [CustomerController::class, 'canTransact'])
        ->middleware('permission:customer.read');

    // Get customers with expiring KYC
    Route::get('/kyc/expiring', [CustomerController::class, 'expiringKyc'])
        ->middleware('permission:customer.read');

    // Add ID document
    Route::post('/{customerId}/ids', [CustomerController::class, 'addId'])
        ->middleware('permission:customer.create');

    // Manual sanctions screening
    Route::post('/{customerId}/screen-sanctions', [CustomerController::class, 'screenSanctions'])
        ->middleware('permission:compliance.manage');
});
