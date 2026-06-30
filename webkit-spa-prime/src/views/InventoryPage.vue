<script setup lang="ts">
import { ref, computed } from 'vue'
import { mockInventory } from '@/mock/data'
import { anonymizeName } from '@/utils/anonymize'

const statusFilter = ref('')
const searchQuery = ref('')

const inventory = computed(() => {
  let results = [...mockInventory]
  if (statusFilter.value) results = results.filter((i) => i.status === statusFilter.value)
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    results = results.filter((i) =>
      i.item_description.toLowerCase().includes(q) ||
      i.ticket_number.toLowerCase().includes(q) ||
      i.storage_location.toLowerCase().includes(q) ||
      i.customer_name.toLowerCase().includes(q)
    )
  }
  return results
})

const inStorageCount = computed(() => mockInventory.filter((i) => i.status === 'IN_STORAGE').length)
const releasedCount = computed(() => mockInventory.filter((i) => i.status.startsWith('RELEASED')).length)

function getStatusColor(status: string): string {
  if (status === 'IN_STORAGE') return 'bg-green-100 text-green-700'
  if (status === 'RELEASED_REDEEMED') return 'bg-blue-100 text-blue-700'
  if (status === 'RELEASED_AUCTIONED') return 'bg-gray-100 text-gray-700'
  return 'bg-gray-100 text-gray-700'
}
</script>

<template>
  <div class="p-6" data-testid="inventory-page">
    <h1 class="mb-6 text-2xl font-bold text-gray-800 dark:text-white">Inventory</h1>

    <!-- Summary Cards -->
    <div class="mb-6 grid gap-4 md:grid-cols-3">
      <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500">In Storage</h3>
        <p class="mt-1 text-2xl font-bold text-green-600">{{ inStorageCount }}</p>
      </div>
      <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500">Released</h3>
        <p class="mt-1 text-2xl font-bold text-blue-600">{{ releasedCount }}</p>
      </div>
      <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <h3 class="text-sm font-medium text-gray-500">Total Items</h3>
        <p class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ mockInventory.length }}</p>
      </div>
    </div>

    <!-- Search & Filter -->
    <div class="mb-4 flex gap-3">
      <input
        v-model="searchQuery"
        type="text"
        placeholder="Search item, ticket, location, customer..."
        class="flex-1 rounded-md border px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
      />
      <select v-model="statusFilter" class="rounded-md border px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
        <option value="">All</option>
        <option value="IN_STORAGE">In Storage</option>
        <option value="RELEASED_REDEEMED">Released (Redeemed)</option>
        <option value="RELEASED_AUCTIONED">Released (Auctioned)</option>
      </select>
    </div>

    <!-- Inventory Table -->
    <div class="overflow-x-auto rounded-lg bg-white shadow dark:bg-gray-800">
      <table class="w-full text-left text-sm">
        <thead class="border-b bg-gray-50 text-xs uppercase text-gray-600 dark:border-gray-700 dark:bg-gray-700 dark:text-gray-300">
          <tr>
            <th class="px-4 py-3">Ticket #</th>
            <th class="px-4 py-3">Item</th>
            <th class="px-4 py-3">Customer</th>
            <th class="px-4 py-3">Location</th>
            <th class="px-4 py-3">Condition</th>
            <th class="px-4 py-3">Intake Date</th>
            <th class="px-4 py-3">Insured</th>
            <th class="px-4 py-3">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="item in inventory"
            :key="item.inventory_id"
            class="border-b hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700"
          >
            <td class="px-4 py-3 font-mono">{{ item.ticket_number }}</td>
            <td class="px-4 py-3 max-w-[200px] truncate">{{ item.item_description }}</td>
            <td class="px-4 py-3">{{ anonymizeName(item.customer_name) }}</td>
            <td class="px-4 py-3 font-mono text-xs">{{ item.storage_location }}</td>
            <td class="px-4 py-3">{{ item.intake_condition }}</td>
            <td class="px-4 py-3">{{ item.intake_date }}</td>
            <td class="px-4 py-3">
              <span :class="item.is_insured ? 'text-green-600' : 'text-red-600'">
                {{ item.is_insured ? '✓' : '✗' }}
              </span>
            </td>
            <td class="px-4 py-3">
              <span :class="getStatusColor(item.status)" class="rounded-full px-2 py-0.5 text-xs font-medium">
                {{ item.status.replace('RELEASED_', '') }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
