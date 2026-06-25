<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contract extends Model
{
    use HasUuids;

    protected $primaryKey = 'contract_id';
    protected $table = 'contracts';

    protected $fillable = [
        'loan_id',
        'contract_number',
        'contract_type',
        'parent_contract_id',
        'template_id',
        'terms_summary',
        'status',
        'generated_date',
        'document_path',
        'reprint_count',
        'created_by',
    ];

    protected $casts = [
        'terms_summary' => 'array',
        'generated_date' => 'datetime',
        'reprint_count' => 'integer',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class, 'loan_id', 'loan_id');
    }

    public function parentContract(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_contract_id', 'contract_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'created_by', 'employee_id');
    }
}
