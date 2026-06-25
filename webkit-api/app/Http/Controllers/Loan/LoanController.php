<?php

namespace App\Http\Controllers\Loan;

use App\Enums\ApiErrorCode;
use App\Http\Controllers\ApiController;
use App\Http\Requests\Loan\CreateLoanRequest;
use App\Services\Loan\LoanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoanController extends ApiController
{
    public function __construct(
        private readonly LoanService $loanService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'branch_id', 'customer_id', 'ticket_number', 'date_from', 'date_to', 'item_category']);
        $perPage = $request->input('per_page', 15);

        $loans = $this->loanService->search($filters, $perPage);

        return $this->paginated(
            $loans->items(),
            [
                'current_page' => $loans->currentPage(),
                'per_page' => $loans->perPage(),
                'total' => $loans->total(),
                'last_page' => $loans->lastPage(),
            ]
        );
    }

    public function store(CreateLoanRequest $request): JsonResponse
    {
        try {
            $employee = $request->user();

            $loan = $this->loanService->create(
                $request->validated(),
                $employee->employee_id
            );

            // Check CTR threshold
            $ctrTriggered = $this->loanService->checkCtrThreshold($loan);

            return $this->success([
                'loan' => $loan,
                'ctr_triggered' => $ctrTriggered,
                'ctr_message' => $ctrTriggered
                    ? 'Transaction exceeds PHP 500,000. CTR must be filed within 5 working days.'
                    : null,
            ], 'Loan created successfully', 201);
        } catch (\Exception $e) {
            return $this->error(
                ApiErrorCode::VALIDATION_ERROR,
                $e->getMessage(),
                422
            );
        }
    }

    public function show(string $loanId): JsonResponse
    {
        $loan = $this->loanService->getById($loanId);
        return $this->success($loan);
    }

    public function showByTicket(string $ticketNumber): JsonResponse
    {
        try {
            $loan = $this->loanService->getByTicket($ticketNumber);
            return $this->success($loan);
        } catch (\Exception $e) {
            return $this->error(ApiErrorCode::RESOURCE_NOT_FOUND, 'Loan not found', 404);
        }
    }

    public function validatePrerequisites(Request $request): JsonResponse
    {
        $result = $this->loanService->validatePrerequisites($request->all());
        return $this->success($result);
    }

    public function getApplicableRate(Request $request): JsonResponse
    {
        $request->validate([
            'branch_id' => 'required|uuid',
            'item_category' => 'required|string',
            'principal_amount' => 'required|numeric|min:1',
        ]);

        $rate = $this->loanService->getApplicableRate(
            $request->input('branch_id'),
            $request->input('item_category'),
            $request->input('principal_amount')
        );

        return $this->success([
            'monthly_rate' => $rate,
            'effective_annual_rate' => $rate ? $this->loanService->calculateEffectiveRate($rate) : null,
            'service_charge' => $this->loanService->calculateServiceCharge($request->input('principal_amount')),
        ]);
    }

    public function acknowledgeTila(string $loanId): JsonResponse
    {
        $loan = $this->loanService->getById($loanId);

        if ($loan->tilaDisclosure) {
            $loan->tilaDisclosure->update([
                'acknowledged_by_pawner' => true,
                'acknowledged_at' => now(),
            ]);
            $loan->update([
                'tila_disclosure_signed' => true,
                'tila_disclosure_date' => now(),
            ]);
        }

        return $this->success($loan->fresh(), 'TILA disclosure acknowledged');
    }
}
