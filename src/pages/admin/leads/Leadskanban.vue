<template>
  <div class="kanban-page">

    <!-- ── Toolbar ────────────────────────────────────────────── -->
    <div class="toolbar">
      <div class="toolbar-left">
        <div class="search-box">
          <span>🔍</span>
          <input v-model="searchQuery" placeholder="Rechercher…" @input="debouncedFilter" />
        </div>
        <select v-model="filterAssigned" @change="applyFilter">
          <option value="">Tous les assignés</option>
          <option v-for="u in staffList" :key="u.id" :value="u.id">{{ u.first_name }} {{ u.last_name }}</option>
        </select>
      </div>
      <div class="toolbar-right">
        <div class="view-toggle">
          <button @click="goList">☰</button>
          <button class="active">⊞</button>
        </div>
        <button class="btn-primary" @click="openModal()">+ Nouveau Lead</button>
      </div>
    </div>

    <!-- ── Loading ────────────────────────────────────────────── -->
    <div v-if="loading" class="full-loader">
      <div class="spinner"></div>
    </div>

    <!-- ── Kanban Board ───────────────────────────────────────── -->
    <div v-else class="kanban-board" ref="boardRef">
      <div
        v-for="col in columns"
        :key="col.id"
        class="kanban-col"
        @dragover.prevent="onDragOver($event, col.id)"
        @dragleave="onDragLeave"
        @drop="onDrop($event, col.id)"
        :class="{ 'drag-over': dragOverColId === col.id }"
      >
        <!-- Column header -->
        <div class="col-header" :style="{ '--col-color': col.color }">
          <div class="col-title-row">
            <span class="col-dot"></span>
            <span class="col-title">{{ col.name }}</span>
            <span class="col-count">{{ filteredLeads(col.id).length }}</span>
          </div>
          <div class="col-value" v-if="colTotalValue(col.id)">
            {{ formatCurrency(colTotalValue(col.id)) }}
          </div>
        </div>

        <!-- Cards -->
        <div class="col-cards">
          <div
            v-for="lead in filteredLeads(col.id)"
            :key="lead.id"
            class="lead-card"
            draggable="true"
            @dragstart="onDragStart($event, lead)"
            @dragend="onDragEnd"
            :class="{ dragging: draggingId === lead.id }"
            @click="goDetail(lead.id)"
          >
            <div class="card-header">
              <div class="card-avatar">{{ initials(lead) }}</div>
              <div class="card-name-block">
                <div class="card-name">{{ lead.lead_firstname }} {{ lead.lead_lastname }}</div>
                <div class="card-company" v-if="lead.lead_company_name">{{ lead.lead_company_name }}</div>
              </div>
              <button class="card-menu-btn" @click.stop="openModal(lead)" title="Modifier">⋯</button>
            </div>

            <div class="card-title" v-if="lead.lead_title">{{ lead.lead_title }}</div>

            <div class="card-meta">
              <span v-if="lead.lead_source" class="card-tag">{{ lead.lead_source }}</span>
              <span v-if="lead.lead_value" class="card-value">{{ formatCurrency(lead.lead_value) }}</span>
            </div>

            <div class="card-footer">
              <div class="card-assignees">
                <span
                  v-for="u in lead.assigned_users?.slice(0, 3)"
                  :key="u.id"
                  class="avatar-xs"
                  :title="`${u.first_name} ${u.last_name}`"
                >{{ u.first_name?.[0] }}{{ u.last_name?.[0] }}</span>
              </div>
              <div class="card-date" v-if="lead.lead_last_contacted">
                {{ formatDate(lead.lead_last_contacted) }}
              </div>
            </div>
          </div>

          <!-- Empty column -->
          <div v-if="filteredLeads(col.id).length === 0" class="col-empty">
            Déposer ici
          </div>
        </div>

        <!-- Add button in column -->
        <button class="col-add-btn" @click="openModalInStatus(col.id)">+ Ajouter</button>
      </div>
    </div>

    <!-- ── Add/Edit Modal ─────────────────────────────────────── -->
    <Teleport to="body">
      <div v-if="showModal" class="modal-backdrop" @click.self="closeModal">
        <div class="modal">
          <div class="modal-header">
            <h3>{{ editingLead ? 'Modifier le Lead' : 'Nouveau Lead' }}</h3>
            <button class="modal-close" @click="closeModal">✕</button>
          </div>
          <div class="modal-body">
            <div class="form-grid">
              <div class="form-group">
                <label>Prénom *</label>
                <input v-model="form.lead_firstname" placeholder="Prénom" />
              </div>
              <div class="form-group">
                <label>Nom *</label>
                <input v-model="form.lead_lastname" placeholder="Nom" />
              </div>
              <div class="form-group">
                <label>Email</label>
                <input v-model="form.lead_email" type="email" />
              </div>
              <div class="form-group">
                <label>Téléphone</label>
                <input v-model="form.lead_phone" />
              </div>
              <div class="form-group">
                <label>Société</label>
                <input v-model="form.lead_company_name" />
              </div>
              <div class="form-group">
                <label>Source</label>
                <select v-model="form.lead_source">
                  <option value="">— Choisir —</option>
                  <option>Google</option><option>Facebook</option>
                  <option>Email</option><option>Referral</option><option>Webform</option>
                </select>
              </div>
              <div class="form-group">
                <label>Statut</label>
                <select v-model="form.lead_status">
                  <option v-for="c in columns" :key="c.id" :value="c.id">{{ c.name }}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Valeur (TND)</label>
                <input v-model="form.lead_value" type="number" />
              </div>
              <div class="form-group full-width">
                <label>Description</label>
                <textarea v-model="form.lead_description" rows="3"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn-ghost" @click="closeModal">Annuler</button>
            <button class="btn-primary" @click="saveLead" :disabled="saving">
              {{ saving ? 'Enregistrement…' : (editingLead ? 'Modifier' : 'Créer') }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()

/* ── State ───────────────────────────────────────────────────────── */
const allLeads   = ref<any[]>([])
const columns    = ref<any[]>([])
const staffList  = ref<any[]>([])
const loading    = ref(false)
const saving     = ref(false)
const showModal  = ref(false)
const editingLead = ref<any>(null)

const searchQuery    = ref('')
const filterAssigned = ref('')
const activeSearch   = ref('')
const activeAssigned = ref('')

const draggingId    = ref<number | null>(null)
const draggingLead  = ref<any>(null)
const dragOverColId = ref<any>(null)

const form = ref({
  lead_firstname: '', lead_lastname: '', lead_email: '',
  lead_phone: '', lead_company_name: '', lead_source: '',
  lead_status: '', lead_value: '', lead_description: '',
})

/* ── Computed ────────────────────────────────────────────────────── */
const filteredLeads = (colId: any) => {
  return allLeads.value.filter(l => {
    if (l.lead_status != colId) return false
    if (activeAssigned.value && !l.assigned_users?.some((u: any) => u.id == activeAssigned.value)) return false
    if (activeSearch.value) {
      const q = activeSearch.value.toLowerCase()
      const name = `${l.lead_firstname} ${l.lead_lastname} ${l.lead_company_name ?? ''}`.toLowerCase()
      if (!name.includes(q)) return false
    }
    return true
  })
}

const colTotalValue = (colId: any) =>
  filteredLeads(colId).reduce((sum, l) => sum + (Number(l.lead_value) || 0), 0)

/* ── API ─────────────────────────────────────────────────────────── */
const fetchAll = async () => {
  loading.value = true
  try {
    const [leadsRes, statusRes, staffRes] = await Promise.all([
      axios.get('/api/leads', { params: { per_page: 500 } }),
      axios.get('/api/leads/statuses'),
      axios.get('/api/users', { params: { type: 'staff' } }),
    ])
    allLeads.value  = leadsRes.data.data ?? leadsRes.data
    staffList.value = staffRes.data.data ?? staffRes.data

    columns.value = (statusRes.data ?? []).map((s: any) => ({
      id:    s.id,
      name:  s.leads_status_name,
      color: s.leads_status_color ?? '#877474',
    }))
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
}

/* ── Drag & Drop ─────────────────────────────────────────────────── */
const onDragStart = (e: DragEvent, lead: any) => {
  draggingId.value   = lead.id
  draggingLead.value = lead
  e.dataTransfer!.effectAllowed = 'move'
}

const onDragEnd = () => {
  draggingId.value   = null
  draggingLead.value = null
  dragOverColId.value = null
}

const onDragOver = (_e: DragEvent, colId: any) => {
  dragOverColId.value = colId
}

const onDragLeave = () => {
  dragOverColId.value = null
}

const onDrop = async (_e: DragEvent, colId: any) => {
  dragOverColId.value = null
  if (!draggingLead.value || draggingLead.value.lead_status == colId) return

  const lead = draggingLead.value
  const oldStatus = lead.lead_status

  // Optimistic update
  lead.lead_status = colId

  try {
    await axios.patch(`/api/leads/${lead.id}/status`, { lead_status: colId })
  } catch (e) {
    // Rollback
    lead.lead_status = oldStatus
    console.error(e)
  }
}

/* ── Debounce ────────────────────────────────────────────────────── */
let timer: ReturnType<typeof setTimeout>
const debouncedFilter = () => {
  clearTimeout(timer)
  timer = setTimeout(() => { activeSearch.value = searchQuery.value }, 250)
}
const applyFilter = () => { activeAssigned.value = filterAssigned.value }

/* ── Modal ───────────────────────────────────────────────────────── */
const openModal = (lead?: any) => {
  editingLead.value = lead ?? null
  if (lead) {
    Object.assign(form.value, {
      lead_firstname:   lead.lead_firstname ?? '',
      lead_lastname:    lead.lead_lastname ?? '',
      lead_email:       lead.lead_email ?? '',
      lead_phone:       lead.lead_phone ?? '',
      lead_company_name:lead.lead_company_name ?? '',
      lead_source:      lead.lead_source ?? '',
      lead_status:      lead.lead_status ?? '',
      lead_value:       lead.lead_value ?? '',
      lead_description: lead.lead_description ?? '',
    })
  } else {
    Object.keys(form.value).forEach(k => ((form.value as any)[k] = ''))
  }
  showModal.value = true
}

const openModalInStatus = (statusId: any) => {
  openModal()
  form.value.lead_status = statusId
}

const closeModal = () => { showModal.value = false; editingLead.value = null }

const saveLead = async () => {
  if (!form.value.lead_firstname || !form.value.lead_lastname) return
  saving.value = true
  try {
    if (editingLead.value) {
      const { data } = await axios.put(`/api/leads/${editingLead.value.id}`, form.value)
      const idx = allLeads.value.findIndex(l => l.id === editingLead.value.id)
      if (idx !== -1) allLeads.value[idx] = { ...allLeads.value[idx], ...data.data ?? data }
    } else {
      const { data } = await axios.post('/api/leads', form.value)
      allLeads.value.push(data.data ?? data)
    }
    closeModal()
  } catch (e) { console.error(e) }
  finally { saving.value = false }
}

/* ── Helpers ─────────────────────────────────────────────────────── */
const goDetail = (id: number) => router.push(`/admin/leads/${id}`)
const goList   = () => router.push('/admin/leads')

const initials = (lead: any) =>
  `${lead.lead_firstname?.[0] ?? ''}${lead.lead_lastname?.[0] ?? ''}`.toUpperCase()

const formatCurrency = (v: any) =>
  Number(v).toLocaleString('fr-TN', { style: 'currency', currency: 'TND', maximumFractionDigits: 0 })

const formatDate = (d: string) =>
  new Date(d).toLocaleDateString('fr-FR', { day: '2-digit', month: 'short' })

onMounted(fetchAll)
</script>

<style scoped>
.kanban-page {
  display: flex;
  flex-direction: column;
  gap: 16px;
  height: 100%;
  font-family: 'DM Sans', 'Segoe UI', sans-serif;
}

/* ── Toolbar ───────────────────────────────────────────────────── */
.toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
}
.toolbar-left, .toolbar-right {
  display: flex;
  align-items: center;
  gap: 10px;
}
.search-box {
  display: flex;
  align-items: center;
  gap: 8px;
  background: #fff;
  border: 1px solid #e2e2dd;
  border-radius: 8px;
  padding: 7px 12px;
  min-width: 200px;
}
.search-box input { border: none; outline: none; background: transparent; font-size: 13px; width: 100%; }
.toolbar select {
  background: #fff;
  border: 1px solid #e2e2dd;
  border-radius: 8px;
  padding: 7px 10px;
  font-size: 13px;
  cursor: pointer;
  outline: none;
}
.view-toggle { display: flex; background: #eee; border-radius: 8px; overflow: hidden; }
.view-toggle button { background: none; border: none; padding: 7px 12px; cursor: pointer; font-size: 16px; }
.view-toggle button.active { background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
.btn-primary {
  background: linear-gradient(135deg, #877474, #8f8b94);
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 8px 18px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  white-space: nowrap;
}
.btn-primary:hover { opacity: 0.88; }
.btn-primary:disabled { opacity: 0.5; }

/* ── Full loader ───────────────────────────────────────────────── */
.full-loader {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 300px;
}
.spinner {
  width: 36px; height: 36px;
  border: 3px solid #e2e2dd;
  border-top-color: #877474;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ── Board ─────────────────────────────────────────────────────── */
.kanban-board {
  display: flex;
  gap: 14px;
  overflow-x: auto;
  padding-bottom: 12px;
  align-items: flex-start;
  flex: 1;
}
.kanban-board::-webkit-scrollbar { height: 6px; }
.kanban-board::-webkit-scrollbar-track { background: transparent; }
.kanban-board::-webkit-scrollbar-thumb { background: #ccc; border-radius: 3px; }

/* ── Column ────────────────────────────────────────────────────── */
.kanban-col {
  min-width: 280px;
  max-width: 280px;
  background: #f7f7f5;
  border-radius: 12px;
  display: flex;
  flex-direction: column;
  transition: background 0.2s;
  border: 2px solid transparent;
}
.kanban-col.drag-over {
  background: #f0eefc;
  border-color: #877474;
}

.col-header {
  padding: 14px 14px 10px;
  border-bottom: 1px solid #e8e8e4;
}
.col-title-row {
  display: flex;
  align-items: center;
  gap: 8px;
}
.col-dot {
  width: 10px; height: 10px;
  border-radius: 50%;
  background: var(--col-color, #877474);
  flex-shrink: 0;
}
.col-title { font-weight: 700; font-size: 13px; flex: 1; }
.col-count {
  background: #e2e2dd;
  border-radius: 10px;
  padding: 1px 8px;
  font-size: 11px;
  font-weight: 700;
  color: #666;
}
.col-value {
  margin-top: 4px;
  font-size: 11px;
  color: #888;
  padding-left: 18px;
}

/* ── Cards container ───────────────────────────────────────────── */
.col-cards {
  flex: 1;
  padding: 10px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  min-height: 80px;
}

.col-empty {
  border: 2px dashed #ddd;
  border-radius: 8px;
  color: #bbb;
  font-size: 12px;
  text-align: center;
  padding: 20px;
  user-select: none;
}

.col-add-btn {
  margin: 4px 10px 10px;
  background: none;
  border: 1px dashed #ccc;
  border-radius: 8px;
  padding: 7px;
  width: calc(100% - 20px);
  font-size: 12px;
  color: #999;
  cursor: pointer;
  transition: all 0.2s;
}
.col-add-btn:hover { background: #eee; color: #555; border-color: #aaa; }

/* ── Card ──────────────────────────────────────────────────────── */
.lead-card {
  background: #fff;
  border-radius: 10px;
  padding: 12px;
  border: 1px solid #e8e8e4;
  cursor: grab;
  transition: box-shadow 0.2s, transform 0.15s;
  user-select: none;
}
.lead-card:hover {
  box-shadow: 0 4px 16px rgba(0,0,0,0.08);
  transform: translateY(-1px);
}
.lead-card.dragging {
  opacity: 0.45;
  cursor: grabbing;
}

.card-header {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 6px;
}
.card-avatar {
  width: 30px; height: 30px;
  border-radius: 50%;
  background: linear-gradient(135deg, #877474, #8f8b94);
  color: #fff;
  font-size: 10px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.card-name-block { flex: 1; min-width: 0; }
.card-name { font-weight: 600; font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.card-company { font-size: 11px; color: #999; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.card-menu-btn {
  background: none;
  border: none;
  cursor: pointer;
  color: #bbb;
  font-size: 18px;
  line-height: 1;
  padding: 0 4px;
  border-radius: 4px;
}
.card-menu-btn:hover { background: #f0efeb; color: #555; }

.card-title { font-size: 12px; color: #777; margin-bottom: 8px; }

.card-meta {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-bottom: 8px;
  flex-wrap: wrap;
}
.card-tag {
  background: #f0efeb;
  color: #666;
  border-radius: 4px;
  padding: 2px 7px;
  font-size: 10px;
  font-weight: 500;
}
.card-value {
  margin-left: auto;
  font-weight: 700;
  font-size: 12px;
  color: #2d6a4f;
}

.card-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.card-assignees { display: flex; gap: 3px; }
.avatar-xs {
  width: 22px; height: 22px;
  border-radius: 50%;
  background: #e2e2dd;
  color: #555;
  font-size: 9px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid #fff;
}
.card-date { font-size: 10px; color: #bbb; }

/* ── Modal ─────────────────────────────────────────────────────── */
.modal-backdrop {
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
  justify-content: space-between;
  align-items: center;
  padding: 20px 24px;
  border-bottom: 1px solid #f0efeb;
}
.modal-header h3 { margin: 0; font-size: 16px; font-weight: 700; }
.modal-close { background: none; border: none; font-size: 18px; cursor: pointer; color: #999; }
.modal-body { padding: 24px; }
.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  padding: 16px 24px;
  border-top: 1px solid #f0efeb;
}
.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group.full-width { grid-column: 1 / -1; }
.form-group label { font-size: 12px; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 0.04em; }
.form-group input,
.form-group select,
.form-group textarea {
  border: 1px solid #e2e2dd;
  border-radius: 8px;
  padding: 9px 12px;
  font-size: 13px;
  outline: none;
  background: #fafaf8;
  font-family: inherit;
  transition: border-color 0.2s;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus { border-color: #877474; background: #fff; }
.form-group textarea { resize: vertica
    l; }
.btn-ghost {
  background: none;
  border: 1px solid #e2e2dd;
  border-radius: 8px;
  padding: 8px 18px;
  font-size: 13px;
  cursor: pointer;
}
.btn-ghost:hover { background: #f0efeb; }
</style>