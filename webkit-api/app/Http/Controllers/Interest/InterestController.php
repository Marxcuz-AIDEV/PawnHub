<?php

namespace App\Http\Controllers\Interest;

use App\Http\Controllers\ApiController;
use App\Services\Interest\InterestService;
use Illuminate\Http\JsonResponse;

class InterestController extends ApiController
{
    public function __construct(
        private readonly InterestService $interestService
    ) {}

    /**
     * Get real-time redemption amount for a loan.
     */
    public function redemptionAmount(string $loanId): JsonResponse
    {
        $breakdown = $this->interestService->getRedemptionAmount($loanId);
        return $this->success($breakdown);
    }
}
