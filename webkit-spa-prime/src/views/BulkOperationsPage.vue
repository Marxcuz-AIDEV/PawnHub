<script setup lang="ts">
import { ref } from 'vue'

const activeOperation = ref<string | null>(null)
const isProcessing = ref(false)
const result = ref<{ success: boolean; message: string; count: number } | null>(null)

const operations = [
  { key: 'interest_accrual', icon: '📊', title: 'Run Daily Interest Accruals', description: 'Compute interest for all active/grace loans', category: 'Finance' },
  { key: 'status_transition', icon: '🔄', title: 'Auto-Transition Loan Statuses', description: 'Move ACTIVE→MATURED→GRACE based on dates', category: 'Finance' },
  { key: 'kyc_reminders', icon: '📋', title: 'Send KYC Expiry Reminders', description: 'Notify customers with KYC expiring in 30 days', category: 'Compliance' },
  { key: 'sanctions_screening', icon: '🛡️', title: 'Batch Sanctions Re-Screening', description: 'Re-screen all active customers against latest lists', category: 'Compliance' },
  { key: 'grace_notices', icon: '📨', title: 'Generate Grace Period Notices', description: 'Create written notices for all loans in grace period', category: 'Notices' },
  { key: 'surplus_reminders', icon: '💰', title: 'Surplus Claim Reminders', description: 'Notify pawners of unclaimed surplus (9 & 11 month)', category: 'Notices' },
  { key: 'retention_check', icon: '🗂️', title: 'Record Retention Audit', description: 'Check all records against retention schedules', category: 'Compliance' },
  { key: 'reconciliation', icon: '🔍', title: 'Inventory Reconciliation', description: 'Generate variance report: system vs physical count', category: 'Operations' },
]

function runOperation(key: string) {
  activeOperation.value = key
  isProcessing.value = true
  result.value = null

  // Simulate processing
  setTimeout(() => {
    const counts: Record<string, number> = {
      interest_accrual: 4,
      status_transition: 2,
      kyc_reminders: 1,
      sanctions_screening: 4,
      grace_notices: 1,
      surplus_reminders: 0,
      retention_check: 170,
      reconciliation: 3,
    }

    result.value = {
      success: true,
      message: `Operation completed successfully`,
      count: counts[key] || 0,
    }
    isProcessing.value = false
  }, 2000)
}

function getResultMessage(key: string): string {
  const messages: Record<string, string> = {
    interest_accrual: 'loans processed for interest accrual',
    status_transition: 'loans transitioned to new status',
    kyc_reminders: 'customers notified of expiring KYC',
    sanctions_screening: 'customers re-screened against sanctions lists',
    grace_notices: 'grace period notices generated',
    surplus_reminders: 'surplus claim reminders sent',
    retention_check: 'records verified for retention compliance',
    reconciliation: 'items in inventory verified',
  }
  return messages[key] || 'records processed'
}
</script>

<template>
  <div class="p-6">
    <div class="page-header">
      <div>
        <h1 class="page-title">Bulk Operations</h1>
        <p class="page-subtitle">Run batch processes for compliance, finance, and operations</p>
      </div>
    </div>

    <!-- Result Banner -->
    <div v-if="result" class="mb-6 flex items-center gap-3 rounded-xl border px-5 py-4 animate-fade-in" :class="result.success ? 'border-emerald-200 bg-emerald-50' : 'border-red-200 bg-red-50'">
      <span class="text-xl">{{ result.success ? '✅' : '❌' }}</span>
      <div class="flex-1">
        <p class="text-sm font-semibold" :class="result.success ? 'text-emerald-700' : 'text-red-700'">{{ result.message }}</p>
        <p class="text-xs text-gray-600">{{ result.count }} {{ getResultMessage(activeOperation!) }}</p>
      </div>
      <button class="text-gray-400 hover:text-gray-600" @click="result = null"><i class="pi pi-times"></i></button>
    </div>

    <!-- Operations Grid -->
    <div class="grid gap-4 md:grid-cols-2">
      <div
        v-for="op in operations"
        :key="op.key"
        class="card !p-5 flex items-start gap-4 group hover:border-blue-200 transition cursor-pointer"
        @click="runOperation(op.key)"
      >
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-50 text-xl group-hover:bg-blue-50 transition">
          {{ op.icon }}
        </div>
        <div class="flex-1 min-w-0">
          <div class="flex items-center justify-between">
            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ op.title }}</p>
            <span class="badge badge-neutral text-[9px]">{{ op.category }}</span>
          </div>
          <p class="mt-0.5 text-xs text-gray-500">{{ op.description }}</p>
        </div>
        <div class="self-center">
          <span v-if="isProcessing && activeOperation === op.key" class="text-xs text-blue-600 animate-pulse font-medium">Running...</span>
          <i v-else class="pi pi-play text-gray-300 group-hover:text-blue-500 transition"></i>
        </div>
      </div>
    </div>

    <!-- Schedule Info -->
    <div class="mt-8 card !p-5">
      <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Automated Schedule</h3>
      <div class="grid gap-2 md:grid-cols-2 text-xs">
        <div class="flex items-center gap-2 text-gray-600"><i class="pi pi-clock text-gray-400"></i> Interest Accruals: <strong>Daily at 12:00 AM</strong></div>
        <div class="flex items-center gap-2 text-gray-600"><i class="pi pi-clock text-gray-400"></i> Status Transitions: <strong>Daily at 12:05 AM</strong></div>
        <div class="flex items-center gap-2 text-gray-600"><i class="pi pi-clock text-gray-400"></i> KYC Reminders: <strong>Daily at 8:00 AM</strong></div>
        <div class="flex items-center gap-2 text-gray-600"><i class="pi pi-clock text-gray-400"></i> Sanctions Re-Screening: <strong>Weekly (Monday 6:00 AM)</strong></div>
        <div class="flex items-center gap-2 text-gray-600"><i class="pi pi-clock text-gray-400"></i> Retention Audit: <strong>Monthly (1st, 2:00 AM)</strong></div>
        <div class="flex items-center gap-2 text-gray-600"><i class="pi pi-clock text-gray-400"></i> Surplus Reminders: <strong>Daily at 9:00 AM</strong></div>
      </div>
      <p class="mt-3 text-[10px] text-gray-400">Jobs run automatically via Laravel Scheduler. Manual execution above is for on-demand processing or re-runs.</p>
    </div>
  </div>
</template>
