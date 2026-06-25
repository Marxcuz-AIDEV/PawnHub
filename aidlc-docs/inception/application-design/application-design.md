# Application Design — Pawnshop Loan Monitoring System (Consolidated)

## 1. Architecture Summary

| Aspect | Decision |
|--------|----------|
| Pattern | Modular Monolith (Backend) + SPA (Frontend) |
| Backend | Laravel 10, PHP 8.2+, REST API |
| Frontend | Vue 3 + TypeScript + PrimeVue + Tailwind CSS |
| Database | MySQL 8+ with AES encryption |
| Cache/Queue | Redis |
| Storage | DigitalOcean Spaces (S3-compatible) |
| Auth | Laravel Sanctum + JWT + Google2FA (TOTP) |
| Permissions | Spatie Laravel Permission 6 |
| API Version | `/api/v1/` prefix |

---

## 2. Backend Module Map (16 Modules)

| # | Module | Domain | Key Service | R1 MVP |
|---|--------|--------|-------------|--------|
| 1 | Auth | Identity | AuthService | ✅ |
| 2 | Customer | Customer | CustomerService | ✅ |
| 3 | CustomerID | Customer | CustomerIdService | ✅ |
| 4 | Sanctions | Compliance | SanctionsService | ✅ |
| 5 | Loan | Loan | LoanService | ✅ |
| 6 | Appraisal | Loan | AppraisalService | ✅ |
| 7 | TILA | Loan | TilaService | ✅ |
| 8 | Interest | Interest | InterestService | ✅ |
| 9 | Payment | Payment | PaymentService | ✅ |
| 10 | Notice | Notice | NoticeService | R2 |
| 11 | Auction | Auction | AuctionService | R2 |
| 12 | Surplus | Auction | SurplusService | R2 |
| 13 | Compliance | Compliance | ComplianceService | ✅ (basic) |
| 14 | Configuration | Config | ConfigurationService | ✅ |
| 15 | Audit | Security | AuditService | ✅ |
| 16 | Report | Reporting | ReportService | R3 |
| — | Complaint | Support | ComplaintService | R3 |
| — | Breach | Security | BreachService | R2 |
| — | Branch | Admin | — (Eloquent) | ✅ |
| — | Employee | Admin | — (Eloquent) | ✅ |

---

## 3. Frontend Architecture

### SPA Structure (per team standards)
```
src/
├── components/
│   ├── auth-page/          # Login, MFA, Register components
│   ├── customer/           # Customer form, search, profile
│   ├── loan/               # Appraisal, ticket, release wizard
│   ├── payment/            # Redemption, renewal, partial
│   ├── dashboard/          # Role-specific dashboard widgets
│   ├── configuration/      # Rate schedule, LTV, policies
│   ├── compliance/         # CTR, STR, sanctions
│   └── webkit/             # Wb-prefixed reusable components
├── composables/
│   ├── network.ts          # useApiCall wrapper
│   ├── theme.ts            # Dark mode
│   ├── sidebar.ts          # Navigation
│   └── auth.ts             # Token management
├── stores/                 # Pinia stores (*.store.ts)
├── views/                  # Page-level components (*Page.vue)
├── router/                 # Route definitions + guards
├── typings/                # TypeScript interfaces (*.types.ts)
├── utils/                  # Pure utilities
└── plugins/                # Vue plugin registrations
```

### Route Guards
- `authType: 'authenticated'` — requires valid JWT
- `authType: 'guest'` — login/register only
- `roles: ['BRANCH_MANAGER', 'SYSTEM_ADMIN']` — role-based access
- MFA verification guard (redirects to MFA page if not verified)

---

## 4. Key Architectural Decisions

### 4.1 Encryption Strategy (MySQL)
- **At-rest encryption**: MySQL `AES_ENCRYPT(data, key)` / `AES_DECRYPT(data, key)` for sensitive fields
- **Key management**: Encryption key in `.env` (`APP_ENCRYPTION_KEY`), accessed via `config('app.encryption_key')`
- **Encrypted fields**: ID numbers, ID document scans, specimen signatures, buyer ID numbers
- **Laravel accessor/mutator pattern**: Encrypt on set, decrypt on get (transparent to services)

### 4.2 Audit Logging Strategy
- **Automatic logging via Eloquent Observer**: All models extend a base `Auditable` trait
- **Observer captures**: before/after values on create, update, delete
- **Request middleware**: Captures employee_id, IP, user_agent, session_id
- **Append-only table**: No UPDATE/DELETE grants on audit_logs table
- **Partitioned by year**: For query performance with 10-year retention

### 4.3 Status Transition Engine
- **Database-level**: MySQL trigger validates transitions (prevent invalid state changes)
- **Application-level**: `LoanStatusMachine` class defines valid transitions with guards
- **History tracking**: Every transition creates `loan_status_history` record
- **Pactum commissorium**: No transition path exists from any status to "pawnshop owned"

### 4.4 Interest Computation Engine
- **Daily scheduled job**: Laravel scheduler runs `InterestService::runDailyAccruals()`
- **Idempotent**: Checks if accrual already exists for the period before creating
- **Real-time query**: `getRedemptionAmount()` computes on-the-fly for teller display
- **Three accrual types**: REGULAR, POST_MATURITY, LIQUIDATED_DAMAGES

### 4.5 File Storage
- **Provider**: DigitalOcean Spaces (S3-compatible) via `league/flysystem-aws-s3-v3`
- **Organization**: `/{branch_id}/{entity_type}/{record_id}/{filename}`
- **Encryption**: Files encrypted before upload (application-level AES-256)
- **Access**: Signed URLs with short expiry for authorized views

### 4.6 Quick Login (Dev/Demo Only)
- **Environment guard**: `APP_ENV !== 'production'` check in controller AND frontend
- **Route**: `POST /api/v1/auth/quick-login` — accepts `role` parameter
- **Implementation**: Looks up seeded user for role, generates JWT, bypasses MFA
- **Frontend**: Conditional panel on login page with role buttons

---

## 5. Database Schema Highlights

### Tables (R1 MVP — 14 tables)
1. branches
2. employees
3. customers
4. customer_ids
5. sanctions_screenings
6. loans
7. loan_status_history
8. interest_accruals
9. tila_disclosures
10. payments
11. aml_reports
12. audit_logs
13. sessions
14. rate_schedules (new — configuration)
15. ltv_configurations (new — configuration)
16. branch_policies (new — configuration)
17. inventory_items (new — inventory)
18. inventory_movements (new — inventory)
19. contracts (new — contract management)
20. contract_templates (new — contract management)

### New Configuration Tables (Not in original schema doc)

**rate_schedules**
| Column | Type | Description |
|--------|------|-------------|
| rate_schedule_id | UUID PK | |
| branch_id | UUID FK | |
| item_category | VARCHAR(30) | Matches loan item_category enum |
| amount_tier_min | DECIMAL(12,2) | Lower bound of tier |
| amount_tier_max | DECIMAL(12,2) | Upper bound of tier |
| monthly_rate | DECIMAL(5,4) | Interest rate for this tier |
| effective_date | DATE | When this rate became active |
| is_active | BOOLEAN | Soft-delete |
| created_by | UUID FK | Branch Manager who set it |
| created_at | TIMESTAMPTZ | |

**ltv_configurations**
| Column | Type | Description |
|--------|------|-------------|
| ltv_config_id | UUID PK | |
| branch_id | UUID FK | |
| item_category | VARCHAR(30) | Matches loan item_category enum |
| min_ltv_percent | DECIMAL(5,2) | Minimum LTV % |
| max_ltv_percent | DECIMAL(5,2) | Maximum LTV % |
| is_active | BOOLEAN | |
| created_by | UUID FK | |
| created_at | TIMESTAMPTZ | |

**branch_policies**
| Column | Type | Description |
|--------|------|-------------|
| policy_id | UUID PK | |
| branch_id | UUID FK | UNIQUE |
| partial_payment_allowed | BOOLEAN | |
| partial_payment_extends_maturity | BOOLEAN | |
| partial_payment_minimum | DECIMAL(12,2) | |
| renewal_requires_interest_payment | BOOLEAN | |
| renewal_allows_capitalization | BOOLEAN | |
| updated_by | UUID FK | |
| created_at | TIMESTAMPTZ | |
| updated_at | TIMESTAMPTZ | |

**inventory_items**
| Column | Type | Description |
|--------|------|-------------|
| inventory_id | UUID PK | |
| loan_id | UUID FK | UNIQUE — one inventory record per loan |
| branch_id | UUID FK | |
| storage_location | VARCHAR(100) | Vault/safe/shelf reference |
| intake_date | TIMESTAMPTZ | When item entered vault |
| intake_condition | VARCHAR(20) | EXCELLENT, GOOD, FAIR, POOR |
| is_insured | BOOLEAN | MORNBFI 4168P compliance |
| status | VARCHAR(20) | IN_STORAGE, RELEASED_REDEEMED, RELEASED_AUCTIONED |
| released_date | TIMESTAMPTZ | NULL until released |
| release_reason | VARCHAR(30) | REDEEMED, AUCTIONED, TRANSFERRED |
| notes | TEXT | |
| created_at | TIMESTAMPTZ | |
| updated_at | TIMESTAMPTZ | |

**inventory_movements**
| Column | Type | Description |
|--------|------|-------------|
| movement_id | UUID PK | |
| inventory_id | UUID FK | |
| movement_type | VARCHAR(20) | INTAKE, INSPECTION, TRANSFER, RELEASE |
| from_location | VARCHAR(100) | |
| to_location | VARCHAR(100) | |
| moved_by | UUID FK employees | |
| movement_date | TIMESTAMPTZ | |
| notes | TEXT | |
| created_at | TIMESTAMPTZ | |

**contracts**
| Column | Type | Description |
|--------|------|-------------|
| contract_id | UUID PK | |
| loan_id | UUID FK | |
| contract_number | VARCHAR(20) | Same as pawn ticket number |
| contract_type | VARCHAR(20) | ORIGINAL, RENEWAL, AMENDMENT |
| parent_contract_id | UUID FK | NULL for originals, references original for renewals |
| template_id | UUID FK | Branch template used |
| terms_summary | JSONB | Key terms snapshot (principal, rate, maturity, grace) |
| status | VARCHAR(20) | ACTIVE, RENEWED, FULFILLED, DEFAULTED |
| generated_date | TIMESTAMPTZ | |
| document_path | TEXT | PDF storage path |
| reprint_count | INT DEFAULT 0 | |
| created_by | UUID FK employees | |
| created_at | TIMESTAMPTZ | |
| updated_at | TIMESTAMPTZ | |

**contract_templates**
| Column | Type | Description |
|--------|------|-------------|
| template_id | UUID PK | |
| branch_id | UUID FK | |
| template_name | VARCHAR(100) | |
| template_content | TEXT | HTML/Blade template body |
| version | INT | Incremented on update |
| is_active | BOOLEAN | |
| created_by | UUID FK | |
| created_at | TIMESTAMPTZ | |
| updated_at | TIMESTAMPTZ | |

---

## 6. Cross-Cutting Concerns

| Concern | Implementation |
|---------|---------------|
| Authentication | Sanctum + JWT tokens (stateless API) |
| Authorization | Spatie Permission (roles + permissions) + middleware |
| Encryption | Laravel Crypt facade + custom EncryptionService for DB fields |
| Audit Logging | Eloquent Observer + custom middleware |
| Error Handling | Custom exception handler → standardized JSON responses |
| Validation | Form Request classes (all input validated server-side) |
| Rate Limiting | Laravel throttle middleware |
| CORS | Laravel CORS middleware (configured for SPA origin) |
| Pagination | PaginationHelper facade (per team standards) |
| Response Format | ApiController base class: `$this->success()` / `$this->error()` |

---

## 7. Detailed Design References

For full details, see:
- **Components**: `components.md` — 16 backend modules + frontend views
- **Methods**: `component-methods.md` — method signatures per service
- **Services**: `services.md` — orchestration patterns and event system
- **Dependencies**: `component-dependency.md` — dependency matrix and data flows
