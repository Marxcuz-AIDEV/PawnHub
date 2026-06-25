<?php

namespace App\Services\Audit;

use App\Models\AuditLog;
use Illuminate\Support\Str;

class AuditService
{
    public function log(
        string $employeeId,
        string $action,
        string $tableName,
        ?string $recordId = null,
        ?string $ip = null,
        ?array $beforeValue = null,
        ?array $afterValue = null,
        ?string $userAgent = null,
        ?string $sessionId = null
    ): void {
        AuditLog::create([
            'log_id' => Str::uuid()->toString(),
            'employee_id' => $employeeId,
            'action' => $action,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'before_value' => $beforeValue ? json_encode($beforeValue) : null,
            'after_value' => $afterValue ? json_encode($afterValue) : null,
            'ip_address' => $ip ?? request()->ip() ?? '0.0.0.0',
            'user_agent' => $userAgent ?? request()->userAgent(),
            'session_id' => $sessionId,
            'action_timestamp' => now(),
            'retention_expiry' => now()->addYears(10)->toDateString(),
        ]);
    }

    public function search(array $filters, int $perPage = 15): mixed
    {
        $query = AuditLog::query();

        if (isset($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (isset($filters['table_name'])) {
            $query->where('table_name', $filters['table_name']);
        }

        if (isset($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (isset($filters['record_id'])) {
            $query->where('record_id', $filters['record_id']);
        }

        if (isset($filters['date_from'])) {
            $query->where('action_timestamp', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('action_timestamp', '<=', $filters['date_to']);
        }

        return $query->orderByDesc('action_timestamp')->paginate($perPage);
    }
}
