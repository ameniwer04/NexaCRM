<template>
  <div class="leads-page">

    <!-- ─── Header ─── -->
    <div class="page-header">
      <div class="header-left">
        <h1 class="page-title">Gestion des Prospects</h1>
        <span class="leads-count">{{ filteredLeads.length }} prospect{{ filteredLeads.length !== 1 ? 's' : '' }}</span>
      </div>
      <div class="header-right">
        <!-- زرّ Kanban يروح لصفحة الكانبان -->
        <router-link to="/admin/leads/kanban" class="btn-kanban">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="5" height="18"/><rect x="10" y="3" width="5" height="12"/><rect x="17" y="3" width="5" height="15"/></svg>
          Vue Kanban
        </router-link>
        <button class="btn-primary" @click="openModal()">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Nouveau Prospect
        </button>
      </div>
    </div>

    <!-- ─── Stats Cards ─── -->
<div class="stats-grid">
  <!-- Total -->
  <div class="stat-card">
    <div class="stat-icon stat-icon--total">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
        <circle cx="9" cy="7" r="4"/>
        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
      </svg>
    </div>
    <div class="stat-body">
      <span class="stat-value">{{ leads.length }}</span>
      <span class="stat-label">Total Prospects</span>
    </div>
  </div>

  <!-- كرت لكل status -->
  <div v-for="status in statuses" :key="status.id" class="stat-card">
    <div class="stat-dot" :style="{ background: status.color }"></div>
    <div class="stat-body">
      <span class="stat-value">{{ leads.filter(l => l.status?.id == status.id).length }}</span>
      <span class="stat-label">{{ status.title }}</span>
    </div>
  </div>

  <!-- Valeur Pipeline -->
  <div class="stat-card stat-card--value">
    <div class="stat-icon stat-icon--value">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="12" y1="1" x2="12" y2="23"/>
        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
      </svg>
    </div>
    <div class="stat-body">
      <span class="stat-value">{{ formatCurrency(totalValue) }}</span>
      <span class="stat-label">Valeur Pipeline</span>
    </div>
  </div>
</div>
    <!-- ─── Filters ─── -->
    <div class="filters-bar">
      <div class="search-wrap">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input v-model="search" type="text" placeholder="Rechercher un prospect..." class="search-input" />
      </div>
      <select v-model="filterStatus" class="filter-select">
        <option value="">Tous les statuts</option>
        <option v-for="s in statuses" :key="s.id" :value="s.id">{{ s.title }}</option>
      </select>
      <select v-model="filterSource" class="filter-select">
        <option value="">Toutes les sources</option>
        <option value="website">Site Web</option>
        <option value="email">Email</option>
        <option value="phone">Téléphone</option>
        <option value="referral">Référence</option>
        <option value="social">Réseaux Sociaux</option>
        <option value="other">Autre</option>
      </select>
      <button v-if="search || filterStatus || filterSource" class="btn-clear" @click="clearFilters">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        Réinitialiser
      </button>
    </div>

    <!-- ─── Loading ─── -->
    <div v-if="loading" class="loading-state">
      <div class="spinner"></div>
      <span>Chargement des prospects...</span>
    </div>

    <!-- ─── List View ─── -->
    <div v-else class="list-view">
      <div v-if="filteredLeads.length === 0" class="empty-state">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <p>Aucun prospect trouvé</p>
        <button class="btn-primary" @click="openModal()">Créer le premier prospect</button>
      </div>

      <table v-else class="leads-table">
        <thead>
          <tr>
            <th><input type="checkbox" v-model="selectAll" @change="toggleSelectAll" /></th>
            <th @click="sortBy('name')" class="sortable">
              Prospect
              <svg class="sort-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 15l5 5 5-5"/><path d="M7 9l5-5 5 5"/></svg>
            </th>
            <th>Entreprise</th>
            <th>Contact</th>
            <th @click="sortBy('value')" class="sortable">
              Valeur
              <svg class="sort-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 15l5 5 5-5"/><path d="M7 9l5-5 5 5"/></svg>
            </th>
            <th>Statut</th>
            <th>Source</th>
            <th @click="sortBy('created_at')" class="sortable">
              Créé le
              <svg class="sort-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 15l5 5 5-5"/><path d="M7 9l5-5 5 5"/></svg>
            </th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="lead in paginatedLeads" :key="lead.id" :class="{ selected: selectedIds.includes(lead.id) }">
            <td><input type="checkbox" :value="lead.id" v-model="selectedIds" /></td>
            <td>
              <div class="lead-name-cell">
                <div class="avatar" :style="{ background: getAvatarColor(lead.name) }">{{ getInitials(lead.name) }}</div>
                <div>
                  <span class="lead-name">{{ lead.name }}</span>
                  <span class="lead-email">{{ lead.email }}</span>
                </div>
              </div>
            </td>
            <td>
              <span class="company-name">{{ lead.company || '—' }}</span>
            </td>
            <td>
              <div class="contact-cell">
                <span v-if="lead.phone" class="contact-item">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9.91a16 16 0 0 0 6.08 6.08l.97-.97a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                  {{ lead.phone }}
                </span>
              </div>
            </td>
            <td>
              <span class="value-badge">{{ formatCurrency(lead.value || 0) }}</span>
            </td>
            <td>
              <span v-if="lead.status" class="status-badge" :style="{ background: lead.status.color + '20', color: lead.status.color, border: '1px solid ' + lead.status.color + '40' }">
                <span class="status-dot" :style="{ background: lead.status.color }"></span>
                {{ lead.status.title }}
              </span>
              <span v-else class="status-badge status-badge--empty">—</span>
            </td>
            <td>
              <span class="source-tag">{{ formatSource(lead.source) }}</span>
            </td>
            <td class="date-cell">{{ formatDate(lead.created_at) }}</td>
            <td>
              <div class="actions-cell">
                <button class="action-btn action-btn--edit" @click="openModal(lead)" title="Modifier">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </button>
                <button class="action-btn action-btn--convert" @click="convertLead(lead)" title="Convertir en client" :disabled="lead.status?.title === 'Gagné'">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </button>
                <button class="action-btn action-btn--delete" @click="deleteLead(lead)" title="Supprimer">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div v-if="totalPages > 1" class="pagination">
        <button class="page-btn" :disabled="currentPage === 1" @click="currentPage--">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <button
          v-for="p in totalPages" :key="p"
          :class="['page-btn', currentPage === p ? 'active' : '']"
          @click="currentPage = p"
        >{{ p }}</button>
        <button class="page-btn" :disabled="currentPage === totalPages" @click="currentPage++">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
        <span class="page-info">{{ (currentPage - 1) * perPage + 1 }}–{{ Math.min(currentPage * perPage, filteredLeads.length) }} sur {{ filteredLeads.length }}</span>
      </div>
    </div>

    <!-- ─── Modal Create / Edit ─── -->
    <Teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
        <div class="modal">
          <div class="modal-header">
            <h2>{{ editingLead ? 'Modifier le Prospect' : 'Nouveau Prospect' }}</h2>
            <button class="modal-close" @click="closeModal">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
          </div>

          <div class="modal-body">
            <div class="form-row">
              <div class="form-group">
                <label>Nom complet <span class="required">*</span></label>
                <input v-model="form.name" type="text" placeholder="Prénom Nom" :class="{ 'input-error': errors.name }" />
                <span v-if="errors.name" class="error-msg">{{ errors.name }}</span>
              </div>
              <div class="form-group">
                <label>Entreprise</label>
                <input v-model="form.company" type="text" placeholder="Nom de l'entreprise" />
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label>Email</label>
                <input v-model="form.email" type="email" placeholder="email@exemple.com" :class="{ 'input-error': errors.email }" />
                <span v-if="errors.email" class="error-msg">{{ errors.email }}</span>
              </div>
              <div class="form-group">
                <label>Téléphone</label>
                <input v-model="form.phone" type="tel" placeholder="+216 XX XXX XXX" />
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label>Statut</label>
                <select v-model="form.status">
                  <option value="">Sélectionner un statut</option>
                  <option v-for="s in statuses" :key="s.id" :value="s.id">{{ s.title }}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Source</label>
                <select v-model="form.source">
                  <option value="">Sélectionner une source</option>
                  <option value="website">Site Web</option>
                  <option value="email">Email</option>
                  <option value="phone">Téléphone</option>
                  <option value="referral">Référence</option>
                  <option value="social">Réseaux Sociaux</option>
                  <option value="other">Autre</option>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label>Valeur estimée (TND)</label>
                <input v-model.number="form.value" type="number" placeholder="0.00" min="0" step="0.01" />
              </div>
              <div class="form-group">
                <label>Poste</label>
                <input v-model="form.job_position" type="text" placeholder="Directeur, Manager..." />
              </div>
            </div>

            <div class="form-group">
              <label>Description / Notes</label>
              <textarea v-model="form.description" placeholder="Informations supplémentaires..." rows="3"></textarea>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn-secondary" @click="closeModal">Annuler</button>
            <button class="btn-primary" @click="saveLead" :disabled="saving">
              <div v-if="saving" class="spinner spinner--sm"></div>
              {{ editingLead ? 'Enregistrer' : 'Créer le Prospect' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Toast notification -->
    <Teleport to="body">
      <div v-if="toast.show" :class="['toast', `toast--${toast.type}`]">
        <svg v-if="toast.type === 'success'" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        {{ toast.message }}
      </div>
    </Teleport>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import axios from 'axios'

const leads    = ref([])
const statuses = ref([])
const loading  = ref(true)
const saving   = ref(false)

const search       = ref('')
const filterStatus = ref('')
const filterSource = ref('')
const sortKey      = ref('created_at')
const sortDir      = ref('desc')
const currentPage  = ref(1)
const perPage      = 15

const showModal   = ref(false)
const editingLead = ref(null)
const selectedIds = ref([])
const selectAll   = ref(false)

const form = ref({
  name: '', email: '', phone: '', company: '',
  value: '', status: '', source: '', job_position: '', description: ''
})
const errors = ref({})
const toast  = ref({ show: false, message: '', type: 'success' })

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'X-Requested-With': 'XMLHttpRequest'
  }
})

api.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

async function fetchLeads() {
  try {
    loading.value = true
    const [leadsRes, statusesRes] = await Promise.all([
      api.get('/leads'),
      api.get('/leads/statuses')
    ])
    leads.value    = leadsRes.data
    statuses.value = statusesRes.data

     // ← زيد هاذا مؤقتاً
    console.log('LEAD EXAMPLE:', JSON.stringify(leadsRes.data[0], null, 2))
    console.log('STATUSES:', JSON.stringify(statusesRes.data, null, 2))
  } catch (e) {
    showToast('Erreur lors du chargement des prospects', 'error')
  } finally {
    loading.value = false
  }
}

async function saveLead() {
  if (!validateForm()) return
  saving.value = true
  try {
    const payload = {
      name:    form.value.name,
      email:   form.value.email,
      phone:   form.value.phone,
      company: form.value.company,
      value:   form.value.value,
      status:  form.value.status || undefined,
      source:  form.value.source || undefined,
    }
    if (editingLead.value) {
      const res = await api.put(`/leads/${editingLead.value.id}`, payload)
      const idx = leads.value.findIndex(l => l.id === editingLead.value.id)
      if (idx !== -1) leads.value[idx] = res.data
      showToast('Prospect mis à jour avec succès')
    } else {
      const res = await api.post('/leads', payload)
      leads.value.unshift(res.data)
      showToast('Prospect créé avec succès')
    }
    closeModal()
  } catch (e) {
    if (e.response?.data?.errors) {
      const serverErrors = e.response.data.errors
      if (serverErrors.name)  errors.value.name  = serverErrors.name[0]
      if (serverErrors.email) errors.value.email = serverErrors.email[0]
    } else {
      showToast('Erreur lors de l\'enregistrement', 'error')
    }
  } finally {
    saving.value = false
  }
}

async function deleteLead(lead) {
  if (!confirm(`Supprimer le prospect "${lead.name}" ?`)) return
  try {
    await api.delete(`/leads/${lead.id}`)
    leads.value = leads.value.filter(l => l.id !== lead.id)
    showToast('Prospect supprimé')
  } catch {
    showToast('Erreur lors de la suppression', 'error')
  }
}

async function convertLead(lead) {
  if (!confirm(`Convertir "${lead.name}" en client ?`)) return
  try {
    await api.post(`/leads/${lead.id}/convert`)
    // ✅ نحيه من الـ liste مباشرة
    leads.value = leads.value.filter(l => l.id !== lead.id)
    showToast(`${lead.name} converti en client avec succès`)
  } catch (e) {
    const msg = e.response?.data?.message || 'Erreur conversion'
    showToast(msg, 'error')
  }
}

const filteredLeads = computed(() => {
  let list = [...leads.value]
  if (search.value) {
    const q = search.value.toLowerCase()
    list = list.filter(l =>
      l.name?.toLowerCase().includes(q) ||
      l.email?.toLowerCase().includes(q) ||
      l.company?.toLowerCase().includes(q) ||
      l.phone?.includes(q)
    )
  }
  if (filterStatus.value) list = list.filter(l => l.status?.id == filterStatus.value)
  if (filterSource.value) list = list.filter(l => l.source === filterSource.value)
  list.sort((a, b) => {
    let va = a[sortKey.value] ?? ''
    let vb = b[sortKey.value] ?? ''
    if (sortKey.value === 'name') { va = a.name ?? ''; vb = b.name ?? '' }
    if (typeof va === 'string') va = va.toLowerCase()
    if (typeof vb === 'string') vb = vb.toLowerCase()
    return sortDir.value === 'asc' ? (va > vb ? 1 : -1) : (va < vb ? 1 : -1)
  })
  return list
})

const totalPages   = computed(() => Math.ceil(filteredLeads.value.length / perPage))
const paginatedLeads = computed(() => {
  const start = (currentPage.value - 1) * perPage
  return filteredLeads.value.slice(start, start + perPage)
})
const totalValue = computed(() =>
  leads.value.reduce((sum, l) => sum + (parseFloat(l.value) || 0), 0)
)

function openModal(lead = null) {
  editingLead.value = lead
  errors.value = {}
  if (lead) {
    form.value = {
      name: lead.name || '', email: lead.email || '', phone: lead.phone || '',
      company: lead.company || '', value: lead.value || '',
      status: lead.status?.id || '', source: lead.source || '',
      job_position: lead.job_position || '', description: lead.description || '',
    }
  } else {
    form.value = { name: '', email: '', phone: '', company: '', value: '', status: '', source: '', job_position: '', description: '' }
  }
  showModal.value = true
}

function closeModal() { showModal.value = false; editingLead.value = null }

function validateForm() {
  errors.value = {}
  if (!form.value.name?.trim()) errors.value.name = 'Le nom est requis'
  if (form.value.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.email)) {
    errors.value.email = 'Email invalide'
  }
  return Object.keys(errors.value).length === 0
}

function clearFilters() { search.value = ''; filterStatus.value = ''; filterSource.value = ''; currentPage.value = 1 }

function sortBy(key) {
  if (sortKey.value === key) sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc'
  else { sortKey.value = key; sortDir.value = 'asc' }
}

function toggleSelectAll() {
  selectedIds.value = selectAll.value ? paginatedLeads.value.map(l => l.id) : []
}

let toastTimer = null
function showToast(message, type = 'success') {
  toast.value = { show: true, message, type }
  clearTimeout(toastTimer)
  toastTimer = setTimeout(() => { toast.value.show = false }, 3500)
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

function formatDate(date) {
  if (!date) return '—'
  return new Intl.DateTimeFormat('fr-FR', { day: '2-digit', month: 'short', year: 'numeric' }).format(new Date(date))
}

const sourceMap = { website: 'Site Web', email: 'Email', phone: 'Téléphone', referral: 'Référence', social: 'Social', other: 'Autre' }
function formatSource(source) { return sourceMap[source] || source || '—' }

watch([search, filterStatus, filterSource], () => { currentPage.value = 1 })
watch(selectedIds, (val) => { selectAll.value = val.length === paginatedLeads.value.length && val.length > 0 })

onMounted(fetchLeads)
</script>

<style scoped>
.leads-page {
  padding: 28px 32px;
  max-width: 1400px;
  font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
  color: #1a1d23;
}

.page-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24px;
}
.header-left {
  display: flex;
  align-items: baseline;
  gap: 12px;
}
.page-title {
  font-size: 22px;
  font-weight: 600;
  color: #111827;
  margin: 0;
  letter-spacing: -0.3px;
}
.leads-count {
  font-size: 13px;
  color: #6b7280;
  background: #f3f4f6;
  padding: 2px 10px;
  border-radius: 20px;
}
.header-right {
  display: flex;
  align-items: center;
  gap: 10px;
}

/* ─── Bouton Kanban ─── */
.btn-kanban {
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 8px 16px;
  background: #fff;
  color: #4f46e5;
  border: 1.5px solid #c7d2fe;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  text-decoration: none;
  transition: all 0.15s;
}
.btn-kanban:hover {
  background: #eef2ff;
  border-color: #4f46e5;
}

.btn-primary {
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 8px 18px;
  background: #4f46e5;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.15s;
}
.btn-primary:hover { background: #4338ca; }
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }

.btn-secondary {
  padding: 8px 18px;
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  font-size: 14px;
  color: #374151;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.15s;
}
.btn-secondary:hover { background: #f9fafb; }

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 12px;
  margin-bottom: 24px;
}

.stat-card {
  display: flex;
  align-items: center;
  gap: 12px;
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  padding: 14px 18px;
  /* حذف flex: 1 و min-width */
}
.stat-card--value { border-color: #e0e7ff; background: #f5f3ff; }
.stat-icon {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.stat-icon--total { background: #eff6ff; color: #3b82f6; }
.stat-icon--value { background: #ede9fe; color: #7c3aed; }
.stat-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
.stat-body { display: flex; flex-direction: column; gap: 2px; }
.stat-value { font-size: 20px; font-weight: 700; color: #111827; line-height: 1; }
.stat-label { font-size: 12px; color: #6b7280; white-space: nowrap; }

.filters-bar {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}
.search-wrap { position: relative; flex: 1; min-width: 240px; }
.search-icon {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  color: #9ca3af;
  pointer-events: none;
}
.search-input {
  width: 100%;
  padding: 9px 12px 9px 36px;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  font-size: 14px;
  background: #fff;
  color: #111827;
  outline: none;
  box-sizing: border-box;
  transition: border 0.15s;
}
.search-input:focus { border-color: #4f46e5; }
.search-input::placeholder { color: #9ca3af; }

.filter-select {
  padding: 9px 14px;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  font-size: 14px;
  color: #374151;
  background: #fff;
  outline: none;
  cursor: pointer;
}
.filter-select:focus { border-color: #4f46e5; }

.btn-clear {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 9px 14px;
  border: 1px solid #fca5a5;
  background: #fff;
  border-radius: 8px;
  font-size: 13px;
  color: #dc2626;
  cursor: pointer;
  transition: all 0.15s;
}
.btn-clear:hover { background: #fef2f2; }

.loading-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 14px;
  padding: 80px;
  color: #6b7280;
  font-size: 14px;
}
.spinner {
  width: 28px;
  height: 28px;
  border: 3px solid #e5e7eb;
  border-top-color: #4f46e5;
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}
.spinner--sm { width: 16px; height: 16px; border-width: 2px; }
@keyframes spin { to { transform: rotate(360deg); } }

.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 14px;
  padding: 80px;
  color: #9ca3af;
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
}
.empty-state p { font-size: 15px; margin: 0; }

.list-view {
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  overflow: hidden;
}
.leads-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}
.leads-table thead {
  background: #f9fafb;
  border-bottom: 1px solid #e5e7eb;
}
.leads-table th {
  padding: 12px 16px;
  text-align: left;
  font-size: 12px;
  font-weight: 600;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  white-space: nowrap;
}
.leads-table th.sortable { cursor: pointer; user-select: none; }
.leads-table th.sortable:hover { color: #374151; }
.sort-icon { vertical-align: middle; margin-left: 4px; opacity: 0.5; }

.leads-table tbody tr {
  border-bottom: 1px solid #f3f4f6;
  transition: background 0.1s;
}
.leads-table tbody tr:last-child { border-bottom: none; }
.leads-table tbody tr:hover { background: #f9fafb; }
.leads-table tbody tr.selected { background: #f5f3ff; }
.leads-table td { padding: 13px 16px; vertical-align: middle; }

.lead-name-cell { display: flex; align-items: center; gap: 10px; }
.avatar {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  font-weight: 700;
  color: #fff;
  flex-shrink: 0;
}
.lead-name { display: block; font-weight: 600; color: #111827; font-size: 14px; }
.lead-email { display: block; font-size: 12px; color: #6b7280; }
.company-name { color: #374151; font-weight: 500; }

.contact-cell { display: flex; flex-direction: column; gap: 3px; }
.contact-item { display: flex; align-items: center; gap: 5px; font-size: 13px; color: #374151; }

.value-badge { font-size: 13px; font-weight: 600; color: #059669; }

.status-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 500;
  white-space: nowrap;
}
.status-badge--empty { background: #f3f4f6; color: #9ca3af; border: 1px solid #e5e7eb; }
.status-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }

.source-tag {
  font-size: 12px;
  color: #6b7280;
  background: #f3f4f6;
  padding: 3px 10px;
  border-radius: 6px;
}

.date-cell { font-size: 13px; color: #9ca3af; white-space: nowrap; }

.actions-cell { display: flex; gap: 4px; }
.action-btn {
  width: 30px;
  height: 30px;
  border-radius: 6px;
  border: 1px solid #e5e7eb;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.15s;
  color: #6b7280;
}
.action-btn:hover { background: #f3f4f6; }
.action-btn:disabled { opacity: 0.3; cursor: not-allowed; }
.action-btn--edit:hover   { color: #4f46e5; border-color: #c7d2fe; background: #eff6ff; }
.action-btn--convert:hover { color: #059669; border-color: #6ee7b7; background: #ecfdf5; }
.action-btn--delete:hover  { color: #dc2626; border-color: #fca5a5; background: #fef2f2; }

.pagination {
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 14px 16px;
  border-top: 1px solid #e5e7eb;
  background: #f9fafb;
}
.page-btn {
  min-width: 32px;
  height: 32px;
  padding: 0 8px;
  border: 1px solid #e5e7eb;
  background: #fff;
  border-radius: 6px;
  font-size: 13px;
  cursor: pointer;
  color: #374151;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.15s;
}
.page-btn:hover:not(:disabled):not(.active) { background: #f3f4f6; }
.page-btn.active { background: #4f46e5; color: #fff; border-color: #4f46e5; }
.page-btn:disabled { opacity: 0.4; cursor: not-allowed; }
.page-info { margin-left: auto; font-size: 13px; color: #6b7280; }

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.45);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 20px;
}
.modal {
  background: #fff;
  border-radius: 14px;
  width: 100%;
  max-width: 620px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 60px rgba(0,0,0,0.2);
}
.modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 24px 0;
}
.modal-header h2 { font-size: 18px; font-weight: 600; color: #111827; margin: 0; }
.modal-close {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  border: none;
  background: #f3f4f6;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  color: #6b7280;
  transition: all 0.15s;
}
.modal-close:hover { background: #e5e7eb; color: #111827; }

.modal-body {
  padding: 20px 24px;
  display: flex;
  flex-direction: column;
  gap: 16px;
}
.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  padding: 0 24px 24px;
}

.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group label { font-size: 13px; font-weight: 500; color: #374151; }
.required { color: #dc2626; }

.form-group input,
.form-group select,
.form-group textarea {
  padding: 9px 12px;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  font-size: 14px;
  color: #111827;
  background: #fff;
  outline: none;
  transition: border 0.15s;
  font-family: inherit;
  resize: vertical;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.08); }
.form-group input.input-error { border-color: #dc2626; }
.error-msg { font-size: 12px; color: #dc2626; }
.form-group input::placeholder,
.form-group textarea::placeholder { color: #d1d5db; }

.toast {
  position: fixed;
  bottom: 24px;
  right: 24px;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 12px 18px;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 500;
  z-index: 9999;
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