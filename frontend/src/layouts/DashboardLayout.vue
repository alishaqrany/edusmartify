<template>
  <div class="dashboard-layout" :class="{ 'is-rtl': isRtl, 'sidebar-collapsed': !sidebarOpen }">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <router-link to="/dashboard" class="sidebar-logo">
          <span v-if="sidebarOpen">EduSmartify</span>
          <span v-else>ES</span>
        </router-link>
      </div>
      <nav class="sidebar-nav">
        <router-link to="/dashboard" class="sidebar-link" active-class="sidebar-link--active">
          <i class="pi pi-home"></i>
          <span v-if="sidebarOpen">{{ $t('nav.dashboard') }}</span>
        </router-link>
        <router-link to="/dashboard/courses" class="sidebar-link" active-class="sidebar-link--active">
          <i class="pi pi-book"></i>
          <span v-if="sidebarOpen">{{ $t('nav.courses') }}</span>
        </router-link>
        <router-link to="/dashboard/profile" class="sidebar-link" active-class="sidebar-link--active">
          <i class="pi pi-user"></i>
          <span v-if="sidebarOpen">{{ $t('nav.profile') }}</span>
        </router-link>
      </nav>
    </aside>

    <!-- Main content -->
    <div class="main-wrapper">
      <header class="topbar">
        <button class="sidebar-toggle" @click="toggleSidebar">
          <i class="pi pi-bars"></i>
        </button>
        <div class="topbar-actions">
          <button class="locale-toggle" @click="toggleLocale">
            {{ locale === 'ar' ? 'EN' : 'عربي' }}
          </button>
          <button class="theme-toggle" @click="toggleTheme">
            <i :class="isDark ? 'pi pi-sun' : 'pi pi-moon'"></i>
          </button>
          <div class="user-menu">
            <span class="user-name">{{ userName }}</span>
            <button class="logout-btn" @click="handleLogout">
              <i class="pi pi-sign-out"></i>
            </button>
          </div>
        </div>
      </header>
      <main class="main-content">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useAppStore } from '@/stores/app.store'
import { useAuthStore } from '@/stores/auth.store'

const appStore = useAppStore()
const authStore = useAuthStore()

const isRtl = computed(() => appStore.isRtl)
const locale = computed(() => appStore.locale)
const sidebarOpen = computed(() => appStore.sidebarOpen)
const isDark = computed(() => appStore.isDark)
const userName = computed(() => authStore.userName)

function toggleSidebar() {
  appStore.toggleSidebar()
}

function toggleLocale() {
  appStore.setLocale(appStore.locale === 'ar' ? 'en' : 'ar')
}

function toggleTheme() {
  appStore.setTheme(appStore.isDark ? 'light' : 'dark')
}

async function handleLogout() {
  await authStore.logout()
}
</script>

<style scoped lang="scss">
.dashboard-layout {
  display: flex;
  min-height: 100vh;
  background: #f9fafb;
}

.sidebar {
  width: 250px;
  background: #1e293b;
  color: #fff;
  display: flex;
  flex-direction: column;
  transition: width 0.3s;
  position: fixed;
  top: 0;
  bottom: 0;
  z-index: 30;

  .sidebar-collapsed & {
    width: 64px;
  }

  .is-rtl & {
    right: 0;
  }

  .is-rtl:not(&) {
    left: 0;
  }
}

.sidebar-header {
  padding: 1rem;
  border-bottom: 1px solid #334155;
}

.sidebar-logo {
  color: #fff;
  text-decoration: none;
  font-weight: 700;
  font-size: 1.25rem;
}

.sidebar-nav {
  padding: 0.5rem;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.sidebar-link {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1rem;
  color: #94a3b8;
  text-decoration: none;
  border-radius: 0.5rem;
  transition: all 0.2s;

  &:hover {
    background: #334155;
    color: #fff;
  }

  &--active {
    background: #2563eb;
    color: #fff;
  }

  i {
    font-size: 1.125rem;
    width: 20px;
    text-align: center;
  }
}

.main-wrapper {
  flex: 1;
  margin-inline-start: 250px;
  transition: margin 0.3s;

  .sidebar-collapsed & {
    margin-inline-start: 64px;
  }
}

.topbar {
  background: #fff;
  border-bottom: 1px solid #e5e7eb;
  padding: 0.75rem 1.5rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky;
  top: 0;
  z-index: 20;
}

.sidebar-toggle {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 1.25rem;
  color: #374151;
  padding: 0.5rem;
  border-radius: 0.375rem;

  &:hover {
    background: #f3f4f6;
  }
}

.topbar-actions {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.locale-toggle,
.theme-toggle {
  background: transparent;
  border: 1px solid #d1d5db;
  padding: 0.375rem 0.75rem;
  border-radius: 0.375rem;
  cursor: pointer;
  color: #374151;
  font-weight: 600;

  &:hover {
    background: #f3f4f6;
  }
}

.user-menu {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.user-name {
  font-weight: 500;
  color: #374151;
}

.logout-btn {
  background: none;
  border: none;
  cursor: pointer;
  color: #ef4444;
  font-size: 1.125rem;
  padding: 0.375rem;
  border-radius: 0.375rem;

  &:hover {
    background: #fef2f2;
  }
}

.main-content {
  padding: 1.5rem;
}
</style>
