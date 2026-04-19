<template>
  <div class="client-layout">
    <aside class="sidebar">
      <div class="logo">
        <h2>NEXACRM</h2>
        <span>Client Portal</span>
      </div>

      <nav class="nav-menu">
        <router-link to="/client/dashboard" class="nav-item">
          <span class="icon">📊</span><span>Tableau de bord</span>
        </router-link>
        <router-link to="/client/projects" class="nav-item">
          <span class="icon">📁</span><span>Mes Projets</span>
        </router-link>
        <router-link to="/client/commandes" class="nav-item">
          <span class="icon">🛒</span><span>Mes Commandes</span>
        </router-link>
        <router-link to="/client/contracts" class="nav-item">
          <span class="icon">📄</span><span>Mes Contrats</span>
        </router-link>
        <router-link to="/client/invoices" class="nav-item">
          <span class="icon">💰</span><span>Mes Factures</span>
        </router-link>
        <router-link to="/client/estimates" class="nav-item">
          <span class="icon">📋</span><span>Devis</span>
        </router-link>
        <router-link to="/client/files" class="nav-item">
          <span class="icon">📂</span><span>Mes Fichiers</span>
        </router-link>
        <router-link to="/client/payments" class="nav-item">
          <span class="icon">💳</span><span>Paiements</span>
        </router-link>
        <router-link to="/client/subscriptions" class="nav-item">
          <span class="icon">📦</span><span>Abonnements</span>
        </router-link>
        <router-link to="/client/proposals" class="nav-item">
          <span class="icon">📝</span><span>Propositions</span>
        </router-link>
        <router-link to="/client/tickets" class="nav-item">
          <span class="icon">🎫</span><span>Mes Tickets</span>
        </router-link>
        <router-link to="/client/newticket" class="nav-item">
          <span class="icon">➕</span><span>Nouveau Ticket</span>
        </router-link>
        <router-link to="/client/knowledgebase" class="nav-item">
          <span class="icon">📚</span><span>Base de connaissances</span>
        </router-link>
        <router-link to="/client/profile" class="nav-item">
          <span class="icon">👤</span><span>Mon Profil</span>
        </router-link>
      </nav>

      <div class="sidebar-footer">
        <div class="user-info">
          <div class="avatar">{{ userInitial }}</div>
          <div class="user-details">
            <span class="name">{{ displayName }}</span>
            <span class="role">Client</span>
          </div>
        </div>
        <button @click="handleLogout" class="logout-btn">
          <span class="icon">🚪</span><span>Déconnexion</span>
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

const route     = useRoute()
const router    = useRouter()
const authStore = useAuthStore()

/* ── Helpers utilisateur ─────────────────────────────────────────── */
const userInitial = computed(() => {
  const name =
    authStore.user?.name ||
    authStore.user?.first_name ||
    'C'
  return name.charAt(0).toUpperCase()
})

const displayName = computed(() => {
  const { name, first_name, last_name } = authStore.user ?? {}
  if (name) return name
  if (first_name || last_name) return `${first_name ?? ''} ${last_name ?? ''}`.trim()
  return 'Client'
})

/* ── Titre de page ───────────────────────────────────────────────── */
const PAGE_TITLES: Record<string, string> = {
  dashboard:     'Tableau de bord',
  projects:      'Mes Projets',
  commandes:     'Mes Commandes',
  contracts:     'Mes Contrats',
  invoices:      'Mes Factures',
  estimates:     'Devis',
  files:         'Mes Fichiers',
  payments:      'Paiements',
  subscriptions: 'Abonnements',
  proposals:     'Propositions',
  tickets:       'Mes Tickets',
  newticket:     'Nouveau Ticket',
  knowledgebase: 'Base de connaissances',
  profile:       'Mon Profil',
}

const pageTitle = computed(() => {
  const segment = route.path.split('/').pop() ?? 'dashboard'
  return PAGE_TITLES[segment] ?? 'Client Portal'
})

/* ── Actions ─────────────────────────────────────────────────────── */
const handleLogout = () => {
  if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
    authStore.logout()
    router.push('/login')
  }
}
</script>

<style scoped>
/* ─── Reset local ────────────────────────────────────────────────── */
*,
*::before,
*::after { box-sizing: border-box; }

/* ─── Layout racine ──────────────────────────────────────────────── */
.client-layout {
  display: flex;
  min-height: 100vh;
}

/* ─── Sidebar ────────────────────────────────────────────────────── */
.sidebar {
  width: 280px;
  background: linear-gradient(160deg, #7d0d0d 0%, #873a3a 100%);
  color: #fff;
  display: flex;
  flex-direction: column;
  position: fixed;
  inset: 0 auto 0 0;
  height: 100vh;
  overflow-y: auto;
  z-index: 100;
  box-shadow: 4px 0 15px rgba(0, 0, 0, 0.15);
}

/* ─── Logo ───────────────────────────────────────────────────────── */
.logo {
  padding: 28px 24px 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.12);
  flex-shrink: 0;
}
.logo h2 {
  font-size: 24px;
  font-weight: 700;
  margin: 0 0 4px;
}
.logo span {
  font-size: 12px;
  opacity: 0.8;
}

/* ─── Navigation ─────────────────────────────────────────────────── */
.nav-menu {
  flex: 1;
  padding: 16px 0;
  overflow-y: auto;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 11px 20px;
  margin: 2px 10px;
  border-radius: 10px;
  color: rgba(255, 255, 255, 0.9);
  text-decoration: none;
  font-size: 14px;
  transition: background 0.2s, transform 0.2s;
}
.nav-item:hover {
  background: rgba(255, 255, 255, 0.12);
  transform: translateX(4px);
}
.nav-item.router-link-active {
  background: rgba(200, 20, 20, 0.6);
  font-weight: 600;
}

.icon {
  font-size: 16px;
  width: 22px;
  text-align: center;
  flex-shrink: 0;
}

/* ─── Footer sidebar ─────────────────────────────────────────────── */
.sidebar-footer {
  padding: 16px;
  border-top: 1px solid rgba(255, 255, 255, 0.12);
  flex-shrink: 0;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 11px;
  margin-bottom: 12px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 10px;
}

.avatar {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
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
  padding: 10px;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 10px;
  color: #fff;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  transition: background 0.2s, transform 0.15s;
}
.logout-btn:hover {
  background: #ef4444;
  border-color: #ef4444;
  transform: translateY(-1px);
}

/* ─── Contenu principal ──────────────────────────────────────────── */
.main-content {
  flex: 1;
  margin-left: 280px;
  min-width: 0;
}

.header {
  position: sticky;
  top: 0;
  z-index: 10;
  background: #fff;
  padding: 18px 28px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #e5e5e0;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
}

.header-left h1 {
  margin: 0;
  font-size: 22px;
  font-weight: 500;
  color: #1f2937;
}

.header-right {
  display: flex;
  gap: 8px;
}

.icon-btn {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 20px;
  padding: 4px 6px;
  border-radius: 6px;
  transition: background 0.2s;
}
.icon-btn:hover { background: #f3f4f6; }

.content {
  padding: 28px;
  background: #f7f7f5;
  min-height: calc(100vh - 61px);
}

/* ─── Responsive basique ─────────────────────────────────────────── */
@media (max-width: 768px) {
  .sidebar      { transform: translateX(-100%); transition: transform 0.3s; }
  .main-content { margin-left: 0; }
}
</style>