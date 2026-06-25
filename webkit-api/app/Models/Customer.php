<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    use HasUuids;

    protected $primaryKey = 'customer_id';
    protected $table = 'customers';

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'date_of_birth',
        'place_of_birth',
        'nationality',
        'gender',
        'address',
        'nature_of_work',
        'contact_number',
        'email',
        'specimen_signature',
        'kyc_verified',
        'kyc_verified_date',
        'kyc_verified_by',
        'kyc_next_update',
        'sanctions_status',
        'sanctions_last_screened',
        'risk_rating',
        'is_active',
        'retention_expiry',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'kyc_verified' => 'boolean',
        'kyc_verified_date' => 'datetime',
        'kyc_next_update' => 'date',
        'sanctions_last_screened' => 'datetime',
        'is_active' => 'boolean',
        'retention_expiry' => 'date',
    ];

    protected $hidden = [
        'specimen_signature',
    ];

    // Relationships
    public function ids(): HasMany
    {
        return $this->hasMany(CustomerIdRecord::class, 'customer_id', 'customer_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'customer_id', 'customer_id');
    }

    public function sanctionsScreenings(): HasMany
    {
        return $this->hasMany(SanctionsScreening::class, 'customer_id', 'customer_id');
    }

    public function kycVerifier(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'kyc_verified_by', 'employee_id');
    }

    // Accessors
    public function getFullNameAttribute(): string
    {
        $name = "{$this->first_name}";
        if ($this->middle_name) {
            $name .= " {$this->middle_name}";
        }
        $name .= " {$this->last_name}";
        if ($this->suffix) {
            $name .= " {$this->suffix}";
        }
        return $name;
    }

    // Business Logic Helpers
    public function isKycExpired(): bool
    {
        return $this->kyc_next_update && $this->kyc_next_update->isPast();
    }

    public function isKycOverdue(): bool
    {
        return $this->isKycExpired()
            && $this->kyc_next_update->diffInDays(now()) > 30;
    }

    public function isSanctionsClear(): bool
    {
        return $this->sanctions_status === 'CLEAR';
    }

    public function canTransact(): array
    {
        if (!$this->kyc_verified) {
            return ['allowed' => false, 'reason' => 'KYC not verified'];
        }

        if ($this->isKycOverdue()) {
            return ['allowed' => false, 'reason' => 'KYC overdue by more than 30 days'];
        }

        if ($this->sanctions_status === 'BLOCKED') {
            return ['allowed' => false, 'reason' => 'Customer blocked due to sanctions match'];
        }

        if ($this->sanctions_status === 'FLAGGED') {
            return ['allowed' => false, 'reason' => 'Customer flagged — pending compliance review'];
        }

        return ['allowed' => true, 'reason' => null];
    }
}
