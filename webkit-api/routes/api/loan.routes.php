<?php

use App\Http\Controllers\Loan\LoanController;
use Illuminate\Support\Facades\Route;

Route::prefix('loans')->middleware(['session.timeout'])->group(function () {
    // List / Search loans
    Route::get('/', [LoanController::class, 'index'])
        ->middleware('permission:loan.read');

    // Create loan (full origination)
    Route::post('/', [LoanController::class, 'store'])
        ->middleware('permission:loan.create');

    // Get applicable rate for category + amount
    Route::post('/applicable-rate', [LoanController::class, 'getApplicableRate'])
        ->middleware('permission:loan.create');

    // Validate prerequisites before release
    Route::post('/validate-prerequisites', [LoanController::class, 'validatePrerequisites'])
        ->middleware('permission:loan.create');

    // Get loan by ID
    Route::get('/{loanId}', [LoanController::class, 'show'])
        ->middleware('permission:loan.read');

    // Get loan by ticket number
    Route::get('/ticket/{ticketNumber}', [LoanController::class, 'showByTicket'])
        ->middleware('permission:loan.read');

    // Acknowledge TILA disclosure
    Route::post('/{loanId}/acknowledge-tila', [LoanController::class, 'acknowledgeTila'])
        ->middleware('permission:loan.update');
});
