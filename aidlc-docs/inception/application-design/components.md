# Application Components — Pawnshop Loan Monitoring System

## Architecture Overview

**Pattern**: Modular Monolith (Laravel 10 backend) + Single Page Application (Vue 3 frontend)  
**Communication**: REST API over HTTPS (JSON)  
**Auth**: Laravel Sanctum + JWT + Google2FA  
**Permissions**: Spatie Laravel Permission  

---

## Backend Components (Laravel 10)

### 1. Auth Module (`app/Http/Controllers/Auth/`)
**Purpose**: Handle authentication, session management, MFA, and account security.

**Responsibilities**:
- User login/logout with JWT token management
- Multi-factor authentication (TOTP via Google2FA)
- Self-registration with admin approval workflow
- Password reset flow
- Account lockout after 5 failed attempts
- Session management with 15-minute timeout
- Quick Login for dev/demo environments

---

### 2. Customer Module (`app/Http/Controllers/Customer/`)
**Purpose**: Manage customer lifecycle including KYC verification and sanctions screening.

**Responsibilities**:
- Customer CRUD operations
- KYC data collection and verification workflow
- ID document management (encrypted storage)
- Specimen signature capture and storage
- Sanctions list upload and local matching
- KYC update reminders and enforcement
- Customer search (name, ID number)
- Retention expiry tracking

---

### 3. Loan Module (`app/Http/Controllers/Loan/`)
**Purpose**: Handle the entire loan origination lifecycle from appraisal through release.

**Responsibilities**:
- Item appraisal recording (description, photos, assay)
- Interest rate selection from configured schedule
- LTV calculation within configured range
- Ownership declaration enforcement
- TILA disclosure generation
- Service charge computation
- Pawn ticket generation (sequential numbering)
- Loan release with prerequisite validation
- Loan status management and transitions
- Loan search and listing

---

### 4. Interest Module (`app/Http/Controllers/Interest/`)
**Purpose**: Compute and track all interest accruals throughout loan lifecycle.

**Responsibilities**:
- Monthly interest computation (regular period)
- Post-maturity interest computation (grace period)
- Liquidated damages computation
- Cumulative interest tracking
- Real-time redemption amount calculation
- Interest accrual scheduling (daily job)

---

### 5. Payment Module (`app/Http/Controllers/Payment/`)
**Purpose**: Process all payment transactions including redemptions, renewals, and partial payments.

**Responsibilities**:
- Redemption processing (full payment + item release)
- Renewal processing (new loan linked to original)
- Partial payment processing (per branch policy)
- Overpayment detection (solutio indebiti)
- Duplicate payment prevention
- Payment method recording
- Payment history and reporting

---

### 6. Notice Module (`app/Http/Controllers/Notice/`)
**Purpose**: Manage written notices and newspaper publication tracking for auction prerequisites.

**Responsibilities**:
- Written notice generation (auction date, time, place)
- Notice delivery tracking (sent, confirmed)
- Newspaper publication recording (2 papers, 6-day rule)
- Proof of publication storage
- Notice compliance verification for auction scheduling

---

### 7. Auction Module (`app/Http/Controllers/Auction/`)
**Purpose**: Manage the public auction workflow for unredeemed items.

**Responsibilities**:
- Auction scheduling with prerequisite validation
- Auctioneer assignment (licensed check)
- Location validation (same city/municipality)
- Auction result recording (bid, buyer)
- Surplus/deficiency calculation
- Pactum commissorium prevention
- Auction status management

---

### 8. Surplus Module (`app/Http/Controllers/Surplus/`)
**Purpose**: Track surplus proceeds owed to pawners after auction.

**Responsibilities**:
- Surplus record creation upon auction completion
- Claim deadline tracking (1 year from auction)
- Reminder generation (9 months, 11 months)
- Surplus claim processing
- Expiry management

---

### 9. Compliance Module (`app/Http/Controllers/Compliance/`)
**Purpose**: Handle AML reporting, sanctions screening, and regulatory compliance.

**Responsibilities**:
- CTR threshold detection (≥₱500,000)
- CTR form generation and filing tracking
- STR flagging and filing (manual + auto red-flags)
- AMLC FTRF interface (mock/stub)
- Filing deadline tracking with reminders
- Record retention enforcement
- Compliance dashboard data

---

### 10. Complaint Module (`app/Http/Controllers/Complaint/`)
**Purpose**: Log and track consumer complaints per RA 11765.

**Responsibilities**:
- Complaint logging with unique reference
- Resolution deadline tracking
- Auto-escalation of overdue complaints
- Resolution recording
- Performance reporting

---

### 11. Configuration Module (`app/Http/Controllers/Configuration/`)
**Purpose**: Manage branch-level business configurations.

**Responsibilities**:
- Interest rate schedule CRUD (per category × amount tier)
- LTV range configuration (per category)
- Partial payment policy configuration
- Renewal policy configuration
- Branch settings management

---

### 12. Report Module (`app/Http/Controllers/Report/`)
**Purpose**: Generate regulatory and operational reports.

**Responsibilities**:
- Compliance dashboard data aggregation
- Loan portfolio summary
- AML compliance reports
- Auction proceeds reports
- Report export (HTML, PDF, Excel, CSV)

---

### 13. Audit Module (`app/Http/Controllers/Audit/`)
**Purpose**: Immutable audit logging and log querying.

**Responsibilities**:
- Automatic action logging (via middleware/observer)
- Log search and filtering
- Log export for regulatory audits
- Retention management (10 years)

---

### 14. Breach Module (`app/Http/Controllers/Breach/`)
**Purpose**: Data breach incident management per RA 10173.

**Responsibilities**:
- Breach incident logging
- 72-hour notification deadline tracking
- NPC notification form generation
- Remediation tracking
- DPO review workflow

---

### 15. Branch Module (`app/Http/Controllers/Branch/`)
**Purpose**: Manage branch information and settings.

**Responsibilities**:
- Branch CRUD
- BSP license tracking
- Branch-employee assignment

---

### 16. Employee Module (`app/Http/Controllers/Employee/`)
**Purpose**: Manage employee/user accounts.

**Responsibilities**:
- Account management (CRUD)
- Role assignment
- MFA enrollment management
- Account approval workflow (self-registration)

---

### 17. Inventory Module (`app/Http/Controllers/Inventory/`)
**Purpose**: Track all pledged items in vault/storage throughout their lifecycle.

**Responsibilities**:
- Item intake recording (vault assignment upon loan release)
- Storage location management (vault, safe, shelf references per branch)
- Item condition tracking (intake condition vs current condition)
- Insurance status tracking (MORNBFI 4168P requirement)
- Item movement history (intake, inspection, release, transfer, auction)
- Physical inventory count support (reconcile system vs physical)
- Item search by location, category, or loan ticket
- Overdue item alerts (items in storage beyond expected timeframe)
- Item release recording (upon redemption or auction)
- Branch-level inventory dashboard (total items, by category, by status)

---

### 18. Contract Module (`app/Http/Controllers/Contract/`)
**Purpose**: Manage pawn contracts (pledge agreements) as legally binding documents.

**Responsibilities**:
- Contract generation from loan data (pawn ticket = primary contract document)
- Contract template management (customizable per branch within legal requirements)
- Contract terms tracking (principal, rate, maturity, grace, special conditions)
- Contract printing and reprinting (with reprint audit trail)
- Contract amendment for renewals (new contract referencing original)
- Contract status tracking (active, fulfilled/redeemed, defaulted/auctioned, renewed)
- Digital contract storage (PDF archive)
- Contract search and retrieval
- Duplicate contract detection (prevent issuing two contracts for same item)
- Contract expiry tracking aligned with loan lifecycle

---

## Frontend Components (Vue 3)

### Page-Level Views (`src/views/`)
| View | Purpose | Roles |
|------|---------|-------|
| LoginPage | Authentication + Quick Login panel | All |
| DashboardPage | Role-specific dashboard | All (filtered by role) |
| CustomerListPage | Customer search and listing | Teller, Branch Manager |
| CustomerFormPage | Customer registration/edit | Teller |
| CustomerProfilePage | Full customer profile + history | Teller, Branch Manager, Compliance |
| LoanCreatePage | Loan origination workflow (multi-step) | Appraiser, Teller |
| LoanListPage | Loan search and listing | All operational roles |
| LoanDetailPage | Loan details + redemption amount | Teller, Branch Manager |
| PaymentPage | Payment processing (redeem/renew/partial) | Teller |
| NoticeListPage | Notice management | Branch Manager |
| AuctionListPage | Auction scheduling and results | Branch Manager |
| CompliancePage | CTR/STR management | Compliance Officer |
| SanctionsPage | Sanctions list upload + screening | Compliance Officer |
| ComplaintListPage | Complaint management | Teller, Branch Manager |
| ConfigurationPage | Branch policy configuration | Branch Manager |
| UserManagementPage | User accounts and roles | System Admin |
| AuditLogPage | Audit trail search | Compliance, DPO, Admin |
| BreachPage | Breach incident management | DPO |
| ReportPage | Report generation | Branch Manager, Compliance |

### Reusable Components (`src/components/webkit/`)
Per team standards — all reusable components use `Wb` prefix:
- WbInputText, WbDropdown, WbCalendar, WbDataTable, WbDialog, WbFileUpload, WbSignaturePad, WbStatusBadge, WbAlertPanel, WbStepWizard

### Stores (`src/stores/`)
| Store | Purpose |
|-------|---------|
| auth.store.ts | Authentication state, tokens, current user |
| customer.store.ts | Customer data and search results |
| loan.store.ts | Loan data, current loan context |
| payment.store.ts | Payment processing state |
| notification.store.ts | In-app alerts and notifications |
| config.store.ts | Branch configuration data |
| dashboard.store.ts | Dashboard widget data |
