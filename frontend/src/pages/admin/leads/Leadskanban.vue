<template>
  <div class="kanban-page">

    <!-- Stats -->
    <div class="stats-grid">
      <div v-for="col in kanbanColumns" :key="col.id"
           class="stat-card" :class="getStatClass(col.color)">
        <div class="stat-card__icon" :style="{ background: col.color }">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
          </svg>
        </div>
        <div class="stat-card__body">
          <div class="stat-card__number">{{ col.leads.length }}</div>
          <div class="stat-card__label">{{ col.title }}</div>
        </div>
      </div>
    </div>

    <!-- Header -->
    <div class="page-header">
      <div class="header-left">
        <router-link to="/admin/leads" class="btn-back">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="15 18 9 12 15 6"/>
          </svg>
          Retour Liste
        </router-link>
        <h2 class="page-title">Pipeline Prospects</h2>
      </div>
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input v-model="search" type="text" placeholder="Rechercher un prospect..." />
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="loading-state">
      <div class="spinner"></div>
      <span>Chargement du pipeline...</span>
    </div>

    <!-- Kanban Board -->
    <div v-else class="kanban-board">
      <div v-for="column in kanbanColumns" :key="column.id" class="kanban-column">

        <!-- Column Header -->
        <div class="column-header">
          <div class="column-title-wrap">
            <span class="column-dot" :style="{ background: column.color }"></span>
            <span class="column-title">{{ column.title }}</span>
            <span class="column-count">{{ column.leads.length }}</span>
          </div>
        </div>

        <!-- Draggable Cards -->
        <draggable
          v-model="column.leads"
          group="leads"
          item-key="id"
          class="column-body"
          @change="(evt) => handleMove(evt, column.id)"
          animation="200"
          ghost-class="ghost-card"
        >
          <template #item="{ element }">
            <div class="lead-card" @click="$router.push(`/admin/leads/${element.id}`)">

              <div class="card-header">
                <div class="avatar" :style="{ background: getAvatarColor(element.name) }">
                  {{ getInitials(element.name) }}
                </div>
                <div class="card-info">
                  <div class="card-name">{{ element.name }}</div>
                  <div class="card-company">{{ element.company || '—' }}</div>
                </div>
              </div>

              <div class="card-footer">
                <span class="card-value">{{ formatCurrency(element.value) }}</span>
                <span v-if="element.source" class="card-source">{{ formatSource(element.source) }}</span>
              </div>

            </div>
          </template>
        </draggable>

      </div>
    </div>

    <!-- Toast -->
    <Teleport to="body">
      <div v-if="toast.show" :class="['toast', `toast--${toast.type}`]">
        {{ toast.message }}
      </div>
    </Teleport>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import draggable from 'vuedraggable'
import axios from 'axios'

const api = axios.create({ baseURL: 'http://127.0.0.1:8000/api' })
api.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

const kanbanColumns = ref([])
const allLeads      = ref([])
const statuses      = ref([])
const loading       = ref(true)
const search        = ref('')
const toast         = ref({ show: false, message: '', type: 'success' })

async function fetchData() {
  loading.value = true
  try {
    const [leadsRes, statusesRes] = await Promise.all([
      api.get('/leads'),
      api.get('/leads/statuses')
    ])
    allLeads.value = leadsRes.data
    statuses.value = statusesRes.data
    prepareKanban()
  } catch (error) {
    console.error('Erreur API Kanban:', error)
    showToast('Erreur lors du chargement', 'error')
  } finally {
    loading.value = false
  }
}

function prepareKanban() {
  const q = search.value.toLowerCase()
  kanbanColumns.value = statuses.value.map(status => ({
    ...status,
    leads: allLeads.value.filter(lead => {
      const leadStatusId = lead.status?.id ?? lead.lead_status ?? lead.status_id
      const matchStatus  = Number(leadStatusId) === Number(status.id)
      const matchSearch  = !q ||
        lead.name?.toLowerCase().includes(q) ||
        lead.company?.toLowerCase().includes(q)
      return matchStatus && matchSearch
    })
  }))
}

async function handleMove(evt, newStatusId) {
  if (evt.added) {
    const lead = evt.added.element
    try {
      await api.put(`/leads/${lead.id}`, { status: newStatusId })
      showToast(`${lead.name} déplacé avec succès`)
    } catch (error) {
      console.error('Update failed:', error)
      showToast('Erreur lors du déplacement', 'error')
      fetchData()
    }
  }
}

function getStatClass(color) {
  if (color === '#10b981') return 'stat-card--green'
  if (color === '#ef4444') return 'stat-card--red'
  return 'stat-card--purple'
}

function getInitials(name) {
  if (!name) return '?'
  return name.split(' ').slice(0, 2).map(n => n[0]).join('').toUpperCase()
}

const avatarColors = ['#6366f1','#8b5cf6','#ec4899','#f59e0b','#10b981','#3b82f6','#14b8a6','#f97316']
function getAvatarColor(name) {
  if (!name) return avatarColors[0]
  let hash = 0
  for (let c of name) hash = c.charCodeAt(0) + ((hash << 5) - hash)
  return avatarColors[Math.abs(hash) % avatarColors.length]
}

function formatCurrency(val) {
  return new Intl.NumberFormat('fr-TN', { style: 'currency', currency: 'TND', minimumFractionDigits: 0 }).format(val || 0)
}

const sourceMap = { website: 'Site Web', email: 'Email', phone: 'Tél', referral: 'Référence', social: 'Social', other: 'Autre' }
function formatSource(source) { return sourceMap[source] || source || '' }

let toastTimer = null
function showToast(message, type = 'success') {
  toast.value = { show: true, message, type }
  clearTimeout(toastTimer)
  toastTimer = setTimeout(() => { toast.value.show = false }, 3000)
}

onMounted(fetchData)
</script>

<style scoped>
.kanban-page {
  padding: 28px 32px;
  font-family: 'Segoe UI', system-ui, sans-serif;
  background: #f7f7f5;
  min-height: 100vh;
}

/* Stats */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
  gap: 10px;
  margin-bottom: 24px;
}
.stat-card {
  display: flex;
  align-items: center;
  gap: 12px;
  border-radius: 10px;
  padding: 12px 16px;
  border: 1px solid transparent;
}
.stat-card--purple { background: #EEEDFE; border-color: #CECBF6; }
.stat-card--green  { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--red    { background: #FEE2E2; border-color: #FECACA; }
.stat-card__icon {
  width: 34px; height: 34px; border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  color: #fff; flex-shrink: 0;
}
.stat-card__number { font-size: 20px; font-weight: 700; color: #111827; }
.stat-card__label  { font-size: 11px; color: #6b7280; }

/* Header */
.page-header {
  display: flex; align-items: center;
  justify-content: space-between;
  margin-bottom: 24px; gap: 12px; flex-wrap: wrap;
}
.header-left { display: flex; align-items: center; gap: 14px; }
.btn-back {
  display: flex; align-items: center; gap: 6px;
  padding: 8px 14px; background: #fff;
  border: 1px solid #e5e7eb; border-radius: 8px;
  font-size: 13px; color: #374151; cursor: pointer;
  text-decoration: none; transition: all 0.15s;
}
.btn-back:hover { background: #f3f4f6; }
.page-title { font-size: 18px; font-weight: 600; color: #111827; margin: 0; }

.search-box { position: relative; }
.search-icon {
  position: absolute; left: 11px; top: 50%;
  transform: translateY(-50%); color: #9ca3af; pointer-events: none;
}
.search-box input {
  padding: 8px 12px 8px 34px;
  border: 1px solid #e5e7eb; border-radius: 8px;
  font-size: 13px; background: #fff; width: 260px; outline: none;
}
.search-box input:focus { border-color: #4f46e5; }

/* Loading */
.loading-state {
  display: flex; align-items: center; gap: 12px;
  justify-content: center; padding: 80px;
  color: #6b7280; font-size: 14px;
}
.spinner {
  width: 24px; height: 24px;
  border: 3px solid #e5e7eb; border-top-color: #4f46e5;
  border-radius: 50%; animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Board */
.kanban-board {
  display: flex;
  gap: 16px;
  overflow-x: auto;
  align-items: flex-start;
  padding-bottom: 20px;
}
.kanban-board::-webkit-scrollbar { height: 6px; }
.kanban-board::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }

/* Column */
.kanban-column { width: 280px; flex-shrink: 0; }
.column-header { margin-bottom: 10px; padding: 0 4px; }
.column-title-wrap { display: flex; align-items: center; gap: 8px; }
.column-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.column-title { font-size: 12px; font-weight: 600; color: #374151; text-transform: uppercase; letter-spacing: 0.05em; }
.column-count {
  font-size: 11px; font-weight: 600; color: #6b7280;
  background: #f3f4f6; padding: 1px 8px; border-radius: 20px;
}

.column-body {
  background: rgba(241,239,232,0.5);
  border: 1px solid rgba(211,209,199,0.4);
  border-radius: 12px;
  padding: 10px;
  min-height: 65vh;
}

/* Card */
.lead-card {
  background: #fff;
  border: 1px solid #e5e5e0;
  border-radius: 10px;
  padding: 14px;
  margin-bottom: 10px;
  cursor: grab;
  transition: all 0.15s;
  box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.lead-card:hover {
  border-color: #7F77DD;
  box-shadow: 0 4px 12px rgba(79,70,229,0.1);
  transform: translateY(-1px);
}
.lead-card:active { cursor: grabbing; }

.card-header { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
.avatar {
  width: 34px; height: 34px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 12px; font-weight: 700; color: #fff; flex-shrink: 0;
}
.card-name    { font-size: 13px; font-weight: 600; color: #111827; }
.card-company { font-size: 11px; color: #9ca3af; margin-top: 1px; }

.card-footer { display: flex; align-items: center; justify-content: space-between; }
.card-value  { font-size: 13px; font-weight: 700; color: #059669; }
.card-source {
  font-size: 10px; color: #6b7280;
  background: #f3f4f6; padding: 2px 8px; border-radius: 6px;
}

.ghost-card {
  opacity: 0.3;
  background: #EEEDFE !important;
  border: 1px dashed #534AB7 !important;
}

/* Toast */
.toast {
  position: fixed; bottom: 24px; right: 24px;
  padding: 12px 18px; border-radius: 10px;
  font-size: 14px; font-weight: 500; z-index: 9999;
  animation: slideUp 0.25s ease;
  box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}
.toast--success { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
.toast--error   { background: #fef2f2; color: #dc2626; border: 1px solid #fca5a5; }
@keyframes slideUp {
  from { transform: translateY(12px); opacity: 0; }
  to   { transform: translateY(0); opacity: 1; }
}
</style>