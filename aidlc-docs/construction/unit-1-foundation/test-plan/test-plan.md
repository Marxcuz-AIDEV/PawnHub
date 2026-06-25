# Test Plan — Unit 1: Foundation & Auth

## 1. Test Strategy Overview

| Aspect | Approach |
|--------|----------|
| Framework (Backend) | PHPUnit 10 |
| Framework (Frontend) | Vitest |
| Coverage Target | ≥ 80% line coverage |
| Test Database | MySQL (in-memory SQLite NOT used — MySQL-specific features required) |
| Test Isolation | RefreshDatabase trait (migrate fresh per test class) |
| Mocking | Laravel Facades, Mockery for external services |
| PBT | Partial — pure functions and serialization (per extension config) |

---

## 2. Test Categories

### 2.1 Unit Tests (Backend — PHPUnit)

#### UT-1: AuthService Tests

| ID | Scenario | Input | Expected Output | Pass/Fail Criteria |
|----|----------|-------|-----------------|-------------------|
| UT-1.1 | Successful login (no MFA) | Valid email + password, mfa_enabled=false | JWT token + session created | Token returned, session in DB, last_login updated |
| UT-1.2 | Successful login (MFA required) | Valid email + password, mfa_enabled=true | MFA token (not JWT) | MFA challenge token returned, no session yet |
| UT-1.3 | Login with wrong password | Valid email, wrong password | Error AUTH_INVALID_CREDENTIALS | 401 response, failed_login_attempts incremented |
| UT-1.4 | Login with non-existent email | Unknown email | Error AUTH_INVALID_CREDENTIALS | 401 response (no email enumeration) |
| UT-1.5 | Login with locked account | Valid creds, locked_until > NOW() | Error AUTH_ACCOUNT_LOCKED | 423 response with lock expiry time |
| UT-1.6 | Login with disabled account | Valid creds, is_active=false | Error AUTH_ACCOUNT_DISABLED | 403 response |
| UT-1.7 | Login with pending account | Valid creds, is_approved=false | Error AUTH_ACCOUNT_PENDING | 403 response |
| UT-1.8 | 5th failed attempt triggers lockout | 5 consecutive wrong passwords | Account locked for 30 min | locked_until set, audit log entry created |
| UT-1.9 | Successful login resets failed attempts | Valid login after 3 failed | failed_login_attempts = 0 | Counter reset to 0 |
| UT-1.10 | MFA verification (valid code) | Valid mfa_token + correct TOTP | JWT token + session | Full auth token returned |
| UT-1.11 | MFA verification (invalid code) | Valid mfa_token + wrong TOTP | Error AUTH_MFA_INVALID | 401, mfa_token still valid for retry |
| UT-1.12 | MFA verification (expired token) | Expired mfa_token (>5 min) | Error AUTH_MFA_EXPIRED | 401, must re-login |
| UT-1.13 | Quick login (dev environment) | role="TELLER", APP_ENV=local | JWT token for teller user | Token for seeded teller returned |
| UT-1.14 | Quick login (production blocked) | role="TELLER", APP_ENV=production | 404 Not Found | Route doesn't exist in production |
| UT-1.15 | Logout | Valid token | Session invalidated | session.is_active = false |
| UT-1.16 | Session timeout | Request after 16 min idle | 401 AUTH_SESSION_EXPIRED | Session invalidated, must re-login |
| UT-1.17 | Session activity refresh | Request within 15 min | Success, last_activity updated | last_activity = NOW() |

#### UT-2: Registration & Approval Tests

| ID | Scenario | Input | Expected Output | Pass/Fail Criteria |
|----|----------|-------|-----------------|-------------------|
| UT-2.1 | Valid registration | All fields valid, unique email | Employee created (pending) | is_approved=false, employee_number generated |
| UT-2.2 | Duplicate email rejection | Email already exists | Validation error | 422 with email uniqueness error |
| UT-2.3 | Weak password rejection | password="123" | Validation error | 422 with password policy violation |
| UT-2.4 | Account approval by admin | employee_id, actor=SYSTEM_ADMIN | Employee approved | is_approved=true, approved_by set |
| UT-2.5 | Non-admin cannot approve | employee_id, actor=TELLER | 403 Forbidden | No change to approval status |
| UT-2.6 | Approved user can login | Approved employee credentials | JWT token | Successful authentication |
| UT-2.7 | Pending user cannot login | Pending employee credentials | AUTH_ACCOUNT_PENDING | 403 response |

#### UT-3: RBAC Tests

| ID | Scenario | Input | Expected Output | Pass/Fail Criteria |
|----|----------|-------|-----------------|-------------------|
| UT-3.1 | Teller can access customer routes | Teller token + GET /customers | 200 Success | Data returned |
| UT-3.2 | Appraiser cannot create customer | Appraiser token + POST /customers | 403 Forbidden | Blocked by permission |
| UT-3.3 | System Admin cannot access customer data | Admin token + GET /customers | 403 Forbidden | Explicitly blocked |
| UT-3.4 | DPO can read audit logs | DPO token + GET /audit-logs | 200 Success | Data returned, access logged |
| UT-3.5 | Compliance can manage AML reports | Compliance token + POST /compliance/ctr | 200 Success | Report created |
| UT-3.6 | Branch Manager can manage config | BM token + PUT /configuration/rates | 200 Success | Config updated |
| UT-3.7 | Teller cannot manage config | Teller token + PUT /configuration/rates | 403 Forbidden | Blocked |

#### UT-4: Audit Logging Tests

| ID | Scenario | Input | Expected Output | Pass/Fail Criteria |
|----|----------|-------|-----------------|-------------------|
| UT-4.1 | CREATE action logged | Create a branch record | audit_logs entry with action=CREATE | after_value contains new data |
| UT-4.2 | UPDATE action logged | Update a branch name | audit_logs entry with action=UPDATE | before_value + after_value present |
| UT-4.3 | LOGIN action logged | Successful login | audit_logs entry with action=LOGIN | employee_id, IP, timestamp recorded |
| UT-4.4 | Audit log cannot be deleted | Direct DELETE on audit_logs | SQL error / exception | Record persists |
| UT-4.5 | Audit log cannot be updated | Direct UPDATE on audit_logs | SQL error / exception | Record unchanged |
| UT-4.6 | IP address captured | API request from known IP | Audit entry has ip_address | Matches request source |

---

### 2.2 Feature Tests (Backend — PHPUnit)

#### FT-1: Authentication Flow (End-to-End)

| ID | Scenario | Steps | Pass/Fail Criteria |
|----|----------|-------|-------------------|
| FT-1.1 | Complete login flow (no MFA) | POST /login → receive token → GET /dashboard | Dashboard data returned with 200 |
| FT-1.2 | Complete login flow (with MFA) | POST /login → MFA token → POST /verify-mfa → token → GET /dashboard | Dashboard data returned with 200 |
| FT-1.3 | Quick login all 6 roles | For each role: POST /quick-login → GET /dashboard | Each role gets appropriate dashboard |
| FT-1.4 | Session timeout enforcement | Login → wait 16 min → GET /dashboard | 401 returned |
| FT-1.5 | Lockout and recovery | 5 wrong attempts → wait 30 min → correct login | Locked → unlocked → success |
| FT-1.6 | Registration → approval → login | POST /register → Admin POST /approve → POST /login | Full flow succeeds |

#### FT-2: RBAC Enforcement Matrix

| ID | Scenario | Steps | Pass/Fail Criteria |
|----|----------|-------|-------------------|
| FT-2.1 | Each role accesses only permitted endpoints | Login as each role → hit all endpoints | Permitted: 200, Denied: 403 |
| FT-2.2 | System Admin data isolation | Login as admin → attempt customer/loan access | All return 403 |
| FT-2.3 | DPO audit access logged | Login as DPO → read customer → check audit | Audit entry with DPO flag |

---

### 2.3 Property-Based Tests (Backend — PHPUnit with custom generators)

| ID | Property | Generator | Invariant |
|----|----------|-----------|-----------|
| PBT-1.1 | Password hashing is deterministic | Random passwords (8-72 chars, all valid chars) | Hash always verifies for same password |
| PBT-1.2 | Employee number format is always valid | Random branch codes + years | Matches pattern YEAR-XXXX (4 digit sequential) |
| PBT-1.3 | JWT token always contains required claims | Random employee data | Decoded token always has: employee_id, role, branch_id, session_id, exp |
| PBT-1.4 | Session timeout is exactly 15 minutes | Random last_activity timestamps | Timeout triggers at exactly 15:00, not before |
| PBT-1.5 | Failed login counter always increments by 1 | Random sequences of failed attempts | Counter goes 0→1→2→3→4→5, never skips |

---

### 2.4 Frontend Tests (Vitest + Vue Test Utils)

| ID | Component | Scenario | Pass/Fail Criteria |
|----|-----------|----------|-------------------|
| VT-1.1 | LoginPage | Renders email + password fields | Fields present and focusable |
| VT-1.2 | LoginPage | Shows quick login panel when env allows | Panel visible with 6 role buttons |
| VT-1.3 | LoginPage | Hides quick login panel in production | Panel not rendered |
| VT-1.4 | LoginPage | Displays error on invalid credentials | Error message shown, form not cleared |
| VT-1.5 | LoginPage | Redirects to MFA page when MFA required | Router pushes to /mfa |
| VT-1.6 | LoginPage | Redirects to dashboard on success | Router pushes to /dashboard |
| VT-1.7 | MfaPage | Accepts 6-digit code input | Only digits, max 6 chars |
| VT-1.8 | MfaPage | Shows error on invalid code | Error message, input cleared |
| VT-1.9 | RegisterPage | Validates password strength | Strength indicator shows weak/medium/strong |
| VT-1.10 | RegisterPage | Blocks submit on validation errors | Button disabled until all valid |
| VT-1.11 | AppLayout | Sidebar shows role-filtered navigation | Only permitted items visible |
| VT-1.12 | auth.store | hasPermission correctly checks | Returns true for granted, false for denied |
| VT-1.13 | auth.store | logout clears all state | Token null, user null, redirect to /login |

---

## 3. Test Data Requirements

### 3.1 Seeder for Tests
| Data | Purpose |
|------|---------|
| 1 Branch (Manila) | Base reference for all tests |
| 6 Employees (one per role) | Role-based testing |
| All permissions seeded | RBAC verification |
| All roles with permission assignments | Matrix testing |

### 3.2 Factory Definitions
| Factory | Key Attributes |
|---------|---------------|
| EmployeeFactory | Random valid data, configurable role, approved by default |
| BranchFactory | Random valid branch data, active |
| SessionFactory | Linked to employee, configurable last_activity |

---

## 4. Test Environment Configuration

```php
// phpunit.xml
<env name="APP_ENV" value="testing"/>
<env name="DB_CONNECTION" value="mysql"/>
<env name="DB_DATABASE" value="pawnshop_lms_test"/>
<env name="QUEUE_CONNECTION" value="sync"/>
<env name="CACHE_DRIVER" value="array"/>
<env name="SESSION_DRIVER" value="array"/>
<env name="QUICK_LOGIN_ENABLED" value="true"/>
```

---

## 5. Test Execution

### Commands
```bash
# Backend - all tests
php artisan test

# Backend - with coverage
php artisan test --coverage --min=80

# Backend - specific suite
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Frontend - all tests
cd webkit-spa-prime && npm run test -- --run

# Frontend - with coverage
cd webkit-spa-prime && npm run test -- --run --coverage
```

### CI Integration
Tests run automatically in GitLab CI pipeline:
- `php-test` job: PHPUnit with MySQL service, coverage ≥80% enforced
- `frontend-test` job: Vitest single-run mode

---

## 6. Pass/Fail Summary

| Category | Total Tests | Critical | Must Pass for Release |
|----------|-------------|----------|----------------------|
| Auth Unit Tests | 17 | 17 | ALL (security-critical) |
| Registration Tests | 7 | 5 | All except UT-2.6, UT-2.7 (nice-to-have) |
| RBAC Tests | 7 | 7 | ALL (access control) |
| Audit Tests | 6 | 6 | ALL (compliance) |
| Feature Tests | 8 | 6 | All auth flows + RBAC matrix |
| PBT Tests | 5 | 3 | PBT-1.1, PBT-1.3, PBT-1.4 |
| Frontend Tests | 13 | 8 | Login flow + auth store + layout |
| **Total** | **63** | **52** | **52 must pass** |
