# Requirements Document — Pawnshop Loan Monitoring System

## Intent Analysis Summary

| Attribute | Value |
|-----------|-------|
| **Request Type** | New Project (Greenfield) |
| **Scope** | System-wide — 10 epics, 40 user stories, full pawn transaction lifecycle |
| **Complexity** | High — regulated financial system with 6 interlocking legal instruments |
| **Priority** | P0 MVP (Epics 1, 2, 3, 5) in 1-2 months, then P1/P2 in subsequent releases |
| **Team Size** | Medium (4-6 developers) |
| **Deployment** | DigitalOcean (Docker Compose) |

---

## 1. Technology Stack (Confirmed)

| Layer | Technology |
|-------|-----------|
| Frontend | Vue 3 (Composition API + `<script setup>`), TypeScript strict, Vite 5, Tailwind CSS 3.4, PrimeVue 3.46 |
| Backend | Laravel 10, PHP 8.2+ |
| Database | MySQL 8+ with AES encryption functions |
| Cache/Queue | Redis (predis) |
| File Storage | S3-compatible (DigitalOcean Spaces, encrypted) |
| Containerization | Docker Compose |
| Deployment | DigitalOcean (Droplets or App Platform) |
| CI/CD | GitLab CI (`.gitlab-ci.yml`) |

---

## 2. Functional Requirements

### 2.1 Customer Management & KYC (Epic 1)

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-1.1 | Register new customers with full KYC data (name, address, DOB, nationality, occupation, contact, specimen signature) | P0 |
| FR-1.2 | Require at least one valid photo-bearing government-issued ID | P0 |
| FR-1.3 | Store ID documents with AES-256 encryption at rest | P0 |
| FR-1.4 | Set KYC next-update date to 3 years from verification | P0 |
| FR-1.5 | Set record retention expiry to 5 years from last transaction | P0 |
| FR-1.6 | Screen customers against sanctions lists at onboarding (local matching against uploaded UN/OFAC files) | P0 |
| FR-1.7 | Flag/block transactions for matched sanctions entries until compliance review | P0 |
| FR-1.8 | Generate alerts 30 days before KYC update deadline | P0 |
| FR-1.9 | Prevent new transactions for customers with KYC overdue >30 days | P0 |
| FR-1.10 | Support customer search by name or ID number | P0 |

### 2.2 Loan Origination (Epic 2)

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-2.1 | Record item appraisal (description, category, serial number, karat/weight, photo, assay) | P0 |
| FR-2.2 | Support rate schedule table — Branch Manager configures interest rates per item category AND loan amount tier | P0 |
| FR-2.3 | Appraiser selects rate from configured schedule when creating loan | P0 |
| FR-2.4 | Branch Manager sets configurable min/max LTV range per item category | P0 |
| FR-2.5 | Appraiser selects LTV within configured range based on item condition | P0 |
| FR-2.6 | Require ownership declaration (Art. 2085 Civil Code) before loan creation | P0 |
| FR-2.7 | Generate TILA disclosure statement with all mandatory fields (RA 3765) | P0 |
| FR-2.8 | Require pawner acknowledgment of TILA disclosure before loan release | P0 |
| FR-2.9 | Compute service charge: 1% of principal or P5.00, whichever is lower | P0 |
| FR-2.10 | Generate pawn ticket with unique sequential number and all mandatory fields | P0 |
| FR-2.11 | Validate all prerequisites before loan release (KYC, ownership, TILA, service charge, ticket) | P0 |
| FR-2.12 | Flag transactions exceeding PHP 500,000 for CTR filing | P0 |
| FR-2.13 | Track 5-working-day CTR filing deadline | P0 |

### 2.3 Interest Computation (Epic 3)

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-3.1 | Calculate monthly interest: principal × monthly rate | P0 |
| FR-3.2 | Maintain running total of accrued interest per loan | P0 |
| FR-3.3 | Post-maturity interest: (principal + accrued interest at maturity) × monthly rate | P0 |
| FR-3.4 | Liquidated damages: 2% per month of principal after maturity | P0 |
| FR-3.5 | Real-time redemption amount computation (principal + interest + damages) | P0 |
| FR-3.6 | Display breakdown accessible from loan search | P0 |

### 2.4 Grace Period & Notice Management (Epic 4)

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-4.1 | Auto-transition loan status: ACTIVE → MATURED → GRACE | P1 |
| FR-4.2 | Default 90-day grace period; minimum 30 days for fast-obsolescence items | P1 |
| FR-4.3 | Dashboard showing all loans in grace period with days remaining | P1 |
| FR-4.4 | Generate written notice to pawner before grace expiry (date, time, place of auction) | P1 |
| FR-4.5 | Track notice delivery (sent date, method, confirmation) | P1 |
| FR-4.6 | Track newspaper publication (2 papers, 6+ days before auction) | P1 |
| FR-4.7 | Block auction scheduling without confirmed notice AND publication | P1 |
| FR-4.8 | Grace expiry alerts at 30, 15, and 7 days before expiry | P1 |

### 2.5 Redemption & Renewal (Epic 5)

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-5.1 | Calculate total redemption amount in real-time | P0 |
| FR-5.2 | Verify pawn ticket presentation before redemption | P0 |
| FR-5.3 | Process payment and update loan status to REDEEMED | P0 |
| FR-5.4 | Prevent redemption of already-auctioned items | P0 |
| FR-5.5 | Support loan renewal (new TILA, new ticket, linked to original) | P0 |
| FR-5.6 | Renewal policy: configurable per branch (interest must be paid OR capitalized) | P0 |
| FR-5.7 | Partial payment support: Branch Manager configures policy per branch (allowed/not, extend maturity/not, minimum amount) | P0 |
| FR-5.8 | Detect overpayment (solutio indebiti) and alert teller | P0 |
| FR-5.9 | Prevent duplicate payments on redeemed loans | P0 |

### 2.6 Auction Disposition (Epic 6)

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-6.1 | Schedule auction with all prerequisites verified (grace expired, notice sent, publication done) | P1 |
| FR-6.2 | Require licensed auctioneer assignment | P1 |
| FR-6.3 | Auction location must be in same city/municipality as branch | P1 |
| FR-6.4 | Record auction results (winning bid, buyer details) | P1 |
| FR-6.5 | Prevent pawnshop from being recorded as buyer | P1 |
| FR-6.6 | Calculate surplus/deficiency automatically | P1 |
| FR-6.7 | Maintain surplus proceeds ledger with 1-year claim deadline | P1 |
| FR-6.8 | Generate alerts at 9 and 11 months for unclaimed surpluses | P1 |
| FR-6.9 | Enforce pactum commissorium prohibition (no direct appropriation without auction) | P1 |

### 2.7 AML/KYC Compliance (Epic 7)

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-7.1 | Auto-detect transactions >PHP 500,000 for CTR generation | P1 |
| FR-7.2 | Pre-fill CTR form with transaction/customer data | P1 |
| FR-7.3 | Track 5-working-day filing deadline with reminders at day 3 | P1 |
| FR-7.4 | Build AMLC FTRF integration interface (mock/stub until credentials obtained) | P1 |
| FR-7.5 | Manual flagging of suspicious transactions (STR) | P1 |
| FR-7.6 | Auto-flag based on configurable red-flag indicators | P1 |
| FR-7.7 | Maintain STR confidentiality (not disclosed to customer) | P1 |
| FR-7.8 | 5-year record retention with deletion prevention | P1 |

### 2.8 Data Privacy & Security (Epic 8)

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-8.1 | Role-Based Access Control (6 roles per schema) | P1 |
| FR-8.2 | AES-256 encryption at rest for all personal data | P1 |
| FR-8.3 | TLS 1.2+ for all data in transit | P1 |
| FR-8.4 | Data breach notification workflow (72-hour NPC deadline) | P1 |
| FR-8.5 | Immutable audit trail (append-only, 10-year retention) | P1 |
| FR-8.6 | Session timeout after 15 minutes of inactivity | P1 |
| FR-8.7 | MFA required for ALL roles | P1 |
| FR-8.8 | Account lockout after 5 failed login attempts | P1 |
| FR-8.9 | Quick Login feature: pre-seeded demo accounts per role with one-click login (dev/demo environments only) | P0 |

### 2.9 Consumer Complaint Management (Epic 9)

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-9.1 | Log complaints with unique reference, timestamps, category | P2 |
| FR-9.2 | Track resolution against BSP-mandated deadlines | P2 |
| FR-9.3 | Auto-escalate overdue complaints | P2 |
| FR-9.4 | Generate complaint handling performance reports | P2 |

### 2.10 Reporting & Dashboards (Epic 10)

| ID | Requirement | Priority |
|----|-------------|----------|
| FR-10.1 | Regulatory compliance dashboard (pending CTRs, overdue notices, expiring grace periods) | P2 |
| FR-10.2 | Loan portfolio summary by status with aging analysis | P2 |
| FR-10.3 | AML compliance periodic report (PDF + Excel) | P2 |
| FR-10.4 | Auction proceeds report with surplus tracking | P2 |
| FR-10.5 | All reports: HTML preview + PDF download + Excel export | P2 |

---

## 3. Non-Functional Requirements

### 3.1 Performance
| ID | Requirement |
|----|-------------|
| NFR-1 | Transaction processing within 3 seconds |
| NFR-2 | Report generation within 30 seconds |
| NFR-3 | Support concurrent users per branch (estimated 5-10 per branch, 25-50 total) |

### 3.2 Availability & Reliability
| ID | Requirement |
|----|-------------|
| NFR-4 | 99.5% uptime during business hours (8AM-6PM PHT) |
| NFR-5 | Daily automated backups with 30-day retention |
| NFR-6 | Recovery Time Objective (RTO): 4 hours |
| NFR-7 | Recovery Point Objective (RPO): 1 hour |

### 3.3 Security
| ID | Requirement |
|----|-------------|
| NFR-8 | OWASP Top 10 compliance |
| NFR-9 | MFA mandatory for all roles |
| NFR-10 | Session timeout: 15 minutes inactivity |
| NFR-11 | Account lockout: 5 failed attempts |
| NFR-12 | AES-256 encryption at rest (MySQL AES_ENCRYPT/AES_DECRYPT) |
| NFR-13 | TLS 1.2+ in transit |
| NFR-14 | RBAC enforced at both application and database level |
| NFR-15 | Audit logs immutable (append-only, INSERT-only DB permissions) |

### 3.4 Compliance
| ID | Requirement |
|----|-------------|
| NFR-16 | PD 114 — pawnshop procedures, grace periods, auction rules |
| NFR-17 | BSP Circulars 656, 938 — interest, KYC, service charges |
| NFR-18 | RA 9160 (AMLA) — CTR/STR filing, 5-year retention, sanctions screening |
| NFR-19 | RA 10173 (DPA) — encryption, RBAC, breach notification, data subject rights |
| NFR-20 | RA 3765 (TILA) — pre-transaction disclosure |
| NFR-21 | RA 11765 (Consumer Protection) — complaint management |

### 3.5 Data Retention
| ID | Data Category | Retention |
|----|---------------|-----------|
| NFR-22 | Customer KYC records | 5 years from last transaction |
| NFR-23 | Transaction/loan records | 5 years from transaction date |
| NFR-24 | AML reports (CTR/STR) | 5 years from transaction date |
| NFR-25 | Audit logs | 10 years from action date |
| NFR-26 | Complaint records | 5 years from resolution |

### 3.6 Scalability
| ID | Requirement |
|----|-------------|
| NFR-27 | Support 2-5 branches at launch |
| NFR-28 | Architecture must support scaling to 20+ branches |
| NFR-29 | Database partitioning for audit logs and interest accruals |

---

## 4. Configuration Requirements

### 4.1 Interest Rate Configuration
- Branch Manager maintains a **rate schedule table** per branch
- Rates configured by: item category + loan amount tier
- Appraiser selects applicable rate from schedule at loan creation
- System enforces BSP "not unconscionable" limit as a hard cap

### 4.2 Loan-to-Value (LTV) Configuration
- Branch Manager sets **min/max LTV range per item category** per branch
- Appraiser selects actual LTV within the configured range
- LTV decision based on item condition and appraiser discretion

### 4.3 Partial Payment Configuration
- Branch Manager configures per branch:
  - Whether partial payments are allowed (yes/no)
  - Whether partial payments extend maturity date (yes/no)
  - Minimum partial payment amount
- Teller sees configuration when processing payments

### 4.4 Renewal Policy Configuration
- Branch Manager configures per branch:
  - Whether outstanding interest must be paid before renewal
  - Whether outstanding interest can be capitalized into new principal
  - Both options available (configurable)

---

## 5. User Account Management

| Aspect | Decision |
|--------|----------|
| Provisioning | Self-registration with admin approval |
| MFA | Mandatory for ALL roles |
| Lockout | 5 failed attempts |
| Session | 15-minute inactivity timeout |
| Password | bcrypt hashed |

---

## 6. External Integrations

| Integration | Strategy | Status |
|-------------|----------|--------|
| AMLC FTRF | Build interface with mock/stub | Integrate when credentials obtained |
| Sanctions Lists | Manual upload of UN/OFAC CSV files | Local matching engine |
| NPC Breach Portal | Build notification workflow | Manual submission initially |
| Notifications | In-app alerts only (no email/SMS for MVP) | Future: add email/SMS |

---

## 7. Output & Reporting Format

| Output | Format |
|--------|--------|
| Regulatory reports | HTML preview + PDF download + Excel export |
| Pawn tickets | PDF generation (printing handled externally) |
| CTR/STR forms | HTML preview + PDF + Excel + CSV for AMLC submission |

---

## 8. Deployment Strategy

| Aspect | Decision |
|--------|----------|
| Platform | DigitalOcean |
| Containerization | Docker Compose |
| Services | App (PHP-FPM), Queue Worker, Scheduler, MySQL 8, Redis |
| Branches | 2-5 at launch |
| CI/CD | GitLab CI with full pipeline |
| Environment Strategy | Dev → Staging → Production |

---

## 9. Release Strategy

| Release | Scope | Timeline |
|---------|-------|----------|
| **MVP (R1)** | P0 Epics: 1 (Customer/KYC), 2 (Loan Origination), 3 (Interest), 5 (Redemption/Renewal) | 1-2 months |
| **R2** | P1 Epics: 4 (Grace/Notices), 6 (Auction), 7 (AML Compliance), 8 (Privacy/Security hardening) | +2-3 months |
| **R3** | P2 Epics: 9 (Complaints), 10 (Reporting/Dashboards) | +1-2 months |

**Note**: Security, RBAC, encryption, and audit logging are cross-cutting and will be implemented as part of the application framework from R1 onward. The P1 classification for Epic 8 refers to advanced features (breach workflow, data subject rights management).

---

## 10. Extension Configuration

| Extension | Enabled | Level | Decided At |
|-----------|---------|-------|------------|
| Security Baseline | Yes | Full | Requirements Analysis |
| Security Compliance | Yes | Partial (OWASP + dependency scanning) | Requirements Analysis |
| Data Privacy Act (RA 10173) | Yes | Full | Requirements Analysis |
| AI Security | No | N/A | Requirements Analysis |
| QA & Testing | Yes | Full | Requirements Analysis |
| Code Review | Yes | Full | Requirements Analysis |
| Deployment & CI/CD | Yes | Full | Requirements Analysis |
| Property-Based Testing | Yes | Partial (pure functions + serialization) | Requirements Analysis |
