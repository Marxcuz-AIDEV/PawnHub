<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useLoanStore } from '@/stores/loan.store'

const route = useRoute()
const router = useRouter()
const loanStore = useLoanStore()

const loanId = ref((route.params.loanId as string) || '')
const ticketSearch = ref('')
const loan = ref<any>(null)
const redemption = ref<any>(null)
const isLoading = ref(false)
const paymentType = ref<'REDEMPTION' | 'RENEWAL' | 'PARTIAL'>('REDEMPTION')
const error = ref<string | null>(null)
const success = ref(false)
const overpaymentWarning = ref<string | null>(null)

const form = ref({
  amount_paid: 0,
  payment_method: 'CASH',
  reference_number: '',
  pawn_ticket_presented: true,
})

const paymentMethods = ['CASH', 'CHECK', 'BANK_TRANSFER', 'GCASH', 'MAYA']

function searchByTicket() {
  if (!ticketSearch.value) return
  isLoading.value = true
  error.value = null
  const found = loanStore.getByTicket(ticketSearch.value)
  if (found) {
    loan.value = found
    loanId.value = found.loan_id
    loadRedemptionAmount()
  } else {
    error.value = 'Loan not found. Try: MNL-2026-000001'
  }
  isLoading.value = false
}

function loadRedemptionAmount() {
  if (!loanId.value) return
  redemption.value = loanStore.getRedemptionAmount(loanId.value)
  if (redemption.value) {
    form.value.amount_paid = redemption.value.breakdown.total_redemption
  }
}

function processPayment() {
  isLoading.value = true
  error.value = null
  overpaymentWarning.value = null

  setTimeout(() => {
    if (redemption.value && form.value.amount_paid > redemption.value.breakdown.total_redemption) {
      const over = (form.value.amount_paid - redemption.value.breakdown.total_redemption).toFixed(2)
      overpaymentWarning.value = `Overpayment of ₱${over} detected (solutio indebiti).`
    }
    success.value = true
    isLoading.value = false
  }, 800)
}

onMounted(() => {
  if (loanId.value) {
    loanStore.getById(loanId.value)
    setTimeout(() => {
      loan.value = loanStore.currentLoan
      if (loan.value) loadRedemptionAmount()
    }, 300)
  }
})
</script>

<template>
  <div class="p-6" data-testid="payment-page">
    <h1 class="mb-6 text-2xl font-bold text-gray-800 dark:text-white">Payment Processing</h1>

    <!-- Success State -->
    <div v-if="success" class="mx-auto max-w-lg text-center" data-testid="payment-success">
      <div class="mb-4 text-6xl">✅</div>
      <h2 class="mb-2 text-xl font-bold text-green-700">Payment Processed Successfully</h2>
      <div v-if="overpaymentWarning" class="mt-4 rounded-md bg-yellow-50 p-4 text-sm text-yellow-700">
        ⚠️ {{ overpaymentWarning }}
      </div>
      <button class="mt-6 rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700" @click="router.push('/loans')">Back to Loans</button>
    </div>

    <!-- Payment Form -->
    <div v-else class="mx-auto max-w-2xl">
      <!-- Loan Search -->
      <div class="mb-6 rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h2 class="mb-4 text-lg font-semibold">Find Loan</h2>
        <div class="flex gap-3">
          <input
            v-model="ticketSearch"
            type="text"
            data-testid="payment-ticket-search"
            placeholder="Enter pawn ticket (e.g. MNL-2026-000001)..."
            class="flex-1 rounded-md border px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            @keydown.enter="searchByTicket"
          />
          <button
            data-testid="payment-search-button"
            class="rounded-md bg-gray-600 px-4 py-2 text-white hover:bg-gray-700"
            @click="searchByTicket"
          >
            Search
          </button>
        </div>
        <div v-if="error && !loan" class="mt-3 rounded-md bg-red-50 p-2 text-sm text-red-600">{{ error }}</div>
      </div>

      <!-- Loan Details + Redemption Breakdown -->
      <div v-if="loan && redemption" class="mb-6 rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h2 class="mb-4 text-lg font-semibold">Loan Details</h2>
        <div class="grid gap-2 text-sm md:grid-cols-2">
          <div><span class="font-medium text-gray-500">Ticket:</span> {{ loan.ticket_number }}</div>
          <div><span class="font-medium text-gray-500">Status:</span> {{ loan.status }}</div>
          <div><span class="font-medium text-gray-500">Customer:</span> {{ loan.customer?.full_name }}</div>
          <div><span class="font-medium text-gray-500">Principal:</span> ₱{{ Number(loan.principal_amount).toLocaleString() }}</div>
          <div><span class="font-medium text-gray-500">Item:</span> {{ loan.item_description }}</div>
        </div>

        <div class="mt-4 rounded-md bg-blue-50 p-4 dark:bg-blue-900/20">
          <h3 class="text-sm font-medium text-blue-700 dark:text-blue-300">Redemption Breakdown (as of today)</h3>
          <div class="mt-2 grid grid-cols-2 gap-1 text-sm">
            <div>Principal:</div><div class="text-right">₱{{ redemption.breakdown.principal.toLocaleString() }}</div>
            <div>Regular Interest:</div><div class="text-right">₱{{ redemption.breakdown.regular_interest.toLocaleString() }}</div>
            <div v-if="redemption.breakdown.grace_interest > 0">Grace Interest:</div>
            <div v-if="redemption.breakdown.grace_interest > 0" class="text-right">₱{{ redemption.breakdown.grace_interest.toLocaleString() }}</div>
            <div v-if="redemption.breakdown.liquidated_damages > 0">Liquidated Damages:</div>
            <div v-if="redemption.breakdown.liquidated_damages > 0" class="text-right">₱{{ redemption.breakdown.liquidated_damages.toLocaleString() }}</div>
            <div class="border-t pt-1 font-bold">Total Due:</div>
            <div class="border-t pt-1 text-right font-bold text-blue-700 dark:text-blue-300">₱{{ redemption.breakdown.total_redemption.toLocaleString() }}</div>
          </div>
        </div>
      </div>

      <!-- Payment Form -->
      <div v-if="loan" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h2 class="mb-4 text-lg font-semibold">Process Payment</h2>

        <div class="mb-4">
          <label class="mb-1 block text-sm font-medium">Payment Type</label>
          <select v-model="paymentType" data-testid="payment-type" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            <option value="REDEMPTION">Full Redemption</option>
            <option value="PARTIAL">Partial Payment</option>
            <option value="RENEWAL">Renewal</option>
          </select>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-medium">Amount (₱) *</label>
            <input v-model.number="form.amount_paid" type="number" step="0.01" data-testid="payment-amount" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium">Payment Method *</label>
            <select v-model="form.payment_method" data-testid="payment-method" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
              <option v-for="m in paymentMethods" :key="m" :value="m">{{ m }}</option>
            </select>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium">Reference Number</label>
            <input v-model="form.reference_number" type="text" data-testid="payment-reference" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
          <div class="flex items-end">
            <label class="flex items-center gap-2">
              <input v-model="form.pawn_ticket_presented" type="checkbox" data-testid="payment-ticket-check" class="h-4 w-4 rounded" />
              <span class="text-sm">Pawn ticket presented</span>
            </label>
          </div>
        </div>

        <div class="mt-6">
          <button
            :disabled="isLoading || !form.amount_paid"
            data-testid="payment-submit"
            class="w-full rounded-md bg-green-600 px-6 py-3 text-lg font-medium text-white hover:bg-green-700 disabled:opacity-50"
            @click="processPayment"
          >
            {{ isLoading ? 'Processing...' : `Process ${paymentType} — ₱${form.amount_paid.toLocaleString()}` }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
