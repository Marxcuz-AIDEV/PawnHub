<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useCustomerStore } from '@/stores/customer.store'
import { mockCustomers } from '@/mock/data'
import { anonymizeName, anonymizeContact } from '@/utils/anonymize'

const router = useRouter()
const customerStore = useCustomerStore()

const searchQuery = ref('')
const showSuggestions = ref(false)

const suggestions = computed(() => {
  if (!searchQuery.value || searchQuery.value.length < 1) return []
  const q = searchQuery.value.toLowerCase()
  return mockCustomers.filter(
    (c) =>
      c.full_name.toLowerCase().includes(q) ||
      c.contact_number.includes(q) ||
      (c.email && c.email.toLowerCase().includes(q))
  ).slice(0, 5)
})

function onSearchInput() {
  showSuggestions.value = true
}

function hideSuggestions() {
  setTimeout(() => { showSuggestions.value = false }, 200)
}

function selectSuggestion(customer: any) {
  showSuggestions.value = false
  router.push(`/customers/${customer.customer_id}`)
}

onMounted(() => {
  customerStore.search('')
})

function handleSearch() {
  customerStore.search(searchQuery.value)
}

function viewProfile(customerId: string) {
  router.push(`/customers/${customerId}`)
}

function createNew() {
  router.push('/customers/new')
}

function getSanctionsBadgeClass(status: string): string {
  switch (status) {
    case 'CLEAR': return 'bg-green-100 text-green-700'
    case 'FLAGGED': return 'bg-yellow-100 text-yellow-700'
    case 'BLOCKED': return 'bg-red-100 text-red-700'
    default: return 'bg-gray-100 text-gray-700'
  }
}
</script>

<template>
  <div class="p-6" data-testid="customer-list-page">
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Customers</h1>
      <button
        data-testid="customer-create-button"
        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
        @click="createNew"
      >
        + New Customer
      </button>
    </div>

    <!-- Search Bar -->
    <div class="mb-6 relative">
      <form class="flex gap-3" @submit.prevent="handleSearch">
        <div class="relative flex-1">
          <input
            v-model="searchQuery"
            type="text"
            data-testid="customer-search-input"
            placeholder="Search by name or contact number..."
            class="w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            @input="onSearchInput"
            @focus="showSuggestions = true"
            @blur="hideSuggestions"
          />
          <!-- Autocomplete Suggestions -->
          <div
            v-if="showSuggestions && suggestions.length > 0"
            class="absolute z-50 mt-1 w-full rounded-md border border-gray-200 bg-white shadow-lg dark:border-gray-600 dark:bg-gray-800"
            data-testid="customer-suggestions"
          >
            <div
              v-for="suggestion in suggestions"
              :key="suggestion.customer_id"
              class="cursor-pointer px-4 py-3 hover:bg-blue-50 dark:hover:bg-gray-700 border-b last:border-b-0"
              @mousedown.prevent="selectSuggestion(suggestion)"
            >
              <div class="font-medium text-gray-800 dark:text-white">{{ anonymizeName(suggestion.full_name) }}</div>
              <div class="flex gap-3 text-xs text-gray-500">
                <span>{{ anonymizeContact(suggestion.contact_number) }}</span>
                <span :class="suggestion.kyc_verified ? 'text-green-600' : 'text-red-500'">
                  {{ suggestion.kyc_verified ? '✓ KYC' : '✗ KYC' }}
                </span>
                <span :class="suggestion.sanctions_status === 'CLEAR' ? 'text-green-600' : 'text-red-500'">
                  {{ suggestion.sanctions_status }}
                </span>
              </div>
            </div>
          </div>
        </div>
        <button
          type="submit"
          data-testid="customer-search-button"
          class="rounded-md bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700"
        >
          Search
        </button>
      </form>
    </div>

    <!-- Results Table -->
    <div class="overflow-x-auto rounded-lg bg-white shadow dark:bg-gray-800">
      <table class="w-full text-left text-sm" data-testid="customer-table">
        <thead class="border-b bg-gray-50 text-xs uppercase text-gray-600 dark:border-gray-700 dark:bg-gray-700 dark:text-gray-300">
          <tr>
            <th class="px-4 py-3">Name</th>
            <th class="px-4 py-3">Contact</th>
            <th class="px-4 py-3">KYC Status</th>
            <th class="px-4 py-3">Sanctions</th>
            <th class="px-4 py-3">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="customer in customerStore.customers"
            :key="customer.customer_id"
            class="border-b hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700"
          >
            <td class="px-4 py-3 font-medium text-gray-800 dark:text-white">
              {{ anonymizeName(customer.full_name) }}
            </td>
            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
              {{ anonymizeContact(customer.contact_number) }}
            </td>
            <td class="px-4 py-3">
              <span
                :class="customer.kyc_verified ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                class="rounded-full px-2 py-0.5 text-xs font-medium"
              >
                {{ customer.kyc_verified ? 'Verified' : 'Not Verified' }}
              </span>
            </td>
            <td class="px-4 py-3">
              <span
                :class="getSanctionsBadgeClass(customer.sanctions_status)"
                class="rounded-full px-2 py-0.5 text-xs font-medium"
              >
                {{ customer.sanctions_status }}
              </span>
            </td>
            <td class="px-4 py-3">
              <button
                :data-testid="`customer-view-${customer.customer_id}`"
                class="text-blue-600 hover:underline"
                @click="viewProfile(customer.customer_id)"
              >
                View
              </button>
            </td>
          </tr>
          <tr v-if="customerStore.customers.length === 0 && !customerStore.isLoading">
            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
              No customers found.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="customerStore.pagination" class="mt-4 flex items-center justify-between text-sm text-gray-500">
      <span>
        Showing {{ customerStore.pagination.current_page }} of {{ customerStore.pagination.last_page }} pages
        ({{ customerStore.pagination.total }} total)
      </span>
      <div class="flex gap-2">
        <button
          :disabled="customerStore.pagination.current_page <= 1"
          class="rounded border px-3 py-1 disabled:opacity-50"
          @click="customerStore.search(searchQuery, customerStore.pagination!.current_page - 1)"
        >
          Previous
        </button>
        <button
          :disabled="customerStore.pagination.current_page >= customerStore.pagination.last_page"
          class="rounded border px-3 py-1 disabled:opacity-50"
          @click="customerStore.search(searchQuery, customerStore.pagination!.current_page + 1)"
        >
          Next
        </button>
      </div>
    </div>
  </div>
</template>
