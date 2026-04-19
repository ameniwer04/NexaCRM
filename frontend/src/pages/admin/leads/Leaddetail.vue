<template>
  <div v-if="loading" class="loading-state">
    <div class="spinner"></div>
    <span>Chargement...</span>
  </div>

  <div v-else-if="!lead" class="empty-state">
    <p>Prospect introuvable</p>
    <router-link to="/admin/leads" class="btn-back">Retour</router-link>
  </div>

  <div v-else class="detail-page">

    <!-- Breadcrumb + Header -->
    <div class="detail-header">
      <div>
        <nav class="breadcrumb">
          <router-link to="/admin/leads">Prospects</router-link>
          <span>/</span>
          <span>{{ lead.name }}</span>
        </nav>
        <h1 class="detail-title">{{ lead.name }}</h1>
        <div class="detail-meta">
          <span class="status-badge" :style="{ background: (lead.status?.color || '#94a3b8') + '20', color: lead.status?.color || '#94a3b8', border: '1px solid ' + (lead.status?.color || '#94a3b8') + '40' }">
            <span class="status-dot" :style="{ background: lead.status?.color || '#94a3b8' }"></span>
            {{ lead.status?.title || 'Sans statut' }}
          </span>
          <span class="detail-date">Créé le {{ formatDate(lead.created_at) }}</span>
        </div>
      </div>
      <div class="detail-actions">
        <router-link to="/admin/leads" class="btn-secondary">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
          Retour
        </router-link>
        <button @click="convertLead" class="btn-primary" :disabled="lead.lead_converted === 'yes'">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          {{ lead.lead_converted === 'yes' ? 'Déjà converti' : 'Convertir en Client' }}
        </button>
      </div>
    </div>

    <!-- Content Grid -->
    <div class="detail-grid">

      <!-- Left: Info Cards -->
      <div class="detail-left">
        <div class="info-card">
          <h3 class="info-card__title">📇 Informations de contact</h3>
          <div class="info-row">
            <span class="info-label">Entreprise</span>
            <span class="info-value">{{ lead.company || '—' }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Email</span>
            <a v-if="lead.email" :href="'mailto:' + lead.email" class="info-link">{{ lead.email }}</a>
            <span v-else class="info-value">—</span>
          </div>
          <div class="info-row">
            <span class="info-label">Téléphone</span>
            <span class="info-value">{{ lead.phone || '—' }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Source</span>
            <span class="info-value">{{ formatSource(lead.source) }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Poste</span>
            <span class="info-value">{{ lead.job_position || '—' }}</span>
          </div>
        </div>

        <div class="info-card info-card--value">
          <h3 class="info-card__title">💰 Valeur Estimée</h3>
          <p class="value-amount">{{ formatCurrency(lead.value) }}</p>
        </div>
      </div>

      <!-- Right: Notes -->
      <div class="detail-right">
        <div class="info-card">
          <h3 class="info-card__title">📝 Notes</h3>
          <div v-if="lead.description" class="note-block">
            <p>{{ lead.description }}</p>
          </div>
          <div v-else class="note-empty">
            <p>Aucune note disponible.</p>
          </div>
        </div>
      </div>

    </div>

    <!-- Toast -->
    <Teleport to="body">
      <div v-if="toast.show" :class="['toast', `toast--${toast.type}`]">{{ toast.message }}</div>
    </Teleport>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const props = defineProps(['id'])
const router = useRouter()

const api = axios.create({ baseURL: 'http://127.0.0.1:8000/api' })
api.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

const lead    = ref(null)
const loading = ref(true)
const toast   = ref({ show: false, message: '', type: 'success' })

async function fetchLeadDetails() {
  loading.value = true
  try {
    const res = await api.get(`/leads/${props.id}`)
    lead.value = res.data
  } catch (error) {
    console.error('Erreur detail lead:', error)
  } finally {
    loading.value = false
  }
}

async function convertLead() {
  if (!confirm(`Convertir "${lead.value.name}" en client ?`)) return
  try {
    await api.post(`/leads/${props.id}/convert`)
    lead.value.lead_converted = 'yes'
    showToast('Prospect converti en client avec succès !')
    setTimeout(() => router.push('/admin/leads'), 2000)
  } catch (e) {
    const msg = e.response?.data?.message || 'Erreur lors de la conversion'
    showToast(msg, 'error')
  }
}

function formatDate(d) {
  if (!d) return '—'
  return new Intl.DateTimeFormat('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date(d))
}

function formatCurrency(val) {
  return new Intl.NumberFormat('fr-TN', { style: 'currency', currency: 'TND', minimumFractionDigits: 0 }).format(val || 0)
}

const sourceMap = { website: 'Site Web', email: 'Email', phone: 'Téléphone', referral: 'Référence', social: 'Réseaux Sociaux', other: 'Autre' }
function formatSource(s) { return sourceMap[s] || s || '—' }

let toastTimer = null
function showToast(message, type = 'success') {
  toast.value = { show: true, message, type }
  clearTimeout(toastTimer)
  toastTimer = setTimeout(() => { toast.value.show = false }, 3000)
}

onMounted(fetchLeadDetails)
</script>

<style scoped>
.detail-page {
  padding: 28px 32px;
  font-family: 'Segoe UI', system-ui, sans-serif;
  background: #f7f7f5;
  min-height: 100vh;
}
.loading-state, .empty-state {
  display: flex; flex-direction: column;
  align-items: center; justify-content: center;
  height: 60vh; gap: 16px; color: #6b7280;
}
.spinner {
  width: 28px; height: 28px;
  border: 3px solid #e5e7eb; border-top-color: #4f46e5;
  border-radius: 50%; animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.detail-header {
  display: flex; justify-content: space-between;
  align-items: flex-start; margin-bottom: 28px; gap: 16px; flex-wrap: wrap;
}
.breadcrumb {
  display: flex; align-items: center; gap: 8px;
  font-size: 13px; color: #6b7280; margin-bottom: 8px;
}
.breadcrumb a { color: #4f46e5; text-decoration: none; }
.breadcrumb a:hover { text-decoration: underline; }
.detail-title { font-size: 26px; font-weight: 700; color: #111827; margin: 0 0 10px; }
.detail-meta { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.status-badge {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;
}
.status-dot { width: 6px; height: 6px; border-radius: 50%; }
.detail-date { font-size: 13px; color: #9ca3af; }

.detail-actions { display: flex; gap: 10px; flex-wrap: wrap; }
.btn-primary {
  display: flex; align-items: center; gap: 7px;
  padding: 9px 18px; background: #4f46e5; color: #fff;
  border: none; border-radius: 8px; font-size: 13px; font-weight: 500;
  cursor: pointer; transition: all 0.15s; text-decoration: none;
}
.btn-primary:hover:not(:disabled) { background: #4338ca; }
.btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }
.btn-secondary {
  display: flex; align-items: center; gap: 7px;
  padding: 9px 16px; background: #fff; color: #374151;
  border: 1px solid #e5e7eb; border-radius: 8px;
  font-size: 13px; font-weight: 500; cursor: pointer;
  text-decoration: none; transition: all 0.15s;
}
.btn-secondary:hover { background: #f9fafb; }
.btn-back {
  padding: 8px 16px; background: #4f46e5; color: #fff;
  border-radius: 8px; text-decoration: none; font-size: 13px;
}

.detail-grid {
  display: grid;
  grid-template-columns: 320px 1fr;
  gap: 20px;
}
@media (max-width: 768px) {
  .detail-grid { grid-template-columns: 1fr; }
  .detail-page { padding: 16px; }
}

.detail-left { display: flex; flex-direction: column; gap: 16px; }
.detail-right { display: flex; flex-direction: column; gap: 16px; }

.info-card {
  background: #fff; border: 1px solid #e5e5e0;
  border-radius: 12px; padding: 20px;
}
.info-card--value { background: linear-gradient(135deg, #ecfdf5, #f0fdf4); border-color: #a7f3d0; }
.info-card__title { font-size: 14px; font-weight: 600; color: #111827; margin: 0 0 16px; }

.info-row {
  display: flex; justify-content: space-between;
  align-items: center; padding: 10px 0;
  border-bottom: 1px solid #f3f4f6;
}
.info-row:last-child { border-bottom: none; }
.info-label { font-size: 12px; color: #6b7280; font-weight: 500; }
.info-value { font-size: 13px; color: #111827; font-weight: 500; }
.info-link  { font-size: 13px; color: #4f46e5; text-decoration: none; }
.info-link:hover { text-decoration: underline; }

.value-amount { font-size: 32px; font-weight: 800; color: #059669; margin: 0; }

.note-block {
  background: #f8fafc; border-left: 3px solid #4f46e5;
  border-radius: 0 8px 8px 0; padding: 14px;
  font-size: 14px; color: #374151; line-height: 1.6;
}
.note-empty {
  text-align: center; padding: 40px;
  color: #9ca3af; font-size: 14px;
}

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