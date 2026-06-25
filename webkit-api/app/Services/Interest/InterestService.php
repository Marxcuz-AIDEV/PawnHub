<?php

namespace App\Services\Interest;

use App\Models\InterestAccrual;
use App\Models\Loan;
use Illuminate\Support\Carbon;

class InterestService
{
    /**
     * Get real-time redemption amount breakdown for a loan.
     */
    public function getRedemptionAmount(string $loanId): array
    {
        $loan = Loan::findOrFail($loanId);
        $today = Carbon::today();
        $loanDate = Carbon::parse($loan->loan_date);
        $maturityDate = Carbon::parse($loan->maturity_date);

        $principal = (float) $loan->principal_amount;
        $monthlyRate = (float) $loan->interest_rate_monthly;

        // Regular interest (loan date to maturity or today, whichever is earlier)
        $endDate = $today->lt($maturityDate) ? $today : $maturityDate;
        $monthsElapsed = $this->getMonthsElapsed($loanDate, $endDate);
        $regularInterest = round($principal * $monthlyRate * $monthsElapsed, 2);

        // Post-maturity interest (if past maturity)
        $graceInterest = 0;
        $liquidatedDamages = 0;

        if ($today->gt($maturityDate)) {
            $baseForGrace = $principal + $regularInterest;
            $graceMonths = $this->getMonthsElapsed($maturityDate, $today);

            // Grace interest: (principal + accrued) × rate × months
            $graceInterest = round($baseForGrace * $monthlyRate * $graceMonths, 2);

            // Liquidated damages: 2% per month of principal
            $liquidatedDamages = round($principal * 0.02 * $graceMonths, 2);
        }

        $totalRedemption = $principal + $regularInterest + $graceInterest + $liquidatedDamages;

        return [
            'loan_id' => $loanId,
            'ticket_number' => $loan->ticket_number,
            'computation_date' => $today->toDateString(),
            'status' => $loan->status,
            'breakdown' => [
                'principal' => $principal,
                'regular_interest' => $regularInterest,
                'grace_interest' => $graceInterest,
                'liquidated_damages' => $liquidatedDamages,
                'total_redemption' => round($totalRedemption, 2),
            ],
            'details' => [
                'monthly_rate' => $monthlyRate,
                'months_regular' => $monthsElapsed,
                'months_grace' => $today->gt($maturityDate) ? $this->getMonthsElapsed($maturityDate, $today) : 0,
                'loan_date' => $loan->loan_date,
                'maturity_date' => $loan->maturity_date,
                'is_past_maturity' => $today->gt($maturityDate),
            ],
        ];
    }

    /**
     * Compute and store regular monthly interest accrual for a loan.
     */
    public function computeRegularInterest(Loan $loan): ?InterestAccrual
    {
        $today = Carbon::today();
        $loanDate = Carbon::parse($loan->loan_date);
        $maturityDate = Carbon::parse($loan->maturity_date);

        // Only compute for ACTIVE loans before maturity
        if ($loan->status !== 'ACTIVE' || $today->gt($maturityDate)) {
            return null;
        }

        // Determine current period
        $monthsElapsed = $this->getMonthsElapsed($loanDate, $today);
        $periodStart = $loanDate->copy()->addMonths($monthsElapsed - 1);
        $periodEnd = $loanDate->copy()->addMonths($monthsElapsed);

        // Check if accrual already exists for this period
        $existing = InterestAccrual::where('loan_id', $loan->loan_id)
            ->where('period_start', $periodStart->toDateString())
            ->where('accrual_type', 'REGULAR')
            ->exists();

        if ($existing) {
            return null; // Idempotent — already computed
        }

        $principal = (float) $loan->principal_amount;
        $rate = (float) $loan->interest_rate_monthly;
        $interestAmount = round($principal * $rate, 2);

        // Get cumulative
        $previousCumulative = InterestAccrual::where('loan_id', $loan->loan_id)
            ->where('accrual_type', 'REGULAR')
            ->sum('interest_amount');

        $cumulative = $previousCumulative + $interestAmount;

        return InterestAccrual::create([
            'loan_id' => $loan->loan_id,
            'accrual_date' => $today,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'accrual_type' => 'REGULAR',
            'base_amount' => $principal,
            'rate_applied' => $rate,
            'interest_amount' => $interestAmount,
            'cumulative_interest' => $cumulative,
            'created_at' => now(),
        ]);
    }

    /**
     * Compute post-maturity interest for grace period.
     */
    public function computePostMaturityInterest(Loan $loan): ?InterestAccrual
    {
        $today = Carbon::today();
        $maturityDate = Carbon::parse($loan->maturity_date);

        if (!in_array($loan->status, ['MATURED', 'GRACE']) || $today->lte($maturityDate)) {
            return null;
        }

        $graceMonths = $this->getMonthsElapsed($maturityDate, $today);
        $periodStart = $maturityDate->copy()->addMonths($graceMonths - 1);
        $periodEnd = $maturityDate->copy()->addMonths($graceMonths);

        $existing = InterestAccrual::where('loan_id', $loan->loan_id)
            ->where('period_start', $periodStart->toDateString())
            ->where('accrual_type', 'POST_MATURITY')
            ->exists();

        if ($existing) return null;

        $principal = (float) $loan->principal_amount;
        $rate = (float) $loan->interest_rate_monthly;

        // Base = principal + accrued regular interest at maturity
        $regularInterestAtMaturity = InterestAccrual::where('loan_id', $loan->loan_id)
            ->where('accrual_type', 'REGULAR')
            ->sum('interest_amount');

        $base = $principal + $regularInterestAtMaturity;
        $interestAmount = round($base * $rate, 2);

        $previousCumulative = InterestAccrual::where('loan_id', $loan->loan_id)
            ->sum('interest_amount');

        return InterestAccrual::create([
            'loan_id' => $loan->loan_id,
            'accrual_date' => $today,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'accrual_type' => 'POST_MATURITY',
            'base_amount' => $base,
            'rate_applied' => $rate,
            'interest_amount' => $interestAmount,
            'cumulative_interest' => $previousCumulative + $interestAmount,
            'created_at' => now(),
        ]);
    }

    /**
     * Compute liquidated damages (2% per month of principal).
     */
    public function computeLiquidatedDamages(Loan $loan): ?InterestAccrual
    {
        $today = Carbon::today();
        $maturityDate = Carbon::parse($loan->maturity_date);

        if (!in_array($loan->status, ['MATURED', 'GRACE']) || $today->lte($maturityDate)) {
            return null;
        }

        $graceMonths = $this->getMonthsElapsed($maturityDate, $today);
        $periodStart = $maturityDate->copy()->addMonths($graceMonths - 1);

        $existing = InterestAccrual::where('loan_id', $loan->loan_id)
            ->where('period_start', $periodStart->toDateString())
            ->where('accrual_type', 'LIQUIDATED_DAMAGES')
            ->exists();

        if ($existing) return null;

        $principal = (float) $loan->principal_amount;
        $damagesAmount = round($principal * 0.02, 2);

        $previousCumulative = InterestAccrual::where('loan_id', $loan->loan_id)
            ->sum('interest_amount');

        return InterestAccrual::create([
            'loan_id' => $loan->loan_id,
            'accrual_date' => $today,
            'period_start' => $periodStart,
            'period_end' => $maturityDate->copy()->addMonths($graceMonths),
            'accrual_type' => 'LIQUIDATED_DAMAGES',
            'base_amount' => $principal,
            'rate_applied' => 0.02,
            'interest_amount' => $damagesAmount,
            'cumulative_interest' => $previousCumulative + $damagesAmount,
            'created_at' => now(),
        ]);
    }

    /**
     * Daily scheduled job: compute all pending accruals.
     */
    public function runDailyAccruals(): array
    {
        $processed = ['regular' => 0, 'post_maturity' => 0, 'liquidated_damages' => 0];

        // Active loans: regular interest
        $activeLoans = Loan::where('status', 'ACTIVE')->get();
        foreach ($activeLoans as $loan) {
            if ($this->computeRegularInterest($loan)) $processed['regular']++;
        }

        // Matured/Grace loans: post-maturity + liquidated damages
        $graceLoans = Loan::whereIn('status', ['MATURED', 'GRACE'])->get();
        foreach ($graceLoans as $loan) {
            if ($this->computePostMaturityInterest($loan)) $processed['post_maturity']++;
            if ($this->computeLiquidatedDamages($loan)) $processed['liquidated_damages']++;
        }

        return $processed;
    }

    /**
     * Calculate months elapsed (partial months count as 1).
     */
    private function getMonthsElapsed(Carbon $from, Carbon $to): int
    {
        $diff = $from->diff($to);
        $months = ($diff->y * 12) + $diff->m;
        if ($diff->d > 0) $months++;
        return max($months, 0);
    }
}
