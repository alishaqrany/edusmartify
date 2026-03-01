<template>
  <div class="auth-layout" :class="{ 'is-rtl': isRtl }">
    <div class="auth-container">
      <div class="auth-brand">
        <router-link to="/" class="brand-logo">EduSmartify</router-link>
        <p class="brand-tagline">{{ $t('app.tagline') }}</p>
      </div>
      <div class="auth-card">
        <router-view />
      </div>
      <div class="auth-footer">
        <button class="locale-toggle" @click="toggleLocale">
          {{ locale === 'ar' ? 'EN' : 'عربي' }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useAppStore } from '@/stores/app.store'

const appStore = useAppStore()
const isRtl = computed(() => appStore.isRtl)
const locale = computed(() => appStore.locale)

function toggleLocale() {
  appStore.setLocale(appStore.locale === 'ar' ? 'en' : 'ar')
}
</script>

<style scoped lang="scss">
.auth-layout {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
  padding: 2rem;
}

.auth-container {
  width: 100%;
  max-width: 440px;
}

.auth-brand {
  text-align: center;
  margin-bottom: 2rem;
}

.brand-logo {
  font-size: 2rem;
  font-weight: 800;
  color: #2563eb;
  text-decoration: none;
}

.brand-tagline {
  color: #6b7280;
  margin-top: 0.5rem;
}

.auth-card {
  background: #fff;
  border-radius: 0.75rem;
  padding: 2rem;
  box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
}

.auth-footer {
  text-align: center;
  margin-top: 1.5rem;
}

.locale-toggle {
  background: transparent;
  border: 1px solid #d1d5db;
  padding: 0.375rem 0.75rem;
  border-radius: 0.375rem;
  cursor: pointer;
  font-weight: 600;
  color: #374151;

  &:hover {
    background: rgba(255, 255, 255, 0.5);
  }
}
</style>
