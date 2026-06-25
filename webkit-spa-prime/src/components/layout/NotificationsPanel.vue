<script setup lang="ts">
import { ref, computed } from 'vue'
import { getNotifications } from '@/mock/data'

defineProps<{ open: boolean }>()
const emit = defineEmits<{ close: [] }>()

const notifications = computed(() => getNotifications())
const filter = ref<'all' | 'URGENT' | 'WARNING'>('all')

const filtered = computed(() => {
  if (filter.value === 'all') return notifications.value
  return notifications.value.filter((n) => n.type === filter.value)
})

function markAllRead() {
  emit('close')
}
</script>

<template>
  <div v-if="open" class="fixed inset-0 z-50 flex justify-end" @click.self="emit('close')">
    <div class="absolute inset-0 bg-black/20 backdrop-blur-[2px]" @click="emit('close')"></div>
    <div class="relative w-full max-w-md animate-slide-up bg-white shadow-2xl dark:bg-gray-900 overflow-hidden flex flex-col">
      <!-- Header -->
      <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800">
        <div>
          <h2 class="text-base font-bold text-gray-900 dark:text-white">Notifications</h2>
          <p class="text-xs text-gray-500">{{ notifications.length }} alerts</p>
        </div>
        <div class="flex items-center gap-2">
          <button class="text-xs font-medium text-blue-600 hover:text-blue-700" @click="markAllRead">Mark all read</button>
          <button class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800" @click="emit('close')">
            <i class="pi pi-times text-sm"></i>
          </button>
        </div>
      </div>

      <!-- Filter -->
      <div class="flex gap-1 border-b border-gray-50 px-6 py-2 dark:border-gray-800">
        <button :class="filter === 'all' ? 'bg-gray-900 text-white dark:bg-white dark:text-gray-900' : 'text-gray-500 hover:bg-gray-100'" class="rounded-full px-3 py-1 text-[11px] font-medium transition" @click="filter = 'all'">All</button>
        <button :class="filter === 'URGENT' ? 'bg-red-600 text-white' : 'text-gray-500 hover:bg-gray-100'" class="rounded-full px-3 py-1 text-[11px] font-medium transition" @click="filter = 'URGENT'">Urgent</button>
        <button :class="filter === 'WARNING' ? 'bg-amber-500 text-white' : 'text-gray-500 hover:bg-gray-100'" class="rounded-full px-3 py-1 text-[11px] font-medium transition" @click="filter = 'WARNING'">Warnings</button>
      </div>

      <!-- Notifications List -->
      <div class="flex-1 overflow-y-auto">
        <div v-if="filtered.length === 0" class="flex flex-col items-center justify-center py-12 text-gray-400">
          <i class="pi pi-bell-slash text-3xl mb-2"></i>
          <p class="text-sm">No notifications</p>
        </div>
        <div v-for="notif in filtered" :key="notif.id" :class="notif.type === 'URGENT' ? 'border-l-4 border-l-red-500 bg-red-50/50 dark:bg-red-950/20' : 'border-l-4 border-l-amber-400 bg-amber-50/50 dark:bg-amber-950/20'" class="border-b border-gray-50 px-6 py-4 transition hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/50">
          <div class="flex items-start gap-3">
            <span class="mt-0.5 text-base">{{ notif.type === 'URGENT' ? '🚨' : '⚠️' }}</span>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ notif.title }}</p>
              <p class="mt-0.5 text-xs text-gray-600 dark:text-gray-400">{{ notif.message }}</p>
              <p class="mt-1.5 text-[10px] text-gray-400">{{ notif.date }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
