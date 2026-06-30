// Mock data for all modules — used when backend is not available

export const mockBranches = [
  {
    branch_id: 'branch-001',
    branch_name: 'Main Branch - Manila',
    branch_code: 'MNL',
    address: '123 Rizal Avenue, Sta. Cruz, Manila',
    city_municipality: 'Manila',
    province: 'Metro Manila',
    contact_number: '+63-2-8123-4567',
    bsp_license_number: 'BSP-PW-2024-001',
    bsp_license_expiry: '2027-12-31',
    is_active: true,
    total_loans: 3,
    total_customers: 3,
    operating_hours: { open: '08:00', close: '17:00', lunch_start: '12:00', lunch_end: '13:00' },
    operating_days: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'], // Closed Sunday
  },
  {
    branch_id: 'branch-002',
    branch_name: 'Quezon City Branch',
    branch_code: 'QC',
    address: '456 Commonwealth Avenue, Quezon City',
    city_municipality: 'Quezon City',
    province: 'Metro Manila',
    contact_number: '+63-2-8987-6543',
    bsp_license_number: 'BSP-PW-2024-002',
    bsp_license_expiry: '2027-12-31',
    is_active: true,
    total_loans: 1,
    total_customers: 1,
    operating_hours: { open: '09:00', close: '18:00', lunch_start: '12:00', lunch_end: '13:00' },
    operating_days: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
  },
  {
    branch_id: 'branch-003',
    branch_name: 'Makati Branch',
    branch_code: 'MKT',
    address: '789 Ayala Avenue, Makati City',
    city_municipality: 'Makati',
    province: 'Metro Manila',
    contact_number: '+63-2-8555-1234',
    bsp_license_number: 'BSP-PW-2024-003',
    bsp_license_expiry: '2028-06-30',
    is_active: true,
    total_loans: 0,
    total_customers: 0,
    operating_hours: { open: '08:30', close: '17:30', lunch_start: '12:00', lunch_end: '13:00' },
    operating_days: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'], // Closed Sat & Sun
  },
]

export const mockCustomers = [
  {
    customer_id: 'cust-001',
    first_name: 'Juan',
    middle_name: 'Santos',
    last_name: 'Dela Cruz',
    suffix: null,
    full_name: 'Juan Santos Dela Cruz',
    date_of_birth: '1985-03-15',
    place_of_birth: 'Manila',
    nationality: 'Filipino',
    gender: 'MALE',
    address: '123 Rizal St, Brgy. San Antonio, Manila',
    nature_of_work: 'Business Owner',
    contact_number: '+63-917-123-4567',
    email: 'juan.delacruz@email.com',
    kyc_verified: true,
    kyc_verified_date: '2024-06-15T10:00:00Z',
    kyc_next_update: '2027-06-15',
    sanctions_status: 'CLEAR',
    risk_rating: 'LOW',
    is_active: true,
    retention_expiry: '2031-06-15',
    created_at: '2024-06-15T10:00:00Z',
    ids: [
      { customer_id_record_id: 'id-001', id_type: 'NATIONAL_ID', id_expiry_date: null, is_primary: true, verified: true, verified_date: '2024-06-15' },
      { customer_id_record_id: 'id-002', id_type: 'DRIVERS_LICENSE', id_expiry_date: '2028-03-15', is_primary: false, verified: true, verified_date: '2024-06-15' },
    ],
    loans: [
      { loan_id: 'loan-001', ticket_number: 'MNL-2026-000001', principal_amount: 15000, status: 'ACTIVE', loan_date: '2026-06-01' },
      { loan_id: 'loan-003', ticket_number: 'MNL-2026-000003', principal_amount: 8000, status: 'REDEEMED', loan_date: '2026-03-10' },
    ],
  },
  {
    customer_id: 'cust-002',
    first_name: 'Maria',
    middle_name: null,
    last_name: 'Garcia',
    suffix: null,
    full_name: 'Maria Garcia',
    date_of_birth: '1990-08-22',
    place_of_birth: 'Quezon City',
    nationality: 'Filipino',
    gender: 'FEMALE',
    address: '456 Mabini Ave, Brgy. Pinyahan, Quezon City',
    nature_of_work: 'Office Employee',
    contact_number: '+63-918-765-4321',
    email: 'maria.garcia@email.com',
    kyc_verified: true,
    kyc_verified_date: '2025-01-10T09:00:00Z',
    kyc_next_update: '2028-01-10',
    sanctions_status: 'CLEAR',
    risk_rating: 'LOW',
    is_active: true,
    retention_expiry: '2031-01-10',
    created_at: '2025-01-10T09:00:00Z',
    ids: [
      { customer_id_record_id: 'id-003', id_type: 'PASSPORT', id_expiry_date: '2030-08-22', is_primary: true, verified: true, verified_date: '2025-01-10' },
    ],
    loans: [
      { loan_id: 'loan-002', ticket_number: 'MNL-2026-000002', principal_amount: 25000, status: 'MATURED', loan_date: '2026-04-15' },
    ],
  },
  {
    customer_id: 'cust-003',
    first_name: 'Pedro',
    middle_name: 'Reyes',
    last_name: 'Santos',
    suffix: 'Jr',
    full_name: 'Pedro Reyes Santos Jr',
    date_of_birth: '1978-12-01',
    place_of_birth: 'Cebu City',
    nationality: 'Filipino',
    gender: 'MALE',
    address: '789 Osmena Blvd, Cebu City',
    nature_of_work: 'Taxi Driver',
    contact_number: '+63-920-111-2222',
    email: null,
    kyc_verified: false,
    kyc_verified_date: null,
    kyc_next_update: null,
    sanctions_status: 'CLEAR',
    risk_rating: null,
    is_active: true,
    retention_expiry: '2031-06-20',
    created_at: '2026-06-20T14:00:00Z',
    ids: [],
    loans: [],
  },
  {
    customer_id: 'cust-004',
    first_name: 'Ana',
    middle_name: 'Lim',
    last_name: 'Reyes',
    suffix: null,
    full_name: 'Ana Lim Reyes',
    date_of_birth: '1995-05-10',
    place_of_birth: 'Makati',
    nationality: 'Filipino',
    gender: 'FEMALE',
    address: '321 Ayala Ave, Makati City',
    nature_of_work: 'Freelancer',
    contact_number: '+63-919-333-4444',
    email: 'ana.reyes@email.com',
    kyc_verified: true,
    kyc_verified_date: '2025-11-05T08:30:00Z',
    kyc_next_update: '2028-11-05',
    sanctions_status: 'FLAGGED',
    risk_rating: 'MEDIUM',
    is_active: true,
    retention_expiry: '2031-11-05',
    created_at: '2025-11-05T08:30:00Z',
    ids: [
      { customer_id_record_id: 'id-004', id_type: 'SSS', id_expiry_date: null, is_primary: true, verified: true, verified_date: '2025-11-05' },
    ],
    loans: [
      { loan_id: 'loan-004', ticket_number: 'MNL-2026-000004', principal_amount: 50000, status: 'GRACE', loan_date: '2026-01-20' },
    ],
  },
  {
    customer_id: 'cust-005',
    first_name: 'Roberto',
    middle_name: 'Santiago',
    last_name: 'Villanueva',
    suffix: null,
    full_name: 'Roberto Santiago Villanueva',
    date_of_birth: '1982-07-18',
    place_of_birth: 'Pasig',
    nationality: 'Filipino',
    gender: 'MALE',
    address: '55 Ortigas Ave, Brgy. Rosario, Pasig City',
    nature_of_work: 'Construction Worker',
    contact_number: '+63-921-555-6666',
    email: 'roberto.v@email.com',
    kyc_verified: true,
    kyc_verified_date: '2025-09-20T11:00:00Z',
    kyc_next_update: '2028-09-20',
    sanctions_status: 'CLEAR',
    risk_rating: 'HIGH',
    is_active: true,
    retention_expiry: '2031-09-20',
    created_at: '2025-09-20T11:00:00Z',
    ids: [
      { customer_id_record_id: 'id-005', id_type: 'POSTAL', id_expiry_date: null, is_primary: true, verified: true, verified_date: '2025-09-20' },
    ],
    loans: [
      { loan_id: 'loan-005', ticket_number: 'MNL-2026-000005', principal_amount: 12000, status: 'ACTIVE', loan_date: '2026-05-10' },
      { loan_id: 'loan-006', ticket_number: 'MNL-2026-000006', principal_amount: 5000, status: 'REDEEMED', loan_date: '2026-02-01' },
    ],
  },
  {
    customer_id: 'cust-006',
    first_name: 'Carmen',
    middle_name: 'Torres',
    last_name: 'Mendoza',
    suffix: null,
    full_name: 'Carmen Torres Mendoza',
    date_of_birth: '1993-11-28',
    place_of_birth: 'Taguig',
    nationality: 'Filipino',
    gender: 'FEMALE',
    address: '88 BGC Lane, Fort Bonifacio, Taguig',
    nature_of_work: 'Nurse',
    contact_number: '+63-917-888-9999',
    email: 'carmen.mendoza@email.com',
    kyc_verified: true,
    kyc_verified_date: '2026-02-14T10:00:00Z',
    kyc_next_update: '2029-02-14',
    sanctions_status: 'CLEAR',
    risk_rating: 'LOW',
    is_active: true,
    retention_expiry: '2031-02-14',
    created_at: '2026-02-14T10:00:00Z',
    ids: [
      { customer_id_record_id: 'id-006', id_type: 'PRC', id_expiry_date: '2029-06-30', is_primary: true, verified: true, verified_date: '2026-02-14' },
    ],
    loans: [
      { loan_id: 'loan-007', ticket_number: 'QC-2026-000001', principal_amount: 35000, status: 'ACTIVE', loan_date: '2026-05-20' },
    ],
  },
  {
    customer_id: 'cust-007',
    first_name: 'Ricardo',
    middle_name: null,
    last_name: 'Aquino',
    suffix: null,
    full_name: 'Ricardo Aquino',
    date_of_birth: '1970-04-09',
    place_of_birth: 'Caloocan',
    nationality: 'Filipino',
    gender: 'MALE',
    address: '12 EDSA, Brgy. Monumento, Caloocan City',
    nature_of_work: 'Retired',
    contact_number: '+63-922-777-0000',
    email: null,
    kyc_verified: true,
    kyc_verified_date: '2025-06-01T09:00:00Z',
    kyc_next_update: '2028-06-01',
    sanctions_status: 'CLEAR',
    risk_rating: 'LOW',
    is_active: true,
    retention_expiry: '2031-06-01',
    created_at: '2025-06-01T09:00:00Z',
    ids: [
      { customer_id_record_id: 'id-007', id_type: 'VOTERS', id_expiry_date: null, is_primary: true, verified: true, verified_date: '2025-06-01' },
    ],
    loans: [
      { loan_id: 'loan-008', ticket_number: 'MNL-2026-000007', principal_amount: 80000, status: 'RENEWED', loan_date: '2026-01-05' },
      { loan_id: 'loan-009', ticket_number: 'MNL-2026-000008', principal_amount: 80000, status: 'ACTIVE', loan_date: '2026-04-05' },
    ],
  },
]

export const mockLoans = [
  {
    loan_id: 'loan-001', ticket_number: 'MNL-2026-000001', customer_id: 'cust-001', branch_id: 'branch-001', appraiser_id: 'mock-appraiser', teller_id: 'mock-teller', parent_loan_id: null,
    item_description: '18k Gold Necklace with pendant, 15.5g, Italian chain', item_category: 'JEWELRY_GOLD', item_serial_number: null, item_karat: 18, item_weight_grams: 15.5, item_brand: null, item_model: null, item_condition: 'EXCELLENT', item_photo_path: '/photos/loan-001.jpg',
    appraised_value: 45000, principal_amount: 15000, interest_rate_monthly: 0.03, service_charge: 5.00, total_finance_charge: 1355, effective_interest_rate: 0.4258,
    loan_date: '2026-06-01', maturity_date: '2026-09-01', grace_period_days: 90, expiry_date: '2026-11-30', is_fast_obsolescence: false, status: 'ACTIVE', ownership_declared: true, tila_disclosure_signed: true,
    customer: { full_name: 'Juan Santos Dela Cruz', customer_id: 'cust-001' }, branch: { branch_name: 'Main Branch - Manila' },
  },
  {
    loan_id: 'loan-002', ticket_number: 'MNL-2026-000002', customer_id: 'cust-002', branch_id: 'branch-001', appraiser_id: 'mock-appraiser', teller_id: 'mock-teller', parent_loan_id: null,
    item_description: 'Samsung Galaxy S24 Ultra, 256GB, Titanium Black', item_category: 'ELECTRONICS_PHONE', item_serial_number: 'IMEI-354789012345678', item_karat: null, item_weight_grams: null, item_brand: 'Samsung', item_model: 'Galaxy S24 Ultra', item_condition: 'GOOD', item_photo_path: '/photos/loan-002.jpg',
    appraised_value: 55000, principal_amount: 25000, interest_rate_monthly: 0.035, service_charge: 5.00, total_finance_charge: 2630, effective_interest_rate: 0.5112,
    loan_date: '2026-04-15', maturity_date: '2026-07-15', grace_period_days: 30, expiry_date: '2026-08-14', is_fast_obsolescence: true, status: 'MATURED', ownership_declared: true, tila_disclosure_signed: true,
    customer: { full_name: 'Maria Garcia', customer_id: 'cust-002' }, branch: { branch_name: 'Main Branch - Manila' },
  },
  {
    loan_id: 'loan-003', ticket_number: 'MNL-2026-000003', customer_id: 'cust-001', branch_id: 'branch-001', appraiser_id: 'mock-appraiser', teller_id: 'mock-teller', parent_loan_id: null,
    item_description: '14k Gold Ring, 3.2g, solitaire diamond', item_category: 'JEWELRY_GOLD', item_serial_number: null, item_karat: 14, item_weight_grams: 3.2, item_brand: null, item_model: null, item_condition: 'GOOD', item_photo_path: '/photos/loan-003.jpg',
    appraised_value: 25000, principal_amount: 8000, interest_rate_monthly: 0.03, service_charge: 5.00, total_finance_charge: 725, effective_interest_rate: 0.4258,
    loan_date: '2026-03-10', maturity_date: '2026-06-10', grace_period_days: 90, expiry_date: '2026-09-08', is_fast_obsolescence: false, status: 'REDEEMED', ownership_declared: true, tila_disclosure_signed: true,
    customer: { full_name: 'Juan Santos Dela Cruz', customer_id: 'cust-001' }, branch: { branch_name: 'Main Branch - Manila' },
  },
  {
    loan_id: 'loan-004', ticket_number: 'MNL-2026-000004', customer_id: 'cust-004', branch_id: 'branch-001', appraiser_id: 'mock-appraiser', teller_id: 'mock-teller', parent_loan_id: null,
    item_description: 'Rolex Submariner Date, Ref. 126610LN, Black Dial', item_category: 'WATCH', item_serial_number: 'SN-7829341', item_karat: null, item_weight_grams: null, item_brand: 'Rolex', item_model: 'Submariner 126610LN', item_condition: 'EXCELLENT', item_photo_path: '/photos/loan-004.jpg',
    appraised_value: 650000, principal_amount: 50000, interest_rate_monthly: 0.025, service_charge: 5.00, total_finance_charge: 3755, effective_interest_rate: 0.3449,
    loan_date: '2026-01-20', maturity_date: '2026-04-20', grace_period_days: 90, expiry_date: '2026-07-19', is_fast_obsolescence: false, status: 'GRACE', ownership_declared: true, tila_disclosure_signed: true,
    customer: { full_name: 'Ana Lim Reyes', customer_id: 'cust-004' }, branch: { branch_name: 'Main Branch - Manila' },
  },
  {
    loan_id: 'loan-005', ticket_number: 'MNL-2026-000005', customer_id: 'cust-005', branch_id: 'branch-001', appraiser_id: 'mock-appraiser', teller_id: 'mock-teller', parent_loan_id: null,
    item_description: 'iPhone 15 Pro Max, 512GB, Natural Titanium', item_category: 'ELECTRONICS_PHONE', item_serial_number: 'IMEI-490012345678901', item_karat: null, item_weight_grams: null, item_brand: 'Apple', item_model: 'iPhone 15 Pro Max', item_condition: 'GOOD', item_photo_path: '/photos/loan-005.jpg',
    appraised_value: 45000, principal_amount: 12000, interest_rate_monthly: 0.035, service_charge: 5.00, total_finance_charge: 1265, effective_interest_rate: 0.5112,
    loan_date: '2026-05-10', maturity_date: '2026-08-10', grace_period_days: 30, expiry_date: '2026-09-09', is_fast_obsolescence: true, status: 'ACTIVE', ownership_declared: true, tila_disclosure_signed: true,
    customer: { full_name: 'Roberto Santiago Villanueva', customer_id: 'cust-005' }, branch: { branch_name: 'Main Branch - Manila' },
  },
  {
    loan_id: 'loan-006', ticket_number: 'MNL-2026-000006', customer_id: 'cust-005', branch_id: 'branch-001', appraiser_id: 'mock-appraiser', teller_id: 'mock-teller', parent_loan_id: null,
    item_description: '22k Gold Earrings, 4.5g pair, filigree design', item_category: 'JEWELRY_GOLD', item_serial_number: null, item_karat: 22, item_weight_grams: 4.5, item_brand: null, item_model: null, item_condition: 'EXCELLENT', item_photo_path: '/photos/loan-006.jpg',
    appraised_value: 18000, principal_amount: 5000, interest_rate_monthly: 0.03, service_charge: 5.00, total_finance_charge: 455, effective_interest_rate: 0.4258,
    loan_date: '2026-02-01', maturity_date: '2026-05-01', grace_period_days: 90, expiry_date: '2026-07-30', is_fast_obsolescence: false, status: 'REDEEMED', ownership_declared: true, tila_disclosure_signed: true,
    customer: { full_name: 'Roberto Santiago Villanueva', customer_id: 'cust-005' }, branch: { branch_name: 'Main Branch - Manila' },
  },
  {
    loan_id: 'loan-007', ticket_number: 'QC-2026-000001', customer_id: 'cust-006', branch_id: 'branch-002', appraiser_id: 'mock-appraiser', teller_id: 'mock-teller', parent_loan_id: null,
    item_description: 'Louis Vuitton Neverfull MM, Damier Ebene', item_category: 'BAG', item_serial_number: 'LV-SD4280', item_karat: null, item_weight_grams: null, item_brand: 'Louis Vuitton', item_model: 'Neverfull MM', item_condition: 'GOOD', item_photo_path: '/photos/loan-007.jpg',
    appraised_value: 85000, principal_amount: 35000, interest_rate_monthly: 0.03, service_charge: 5.00, total_finance_charge: 3155, effective_interest_rate: 0.4258,
    loan_date: '2026-05-20', maturity_date: '2026-08-20', grace_period_days: 90, expiry_date: '2026-11-18', is_fast_obsolescence: false, status: 'ACTIVE', ownership_declared: true, tila_disclosure_signed: true,
    customer: { full_name: 'Carmen Torres Mendoza', customer_id: 'cust-006' }, branch: { branch_name: 'Quezon City Branch' },
  },
  {
    loan_id: 'loan-008', ticket_number: 'MNL-2026-000007', customer_id: 'cust-007', branch_id: 'branch-001', appraiser_id: 'mock-appraiser', teller_id: 'mock-teller', parent_loan_id: null,
    item_description: '18k Gold Bracelet, 28g, solid Cuban link', item_category: 'JEWELRY_GOLD', item_serial_number: null, item_karat: 18, item_weight_grams: 28, item_brand: null, item_model: null, item_condition: 'EXCELLENT', item_photo_path: '/photos/loan-008.jpg',
    appraised_value: 220000, principal_amount: 80000, interest_rate_monthly: 0.025, service_charge: 5.00, total_finance_charge: 6005, effective_interest_rate: 0.3449,
    loan_date: '2026-01-05', maturity_date: '2026-04-05', grace_period_days: 90, expiry_date: '2026-07-04', is_fast_obsolescence: false, status: 'RENEWED', ownership_declared: true, tila_disclosure_signed: true,
    customer: { full_name: 'Ricardo Aquino', customer_id: 'cust-007' }, branch: { branch_name: 'Main Branch - Manila' },
  },
  {
    loan_id: 'loan-009', ticket_number: 'MNL-2026-000008', customer_id: 'cust-007', branch_id: 'branch-001', appraiser_id: 'mock-appraiser', teller_id: 'mock-teller', parent_loan_id: 'loan-008',
    item_description: '18k Gold Bracelet, 28g, solid Cuban link (Renewal)', item_category: 'JEWELRY_GOLD', item_serial_number: null, item_karat: 18, item_weight_grams: 28, item_brand: null, item_model: null, item_condition: 'EXCELLENT', item_photo_path: '/photos/loan-008.jpg',
    appraised_value: 220000, principal_amount: 80000, interest_rate_monthly: 0.025, service_charge: 5.00, total_finance_charge: 6005, effective_interest_rate: 0.3449,
    loan_date: '2026-04-05', maturity_date: '2026-07-05', grace_period_days: 90, expiry_date: '2026-10-03', is_fast_obsolescence: false, status: 'ACTIVE', ownership_declared: true, tila_disclosure_signed: true,
    customer: { full_name: 'Ricardo Aquino', customer_id: 'cust-007' }, branch: { branch_name: 'Main Branch - Manila' },
  },
]

export const mockRateSchedule = [
  { rate_schedule_id: 'rs-1', item_category: 'JEWELRY_GOLD', amount_tier_min: 0, amount_tier_max: 10000, monthly_rate: 0.03 },
  { rate_schedule_id: 'rs-2', item_category: 'JEWELRY_GOLD', amount_tier_min: 10001, amount_tier_max: 50000, monthly_rate: 0.028 },
  { rate_schedule_id: 'rs-3', item_category: 'JEWELRY_GOLD', amount_tier_min: 50001, amount_tier_max: 500000, monthly_rate: 0.025 },
  { rate_schedule_id: 'rs-4', item_category: 'ELECTRONICS_PHONE', amount_tier_min: 0, amount_tier_max: 30000, monthly_rate: 0.035 },
  { rate_schedule_id: 'rs-5', item_category: 'ELECTRONICS_PHONE', amount_tier_min: 30001, amount_tier_max: 100000, monthly_rate: 0.03 },
  { rate_schedule_id: 'rs-6', item_category: 'WATCH', amount_tier_min: 0, amount_tier_max: 100000, monthly_rate: 0.025 },
  { rate_schedule_id: 'rs-7', item_category: 'WATCH', amount_tier_min: 100001, amount_tier_max: 1000000, monthly_rate: 0.02 },
]

export const mockLtvRanges = [
  { ltv_config_id: 'ltv-1', item_category: 'JEWELRY_GOLD', min_ltv_percent: 25, max_ltv_percent: 35 },
  { ltv_config_id: 'ltv-2', item_category: 'JEWELRY_SILVER', min_ltv_percent: 20, max_ltv_percent: 30 },
  { ltv_config_id: 'ltv-3', item_category: 'ELECTRONICS_PHONE', min_ltv_percent: 30, max_ltv_percent: 45 },
  { ltv_config_id: 'ltv-4', item_category: 'ELECTRONICS_LAPTOP', min_ltv_percent: 25, max_ltv_percent: 40 },
  { ltv_config_id: 'ltv-5', item_category: 'WATCH', min_ltv_percent: 5, max_ltv_percent: 15 },
]

export const mockBranchPolicy = {
  partial_payment_allowed: true,
  partial_payment_extends_maturity: false,
  partial_payment_minimum: 500,
  renewal_requires_interest_payment: true,
  renewal_allows_capitalization: true,
}

export const mockContracts = [
  {
    contract_id: 'con-001',
    loan_id: 'loan-001',
    contract_number: 'MNL-2026-000001',
    contract_type: 'ORIGINAL',
    customer_name: 'Juan Santos Dela Cruz',
    item_description: '18k Gold Necklace with pendant, 15.5g',
    principal_amount: 15000,
    interest_rate_monthly: 0.03,
    start_date: '2026-06-01',
    maturity_date: '2026-09-01',
    expiry_date: '2026-11-30',
    status: 'ACTIVE',
    created_at: '2026-06-01T10:00:00Z',
  },
  {
    contract_id: 'con-002',
    loan_id: 'loan-002',
    contract_number: 'MNL-2026-000002',
    contract_type: 'ORIGINAL',
    customer_name: 'Maria Garcia',
    item_description: 'Samsung Galaxy S24 Ultra, 256GB',
    principal_amount: 25000,
    interest_rate_monthly: 0.035,
    start_date: '2026-04-15',
    maturity_date: '2026-07-15',
    expiry_date: '2026-08-14',
    status: 'MATURED',
    created_at: '2026-04-15T14:30:00Z',
  },
  {
    contract_id: 'con-003',
    loan_id: 'loan-003',
    contract_number: 'MNL-2026-000003',
    contract_type: 'ORIGINAL',
    customer_name: 'Juan Santos Dela Cruz',
    item_description: '14k Gold Ring, 3.2g, solitaire diamond',
    principal_amount: 8000,
    interest_rate_monthly: 0.03,
    start_date: '2026-03-10',
    maturity_date: '2026-06-10',
    expiry_date: '2026-09-08',
    status: 'FULFILLED',
    created_at: '2026-03-10T09:00:00Z',
  },
  {
    contract_id: 'con-004',
    loan_id: 'loan-004',
    contract_number: 'MNL-2026-000004',
    contract_type: 'ORIGINAL',
    customer_name: 'Ana Lim Reyes',
    item_description: 'Rolex Submariner Date, Ref. 126610LN',
    principal_amount: 50000,
    interest_rate_monthly: 0.025,
    start_date: '2026-01-20',
    maturity_date: '2026-04-20',
    expiry_date: '2026-07-19',
    status: 'GRACE',
    created_at: '2026-01-20T11:00:00Z',
  },
]

export const mockInventory = [
  { inventory_id: 'inv-001', ticket_number: 'MNL-2026-000001', item_description: '18k Gold Necklace with pendant, 15.5g', item_category: 'JEWELRY_GOLD', storage_location: 'VAULT-A-01', intake_date: '2026-06-01', intake_condition: 'EXCELLENT', is_insured: true, status: 'IN_STORAGE', customer_name: 'Juan Santos Dela Cruz' },
  { inventory_id: 'inv-002', ticket_number: 'MNL-2026-000002', item_description: 'Samsung Galaxy S24 Ultra, 256GB', item_category: 'ELECTRONICS_PHONE', storage_location: 'VAULT-B-03', intake_date: '2026-04-15', intake_condition: 'GOOD', is_insured: true, status: 'IN_STORAGE', customer_name: 'Maria Garcia' },
  { inventory_id: 'inv-003', ticket_number: 'MNL-2026-000003', item_description: '14k Gold Ring, 3.2g, solitaire diamond', item_category: 'JEWELRY_GOLD', storage_location: 'VAULT-A-02', intake_date: '2026-03-10', intake_condition: 'GOOD', is_insured: true, status: 'RELEASED_REDEEMED', customer_name: 'Juan Santos Dela Cruz' },
  { inventory_id: 'inv-004', ticket_number: 'MNL-2026-000004', item_description: 'Rolex Submariner Date, Ref. 126610LN', item_category: 'WATCH', storage_location: 'VAULT-C-01', intake_date: '2026-01-20', intake_condition: 'EXCELLENT', is_insured: true, status: 'IN_STORAGE', customer_name: 'Ana Lim Reyes' },
]

export function getNotifications() {
  const notifications: any[] = []
  const today = new Date()
  mockContracts.forEach((contract) => {
    const maturity = new Date(contract.maturity_date)
    const daysUntil = Math.ceil((maturity.getTime() - today.getTime()) / (1000 * 60 * 60 * 24))
    if (contract.status === 'ACTIVE' && daysUntil <= 30 && daysUntil > 0) {
      notifications.push({ id: `n-${contract.contract_id}`, type: 'WARNING', title: `Contract maturing in ${daysUntil} days`, message: `${contract.customer_name} — ${contract.contract_number} (₱${contract.principal_amount.toLocaleString()})`, date: contract.maturity_date })
    }
    if (contract.status === 'MATURED' || contract.status === 'GRACE') {
      notifications.push({ id: `n-g-${contract.contract_id}`, type: 'URGENT', title: `${contract.status}: Action required`, message: `${contract.customer_name} — ${contract.contract_number} (₱${contract.principal_amount.toLocaleString()}) past maturity`, date: contract.maturity_date })
    }
  })
  return notifications
}

// Compute redemption amount for a loan
export function computeRedemption(loan: any) {
  const today = new Date()
  const loanDate = new Date(loan.loan_date)
  const maturityDate = new Date(loan.maturity_date)
  const principal = Number(loan.principal_amount)
  const rate = Number(loan.interest_rate_monthly)

  const monthsRegular = Math.ceil((Math.min(today.getTime(), maturityDate.getTime()) - loanDate.getTime()) / (30 * 24 * 60 * 60 * 1000))
  const regularInterest = Math.round(principal * rate * monthsRegular * 100) / 100

  let graceInterest = 0
  let liquidatedDamages = 0

  if (today > maturityDate) {
    const graceMonths = Math.ceil((today.getTime() - maturityDate.getTime()) / (30 * 24 * 60 * 60 * 1000))
    const base = principal + regularInterest
    graceInterest = Math.round(base * rate * graceMonths * 100) / 100
    liquidatedDamages = Math.round(principal * 0.02 * graceMonths * 100) / 100
  }

  return {
    loan_id: loan.loan_id,
    ticket_number: loan.ticket_number,
    computation_date: today.toISOString().split('T')[0],
    status: loan.status,
    breakdown: {
      principal,
      regular_interest: regularInterest,
      grace_interest: graceInterest,
      liquidated_damages: liquidatedDamages,
      total_redemption: Math.round((principal + regularInterest + graceInterest + liquidatedDamages) * 100) / 100,
    },
  }
}
