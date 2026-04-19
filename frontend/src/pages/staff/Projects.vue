<!-- src/pages/staff/Projects.vue -->
<template>
  <div class="dashboard">
    <div class="page-header">
      <h1>Mes Projets</h1>
      <p>Suivi de tous vos projets en cours</p>
    </div>

    <!-- Stats Projets -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">📁</div>
        <div class="stat-info">
          <h3>Total Projets</h3>
          <p class="stat-number">{{ totalProjects }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">🔄</div>
        <div class="stat-info">
          <h3>En cours</h3>
          <p class="stat-number">{{ inProgress }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-info">
          <h3>Terminés</h3>
          <p class="stat-number">{{ completed }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <div class="stat-info">
          <h3>En retard</h3>
          <p class="stat-number">{{ delayed }}</p>
        </div>
      </div>
    </div>

    <!-- Liste des Projets -->
    <div class="table-card">
      <div class="table-header">
        <h3>Liste de mes projets</h3>
      </div>
      <table class="data-table">
        <thead>
          <tr>
            <th>Nom du Projet</th>
            <th>Client</th>
            <th>Date de début</th>
            <th>Date de fin</th>
            <th>Progression</th>
            <th>Statut</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="project in projects" :key="project.id">
            <td>{{ project.name }}</td>
            <td>{{ project.client }}</td>
            <td>{{ project.startDate }}</td>
            <td>{{ project.endDate }}</td>
            <td>
              <div class="progress-container">
                <div class="progress-bar">
                  <div class="progress-fill" :style="{ width: project.progress + '%' }"></div>
                </div>
                <span class="progress-text">{{ project.progress }}%</span>
              </div>
            </td>
            <td>
              <span :class="'status-badge ' + project.status">
                {{ getStatusLabel(project.status) }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'

const totalProjects = ref(8)
const inProgress = ref(5)
const completed = ref(2)
const delayed = ref(1)

const projects = ref([
  {
    id: 1,
    name: "Refonte Site Web - TechVision",
    client: "TechVision SARL",
    startDate: "15/02/2026",
    endDate: "15/04/2026",
    progress: 65,
    status: "in_progress"
  },
  {
    id: 2,
    name: "Application Mobile Médicale",
    client: "MediCare Plus",
    startDate: "01/03/2026",
    endDate: "30/06/2026",
    progress: 30,
    status: "in_progress"
  },
  {
    id: 3,
    name: "Système de Gestion Stock",
    client: "Alpha Solutions",
    startDate: "10/01/2026",
    endDate: "28/02/2026",
    progress: 100,
    status: "completed"
  },
  {
    id: 4,
    name: "Campagne Marketing Digital",
    client: "Café des Arts",
    startDate: "05/03/2026",
    endDate: "20/03/2026",
    progress: 15,
    status: "in_progress"
  }
])

const getStatusLabel = (status: string) => {
  if (status === 'in_progress') return 'En cours'
  if (status === 'completed') return 'Terminé'
  if (status === 'delayed') return 'En retard'
  return status
}

onMounted(() => {
  console.log('✅ Page Staff Projets chargée')
})
</script>

<style scoped>
.dashboard { animation: fadeIn 0.5s; }
.page-header { margin-bottom: 30px; }
.page-header h1 { font-size: 28px; font-weight: bold; color: #333; }
.page-header p { color: #666; margin-top: 5px; }

.stats-grid { 
  display: grid; 
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
  gap: 20px; 
  margin-bottom: 30px; 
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

.table-card {
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.table-header h3 {
  color: #333;
  font-size: 18px;
  margin-bottom: 20px;
}

.data-table { 
  width: 100%; 
  border-collapse: collapse; 
}
.data-table th, .data-table td { 
  padding: 14px 12px; 
  text-align: left; 
  border-bottom: 1px solid #eee; 
}
.data-table th { 
  background: #f8f9fa; 
  font-weight: 600; 
  color: #555; 
}

.progress-container {
  display: flex;
  align-items: center;
  gap: 10px;
  width: 180px;
}
.progress-bar {
  flex: 1;
  height: 8px;
  background: #e5e7eb;
  border-radius: 9999px;
  overflow: hidden;
}
.progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #10b981, #34d399);
  border-radius: 9999px;
}
.progress-text {
  font-size: 13px;
  font-weight: 600;
  color: #10b981;
  min-width: 40px;
}

.status-badge { 
  padding: 6px 14px; 
  border-radius: 9999px; 
  font-size: 13px; 
  font-weight: 500; 
}
.status-badge.in_progress { background: #dbeafe; color: #1e40af; }
.status-badge.completed { background: #d1fae5; color: #065f46; }
.status-badge.delayed { background: #fee2e2; color: #b91c1c; }

@keyframes fadeIn { 
  from { opacity: 0; transform: translateY(10px); } 
  to { opacity: 1; transform: translateY(0); } 
}
</style>
