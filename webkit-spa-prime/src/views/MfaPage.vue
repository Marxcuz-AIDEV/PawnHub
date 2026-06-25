<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'

const router = useRouter()
const authStore = useAuthStore()

const otpCode = ref('')
const isLoading = ref(false)
const error = ref<string | null>(null)

async function handleVerify() {
  if (otpCode.value.length !== 6) return

  isLoading.value = true
  error.value = null

  const result = await authStore.verifyMfa(otpCode.value)

  if (result.success) {
    router.push('/dashboard')
  } else {
    error.value = result.error_message || 'Invalid code. Please try again.'
    otpCode.value = ''
  }

  isLoading.value = false
}
</script>

<template>
  <div class="flex min-h-screen items-center justify-center bg-gray-100 dark:bg-gray-900 p-4">
    <div class="w-full max-w-md rounded-lg bg-white p-8 shadow-md dark:bg-gray-800">
      <h2 class="mb-2 text-center text-2xl font-bold text-gray-800 dark:text-white">
        Two-Factor Authentication
      </h2>
      <p class="mb-6 text-center text-sm text-gray-500 dark:text-gray-400">
        Enter the 6-digit code from your authenticator app
      </p>

      <form data-testid="mfa-form" @submit.prevent="handleVerify">
        <div class="mb-6">
          <input
            v-model="otpCode"
            type="text"
            maxlength="6"
            pattern="[0-9]*"
            inputmode="numeric"
            data-testid="mfa-code-input"
            class="w-full rounded-md border border-gray-300 px-4 py-3 text-center text-2xl tracking-widest focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            placeholder="000000"
            autocomplete="one-time-code"
            required
          />
        </div>

        <div
          v-if="error"
          data-testid="mfa-error-message"
          class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-600 dark:bg-red-900/20 dark:text-red-400"
        >
          {{ error }}
        </div>

        <button
          type="submit"
          data-testid="mfa-submit-button"
          :disabled="isLoading || otpCode.length !== 6"
          class="w-full rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:opacity-50"
        >
          {{ isLoading ? 'Verifying...' : 'Verify Code' }}
        </button>
      </form>

      <div class="mt-4 text-center">
        <button
          class="text-sm text-blue-600 hover:underline dark:text-blue-400"
          @click="router.push('/login')"
        >
          Back to Login
        </button>
      </div>
    </div>
  </div>
</template>
