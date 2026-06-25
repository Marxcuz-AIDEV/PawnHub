# Domain Entities — Unit 1: Foundation & Auth

## Entity: Employee (User Account)

```
Employee {
  employee_id: UUID [PK]
  branch_id: UUID [FK → Branch]
  employee_number: string [UNIQUE, format: YEAR-XXXX]
  first_name: string
  last_name: string
  email: string [UNIQUE, login credential]
  password_hash: string [bcrypt]
  role: enum [APPRAISER, TELLER, BRANCH_MANAGER, COMPLIANCE_OFFICER, SYSTEM_ADMIN, DPO]
  is_licensed_auctioneer: boolean [default: false]
  mfa_enabled: boolean [default: false]
  mfa_secret: string [nullable, TOTP secret]
  failed_login_attempts: int [default: 0]
  locked_until: timestamp [nullable]
  last_login: timestamp [nullable]
  is_active: boolean [default: true]
  is_approved: boolean [default: false]  // Self-registration approval
  approved_by: UUID [nullable, FK → Employee]
  approved_at: timestamp [nullable]
  created_at: timestamp
  updated_at: timestamp
}
```

### Status States
- **PENDING_APPROVAL**: Self-registered, awaiting admin approval (`is_approved = false`)
- **ACTIVE**: Approved and active (`is_active = true, is_approved = true`)
- **LOCKED**: Too many failed attempts (`locked_until > NOW()`)
- **DISABLED**: Deactivated by admin (`is_active = false`)

---

## Entity: Branch

```
Branch {
  branch_id: UUID [PK]
  branch_name: string
  branch_code: string [UNIQUE, e.g., "MNL", "QC", "CDO"]
  address: text
  city_municipality: string
  province: string
  contact_number: string
  bsp_license_number: string [UNIQUE]
  bsp_license_expiry: date
  is_active: boolean [default: true]
  created_at: timestamp
  updated_at: timestamp
}
```

---

## Entity: Session

```
Session {
  session_id: UUID [PK]
  employee_id: UUID [FK → Employee]
  token_hash: string [hashed JWT token identifier]
  ip_address: inet
  user_agent: text
  created_at: timestamp
  expires_at: timestamp [created_at + 15 minutes]
  last_activity: timestamp
  is_active: boolean [default: true]
}
```

### Session Lifecycle
- Created on successful login (after MFA if required)
- `last_activity` updated on every authenticated request
- Invalidated if `NOW() - last_activity > 15 minutes`
- Invalidated on explicit logout
- Invalidated on password change

---

## Entity: AuditLog

```
AuditLog {
  log_id: UUID [PK]
  employee_id: UUID [FK → Employee]
  action: enum [CREATE, READ, UPDATE, DELETE, LOGIN, LOGOUT, EXPORT, PRINT]
  table_name: string
  record_id: UUID [nullable]
  before_value: JSON [nullable]
  after_value: JSON [nullable]
  ip_address: inet
  user_agent: text [nullable]
  session_id: string [nullable]
  action_timestamp: timestamp
  retention_expiry: date [action_timestamp + 10 years]
}
```

### Immutability Rules
- INSERT only — no UPDATE or DELETE permissions granted
- Partitioned by year for query performance
- 10-year retention (longest prescription period)

---

## Entity: Permission (Spatie)

Uses `spatie/laravel-permission` package schema:

```
Role {
  id: int [PK]
  name: string [APPRAISER, TELLER, BRANCH_MANAGER, COMPLIANCE_OFFICER, SYSTEM_ADMIN, DPO]
  guard_name: string [default: 'api']
}

Permission {
  id: int [PK]
  name: string [e.g., 'customer.create', 'loan.read', 'audit.export']
  guard_name: string [default: 'api']
}
```

---

## Entity Relationships

```
Branch 1---* Employee (branch_id)
Employee 1---* Session (employee_id)
Employee 1---* AuditLog (employee_id)
Employee *---* Role (model_has_roles pivot)
Role *---* Permission (role_has_permissions pivot)
```
