<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class CustomerIdRecord extends Model
{
    use HasUuids;

    protected $primaryKey = 'customer_id_record_id';
    protected $table = 'customer_ids';

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'id_type',
        'id_number',
        'id_expiry_date',
        'id_document_front',
        'id_document_back',
        'is_primary',
        'verified',
        'verified_by',
        'verified_date',
        'created_at',
    ];

    protected $casts = [
        'id_expiry_date' => 'date',
        'is_primary' => 'boolean',
        'verified' => 'boolean',
        'verified_date' => 'datetime',
        'created_at' => 'datetime',
    ];

    protected $hidden = [
        'id_number',
        'id_document_front',
        'id_document_back',
    ];

    // Relationships
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'verified_by', 'employee_id');
    }

    // Encryption accessors
    public function setIdNumberAttribute($value): void
    {
        $this->attributes['id_number'] = Crypt::encryptString($value);
    }

    public function getDecryptedIdNumberAttribute(): string
    {
        try {
            return Crypt::decryptString($this->attributes['id_number']);
        } catch (\Exception $e) {
            return '***ENCRYPTED***';
        }
    }
}
