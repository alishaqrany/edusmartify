import apiClient from './client'

export interface LoginPayload {
  email: string
  password: string
}

export interface RegisterPayload {
  first_name: string
  last_name: string
  email: string
  phone?: string
  role: string
  password: string
  password_confirmation: string
}

export interface ForgotPasswordPayload {
  email: string
}

export interface ResetPasswordPayload {
  email: string
  token: string
  password: string
  password_confirmation: string
}

export interface UpdateProfilePayload {
  first_name?: string
  last_name?: string
  phone?: string
  bio?: string
  locale?: string
  timezone?: string
}

export interface ChangePasswordPayload {
  current_password: string
  password: string
  password_confirmation: string
}

export const authApi = {
  register(data: RegisterPayload) {
    return apiClient.post('/auth/register', data)
  },

  login(data: LoginPayload) {
    return apiClient.post('/auth/login', data)
  },

  logout() {
    return apiClient.post('/auth/logout')
  },

  forgotPassword(data: ForgotPasswordPayload) {
    return apiClient.post('/auth/forgot-password', data)
  },

  resetPassword(data: ResetPasswordPayload) {
    return apiClient.post('/auth/reset-password', data)
  },

  me() {
    return apiClient.get('/auth/me')
  },

  updateProfile(data: UpdateProfilePayload) {
    return apiClient.put('/profile', data)
  },

  changePassword(data: ChangePasswordPayload) {
    return apiClient.put('/profile/password', data)
  },

  uploadAvatar(file: File) {
    const formData = new FormData()
    formData.append('avatar', file)
    return apiClient.post('/profile/avatar', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
  },

  getCsrfCookie() {
    return apiClient.get('/sanctum/csrf-cookie', {
      baseURL: import.meta.env.VITE_API_URL?.replace('/api/v1', '') || 'http://localhost:8000',
    })
  },
}
