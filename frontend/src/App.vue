<template>
  <router-view />
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useAppStore } from '@/stores/app.store'
import { useAuthStore } from '@/stores/auth.store'

const appStore = useAppStore()
const authStore = useAuthStore()

onMounted(async () => {
  // Initialize locale / direction
  appStore.setLocale(appStore.locale)

  // Try to fetch user if token exists
  if (authStore.token) {
    await authStore.fetchUser()
  }
})
</script>
