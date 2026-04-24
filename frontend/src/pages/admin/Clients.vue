<template>
  <div class="clients-page">

    <!-- Stats Bar -->
    <div class="stats-grid">
      <div class="stat-card stat-card--purple">
        <div class="stat-card__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
        </div>
        <div class="stat-card__body">
          <div class="stat-card__number">{{ clients.length }}</div>
          <div class="stat-card__label">Total clients</div>
        </div>
      </div>

      <div class="stat-card stat-card--green">
        <div class="stat-card__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
        </div>
        <div class="stat-card__body">
          <div class="stat-card__number">{{ activeClients }}</div>
          <div class="stat-card__label">Clients actifs</div>
        </div>
      </div>

      <div class="stat-card stat-card--gray">
        <div class="stat-card__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </div>
        <div class="stat-card__body">
          <div class="stat-card__number">{{ inactiveClients }}</div>
          <div class="stat-card__label">Clients inactifs</div>
        </div>
      </div>
    </div>

    <!-- Header Actions -->
    <div class="page-header">
      <div class="header-left">
        <button @click="showAddModal = true" class="btn-primary">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
          </svg>
          Ajouter un client
        </button>
        <button @click="$router.push('/clients/import')" class="btn-import">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
          </svg>
          Importer des clients
        </button>
      </div>
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" v-model="searchQuery" placeholder="Rechercher un client..." />
      </div>
    </div>

    <!-- Loading / Error -->
    <div v-if="loading" class="state-msg">
      <span class="spinner"></span> Chargement...
    </div>
    <div v-else-if="error" class="error-msg">{{ error }}</div>

    <!-- Table -->
    <div v-else class="table-container">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Entreprise</th>
            <th>Téléphone</th>
            <th>Site web</th>
            <th>Statut</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="client in filteredClients" :key="client.client_id">
            <td class="td-id">#{{ client.client_id }}</td>
            <td>
              <div class="client-info">
                <div class="client-avatar">{{ getInitials(client.client_company_name) }}</div>
                <span>{{ client.client_company_name }}</span>
              </div>
            </td>
            <td>{{ client.client_phone || '—' }}</td>
            <td>
              <a v-if="client.client_website" :href="'https://' + client.client_website" target="_blank" class="website-link">
                {{ client.client_website }}
              </a>
              <span v-else class="td-empty">—</span>
            </td>
            <td>
              <span :class="['status-badge', client.client_status]">
                {{ client.client_status === 'active' ? 'Actif' : 'Inactif' }}
              </span>
            </td>
            <td>
              <div class="action-buttons">
                <button @click="editClient(client)" class="btn-icon btn-icon--edit" title="Modifier">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                  </svg>
                </button>
                <button @click="deleteClient(client.client_id)" class="btn-icon btn-icon--delete" title="Supprimer">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    <path d="M10 11v6"/><path d="M14 11v6"/>
                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                  </svg>
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="filteredClients.length === 0">
            <td colspan="6" class="td-empty-row">Aucun client trouvé</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal Ajout/Modification -->
    <div v-if="showAddModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ editingClient ? 'Modifier le client' : 'Ajouter un client' }}</h2>
          <button @click="closeModal" class="close-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
          </button>
        </div>
        <form @submit.prevent="saveClient" class="modal-form">
          <div class="form-row">
            <div class="form-group">
              <label>Nom de l'entreprise <span class="required">*</span></label>
              <input type="text" v-model="clientForm.client_company_name" required />
            </div>
            <div class="form-group">
              <label>Téléphone</label>
              <input type="tel" v-model="clientForm.client_phone" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Site web</label>
              <input type="text" v-model="clientForm.client_website" />
            </div>
            <div class="form-group">
              <label>Statut</label>
              <select v-model="clientForm.client_status">
                <option value="active">Actif</option>
                <option value="inactive">Inactif</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Ville</label>
              <input type="text" v-model="clientForm.client_billing_city" />
            </div>
            <div class="form-group">
              <label>Pays</label>
              <input type="text" v-model="clientForm.client_billing_country" />
            </div>
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea v-model="clientForm.client_description" rows="3"></textarea>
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


interface Client {
  client_id: number
  client_company_name: string
  client_phone: string
  client_website: string
  client_status: string
  client_billing_city: string
  client_billing_country: string
  client_description: string
}

const clients       = ref<Client[]>([])
const searchQuery   = ref('')
const showAddModal  = ref(false)
const editingClient = ref<Client | null>(null)
const loading       = ref(false)
const saving        = ref(false)
const error         = ref('')

const emptyForm = () => ({
  client_company_name: '',
  client_phone: '',
  client_website: '',
  client_status: 'active',
  client_billing_city: '',
  client_billing_country: '',
  client_description: ''
})

const clientForm = ref(emptyForm())

const activeClients   = computed(() => clients.value.filter(c => c.client_status === 'active').length)
const inactiveClients = computed(() => clients.value.filter(c => c.client_status === 'inactive').length)

const filteredClients = computed(() => {
  if (!searchQuery.value) return clients.value
  const q = searchQuery.value.toLowerCase()
  return clients.value.filter(c =>
    c.client_company_name?.toLowerCase().includes(q) ||
    c.client_phone?.toLowerCase().includes(q)
  )
})

const getInitials = (name: string) => {
  if (!name) return '?'
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
}

const fetchClients = async () => {
  loading.value = true
  error.value = ''
  try {
    const res = await axios.get('/clients')
    clients.value = res.data
  } catch {
    error.value = 'Erreur lors du chargement des clients.'
  } finally {
    loading.value = false
  }
}

const saveClient = async () => {
  saving.value = true
  try {
    if (editingClient.value) {
      await axios.put(`/clients/${editingClient.value.client_id}`, clientForm.value)
    } else {
      await axios.post('/clients', clientForm.value)
    }
    await fetchClients()
    closeModal()
  } catch {
    alert('Erreur lors de l\'enregistrement.')
  } finally {
    saving.value = false
  }
}

const editClient = (client: Client) => {
  editingClient.value = client
  clientForm.value = { ...client }
  showAddModal.value = true
}

const deleteClient = async (id: number) => {
  if (!confirm('Supprimer ce client ?')) return
  try {
    await axios.delete(`/clients/${id}`)
    await fetchClients()
  } catch {
    alert('Erreur lors de la suppression.')
  }
}

const closeModal = () => {
  showAddModal.value  = false
  editingClient.value = null
  clientForm.value    = emptyForm()
}

onMounted(fetchClients)
</script>

<style scoped>
* { box-sizing: border-box; }

.clients-page {
  padding: 1.75rem 2rem;
  font-family: 'Segoe UI', system-ui, sans-serif;
  background: #f7f7f5;
  min-height: 100vh;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }

/* ─── Stats ──────────────────────────────── */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 12px;
  margin-bottom: 1.5rem;
}

.stat-card {
  border-radius: 12px;
  padding: 1rem 1.25rem;
  display: flex;
  align-items: center;
  gap: 14px;
  border: 0.5px solid transparent;
  transition: transform 0.15s ease;
}
.stat-card:hover { transform: translateY(-2px); }

.stat-card--purple { background: #EEEDFE; border-color: #CECBF6; }
.stat-card--purple .stat-card__icon { background: #534AB7; color: #fff; }
.stat-card--purple .stat-card__number { color: #3C3489; }

.stat-card--green { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--green .stat-card__icon { background: #1D9E75; color: #fff; }
.stat-card--green .stat-card__number { color: #085041; }

.stat-card--gray { background: #F1EFE8; border-color: #D3D1C7; }
.stat-card--gray .stat-card__icon { background: #888780; color: #fff; }
.stat-card--gray .stat-card__number { color: #444441; }

.stat-card__icon {
  width: 36px; height: 36px; border-radius: 8px;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.stat-card__number { font-size: 22px; font-weight: 500; line-height: 1.2; }
.stat-card__label  { font-size: 12px; color: #888; }

/* ─── Header ─────────────────────────────── */
.page-header {
  display: flex; align-items: center;
  justify-content: space-between;
  gap: 12px; margin-bottom: 1.25rem; flex-wrap: wrap;
}

.header-left { display: flex; gap: 10px; flex-wrap: wrap; }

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

.btn-import {
  display: flex; align-items: center; gap: 6px;
  background: #E1F5EE; color: #085041;
  border: 0.5px solid #9FE1CB; border-radius: 8px;
  padding: 9px 16px; font-size: 13px; font-weight: 500;
  cursor: pointer; transition: background 0.2s, transform 0.15s;
  white-space: nowrap;
}
.btn-import:hover { background: #c5eedd; transform: translateY(-1px); }

.btn-secondary {
  background: #f1efe8; color: #444;
  border: 0.5px solid #ddddd8; border-radius: 8px;
  padding: 9px 16px; font-size: 13px; font-weight: 500;
  cursor: pointer; transition: background 0.2s;
}
.btn-secondary:hover { background: #e5e3db; }

.search-box { position: relative; }
.search-icon {
  position: absolute; left: 12px; top: 50%;
  transform: translateY(-50%); color: #999; pointer-events: none;
}
.search-box input {
  padding: 9px 14px 9px 36px;
  border: 0.5px solid #ddddd8; border-radius: 8px;
  font-size: 13px; background: #fff; color: #1a1a1a;
  width: 280px; transition: border-color 0.2s;
}
.search-box input:focus { outline: none; border-color: #7F77DD; }

/* ─── State ──────────────────────────────── */
.state-msg { display: flex; align-items: center; gap: 8px; color: #888; font-size: 14px; padding: 2rem 0; }
.spinner {
  width: 16px; height: 16px;
  border: 2px solid #ddd; border-top-color: #534AB7;
  border-radius: 50%; animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
.error-msg {
  background: #FAECE7; border: 0.5px solid #F5C4B3;
  color: #993C1D; border-radius: 8px; padding: 12px 16px; font-size: 13px;
}

/* ─── Table ──────────────────────────────── */
.table-container {
  background: #fff; border-radius: 12px;
  border: 0.5px solid #e5e5e0; overflow-x: auto;
}

.table { width: 100%; border-collapse: collapse; font-size: 13px; }

.table th {
  padding: 11px 16px; text-align: left;
  font-size: 11px; font-weight: 500; color: #999;
  text-transform: uppercase; letter-spacing: 0.05em;
  border-bottom: 0.5px solid #ededeb; background: #fafaf8;
}

.table td {
  padding: 13px 16px;
  border-bottom: 0.5px solid #f1f1ee;
  color: #1a1a1a; vertical-align: middle;
}

.table tbody tr:last-child td { border-bottom: none; }
.table tbody tr:hover td { background: #fafaf8; }

.td-id { color: #999; font-variant-numeric: tabular-nums; }
.td-empty { color: #ccc; }
.td-empty-row { text-align: center; padding: 2rem; color: #bbb; }

.website-link { color: #534AB7; text-decoration: none; }
.website-link:hover { text-decoration: underline; }

/* ─── Client Info ────────────────────────── */
.client-info { display: flex; align-items: center; gap: 10px; }
.client-avatar {
  width: 32px; height: 32px; border-radius: 50%;
  background: #EEEDFE; color: #534AB7;
  display: flex; align-items: center; justify-content: center;
  font-size: 11px; font-weight: 600; flex-shrink: 0;
}

/* ─── Status Badge ───────────────────────── */
.status-badge {
  display: inline-block; padding: 3px 10px;
  border-radius: 20px; font-size: 11px; font-weight: 500;
}
.status-badge.active   { background: #E1F5EE; color: #085041; }
.status-badge.inactive { background: #F1EFE8; color: #444441; }

/* ─── Action Buttons ─────────────────────── */
.action-buttons { display: flex; gap: 6px; }
.btn-icon {
  width: 30px; height: 30px; border-radius: 6px;
  border: 0.5px solid #e5e5e0; background: #fff;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; transition: background 0.15s, border-color 0.15s; color: #666;
}
.btn-icon--edit:hover   { background: #EEEDFE; border-color: #CECBF6; color: #534AB7; }
.btn-icon--delete:hover { background: #FAECE7; border-color: #F5C4B3; color: #D85A30; }

/* ─── Modal ──────────────────────────────── */
.modal-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,0.35);
  display: flex; align-items: center; justify-content: center; z-index: 1000;
}
.modal-content {
  background: #fff; border-radius: 14px;
  width: 90%; max-width: 580px; max-height: 90vh; overflow-y: auto;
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
.form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 4px; }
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
.form-group textarea { resize: vertical; min-height: 80px; }

.modal-footer {
  display: flex; justify-content: flex-end; gap: 10px;
  margin-top: 1.25rem; padding-top: 1.25rem;
  border-top: 0.5px solid #ededeb;
}

/* ─── Responsive ─────────────────────────── */
@media (max-width: 600px) {
  .clients-page { padding: 1rem; }
  .page-header { flex-direction: column; align-items: stretch; }
  .search-box input { width: 100%; }
  .form-row { grid-template-columns: 1fr; }
  .stats-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>