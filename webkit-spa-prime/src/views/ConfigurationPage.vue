<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { mockRateSchedule, mockLtvRanges, mockBranchPolicy } from '@/mock/data'

const activeTab = ref<'rates' | 'ltv' | 'policies' | 'hours'>('rates')
const isLoading = ref(false)
const successMessage = ref('')

// Rate Schedule
const rates = ref<any[]>([])
const newRate = ref({ item_category: '', amount_tier_min: 0, amount_tier_max: 0, monthly_rate: 0 })

// LTV Ranges
const ltvRanges = ref<any[]>([])

// Branch Policies
const policy = ref({ ...mockBranchPolicy })

const categories = [
  'JEWELRY_GOLD', 'JEWELRY_SILVER', 'JEWELRY_OTHER',
  'ELECTRONICS_PHONE', 'ELECTRONICS_LAPTOP', 'ELECTRONICS_OTHER',
  'APPLIANCE', 'WATCH', 'BAG', 'MUSICAL_INSTRUMENT', 'OTHER',
]

onMounted(() => {
  rates.value = [...mockRateSchedule]
  ltvRanges.value = [...mockLtvRanges]
})

function savePolicy() {
  successMessage.value = 'Policy saved successfully'
  setTimeout(() => { successMessage.value = '' }, 3000)
}

function addRate() {
  if (!newRate.value.item_category || !newRate.value.monthly_rate) return
  rates.value.push({ rate_schedule_id: 'rs-' + Date.now(), ...newRate.value })
  newRate.value = { item_category: '', amount_tier_min: 0, amount_tier_max: 0, monthly_rate: 0 }
  successMessage.value = 'Rate added'
  setTimeout(() => { successMessage.value = '' }, 3000)
}

// Branch Hours
const branchHours = ref({
  open: '08:00',
  close: '17:00',
  lunch_start: '12:00',
  lunch_end: '13:00',
  operating_days: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
})

const allDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']

function toggleDay(day: string) {
  const idx = branchHours.value.operating_days.indexOf(day)
  if (idx >= 0) {
    branchHours.value.operating_days.splice(idx, 1)
  } else {
    branchHours.value.operating_days.push(day)
  }
}

function saveHours() {
  successMessage.value = 'Branch hours updated. Customers can only book during these hours.'
  setTimeout(() => { successMessage.value = '' }, 3000)
}
</script>

<template>
  <div class="p-6" data-testid="configuration-page">
    <h1 class="mb-6 text-2xl font-bold text-gray-800 dark:text-white">Branch Configuration</h1>

    <div v-if="successMessage" class="mb-4 rounded-md bg-green-50 p-3 text-sm text-green-700">
      {{ successMessage }}
      <button class="ml-2 text-green-900" @click="successMessage = ''">✕</button>
    </div>

    <!-- Tabs -->
    <div class="mb-6 flex gap-1 rounded-lg bg-gray-100 p-1 dark:bg-gray-700">
      <button
        v-for="tab in [{ key: 'rates', label: 'Rate Schedule' }, { key: 'ltv', label: 'LTV Ranges' }, { key: 'policies', label: 'Payment Policies' }, { key: 'hours', label: 'Branch Hours' }]"
        :key="tab.key"
        :data-testid="`config-tab-${tab.key}`"
        :class="activeTab === tab.key ? 'bg-white shadow dark:bg-gray-800' : 'text-gray-500'"
        class="flex-1 rounded-md px-4 py-2 text-sm font-medium transition"
        @click="activeTab = tab.key as any"
      >
        {{ tab.label }}
      </button>
    </div>

    <!-- Rate Schedule Tab -->
    <div v-if="activeTab === 'rates'" data-testid="config-rates-tab" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
      <h2 class="mb-4 text-lg font-semibold">Interest Rate Schedule</h2>
      <p class="mb-4 text-sm text-gray-500">Configure monthly interest rates per item category and loan amount tier.</p>

      <!-- Existing rates -->
      <table v-if="rates.length" class="mb-6 w-full text-left text-sm">
        <thead class="border-b text-xs uppercase text-gray-500">
          <tr>
            <th class="px-3 py-2">Category</th>
            <th class="px-3 py-2">Min Amount</th>
            <th class="px-3 py-2">Max Amount</th>
            <th class="px-3 py-2">Monthly Rate</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="rate in rates" :key="rate.rate_schedule_id" class="border-b">
            <td class="px-3 py-2">{{ rate.item_category }}</td>
            <td class="px-3 py-2">₱{{ Number(rate.amount_tier_min).toLocaleString() }}</td>
            <td class="px-3 py-2">₱{{ Number(rate.amount_tier_max).toLocaleString() }}</td>
            <td class="px-3 py-2">{{ (rate.monthly_rate * 100).toFixed(2) }}%</td>
          </tr>
        </tbody>
      </table>

      <!-- Add new rate -->
      <div class="rounded-md border p-4">
        <h3 class="mb-3 text-sm font-medium">Add New Rate</h3>
        <div class="grid gap-3 md:grid-cols-4">
          <select v-model="newRate.item_category" class="rounded-md border px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            <option value="">Category</option>
            <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
          </select>
          <input v-model.number="newRate.amount_tier_min" type="number" placeholder="Min ₱" class="rounded-md border px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          <input v-model.number="newRate.amount_tier_max" type="number" placeholder="Max ₱" class="rounded-md border px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          <div class="flex gap-2">
            <input v-model.number="newRate.monthly_rate" type="number" step="0.0001" placeholder="Rate (decimal)" class="flex-1 rounded-md border px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            <button class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700" @click="addRate">Add</button>
          </div>
        </div>
      </div>
    </div>

    <!-- LTV Ranges Tab -->
    <div v-if="activeTab === 'ltv'" data-testid="config-ltv-tab" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
      <h2 class="mb-4 text-lg font-semibold">Loan-to-Value Ranges</h2>
      <p class="mb-4 text-sm text-gray-500">Set min/max LTV percentage per item category. Appraisers select within this range.</p>

      <table v-if="ltvRanges.length" class="mb-6 w-full text-left text-sm">
        <thead class="border-b text-xs uppercase text-gray-500">
          <tr><th class="px-3 py-2">Category</th><th class="px-3 py-2">Min LTV%</th><th class="px-3 py-2">Max LTV%</th></tr>
        </thead>
        <tbody>
          <tr v-for="ltv in ltvRanges" :key="ltv.ltv_config_id" class="border-b">
            <td class="px-3 py-2">{{ ltv.item_category }}</td>
            <td class="px-3 py-2">{{ ltv.min_ltv_percent }}%</td>
            <td class="px-3 py-2">{{ ltv.max_ltv_percent }}%</td>
          </tr>
        </tbody>
      </table>
      <p v-else class="text-sm text-gray-500">No LTV ranges configured yet.</p>
    </div>

    <!-- Payment Policies Tab -->
    <div v-if="activeTab === 'policies'" data-testid="config-policies-tab" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
      <h2 class="mb-4 text-lg font-semibold">Payment & Renewal Policies</h2>

      <div class="space-y-4">
        <label class="flex items-center gap-3">
          <input v-model="policy.partial_payment_allowed" type="checkbox" class="h-4 w-4 rounded" />
          <span class="text-sm">Allow partial payments</span>
        </label>

        <label v-if="policy.partial_payment_allowed" class="ml-7 flex items-center gap-3">
          <input v-model="policy.partial_payment_extends_maturity" type="checkbox" class="h-4 w-4 rounded" />
          <span class="text-sm">Partial payment extends maturity date</span>
        </label>

        <div v-if="policy.partial_payment_allowed" class="ml-7">
          <label class="mb-1 block text-sm font-medium">Minimum Partial Payment (₱)</label>
          <input v-model.number="policy.partial_payment_minimum" type="number" class="w-48 rounded-md border px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
        </div>

        <hr class="my-4" />

        <label class="flex items-center gap-3">
          <input v-model="policy.renewal_requires_interest_payment" type="checkbox" class="h-4 w-4 rounded" />
          <span class="text-sm">Renewal requires outstanding interest payment</span>
        </label>

        <label class="flex items-center gap-3">
          <input v-model="policy.renewal_allows_capitalization" type="checkbox" class="h-4 w-4 rounded" />
          <span class="text-sm">Allow interest capitalization on renewal</span>
        </label>
      </div>

      <button
        data-testid="config-save-policy"
        class="mt-6 rounded-md bg-green-600 px-6 py-2 text-white hover:bg-green-700"
        @click="savePolicy"
      >
        Save Policy
      </button>
    </div>

    <!-- Branch Hours Tab -->
    <div v-if="activeTab === 'hours'" data-testid="config-hours-tab" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
      <h2 class="mb-4 text-lg font-semibold">Branch Operating Hours</h2>
      <p class="mb-4 text-sm text-gray-500">Set opening hours. Customers can only book appointments during these times.</p>

      <div class="grid gap-4 md:grid-cols-2 mb-6">
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Opening Time</label>
          <input v-model="branchHours.open" type="time" class="w-full rounded-md border px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Closing Time</label>
          <input v-model="branchHours.close" type="time" class="w-full rounded-md border px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Lunch Break Start</label>
          <input v-model="branchHours.lunch_start" type="time" class="w-full rounded-md border px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Lunch Break End</label>
          <input v-model="branchHours.lunch_end" type="time" class="w-full rounded-md border px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
        </div>
      </div>

      <div class="mb-6">
        <label class="mb-2 block text-sm font-medium text-gray-600 dark:text-gray-300">Operating Days</label>
        <div class="flex gap-2 flex-wrap">
          <button
            v-for="day in allDays"
            :key="day"
            :class="branchHours.operating_days.includes(day) ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600'"
            class="rounded-lg border px-4 py-2 text-sm font-medium transition hover:opacity-80"
            @click="toggleDay(day)"
          >
            {{ day }}
          </button>
        </div>
        <p class="mt-2 text-xs text-gray-400">Click to toggle. Blue = open. Customers cannot book on non-operating days.</p>
      </div>

      <div class="rounded-lg bg-blue-50 dark:bg-blue-950/30 p-4 mb-6 text-sm text-blue-700 dark:text-blue-300">
        <strong>Preview:</strong> Open {{ branchHours.open }} – {{ branchHours.close }} |
        Lunch {{ branchHours.lunch_start }} – {{ branchHours.lunch_end }} |
        Days: {{ branchHours.operating_days.join(', ') || 'None selected' }}
      </div>

      <button class="rounded-md bg-green-600 px-6 py-2 text-white hover:bg-green-700" @click="saveHours">
        Save Hours
      </button>
    </div>
  </div>
</template>
