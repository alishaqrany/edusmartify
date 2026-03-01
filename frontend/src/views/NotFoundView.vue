<template>
  <div class="not-found">
    <h1>404</h1>
    <p>{{ $t('errors.notFound') }}</p>
    <router-link to="/" class="btn btn--primary">{{ $t('nav.home') }}</router-link>
  </div>
</template>

<style scoped lang="scss">
.not-found {
  text-align: center;
  padding: 6rem 2rem;

  h1 {
    font-size: 6rem;
    font-weight: 800;
    color: #d1d5db;
  }

  p {
    font-size: 1.25rem;
    color: #6b7280;
    margin: 1rem 0 2rem;
  }
}
</style>
