# Component Dependencies — Pawnshop Loan Monitoring System

## Dependency Matrix

### Backend Service Dependencies

```
                    Auth  Cust  CustID  Sanct  Loan  Appr  TILA  Intrs  Pay  Notc  Auct  Surp  Comp  Conf  Audit  Rpt  Breach
Auth                 -     -      -       -     -     -     -      -     -    -      -     -     -     -      -     -     -
Customer             -     -      ●       ●     -     -     -      -     -    -      -     -     -     -      ●     -     -
CustomerID           -     ●      -       -     -     -     -      -     -    -      -     -     -     -      -     -     -
Sanctions            -     ●      -       -     -     -     -      -     -    -      -     -     -     -      -     -     -
Loan                 -     ●      -       -     -     ●     ●      -     -    -      -     -     -     -      ●     -     -
Appraisal            -     -      -       -     -     -     -      -     -    -      -     -     -     ●      -     -     -
TILA                 -     -      -       -     -     -     -      -     -    -      -     -     -     -      -     -     -
Interest             -     -      -       -     ●     -     -      -     -    -      -     -     -     -      -     -     -
Payment              -     -      -       -     ●     -     -      ●     -    -      -     -     -     ●      -     -     -
Notice               -     -      -       -     -     -     -      -     -    -      -     -     -     -      -     -     -
Auction              -     -      -       -     ●     -     -      -     -    ●      -     ●     -     -      -     -     -
Surplus              -     -      -       -     -     -     -      -     ●    -      -     -     -     -      -     -     -
Compliance           -     ●      -       -     ●     -     -      -     -    -      -     -     -     -      -     -     -
Configuration        -     -      -       -     -     -     -      -     -    -      -     -     -     -      -     -     -
Audit                -     -      -       -     -     -     -      -     -    -      -     -     -     -      -     -     -
Report               -     ●      -       -     ●     -     -      ●     ●    ●      ●     ●     ●     -      ●     -     -
Breach               -     -      -       -     -     -     -      -     -    -      -     -     -     -      ●     -     -
```

● = depends on (row depends on column)

---

## Dependency Graph (Layered)

```
+-----------------------------------------------------------------------+
|                        PRESENTATION LAYER                               |
|   Vue 3 SPA (Pages, Components, Stores, Router)                        |
+-----------------------------------------------------------------------+
                                |
                          REST API (JSON)
                                |
+-----------------------------------------------------------------------+
|                        API LAYER (Controllers)                          |
|   AuthController | CustomerController | LoanController | ...           |
+-----------------------------------------------------------------------+
                                |
+-----------------------------------------------------------------------+
|                        SERVICE LAYER                                    |
|                                                                        |
|  +------------------+  +------------------+  +-------------------+     |
|  | Auth Domain      |  | Customer Domain  |  | Loan Domain       |     |
|  | - AuthService    |  | - CustomerService|  | - LoanService     |     |
|  |                  |  | - CustomerIdSvc  |  | - AppraisalService|     |
|  |                  |  | - SanctionsService|  | - TilaService     |     |
|  +------------------+  +------------------+  +-------------------+     |
|                                                                        |
|  +------------------+  +------------------+  +-------------------+     |
|  | Interest Domain  |  | Payment Domain   |  | Auction Domain    |     |
|  | - InterestService|  | - PaymentService |  | - AuctionService  |     |
|  |                  |  |                  |  | - SurplusService  |     |
|  +------------------+  +------------------+  +-------------------+     |
|                                                                        |
|  +------------------+  +------------------+  +-------------------+     |
|  | Compliance Domain|  | Config Domain    |  | Support Domain    |     |
|  | - ComplianceService| - ConfigService   |  | - NoticeService   |     |
|  | - SanctionsService|                    |  | - ComplaintService|     |
|  |                  |  |                  |  | - ReportService   |     |
|  +------------------+  +------------------+  +-------------------+     |
|                                                                        |
|  +------------------+  +------------------+                            |
|  | Audit Domain     |  | Breach Domain    |                            |
|  | - AuditService   |  | - BreachService  |                            |
|  +------------------+  +------------------+                            |
+-----------------------------------------------------------------------+
                                |
+-----------------------------------------------------------------------+
|                     INFRASTRUCTURE LAYER                                |
|  EncryptionService | StorageService | PdfGenerator | ExcelExporter     |
|  NotificationService | CacheService                                    |
+-----------------------------------------------------------------------+
                                |
+-----------------------------------------------------------------------+
|                        DATA LAYER                                       |
|  MySQL 8 | Redis | DigitalOcean Spaces (S3)                           |
+-----------------------------------------------------------------------+
```

---

## Critical Dependency Chains

### 1. Loan Origination Chain (Must be sequential)
```
Customer (KYC verified) → Sanctions (clear) → Appraisal → Configuration (rate/LTV) → TILA → Loan → [CTR check]
```

### 2. Redemption Chain
```
Loan (exists, not auctioned) → Interest (compute total) → Payment (process) → Loan (status update)
```

### 3. Auction Chain (Must be sequential)
```
Loan (grace expired) → Notice (written, delivered) → Notice (newspaper, 6 days) → Auction (schedule) → Auction (result) → Surplus (if applicable)
```

### 4. Compliance Chain
```
Loan/Payment (threshold detected) → Compliance (CTR created) → Compliance (filed within 5 days)
```

---

## Data Flow Between Modules

### Customer → Loan
- Customer ID referenced as FK on loan
- KYC status checked before loan creation
- Sanctions status checked before loan creation

### Loan → Interest
- Loan provides: principal, rate, loan_date, maturity_date, status
- Interest computes: accruals per period, cumulative totals

### Loan + Interest → Payment
- Loan provides: status, item info
- Interest provides: current redemption amount
- Payment processes: amount, method, type

### Loan → Notice → Auction
- Loan provides: customer address, expiry date
- Notice provides: written + publication proof
- Auction validates: all notices exist before scheduling

### Auction → Surplus
- Auction provides: winning bid, total obligation
- Surplus creates: record if bid > obligation

### Configuration → Loan/Appraisal/Payment
- Rate schedules feed into appraisal
- LTV ranges constrain principal calculation
- Payment policies determine partial/renewal behavior

---

## Module Independence for Parallel Development

| Module | Can Be Built In Parallel With | Blocked By |
|--------|-------------------------------|-----------|
| Auth | All (built first in Foundation unit) | Nothing |
| Configuration | All (after Foundation) | Auth/Foundation |
| Customer | Configuration | Auth/Foundation |
| Loan | Configuration | Auth/Foundation, Customer |
| Interest | Nothing else | Loan |
| Payment | Nothing else | Loan, Interest |
| Notice | Configuration | Loan (R2) |
| Auction | Nothing else | Notice, Loan (R2) |
| Surplus | Nothing else | Auction (R2) |
| Compliance | Configuration | Customer, Loan (R2) |
| Complaint | Nothing else | Customer (R3) |
| Report | Nothing else | All data modules (R3) |
| Audit | All (cross-cutting from Foundation) | Auth/Foundation |
| Breach | Nothing else | Audit (R2) |
