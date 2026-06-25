<?php

namespace App\Http\Controllers\Customer;

use App\Enums\ApiErrorCode;
use App\Http\Controllers\ApiController;
use App\Http\Requests\Customer\CreateCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Services\Compliance\SanctionsService;
use App\Services\Customer\CustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends ApiController
{
    public function __construct(
        private readonly CustomerService $customerService,
        private readonly SanctionsService $sanctionsService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = $request->input('search', '');
        $perPage = $request->input('per_page', 15);

        $customers = $this->customerService->search($query, $perPage);

        return $this->paginated(
            $customers->items(),
            [
                'current_page' => $customers->currentPage(),
                'per_page' => $customers->perPage(),
                'total' => $customers->total(),
                'last_page' => $customers->lastPage(),
            ]
        );
    }

    public function store(CreateCustomerRequest $request): JsonResponse
    {
        $employee = $request->user();

        $customer = $this->customerService->create(
            $request->validated(),
            $employee->employee_id
        );

        // Auto-screen against sanctions lists
        $screening = $this->sanctionsService->screenCustomer(
            $customer->customer_id,
            'ONBOARDING'
        );

        return $this->success([
            'customer' => $customer,
            'sanctions_screening' => [
                'result' => $screening->result,
                'lists_checked' => $screening->lists_checked,
            ],
        ], 'Customer registered successfully', 201);
    }

    public function show(string $customerId): JsonResponse
    {
        $customer = $this->customerService->getProfile($customerId);
        return $this->success($customer);
    }

    public function update(UpdateCustomerRequest $request, string $customerId): JsonResponse
    {
        $customer = $this->customerService->update($customerId, $request->validated());
        return $this->success($customer, 'Customer updated successfully');
    }

    public function verifyKyc(Request $request, string $customerId): JsonResponse
    {
        $employee = $request->user();
        $customer = $this->customerService->verifyKyc($customerId, $employee->employee_id);

        return $this->success($customer, 'KYC verified successfully');
    }

    public function canTransact(string $customerId): JsonResponse
    {
        $result = $this->customerService->canTransact($customerId);
        return $this->success($result);
    }

    public function expiringKyc(Request $request): JsonResponse
    {
        $days = $request->input('days', 30);
        $customers = $this->customerService->getExpiringKyc($days);
        return $this->success($customers);
    }

    public function addId(Request $request, string $customerId): JsonResponse
    {
        $request->validate([
            'id_type' => 'required|string|in:PASSPORT,DRIVERS_LICENSE,PRC,POSTAL,VOTERS,SSS,GSIS,PHILHEALTH,TIN,NATIONAL_ID,OTHER',
            'id_number' => 'required|string|max:50',
            'id_expiry_date' => 'nullable|date',
            'id_document_front' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'id_document_back' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'is_primary' => 'boolean',
        ]);

        // Store files encrypted
        $frontPath = $request->file('id_document_front')->store(
            "customers/{$customerId}/ids",
            's3'
        );

        $backPath = null;
        if ($request->hasFile('id_document_back')) {
            $backPath = $request->file('id_document_back')->store(
                "customers/{$customerId}/ids",
                's3'
            );
        }

        $record = $this->customerService->addId($customerId, [
            'id_type' => $request->input('id_type'),
            'id_number' => $request->input('id_number'),
            'id_expiry_date' => $request->input('id_expiry_date'),
            'id_document_front_path' => $frontPath,
            'id_document_back_path' => $backPath,
            'is_primary' => $request->input('is_primary', false),
        ]);

        return $this->success($record, 'ID document added successfully', 201);
    }

    public function screenSanctions(string $customerId): JsonResponse
    {
        $screening = $this->sanctionsService->screenCustomer($customerId, 'MANUAL');
        return $this->success($screening, 'Sanctions screening completed');
    }
}
