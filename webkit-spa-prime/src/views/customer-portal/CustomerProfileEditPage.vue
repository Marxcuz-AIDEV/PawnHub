<script setup lang="ts">
import { ref } from 'vue'

const successMsg = ref('')
const activeTab = ref<'personal' | 'bank' | 'preferences'>('personal')
const hasEdited = ref(false) // Track if profile was already edited once
const editLocked = ref(false) // Once saved, no more edits

// Pre-filled dummy data — locked fields (cannot edit) vs editable
const profile = ref({
  // LOCKED (KYC verified — cannot change without re-verification)
  first_name: 'Juan',
  middle_name: 'Santos',
  last_name: 'Dela Cruz',
  suffix: '',
  date_of_birth: '1985-03-15',
  place_of_birth: 'Manila',
  nationality: 'Filipino',
  id_type: 'NATIONAL_ID',
  id_number: '****-****-1234',

  // EDITABLE — contact & address
  email: 'juan.delacruz@email.com',
  contact_number: '+63-917-123-4567',
  address: '123 Rizal St, Brgy. San Antonio, Manila',
  nature_of_work: 'Business Owner',
  gender: 'MALE',

  // EDITABLE — bank details
  bank_name: 'BDO Unibank',
  account_name: 'Juan Santos Dela Cruz',
  account_number: '001234567890',
  disbursement_preference: 'BANK_TRANSFER' as 'CASH' | 'BANK_TRANSFER',

  // EDITABLE — preferences
  preferred_branch_id: 'branch-001',
  preferred_branch_name: 'Main Branch - Manila',
  notification_sms: true,
  notification_email: true,
  notification_app: true,
})

const bankOptions = [
  'BDO Unibank', 'BPI (Bank of the Philippine Islands)', 'Metrobank',
  'Landbank of the Philippines', 'PNB (Philippine National Bank)',
  'UnionBank', 'RCBC', 'Security Bank', 'EastWest Bank',
  'China Bank', 'GCash', 'Maya (PayMaya)',
]

function saveProfile() {
  if (editLocked.value) return
  hasEdited.value = true
  editLocked.value = true
  successMsg.value = 'Profile updated successfully. Further changes require branch visit.'
  setTimeout(() => { successMsg.value = '' }, 5000)
}

function saveBankDetails() {
  if (editLocked.value) return
  hasEdited.value = true
  editLocked.value = true
  successMsg.value = 'Bank details updated successfully. Further changes require branch visit.'
  setTimeout(() => { successMsg.value = '' }, 5000)
}

function savePreferences() {
  successMsg.value = 'Preferences saved'
  setTimeout(() => { successMsg.value = '' }, 3000)
}
</script>

<template>
  <div class="p-6" data-testid="customer-profile-edit">
    <div class="page-header">
      <div>
        <h1 class="page-title">My Profile</h1>
        <p class="page-subtitle">Manage your personal information and preferences</p>
      </div>
    </div>

    <!-- Success Message -->
    <div v-if="successMsg" class="mb-4 flex items-center gap-2 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 ring-1 ring-inset ring-emerald-200 animate-fade-in">
      <i class="pi pi-check-circle"></i> {{ successMsg }}
    </div>

    <!-- Tabs -->
    <div class="mb-6 flex gap-1 rounded-xl bg-gray-100 p-1 dark:bg-gray-800 max-w-md">
      <button
        v-for="tab in [{key:'personal', label:'Personal Info'},{key:'bank', label:'Bank Account'},{key:'preferences', label:'Preferences'}]"
        :key="tab.key"
        :class="activeTab === tab.key ? 'bg-white shadow-sm dark:bg-gray-700' : 'text-gray-500 hover:text-gray-700'"
        class="flex-1 rounded-lg px-4 py-2 text-xs font-semibold transition"
        @click="activeTab = tab.key as any"
      >
        {{ tab.label }}
      </button>
    </div>

    <!-- Personal Info Tab -->
    <div v-if="activeTab === 'personal'" class="card max-w-2xl p-8 animate-fade-in">
      <h2 class="mb-1 text-base font-semibold text-gray-900 dark:text-white">Personal Information</h2>
      <p class="mb-6 text-xs text-gray-500">Fields marked with 🔒 are locked after KYC verification and require re-verification to change.</p>

      <div class="grid gap-4 md:grid-cols-2">
        <!-- LOCKED fields -->
        <div>
          <label class="input-label">First Name 🔒</label>
          <input :value="profile.first_name" class="input bg-gray-50 cursor-not-allowed" disabled />
          <p class="mt-1 text-[10px] text-gray-400">Cannot be changed after KYC verification</p>
        </div>
        <div>
          <label class="input-label">Last Name 🔒</label>
          <input :value="profile.last_name" class="input bg-gray-50 cursor-not-allowed" disabled />
        </div>
        <div>
          <label class="input-label">Middle Name 🔒</label>
          <input :value="profile.middle_name" class="input bg-gray-50 cursor-not-allowed" disabled />
        </div>
        <div>
          <label class="input-label">Date of Birth 🔒</label>
          <input :value="profile.date_of_birth" type="date" class="input bg-gray-50 cursor-not-allowed" disabled />
        </div>
        <div>
          <label class="input-label">Place of Birth 🔒</label>
          <input :value="profile.place_of_birth" class="input bg-gray-50 cursor-not-allowed" disabled />
        </div>
        <div>
          <label class="input-label">Nationality 🔒</label>
          <input :value="profile.nationality" class="input bg-gray-50 cursor-not-allowed" disabled />
        </div>
        <div>
          <label class="input-label">ID Type 🔒</label>
          <input :value="profile.id_type.replace('_', ' ')" class="input bg-gray-50 cursor-not-allowed" disabled />
        </div>
        <div>
          <label class="input-label">ID Number 🔒</label>
          <input :value="profile.id_number" class="input bg-gray-50 cursor-not-allowed" disabled />
        </div>
      </div>

      <hr class="my-6 border-gray-100" />

      <!-- EDITABLE fields -->
      <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-300">Editable Information</h3>
      <div class="grid gap-4 md:grid-cols-2">
        <div>
          <label class="input-label">Email</label>
          <input v-model="profile.email" type="email" class="input" />
        </div>
        <div>
          <label class="input-label">Contact Number</label>
          <input v-model="profile.contact_number" class="input" />
        </div>
        <div>
          <label class="input-label">Gender</label>
          <select v-model="profile.gender" class="select">
            <option value="MALE">Male</option>
            <option value="FEMALE">Female</option>
          </select>
        </div>
        <div>
          <label class="input-label">Occupation</label>
          <input v-model="profile.nature_of_work" class="input" />
        </div>
        <div class="md:col-span-2">
          <label class="input-label">Complete Address</label>
          <textarea v-model="profile.address" class="input" rows="2"></textarea>
          <p class="mt-1 text-[10px] text-amber-600">⚠️ Address change will require proof of new address on next visit</p>
        </div>
      </div>

      <div class="mt-6">
        <button v-if="!editLocked" class="btn-primary" @click="saveProfile">Save Changes</button>
        <div v-else class="flex items-center gap-2 text-xs text-amber-600 bg-amber-50 dark:bg-amber-950/30 rounded-lg px-4 py-3">
          <i class="pi pi-lock text-[10px]"></i>
          Profile already updated once. To make further changes, please visit your branch with a valid ID.
        </div>
      </div>
    </div>

    <!-- Bank Account Tab -->
    <div v-if="activeTab === 'bank'" class="card max-w-2xl p-8 animate-fade-in">
      <h2 class="mb-1 text-base font-semibold text-gray-900 dark:text-white">Bank Account & Disbursement</h2>
      <p class="mb-6 text-xs text-gray-500">How you'd like to receive pawn loan proceeds</p>

      <div v-if="editLocked" class="mb-4 flex items-center gap-2 text-xs text-amber-600 bg-amber-50 dark:bg-amber-950/30 rounded-lg px-4 py-3">
        <i class="pi pi-lock text-[10px]"></i>
        Editing locked. You've already made one update. Visit your branch for further changes.
      </div>

      <!-- Disbursement Preference -->
      <div class="mb-6">
        <label class="input-label mb-3">Disbursement Preference</label>
        <div class="grid gap-3 md:grid-cols-2">
          <label
            :class="profile.disbursement_preference === 'CASH' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-500/20' : 'border-gray-200 hover:border-gray-300'"
            class="cursor-pointer rounded-xl border p-4 transition"
          >
            <input v-model="profile.disbursement_preference" type="radio" value="CASH" class="sr-only" />
            <div class="flex items-center gap-3">
              <span class="text-2xl">💵</span>
              <div>
                <p class="font-medium text-gray-900 text-sm">Cash Pickup</p>
                <p class="text-xs text-gray-500">Collect at branch counter</p>
              </div>
            </div>
          </label>
          <label
            :class="profile.disbursement_preference === 'BANK_TRANSFER' ? 'border-blue-500 bg-blue-50 ring-2 ring-blue-500/20' : 'border-gray-200 hover:border-gray-300'"
            class="cursor-pointer rounded-xl border p-4 transition"
          >
            <input v-model="profile.disbursement_preference" type="radio" value="BANK_TRANSFER" class="sr-only" />
            <div class="flex items-center gap-3">
              <span class="text-2xl">🏦</span>
              <div>
                <p class="font-medium text-gray-900 text-sm">Bank Transfer</p>
                <p class="text-xs text-gray-500">Direct to your account</p>
              </div>
            </div>
          </label>
        </div>
      </div>

      <!-- Bank Details (editable) -->
      <div v-if="profile.disbursement_preference === 'BANK_TRANSFER'" class="animate-fade-in rounded-xl border border-gray-100 bg-gray-50 p-6 dark:border-gray-800 dark:bg-gray-900">
        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-300">Bank Account Details</h3>
        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <label class="input-label">Bank Name</label>
            <select v-model="profile.bank_name" class="select">
              <option v-for="b in bankOptions" :key="b" :value="b">{{ b }}</option>
            </select>
          </div>
          <div>
            <label class="input-label">Account Name</label>
            <input v-model="profile.account_name" class="input" />
            <p class="mt-1 text-[10px] text-gray-400">Must match your bank account exactly</p>
          </div>
          <div class="md:col-span-2">
            <label class="input-label">Account Number</label>
            <input v-model="profile.account_number" class="input" placeholder="Enter account number" />
          </div>
        </div>
        <div class="mt-4 rounded-lg bg-blue-50 p-3 text-xs text-blue-700">
          <p><strong>Transfer fees:</strong> ₱25 (InstaPay, ≤₱50k) or ₱50 (PESONet, >₱50k). Processing: instant to 1 business day.</p>
        </div>
      </div>

      <div class="mt-6">
        <button v-if="!editLocked" class="btn-primary" @click="saveBankDetails">Save Bank Details</button>
      </div>
    </div>

    <!-- Preferences Tab -->
    <div v-if="activeTab === 'preferences'" class="card max-w-2xl p-8 animate-fade-in">
      <h2 class="mb-1 text-base font-semibold text-gray-900 dark:text-white">Notifications & Preferences</h2>
      <p class="mb-6 text-xs text-gray-500">Control how we communicate with you</p>

      <div class="space-y-4">
        <h3 class="text-sm font-semibold text-gray-700">Notification Channels</h3>

        <label class="flex items-center justify-between rounded-lg border border-gray-100 px-4 py-3 cursor-pointer hover:bg-gray-50">
          <div>
            <p class="text-sm font-medium text-gray-900">SMS Notifications</p>
            <p class="text-xs text-gray-500">Maturity reminders, payment confirmations</p>
          </div>
          <input v-model="profile.notification_sms" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600" />
        </label>

        <label class="flex items-center justify-between rounded-lg border border-gray-100 px-4 py-3 cursor-pointer hover:bg-gray-50">
          <div>
            <p class="text-sm font-medium text-gray-900">Email Notifications</p>
            <p class="text-xs text-gray-500">Contract copies, statements, promotions</p>
          </div>
          <input v-model="profile.notification_email" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600" />
        </label>

        <label class="flex items-center justify-between rounded-lg border border-gray-100 px-4 py-3 cursor-pointer hover:bg-gray-50">
          <div>
            <p class="text-sm font-medium text-gray-900">In-App Notifications</p>
            <p class="text-xs text-gray-500">Real-time alerts within the app</p>
          </div>
          <input v-model="profile.notification_app" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600" />
        </label>
      </div>

      <hr class="my-6 border-gray-100" />

      <div>
        <h3 class="mb-3 text-sm font-semibold text-gray-700">Preferred Branch</h3>
        <p class="text-sm text-gray-600">{{ profile.preferred_branch_name }}</p>
        <button class="mt-2 text-xs font-medium text-blue-600 hover:text-blue-700">Change branch →</button>
      </div>

      <hr class="my-6 border-gray-100" />

      <div>
        <h3 class="mb-3 text-sm font-semibold text-gray-700 text-red-700">Danger Zone</h3>
        <p class="text-xs text-gray-500 mb-3">Permanently delete your account and all associated data. This action cannot be undone.</p>
        <button class="btn-danger !bg-red-50 !text-red-700 hover:!bg-red-100">Request Account Deletion</button>
        <p class="mt-1 text-[10px] text-gray-400">Subject to data retention requirements (AMLA 5-year rule). Request will be reviewed by DPO.</p>
      </div>

      <div class="mt-6">
        <button class="btn-primary" @click="savePreferences">Save Preferences</button>
      </div>
    </div>
  </div>
</template>
