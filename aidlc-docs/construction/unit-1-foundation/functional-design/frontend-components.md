# Frontend Components — Unit 1: Foundation & Auth

## Page Components

### LoginPage.vue (`src/views/LoginPage.vue`)

**Purpose**: Authentication entry point with standard login + quick login panel.

**Layout**:
```
+----------------------------------------------------------+
|                    COMPANY LOGO                            |
|              Pawnshop Loan Monitoring System              |
|                                                          |
|  +-------------------+    +---------------------------+  |
|  | STANDARD LOGIN    |    | QUICK LOGIN (dev only)   |  |
|  |                   |    |                           |  |
|  | Email: [________] |    | [👤 Appraiser]           |  |
|  | Password: [______]|    | [👤 Teller]              |  |
|  |                   |    | [👤 Branch Manager]      |  |
|  | [🔑 Login]       |    | [👤 Compliance Officer]  |  |
|  |                   |    | [👤 System Admin]        |  |
|  | Don't have        |    | [👤 DPO]                |  |
|  | an account?       |    |                           |  |
|  | [Register]        |    | env: {{ APP_ENV }}       |  |
|  +-------------------+    +---------------------------+  |
+----------------------------------------------------------+
```

**State** (via auth.store.ts):
- `email: string`
- `password: string`
- `isLoading: boolean`
- `error: string | null`
- `showQuickLogin: boolean` (from env config)

**Actions**:
- `handleLogin()` → POST `/api/v1/auth/login`
- `handleQuickLogin(role)` → POST `/api/v1/auth/quick-login`
- `navigateToRegister()` → router push `/register`

**Conditional Rendering**:
- Quick Login panel: `v-if="appConfig.showQuickLogin"` (env-based)

---

### MfaPage.vue (`src/views/MfaPage.vue`)

**Purpose**: TOTP code entry after successful password authentication.

**Layout**:
```
+----------------------------------+
|     Enter Authentication Code    |
|                                  |
|  Open your authenticator app     |
|  and enter the 6-digit code:     |
|                                  |
|     [ _ ] [ _ ] [ _ ] [ _ ] [ _ ] [ _ ]  |
|                                  |
|     [✅ Verify]                  |
|                                  |
|  Code not working?               |
|  [Use backup code]               |
+----------------------------------+
```

**State**:
- `otpCode: string` (6 digits)
- `mfaToken: string` (from login response)
- `isLoading: boolean`
- `error: string | null`
- `attemptsRemaining: number`

**Actions**:
- `verifyMfa()` → POST `/api/v1/auth/verify-mfa`
- On success → redirect to dashboard

---

### MfaSetupPage.vue (`src/views/MfaSetupPage.vue`)

**Purpose**: First-time MFA enrollment (mandatory for all users).

**Layout**:
```
+------------------------------------------+
|     Set Up Two-Factor Authentication      |
|                                           |
|  1. Install an authenticator app          |
|     (Google Authenticator, Authy, etc.)   |
|                                           |
|  2. Scan this QR code:                    |
|     [QR CODE IMAGE]                       |
|                                           |
|  3. Enter the code from your app:         |
|     [______]                              |
|                                           |
|  4. Save these backup codes:              |
|     XXXX-XXXX  XXXX-XXXX                 |
|     XXXX-XXXX  XXXX-XXXX                 |
|     XXXX-XXXX  XXXX-XXXX                 |
|     XXXX-XXXX  XXXX-XXXX                 |
|                                           |
|     [✅ Complete Setup]                   |
+------------------------------------------+
```

---

### RegisterPage.vue (`src/views/RegisterPage.vue`)

**Purpose**: Self-registration form for new employees.

**Fields**:
- First name (required)
- Last name (required)
- Email (required, unique validation)
- Password (required, strength indicator)
- Confirm password (required, must match)
- Branch (dropdown, required)
- Requested role (dropdown, required)

**Validation** (Vuelidate):
- Email: required, email format, async unique check
- Password: required, minLength(8), uppercase, lowercase, digit, special char
- Confirm: sameAs(password)

**Actions**:
- `handleRegister()` → POST `/api/v1/auth/register`
- On success → show "Registration submitted, awaiting admin approval" message

---

### DashboardPage.vue (`src/views/DashboardPage.vue`)

**Purpose**: Role-specific landing page after login.

**Conditional Content by Role**:

| Role | Dashboard Widgets |
|------|------------------|
| APPRAISER | Today's appraisals, pending loans |
| TELLER | Quick actions (new customer, new loan, search), today's transactions |
| BRANCH_MANAGER | KYC alerts, grace period summary, inventory count, compliance status |
| COMPLIANCE_OFFICER | Pending CTRs/STRs, overdue filings, sanctions alerts |
| SYSTEM_ADMIN | Pending approvals, system health, active sessions |
| DPO | Breach status, audit access log, data subject requests |

---

## Layout Components

### AppLayout.vue (`src/components/layout/AppLayout.vue`)

**Structure**:
```
+--[Sidebar]--+--[Main Content]------------------------+
|  LOGO       |  [TopBar: User info + Logout]          |
|             |                                         |
|  Navigation |  [Breadcrumb]                           |
|  (role-     |                                         |
|   filtered) |  [<router-view />]                      |
|             |                                         |
|  [User]     |                                         |
|  [Logout]   |                                         |
+-------------+-----------------------------------------+
```

**Sidebar Navigation** (filtered by role permissions):
- Dashboard
- Customers (customer.read)
- Loans (loan.read)
- Payments (payment.read)
- Inventory (inventory.read)
- Notices (notice.manage) — R2
- Auctions (auction.manage) — R2
- Compliance (compliance.read)
- Complaints (complaint.read) — R3
- Reports (report.read) — R3
- Configuration (config.manage)
- Users (employee.manage)
- Audit Logs (audit.read)
- Breach (breach.manage)

---

## Stores

### auth.store.ts (`src/stores/auth.store.ts`)

```typescript
interface AuthState {
  token: string | null
  user: Employee | null
  mfaToken: string | null
  isAuthenticated: boolean
  permissions: string[]
}

// Actions
login(email, password): Promise<LoginResponse>
verifyMfa(mfaToken, code): Promise<AuthResponse>
quickLogin(role): Promise<AuthResponse>
logout(): Promise<void>
refreshSession(): Promise<void>
hasPermission(permission: string): boolean
hasRole(role: string): boolean
```

**Persistence**: `useStorage` from VueUse (sessionStorage for token, localStorage for remember-me)

---

## Router Configuration

### Route Guards
```typescript
// Before each route
router.beforeEach((to, from, next) => {
  const auth = useAuthStore()
  
  if (to.meta.authType === 'authenticated' && !auth.isAuthenticated) {
    return next('/login')
  }
  
  if (to.meta.authType === 'guest' && auth.isAuthenticated) {
    return next('/dashboard')
  }
  
  if (to.meta.roles && !to.meta.roles.includes(auth.user?.role)) {
    return next('/unauthorized')
  }
  
  next()
})
```

### Route Definitions (Unit 1)
```typescript
routes: [
  { path: '/login', component: LoginPage, meta: { authType: 'guest' } },
  { path: '/register', component: RegisterPage, meta: { authType: 'guest' } },
  { path: '/mfa', component: MfaPage, meta: { authType: 'mfa-pending' } },
  { path: '/mfa-setup', component: MfaSetupPage, meta: { authType: 'authenticated' } },
  { path: '/dashboard', component: DashboardPage, meta: { authType: 'authenticated' } },
  // ... other routes added by subsequent units
]
```

---

## API Integration (useApiCall composable)

Per team standards — all API calls use `useApiCall`:

```typescript
// Usage pattern
const { data, error, isLoading, execute } = useApiCall('/auth/login', token)

// Auto-handles:
// - Bearer token injection
// - Error response parsing
// - Loading state
// - 401 → redirect to login
// - 403 → show unauthorized message
```
