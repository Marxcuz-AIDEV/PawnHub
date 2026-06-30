<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { mockLoans, getNotifications } from '@/mock/data'
import { anonymizeName } from '@/utils/anonymize'

const router = useRouter()
const filter = ref<'all' | 'approaching' | 'matured' | 'grace'>('all')

// Only show tickets that need attention (not redeemed/renewed/auctioned)
const trackableTickets = computed(() => {
  const today = new Date()
  return mockLoans
    .filter((l) => ['ACTIVE', 'MATURED', 'GRACE'].includes(l.status))
    .map((loan) => {
      const maturity = new Date(loan.maturity_date)
      const daysToMaturity = Math.ceil((maturity.getTime() - today.getTime()) / (1000 * 60 * 60 * 24))
      let urgency: 'safe' | 'approaching' | 'matured' | 'grace' = 'safe'
      if (loan.status === 'GRACE') urgency = 'grace'
      else if (loan.status === 'MATURED') urgency = 'matured'
      else if (daysToMaturity <= 30) urgency = 'approaching'

      return { ...loan, daysToMaturity, urgency }
    })
    .sort((a, b) => a.daysToMaturity - b.daysToMaturity)
})

const filtered = computed(() => {
  if (filter.value === 'all') return trackableTickets.value
  return trackableTickets.value.filter((t) => t.urgency === filter.value)
})

const counts = computed(() => ({
  approaching: trackableTickets.value.filter((t) => t.urgency === 'approaching').length,
  matured: trackableTickets.value.filter((t) => t.urgency === 'matured').length,
  grace: trackableTickets.value.filter((t) => t.urgency === 'grace').length,
  safe: trackableTickets.value.filter((t) => t.urgency === 'safe').length,
}))

const notifications = computed(() => getNotifications())

function getUrgencyBadge(urgency: string): string {
  return { safe: 'badge-success', approaching: 'badge-warning', matured: 'badge-danger', grace: 'badge-danger' }[urgency] || 'badge-neutral'
}

function getUrgencyLabel(urgency: string): string {
  return { safe: 'On Track', approaching: 'Approaching', matured: 'MATURED', grace: 'IN GRACE' }[urgency] || urgency
}

function getDaysLabel(days: number, status: string): string {
  if (status === 'GRACE' || status === 'MATURED') return `${Math.abs(days)} days overdue`
  if (days <= 0) return 'Due today!'
  return `${days} days left`
}

function getDaysClass(days: number, status: string): string {
  if (status === 'GRACE' || status === 'MATURED') return 'text-red-600 font-bold'
  if (days <= 7) return 'text-red-500 font-semibold'
  if (days <= 30) return 'text-amber-600'
  return 'text-gray-500'
}
</script>

<template>
  <div class="p-6">
    <div class="page-header">
      <div>
        <h1 class="page-title">Maturity Tracker</h1>
        <p class="page-subtitle">Monitor upcoming and overdue pawn tickets</p>
      </div>
    </div>

    <!-- Notifications Banner -->
    <div v-if="notifications.length > 0" class="mb-6 space-y-2">
      <div
        v-for="notif in notifications.slice(0, 3)"
        :key="notif.id"
        :class="notif.type === 'URGENT' ? 'border-red-200 bg-red-50 dark:bg-red-950/20 dark:border-red-800' : 'border-amber-200 bg-amber-50 dark:bg-amber-950/20 dark:border-amber-800'"
        class="flex items-center gap-3 rounded-lg border p-3"
      >
        <span class="text-base">{{ notif.type === 'URGENT' ? '🚨' : '⚠️' }}</span>
        <div class="flex-1">
          <p class="text-xs font-semibold" :class="notif.type === 'URGENT' ? 'text-red-700 dark:text-red-400' : 'text-amber-700 dark:text-amber-400'">{{ notif.title }}</p>
          <p class="text-[10px] text-gray-600 dark:text-gray-400">{{ notif.message }}</p>
        </div>
        <button class="text-xs text-blue-600 hover:text-blue-700 whitespace-nowrap font-medium">View →</button>
      </div>
    </div>

    <!-- Summary Cards -->
    <div class="mb-6 grid gap-3 md:grid-cols-4">
      <button :class="filter === 'approaching' ? 'ring-2 ring-amber-400' : ''" class="stat-card !p-4 text-left hover:border-amber-200 transition" @click="filter = filter === 'approaching' ? 'all' : 'approaching'">
        <span class="stat-card-label">Approaching</span>
        <span class="stat-card-value text-amber-600">{{ counts.approaching }}</span>
        <span class="text-[10px] text-gray-400">within 30 days</span>
      </button>
      <button :class="filter === 'matured' ? 'ring-2 ring-red-400' : ''" class="stat-card !p-4 text-left hover:border-red-200 transition" @click="filter = filter === 'matured' ? 'all' : 'matured'">
        <span class="stat-card-label">Matured</span>
        <span class="stat-card-value text-red-600">{{ counts.matured }}</span>
        <span class="text-[10px] text-gray-400">past due date</span>
      </button>
      <button :class="filter === 'grace' ? 'ring-2 ring-red-400' : ''" class="stat-card !p-4 text-left hover:border-red-200 transition" @click="filter = filter === 'grace' ? 'all' : 'grace'">
        <span class="stat-card-label">In Grace Period</span>
        <span class="stat-card-value text-red-600">{{ counts.grace }}</span>
        <span class="text-[10px] text-gray-400">action required</span>
      </button>
      <button :class="filter === 'all' ? 'ring-2 ring-blue-400' : ''" class="stat-card !p-4 text-left hover:border-blue-200 transition" @click="filter = 'all'">
        <span class="stat-card-label">On Track</span>
        <span class="stat-card-value text-emerald-600">{{ counts.safe }}</span>
        <span class="text-[10px] text-gray-400">no action needed</span>
      </button>
    </div>

    <!-- Tickets Table -->
    <div class="table-container">
      <table class="w-full text-left">
        <thead>
          <tr>
            <th class="table-header">Ticket #</th>
            <th class="table-header">Customer</th>
            <th class="table-header">Item</th>
            <th class="table-header">Principal</th>
            <th class="table-header">Maturity Date</th>
            <th class="table-header">Days</th>
            <th class="table-header">Urgency</th>
            <th class="table-header text-right">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="ticket in filtered" :key="ticket.loan_id" class="table-row">
            <td class="table-cell font-mono text-xs font-medium">{{ ticket.ticket_number }}</td>
            <td class="table-cell">{{ anonymizeName(ticket.customer?.full_name || '') }}</td>
            <td class="table-cell text-xs max-w-[180px] truncate">{{ ticket.item_description }}</td>
            <td class="table-cell font-semibold">₱{{ Number(ticket.principal_amount).toLocaleString() }}</td>
            <td class="table-cell text-xs">{{ ticket.maturity_date }}</td>
            <td class="table-cell"><span :class="getDaysClass(ticket.daysToMaturity, ticket.status)" class="text-xs">{{ getDaysLabel(ticket.daysToMaturity, ticket.status) }}</span></td>
            <td class="table-cell"><span :class="getUrgencyBadge(ticket.urgency)" class="badge text-[9px]">{{ getUrgencyLabel(ticket.urgency) }}</span></td>
            <td class="table-cell text-right">
              <div class="flex gap-1 justify-end">
                <button class="text-[10px] text-blue-600 hover:text-blue-700 font-medium" @click="router.push(`/loans/${ticket.loan_id}`)">View</button>
                <span v-if="ticket.urgency === 'matured' || ticket.urgency === 'grace'" class="text-gray-300">|</span>
                <button v-if="ticket.urgency === 'matured' || ticket.urgency === 'grace'" class="text-[10px] text-red-600 hover:text-red-700 font-medium" @click="router.push('/demand-letters')">Send Notice</button>
              </div>
            </td>
          </tr>
          <tr v-if="filtered.length === 0">
            <td colspan="8" class="table-cell text-center py-8 text-gray-400">No tickets matching this filter.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <p class="mt-3 text-[10px] text-gray-400">Click summary cards to filter. "Send Notice" links to Demand Letters module. Matured tickets accrue interest + 2% liquidated damages monthly.</p>
  </div>
</template>
