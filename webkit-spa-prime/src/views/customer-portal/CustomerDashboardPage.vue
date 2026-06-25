<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'
import { mockBranches } from '@/mock/data'

const router = useRouter()
const authStore = useAuthStore()
</script>

<template>
  <div class="p-6" data-testid="customer-dashboard">
    <div class="mb-8">
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Welcome, {{ authStore.userName }}</h1>
      <p class="mt-1 text-sm text-gray-500">Manage your pawn transactions</p>
    </div>

    <!-- Quick Actions -->
    <div class="mb-8 grid gap-4 md:grid-cols-3">
      <button class="card group cursor-pointer text-left hover:border-blue-200" @click="router.push('/portal/pawn-item')">
        <div class="flex items-center gap-4">
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-xl group-hover:bg-blue-100">💎</div>
          <div>
            <p class="font-semibold text-gray-900 dark:text-white">Pawn an Item</p>
            <p class="text-xs text-gray-500">Submit item for appraisal</p>
          </div>
        </div>
      </button>

      <button class="card group cursor-pointer text-left hover:border-emerald-200" @click="router.push('/portal/pawn-item')">
        <div class="flex items-center gap-4">
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-xl group-hover:bg-emerald-100">📅</div>
          <div>
            <p class="font-semibold text-gray-900 dark:text-white">Book Appointment</p>
            <p class="text-xs text-gray-500">Schedule branch visit</p>
          </div>
        </div>
      </button>

      <button class="card group cursor-pointer text-left hover:border-purple-200" @click="router.push('/portal/profile')">
        <div class="flex items-center gap-4">
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-xl group-hover:bg-purple-100">📄</div>
          <div>
            <p class="font-semibold text-gray-900 dark:text-white">My Profile</p>
            <p class="text-xs text-gray-500">Edit your info & bank details</p>
          </div>
        </div>
      </button>
    </div>

    <!-- My Active Contracts -->
    <div class="mb-8">
      <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Active Contracts</h2>
      <div class="grid gap-4 md:grid-cols-2">
        <div class="card">
          <div class="flex items-center justify-between mb-3">
            <span class="font-mono text-sm font-medium">MNL-2026-000001</span>
            <span class="badge badge-success">ACTIVE</span>
          </div>
          <p class="text-sm text-gray-700">18k Gold Necklace with pendant, 15.5g</p>
          <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
            <div><span class="text-gray-500">Principal:</span> <span class="font-semibold">₱15,000</span></div>
            <div><span class="text-gray-500">Maturity:</span> <span class="font-semibold">Sep 1, 2026</span></div>
          </div>
          <div class="mt-3 pt-3 border-t flex justify-between items-center">
            <span class="text-xs text-amber-600 font-medium">68 days to maturity</span>
            <button class="text-xs font-medium text-blue-600 hover:text-blue-700">View Details →</button>
          </div>
        </div>

        <div class="card border-amber-200 bg-amber-50/30">
          <div class="flex items-center justify-between mb-3">
            <span class="font-mono text-sm font-medium">MNL-2026-000004</span>
            <span class="badge badge-warning">GRACE</span>
          </div>
          <p class="text-sm text-gray-700">Rolex Submariner Date, Ref. 126610LN</p>
          <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
            <div><span class="text-gray-500">Principal:</span> <span class="font-semibold">₱50,000</span></div>
            <div><span class="text-gray-500">Expired:</span> <span class="font-semibold text-red-600">Apr 20, 2026</span></div>
          </div>
          <div class="mt-3 pt-3 border-t flex justify-between items-center">
            <span class="text-xs text-red-600 font-medium">⚠️ In grace period — redeem soon</span>
            <button class="text-xs font-medium text-blue-600 hover:text-blue-700">Redeem →</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Branches Near Me -->
    <div>
      <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Branches Near You</h2>
      <div class="grid gap-3 md:grid-cols-3">
        <div v-for="b in mockBranches" :key="b.branch_id" class="card">
          <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-sm">🏢</div>
            <div class="flex-1 min-w-0">
              <p class="font-medium text-sm text-gray-900 truncate">{{ b.branch_name }}</p>
              <p class="text-xs text-gray-500 mt-0.5">{{ b.address }}</p>
              <p class="text-xs text-gray-400 mt-1">{{ b.contact_number }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
