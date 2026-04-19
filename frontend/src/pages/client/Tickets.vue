<!-- src/pages/client/Tickets.vue -->
<template>
  <div class="tickets-page">

    <!-- Header -->
    <div class="page-header">
      <div>
        <h1>Mes Tickets</h1>
        <p>Suivez vos demandes de support</p>
      </div>
      <button @click="showModal = true" class="btn-primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Nouveau Ticket
      </button>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">{{ tickets.length }}</div>
        <div class="stat-label">Total</div>
      </div>
      <div class="stat-card stat-card--yellow">
        <div class="stat-number">{{ tickets.filter(t => t.ticket_status === 1).length }}</div>
        <div class="stat-label">Ouverts</div>
      </div>
      <div class="stat-card stat-card--blue">
        <div class="stat-number">{{ tickets.filter(t => t.ticket_status === 2).length }}</div>
        <div class="stat-label">En cours</div>
      </div>
      <div class="stat-card stat-card--green">
        <div class="stat-number">{{ tickets.filter(t => t.ticket_status === 3).length }}</div>
        <div class="stat-label">Fermés</div>
      </div>
    </div>

    <!-- Filtres -->
    <div class="filters-bar">
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input v-model="searchQuery" type="text" placeholder="Rechercher un ticket..." />
      </div>
      <select v-model="statusFilter">
        <option value="">Tous les tickets</option>
        <option value="1">Ouverts</option>
        <option value="2">En cours</option>
        <option value="3">Fermés</option>
      </select>
      <select v-model="priorityFilter">
        <option value="">Toutes priorités</option>
        <option value="low">Basse</option>
        <option value="normal">Normale</option>
        <option value="high">Haute</option>
        <option value="urgent">Urgente</option>
      </select>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="state-msg">
      <span class="spinner"></span> Chargement...
    </div>

    <!-- Tickets List -->
    <div v-else class="tickets-list">
      <div
        v-for="ticket in filteredTickets"
        :key="ticket.ticket_id"
        class="ticket-card"
        @click="selectedTicket = ticket"
      >
        <div class="ticket-left">
          <div class="ticket-id">#{{ ticket.ticket_id }}</div>
          <div class="ticket-info">
            <div class="ticket-subject">{{ ticket.ticket_subject }}</div>
            <div class="ticket-meta">
              <span>{{ ticket.ticket_created ? ticket.ticket_created.substring(0, 10) : '—' }}</span>
              <span v-if="ticket.ticket_source" class="source-badge">{{ ticket.ticket_source }}</span>
            </div>
          </div>
        </div>
        <div class="ticket-right">
          <span :class="['priority-badge', ticket.ticket_priority]">
            {{ getPriorityLabel(ticket.ticket_priority) }}
          </span>
          <span :class="['status-badge', 'status-' + ticket.ticket_status]">
            {{ getStatusLabel(ticket.ticket_status) }}
          </span>
          <button @click.stop="deleteTicket(ticket.ticket_id)" class="btn-icon btn-delete" title="Supprimer">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="3 6 5 6 21 6"/>
              <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
              <path d="M10 11v6"/><path d="M14 11v6"/>
              <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
            </svg>
          </button>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"/>
          </svg>
        </div>
      </div>

      <div v-if="filteredTickets.length === 0" class="no-tickets">
        Aucun ticket trouvé
      </div>
    </div>

    <!-- Modal Nouveau Ticket -->
    <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
      <div class="modal-content">
        <div class="modal-header">
          <h2>Nouveau Ticket</h2>
          <button @click="showModal = false" class="close-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
          </button>
        </div>
        <form @submit.prevent="submitTicket" class="modal-form">
          <div class="form-group">
            <label>Sujet <span class="required">*</span></label>
            <input type="text" v-model="newTicket.ticket_subject" required placeholder="Décrivez brièvement votre problème" />
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Priorité</label>
              <select v-model="newTicket.ticket_priority">
                <option value="low">Basse</option>
                <option value="normal">Normale</option>
                <option value="high">Haute</option>
                <option value="urgent">Urgente</option>
              </select>
            </div>
            <div class="form-group">
              <label>Source</label>
              <select v-model="newTicket.ticket_source">
                <option value="web">Web</option>
                <option value="email">Email</option>
                <option value="phone">Téléphone</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label>Message</label>
            <textarea v-model="newTicket.ticket_message" rows="4" placeholder="Décrivez votre problème en détail..."></textarea>
          </div>
          <div class="modal-footer">
            <button type="button" @click="showModal = false" class="btn-secondary">Annuler</button>
            <button type="submit" class="btn-primary" :disabled="saving">
              {{ saving ? 'Envoi...' : 'Envoyer' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Détail Ticket -->
    <div v-if="selectedTicket" class="modal-overlay" @click.self="selectedTicket = null">
      <div class="modal-content">
        <div class="modal-header">
          <h2>Ticket #{{ selectedTicket.ticket_id }}</h2>
          <button @click="selectedTicket = null" class="close-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
          </button>
        </div>
        <div class="detail-body">
          <div class="detail-row">
            <span class="detail-label">Sujet</span>
            <span class="detail-value">{{ selectedTicket.ticket_subject }}</span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Statut</span>
            <span :class="['status-badge', 'status-' + selectedTicket.ticket_status]">
              {{ getStatusLabel(selectedTicket.ticket_status) }}
            </span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Priorité</span>
            <span :class="['priority-badge', selectedTicket.ticket_priority]">
              {{ getPriorityLabel(selectedTicket.ticket_priority) }}
            </span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Date création</span>
            <span class="detail-value">{{ selectedTicket.ticket_created?.substring(0, 10) ?? '—' }}</span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Source</span>
            <span class="detail-value">{{ selectedTicket.ticket_source ?? '—' }}</span>
          </div>
          <div class="detail-row" v-if="selectedTicket.ticket_message">
            <span class="detail-label">Message</span>
            <span class="detail-value">{{ selectedTicket.ticket_message }}</span>
          </div>
          <div class="modal-footer" style="margin-top:1rem; padding-top:1rem; border-top:0.5px solid #ededeb;">
            <button
              @click="deleteTicket(selectedTicket.ticket_id); selectedTicket = null"
              class="btn-danger"
            >
              Supprimer ce ticket
            </button>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '../../stores/authStore'
import axios from 'axios'

const auth = useAuthStore()

const tickets        = ref<any[]>([])
const searchQuery    = ref('')
const statusFilter   = ref('')
const priorityFilter = ref('')
const loading        = ref(false)
const saving         = ref(false)
const showModal      = ref(false)
const selectedTicket = ref<any>(null)

const newTicket = ref({
  ticket_subject:  '',
  ticket_message:  '',
  ticket_priority: 'normal',
  ticket_source:   'web',
})

const getStatusLabel = (status: number) => {
  const labels: any = { 1: 'Ouvert', 2: 'En cours', 3: 'Fermé' }
  return labels[status] ?? status
}

const getPriorityLabel = (priority: string) => {
  const labels: any = { low: 'Basse', normal: 'Normale', high: 'Haute', urgent: 'Urgente' }
  return labels[priority] ?? priority
}

const filteredTickets = computed(() => {
  return tickets.value.filter(t => {
    const matchesSearch =
      t.ticket_subject?.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      t.ticket_id?.toString().includes(searchQuery.value)
    const matchesStatus   = !statusFilter.value   || t.ticket_status?.toString() === statusFilter.value
    const matchesPriority = !priorityFilter.value || t.ticket_priority === priorityFilter.value
    return matchesSearch && matchesStatus && matchesPriority
  })
})

onMounted(async () => {
  if (auth.token) axios.defaults.headers.common['Authorization'] = `Bearer ${auth.token}`
  loading.value = true
  try {
    const res = await axios.get('http://192.168.153.128:8000/api/client/tickets')
    tickets.value = res.data
  } catch (e) {
    console.error('Erreur chargement des tickets:', e)
  } finally {
    loading.value = false
  }
})

const submitTicket = async () => {
  saving.value = true
  try {
    const res = await axios.post('http://192.168.153.128:8000/api/tickets', newTicket.value)
    tickets.value.unshift(res.data)
    showModal.value = false
    newTicket.value = { ticket_subject: '', ticket_message: '', ticket_priority: 'normal', ticket_source: 'web' }
  } catch {
    alert('Erreur lors de la création du ticket.')
  } finally {
    saving.value = false
  }
}

// ── Suppression ──
const deleteTicket = async (id: number) => {
  if (!confirm(`Supprimer le ticket #${id} ?`)) return
  try {
    await axios.delete(`http://192.168.153.128:8000/api/tickets/${id}`)
    tickets.value = tickets.value.filter(t => t.ticket_id !== id)
  } catch {
    alert('Erreur lors de la suppression.')
  }
}
</script>

<style scoped>
* { box-sizing: border-box; }

.tickets-page {
  padding: 1.75rem 2rem;
  font-family: 'Segoe UI', system-ui, sans-serif;
  background: #f7f7f5;
  min-height: 100vh;
}

/* ─── Header ─────────────────────────────── */
.page-header {
  display: flex; justify-content: space-between; align-items: center;
  margin-bottom: 1.5rem;
}
.page-header h1 { font-size: 22px; font-weight: 500; color: #1a1a1a; margin: 0 0 2px; }
.page-header p  { font-size: 13px; color: #999; margin: 0; }

.btn-primary {
  display: flex; align-items: center; gap: 6px;
  background: #534AB7; color: #fff;
  border: none; border-radius: 8px;
  padding: 9px 16px; font-size: 13px; font-weight: 500;
  cursor: pointer; transition: background 0.2s, transform 0.15s;
  white-space: nowrap;
}
.btn-primary:hover:not(:disabled) { background: #3C3489; transform: translateY(-1px); }
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }

.btn-secondary {
  background: #f1efe8; color: #444;
  border: 0.5px solid #ddddd8; border-radius: 8px;
  padding: 9px 16px; font-size: 13px; font-weight: 500;
  cursor: pointer; transition: background 0.2s;
}
.btn-secondary:hover { background: #e5e3db; }

.btn-danger {
  background: #FAECE7; color: #993C1D;
  border: 0.5px solid #F5C4B3; border-radius: 8px;
  padding: 9px 16px; font-size: 13px; font-weight: 500;
  cursor: pointer; transition: background 0.2s;
  width: 100%;
}
.btn-danger:hover { background: #f0d0c4; }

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
.stat-card--yellow { background: #FAEEDA; border-color: #FAC775; }
.stat-card--blue   { background: #E6F1FB; border-color: #B5D4F4; }
.stat-card--green  { background: #E1F5EE; border-color: #9FE1CB; }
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

/* ─── Tickets List ───────────────────────── */
.tickets-list { display: flex; flex-direction: column; gap: 8px; }

.ticket-card {
  background: #fff; border-radius: 10px;
  border: 0.5px solid #e5e5e0; padding: 14px 16px;
  display: flex; align-items: center; justify-content: space-between;
  gap: 16px; cursor: pointer;
  transition: box-shadow 0.15s, transform 0.15s;
}
.ticket-card:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(0,0,0,0.07); }

.ticket-left { display: flex; align-items: center; gap: 14px; flex: 1; min-width: 0; }
.ticket-id   { font-size: 13px; font-weight: 500; color: #999; min-width: 40px; }
.ticket-subject {
  font-size: 14px; font-weight: 500; color: #1a1a1a;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.ticket-meta { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #999; margin-top: 3px; }
.source-badge { background: #f1efe8; color: #666; padding: 1px 8px; border-radius: 10px; font-size: 11px; }

.ticket-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

/* ─── Badges ─────────────────────────────── */
.status-badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; white-space: nowrap; }
.status-1 { background: #FAEEDA; color: #633806; }
.status-2 { background: #E6F1FB; color: #0C447C; }
.status-3 { background: #E1F5EE; color: #085041; }

.priority-badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; white-space: nowrap; }
.priority-badge.low    { background: #E1F5EE; color: #085041; }
.priority-badge.normal { background: #F1EFE8; color: #444441; }
.priority-badge.high   { background: #FAECE7; color: #993C1D; }
.priority-badge.urgent { background: #FCEBEB; color: #A32D2D; }

/* ─── Action Buttons ─────────────────────── */
.btn-icon {
  width: 30px; height: 30px; border-radius: 6px;
  border: 0.5px solid #e5e5e0; background: #fff;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; transition: background 0.15s, border-color 0.15s; color: #666;
}
.btn-delete:hover { background: #FAECE7; border-color: #F5C4B3; color: #D85A30; }

.no-tickets { text-align: center; padding: 3rem; color: #bbb; font-size: 15px; }

/* ─── Modal ──────────────────────────────── */
.modal-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,0.35);
  display: flex; align-items: center; justify-content: center; z-index: 1000;
}
.modal-content {
  background: #fff; border-radius: 14px;
  width: 90%; max-width: 520px; max-height: 90vh; overflow-y: auto;
  border: 0.5px solid #e5e5e0;
}
.modal-header {
  display: flex; justify-content: space-between; align-items: center;
  padding: 1.25rem 1.5rem; border-bottom: 0.5px solid #ededeb;
}
.modal-header h2 { font-size: 16px; font-weight: 500; color: #1a1a1a; margin: 0; }
.close-btn {
  width: 32px; height: 32px; border-radius: 8px;
  border: 0.5px solid #e5e5e0; background: #fff;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; color: #999; transition: background 0.15s;
}
.close-btn:hover { background: #f1efe8; color: #1a1a1a; }

.modal-form { padding: 1.25rem 1.5rem; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
.form-group label { font-size: 13px; font-weight: 500; color: #444; }
.required { color: #D85A30; }

.form-group input,
.form-group select,
.form-group textarea {
  padding: 9px 12px;
  border: 0.5px solid #ddddd8; border-radius: 8px;
  font-size: 13px; color: #1a1a1a; background: #fff;
  transition: border-color 0.2s; font-family: inherit;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus { outline: none; border-color: #7F77DD; }
.form-group textarea { resize: vertical; min-height: 100px; }

.modal-footer { display: flex; justify-content: flex-end; gap: 10px; }

/* ─── Detail ─────────────────────────────── */
.detail-body { padding: 1.25rem 1.5rem; }
.detail-row {
  display: flex; justify-content: space-between; align-items: center;
  padding: 10px 0; border-bottom: 0.5px solid #f1f1ee;
}
.detail-row:last-child { border-bottom: none; }
.detail-label { font-size: 13px; color: #888; }
.detail-value { font-size: 13px; color: #1a1a1a; font-weight: 500; max-width: 60%; text-align: right; }

/* ─── Responsive ─────────────────────────── */
@media (max-width: 600px) {
  .tickets-page { padding: 1rem; }
  .page-header { flex-direction: column; align-items: flex-start; gap: 12px; }
  .form-row { grid-template-columns: 1fr; }
  .ticket-right { flex-wrap: wrap; }
}
</style>