<?php

namespace App\Services\Customer;

use App\Models\Customer;
use App\Models\CustomerIdRecord;
use App\Services\Audit\AuditService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class CustomerService
{
    public function __construct(
        private readonly AuditService $auditService
    ) {}

    public function create(array $data, string $employeeId): Customer
    {
        $customer = Customer::create([
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'] ?? null,
            'last_name' => $data['last_name'],
            'suffix' => $data['suffix'] ?? null,
            'date_of_birth' => $data['date_of_birth'],
            'place_of_birth' => $data['place_of_birth'],
            'nationality' => $data['nationality'],
            'gender' => $data['gender'] ?? null,
            'address' => $data['address'],
            'nature_of_work' => $data['nature_of_work'],
            'contact_number' => $data['contact_number'],
            'email' => $data['email'] ?? null,
            'specimen_signature' => $data['specimen_signature'] ?? null,
            'kyc_verified' => false,
            'sanctions_status' => 'CLEAR',
            'is_active' => true,
            'retention_expiry' => now()->addYears(5)->toDateString(),
        ]);

        return $customer;
    }

    public function update(string $customerId, array $data): Customer
    {
        $customer = Customer::findOrFail($customerId);
        $customer->update($data);
        return $customer->fresh();
    }

    public function search(string $query, int $perPage = 15): LengthAwarePaginator
    {
        return Customer::where(function ($q) use ($query) {
            $q->where('first_name', 'LIKE', "%{$query}%")
                ->orWhere('last_name', 'LIKE', "%{$query}%")
                ->orWhere('contact_number', 'LIKE', "%{$query}%")
                ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$query}%"]);
        })
            ->where('is_active', true)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate($perPage);
    }

    public function getProfile(string $customerId): Customer
    {
        return Customer::with(['ids', 'loans', 'sanctionsScreenings'])
            ->findOrFail($customerId);
    }

    public function verifyKyc(string $customerId, string $verifiedBy): Customer
    {
        $customer = Customer::findOrFail($customerId);

        $customer->update([
            'kyc_verified' => true,
            'kyc_verified_date' => now(),
            'kyc_verified_by' => $verifiedBy,
            'kyc_next_update' => now()->addYears(3)->toDateString(),
        ]);

        return $customer->fresh();
    }

    public function canTransact(string $customerId): array
    {
        $customer = Customer::findOrFail($customerId);
        return $customer->canTransact();
    }

    public function getExpiringKyc(int $daysAhead = 30): \Illuminate\Database\Eloquent\Collection
    {
        return Customer::where('kyc_verified', true)
            ->where('kyc_next_update', '<=', now()->addDays($daysAhead))
            ->where('is_active', true)
            ->orderBy('kyc_next_update')
            ->get();
    }

    public function updateRetentionExpiry(string $customerId): void
    {
        Customer::where('customer_id', $customerId)
            ->update(['retention_expiry' => now()->addYears(5)->toDateString()]);
    }

    public function addId(string $customerId, array $data): CustomerIdRecord
    {
        return CustomerIdRecord::create([
            'customer_id' => $customerId,
            'id_type' => $data['id_type'],
            'id_number' => $data['id_number'], // Encrypted via mutator
            'id_expiry_date' => $data['id_expiry_date'] ?? null,
            'id_document_front' => $data['id_document_front_path'],
            'id_document_back' => $data['id_document_back_path'] ?? null,
            'is_primary' => $data['is_primary'] ?? false,
            'verified' => false,
            'created_at' => now(),
        ]);
    }

    public function verifyId(string $recordId, string $verifiedBy): CustomerIdRecord
    {
        $record = CustomerIdRecord::findOrFail($recordId);

        $record->update([
            'verified' => true,
            'verified_by' => $verifiedBy,
            'verified_date' => now(),
        ]);

        return $record->fresh();
    }
}
