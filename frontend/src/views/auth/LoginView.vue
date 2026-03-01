<template>
  <div class="auth-page">
    <h2>{{ $t('auth.login') }}</h2>

    <!-- Global error -->
    <div v-if="authStore.errors.email?.length" class="alert alert--error">
      <p v-for="err in authStore.errors.email" :key="err">{{ err }}</p>
    </div>

    <form class="auth-form" @submit.prevent="handleLogin" novalidate>
      <div class="form-group">
        <label class="form-label">{{ $t('auth.email') }}</label>
        <input
          v-model="form.email"
          type="email"
          class="form-input"
          :class="{ 'is-invalid': authStore.errors.email }"
          required
          autocomplete="email"
          @focus="authStore.clearErrors()"
        />
        <span v-if="authStore.errors.email" class="form-error">{{ authStore.errors.email[0] }}</span>
      </div>

      <div class="form-group">
        <label class="form-label">{{ $t('auth.password') }}</label>
        <input
          v-model="form.password"
          type="password"
          class="form-input"
          :class="{ 'is-invalid': authStore.errors.password }"
          required
          autocomplete="current-password"
        />
        <span v-if="authStore.errors.password" class="form-error">{{ authStore.errors.password[0] }}</span>
      </div>

      <div class="form-group form-group--inline">
        <label class="checkbox-label">
          <input v-model="form.remember" type="checkbox" />
          {{ $t('auth.rememberMe') }}
        </label>
        <router-link to="/forgot-password" class="forgot-link">{{ $t('auth.forgotPassword') }}</router-link>
      </div>

      <button type="submit" class="btn btn--primary btn--block" :disabled="authStore.loading">
        <span v-if="authStore.loading">{{ $t('app.loading') }}</span>
        <span v-else>{{ $t('auth.login') }}</span>
      </button>

      <p class="mt-4 text-center">
        {{ $t('auth.noAccount') }}
        <router-link to="/register">{{ $t('auth.register') }}</router-link>
      </p>
    </form>
  </div>
</template>

<script setup lang="ts">
import { reactive, onUnmounted } from 'vue'
import { useAuthStore } from '@/stores/auth.store'

const authStore = useAuthStore()

const form = reactive({
  email: '',
  password: '',
  remember: false,
})

async function handleLogin() {
  try {
    await authStore.login({ email: form.email, password: form.password })
  } catch {
    // Errors are handled by the store
  }
}

onUnmounted(() => {
  authStore.clearErrors()
})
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

.alert--error {
  background: #fef2f2;
  border: 1px solid #fecaca;
  color: #dc2626;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem;
  margin-bottom: 1rem;
  font-size: 0.875rem;
}

.form-group--inline {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.checkbox-label {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.875rem;
  cursor: pointer;
}

.forgot-link {
  font-size: 0.875rem;
  color: #2563eb;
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
