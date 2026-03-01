<template>
  <div class="guest-layout" :class="{ 'is-rtl': isRtl }">
    <header class="guest-header">
      <div class="header-container">
        <router-link to="/" class="logo">
          <span class="logo-text">EduSmartify</span>
        </router-link>
        <nav class="header-nav">
          <router-link to="/login" class="nav-link">{{ $t('auth.login') }}</router-link>
          <router-link to="/register" class="nav-link nav-link--primary">{{ $t('auth.register') }}</router-link>
          <button class="locale-toggle" @click="toggleLocale">
            {{ locale === 'ar' ? 'EN' : 'عربي' }}
          </button>
        </nav>
      </div>
    </header>
    <main class="guest-main">
      <router-view />
    </main>
    <footer class="guest-footer">
      <p>&copy; {{ new Date().getFullYear() }} EduSmartify. {{ $t('app.name') }}</p>
    </footer>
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
.guest-layout {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.guest-header {
  background: #fff;
  border-bottom: 1px solid #e5e7eb;
  padding: 0.75rem 0;
}

.header-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo-text {
  font-size: 1.5rem;
  font-weight: 700;
  color: #2563eb;
  text-decoration: none;
}

.header-nav {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.nav-link {
  text-decoration: none;
  color: #374151;
  font-weight: 500;
  padding: 0.5rem 1rem;
  border-radius: 0.375rem;
  transition: background 0.2s;

  &:hover {
    background: #f3f4f6;
  }

  &--primary {
    background: #2563eb;
    color: #fff;
    &:hover {
      background: #1d4ed8;
    }
  }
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
    background: #f3f4f6;
  }
}

.guest-main {
  flex: 1;
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem 1.5rem;
  width: 100%;
}

.guest-footer {
  text-align: center;
  padding: 1.5rem;
  color: #6b7280;
  font-size: 0.875rem;
  border-top: 1px solid #e5e7eb;
}
</style>
