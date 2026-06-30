<script setup lang="ts">
import { computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'

defineProps<{ open: boolean }>()
defineEmits<{ toggle: [] }>()

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()

interface NavItem {
  label: string
  icon: string
  path: string
  permission?: string
  section?: string
}

const navItems: NavItem[] = [
  // Customer-only
  { label: 'Dashboard', icon: 'pi pi-th-large', path: '/portal/dashboard', permission: 'portal.pawn', section: 'main' },
  { label: 'My Profile', icon: 'pi pi-user', path: '/portal/profile', permission: 'portal.profile', section: 'main' },
  { label: 'My Pawn Tickets', icon: 'pi pi-wallet', path: '/portal/my-loans', permission: 'portal.contracts', section: 'main' },
  { label: 'Pawn an Item', icon: 'pi pi-diamond', path: '/portal/pawn-item', permission: 'portal.pawn', section: 'main' },
  { label: 'Book Appointment', icon: 'pi pi-calendar', path: '/portal/book-appointment', permission: 'portal.appointments', section: 'main' },
  // Staff-only
  { label: 'Dashboard', icon: 'pi pi-th-large', path: '/dashboard', permission: 'customer.read', section: 'main' },
  { label: 'Customers', icon: 'pi pi-users', path: '/customers', permission: 'customer.read', section: 'operations' },
  { label: 'Transactions', icon: 'pi pi-wallet', path: '/loans', permission: 'loan.read', section: 'operations' },
  { label: 'Appraisal Review', icon: 'pi pi-search-plus', path: '/appraisals', permission: 'loan.create', section: 'operations' },
  { label: 'Payments', icon: 'pi pi-credit-card', path: '/payments', permission: 'payment.read', section: 'operations' },
  { label: 'Maturity Tracker', icon: 'pi pi-clock', path: '/contracts', permission: 'contract.read', section: 'operations' },
  { label: 'Inventory', icon: 'pi pi-box', path: '/inventory', permission: 'inventory.read', section: 'operations' },
  { label: 'Disbursements', icon: 'pi pi-send', path: '/disbursements', permission: 'payment.create', section: 'operations' },
  { label: 'End of Day', icon: 'pi pi-file-check', path: '/end-of-day', permission: 'config.manage', section: 'operations' },
  { label: 'Demand Letters', icon: 'pi pi-envelope', path: '/demand-letters', permission: 'config.manage', section: 'operations' },
  { label: 'Blacklist', icon: 'pi pi-ban', path: '/blacklist', permission: 'compliance.read', section: 'compliance' },
  { label: 'Compliance', icon: 'pi pi-shield', path: '/compliance', permission: 'compliance.read', section: 'compliance' },
  { label: 'Credit Scoring', icon: 'pi pi-chart-line', path: '/credit-scoring', permission: 'compliance.read', section: 'compliance' },
  { label: 'Analytics & Reports', icon: 'pi pi-chart-bar', path: '/analytics', permission: 'analytics.read', section: 'analytics' },
  { label: 'Bulk Operations', icon: 'pi pi-bolt', path: '/bulk-operations', permission: 'config.manage', section: 'admin' },
  { label: 'Configuration', icon: 'pi pi-sliders-h', path: '/configuration', permission: 'config.manage', section: 'admin' },
  { label: 'Branches', icon: 'pi pi-building', path: '/branches', permission: 'branch.manage', section: 'admin' },
  { label: 'Users', icon: 'pi pi-user-plus', path: '/users', permission: 'employee.manage', section: 'admin' },
  { label: 'Audit Logs', icon: 'pi pi-history', path: '/audit', permission: 'audit.read', section: 'admin' },
]

const filteredNav = computed(() => {
  return navItems.filter((item) => {
    if (!item.permission) return true
    return authStore.hasPermission(item.permission)
  })
})

const sections = computed(() => {
  const grouped: Record<string, typeof navItems> = {}
  filteredNav.value.forEach((item) => {
    const section = item.section || 'main'
    if (!grouped[section]) grouped[section] = []
    grouped[section].push(item)
  })
  return grouped
})

const sectionLabels: Record<string, string> = {
  main: '',
  operations: 'Operations',
  compliance: 'Compliance',
  analytics: 'Analytics',
  admin: 'Administration',
}

function isActive(path: string): boolean {
  return route.path === path || route.path.startsWith(path + '/')
}
</script>

<template>
  <aside
    :class="[
      'flex h-full flex-col border-r border-gray-100 bg-white transition-all duration-300 dark:border-gray-800 dark:bg-gray-950',
      open ? 'w-64' : 'w-0 overflow-hidden lg:w-16',
    ]"
    data-testid="app-sidebar"
  >
    <!-- Logo -->
    <div class="flex h-16 items-center gap-3 border-b border-gray-100 px-5 dark:border-gray-800">
      <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600">
        <span class="text-sm font-bold text-white">P</span>
      </div>
      <span v-if="open" class="text-sm font-bold text-gray-900 dark:text-white">Pawnshop</span>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto px-3 py-4">
      <div v-for="(items, sectionKey) in sections" :key="sectionKey" class="mb-4">
        <p v-if="sectionLabels[sectionKey] && open" class="mb-2 px-3 text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-gray-600">
          {{ sectionLabels[sectionKey] }}
        </p>
        <ul class="flex flex-col gap-0.5">
          <li v-for="item in items" :key="item.path">
            <button
              :data-testid="`nav-${item.label.toLowerCase().replace(/\s/g, '-')}`"
              :class="[
                'group flex w-full items-center gap-3 rounded-lg px-3 py-2 text-[13px] font-medium transition-all',
                isActive(item.path)
                  ? 'bg-blue-50 text-blue-700 dark:bg-blue-950/50 dark:text-blue-400'
                  : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800/50 dark:hover:text-white',
              ]"
              @click="router.push(item.path)"
            >
              <i
                :class="[
                  item.icon,
                  isActive(item.path)
                    ? 'text-blue-600 dark:text-blue-400'
                    : 'text-gray-400 group-hover:text-gray-600 dark:text-gray-500',
                ]"
                class="text-base"
              ></i>
              <span v-if="open">{{ item.label }}</span>
            </button>
          </li>
        </ul>
      </div>
    </nav>

    <!-- User info at bottom -->
    <div v-if="open" class="border-t border-gray-100 px-4 py-3 dark:border-gray-800">
      <div class="flex items-center gap-3">
        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-indigo-600">
          <span class="text-xs font-bold text-white">{{ authStore.userName?.charAt(0) || 'U' }}</span>
        </div>
        <div class="flex-1 min-w-0">
          <p class="truncate text-xs font-medium text-gray-900 dark:text-white">{{ authStore.userName }}</p>
          <p class="truncate text-[10px] text-gray-500">{{ authStore.userRole }}</p>
        </div>
      </div>
    </div>
  </aside>
</template>
