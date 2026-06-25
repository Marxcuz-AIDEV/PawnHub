<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { mockBranches } from '@/mock/data'
import { ID_TYPES } from '@/typings/customer.types'

const router = useRouter()
const step = ref(1)
const totalSteps = 4
const isSubmitting = ref(false)
const success = ref(false)

// Step 1: Personal Info
const personal = ref({
  first_name: '',
  last_name: '',
  middle_name: '',
  email: '',
  password: '',
  password_confirm: '',
  contact_number: '',
  date_of_birth: '',
  place_of_birth: '',
  nationality: 'Filipino',
  gender: '',
  address: '',
  nature_of_work: '',
})

// Step 2: KYC Documents
const kyc = ref({
  id_type: '',
  id_number: '',
  id_expiry_date: '',
  id_front_file: null as File | null,
  id_back_file: null as File | null,
  proof_of_address_file: null as File | null,
  selfie_file: null as File | null,
})

// Step 3: Bank Account
const bank = ref({
  bank_name: '',
  account_name: '',
  account_number: '',
  disbursement_preference: 'CASH' as 'CASH' | 'BANK_TRANSFER',
})

// Step 4: Preferred Branch
const branch = ref({
  preferred_branch_id: '',
})

const bankOptions = [
  'BDO Unibank', 'BPI (Bank of the Philippine Islands)', 'Metrobank',
  'Landbank of the Philippines', 'PNB (Philippine National Bank)',
  'UnionBank', 'RCBC', 'Security Bank', 'EastWest Bank',
  'China Bank', 'GCash', 'Maya (PayMaya)',
]

const isStep1Valid = computed(() => personal.value.first_name && personal.value.last_name && personal.value.email && personal.value.password && personal.value.password === personal.value.password_confirm && personal.value.contact_number && personal.value.date_of_birth && personal.value.address)
const isStep2Valid = computed(() => kyc.value.id_type && kyc.value.id_number)
const isStep3Valid = computed(() => bank.value.disbursement_preference === 'CASH' || (bank.value.bank_name && bank.value.account_number && bank.value.account_name))

function nextStep() { if (step.value < totalSteps) step.value++ }
function prevStep() { if (step.value > 1) step.value-- }

function handleFileSelect(event: Event, field: string) {
  const target = event.target as HTMLInputElement
  if (target.files && target.files[0]) {
    (kyc.value as any)[field] = target.files[0]
  }
}

function handleSubmit() {
  isSubmitting.value = true
  setTimeout(() => {
    isSubmitting.value = false
    success.value = true
  }, 1500)
}
</script>

<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-950">
    <!-- Header -->
    <header class="border-b border-gray-100 bg-white px-6 py-4 dark:border-gray-800 dark:bg-gray-950">
      <div class="mx-auto flex max-w-4xl items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600">
            <span class="text-sm font-bold text-white">P</span>
          </div>
          <span class="font-bold text-gray-900 dark:text-white">Pawnshop LMS</span>
        </div>
        <router-link to="/login" class="text-sm font-medium text-blue-600 hover:text-blue-700">Already have an account?</router-link>
      </div>
    </header>

    <div class="mx-auto max-w-2xl px-6 py-8">
      <!-- Success -->
      <div v-if="success" class="card p-12 text-center animate-fade-in">
        <div class="mb-4 text-5xl">🎉</div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Registration Complete!</h2>
        <p class="mt-2 text-gray-500">Your account is pending verification. We'll notify you once your KYC is approved.</p>
        <p class="mt-4 text-sm text-gray-400">You can now book an appraisal appointment.</p>
        <div class="mt-8 flex justify-center gap-3">
          <button class="btn-primary" @click="router.push('/portal/book-appointment')">Book Appointment</button>
          <button class="btn-secondary" @click="router.push('/login')">Go to Login</button>
        </div>
      </div>

      <!-- Registration Form -->
      <div v-else>
        <div class="mb-8">
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Create Your Account</h1>
          <p class="mt-1 text-sm text-gray-500">Step {{ step }} of {{ totalSteps }}</p>
        </div>

        <!-- Progress -->
        <div class="mb-8 flex gap-2">
          <div v-for="s in totalSteps" :key="s" class="flex-1">
            <div :class="s <= step ? 'bg-blue-600' : 'bg-gray-200'" class="h-1 rounded-full transition-colors"></div>
            <p class="mt-1 text-[10px] text-gray-400">{{ ['Personal', 'KYC Docs', 'Bank', 'Branch'][s-1] }}</p>
          </div>
        </div>

        <div class="card p-8">
          <!-- Step 1: Personal Info -->
          <div v-if="step === 1">
            <h2 class="mb-1 text-lg font-semibold text-gray-900 dark:text-white">Personal Information</h2>
            <p class="mb-6 text-sm text-gray-500">Basic details for your account</p>

            <div class="grid gap-4 md:grid-cols-2">
              <div><label class="input-label">First Name *</label><input v-model="personal.first_name" class="input" required /></div>
              <div><label class="input-label">Last Name *</label><input v-model="personal.last_name" class="input" required /></div>
              <div><label class="input-label">Middle Name</label><input v-model="personal.middle_name" class="input" /></div>
              <div><label class="input-label">Gender</label><select v-model="personal.gender" class="select"><option value="">Select</option><option value="MALE">Male</option><option value="FEMALE">Female</option></select></div>
              <div><label class="input-label">Email *</label><input v-model="personal.email" type="email" class="input" placeholder="you@email.com" required /></div>
              <div><label class="input-label">Contact Number *</label><input v-model="personal.contact_number" class="input" placeholder="+63-9XX-XXX-XXXX" required /></div>
              <div><label class="input-label">Password *</label><input v-model="personal.password" type="password" class="input" required /></div>
              <div><label class="input-label">Confirm Password *</label><input v-model="personal.password_confirm" type="password" class="input" required /></div>
              <div><label class="input-label">Date of Birth *</label><input v-model="personal.date_of_birth" type="date" class="input" required /></div>
              <div><label class="input-label">Place of Birth *</label><input v-model="personal.place_of_birth" class="input" required /></div>
              <div><label class="input-label">Nationality</label><input v-model="personal.nationality" class="input" /></div>
              <div><label class="input-label">Occupation *</label><input v-model="personal.nature_of_work" class="input" required /></div>
              <div class="md:col-span-2"><label class="input-label">Complete Address *</label><textarea v-model="personal.address" class="input" rows="2" required></textarea></div>
            </div>

            <div class="mt-6 flex justify-end">
              <button :disabled="!isStep1Valid" class="btn-primary" @click="nextStep">Continue →</button>
            </div>
          </div>

          <!-- Step 2: KYC Documents -->
          <div v-if="step === 2">
            <h2 class="mb-1 text-lg font-semibold text-gray-900 dark:text-white">KYC Documents</h2>
            <p class="mb-6 text-sm text-gray-500">Upload valid government-issued photo ID</p>

            <div class="grid gap-4 md:grid-cols-2">
              <div>
                <label class="input-label">ID Type *</label>
                <select v-model="kyc.id_type" class="select">
                  <option value="" disabled>Select ID type</option>
                  <option v-for="t in ID_TYPES" :key="t.value" :value="t.value">{{ t.label }}</option>
                </select>
              </div>
              <div><label class="input-label">ID Number *</label><input v-model="kyc.id_number" class="input" placeholder="ID number" required /></div>
              <div><label class="input-label">ID Expiry Date</label><input v-model="kyc.id_expiry_date" type="date" class="input" /></div>
            </div>

            <div class="mt-6 space-y-4">
              <div>
                <label class="input-label">ID Front Photo *</label>
                <input type="file" accept="image/*,.pdf" class="input text-sm" @change="handleFileSelect($event, 'id_front_file')" />
              </div>
              <div>
                <label class="input-label">ID Back Photo</label>
                <input type="file" accept="image/*,.pdf" class="input text-sm" @change="handleFileSelect($event, 'id_back_file')" />
              </div>
              <div>
                <label class="input-label">Selfie with ID</label>
                <input type="file" accept="image/*" class="input text-sm" @change="handleFileSelect($event, 'selfie_file')" />
                <p class="mt-1 text-xs text-gray-400">Take a selfie while holding your ID next to your face</p>
              </div>
              <div>
                <label class="input-label">Proof of Address (utility bill / barangay cert)</label>
                <input type="file" accept="image/*,.pdf" class="input text-sm" @change="handleFileSelect($event, 'proof_of_address_file')" />
              </div>
            </div>

            <div class="mt-6 flex justify-between">
              <button class="btn-secondary" @click="prevStep">← Back</button>
              <button :disabled="!isStep2Valid" class="btn-primary" @click="nextStep">Continue →</button>
            </div>
          </div>

          <!-- Step 3: Bank Account -->
          <div v-if="step === 3">
            <h2 class="mb-1 text-lg font-semibold text-gray-900 dark:text-white">Disbursement Preference</h2>
            <p class="mb-6 text-sm text-gray-500">How would you like to receive loan proceeds?</p>

            <div class="mb-6 grid gap-3 md:grid-cols-2">
              <label
                :class="bank.disbursement_preference === 'CASH' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-500/20' : 'border-gray-200 hover:border-gray-300'"
                class="cursor-pointer rounded-xl border p-4 transition"
              >
                <input v-model="bank.disbursement_preference" type="radio" value="CASH" class="sr-only" />
                <div class="flex items-center gap-3">
                  <span class="text-2xl">💵</span>
                  <div>
                    <p class="font-medium text-gray-900">Cash Pickup</p>
                    <p class="text-xs text-gray-500">Collect at branch counter</p>
                  </div>
                </div>
              </label>
              <label
                :class="bank.disbursement_preference === 'BANK_TRANSFER' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-500/20' : 'border-gray-200 hover:border-gray-300'"
                class="cursor-pointer rounded-xl border p-4 transition"
              >
                <input v-model="bank.disbursement_preference" type="radio" value="BANK_TRANSFER" class="sr-only" />
                <div class="flex items-center gap-3">
                  <span class="text-2xl">🏦</span>
                  <div>
                    <p class="font-medium text-gray-900">Bank Transfer</p>
                    <p class="text-xs text-gray-500">Direct to your bank account</p>
                  </div>
                </div>
              </label>
            </div>

            <div v-if="bank.disbursement_preference === 'BANK_TRANSFER'" class="animate-fade-in rounded-xl border border-gray-100 bg-gray-50 p-6 dark:border-gray-800 dark:bg-gray-900">
              <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-300">Bank Account Details</h3>
              <div class="grid gap-4 md:grid-cols-2">
                <div>
                  <label class="input-label">Bank Name *</label>
                  <select v-model="bank.bank_name" class="select">
                    <option value="" disabled>Select bank</option>
                    <option v-for="b in bankOptions" :key="b" :value="b">{{ b }}</option>
                  </select>
                </div>
                <div><label class="input-label">Account Name *</label><input v-model="bank.account_name" class="input" placeholder="As shown on bank account" /></div>
                <div class="md:col-span-2"><label class="input-label">Account Number *</label><input v-model="bank.account_number" class="input" placeholder="Account number" /></div>
              </div>
              <p class="mt-3 text-xs text-amber-600">⚠️ Transfer fees may apply depending on your bank. Processing takes 1-2 business days.</p>
            </div>

            <div class="mt-6 flex justify-between">
              <button class="btn-secondary" @click="prevStep">← Back</button>
              <button :disabled="!isStep3Valid" class="btn-primary" @click="nextStep">Continue →</button>
            </div>
          </div>

          <!-- Step 4: Preferred Branch -->
          <div v-if="step === 4">
            <h2 class="mb-1 text-lg font-semibold text-gray-900 dark:text-white">Select Preferred Branch</h2>
            <p class="mb-6 text-sm text-gray-500">Choose a branch near you for appraisal appointments</p>

            <div class="space-y-3">
              <label
                v-for="b in mockBranches"
                :key="b.branch_id"
                :class="branch.preferred_branch_id === b.branch_id ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-500/20' : 'border-gray-200 hover:border-gray-300'"
                class="flex cursor-pointer items-start gap-4 rounded-xl border p-4 transition"
              >
                <input v-model="branch.preferred_branch_id" type="radio" :value="b.branch_id" class="mt-1" />
                <div class="flex-1">
                  <p class="font-medium text-gray-900">{{ b.branch_name }}</p>
                  <p class="text-sm text-gray-500">{{ b.address }}</p>
                  <p class="mt-1 text-xs text-gray-400">{{ b.city_municipality }}, {{ b.province }} • {{ b.contact_number }}</p>
                </div>
                <span class="badge badge-success text-[10px]">Open</span>
              </label>
            </div>

            <div class="mt-6 flex justify-between">
              <button class="btn-secondary" @click="prevStep">← Back</button>
              <button :disabled="!branch.preferred_branch_id || isSubmitting" class="btn-success" @click="handleSubmit">
                {{ isSubmitting ? 'Creating account...' : '✓ Complete Registration' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
