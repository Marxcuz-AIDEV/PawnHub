<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'
import { QUICK_LOGIN_USERS } from '@/typings/auth.types'
import type { QuickLoginUser } from '@/typings/auth.types'

const router = useRouter()
const authStore = useAuthStore()

const email = ref('')
const password = ref('')
const showQuickLogin = ref(import.meta.env.VITE_QUICK_LOGIN_ENABLED === 'true')
const appMode = ref(import.meta.env.MODE)

async function handleLogin() {
  const result = await authStore.login(email.value, password.value)
  if (result.success) {
    if (result.mfa_required) {
      router.push('/mfa')
    } else {
      router.push('/dashboard')
    }
  }
}

async function handleQuickLogin(user: QuickLoginUser) {
  const result = await authStore.quickLogin(user.role)
  if (result.success) {
    if (user.role === 'CUSTOMER') {
      router.push('/portal/dashboard')
    } else {
      router.push('/dashboard')
    }
  }
}
</script>

<template>
  <div class="flex min-h-screen">
    <!-- Left Panel — Branding -->
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 relative overflow-hidden">
      <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PHBhdGggZD0iTTM2IDM0djZoNnYtNmgtNnptMCAwaC02djZoNnYtNnoiLz48L2c+PC9nPjwvc3ZnPg==')] opacity-50"></div>
      <div class="relative z-10 flex flex-col justify-center px-16">
        <div class="mb-8">
          <div class="flex items-center gap-3 mb-6">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/10 backdrop-blur-sm">
              <span class="text-2xl">💎</span>
            </div>
            <div>
              <h1 class="text-2xl font-bold text-white">Pawnshop LMS</h1>
              <p class="text-sm text-blue-200">Loan Monitoring System</p>
            </div>
          </div>
        </div>
        <h2 class="text-4xl font-bold text-white leading-tight mb-4">
          Modern Pawnshop<br>Management
        </h2>
        <p class="text-lg text-blue-100 leading-relaxed max-w-md">
          End-to-end pawn transaction lifecycle management with full Philippine regulatory compliance. BSP, AMLA, RA 10173 — all covered.
        </p>
        <div class="mt-12 grid grid-cols-3 gap-6">
          <div class="text-center">
            <p class="text-3xl font-bold text-white">6</p>
            <p class="text-xs text-blue-200 mt-1">Laws Compliant</p>
          </div>
          <div class="text-center">
            <p class="text-3xl font-bold text-white">5</p>
            <p class="text-xs text-blue-200 mt-1">User Roles</p>
          </div>
          <div class="text-center">
            <p class="text-3xl font-bold text-white">∞</p>
            <p class="text-xs text-blue-200 mt-1">Branches</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Panel — Login Form -->
    <div class="flex flex-1 items-center justify-center p-8 bg-gray-50 dark:bg-gray-950">
      <div class="w-full max-w-md">
        <!-- Mobile logo -->
        <div class="lg:hidden mb-8 text-center">
          <div class="flex items-center justify-center gap-2 mb-2">
            <span class="text-3xl">💎</span>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Pawnshop LMS</h1>
          </div>
          <p class="text-sm text-gray-500">Loan Monitoring System</p>
        </div>

        <!-- Login Form -->
        <div class="card p-8">
          <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Welcome back</h2>
            <p class="mt-1 text-sm text-gray-500">Sign in to your account</p>
          </div>

          <form data-testid="login-form" @submit.prevent="handleLogin">
            <div class="mb-4">
              <label class="input-label">Email address</label>
              <input
                v-model="email"
                type="email"
                data-testid="login-email-input"
                class="input"
                placeholder="name@company.com"
                required
              />
            </div>

            <div class="mb-6">
              <label class="input-label">Password</label>
              <input
                v-model="password"
                type="password"
                data-testid="login-password-input"
                class="input"
                placeholder="••••••••"
                required
              />
            </div>

            <div
              v-if="authStore.error"
              data-testid="login-error-message"
              class="mb-4 flex items-center gap-2 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 ring-1 ring-inset ring-red-200"
            >
              <i class="pi pi-exclamation-circle"></i>
              {{ authStore.error }}
            </div>

            <button type="submit" data-testid="login-submit-button" :disabled="authStore.isLoading" class="btn-primary w-full">
              {{ authStore.isLoading ? 'Signing in...' : 'Sign in' }}
            </button>
          </form>

          <div class="mt-6 text-center">
            <router-link to="/register" class="text-sm font-medium text-blue-600 hover:text-blue-700">
              Staff account →
            </router-link>
            <span class="mx-2 text-gray-300">|</span>
            <router-link to="/portal/register" class="text-sm font-medium text-emerald-600 hover:text-emerald-700">
              Customer registration →
            </router-link>
          </div>
        </div>

        <!-- Quick Login (Dev Only) -->
        <div
          v-if="showQuickLogin"
          data-testid="quick-login-panel"
          class="mt-6 rounded-xl border-2 border-dashed border-amber-200 bg-amber-50/50 p-6 dark:border-amber-800 dark:bg-amber-950/20"
        >
          <div class="mb-4 flex items-center justify-between">
            <div>
              <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-300">Quick Login</h3>
              <p class="text-xs text-amber-600 dark:text-amber-500">Development mode</p>
            </div>
            <span class="badge badge-warning">{{ appMode }}</span>
          </div>

          <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
            <button
              v-for="user in QUICK_LOGIN_USERS"
              :key="user.role"
              :data-testid="`quick-login-${user.role.toLowerCase()}`"
              :disabled="authStore.isLoading"
              class="flex flex-col items-center gap-1.5 rounded-lg border border-amber-200 bg-white px-3 py-3 text-center transition hover:border-amber-400 hover:shadow-sm active:scale-95 disabled:opacity-50 dark:border-amber-800 dark:bg-gray-900"
              @click="handleQuickLogin(user)"
            >
              <i :class="user.icon" class="text-lg text-amber-600"></i>
              <span class="text-xs font-medium text-gray-700 dark:text-gray-300">{{ user.label }}</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
