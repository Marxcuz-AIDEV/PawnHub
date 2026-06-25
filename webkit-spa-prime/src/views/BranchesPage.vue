<script setup lang="ts">
import { ref } from 'vue'
import { mockBranches } from '@/mock/data'

const branches = ref([...mockBranches])
const showForm = ref(false)
const newBranch = ref({
  branch_name: '',
  branch_code: '',
  address: '',
  city_municipality: '',
  province: '',
  contact_number: '',
  bsp_license_number: '',
  bsp_license_expiry: '',
})

function addBranch() {
  branches.value.push({
    branch_id: 'branch-' + Date.now(),
    ...newBranch.value,
    is_active: true,
    total_loans: 0,
    total_customers: 0,
  })
  showForm.value = false
  newBranch.value = { branch_name: '', branch_code: '', address: '', city_municipality: '', province: '', contact_number: '', bsp_license_number: '', bsp_license_expiry: '' }
}

function isLicenseExpiring(expiry: string): boolean {
  const exp = new Date(expiry)
  const today = new Date()
  const daysUntil = Math.ceil((exp.getTime() - today.getTime()) / (1000 * 60 * 60 * 24))
  return daysUntil <= 90
}
</script>

<template>
  <div class="p-6" data-testid="branches-page">
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Branch Management</h1>
      <button
        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
        @click="showForm = !showForm"
      >
        {{ showForm ? 'Cancel' : '+ Add Branch' }}
      </button>
    </div>

    <!-- Add Branch Form -->
    <div v-if="showForm" class="mb-6 rounded-lg bg-white p-6 shadow dark:bg-gray-800">
      <h2 class="mb-4 text-lg font-semibold">New Branch</h2>
      <div class="grid gap-4 md:grid-cols-2">
        <div>
          <label class="mb-1 block text-sm font-medium">Branch Name *</label>
          <input v-model="newBranch.branch_name" type="text" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="e.g., Cebu Branch" />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium">Branch Code *</label>
          <input v-model="newBranch.branch_code" type="text" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="e.g., CEB" maxlength="10" />
        </div>
        <div class="md:col-span-2">
          <label class="mb-1 block text-sm font-medium">Address *</label>
          <input v-model="newBranch.address" type="text" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium">City/Municipality *</label>
          <input v-model="newBranch.city_municipality" type="text" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium">Province *</label>
          <input v-model="newBranch.province" type="text" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium">Contact Number</label>
          <input v-model="newBranch.contact_number" type="text" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium">BSP License Number *</label>
          <input v-model="newBranch.bsp_license_number" type="text" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium">BSP License Expiry *</label>
          <input v-model="newBranch.bsp_license_expiry" type="date" class="w-full rounded-md border px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
        </div>
      </div>
      <button class="mt-4 rounded-md bg-green-600 px-6 py-2 text-white hover:bg-green-700" @click="addBranch">Save Branch</button>
    </div>

    <!-- Branch Cards -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
      <div v-for="branch in branches" :key="branch.branch_id" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <div class="flex items-start justify-between">
          <div>
            <h3 class="font-semibold text-gray-800 dark:text-white">{{ branch.branch_name }}</h3>
            <p class="text-xs font-mono text-gray-500">{{ branch.branch_code }}</p>
          </div>
          <span :class="branch.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'" class="rounded-full px-2 py-0.5 text-xs font-medium">
            {{ branch.is_active ? 'Active' : 'Inactive' }}
          </span>
        </div>

        <div class="mt-4 space-y-2 text-sm text-gray-600 dark:text-gray-400">
          <div class="flex items-center gap-2">
            <i class="pi pi-map-marker text-xs"></i>
            <span>{{ branch.city_municipality }}, {{ branch.province }}</span>
          </div>
          <div class="flex items-center gap-2">
            <i class="pi pi-phone text-xs"></i>
            <span>{{ branch.contact_number }}</span>
          </div>
          <div class="flex items-center gap-2">
            <i class="pi pi-id-card text-xs"></i>
            <span>BSP: {{ branch.bsp_license_number }}</span>
          </div>
          <div class="flex items-center gap-2">
            <i class="pi pi-calendar text-xs"></i>
            <span :class="isLicenseExpiring(branch.bsp_license_expiry) ? 'text-orange-600 font-medium' : ''">
              Expires: {{ branch.bsp_license_expiry }}
              {{ isLicenseExpiring(branch.bsp_license_expiry) ? ' ⚠️' : '' }}
            </span>
          </div>
        </div>

        <div class="mt-4 flex gap-4 border-t pt-3 text-sm">
          <div>
            <span class="text-gray-500">Loans:</span>
            <span class="ml-1 font-medium">{{ branch.total_loans }}</span>
          </div>
          <div>
            <span class="text-gray-500">Customers:</span>
            <span class="ml-1 font-medium">{{ branch.total_customers }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
