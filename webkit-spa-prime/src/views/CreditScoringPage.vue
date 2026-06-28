<script setup lang="ts">
import { ref, computed } from 'vue'
import { useAuthStore } from '@/stores/auth.store'

const authStore = useAuthStore()
const isAdmin = computed(() => authStore.hasRole('SYSTEM_ADMIN') || authStore.hasRole('OWNER'))
const showEditModal = ref(false)
const successMsg = ref('')

// Editable scoring weights
const weights = ref({
  redemption_rate: 40,
  payment_speed: 20,
  loan_frequency: 15,
  loyalty_duration: 15,
  default_penalty: 10,
})

// Editable grade thresholds
const gradeThresholds = ref({
  A: 80,
  B: 60,
  C: 40,
  D: 20,
  F: 0,
})

// Editable LTV adjustments
const ltvAdjustments = ref({
  grade_A: '+5%',
  grade_B: '+2%',
  grade_C: '0%',
  grade_D: '0%',
  grade_F: '-5%',
})

const totalWeight = computed(() => {
  return weights.value.redemption_rate + weights.value.payment_speed + weights.value.loan_frequency + weights.value.loyalty_duration + weights.value.default_penalty
})

function saveMethodology() {
  if (totalWeight.value !== 100) {
    alert('Total weight must equal 100%')
    return
  }
  showEditModal.value = false
  successMsg.value = 'Scoring methodology updated successfully'
  setTimeout(() => { successMsg.value = '' }, 3000)
}

const customers = ref([
  { customer_id: 'cust-001', name: 'Juan Santos Dela Cruz', score: 92, grade: 'A', total_loans: 5, redeemed: 4, renewed: 1, defaulted: 0, avg_days_to_redeem: 45, loyalty_years: 2.5, suggested_ltv_bonus: '+5%', risk: 'LOW' },
  { customer_id: 'cust-002', name: 'Maria Garcia', score: 78, grade: 'B', total_loans: 3, redeemed: 2, renewed: 1, defaulted: 0, avg_days_to_redeem: 72, loyalty_years: 1.5, suggested_ltv_bonus: '+2%', risk: 'LOW' },
  { customer_id: 'cust-003', name: 'Pedro Reyes Santos Jr', score: 45, grade: 'D', total_loans: 1, redeemed: 0, renewed: 0, defaulted: 0, avg_days_to_redeem: 0, loyalty_years: 0, suggested_ltv_bonus: '0%', risk: 'MEDIUM' },
  { customer_id: 'cust-004', name: 'Ana Lim Reyes', score: 61, grade: 'C', total_loans: 4, redeemed: 2, renewed: 1, defaulted: 1, avg_days_to_redeem: 85, loyalty_years: 1, suggested_ltv_bonus: '0%', risk: 'MEDIUM' },
  { customer_id: 'cust-005', name: 'Roberto Villanueva', score: 35, grade: 'F', total_loans: 2, redeemed: 0, renewed: 0, defaulted: 2, avg_days_to_redeem: 0, loyalty_years: 0.5, suggested_ltv_bonus: '-5%', risk: 'HIGH' },
])

function getScoreColor(score: number): string {
  if (score >= 80) return 'text-emerald-600'
  if (score >= 60) return 'text-blue-600'
  if (score >= 40) return 'text-amber-600'
  return 'text-red-600'
}

function getGradeBadge(grade: string): string {
  const map: Record<string, string> = { A: 'badge-success', B: 'badge-info', C: 'badge-warning', D: 'badge-warning', F: 'badge-danger' }
  return map[grade] || 'badge-neutral'
}

function getRiskBadge(risk: string): string {
  return { LOW: 'badge-success', MEDIUM: 'badge-warning', HIGH: 'badge-danger' }[risk] || 'badge-neutral'
}

function getScoreBarWidth(score: number): string {
  return `${score}%`
}

function getScoreBarColor(score: number): string {
  if (score >= 80) return 'bg-emerald-500'
  if (score >= 60) return 'bg-blue-500'
  if (score >= 40) return 'bg-amber-500'
  return 'bg-red-500'
}
</script>

<template>
  <div class="p-6">
    <div class="page-header">
      <div>
        <h1 class="page-title">Customer Credit Scoring</h1>
        <p class="page-subtitle">AI-powered risk assessment based on transaction history</p>
      </div>
    </div>

    <!-- Scoring Methodology -->
    <div class="card mb-6 !p-4">
      <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-3">
          <i class="pi pi-info-circle text-blue-500"></i>
          <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Scoring Methodology</h3>
        </div>
        <button v-if="isAdmin" class="btn-secondary !py-1.5 !px-3 !text-xs" @click="showEditModal = true">
          <i class="pi pi-pencil text-[10px]"></i> Edit Weights
        </button>
      </div>
      <div class="grid gap-3 md:grid-cols-5 text-xs text-gray-600">
        <div class="rounded-lg bg-gray-50 dark:bg-gray-800 p-2 text-center"><p class="font-semibold">Redemption Rate</p><p class="text-gray-400">{{ weights.redemption_rate }}% weight</p></div>
        <div class="rounded-lg bg-gray-50 dark:bg-gray-800 p-2 text-center"><p class="font-semibold">Payment Speed</p><p class="text-gray-400">{{ weights.payment_speed }}% weight</p></div>
        <div class="rounded-lg bg-gray-50 dark:bg-gray-800 p-2 text-center"><p class="font-semibold">Transaction Frequency</p><p class="text-gray-400">{{ weights.loan_frequency }}% weight</p></div>
        <div class="rounded-lg bg-gray-50 dark:bg-gray-800 p-2 text-center"><p class="font-semibold">Loyalty Duration</p><p class="text-gray-400">{{ weights.loyalty_duration }}% weight</p></div>
        <div class="rounded-lg bg-gray-50 dark:bg-gray-800 p-2 text-center"><p class="font-semibold">Default Penalty</p><p class="text-gray-400">{{ weights.default_penalty }}% weight</p></div>
      </div>
    </div>

    <!-- Success Message -->
    <div v-if="successMsg" class="mb-4 flex items-center gap-2 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 ring-1 ring-inset ring-emerald-200 animate-fade-in">
      <i class="pi pi-check-circle"></i> {{ successMsg }}
    </div>

    <!-- Scores Table -->
    <div class="table-container">
      <table class="w-full text-left">
        <thead>
          <tr>
            <th class="table-header">Customer</th>
            <th class="table-header">Score</th>
            <th class="table-header">Grade</th>
            <th class="table-header">History</th>
            <th class="table-header">Avg Redeem (days)</th>
            <th class="table-header">Loyalty</th>
            <th class="table-header">Risk</th>
            <th class="table-header">LTV Adjustment</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="c in customers" :key="c.customer_id" class="table-row">
            <td class="table-cell font-medium text-gray-900 dark:text-white">{{ c.name }}</td>
            <td class="table-cell">
              <div class="flex items-center gap-2">
                <span :class="getScoreColor(c.score)" class="text-sm font-bold">{{ c.score }}</span>
                <div class="h-1.5 w-16 rounded-full bg-gray-200">
                  <div :class="getScoreBarColor(c.score)" class="h-full rounded-full transition-all" :style="{ width: getScoreBarWidth(c.score) }"></div>
                </div>
              </div>
            </td>
            <td class="table-cell"><span :class="getGradeBadge(c.grade)" class="badge">{{ c.grade }}</span></td>
            <td class="table-cell text-xs">
              <span class="text-emerald-600">{{ c.redeemed }}R</span> /
              <span class="text-blue-600">{{ c.renewed }}N</span> /
              <span class="text-red-600">{{ c.defaulted }}D</span>
              <span class="text-gray-400"> ({{ c.total_loans }} total)</span>
            </td>
            <td class="table-cell text-sm">{{ c.avg_days_to_redeem || '—' }}</td>
            <td class="table-cell text-sm">{{ c.loyalty_years }} yrs</td>
            <td class="table-cell"><span :class="getRiskBadge(c.risk)" class="badge">{{ c.risk }}</span></td>
            <td class="table-cell">
              <span :class="c.suggested_ltv_bonus.startsWith('+') ? 'text-emerald-600 font-semibold' : c.suggested_ltv_bonus.startsWith('-') ? 'text-red-600 font-semibold' : 'text-gray-400'" class="text-sm">
                {{ c.suggested_ltv_bonus }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Legend -->
    <div class="mt-4 flex flex-wrap gap-4 text-xs text-gray-500">
      <span>R = Redeemed | N = Renewed | D = Defaulted</span>
      <span>•</span>
      <span>A ({{ gradeThresholds.A }}-100) | B ({{ gradeThresholds.B }}-{{ gradeThresholds.A - 1 }}) | C ({{ gradeThresholds.C }}-{{ gradeThresholds.B - 1 }}) | D ({{ gradeThresholds.D }}-{{ gradeThresholds.C - 1 }}) | F (0-{{ gradeThresholds.D - 1 }})</span>
      <span>•</span>
      <span>LTV Adjustment applied automatically during appraisal</span>
    </div>

    <!-- Edit Methodology Modal -->
    <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" @click.self="showEditModal = false">
      <div class="card max-w-lg w-full p-8 animate-slide-up max-h-[85vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Edit Scoring Methodology</h2>
            <p class="text-xs text-gray-500 mt-0.5">Adjust weights, grade thresholds, and LTV adjustments</p>
          </div>
          <button class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800" @click="showEditModal = false">
            <i class="pi pi-times"></i>
          </button>
        </div>

        <!-- Weights -->
        <div class="mb-6">
          <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Scoring Weights (must total 100%)</h3>
          <div class="space-y-3">
            <div class="flex items-center gap-3">
              <label class="w-40 text-xs text-gray-600 dark:text-gray-400">Redemption Rate</label>
              <input v-model.number="weights.redemption_rate" type="number" min="0" max="100" class="input !w-20 text-center" />
              <span class="text-xs text-gray-400">%</span>
            </div>
            <div class="flex items-center gap-3">
              <label class="w-40 text-xs text-gray-600 dark:text-gray-400">Payment Speed</label>
              <input v-model.number="weights.payment_speed" type="number" min="0" max="100" class="input !w-20 text-center" />
              <span class="text-xs text-gray-400">%</span>
            </div>
            <div class="flex items-center gap-3">
              <label class="w-40 text-xs text-gray-600 dark:text-gray-400">Transaction Frequency</label>
              <input v-model.number="weights.loan_frequency" type="number" min="0" max="100" class="input !w-20 text-center" />
              <span class="text-xs text-gray-400">%</span>
            </div>
            <div class="flex items-center gap-3">
              <label class="w-40 text-xs text-gray-600 dark:text-gray-400">Loyalty Duration</label>
              <input v-model.number="weights.loyalty_duration" type="number" min="0" max="100" class="input !w-20 text-center" />
              <span class="text-xs text-gray-400">%</span>
            </div>
            <div class="flex items-center gap-3">
              <label class="w-40 text-xs text-gray-600 dark:text-gray-400">Default Penalty</label>
              <input v-model.number="weights.default_penalty" type="number" min="0" max="100" class="input !w-20 text-center" />
              <span class="text-xs text-gray-400">%</span>
            </div>
          </div>
          <div class="mt-2 flex items-center gap-2">
            <span class="text-xs" :class="totalWeight === 100 ? 'text-emerald-600' : 'text-red-600 font-bold'">
              Total: {{ totalWeight }}%
            </span>
            <span v-if="totalWeight !== 100" class="text-xs text-red-500">⚠️ Must equal 100%</span>
            <span v-else class="text-xs text-emerald-500">✓</span>
          </div>
        </div>

        <!-- Grade Thresholds -->
        <div class="mb-6">
          <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Grade Thresholds (minimum score)</h3>
          <div class="grid grid-cols-5 gap-2">
            <div class="text-center">
              <label class="text-xs text-gray-500">Grade A</label>
              <input v-model.number="gradeThresholds.A" type="number" class="input text-center !py-1.5 mt-1" />
            </div>
            <div class="text-center">
              <label class="text-xs text-gray-500">Grade B</label>
              <input v-model.number="gradeThresholds.B" type="number" class="input text-center !py-1.5 mt-1" />
            </div>
            <div class="text-center">
              <label class="text-xs text-gray-500">Grade C</label>
              <input v-model.number="gradeThresholds.C" type="number" class="input text-center !py-1.5 mt-1" />
            </div>
            <div class="text-center">
              <label class="text-xs text-gray-500">Grade D</label>
              <input v-model.number="gradeThresholds.D" type="number" class="input text-center !py-1.5 mt-1" />
            </div>
            <div class="text-center">
              <label class="text-xs text-gray-500">Grade F</label>
              <input value="0" type="number" class="input text-center !py-1.5 mt-1 bg-gray-50" disabled />
            </div>
          </div>
        </div>

        <!-- LTV Adjustments -->
        <div class="mb-6">
          <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">LTV Adjustments by Grade</h3>
          <div class="grid grid-cols-5 gap-2">
            <div class="text-center">
              <label class="text-xs text-gray-500">A</label>
              <input v-model="ltvAdjustments.grade_A" type="text" class="input text-center !py-1.5 mt-1" placeholder="+5%" />
            </div>
            <div class="text-center">
              <label class="text-xs text-gray-500">B</label>
              <input v-model="ltvAdjustments.grade_B" type="text" class="input text-center !py-1.5 mt-1" placeholder="+2%" />
            </div>
            <div class="text-center">
              <label class="text-xs text-gray-500">C</label>
              <input v-model="ltvAdjustments.grade_C" type="text" class="input text-center !py-1.5 mt-1" placeholder="0%" />
            </div>
            <div class="text-center">
              <label class="text-xs text-gray-500">D</label>
              <input v-model="ltvAdjustments.grade_D" type="text" class="input text-center !py-1.5 mt-1" placeholder="0%" />
            </div>
            <div class="text-center">
              <label class="text-xs text-gray-500">F</label>
              <input v-model="ltvAdjustments.grade_F" type="text" class="input text-center !py-1.5 mt-1" placeholder="-5%" />
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3 border-t pt-4">
          <button class="btn-primary" :disabled="totalWeight !== 100" @click="saveMethodology">Save Changes</button>
          <button class="btn-secondary" @click="showEditModal = false">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>
