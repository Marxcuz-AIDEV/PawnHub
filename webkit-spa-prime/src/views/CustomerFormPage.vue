<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useCustomerStore } from '@/stores/customer.store'
import { ID_TYPES } from '@/typings/customer.types'

const router = useRouter()
const customerStore = useCustomerStore()

const step = ref(1)
const totalSteps = 3

const form = ref({
  first_name: '',
  middle_name: '',
  last_name: '',
  suffix: '',
  date_of_birth: '',
  place_of_birth: '',
  nationality: 'Filipino',
  gender: '',
  address: '',
  nature_of_work: '',
  contact_number: '',
  email: '',
})

const idForm = ref({
  id_type: '',
  id_number: '',
  id_expiry_date: '',
  is_primary: true,
})

const error = ref<string | null>(null)
const isSubmitting = ref(false)

const isStep1Valid = computed(() => {
  return form.value.first_name && form.value.last_name && form.value.date_of_birth &&
    form.value.place_of_birth && form.value.nationality && form.value.address &&
    form.value.nature_of_work && form.value.contact_number
})

const isStep2Valid = computed(() => {
  return idForm.value.id_type && idForm.value.id_number
})

function nextStep() {
  if (step.value < totalSteps) step.value++
}

function prevStep() {
  if (step.value > 1) step.value--
}

async function handleSubmit() {
  isSubmitting.value = true
  error.value = null

  const result = await customerStore.create(form.value)

  if (result.success) {
    router.push(`/customers/${result.data?.customer_id}`)
  } else {
    error.value = customerStore.error || 'Registration failed'
  }

  isSubmitting.value = false
}
</script>

<template>
  <div class="p-6" data-testid="customer-form-page">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">New Customer Registration</h1>
      <p class="text-sm text-gray-500">Step {{ step }} of {{ totalSteps }}</p>
    </div>

    <!-- Progress Bar -->
    <div class="mb-8 flex gap-1">
      <div
        v-for="s in totalSteps"
        :key="s"
        :class="s <= step ? 'bg-blue-600' : 'bg-gray-200'"
        class="h-1.5 flex-1 rounded"
      ></div>
    </div>

    <div class="mx-auto max-w-2xl rounded-lg bg-white p-8 shadow dark:bg-gray-800">
      <!-- Step 1: Personal Information -->
      <div v-if="step === 1" data-testid="customer-form-step-1">
        <h2 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-200">Personal Information</h2>

        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">First Name *</label>
            <input v-model="form.first_name" type="text" data-testid="customer-first-name" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Middle Name</label>
            <input v-model="form.middle_name" type="text" data-testid="customer-middle-name" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Last Name *</label>
            <input v-model="form.last_name" type="text" data-testid="customer-last-name" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Suffix</label>
            <input v-model="form.suffix" type="text" data-testid="customer-suffix" placeholder="Jr, Sr, III" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Date of Birth *</label>
            <input v-model="form.date_of_birth" type="date" data-testid="customer-dob" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Place of Birth *</label>
            <input v-model="form.place_of_birth" type="text" data-testid="customer-pob" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Nationality *</label>
            <input v-model="form.nationality" type="text" data-testid="customer-nationality" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Gender</label>
            <select v-model="form.gender" data-testid="customer-gender" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
              <option value="">Select</option>
              <option value="MALE">Male</option>
              <option value="FEMALE">Female</option>
              <option value="OTHER">Other</option>
            </select>
          </div>
        </div>

        <div class="mt-4">
          <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Address *</label>
          <textarea v-model="form.address" data-testid="customer-address" rows="2" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required></textarea>
        </div>

        <div class="mt-4 grid gap-4 md:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Nature of Work *</label>
            <input v-model="form.nature_of_work" type="text" data-testid="customer-work" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Contact Number *</label>
            <input v-model="form.contact_number" type="text" data-testid="customer-contact" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required />
          </div>
        </div>

        <div class="mt-6 flex justify-end">
          <button
            :disabled="!isStep1Valid"
            data-testid="customer-form-next-1"
            class="rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
            @click="nextStep"
          >
            Next: ID Documents
          </button>
        </div>
      </div>

      <!-- Step 2: ID Documents -->
      <div v-if="step === 2" data-testid="customer-form-step-2">
        <h2 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-200">ID Document</h2>
        <p class="mb-4 text-sm text-gray-500">At least one valid photo-bearing government-issued ID is required.</p>

        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">ID Type *</label>
            <select v-model="idForm.id_type" data-testid="customer-id-type" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required>
              <option value="" disabled>Select ID type</option>
              <option v-for="idType in ID_TYPES" :key="idType.value" :value="idType.value">
                {{ idType.label }}
              </option>
            </select>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">ID Number *</label>
            <input v-model="idForm.id_number" type="text" data-testid="customer-id-number" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Expiry Date</label>
            <input v-model="idForm.id_expiry_date" type="date" data-testid="customer-id-expiry" class="w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
        </div>

        <div class="mt-4">
          <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">ID Front (Photo) *</label>
          <input type="file" accept="image/*,.pdf" data-testid="customer-id-front" class="w-full text-sm" />
        </div>

        <div class="mt-4">
          <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">ID Back (Optional)</label>
          <input type="file" accept="image/*,.pdf" data-testid="customer-id-back" class="w-full text-sm" />
        </div>

        <div class="mt-6 flex justify-between">
          <button class="rounded-md border px-6 py-2 text-gray-600 hover:bg-gray-50" @click="prevStep">Back</button>
          <button
            :disabled="!isStep2Valid"
            data-testid="customer-form-next-2"
            class="rounded-md bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
            @click="nextStep"
          >
            Next: Review
          </button>
        </div>
      </div>

      <!-- Step 3: Review & Submit -->
      <div v-if="step === 3" data-testid="customer-form-step-3">
        <h2 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-200">Review & Submit</h2>

        <div class="mb-4 rounded-md bg-gray-50 p-4 dark:bg-gray-700">
          <h3 class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-300">Personal Information</h3>
          <p class="text-gray-800 dark:text-white"><strong>Name:</strong> {{ form.first_name }} {{ form.middle_name }} {{ form.last_name }} {{ form.suffix }}</p>
          <p class="text-gray-800 dark:text-white"><strong>DOB:</strong> {{ form.date_of_birth }}</p>
          <p class="text-gray-800 dark:text-white"><strong>Address:</strong> {{ form.address }}</p>
          <p class="text-gray-800 dark:text-white"><strong>Contact:</strong> {{ form.contact_number }}</p>
          <p class="text-gray-800 dark:text-white"><strong>Occupation:</strong> {{ form.nature_of_work }}</p>
        </div>

        <div class="mb-4 rounded-md bg-gray-50 p-4 dark:bg-gray-700">
          <h3 class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-300">ID Document</h3>
          <p class="text-gray-800 dark:text-white"><strong>Type:</strong> {{ idForm.id_type }}</p>
          <p class="text-gray-800 dark:text-white"><strong>Number:</strong> {{ idForm.id_number }}</p>
        </div>

        <div class="mb-4 rounded-md bg-blue-50 p-4 text-sm text-blue-700 dark:bg-blue-900/20 dark:text-blue-300">
          Upon submission, the customer will be automatically screened against sanctions lists (UN, OFAC, local).
        </div>

        <div v-if="error" class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-600">{{ error }}</div>

        <div class="mt-6 flex justify-between">
          <button class="rounded-md border px-6 py-2 text-gray-600 hover:bg-gray-50" @click="prevStep">Back</button>
          <button
            :disabled="isSubmitting"
            data-testid="customer-form-submit"
            class="rounded-md bg-green-600 px-6 py-2 text-white hover:bg-green-700 disabled:opacity-50"
            @click="handleSubmit"
          >
            {{ isSubmitting ? 'Registering...' : 'Register Customer' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
