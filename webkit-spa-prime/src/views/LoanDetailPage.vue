<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useLoanStore } from '@/stores/loan.store'

const route = useRoute()
const router = useRouter()
const loanStore = useLoanStore()

const loan = ref<any>(null)
const redemption = ref<any>(null)
const isLoading = ref(true)

onMounted(() => {
  const loanId = route.params.id as string
  loanStore.getById(loanId)
  setTimeout(() => {
    loan.value = loanStore.currentLoan
    if (loan.value) {
      redemption.value = loanStore.getRedemptionAmount(loanId)
    }
    isLoading.value = false
  }, 300)
})

function goToPayment() {
  router.push(`/payments/${loan.value.loan_id}`)
}
</script>

<template>
  <div class="p-6" data-testid="loan-detail-page">
    <div v-if="isLoading" class="py-12 text-center text-gray-500">Loading loan details...</div>

    <div v-else-if="loan">
      <!-- Header -->
      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
            Pawn Ticket: {{ loan.ticket_number }}
          </h1>
          <p class="text-sm text-gray-500">{{ loan.customer?.full_name }} • {{ loan.branch?.branch_name }}</p>
        </div>
        <div class="flex gap-3">
          <span
            :class="{
              'bg-green-100 text-green-700': loan.status === 'ACTIVE',
              'bg-yellow-100 text-yellow-700': loan.status === 'MATURED',
              'bg-orange-100 text-orange-700': loan.status === 'GRACE',
              'bg-blue-100 text-blue-700': loan.status === 'REDEEMED',
              'bg-purple-100 text-purple-700': loan.status === 'RENEWED',
              'bg-red-100 text-red-700': loan.status === 'FOR_AUCTION' || loan.status === 'AUCTIONED',
            }"
            class="rounded-full px-3 py-1 text-sm font-medium"
          >
            {{ loan.status }}
          </span>
          <button
            v-if="['ACTIVE', 'MATURED', 'GRACE'].includes(loan.status)"
            data-testid="loan-pay-button"
            class="rounded-md bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700"
            @click="goToPayment"
          >
            Process Payment
          </button>
        </div>
      </div>

      <!-- Details Grid -->
      <div class="grid gap-6 lg:grid-cols-2">
        <!-- Item Info -->
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
          <h2 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-200">Item Details</h2>
          <div class="grid gap-2 text-sm">
            <div><span class="font-medium text-gray-500">Description:</span> {{ loan.item_description }}</div>
            <div><span class="font-medium text-gray-500">Category:</span> {{ loan.item_category }}</div>
            <div v-if="loan.item_brand"><span class="font-medium text-gray-500">Brand:</span> {{ loan.item_brand }} {{ loan.item_model }}</div>
            <div v-if="loan.item_karat"><span class="font-medium text-gray-500">Karat:</span> {{ loan.item_karat }}k</div>
            <div v-if="loan.item_weight_grams"><span class="font-medium text-gray-500">Weight:</span> {{ loan.item_weight_grams }}g</div>
            <div><span class="font-medium text-gray-500">Condition:</span> {{ loan.item_condition }}</div>
            <div><span class="font-medium text-gray-500">Appraised Value:</span> ₱{{ Number(loan.appraised_value).toLocaleString() }}</div>
          </div>
        </div>

        <!-- Financial Info -->
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
          <h2 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-200">Financial Details</h2>
          <div class="grid gap-2 text-sm">
            <div><span class="font-medium text-gray-500">Principal:</span> <strong>₱{{ Number(loan.principal_amount).toLocaleString() }}</strong></div>
            <div><span class="font-medium text-gray-500">Monthly Rate:</span> {{ (loan.interest_rate_monthly * 100).toFixed(2) }}%</div>
            <div><span class="font-medium text-gray-500">Service Charge:</span> ₱{{ Number(loan.service_charge).toFixed(2) }}</div>
            <div><span class="font-medium text-gray-500">Effective Annual Rate:</span> {{ (loan.effective_interest_rate * 100).toFixed(2) }}%</div>
            <div><span class="font-medium text-gray-500">Loan Date:</span> {{ loan.loan_date }}</div>
            <div><span class="font-medium text-gray-500">Maturity Date:</span> {{ loan.maturity_date }}</div>
            <div><span class="font-medium text-gray-500">Grace Period:</span> {{ loan.grace_period_days }} days</div>
            <div><span class="font-medium text-gray-500">Expiry Date:</span> {{ loan.expiry_date }}</div>
          </div>
        </div>
      </div>

      <!-- Redemption Amount -->
      <div v-if="redemption && ['ACTIVE', 'MATURED', 'GRACE'].includes(loan.status)" class="mt-6 rounded-lg bg-blue-50 p-6 shadow dark:bg-blue-900/20">
        <h2 class="mb-4 text-lg font-semibold text-blue-800 dark:text-blue-300">Current Redemption Amount</h2>
        <div class="grid grid-cols-2 gap-2 text-sm md:grid-cols-4">
          <div class="rounded-md bg-white p-3 text-center dark:bg-gray-800">
            <div class="text-xs text-gray-500">Principal</div>
            <div class="text-lg font-bold">₱{{ redemption.breakdown.principal.toLocaleString() }}</div>
          </div>
          <div class="rounded-md bg-white p-3 text-center dark:bg-gray-800">
            <div class="text-xs text-gray-500">Regular Interest</div>
            <div class="text-lg font-bold">₱{{ redemption.breakdown.regular_interest.toLocaleString() }}</div>
          </div>
          <div v-if="redemption.breakdown.grace_interest > 0" class="rounded-md bg-white p-3 text-center dark:bg-gray-800">
            <div class="text-xs text-gray-500">Grace Interest</div>
            <div class="text-lg font-bold text-orange-600">₱{{ redemption.breakdown.grace_interest.toLocaleString() }}</div>
          </div>
          <div class="rounded-md bg-blue-600 p-3 text-center text-white">
            <div class="text-xs opacity-80">Total Due</div>
            <div class="text-xl font-bold">₱{{ redemption.breakdown.total_redemption.toLocaleString() }}</div>
          </div>
        </div>
        <p class="mt-2 text-xs text-gray-500">As of {{ redemption.computation_date }}</p>
      </div>

      <!-- Compliance -->
      <div class="mt-6 grid gap-4 md:grid-cols-3">
        <div class="rounded-md border p-3 text-center text-sm" :class="loan.ownership_declared ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50'">
          {{ loan.ownership_declared ? '✅' : '❌' }} Ownership Declared
        </div>
        <div class="rounded-md border p-3 text-center text-sm" :class="loan.tila_disclosure_signed ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50'">
          {{ loan.tila_disclosure_signed ? '✅' : '❌' }} TILA Signed
        </div>
        <div class="rounded-md border border-green-200 bg-green-50 p-3 text-center text-sm">
          ✅ Item Insured (MORNBFI)
        </div>
      </div>

      <!-- Release Tags -->
      <div class="mt-4 card !p-4 bg-gray-50 dark:bg-gray-800">
        <div class="flex items-center gap-6 text-xs text-gray-600 dark:text-gray-400">
          <div class="flex items-center gap-2">
            <i class="pi pi-user text-blue-500 text-[10px]"></i>
            <span><strong>Released by:</strong> Maria Demo (Teller)</span>
          </div>
          <div class="flex items-center gap-2">
            <i class="pi pi-check-circle text-emerald-500 text-[10px]"></i>
            <span><strong>Approved by:</strong> Elena Demo (Branch Manager)</span>
          </div>
          <div class="flex items-center gap-2">
            <i class="pi pi-calendar text-gray-400 text-[10px]"></i>
            <span>{{ loan.loan_date }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
