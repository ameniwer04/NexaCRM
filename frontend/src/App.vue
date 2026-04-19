<template>
  <div :class="['app', theme]">
    <!-- Header global avec bouton thème -->
    <header class="app-header">
      <button @click="toggleTheme" class="theme-btn">
        {{ theme === 'light' ? '🌞 Clair' : '🌙 Sombre' }}
      </button>
    </header>

    <!-- Tout le reste des pages -->
    <router-view />
  </div>
</template>

<script setup lang="ts">
import { ref, provide, onMounted } from 'vue'
import { useAuthStore } from './stores/authStore'

const authStore = useAuthStore()

onMounted(() => {
  authStore.checkAuth()
})

// Thème global
const theme = ref<'light' | 'dark'>('light')
const toggleTheme = () => {
  theme.value = theme.value === 'light' ? 'dark' : 'light'
}

// Fournir le thème aux composants enfants
provide('theme', theme)
provide('toggleTheme', toggleTheme)
</script>

<style scoped>
.app.light {
  background: #f5f7fa;
  color: #333;
}

.app.dark {
  background: #1c1c1c;
  color: #f0f0f0;
}

/* Header et bouton thème */
.app-header {
  padding: 12px 24px;
  display: flex;
  justify-content: flex-end;
  border-bottom: 1px solid #e0e0e0;
}

.theme-btn {
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.app.light .theme-btn {
  background: #e0e0e0;
  color: #333;
}

.app.light .theme-btn:hover {
  background: #ccc;
}

.app.dark .theme-btn {
  background: #333;
  color: #fff;
}

.app.dark .theme-btn:hover {
  background: #555;
}
</style>
