<?php

use App\Http\Controllers\Payment\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('payments')->middleware(['session.timeout'])->group(function () {
    // Process full redemption
    Route::post('/{loanId}/redeem', [PaymentController::class, 'redeem'])
        ->middleware('permission:payment.create');

    // Process loan renewal
    Route::post('/{loanId}/renew', [PaymentController::class, 'renew'])
        ->middleware('permission:payment.create');

    // Process partial payment
    Route::post('/{loanId}/partial', [PaymentController::class, 'partialPayment'])
        ->middleware('permission:payment.create');

    // Check for duplicate payment
    Route::get('/{loanId}/check-duplicate', [PaymentController::class, 'checkDuplicate'])
        ->middleware('permission:payment.read');
});
