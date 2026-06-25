<?php

namespace App\Services\Loan;

use App\Models\Contract;
use App\Models\InventoryItem;
use App\Models\Loan;
use App\Models\LoanStatusHistory;
use App\Models\RateSchedule;
use App\Models\TilaDisclosure;
use App\Services\Audit\AuditService;
use App\Services\Customer\CustomerService;
use Illuminate\Support\Facades\DB;

class LoanService
{
    public function __construct(
        private readonly CustomerService $customerService,
        private readonly AuditService $auditService
    ) {}

    /**
     * Create a new loan (full origination workflow).
     */
    public function create(array $data, string $tellerId): Loan
    {
        return DB::transaction(function () use ($data, $tellerId) {
            // 1. Validate customer can transact
            $canTransact = $this->customerService->canTransact($data['customer_id']);
            if (!$canTransact['allowed']) {
                throw new \Exception("Customer cannot transact: {$canTransact['reason']}");
            }

            // 2. Generate ticket number
            $ticketNumber = $this->generateTicketNumber($data['branch_id']);

            // 3. Calculate service charge (BSP: 1% or P5, whichever is lower)
            $serviceCharge = $this->calculateServiceCharge($data['principal_amount']);

            // 4. Calculate finance charges
            $monthsToMaturity = $this->getMonthsBetween($data['loan_date'], $data['maturity_date']);
            $totalFinanceCharge = ($data['principal_amount'] * $data['interest_rate_monthly'] * $monthsToMaturity) + $serviceCharge;
            $effectiveRate = $this->calculateEffectiveRate($data['interest_rate_monthly']);

            // 5. Calculate expiry date
            $gracePeriodDays = $data['grace_period_days'] ?? 90;
            $expiryDate = date('Y-m-d', strtotime($data['maturity_date'] . " +{$gracePeriodDays} days"));

            // 6. Create loan record
            $loan = Loan::create([
                'ticket_number' => $ticketNumber,
                'customer_id' => $data['customer_id'],
                'branch_id' => $data['branch_id'],
                'appraiser_id' => $data['appraiser_id'],
                'teller_id' => $tellerId,
                'parent_loan_id' => $data['parent_loan_id'] ?? null,
                'item_description' => $data['item_description'],
                'item_category' => $data['item_category'],
                'item_serial_number' => $data['item_serial_number'] ?? null,
                'item_karat' => $data['item_karat'] ?? null,
                'item_weight_grams' => $data['item_weight_grams'] ?? null,
                'item_brand' => $data['item_brand'] ?? null,
                'item_model' => $data['item_model'] ?? null,
                'item_condition' => $data['item_condition'] ?? null,
                'item_photo_path' => $data['item_photo_path'],
                'assay_result' => $data['assay_result'] ?? null,
                'appraised_value' => $data['appraised_value'],
                'principal_amount' => $data['principal_amount'],
                'interest_rate_monthly' => $data['interest_rate_monthly'],
                'service_charge' => $serviceCharge,
                'total_finance_charge' => $totalFinanceCharge,
                'effective_interest_rate' => $effectiveRate,
                'loan_date' => $data['loan_date'],
                'maturity_date' => $data['maturity_date'],
                'grace_period_days' => $gracePeriodDays,
                'expiry_date' => $expiryDate,
                'is_fast_obsolescence' => $data['is_fast_obsolescence'] ?? false,
                'status' => 'ACTIVE',
                'ownership_declared' => $data['ownership_declared'],
                'ownership_declaration_date' => $data['ownership_declared'] ? now() : null,
                'tila_disclosure_signed' => false,
                'item_insured' => true,
                'item_storage_location' => $data['storage_location'] ?? null,
            ]);

            // 7. Create status history
            LoanStatusHistory::create([
                'loan_id' => $loan->loan_id,
                'previous_status' => null,
                'new_status' => 'ACTIVE',
                'changed_by' => $tellerId,
                'change_reason' => 'Loan originated',
                'changed_at' => now(),
            ]);

            // 8. Generate TILA disclosure
            $this->generateTilaDisclosure($loan);

            // 9. Generate contract
            $this->generateContract($loan, $tellerId);

            // 10. Create inventory record
            $this->createInventoryRecord($loan);

            // 11. Update customer retention expiry
            $this->customerService->updateRetentionExpiry($data['customer_id']);

            return $loan->fresh(['customer', 'branch', 'tilaDisclosure', 'contract', 'inventory']);
        });
    }

    /**
     * Get applicable interest rate from branch schedule.
     */
    public function getApplicableRate(string $branchId, string $itemCategory, float $principalAmount): ?float
    {
        $rate = RateSchedule::where('branch_id', $branchId)
            ->where('item_category', $itemCategory)
            ->where('amount_tier_min', '<=', $principalAmount)
            ->where('amount_tier_max', '>=', $principalAmount)
            ->where('is_active', true)
            ->where('effective_date', '<=', now())
            ->orderByDesc('effective_date')
            ->first();

        return $rate?->monthly_rate;
    }

    /**
     * Generate sequential ticket number: BRANCH_CODE-YEAR-XXXXXX
     */
    public function generateTicketNumber(string $branchId): string
    {
        $branch = \App\Models\Branch::findOrFail($branchId);
        $year = date('Y');
        $prefix = "{$branch->branch_code}-{$year}-";

        $lastTicket = Loan::where('ticket_number', 'LIKE', "{$prefix}%")
            ->orderByDesc('ticket_number')
            ->first();

        if ($lastTicket) {
            $lastNum = (int) substr($lastTicket->ticket_number, strlen($prefix));
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }

        return $prefix . str_pad($nextNum, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate service charge: LEAST(principal * 0.01, 5.00)
     */
    public function calculateServiceCharge(float $principal): float
    {
        return min($principal * 0.01, 5.00);
    }

    /**
     * Calculate effective annual interest rate from monthly rate.
     */
    public function calculateEffectiveRate(float $monthlyRate): float
    {
        return round((pow(1 + $monthlyRate, 12) - 1), 4);
    }

    /**
     * Transition loan status with validation.
     */
    public function transitionStatus(string $loanId, string $newStatus, string $changedBy, ?string $reason = null): Loan
    {
        $loan = Loan::findOrFail($loanId);

        if (!$loan->canTransitionTo($newStatus)) {
            throw new \Exception("Invalid status transition from {$loan->status} to {$newStatus}");
        }

        $previousStatus = $loan->status;
        $loan->update(['status' => $newStatus]);

        LoanStatusHistory::create([
            'loan_id' => $loanId,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'changed_by' => $changedBy,
            'change_reason' => $reason ?? "Status changed to {$newStatus}",
            'changed_at' => now(),
        ]);

        return $loan->fresh();
    }

    /**
     * Search loans with filters.
     */
    public function search(array $filters, int $perPage = 15)
    {
        $query = Loan::with(['customer', 'branch']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (isset($filters['branch_id'])) {
            $query->where('branch_id', $filters['branch_id']);
        }
        if (isset($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }
        if (isset($filters['ticket_number'])) {
            $query->where('ticket_number', 'LIKE', "%{$filters['ticket_number']}%");
        }
        if (isset($filters['date_from'])) {
            $query->where('loan_date', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to'])) {
            $query->where('loan_date', '<=', $filters['date_to']);
        }
        if (isset($filters['item_category'])) {
            $query->where('item_category', $filters['item_category']);
        }

        return $query->orderByDesc('loan_date')->paginate($perPage);
    }

    public function getById(string $loanId): Loan
    {
        return Loan::with([
            'customer', 'branch', 'appraiser', 'teller',
            'tilaDisclosure', 'contract', 'inventory',
            'interestAccruals', 'payments', 'statusHistory',
        ])->findOrFail($loanId);
    }

    public function getByTicket(string $ticketNumber): Loan
    {
        return Loan::with(['customer', 'branch', 'interestAccruals'])
            ->where('ticket_number', $ticketNumber)
            ->firstOrFail();
    }

    /**
     * Validate all prerequisites before loan release.
     */
    public function validatePrerequisites(array $data): array
    {
        $checks = [
            'kyc_verified' => false,
            'sanctions_clear' => false,
            'ownership_declared' => false,
            'tila_signed' => false,
            'service_charge_valid' => false,
            'item_photo_uploaded' => false,
        ];

        // KYC check
        $canTransact = $this->customerService->canTransact($data['customer_id']);
        $checks['kyc_verified'] = $canTransact['allowed'];

        // Sanctions
        $checks['sanctions_clear'] = $canTransact['allowed'];

        // Ownership
        $checks['ownership_declared'] = !empty($data['ownership_declared']);

        // TILA (will be signed during process)
        $checks['tila_signed'] = !empty($data['tila_disclosure_signed']);

        // Service charge
        $expectedCharge = $this->calculateServiceCharge($data['principal_amount'] ?? 0);
        $checks['service_charge_valid'] = isset($data['service_charge']) && abs($data['service_charge'] - $expectedCharge) < 0.01;

        // Photo
        $checks['item_photo_uploaded'] = !empty($data['item_photo_path']);

        $allPassed = !in_array(false, $checks, true);

        return [
            'all_passed' => $allPassed,
            'checks' => $checks,
        ];
    }

    /**
     * Check if loan amount triggers CTR (>= PHP 500,000).
     */
    public function checkCtrThreshold(Loan $loan): bool
    {
        return $loan->principal_amount >= 500000;
    }

    // Private helpers

    private function generateTilaDisclosure(Loan $loan): TilaDisclosure
    {
        $monthsToMaturity = $this->getMonthsBetween($loan->loan_date, $loan->maturity_date);

        return TilaDisclosure::create([
            'loan_id' => $loan->loan_id,
            'cash_price' => $loan->principal_amount,
            'amount_financed' => $loan->principal_amount,
            'service_fee' => $loan->service_charge,
            'total_finance_charge' => $loan->total_finance_charge,
            'effective_interest_rate' => $loan->effective_interest_rate,
            'maturity_date' => $loan->maturity_date,
            'grace_period_terms' => "Grace period of {$loan->grace_period_days} days after maturity. Post-maturity interest applies.",
            'consequences_non_redemption' => 'If the item is not redeemed within the grace period, it will be sold at public auction. Surplus proceeds, if any, are claimable within 1 year from auction date.',
            'generated_at' => now(),
            'acknowledged_by_pawner' => false,
        ]);
    }

    private function generateContract(Loan $loan, string $createdBy): Contract
    {
        return Contract::create([
            'loan_id' => $loan->loan_id,
            'contract_number' => $loan->ticket_number,
            'contract_type' => $loan->parent_loan_id ? 'RENEWAL' : 'ORIGINAL',
            'parent_contract_id' => $loan->parent_loan_id
                ? Contract::where('loan_id', $loan->parent_loan_id)->first()?->contract_id
                : null,
            'terms_summary' => [
                'principal' => $loan->principal_amount,
                'interest_rate_monthly' => $loan->interest_rate_monthly,
                'service_charge' => $loan->service_charge,
                'maturity_date' => $loan->maturity_date->toDateString(),
                'grace_period_days' => $loan->grace_period_days,
                'item_description' => $loan->item_description,
                'appraised_value' => $loan->appraised_value,
            ],
            'status' => 'ACTIVE',
            'generated_date' => now(),
            'reprint_count' => 0,
            'created_by' => $createdBy,
        ]);
    }

    private function createInventoryRecord(Loan $loan): InventoryItem
    {
        return InventoryItem::create([
            'loan_id' => $loan->loan_id,
            'branch_id' => $loan->branch_id,
            'storage_location' => $loan->item_storage_location ?? 'VAULT-DEFAULT',
            'intake_date' => now(),
            'intake_condition' => $loan->item_condition ?? 'GOOD',
            'is_insured' => true,
            'status' => 'IN_STORAGE',
        ]);
    }

    private function getMonthsBetween(string $from, string $to): int
    {
        $start = new \DateTime($from);
        $end = new \DateTime($to);
        $diff = $start->diff($end);
        return ($diff->y * 12) + $diff->m + ($diff->d > 0 ? 1 : 0);
    }
}
