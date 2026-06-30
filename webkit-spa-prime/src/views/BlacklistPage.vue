<script setup lang="ts">
import { ref } from 'vue'
import { anonymizeName } from '@/utils/anonymize'

const blacklistedCustomers = ref([
  { customer_id: 'bl-001', name: 'Fernando Marcos', reason: 'Fraudulent ownership declaration — item reported stolen', blacklisted_date: '2025-08-15', blacklisted_by: 'Elena Demo', status: 'ACTIVE' },
  { customer_id: 'bl-002', name: 'Ligaya Santos', reason: 'Repeated structuring of transactions (AMLA red flag)', blacklisted_date: '2025-11-20', blacklisted_by: 'Carlos Demo', status: 'ACTIVE' },
  { customer_id: 'bl-003', name: 'Rodrigo Bautista', reason: 'Attempted pawn of counterfeit jewelry (3 instances)', blacklisted_date: '2026-02-10', blacklisted_by: 'Elena Demo', status: 'ACTIVE' },
])

const showAddForm = ref(false)
const successMsg = ref('')
const newEntry = ref({ name: '', reason: '' })

function addToBlacklist() {
  if (!newEntry.value.name || !newEntry.value.reason) return
  blacklistedCustomers.value.push({
    customer_id: 'bl-' + Date.now(),
    name: newEntry.value.name,
    reason: newEntry.value.reason,
    blacklisted_date: new Date().toISOString().split('T')[0],
    blacklisted_by: 'Current User',
    status: 'ACTIVE',
  })
  showAddForm.value = false
  newEntry.value = { name: '', reason: '' }
  successMsg.value = 'Customer added to blacklist'
  setTimeout(() => { successMsg.value = '' }, 3000)
}

function removeFromBlacklist(id: string) {
  if (!confirm('Remove this customer from the blacklist?')) return
  const entry = blacklistedCustomers.value.find((b) => b.customer_id === id)
  if (entry) entry.status = 'REMOVED'
  successMsg.value = 'Customer removed from blacklist'
  setTimeout(() => { successMsg.value = '' }, 3000)
}
</script>

<template>
  <div class="p-6">
    <div class="page-header">
      <div>
        <h1 class="page-title">Blacklist</h1>
        <p class="page-subtitle">Customers banned from transacting due to fraud or compliance violations</p>
      </div>
      <button class="btn-danger" @click="showAddForm = !showAddForm">
        <i class="pi pi-plus text-xs"></i> {{ showAddForm ? 'Cancel' : 'Add to Blacklist' }}
      </button>
    </div>

    <div v-if="successMsg" class="mb-4 flex items-center gap-2 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 ring-1 ring-inset ring-emerald-200 animate-fade-in">
      <i class="pi pi-check-circle"></i> {{ successMsg }}
    </div>

    <!-- Add Form -->
    <div v-if="showAddForm" class="card mb-6 !p-5 animate-slide-up">
      <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Add Customer to Blacklist</h3>
      <div class="grid gap-4 md:grid-cols-2">
        <div>
          <label class="input-label">Customer Name</label>
          <input v-model="newEntry.name" class="input" placeholder="Full name" />
        </div>
        <div>
          <label class="input-label">Reason for Blacklisting</label>
          <input v-model="newEntry.reason" class="input" placeholder="e.g., Fraudulent declaration, counterfeit items" />
        </div>
      </div>
      <button class="btn-danger mt-4" @click="addToBlacklist">Confirm Blacklist</button>
    </div>

    <!-- Blacklist Table -->
    <div class="table-container">
      <table class="w-full text-left">
        <thead>
          <tr>
            <th class="table-header">Customer</th>
            <th class="table-header">Reason</th>
            <th class="table-header">Date</th>
            <th class="table-header">Blacklisted By</th>
            <th class="table-header">Status</th>
            <th class="table-header text-right">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="entry in blacklistedCustomers" :key="entry.customer_id" class="table-row">
            <td class="table-cell font-medium text-gray-900 dark:text-white">{{ anonymizeName(entry.name) }}</td>
            <td class="table-cell text-xs text-gray-600 dark:text-gray-400 max-w-[250px]">{{ entry.reason }}</td>
            <td class="table-cell text-xs">{{ entry.blacklisted_date }}</td>
            <td class="table-cell text-xs">{{ entry.blacklisted_by }}</td>
            <td class="table-cell"><span :class="entry.status === 'ACTIVE' ? 'badge-danger' : 'badge-neutral'" class="badge">{{ entry.status }}</span></td>
            <td class="table-cell text-right">
              <button v-if="entry.status === 'ACTIVE'" class="text-xs text-blue-600 hover:text-blue-700" @click="removeFromBlacklist(entry.customer_id)">Remove</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="mt-4 text-xs text-gray-400">
      Blacklisted customers are automatically blocked from all transactions across all branches. Removal requires Branch Manager or Owner approval.
    </div>
  </div>
</template>
