<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SanctionsScreening extends Model
{
    use HasUuids;

    protected $primaryKey = 'screening_id';
    protected $table = 'sanctions_screenings';

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'screening_date',
        'screening_type',
        'lists_checked',
        'result',
        'match_details',
        'reviewed_by',
        'review_date',
        'review_decision',
        'created_at',
    ];

    protected $casts = [
        'screening_date' => 'datetime',
        'lists_checked' => 'array',
        'match_details' => 'array',
        'review_date' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'reviewed_by', 'employee_id');
    }
}
