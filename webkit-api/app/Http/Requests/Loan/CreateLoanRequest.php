<?php

namespace App\Http\Requests\Loan;

use Illuminate\Foundation\Http\FormRequest;

class CreateLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'uuid', 'exists:customers,customer_id'],
            'branch_id' => ['required', 'uuid', 'exists:branches,branch_id'],
            'appraiser_id' => ['required', 'uuid', 'exists:employees,employee_id'],
            'parent_loan_id' => ['nullable', 'uuid', 'exists:loans,loan_id'],

            // Item details
            'item_description' => ['required', 'string'],
            'item_category' => ['required', 'string', 'in:JEWELRY_GOLD,JEWELRY_SILVER,JEWELRY_OTHER,ELECTRONICS_PHONE,ELECTRONICS_LAPTOP,ELECTRONICS_OTHER,APPLIANCE,WATCH,BAG,MUSICAL_INSTRUMENT,OTHER'],
            'item_serial_number' => ['nullable', 'string', 'max:100'],
            'item_karat' => ['nullable', 'numeric', 'min:0.01'],
            'item_weight_grams' => ['nullable', 'numeric', 'min:0.001'],
            'item_brand' => ['nullable', 'string', 'max:100'],
            'item_model' => ['nullable', 'string', 'max:100'],
            'item_condition' => ['nullable', 'string', 'in:EXCELLENT,GOOD,FAIR,POOR'],
            'item_photo_path' => ['required', 'string'],
            'assay_result' => ['nullable', 'string'],

            // Financial
            'appraised_value' => ['required', 'numeric', 'min:1'],
            'principal_amount' => ['required', 'numeric', 'min:1'],
            'interest_rate_monthly' => ['required', 'numeric', 'min:0.0001'],

            // Dates
            'loan_date' => ['required', 'date'],
            'maturity_date' => ['required', 'date', 'after:loan_date'],
            'grace_period_days' => ['nullable', 'integer', 'min:30'],

            // Compliance
            'ownership_declared' => ['required', 'boolean', 'accepted'],
            'is_fast_obsolescence' => ['nullable', 'boolean'],

            // Storage
            'storage_location' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'ownership_declared.accepted' => 'Ownership declaration is required (Article 2085, Civil Code).',
            'grace_period_days.min' => 'Grace period must be at least 30 days (BSP Circular 938).',
            'maturity_date.after' => 'Maturity date must be after loan date.',
        ];
    }
}
