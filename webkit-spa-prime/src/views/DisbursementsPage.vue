<script setup lang="ts">
import { ref, computed } from 'vue'

interface Disbursement {
  id: string
  ticket_number: string
  customer_name: string
  amount: number
  method: 'CASH' | 'BANK_TRANSFER'
  bank_name?: string
  account_name?: string
  account_number?: string
  status: 'PENDING' | 'PROCESSING' | 'COMPLETED' | 'FAILED'
  created_at: string
  processed_at?: string
}

const disbursements = ref<Disbursement[]>([
  { id: 'dis-001', ticket_number: 'MNL-2026-000001', customer_name: 'Juan Santos Dela Cruz', amount: 15000, method: 'CASH', status: 'COMPLETED', created_at: '2026-06-01T10:30:00Z', processed_at: '2026-06-01T10:35:00Z' },
  { id: 'dis-002', ticket_number: 'MNL-2026-000002', customer_name: 'Maria Garcia', amount: 25000, method: 'BANK_TRANSFER', bank_name: 'BDO Unibank', account_name: 'Maria Garcia', account_number: '****5678', status: 'COMPLETED', created_at: '2026-04-15T14:00:00Z', processed_at: '2026-04-16T09:00:00Z' },
  { id: 'dis-003', ticket_number: 'MNL-2026-000004', customer_name: 'Ana Lim Reyes', amount: 50000, method: 'BANK_TRANSFER', bank_name: 'BPI', account_name: 'Ana Lim Reyes', account_number: '****9012', status: 'PENDING', created_at: '2026-06-23T08:00:00Z' },
  { id: 'dis-004', ticket_number: 'MNL-2026-000005', customer_name: 'Roberto Villanueva', amount: 12000, method: 'BANK_TRANSFER', bank_name: 'Metrobank', account_name: 'Roberto S Villanueva', account_number: '****3456', status: 'PENDING', created_at: '2026-06-23T09:15:00Z' },
])

const statusFilter = ref('')
const successMsg = ref('')

const filteredDisbursements = computed(() => {
  if (!statusFilter.value) return disbursements.value
  return disbursements.value.filter((d) => d.status === statusFilter.value)
})

const pendingTransfers = computed(() => disbursements.value.filter((d) => d.status === 'PENDING' && d.method === 'BANK_TRANSFER'))
const totalPendingAmount = computed(() => pendingTransfers.value.reduce((sum, d) => sum + d.amount, 0))

function processTransfer(id: string) {
  const d = disbursements.value.find((x) => x.id === id)
  if (d) {
    d.status = 'PROCESSING'
    setTimeout(() => {
      d.status = 'COMPLETED'
      d.processed_at = new Date().toISOString()
      successMsg.value = `₱${d.amount.toLocaleString()} transferred to ${d.customer_name} (${d.bank_name})`
      setTimeout(() => { successMsg.value = '' }, 4000)
    }, 2000)
  }
}

function processAllPending() {
  if (!confirm(`Process all ${pendingTransfers.value.length} pending transfers (₱${totalPendingAmount.value.toLocaleString()})?`)) return
  pendingTransfers.value.forEach((d) => {
    d.status = 'PROCESSING'
  })
  setTimeout(() => {
    disbursements.value.filter((d) => d.status === 'PROCESSING').forEach((d) => {
      d.status = 'COMPLETED'
      d.processed_at = new Date().toISOString()
    })
    successMsg.value = `All pending transfers processed successfully`
    setTimeout(() => { successMsg.value = '' }, 4000)
  }, 3000)
}

function getStatusBadge(status: string): string {
  return { PENDING: 'badge-warning', PROCESSING: 'badge-info', COMPLETED: 'badge-success', FAILED: 'badge-danger' }[status] || 'badge-neutral'
}
</script>

<template>
  <div class="p-6" data-testid="disbursements-page">
    <div class="page-header">
      <div>
        <h1 class="page-title">Disbursements & Bank Transfers</h1>
        <p class="page-subtitle">Manage loan proceeds disbursement to customers</p>
      </div>
      <button v-if="pendingTransfers.length > 0" class="btn-primary" @click="processAllPending">
        <i class="pi pi-send text-xs"></i>
        Process All ({{ pendingTransfers.length }}) — ₱{{ totalPendingAmount.toLocaleString() }}
      </button>
    </div>

    <!-- Success -->
    <div v-if="successMsg" class="mb-4 flex items-center gap-2 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 ring-1 ring-inset ring-emerald-200 animate-fade-in">
      <i class="pi pi-check-circle"></i> {{ successMsg }}
    </div>

    <!-- Summary Cards -->
    <div class="mb-6 grid gap-4 md:grid-cols-4">
      <div class="stat-card">
        <span class="stat-card-label">Pending Transfers</span>
        <span class="stat-card-value text-amber-600">{{ pendingTransfers.length }}</span>
      </div>
      <div class="stat-card">
        <span class="stat-card-label">Pending Amount</span>
        <span class="stat-card-value text-amber-600">₱{{ totalPendingAmount.toLocaleString() }}</span>
      </div>
      <div class="stat-card">
        <span class="stat-card-label">Completed Today</span>
        <span class="stat-card-value text-emerald-600">{{ disbursements.filter(d => d.status === 'COMPLETED').length }}</span>
      </div>
      <div class="stat-card">
        <span class="stat-card-label">Total Disbursed</span>
        <span class="stat-card-value">₱{{ disbursements.filter(d => d.status === 'COMPLETED').reduce((s, d) => s + d.amount, 0).toLocaleString() }}</span>
      </div>
    </div>

    <!-- Filter -->
    <div class="mb-4">
      <select v-model="statusFilter" class="select max-w-[200px]">
        <option value="">All Status</option>
        <option value="PENDING">Pending</option>
        <option value="PROCESSING">Processing</option>
        <option value="COMPLETED">Completed</option>
      </select>
    </div>

    <!-- Table -->
    <div class="table-container">
      <table class="w-full text-left">
        <thead>
          <tr>
            <th class="table-header">Customer</th>
            <th class="table-header">Ticket</th>
            <th class="table-header">Amount</th>
            <th class="table-header">Method</th>
            <th class="table-header">Bank Details</th>
            <th class="table-header">Status</th>
            <th class="table-header text-right">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="d in filteredDisbursements" :key="d.id" class="table-row">
            <td class="table-cell font-medium text-gray-900 dark:text-white">{{ d.customer_name }}</td>
            <td class="table-cell font-mono text-xs">{{ d.ticket_number }}</td>
            <td class="table-cell font-semibold">₱{{ d.amount.toLocaleString() }}</td>
            <td class="table-cell">
              <span :class="d.method === 'BANK_TRANSFER' ? 'badge-info' : 'badge-neutral'" class="badge">
                {{ d.method === 'BANK_TRANSFER' ? '🏦 Bank' : '💵 Cash' }}
              </span>
            </td>
            <td class="table-cell text-xs text-gray-500">
              <span v-if="d.bank_name">{{ d.bank_name }}<br>{{ d.account_name }} ({{ d.account_number }})</span>
              <span v-else class="text-gray-400">—</span>
            </td>
            <td class="table-cell"><span :class="getStatusBadge(d.status)" class="badge">{{ d.status }}</span></td>
            <td class="table-cell text-right">
              <button
                v-if="d.status === 'PENDING' && d.method === 'BANK_TRANSFER'"
                class="btn-primary !py-1.5 !px-3 !text-xs"
                @click="processTransfer(d.id)"
              >
                <i class="pi pi-send text-[10px]"></i> Transfer
              </button>
              <span v-else-if="d.status === 'PROCESSING'" class="text-xs text-blue-600 animate-pulse">Processing...</span>
              <span v-else-if="d.status === 'COMPLETED'" class="text-xs text-gray-400">{{ d.processed_at ? new Date(d.processed_at).toLocaleDateString() : '' }}</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
