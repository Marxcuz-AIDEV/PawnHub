<script setup lang="ts">
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'
import { mockLoans, mockCustomers } from '@/mock/data'

const router = useRouter()
const authStore = useAuthStore()

const welcomeMessage = computed(() => {
  return `Welcome, ${authStore.userName}`
})

const roleLabel = computed(() => {
  const labels: Record<string, string> = {
    APPRAISER: 'Appraiser',
    TELLER: 'Teller',
    BRANCH_MANAGER: 'Branch Manager',
    COMPLIANCE_OFFICER: 'Compliance Officer',
    SYSTEM_ADMIN: 'System Administrator',
  }
  return labels[authStore.userRole ?? ''] ?? authStore.userRole
})

// Mock counts
const activeLoans = computed(() => mockLoans.filter((l) => l.status === 'ACTIVE').length)
const maturedLoans = computed(() => mockLoans.filter((l) => l.status === 'MATURED').length)
const graceLoans = computed(() => mockLoans.filter((l) => l.status === 'GRACE').length)
const totalCustomers = computed(() => mockCustomers.length)
const pendingKyc = computed(() => mockCustomers.filter((c) => !c.kyc_verified).length)
</script>

<template>
  <div class="p-6" data-testid="dashboard-page">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
        {{ welcomeMessage }}
      </h1>
      <p class="text-gray-500 dark:text-gray-400">
        Role: {{ roleLabel }}
      </p>
    </div>

    <!-- Teller Dashboard -->
    <div v-if="authStore.hasRole('TELLER')" data-testid="dashboard-teller" class="grid gap-4 md:grid-cols-3">
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Quick Actions</h3>
        <div class="mt-4 flex flex-col gap-2">
          <button data-testid="dashboard-new-customer" class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700" @click="router.push('/customers/new')">+ New Customer</button>
          <button data-testid="dashboard-new-loan" class="rounded bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700" @click="router.push('/loans/new')">+ New Pawn</button>
          <button data-testid="dashboard-search-loan" class="rounded bg-purple-600 px-4 py-2 text-sm text-white hover:bg-purple-700" @click="router.push('/loans')">Search Transactions</button>
          <button data-testid="dashboard-payments" class="rounded bg-orange-600 px-4 py-2 text-sm text-white hover:bg-orange-700" @click="router.push('/payments')">Process Payment</button>
        </div>
      </div>
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Active Pawn Tickets</h3>
        <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">{{ activeLoans }}</p>
        <p class="mt-1 text-xs text-gray-500">Total customers: {{ totalCustomers }}</p>
      </div>
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Pending Redemptions</h3>
        <p class="mt-2 text-3xl font-bold text-orange-600">{{ maturedLoans + graceLoans }}</p>
        <p class="mt-1 text-xs text-gray-500">{{ maturedLoans }} matured, {{ graceLoans }} in grace</p>
      </div>
    </div>

    <!-- Branch Manager / Owner Dashboard -->
    <div v-if="authStore.hasRole('BRANCH_MANAGER') || authStore.hasRole('OWNER')" data-testid="dashboard-branch-manager">
      <!-- Stats Row -->
      <div class="grid gap-4 md:grid-cols-4 mb-6">
        <div class="stat-card cursor-pointer hover:border-blue-200" @click="router.push('/loans?status=ACTIVE')">
          <span class="stat-card-label">Active Pawn Tickets</span>
          <span class="stat-card-value text-blue-600">{{ activeLoans }}</span>
        </div>
        <div class="stat-card cursor-pointer hover:border-amber-200" @click="router.push('/loans?status=GRACE')">
          <span class="stat-card-label">Grace Period</span>
          <span class="stat-card-value text-amber-600">{{ graceLoans }}</span>
        </div>
        <div class="stat-card cursor-pointer hover:border-orange-200" @click="router.push('/customers')">
          <span class="stat-card-label">KYC Pending</span>
          <span class="stat-card-value text-orange-600">{{ pendingKyc }}</span>
        </div>
        <div class="stat-card">
          <span class="stat-card-label">Total Portfolio</span>
          <span class="stat-card-value">₱98,000</span>
        </div>
      </div>

      <!-- Charts Row -->
      <div class="grid gap-6 md:grid-cols-2 mb-6">
        <div class="card">
          <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-300">Pawn Portfolio by Status</h3>
          <div class="flex items-center justify-center gap-8">
            <div class="relative h-32 w-32">
              <svg viewBox="0 0 36 36" class="h-32 w-32 -rotate-90">
                <circle cx="18" cy="18" r="14" fill="none" stroke="#e5e7eb" stroke-width="4" />
                <circle cx="18" cy="18" r="14" fill="none" stroke="#3b82f6" stroke-width="4" stroke-dasharray="30 70" stroke-linecap="round" />
                <circle cx="18" cy="18" r="14" fill="none" stroke="#f59e0b" stroke-width="4" stroke-dasharray="20 80" stroke-dashoffset="-30" stroke-linecap="round" />
                <circle cx="18" cy="18" r="14" fill="none" stroke="#ef4444" stroke-width="4" stroke-dasharray="15 85" stroke-dashoffset="-50" stroke-linecap="round" />
                <circle cx="18" cy="18" r="14" fill="none" stroke="#10b981" stroke-width="4" stroke-dasharray="35 65" stroke-dashoffset="-65" stroke-linecap="round" />
              </svg>
            </div>
            <div class="space-y-2 text-xs">
              <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span> Active (30%)</div>
              <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span> Matured (20%)</div>
              <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-red-500"></span> Grace (15%)</div>
              <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Redeemed (35%)</div>
            </div>
          </div>
        </div>

        <div class="card">
          <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-300">Monthly Disbursements (₱)</h3>
          <div class="flex items-end gap-2 h-32">
            <div v-for="(val, idx) in [45, 62, 38, 71, 55, 90]" :key="idx" class="flex-1 flex flex-col items-center gap-1">
              <div class="w-full rounded-t bg-gradient-to-t from-blue-600 to-blue-400 transition-all hover:from-blue-700 hover:to-blue-500" :style="{ height: val + '%' }"></div>
              <span class="text-[9px] text-gray-400">{{ ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'][idx] }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="grid gap-3 md:grid-cols-4">
        <button class="card !p-4 text-left hover:border-blue-200 transition" @click="router.push('/loans')">
          <i class="pi pi-wallet text-blue-500 mb-1"></i>
          <p class="text-xs font-semibold text-gray-700">All Transactions</p>
        </button>
        <button class="card !p-4 text-left hover:border-emerald-200 transition" @click="router.push('/disbursements')">
          <i class="pi pi-send text-emerald-500 mb-1"></i>
          <p class="text-xs font-semibold text-gray-700">Disbursements</p>
        </button>
        <button class="card !p-4 text-left hover:border-purple-200 transition" @click="router.push('/configuration')">
          <i class="pi pi-sliders-h text-purple-500 mb-1"></i>
          <p class="text-xs font-semibold text-gray-700">Configuration</p>
        </button>
        <button class="card !p-4 text-left hover:border-amber-200 transition" @click="router.push('/contracts')">
          <i class="pi pi-file-edit text-amber-500 mb-1"></i>
          <p class="text-xs font-semibold text-gray-700">Contracts</p>
        </button>
      </div>
    </div>

    <!-- Compliance Officer Dashboard -->
    <div v-if="authStore.hasRole('COMPLIANCE_OFFICER')" data-testid="dashboard-compliance" class="grid gap-4 md:grid-cols-3">
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Pending CTRs</h3>
        <p class="mt-2 text-3xl font-bold text-red-600">0</p>
      </div>
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Pending STRs</h3>
        <p class="mt-2 text-3xl font-bold text-orange-600">0</p>
      </div>
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Sanctions Alerts</h3>
        <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">0</p>
      </div>
    </div>

    <!-- System Admin Dashboard -->
    <div v-if="authStore.hasRole('SYSTEM_ADMIN')" data-testid="dashboard-admin" class="grid gap-4 md:grid-cols-3">
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Pending Approvals</h3>
        <p class="mt-2 text-3xl font-bold text-blue-600">0</p>
      </div>
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Active Sessions</h3>
        <p class="mt-2 text-3xl font-bold text-green-600">0</p>
      </div>
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">System Health</h3>
        <p class="mt-2 text-sm font-medium text-green-600">Healthy</p>
      </div>
    </div>

    <!-- Appraiser Dashboard -->
    <div v-if="authStore.hasRole('APPRAISER')" data-testid="dashboard-appraiser" class="grid gap-4 md:grid-cols-2">
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Today's Appraisals</h3>
        <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">0</p>
      </div>
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Pending Loans</h3>
        <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">0</p>
      </div>
    </div>
  </div>
</template>
