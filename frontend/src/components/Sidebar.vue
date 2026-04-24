<template>
  <aside class="sidebar" :data-theme="theme">
    <div class="sidebar-brand">
      <div class="logo-icon">N</div>
      <span>NexaCRM</span>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-label">MENU PRINCIPAL</div>
      <ul>
        <template v-if="role === 'staff'">
          <li :class="{ active: isActive('/staff/dashboard') }" @click="go('/staff/dashboard')">
            <span class="icon">📊</span> Tableau de bord
          </li>
          <li :class="{ active: isActive('/staff/projects') }" @click="go('/staff/projects')">
            <span class="icon">📁</span> Projets
          </li>
          <li :class="{ active: isActive('/staff/tasks') }" @click="go('/staff/tasks')">
            <span class="icon">✅</span> Tâches
          </li>
          <li :class="{ active: isActive('/staff/tickets') }" @click="go('/staff/tickets')">
            <span class="icon">🎟️</span> Tickets
          </li>
        </template>

        <template v-else-if="role === 'admin'">
          <li :class="{ active: isActive('/admin/dashboard') }" @click="go('/admin/dashboard')">
            <span class="icon">📊</span> Tableau de bord
          </li>
          <li :class="{ active: isActive('/admin/clients') }" @click="go('/admin/clients')">
            <span class="icon">👥</span> Clients
          </li>
          <li :class="{ active: isActive('/admin/projects') }" @click="go('/admin/projects')">
            <span class="icon">📁</span> Projets
          </li>
          <li :class="{ active: isActive('/admin/tasks') }" @click="go('/admin/tasks')">
            <span class="icon">✅</span> Tâches
          </li>
          <li :class="{ active: isActive('/admin/tickets') }" @click="go('/admin/tickets')">
            <span class="icon">🎟️</span> Tickets
          </li>
        </template>
      </ul>
    </nav>

    <div class="sidebar-footer">
      <div class="user-info">
        <div class="avatar">{{ initials }}</div>
        <div class="user-details">
          <span class="user-email">{{ auth.user?.email }}</span>
          <span class="user-role">{{ roleLabel }}</span>
        </div>
      </div>
      <div class="logout-btn" @click="handleLogout">
        🚪 Déconnexion
      </div>
    </div>
  </aside>
</template>

<script setup>
import { computed, inject } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '../stores/authStore'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

// ✅ Inject theme من App.vue
const theme = inject('theme')

const role = computed(() => auth.user?.type || 'staff')
const initials = computed(() => (auth.user?.email || 'S')[0].toUpperCase())
const roleLabel = computed(() => {
  if (role.value === 'admin') return 'Administrateur'
  if (role.value === 'staff') return 'Membre du Staff'
  if (role.value === 'client') return 'Client'
  return 'Utilisateur'
})

function go(path) { router.push(path) }
function isActive(path) { return route.path === path }

async function handleLogout() {
  if (!confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) return
  try { await auth.logout() } catch (e) { console.error(e) }
  router.push('/')
}
</script>

<style>
/* ===== LIGHT ===== */
.sidebar {
  --sb-bg: #0f172a;
  --sb-text: #94a3b8;
  --sb-text-active: #ffffff;
  --sb-hover: #1e293b;
  --sb-active: #10b981;
  --sb-user-bg: #1e293b;
  --sb-logout-bg: #1e293b;
  --sb-logout-color: #f87171;
  --sb-logout-hover: #ef4444;
  --sb-label: #64748b;
}

/* ===== DARK ===== */
.sidebar[data-theme='dark'] {
  --sb-bg: #0a0a1a;
  --sb-text: #8899bb;
  --sb-text-active: #ffffff;
  --sb-hover: #111827;
  --sb-active: #7c3aed;
  --sb-user-bg: #111827;
  --sb-logout-bg: #111827;
  --sb-logout-color: #f87171;
  --sb-logout-hover: #dc2626;
  --sb-label: #4b5563;
}

.sidebar {
  width: 250px;
  background: var(--sb-bg);
  color: var(--sb-text);
  display: flex;
  flex-direction: column;
  padding: 24px 16px;
  flex-shrink: 0;
  height: 100vh;
  transition: background 0.3s, color 0.3s;
}

.sidebar-brand {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 0 8px;
  margin-bottom: 36px;
}
.logo-icon {
  width: 36px; height: 36px;
  background: var(--sb-active);
  color: white;
  font-size: 18px; font-weight: 900;
  border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  transition: background 0.3s;
}
.sidebar-brand span { font-size: 18px; font-weight: 700; color: var(--sb-text-active); }

.nav-label {
  font-size: 10px;
  color: var(--sb-label);
  font-weight: 700;
  letter-spacing: 1px;
  padding: 0 8px;
  margin-bottom: 8px;
}

.sidebar-nav ul {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 4px;
  padding: 0; margin: 0;
}
.sidebar-nav li {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 14px;
  color: var(--sb-text);
  transition: all 0.2s;
}
.sidebar-nav li:hover { background: var(--sb-hover); color: var(--sb-text-active); }
.sidebar-nav li.active { background: var(--sb-active); color: var(--sb-text-active); }
.icon { font-size: 16px; }

.sidebar-footer {
  margin-top: auto;
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.user-info {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px;
  background: var(--sb-user-bg);
  border-radius: 10px;
  transition: background 0.3s;
}
.avatar {
  width: 34px; height: 34px;
  background: var(--sb-active);
  border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: 14px;
  color: white;
  transition: background 0.3s;
}
.user-details { display: flex; flex-direction: column; }
.user-email {
  font-size: 12px;
  color: #e2e8f0;
  max-width: 140px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.user-role { font-size: 11px; color: var(--sb-label); }

.logout-btn {
  padding: 12px;
  text-align: center;
  background: var(--sb-logout-bg);
  color: var(--sb-logout-color);
  border-radius: 8px;
  cursor: pointer;
  font-size: 14px; font-weight: 500;
  transition: all 0.2s;
}
.logout-btn:hover {
  background: var(--sb-logout-hover);
  color: white;
}
</style>