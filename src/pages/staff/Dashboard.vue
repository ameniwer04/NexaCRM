<!-- src/pages/staff/Dashboard.vue -->
<template>
  <div class="dashboard">
    <div class="page-header">
      <h1>Tableau de bord Staff</h1>
      <p>Bienvenue {{ auth.user?.name || 'Staff' }}</p>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">📁</div>
        <div class="stat-info">
          <h3>Mes Projets</h3>
          <p class="stat-number">{{ stats.myProjects }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">✅</div>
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
  myTickets: 0
})

onMounted(async () => {
  
  if (auth.token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${auth.token}`
  }

  try {
    const [projectsRes, tasksRes, ticketsRes] = await Promise.all([
      axios.get('http://192.168.180.129:8000/api/staff/projects'),   // أو /api/staff/my-projects
      axios.get('http://192.168.180.129:8000/api/staff/tasks'),
      axios.get('http://192.168.180.129:8000/api/staff/tickets')
    ])

    stats.value.myProjects = projectsRes.data.length || projectsRes.data.count || 0
    stats.value.pendingTasks = tasksRes.data.filter?.((t: any) => t.status !== 'completed').length || 0
    stats.value.myTickets = ticketsRes.data.length || 0

    console.log('✅ Données Staff chargées avec succès')
  } catch (error: any) {
    console.error('Erreur lors du chargement du dashboard staff:', error.response?.data || error.message)
    
   
  }
})
</script>

<style scoped>

.dashboard { animation: fadeIn 0.5s; }
.page-header { margin-bottom: 30px; }
.page-header h1 { font-size: 28px; font-weight: bold; color: #333; }
.page-header p { color: #666; }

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
}
.stat-icon { font-size: 48px; }
.stat-info h3 { font-size: 14px; color: #666; margin-bottom: 5px; }
.stat-number { font-size: 28px; font-weight: bold; color: #333; }
</style>