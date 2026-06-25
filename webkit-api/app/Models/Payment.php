<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasUuids;

    protected $primaryKey = 'payment_id';
    protected $table = 'payments';
    public $timestamps = false;

    protected $fillable = [
        'loan_id',
        'customer_id',
        'payment_type',
        'amount_due',
        'amount_paid',
        'overpayment_amount',
        'payment_method',
        'reference_number',
        'pawn_ticket_presented',
        'processed_by',
        'payment_date',
        'is_flagged_overpayment',
        'is_flagged_duplicate',
        'created_at',
    ];

    protected $casts = [
        'amount_due' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'overpayment_amount' => 'decimal:2',
        'pawn_ticket_presented' => 'boolean',
        'payment_date' => 'datetime',
        'is_flagged_overpayment' => 'boolean',
        'is_flagged_duplicate' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class, 'loan_id', 'loan_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function processedByEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'processed_by', 'employee_id');
    }
}
