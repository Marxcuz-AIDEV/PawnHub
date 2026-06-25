# Code Generation Plan — Unit 1: Foundation & Auth

## Unit Context

| Aspect | Detail |
|--------|--------|
| **Unit** | Unit 1: Foundation & Auth |
| **Stories** | US-X.4 (Quick Login), US-8.1 (RBAC framework), US-8.5 (Session Security) |
| **Dependencies** | None (first unit — no prior units) |
| **Code Root** | `/Users/marxcuz/LOAN MGMT FACILITY/` |
| **Backend Path** | `webkit-api/` |
| **Frontend Path** | `webkit-spa-prime/` |
| **Database** | MySQL 8+ |
| **Test Framework** | PHPUnit 10 (backend), Vitest (frontend) |

## Generation Sequence (18 Steps)

---

### Step 1: Laravel Project Scaffolding
- [x] Create `webkit-api/` Laravel 10 project structure
- [x] Create `composer.json` with all required dependencies
- [x] Create `.env.example` with all environment variables
- [x] Create base directory structure (app/, routes/, database/, tests/, config/, docker/)
- [ ] Configure `config/app.php`, `config/auth.php`, `config/database.php`

### Step 2: Docker Environment
- [x] Create `docker-compose.yml` (6 services: nginx, app, mysql, redis, queue-worker, scheduler)
- [x] Create `Dockerfile` (PHP 8.2-FPM Alpine with extensions)
- [x] Create `docker/nginx/nginx.conf`
- [x] Create `docker/php/php.ini` and `docker/php/php-fpm.conf`
- [x] Create `docker/mysql/my.cnf`
- [x] Create `.dockerignore`

### Step 3: Database Migrations (All R1 Tables)
- [ ] Create migration: `branches` table
- [ ] Create migration: `employees` table (with approval fields)
- [ ] Create migration: `sessions` table
- [ ] Create migration: `audit_logs` table (partitioned by year)
- [ ] Create migration: `customers` table
- [ ] Create migration: `customer_ids` table
- [ ] Create migration: `sanctions_screenings` table
- [ ] Create migration: `loans` table (with all constraints)
- [ ] Create migration: `loan_status_history` table
- [ ] Create migration: `interest_accruals` table
- [ ] Create migration: `tila_disclosures` table
- [ ] Create migration: `payments` table
- [ ] Create migration: `aml_reports` table
- [ ] Create migration: `rate_schedules` table
- [ ] Create migration: `ltv_configurations` table
- [ ] Create migration: `branch_policies` table
- [ ] Create migration: `inventory_items` table
- [ ] Create migration: `inventory_movements` table
- [ ] Create migration: `contracts` table
- [ ] Create migration: `contract_templates` table
- [ ] Create migration: Spatie permission tables
- [ ] Create migration: `data_breach_incidents` table
- [ ] Create migration: `complaints` table
- [ ] Create migration: `notices` table
- [ ] Create migration: `auctions` table
- [ ] Create migration: `surplus_proceeds` table

### Step 4: Eloquent Models (Unit 1 Core)
- [ ] Create `Employee` model with relationships, casts, hidden attributes
- [ ] Create `Branch` model with relationships
- [ ] Create `Session` model (custom — not Laravel sessions)
- [ ] Create `AuditLog` model (read-only, no update/delete)
- [ ] Create base `ApiModel` trait (soft deletes, UUID, timestamps)

### Step 5: Enums
- [ ] Create `App\Enums\Role` enum (6 roles)
- [ ] Create `App\Enums\Permission` enum (all permissions)
- [ ] Create `App\Enums\AuditAction` enum (CREATE, READ, UPDATE, DELETE, LOGIN, LOGOUT, EXPORT, PRINT)
- [ ] Create `App\Enums\ApiErrorCode` enum (all error codes)

### Step 6: Auth Service & Controller
- [ ] Create `App\Services\Auth\AuthService.php` (login, verifyMfa, logout, quickLogin, register, approve, lock)
- [ ] Create `App\Http\Controllers\Auth\LoginController.php`
- [ ] Create `App\Http\Controllers\Auth\MfaController.php`
- [ ] Create `App\Http\Controllers\Auth\RegisterController.php`
- [ ] Create `App\Http\Controllers\Auth\QuickLoginController.php`
- [ ] Create `App\Http\Requests\Auth\LoginRequest.php`
- [ ] Create `App\Http\Requests\Auth\RegisterRequest.php`
- [ ] Create `App\Http\Requests\Auth\VerifyMfaRequest.php`

### Step 7: Middleware
- [ ] Create `App\Http\Middleware\SessionTimeout.php` (15-min check)
- [ ] Create `App\Http\Middleware\MfaVerified.php`
- [ ] Create `App\Http\Middleware\AuditLogMiddleware.php`
- [ ] Create `App\Http\Middleware\QuickLoginGuard.php` (blocks in production)
- [ ] Register middleware in `app/Http/Kernel.php`

### Step 8: Audit Service & Observer
- [ ] Create `App\Services\Audit\AuditService.php` (log, search, export)
- [ ] Create `App\Observers\AuditObserver.php` (auto-log CRUD)
- [ ] Create `App\Traits\Auditable.php` trait
- [ ] Register observer in `AppServiceProvider`

### Step 9: RBAC Setup (Spatie Permission)
- [ ] Create `database/seeders/RolePermissionSeeder.php` (6 roles + all permissions)
- [ ] Configure Spatie permission in `config/permission.php`
- [ ] Create permission middleware registration

### Step 10: Base API Structure
- [ ] Create `App\Http\Controllers\ApiController.php` (success/error response methods)
- [ ] Create `App\Exceptions\Handler.php` (custom exception handling → JSON)
- [ ] Create `App\Helpers\PaginationHelper.php` facade
- [ ] Create `routes/api/auth.routes.php`
- [ ] Create `routes/api.php` (loads all route files)
- [ ] Configure API rate limiting in `RouteServiceProvider`

### Step 11: Database Seeders
- [ ] Create `database/seeders/BranchSeeder.php` (Manila demo branch)
- [ ] Create `database/seeders/EmployeeSeeder.php` (6 demo users, all roles)
- [ ] Create `database/seeders/DatabaseSeeder.php` (orchestrates all seeders)
- [ ] Create `database/factories/EmployeeFactory.php`
- [ ] Create `database/factories/BranchFactory.php`

### Step 12: Auth Unit Tests (PHPUnit)
- [ ] Create `tests/Unit/Services/AuthServiceTest.php` (UT-1.1 to UT-1.17)
- [ ] Create `tests/Unit/Services/RegistrationTest.php` (UT-2.1 to UT-2.7)
- [ ] Create `tests/Unit/Middleware/RbacTest.php` (UT-3.1 to UT-3.7)
- [ ] Create `tests/Unit/Services/AuditServiceTest.php` (UT-4.1 to UT-4.6)
- [ ] Create `tests/Feature/Auth/LoginFlowTest.php` (FT-1.1 to FT-1.6)
- [ ] Create `tests/Feature/Auth/RbacEnforcementTest.php` (FT-2.1 to FT-2.3)
- [ ] Configure `phpunit.xml` with test suites and environment

### Step 13: CI/CD Configuration
- [ ] Create `.gitlab-ci.yml` (lint, test, security, build, deploy stages)
- [ ] Create `grumphp.yml` (Laravel Pint + PHPUnit pre-commit)
- [ ] Create `.editorconfig`
- [ ] Create `pint.json` (Laravel Pint config)

### Step 14: Vue 3 Frontend Scaffolding
- [ ] Create `webkit-spa-prime/` Vite + Vue 3 + TypeScript project
- [ ] Create `package.json` with all dependencies (PrimeVue, Tailwind, Pinia, VueRouter, VueUse, Vuelidate)
- [ ] Create `vite.config.ts` with path aliases
- [ ] Create `tailwind.config.js` with PrimeVue preset and dark mode
- [ ] Create `tsconfig.json` (strict mode)
- [ ] Create `.eslintrc.cjs` and `.prettierrc` (team standards)
- [ ] Create `src/main.ts` (app bootstrap, plugins)

### Step 15: Frontend Auth Components
- [ ] Create `src/views/LoginPage.vue` (standard login + quick login panel)
- [ ] Create `src/views/MfaPage.vue` (TOTP code entry)
- [ ] Create `src/views/MfaSetupPage.vue` (QR code + verification)
- [ ] Create `src/views/RegisterPage.vue` (self-registration form)
- [ ] Create `src/views/DashboardPage.vue` (role-conditional dashboard)
- [ ] Create `src/views/UnauthorizedPage.vue` (403 page)

### Step 16: Frontend Infrastructure
- [ ] Create `src/stores/auth.store.ts` (Pinia setup store)
- [ ] Create `src/composables/network.ts` (useApiCall wrapper)
- [ ] Create `src/composables/auth.ts` (useAuth composable)
- [ ] Create `src/router/index.ts` (routes + guards)
- [ ] Create `src/typings/auth.types.ts` (interfaces)
- [ ] Create `src/components/layout/AppLayout.vue` (sidebar + topbar)
- [ ] Create `src/components/layout/AppSidebar.vue` (role-filtered nav)
- [ ] Create `src/plugins/prime-vue.ts` (PrimeVue registration)
- [ ] Create `src/plugins/pinia.ts`

### Step 17: Frontend Tests (Vitest)
- [ ] Create `src/__tests__/views/LoginPage.spec.ts` (VT-1.1 to VT-1.6)
- [ ] Create `src/__tests__/views/MfaPage.spec.ts` (VT-1.7, VT-1.8)
- [ ] Create `src/__tests__/views/RegisterPage.spec.ts` (VT-1.9, VT-1.10)
- [ ] Create `src/__tests__/components/AppLayout.spec.ts` (VT-1.11)
- [ ] Create `src/__tests__/stores/auth.store.spec.ts` (VT-1.12, VT-1.13)
- [ ] Create `vitest.config.ts`

### Step 18: Documentation & Summary
- [ ] Create `aidlc-docs/construction/unit-1-foundation/code/code-summary.md`
- [ ] Create `webkit-api/README.md` (setup + run instructions)
- [ ] Create `webkit-spa-prime/README.md` (setup + run instructions)
- [ ] Update root `README.md` with project overview

---

## Story Traceability

| Story | Implemented In Steps |
|-------|---------------------|
| US-X.4 (Quick Login) | Steps 6, 11, 15 |
| US-8.1 (RBAC framework) | Steps 5, 7, 9, 10, 12 |
| US-8.5 (Session Security) | Steps 4, 6, 7, 12 |

## Notes
- All code generated at workspace root (`/Users/marxcuz/LOAN MGMT FACILITY/`)
- Backend in `webkit-api/`, Frontend in `webkit-spa-prime/`
- Tests written alongside code but NOT executed until Build & Test stage
- Docker environment ready to `docker-compose up` after generation
