<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    use HasUuids;

    protected $primaryKey = 'branch_id';
    protected $table = 'branches';

    protected $fillable = [
        'branch_name',
        'branch_code',
        'address',
        'city_municipality',
        'province',
        'contact_number',
        'bsp_license_number',
        'bsp_license_expiry',
        'is_active',
    ];

    protected $casts = [
        'bsp_license_expiry' => 'date',
        'is_active' => 'boolean',
    ];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'branch_id', 'branch_id');
    }
}
