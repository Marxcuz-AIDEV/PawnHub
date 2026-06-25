<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class Employee extends Authenticatable
{
    use HasUuids, HasRoles;

    protected $primaryKey = 'employee_id';
    protected $table = 'employees';

    protected $fillable = [
        'branch_id',
        'employee_number',
        'first_name',
        'last_name',
        'email',
        'password_hash',
        'role',
        'is_licensed_auctioneer',
        'mfa_enabled',
        'mfa_secret',
        'failed_login_attempts',
        'locked_until',
        'last_login',
        'is_active',
        'is_approved',
        'approved_by',
        'approved_at',
    ];

    protected $hidden = [
        'password_hash',
        'mfa_secret',
    ];

    protected $casts = [
        'role' => Role::class,
        'is_licensed_auctioneer' => 'boolean',
        'mfa_enabled' => 'boolean',
        'is_active' => 'boolean',
        'is_approved' => 'boolean',
        'locked_until' => 'datetime',
        'last_login' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class, 'employee_id', 'employee_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'employee_id', 'employee_id');
    }

    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    public function isApproved(): bool
    {
        return $this->is_approved === true;
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
