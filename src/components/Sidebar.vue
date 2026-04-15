<!-- src/components/Sidebar.vue -->
<template>
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="logo-icon">N</div>
      <span>NexaCRM</span>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-label">MENU PRINCIPAL</div>
      <ul>
        <!-- Staff Menu -->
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

        <!-- Admin Menu (إذا كان عندك) -->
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
      
      <!-- زر Déconnexion جديد وجميل -->
      <div class="logout-btn" @click="handleLogout">
        🚪 Déconnexion
      </div>
    </div>
  </aside>
</template>

<script setup>
import { computed } from "vue"
import { useRouter, useRoute } from "vue-router"
import { useAuthStore } from "../stores/authStore"

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

const role = computed(() => auth.user?.type || "staff")

const initials = computed(() => (auth.user?.email || "S")[0].toUpperCase())

const roleLabel = computed(() => {
  if (role.value === "admin") return "Administrateur"
  if (role.value === "staff") return "Membre du Staff"
  if (role.value === "client") return "Client"
  return "Utilisateur"
})

function go(path) {
  router.push(path)
}

function isActive(path) {
  return route.path === path
}

async function handleLogout() {
  if (!confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) return
  
  try {
    await auth.logout()
  } catch (error) {
    console.error('Erreur lors de la déconnexion:', error)
  }
  
  router.push("/")
}
</script>

<style>
.sidebar {
  width: 250px;
  background: #0f172a;
  color: white;
  display: flex;
  flex-direction: column;
  padding: 24px 16px;
  flex-shrink: 0;
  height: 100vh;
}

.sidebar-brand { 
  display: flex; 
  align-items: center; 
  gap: 12px; 
  padding: 0 8px; 
  margin-bottom: 36px; 
}
.logo-icon { 
  width: 36px; 
  height: 36px; 
  background: #10b981; 
  color: white; 
  font-size: 18px; 
  font-weight: 900; 
  border-radius: 8px; 
  display: flex; 
  align-items: center; 
  justify-content: center; 
}
.sidebar-brand span { font-size: 18px; font-weight: 700; }

.nav-label { 
  font-size: 10px; 
  color: #64748b; 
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
}
.sidebar-nav li { 
  display: flex; 
  align-items: center; 
  gap: 10px; 
  padding: 10px 12px; 
  border-radius: 8px; 
  cursor: pointer; 
  font-size: 14px; 
  color: #94a3b8; 
  transition: all 0.2s; 
}
.sidebar-nav li:hover { 
  background: #1e293b; 
  color: white; 
}
.sidebar-nav li.active { 
  background: #10b981; 
  color: white; 
}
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
  background: #1e293b; 
  border-radius: 10px; 
}
.avatar { 
  width: 34px; 
  height: 34px; 
  background: #10b981; 
  border-radius: 8px; 
  display: flex; 
  align-items: center; 
  justify-content: center; 
  font-weight: 700; 
  font-size: 14px; 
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
.user-role { 
  font-size: 11px; 
  color: #64748b; 
}

.logout-btn { 
  padding: 12px; 
  text-align: center; 
  background: #1e293b; 
  color: #f87171; 
  border-radius: 8px; 
  cursor: pointer; 
  font-size: 14px; 
  font-weight: 500; 
  transition: all 0.2s; 
}
.logout-btn:hover { 
  background: #ef4444; 
  color: white; 
}
</style>