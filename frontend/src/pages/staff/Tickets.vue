<!-- src/pages/staff/Tickets.vue -->
<template>
  <div class="dashboard">
    <div class="page-header">
      <h1>Mes Tickets</h1>
      <p>Suivi et résolution des tickets clients</p>
    </div>

    <!-- Stats Tickets -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">🎟️</div>
        <div class="stat-info">
          <h3>Total Tickets</h3>
          <p class="stat-number">{{ totalTickets }}</p>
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
          <h3>Résolus</h3>
          <p class="stat-number">{{ resolved }}</p>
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

    <!-- Liste des Tickets -->
    <div class="table-card">
      <div class="table-header">
        <h3>Liste de mes tickets</h3>
      </div>
      <table class="data-table">
        <thead>
          <tr>
            <th>ID Ticket</th>
            <th>Sujet</th>
            <th>Client</th>
            <th>Priorité</th>
            <th>Date de création</th>
            <th>Statut</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="ticket in tickets" :key="ticket.id">
            <td><strong>#{{ ticket.id }}</strong></td>
            <td>{{ ticket.subject }}</td>
            <td>{{ ticket.client }}</td>
            <td>
              <span :class="'priority-badge ' + ticket.priority">
                {{ getPriorityLabel(ticket.priority) }}
              </span>
            </td>
            <td>{{ ticket.createdAt }}</td>
            <td>
              <span :class="'status-badge ' + ticket.status">
                {{ getStatusLabel(ticket.status) }}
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

const totalTickets = ref(11)
const inProgress = ref(4)
const resolved = ref(6)
const overdue = ref(1)

const tickets = ref([
  {
    id: 2458,
    subject: "Problème de connexion à l'application",
    client: "TechVision SARL",
    priority: "high",
    createdAt: "08/04/2026",
    status: "in_progress"
  },
  {
    id: 2457,
    subject: "Demande d'ajout de nouvelle fonctionnalité",
    client: "MediCare Plus",
    priority: "medium",
    createdAt: "07/04/2026",
    status: "in_progress"
  },
  {
    id: 2456,
    subject: "Erreur lors de l'export du rapport",
    client: "Alpha Solutions",
    priority: "high",
    createdAt: "06/04/2026",
    status: "resolved"
  },
  {
    id: 2455,
    subject: "Question sur la facturation",
    client: "Café des Arts",
    priority: "low",
    createdAt: "05/04/2026",
    status: "resolved"
  }
])

const getStatusLabel = (status: string) => {
  if (status === 'in_progress') return 'En cours'
  if (status === 'resolved') return 'Résolu'
  if (status === 'closed') return 'Fermé'
  return status
}

const getPriorityLabel = (priority: string) => {
  if (priority === 'high') return 'Haute'
  if (priority === 'medium') return 'Moyenne'
  if (priority === 'low') return 'Basse'
  return priority
}

onMounted(() => {
  console.log('✅ Page Staff Tickets chargée avec succès')
})
</script>

<style scoped>
/* نفس الستايل متاع باقي الصفحات */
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
.status-badge.resolved { background: #d1fae5; color: #065f46; }
.status-badge.closed { background: #e5e7eb; color: #374151; }

@keyframes fadeIn { 
  from { opacity: 0; transform: translateY(10px); } 
  to { opacity: 1; transform: translateY(0); } 
}
</style>