<template>
  <div class="tickets-page">

    <!-- Stats Bar -->
    <div class="stats-bar">
      <div class="stat-card">
        <span class="stat-number">{{ tickets.length }}</span>
        <span class="stat-label">Total des tickets</span>
      </div>
      <div class="stat-card">
        <span class="stat-number green">{{ openTickets }}</span>
        <span class="stat-label">Tickets ouverts</span>
      </div>
      <div class="stat-card">
        <span class="stat-number red">{{ closedTickets }}</span>
        <span class="stat-label">Tickets fermés</span>
      </div>
    </div>

    <!-- Header Actions -->
    <div class="page-header">
      <div class="header-actions">
        <button @click="showAddModal = true" class="btn-primary">+ Ajouter un ticket</button>
        <div class="search-box">
          <input type="text" v-model="searchQuery" placeholder="Rechercher un ticket..." />
          <span class="search-icon">🔍</span>
        </div>
      </div>
    </div>

    <div v-if="loading" class="loading">Chargement...</div>
    <div v-else-if="error" class="error-msg">{{ error }}</div>

    <div v-else class="table-container">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Sujet</th>
            <th>Assigné à</th>
            <th>Statut</th>
            <th>Date création</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="ticket in filteredTickets" :key="ticket.ticket_id">
            <td>#{{ ticket.ticket_id }}</td>
            <td>{{ ticket.ticket_subject }}</td>
            <td>{{ clients.find(c => c.client_id === ticket.ticket_clientid)?.client_company_name || 'N/A' }}</td>
            <td>
              <span :class="['status-badge', ticket.ticket_status]">{{ ticket.ticket_status == 1 ? "Ouvert" : "Fermé" }}</span>
            </td>
            <td>{{ ticket.ticket_created ? ticket.ticket_created.substring(0,10) : "-" }}</td>
            <td>
              <div class="action-buttons">
                <button @click="editTicket(ticket)" class="btn-icon" title="Modifier">✏️</button>
                <button @click="deleteTicket(ticket.ticket_id)" class="btn-icon" title="Supprimer">🗑️</button>
              </div>
            </td>
          </tr>
          <tr v-if="filteredTickets.length === 0">
            <td colspan="6" style="text-align:center; padding:30px; color:#999">Aucun ticket trouvé</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal Ajout/Modification -->
    <div v-if="showAddModal" class="modal" @click.self="closeModal">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ editingTicket ? 'Modifier le ticket' : 'Ajouter un ticket' }}</h2>
          <button @click="closeModal" class="close-btn">&times;</button>
        </div>
        <form @submit.prevent="saveTicket" class="form">
          <div class="form-row">
            <div class="form-group">
              <label>Sujet *</label>
              <input type="text" v-model="ticketForm.ticket_subject" required />
            </div>
            <div class="form-group">
              <label>Assigné à</label>
              <select v-model="ticketForm.ticket_clientid">
              <option value="">-- Choisir un client --</option>
              <option v-for="c in clients" :key="c.client_id" :value="c.client_id">{{ c.client_company_name }}</option>
            </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Status</label>
              <select v-model="ticketForm.ticket_status">
                <option value="open">Ouvert</option>
                <option value="closed">Fermé</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" @click="closeModal" class="btn-secondary">Annuler</button>
            <button type="submit" class="btn-primary" :disabled="saving">
              {{ saving ? 'Enregistrement...' : 'Enregistrer' }}
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from '../../services/axios'

interface Ticket {
  id: number
  subject: string
  assignee: string
  status: string
  created_at: string
}

const tickets = ref<Ticket[]>([])
const clients = ref<any[]>([])
const searchQuery = ref('')
const showAddModal = ref(false)
const editingTicket = ref<Ticket | null>(null)
const loading = ref(false)
const saving = ref(false)
const error = ref('')

const emptyForm = { ticket_subject: '', ticket_clientid: '', ticket_status: 'open' }
const ticketForm = ref({ ...emptyForm })

const openTickets = computed(() => tickets.value.filter(t => t.ticket_status === 1).length)
const closedTickets = computed(() => tickets.value.filter(t => t.ticket_status === 2).length)

const filteredTickets = computed(() => {
  if (!searchQuery.value) return tickets.value
  const q = searchQuery.value.toLowerCase()
  return tickets.value.filter(t => t.ticket_subject?.toLowerCase().includes(q) || t.ticket_clientid?.toString().toLowerCase().includes(q))
})

const fetchTickets = async () => {
  loading.value = true
  error.value = ''
  try { tickets.value = (await axios.get("/tickets")).data; clients.value = (await axios.get("/clients")).data }
  catch (e) { error.value = 'Erreur lors du chargement des tickets' }
  finally { loading.value = false }
}

const saveTicket = async () => {
  saving.value = true
  try {
    if (editingTicket.value) await axios.put(`/tickets/${editingTicket.value.ticket_id}`, ticketForm.value)
    else await axios.post('/tickets', ticketForm.value)
    await fetchTickets()
    closeModal()
  } catch (e) { alert('Erreur lors de l\'enregistrement') }
  finally { saving.value = false }
}

const editTicket = (ticket: Ticket) => {
  editingTicket.value = ticket
  ticketForm.value = { ...ticket }
  showAddModal.value = true
}

const deleteTicket = async (id: number) => {
  if (!confirm('Supprimer ce ticket ?')) return
  try { await axios.delete(`/tickets/${id}`); await fetchTickets() }
  catch (e) { alert('Erreur lors de la suppression') }
}

const closeModal = () => {
  showAddModal.value = false
  editingTicket.value = null
  ticketForm.value = { ...emptyForm }
}

onMounted(fetchTickets)
</script>

<style scoped>
.tickets-page { animation: fadeIn 0.5s; padding: 20px; font-family: 'Inter', sans-serif; }
.stats-bar { display: flex; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
.stat-card { background: white; border-radius: 10px; padding: 16px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); display: flex; flex-direction: column; gap: 4px; min-width: 160px; border: 1px solid #f0f0f0; }
.stat-number { font-size: 28px; font-weight: 700; color: #333; }
.stat-number.green { color: #27ae60; }
.stat-number.red { color: #e74c3c; }
.stat-label { font-size: 12px; color: #888; font-weight: 500; }

.page-header { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
.btn-primary, .btn-secondary { border-radius: 8px; padding: 10px 20px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; transition: transform 0.2s; }
.btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
.btn-primary:hover:not(:disabled) { transform: translateY(-2px); }
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }
.btn-secondary { background: #6c757d; color: white; }

.search-box { position: relative; }
.search-box input { padding: 10px 40px 10px 15px; border: 2px solid #e0e0e0; border-radius: 8px; width: 300px; font-size: 14px; transition: border-color 0.3s; }
.search-box input:focus { outline: none; border-color: #667eea; }
.search-icon { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); }

.table-container { background: white; border-radius: 12px; overflow-x: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
.table { width: 100%; border-collapse: collapse; }
.table th, .table td { padding: 15px; text-align: left; border-bottom: 1px solid #e0e0e0; }
.table th { background: #f8f9fa; font-weight: 600; color: #666; font-size: 14px; }
.table tr:hover { background: #f8f9fa; }

.status-badge { padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; }
.status-badge.open { background: #f8d7da; color: #721c24; }
.status-badge.closed { background: #d4edda; color: #155724; }

.modal { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000; }
.modal-content { background: white; border-radius: 12px; width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto; }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 20px; border-bottom: 1px solid #e0e0e0; }
.close-btn { background: none; border: none; font-size: 28px; cursor: pointer; color: #999; }
.close-btn:hover { color: #333; }
.form { padding: 20px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 15px; }
.form-group label { font-weight: 600; color: #333; font-size: 14px; }
.form-group input, .form-group select { padding: 10px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; }
.form-group input:focus, .form-group select:focus { outline: none; border-color: #667eea; }
.modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #e0e0e0; }

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>