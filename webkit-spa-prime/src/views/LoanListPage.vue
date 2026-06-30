<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useLoanStore } from '@/stores/loan.store'
import { anonymizeName } from '@/utils/anonymize'

const router = useRouter()
const loanStore = useLoanStore()

const ticketSearch = ref('')
const statusFilter = ref('')

const statuses = ['ACTIVE', 'MATURED', 'GRACE', 'FOR_AUCTION', 'AUCTIONED', 'REDEEMED', 'RENEWED']

onMounted(() => { loanStore.search() })

function handleSearch() {
  const filters: Record<string, string> = {}
  if (ticketSearch.value) filters.ticket_number = ticketSearch.value
  if (statusFilter.value) filters.status = statusFilter.value
  loanStore.search(filters)
}

function viewLoan(loanId: string) { router.push(`/loans/${loanId}`) }
function createNew() { router.push('/loans/new') }

function getStatusColor(status: string): string {
  const colors: Record<string, string> = {
    ACTIVE: 'bg-green-100 text-green-700',
    MATURED: 'bg-yellow-100 text-yellow-700',
    GRACE: 'bg-orange-100 text-orange-700',
    FOR_AUCTION: 'bg-red-100 text-red-700',
    AUCTIONED: 'bg-gray-100 text-gray-700',
    REDEEMED: 'bg-blue-100 text-blue-700',
    RENEWED: 'bg-purple-100 text-purple-700',
  }
  return colors[status] ?? 'bg-gray-100 text-gray-700'
}
</script>

<template>
  <div class="p-6" data-testid="loan-list-page">
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Pawn Transactions</h1>
      <button
        data-testid="loan-create-button"
        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
        @click="createNew"
      >
        + New Pawn
      </button>
    </div>

    <!-- Search / Filters -->
    <div class="mb-6 flex gap-3">
      <input
        v-model="ticketSearch"
        type="text"
        data-testid="loan-search-input"
        placeholder="Search by ticket number..."
        class="flex-1 rounded-md border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
      />
      <select
        v-model="statusFilter"
        data-testid="loan-status-filter"
        class="rounded-md border border-gray-300 px-4 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
      >
        <option value="">All Statuses</option>
        <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
      </select>
      <button
        data-testid="loan-search-button"
        class="rounded-md bg-gray-600 px-4 py-2 text-sm text-white hover:bg-gray-700"
        @click="handleSearch"
      >
        Search
      </button>
    </div>

    <!-- Loans Table -->
    <div class="overflow-x-auto rounded-lg bg-white shadow dark:bg-gray-800">
      <table class="w-full text-left text-sm" data-testid="loan-table">
        <thead class="border-b bg-gray-50 text-xs uppercase text-gray-600 dark:border-gray-700 dark:bg-gray-700 dark:text-gray-300">
          <tr>
            <th class="px-4 py-3">Ticket #</th>
            <th class="px-4 py-3">Customer</th>
            <th class="px-4 py-3">Principal</th>
            <th class="px-4 py-3">Item</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3">Loan Date</th>
            <th class="px-4 py-3">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="loan in loanStore.loans"
            :key="loan.loan_id"
            class="border-b hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-700"
          >
            <td class="px-4 py-3 font-mono font-medium">{{ loan.ticket_number }}</td>
            <td class="px-4 py-3">{{ anonymizeName(loan.customer?.full_name ?? '—') }}</td>
            <td class="px-4 py-3">₱{{ Number(loan.principal_amount).toLocaleString() }}</td>
            <td class="px-4 py-3 max-w-[200px] truncate">{{ loan.item_description }}</td>
            <td class="px-4 py-3">
              <span :class="getStatusColor(loan.status)" class="rounded-full px-2 py-0.5 text-xs font-medium">
                {{ loan.status }}
              </span>
            </td>
            <td class="px-4 py-3">{{ loan.loan_date }}</td>
            <td class="px-4 py-3">
              <button class="text-blue-600 hover:underline" @click="viewLoan(loan.loan_id)">View</button>
            </td>
          </tr>
          <tr v-if="loanStore.loans.length === 0 && !loanStore.isLoading">
            <td colspan="7" class="px-4 py-8 text-center text-gray-500">No loans found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
