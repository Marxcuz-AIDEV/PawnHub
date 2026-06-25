<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryItem extends Model
{
    use HasUuids;

    protected $primaryKey = 'inventory_id';
    protected $table = 'inventory_items';

    protected $fillable = [
        'loan_id',
        'branch_id',
        'storage_location',
        'intake_date',
        'intake_condition',
        'is_insured',
        'status',
        'released_date',
        'release_reason',
        'notes',
    ];

    protected $casts = [
        'intake_date' => 'datetime',
        'is_insured' => 'boolean',
        'released_date' => 'datetime',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class, 'loan_id', 'loan_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class, 'inventory_id', 'inventory_id');
    }
}
