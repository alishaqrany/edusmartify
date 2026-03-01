<template>
  <div class="auth-page">
    <h2>{{ $t('auth.register') }}</h2>

    <form class="auth-form" @submit.prevent="handleRegister" novalidate>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">{{ $t('auth.firstName') }}</label>
          <input
            v-model="form.first_name"
            type="text"
            class="form-input"
            :class="{ 'is-invalid': authStore.errors.first_name }"
            required
            autocomplete="given-name"
          />
          <span v-if="authStore.errors.first_name" class="form-error">{{ authStore.errors.first_name[0] }}</span>
        </div>
        <div class="form-group">
          <label class="form-label">{{ $t('auth.lastName') }}</label>
          <input
            v-model="form.last_name"
            type="text"
            class="form-input"
            :class="{ 'is-invalid': authStore.errors.last_name }"
            required
            autocomplete="family-name"
          />
          <span v-if="authStore.errors.last_name" class="form-error">{{ authStore.errors.last_name[0] }}</span>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">{{ $t('auth.email') }}</label>
        <input
          v-model="form.email"
          type="email"
          class="form-input"
          :class="{ 'is-invalid': authStore.errors.email }"
          required
          autocomplete="email"
        />
        <span v-if="authStore.errors.email" class="form-error">{{ authStore.errors.email[0] }}</span>
      </div>

      <div class="form-group">
        <label class="form-label">{{ $t('auth.phone') }}</label>
        <input
          v-model="form.phone"
          type="tel"
          class="form-input"
          :class="{ 'is-invalid': authStore.errors.phone }"
          autocomplete="tel"
        />
        <span v-if="authStore.errors.phone" class="form-error">{{ authStore.errors.phone[0] }}</span>
      </div>

      <div class="form-group">
        <label class="form-label">{{ $t('auth.role') }}</label>
        <select
          v-model="form.role"
          class="form-input"
          :class="{ 'is-invalid': authStore.errors.role }"
          required
        >
          <option value="student">{{ $t('auth.student') }}</option>
          <option value="teacher">{{ $t('auth.teacher') }}</option>
          <option value="parent">{{ $t('auth.parent') }}</option>
        </select>
        <span v-if="authStore.errors.role" class="form-error">{{ authStore.errors.role[0] }}</span>
      </div>

      <div class="form-group">
        <label class="form-label">{{ $t('auth.password') }}</label>
        <input
          v-model="form.password"
          type="password"
          class="form-input"
          :class="{ 'is-invalid': authStore.errors.password }"
          required
          autocomplete="new-password"
        />
        <span v-if="authStore.errors.password" class="form-error">{{ authStore.errors.password[0] }}</span>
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

      <button type="submit" class="btn btn--primary btn--block" :disabled="authStore.loading">
        <span v-if="authStore.loading">{{ $t('app.loading') }}</span>
        <span v-else>{{ $t('auth.register') }}</span>
      </button>

      <p class="mt-4 text-center">
        {{ $t('auth.hasAccount') }}
        <router-link to="/login">{{ $t('auth.login') }}</router-link>
      </p>
    </form>
  </div>
</template>

<script setup lang="ts">
import { reactive, onUnmounted } from 'vue'
import { useAuthStore } from '@/stores/auth.store'

const authStore = useAuthStore()

const form = reactive({
  first_name: '',
  last_name: '',
  email: '',
  phone: '',
  role: 'student',
  password: '',
  password_confirmation: '',
})

async function handleRegister() {
  try {
    await authStore.register(form)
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
  max-width: 480px;
  margin: 2rem auto;
  padding: 0 1rem;

  h2 {
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
    text-align: center;
  }
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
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
