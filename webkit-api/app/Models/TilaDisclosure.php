<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TilaDisclosure extends Model
{
    use HasUuids;

    protected $primaryKey = 'disclosure_id';
    protected $table = 'tila_disclosures';
    public $timestamps = false;

    protected $fillable = [
        'loan_id',
        'cash_price',
        'amount_financed',
        'service_fee',
        'total_finance_charge',
        'effective_interest_rate',
        'maturity_date',
        'grace_period_terms',
        'consequences_non_redemption',
        'generated_at',
        'acknowledged_by_pawner',
        'acknowledged_at',
        'document_path',
    ];

    protected $casts = [
        'cash_price' => 'decimal:2',
        'amount_financed' => 'decimal:2',
        'service_fee' => 'decimal:2',
        'total_finance_charge' => 'decimal:2',
        'effective_interest_rate' => 'decimal:4',
        'maturity_date' => 'date',
        'generated_at' => 'datetime',
        'acknowledged_by_pawner' => 'boolean',
        'acknowledged_at' => 'datetime',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class, 'loan_id', 'loan_id');
    }
}
