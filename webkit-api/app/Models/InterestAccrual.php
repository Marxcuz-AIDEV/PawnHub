<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterestAccrual extends Model
{
    use HasUuids;

    protected $primaryKey = 'accrual_id';
    protected $table = 'interest_accruals';
    public $timestamps = false;

    protected $fillable = [
        'loan_id',
        'accrual_date',
        'period_start',
        'period_end',
        'accrual_type',
        'base_amount',
        'rate_applied',
        'interest_amount',
        'cumulative_interest',
        'created_at',
    ];

    protected $casts = [
        'accrual_date' => 'date',
        'period_start' => 'date',
        'period_end' => 'date',
        'base_amount' => 'decimal:2',
        'rate_applied' => 'decimal:4',
        'interest_amount' => 'decimal:2',
        'cumulative_interest' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class, 'loan_id', 'loan_id');
    }
}
