<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\QuickLoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\MfaController;
use Illuminate\Support\Facades\Route;

// Public auth routes (no authentication required)
Route::prefix('auth')->group(function () {
    Route::post('login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::post('register', [RegisterController::class, 'register'])
        ->middleware('throttle:3,1');

    Route::post('verify-mfa', [MfaController::class, 'verify'])
        ->middleware('throttle:10,1');

    // Quick login (dev/demo only — route excluded in production)
    if (!app()->environment('production')) {
        Route::post('quick-login', QuickLoginController::class);
    }
});

// Authenticated auth routes
Route::prefix('auth')->middleware(['session.timeout'])->group(function () {
    Route::post('logout', [LoginController::class, 'logout']);
    Route::get('me', [LoginController::class, 'me']);
    Route::post('mfa/setup', [MfaController::class, 'setup']);
    Route::post('mfa/confirm', [MfaController::class, 'confirmSetup']);
});
