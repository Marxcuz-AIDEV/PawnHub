<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'
import { useLoanStore } from '@/stores/loan.store'
import { ITEM_CATEGORIES, ITEM_CONDITIONS } from '@/typings/loan.types'
import { mockCustomers } from '@/mock/data'
import type { RateResult } from '@/typings/loan.types'

const router = useRouter()
const authStore = useAuthStore()
const loanStore = useLoanStore()

const availableCustomers = computed(() => mockCustomers.filter((c) => c.kyc_verified && c.sanctions_status === 'CLEAR'))

const step = ref(1)
const totalSteps = 5
const isSubmitting = ref(false)
const ctrWarning = ref(false)
const rateResult = ref<RateResult | null>(null)

// Step 1: Item Appraisal
const appraisal = ref({
  item_description: '',
  item_category: '',
  item_serial_number: '',
  item_karat: null as number | null,
  item_weight_grams: null as number | null,
  item_brand: '',
  item_model: '',
  item_condition: '',
  item_photo_path: 'photo_uploaded.jpg', // Simplified for now
  assay_result: '',
  appraised_value: 0,
  damage_remarks: '',
})

// Step 2: Loan Terms
const terms = ref({
  principal_amount: 0,
  interest_rate_monthly: 0,
  loan_date: new Date().toISOString().split('T')[0],
  maturity_date: '',
  grace_period_days: 90,
  is_fast_obsolescence: false,
  storage_location: '',
})

// Step 3: Ownership Declaration
const ownershipDeclared = ref(false)

// Customer selection
const customerId = ref('')
const appraiserIds = ref('')

const isJewelry = computed(() => appraisal.value.item_category.startsWith('JEWELRY'))
const isFastObs = computed(() => {
  const cat = ITEM_CATEGORIES.find((c) => c.value === appraisal.value.item_category)
  return cat?.fastObsolescence ?? false
})

const serviceCharge = computed(() => {
  return Math.min(terms.value.principal_amount * 0.01, 5.00)
})

// Auto-fetch rate when category and amount change
watch([() => appraisal.value.item_category, () => terms.value.principal_amount], () => {
  if (appraisal.value.item_category && terms.value.principal_amount > 0 && authStore.user) {
    rateResult.value = loanStore.getApplicableRate(
      authStore.user.branch_id,
      appraisal.value.item_category,
      terms.value.principal_amount
    )
    if (rateResult.value?.monthly_rate) {
      terms.value.interest_rate_monthly = rateResult.value.monthly_rate
    }
  }
})

watch(() => isFastObs.value, (val) => {
  terms.value.is_fast_obsolescence = val
  if (val && terms.value.grace_period_days > 90) {
    terms.value.grace_period_days = 30
  }
})

// CTR check
watch(() => terms.value.principal_amount, (val) => {
  ctrWarning.value = val >= 500000
})

function nextStep() { if (step.value < totalSteps) step.value++ }
function prevStep() { if (step.value > 1) step.value-- }

async function handleSubmit() {
  isSubmitting.value = true

  const result = await loanStore.create({
    customer_id: customerId.value,
    branch_id: authStore.user?.branch_id,
    appraiser_id: appraiserIds.value || authStore.user?.employee_id,
    ...appraisal.value,
    ...terms.value,
    ownership_declared: ownershipDeclared.value,
    service_charge: serviceCharge.value,
  })

  if (result.success && result.loan) {
    if (result.ctr_triggered) {
      alert('⚠️ CTR Required: Transaction exceeds ₱500,000. CTR must be filed within 5 working days.')
    }
    router.push(`/loans/${result.loan.loan_id}`)
  }

  isSubmitting.value = false
}
</script>

<template>
  <div class="p-6" data-testid="loan-create-page">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">New Pawn Transaction</h1>
      <p class="text-sm text-gray-500">Step {{ step }} of {{ totalSteps }}: {{ ['Item Appraisal', 'Pawn Terms', 'Ownership Declaration', 'TILA Review', 'Confirm & Release'][step - 1] }}</p>
    </div>

    <!-- Progress -->
    <div class="mb-8 flex gap-1">
      <div v-for="s in totalSteps" :key="s" :class="s <= step ? 'bg-blue-600' : 'bg-gray-200'" class="h-1.5 flex-1 rounded"></div>
    </div>

    <div class="mx-auto max-w-3xl rounded-lg bg-white p-8 shadow dark:bg-gray-800">

      <!-- Step 1: Appraisal -->
      <div v-if="step === 1" data-testid="loan-step-appraisal">
        <h2 class="mb-4 text-lg font-semibold">Item Appraisal</h2>

        <div class="mb-4">
          <label class="mb-1 block text-sm font-medium">Customer *</label>
          <select v-model="customerId" data-testid="loan-customer-id" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required>
            <option value="" disabled>Select customer</option>
            <option v-for="c in availableCustomers" :key="c.customer_id" :value="c.customer_id">
              {{ c.full_name }} ({{ c.contact_number }})
            </option>
          </select>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-medium">Item Category *</label>
            <select v-model="appraisal.item_category" data-testid="loan-item-category" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
              <option value="" disabled>Select category</option>
              <option v-for="cat in ITEM_CATEGORIES" :key="cat.value" :value="cat.value">{{ cat.label }}</option>
            </select>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium">Condition</label>
            <select v-model="appraisal.item_condition" data-testid="loan-item-condition" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
              <option value="">Select</option>
              <option v-for="c in ITEM_CONDITIONS" :key="c.value" :value="c.value">{{ c.label }}</option>
            </select>
          </div>
        </div>

        <div class="mt-4">
          <label class="mb-1 block text-sm font-medium">Item Description *</label>
          <textarea v-model="appraisal.item_description" data-testid="loan-item-desc" rows="2" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required></textarea>
        </div>

        <!-- Jewelry-specific fields -->
        <div v-if="isJewelry" class="mt-4 grid gap-4 md:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-medium">Karat</label>
            <input v-model.number="appraisal.item_karat" type="number" step="0.01" data-testid="loan-item-karat" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium">Weight (grams)</label>
            <input v-model.number="appraisal.item_weight_grams" type="number" step="0.001" data-testid="loan-item-weight" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
        </div>

        <!-- Brand / Model / Serial / Condition -->
        <div class="mt-4 grid gap-4 md:grid-cols-2">
          <div>
            <label class="input-label">Brand (if applicable)</label>
            <input v-model="appraisal.item_brand" class="input" placeholder="e.g., Samsung, Rolex, Louis Vuitton, N/A" />
          </div>
          <div>
            <label class="input-label">Model</label>
            <input v-model="appraisal.item_model" class="input" placeholder="e.g., Galaxy S24, Submariner" />
          </div>
          <div>
            <label class="input-label">Serial / IMEI Number</label>
            <input v-model="appraisal.item_serial_number" class="input" placeholder="If applicable" />
          </div>
          <div>
            <label class="input-label">Condition *</label>
            <select v-model="appraisal.item_condition" class="select">
              <option value="" disabled>Select condition</option>
              <option v-for="c in ITEM_CONDITIONS" :key="c.value" :value="c.value">{{ c.label }}</option>
            </select>
          </div>
        </div>

        <!-- Damage Remarks -->
        <div class="mt-4">
          <label class="input-label">Damage / Dents / Remarks</label>
          <textarea v-model="appraisal.damage_remarks" class="input" rows="2" placeholder="Scratches, dents, missing parts, discoloration. Leave blank if none."></textarea>
        </div>

        <!-- Supporting Documents -->
        <div class="mt-4">
          <label class="input-label">Supporting Documents</label>
          <input type="file" multiple accept="image/*,.pdf" class="input text-sm" />
          <p class="mt-1 text-[10px] text-gray-400">Purchase receipts, warranty cards, certificates, appraisal reports (optional but helps valuation)</p>
        </div>

        <!-- Customer Info from Account (if selected) -->
        <div v-if="customerId" class="mt-4 rounded-lg bg-blue-50 dark:bg-blue-950/30 p-4">
          <h4 class="text-xs font-semibold text-blue-700 dark:text-blue-400 mb-2">Customer Registration Info (from account)</h4>
          <div class="grid grid-cols-2 gap-1 text-xs text-gray-600 dark:text-gray-400">
            <div>Name: <strong>{{ availableCustomers.find(c => c.customer_id === customerId)?.full_name || '—' }}</strong></div>
            <div>Contact: <strong>{{ availableCustomers.find(c => c.customer_id === customerId)?.contact_number || '—' }}</strong></div>
            <div>KYC: <strong class="text-emerald-600">Verified</strong></div>
            <div>Sanctions: <strong class="text-emerald-600">Clear</strong></div>
          </div>
        </div>

        <div class="mt-4">
          <label class="mb-1 block text-sm font-medium">Appraised Value (₱) *</label>
          <input v-model.number="appraisal.appraised_value" type="number" step="0.01" data-testid="loan-appraised-value" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required />
        </div>

        <div class="mt-6 flex justify-end">
          <button data-testid="loan-next-1" class="rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700" @click="nextStep">Next: Loan Terms</button>
        </div>
      </div>

      <!-- Step 2: Loan Terms -->
      <div v-if="step === 2" data-testid="loan-step-terms">
        <h2 class="mb-4 text-lg font-semibold">Loan Terms</h2>

        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-medium">Principal Amount (₱) *</label>
            <input v-model.number="terms.principal_amount" type="number" step="0.01" data-testid="loan-principal" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium">Monthly Interest Rate</label>
            <input v-model.number="terms.interest_rate_monthly" type="number" step="0.0001" data-testid="loan-rate" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" readonly />
            <p class="mt-1 text-xs text-gray-500">Auto-selected from rate schedule</p>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium">Loan Date *</label>
            <input v-model="terms.loan_date" type="date" data-testid="loan-date" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium">Maturity Date *</label>
            <input v-model="terms.maturity_date" type="date" data-testid="loan-maturity" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium">Grace Period (days)</label>
            <input v-model.number="terms.grace_period_days" type="number" min="30" data-testid="loan-grace" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium">Storage Location</label>
            <input v-model="terms.storage_location" type="text" placeholder="e.g., VAULT-A-01" data-testid="loan-storage" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
        </div>

        <!-- Computed values -->
        <div class="mt-4 rounded-md bg-blue-50 p-4 dark:bg-blue-900/20">
          <h3 class="text-sm font-medium text-blue-700 dark:text-blue-300">Computed Values</h3>
          <div class="mt-2 grid grid-cols-2 gap-2 text-sm">
            <div>Service Charge: <strong>₱{{ serviceCharge.toFixed(2) }}</strong></div>
            <div>Rate: <strong>{{ (terms.interest_rate_monthly * 100).toFixed(2) }}% / month</strong></div>
          </div>
        </div>

        <!-- CTR Warning -->
        <div v-if="ctrWarning" class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700 dark:bg-red-900/20 dark:text-red-300">
          ⚠️ <strong>CTR Required:</strong> This transaction exceeds ₱500,000. A Covered Transaction Report must be filed with AMLC within 5 working days.
        </div>

        <div class="mt-6 flex justify-between">
          <button class="rounded-md border px-6 py-2" @click="prevStep">Back</button>
          <button data-testid="loan-next-2" class="rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700" @click="nextStep">Next: Ownership</button>
        </div>
      </div>

      <!-- Step 3: Ownership Declaration -->
      <div v-if="step === 3" data-testid="loan-step-ownership">
        <h2 class="mb-4 text-lg font-semibold">Ownership Declaration</h2>
        <div class="rounded-md border p-6">
          <p class="mb-4 text-gray-700 dark:text-gray-300">
            In compliance with <strong>Article 2085 of the Civil Code</strong>, the pledgor must declare ownership of the item being pledged.
          </p>
          <div class="rounded-md bg-yellow-50 p-4 text-sm text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-300">
            "I hereby declare that I am the absolute owner of the item described above, or that I have legal authority to pledge it. I understand that making a false declaration is punishable by law."
          </div>
          <label class="mt-4 flex items-center gap-3">
            <input v-model="ownershipDeclared" type="checkbox" data-testid="loan-ownership-check" class="h-5 w-5 rounded" />
            <span class="text-sm font-medium">Pawner acknowledges and declares ownership</span>
          </label>
        </div>
        <div class="mt-6 flex justify-between">
          <button class="rounded-md border px-6 py-2" @click="prevStep">Back</button>
          <button :disabled="!ownershipDeclared" data-testid="loan-next-3" class="rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50" @click="nextStep">Next: TILA Review</button>
        </div>
      </div>

      <!-- Step 4: TILA Disclosure -->
      <div v-if="step === 4" data-testid="loan-step-tila">
        <h2 class="mb-4 text-lg font-semibold">Truth in Lending Act Disclosure (RA 3765)</h2>
        <div class="rounded-md border p-6 text-sm">
          <table class="w-full">
            <tr class="border-b"><td class="py-2 font-medium">Principal (Cash Price)</td><td class="text-right">₱{{ terms.principal_amount.toLocaleString() }}</td></tr>
            <tr class="border-b"><td class="py-2 font-medium">Amount Financed</td><td class="text-right">₱{{ terms.principal_amount.toLocaleString() }}</td></tr>
            <tr class="border-b"><td class="py-2 font-medium">Service Fee</td><td class="text-right">₱{{ serviceCharge.toFixed(2) }}</td></tr>
            <tr class="border-b"><td class="py-2 font-medium">Monthly Interest Rate</td><td class="text-right">{{ (terms.interest_rate_monthly * 100).toFixed(2) }}%</td></tr>
            <tr class="border-b"><td class="py-2 font-medium">Effective Annual Rate</td><td class="text-right">{{ (rateResult?.effective_annual_rate ? rateResult.effective_annual_rate * 100 : 0).toFixed(2) }}%</td></tr>
            <tr class="border-b"><td class="py-2 font-medium">Maturity Date</td><td class="text-right">{{ terms.maturity_date }}</td></tr>
            <tr class="border-b"><td class="py-2 font-medium">Grace Period</td><td class="text-right">{{ terms.grace_period_days }} days</td></tr>
            <tr><td class="py-2 font-medium">Non-Redemption</td><td class="text-right text-xs">Public auction after grace period</td></tr>
          </table>
        </div>
        <p class="mt-4 text-xs text-gray-500">Pawner must review and acknowledge this disclosure before loan release.</p>
        <div class="mt-6 flex justify-between">
          <button class="rounded-md border px-6 py-2" @click="prevStep">Back</button>
          <button data-testid="loan-next-4" class="rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700" @click="nextStep">Next: Release</button>
        </div>
      </div>

      <!-- Step 5: Confirm & Release -->
      <div v-if="step === 5" data-testid="loan-step-release">
        <h2 class="mb-4 text-lg font-semibold">Confirm & Release Loan</h2>

        <div class="mb-4 rounded-md bg-green-50 p-4 text-sm dark:bg-green-900/20">
          <h3 class="font-medium text-green-700 dark:text-green-300">Prerequisites Checklist</h3>
          <ul class="mt-2 space-y-1 text-green-600 dark:text-green-400">
            <li>✅ KYC Verified</li>
            <li>✅ Sanctions Clear</li>
            <li>✅ Ownership Declared</li>
            <li>✅ TILA Disclosure Reviewed</li>
            <li>✅ Service Charge: ₱{{ serviceCharge.toFixed(2) }}</li>
            <li>✅ Item Photo Documented</li>
          </ul>
        </div>

        <div class="rounded-md bg-gray-50 p-4 text-sm dark:bg-gray-700">
          <p><strong>Ticket Number:</strong> Will be auto-generated</p>
          <p><strong>Principal:</strong> ₱{{ terms.principal_amount.toLocaleString() }}</p>
          <p><strong>Item:</strong> {{ appraisal.item_description }}</p>
        </div>

        <div v-if="loanStore.error" class="mt-4 rounded-md bg-red-50 p-3 text-sm text-red-600">{{ loanStore.error }}</div>

        <div class="mt-6 flex justify-between">
          <button class="rounded-md border px-6 py-2" @click="prevStep">Back</button>
          <button
            :disabled="isSubmitting"
            data-testid="loan-release-button"
            class="rounded-md bg-green-600 px-6 py-2 text-white hover:bg-green-700 disabled:opacity-50"
            @click="handleSubmit"
          >
            {{ isSubmitting ? 'Processing...' : '🔑 Release Loan' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
