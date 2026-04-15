<template>
  <div class="admin-layout">
    <aside class="sidebar">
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

        <!-- Leads Section -->
        <router-link to="/admin/leads" class="nav-item">
          <span class="icon">🎯</span><span>Prospects</span>
        </router-link>
        <router-link to="/admin/leads/kanban" class="nav-item">
          <span class="icon">📋</span><span>Kanban Prospects</span>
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

    <main class="main-content">
      <header class="header">
        <div class="header-left">
          <h1>{{ pageTitle }}</h1>
        </div>
        <div class="header-right">
          <button class="icon-btn" aria-label="Notifications">🔔</button>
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
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/authStore'

const route = useRoute()
const router = useRouter()
const authStore = useAuthStore()

/* ── Helpers utilisateur ─────────────────────────────────────────── */
const userInitial = computed(() => {
  const name = authStore.user?.first_name || authStore.user?.name || 'A'
  return name.charAt(0).toUpperCase()
})

const fullName = computed(() => {
  const { first_name, last_name, name } = authStore.user ?? {}
  if (first_name || last_name) return `${first_name ?? ''} ${last_name ?? ''}`.trim()
  return name ?? 'Administrateur'
})

/* ── Titre de page ───────────────────────────────────────────────── */
const pageTitle = computed(() => {
  const segments = route.path.split('/').filter(Boolean)

  // Gestion spéciale pour les routes Leads
  if (segments.includes('leads')) {
    const lastSegment = segments[segments.length - 1]

    if (lastSegment === 'kanban') {
      return 'Kanban Prospects'
    }
    if (lastSegment && !isNaN(Number(lastSegment))) {
      return 'Détail du Prospect'   // ex: /admin/leads/45
    }
    return 'Gestion des Prospects'   // page principale /admin/leads
  }

  // Pour les autres routes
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

/* ── Actions ─────────────────────────────────────────────────────── */
const handleLogout = () => {
  authStore.logout()
  router.push('/login')
}
</script>

<style scoped>
/* ─── Reset local ────────────────────────────────────────────────── */
*,
*::before,
*::after { box-sizing: border-box; }

/* ─── Layout racine ──────────────────────────────────────────────── */
.admin-layout {
  display: flex;
  min-height: 100vh;
}

/* ─── Sidebar ────────────────────────────────────────────────────── */
.sidebar {
  width: 260px;
  background: linear-gradient(160deg, #877474 0%, #8f8b94 100%);
  color: #fff;
  display: flex;
  flex-direction: column;
  position: fixed;
  inset: 0 auto 0 0;
  height: 100vh;
  overflow-y: auto;
  z-index: 100;
}

/* ─── Logo ───────────────────────────────────────────────────────── */
.logo {
  padding: 24px 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  flex-shrink: 0;
}
.logo h2 {
  font-size: 20px;
  font-weight: 700;
  margin: 0 0 3px;
}
.logo span {
  font-size: 11px;
  opacity: 0.7;
}

/* ─── Navigation ─────────────────────────────────────────────────── */
.nav-menu {
  flex: 1;
  padding: 12px 0;
  overflow-y: auto;
}

.nav-section {
  font-size: 10px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  opacity: 0.5;
  padding: 16px 20px 6px;
  user-select: none;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 20px;
  margin: 2px 8px;
  border-radius: 8px;
  color: rgba(255, 255, 255, 0.9);
  text-decoration: none;
  font-size: 13px;
  transition: background 0.2s;
}
.nav-item:hover { background: rgba(255, 255, 255, 0.12); }
.nav-item.router-link-active {
  background: rgba(255, 255, 255, 0.22);
  font-weight: 600;
}

.icon {
  font-size: 15px;
  width: 20px;
  text-align: center;
  flex-shrink: 0;
}

/* ─── Footer sidebar ─────────────────────────────────────────────── */
.sidebar-footer {
  padding: 16px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  flex-shrink: 0;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px;
  margin-bottom: 12px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 8px;
}

.avatar {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  font-weight: 600;
  flex-shrink: 0;
}

.user-details {
  display: flex;
  flex-direction: column;
  min-width: 0;
}
.name {
  font-size: 13px;
  font-weight: 600;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.role {
  font-size: 11px;
  opacity: 0.7;
}

.logout-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  padding: 9px;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.15);
  border-radius: 8px;
  color: #fff;
  font-size: 13px;
  cursor: pointer;
  transition: background 0.2s;
}
.logout-btn:hover { background: rgba(255, 255, 255, 0.22); }

/* ─── Contenu principal ──────────────────────────────────────────── */
.main-content {
  flex: 1;
  margin-left: 260px;
  min-width: 0;
}

.header {
  position: sticky;
  top: 0;
  z-index: 10;
  background: #fff;
  padding: 16px 28px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #e5e5e0;
}

.header-left h1 {
  margin: 0;
  font-size: 20px;
  font-weight: 500;
  color: #1a1a1a;
}

.header-right {
  display: flex;
  gap: 8px;
}

.icon-btn {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 18px;
  padding: 4px 6px;
  border-radius: 6px;
  transition: background 0.2s;
}
.icon-btn:hover { background: #f0efeb; }

.content {
  padding: 2rem;
  background: #f7f7f5;
  min-height: calc(100vh - 57px);
}

/* ─── Responsive basique ─────────────────────────────────────────── */
@media (max-width: 768px) {
  .sidebar       { transform: translateX(-100%); transition: transform 0.3s; }
  .main-content  { margin-left: 0; }
}
</style>