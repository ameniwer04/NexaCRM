<!-- src/pages/staff/Tasks.vue -->
<template>
  <div class="dashboard">
    <div class="page-header">
      <h1>Mes Tâches</h1>
      <p>Suivi et gestion de vos tâches quotidiennes</p>
    </div>

    <!-- Stats Tâches -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div class="stat-info">
          <h3>Total Tâches</h3>
          <p class="stat-number">{{ totalTasks }}</p>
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
          <h3>Terminées</h3>
          <p class="stat-number">{{ completed }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">⏰</div>
        <div class="stat-info">
          <h3>En retard</h3>
          <p class="stat-number">{{ overdue }}</p>
        </div>
      </div>
    </div>

    <!-- Liste des Tâches -->
    <div class="table-card">
      <div class="table-header">
        <h3>Liste de mes tâches</h3>
      </div>
      <table class="data-table">
        <thead>
          <tr>
            <th>Tâche</th>
            <th>Projet</th>
            <th>Date limite</th>
            <th>Priorité</th>
            <th>Statut</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="task in tasks" :key="task.id">
            <td>{{ task.title }}</td>
            <td>{{ task.project }}</td>
            <td>{{ task.dueDate }}</td>
            <td>
              <span :class="'priority-badge ' + task.priority">
                {{ getPriorityLabel(task.priority) }}
              </span>
            </td>
            <td>
              <span :class="'status-badge ' + task.status">
                {{ getStatusLabel(task.status) }}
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

const totalTasks = ref(14)
const inProgress = ref(6)
const completed = ref(7)
const overdue = ref(1)

const tasks = ref([
  {
    id: 1,
    title: "Finaliser le design du dashboard client",
    project: "Refonte Site TechVision",
    dueDate: "12/04/2026",
    priority: "high",
    status: "in_progress"
  },
  {
    id: 2,
    title: "Rédiger le rapport hebdomadaire",
    project: "Suivi interne",
    dueDate: "11/04/2026",
    priority: "medium",
    status: "in_progress"
  },
  {
    id: 3,
    title: "Mettre à jour la documentation API",
    project: "Application Mobile",
    dueDate: "15/04/2026",
    priority: "high",
    status: "in_progress"
  },
  {
    id: 4,
    title: "Tester les nouvelles fonctionnalités",
    project: "Système de Gestion Stock",
    dueDate: "08/04/2026",
    priority: "low",
    status: "completed"
  },
  {
    id: 5,
    title: "Répondre aux feedbacks des clients",
    project: "MediCare Plus",
    dueDate: "10/04/2026",
    priority: "medium",
    status: "in_progress"
  }
])

const getStatusLabel = (status: string) => {
  if (status === 'in_progress') return 'En cours'
  if (status === 'completed') return 'Terminé'
  if (status === 'pending') return 'En attente'
  return status
}

const getPriorityLabel = (priority: string) => {
  if (priority === 'high') return 'Haute'
  if (priority === 'medium') return 'Moyenne'
  if (priority === 'low') return 'Basse'
  return priority
}

onMounted(() => {
  console.log('✅ Page Staff Tâches chargée avec succès')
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

.priority-badge { 
  padding: 5px 12px; 
  border-radius: 9999px; 
  font-size: 13px; 
  font-weight: 500; 
}
.priority-badge.high { background: #fee2e2; color: #ef4444; }
.priority-badge.medium { background: #fef3c7; color: #d97706; }
.priority-badge.low { background: #ecfdf5; color: #10b981; }

.status-badge { 
  padding: 6px 14px; 
  border-radius: 9999px; 
  font-size: 13px; 
  font-weight: 500; 
}
.status-badge.in_progress { background: #dbeafe; color: #1e40af; }
.status-badge.completed { background: #d1fae5; color: #065f46; }
.status-badge.pending { background: #f3e8ff; color: #6b21a8; }

@keyframes fadeIn { 
  from { opacity: 0; transform: translateY(10px); } 
  to { opacity: 1; transform: translateY(0); } 
}
</style>