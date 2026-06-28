<script setup lang="ts">
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth.store'
import { useBranchStore } from '@/stores/branch.store'
import AppSidebar from './AppSidebar.vue'
import NotificationsPanel from './NotificationsPanel.vue'

const authStore = useAuthStore()
const branchStore = useBranchStore()
const sidebarOpen = ref(true)
const notificationsOpen = ref(false)
const isDark = ref(false)

function toggleSidebar() {
  sidebarOpen.value = !sidebarOpen.value
}

function toggleDarkMode() {
  isDark.value = !isDark.value
  document.documentElement.classList.toggle('dark', isDark.value)
}
</script>

<template>
  <div class="flex h-screen bg-gray-50 dark:bg-gray-950">
    <AppSidebar :open="sidebarOpen" @toggle="toggleSidebar" />

    <div class="flex flex-1 flex-col overflow-hidden">
      <!-- Top Bar -->
      <header class="flex h-14 items-center justify-between border-b border-gray-100 bg-white px-6 dark:border-gray-800 dark:bg-gray-950">
        <div class="flex items-center gap-4">
          <button data-testid="sidebar-toggle" class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 lg:hidden dark:hover:bg-gray-800" @click="toggleSidebar">
            <i class="pi pi-bars text-lg"></i>
          </button>

          <!-- Branch Selector (staff only) -->
          <div v-if="authStore.userRole !== 'CUSTOMER'" class="flex items-center gap-2 rounded-lg border border-gray-100 bg-gray-50 px-3 py-1.5 dark:border-gray-800 dark:bg-gray-900">
            <i class="pi pi-building text-xs text-gray-400"></i>
            <select :value="branchStore.activeBranchId" class="border-none bg-transparent text-xs font-medium text-gray-700 focus:outline-none dark:text-gray-300" @change="branchStore.setActiveBranch(($event.target as HTMLSelectElement).value)">
              <option v-if="authStore.hasRole('OWNER')" value="ALL">📊 All Branches</option>
              <option v-for="branch in branchStore.branches" :key="branch.branch_id" :value="branch.branch_id">{{ branch.branch_name }}</option>
            </select>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <!-- Dark Mode -->
          <button class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-800" title="Toggle dark mode" @click="toggleDarkMode">
            <i :class="isDark ? 'pi pi-sun' : 'pi pi-moon'" class="text-base"></i>
          </button>

          <!-- Notifications -->
          <button class="relative rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-800" @click="notificationsOpen = true">
            <i class="pi pi-bell text-base"></i>
            <span v-if="branchStore.notificationCount > 0" class="absolute right-1 top-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[9px] font-bold text-white ring-2 ring-white dark:ring-gray-950">
              {{ branchStore.notificationCount }}
            </span>
          </button>

          <div class="h-6 w-px bg-gray-200 dark:bg-gray-700"></div>

          <!-- User -->
          <div class="flex items-center gap-2">
            <div class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-indigo-600">
              <span class="text-[10px] font-bold text-white">{{ authStore.userName?.charAt(0) || 'U' }}</span>
            </div>
            <span class="hidden text-xs font-medium text-gray-700 dark:text-gray-300 sm:block">{{ authStore.userName }}</span>
          </div>

          <button data-testid="logout-button" class="rounded-lg p-2 text-gray-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-950" title="Logout" @click="authStore.logout()">
            <i class="pi pi-sign-out text-base"></i>
          </button>
        </div>
      </header>

      <main class="flex-1 overflow-y-auto p-0">
        <router-view />
      </main>
    </div>

    <!-- Notifications Panel -->
    <NotificationsPanel :open="notificationsOpen" @close="notificationsOpen = false" />
  </div>
</template>
