import { defineStore } from 'pinia'
import { ref, computed, watch } from 'vue'
import { usePreferredDark } from '@vueuse/core'

export type Locale = 'ar' | 'en'
export type Theme = 'light' | 'dark' | 'system'

export const useAppStore = defineStore('app', () => {
  const locale = ref<Locale>((localStorage.getItem('locale') as Locale) || 'ar')
  const theme = ref<Theme>((localStorage.getItem('theme') as Theme) || 'light')
  const sidebarOpen = ref(true)

  const prefersDark = usePreferredDark()

  const isRtl = computed(() => locale.value === 'ar')
  const isDark = computed(() => {
    if (theme.value === 'system') return prefersDark.value
    return theme.value === 'dark'
  })

  function setLocale(newLocale: Locale) {
    locale.value = newLocale
    localStorage.setItem('locale', newLocale)
    document.documentElement.lang = newLocale
    document.documentElement.dir = newLocale === 'ar' ? 'rtl' : 'ltr'
  }

  function setTheme(newTheme: Theme) {
    theme.value = newTheme
    localStorage.setItem('theme', newTheme)
  }

  function toggleSidebar() {
    sidebarOpen.value = !sidebarOpen.value
  }

  // Sync dark class on <html>
  watch(isDark, (dark) => {
    document.documentElement.classList.toggle('dark', dark)
  }, { immediate: true })

  // Init direction on load
  watch(locale, (loc) => {
    document.documentElement.lang = loc
    document.documentElement.dir = loc === 'ar' ? 'rtl' : 'ltr'
  }, { immediate: true })

  return {
    locale,
    theme,
    sidebarOpen,
    isRtl,
    isDark,
    setLocale,
    setTheme,
    toggleSidebar,
  }
})
