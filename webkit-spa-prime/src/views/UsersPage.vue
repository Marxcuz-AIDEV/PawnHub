<script setup lang="ts">
import { ref, computed } from 'vue'
import { mockBranches } from '@/mock/data'

interface UserAccount {
  employee_id: string
  employee_number: string
  first_name: string
  last_name: string
  email: string
  role: string
  branch_name: string
  branch_id: string
  is_active: boolean
  is_approved: boolean
  mfa_enabled: boolean
  last_login: string | null
  created_at: string
  permissions: string[]
}

const users = ref<UserAccount[]>([
  { employee_id: 'emp-001', employee_number: '2026-0001', first_name: 'Ricardo', last_name: 'Demo', email: 'appraiser@demo.com', role: 'APPRAISER', branch_name: 'Main Branch - Manila', branch_id: 'branch-001', is_active: true, is_approved: true, mfa_enabled: true, last_login: '2026-06-23T08:30:00Z', created_at: '2026-01-15T10:00:00Z', permissions: ['customer.read', 'loan.create', 'loan.read', 'inventory.read', 'contract.read'] },
  { employee_id: 'emp-002', employee_number: '2026-0002', first_name: 'Maria', last_name: 'Demo', email: 'teller@demo.com', role: 'TELLER', branch_name: 'Main Branch - Manila', branch_id: 'branch-001', is_active: true, is_approved: true, mfa_enabled: true, last_login: '2026-06-23T09:00:00Z', created_at: '2026-01-15T10:00:00Z', permissions: ['customer.create', 'customer.read', 'customer.update', 'loan.create', 'loan.read', 'loan.update', 'payment.create', 'payment.read', 'inventory.read', 'inventory.manage', 'contract.read', 'contract.manage'] },
  { employee_id: 'emp-003', employee_number: '2026-0003', first_name: 'Elena', last_name: 'Demo', email: 'branchmanager@demo.com', role: 'BRANCH_MANAGER', branch_name: 'Main Branch - Manila', branch_id: 'branch-001', is_active: true, is_approved: true, mfa_enabled: true, last_login: '2026-06-22T17:00:00Z', created_at: '2026-01-10T09:00:00Z', permissions: ['customer.create', 'customer.read', 'customer.update', 'loan.create', 'loan.read', 'loan.update', 'payment.create', 'payment.read', 'notice.manage', 'auction.manage', 'compliance.read', 'config.manage', 'audit.read', 'inventory.read', 'inventory.manage', 'contract.read', 'contract.manage', 'branch.manage'] },
  { employee_id: 'emp-004', employee_number: '2026-0004', first_name: 'Carlos', last_name: 'Demo', email: 'compliance@demo.com', role: 'COMPLIANCE_OFFICER', branch_name: 'Main Branch - Manila', branch_id: 'branch-001', is_active: true, is_approved: true, mfa_enabled: true, last_login: '2026-06-23T07:45:00Z', created_at: '2026-01-10T09:00:00Z', permissions: ['customer.read', 'loan.read', 'payment.read', 'compliance.read', 'compliance.manage', 'audit.read', 'audit.export', 'contract.read'] },
  { employee_id: 'emp-005', employee_number: '2026-0005', first_name: 'Alex', last_name: 'Demo', email: 'admin@demo.com', role: 'SYSTEM_ADMIN', branch_name: 'Main Branch - Manila', branch_id: 'branch-001', is_active: true, is_approved: true, mfa_enabled: true, last_login: '2026-06-23T10:00:00Z', created_at: '2026-01-05T08:00:00Z', permissions: ['employee.manage', 'employee.approve', 'branch.manage', 'audit.read'] },
  { employee_id: 'emp-006', employee_number: '2026-0006', first_name: 'Pending', last_name: 'User', email: 'pending@example.com', role: 'TELLER', branch_name: 'Quezon City Branch', branch_id: 'branch-002', is_active: true, is_approved: false, mfa_enabled: false, last_login: null, created_at: '2026-06-22T14:00:00Z', permissions: [] },
])

const showAddForm = ref(false)
const showPermissionsModal = ref(false)
const selectedUser = ref<UserAccount | null>(null)
const roleFilter = ref('')
const searchQuery = ref('')
const successMsg = ref('')

const newUser = ref({
  first_name: '',
  last_name: '',
  email: '',
  role: '',
  branch_id: '',
  password: 'Temp@1234',
})

const allRoles = ['APPRAISER', 'TELLER', 'BRANCH_MANAGER', 'COMPLIANCE_OFFICER', 'SYSTEM_ADMIN']

const allPermissions = [
  { key: 'customer.create', label: 'Create Customers', group: 'Customers' },
  { key: 'customer.read', label: 'View Customers', group: 'Customers' },
  { key: 'customer.update', label: 'Update Customers', group: 'Customers' },
  { key: 'loan.create', label: 'Create Loans', group: 'Loans' },
  { key: 'loan.read', label: 'View Loans', group: 'Loans' },
  { key: 'loan.update', label: 'Update Loans', group: 'Loans' },
  { key: 'payment.create', label: 'Process Payments', group: 'Payments' },
  { key: 'payment.read', label: 'View Payments', group: 'Payments' },
  { key: 'inventory.read', label: 'View Inventory', group: 'Inventory' },
  { key: 'inventory.manage', label: 'Manage Inventory', group: 'Inventory' },
  { key: 'contract.read', label: 'View Contracts', group: 'Contracts' },
  { key: 'contract.manage', label: 'Manage Contracts', group: 'Contracts' },
  { key: 'compliance.read', label: 'View Compliance', group: 'Compliance' },
  { key: 'compliance.manage', label: 'Manage Compliance', group: 'Compliance' },
  { key: 'config.manage', label: 'Manage Configuration', group: 'Admin' },
  { key: 'branch.manage', label: 'Manage Branches', group: 'Admin' },
  { key: 'employee.manage', label: 'Manage Users', group: 'Admin' },
  { key: 'employee.approve', label: 'Approve Users', group: 'Admin' },
  { key: 'audit.read', label: 'View Audit Logs', group: 'Admin' },
  { key: 'audit.export', label: 'Export Audit Logs', group: 'Admin' },
]

const permissionGroups = computed(() => {
  const groups: Record<string, typeof allPermissions> = {}
  allPermissions.forEach((p) => {
    if (!groups[p.group]) groups[p.group] = []
    groups[p.group].push(p)
  })
  return groups
})

const filteredUsers = computed(() => {
  let result = [...users.value]
  if (roleFilter.value) result = result.filter((u) => u.role === roleFilter.value)
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    result = result.filter((u) => u.first_name.toLowerCase().includes(q) || u.last_name.toLowerCase().includes(q) || u.email.toLowerCase().includes(q))
  }
  return result
})

const pendingCount = computed(() => users.value.filter((u) => !u.is_approved).length)

function addUser() {
  users.value.push({
    employee_id: 'emp-' + Date.now(),
    employee_number: '2026-' + String(users.value.length + 1).padStart(4, '0'),
    first_name: newUser.value.first_name,
    last_name: newUser.value.last_name,
    email: newUser.value.email,
    role: newUser.value.role,
    branch_name: mockBranches.find((b) => b.branch_id === newUser.value.branch_id)?.branch_name || '',
    branch_id: newUser.value.branch_id,
    is_active: true,
    is_approved: true,
    mfa_enabled: false,
    last_login: null,
    created_at: new Date().toISOString(),
    permissions: getDefaultPermissions(newUser.value.role),
  })
  showAddForm.value = false
  newUser.value = { first_name: '', last_name: '', email: '', role: '', branch_id: '', password: 'Temp@1234' }
  successMsg.value = 'User created successfully'
  setTimeout(() => { successMsg.value = '' }, 3000)
}

function deleteUser(userId: string) {
  if (confirm('Are you sure you want to deactivate this user?')) {
    const user = users.value.find((u) => u.employee_id === userId)
    if (user) {
      user.is_active = false
      successMsg.value = `${user.first_name} ${user.last_name} has been deactivated`
      setTimeout(() => { successMsg.value = '' }, 3000)
    }
  }
}

function approveUser(userId: string) {
  const user = users.value.find((u) => u.employee_id === userId)
  if (user) {
    user.is_approved = true
    user.permissions = getDefaultPermissions(user.role)
    successMsg.value = `${user.first_name} ${user.last_name} has been approved`
    setTimeout(() => { successMsg.value = '' }, 3000)
  }
}

function openPermissions(user: UserAccount) {
  selectedUser.value = { ...user }
  showPermissionsModal.value = true
}

function togglePermission(permKey: string) {
  if (!selectedUser.value) return
  const idx = selectedUser.value.permissions.indexOf(permKey)
  if (idx >= 0) {
    selectedUser.value.permissions.splice(idx, 1)
  } else {
    selectedUser.value.permissions.push(permKey)
  }
}

function savePermissions() {
  if (!selectedUser.value) return
  const user = users.value.find((u) => u.employee_id === selectedUser.value!.employee_id)
  if (user) {
    user.permissions = [...selectedUser.value.permissions]
    successMsg.value = `Permissions updated for ${user.first_name} ${user.last_name}`
    setTimeout(() => { successMsg.value = '' }, 3000)
  }
  showPermissionsModal.value = false
}

function getDefaultPermissions(role: string): string[] {
  const defaults: Record<string, string[]> = {
    APPRAISER: ['customer.read', 'loan.create', 'loan.read', 'inventory.read', 'contract.read'],
    TELLER: ['customer.create', 'customer.read', 'customer.update', 'loan.create', 'loan.read', 'loan.update', 'payment.create', 'payment.read', 'inventory.read', 'inventory.manage', 'contract.read', 'contract.manage'],
    BRANCH_MANAGER: ['customer.create', 'customer.read', 'customer.update', 'loan.create', 'loan.read', 'loan.update', 'payment.create', 'payment.read', 'notice.manage', 'auction.manage', 'compliance.read', 'config.manage', 'audit.read', 'inventory.read', 'inventory.manage', 'contract.read', 'contract.manage', 'branch.manage'],
    COMPLIANCE_OFFICER: ['customer.read', 'loan.read', 'payment.read', 'compliance.read', 'compliance.manage', 'audit.read', 'audit.export', 'contract.read'],
    SYSTEM_ADMIN: ['employee.manage', 'employee.approve', 'branch.manage', 'audit.read'],
  }
  return defaults[role] || []
}

function getRoleBadge(role: string): string {
  const badges: Record<string, string> = {
    APPRAISER: 'badge-info',
    TELLER: 'badge-success',
    BRANCH_MANAGER: 'badge-warning',
    COMPLIANCE_OFFICER: 'badge-neutral',
    SYSTEM_ADMIN: 'badge-danger',
  }
  return badges[role] || 'badge-neutral'
}
</script>

<template>
  <div class="p-6" data-testid="users-page">
    <!-- Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">User Management</h1>
        <p class="page-subtitle">Manage accounts, roles, and permissions</p>
      </div>
      <div class="flex gap-3">
        <span v-if="pendingCount > 0" class="badge badge-warning">{{ pendingCount }} pending approval</span>
        <button class="btn-primary" @click="showAddForm = !showAddForm">
          <i class="pi pi-plus text-xs"></i>
          {{ showAddForm ? 'Cancel' : 'Add User' }}
        </button>
      </div>
    </div>

    <!-- Success -->
    <div v-if="successMsg" class="mb-4 flex items-center gap-2 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 ring-1 ring-inset ring-emerald-200 animate-fade-in">
      <i class="pi pi-check-circle"></i> {{ successMsg }}
    </div>

    <!-- Add User Form -->
    <div v-if="showAddForm" class="card mb-6 animate-slide-up">
      <h2 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">Create New User</h2>
      <div class="grid gap-4 md:grid-cols-3">
        <div>
          <label class="input-label">First Name</label>
          <input v-model="newUser.first_name" type="text" class="input" placeholder="First name" />
        </div>
        <div>
          <label class="input-label">Last Name</label>
          <input v-model="newUser.last_name" type="text" class="input" placeholder="Last name" />
        </div>
        <div>
          <label class="input-label">Email</label>
          <input v-model="newUser.email" type="email" class="input" placeholder="email@company.com" />
        </div>
        <div>
          <label class="input-label">Role</label>
          <select v-model="newUser.role" class="select">
            <option value="" disabled>Select role</option>
            <option v-for="r in allRoles" :key="r" :value="r">{{ r.replace('_', ' ') }}</option>
          </select>
        </div>
        <div>
          <label class="input-label">Branch</label>
          <select v-model="newUser.branch_id" class="select">
            <option value="" disabled>Select branch</option>
            <option v-for="b in mockBranches" :key="b.branch_id" :value="b.branch_id">{{ b.branch_name }}</option>
          </select>
        </div>
        <div>
          <label class="input-label">Temp Password</label>
          <input v-model="newUser.password" type="text" class="input" readonly />
        </div>
      </div>
      <div class="mt-4 flex gap-3">
        <button class="btn-primary" @click="addUser">Create User</button>
        <button class="btn-secondary" @click="showAddForm = false">Cancel</button>
      </div>
    </div>

    <!-- Filters -->
    <div class="mb-4 flex gap-3">
      <input v-model="searchQuery" type="text" class="input max-w-xs" placeholder="Search users..." />
      <select v-model="roleFilter" class="select max-w-[200px]">
        <option value="">All Roles</option>
        <option v-for="r in allRoles" :key="r" :value="r">{{ r.replace('_', ' ') }}</option>
      </select>
    </div>

    <!-- Users Table -->
    <div class="table-container">
      <table class="w-full text-left">
        <thead>
          <tr>
            <th class="table-header">User</th>
            <th class="table-header">Role</th>
            <th class="table-header">Branch</th>
            <th class="table-header">Status</th>
            <th class="table-header">Last Login</th>
            <th class="table-header">Permissions</th>
            <th class="table-header text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="user in filteredUsers" :key="user.employee_id" class="table-row">
            <td class="table-cell">
              <div class="flex items-center gap-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-indigo-600">
                  <span class="text-xs font-bold text-white">{{ user.first_name.charAt(0) }}{{ user.last_name.charAt(0) }}</span>
                </div>
                <div>
                  <p class="text-sm font-medium text-gray-900 dark:text-white">{{ user.first_name }} {{ user.last_name }}</p>
                  <p class="text-xs text-gray-500">{{ user.email }}</p>
                </div>
              </div>
            </td>
            <td class="table-cell"><span :class="getRoleBadge(user.role)" class="badge">{{ user.role.replace('_', ' ') }}</span></td>
            <td class="table-cell text-xs">{{ user.branch_name }}</td>
            <td class="table-cell">
              <span v-if="!user.is_approved" class="badge badge-warning">Pending</span>
              <span v-else-if="!user.is_active" class="badge badge-danger">Deactivated</span>
              <span v-else class="badge badge-success">Active</span>
            </td>
            <td class="table-cell text-xs text-gray-500">{{ user.last_login ? new Date(user.last_login).toLocaleDateString() : 'Never' }}</td>
            <td class="table-cell"><span class="text-xs text-gray-500">{{ user.permissions.length }} permissions</span></td>
            <td class="table-cell text-right">
              <div class="flex items-center justify-end gap-1">
                <button v-if="!user.is_approved" class="rounded-md px-2.5 py-1 text-xs font-medium text-emerald-700 hover:bg-emerald-50" @click="approveUser(user.employee_id)" title="Approve">
                  <i class="pi pi-check"></i> Approve
                </button>
                <button class="rounded-md px-2.5 py-1 text-xs font-medium text-blue-700 hover:bg-blue-50" @click="openPermissions(user)" title="Permissions">
                  <i class="pi pi-lock"></i> Access
                </button>
                <button v-if="user.is_active && user.role !== 'SYSTEM_ADMIN'" class="rounded-md px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-50" @click="deleteUser(user.employee_id)" title="Deactivate">
                  <i class="pi pi-ban"></i>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Permissions Modal -->
    <div v-if="showPermissionsModal && selectedUser" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" @click.self="showPermissionsModal = false">
      <div class="w-full max-w-2xl animate-slide-up rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900 max-h-[80vh] overflow-y-auto">
        <div class="mb-6 flex items-center justify-between">
          <div>
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Manage Access</h2>
            <p class="text-sm text-gray-500">{{ selectedUser.first_name }} {{ selectedUser.last_name }} ({{ selectedUser.role.replace('_', ' ') }})</p>
          </div>
          <button class="rounded-lg p-2 text-gray-400 hover:bg-gray-100" @click="showPermissionsModal = false">
            <i class="pi pi-times"></i>
          </button>
        </div>

        <div class="space-y-6">
          <div v-for="(perms, groupName) in permissionGroups" :key="groupName">
            <h3 class="mb-2 text-xs font-bold uppercase tracking-wider text-gray-400">{{ groupName }}</h3>
            <div class="grid gap-2 sm:grid-cols-2">
              <label
                v-for="perm in perms"
                :key="perm.key"
                class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-100 px-3 py-2.5 transition hover:border-blue-200 hover:bg-blue-50/50 dark:border-gray-800"
                :class="selectedUser.permissions.includes(perm.key) ? 'border-blue-200 bg-blue-50/50 dark:border-blue-800 dark:bg-blue-950/30' : ''"
              >
                <input
                  type="checkbox"
                  :checked="selectedUser.permissions.includes(perm.key)"
                  class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                  @change="togglePermission(perm.key)"
                />
                <span class="text-sm text-gray-700 dark:text-gray-300">{{ perm.label }}</span>
              </label>
            </div>
          </div>
        </div>

        <div class="mt-6 flex gap-3 border-t pt-4">
          <button class="btn-primary" @click="savePermissions">Save Permissions</button>
          <button class="btn-secondary" @click="showPermissionsModal = false">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>
