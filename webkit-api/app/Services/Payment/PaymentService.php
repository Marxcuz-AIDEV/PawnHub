<?php

namespace App\Services\Payment;

use App\Models\Loan;
use App\Models\Payment;
use App\Services\Interest\InterestService;
use App\Services\Loan\LoanService;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        private readonly InterestService $interestService,
        private readonly LoanService $loanService
    ) {}

    /**
     * Process full redemption payment.
     */
    public function processRedemption(string $loanId, array $paymentData, string $processedBy): array
    {
        $loan = Loan::findOrFail($loanId);

        // Check if already redeemed (duplicate prevention)
        if ($loan->status === 'REDEEMED') {
            return [
                'success' => false,
                'error' => 'Loan already redeemed on ' . $loan->updated_at->toDateString(),
                'is_duplicate' => true,
            ];
        }

        // Check if auctioned (cannot redeem)
        if ($loan->status === 'AUCTIONED') {
            return [
                'success' => false,
                'error' => 'Cannot redeem — item has been auctioned.',
            ];
        }

        // Get current redemption amount
        $redemption = $this->interestService->getRedemptionAmount($loanId);
        $amountDue = $redemption['breakdown']['total_redemption'];
        $amountPaid = (float) $paymentData['amount_paid'];

        // Overpayment detection
        $overpayment = null;
        $isFlaggedOverpayment = false;
        if ($amountPaid > $amountDue) {
            $overpayment = round($amountPaid - $amountDue, 2);
            $isFlaggedOverpayment = true;
        }

        return DB::transaction(function () use ($loan, $paymentData, $processedBy, $amountDue, $amountPaid, $overpayment, $isFlaggedOverpayment) {
            // Create payment record
            $payment = Payment::create([
                'loan_id' => $loan->loan_id,
                'customer_id' => $loan->customer_id,
                'payment_type' => 'REDEMPTION',
                'amount_due' => $amountDue,
                'amount_paid' => $amountPaid,
                'overpayment_amount' => $overpayment,
                'payment_method' => $paymentData['payment_method'],
                'reference_number' => $paymentData['reference_number'] ?? null,
                'pawn_ticket_presented' => $paymentData['pawn_ticket_presented'] ?? false,
                'processed_by' => $processedBy,
                'payment_date' => now(),
                'is_flagged_overpayment' => $isFlaggedOverpayment,
                'is_flagged_duplicate' => false,
                'created_at' => now(),
            ]);

            // Transition loan status to REDEEMED
            $this->loanService->transitionStatus($loan->loan_id, 'REDEEMED', $processedBy, 'Full redemption payment received');

            // Release item from inventory
            if ($loan->inventory) {
                $loan->inventory->update([
                    'status' => 'RELEASED_REDEEMED',
                    'released_date' => now(),
                    'release_reason' => 'REDEEMED',
                ]);
            }

            // Update contract status
            if ($loan->contract) {
                $loan->contract->update(['status' => 'FULFILLED']);
            }

            return [
                'success' => true,
                'payment' => $payment,
                'overpayment_warning' => $isFlaggedOverpayment ? "Overpayment of ₱{$overpayment} detected (solutio indebiti)." : null,
                'redemption_breakdown' => $this->interestService->getRedemptionAmount($loan->loan_id),
            ];
        });
    }

    /**
     * Process loan renewal.
     */
    public function processRenewal(string $loanId, array $renewalData, string $processedBy): array
    {
        $loan = Loan::findOrFail($loanId);

        if (!in_array($loan->status, ['ACTIVE', 'MATURED', 'GRACE'])) {
            return ['success' => false, 'error' => "Cannot renew loan with status: {$loan->status}"];
        }

        return DB::transaction(function () use ($loan, $renewalData, $processedBy) {
            // If interest payment required, create payment record
            if (isset($renewalData['interest_payment']) && $renewalData['interest_payment'] > 0) {
                Payment::create([
                    'loan_id' => $loan->loan_id,
                    'customer_id' => $loan->customer_id,
                    'payment_type' => 'RENEWAL',
                    'amount_due' => $renewalData['interest_payment'],
                    'amount_paid' => $renewalData['interest_payment'],
                    'payment_method' => $renewalData['payment_method'] ?? 'CASH',
                    'pawn_ticket_presented' => true,
                    'processed_by' => $processedBy,
                    'payment_date' => now(),
                    'is_flagged_overpayment' => false,
                    'is_flagged_duplicate' => false,
                    'created_at' => now(),
                ]);
            }

            // Transition original to RENEWED
            $this->loanService->transitionStatus($loan->loan_id, 'RENEWED', $processedBy, 'Loan renewed');

            // Update original contract
            if ($loan->contract) {
                $loan->contract->update(['status' => 'RENEWED']);
            }

            // Create new loan (renewal) via LoanService
            $newLoanData = array_merge($renewalData['new_loan_data'], [
                'parent_loan_id' => $loan->loan_id,
                'customer_id' => $loan->customer_id,
                'branch_id' => $loan->branch_id,
                'appraiser_id' => $loan->appraiser_id,
                'item_description' => $loan->item_description,
                'item_category' => $loan->item_category,
                'item_serial_number' => $loan->item_serial_number,
                'item_karat' => $loan->item_karat,
                'item_weight_grams' => $loan->item_weight_grams,
                'item_brand' => $loan->item_brand,
                'item_model' => $loan->item_model,
                'item_condition' => $loan->item_condition,
                'item_photo_path' => $loan->item_photo_path,
                'ownership_declared' => true,
                'storage_location' => $loan->item_storage_location,
            ]);

            $newLoan = $this->loanService->create($newLoanData, $processedBy);

            return [
                'success' => true,
                'original_loan' => $loan->fresh(),
                'new_loan' => $newLoan,
            ];
        });
    }

    /**
     * Process partial payment.
     */
    public function processPartialPayment(string $loanId, array $paymentData, string $processedBy): array
    {
        $loan = Loan::with('branch')->findOrFail($loanId);

        // Check branch policy
        $policy = \App\Models\BranchPolicy::where('branch_id', $loan->branch_id)->first();

        if (!$policy || !$policy->partial_payment_allowed) {
            return ['success' => false, 'error' => 'Partial payments are not allowed for this branch.'];
        }

        $amountPaid = (float) $paymentData['amount_paid'];

        if ($policy->partial_payment_minimum && $amountPaid < $policy->partial_payment_minimum) {
            return ['success' => false, 'error' => "Minimum partial payment is ₱{$policy->partial_payment_minimum}"];
        }

        return DB::transaction(function () use ($loan, $paymentData, $processedBy, $amountPaid, $policy) {
            $redemption = $this->interestService->getRedemptionAmount($loan->loan_id);

            $payment = Payment::create([
                'loan_id' => $loan->loan_id,
                'customer_id' => $loan->customer_id,
                'payment_type' => 'PARTIAL',
                'amount_due' => $redemption['breakdown']['total_redemption'],
                'amount_paid' => $amountPaid,
                'payment_method' => $paymentData['payment_method'],
                'reference_number' => $paymentData['reference_number'] ?? null,
                'pawn_ticket_presented' => $paymentData['pawn_ticket_presented'] ?? false,
                'processed_by' => $processedBy,
                'payment_date' => now(),
                'is_flagged_overpayment' => false,
                'is_flagged_duplicate' => false,
                'created_at' => now(),
            ]);

            // Extend maturity if policy allows
            if ($policy->partial_payment_extends_maturity) {
                $newMaturity = Carbon::parse($loan->maturity_date)->addDays(30);
                $loan->update([
                    'maturity_date' => $newMaturity,
                    'expiry_date' => $newMaturity->copy()->addDays($loan->grace_period_days),
                ]);
            }

            return [
                'success' => true,
                'payment' => $payment,
                'remaining_balance' => $redemption['breakdown']['total_redemption'] - $amountPaid,
                'maturity_extended' => $policy->partial_payment_extends_maturity,
            ];
        });
    }

    /**
     * Check for duplicate payment (loan already redeemed).
     */
    public function checkDuplicate(string $loanId): array
    {
        $loan = Loan::findOrFail($loanId);

        if ($loan->status === 'REDEEMED') {
            return ['is_duplicate' => true, 'message' => "Loan already redeemed on {$loan->updated_at->toDateString()}"];
        }

        if ($loan->status === 'AUCTIONED') {
            return ['is_duplicate' => false, 'blocked' => true, 'message' => 'Item already auctioned — payment not accepted.'];
        }

        return ['is_duplicate' => false, 'blocked' => false, 'message' => 'OK'];
    }
}
