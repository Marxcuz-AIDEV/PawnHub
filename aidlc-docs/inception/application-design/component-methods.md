# Component Methods — Pawnshop Loan Monitoring System

## Method Signature Conventions

- **Controllers**: Thin — validate request, call service, return response
- **Services**: Business logic lives here — injected via constructor DI
- **Form Requests**: All validation in dedicated `*Request` classes
- **Response Format**: `{ success: true, data: {...} }` or `{ success: false, error_code: "...", error_message: "..." }`

---

## 1. Auth Service (`app/Services/Auth/AuthService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `login(credentials)` | email, password | AuthToken or MfaToken | Authenticate user, return JWT or MFA challenge |
| `verifyMfa(mfaToken, otpCode)` | mfa_token, otp_code | AuthToken | Verify TOTP code, issue full auth token |
| `logout(token)` | current token | void | Invalidate session |
| `quickLogin(role)` | role string | AuthToken | Dev/demo only — instant login as seeded role user |
| `register(data)` | registration form data | PendingUser | Create pending account for admin approval |
| `approveRegistration(userId)` | user_id | User | Activate pending account |
| `lockAccount(userId)` | user_id | void | Lock after 5 failed attempts |
| `resetPassword(email)` | email | void | Send password reset link |
| `refreshToken(token)` | expiring token | AuthToken | Refresh JWT |

---

## 2. Customer Service (`app/Services/Customer/CustomerService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `create(data)` | CustomerCreateRequest | Customer | Register new customer with KYC |
| `update(id, data)` | customer_id, CustomerUpdateRequest | Customer | Update customer info |
| `search(query)` | search string (name or ID) | Customer[] | Search customers |
| `getProfile(id)` | customer_id | CustomerProfile (with history) | Full profile with loan history |
| `verifyKyc(id, employeeId)` | customer_id, verifier | Customer | Mark KYC as verified |
| `checkKycExpiry()` | none | Customer[] | Get customers with KYC due/overdue |
| `canTransact(id)` | customer_id | bool + reason | Check if customer is clear for transactions |
| `updateRetentionExpiry(id)` | customer_id | void | Update to 5 years from now |

---

## 3. Customer ID Service (`app/Services/Customer/CustomerIdService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `addId(customerId, data)` | customer_id, ID details + files | CustomerIdRecord | Add encrypted ID document |
| `verifyId(recordId, employeeId)` | record_id, verifier | CustomerIdRecord | Mark ID as verified |
| `getIds(customerId)` | customer_id | CustomerIdRecord[] | List customer's IDs |
| `decryptIdNumber(recordId)` | record_id | string | Decrypt ID number for authorized view |

---

## 4. Sanctions Service (`app/Services/Compliance/SanctionsService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `uploadList(file, listType)` | CSV file, list name | UploadResult | Parse and store sanctions list |
| `screenCustomer(customerId)` | customer_id | ScreeningResult | Match customer against all lists |
| `screenAll()` | none | ScreeningResult[] | Periodic batch screening |
| `reviewMatch(screeningId, decision)` | screening_id, CLEARED/BLOCKED | SanctionsScreening | Compliance officer decision |
| `getScreeningHistory(customerId)` | customer_id | SanctionsScreening[] | Screening audit trail |

---

## 5. Loan Service (`app/Services/Loan/LoanService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `create(data)` | LoanCreateRequest | Loan | Create loan (after all validations) |
| `getById(id)` | loan_id | Loan (with relations) | Get loan details |
| `search(filters)` | status, branch, customer, date range | Loan[] | Search/filter loans |
| `getByTicket(ticketNumber)` | ticket_number | Loan | Lookup by pawn ticket |
| `validatePrerequisites(loanData)` | loan creation data | ValidationResult | Check all requirements before release |
| `release(loanId, tellerId)` | loan_id, teller_id | Loan | Finalize loan release |
| `transitionStatus(loanId, newStatus, reason)` | loan_id, status, reason | Loan | Validated status change |
| `generateTicketNumber(branchId)` | branch_id | string | Next sequential ticket number |
| `getLoansByStatus(branchId, status)` | branch_id, status | Loan[] | Portfolio by status |

---

## 6. Appraisal Service (`app/Services/Loan/AppraisalService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `recordAppraisal(data)` | item details, photos, appraiser_id | AppraisalRecord | Save appraisal |
| `getApplicableRate(branchId, category, amount)` | branch, category, principal | decimal | Get rate from schedule |
| `getLtvRange(branchId, category)` | branch, category | {min, max} | Get allowed LTV range |
| `calculatePrincipal(appraisedValue, ltvPercent)` | value, percentage | decimal | Compute loan amount |
| `calculateServiceCharge(principal)` | principal amount | decimal | LEAST(principal*0.01, 5.00) |

---

## 7. TILA Service (`app/Services/Loan/TilaService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `generateDisclosure(loanData)` | loan parameters | TilaDisclosure | Generate disclosure record |
| `generatePdf(disclosureId)` | disclosure_id | binary (PDF) | Render disclosure PDF |
| `acknowledge(disclosureId)` | disclosure_id | TilaDisclosure | Mark as signed by pawner |

---

## 8. Interest Service (`app/Services/Interest/InterestService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `computeRegularInterest(loanId)` | loan_id | InterestAccrual | Monthly interest for active loan |
| `computePostMaturityInterest(loanId)` | loan_id | InterestAccrual | Grace period interest |
| `computeLiquidatedDamages(loanId)` | loan_id | InterestAccrual | 2% per month of principal |
| `getRedemptionAmount(loanId)` | loan_id | RedemptionBreakdown | Real-time total owed |
| `getCumulativeInterest(loanId)` | loan_id | decimal | Running total |
| `runDailyAccruals()` | none | void | Scheduled job — compute all pending accruals |

---

## 9. Payment Service (`app/Services/Payment/PaymentService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `processRedemption(loanId, paymentData)` | loan_id, amount, method | Payment | Full redemption |
| `processRenewal(loanId, paymentData)` | loan_id, amount, method | {Payment, NewLoan} | Renewal with new loan |
| `processPartialPayment(loanId, paymentData)` | loan_id, amount, method | Payment | Partial per branch policy |
| `detectOverpayment(loanId, amount)` | loan_id, amount_paid | OverpaymentResult | Check if paying too much |
| `checkDuplicate(loanId)` | loan_id | bool | Is loan already redeemed? |
| `getBranchPaymentPolicy(branchId)` | branch_id | PaymentPolicy | Get partial/renewal config |

---

## 10. Notice Service (`app/Services/Notice/NoticeService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `generateWrittenNotice(loanId, auctionDetails)` | loan_id, date/time/place | Notice | Create written notice |
| `recordDelivery(noticeId, method, confirmed)` | notice_id, delivery data | Notice | Track delivery |
| `recordPublication(loanId, publicationData)` | loan_id, newspapers, dates | Notice | Record newspaper publication |
| `validateAuctionPrereqs(loanId)` | loan_id | PrereqResult | Check notice + publication done |

---

## 11. Auction Service (`app/Services/Auction/AuctionService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `schedule(loanId, auctionData)` | loan_id, date/time/location/auctioneer | Auction | Schedule with validation |
| `recordResult(auctionId, resultData)` | auction_id, bid/buyer | Auction | Record outcome |
| `calculateSurplus(auctionId)` | auction_id | decimal | Bid - obligation |
| `validateAuctioneer(employeeId)` | employee_id | bool | Check licensed |
| `validateLocation(branchId, location)` | branch_id, location | bool | Same city/municipality |
| `preventSelfBid(buyerName, branchId)` | buyer name, branch | bool | Pactum commissorium check |

---

## 12. Surplus Service (`app/Services/Surplus/SurplusService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `createFromAuction(auctionId)` | auction_id | SurplusProceeds | Create surplus record |
| `processClaim(surplusId, paymentData)` | surplus_id, payment | SurplusProceeds | Record claim payment |
| `checkExpiringClaims()` | none | SurplusProceeds[] | Get approaching deadlines |
| `markExpired()` | none | void | Set expired flag for past-deadline |
| `sendReminders()` | none | void | 9-month and 11-month alerts |

---

## 13. Compliance Service (`app/Services/Compliance/ComplianceService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `detectCtrThreshold(loanId)` | loan_id | bool | Check if ≥₱500,000 |
| `createCtr(loanId)` | loan_id | AmlReport | Generate pending CTR |
| `createStr(loanId, redFlags)` | loan_id, indicators | AmlReport | Generate STR |
| `fileCtr(reportId, amlcRef)` | report_id, reference | AmlReport | Mark as filed |
| `getOverdueReports()` | none | AmlReport[] | Past filing deadline |
| `checkRetentionExpiry()` | none | Record[] | Records approaching expiry |

---

## 14. Configuration Service (`app/Services/Configuration/ConfigurationService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `setRateSchedule(branchId, schedule)` | branch_id, rates array | RateSchedule | Configure interest rates |
| `getRateSchedule(branchId)` | branch_id | RateSchedule | Get current schedule |
| `setLtvRanges(branchId, ranges)` | branch_id, ranges array | LtvConfig | Configure LTV ranges |
| `getLtvRanges(branchId)` | branch_id | LtvConfig | Get LTV ranges |
| `setPaymentPolicy(branchId, policy)` | branch_id, policy data | PaymentPolicy | Configure partial/renewal |
| `getPaymentPolicy(branchId)` | branch_id | PaymentPolicy | Get payment policy |

---

## 15. Audit Service (`app/Services/Audit/AuditService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `log(action, table, recordId, before, after)` | action details | AuditLog | Append audit entry |
| `search(filters)` | employee, table, date range, action | AuditLog[] | Query logs |
| `export(filters, format)` | search filters, format | binary | Export for audits |

---

## 16. Report Service (`app/Services/Report/ReportService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `complianceDashboard(branchId)` | branch_id | DashboardData | Aggregate compliance metrics |
| `loanPortfolio(branchId, filters)` | branch_id, filters | PortfolioData | Loan summary by status |
| `amlReport(dateRange)` | start, end date | AmlReportData | AML compliance report |
| `auctionProceeds(branchId, dateRange)` | branch_id, dates | AuctionReportData | Auction results summary |
| `exportPdf(reportType, data)` | type, data | binary | PDF generation |
| `exportExcel(reportType, data)` | type, data | binary | Excel generation |

---

## 17. Inventory Service (`app/Services/Inventory/InventoryService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `intakeItem(loanId, storageData)` | loan_id, location, condition | InventoryRecord | Record item received into vault |
| `assignLocation(recordId, location)` | record_id, vault/shelf ref | InventoryRecord | Assign storage location |
| `recordMovement(recordId, type, notes)` | record_id, movement type | MovementLog | Log item movement (inspect/transfer) |
| `releaseItem(recordId, reason)` | record_id, REDEEMED/AUCTIONED | InventoryRecord | Mark item as released from vault |
| `getByLocation(branchId, location)` | branch_id, location | InventoryRecord[] | List items at location |
| `getByLoan(loanId)` | loan_id | InventoryRecord | Get item's current storage info |
| `getBranchInventory(branchId, filters)` | branch_id, filters | InventoryRecord[] | Full branch inventory |
| `reconcile(branchId, physicalCount)` | branch_id, count data | ReconciliationResult | Compare system vs physical count |
| `updateInsuranceStatus(recordId, insured)` | record_id, bool | InventoryRecord | Track insurance per MORNBFI |
| `getInventoryDashboard(branchId)` | branch_id | DashboardData | Counts by category, location, status |

---

## 18. Contract Service (`app/Services/Contract/ContractService.php`)

| Method | Input | Output | Purpose |
|--------|-------|--------|---------|
| `generateFromLoan(loanId)` | loan_id | Contract | Create contract record from loan data |
| `generatePdf(contractId)` | contract_id | binary (PDF) | Render contract document PDF |
| `reprint(contractId, reason)` | contract_id, reason | Contract | Reprint with audit trail |
| `amendForRenewal(originalContractId, newLoanId)` | original, new loan | Contract | Create amendment contract |
| `getByLoan(loanId)` | loan_id | Contract | Get contract for loan |
| `search(filters)` | ticket, customer, date, status | Contract[] | Search contracts |
| `updateStatus(contractId, status)` | contract_id, status | Contract | Track contract lifecycle |
| `getTemplate(branchId)` | branch_id | ContractTemplate | Get branch contract template |
| `updateTemplate(branchId, template)` | branch_id, template data | ContractTemplate | Update contract template |
