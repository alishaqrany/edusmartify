<template>
  <div class="home-page">
    <section class="hero">
      <h1>{{ $t('app.name') }}</h1>
      <p class="hero-tagline">{{ $t('app.tagline') }}</p>
      <div class="hero-actions">
        <router-link to="/register" class="btn btn--primary btn--lg">
          {{ $t('auth.register') }}
        </router-link>
        <router-link to="/login" class="btn btn--secondary btn--lg">
          {{ $t('auth.login') }}
        </router-link>
      </div>
    </section>
  </div>
</template>

<style scoped lang="scss">
.hero {
  text-align: center;
  padding: 6rem 2rem;

  h1 {
    font-size: 3rem;
    font-weight: 800;
    color: #2563eb;
    margin-bottom: 1rem;
  }
}

.hero-tagline {
  font-size: 1.25rem;
  color: #6b7280;
  margin-bottom: 2rem;
}

.hero-actions {
  display: flex;
  justify-content: center;
  gap: 1rem;
}
</style>
