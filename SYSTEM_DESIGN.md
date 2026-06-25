# System Design Document

## Pawnshop Loan Monitoring System

**Version:** 2.0  
**Date:** June 25, 2026  
**Status:** R1 MVP — Frontend Complete  

---

## 1. Executive Summary

A full-stack web application for managing Philippine pawnshop operations with complete regulatory compliance. The system covers the entire pawn transaction lifecycle — from customer registration and item appraisal through interest computation, redemption, and auction disposition — while enforcing compliance with six interlocking Philippine laws.

### Key Capabilities

| Capability | Description |
|-----------|-------------|
| Customer Management | KYC verification, sanctions screening, ID encryption |
| Pawn Transactions | Item appraisal, TILA disclosure, pawn ticket generation |
| Interest Engine | Daily accruals, post-maturity computation, real-time redemption |
| Payments | Redemption, renewal, partial payments, overpayment detection |
| Inventory | Vault tracking, insurance status, item movement history |
| Contracts | Auto-generated contracts with maturity notifications |
| Compliance | CTR/STR filing, sanctions screening, record retention |
| Customer Portal | Self-registration, item submission, appointment booking |
| Disbursements | Cash or bank transfer with PESONet/InstaPay readiness |
| Multi-Branch | Branch selector, per-branch configuration, portfolio views |

---

## 2. Regulatory Compliance

| Law/Regulation | Requirement | System Implementation |
|----------------|-------------|----------------------|
| **PD 114** | Pawnshop licensing, grace periods, auction procedures | Status machine, notice tracking, auction workflow |
| **BSP Circular 656** | Service charge cap (₱5 or 1%) | DB constraint + computation logic |
| **BSP Circular 938** | KYC, fast-obsolescence grace (min 30 days) | KYC module, configurable grace period |
| **RA 9160 (AMLA)** | CTR/STR filing, 5-year retention, sanctions | Threshold detection, retention triggers, screening |
| **RA 10173 (DPA)** | Encryption, RBAC, breach notification | AES-256, Spatie permissions, 72-hr workflow |
| **RA 3765 (TILA)** | Pre-transaction disclosure | Auto-generated TILA with all mandatory fields |
| **RA 11765** | Consumer complaint management | Complaint module with BSP deadline tracking |

---

## 3. Architecture

### 3.1 High-Level Architecture

```
┌──────────────────────────────────────────────────────────────────┐
│                         CLIENTS                                    │
│                                                                    │
│   ┌─────────────┐    ┌─────────────┐    ┌─────────────────────┐  │
│   │ Staff SPA   │    │ Customer    │    │ Mobile (Future)      │  │
│   │ (Vue 3)     │    │ Portal      │    │                      │  │
│   └──────┬──────┘    └──────┬──────┘    └──────────────────────┘  │
└──────────┼──────────────────┼─────────────────────────────────────┘
           │                  │
           │    HTTPS / REST API (JSON)
           │                  │
┌──────────┼──────────────────┼─────────────────────────────────────┐
│          v                  v                                      │
│   ┌─────────────────────────────────────┐                         │
│   │         Nginx (Reverse Proxy)        │                         │
│   │    TLS 1.2+ | Security Headers      │                         │
│   └──────────────────┬──────────────────┘                         │
│                      │                                             │
│   ┌──────────────────v──────────────────┐                         │
│   │       Laravel 10 (PHP 8.2+)         │                         │
│   │                                      │                         │
│   │  ┌──────────┐  ┌──────────────────┐ │                         │
│   │  │ Sanctum  │  │ Spatie Permission │ │                         │
│   │  │ + JWT    │  │ (6 Roles)        │ │                         │
│   │  └──────────┘  └──────────────────┘ │                         │
│   │                                      │                         │
│   │  ┌─────────────────────────────────┐ │                         │
│   │  │      Service Layer              │ │                         │
│   │  │  Auth | Customer | Loan         │ │                         │
│   │  │  Interest | Payment | Notice    │ │                         │
│   │  │  Auction | Compliance | Config  │ │                         │
│   │  │  Inventory | Contract | Audit   │ │                         │
│   │  └─────────────────────────────────┘ │                         │
│   └──────────────────┬──────────────────┘                         │
│                      │                                             │
│   ┌──────────┬───────┴───────┬──────────┐                         │
│   │  MySQL 8 │    Redis 7    │ DO Spaces│                         │
│   │  (Data)  │ (Cache/Queue) │ (Files)  │                         │
│   └──────────┘───────────────┘──────────┘                         │
│                                                                    │
│   ┌─────────────────────────────────────┐                         │
│   │  Background Workers                  │                         │
│   │  • Queue Worker (Redis)              │                         │
│   │  • Scheduler (Daily accruals,        │                         │
│   │    status transitions, reminders)    │                         │
│   └─────────────────────────────────────┘                         │
│                                                                    │
│              DOCKER COMPOSE (DigitalOcean)                         │
└───────────────────────────────────────────────────────────────────┘
```

### 3.2 Technology Stack

| Layer | Technology | Version |
|-------|-----------|---------|
| Frontend | Vue 3 (Composition API + `<script setup>`) | 3.4+ |
| Language (FE) | TypeScript (strict) | 5.3+ |
| Build | Vite | 5.0+ |
| CSS | Tailwind CSS (JIT, dark mode) | 3.4+ |
| UI Components | PrimeVue + custom Wb-prefixed | 3.46+ |
| State | Pinia (setup stores) | 2.1+ |
| Routing | Vue Router (history mode) | 4.3+ |
| Backend | Laravel | 10.x |
| Language (BE) | PHP | 8.2+ |
| Auth | Sanctum + JWT | 3.x |
| Permissions | Spatie Laravel Permission | 6.x |
| MFA | Google2FA (TOTP) | 2.x |
| Database | MySQL | 8.0+ |
| Cache/Queue | Redis | 7.x |
| File Storage | DigitalOcean Spaces (S3-compatible) | — |
| PDF | DomPDF | 2.x |
| Excel | Maatwebsite Excel | 3.1+ |
| Deployment | Docker Compose on DigitalOcean | — |
| CI/CD | GitLab CI (5 stages) | — |

---

## 4. Module Architecture

### 4.1 Backend Modules (18)

```
app/Services/
├── Auth/                 # Login, MFA, Quick Login, Registration
├── Customer/             # KYC, ID management, search
├── Loan/                 # Pawn origination, ticket generation, TILA
├── Interest/             # Daily accruals, redemption computation
├── Payment/              # Redemption, renewal, partial, overpayment
├── Notice/               # Written notices, newspaper publication
├── Auction/              # Scheduling, results, pactum commissorium
├── Surplus/              # Surplus proceeds, 1-year claim tracking
├── Compliance/           # CTR/STR, sanctions screening, retention
├── Configuration/        # Rate schedules, LTV ranges, policies
├── Inventory/            # Vault tracking, movements, insurance
├── Contract/             # Auto-generation, templates, amendments
├── Complaint/            # Logging, resolution, escalation
├── Report/               # Dashboard data, exports
├── Audit/                # Immutable logging, search
├── Breach/               # NPC notification workflow
├── Transfer/             # PESONet/InstaPay disbursement
└── Infrastructure/       # Encryption, storage, PDF, notifications
```

### 4.2 Frontend Pages (25+)

| Module | Pages | Roles |
|--------|-------|-------|
| Auth | Login, MFA, Register, MFA Setup | All |
| Dashboard | Role-specific with charts | Staff |
| Customer | List (autocomplete), Form (3-step), Profile | Teller, BM |
| Transactions | List, Create (5-step wizard), Detail | Appraiser, Teller |
| Payments | Ticket search, breakdown, process | Teller |
| Contracts | List with maturity notifications | All staff |
| Inventory | Dashboard, search, filter | Teller, BM |
| Compliance | CTR, STR, Sanctions, Retention (4 tabs) | Compliance |
| Configuration | Rate Schedule, LTV, Policies (3 tabs) | BM |
| Users | Management, permissions modal | Admin |
| Branches | Cards with BSP license tracking | Admin, BM |
| Disbursements | Transfer queue, batch processing | BM |
| Credit Scoring | Customer loyalty & risk profiles | BM, Compliance |
| Bulk Operations | 8 batch processes with scheduling | BM, Admin |
| Customer Portal | Dashboard, Profile, Pawn Item, My Tickets | Customer |

---

## 5. Security Architecture

### 5.1 Authentication Flow

```
Login (email + password)
    │
    ├─ Invalid → Generic error (no enumeration)
    ├─ Locked → 423 (30-min lockout after 5 fails)
    ├─ Pending → 403 (awaiting approval)
    │
    └─ Valid password
         │
         ├─ MFA enabled → Return MFA token (5-min TTL)
         │       │
         │       └─ TOTP verified → Issue JWT + Create session
         │
         └─ MFA not enabled → Issue JWT + Create session
              │
              └─ Session: 15-min inactivity timeout
```

### 5.2 Role-Based Access Control (6 Roles)

| Permission | Appraiser | Teller | Branch Mgr | Compliance | Sys Admin | Customer |
|------------|:---------:|:------:|:----------:|:----------:|:---------:|:--------:|
| Customer CRUD | R | CRU | CRU | R | — | Own |
| Pawn Transactions | CR | CRU | CRU | R | — | View |
| Payments | — | CR | CR | R | — | — |
| Compliance | — | — | R | CRUD | — | — |
| Configuration | — | — | CRUD | — | — | — |
| User Management | — | — | — | — | CRUD | — |
| Audit Logs | — | — | R | RE | R | — |
| Inventory | R | RM | RM | — | — | — |

### 5.3 Data Encryption

| Data | Method | Key Management |
|------|--------|----------------|
| ID numbers | AES-256 (MySQL AES_ENCRYPT) | APP_ENCRYPTION_KEY in .env |
| ID document scans | AES-256 (application-level) | Same key, encrypted before S3 upload |
| Specimen signatures | AES-256 | Same key |
| Buyer ID (auction) | AES-256 | Same key |
| Passwords | bcrypt (cost 12) | Per-hash salt (automatic) |
| Session tokens | SHA-256 hash | Stored hashed, compared on auth |
| All transit | TLS 1.2+ | Nginx-managed certificates |

---

## 6. Database Design

### 6.1 Core Tables (20+)

```
IDENTITY & ACCESS
├── branches              (BSP license, location, multi-branch)
├── employees             (6 roles, MFA, lockout, approval)
├── sessions              (15-min timeout, IP tracking)
└── audit_logs            (immutable, 10-year retention, partitioned)

CUSTOMER
├── customers             (KYC, sanctions status, retention expiry)
├── customer_ids          (encrypted ID documents)
└── sanctions_screenings  (UN, OFAC, AMLC-PH matching)

PAWN TRANSACTIONS
├── loans                 (pawn ticket, status machine, constraints)
├── loan_status_history   (immutable transition audit)
├── interest_accruals     (3 types: regular, post-maturity, damages)
├── tila_disclosures      (RA 3765 compliance)
└── payments              (redemption, renewal, partial, flags)

DISPOSITION
├── notices               (written + newspaper publication)
├── auctions              (scheduling, results, surplus/deficiency)
└── surplus_proceeds      (1-year claim, reminders)

COMPLIANCE
├── aml_reports           (CTR/STR, 5-day deadline tracking)
├── complaints            (RA 11765, resolution deadlines)
└── data_breach_incidents (72-hour NPC notification)

CONFIGURATION
├── rate_schedules        (per branch × category × tier)
├── ltv_configurations    (per branch × category)
└── branch_policies       (partial payment, renewal rules)

INVENTORY & CONTRACTS
├── inventory_items       (vault location, insurance, status)
├── inventory_movements   (intake, inspection, release)
├── contracts             (auto-generated, amendments, reprints)
└── contract_templates    (per-branch customizable)
```

### 6.2 Key Constraints

| Rule | Implementation | Legal Basis |
|------|---------------|-------------|
| No pactum commissorium | Status transition trigger (DB-level) | Art. 2088, Civil Code |
| Service charge cap | CHECK: ≤ LEAST(5.00, principal × 0.01) | BSP Circular 656 |
| Grace period minimum | CHECK: grace_period_days ≥ 30 | BSP Circular 938 |
| Audit immutability | INSERT-only (no UPDATE/DELETE grants) | Compliance |
| 5-year retention | Trigger prevents deletion before expiry | AMLA Section 9 |
| 10-year audit retention | Partitioned by year, auto-managed | Civil Code Art. 1144 |

---

## 7. Key Business Workflows

### 7.1 Pawn Transaction Lifecycle

```
CUSTOMER VISIT
      │
      v
[KYC Verified?] ──No──> [Register + Verify KYC]
      │
     Yes
      │
      v
[Sanctions Clear?] ──No──> [Block + Alert Compliance]
      │
     Yes
      │
      v
[ITEM APPRAISAL]
  • Examine item (hallmarks, serial, karat/weight)
  • Photo documentation
  • Rate schedule lookup (auto)
  • LTV range selection
  • Calculate principal
      │
      v
[OWNERSHIP DECLARATION] (Art. 2085)
      │
      v
[TILA DISCLOSURE] (RA 3765)
  • Principal, finance charges, effective rate
  • Maturity date, grace period, consequences
  • Pawner acknowledges
      │
      v
[SERVICE CHARGE] = LEAST(principal × 1%, ₱5.00)
      │
      v
[PAWN TICKET GENERATED] (sequential: MNL-2026-000001)
      │
      v
[LOAN RELEASED]
  • Status: ACTIVE
  • Contract auto-generated
  • Item stored in vault (inventory)
  • CTR check (≥₱500,000)
  • Disbursement: Cash or Bank Transfer
```

### 7.2 Interest Computation

```
DURING TERM (ACTIVE):
  Monthly interest = principal × monthly_rate

POST-MATURITY (GRACE):
  Base = principal + accrued_interest_at_maturity
  Grace interest = base × monthly_rate
  Liquidated damages = principal × 2%/month

TOTAL REDEMPTION:
  = principal + regular_interest + grace_interest + damages
```

### 7.3 Redemption / Renewal

```
REDEMPTION:
  Verify ticket → Compute total → Accept payment → Release item
  Status: ACTIVE/MATURED/GRACE → REDEEMED

RENEWAL:
  Pay outstanding interest (or capitalize) → New ticket issued
  Original status → RENEWED
  New transaction created (linked via parent_loan_id)
```

### 7.4 Disposition (Auction)

```
Grace expired → Written notice → Newspaper publication (2 papers, 6 days before)
→ Public auction (licensed auctioneer, same city)
→ Proceeds: obligation first, surplus to pawner (1-year claim)
→ Pawnshop CANNOT bid on own items (pactum commissorium)
```

---

## 8. Customer Portal

### 8.1 Self-Service Features

| Feature | Description |
|---------|-------------|
| Registration | 4-step KYC (personal → ID docs → bank account → branch) |
| Pawn Item Submission | Photos, description, damage remarks, supporting docs |
| Acknowledgments | "Appraisal based on physical inspection" disclaimer |
| Book Appointment | Select branch, date, time slot for in-person appraisal |
| My Pawn Tickets | Real-time redemption tracker, request renewal/redemption |
| Profile Edit | Update contact, bank details, notification preferences |
| Branches Near Me | View all branch locations with contact info |
| Disbursement Choice | Cash pickup or bank transfer (BDO, BPI, GCash, Maya...) |

### 8.2 Disbursement Flow

```
Customer chooses BANK_TRANSFER at registration
      │
      v
Pawn transaction completed at branch
      │
      v
System creates PENDING disbursement
      │
      v
Branch Manager reviews in Disbursements module
      │
      v
Click "Transfer" → (Manual: BM sends via bank portal)
                    (Future: InstaPay API for ≤₱50k, PESONet for >₱50k)
      │
      v
Mark COMPLETED + record reference number
      │
      v
Customer notified: "₱15,000 transferred to BDO ****5678"
```

---

## 9. Infrastructure & Deployment

### 9.1 Docker Compose (6 Services)

| Service | Image | Purpose |
|---------|-------|---------|
| nginx | nginx:alpine | Reverse proxy, TLS, static files |
| app | PHP 8.2-FPM (custom) | Laravel application |
| mysql | mysql:8.0 | Primary database |
| redis | redis:7-alpine | Cache, queue, sessions, rate limiting |
| queue-worker | Same as app | Process async jobs |
| scheduler | Same as app | Laravel cron (interest, transitions, reminders) |

### 9.2 DigitalOcean Target

| Resource | Spec |
|----------|------|
| Droplet | 4 vCPU, 8GB RAM, 80GB SSD |
| Region | SGP1 (Singapore — closest to PH) |
| Spaces | Encrypted file storage (S3-compatible) |
| Managed DB (optional) | MySQL 8, automatic backups |

### 9.3 CI/CD Pipeline (GitLab)

```
LINT → TEST → SECURITY → BUILD → DEPLOY
  │       │        │         │        │
  │       │        │         │        └─ SSH + docker-compose pull/up
  │       │        │         └─ Docker build → DO Container Registry
  │       │        └─ composer audit + npm audit
  │       └─ PHPUnit (≥80% coverage) + Vitest
  └─ Laravel Pint + ESLint + Prettier
```

### 9.4 Backup Strategy

| Component | Method | Frequency | Retention |
|-----------|--------|-----------|-----------|
| MySQL | mysqldump + binlog | Daily full + hourly incremental | 30 days |
| Redis | AOF + RDB | Every 5 min | 7 days |
| Files (Spaces) | DO versioning | Automatic | 30 days |
| Application | Git (GitLab) | Every commit | Indefinite |

---

## 10. Scheduled Jobs

| Job | Frequency | Purpose |
|-----|-----------|---------|
| Interest Accruals | Daily 12:00 AM | Compute for all active/grace pawn tickets |
| Status Transitions | Daily 12:05 AM | ACTIVE→MATURED→GRACE based on dates |
| KYC Expiry Check | Daily 8:00 AM | Alert for customers needing KYC update |
| Surplus Reminders | Daily 9:00 AM | 9-month and 11-month claim notifications |
| Sanctions Re-Screen | Weekly (Mon 6AM) | Batch re-screen all active customers |
| Retention Audit | Monthly (1st, 2AM) | Verify records against retention schedules |
| Transfer Reconciliation | Daily 10:00 AM | Verify pending bank transfers |

---

## 11. Multi-Branch Support

| Feature | Implementation |
|---------|---------------|
| Branch selector | Top bar dropdown — filters all data |
| Per-branch config | Rate schedules, LTV ranges, payment policies |
| Per-branch numbering | Ticket: `{BRANCH_CODE}-{YEAR}-{SEQUENCE}` |
| BSP license tracking | Expiry alerts, per-branch display |
| Cross-branch reporting | Admin/BM can view all branches |
| Staff assignment | Each employee belongs to one branch |

---

## 12. Future Roadmap

### R2 (Planned)
- Grace period notices & newspaper publication tracking
- Full auction workflow with surplus management
- Complete AML reporting with AMLC FTRF mock
- Data breach notification workflow (72-hour NPC)
- IP whitelisting for admin functions

### R3 (Planned)
- Consumer complaint management (RA 11765)
- Regulatory compliance dashboard with drill-down
- Loan portfolio aging reports
- AML compliance periodic reports
- Full PDF generation (tickets, disclosures, contracts, receipts)

### Future Enhancements
- PESONet/InstaPay automated bank transfers
- SMS notifications (Semaphore/Vonage)
- Mobile app (customer-facing)
- Barcode/QR scanner for pawn tickets
- Multi-language (Filipino/English)
- Branch performance analytics
- Real-time WebSocket notifications

---

## 13. Security Checklist

- [x] OWASP Top 10 compliance design
- [x] AES-256 encryption at rest (sensitive fields)
- [x] TLS 1.2+ in transit
- [x] bcrypt password hashing (cost 12)
- [x] MFA mandatory (TOTP)
- [x] Session timeout (15 min)
- [x] Account lockout (5 attempts)
- [x] RBAC at middleware + DB level
- [x] Audit logging (immutable, 10-year)
- [x] Input validation (Form Requests)
- [x] SQL injection prevention (Eloquent ORM)
- [x] CORS restricted to SPA origin
- [x] Rate limiting on auth endpoints
- [x] Security headers (HSTS, X-Frame-Options, CSP)
- [x] No credential enumeration
- [x] Quick Login disabled in production
- [ ] Annual penetration testing (planned)
- [ ] Dependency scanning in CI (configured)

---

*Document generated by AI-DLC workflow. Last updated: June 25, 2026.*
