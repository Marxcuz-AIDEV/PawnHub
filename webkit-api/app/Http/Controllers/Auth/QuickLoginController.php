<?php

namespace App\Http\Controllers\Auth;

use App\Enums\ApiErrorCode;
use App\Http\Controllers\ApiController;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuickLoginController extends ApiController
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        if (app()->environment('production')) {
            abort(404);
        }

        $request->validate([
            'role' => 'required|string|in:APPRAISER,TELLER,BRANCH_MANAGER,COMPLIANCE_OFFICER,SYSTEM_ADMIN,DPO',
        ]);

        $result = $this->authService->quickLogin(
            role: $request->input('role'),
            ip: $request->ip(),
            userAgent: $request->userAgent() ?? ''
        );

        if (!$result['success']) {
            return $this->error(
                code: ApiErrorCode::from($result['error_code']),
                message: 'Quick login failed.',
                status: $result['status']
            );
        }

        return $this->success($result['data'], 'Quick login successful');
    }
}
