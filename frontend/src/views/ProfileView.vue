<template>
  <div class="profile-page">
    <h1>{{ $t('profile.title') }}</h1>

    <div v-if="successMessage" class="alert alert--success">
      <p>{{ successMessage }}</p>
    </div>
    <div v-if="errorMessage" class="alert alert--error">
      <p>{{ errorMessage }}</p>
    </div>

    <!-- Profile Info Card -->
    <div class="card mb-6">
      <div class="card-header">
        <h2>{{ $t('profile.personalInfo') }}</h2>
      </div>
      <div class="card-body">
        <div class="profile-header">
          <div class="avatar-section">
            <div class="avatar">
              <img v-if="authStore.user?.avatar" :src="authStore.user.avatar" :alt="authStore.userName" />
              <span v-else class="avatar-initials">{{ initials }}</span>
            </div>
            <div class="avatar-upload">
              <label class="btn btn--outline btn--sm">
                {{ $t('profile.uploadAvatar') }}
                <input type="file" accept="image/*" class="hidden" @change="handleAvatarUpload" />
              </label>
            </div>
          </div>
          <div class="profile-meta">
            <h3>{{ authStore.userName }}</h3>
            <p class="text-muted">{{ authStore.user?.email }}</p>
            <span class="role-badge">{{ authStore.primaryRole }}</span>
          </div>
        </div>

        <form @submit.prevent="handleUpdateProfile" class="profile-form">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">{{ $t('auth.firstName') }}</label>
              <input v-model="profileForm.first_name" type="text" class="form-input" />
              <span v-if="profileErrors.first_name" class="form-error">{{ profileErrors.first_name[0] }}</span>
            </div>
            <div class="form-group">
              <label class="form-label">{{ $t('auth.lastName') }}</label>
              <input v-model="profileForm.last_name" type="text" class="form-input" />
              <span v-if="profileErrors.last_name" class="form-error">{{ profileErrors.last_name[0] }}</span>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">{{ $t('auth.phone') }}</label>
            <input v-model="profileForm.phone" type="tel" class="form-input" />
            <span v-if="profileErrors.phone" class="form-error">{{ profileErrors.phone[0] }}</span>
          </div>

          <div class="form-group">
            <label class="form-label">{{ $t('profile.bio') }}</label>
            <textarea v-model="profileForm.bio" class="form-input form-textarea" rows="3"></textarea>
          </div>

          <button type="submit" class="btn btn--primary" :disabled="profileLoading">
            <span v-if="profileLoading">{{ $t('app.loading') }}</span>
            <span v-else>{{ $t('app.save') }}</span>
          </button>
        </form>
      </div>
    </div>

    <!-- Change Password Card -->
    <div class="card">
      <div class="card-header">
        <h2>{{ $t('profile.changePassword') }}</h2>
      </div>
      <div class="card-body">
        <form @submit.prevent="handleChangePassword">
          <div class="form-group">
            <label class="form-label">{{ $t('profile.currentPassword') }}</label>
            <input
              v-model="passwordForm.current_password"
              type="password"
              class="form-input"
              :class="{ 'is-invalid': passwordErrors.current_password }"
              autocomplete="current-password"
            />
            <span v-if="passwordErrors.current_password" class="form-error">{{ passwordErrors.current_password[0] }}</span>
          </div>

          <div class="form-group">
            <label class="form-label">{{ $t('profile.newPassword') }}</label>
            <input
              v-model="passwordForm.password"
              type="password"
              class="form-input"
              :class="{ 'is-invalid': passwordErrors.password }"
              autocomplete="new-password"
            />
            <span v-if="passwordErrors.password" class="form-error">{{ passwordErrors.password[0] }}</span>
          </div>

          <div class="form-group">
            <label class="form-label">{{ $t('profile.confirmNewPassword') }}</label>
            <input
              v-model="passwordForm.password_confirmation"
              type="password"
              class="form-input"
              autocomplete="new-password"
            />
          </div>

          <button type="submit" class="btn btn--primary" :disabled="passwordLoading">
            <span v-if="passwordLoading">{{ $t('app.loading') }}</span>
            <span v-else>{{ $t('profile.changePassword') }}</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { reactive, ref, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth.store'
import { authApi } from '@/api/auth.api'

const authStore = useAuthStore()

const successMessage = ref('')
const errorMessage = ref('')
const profileLoading = ref(false)
const passwordLoading = ref(false)
const profileErrors = reactive<Record<string, string[]>>({})
const passwordErrors = reactive<Record<string, string[]>>({})

const initials = computed(() => {
  const f = authStore.user?.first_name?.[0] || ''
  const l = authStore.user?.last_name?.[0] || ''
  return (f + l).toUpperCase()
})

const profileForm = reactive({
  first_name: '',
  last_name: '',
  phone: '',
  bio: '',
})

const passwordForm = reactive({
  current_password: '',
  password: '',
  password_confirmation: '',
})

onMounted(() => {
  if (authStore.user) {
    profileForm.first_name = authStore.user.first_name || ''
    profileForm.last_name = authStore.user.last_name || ''
    profileForm.phone = authStore.user.phone || ''
    profileForm.bio = authStore.user.bio || ''
  }
})

function clearMessages() {
  successMessage.value = ''
  errorMessage.value = ''
}

async function handleUpdateProfile() {
  clearMessages()
  Object.keys(profileErrors).forEach(key => delete profileErrors[key])
  profileLoading.value = true
  try {
    await authApi.updateProfile(profileForm)
    await authStore.fetchUser()
    successMessage.value = 'تم تحديث الملف الشخصي بنجاح'
  } catch (err: any) {
    if (err.response?.status === 422) {
      Object.assign(profileErrors, err.response.data.errors || {})
    } else {
      errorMessage.value = err.response?.data?.message || 'حدث خطأ غير متوقع'
    }
  } finally {
    profileLoading.value = false
  }
}

async function handleChangePassword() {
  clearMessages()
  Object.keys(passwordErrors).forEach(key => delete passwordErrors[key])
  passwordLoading.value = true
  try {
    await authApi.changePassword(passwordForm)
    successMessage.value = 'تم تغيير كلمة المرور بنجاح'
    passwordForm.current_password = ''
    passwordForm.password = ''
    passwordForm.password_confirmation = ''
  } catch (err: any) {
    if (err.response?.status === 422) {
      Object.assign(passwordErrors, err.response.data.errors || {})
    } else {
      errorMessage.value = err.response?.data?.message || 'حدث خطأ غير متوقع'
    }
  } finally {
    passwordLoading.value = false
  }
}

async function handleAvatarUpload(event: Event) {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return

  clearMessages()
  try {
    await authApi.uploadAvatar(file)
    await authStore.fetchUser()
    successMessage.value = 'تم رفع الصورة بنجاح'
  } catch (err: any) {
    errorMessage.value = err.response?.data?.message || 'حدث خطأ في رفع الصورة'
  }
}
</script>

<style scoped lang="scss">
.profile-page {
  max-width: 700px;

  h1 {
    margin-bottom: 1.5rem;
  }
}

.mb-6 {
  margin-bottom: 2rem;
}

.card {
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 0.75rem;
  overflow: hidden;
}

.card-header {
  padding: 1rem 1.5rem;
  border-bottom: 1px solid #e5e7eb;
  background: #f9fafb;

  h2 {
    margin: 0;
    font-size: 1.1rem;
  }
}

.card-body {
  padding: 1.5rem;
}

.profile-header {
  display: flex;
  gap: 1.5rem;
  align-items: flex-start;
  margin-bottom: 2rem;
  padding-bottom: 1.5rem;
  border-bottom: 1px solid #e5e7eb;
}

.avatar {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  overflow: hidden;
  background: #e5e7eb;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;

  img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
}

.avatar-initials {
  font-size: 1.5rem;
  font-weight: 700;
  color: #374151;
}

.avatar-section {
  text-align: center;
}

.avatar-upload {
  margin-top: 0.5rem;
}

.hidden {
  display: none;
}

.profile-meta {
  h3 {
    margin: 0 0 0.25rem;
    font-size: 1.25rem;
  }
}

.text-muted {
  color: #6b7280;
  margin: 0 0 0.5rem;
}

.role-badge {
  display: inline-block;
  padding: 0.2rem 0.75rem;
  background: #dbeafe;
  color: #2563eb;
  border-radius: 1rem;
  font-size: 0.8rem;
  font-weight: 500;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.form-textarea {
  resize: vertical;
  min-height: 80px;
}

.profile-form {
  max-width: 500px;
}

.alert--success {
  background: #f0fdf4;
  border: 1px solid #bbf7d0;
  color: #16a34a;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem;
  margin-bottom: 1rem;
  font-size: 0.875rem;
}

.alert--error {
  background: #fef2f2;
  border: 1px solid #fecaca;
  color: #dc2626;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem;
  margin-bottom: 1rem;
  font-size: 0.875rem;
}

.form-error {
  color: #dc2626;
  font-size: 0.8rem;
  margin-top: 0.25rem;
  display: block;
}

.is-invalid {
  border-color: #dc2626 !important;
}

.btn--outline {
  background: transparent;
  border: 1px solid #d1d5db;
  color: #374151;
  padding: 0.4rem 0.75rem;
  border-radius: 0.375rem;
  font-size: 0.8rem;
  cursor: pointer;

  &:hover {
    background: #f3f4f6;
  }
}

.btn--sm {
  font-size: 0.8rem;
  padding: 0.35rem 0.75rem;
}
</style>
