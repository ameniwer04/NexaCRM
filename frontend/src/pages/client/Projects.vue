<!-- src/pages/client/Projects.vue -->
<template>
  <div class="projects-page">

    <!-- Header -->
    <div class="page-header">
      <div>
        <h1>Mes Projets</h1>
        <p>Suivez l'avancement de vos projets</p>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">{{ projects.length }}</div>
        <div class="stat-label">Total</div>
      </div>
      <div class="stat-card stat-card--green">
        <div class="stat-number">{{ projects.filter(p => p.project_status === 'in_progress').length }}</div>
        <div class="stat-label">En cours</div>
      </div>
      <div class="stat-card stat-card--yellow">
        <div class="stat-number">{{ projects.filter(p => p.project_status === 'on_hold').length }}</div>
        <div class="stat-label">En attente</div>
      </div>
      <div class="stat-card stat-card--blue">
        <div class="stat-number">{{ projects.filter(p => p.project_status === 'finished').length }}</div>
        <div class="stat-label">Terminés</div>
      </div>
    </div>

    <!-- Filtres -->
    <div class="filters-bar">
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input v-model="searchQuery" type="text" placeholder="Rechercher un projet..." />
      </div>
      <select v-model="statusFilter">
        <option value="">Tous les statuts</option>
        <option value="in_progress">En cours</option>
        <option value="on_hold">En attente</option>
        <option value="finished">Terminé</option>
        <option value="cancelled">Annulé</option>
      </select>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="state-msg">
      <span class="spinner"></span> Chargement...
    </div>

    <!-- Projects Grid -->
    <div v-else class="projects-grid">
      <div
        v-for="project in filteredProjects"
        :key="project.project_id"
        class="project-card"
      >
        <!-- Card Header -->
        <div class="card-header">
          <div class="project-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="3" width="20" height="14" rx="2"/>
              <line x1="8" y1="21" x2="16" y2="21"/>
              <line x1="12" y1="17" x2="12" y2="21"/>
            </svg>
          </div>
          <span :class="['status-badge', project.project_status]">
            {{ getStatusLabel(project.project_status) }}
          </span>
        </div>

        <!-- Card Body -->
        <div class="card-body">
          <h3>{{ project.project_title }}</h3>
          <p class="description">{{ project.project_description || 'Aucune description' }}</p>
        </div>

        <!-- Progress Bar -->
        <div class="progress-section">
          <div class="progress-header">
            <span class="progress-label">Avancement</span>
            <span class="progress-pct">{{ project.project_progress ?? 0 }}%</span>
          </div>
          <div class="progress-track">
            <div
              class="progress-fill"
              :style="{ width: (project.project_progress ?? 0) + '%' }"
              :class="{ 'fill-done': project.project_progress >= 100 }"
            ></div>
          </div>
        </div>

        <!-- Card Footer -->
        <div class="card-footer">
          <div class="date-info">
            <span v-if="project.project_date_start">
              📅 {{ project.project_date_start.substring(0, 10) }}
            </span>
            <span v-if="project.project_date_due" class="due-date">
              ⏳ {{ project.project_date_due.substring(0, 10) }}
            </span>
          </div>
          <span :class="['active-badge', project.project_active_state]">
            {{ project.project_active_state === 'active' ? 'Actif' : 'Inactif' }}
          </span>
        </div>
      </div>

      <div v-if="filteredProjects.length === 0" class="no-projects">
        Aucun projet trouvé
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '../../stores/authStore'
import axios from 'axios'

const auth = useAuthStore()

const projects     = ref<any[]>([])
const searchQuery  = ref('')
const statusFilter = ref('')
const loading      = ref(false)

const getStatusLabel = (status: string) => {
  const labels: any = {
    in_progress: 'En cours',
    on_hold:     'En attente',
    finished:    'Terminé',
    cancelled:   'Annulé',
    not_started: 'Non démarré',
  }
  return labels[status] ?? status
}

const filteredProjects = computed(() => {
  return projects.value.filter(p => {
    const matchesSearch =
      p.project_title?.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      p.project_description?.toLowerCase().includes(searchQuery.value.toLowerCase())
    const matchesStatus = !statusFilter.value || p.project_status === statusFilter.value
    return matchesSearch && matchesStatus
  })
})

onMounted(async () => {
  if (auth.token) axios.defaults.headers.common['Authorization'] = `Bearer ${auth.token}`
  loading.value = true
  try {
    const res = await axios.get('http://192.168.153.128:8000/api/client/projects')
    projects.value = res.data
  } catch (e) {
    console.error('Erreur chargement des projets:', e)
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
* { box-sizing: border-box; }

.projects-page {
  padding: 1.75rem 2rem;
  font-family: 'Segoe UI', system-ui, sans-serif;
  background: #f7f7f5;
  min-height: 100vh;
}

/* ─── Header ─────────────────────────────── */
.page-header { margin-bottom: 1.5rem; }
.page-header h1 { font-size: 22px; font-weight: 500; color: #1a1a1a; margin: 0 0 2px; }
.page-header p  { font-size: 13px; color: #999; margin: 0; }

/* ─── Stats ──────────────────────────────── */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 12px; margin-bottom: 1.5rem;
}
.stat-card {
  background: #f1efe8; border-radius: 10px;
  padding: 14px 16px; text-align: center;
  border: 0.5px solid #e5e3db;
}
.stat-card--green  { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--yellow { background: #FAEEDA; border-color: #FAC775; }
.stat-card--blue   { background: #E6F1FB; border-color: #B5D4F4; }
.stat-number { font-size: 22px; font-weight: 500; color: #1a1a1a; }
.stat-label  { font-size: 12px; color: #888; margin-top: 2px; }

/* ─── Filters ────────────────────────────── */
.filters-bar { display: flex; gap: 10px; margin-bottom: 1.25rem; flex-wrap: wrap; }

.search-box { position: relative; flex: 1; min-width: 200px; }
.search-icon {
  position: absolute; left: 12px; top: 50%;
  transform: translateY(-50%); color: #999; pointer-events: none;
}
.search-box input {
  width: 100%; padding: 9px 14px 9px 36px;
  border: 0.5px solid #ddddd8; border-radius: 8px;
  font-size: 13px; background: #fff; color: #1a1a1a;
  transition: border-color 0.2s;
}
.search-box input:focus { outline: none; border-color: #7F77DD; }

.filters-bar select {
  padding: 9px 12px;
  border: 0.5px solid #ddddd8; border-radius: 8px;
  font-size: 13px; background: #fff; color: #1a1a1a; cursor: pointer;
}

/* ─── State ──────────────────────────────── */
.state-msg { display: flex; align-items: center; gap: 8px; color: #888; font-size: 14px; padding: 2rem 0; }
.spinner {
  width: 16px; height: 16px;
  border: 2px solid #ddd; border-top-color: #534AB7;
  border-radius: 50%; animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ─── Projects Grid ──────────────────────── */
.projects-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 16px;
}

.project-card {
  background: #fff;
  border-radius: 12px;
  border: 0.5px solid #e5e5e0;
  padding: 1.25rem;
  display: flex;
  flex-direction: column;
  gap: 14px;
  transition: transform 0.15s, box-shadow 0.15s;
}
.project-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.07); }

/* Card Header */
.card-header {
  display: flex; justify-content: space-between; align-items: center;
}
.project-icon {
  width: 36px; height: 36px; border-radius: 8px;
  background: #EEEDFE; color: #534AB7;
  display: flex; align-items: center; justify-content: center;
}

/* Status Badge */
.status-badge {
  padding: 3px 10px; border-radius: 20px;
  font-size: 11px; font-weight: 500;
}
.status-badge.in_progress  { background: #E6F1FB; color: #0C447C; }
.status-badge.on_hold      { background: #FAEEDA; color: #633806; }
.status-badge.finished     { background: #E1F5EE; color: #085041; }
.status-badge.cancelled    { background: #FCEBEB; color: #A32D2D; }
.status-badge.not_started  { background: #F1EFE8; color: #444441; }

/* Card Body */
.card-body h3 {
  font-size: 15px; font-weight: 500; color: #1a1a1a;
  margin: 0 0 6px;
}
.description {
  font-size: 13px; color: #888; line-height: 1.5;
  display: -webkit-box; -webkit-line-clamp: 2;
  -webkit-box-orient: vertical; overflow: hidden;
}

/* Progress */
.progress-section { display: flex; flex-direction: column; gap: 6px; }
.progress-header { display: flex; justify-content: space-between; }
.progress-label { font-size: 12px; color: #999; }
.progress-pct   { font-size: 12px; font-weight: 500; color: #534AB7; }
.progress-track {
  height: 6px; background: #f1efe8; border-radius: 3px; overflow: hidden;
}
.progress-fill {
  height: 100%; border-radius: 3px;
  background: #7F77DD;
  transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
.progress-fill.fill-done { background: #1D9E75; }

/* Card Footer */
.card-footer {
  display: flex; justify-content: space-between; align-items: center;
  padding-top: 10px; border-top: 0.5px solid #f1f1ee;
}
.date-info { display: flex; flex-direction: column; gap: 2px; font-size: 12px; color: #999; }
.due-date { color: #D85A30; }

.active-badge {
  font-size: 11px; padding: 3px 8px; border-radius: 20px; font-weight: 500;
}
.active-badge.active   { background: #E1F5EE; color: #085041; }
.active-badge.inactive { background: #F1EFE8; color: #444441; }

.no-projects { text-align: center; padding: 3rem; color: #bbb; font-size: 15px; grid-column: 1/-1; }

/* ─── Responsive ─────────────────────────── */
@media (max-width: 600px) {
  .projects-page { padding: 1rem; }
  .projects-grid { grid-template-columns: 1fr; }
}
</style>