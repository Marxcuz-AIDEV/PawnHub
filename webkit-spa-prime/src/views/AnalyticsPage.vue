<script setup lang="ts">
import { ref, computed } from 'vue'
import { useAuthStore } from '@/stores/auth.store'
import { mockBranches } from '@/mock/data'

const authStore = useAuthStore()
const isOwner = computed(() => authStore.hasRole('OWNER'))
const selectedBranch = ref(isOwner.value ? 'ALL' : 'branch-001')
const period = ref('monthly')

function printReport() {
  window.print()
}

// Mock analytics data
const kpis = computed(() => ({
  total_portfolio: isOwner.value ? 2450000 : 980000,
  active_tickets: isOwner.value ? 156 : 52,
  redemption_rate: 78.5,
  avg_ticket_size: isOwner.value ? 15700 : 14200,
  monthly_disbursements: isOwner.value ? 890000 : 320000,
  monthly_collections: isOwner.value ? 1020000 : 380000,
  new_customers: isOwner.value ? 34 : 12,
  interest_revenue: isOwner.value ? 245000 : 89000,
}))

const branchPerformance = [
  { name: 'Main Branch - Manila', code: 'MNL', portfolio: 980000, tickets: 52, redemption_rate: 82, revenue: 89000, customers: 145 },
  { name: 'Quezon City Branch', code: 'QC', portfolio: 720000, tickets: 48, redemption_rate: 75, revenue: 72000, customers: 98 },
  { name: 'Makati Branch', code: 'MKT', portfolio: 750000, tickets: 56, redemption_rate: 79, revenue: 84000, customers: 112 },
]

const monthlyTrends = [
  { month: 'Jan', disbursed: 720, collected: 810, revenue: 180 },
  { month: 'Feb', disbursed: 680, collected: 790, revenue: 175 },
  { month: 'Mar', disbursed: 850, collected: 920, revenue: 210 },
  { month: 'Apr', disbursed: 790, collected: 880, revenue: 195 },
  { month: 'May', disbursed: 920, collected: 1050, revenue: 235 },
  { month: 'Jun', disbursed: 890, collected: 1020, revenue: 245 },
]

const itemCategoryBreakdown = [
  { category: 'Gold Jewelry', percentage: 45, amount: 1102500, color: 'bg-amber-500' },
  { category: 'Electronics', percentage: 25, amount: 612500, color: 'bg-blue-500' },
  { category: 'Watches', percentage: 15, amount: 367500, color: 'bg-purple-500' },
  { category: 'Silver Jewelry', percentage: 8, amount: 196000, color: 'bg-gray-500' },
  { category: 'Others', percentage: 7, amount: 171500, color: 'bg-emerald-500' },
]

const topCustomers = [
  { name: 'Juan Santos Dela Cruz', total_transacted: 285000, tickets: 8, loyalty: '2.5 yrs', status: 'VIP' },
  { name: 'Maria Garcia', total_transacted: 180000, tickets: 5, loyalty: '1.5 yrs', status: 'Regular' },
  { name: 'Roberto Villanueva', total_transacted: 145000, tickets: 4, loyalty: '1 yr', status: 'Regular' },
  { name: 'Ana Lim Reyes', total_transacted: 120000, tickets: 3, loyalty: '1 yr', status: 'New' },
]
</script>

<template>
  <div class="p-6">
    <div class="page-header">
      <div>
        <h1 class="page-title">Analytics & Reports</h1>
        <p class="page-subtitle">{{ isOwner ? 'All branches overview' : 'Branch performance metrics' }}</p>
      </div>
      <div class="flex gap-3">
        <!-- Branch Filter (Owner sees all) -->
        <select v-if="isOwner" v-model="selectedBranch" class="select max-w-[200px]">
          <option value="ALL">All Branches</option>
          <option v-for="b in mockBranches" :key="b.branch_id" :value="b.branch_id">{{ b.branch_name }}</option>
        </select>
        <select v-model="period" class="select max-w-[150px]">
          <option value="weekly">This Week</option>
          <option value="monthly">This Month</option>
          <option value="quarterly">This Quarter</option>
          <option value="yearly">This Year</option>
        </select>
        <button class="btn-secondary no-print whitespace-nowrap" @click="printReport">
          <i class="pi pi-print text-xs"></i> Print
        </button>
      </div>
    </div>

    <!-- Print Header (only visible when printing) -->
    <div class="print-header">
      <h1>Pawnshop — Analytics Report</h1>
      <p>{{ isOwner && selectedBranch === 'ALL' ? 'All Branches' : 'Branch: Main Branch - Manila' }} | Period: {{ period }} | Generated: {{ new Date().toLocaleDateString('en-PH', { year: 'numeric', month: 'long', day: 'numeric' }) }}</p>
    </div>

    <!-- KPI Cards -->
    <div class="mb-6 grid gap-4 md:grid-cols-4">
      <div class="stat-card">
        <span class="stat-card-label">Total Portfolio</span>
        <span class="stat-card-value">₱{{ (kpis.total_portfolio / 1000).toFixed(0) }}K</span>
        <span class="mt-1 text-xs text-emerald-600">↑ 12% vs last month</span>
      </div>
      <div class="stat-card">
        <span class="stat-card-label">Active Tickets</span>
        <span class="stat-card-value">{{ kpis.active_tickets }}</span>
        <span class="mt-1 text-xs text-emerald-600">↑ 8 new this month</span>
      </div>
      <div class="stat-card">
        <span class="stat-card-label">Redemption Rate</span>
        <span class="stat-card-value text-emerald-600">{{ kpis.redemption_rate }}%</span>
        <span class="mt-1 text-xs text-gray-500">Industry avg: 72%</span>
      </div>
      <div class="stat-card">
        <span class="stat-card-label">Interest Revenue</span>
        <span class="stat-card-value">₱{{ (kpis.interest_revenue / 1000).toFixed(0) }}K</span>
        <span class="mt-1 text-xs text-emerald-600">↑ 15% vs last month</span>
      </div>
    </div>

    <!-- Second Row KPIs -->
    <div class="mb-6 grid gap-4 md:grid-cols-4">
      <div class="stat-card">
        <span class="stat-card-label">Monthly Disbursed</span>
        <span class="stat-card-value text-blue-600">₱{{ (kpis.monthly_disbursements / 1000).toFixed(0) }}K</span>
      </div>
      <div class="stat-card">
        <span class="stat-card-label">Monthly Collected</span>
        <span class="stat-card-value text-emerald-600">₱{{ (kpis.monthly_collections / 1000).toFixed(0) }}K</span>
      </div>
      <div class="stat-card">
        <span class="stat-card-label">Avg Ticket Size</span>
        <span class="stat-card-value">₱{{ kpis.avg_ticket_size.toLocaleString() }}</span>
      </div>
      <div class="stat-card">
        <span class="stat-card-label">New Customers</span>
        <span class="stat-card-value">{{ kpis.new_customers }}</span>
      </div>
    </div>

    <!-- Charts Row -->
    <div class="mb-6 grid gap-6 md:grid-cols-2">
      <!-- Revenue Trend -->
      <div class="card">
        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-300">Monthly Trend (₱ thousands)</h3>
        <div class="flex items-end gap-3 h-40">
          <div v-for="m in monthlyTrends" :key="m.month" class="flex-1 flex flex-col items-center gap-1">
            <div class="w-full flex gap-0.5">
              <div class="flex-1 rounded-t bg-blue-400" :style="{ height: (m.disbursed / 12) + 'px' }" title="Disbursed"></div>
              <div class="flex-1 rounded-t bg-emerald-400" :style="{ height: (m.collected / 12) + 'px' }" title="Collected"></div>
              <div class="flex-1 rounded-t bg-amber-400" :style="{ height: (m.revenue / 3) + 'px' }" title="Revenue"></div>
            </div>
            <span class="text-[9px] text-gray-400">{{ m.month }}</span>
          </div>
        </div>
        <div class="mt-3 flex gap-4 text-[10px] text-gray-500">
          <span class="flex items-center gap-1"><span class="h-2 w-2 rounded bg-blue-400"></span> Disbursed</span>
          <span class="flex items-center gap-1"><span class="h-2 w-2 rounded bg-emerald-400"></span> Collected</span>
          <span class="flex items-center gap-1"><span class="h-2 w-2 rounded bg-amber-400"></span> Revenue</span>
        </div>
      </div>

      <!-- Item Category Breakdown -->
      <div class="card">
        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-300">Portfolio by Item Category</h3>
        <div class="space-y-3">
          <div v-for="cat in itemCategoryBreakdown" :key="cat.category" class="flex items-center gap-3">
            <div class="w-24 text-xs text-gray-600 dark:text-gray-400">{{ cat.category }}</div>
            <div class="flex-1 h-5 bg-gray-100 rounded-full dark:bg-gray-800 overflow-hidden">
              <div :class="cat.color" class="h-full rounded-full transition-all" :style="{ width: cat.percentage + '%' }"></div>
            </div>
            <div class="w-10 text-right text-xs font-semibold text-gray-700 dark:text-gray-300">{{ cat.percentage }}%</div>
            <div class="w-20 text-right text-[10px] text-gray-500">₱{{ (cat.amount / 1000).toFixed(0) }}K</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Branch Performance (Owner only) -->
    <div v-if="isOwner" class="mb-6">
      <div class="card">
        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-300">Branch Performance Comparison</h3>
        <div class="table-container !shadow-none !border-0">
          <table class="w-full text-left">
            <thead>
              <tr>
                <th class="table-header">Branch</th>
                <th class="table-header">Portfolio</th>
                <th class="table-header">Active Tickets</th>
                <th class="table-header">Redemption Rate</th>
                <th class="table-header">Revenue</th>
                <th class="table-header">Customers</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="branch in branchPerformance" :key="branch.code" class="table-row">
                <td class="table-cell">
                  <div>
                    <p class="font-medium text-gray-900 dark:text-white">{{ branch.name }}</p>
                    <p class="text-[10px] text-gray-400 font-mono">{{ branch.code }}</p>
                  </div>
                </td>
                <td class="table-cell font-semibold">₱{{ (branch.portfolio / 1000).toFixed(0) }}K</td>
                <td class="table-cell">{{ branch.tickets }}</td>
                <td class="table-cell">
                  <div class="flex items-center gap-2">
                    <div class="h-1.5 w-16 rounded-full bg-gray-200 dark:bg-gray-700">
                      <div class="h-full rounded-full bg-emerald-500" :style="{ width: branch.redemption_rate + '%' }"></div>
                    </div>
                    <span class="text-xs font-medium">{{ branch.redemption_rate }}%</span>
                  </div>
                </td>
                <td class="table-cell font-semibold text-emerald-600">₱{{ (branch.revenue / 1000).toFixed(0) }}K</td>
                <td class="table-cell">{{ branch.customers }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Top Customers -->
    <div class="mb-6">
      <div class="card">
        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-300">Top Customers by Transaction Volume</h3>
        <div class="table-container !shadow-none !border-0">
          <table class="w-full text-left">
            <thead>
              <tr>
                <th class="table-header">#</th>
                <th class="table-header">Customer</th>
                <th class="table-header">Total Transacted</th>
                <th class="table-header">Tickets</th>
                <th class="table-header">Loyalty</th>
                <th class="table-header">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(c, idx) in topCustomers" :key="c.name" class="table-row">
                <td class="table-cell font-bold text-gray-400">{{ idx + 1 }}</td>
                <td class="table-cell font-medium text-gray-900 dark:text-white">{{ c.name }}</td>
                <td class="table-cell font-semibold">₱{{ c.total_transacted.toLocaleString() }}</td>
                <td class="table-cell">{{ c.tickets }}</td>
                <td class="table-cell text-xs">{{ c.loyalty }}</td>
                <td class="table-cell"><span :class="c.status === 'VIP' ? 'badge-success' : c.status === 'Regular' ? 'badge-info' : 'badge-neutral'" class="badge">{{ c.status }}</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Operational Metrics -->
    <div class="grid gap-6 md:grid-cols-3">
      <div class="card">
        <h3 class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">Compliance Score</h3>
        <div class="flex items-center justify-center">
          <div class="relative h-24 w-24">
            <svg viewBox="0 0 36 36" class="h-24 w-24 -rotate-90">
              <circle cx="18" cy="18" r="14" fill="none" stroke="#e5e7eb" stroke-width="3" />
              <circle cx="18" cy="18" r="14" fill="none" stroke="#10b981" stroke-width="3" stroke-dasharray="92 8" stroke-linecap="round" />
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
              <span class="text-lg font-bold text-emerald-600">92%</span>
            </div>
          </div>
        </div>
        <p class="mt-2 text-center text-xs text-gray-500">All CTRs filed, KYC current</p>
      </div>

      <div class="card">
        <h3 class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">Average Days to Redeem</h3>
        <p class="text-3xl font-bold text-gray-900 dark:text-white text-center mt-4">47</p>
        <p class="text-center text-xs text-gray-500 mt-1">days (industry avg: 55)</p>
        <p class="text-center text-xs text-emerald-600 mt-1">↓ 8 days faster than industry</p>
      </div>

      <div class="card">
        <h3 class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">Default Rate</h3>
        <p class="text-3xl font-bold text-emerald-600 text-center mt-4">4.2%</p>
        <p class="text-center text-xs text-gray-500 mt-1">of total tickets (industry avg: 8%)</p>
        <p class="text-center text-xs text-emerald-600 mt-1">↓ Better than industry average</p>
      </div>
    </div>

    <!-- Print Footer (only visible when printing) -->
    <div class="print-footer">
      <p>Pawnshop — Confidential | Generated {{ new Date().toLocaleDateString('en-PH') }} | Page <span class="print-page-number"></span></p>
    </div>
  </div>
</template>
