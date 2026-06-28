import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { useStorage } from '@vueuse/core'
import { useRouter } from 'vue-router'
import type { Employee, LoginResponse } from '@/typings/auth.types'

export const useAuthStore = defineStore('auth', () => {
  const router = useRouter()

  // State
  const token = useStorage<string | null>('auth_token', null, sessionStorage)
  const user = ref<Employee | null>(null)
  const mfaToken = ref<string | null>(null)
  const permissions = ref<string[]>([])
  const isLoading = ref(false)
  const error = ref<string | null>(null)

  // Getters
  const isAuthenticated = computed(() => !!token.value && !!user.value)
  const userRole = computed(() => user.value?.role ?? null)
  const userName = computed(() => user.value?.name ?? '')

  // Actions
  async function login(email: string, password: string): Promise<LoginResponse> {
    isLoading.value = true
    error.value = null

    try {
      const response = await fetch(`${import.meta.env.VITE_API_URL}/api/v1/auth/login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password }),
      })

      const data = await response.json()

      if (!data.success) {
        error.value = data.error_message
        return data
      }

      if (data.mfa_required) {
        mfaToken.value = data.mfa_token
        return data
      }

      setAuthData(data.data)
      return data
    } catch (e) {
      error.value = 'Network error. Please try again.'
      return { success: false, error_message: 'Network error' }
    } finally {
      isLoading.value = false
    }
  }

  async function verifyMfa(code: string): Promise<LoginResponse> {
    isLoading.value = true
    error.value = null

    try {
      const response = await fetch(`${import.meta.env.VITE_API_URL}/api/v1/auth/verify-mfa`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ mfa_token: mfaToken.value, otp_code: code }),
      })

      const data = await response.json()

      if (!data.success) {
        error.value = data.error_message
        return data
      }

      setAuthData(data.data)
      mfaToken.value = null
      return data
    } catch (e) {
      error.value = 'Network error. Please try again.'
      return { success: false, error_message: 'Network error' }
    } finally {
      isLoading.value = false
    }
  }

  async function quickLogin(role: string): Promise<LoginResponse> {
    isLoading.value = true
    error.value = null

    // Mock mode: simulate login without backend
    const mockUsers: Record<string, { name: string; email: string; branch_id: string }> = {
      OWNER: { name: 'Karl Owner', email: 'owner@demo.com', branch_id: 'ALL' },
      APPRAISER: { name: 'Ricardo Demo', email: 'appraiser@demo.com', branch_id: 'mock-branch-1' },
      TELLER: { name: 'Maria Demo', email: 'teller@demo.com', branch_id: 'mock-branch-1' },
      BRANCH_MANAGER: { name: 'Elena Demo', email: 'branchmanager@demo.com', branch_id: 'mock-branch-1' },
      COMPLIANCE_OFFICER: { name: 'Carlos Demo', email: 'compliance@demo.com', branch_id: 'mock-branch-1' },
      SYSTEM_ADMIN: { name: 'Alex Demo', email: 'admin@demo.com', branch_id: 'mock-branch-1' },
      CUSTOMER: { name: 'Juan Dela Cruz', email: 'customer@demo.com', branch_id: 'mock-branch-1' },
    }

    const mockUser = mockUsers[role]
    if (mockUser) {
      setAuthData({
        token: 'mock-token-' + role.toLowerCase(),
        employee: {
          employee_id: 'mock-' + role.toLowerCase(),
          name: mockUser.name,
          email: mockUser.email,
          role: role,
          branch_id: mockUser.branch_id,
        },
      })
      isLoading.value = false
      return { success: true }
    }

    // Fallback to real API if available
    try {
      const response = await fetch(`${import.meta.env.VITE_API_URL}/api/v1/auth/quick-login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ role }),
      })

      const data = await response.json()

      if (!data.success) {
        error.value = data.error_message
        return data
      }

      setAuthData(data.data)
      return data
    } catch (e) {
      // API not available — already handled by mock above
      error.value = 'Backend not available. Using mock login.'
      return { success: false, error_message: 'Backend not available' }
    } finally {
      isLoading.value = false
    }
  }

  async function logout(): Promise<void> {
    try {
      if (token.value) {
        await fetch(`${import.meta.env.VITE_API_URL}/api/v1/auth/logout`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Authorization: `Bearer ${token.value}`,
          },
        })
      }
    } finally {
      clearAuthData()
      router.push('/login')
    }
  }

  function hasPermission(permission: string): boolean {
    return permissions.value.includes(permission)
  }

  function hasRole(role: string): boolean {
    return user.value?.role === role
  }

  function setAuthData(data: { token: string; employee: Employee }): void {
    token.value = data.token
    user.value = data.employee
    // Permissions will be loaded based on role
    permissions.value = getPermissionsForRole(data.employee.role)
  }

  function clearAuthData(): void {
    token.value = null
    user.value = null
    mfaToken.value = null
    permissions.value = []
  }

  function getPermissionsForRole(role: string): string[] {
    const rolePermissions: Record<string, string[]> = {
      OWNER: ['customer.create', 'customer.read', 'customer.update', 'loan.create', 'loan.read', 'loan.update', 'payment.create', 'payment.read', 'notice.manage', 'auction.manage', 'compliance.read', 'compliance.manage', 'config.manage', 'audit.read', 'audit.export', 'inventory.read', 'inventory.manage', 'contract.read', 'contract.manage', 'branch.manage', 'employee.manage', 'employee.approve', 'analytics.read', 'reports.read'],
      APPRAISER: ['customer.read', 'loan.create', 'loan.read', 'inventory.read', 'contract.read'],
      TELLER: ['customer.create', 'customer.read', 'customer.update', 'loan.create', 'loan.read', 'loan.update', 'payment.create', 'payment.read', 'inventory.read', 'inventory.manage', 'contract.read', 'contract.manage'],
      BRANCH_MANAGER: ['customer.create', 'customer.read', 'customer.update', 'loan.create', 'loan.read', 'loan.update', 'payment.create', 'payment.read', 'notice.manage', 'auction.manage', 'compliance.read', 'config.manage', 'audit.read', 'inventory.read', 'inventory.manage', 'contract.read', 'contract.manage', 'branch.manage', 'analytics.read', 'reports.read'],
      COMPLIANCE_OFFICER: ['customer.read', 'loan.read', 'payment.read', 'compliance.read', 'compliance.manage', 'audit.read', 'audit.export', 'contract.read'],
      SYSTEM_ADMIN: ['employee.manage', 'employee.approve', 'branch.manage', 'audit.read'],
      CUSTOMER: ['portal.pawn', 'portal.appointments', 'portal.contracts', 'portal.profile'],
    }
    return rolePermissions[role] ?? []
  }

  return {
    // State
    token,
    user,
    mfaToken,
    permissions,
    isLoading,
    error,
    // Getters
    isAuthenticated,
    userRole,
    userName,
    // Actions
    login,
    verifyMfa,
    quickLogin,
    logout,
    hasPermission,
    hasRole,
    clearAuthData,
  }
})
