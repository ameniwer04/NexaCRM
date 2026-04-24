<template>
  <div class="dashboard" :data-theme="theme">
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
          <h3>Total Clients</h3>
          <p class="stat-number">{{ stats.totalClients }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📁</div>
        <div class="stat-info">
          <h3>Projets Actifs</h3>
          <p class="stat-number">{{ stats.activeProjects }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-info">
          <h3>Tâches Complétées</h3>
          <p class="stat-number">{{ stats.completedTasks }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">🎯</div>
        <div class="stat-info">
          <h3>Total Prospects</h3>
          <p class="stat-number">{{ stats.totalLeads }}</p>
        </div>
      </div>
    </div>

    <div class="charts-row">
      <div class="chart-card">
        <h3>Projets par Statut</h3>
        <div class="status-list">
          <div v-for="status in projectStatus" :key="status.name" class="status-item">
            <div class="status-header">
              <span>{{ status.name }}</span>
              <span>{{ status.count }}</span>
            </div>
            <div class="progress-bar">
              <div class="progress-fill" :style="{ width: status.percentage + '%', background: status.color }"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="chart-card">
        <h3>Dernières Tâches</h3>
        <div class="activity-list">
          <div v-for="task in recentTasks" :key="task.task_id" class="activity-item">
            <div class="activity-icon">✅</div>
            <div class="activity-details">
              <p class="activity-text">{{ task.task_title }}</p>
              <span class="activity-time">{{ task.task_status == 3 ? 'Terminé' : task.task_status == 2 ? 'En cours' : 'En attente' }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="recent-table">
      <h3>Derniers Clients</h3>
      <table class="data-table">
        <thead>
          <tr><th>Entreprise</th><th>Email</th><th>Téléphone</th><th>Statut</th></tr>
        </thead>
        <tbody>
          <tr v-for="client in recentClients" :key="client.client_id">
            <td>{{ client.client_company_name }}</td>
            <td>{{ client.client_import_email || "-" }}</td>
            <td>{{ client.client_phone }}</td>
            <td>
              <span :class="'status-badge ' + client.client_status">
                {{ client.client_status === 'active' ? 'Actif' : 'Inactif' }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
      <AIAssistant />
      <AIAlerts />
      <LeadScoring />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, inject, type Ref } from 'vue'
import axios from 'axios'
import AIAlerts from '@/components/admin/AIAlerts.vue'
import LeadScoring from '@/components/admin/LeadScoring.vue'
import AIAssistant from '@/components/admin/AIAssistant.vue'


// ✅ Dark mode من App.vue
const theme = inject<Ref<'light' | 'dark'>>('theme')

const stats = ref({ totalClients: 0, activeProjects: 0, completedTasks: 0, totalLeads: 0 })
const projectStatus = ref([])
const recentClients = ref([])
const recentTasks = ref([])

onMounted(async () => {
  try {
    const [clientsRes, projectsRes, tasksRes, leadsRes] = await Promise.all([
      axios.get('/clients'),
      axios.get('/projects'),
      axios.get('/tasks'),
      axios.get('/leads')
    ])

    const clients = clientsRes.data
    const projects = projectsRes.data
    const tasks = tasksRes.data
    const leads = leadsRes.data

    stats.value.totalClients = clients.length
    stats.value.activeProjects = projects.filter((p: any) => p.project_status === 'active').length
    stats.value.completedTasks = tasks.filter((t: any) => t.task_status === 3).length
    stats.value.totalLeads = leads.length

    const total = projects.length || 1
    const active = projects.filter((p: any) => p.project_status === 'active').length
    const completed = projects.filter((p: any) => p.project_status === 'completed').length
    const onHold = projects.filter((p: any) => p.project_status === 'on_hold').length

    projectStatus.value = [
      { name: 'En cours', count: active, percentage: Math.round(active / total * 100), color: '#3498db' },
      { name: 'Terminé', count: completed, percentage: Math.round(completed / total * 100), color: '#2ecc71' },
      { name: 'En attente', count: onHold, percentage: Math.round(onHold / total * 100), color: '#f39c12' },
    ]

    recentClients.value = clients.slice(0, 5)
    recentTasks.value = tasks.slice(0, 5)
  } catch (e) {
    console.error('Dashboard error:', e)
  }
})
</script>

<style scoped>
/* ========== LIGHT (default) ========== */
.dashboard {
  --card-bg: #ffffff;
  --card-shadow: rgba(0,0,0,0.05);
  --text-primary: #333333;
  --text-secondary: #666666;
  --text-muted: #999999;
  --border-color: #e0e0e0;
  --table-header-bg: #f8f9fa;
  --table-header-text: #666666;
  --hover-bg: #f8f9fa;
  --progress-track: #e0e0e0;
}

/* ========== DARK ========== */
.dashboard[data-theme='dark'] {
  --card-bg: #16213e;
  --card-shadow: rgba(0,0,0,0.3);
  --text-primary: #f0f0f0;
  --text-secondary: #aaaaaa;
  --text-muted: #6b7280;
  --border-color: #2e2e4e;
  --table-header-bg: #0f0f2a;
  --table-header-text: #9ca3af;
  --hover-bg: #1e2a45;
  --progress-track: #2e2e4e;
}

/* ========== Base ========== */
.dashboard {
  animation: fadeIn 0.5s;
  transition: background 0.3s, color 0.3s;
}

/* ========== Stats Grid ========== */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.stat-card {
  background: var(--card-bg);
  padding: 20px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  gap: 15px;
  box-shadow: 0 2px 10px var(--card-shadow);
  transition: transform 0.3s, background 0.3s, box-shadow 0.3s;
}
.stat-card:hover { transform: translateY(-5px); }

.stat-icon { font-size: 48px; }

.stat-info h3 {
  font-size: 14px;
  color: var(--text-secondary);
  margin-bottom: 5px;
  transition: color 0.3s;
}

.stat-number {
  font-size: 28px;
  font-weight: bold;
  color: var(--text-primary);
  transition: color 0.3s;
}

/* ========== Charts Row ========== */
.charts-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.chart-card,
.recent-table {
  background: var(--card-bg);
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 10px var(--card-shadow);
  transition: background 0.3s, box-shadow 0.3s;
}

.chart-card h3,
.recent-table h3 {
  margin-bottom: 20px;
  color: var(--text-primary);
  transition: color 0.3s;
}

/* ========== Progress Bars ========== */
.status-list { display: flex; flex-direction: column; gap: 15px; }

.status-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 5px;
  font-size: 14px;
  color: var(--text-secondary);
  transition: color 0.3s;
}

.progress-bar {
  height: 8px;
  background: var(--progress-track);
  border-radius: 4px;
  overflow: hidden;
  transition: background 0.3s;
}

.progress-fill {
  height: 100%;
  border-radius: 4px;
  transition: width 0.3s;
}

/* ========== Activity List ========== */
.activity-list { display: flex; flex-direction: column; gap: 15px; }

.activity-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px;
  border-radius: 8px;
  transition: background 0.2s;
}
.activity-item:hover { background: var(--hover-bg); }

.activity-icon { font-size: 24px; }

.activity-text {
  color: var(--text-primary);
  margin-bottom: 4px;
  transition: color 0.3s;
}

.activity-time {
  font-size: 12px;
  color: var(--text-muted);
  transition: color 0.3s;
}

/* ========== Table ========== */
.data-table { width: 100%; border-collapse: collapse; }

.data-table th,
.data-table td {
  padding: 12px;
  text-align: left;
  border-bottom: 1px solid var(--border-color);
  color: var(--text-primary);
  transition: border-color 0.3s, color 0.3s;
}

.data-table th {
  background: var(--table-header-bg);
  font-weight: 600;
  color: var(--table-header-text);
  transition: background 0.3s, color 0.3s;
}

.data-table tr:hover td { background: var(--hover-bg); }

/* ========== Badges ========== */
.status-badge {
  padding: 4px 12px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: 600;
}

.status-badge.active { background: #d4edda; color: #155724; }
.status-badge.inactive { background: #f8d7da; color: #721c24; }

/* dark mode badges */
.dashboard[data-theme='dark'] .status-badge.active  { background: #14532d; color: #86efac; }
.dashboard[data-theme='dark'] .status-badge.inactive { background: #450a0a; color: #fca5a5; }

/* ========== Animation ========== */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}
</style>