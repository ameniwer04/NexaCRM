<!-- src/pages/client/Dashboard.vue -->
<template>
  <div class="dashboard">
    <div class="page-header">
      <h1>Tableau de bord Client</h1>
      <p>Bienvenue {{ auth.user?.name || 'Cher Client' }} 👋</p>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">📂</div>
        <div class="stat-info">
          <h3>Mes Projets</h3>
          <p class="stat-number">{{ stats.myProjects }}</p>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div class="stat-info">
          <h3>Tâches en cours</h3>
          <p class="stat-number">{{ stats.pendingTasks }}</p>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon">🎟️</div>
        <div class="stat-info">
          <h3>Mes Tickets</h3>
          <p class="stat-number">{{ stats.myTickets }}</p>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-info">
          <h3>Factures en attente</h3>
          <p class="stat-number">{{ stats.pendingInvoices }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../../stores/authStore'
import axios from 'axios'

const auth = useAuthStore()

const stats = ref({
  myProjects: 0,
  pendingTasks: 0,
  myTickets: 0,
  pendingInvoices: 0
})

onMounted(async () => {
  // Ajout automatique du token
  if (auth.token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${auth.token}`
  }

  try {
    const [projectsRes, tasksRes, ticketsRes, invoicesRes] = await Promise.all([
      axios.get('http://192.168.153.128:8000/api/client/projects'),
      axios.get('http://192.168.153.128:8000/api/client/tasks'),
      axios.get('http://192.168.153.128:8000/api/client/tickets'),
      axios.get('http://192.168.153.128:8000/api/client/invoices')
    ])

    stats.value.myProjects = projectsRes.data.length || projectsRes.data.count || 0
    stats.value.pendingTasks = tasksRes.data.filter?.((t: any) => t.status !== 'completed').length || 0
    stats.value.myTickets = ticketsRes.data.length || 0
    stats.value.pendingInvoices = invoicesRes.data.filter?.((inv: any) => 
      inv.status === 'pending' || inv.status === 'unpaid'
    ).length || 0

    console.log('✅ Données du dashboard client chargées avec succès')
  } catch (error: any) {
    console.error('Erreur lors du chargement du dashboard client:', error.response?.data || error.message)
    
    // Valeurs par défaut en cas d'erreur (pour le développement)
    stats.value.myProjects = 4
    stats.value.pendingTasks = 2
    stats.value.myTickets = 1
    stats.value.pendingInvoices = 3
  }
})
</script>

<style scoped>
/* Même style que le dashboard Staff */
.dashboard { animation: fadeIn 0.5s; }
.page-header { margin-bottom: 30px; }
.page-header h1 { 
  font-size: 28px; 
  font-weight: bold; 
  color: #333; 
}
.page-header p { 
  color: #666; 
  font-size: 18px; 
}

.stats-grid { 
  display: grid; 
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
  gap: 20px; 
}
.stat-card { 
  background: white; 
  padding: 20px; 
  border-radius: 12px; 
  display: flex; 
  align-items: center; 
  gap: 15px; 
  box-shadow: 0 2px 10px rgba(0,0,0,0.05); 
  transition: transform 0.2s ease;
}
.stat-card:hover {
  transform: translateY(-4px);
}
.stat-icon { font-size: 48px; }
.stat-info h3 { 
  font-size: 14px; 
  color: #666; 
  margin-bottom: 5px; 
}
.stat-number { 
  font-size: 28px; 
  font-weight: bold; 
  color: #333; 
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>