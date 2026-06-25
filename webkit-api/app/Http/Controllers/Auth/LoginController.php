<?php

namespace App\Http\Controllers\Auth;

use App\Enums\ApiErrorCode;
use App\Http\Controllers\ApiController;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;

class LoginController extends ApiController
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login(
            email: $request->validated('email'),
            password: $request->validated('password'),
            ip: $request->ip(),
            userAgent: $request->userAgent() ?? ''
        );

        if (!$result['success']) {
            return $this->error(
                code: ApiErrorCode::from($result['error_code']),
                message: $this->getErrorMessage($result['error_code']),
                status: $result['status']
            );
        }

        if (isset($result['mfa_required']) && $result['mfa_required']) {
            return response()->json([
                'success' => true,
                'mfa_required' => true,
                'mfa_token' => $result['mfa_token'],
            ]);
        }

        return $this->success($result['data'], 'Login successful');
    }

    public function logout(): JsonResponse
    {
        $sessionId = request()->attributes->get('session_id');

        if ($sessionId) {
            $this->authService->logout($sessionId);
        }

        return $this->success(null, 'Logged out successfully');
    }

    private function getErrorMessage(string $code): string
    {
        return match ($code) {
            'AUTH_INVALID_CREDENTIALS' => 'The provided credentials are incorrect.',
            'AUTH_ACCOUNT_LOCKED' => 'Your account has been locked due to too many failed attempts.',
            'AUTH_ACCOUNT_DISABLED' => 'Your account has been disabled. Contact your administrator.',
            'AUTH_ACCOUNT_PENDING' => 'Your account is pending approval.',
            default => 'Authentication failed.',
        };
    }
}
