export interface Loan {
  loan_id: string
  ticket_number: string
  customer_id: string
  branch_id: string
  appraiser_id: string
  teller_id: string
  parent_loan_id: string | null
  item_description: string
  item_category: string
  item_serial_number: string | null
  item_karat: number | null
  item_weight_grams: number | null
  item_brand: string | null
  item_model: string | null
  item_condition: string | null
  item_photo_path: string
  appraised_value: number
  principal_amount: number
  interest_rate_monthly: number
  service_charge: number
  total_finance_charge: number
  effective_interest_rate: number
  loan_date: string
  maturity_date: string
  grace_period_days: number
  expiry_date: string
  is_fast_obsolescence: boolean
  status: LoanStatus
  ownership_declared: boolean
  tila_disclosure_signed: boolean
  customer?: { full_name: string; customer_id: string }
  branch?: { branch_name: string }
}

export type LoanStatus =
  | 'ACTIVE'
  | 'MATURED'
  | 'GRACE'
  | 'FOR_AUCTION'
  | 'AUCTIONED'
  | 'REDEEMED'
  | 'RENEWED'
  | 'CANCELLED'

export const ITEM_CATEGORIES = [
  { value: 'JEWELRY_GOLD', label: 'Jewelry - Gold' },
  { value: 'JEWELRY_SILVER', label: 'Jewelry - Silver' },
  { value: 'JEWELRY_OTHER', label: 'Jewelry - Other' },
  { value: 'ELECTRONICS_PHONE', label: 'Electronics - Phone', fastObsolescence: true },
  { value: 'ELECTRONICS_LAPTOP', label: 'Electronics - Laptop', fastObsolescence: true },
  { value: 'ELECTRONICS_OTHER', label: 'Electronics - Other', fastObsolescence: true },
  { value: 'APPLIANCE', label: 'Appliance' },
  { value: 'WATCH', label: 'Watch' },
  { value: 'BAG', label: 'Bag' },
  { value: 'MUSICAL_INSTRUMENT', label: 'Musical Instrument' },
  { value: 'OTHER', label: 'Other' },
]

export const ITEM_CONDITIONS = [
  { value: 'EXCELLENT', label: 'Excellent' },
  { value: 'GOOD', label: 'Good' },
  { value: 'FAIR', label: 'Fair' },
  { value: 'POOR', label: 'Poor' },
]

export interface LoanPrerequisites {
  all_passed: boolean
  checks: {
    kyc_verified: boolean
    sanctions_clear: boolean
    ownership_declared: boolean
    tila_signed: boolean
    service_charge_valid: boolean
    item_photo_uploaded: boolean
  }
}

export interface RateResult {
  monthly_rate: number | null
  effective_annual_rate: number | null
  service_charge: number
}
