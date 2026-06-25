<?php

use App\Http\Controllers\Interest\InterestController;
use Illuminate\Support\Facades\Route;

Route::prefix('interest')->middleware(['session.timeout'])->group(function () {
    // Get real-time redemption amount breakdown
    Route::get('/redemption/{loanId}', [InterestController::class, 'redemptionAmount'])
        ->middleware('permission:loan.read');
});
