export interface Customer {
  customer_id: string
  first_name: string
  middle_name: string | null
  last_name: string
  suffix: string | null
  full_name: string
  date_of_birth: string
  place_of_birth: string
  nationality: string
  gender: string | null
  address: string
  nature_of_work: string
  contact_number: string
  email: string | null
  kyc_verified: boolean
  kyc_verified_date: string | null
  kyc_next_update: string | null
  sanctions_status: 'CLEAR' | 'FLAGGED' | 'BLOCKED'
  risk_rating: 'LOW' | 'MEDIUM' | 'HIGH' | null
  is_active: boolean
  retention_expiry: string
  created_at: string
  ids?: CustomerIdRecord[]
  loans?: LoanSummary[]
}

export interface CustomerSearchResult {
  customer_id: string
  first_name: string
  last_name: string
  full_name: string
  contact_number: string
  kyc_verified: boolean
  sanctions_status: string
}

export interface CustomerIdRecord {
  customer_id_record_id: string
  id_type: string
  id_expiry_date: string | null
  is_primary: boolean
  verified: boolean
  verified_date: string | null
}

export interface LoanSummary {
  loan_id: string
  ticket_number: string
  principal_amount: number
  status: string
  loan_date: string
}

export interface Pagination {
  current_page: number
  per_page: number
  total: number
  last_page: number
}

export const ID_TYPES = [
  { value: 'PASSPORT', label: 'Passport' },
  { value: 'DRIVERS_LICENSE', label: "Driver's License" },
  { value: 'PRC', label: 'PRC ID' },
  { value: 'POSTAL', label: 'Postal ID' },
  { value: 'VOTERS', label: "Voter's ID" },
  { value: 'SSS', label: 'SSS ID' },
  { value: 'GSIS', label: 'GSIS ID' },
  { value: 'PHILHEALTH', label: 'PhilHealth ID' },
  { value: 'TIN', label: 'TIN ID' },
  { value: 'NATIONAL_ID', label: 'Philippine National ID' },
  { value: 'OTHER', label: 'Other Government ID' },
]
