<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const form = ref({
  first_name: '',
  last_name: '',
  email: '',
  password: '',
  password_confirmation: '',
  branch_id: '',
  role: '',
})

const isLoading = ref(false)
const error = ref<string | null>(null)
const success = ref(false)
const validationErrors = ref<Record<string, string[]>>({})

const roles = [
  { value: 'APPRAISER', label: 'Appraiser' },
  { value: 'TELLER', label: 'Teller' },
  { value: 'BRANCH_MANAGER', label: 'Branch Manager' },
  { value: 'COMPLIANCE_OFFICER', label: 'Compliance Officer' },
  { value: 'SYSTEM_ADMIN', label: 'System Admin' },
  { value: 'DPO', label: 'Data Protection Officer' },
]

const passwordStrength = computed(() => {
  const p = form.value.password
  if (!p) return { level: 0, label: '' }
  let score = 0
  if (p.length >= 8) score++
  if (/[A-Z]/.test(p)) score++
  if (/[a-z]/.test(p)) score++
  if (/[0-9]/.test(p)) score++
  if (/[^A-Za-z0-9]/.test(p)) score++

  if (score <= 2) return { level: 1, label: 'Weak', color: 'bg-red-500' }
  if (score <= 3) return { level: 2, label: 'Medium', color: 'bg-yellow-500' }
  if (score <= 4) return { level: 3, label: 'Strong', color: 'bg-green-500' }
  return { level: 4, label: 'Very Strong', color: 'bg-green-600' }
})

const isFormValid = computed(() => {
  return (
    form.value.first_name &&
    form.value.last_name &&
    form.value.email &&
    form.value.password.length >= 8 &&
    form.value.password === form.value.password_confirmation &&
    form.value.branch_id &&
    form.value.role
  )
})

async function handleRegister() {
  isLoading.value = true
  error.value = null
  validationErrors.value = {}

  try {
    const response = await fetch(`${import.meta.env.VITE_API_URL}/api/v1/auth/register`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(form.value),
    })

    const data = await response.json()

    if (data.success) {
      success.value = true
    } else if (data.errors) {
      validationErrors.value = data.errors
    } else {
      error.value = data.error_message || 'Registration failed.'
    }
  } catch (e) {
    error.value = 'Network error. Please try again.'
  } finally {
    isLoading.value = false
  }
}
</script>

<template>
  <div class="flex min-h-screen items-center justify-center bg-gray-100 dark:bg-gray-900 p-4">
    <div class="w-full max-w-md rounded-lg bg-white p-8 shadow-md dark:bg-gray-800">
      <!-- Success State -->
      <div v-if="success" data-testid="register-success" class="text-center">
        <div class="mb-4 text-5xl">✅</div>
        <h2 class="mb-2 text-xl font-bold text-gray-800 dark:text-white">Registration Submitted</h2>
        <p class="mb-6 text-gray-500 dark:text-gray-400">
          Your account is pending admin approval. You'll be able to log in once approved.
        </p>
        <button
          class="rounded-md bg-blue-600 px-6 py-2 font-medium text-white hover:bg-blue-700"
          @click="router.push('/login')"
        >
          Back to Login
        </button>
      </div>

      <!-- Registration Form -->
      <div v-else>
        <h2 class="mb-6 text-center text-2xl font-bold text-gray-800 dark:text-white">
          Create Account
        </h2>

        <form data-testid="register-form" @submit.prevent="handleRegister">
          <div class="mb-4 grid grid-cols-2 gap-3">
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">First Name</label>
              <input
                v-model="form.first_name"
                type="text"
                data-testid="register-first-name"
                class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                required
              />
            </div>
            <div>
              <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Last Name</label>
              <input
                v-model="form.last_name"
                type="text"
                data-testid="register-last-name"
                class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                required
              />
            </div>
          </div>

          <div class="mb-4">
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Email</label>
            <input
              v-model="form.email"
              type="email"
              data-testid="register-email"
              class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              required
            />
            <p v-if="validationErrors.email" class="mt-1 text-xs text-red-500">{{ validationErrors.email[0] }}</p>
          </div>

          <div class="mb-4">
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Password</label>
            <input
              v-model="form.password"
              type="password"
              data-testid="register-password"
              class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              required
            />
            <div v-if="form.password" class="mt-2 flex items-center gap-2">
              <div class="h-1.5 flex-1 rounded bg-gray-200">
                <div :class="passwordStrength.color" class="h-full rounded transition-all" :style="{ width: `${passwordStrength.level * 25}%` }"></div>
              </div>
              <span class="text-xs text-gray-500">{{ passwordStrength.label }}</span>
            </div>
          </div>

          <div class="mb-4">
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Confirm Password</label>
            <input
              v-model="form.password_confirmation"
              type="password"
              data-testid="register-confirm-password"
              class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              required
            />
          </div>

          <div class="mb-4">
            <label class="mb-1 block text-sm font-medium text-gray-600 dark:text-gray-300">Role</label>
            <select
              v-model="form.role"
              data-testid="register-role"
              class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              required
            >
              <option value="" disabled>Select role</option>
              <option v-for="role in roles" :key="role.value" :value="role.value">
                {{ role.label }}
              </option>
            </select>
          </div>

          <div v-if="error" class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-600 dark:bg-red-900/20 dark:text-red-400">
            {{ error }}
          </div>

          <button
            type="submit"
            data-testid="register-submit-button"
            :disabled="isLoading || !isFormValid"
            class="w-full rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          >
            {{ isLoading ? 'Submitting...' : 'Register' }}
          </button>
        </form>

        <div class="mt-4 text-center">
          <router-link to="/login" class="text-sm text-blue-600 hover:underline dark:text-blue-400">
            Already have an account? Sign In
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>
