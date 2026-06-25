<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Pawnshop Loan Monitoring System
|--------------------------------------------------------------------------
| All routes are prefixed with /api/v1/
| Split by domain in routes/api/ directory
*/

Route::prefix('v1')->group(function () {
    // Health check (public)
    Route::get('health', function () {
        try {
            \Illuminate\Support\Facades\DB::connection()->getPdo();
            $dbStatus = 'ok';
        } catch (\Exception $e) {
            $dbStatus = 'error';
        }

        try {
            \Illuminate\Support\Facades\Redis::ping();
            $redisStatus = 'ok';
        } catch (\Exception $e) {
            $redisStatus = 'error';
        }

        return response()->json([
            'status' => ($dbStatus === 'ok' && $redisStatus === 'ok') ? 'healthy' : 'degraded',
            'services' => [
                'database' => $dbStatus,
                'redis' => $redisStatus,
            ],
            'timestamp' => now()->toIso8601String(),
        ]);
    });

    // Auth routes (public + authenticated)
    require __DIR__ . '/api/auth.routes.php';

    // Protected routes (all require session.timeout middleware)
    // Route::middleware(['session.timeout'])->group(function () {
    //     require __DIR__ . '/api/customer.routes.php';
    //     require __DIR__ . '/api/loan.routes.php';
    //     require __DIR__ . '/api/interest.routes.php';
    //     require __DIR__ . '/api/payment.routes.php';
    //     require __DIR__ . '/api/configuration.routes.php';
    //     require __DIR__ . '/api/compliance.routes.php';
    //     require __DIR__ . '/api/audit.routes.php';
    //     require __DIR__ . '/api/inventory.routes.php';
    //     require __DIR__ . '/api/contract.routes.php';
    // });
});
