# Units of Work — Pawnshop Loan Monitoring System

## Decomposition Strategy

**Architecture**: Modular Monolith (single deployable, logical modules)  
**Approach**: Domain-based grouping aligned with release strategy  
**Unit Definition**: Each unit is a coherent set of features that can be developed and tested independently within the monolith  

Since this is a modular monolith (not microservices), "units" represent development work packages — logical groupings for parallel team assignment and incremental delivery. All units deploy together as a single Laravel application.

---

## R1 MVP Units (6 Units)

### Unit 1: Foundation & Auth
**Priority**: FIRST — all other units depend on this  
**Estimated Effort**: 1 week  
**Team**: 1-2 developers  

**Scope**:
- Laravel project scaffolding (Docker Compose, Vite, Tailwind, PrimeVue)
- MySQL database schema creation (all R1 tables + migrations)
- Authentication system (login, logout, JWT, Sanctum)
- MFA implementation (Google2FA TOTP)
- Quick Login feature (dev/demo environments)
- Self-registration with admin approval
- Account lockout (5 failed attempts)
- Session management (15-minute timeout)
- RBAC foundation (Spatie Permission — 6 roles, base permissions)
- Audit logging infrastructure (Eloquent Observer, audit_logs table)
- Base API structure (ApiController, response format, error handling)
- Base frontend structure (router, stores, layout, login page)
- Database seeders (demo branch, demo users per role, sample data)
- GitLab CI pipeline (lint, test, build)
- GrumPHP pre-commit hooks

**Key Deliverables**:
- Working Docker Compose environment (app, MySQL, Redis)
- Login → MFA → Dashboard flow working
- Quick Login panel functional
- All 6 roles seeded and authenticated
- Audit log recording all actions
- CI pipeline running

**Stories**: US-X.4 (Quick Login), US-8.1 (RBAC - framework), US-8.5 (Session Security - basic)

---

### Unit 2: Customer Module
**Priority**: After Foundation  
**Estimated Effort**: 1-1.5 weeks  
**Team**: 1 developer  
**Depends On**: Unit 1 (Foundation)

**Scope**:
- Customer CRUD (create, read, update, search)
- KYC data collection form (multi-field with validation)
- Customer ID document management (encrypted upload/storage)
- Specimen signature capture
- KYC verification workflow (verify, set next-update date)
- KYC expiry checking and alerts
- Customer search (name, ID number) with profile view
- Sanctions list upload (CSV parsing and storage)
- Sanctions screening (local name matching against uploaded lists)
- Screening result review workflow (Compliance Officer: clear/block)
- Customer transaction block (KYC overdue > 30 days, sanctions flagged)
- Retention expiry tracking

**Key Deliverables**:
- Customer registration page (multi-step form)
- Customer search with profile view
- ID document encrypted storage and retrieval
- Sanctions screening working against uploaded CSV
- KYC enforcement blocking transactions

**Stories**: US-1.1, US-1.2, US-1.3, US-1.4

---

### Unit 3: Loan Origination & Contracts
**Priority**: After Foundation + Customer  
**Estimated Effort**: 2.5-3 weeks  
**Team**: 2 developers  
**Depends On**: Unit 1 (Foundation), Unit 2 (Customer), Unit 6 (Configuration)

**Scope**:
- Item appraisal form (description, category, photos, jewelry specifics)
- Photo upload with timestamp to DO Spaces
- Rate schedule lookup and auto-selection
- LTV range display and appraiser selection
- Principal amount calculation
- Service charge computation (1% or ₱5 cap)
- Ownership declaration form and enforcement
- TILA disclosure generation (record + PDF)
- TILA acknowledgment flow
- Pawn ticket generation (sequential numbering per branch)
- Pawn ticket PDF generation
- Loan release workflow (prerequisite checklist validation)
- CTR threshold detection (≥₱500,000 alert)
- Loan status initialization (ACTIVE)
- Loan search and listing (by status, branch, customer, date)
- Loan detail view
- **Contract generation** from loan data (auto on release)
- **Contract template management** (per branch)
- **Contract PDF generation and storage**
- **Contract printing/reprinting** (with audit trail)
- **Contract amendment for renewals** (links to original)
- **Contract status tracking** (active, renewed, fulfilled, defaulted)
- **Inventory intake** — record item storage location upon loan release
- **Item insurance tracking** (MORNBFI 4168P)

**Key Deliverables**:
- Multi-step loan origination wizard (appraisal → ownership → TILA → ticket → release)
- PDF generation (TILA disclosure + pawn ticket + contract)
- Complete loan record with all fields
- Contract generated and stored on every loan release
- Item recorded in inventory with vault location
- CTR alert triggered for large transactions
- Loan search and detail pages

**Stories**: US-2.1, US-2.2 (rate selection), US-2.3, US-2.4, US-2.5, US-2.6, US-2.7, US-2.8, US-CON.1, US-CON.2, US-CON.3, US-INV.1

---

### Unit 4: Interest Computation Engine
**Priority**: After Loan Origination  
**Estimated Effort**: 1 week  
**Team**: 1 developer  
**Depends On**: Unit 1 (Foundation), Unit 3 (Loan)

**Scope**:
- Monthly interest computation logic (principal × rate)
- Interest accrual record creation
- Post-maturity interest computation (base = principal + accrued at maturity)
- Liquidated damages computation (2% per month of principal)
- Cumulative interest tracking
- Real-time redemption amount calculator
- Daily scheduled job for accruals (Laravel scheduler)
- Auto status transitions: ACTIVE → MATURED (on maturity date)
- Redemption amount display component (breakdown view)
- Interest accrual history view per loan

**Key Deliverables**:
- Interest computation service (all three types)
- Daily scheduled job running correctly
- Real-time redemption amount API endpoint
- Status auto-transition (ACTIVE → MATURED)
- Loan detail page showing interest breakdown

**Stories**: US-3.1, US-3.2, US-3.3

---

### Unit 5: Payments & Redemption
**Priority**: After Interest Engine  
**Estimated Effort**: 1.5-2 weeks  
**Team**: 1-2 developers  
**Depends On**: Unit 1 (Foundation), Unit 3 (Loan), Unit 4 (Interest), Unit 6 (Configuration)

**Scope**:
- Redemption processing (full payment → status REDEEMED)
- Pawn ticket verification step
- Payment method selection (Cash, Check, Bank Transfer, GCash, Maya)
- Item release form generation (PDF)
- **Inventory release recording** (mark item released from vault upon redemption)
- Renewal processing (new loan linked to original)
- Renewal policy enforcement (interest paid vs capitalized per branch)
- New TILA + new ticket + new contract generation for renewal
- Partial payment processing (per branch policy)
- Maturity extension logic (if configured)
- Overpayment detection and alert (solutio indebiti)
- Duplicate payment prevention (check loan already redeemed)
- Payment history view per loan
- Payment receipt generation
- **Inventory search and dashboard** (Branch Manager view)
- **Inventory reconciliation** support

**Key Deliverables**:
- Payment processing page (redeem/renew/partial)
- Branch policy enforcement on payment flow
- Renewal creates linked new loan + new contract
- Overpayment alert working
- Duplicate payment blocked
- Payment receipt PDF
- Inventory dashboard and search page
- Item release confirmed on redemption

**Stories**: US-5.1, US-5.2, US-5.3 (partial), US-5.4, US-5.5, US-INV.2, US-INV.3

---

### Unit 6: Configuration Module
**Priority**: After Foundation (parallel with Customer)  
**Estimated Effort**: 1 week  
**Team**: 1 developer  
**Depends On**: Unit 1 (Foundation)

**Scope**:
- Rate schedule CRUD (Branch Manager configures per category × amount tier)
- Rate schedule effective date management
- LTV range CRUD (Branch Manager configures per category)
- Branch payment policy CRUD (partial payment + renewal settings)
- Configuration UI (tables, forms, validation)
- Configuration audit logging (who changed what, when)
- Branch CRUD (System Admin)
- Branch BSP license tracking

**Key Deliverables**:
- Configuration pages for Branch Manager
- Rate schedule management with tier-based rates
- LTV range management
- Payment/renewal policy management
- All changes logged in audit trail

**Stories**: US-X.1, US-X.2, US-X.3

---

## R2 Units (4 Units)

### Unit 7: Grace Period & Notice Management
**Depends On**: Units 1-5  
**Stories**: US-4.1, US-4.2, US-4.3, US-4.4

**Scope**: Auto status transitions (MATURED → GRACE), grace period dashboard, written notice generation, delivery tracking, newspaper publication tracking, 6-day rule enforcement, grace expiry alerts (30/15/7 days)

---

### Unit 8: Auction & Surplus
**Depends On**: Units 1-5, Unit 7  
**Stories**: US-6.1, US-6.2, US-6.3, US-6.4

**Scope**: Auction scheduling with prerequisite validation, licensed auctioneer assignment, location validation, result recording, surplus/deficiency calculation, surplus ledger, 1-year claim tracking, 9/11-month reminders, pactum commissorium enforcement

---

### Unit 9: AML Compliance (Full)
**Depends On**: Units 1-5  
**Stories**: US-7.1, US-7.2, US-7.3

**Scope**: Full CTR generation and filing workflow, STR flagging (manual + auto red-flags), AMLC FTRF mock interface, filing deadline tracking with reminders, record retention enforcement (DB trigger prevents premature deletion), AML compliance reports

---

### Unit 10: Security & Privacy Hardening
**Depends On**: Unit 1  
**Stories**: US-8.1 (full), US-8.2, US-8.3, US-8.4 (full), US-8.5 (full)

**Scope**: Full RBAC enforcement at DB level (GRANT/REVOKE), data breach incident workflow (72-hour NPC deadline), NPC notification form generation, enhanced audit log search/export, data subject rights management, IP whitelisting for admin functions

---

## R3 Units (2 Units)

### Unit 11: Consumer Complaints
**Depends On**: Units 1-2  
**Stories**: US-9.1, US-9.2

**Scope**: Complaint logging, reference number generation, resolution deadline tracking, auto-escalation, resolution recording, performance reports

---

### Unit 12: Reporting & Dashboards
**Depends On**: All prior units  
**Stories**: US-10.1, US-10.2, US-10.3, US-10.4

**Scope**: Regulatory compliance dashboard, loan portfolio summary, AML compliance reports, auction proceeds reports, HTML preview + PDF + Excel export

---

## Code Organization (Monolith)

```
LOAN MGMT FACILITY/
├── webkit-api/                    # Laravel 10 Backend
│   ├── app/
│   │   ├── Auth/                  # Custom guards
│   │   ├── Enums/                 # PHP enums (Role, Permission, Status, etc.)
│   │   ├── Events/               # Domain events
│   │   ├── Facades/              # Custom facades
│   │   ├── Helpers/              # Helper classes
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Auth/
│   │   │   │   ├── Customer/
│   │   │   │   ├── Loan/
│   │   │   │   ├── Interest/
│   │   │   │   ├── Payment/
│   │   │   │   ├── Notice/
│   │   │   │   ├── Auction/
│   │   │   │   ├── Compliance/
│   │   │   │   ├── Configuration/
│   │   │   │   ├── Complaint/
│   │   │   │   ├── Report/
│   │   │   │   ├── Audit/
│   │   │   │   ├── Breach/
│   │   │   │   └── Admin/
│   │   │   ├── Middleware/
│   │   │   └── Requests/         # Form request validation
│   │   ├── Listeners/
│   │   ├── Models/
│   │   ├── Notifications/
│   │   ├── Policies/
│   │   ├── QueryFilters/
│   │   ├── Rules/
│   │   ├── Services/
│   │   │   ├── Auth/
│   │   │   ├── Customer/
│   │   │   ├── Loan/
│   │   │   ├── Interest/
│   │   │   ├── Payment/
│   │   │   ├── Notice/
│   │   │   ├── Auction/
│   │   │   ├── Surplus/
│   │   │   ├── Compliance/
│   │   │   ├── Configuration/
│   │   │   ├── Complaint/
│   │   │   ├── Report/
│   │   │   ├── Audit/
│   │   │   ├── Breach/
│   │   │   └── Infrastructure/
│   │   └── Traits/
│   ├── database/
│   │   ├── migrations/
│   │   ├── seeders/
│   │   └── factories/
│   ├── routes/
│   │   └── api/                   # Split by domain
│   ├── tests/
│   │   ├── Unit/
│   │   └── Feature/
│   ├── docker-compose.yml
│   ├── Dockerfile
│   └── .gitlab-ci.yml
│
└── webkit-spa-prime/              # Vue 3 Frontend
    ├── src/
    │   ├── components/
    │   │   ├── auth-page/
    │   │   ├── customer/
    │   │   ├── loan/
    │   │   ├── payment/
    │   │   ├── dashboard/
    │   │   ├── configuration/
    │   │   ├── compliance/
    │   │   ├── notice/
    │   │   ├── auction/
    │   │   ├── complaint/
    │   │   ├── report/
    │   │   └── webkit/
    │   ├── composables/
    │   ├── plugins/
    │   ├── router/
    │   ├── stores/
    │   ├── typings/
    │   ├── utils/
    │   └── views/
    ├── vite.config.ts
    └── tailwind.config.js
```
