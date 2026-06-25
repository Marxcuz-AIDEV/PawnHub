<script setup lang="ts">
import { onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useCustomerStore } from '@/stores/customer.store'

const route = useRoute()
const customerStore = useCustomerStore()

onMounted(() => {
  const customerId = route.params.id as string
  customerStore.getProfile(customerId)
})

function getSanctionsBadge(status: string): { class: string; label: string } {
  switch (status) {
    case 'CLEAR': return { class: 'bg-green-100 text-green-700', label: 'Clear' }
    case 'FLAGGED': return { class: 'bg-yellow-100 text-yellow-700', label: 'Flagged' }
    case 'BLOCKED': return { class: 'bg-red-100 text-red-700', label: 'Blocked' }
    default: return { class: 'bg-gray-100 text-gray-700', label: status }
  }
}
</script>

<template>
  <div class="p-6" data-testid="customer-profile-page">
    <div v-if="customerStore.isLoading" class="text-center py-12">
      <p class="text-gray-500">Loading customer profile...</p>
    </div>

    <div v-else-if="customerStore.currentCustomer">
      <div class="mb-6 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
            {{ customerStore.currentCustomer.full_name }}
          </h1>
          <p class="text-sm text-gray-500">
            Customer since {{ new Date(customerStore.currentCustomer.created_at).toLocaleDateString() }}
          </p>
        </div>
        <div class="flex gap-2">
          <span
            :class="customerStore.currentCustomer.kyc_verified ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
            class="rounded-full px-3 py-1 text-sm font-medium"
          >
            KYC: {{ customerStore.currentCustomer.kyc_verified ? 'Verified' : 'Not Verified' }}
          </span>
          <span
            :class="getSanctionsBadge(customerStore.currentCustomer.sanctions_status).class"
            class="rounded-full px-3 py-1 text-sm font-medium"
          >
            Sanctions: {{ getSanctionsBadge(customerStore.currentCustomer.sanctions_status).label }}
          </span>
        </div>
      </div>

      <!-- Personal Info Card -->
      <div class="mb-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
          <h2 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-200">Personal Information</h2>
          <div class="grid gap-3 text-sm">
            <div><span class="font-medium text-gray-500">Date of Birth:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.date_of_birth }}</span></div>
            <div><span class="font-medium text-gray-500">Place of Birth:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.place_of_birth }}</span></div>
            <div><span class="font-medium text-gray-500">Nationality:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.nationality }}</span></div>
            <div><span class="font-medium text-gray-500">Address:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.address }}</span></div>
            <div><span class="font-medium text-gray-500">Occupation:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.nature_of_work }}</span></div>
            <div><span class="font-medium text-gray-500">Contact:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.contact_number }}</span></div>
            <div v-if="customerStore.currentCustomer.email"><span class="font-medium text-gray-500">Email:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.email }}</span></div>
          </div>
        </div>

        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
          <h2 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-200">KYC & Compliance</h2>
          <div class="grid gap-3 text-sm">
            <div><span class="font-medium text-gray-500">KYC Verified:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.kyc_verified ? 'Yes' : 'No' }}</span></div>
            <div v-if="customerStore.currentCustomer.kyc_verified_date"><span class="font-medium text-gray-500">Verified Date:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.kyc_verified_date }}</span></div>
            <div v-if="customerStore.currentCustomer.kyc_next_update"><span class="font-medium text-gray-500">Next Update Due:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.kyc_next_update }}</span></div>
            <div><span class="font-medium text-gray-500">Sanctions Status:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.sanctions_status }}</span></div>
            <div><span class="font-medium text-gray-500">Retention Expiry:</span> <span class="text-gray-800 dark:text-white">{{ customerStore.currentCustomer.retention_expiry }}</span></div>
          </div>
        </div>
      </div>

      <!-- ID Documents -->
      <div class="mb-6 rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h2 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-200">ID Documents</h2>
        <div v-if="customerStore.currentCustomer.ids && customerStore.currentCustomer.ids.length > 0">
          <div
            v-for="idDoc in customerStore.currentCustomer.ids"
            :key="idDoc.customer_id_record_id"
            class="mb-2 flex items-center justify-between rounded border p-3"
          >
            <div>
              <span class="font-medium">{{ idDoc.id_type }}</span>
              <span v-if="idDoc.is_primary" class="ml-2 rounded bg-blue-100 px-2 py-0.5 text-xs text-blue-700">Primary</span>
            </div>
            <span
              :class="idDoc.verified ? 'text-green-600' : 'text-yellow-600'"
              class="text-sm"
            >
              {{ idDoc.verified ? '✓ Verified' : 'Pending Verification' }}
            </span>
          </div>
        </div>
        <p v-else class="text-sm text-gray-500">No ID documents on file.</p>
      </div>

      <!-- Loan History -->
      <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h2 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-200">Loan History</h2>
        <div v-if="customerStore.currentCustomer.loans && customerStore.currentCustomer.loans.length > 0">
          <table class="w-full text-left text-sm">
            <thead class="border-b text-xs uppercase text-gray-500">
              <tr>
                <th class="px-3 py-2">Ticket #</th>
                <th class="px-3 py-2">Principal</th>
                <th class="px-3 py-2">Status</th>
                <th class="px-3 py-2">Date</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="loan in customerStore.currentCustomer.loans" :key="loan.loan_id" class="border-b">
                <td class="px-3 py-2 font-mono">{{ loan.ticket_number }}</td>
                <td class="px-3 py-2">₱{{ Number(loan.principal_amount).toLocaleString() }}</td>
                <td class="px-3 py-2">{{ loan.status }}</td>
                <td class="px-3 py-2">{{ loan.loan_date }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <p v-else class="text-sm text-gray-500">No loan history.</p>
      </div>
    </div>
  </div>
</template>
