# Business Logic Model — Unit 1: Foundation & Auth

## 1. Authentication Flow

```
+------------------+     +------------------+     +------------------+
|   Login Page     | --> |  Auth Service    | --> |  JWT + Session   |
|  (email + pass)  |     |  validate creds  |     |  created         |
+------------------+     +------------------+     +------------------+
        |                         |                        |
        |                   [MFA required?]                 |
        |                    /          \                   |
        |                 Yes            No                 |
        |                  |              |                 |
        |           +------v------+       |                 |
        |           | MFA Page    |       |                 |
        |           | (TOTP code) |       |                 |
        |           +------+------+       |                 |
        |                  |              |                 |
        |           [Code valid?]         |                 |
        |            /         \          |                 |
        |          Yes          No        |                 |
        |           |           |         |                 |
        |    +------v------+   Retry      |                 |
        |    | Dashboard   |<-------------+                 |
        |    | (role-based)|                                |
        |    +-------------+                                |
        |                                                   |
        +--- Quick Login (dev only) -----> bypass all ------+
```

## 2. Session Management Logic

```
Every Authenticated Request:
  ┌─────────────────────────────────────────────────┐
  │ 1. Extract JWT from Authorization: Bearer <token>│
  │ 2. Verify JWT signature (APP_KEY, HS256)         │
  │ 3. Check JWT not expired (60 min max)            │
  │ 4. Load session by session_id in JWT payload     │
  │ 5. Check session.is_active = true                │
  │ 6. Check: NOW() - last_activity <= 15 min        │
  │    - IF timeout: invalidate session, return 401  │
  │    - IF valid: update last_activity = NOW()      │
  │ 7. Load employee + role + permissions            │
  │ 8. Proceed to route handler                      │
  └─────────────────────────────────────────────────┘
```

## 3. RBAC Enforcement Logic

```
Route Middleware Stack (order matters):
  1. auth:sanctum        → Token valid?
  2. session.timeout     → Session not timed out?
  3. mfa.verified        → MFA completed? (skip for quick-login)
  4. role:{roles}        → User has required role?
  5. permission:{perm}   → User has required permission?
  6. audit.log           → Log the request
```

### Permission Check Algorithm
```
canAccess(employee, permission):
  1. Get employee's role
  2. Get permissions assigned to role (via Spatie pivot)
  3. IF permission in role's permissions → ALLOW
  4. ELSE → DENY (return 403 Forbidden)
  
  Special case: DPO
    - Has SELECT on all tables (audit-level)
    - Every access logged with special flag
```

## 4. Audit Logging Logic

### Eloquent Observer Pattern
```
BaseModel extends Model {
  - Uses Auditable trait
  - On creating/created: log CREATE action
  - On updating/updated: log UPDATE with old vs new values
  - On deleting/deleted: log DELETE with old values
}

AuditObserver {
  created(model):
    AuditService::log(
      action: CREATE,
      table: model.getTable(),
      record_id: model.getKey(),
      before: null,
      after: model.toArray()
    )
  
  updated(model):
    AuditService::log(
      action: UPDATE,
      table: model.getTable(),
      record_id: model.getKey(),
      before: model.getOriginal(),
      after: model.toArray()
    )
}
```

### Request Middleware Pattern
```
AuditMiddleware {
  handle(request):
    - Capture: employee_id, ip_address, user_agent, session_id
    - Store in request context (available to Observer)
    - Proceed to next middleware
    - After response: log READ for sensitive endpoints (if configured)
}
```

## 5. Quick Login Logic

```
QuickLoginController::login(role):
  GUARD: abort_if(app()->environment('production'), 404)
  
  1. Map role string to seeded email:
     APPRAISER → appraiser@demo.com
     TELLER → teller@demo.com
     BRANCH_MANAGER → branchmanager@demo.com
     COMPLIANCE_OFFICER → compliance@demo.com
     SYSTEM_ADMIN → admin@demo.com
     DPO → dpo@demo.com
  
  2. Find employee by email
  3. Create session (skip password, skip MFA)
  4. Generate JWT with employee data
  5. Return token + employee info + redirect URL based on role
```

## 6. Self-Registration Flow

```
+------------------+     +-------------------+     +------------------+
|  Register Page   | --> | Create Employee   | --> | Pending State    |
|  (form data)     |     | is_approved=false |     | (wait for admin) |
+------------------+     +-------------------+     +------------------+
                                                           |
                                                    [Admin reviews]
                                                     /          \
                                                  Approve      Reject
                                                    |            |
                                             +------v------+ +---v---+
                                             | Set approved | | Delete|
                                             | Notify user  | | Notify|
                                             +-------------+ +-------+
```

## 7. Password Policy

```
Validation Rules:
  - Minimum 8 characters
  - At least 1 uppercase letter
  - At least 1 lowercase letter
  - At least 1 digit
  - At least 1 special character (!@#$%^&*...)
  - Cannot be same as email
  - Hashed with bcrypt cost factor 12
```

## 8. API Response Format

### Success Response
```json
{
  "success": true,
  "data": { ... },
  "message": "Operation completed successfully"
}
```

### Error Response
```json
{
  "success": false,
  "error_code": "AUTH_INVALID_CREDENTIALS",
  "error_message": "The provided credentials are incorrect.",
  "errors": { ... }  // Validation errors (optional)
}
```

### Paginated Response
```json
{
  "success": true,
  "data": [ ... ],
  "pagination": {
    "current_page": 1,
    "per_page": 15,
    "total": 100,
    "last_page": 7,
    "from": 1,
    "to": 15
  }
}
```

## 9. Error Code Enumeration (Auth Module)

| Code | HTTP Status | Description |
|------|-------------|-------------|
| AUTH_INVALID_CREDENTIALS | 401 | Email or password incorrect |
| AUTH_ACCOUNT_LOCKED | 423 | Account locked due to failed attempts |
| AUTH_ACCOUNT_DISABLED | 403 | Account deactivated |
| AUTH_ACCOUNT_PENDING | 403 | Awaiting admin approval |
| AUTH_MFA_REQUIRED | 200 | MFA token returned (not error) |
| AUTH_MFA_INVALID | 401 | Invalid TOTP code |
| AUTH_MFA_EXPIRED | 401 | MFA token expired (5 min) |
| AUTH_SESSION_EXPIRED | 401 | 15-minute timeout |
| AUTH_TOKEN_INVALID | 401 | JWT invalid or expired |
| AUTH_FORBIDDEN | 403 | Insufficient permissions |
| AUTH_QUICK_LOGIN_DISABLED | 404 | Quick login in production |
