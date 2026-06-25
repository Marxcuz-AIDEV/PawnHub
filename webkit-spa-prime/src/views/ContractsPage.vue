<script setup lang="ts">
import { ref, computed } from 'vue'
import { mockContracts, getNotifications } from '@/mock/data'

const statusFilter = ref('')
const contracts = computed(() => {
  if (!statusFilter.value) return mockContracts
  return mockContracts.filter((c) => c.status === statusFilter.value)
})

const notifications = computed(() => getNotifications())

function getStatusColor(status: string): string {
  const colors: Record<string, string> = {
    ACTIVE: 'bg-green-100 text-green-700',
    MATURED: 'bg-yellow-100 text-yellow-700',
    GRACE: 'bg-orange-100 text-orange-700',
    FULFILLED: 'bg-blue-100 text-blue-700',
    DEFAULTED: 'bg-red-100 text-red-700',
    RENEWED: 'bg-purple-100 text-purple-700',
  }
  return colors[status] ?? 'bg-gray-100 text-gray-700'
}

function getDaysLabel(contract: any): string {
  const today = new Date()
  const maturity = new Date(contract.maturity_date)
  const days = Math.ceil((maturity.getTime() - today.getTime()) / (1000 * 60 * 60 * 24))
  if (days > 0) return `${days} days to maturity`
  if (days === 0) return 'Matures today!'
  return `${Math.abs(days)} days past maturity`
}

function getDaysClass(contract: any): string {
  const today = new Date()
  const maturity = new Date(contract.maturity_date)
  const days = Math.ceil((maturity.getTime() - today.getTime()) / (1000 * 60 * 60 * 24))
  if (days <= 0) return 'text-red-600 font-bold'
  if (days <= 7) return 'text-red-500'
  if (days <= 30) return 'text-orange-500'
  return 'text-gray-500'
}
</script>

<template>
  <div class="p-6" data-testid="contracts-page">
    <h1 class="mb-6 text-2xl font-bold text-gray-800 dark:text-white">Contracts</h1>

    <!-- Notifications Banner -->
    <div v-if="notifications.length > 0" class="mb-6">
      <div
        v-for="notif in notifications"
        :key="notif.id"
        :class="notif.type === 'URGENT' ? 'border-red-200 bg-red-50' : 'border-yellow-200 bg-yellow-50'"
        class="mb-2 flex items-center gap-3 rounded-lg border p-3"
      >
        <span :class="notif.type === 'URGENT' ? 'text-red-500' : 'text-yellow-500'" class="text-xl">
          {{ notif.type === 'URGENT' ? '🚨' : '⚠️' }}
        </span>
        <div class="flex-1">
          <p class="text-sm font-medium" :class="notif.type === 'URGENT' ? 'text-red-700' : 'text-yellow-700'">
            {{ notif.title }}
          </p>
          <p class="text-xs text-gray-600">{{ notif.message }}</p>
        </div>
      </div>
    </div>

    <!-- Filter -->
    <div class="mb-4 flex gap-3">
      <select
        v-model="statusFilter"
        data-testid="contract-status-filter"
        class="rounded-md border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
      >
        <option value="">All Statuses</option>
        <option value="ACTIVE">Active</option>
        <option value="MATURED">Matured</option>
        <option value="GRACE">Grace Period</option>
        <option value="FULFILLED">Fulfilled (Redeemed)</option>
        <option value="RENEWED">Renewed</option>
      </select>
      <div class="flex-1"></div>
      <div class="text-sm text-gray-500 self-center">{{ contracts.length }} contracts</div>
    </div>

    <!-- Contracts Table -->
    <div class="overflow-x-auto rounded-lg bg-white shadow dark:bg-gray-800">
      <table class="w-full text-left text-sm" data-testid="contracts-table">
        <thead class="border-b bg-gray-50 text-xs uppercase text-gray-600 dark:border-gray-700 dark:bg-gray-700 dark:text-gray-300">
          <tr>
            <th class="px-4 py-3">Contract #</th>
            <th class="px-4 py-3">Customer</th>
            <th class="px-4 py-3">Item</th>
            <th class="px-4 py-3">Principal</th>
            <th class="px-4 py-3">Start Date</th>
            <th class="px-4 py-3">Maturity</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3">Days</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="contract in contracts"
            :key="contract.contract_id"
            class="border-b hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700"
          >
            <td class="px-4 py-3 font-mono font-medium">{{ contract.contract_number }}</td>
            <td class="px-4 py-3">{{ contract.customer_name }}</td>
            <td class="px-4 py-3 max-w-[200px] truncate">{{ contract.item_description }}</td>
            <td class="px-4 py-3">₱{{ contract.principal_amount.toLocaleString() }}</td>
            <td class="px-4 py-3">{{ contract.start_date }}</td>
            <td class="px-4 py-3">{{ contract.maturity_date }}</td>
            <td class="px-4 py-3">
              <span :class="getStatusColor(contract.status)" class="rounded-full px-2 py-0.5 text-xs font-medium">
                {{ contract.status }}
              </span>
            </td>
            <td class="px-4 py-3">
              <span :class="getDaysClass(contract)" class="text-xs">
                {{ getDaysLabel(contract) }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
