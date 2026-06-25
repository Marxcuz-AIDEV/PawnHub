<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'
import AppLayout from '@/components/layout/AppLayout.vue'

const route = useRoute()
const authStore = useAuthStore()

const showLayout = computed(() => {
  const guestRoutes = ['/login', '/register', '/mfa', '/mfa-setup']
  return authStore.isAuthenticated && !guestRoutes.includes(route.path)
})
</script>

<template>
  <AppLayout v-if="showLayout">
    <router-view />
  </AppLayout>
  <router-view v-else />
</template>
