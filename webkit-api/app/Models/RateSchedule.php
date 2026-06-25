<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RateSchedule extends Model
{
    use HasUuids;

    protected $primaryKey = 'rate_schedule_id';
    protected $table = 'rate_schedules';

    protected $fillable = [
        'branch_id',
        'item_category',
        'amount_tier_min',
        'amount_tier_max',
        'monthly_rate',
        'effective_date',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'amount_tier_min' => 'decimal:2',
        'amount_tier_max' => 'decimal:2',
        'monthly_rate' => 'decimal:4',
        'effective_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }
}
