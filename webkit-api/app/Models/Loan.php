<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Loan extends Model
{
    use HasUuids;

    protected $primaryKey = 'loan_id';
    protected $table = 'loans';

    protected $fillable = [
        'ticket_number',
        'customer_id',
        'branch_id',
        'appraiser_id',
        'teller_id',
        'parent_loan_id',
        'item_description',
        'item_category',
        'item_serial_number',
        'item_karat',
        'item_weight_grams',
        'item_brand',
        'item_model',
        'item_condition',
        'item_photo_path',
        'assay_result',
        'appraised_value',
        'principal_amount',
        'interest_rate_monthly',
        'service_charge',
        'total_finance_charge',
        'effective_interest_rate',
        'loan_date',
        'maturity_date',
        'grace_period_days',
        'expiry_date',
        'is_fast_obsolescence',
        'status',
        'ownership_declared',
        'ownership_declaration_date',
        'tila_disclosure_signed',
        'tila_disclosure_date',
        'item_insured',
        'item_storage_location',
    ];

    protected $casts = [
        'appraised_value' => 'decimal:2',
        'principal_amount' => 'decimal:2',
        'interest_rate_monthly' => 'decimal:4',
        'service_charge' => 'decimal:2',
        'total_finance_charge' => 'decimal:2',
        'effective_interest_rate' => 'decimal:4',
        'item_karat' => 'decimal:2',
        'item_weight_grams' => 'decimal:3',
        'loan_date' => 'date',
        'maturity_date' => 'date',
        'expiry_date' => 'date',
        'is_fast_obsolescence' => 'boolean',
        'ownership_declared' => 'boolean',
        'ownership_declaration_date' => 'datetime',
        'tila_disclosure_signed' => 'boolean',
        'tila_disclosure_date' => 'datetime',
        'item_insured' => 'boolean',
    ];

    // Relationships
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }

    public function appraiser(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'appraiser_id', 'employee_id');
    }

    public function teller(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'teller_id', 'employee_id');
    }

    public function parentLoan(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_loan_id', 'loan_id');
    }

    public function renewals(): HasMany
    {
        return $this->hasMany(self::class, 'parent_loan_id', 'loan_id');
    }

    public function interestAccruals(): HasMany
    {
        return $this->hasMany(InterestAccrual::class, 'loan_id', 'loan_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'loan_id', 'loan_id');
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(LoanStatusHistory::class, 'loan_id', 'loan_id');
    }

    public function tilaDisclosure(): HasOne
    {
        return $this->hasOne(TilaDisclosure::class, 'loan_id', 'loan_id');
    }

    public function contract(): HasOne
    {
        return $this->hasOne(Contract::class, 'loan_id', 'loan_id');
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(InventoryItem::class, 'loan_id', 'loan_id');
    }

    // Valid status transitions (pactum commissorium prevention)
    public static function validTransitions(): array
    {
        return [
            'ACTIVE' => ['MATURED', 'RENEWED', 'REDEEMED'],
            'MATURED' => ['GRACE', 'RENEWED', 'REDEEMED'],
            'GRACE' => ['FOR_AUCTION', 'RENEWED', 'REDEEMED'],
            'FOR_AUCTION' => ['AUCTIONED', 'CANCELLED'],
        ];
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $valid = self::validTransitions();
        return isset($valid[$this->status]) && in_array($newStatus, $valid[$this->status]);
    }
}
