<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BranchPolicy extends Model
{
    use HasUuids;

    protected $primaryKey = 'policy_id';
    protected $table = 'branch_policies';

    protected $fillable = [
        'branch_id',
        'partial_payment_allowed',
        'partial_payment_extends_maturity',
        'partial_payment_minimum',
        'renewal_requires_interest_payment',
        'renewal_allows_capitalization',
        'updated_by',
    ];

    protected $casts = [
        'partial_payment_allowed' => 'boolean',
        'partial_payment_extends_maturity' => 'boolean',
        'partial_payment_minimum' => 'decimal:2',
        'renewal_requires_interest_payment' => 'boolean',
        'renewal_allows_capitalization' => 'boolean',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }
}
