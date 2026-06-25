<script setup lang="ts">
import { useRouter } from 'vue-router'

const router = useRouter()
</script>

<template>
  <div class="flex min-h-screen items-center justify-center bg-gray-100 dark:bg-gray-900 p-4">
    <div class="text-center">
      <div class="mb-4 text-6xl">🚫</div>
      <h1 class="mb-2 text-2xl font-bold text-gray-800 dark:text-white">Access Denied</h1>
      <p class="mb-6 text-gray-500 dark:text-gray-400">
        You do not have permission to access this page.
      </p>
      <button
        data-testid="unauthorized-back-button"
        class="rounded-md bg-blue-600 px-6 py-2 font-medium text-white hover:bg-blue-700"
        @click="router.push('/dashboard')"
      >
        Back to Dashboard
      </button>
    </div>
  </div>
</template>
