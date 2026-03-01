<template>
  <div class="auth-page">
    <h2>{{ $t('auth.resetPassword') }}</h2>

    <div v-if="successMessage" class="alert alert--success">
      <p>{{ successMessage }}</p>
      <router-link to="/login" class="btn btn--primary btn--block mt-4">{{ $t('auth.login') }}</router-link>
    </div>

    <div v-if="errorMessage" class="alert alert--error">
      <p>{{ errorMessage }}</p>
    </div>

    <form v-if="!successMessage" @submit.prevent="handleSubmit" novalidate>
      <div class="form-group">
        <label class="form-label">{{ $t('auth.email') }}</label>
        <input
          v-model="form.email"
          type="email"
          class="form-input"
          :class="{ 'is-invalid': errors.email }"
          required
          autocomplete="email"
        />
        <span v-if="errors.email" class="form-error">{{ errors.email[0] }}</span>
      </div>

      <div class="form-group">
        <label class="form-label">{{ $t('auth.password') }}</label>
        <input
          v-model="form.password"
          type="password"
          class="form-input"
          :class="{ 'is-invalid': errors.password }"
          required
          autocomplete="new-password"
        />
        <span v-if="errors.password" class="form-error">{{ errors.password[0] }}</span>
      </div>

      <div class="form-group">
        <label class="form-label">{{ $t('auth.confirmPassword') }}</label>
        <input
          v-model="form.password_confirmation"
          type="password"
          class="form-input"
          required
          autocomplete="new-password"
        />
      </div>

      <button type="submit" class="btn btn--primary btn--block" :disabled="loading">
        <span v-if="loading">{{ $t('app.loading') }}</span>
        <span v-else>{{ $t('auth.resetPassword') }}</span>
      </button>
    </form>
  </div>
</template>

<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRoute } from 'vue-router'
import { authApi } from '@/api/auth.api'

const route = useRoute()
const loading = ref(false)
const successMessage = ref('')
const errorMessage = ref('')
const errors = reactive<Record<string, string[]>>({})

const form = reactive({
  email: (route.query.email as string) || '',
  password: '',
  password_confirmation: '',
  token: (route.query.token as string) || '',
})

async function handleSubmit() {
  loading.value = true
  errorMessage.value = ''
  Object.keys(errors).forEach(key => delete errors[key])
  try {
    const response = await authApi.resetPassword(form)
    successMessage.value = response.data.message || 'تم إعادة تعيين كلمة المرور بنجاح'
  } catch (err: any) {
    if (err.response?.status === 422) {
      Object.assign(errors, err.response.data.errors || {})
    } else {
      errorMessage.value = err.response?.data?.message || 'حدث خطأ غير متوقع'
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped lang="scss">
.auth-page {
  max-width: 420px;
  margin: 2rem auto;
  padding: 0 1rem;

  h2 {
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
    text-align: center;
  }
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

.mt-4 {
  margin-top: 1rem;
}
</style>
