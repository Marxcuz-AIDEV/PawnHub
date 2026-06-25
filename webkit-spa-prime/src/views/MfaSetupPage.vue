<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'

const router = useRouter()
const authStore = useAuthStore()

const qrCodeUrl = ref('')
const secretKey = ref('')
const backupCodes = ref<string[]>([])
const verificationCode = ref('')
const isLoading = ref(false)
const error = ref<string | null>(null)
const step = ref<'scan' | 'verify' | 'backup'>('scan')

onMounted(async () => {
  await loadSetupData()
})

async function loadSetupData() {
  try {
    const response = await fetch(`${import.meta.env.VITE_API_URL}/api/v1/auth/mfa/setup`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${authStore.token}`,
      },
    })
    const data = await response.json()
    if (data.success) {
      qrCodeUrl.value = data.data.qr_code_url
      secretKey.value = data.data.secret
      backupCodes.value = data.data.backup_codes
    }
  } catch (e) {
    error.value = 'Failed to load MFA setup data.'
  }
}

async function confirmSetup() {
  if (verificationCode.value.length !== 6) return

  isLoading.value = true
  error.value = null

  try {
    const response = await fetch(`${import.meta.env.VITE_API_URL}/api/v1/auth/mfa/confirm`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${authStore.token}`,
      },
      body: JSON.stringify({ otp_code: verificationCode.value }),
    })
    const data = await response.json()

    if (data.success) {
      step.value = 'backup'
    } else {
      error.value = 'Invalid code. Please try again.'
      verificationCode.value = ''
    }
  } catch (e) {
    error.value = 'Network error.'
  } finally {
    isLoading.value = false
  }
}

function completeSetup() {
  router.push('/dashboard')
}
</script>

<template>
  <div class="flex min-h-screen items-center justify-center bg-gray-100 dark:bg-gray-900 p-4">
    <div class="w-full max-w-lg rounded-lg bg-white p-8 shadow-md dark:bg-gray-800">
      <h2 class="mb-6 text-center text-2xl font-bold text-gray-800 dark:text-white">
        Set Up Two-Factor Authentication
      </h2>

      <!-- Step 1: Scan QR Code -->
      <div v-if="step === 'scan'" data-testid="mfa-setup-scan">
        <div class="mb-4 rounded-md bg-blue-50 p-4 text-sm text-blue-700 dark:bg-blue-900/20 dark:text-blue-300">
          <p class="font-medium">MFA is mandatory for all accounts.</p>
          <p class="mt-1">Install an authenticator app (Google Authenticator, Authy) and scan the QR code below.</p>
        </div>

        <div class="mb-6 flex justify-center">
          <img
            v-if="qrCodeUrl"
            :src="qrCodeUrl"
            alt="MFA QR Code"
            class="h-48 w-48 rounded border"
          />
          <div v-else class="flex h-48 w-48 items-center justify-center rounded border bg-gray-100">
            Loading...
          </div>
        </div>

        <p class="mb-2 text-center text-xs text-gray-500">
          Can't scan? Enter this key manually:
        </p>
        <p class="mb-6 text-center font-mono text-sm text-gray-700 dark:text-gray-300">
          {{ secretKey }}
        </p>

        <div class="mb-4">
          <label class="mb-2 block text-sm font-medium text-gray-600 dark:text-gray-300">
            Enter verification code from app:
          </label>
          <input
            v-model="verificationCode"
            type="text"
            maxlength="6"
            inputmode="numeric"
            data-testid="mfa-setup-code-input"
            class="w-full rounded-md border border-gray-300 px-4 py-3 text-center text-xl tracking-widest focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            placeholder="000000"
          />
        </div>

        <div v-if="error" class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-600">
          {{ error }}
        </div>

        <button
          data-testid="mfa-setup-confirm-button"
          :disabled="isLoading || verificationCode.length !== 6"
          class="w-full rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:opacity-50"
          @click="confirmSetup"
        >
          {{ isLoading ? 'Verifying...' : 'Verify & Enable MFA' }}
        </button>
      </div>

      <!-- Step 2: Backup Codes -->
      <div v-if="step === 'backup'" data-testid="mfa-setup-backup">
        <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/20 dark:text-green-300">
          <p class="font-medium">MFA enabled successfully!</p>
          <p class="mt-1">Save these backup codes in a safe place. Each code can only be used once.</p>
        </div>

        <div class="mb-6 grid grid-cols-2 gap-2 rounded-md bg-gray-50 p-4 dark:bg-gray-700">
          <code
            v-for="code in backupCodes"
            :key="code"
            class="rounded bg-white px-2 py-1 text-center text-sm dark:bg-gray-600 dark:text-white"
          >
            {{ code }}
          </code>
        </div>

        <button
          data-testid="mfa-setup-complete-button"
          class="w-full rounded-md bg-green-600 px-4 py-2 font-medium text-white hover:bg-green-700"
          @click="completeSetup"
        >
          I've Saved My Codes — Continue
        </button>
      </div>
    </div>
  </div>
</template>
