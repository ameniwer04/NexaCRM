<template>
  <div class="admin-layout" :data-theme="theme">

    <!-- ===== Toggle Button ===== -->
    <button class="sidebar-toggle" @click="toggleSidebar" :class="{ closed: !sidebarOpen }">
      {{ sidebarOpen ? '◀' : '▶' }}
    </button>

    <!-- ===== Sidebar with Slide Transition ===== -->
    <Transition name="slide">
      <aside class="sidebar" v-show="sidebarOpen">
        <div class="logo">
          <h2>NEXACRM</h2>
          <span>Panneau Admin</span>
        </div>

        <nav class="nav-menu">
          <router-link to="/admin/dashboard" class="nav-item">
            <span class="icon">📊</span><span>Tableau de bord</span>
          </router-link>

          <div class="nav-section">Gestion</div>
          <router-link to="/admin/clients" class="nav-item">
            <span class="icon">👥</span><span>Clients</span>
          </router-link>
          <router-link to="/admin/leads" class="nav-item">
            <span class="icon">🎯</span><span>Prospects</span>
          </router-link>
          <router-link to="/admin/projects" class="nav-item">
            <span class="icon">📁</span><span>Projets</span>
          </router-link>
          <router-link to="/admin/tasks" class="nav-item">
            <span class="icon">✅</span><span>Tâches</span>
          </router-link>
          <router-link to="/admin/tickets" class="nav-item">
            <span class="icon">🎫</span><span>Tickets</span>
          </router-link>

          <div class="nav-section">Finance</div>
          <router-link to="/admin/invoices" class="nav-item">
            <span class="icon">💰</span><span>Factures</span>
          </router-link>
          <router-link to="/admin/payments" class="nav-item">
            <span class="icon">💳</span><span>Paiements</span>
          </router-link>
          <router-link to="/admin/expenses" class="nav-item">
            <span class="icon">🧾</span><span>Dépenses</span>
          </router-link>

          <div class="nav-section">Documents</div>
          <router-link to="/admin/contracts" class="nav-item">
            <span class="icon">📄</span><span>Contrats</span>
          </router-link>
          <router-link to="/admin/proposals" class="nav-item">
            <span class="icon">📝</span><span>Propositions</span>
          </router-link>

          <div class="nav-section">Système</div>
          <router-link to="/admin/users" class="nav-item">
            <span class="icon">👤</span><span>Utilisateurs</span>
          </router-link>
          <router-link to="/admin/stats" class="nav-item">
            <span class="icon">📈</span><span>Statistiques</span>
          </router-link>
        </nav>

        <div class="sidebar-footer">
          <div class="user-info">
            <div class="avatar">{{ userInitial }}</div>
            <div class="user-details">
              <span class="name">{{ fullName }}</span>
              <span class="role">Administrateur</span>
            </div>
          </div>
          <button @click="handleLogout" class="logout-btn">
            <span>🚪</span><span>Déconnexion</span>
          </button>
        </div>
      </aside>
    </Transition>

    <!-- ===== Main Content ===== -->
    <main class="main-content" :class="{ 'sidebar-closed': !sidebarOpen }">
      <header class="header">
        <div class="header-left">
          <h1>{{ pageTitle }}</h1>
        </div>
        <div class="header-right">
        <NotificationBell />
          <button class="icon-btn" aria-label="Recherche">🔍</button>
        </div>
      </header>
      <div class="content">
        <router-view />
      </div>
    </main>

  </div>
</template>

<script setup lang="ts">
import { computed, inject, ref, type Ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/authStore'
import NotificationBell from '@/components/admin/NotificationBell.vue'

const route = useRoute()
const router = useRouter()
const authStore = useAuthStore()

// ✅ Theme من App.vue
const theme = inject<Ref<'light' | 'dark'>>('theme')

// ✅ Sidebar toggle
const sidebarOpen = ref(true)
const toggleSidebar = () => { sidebarOpen.value = !sidebarOpen.value }

const userInitial = computed(() => {
  const name = authStore.user?.first_name || authStore.user?.name || 'A'
  return name.charAt(0).toUpperCase()
})

const fullName = computed(() => {
  const { first_name, last_name, name } = authStore.user ?? {}
  if (first_name || last_name) return `${first_name ?? ''} ${last_name ?? ''}`.trim()
  return name ?? 'Administrateur'
})

const pageTitle = computed(() => {
  const segments = route.path.split('/').filter(Boolean)
  if (segments.includes('leads')) {
    const last = segments[segments.length - 1]
    if (last === 'kanban') return 'Kanban Prospects'
    if (last && !isNaN(Number(last))) return 'Détail du Prospect'
    return 'Gestion des Prospects'
  }
  const segment = segments.pop() ?? 'dashboard'
  const PAGE_TITLES: Record<string, string> = {
    dashboard: 'Tableau de bord',
    clients: 'Gestion des Clients',
    projects: 'Gestion des Projets',
    tasks: 'Gestion des Tâches',
    tickets: 'Tickets Support',
    invoices: 'Factures',
    payments: 'Paiements',
    expenses: 'Dépenses',
    contracts: 'Contrats',
    proposals: 'Propositions',
    users: 'Utilisateurs',
    stats: 'Statistiques',
  }
  return PAGE_TITLES[segment] ?? 'NEXACRM'
})

const handleLogout = () => {
  authStore.logout()
  router.push('/login')
}
</script>

<style scoped>
*,
*::before,
*::after { box-sizing: border-box; }

/* ========== CSS Variables — LIGHT ========== */
.admin-layout {
  --sidebar-bg: linear-gradient(160deg, #877474 0%, #8f8b94 100%);
  --sidebar-text: #fff;
  --sidebar-border: rgba(255,255,255,0.1);
  --sidebar-hover: rgba(255,255,255,0.12);
  --sidebar-active: rgba(255,255,255,0.22);
  --header-bg: #ffffff;
  --header-border: #e5e5e0;
  --header-text: #1a1a1a;
  --icon-btn-hover: #f0efeb;
  --content-bg: #f7f7f5;
  --toggle-bg: #ffffff;
  --toggle-color: #333;
  --toggle-shadow: rgba(0,0,0,0.15);
}

/* ========== CSS Variables — DARK ========== */
.admin-layout[data-theme='dark'] {
  --sidebar-bg: linear-gradient(160deg, #1a1a2e 0%, #16213e 100%);
  --sidebar-text: #e0e0e0;
  --sidebar-border: rgba(255,255,255,0.06);
  --sidebar-hover: rgba(255,255,255,0.08);
  --sidebar-active: rgba(255,255,255,0.15);
  --header-bg: #12122a;
  --header-border: #2e2e4e;
  --header-text: #f0f0f0;
  --icon-btn-hover: #1e1e3a;
  --content-bg: #1a1a2e;
  --toggle-bg: #12122a;
  --toggle-color: #f0f0f0;
  --toggle-shadow: rgba(0,0,0,0.4);
}

/* ========== Layout ========== */
.admin-layout {
  display: flex;
  min-height: 100vh;
  transition: background 0.3s, color 0.3s;
}

/* ========== Toggle Button ========== */
.sidebar-toggle {
  position: fixed;
  top: 18px;
  left: 228px;
  z-index: 200;
  width: 32px;
  height: 32px;
  border: none;
  border-radius: 6px;
  background: var(--toggle-bg);
  color: var(--toggle-color);
  cursor: pointer;
  font-size: 11px;
  box-shadow: 0 2px 8px var(--toggle-shadow);
  transition: left 0.35s ease, background 0.3s, color 0.3s;
  display: flex;
  align-items: center;
  justify-content: center;
}

.sidebar-toggle.closed {
  left: 12px;
}

/* ========== Sidebar ========== */
.sidebar {
  width: 260px;
  background: var(--sidebar-bg);
  color: var(--sidebar-text);
  display: flex;
  flex-direction: column;
  position: fixed;
  inset: 0 auto 0 0;
  height: 100vh;
  overflow-y: auto;
  z-index: 100;
  transition: background 0.3s;
}

.logo {
  padding: 24px 20px;
  border-bottom: 1px solid var(--sidebar-border);
  flex-shrink: 0;
}
.logo h2 { font-size: 20px; font-weight: 700; margin: 0 0 3px; }
.logo span { font-size: 11px; opacity: 0.7; }

.nav-menu { flex: 1; padding: 12px 0; overflow-y: auto; }

.nav-section {
  font-size: 10px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  opacity: 0.5;
  padding: 16px 20px 6px;
  user-select: none;
  color: var(--sidebar-text);
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 20px;
  margin: 2px 8px;
  border-radius: 8px;
  color: var(--sidebar-text);
  text-decoration: none;
  font-size: 13px;
  transition: background 0.2s;
  opacity: 0.9;
}
.nav-item:hover { background: var(--sidebar-hover); opacity: 1; }
.nav-item.router-link-active {
  background: var(--sidebar-active);
  font-weight: 600;
  opacity: 1;
}

.icon { font-size: 15px; width: 20px; text-align: center; flex-shrink: 0; }

.sidebar-footer {
  padding: 16px;
  border-top: 1px solid var(--sidebar-border);
  flex-shrink: 0;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px;
  margin-bottom: 12px;
  background: rgba(255,255,255,0.1);
  border-radius: 8px;
}

.avatar {
  width: 36px; height: 36px;
  border-radius: 50%;
  background: rgba(255,255,255,0.2);
  display: flex; align-items: center; justify-content: center;
  font-size: 14px; font-weight: 600;
  flex-shrink: 0;
  color: #fff;
}

.user-details { display: flex; flex-direction: column; min-width: 0; }
.name { font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.role { font-size: 11px; opacity: 0.7; }

.logout-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  padding: 9px;
  background: rgba(255,255,255,0.1);
  border: 1px solid rgba(255,255,255,0.15);
  border-radius: 8px;
  color: var(--sidebar-text);
  font-size: 13px;
  cursor: pointer;
  transition: background 0.2s;
}
.logout-btn:hover { background: rgba(255,255,255,0.22); }

/* ========== Slide Transition ========== */
.slide-enter-active,
.slide-leave-active {
  transition: transform 0.35s ease, opacity 0.35s ease;
}
.slide-enter-from,
.slide-leave-to {
  transform: translateX(-100%);
  opacity: 0;
}

/* ========== Main Content ========== */
.main-content {
  flex: 1;
  margin-left: 260px;
  min-width: 0;
  background: var(--content-bg);
  transition: margin-left 0.35s ease, background 0.3s;
}

.main-content.sidebar-closed {
  margin-left: 0;
}

.header {
  position: sticky;
  top: 0;
  z-index: 10;
  background: var(--header-bg);
  padding: 16px 28px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid var(--header-border);
  transition: background 0.3s, border-color 0.3s;
}

.header-left h1 {
  margin: 0;
  font-size: 20px;
  font-weight: 500;
  color: var(--header-text);
  transition: color 0.3s;
}

.header-right { display: flex; gap: 8px; }

.icon-btn {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 18px;
  padding: 4px 6px;
  border-radius: 6px;
  transition: background 0.2s;
}
.icon-btn:hover { background: var(--icon-btn-hover); }

.content {
  padding: 2rem;
  background: var(--content-bg);
  min-height: calc(100vh - 57px);
  color: var(--header-text);
  transition: background 0.3s, color 0.3s;
}

@media (max-width: 768px) {
  .sidebar { transform: translateX(-100%); }
  .main-content { margin-left: 0; }
  .sidebar-toggle { left: 12px; }
}
</style>