# Service Layer Design — Pawnshop Loan Monitoring System

## Service Architecture Principles

1. **Thin Controllers**: Controllers only validate requests and delegate to services
2. **Constructor DI**: All services injected via Laravel's service container
3. **Single Responsibility**: Each service handles one domain
4. **Transaction Management**: Services wrap multi-table operations in DB transactions
5. **Event-Driven Side Effects**: Services dispatch events; listeners handle notifications, audit logging, compliance checks

---

## Service Registry

### Domain Services (Business Logic)

| Service | Namespace | Injected Dependencies |
|---------|-----------|----------------------|
| AuthService | `App\Services\Auth` | JWTManager, Google2FA, SessionRepository |
| CustomerService | `App\Services\Customer` | CustomerRepository, EncryptionService, AuditService |
| CustomerIdService | `App\Services\Customer` | CustomerIdRepository, EncryptionService, StorageService |
| SanctionsService | `App\Services\Compliance` | SanctionsRepository, CustomerRepository |
| LoanService | `App\Services\Loan` | LoanRepository, AppraisalService, TilaService, AuditService |
| AppraisalService | `App\Services\Loan` | ConfigurationService, StorageService |
| TilaService | `App\Services\Loan` | PdfGenerator |
| InterestService | `App\Services\Interest` | InterestRepository, LoanRepository |
| PaymentService | `App\Services\Payment` | PaymentRepository, InterestService, LoanService, ConfigurationService |
| NoticeService | `App\Services\Notice` | NoticeRepository, StorageService |
| AuctionService | `App\Services\Auction` | AuctionRepository, NoticeService, SurplusService, LoanService |
| SurplusService | `App\Services\Surplus` | SurplusRepository, PaymentService |
| ComplianceService | `App\Services\Compliance` | AmlRepository, LoanRepository, CustomerRepository |
| ComplaintService | `App\Services\Complaint` | ComplaintRepository |
| ConfigurationService | `App\Services\Configuration` | ConfigRepository |
| ReportService | `App\Services\Report` | Multiple repositories, PdfGenerator, ExcelExporter |
| AuditService | `App\Services\Audit` | AuditRepository |
| BreachService | `App\Services\Breach` | BreachRepository, AuditService |

### Infrastructure Services (Cross-Cutting)

| Service | Namespace | Purpose |
|---------|-----------|---------|
| EncryptionService | `App\Services\Infrastructure` | AES-256 encrypt/decrypt via MySQL functions |
| StorageService | `App\Services\Infrastructure` | S3-compatible file storage (DO Spaces) |
| PdfGenerator | `App\Services\Infrastructure` | PDF document generation (DomPDF or Snappy) |
| ExcelExporter | `App\Services\Infrastructure` | Excel/CSV export (Laravel Excel / Maatwebsite) |
| NotificationService | `App\Services\Infrastructure` | In-app alert dispatch |

---

## Service Orchestration Patterns

### Pattern 1: Loan Origination Workflow
```
LoanController::store()
  → LoanService::create()
    → CustomerService::canTransact(customerId)        // KYC + sanctions check
    → AppraisalService::getApplicableRate()           // Rate from schedule
    → AppraisalService::calculateServiceCharge()      // BSP-compliant charge
    → TilaService::generateDisclosure()               // RA 3765 compliance
    → LoanService::generateTicketNumber()             // Sequential ticket
    → LoanService::validatePrerequisites()            // Final checklist
    → DB::transaction {
        Loan::create()
        LoanStatusHistory::create()                   // Initial status log
        TilaDisclosure::create()
      }
    → Event: LoanCreated
      → Listener: ComplianceService::detectCtrThreshold()  // AMLA check
      → Listener: AuditService::log()                      // Audit trail
      → Listener: CustomerService::updateRetentionExpiry() // AMLA retention
```

### Pattern 2: Redemption Workflow
```
PaymentController::redeem()
  → PaymentService::processRedemption()
    → PaymentService::checkDuplicate(loanId)          // Prevent double-pay
    → InterestService::getRedemptionAmount(loanId)    // Current amount owed
    → PaymentService::detectOverpayment()             // Solutio indebiti check
    → PaymentService::getBranchPaymentPolicy()        // Branch rules
    → DB::transaction {
        Payment::create()
        LoanService::transitionStatus(REDEEMED)
        LoanStatusHistory::create()
      }
    → Event: LoanRedeemed
      → Listener: AuditService::log()
      → Listener: NotificationService::alert()
```

### Pattern 3: Auction Scheduling Workflow
```
AuctionController::schedule()
  → AuctionService::schedule()
    → NoticeService::validateAuctionPrereqs(loanId)   // Notice + publication check
    → AuctionService::validateAuctioneer()            // Licensed check
    → AuctionService::validateLocation()              // Same city/municipality
    → DB::transaction {
        Auction::create(status: SCHEDULED)
        LoanService::transitionStatus(FOR_AUCTION)
        LoanStatusHistory::create()
      }
    → Event: AuctionScheduled
      → Listener: AuditService::log()
```

### Pattern 4: Daily Scheduled Jobs
```
Kernel::schedule()
  → InterestService::runDailyAccruals()               // Compute interest for all active/grace loans
  → LoanService::autoTransitionStatuses()             // ACTIVE→MATURED→GRACE based on dates
  → SurplusService::markExpired()                     // Expire past-deadline surpluses
  → SurplusService::sendReminders()                   // 9-month, 11-month alerts
  → ComplianceService::getOverdueReports()            // Alert for overdue CTRs
  → CustomerService::checkKycExpiry()                 // KYC update reminders
```

---

## Event System

### Domain Events

| Event | Dispatched By | Listeners |
|-------|--------------|-----------|
| `UserRegistered` | AuthService | Send welcome notification, Log audit |
| `CustomerCreated` | CustomerService | Screen sanctions, Log audit |
| `LoanCreated` | LoanService | CTR threshold check, Update retention, Log audit |
| `LoanRedeemed` | PaymentService | Log audit, Notify branch manager |
| `LoanRenewed` | PaymentService | CTR threshold check, Log audit |
| `LoanStatusChanged` | LoanService | Log status history, Update dashboard |
| `PaymentReceived` | PaymentService | Log audit, Check overpayment |
| `AuctionCompleted` | AuctionService | Create surplus record, Log audit |
| `SurplusClaimed` | SurplusService | Log audit, Process payment |
| `CtrCreated` | ComplianceService | Set deadline alert, Log audit |
| `BreachDiscovered` | BreachService | Start 72-hour timer, Notify DPO |

---

## Queue Configuration

Per team standards — named Redis queues:

| Queue | Purpose | Jobs |
|-------|---------|------|
| `default` | General background tasks | Report generation, Excel export |
| `otp` | MFA code delivery | TOTP verification logging |
| `emails` | Email notifications (future R2+) | KYC reminders, breach notifications |
| `dev_alerts` | Developer/admin alerts | System health, overdue compliance |

---

## Middleware Stack

| Middleware | Purpose | Applied To |
|------------|---------|-----------|
| `auth:sanctum` | JWT authentication | All API routes (except login/register) |
| `mfa.verified` | Ensure MFA completed | All authenticated routes |
| `role:X` | Role-based access | Per-route group |
| `permission:X` | Permission check (Spatie) | Per-endpoint |
| `audit.log` | Auto-log API actions | All routes |
| `throttle:api-users` | Rate limiting | All API routes |
| `session.timeout` | 15-minute timeout check | All authenticated routes |

---

## API Route Structure

```
routes/api/
├── auth.routes.php          // login, logout, register, mfa, quick-login
├── customer.routes.php      // CRUD, search, KYC, IDs
├── loan.routes.php          // CRUD, search, release, status
├── interest.routes.php      // accruals, redemption amount
├── payment.routes.php       // redeem, renew, partial
├── notice.routes.php        // CRUD, delivery, publication
├── auction.routes.php       // schedule, result, surplus
├── compliance.routes.php    // CTR, STR, sanctions, reports
├── complaint.routes.php     // CRUD, resolve, escalate
├── configuration.routes.php // rates, LTV, policies
├── report.routes.php        // dashboard, portfolio, exports
├── audit.routes.php         // search, export
├── breach.routes.php        // CRUD, notify
├── branch.routes.php        // CRUD
└── employee.routes.php      // CRUD, roles, approve
```

All routes prefixed with `/api/v1/` per team standards.
