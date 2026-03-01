<template>
  <div class="dashboard-home">
    <h1>{{ $t('dashboard.welcome', { name: authStore.userName }) }}</h1>
    <div class="stats-grid">
      <div class="card">
        <div class="card-body">
          <h3>{{ $t('dashboard.totalCourses') }}</h3>
          <p class="stat-number">0</p>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <h3>{{ $t('dashboard.pendingAssignments') }}</h3>
          <p class="stat-number">0</p>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <h3>{{ $t('dashboard.averageGrade') }}</h3>
          <p class="stat-number">--</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useAuthStore } from '@/stores/auth.store'

const authStore = useAuthStore()
</script>

<style scoped lang="scss">
.dashboard-home h1 {
  margin-bottom: 2rem;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
}

.stat-number {
  font-size: 2rem;
  font-weight: 700;
  color: #2563eb;
  margin-top: 0.5rem;
}
</style>
