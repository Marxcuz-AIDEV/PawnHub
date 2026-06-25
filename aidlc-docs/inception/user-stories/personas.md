# User Personas — Pawnshop Loan Monitoring System

## Persona 1: Maria — The Teller

| Attribute | Detail |
|-----------|--------|
| **Role** | TELLER |
| **Age Range** | 22-35 |
| **Tech Proficiency** | Moderate — comfortable with POS systems and basic office software |
| **Goals** | Process transactions quickly and accurately, serve customers efficiently, avoid compliance errors |
| **Frustrations** | Manual computations prone to error, paper-based tracking, unclear when requirements are missing |
| **Daily Tasks** | Customer registration, loan release, redemption/renewal processing, payment collection |
| **Key Needs** | Clear step-by-step workflows, real-time computation displays, validation before release |
| **Success Metric** | Transactions processed per day without compliance errors |

### Scenarios
- Registers a first-time pawner (collects KYC, ID docs, specimen signature)
- Processes a returning customer's new pawn loan
- Processes loan redemption (verifies ticket, accepts payment, releases item)
- Processes loan renewal (collects interest, generates new ticket)
- Handles partial payment (applies branch policy)
- Logs a customer complaint

---

## Persona 2: Ricardo — The Appraiser

| Attribute | Detail |
|-----------|--------|
| **Role** | APPRAISER |
| **Age Range** | 30-50 |
| **Tech Proficiency** | Low-to-Moderate — expert in item valuation, basic computer skills |
| **Goals** | Accurately value items, document appraisals thoroughly, protect the business from overvaluation |
| **Frustrations** | Pressure to over-appraise, unclear rate schedules, missing photo documentation tools |
| **Daily Tasks** | Examine pledged items, determine karat/weight, photograph items, set loan amounts |
| **Key Needs** | Rate schedule visibility, LTV range guidance, photo capture workflow, assay documentation |
| **Success Metric** | Appraisal accuracy (low NPL rate on appraised items) |

### Scenarios
- Appraises a gold jewelry item (tests karat, weighs, photographs, determines value)
- Appraises an electronics item (checks condition, serial number, brand/model)
- Selects interest rate from configured schedule based on item category + amount
- Selects LTV within branch manager's configured range based on item condition
- Signs off on appraisal documentation

---

## Persona 3: Elena — The Branch Manager

| Attribute | Detail |
|-----------|--------|
| **Role** | BRANCH_MANAGER |
| **Age Range** | 35-55 |
| **Tech Proficiency** | Moderate — uses reports and dashboards, manages configurations |
| **Goals** | Maximize branch profitability, ensure compliance, manage staff effectively, minimize auction losses |
| **Frustrations** | Missed grace period deadlines, non-compliant auction procedures, lack of portfolio visibility |
| **Daily Tasks** | Review dashboard, manage notices, schedule auctions, configure branch policies, approve registrations |
| **Key Needs** | Compliance dashboard, configurable policies (rates, LTV, payments), notice automation, portfolio view |
| **Success Metric** | Branch compliance score, redemption rate, portfolio health |

### Scenarios
- Configures interest rate schedule for the branch (by category + amount tier)
- Sets LTV ranges per item category
- Configures partial payment and renewal policies
- Reviews and sends written notices to pawners
- Tracks newspaper publication for auctions
- Schedules public auctions with all prerequisites
- Records auction results
- Monitors grace period dashboard
- Approves new user registrations

---

## Persona 4: Carlos — The Compliance Officer

| Attribute | Detail |
|-----------|--------|
| **Role** | COMPLIANCE_OFFICER |
| **Age Range** | 30-50 |
| **Tech Proficiency** | Moderate-to-High — experienced with reporting systems and regulatory portals |
| **Goals** | Ensure 100% regulatory compliance, file reports on time, detect suspicious activity |
| **Frustrations** | Missed filing deadlines (fines), manual CTR preparation, incomplete audit trails |
| **Daily Tasks** | Review CTR alerts, file reports, screen sanctions, review STR flags, manage surplus proceeds |
| **Key Needs** | Automated alerts for deadlines, pre-filled report forms, sanctions screening results, audit access |
| **Success Metric** | Zero overdue filings, zero compliance violations |

### Scenarios
- Reviews a CTR alert for transaction >PHP 500,000
- Files CTR through AMLC FTRF within 5-day deadline
- Flags a suspicious transaction and prepares STR
- Reviews sanctions screening match and decides: clear/block/escalate
- Generates periodic AML compliance reports
- Manages surplus proceeds ledger and claim tracking

---

## Persona 5: Admin Alex — The System Administrator

| Attribute | Detail |
|-----------|--------|
| **Role** | SYSTEM_ADMIN |
| **Age Range** | 25-40 |
| **Tech Proficiency** | High — manages infrastructure, user accounts, system configuration |
| **Goals** | Keep system running securely, manage user access, maintain uptime |
| **Frustrations** | Security incidents, unauthorized access, system downtime |
| **Daily Tasks** | User account management, role assignments, system monitoring, security configuration |
| **Key Needs** | User management panel, audit log access, system health monitoring, MFA configuration |
| **Success Metric** | System uptime, zero security breaches, all accounts properly provisioned |

### Scenarios
- Approves a new self-registered user account
- Assigns/changes user roles
- Reviews audit logs for security anomalies
- Configures branch settings
- Manages MFA enrollment for users
- Handles account lockout issues

**Important Constraint**: System Admin CANNOT access customer personal data or loan data.

---

## Persona 6: Diana — The Data Protection Officer (DPO)

| Attribute | Detail |
|-----------|--------|
| **Role** | DPO |
| **Age Range** | 30-50 |
| **Tech Proficiency** | Moderate-to-High — familiar with privacy regulations and audit systems |
| **Goals** | Ensure RA 10173 compliance, respond to breaches within 72 hours, manage data subject rights |
| **Frustrations** | Discovering breaches late, incomplete audit trails, difficulty tracking data access |
| **Daily Tasks** | Review data access patterns, manage breach incidents, process data subject requests |
| **Key Needs** | Cross-table audit access, breach notification workflow, data subject rights management |
| **Success Metric** | 72-hour breach notification compliance, zero DPA violations |

### Scenarios
- Logs a data breach incident and calculates 72-hour NPC notification deadline
- Reviews audit logs across all modules
- Processes a data subject access request
- Processes a data subject erasure request (within retention limits)
- Generates NPC notification form
- Reviews data retention compliance

---

## Persona Interaction Matrix

| Action | Teller | Appraiser | Branch Mgr | Compliance | Admin | DPO |
|--------|--------|-----------|------------|------------|-------|-----|
| Customer Registration | ✅ Create | — | ✅ View | ✅ View | — | 🔍 Audit |
| Item Appraisal | — | ✅ Create | ✅ View | — | — | 🔍 Audit |
| Loan Release | ✅ Process | — | ✅ View | — | — | 🔍 Audit |
| Redemption/Renewal | ✅ Process | — | ✅ Full | — | — | 🔍 Audit |
| Notices | — | — | ✅ Full | — | — | 🔍 Audit |
| Auctions | — | — | ✅ Full | ✅ View | — | 🔍 Audit |
| CTR/STR Filing | — | — | ✅ View | ✅ Full | — | 🔍 Audit |
| Sanctions Screening | — | — | — | ✅ Full | — | 🔍 Audit |
| User Management | — | — | — | — | ✅ Full | 🔍 Audit |
| Breach Notification | — | — | — | — | — | ✅ Full |
| Audit Logs | — | — | ✅ View | ✅ Full | ✅ View | ✅ Full |
| System Config | — | — | — | — | ✅ Full | ✅ View |
