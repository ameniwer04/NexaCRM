<template>
  <div class="lead-detail" v-if="lead">

    <!-- ── Back + Actions ─────────────────────────────────────── -->
    <div class="top-bar">
      <button class="back-btn" @click="router.back()">← Retour</button>
      <div class="top-actions">
        <button class="btn-ghost" @click="openEditModal">✏️ Modifier</button>
        <button
          v-if="lead.lead_converted !== 'yes'"
          class="btn-convert"
          @click="showConvertModal = true"
        >
          🔄 Convertir en Client
        </button>
        <span v-else class="badge-converted">✅ Converti en Client</span>
      </div>
    </div>

    <!-- ── Hero ──────────────────────────────────────────────── -->
    <div class="hero-card">
      <div class="hero-left">
        <div class="hero-avatar">{{ initials(lead) }}</div>
        <div class="hero-info">
          <h2>{{ lead.lead_firstname }} {{ lead.lead_lastname }}</h2>
          <p v-if="lead.lead_title" class="hero-title">{{ lead.lead_title }}</p>
          <p v-if="lead.lead_company_name" class="hero-company">🏢 {{ lead.lead_company_name }}</p>
          <div class="hero-tags">
            <span class="badge-status" :style="statusStyle(lead.lead_status)">{{ statusLabel(lead.lead_status) }}</span>
            <span v-if="lead.lead_source" class="badge-source">{{ lead.lead_source }}</span>
            <span v-if="lead.lead_input_source === 'webform'" class="badge-webform">Webform</span>
          </div>
        </div>
      </div>
      <div class="hero-right">
        <div class="hero-stat">
          <span class="stat-label">Valeur estimée</span>
          <span class="stat-value green">{{ lead.lead_value ? formatCurrency(lead.lead_value) : '—' }}</span>
        </div>
        <div class="hero-stat">
          <span class="stat-label">Dernier contact</span>
          <span class="stat-value">{{ lead.lead_last_contacted ? formatDate(lead.lead_last_contacted) : '—' }}</span>
        </div>
        <div class="hero-stat">
          <span class="stat-label">Créé le</span>
          <span class="stat-value">{{ formatDate(lead.created_at) }}</span>
        </div>
      </div>
    </div>

    <!-- ── Main grid ──────────────────────────────────────────── -->
    <div class="detail-grid">

      <!-- LEFT column ─────────────────────────────────────────── -->
      <div class="left-col">

        <!-- Contact info -->
        <div class="section-card">
          <div class="section-title">📋 Informations de contact</div>
          <div class="info-list">
            <div class="info-row" v-if="lead.lead_email">
              <span class="info-icon">✉️</span>
              <div><div class="info-label">Email</div><div class="info-val">{{ lead.lead_email }}</div></div>
            </div>
            <div class="info-row" v-if="lead.lead_phone">
              <span class="info-icon">📞</span>
              <div><div class="info-label">Téléphone</div><div class="info-val">{{ lead.lead_phone }}</div></div>
            </div>
            <div class="info-row" v-if="lead.lead_address || lead.lead_city">
              <span class="info-icon">📍</span>
              <div>
                <div class="info-label">Adresse</div>
                <div class="info-val">
                  {{ [lead.lead_address, lead.lead_city, lead.lead_country].filter(Boolean).join(', ') }}
                </div>
              </div>
            </div>
            <div class="info-row" v-if="lead.lead_website">
              <span class="info-icon">🌐</span>
              <div><div class="info-label">Site web</div>
                <a :href="lead.lead_website" target="_blank" class="info-link">{{ lead.lead_website }}</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Description -->
        <div class="section-card" v-if="lead.lead_description">
          <div class="section-title">📝 Description</div>
          <p class="description-text">{{ lead.lead_description }}</p>
        </div>

        <!-- Assigned staff -->
        <div class="section-card">
          <div class="section-title">👥 Assigné à</div>
          <div v-if="lead.assigned_users?.length" class="assignees-list">
            <div v-for="u in lead.assigned_users" :key="u.id" class="assignee-row">
              <div class="avatar-md">{{ u.first_name?.[0] }}{{ u.last_name?.[0] }}</div>
              <div>
                <div class="assignee-name">{{ u.first_name }} {{ u.last_name }}</div>
                <div class="assignee-email">{{ u.email }}</div>
              </div>
            </div>
          </div>
          <p v-else class="empty-text">Non assigné</p>
        </div>

        <!-- Files -->
        <div class="section-card">
          <div class="section-title-row">
            <span class="section-title">📎 Fichiers</span>
            <label class="btn-upload">
              + Ajouter
              <input type="file" multiple hidden @change="uploadFiles" />
            </label>
          </div>
          <div v-if="files.length" class="files-list">
            <div v-for="f in files" :key="f.id" class="file-row">
              <span class="file-icon">📄</span>
              <span class="file-name">{{ f.file_name }}</span>
              <a :href="f.file_url" target="_blank" class="file-download">⬇</a>
            </div>
          </div>
          <p v-else class="empty-text">Aucun fichier</p>
        </div>

      </div>

      <!-- RIGHT column ────────────────────────────────────────── -->
      <div class="right-col">

        <!-- Notes / Reminders tabs -->
        <div class="section-card tab-card">
          <div class="tabs">
            <button :class="{ active: activeTab === 'notes' }" @click="activeTab = 'notes'">💬 Notes</button>
            <button :class="{ active: activeTab === 'reminders' }" @click="activeTab = 'reminders'">⏰ Rappels</button>
            <button :class="{ active: activeTab === 'activity' }" @click="activeTab = 'activity'">📊 Activité</button>
          </div>

          <!-- Notes -->
          <div v-if="activeTab === 'notes'" class="tab-content">
            <div class="add-note">
              <textarea v-model="newNote" placeholder="Ajouter une note…" rows="3"></textarea>
              <button class="btn-primary" @click="addNote" :disabled="!newNote.trim()">Ajouter</button>
            </div>
            <div class="notes-list">
              <div v-for="note in notes" :key="note.id" class="note-item">
                <div class="note-header">
                  <span class="note-author">{{ note.author_name }}</span>
                  <span class="note-date">{{ formatDate(note.created_at) }}</span>
                </div>
                <p class="note-text">{{ note.note_text }}</p>
              </div>
              <p v-if="!notes.length" class="empty-text">Aucune note</p>
            </div>
          </div>

          <!-- Reminders -->
          <div v-if="activeTab === 'reminders'" class="tab-content">
            <div class="add-reminder">
              <input v-model="newReminder.text" placeholder="Rappel…" />
              <input v-model="newReminder.date" type="datetime-local" />
              <button class="btn-primary" @click="addReminder" :disabled="!newReminder.text || !newReminder.date">Ajouter</button>
            </div>
            <div class="reminders-list">
              <div v-for="r in reminders" :key="r.id" class="reminder-item" :class="{ done: r.is_done }">
                <input type="checkbox" :checked="r.is_done" @change="toggleReminder(r)" />
                <div class="reminder-body">
                  <span class="reminder-text">{{ r.reminder_text }}</span>
                  <span class="reminder-date">{{ formatDate(r.reminder_date) }}</span>
                </div>
              </div>
              <p v-if="!reminders.length" class="empty-text">Aucun rappel</p>
            </div>
          </div>

          <!-- Activity -->
          <div v-if="activeTab === 'activity'" class="tab-content">
            <div class="timeline">
              <div v-for="event in activity" :key="event.id" class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-body">
                  <div class="timeline-text">{{ event.activity_description }}</div>
                  <div class="timeline-date">{{ formatDate(event.created_at) }} · {{ event.user_name }}</div>
                </div>
              </div>
              <p v-if="!activity.length" class="empty-text">Aucune activité enregistrée</p>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- ── Edit Modal ─────────────────────────────────────────── -->
    <Teleport to="body">
      <div v-if="showEditModal" class="modal-backdrop" @click.self="showEditModal = false">
        <div class="modal">
          <div class="modal-header">
            <h3>Modifier le Lead</h3>
            <button class="modal-close" @click="showEditModal = false">✕</button>
          </div>
          <div class="modal-body">
            <div class="form-grid">
              <div class="form-group"><label>Prénom *</label><input v-model="editForm.lead_firstname" /></div>
              <div class="form-group"><label>Nom *</label><input v-model="editForm.lead_lastname" /></div>
              <div class="form-group"><label>Email</label><input v-model="editForm.lead_email" type="email" /></div>
              <div class="form-group"><label>Téléphone</label><input v-model="editForm.lead_phone" /></div>
              <div class="form-group"><label>Société</label><input v-model="editForm.lead_company_name" /></div>
              <div class="form-group"><label>Titre</label><input v-model="editForm.lead_title" /></div>
              <div class="form-group"><label>Source</label>
                <select v-model="editForm.lead_source">
                  <option value="">—</option>
                  <option>Google</option><option>Facebook</option><option>Email</option>
                  <option>Referral</option><option>Webform</option>
                </select>
              </div>
              <div class="form-group"><label>Statut</label>
                <select v-model="editForm.lead_status">
                  <option v-for="s in statuses" :key="s.id" :value="s.id">{{ s.leads_status_name }}</option>
                </select>
              </div>
              <div class="form-group"><label>Valeur (TND)</label><input v-model="editForm.lead_value" type="number" /></div>
              <div class="form-group"><label>Dernier contact</label><input v-model="editForm.lead_last_contacted" type="date" /></div>
              <div class="form-group full-width"><label>Description</label>
                <textarea v-model="editForm.lead_description" rows="3"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn-ghost" @click="showEditModal = false">Annuler</button>
            <button class="btn-primary" @click="saveLead" :disabled="saving">
              {{ saving ? 'Enregistrement…' : 'Modifier' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- ── Convert Modal ──────────────────────────────────────── -->
    <Teleport to="body">
      <div v-if="showConvertModal" class="modal-backdrop" @click.self="showConvertModal = false">
        <div class="modal modal-sm">
          <div class="modal-header">
            <h3>🔄 Convertir en Client</h3>
            <button class="modal-close" @click="showConvertModal = false">✕</button>
          </div>
          <div class="modal-body">
            <div class="convert-info">
              <p>Vous allez convertir <strong>{{ lead.lead_firstname }} {{ lead.lead_lastname }}</strong> en client.</p>
              <ul class="convert-steps">
                <li>✅ Création d'un compte client</li>
                <li>✅ Création d'un compte utilisateur (type: client)</li>
                <li>✅ Envoi des credentials par email</li>
                <li>✅ Accès au Client Portal</li>
              </ul>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn-ghost" @click="showConvertModal = false">Annuler</button>
            <button class="btn-convert" @click="convertToClient" :disabled="converting">
              {{ converting ? 'Conversion en cours…' : 'Confirmer la conversion' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- ── Success Toast ──────────────────────────────────────── -->
    <Teleport to="body">
      <Transition name="toast">
        <div v-if="toast" class="toast" :class="toast.type">{{ toast.message }}</div>
      </Transition>
    </Teleport>

  </div>

  <!-- Loading state -->
  <div v-else class="full-loader">
    <div class="spinner"></div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

const route  = useRoute()
const router = useRouter()

const leadId = route.params.id

/* ── State ───────────────────────────────────────────────────────── */
const lead     = ref<any>(null)
const statuses = ref<any[]>([])
const notes    = ref<any[]>([])
const reminders = ref<any[]>([])
const activity  = ref<any[]>([])
const files     = ref<any[]>([])

const saving    = ref(false)
const converting = ref(false)
const showEditModal    = ref(false)
const showConvertModal = ref(false)
const activeTab = ref<'notes' | 'reminders' | 'activity'>('notes')

const newNote = ref('')
const newReminder = ref({ text: '', date: '' })
const toast = ref<{ message: string; type: string } | null>(null)

const editForm = ref<any>({})

/* ── Fetch ───────────────────────────────────────────────────────── */
const fetchLead = async () => {
  try {
    const { data } = await axios.get(`/api/leads/${leadId}`)
    lead.value = data.data ?? data
  } catch (e) { console.error(e) }
}

const fetchStatuses = async () => {
  try {
    const { data } = await axios.get('/api/leads/statuses')
    statuses.value = data
  } catch (e) { console.error(e) }
}

const fetchNotes = async () => {
  try {
    const { data } = await axios.get(`/api/leads/${leadId}/notes`)
    notes.value = data.data ?? data
  } catch (e) { console.error(e) }
}

const fetchReminders = async () => {
  try {
    const { data } = await axios.get(`/api/leads/${leadId}/reminders`)
    reminders.value = data.data ?? data
  } catch (e) { console.error(e) }
}

const fetchActivity = async () => {
  try {
    const { data } = await axios.get(`/api/leads/${leadId}/activity`)
    activity.value = data.data ?? data
  } catch (e) { console.error(e) }
}

const fetchFiles = async () => {
  try {
    const { data } = await axios.get(`/api/leads/${leadId}/files`)
    files.value = data.data ?? data
  } catch (e) { console.error(e) }
}

/* ── Notes ───────────────────────────────────────────────────────── */
const addNote = async () => {
  try {
    await axios.post(`/api/leads/${leadId}/notes`, { note_text: newNote.value })
    newNote.value = ''
    fetchNotes()
    showToast('Note ajoutée', 'success')
  } catch (e) { console.error(e) }
}

/* ── Reminders ───────────────────────────────────────────────────── */
const addReminder = async () => {
  try {
    await axios.post(`/api/leads/${leadId}/reminders`, {
      reminder_text: newReminder.value.text,
      reminder_date: newReminder.value.date,
    })
    newReminder.value = { text: '', date: '' }
    fetchReminders()
    showToast('Rappel ajouté', 'success')
  } catch (e) { console.error(e) }
}

const toggleReminder = async (r: any) => {
  try {
    await axios.patch(`/api/leads/${leadId}/reminders/${r.id}`, { is_done: !r.is_done })
    r.is_done = !r.is_done
  } catch (e) { console.error(e) }
}

/* ── Files ───────────────────────────────────────────────────────── */
const uploadFiles = async (e: Event) => {
  const input = e.target as HTMLInputElement
  if (!input.files?.length) return
  const fd = new FormData()
  Array.from(input.files).forEach(f => fd.append('files[]', f))
  try {
    await axios.post(`/api/leads/${leadId}/files`, fd)
    fetchFiles()
    showToast('Fichiers uploadés', 'success')
  } catch (err) { console.error(err) }
}

/* ── Edit ────────────────────────────────────────────────────────── */
const openEditModal = () => {
  editForm.value = { ...lead.value }
  showEditModal.value = true
}

const saveLead = async () => {
  saving.value = true
  try {
    await axios.put(`/api/leads/${leadId}`, editForm.value)
    await fetchLead()
    showEditModal.value = false
    showToast('Lead modifié avec succès', 'success')
  } catch (e) { console.error(e) }
  finally { saving.value = false }
}

/* ── Convert ─────────────────────────────────────────────────────── */
const convertToClient = async () => {
  converting.value = true
  try {
    await axios.post(`/api/leads/${leadId}/convert`)
    showConvertModal.value = false
    await fetchLead()
    showToast('Lead converti en client avec succès !', 'success')
  } catch (e) {
    console.error(e)
    showToast('Erreur lors de la conversion', 'error')
  } finally {
    converting.value = false
  }
}

/* ── Helpers ─────────────────────────────────────────────────────── */
const initials = (l: any) =>
  `${l.lead_firstname?.[0] ?? ''}${l.lead_lastname?.[0] ?? ''}`.toUpperCase()

const statusLabel = (id: any) => statuses.value.find(s => s.id == id)?.leads_status_name ?? id ?? '—'

const statusStyle = (id: any) => {
  const s = statuses.value.find(s => s.id == id)
  const c = s?.leads_status_color ?? '#877474'
  return { background: c + '22', color: c, border: `1px solid ${c}55` }
}

const formatCurrency = (v: any) =>
  Number(v).toLocaleString('fr-TN', { style: 'currency', currency: 'TND', maximumFractionDigits: 0 })

const formatDate = (d: string) =>
  d ? new Date(d).toLocaleDateString('fr-FR', { day: '2-digit', month: 'short', year: 'numeric' }) : '—'

const showToast = (message: string, type = 'success') => {
  toast.value = { message, type }
  setTimeout(() => { toast.value = null }, 3500)
}

/* ── Init ────────────────────────────────────────────────────────── */
onMounted(async () => {
  await Promise.all([fetchLead(), fetchStatuses()])
  fetchNotes()
  fetchReminders()
  fetchActivity()
  fetchFiles()
})
</script>

<style scoped>
.lead-detail {
  display: flex;
  flex-direction: column;
  gap: 16px;
  font-family: 'DM Sans', 'Segoe UI', sans-serif;
}

/* ── Top bar ───────────────────────────────────────────────────── */
.top-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
}
.back-btn {
  background: none;
  border: 1px solid #e2e2dd;
  border-radius: 8px;
  padding: 7px 14px;
  font-size: 13px;
  cursor: pointer;
  transition: background 0.2s;
}
.back-btn:hover { background: #f0efeb; }
.top-actions { display: flex; align-items: center; gap: 10px; }

.btn-ghost {
  background: none;
  border: 1px solid #e2e2dd;
  border-radius: 8px;
  padding: 8px 16px;
  font-size: 13px;
  cursor: pointer;
}
.btn-ghost:hover { background: #f0efeb; }

.btn-convert {
  background: linear-gradient(135deg, #10b981, #059669);
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 8px 18px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
}
.btn-convert:hover { opacity: 0.88; }
.btn-convert:disabled { opacity: 0.5; cursor: not-allowed; }

.badge-converted {
  background: #d1fae5;
  color: #065f46;
  border: 1px solid #6ee7b7;
  border-radius: 20px;
  padding: 5px 14px;
  font-size: 12px;
  font-weight: 600;
}

/* ── Hero ──────────────────────────────────────────────────────── */
.hero-card {
  background: #fff;
  border: 1px solid #e2e2dd;
  border-radius: 14px;
  padding: 24px;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 24px;
  flex-wrap: wrap;
}
.hero-left { display: flex; align-items: flex-start; gap: 16px; }
.hero-avatar {
  width: 60px; height: 60px;
  border-radius: 50%;
  background: linear-gradient(135deg, #877474, #8f8b94);
  color: #fff;
  font-size: 20px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.hero-info h2 { margin: 0 0 4px; font-size: 20px; font-weight: 700; }
.hero-title { margin: 0 0 3px; color: #777; font-size: 13px; }
.hero-company { margin: 0 0 10px; color: #555; font-size: 13px; }
.hero-tags { display: flex; gap: 8px; flex-wrap: wrap; }
.badge-status, .badge-source, .badge-webform {
  border-radius: 20px;
  padding: 3px 10px;
  font-size: 11px;
  font-weight: 600;
}
.badge-source { background: #f0efeb; color: #555; }
.badge-webform { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }

.hero-right { display: flex; gap: 24px; flex-wrap: wrap; }
.hero-stat { display: flex; flex-direction: column; gap: 4px; }
.stat-label { font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: 0.04em; }
.stat-value { font-size: 15px; font-weight: 700; color: #333; }
.stat-value.green { color: #059669; }

/* ── Grid ──────────────────────────────────────────────────────── */
.detail-grid {
  display: grid;
  grid-template-columns: 1fr 1.2fr;
  gap: 16px;
  align-items: start;
}
@media (max-width: 900px) {
  .detail-grid { grid-template-columns: 1fr; }
}

.left-col, .right-col {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

/* ── Section cards ─────────────────────────────────────────────── */
.section-card {
  background: #fff;
  border: 1px solid #e2e2dd;
  border-radius: 12px;
  padding: 18px;
}
.section-title {
  font-size: 13px;
  font-weight: 700;
  color: #333;
  margin-bottom: 14px;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}
.section-title-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
}
.btn-upload {
  background: none;
  border: 1px solid #e2e2dd;
  border-radius: 6px;
  padding: 4px 10px;
  font-size: 12px;
  cursor: pointer;
}
.btn-upload:hover { background: #f0efeb; }

/* ── Info list ─────────────────────────────────────────────────── */
.info-list { display: flex; flex-direction: column; gap: 12px; }
.info-row { display: flex; align-items: flex-start; gap: 12px; }
.info-icon { font-size: 16px; flex-shrink: 0; margin-top: 1px; }
.info-label { font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: 0.04em; }
.info-val { font-size: 13px; color: #333; font-weight: 500; }
.info-link { font-size: 13px; color: #3b82f6; text-decoration: none; }

.description-text { font-size: 13px; color: #555; line-height: 1.6; margin: 0; }
.empty-text { font-size: 13px; color: #bbb; margin: 0; }

/* ── Assignees ─────────────────────────────────────────────────── */
.assignees-list { display: flex; flex-direction: column; gap: 10px; }
.assignee-row { display: flex; align-items: center; gap: 10px; }
.avatar-md {
  width: 34px; height: 34px;
  border-radius: 50%;
  background: linear-gradient(135deg, #877474, #8f8b94);
  color: #fff;
  font-size: 11px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.assignee-name { font-size: 13px; font-weight: 600; }
.assignee-email { font-size: 11px; color: #999; }

/* ── Files ─────────────────────────────────────────────────────── */
.files-list { display: flex; flex-direction: column; gap: 8px; }
.file-row { display: flex; align-items: center; gap: 8px; padding: 7px; background: #fafaf8; border-radius: 6px; }
.file-icon { font-size: 16px; }
.file-name { flex: 1; font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.file-download { font-size: 14px; color: #555; text-decoration: none; }

/* ── Tabs ──────────────────────────────────────────────────────── */
.tab-card { padding: 0; overflow: hidden; }
.tabs {
  display: flex;
  border-bottom: 1px solid #f0efeb;
}
.tabs button {
  flex: 1;
  background: none;
  border: none;
  padding: 13px;
  font-size: 13px;
  cursor: pointer;
  color: #888;
  border-bottom: 2px solid transparent;
  transition: all 0.2s;
}
.tabs button.active { color: #333; font-weight: 600; border-bottom-color: #877474; }
.tabs button:hover:not(.active) { background: #f7f7f5; }
.tab-content { padding: 16px; }

/* ── Notes ─────────────────────────────────────────────────────── */
.add-note {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-bottom: 16px;
}
.add-note textarea {
  border: 1px solid #e2e2dd;
  border-radius: 8px;
  padding: 10px;
  font-size: 13px;
  outline: none;
  resize: vertical;
  font-family: inherit;
  background: #fafaf8;
}
.add-note textarea:focus { border-color: #877474; background: #fff; }
.btn-primary {
  background: linear-gradient(135deg, #877474, #8f8b94);
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 8px 18px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  align-self: flex-end;
}
.btn-primary:hover { opacity: 0.88; }
.btn-primary:disabled { opacity: 0.4; cursor: not-allowed; }

.notes-list { display: flex; flex-direction: column; gap: 12px; }
.note-item { background: #f7f7f5; border-radius: 8px; padding: 12px; }
.note-header { display: flex; justify-content: space-between; margin-bottom: 6px; }
.note-author { font-size: 12px; font-weight: 600; color: #555; }
.note-date { font-size: 11px; color: #bbb; }
.note-text { margin: 0; font-size: 13px; color: #444; line-height: 1.5; }

/* ── Reminders ─────────────────────────────────────────────────── */
.add-reminder {
  display: flex;
  gap: 8px;
  margin-bottom: 16px;
  flex-wrap: wrap;
}
.add-reminder input {
  flex: 1;
  min-width: 120px;
  border: 1px solid #e2e2dd;
  border-radius: 8px;
  padding: 8px 12px;
  font-size: 13px;
  outline: none;
  background: #fafaf8;
}
.add-reminder input:focus { border-color: #877474; background: #fff; }

.reminders-list { display: flex; flex-direction: column; gap: 10px; }
.reminder-item { display: flex; align-items: flex-start; gap: 10px; }
.reminder-item.done .reminder-text { text-decoration: line-through; opacity: 0.5; }
.reminder-body { display: flex; flex-direction: column; gap: 2px; }
.reminder-text { font-size: 13px; color: #333; }
.reminder-date { font-size: 11px; color: #999; }

/* ── Timeline ──────────────────────────────────────────────────── */
.timeline { display: flex; flex-direction: column; gap: 14px; }
.timeline-item { display: flex; align-items: flex-start; gap: 12px; }
.timeline-dot {
  width: 10px; height: 10px;
  border-radius: 50%;
  background: #877474;
  flex-shrink: 0;
  margin-top: 3px;
}
.timeline-text { font-size: 13px; color: #333; }
.timeline-date { font-size: 11px; color: #999; margin-top: 2px; }

/* ── Modals ────────────────────────────────────────────────────── */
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
  max-width: 640px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 60px rgba(0,0,0,0.2);
}
.modal-sm { max-width: 440px; }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1px solid #f0efeb; }
.modal-header h3 { margin: 0; font-size: 16px; font-weight: 700; }
.modal-close { background: none; border: none; font-size: 18px; cursor: pointer; color: #999; }
.modal-body { padding: 24px; }
.modal-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 24px; border-top: 1px solid #f0efeb; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group.full-width { grid-column: 1 / -1; }
.form-group label { font-size: 12px; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 0.04em; }
.form-group input,
.form-group select,
.form-group textarea {
  border: 1px solid #e2e2dd; border-radius: 8px; padding: 9px 12px;
  font-size: 13px; outline: none; background: #fafaf8; font-family: inherit;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus { border-color: #877474; background: #fff; }
.form-group textarea { resize: vertical; }

/* ── Convert modal ─────────────────────────────────────────────── */
.convert-info p { margin: 0 0 14px; font-size: 14px; color: #333; }
.convert-steps { margin: 0; padding-left: 0; list-style: none; display: flex; flex-direction: column; gap: 8px; }
.convert-steps li { font-size: 13px; color: #555; }

/* ── Toast ─────────────────────────────────────────────────────── */
.toast {
  position: fixed;
  bottom: 24px;
  right: 24px;
  z-index: 9999;
  padding: 12px 20px;
  border-radius: 10px;
  font-size: 13px;
  font-weight: 600;
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}
.toast.success { background: #10b981; color: #fff; }
.toast.error   { background: #ef4444; color: #fff; }
.toast-enter-active, .toast-leave-active { transition: all 0.3s ease; }
.toast-enter-from, .toast-leave-to { opacity: 0; transform: translateY(16px); }

/* ── Loader ────────────────────────────────────────────────────── */
.full-loader {
  display: flex; align-items: center; justify-content: center; height: 300px;
}
.spinner {
  width: 36px; height: 36px;
  border: 3px solid #e2e2dd;
  border-top-color: #877474;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
</style>
