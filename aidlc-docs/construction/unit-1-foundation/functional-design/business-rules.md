# Business Rules — Unit 1: Foundation & Auth

## BR-1: Authentication Rules

### BR-1.1: Login Flow
```
RULE: Standard Login
  INPUT: email, password
  PROCESS:
    1. Find employee by email (case-insensitive)
    2. IF not found → return "Invalid credentials" (generic, no email enumeration)
    3. IF is_active = false → return "Account disabled"
    4. IF is_approved = false → return "Account pending approval"
    5. IF locked_until > NOW() → return "Account locked until {locked_until}"
    6. IF password does not match bcrypt hash → increment failed_login_attempts
       a. IF failed_login_attempts >= 5 → set locked_until = NOW() + 30 minutes
       b. Return "Invalid credentials"
    7. Reset failed_login_attempts = 0
    8. IF mfa_enabled = true → return MFA token (short-lived, 5 min)
    9. IF mfa_enabled = false → create session, return JWT auth token
  OUTPUT: JWT token OR MFA challenge token
```

### BR-1.2: MFA Verification
```
RULE: Verify TOTP Code
  INPUT: mfa_token, otp_code (6 digits)
  PROCESS:
    1. Validate mfa_token is valid and not expired (5-minute window)
    2. Verify OTP code against employee's mfa_secret using TOTP algorithm
    3. Allow 1-step clock drift (30 seconds before/after)
    4. IF valid → create session, return JWT auth token
    5. IF invalid → return "Invalid code" (allow retry, mfa_token stays valid)
  OUTPUT: JWT auth token
```

### BR-1.3: Quick Login (Dev/Demo Only)
```
RULE: Quick Login
  GUARD: APP_ENV != 'production' (MUST be enforced at middleware level)
  INPUT: role (one of the 6 role strings)
  PROCESS:
    1. Find seeded demo employee for the given role
    2. Skip password validation
    3. Skip MFA validation
    4. Create session, return JWT auth token
  OUTPUT: JWT auth token
  SECURITY: Route must not exist in production routes
```

### BR-1.4: Session Timeout
```
RULE: 15-Minute Inactivity Timeout
  TRIGGER: Every authenticated API request
  PROCESS:
    1. Load active session for current token
    2. IF NOW() - last_activity > 15 minutes → invalidate session, return 401
    3. ELSE → update last_activity = NOW()
  EFFECT: User forced to re-login after 15 min idle
```

### BR-1.5: Account Lockout
```
RULE: Lock After 5 Failed Attempts
  TRIGGER: Failed password match
  PROCESS:
    1. Increment failed_login_attempts
    2. IF failed_login_attempts >= 5:
       a. Set locked_until = NOW() + 30 minutes
       b. Log lockout event in audit_logs
    3. Return generic "Invalid credentials"
  UNLOCK:
    - Automatic: locked_until expires
    - Manual: System Admin resets via employee management
```

---

## BR-2: Self-Registration & Approval

### BR-2.1: Registration
```
RULE: Self-Registration
  INPUT: first_name, last_name, email, password, branch_id, role (requested)
  VALIDATION:
    - Email must be unique and valid format
    - Password minimum 8 chars, 1 uppercase, 1 number, 1 special
    - Branch must exist and be active
    - Role must be one of the 6 valid roles
  PROCESS:
    1. Create employee with is_approved = false, is_active = true
    2. Generate employee_number (YEAR-XXXX, auto-increment)
    3. Hash password with bcrypt (cost 12)
    4. Log registration in audit trail
    5. Generate in-app notification to System Admin
  OUTPUT: Employee (pending approval)
```

### BR-2.2: Approval
```
RULE: Account Approval
  ACTOR: System Admin only
  INPUT: employee_id
  PROCESS:
    1. Set is_approved = true
    2. Set approved_by = current admin employee_id
    3. Set approved_at = NOW()
    4. Log approval in audit trail
  OUTPUT: Employee (active, approved)
```

---

## BR-3: Role-Based Access Control

### BR-3.1: Permission Matrix

| Permission | APPRAISER | TELLER | BRANCH_MGR | COMPLIANCE | SYS_ADMIN | DPO |
|------------|-----------|--------|------------|------------|-----------|-----|
| customer.create | ❌ | ✅ | ✅ | ❌ | ❌ | ❌ |
| customer.read | ✅ | ✅ | ✅ | ✅ | ❌ | 🔍 |
| customer.update | ❌ | ✅ | ✅ | ❌ | ❌ | ❌ |
| loan.create | ✅ | ✅ | ✅ | ❌ | ❌ | ❌ |
| loan.read | ✅ | ✅ | ✅ | ✅ | ❌ | 🔍 |
| loan.update | ❌ | ✅ | ✅ | ❌ | ❌ | ❌ |
| payment.create | ❌ | ✅ | ✅ | ❌ | ❌ | ❌ |
| payment.read | ❌ | ✅ | ✅ | ✅ | ❌ | 🔍 |
| notice.manage | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ |
| auction.manage | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ |
| compliance.read | ❌ | ❌ | ✅ | ✅ | ❌ | 🔍 |
| compliance.manage | ❌ | ❌ | ❌ | ✅ | ❌ | ❌ |
| config.manage | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ |
| employee.manage | ❌ | ❌ | ❌ | ❌ | ✅ | ❌ |
| employee.approve | ❌ | ❌ | ❌ | ❌ | ✅ | ❌ |
| branch.manage | ❌ | ❌ | ❌ | ❌ | ✅ | ❌ |
| audit.read | ❌ | ❌ | ✅ | ✅ | ✅ | ✅ |
| audit.export | ❌ | ❌ | ❌ | ✅ | ❌ | ✅ |
| breach.manage | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |
| inventory.read | ✅ | ✅ | ✅ | ❌ | ❌ | 🔍 |
| inventory.manage | ❌ | ✅ | ✅ | ❌ | ❌ | ❌ |
| contract.read | ✅ | ✅ | ✅ | ✅ | ❌ | 🔍 |
| contract.manage | ❌ | ✅ | ✅ | ❌ | ❌ | ❌ |

🔍 = Audit-level read only (can view but activity is logged)

### BR-3.2: System Admin Restriction
```
RULE: System Admin Cannot Access Customer/Loan Data
  ENFORCEMENT: 
    - No customer.* or loan.* permissions granted to SYSTEM_ADMIN role
    - Middleware blocks access even if permission somehow assigned
    - Database REVOKE on customer/loan tables for app_system_admin role
```

### BR-3.3: DPO Audit Access
```
RULE: DPO Has Read-Only Audit Access Across All Modules
  ENFORCEMENT:
    - DPO can read all tables (SELECT only)
    - Every DPO data access logged in audit trail
    - DPO cannot modify any records except breach incidents
```

---

## BR-4: Audit Logging

### BR-4.1: What Gets Logged
```
RULE: All State-Changing Operations Logged
  LOGGED ACTIONS:
    - CREATE: New record created (after_value only)
    - UPDATE: Record modified (before_value + after_value)
    - DELETE: Record removed (before_value only)
    - LOGIN: Successful authentication
    - LOGOUT: Session ended
    - EXPORT: Data exported (table, filters, count)
    - PRINT: Document printed/downloaded
    - READ: Sensitive data accessed (customer PII, decrypted IDs) — DPO access
  
  NOT LOGGED:
    - Normal read operations (except sensitive data views)
    - Health check endpoints
    - Static asset requests
```

### BR-4.2: Audit Record Content
```
RULE: Audit Entry Structure
  FIELDS:
    - employee_id: WHO performed the action
    - action: WHAT type of action
    - table_name: WHICH table was affected
    - record_id: WHICH record was affected
    - before_value: State BEFORE (JSON, null for CREATE)
    - after_value: State AFTER (JSON, null for DELETE)
    - ip_address: WHERE the request came from
    - user_agent: WHAT client was used
    - action_timestamp: WHEN it happened
    - retention_expiry: UNTIL WHEN to keep (10 years)
```

### BR-4.3: Immutability Enforcement
```
RULE: Audit Logs Cannot Be Modified
  DATABASE LEVEL:
    - No UPDATE permission on audit_logs for any application role
    - No DELETE permission on audit_logs for any application role
    - Only INSERT permitted
  APPLICATION LEVEL:
    - AuditLog Eloquent model: $guarded = ['log_id', 'action_timestamp']
    - No update() or delete() methods exposed
    - No API endpoints for PUT/DELETE on audit logs
```

---

## BR-5: MFA Enrollment

### BR-5.1: MFA Setup
```
RULE: MFA Is Mandatory For All Roles
  PROCESS:
    1. On first login after approval: redirect to MFA setup page
    2. System generates TOTP secret (base32 encoded)
    3. Display QR code for authenticator app (Google Authenticator, Authy, etc.)
    4. User enters verification code to confirm setup
    5. IF code valid: set mfa_enabled = true, store encrypted mfa_secret
    6. System stores backup codes (8 one-time use codes, hashed)
  ENFORCEMENT:
    - Cannot access any protected route until MFA is set up
    - Quick Login bypasses this (dev/demo only)
```

---

## BR-6: JWT Token Management

### BR-6.1: Token Lifecycle
```
RULE: JWT Token Configuration
  - Access token lifespan: 60 minutes
  - Token contains: employee_id, role, branch_id, session_id
  - Token signed with APP_KEY (HS256)
  - Refresh via session last_activity check (not token refresh endpoint)
  - Token invalidated when session invalidated
```

### BR-6.2: Token Validation
```
RULE: Every API Request Validated
  PROCESS:
    1. Extract Bearer token from Authorization header
    2. Verify JWT signature
    3. Check token not expired
    4. Load session by session_id from token payload
    5. Check session.is_active = true
    6. Check session not timed out (last_activity + 15 min > NOW())
    7. Update session.last_activity = NOW()
    8. Proceed with request
```

---

## BR-7: Demo Seeder Data

### BR-7.1: Seeded Branch
```
Branch: {
  branch_name: "Main Branch - Manila"
  branch_code: "MNL"
  city_municipality: "Manila"
  province: "Metro Manila"
  bsp_license_number: "BSP-PW-2024-001"
  bsp_license_expiry: "2027-12-31"
}
```

### BR-7.2: Seeded Users
| Email | Role | Name |
|-------|------|------|
| appraiser@demo.com | APPRAISER | Ricardo Demo |
| teller@demo.com | TELLER | Maria Demo |
| branchmanager@demo.com | BRANCH_MANAGER | Elena Demo |
| compliance@demo.com | COMPLIANCE_OFFICER | Carlos Demo |
| admin@demo.com | SYSTEM_ADMIN | Alex Demo |
| dpo@demo.com | DPO | Diana Demo |

All passwords: `password` (bcrypt hashed)  
All MFA: pre-enrolled with known secret (for quick login bypass)  
All approved and active.
