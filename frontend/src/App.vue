<template>
  <div :class="['app', theme]">
    <header class="app-header">
      <button @click="toggleTheme" class="theme-btn">
        {{ theme === 'light' ? '🌞 Clair' : '🌙 Sombre' }}
      </button>
    </header>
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

const theme = ref<'light' | 'dark'>('light')
const toggleTheme = () => {
  theme.value = theme.value === 'light' ? 'dark' : 'light'
}

provide('theme', theme)
provide('toggleTheme', toggleTheme)
</script>

<!-- ⚠️ بدون scoped — global عشان تتطبّق على الكل -->
<style>
/* ====== CSS Variables حسب الثيم ====== */
.app.light {
  --bg-main: #f5f7fa;
  --bg-card: #ffffff;
  --bg-sidebar: #7a6060;
  --text-primary: #333333;
  --text-secondary: #666666;
  --text-sidebar: #ffffff;
  --border-color: #e0e0e0;
  --header-bg: #ffffff;
  --hover-bg: rgba(255,255,255,0.15);
}

.app.dark {
  --bg-main: #1a1a2e;
  --bg-card: #16213e;
  --bg-sidebar: #0f0f1a;
  --text-primary: #f0f0f0;
  --text-secondary: #aaaaaa;
  --text-sidebar: #dddddd;
  --border-color: #2e2e4e;
  --header-bg: #12122a;
  --hover-bg: rgba(255,255,255,0.08);
}

/* ====== تطبيق Variables على الكل ====== */
.app {
  min-height: 100vh;
  background: var(--bg-main);
  color: var(--text-primary);
  transition: background 0.3s, color 0.3s;
}

.app-header {
  padding: 12px 24px;
  display: flex;
  justify-content: flex-end;
  background: var(--header-bg);
  border-bottom: 1px solid var(--border-color);
  transition: background 0.3s;
}

.theme-btn {
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  background: var(--border-color);
  color: var(--text-primary);
}

.theme-btn:hover {
  opacity: 0.8;
}
</style>