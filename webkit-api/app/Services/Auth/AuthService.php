<?php

namespace App\Services\Auth;

use App\Enums\ApiErrorCode;
use App\Enums\Role;
use App\Models\Employee;
use App\Models\Session;
use App\Services\Audit\AuditService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

class AuthService
{
    private const MAX_FAILED_ATTEMPTS = 5;
    private const LOCKOUT_MINUTES = 30;
    private const MFA_TOKEN_TTL_MINUTES = 5;
    private const SESSION_TIMEOUT_MINUTES = 15;

    public function __construct(
        private readonly AuditService $auditService,
        private readonly Google2FA $google2FA
    ) {}

    public function login(string $email, string $password, string $ip, string $userAgent): array
    {
        $employee = Employee::where('email', strtolower($email))->first();

        if (!$employee) {
            return $this->authError(ApiErrorCode::AUTH_INVALID_CREDENTIALS, 401);
        }

        if (!$employee->is_active) {
            return $this->authError(ApiErrorCode::AUTH_ACCOUNT_DISABLED, 403);
        }

        if (!$employee->isApproved()) {
            return $this->authError(ApiErrorCode::AUTH_ACCOUNT_PENDING, 403);
        }

        if ($employee->isLocked()) {
            return $this->authError(ApiErrorCode::AUTH_ACCOUNT_LOCKED, 423, [
                'locked_until' => $employee->locked_until->toIso8601String(),
            ]);
        }

        if (!Hash::check($password, $employee->password_hash)) {
            return $this->handleFailedAttempt($employee);
        }

        // Reset failed attempts on successful password verification
        $employee->update(['failed_login_attempts' => 0]);

        // Check if MFA is required
        if ($employee->mfa_enabled) {
            $mfaToken = $this->generateMfaToken($employee);
            return [
                'success' => true,
                'mfa_required' => true,
                'mfa_token' => $mfaToken,
            ];
        }

        // No MFA — issue full auth token
        return $this->createSession($employee, $ip, $userAgent);
    }

    public function verifyMfa(string $mfaToken, string $otpCode, string $ip, string $userAgent): array
    {
        $tokenData = cache()->get("mfa_token:{$mfaToken}");

        if (!$tokenData) {
            return $this->authError(ApiErrorCode::AUTH_MFA_EXPIRED, 401);
        }

        $employee = Employee::find($tokenData['employee_id']);

        if (!$employee) {
            return $this->authError(ApiErrorCode::AUTH_TOKEN_INVALID, 401);
        }

        $valid = $this->google2FA->verifyKey(
            decrypt($employee->mfa_secret),
            $otpCode,
            config('services.mfa.window', 1)
        );

        if (!$valid) {
            return $this->authError(ApiErrorCode::AUTH_MFA_INVALID, 401);
        }

        // Clear MFA token
        cache()->forget("mfa_token:{$mfaToken}");

        return $this->createSession($employee, $ip, $userAgent);
    }

    public function quickLogin(string $role, string $ip, string $userAgent): array
    {
        if (app()->environment('production')) {
            return $this->authError(ApiErrorCode::AUTH_QUICK_LOGIN_DISABLED, 404);
        }

        $roleEnum = Role::from($role);
        $email = $roleEnum->demoEmail();
        $employee = Employee::where('email', $email)->first();

        if (!$employee) {
            return $this->authError(ApiErrorCode::AUTH_INVALID_CREDENTIALS, 401);
        }

        return $this->createSession($employee, $ip, $userAgent);
    }

    public function logout(string $sessionId): void
    {
        $session = Session::find($sessionId);

        if ($session) {
            $session->update(['is_active' => false]);

            $this->auditService->log(
                employeeId: $session->employee_id,
                action: 'LOGOUT',
                tableName: 'sessions',
                recordId: $sessionId,
                ip: $session->ip_address
            );
        }
    }

    public function register(array $data): array
    {
        $employeeNumber = date('Y') . '-' . str_pad(
            Employee::count() + 1,
            4,
            '0',
            STR_PAD_LEFT
        );

        $employee = Employee::create([
            'branch_id' => $data['branch_id'],
            'employee_number' => $employeeNumber,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => strtolower($data['email']),
            'password_hash' => Hash::make($data['password'], ['rounds' => 12]),
            'role' => $data['role'],
            'is_active' => true,
            'is_approved' => false,
        ]);

        $employee->assignRole($data['role']);

        return [
            'success' => true,
            'data' => [
                'employee_id' => $employee->employee_id,
                'employee_number' => $employee->employee_number,
                'message' => 'Registration submitted. Awaiting admin approval.',
            ],
        ];
    }

    public function approve(string $employeeId, string $approvedBy): array
    {
        $employee = Employee::findOrFail($employeeId);

        $employee->update([
            'is_approved' => true,
            'approved_by' => $approvedBy,
            'approved_at' => now(),
        ]);

        return [
            'success' => true,
            'data' => $employee->fresh(),
        ];
    }

    public function validateSession(string $sessionId): ?Employee
    {
        $session = Session::where('session_id', $sessionId)
            ->where('is_active', true)
            ->first();

        if (!$session) {
            return null;
        }

        $timeoutMinutes = config('session.timeout_minutes', self::SESSION_TIMEOUT_MINUTES);

        if ($session->last_activity->diffInMinutes(now()) > $timeoutMinutes) {
            $session->update(['is_active' => false]);
            return null;
        }

        $session->update(['last_activity' => now()]);

        return $session->employee;
    }

    private function createSession(Employee $employee, string $ip, string $userAgent): array
    {
        $token = Str::random(64);
        $tokenHash = hash('sha256', $token);

        $session = Session::create([
            'employee_id' => $employee->employee_id,
            'token_hash' => $tokenHash,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'created_at' => now(),
            'expires_at' => now()->addMinutes(config('jwt.ttl', 60)),
            'last_activity' => now(),
            'is_active' => true,
        ]);

        $employee->update(['last_login' => now()]);

        $this->auditService->log(
            employeeId: $employee->employee_id,
            action: 'LOGIN',
            tableName: 'sessions',
            recordId: $session->session_id,
            ip: $ip
        );

        return [
            'success' => true,
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => config('jwt.ttl', 60) * 60,
                'employee' => [
                    'employee_id' => $employee->employee_id,
                    'name' => $employee->full_name,
                    'email' => $employee->email,
                    'role' => $employee->role->value,
                    'branch_id' => $employee->branch_id,
                ],
            ],
        ];
    }

    private function handleFailedAttempt(Employee $employee): array
    {
        $attempts = $employee->failed_login_attempts + 1;
        $updateData = ['failed_login_attempts' => $attempts];

        if ($attempts >= self::MAX_FAILED_ATTEMPTS) {
            $updateData['locked_until'] = now()->addMinutes(self::LOCKOUT_MINUTES);

            $this->auditService->log(
                employeeId: $employee->employee_id,
                action: 'UPDATE',
                tableName: 'employees',
                recordId: $employee->employee_id,
                ip: request()->ip() ?? '0.0.0.0',
                afterValue: ['event' => 'account_locked', 'failed_attempts' => $attempts]
            );
        }

        $employee->update($updateData);

        return $this->authError(ApiErrorCode::AUTH_INVALID_CREDENTIALS, 401);
    }

    private function generateMfaToken(Employee $employee): string
    {
        $token = Str::random(40);

        cache()->put(
            "mfa_token:{$token}",
            ['employee_id' => $employee->employee_id],
            now()->addMinutes(self::MFA_TOKEN_TTL_MINUTES)
        );

        return $token;
    }

    private function authError(ApiErrorCode $code, int $status, array $extra = []): array
    {
        return [
            'success' => false,
            'error_code' => $code->value,
            'status' => $status,
            ...$extra,
        ];
    }
}
