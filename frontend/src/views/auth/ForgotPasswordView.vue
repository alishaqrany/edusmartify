<template>
  <div class="auth-page">
    <h2>{{ $t('auth.forgotPassword') }}</h2>
    <p class="text-muted mb-4">{{ $t('auth.forgotPasswordDesc') }}</p>

    <div v-if="successMessage" class="alert alert--success">
      <p>{{ successMessage }}</p>
    </div>

    <div v-if="errorMessage" class="alert alert--error">
      <p>{{ errorMessage }}</p>
    </div>

    <form v-if="!successMessage" @submit.prevent="handleSubmit" novalidate>
      <div class="form-group">
        <label class="form-label">{{ $t('auth.email') }}</label>
        <input
          v-model="email"
          type="email"
          class="form-input"
          :class="{ 'is-invalid': errors.email }"
          required
          autocomplete="email"
        />
        <span v-if="errors.email" class="form-error">{{ errors.email[0] }}</span>
      </div>

      <button type="submit" class="btn btn--primary btn--block" :disabled="loading">
        <span v-if="loading">{{ $t('app.loading') }}</span>
        <span v-else>{{ $t('auth.sendResetLink') }}</span>
      </button>

      <p class="mt-4 text-center">
        <router-link to="/login">{{ $t('app.back') }}</router-link>
      </p>
    </form>

    <div v-else class="text-center mt-4">
      <router-link to="/login" class="btn btn--primary">{{ $t('auth.login') }}</router-link>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import { authApi } from '@/api/auth.api'

const email = ref('')
const loading = ref(false)
const successMessage = ref('')
const errorMessage = ref('')
const errors = reactive<Record<string, string[]>>({})

async function handleSubmit() {
  loading.value = true
  errorMessage.value = ''
  errors.email = undefined as any
  try {
    const response = await authApi.forgotPassword({ email: email.value })
    successMessage.value = response.data.message || 'تم إرسال رابط الاستعادة'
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
    margin-bottom: 0.5rem;
    font-size: 1.5rem;
    text-align: center;
  }
}

.text-muted {
  color: #6b7280;
  text-align: center;
  font-size: 0.9rem;
}

.mb-4 {
  margin-bottom: 1.5rem;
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
</style>
