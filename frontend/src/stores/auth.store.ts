import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { authApi } from '@/api/auth.api'
import router from '@/router'

export interface User {
  uuid: string
  first_name: string
  last_name: string
  full_name: string
  email: string
  phone: string | null
  avatar: string | null
  bio: string | null
  locale: string
  timezone: string
  is_active: boolean
  role: string
  roles: string[]
  email_verified_at: string | null
  last_login_at: string | null
  created_at: string
}

const TOKEN_KEY = 'auth_token'

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const token = ref<string | null>(localStorage.getItem(TOKEN_KEY))
  const loading = ref(false)
  const errors = ref<Record<string, string[]>>({})

  const isAuthenticated = computed(() => !!token.value && !!user.value)
  const userName = computed(() => user.value?.full_name ?? '')
  const userRoles = computed(() => user.value?.roles ?? [])
  const primaryRole = computed(() => user.value?.role ?? '')
  const isTeacher = computed(() => userRoles.value.includes('teacher'))
  const isStudent = computed(() => userRoles.value.includes('student'))
  const isParent = computed(() => userRoles.value.includes('parent'))
  const isAdmin = computed(() => userRoles.value.includes('admin') || userRoles.value.includes('super_admin'))

  function setToken(newToken: string) {
    token.value = newToken
    localStorage.setItem(TOKEN_KEY, newToken)
  }

  function clearAuth() {
    user.value = null
    token.value = null
    localStorage.removeItem(TOKEN_KEY)
  }

  function clearErrors() {
    errors.value = {}
  }

  async function login(payload: { email: string; password: string }) {
    loading.value = true
    errors.value = {}
    try {
      const response = await authApi.login(payload)
      const data = response.data.data
      if (data.token) {
        setToken(data.token)
      }
      user.value = data.user
      const redirect = router.currentRoute.value.query.redirect as string
      await router.push(redirect || '/dashboard')
    } catch (err: any) {
      if (err.response?.status === 422) {
        errors.value = err.response.data.errors || {}
      } else if (err.response?.status === 401) {
        errors.value = { email: [err.response.data.message || 'بيانات الدخول غير صحيحة'] }
      }
      throw err
    } finally {
      loading.value = false
    }
  }

  async function register(payload: {
    first_name: string
    last_name: string
    email: string
    phone?: string
    role: string
    password: string
    password_confirmation: string
  }) {
    loading.value = true
    errors.value = {}
    try {
      const response = await authApi.register(payload)
      const data = response.data.data
      if (data.token) {
        setToken(data.token)
      }
      user.value = data.user
      await router.push('/dashboard')
    } catch (err: any) {
      if (err.response?.status === 422) {
        errors.value = err.response.data.errors || {}
      }
      throw err
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    try {
      await authApi.logout()
    } catch {
      // Logout even if the API call fails
    } finally {
      clearAuth()
      await router.push('/login')
    }
  }

  async function fetchUser() {
    if (!token.value) return
    try {
      const response = await authApi.me()
      user.value = response.data.data
    } catch {
      clearAuth()
    }
  }

  return {
    user,
    token,
    loading,
    errors,
    isAuthenticated,
    userName,
    primaryRole,
    userRoles,
    isTeacher,
    isStudent,
    isParent,
    isAdmin,
    login,
    register,
    logout,
    fetchUser,
    clearAuth,
    clearErrors,
  }
})
