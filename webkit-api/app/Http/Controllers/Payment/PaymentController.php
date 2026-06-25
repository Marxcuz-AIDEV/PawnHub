<?php

namespace App\Http\Controllers\Payment;

use App\Enums\ApiErrorCode;
use App\Http\Controllers\ApiController;
use App\Services\Payment\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends ApiController
{
    public function __construct(
        private readonly PaymentService $paymentService
    ) {}

    public function redeem(Request $request, string $loanId): JsonResponse
    {
        $request->validate([
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|in:CASH,CHECK,BANK_TRANSFER,GCASH,MAYA',
            'reference_number' => 'nullable|string|max:50',
            'pawn_ticket_presented' => 'required|boolean',
        ]);

        $employee = $request->user();
        $result = $this->paymentService->processRedemption($loanId, $request->all(), $employee->employee_id);

        if (!$result['success']) {
            $status = isset($result['is_duplicate']) && $result['is_duplicate'] ? 409 : 422;
            return $this->error(ApiErrorCode::VALIDATION_ERROR, $result['error'], $status);
        }

        return $this->success($result, 'Redemption processed successfully');
    }

    public function renew(Request $request, string $loanId): JsonResponse
    {
        $request->validate([
            'interest_payment' => 'nullable|numeric|min:0',
            'payment_method' => 'required|string|in:CASH,CHECK,BANK_TRANSFER,GCASH,MAYA',
            'new_loan_data' => 'required|array',
            'new_loan_data.principal_amount' => 'required|numeric|min:1',
            'new_loan_data.interest_rate_monthly' => 'required|numeric',
            'new_loan_data.loan_date' => 'required|date',
            'new_loan_data.maturity_date' => 'required|date|after:new_loan_data.loan_date',
            'new_loan_data.appraised_value' => 'required|numeric|min:1',
        ]);

        $employee = $request->user();
        $result = $this->paymentService->processRenewal($loanId, $request->all(), $employee->employee_id);

        if (!$result['success']) {
            return $this->error(ApiErrorCode::VALIDATION_ERROR, $result['error'], 422);
        }

        return $this->success($result, 'Loan renewed successfully', 201);
    }

    public function partialPayment(Request $request, string $loanId): JsonResponse
    {
        $request->validate([
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|in:CASH,CHECK,BANK_TRANSFER,GCASH,MAYA',
            'reference_number' => 'nullable|string|max:50',
            'pawn_ticket_presented' => 'nullable|boolean',
        ]);

        $employee = $request->user();
        $result = $this->paymentService->processPartialPayment($loanId, $request->all(), $employee->employee_id);

        if (!$result['success']) {
            return $this->error(ApiErrorCode::VALIDATION_ERROR, $result['error'], 422);
        }

        return $this->success($result, 'Partial payment processed');
    }

    public function checkDuplicate(string $loanId): JsonResponse
    {
        $result = $this->paymentService->checkDuplicate($loanId);
        return $this->success($result);
    }
}
