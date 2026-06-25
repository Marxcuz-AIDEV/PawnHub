# User Stories — Pawnshop Loan Monitoring System

## Story Format
Each story follows the standard format with INVEST validation:
- **I**ndependent — Can be developed and delivered separately
- **N**egotiable — Details can be refined during implementation
- **V**aluable — Delivers clear business/user value
- **E**stimable — Scope is clear enough to estimate effort
- **S**mall — Can be completed within a single sprint
- **T**estable — Has measurable acceptance criteria

## Release Mapping
- 🟢 **R1 (MVP)** — P0 Epics: Core pawn lifecycle (1-2 months)
- 🟡 **R2** — P1 Epics: Compliance, auction, privacy hardening (+2-3 months)
- 🔵 **R3** — P2 Epics: Complaints, dashboards (+1-2 months)

---

# 🟢 R1 (MVP) — Epic 1: Customer Management & KYC

## US-1.1: New Customer Registration
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want to register a new customer by collecting their KYC information, so that the pawnshop complies with BSP Circular 938 and AMLA requirements.

### Acceptance Criteria
1. System presents a registration form requiring: full name (first, middle, last, suffix), address, date of birth, place of birth, nationality, nature of work, contact number
2. System requires specimen signature capture (digital image upload)
3. System requires at least one valid photo-bearing government-issued ID (selectable from: Passport, Driver's License, PRC, Postal, Voter's, SSS, GSIS, PhilHealth, TIN, National ID, Other)
4. ID document front image is mandatory; back image is optional
5. System encrypts ID number and document scans with AES-256 before storage (MySQL AES_ENCRYPT)
6. System sets `kyc_next_update` to 3 years from verification date
7. System sets `retention_expiry` to 5 years from current date (updated on each transaction)
8. System sets `kyc_verified = true` and records verifying employee
9. Customer cannot proceed to loan origination until KYC is marked verified
10. System logs the registration action in audit trail

### INVEST Validation
- ✅ Independent: Can be built without other stories
- ✅ Valuable: Enables all downstream loan transactions
- ✅ Testable: Clear form fields and validation rules

---

## US-1.2: Sanctions List Screening
**Persona**: Carlos (Compliance Officer)  
**Release**: R1 🟢

> As a **compliance officer**, I want the system to screen new customers against sanctions lists at onboarding, so that the pawnshop does not transact with sanctioned individuals or entities.

### Acceptance Criteria
1. System screens customer name against locally-uploaded sanctions databases (UN, OFAC, local PH list)
2. Sanctions lists are uploaded as CSV files by the Compliance Officer
3. Screening occurs automatically at customer registration completion
4. If potential match found: system sets `sanctions_status = 'FLAGGED'` and blocks all transactions
5. Compliance Officer reviews match: can mark as CLEARED (false positive) or BLOCKED (confirmed match)
6. All screening events logged in `sanctions_screenings` table with timestamp, lists checked, result
7. System supports periodic re-screening of existing customers (triggered by Compliance Officer)

### INVEST Validation
- ✅ Independent: Screening logic is self-contained
- ✅ Valuable: Prevents regulatory violation (AMLA)
- ✅ Testable: Upload list → register customer → verify screening result

---

## US-1.3: KYC Update Reminder
**Persona**: Elena (Branch Manager)  
**Release**: R1 🟢

> As a **branch manager**, I want the system to alert me when a customer's KYC is due for update, so that we maintain current customer information per BSP requirements.

### Acceptance Criteria
1. System generates in-app alert 30 days before `kyc_next_update` date
2. Alert visible on Branch Manager's dashboard
3. System flags customers with expired KYC (past `kyc_next_update`) with visual indicator
4. System prevents new loan transactions for customers with KYC overdue by more than 30 days
5. Teller sees a clear block message when attempting transaction for overdue-KYC customer

### INVEST Validation
- ✅ Independent: Alert logic is separate from registration
- ✅ Valuable: Prevents compliance violation
- ✅ Testable: Set date in past → verify alert appears and transaction blocked

---

## US-1.4: Customer Search and Profile View
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want to search for existing customers by name or ID number, so that I can quickly retrieve their profile for repeat transactions.

### Acceptance Criteria
1. Search supports: full name, partial name (first or last), or decrypted ID number
2. Results display: full name, contact number, KYC status, sanctions status
3. Clicking a result opens full customer profile
4. Profile shows: personal information, KYC verification status and date, sanctions screening status, transaction history (list of loans with status)
5. Search completes within 2 seconds for up to 10,000 customer records
6. System logs each profile view in audit trail (who viewed, when, from where)

### INVEST Validation
- ✅ Independent: Search is a standalone feature
- ✅ Valuable: Core workflow enabler for repeat customers
- ✅ Testable: Search term → verify results match

---

# 🟢 R1 (MVP) — Epic 2: Loan Origination

## US-2.1: Item Appraisal and Documentation
**Persona**: Ricardo (Appraiser)  
**Release**: R1 🟢

> As an **appraiser**, I want to record the appraisal details of a pledged item, so that the loan amount is properly determined and documented.

### Acceptance Criteria
1. System presents appraisal form with fields: item description, category (from defined list), serial number, brand, model, condition
2. For jewelry: additional fields for karat value and weight in grams
3. System requires at least one timestamped photo upload (stored encrypted in S3-compatible storage)
4. For jewelry: system records assay/testing results
5. System displays the configured LTV range for the selected item category (set by Branch Manager)
6. Appraiser enters appraised value and selects LTV percentage within configured range
7. System calculates suggested `principal_amount = appraised_value × selected_LTV_percentage`
8. Appraiser confirms/adjusts within range and signs off on appraisal
9. Appraisal record is linked to the loan being created

### INVEST Validation
- ✅ Independent: Appraisal workflow is self-contained
- ✅ Valuable: Foundation for all loan calculations
- ✅ Testable: Enter item details → verify calculated values

---

## US-2.2: Interest Rate Selection
**Persona**: Ricardo (Appraiser)  
**Release**: R1 🟢

> As an **appraiser**, I want to select the applicable interest rate from the branch's configured rate schedule, so that the correct rate is applied based on item category and loan amount.

### Acceptance Criteria
1. System displays the rate schedule for the branch, filtered by the selected item category
2. Rate schedule shows: loan amount tiers and corresponding monthly interest rates
3. System auto-selects the applicable rate based on the principal amount calculated
4. Appraiser can view but not override the system-selected rate (rate is per schedule)
5. Selected rate is recorded on the loan as `interest_rate_monthly`
6. System enforces that no rate exceeds the BSP "not unconscionable" threshold

### INVEST Validation
- ✅ Independent: Rate selection is a distinct step in origination
- ✅ Valuable: Ensures correct and consistent rate application
- ✅ Testable: Given category + amount → verify rate matches schedule

---

## US-2.3: Ownership Declaration
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want the system to require the pawner to declare ownership of the item, so that the pawnshop complies with Article 2085 of the Civil Code.

### Acceptance Criteria
1. System presents ownership declaration form stating: "I declare that I am the absolute owner of the pledged item or have legal authority to pledge it"
2. Pawner must acknowledge (checkbox + signature or digital confirmation)
3. Declaration is timestamped and stored with the loan record (`ownership_declared = true`, `ownership_declaration_date`)
4. System blocks loan creation if ownership declaration is not completed
5. Declaration is included on the printed pawn ticket

### INVEST Validation
- ✅ Independent: Simple validation gate
- ✅ Valuable: Legal compliance (Civil Code Art. 2085)
- ✅ Testable: Skip declaration → verify loan blocked

---

## US-2.4: TILA Disclosure Generation
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want the system to automatically generate a Truth in Lending Act disclosure statement, so that the pawner is fully informed of all charges before consummating the transaction.

### Acceptance Criteria
1. System generates disclosure containing: principal (cash price), amount financed, service fee, total finance charge, effective annual interest rate, maturity date, grace period terms, consequences of non-redemption (auction process description)
2. Disclosure is generated automatically before loan release
3. Pawner must sign/acknowledge the disclosure (`tila_disclosure_signed = true`, `tila_disclosure_date`)
4. System blocks loan release without signed disclosure
5. Disclosure stored as record in `tila_disclosures` table and as PDF in document storage
6. Disclosure PDF available for reprint from loan record

### INVEST Validation
- ✅ Independent: Generation logic is self-contained
- ✅ Valuable: Legal compliance (RA 3765)
- ✅ Testable: Create loan → verify disclosure contains all required fields

---

## US-2.5: Service Charge Computation
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want the system to automatically compute the service charge, so that the correct amount is collected per BSP regulations.

### Acceptance Criteria
1. Service charge = LEAST(principal_amount × 0.01, 5.00)
2. System displays the computed service charge clearly during loan creation
3. Service charge appears on pawn ticket and TILA disclosure
4. No other charges (insurance, processing fees) are added to the borrower
5. Database CHECK constraint enforces: `service_charge <= LEAST(5.00, principal_amount * 0.01)`

### INVEST Validation
- ✅ Independent: Pure computation
- ✅ Valuable: BSP compliance + customer protection
- ✅ Testable: Given principal → verify service charge calculation

---

## US-2.6: Pawn Ticket Generation
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want the system to generate a pawn ticket with all mandatory fields, so that the transaction is properly documented per PD 114.

### Acceptance Criteria
1. Pawn ticket includes: ticket number (unique, sequential), date, branch info, customer name/address, item description, appraised value, principal amount, interest rate, maturity date, grace period, service charge, ownership declaration
2. Ticket number format: branch_code + YEAR + sequential (e.g., `MNL-2026-000001`)
3. System generates PDF of pawn ticket
4. Digital copy stored in system linked to loan record
5. Ticket number is the primary customer-facing reference for the loan

### INVEST Validation
- ✅ Independent: Document generation
- ✅ Valuable: Legal document (PD 114)
- ✅ Testable: Create loan → verify ticket contains all mandatory fields

---

## US-2.7: Loan Release
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want to release the loan amount to the pawner after all requirements are met, so that the transaction is completed properly.

### Acceptance Criteria
1. System validates ALL prerequisites before allowing release: KYC verified, sanctions clear, ownership declared, TILA signed, service charge recorded, pawn ticket generated
2. System displays a checklist showing status of each prerequisite (green check / red X)
3. Release button is disabled until all prerequisites pass
4. Upon release: loan status set to ACTIVE, `loan_date` set to current date
5. System checks if `principal_amount >= 500,000` — if yes, triggers CTR alert to Compliance Officer
6. System records the processing teller (`teller_id`) on the loan
7. Audit trail records the loan release event

### INVEST Validation
- ✅ Independent: Final step in origination workflow
- ✅ Valuable: Ensures compliance before money release
- ✅ Testable: Missing prerequisite → verify release blocked

---

## US-2.8: CTR Threshold Detection
**Persona**: Carlos (Compliance Officer)  
**Release**: R1 🟢

> As a **compliance officer**, I want the system to automatically flag transactions exceeding PHP 500,000, so that Covered Transaction Reports are filed within the 5-day deadline.

### Acceptance Criteria
1. System detects single loan transactions with `principal_amount >= 500,000`
2. System also detects related transactions by same customer within same day totaling >= 500,000
3. Alert generated immediately upon detection (in-app notification to Compliance Officer)
4. System creates a pending CTR record with `filing_deadline` = transaction_date + 5 working days
5. System sends reminder alert if CTR not filed within 3 working days
6. CTR status tracked: PENDING → FILED or OVERDUE

### INVEST Validation
- ✅ Independent: Detection logic is event-driven
- ✅ Valuable: Prevents AMLA violation (significant fines)
- ✅ Testable: Create loan ≥500k → verify alert generated and deadline set

---

# 🟢 R1 (MVP) — Epic 3: Interest Computation

## US-3.1: Monthly Interest Calculation
**Persona**: System (automated)  
**Release**: R1 🟢

> As the **system**, I want to compute monthly interest on active loans, so that the correct redemption amount is always available.

### Acceptance Criteria
1. Interest computed as: `principal_amount × interest_rate_monthly` per month
2. Interest accrues from `loan_date`, computed for each complete month
3. System creates `interest_accruals` record for each period with: period_start, period_end, rate_applied, interest_amount, cumulative_interest
4. Accrual type = 'REGULAR' during loan term
5. Running cumulative total maintained and queryable in real-time
6. Computation runs daily (scheduled job) for all ACTIVE loans

### INVEST Validation
- ✅ Independent: Pure computation engine
- ✅ Valuable: Core business calculation
- ✅ Testable: Given loan parameters → verify interest amounts per period

---

## US-3.2: Post-Maturity Interest Calculation
**Persona**: System (automated)  
**Release**: R1 🟢

> As the **system**, I want to compute post-maturity interest during the grace period, so that the correct total obligation is reflected.

### Acceptance Criteria
1. Base for grace period interest = `principal_amount + cumulative_interest_at_maturity`
2. Grace interest per month = `base × interest_rate_monthly` (accrual type = 'POST_MATURITY')
3. Liquidated damages per month = `principal_amount × 0.02` (accrual type = 'LIQUIDATED_DAMAGES')
4. Both computed monthly during grace period
5. Total obligation updated: principal + regular interest + grace interest + liquidated damages
6. Computation runs daily for all MATURED/GRACE status loans

### INVEST Validation
- ✅ Independent: Extension of interest engine
- ✅ Valuable: Accurate obligation tracking
- ✅ Testable: Given matured loan → verify post-maturity calculations

---

## US-3.3: Redemption Amount Display
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want to see the current total redemption amount for any loan, so that I can inform the pawner of the exact amount needed to redeem.

### Acceptance Criteria
1. Display shows real-time breakdown: principal, accrued regular interest, grace interest (if applicable), liquidated damages (if applicable), total redemption amount
2. Amount computed based on current date (not cached)
3. Accessible from loan search results (one-click view)
4. Shows number of months elapsed and rate applied
5. Clearly indicates if loan is in grace period or past maturity

### INVEST Validation
- ✅ Independent: Display/query feature
- ✅ Valuable: Core teller workflow
- ✅ Testable: Query loan on specific date → verify breakdown matches formula

---

# 🟢 R1 (MVP) — Epic 5: Redemption & Renewal

## US-5.1: Loan Redemption Processing
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want to process a loan redemption when the pawner pays the full amount, so that the pledged item is returned to the rightful owner.

### Acceptance Criteria
1. System calculates total redemption amount in real-time (principal + all interest + damages)
2. System requires pawn ticket number verification (teller confirms ticket presented)
3. System accepts payment: amount_due displayed, teller enters amount_paid
4. Payment methods supported: CASH, CHECK, BANK_TRANSFER, GCASH, MAYA
5. Upon successful payment: loan status → REDEEMED, payment record created
6. System generates item release form (PDF)
7. System prevents redemption if loan status is AUCTIONED or CANCELLED
8. If `amount_paid > amount_due`: system flags overpayment and alerts teller (solutio indebiti)

### INVEST Validation
- ✅ Independent: Complete redemption workflow
- ✅ Valuable: Core business transaction
- ✅ Testable: Process payment → verify status change and records

---

## US-5.2: Loan Renewal Processing
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want to process a loan renewal when the pawner wants to extend the loan, so that the pawner retains their item without full redemption.

### Acceptance Criteria
1. System checks branch renewal policy configuration:
   - If "interest must be paid": displays outstanding interest as amount due before renewal
   - If "interest can be capitalized": adds outstanding interest to new principal
2. Renewal creates a NEW loan record with `parent_loan_id` linking to original
3. New loan follows same requirements as origination: new TILA disclosure, new pawn ticket
4. Original loan status → RENEWED
5. New loan has fresh maturity date and grace period
6. Same item, appraiser re-confirms value or carries forward previous appraisal (branch policy)
7. System logs the renewal linkage in audit trail

### INVEST Validation
- ✅ Independent: Renewal is a distinct workflow
- ✅ Valuable: Revenue retention (customer keeps item, loan extends)
- ✅ Testable: Renew loan → verify new record linked to original

---

## US-5.3: Partial Payment Processing
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want to process partial payments on a loan, so that pawners can reduce their obligation over time per branch policy.

### Acceptance Criteria
1. System checks branch partial payment policy:
   - If not allowed: payment form only accepts full redemption amount
   - If allowed: teller can enter any amount ≥ configured minimum
2. If maturity extension configured: system extends maturity date proportionally
3. If no extension: payment reduces outstanding balance only
4. Payment record created with type = 'PARTIAL'
5. Outstanding balance recalculated after partial payment
6. Teller sees updated redemption amount after partial payment applied

### INVEST Validation
- ✅ Independent: Payment processing variant
- ✅ Valuable: Customer flexibility per branch policy
- ✅ Testable: Make partial payment → verify balance reduction

---

## US-5.4: Overpayment Detection
**Persona**: System (automated)  
**Release**: R1 🟢

> As the **system**, I want to detect when a pawner makes a payment exceeding the total obligation, so that undue payments are flagged for return per solutio indebiti rules.

### Acceptance Criteria
1. Before processing: system compares `amount_paid` against current `amount_due`
2. If `amount_paid > amount_due`: alert displayed to teller with overpayment amount
3. Teller must acknowledge overpayment before proceeding
4. System records `overpayment_amount` and sets `is_flagged_overpayment = true`
5. System blocks payment for loans with status AUCTIONED (item already disposed)
6. Overpayment tracking enables 6-year prescriptive period monitoring

### INVEST Validation
- ✅ Independent: Validation logic
- ✅ Valuable: Legal compliance (solutio indebiti)
- ✅ Testable: Pay more than owed → verify flag and alert

---

## US-5.5: Duplicate Payment Prevention
**Persona**: System (automated)  
**Release**: R1 🟢

> As the **system**, I want to prevent duplicate payments on the same loan, so that the pawner is protected from paying twice.

### Acceptance Criteria
1. Before accepting payment: system checks if loan status is already REDEEMED
2. If already redeemed: block payment, display "Loan already redeemed on [date]"
3. System sets `is_flagged_duplicate = true` if duplicate attempt detected
4. Payment history with timestamps accessible from loan record
5. Alert logged for compliance review

### INVEST Validation
- ✅ Independent: Simple validation check
- ✅ Valuable: Customer protection
- ✅ Testable: Attempt payment on redeemed loan → verify block

---

# 🟡 R2 — Epic 4: Grace Period & Notice Management

## US-4.1: Automatic Status Transitions
**Persona**: System (automated)  
**Release**: R2 🟡

> As the **system**, I want to automatically transition loan statuses based on dates, so that no loan misses its lifecycle milestones.

### Acceptance Criteria
1. Daily scheduled job checks all ACTIVE loans: if `current_date >= maturity_date` → status = MATURED
2. MATURED loans immediately enter grace tracking (conceptually GRACE status)
3. Dashboard shows all loans in grace period with days remaining
4. Fast-obsolescence items (`is_fast_obsolescence = true`) have minimum 30-day grace; default items have 90-day grace
5. Status transition logged in `loan_status_history` with system as actor

---

## US-4.2: Written Notice Generation
**Persona**: Elena (Branch Manager)  
**Release**: R2 🟡

> As a **branch manager**, I want to generate written notices to pawners before grace period expiry, so that the pawnshop complies with PD 114 auction notice requirements.

### Acceptance Criteria
1. System allows generation of written notice stating: scheduled auction date, time, and place
2. Notice addressed to pawner's registered address
3. Notice generated on or before grace period expiration date
4. System tracks: sent date, delivery method (mail/hand/email/SMS), delivery confirmation
5. System blocks auction scheduling without a confirmed-delivered written notice
6. Notice stored in `notices` table with type = 'WRITTEN_NOTICE'

---

## US-4.3: Newspaper Publication Tracking
**Persona**: Elena (Branch Manager)  
**Release**: R2 🟡

> As a **branch manager**, I want to track newspaper publication of auction notices, so that the mandatory 6-day advance publication requirement is met.

### Acceptance Criteria
1. System requires entry of at least 2 local newspaper names
2. Publication date must be at least 6 days before auction date (enforced by system)
3. System stores proof of publication (scanned document upload)
4. System blocks auction if publication requirement is not met
5. Database CHECK constraint: `publication_date <= auction_date_stated - 6 days`
6. Notice stored with type = 'NEWSPAPER_PUBLICATION'

---

## US-4.4: Grace Period Expiry Alerts
**Persona**: Maria (Teller)  
**Release**: R2 🟡

> As a **teller**, I want to receive alerts for loans approaching grace period expiry, so that I can attempt to contact the pawner before the item goes to auction.

### Acceptance Criteria
1. In-app alerts generated at 30 days, 15 days, and 7 days before grace expiry
2. Alert includes: customer name, contact number, loan ticket number, days remaining
3. System logs contact attempts made by teller (free-text notes)
4. Alerts visible on teller dashboard

---

# 🟡 R2 — Epic 6: Auction Disposition

## US-6.1: Auction Scheduling
**Persona**: Elena (Branch Manager)  
**Release**: R2 🟡

> As a **branch manager**, I want to schedule a public auction for unredeemed items, so that the disposition process follows PD 114 requirements.

### Acceptance Criteria
1. System verifies all prerequisites before allowing scheduling: grace period expired, written notice delivered, newspaper published (6+ days prior)
2. Auction location must be in same city/municipality as the branch
3. System requires assignment of a licensed auctioneer (`is_licensed_auctioneer = true`)
4. System creates auction record with status = 'SCHEDULED'
5. Loan status transitions to FOR_AUCTION
6. Scheduling blocked if any prerequisite is missing (clear error message indicating which)

---

## US-6.2: Auction Result Recording
**Persona**: Elena (Branch Manager)  
**Release**: R2 🟡

> As a **branch manager**, I want to record the results of a public auction, so that proceeds are properly allocated.

### Acceptance Criteria
1. System records: winning bid amount, buyer name, buyer ID type and number
2. System calculates surplus: `GREATEST(0, winning_bid - total_obligation)`
3. System calculates deficiency: `GREATEST(0, total_obligation - winning_bid)`
4. Loan status → AUCTIONED
5. System prevents pawnshop name/entity from being recorded as buyer (pactum commissorium check)
6. If no bidder: status = NO_BIDDER, system allows rescheduling
7. Buyer ID number encrypted at rest

---

## US-6.3: Surplus Proceeds Management
**Persona**: Carlos (Compliance Officer)  
**Release**: R2 🟡

> As a **compliance officer**, I want to track surplus proceeds owed to pawners, so that amounts are available for claim within the 1-year period.

### Acceptance Criteria
1. When auction has surplus: system creates `surplus_proceeds` record
2. `claim_deadline` = auction_date + 1 year (auto-computed)
3. In-app alerts at 9 months and 11 months for unclaimed surpluses
4. When pawner claims: record payment, link to `claimed_payment_id`, set `claimed = true`
5. After 1 year unclaimed: set `is_expired = true`
6. Surplus ledger view shows all active/expired/claimed records

---

## US-6.4: Pactum Commissorium Prevention
**Persona**: System (automated)  
**Release**: R2 🟡

> As the **system**, I want to prevent any direct appropriation of pledged items by the pawnshop, so that Article 2088 of the Civil Code is never violated.

### Acceptance Criteria
1. No database status value allows "PAWNSHOP_OWNED" or equivalent
2. Status transition validation trigger prevents invalid transitions (enforced at DB level)
3. Valid transitions enforced: only FOR_AUCTION → AUCTIONED (never direct appropriation)
4. Any attempt to bypass auction workflow is blocked and logged
5. Audit trail documents every status change with actor and reason

---

# 🟡 R2 — Epic 7: AML/KYC Compliance

## US-7.1: CTR Generation and Filing
**Persona**: Carlos (Compliance Officer)  
**Release**: R2 🟡

> As a **compliance officer**, I want to generate and file CTRs for qualifying transactions, so that reports are submitted to AMLC within the 5-day deadline.

### Acceptance Criteria
1. System pre-fills CTR form with: transaction details, customer KYC data, loan information
2. Compliance Officer reviews and submits (mock FTRF interface)
3. Upon filing: status → FILED, `filed_date` recorded, `amlc_reference` stored
4. System tracks overdue CTRs (past `filing_deadline` with status still PENDING)
5. Export as PDF + Excel + CSV for manual AMLC submission

---

## US-7.2: Suspicious Transaction Flagging
**Persona**: Carlos (Compliance Officer)  
**Release**: R2 🟡

> As a **compliance officer**, I want to flag and report suspicious transactions regardless of amount, so that potential money laundering is reported.

### Acceptance Criteria
1. Compliance Officer can manually flag any transaction as suspicious
2. System supports configurable red-flag indicators (structuring, unusual frequency, etc.)
3. STR generated within 5 working days of determination
4. STR filing is confidential — `is_confidential = true`, not visible to customer-facing roles
5. STR status tracked: PENDING → FILED
6. Red flag indicators stored as array in `red_flag_indicators`

---

## US-7.3: Record Retention Enforcement
**Persona**: System (automated)  
**Release**: R2 🟡

> As the **system**, I want to enforce 5-year record retention, so that AMLA Section 9 requirements are met.

### Acceptance Criteria
1. `retention_expiry` computed for every transaction record (transaction_date + 5 years)
2. Database trigger prevents DELETE of records before retention expiry
3. System alerts before any scheduled data purge (30 days advance notice)
4. Archived records remain searchable for compliance inquiries
5. Audit logs retained for 10 years (separate retention policy)

---

# 🟡 R2 — Epic 8: Data Privacy & Security

## US-8.1: Role-Based Access Control
**Persona**: Admin Alex (System Administrator)  
**Release**: R2 🟡 (framework in R1, full enforcement in R2)

> As a **system administrator**, I want to configure role-based access permissions, so that users only access data necessary for their function.

### Acceptance Criteria
1. Six roles implemented: APPRAISER, TELLER, BRANCH_MANAGER, COMPLIANCE_OFFICER, SYSTEM_ADMIN, DPO
2. Permissions enforced at both application (middleware) and database (GRANT/REVOKE) level
3. System Admin CANNOT access customer personal data or loan data
4. DPO has audit-level (read-only) access across all modules
5. Role changes logged in audit trail with before/after values
6. Spatie Laravel Permission package used for application-level RBAC

---

## US-8.2: Data Encryption
**Persona**: Admin Alex (System Administrator)  
**Release**: R2 🟡 (implemented from R1, hardened in R2)

> As a **system administrator**, I want all personal data encrypted at rest and in transit, so that the system complies with RA 10173.

### Acceptance Criteria
1. AES-256 encryption via pgcrypto for: ID numbers, ID document scans, specimen signatures, buyer ID numbers
2. TLS 1.2+ enforced for all HTTP connections (no plaintext allowed)
3. Encryption keys managed via environment variables with rotation schedule documented
4. Application decrypts only when authorized user accesses data (not in bulk queries)

---

## US-8.3: Breach Notification Workflow
**Persona**: Diana (DPO)  
**Release**: R2 🟡

> As a **DPO**, I want the system to support a breach notification workflow, so that NPC is notified within 72 hours of a breach discovery.

### Acceptance Criteria
1. DPO can log breach incident: description, discovery date, data types compromised, severity
2. System calculates `notification_deadline = discovered_date + 72 hours`
3. Countdown timer visible on DPO dashboard
4. System generates NPC notification form (downloadable PDF)
5. DPO records: NPC notified (yes/no), notification date, NPC reference number
6. Breach status tracked: OPEN → INVESTIGATING → NOTIFIED → REMEDIATED → CLOSED

---

## US-8.4: Immutable Audit Trail
**Persona**: Carlos (Compliance Officer)  
**Release**: R2 🟡 (logging from R1, search/reporting in R2)

> As a **compliance officer**, I want all system actions logged in an immutable audit trail, so that regulatory audits can be supported.

### Acceptance Criteria
1. All CRUD operations logged: employee_id, action, table_name, record_id, before_value, after_value, IP address, timestamp
2. Audit logs table: INSERT-only permissions (no UPDATE/DELETE for any role)
3. Logs retained for 10 years
4. Searchable by: user, date range, table, action type
5. Table partitioned by year for performance
6. Export capability for regulatory audits (Excel/CSV)

---

## US-8.5: Session Security
**Persona**: System (automated)  
**Release**: R2 🟡 (basic in R1, full enforcement in R2)

> As the **system**, I want to enforce session security policies, so that unauthorized access is prevented.

### Acceptance Criteria
1. Session timeout after 15 minutes of inactivity (`last_activity` check)
2. MFA mandatory for all roles (Google2FA/TOTP)
3. Account locked after 5 failed login attempts (`locked_until` set)
4. Self-registration with admin approval workflow
5. Session token hashed in database, IP recorded
6. Failed login attempts logged in audit trail

---

# 🔵 R3 — Epic 9: Consumer Complaint Management

## US-9.1: Complaint Logging
**Persona**: Maria (Teller)  
**Release**: R3 🔵

> As a **teller**, I want to log customer complaints with timestamps, so that the pawnshop complies with RA 11765.

### Acceptance Criteria
1. Complaint form captures: customer (linked), branch, related loan (optional), complaint type, description, received channel (in-person/phone/email/letter/BSP referral)
2. System assigns unique complaint reference number (auto-generated)
3. `received_date` timestamped automatically
4. System calculates `resolution_deadline` per BSP guidelines
5. Complaint status starts as OPEN

---

## US-9.2: Complaint Resolution Tracking
**Persona**: Elena (Branch Manager)  
**Release**: R3 🔵

> As a **branch manager**, I want to track complaint resolution against BSP-mandated timelines, so that no complaint exceeds the allowed resolution period.

### Acceptance Criteria
1. Dashboard shows all open/in-progress complaints with days until deadline
2. System auto-escalates complaints past deadline (status → ESCALATED)
3. Branch Manager records: resolution details, outcome, customer satisfaction
4. Resolved complaints: status → RESOLVED with `resolved_date`
5. Generate complaint handling performance report (compliance metric)

---

# 🔵 R3 — Epic 10: Reporting & Dashboards

## US-10.1: Regulatory Compliance Dashboard
**Persona**: Elena (Branch Manager)  
**Release**: R3 🔵

> As a **branch manager**, I want a dashboard showing compliance status across all requirements, so that I can quickly identify gaps.

### Acceptance Criteria
1. Dashboard widgets: pending CTRs/STRs (count + urgency), overdue notices, expiring grace periods, unclaimed surpluses approaching deadline, KYC update reminders
2. Color-coded indicators: green (compliant), yellow (warning), red (overdue/violation)
3. Drill-down: click widget → see specific records
4. Auto-refresh every 5 minutes
5. Branch-filtered (manager sees only their branch)

---

## US-10.2: Loan Portfolio Summary
**Persona**: Elena (Branch Manager)  
**Release**: R3 🔵

> As a **branch manager**, I want a summary view of all active loans by status, so that I can monitor portfolio health.

### Acceptance Criteria
1. Breakdown by status: Active, Matured, Grace, For Auction, Redeemed, Renewed, Auctioned
2. Total principal outstanding per status category
3. Aging analysis for loans in grace period (0-30 days, 31-60, 61-90, 90+)
4. Filterable by branch, date range, item category
5. Export as Excel

---

## US-10.3: AML Compliance Report
**Persona**: Carlos (Compliance Officer)  
**Release**: R3 🔵

> As a **compliance officer**, I want to generate periodic AML compliance reports, so that adherence to AMLA is demonstrable.

### Acceptance Criteria
1. Report includes: total CTRs filed (on-time vs late), STRs filed, sanctions screenings performed and results, record retention compliance percentage
2. Configurable date range
3. HTML preview + PDF download + Excel export
4. Branch-level and system-wide views

---

## US-10.4: Auction Proceeds Report
**Persona**: Elena (Branch Manager)  
**Release**: R3 🔵

> As a **branch manager**, I want a report of all auction results and surplus proceeds, so that I can track amounts owed and unclaimed surpluses.

### Acceptance Criteria
1. List all auctions: date, item description, ticket number, winning bid, surplus/deficiency, claim status
2. Highlight surpluses approaching 1-year claim deadline (yellow: <3 months, red: <1 month)
3. Summary: total unclaimed surplus amount, total expired surplus
4. Filterable by date range, status
5. Export as Excel

---

# Cross-Cutting Stories (Implemented Across Releases)

## US-X.1: Rate Schedule Configuration
**Persona**: Elena (Branch Manager)  
**Release**: R1 🟢

> As a **branch manager**, I want to configure interest rate schedules for my branch, so that rates are consistently applied across all transactions.

### Acceptance Criteria
1. Configuration UI for rate schedule: item category × loan amount tier → monthly rate
2. Supports multiple tiers per category (e.g., 0-5000: 3%, 5001-20000: 2.8%, 20001+: 2.5%)
3. Only Branch Manager can create/edit rate schedules for their branch
4. Changes logged in audit trail with effective date
5. Historical rates preserved (new schedule doesn't affect existing loans)

---

## US-X.2: LTV Range Configuration
**Persona**: Elena (Branch Manager)  
**Release**: R1 🟢

> As a **branch manager**, I want to configure loan-to-value ranges per item category, so that appraisers have clear guidelines.

### Acceptance Criteria
1. Configuration: item category → min LTV %, max LTV %
2. Example: Jewelry Gold: 25%-35%, Electronics Phone: 15%-25%
3. Appraiser sees the range during appraisal and must select within it
4. Changes logged in audit trail

---

## US-X.3: Branch Policy Configuration
**Persona**: Elena (Branch Manager)  
**Release**: R1 🟢

> As a **branch manager**, I want to configure branch-level policies for partial payments and renewals, so that business rules are consistently applied.

### Acceptance Criteria
1. Partial payment configuration: enabled (yes/no), extend maturity (yes/no), minimum amount
2. Renewal configuration: require interest payment (yes/no), allow capitalization (yes/no)
3. Configuration changes logged in audit trail
4. Tellers see active policy during transaction processing

---

## US-X.4: Quick Login (Development/Demo)
**Persona**: All roles  
**Release**: R1 🟢

> As a **developer or demo presenter**, I want to quickly log in as any pre-seeded user role with one click, so that I can test and demonstrate all system features without manual credential entry.

### Acceptance Criteria
1. Login page displays a "Quick Login" panel (only visible when `APP_ENV != production`)
2. Panel shows one button per role: Appraiser, Teller, Branch Manager, Compliance Officer, System Admin, DPO
3. Clicking a role button instantly authenticates as the pre-seeded user for that role (bypasses MFA in non-production)
4. Pre-seeded accounts created via database seeder with the following credentials:
   - `appraiser@demo.com` / password: `password` — Role: APPRAISER
   - `teller@demo.com` / password: `password` — Role: TELLER
   - `branchmanager@demo.com` / password: `password` — Role: BRANCH_MANAGER
   - `compliance@demo.com` / password: `password` — Role: COMPLIANCE_OFFICER
   - `admin@demo.com` / password: `password` — Role: SYSTEM_ADMIN
   - `dpo@demo.com` / password: `password` — Role: DPO
5. Quick Login panel is completely hidden and disabled in production (`APP_ENV=production`)
6. Each demo user is assigned to the default seeded branch
7. After quick login, user lands on their role-appropriate dashboard

---

# 🟢 R1 (MVP) — Inventory Management

## US-INV.1: Item Intake and Storage Assignment
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want to record where a pledged item is stored after loan release, so that items can be located quickly and vault inventory is tracked.

### Acceptance Criteria
1. Upon loan release, system prompts for storage location assignment (vault, safe, shelf reference)
2. System records item condition at intake (from appraisal)
3. System records insurance status (insured = true per MORNBFI 4168P)
4. Inventory record linked to loan record
5. Item status set to IN_STORAGE
6. System prevents duplicate inventory entries for same loan

---

## US-INV.2: Inventory Search and Dashboard
**Persona**: Elena (Branch Manager)  
**Release**: R1 🟢

> As a **branch manager**, I want to view all items currently in storage with their locations, so that I can manage vault capacity and locate items for redemption.

### Acceptance Criteria
1. Dashboard shows: total items in storage, breakdown by category, breakdown by location
2. Search by: loan ticket number, item category, storage location, customer name
3. Each inventory record shows: item description, location, intake date, days in storage, loan status
4. Highlight items in storage beyond 90 days (potential auction candidates)
5. Export inventory list as Excel

---

## US-INV.3: Item Release Recording
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want to record when an item is released from storage (redeemed or auctioned), so that the inventory reflects accurate vault contents.

### Acceptance Criteria
1. Upon redemption: system prompts to confirm item release, sets status to RELEASED_REDEEMED
2. Upon auction: system sets status to RELEASED_AUCTIONED
3. Release date and reason recorded
4. Item no longer appears in active inventory
5. Movement history preserved for audit trail

---

# 🟢 R1 (MVP) — Contract Management

## US-CON.1: Contract Generation
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want the system to automatically generate a formal pawn contract from loan data, so that there is a legally binding document for every transaction.

### Acceptance Criteria
1. Contract generated automatically upon loan release (linked to loan record)
2. Contract contains all legally required fields: parties, item description, principal, interest rate, maturity date, grace period, terms and conditions, ownership declaration, TILA reference
3. Contract uses branch-configurable template
4. Contract PDF generated and stored in document storage
5. Contract reference number = pawn ticket number
6. Contract status set to ACTIVE

---

## US-CON.2: Contract Printing and Reprinting
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want to print or reprint a pawn contract, so that the pawner has a physical copy and replacements can be issued if lost.

### Acceptance Criteria
1. Print/download contract PDF from loan detail page
2. Reprint requires reason entry (original lost, damaged, customer request)
3. All reprints logged in audit trail (who, when, why)
4. Reprinted contract marked as "REPRINT — Original Date: [date]"
5. System tracks total reprint count per contract

---

## US-CON.3: Contract Amendment for Renewal
**Persona**: Maria (Teller)  
**Release**: R1 🟢

> As a **teller**, I want the system to generate an amendment contract when a loan is renewed, so that the new terms are formally documented with reference to the original.

### Acceptance Criteria
1. Upon renewal: new contract generated with "RENEWAL" designation
2. New contract references original contract number
3. Amendment shows: original terms vs new terms (principal, rate, maturity)
4. Original contract status updated to RENEWED
5. New contract status set to ACTIVE
6. Both contracts accessible from loan history

---

## Story Summary

| Release | Epic | Stories | Total |
|---------|------|---------|-------|
| R1 🟢 | Epic 1: Customer/KYC | US-1.1 to US-1.4 | 4 |
| R1 🟢 | Epic 2: Loan Origination | US-2.1 to US-2.8 | 8 |
| R1 🟢 | Epic 3: Interest Computation | US-3.1 to US-3.3 | 3 |
| R1 🟢 | Epic 5: Redemption/Renewal | US-5.1 to US-5.5 | 5 |
| R1 🟢 | Cross-Cutting | US-X.1 to US-X.4 | 4 |
| R1 🟢 | Inventory | US-INV.1 to US-INV.3 | 3 |
| R1 🟢 | Contract Management | US-CON.1 to US-CON.3 | 3 |
| **R1 Total** | | | **30** |
| R2 🟡 | Epic 4: Grace Period/Notices | US-4.1 to US-4.4 | 4 |
| R2 🟡 | Epic 6: Auction | US-6.1 to US-6.4 | 4 |
| R2 🟡 | Epic 7: AML Compliance | US-7.1 to US-7.3 | 3 |
| R2 🟡 | Epic 8: Privacy/Security | US-8.1 to US-8.5 | 5 |
| **R2 Total** | | | **16** |
| R3 🔵 | Epic 9: Complaints | US-9.1 to US-9.2 | 2 |
| R3 🔵 | Epic 10: Reporting | US-10.1 to US-10.4 | 4 |
| **R3 Total** | | | **6** |
| **Grand Total** | | | **52** |
