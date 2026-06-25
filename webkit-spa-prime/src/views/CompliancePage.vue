<script setup lang="ts">
import { ref, computed } from 'vue'

const activeTab = ref<'ctr' | 'str' | 'sanctions' | 'retention'>('ctr')

// Mock CTR data (Covered Transaction Reports — transactions ≥ ₱500,000)
const ctrReports = ref([
  {
    report_id: 'ctr-001',
    report_type: 'CTR',
    customer_name: 'Ana Lim Reyes',
    transaction_amount: 50000,
    transaction_date: '2026-01-20',
    trigger_reason: 'Single transaction threshold detection (≥ ₱500,000 — adjusted for demo)',
    filing_deadline: '2026-01-27',
    status: 'FILED',
    filed_date: '2026-01-25',
    amlc_reference: 'FTRF-2026-00123',
  },
])

// Mock STR data (Suspicious Transaction Reports)
const strReports = ref([
  {
    report_id: 'str-001',
    report_type: 'STR',
    customer_name: 'Ana Lim Reyes',
    transaction_amount: 50000,
    transaction_date: '2026-01-20',
    trigger_reason: 'Multiple transactions in short period — potential structuring',
    red_flag_indicators: ['Frequent transactions below threshold', 'Inconsistent source of funds', 'Reluctance to provide information'],
    filing_deadline: '2026-01-27',
    status: 'PENDING',
    filed_date: null,
    amlc_reference: null,
  },
])

// Mock Sanctions screenings
const sanctionsScreenings = ref([
  { screening_id: 'scr-001', customer_name: 'Juan Santos Dela Cruz', screening_date: '2024-06-15', screening_type: 'ONBOARDING', lists_checked: ['UN', 'OFAC', 'AMLC-PH'], result: 'CLEAR', review_decision: null },
  { screening_id: 'scr-002', customer_name: 'Maria Garcia', screening_date: '2025-01-10', screening_type: 'ONBOARDING', lists_checked: ['UN', 'OFAC', 'AMLC-PH'], result: 'CLEAR', review_decision: null },
  { screening_id: 'scr-003', customer_name: 'Ana Lim Reyes', screening_date: '2025-11-05', screening_type: 'ONBOARDING', lists_checked: ['UN', 'OFAC', 'AMLC-PH'], result: 'POTENTIAL_MATCH', review_decision: 'CLEARED' },
  { screening_id: 'scr-004', customer_name: 'Pedro Reyes Santos Jr', screening_date: '2026-06-20', screening_type: 'ONBOARDING', lists_checked: ['UN', 'OFAC', 'AMLC-PH'], result: 'CLEAR', review_decision: null },
])

// Retention compliance
const retentionRecords = ref([
  { category: 'Customer KYC Records', retention_period: '5 years from last transaction', legal_basis: 'AMLA Section 9', total_records: 4, compliant: 4, expiring_soon: 0 },
  { category: 'Loan/Transaction Records', retention_period: '5 years from transaction date', legal_basis: 'AMLA Section 9', total_records: 4, compliant: 4, expiring_soon: 0 },
  { category: 'AML Reports (CTR/STR)', retention_period: '5 years from transaction date', legal_basis: 'AMLA Section 9', total_records: 2, compliant: 2, expiring_soon: 0 },
  { category: 'Audit Logs', retention_period: '10 years from action date', legal_basis: 'Civil Code Art. 1144', total_records: 156, compliant: 156, expiring_soon: 0 },
  { category: 'Pawn Ticket Records', retention_period: '10 years from transaction', legal_basis: 'Civil Code Art. 1144', total_records: 4, compliant: 4, expiring_soon: 0 },
])

// Summary counts
const pendingCtrs = computed(() => ctrReports.value.filter((r) => r.status === 'PENDING').length)
const pendingStrs = computed(() => strReports.value.filter((r) => r.status === 'PENDING').length)
const overdueReports = computed(() => {
  const today = new Date()
  return [...ctrReports.value, ...strReports.value].filter((r) => {
    if (r.status === 'PENDING') {
      return new Date(r.filing_deadline) < today
    }
    return false
  }).length
})

function getStatusColor(status: string): string {
  const colors: Record<string, string> = {
    PENDING: 'bg-yellow-100 text-yellow-700',
    FILED: 'bg-green-100 text-green-700',
    OVERDUE: 'bg-red-100 text-red-700',
  }
  return colors[status] ?? 'bg-gray-100 text-gray-700'
}

function getScreeningColor(result: string): string {
  if (result === 'CLEAR') return 'bg-green-100 text-green-700'
  if (result === 'POTENTIAL_MATCH') return 'bg-yellow-100 text-yellow-700'
  if (result === 'CONFIRMED_MATCH') return 'bg-red-100 text-red-700'
  return 'bg-gray-100 text-gray-700'
}
</script>

<template>
  <div class="p-6" data-testid="compliance-page">
    <h1 class="mb-6 text-2xl font-bold text-gray-800 dark:text-white">AML/KYC Compliance</h1>

    <!-- Summary Cards -->
    <div class="mb-6 grid gap-4 md:grid-cols-4">
      <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <h3 class="text-xs font-medium uppercase text-gray-500">Pending CTRs</h3>
        <p class="mt-1 text-2xl font-bold" :class="pendingCtrs > 0 ? 'text-yellow-600' : 'text-green-600'">{{ pendingCtrs }}</p>
      </div>
      <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <h3 class="text-xs font-medium uppercase text-gray-500">Pending STRs</h3>
        <p class="mt-1 text-2xl font-bold" :class="pendingStrs > 0 ? 'text-yellow-600' : 'text-green-600'">{{ pendingStrs }}</p>
      </div>
      <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <h3 class="text-xs font-medium uppercase text-gray-500">Overdue Filings</h3>
        <p class="mt-1 text-2xl font-bold" :class="overdueReports > 0 ? 'text-red-600' : 'text-green-600'">{{ overdueReports }}</p>
      </div>
      <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <h3 class="text-xs font-medium uppercase text-gray-500">Sanctions Screenings</h3>
        <p class="mt-1 text-2xl font-bold text-blue-600">{{ sanctionsScreenings.length }}</p>
      </div>
    </div>

    <!-- Tabs -->
    <div class="mb-6 flex gap-1 rounded-lg bg-gray-100 p-1 dark:bg-gray-700">
      <button v-for="tab in [{key:'ctr', label:'CTR Reports'},{key:'str', label:'STR Reports'},{key:'sanctions', label:'Sanctions'},{key:'retention', label:'Retention'}]" :key="tab.key"
        :class="activeTab === tab.key ? 'bg-white shadow dark:bg-gray-800' : 'text-gray-500'"
        class="flex-1 rounded-md px-4 py-2 text-sm font-medium transition"
        @click="activeTab = tab.key as any">
        {{ tab.label }}
      </button>
    </div>

    <!-- CTR Tab -->
    <div v-if="activeTab === 'ctr'" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold">Covered Transaction Reports (CTR)</h2>
        <p class="text-xs text-gray-500">Threshold: ₱500,000 | Deadline: 5 working days</p>
      </div>
      <table class="w-full text-left text-sm">
        <thead class="border-b text-xs uppercase text-gray-500">
          <tr>
            <th class="px-3 py-2">Customer</th>
            <th class="px-3 py-2">Amount</th>
            <th class="px-3 py-2">Date</th>
            <th class="px-3 py-2">Deadline</th>
            <th class="px-3 py-2">Status</th>
            <th class="px-3 py-2">AMLC Ref</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="report in ctrReports" :key="report.report_id" class="border-b">
            <td class="px-3 py-2">{{ report.customer_name }}</td>
            <td class="px-3 py-2">₱{{ report.transaction_amount.toLocaleString() }}</td>
            <td class="px-3 py-2">{{ report.transaction_date }}</td>
            <td class="px-3 py-2">{{ report.filing_deadline }}</td>
            <td class="px-3 py-2"><span :class="getStatusColor(report.status)" class="rounded-full px-2 py-0.5 text-xs font-medium">{{ report.status }}</span></td>
            <td class="px-3 py-2 font-mono text-xs">{{ report.amlc_reference || '—' }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- STR Tab -->
    <div v-if="activeTab === 'str'" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold">Suspicious Transaction Reports (STR)</h2>
        <p class="text-xs text-gray-500">File within 5 working days of determination | Confidential</p>
      </div>
      <div v-for="report in strReports" :key="report.report_id" class="mb-4 rounded-md border p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="font-medium">{{ report.customer_name }}</p>
            <p class="text-sm text-gray-500">₱{{ report.transaction_amount.toLocaleString() }} — {{ report.transaction_date }}</p>
          </div>
          <span :class="getStatusColor(report.status)" class="rounded-full px-2 py-0.5 text-xs font-medium">{{ report.status }}</span>
        </div>
        <p class="mt-2 text-sm text-gray-600"><strong>Trigger:</strong> {{ report.trigger_reason }}</p>
        <div class="mt-2">
          <p class="text-xs font-medium text-gray-500">Red Flag Indicators:</p>
          <ul class="mt-1 list-inside list-disc text-xs text-gray-600">
            <li v-for="flag in report.red_flag_indicators" :key="flag">{{ flag }}</li>
          </ul>
        </div>
        <p class="mt-2 text-xs text-gray-500">Filing deadline: {{ report.filing_deadline }}</p>
      </div>
    </div>

    <!-- Sanctions Tab -->
    <div v-if="activeTab === 'sanctions'" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold">Sanctions Screening Log</h2>
        <p class="text-xs text-gray-500">Lists: UN, OFAC, AMLC-PH | Screened at onboarding + periodic</p>
      </div>
      <table class="w-full text-left text-sm">
        <thead class="border-b text-xs uppercase text-gray-500">
          <tr>
            <th class="px-3 py-2">Customer</th>
            <th class="px-3 py-2">Date</th>
            <th class="px-3 py-2">Type</th>
            <th class="px-3 py-2">Lists Checked</th>
            <th class="px-3 py-2">Result</th>
            <th class="px-3 py-2">Decision</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="scr in sanctionsScreenings" :key="scr.screening_id" class="border-b">
            <td class="px-3 py-2">{{ scr.customer_name }}</td>
            <td class="px-3 py-2">{{ scr.screening_date }}</td>
            <td class="px-3 py-2 text-xs">{{ scr.screening_type }}</td>
            <td class="px-3 py-2 text-xs">{{ scr.lists_checked.join(', ') }}</td>
            <td class="px-3 py-2"><span :class="getScreeningColor(scr.result)" class="rounded-full px-2 py-0.5 text-xs font-medium">{{ scr.result }}</span></td>
            <td class="px-3 py-2 text-xs">{{ scr.review_decision || '—' }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Retention Tab -->
    <div v-if="activeTab === 'retention'" class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
      <div class="mb-4">
        <h2 class="text-lg font-semibold">Record Retention Compliance</h2>
        <p class="text-xs text-gray-500">Per AMLA Section 9 and Civil Code Art. 1144</p>
      </div>
      <table class="w-full text-left text-sm">
        <thead class="border-b text-xs uppercase text-gray-500">
          <tr>
            <th class="px-3 py-2">Data Category</th>
            <th class="px-3 py-2">Retention Period</th>
            <th class="px-3 py-2">Legal Basis</th>
            <th class="px-3 py-2">Total</th>
            <th class="px-3 py-2">Compliant</th>
            <th class="px-3 py-2">Expiring Soon</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="rec in retentionRecords" :key="rec.category" class="border-b">
            <td class="px-3 py-2 font-medium">{{ rec.category }}</td>
            <td class="px-3 py-2">{{ rec.retention_period }}</td>
            <td class="px-3 py-2 text-xs">{{ rec.legal_basis }}</td>
            <td class="px-3 py-2">{{ rec.total_records }}</td>
            <td class="px-3 py-2 text-green-600">{{ rec.compliant }}</td>
            <td class="px-3 py-2" :class="rec.expiring_soon > 0 ? 'text-orange-600 font-bold' : 'text-gray-400'">{{ rec.expiring_soon }}</td>
          </tr>
        </tbody>
      </table>
      <div class="mt-4 rounded-md bg-green-50 p-3 text-sm text-green-700">
        ✅ All records within retention compliance. No premature deletions detected.
      </div>
    </div>
  </div>
</template>
