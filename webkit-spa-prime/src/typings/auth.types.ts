export interface Employee {
  employee_id: string
  name: string
  email: string
  role: string
  branch_id: string
}

export interface LoginResponse {
  success: boolean
  data?: {
    token: string
    token_type: string
    expires_in: number
    employee: Employee
  }
  mfa_required?: boolean
  mfa_token?: string
  error_code?: string
  error_message?: string
}

export interface AuthState {
  token: string | null
  user: Employee | null
  mfaToken: string | null
  isAuthenticated: boolean
  permissions: string[]
}

export type RoleType =
  | 'APPRAISER'
  | 'TELLER'
  | 'BRANCH_MANAGER'
  | 'COMPLIANCE_OFFICER'
  | 'SYSTEM_ADMIN'
  | 'DPO'

export interface QuickLoginUser {
  role: RoleType
  label: string
  icon: string
  email: string
}

export const QUICK_LOGIN_USERS: QuickLoginUser[] = [
  { role: 'OWNER', label: 'Owner', icon: 'pi pi-star', email: 'owner@demo.com' },
  { role: 'BRANCH_MANAGER', label: 'Branch Manager', icon: 'pi pi-building', email: 'branchmanager@demo.com' },
  { role: 'APPRAISER', label: 'Appraiser', icon: 'pi pi-search', email: 'appraiser@demo.com' },
  { role: 'TELLER', label: 'Teller', icon: 'pi pi-money-bill', email: 'teller@demo.com' },
  { role: 'COMPLIANCE_OFFICER', label: 'Compliance', icon: 'pi pi-shield', email: 'compliance@demo.com' },
  { role: 'SYSTEM_ADMIN', label: 'System Admin', icon: 'pi pi-cog', email: 'admin@demo.com' },
  { role: 'CUSTOMER', label: 'Customer', icon: 'pi pi-user', email: 'customer@demo.com' },
]
