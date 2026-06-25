<script setup lang="ts">
import { ref } from 'vue'
import { computeRedemption } from '@/mock/data'

const loans = ref([
  { loan_id: 'loan-001', ticket_number: 'MNL-2026-000001', item_description: '18k Gold Necklace with pendant, 15.5g', principal_amount: 15000, interest_rate_monthly: 0.03, loan_date: '2026-06-01', maturity_date: '2026-09-01', status: 'ACTIVE' },
  { loan_id: 'loan-004', ticket_number: 'MNL-2026-000004', item_description: 'Rolex Submariner Date, Ref. 126610LN', principal_amount: 50000, interest_rate_monthly: 0.025, loan_date: '2026-01-20', maturity_date: '2026-04-20', status: 'GRACE' },
])

const selectedLoan = ref<any>(null)
const redemption = ref<any>(null)
const showRedeemModal = ref(false)

function selectLoan(loan: any) {
  selectedLoan.value = loan
  redemption.value = computeRedemption(loan)
}

function requestRedemption() {
  showRedeemModal.value = true
}

function confirmRedemption() {
  showRedeemModal.value = false
  alert('Redemption request submitted! Please visit the branch with your pawn ticket and payment.')
}
</script>

<template>
  <div class="p-6">
    <div class="page-header">
      <div>
        <h1 class="page-title">My Pawn Tickets</h1>
        <p class="page-subtitle">Track your active pawn transactions and redemption amounts</p>
      </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
      <!-- Loan Cards -->
      <div class="lg:col-span-1 space-y-3">
        <div
          v-for="loan in loans"
          :key="loan.loan_id"
          :class="selectedLoan?.loan_id === loan.loan_id ? 'border-blue-500 ring-2 ring-blue-500/20' : 'border-gray-100 hover:border-gray-200'"
          class="card cursor-pointer !p-4 transition"
          @click="selectLoan(loan)"
        >
          <div class="flex items-center justify-between mb-2">
            <span class="font-mono text-xs font-medium">{{ loan.ticket_number }}</span>
            <span :class="loan.status === 'ACTIVE' ? 'badge-success' : loan.status === 'GRACE' ? 'badge-warning' : 'badge-neutral'" class="badge text-[10px]">{{ loan.status }}</span>
          </div>
          <p class="text-sm text-gray-700 dark:text-gray-300 truncate">{{ loan.item_description }}</p>
          <p class="mt-1 text-xs text-gray-500">Principal: <strong>₱{{ loan.principal_amount.toLocaleString() }}</strong></p>
        </div>
      </div>

      <!-- Redemption Details -->
      <div class="lg:col-span-2">
        <div v-if="!selectedLoan" class="card flex items-center justify-center py-16 text-gray-400">
          <div class="text-center">
            <i class="pi pi-arrow-left text-2xl mb-2"></i>
            <p class="text-sm">Select a loan to see redemption details</p>
          </div>
        </div>

        <div v-else class="space-y-4">
          <!-- Redemption Amount Card -->
          <div class="card !p-0 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-5 text-white">
              <p class="text-xs font-medium text-blue-200">Total Redemption Amount (as of today)</p>
              <p class="mt-1 text-3xl font-bold">₱{{ redemption?.breakdown.total_redemption.toLocaleString() }}</p>
              <p class="mt-1 text-xs text-blue-200">{{ redemption?.computation_date }}</p>
            </div>
            <div class="grid grid-cols-2 gap-px bg-gray-100 dark:bg-gray-800 md:grid-cols-4">
              <div class="bg-white p-4 text-center dark:bg-gray-900">
                <p class="text-[10px] font-medium text-gray-500">Principal</p>
                <p class="mt-0.5 text-sm font-bold">₱{{ redemption?.breakdown.principal.toLocaleString() }}</p>
              </div>
              <div class="bg-white p-4 text-center dark:bg-gray-900">
                <p class="text-[10px] font-medium text-gray-500">Interest</p>
                <p class="mt-0.5 text-sm font-bold">₱{{ redemption?.breakdown.regular_interest.toLocaleString() }}</p>
              </div>
              <div class="bg-white p-4 text-center dark:bg-gray-900">
                <p class="text-[10px] font-medium text-gray-500">Grace Interest</p>
                <p class="mt-0.5 text-sm font-bold text-amber-600">₱{{ redemption?.breakdown.grace_interest.toLocaleString() }}</p>
              </div>
              <div class="bg-white p-4 text-center dark:bg-gray-900">
                <p class="text-[10px] font-medium text-gray-500">Damages</p>
                <p class="mt-0.5 text-sm font-bold text-red-600">₱{{ redemption?.breakdown.liquidated_damages.toLocaleString() }}</p>
              </div>
            </div>
          </div>

          <!-- Loan Info -->
          <div class="card">
            <h3 class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">Contract Details</h3>
            <div class="grid gap-2 text-sm md:grid-cols-2">
              <div><span class="text-gray-500">Item:</span> <span class="font-medium">{{ selectedLoan.item_description }}</span></div>
              <div><span class="text-gray-500">Monthly Rate:</span> <span class="font-medium">{{ (selectedLoan.interest_rate_monthly * 100).toFixed(1) }}%</span></div>
              <div><span class="text-gray-500">Loan Date:</span> <span class="font-medium">{{ selectedLoan.loan_date }}</span></div>
              <div><span class="text-gray-500">Maturity:</span> <span class="font-medium">{{ selectedLoan.maturity_date }}</span></div>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex gap-3">
            <button class="btn-primary flex-1" @click="requestRedemption">
              <i class="pi pi-check-circle text-xs"></i> Request Redemption
            </button>
            <button class="btn-secondary flex-1">
              <i class="pi pi-refresh text-xs"></i> Request Renewal
            </button>
          </div>

          <p class="text-[10px] text-gray-400 text-center">Redemption amount updates daily. Final amount confirmed at branch upon payment.</p>
        </div>
      </div>
    </div>

    <!-- Redeem Modal -->
    <div v-if="showRedeemModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
      <div class="card max-w-md w-full p-8 animate-slide-up">
        <h2 class="text-lg font-bold text-gray-900 mb-2">Confirm Redemption Request</h2>
        <p class="text-sm text-gray-500 mb-4">You'll need to visit the branch with:</p>
        <ul class="space-y-2 text-sm text-gray-700 mb-6">
          <li class="flex items-center gap-2"><i class="pi pi-check text-emerald-500 text-xs"></i> Your pawn ticket</li>
          <li class="flex items-center gap-2"><i class="pi pi-check text-emerald-500 text-xs"></i> Valid government ID</li>
          <li class="flex items-center gap-2"><i class="pi pi-check text-emerald-500 text-xs"></i> Payment of ₱{{ redemption?.breakdown.total_redemption.toLocaleString() }}</li>
        </ul>
        <div class="flex gap-3">
          <button class="btn-primary flex-1" @click="confirmRedemption">Confirm</button>
          <button class="btn-secondary flex-1" @click="showRedeemModal = false">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>
