<script setup lang="ts">
import { ref } from 'vue'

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
      <div class="flex items-center gap-3 mb-3">
        <i class="pi pi-info-circle text-blue-500"></i>
        <h3 class="text-sm font-semibold text-gray-700">Scoring Methodology</h3>
      </div>
      <div class="grid gap-3 md:grid-cols-5 text-xs text-gray-600">
        <div class="rounded-lg bg-gray-50 p-2 text-center"><p class="font-semibold">Redemption Rate</p><p class="text-gray-400">40% weight</p></div>
        <div class="rounded-lg bg-gray-50 p-2 text-center"><p class="font-semibold">Payment Speed</p><p class="text-gray-400">20% weight</p></div>
        <div class="rounded-lg bg-gray-50 p-2 text-center"><p class="font-semibold">Loan Frequency</p><p class="text-gray-400">15% weight</p></div>
        <div class="rounded-lg bg-gray-50 p-2 text-center"><p class="font-semibold">Loyalty Duration</p><p class="text-gray-400">15% weight</p></div>
        <div class="rounded-lg bg-gray-50 p-2 text-center"><p class="font-semibold">Default History</p><p class="text-gray-400">10% (penalty)</p></div>
      </div>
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
      <span>A (80-100) | B (60-79) | C (40-59) | D (20-39) | F (0-19)</span>
      <span>•</span>
      <span>LTV Adjustment applied automatically during appraisal</span>
    </div>
  </div>
</template>
