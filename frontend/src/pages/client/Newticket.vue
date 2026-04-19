<!-- src/pages/client/Newticket.vue -->
<template>
  <div class="new-ticket-page">

    <div class="page-header">
      <div>
        <h1>Nouveau Ticket</h1>
        <p>Créez une demande de support</p>
      </div>
    </div>

    <div class="form-wrapper">
      <div class="form-card">

        <!-- Sujet -->
        <div class="form-group">
          <label>
            Sujet <span class="required">*</span>
          </label>
          <div class="input-with-ai">
            <input
              v-model="form.subject"
              type="text"
              placeholder="Décrivez brièvement votre problème..."
              :class="{ error: errors.subject }"
            />
            <button
              @click="suggestSubject"
              class="btn-ai"
              :disabled="aiLoading || !form.message.trim()"
              title="Générer un sujet avec l'IA"
            >
              <span v-if="aiLoading" class="spinner-sm-dark"></span>
              <span v-else>✨ IA</span>
            </button>
          </div>
          <p v-if="errors.subject" class="error-msg">{{ errors.subject }}</p>
          <p v-if="!form.message.trim()" class="hint-msg">💡 Écrivez votre message d'abord pour que l'IA suggère un sujet</p>
        </div>

        <!-- Département & Priorité -->
        <div class="form-row">
          <div class="form-group">
            <label>Département</label>
            <select v-model="form.department_id">
              <option value="">Sélectionner...</option>
              <option v-for="dept in departments" :key="dept.department_id" :value="dept.department_id">
                {{ dept.department_name }}
              </option>
            </select>
          </div>
          <div class="form-group">
            <label>Priorité</label>
            <select v-model="form.priority">
              <option value="low">Faible</option>
              <option value="medium">Moyenne</option>
              <option value="high">Haute</option>
              <option value="urgent">Urgente</option>
            </select>
          </div>
        </div>

        <!-- Service -->
        <div class="form-group">
          <label>Service concerné</label>
          <select v-model="form.service_id">
            <option value="">Sélectionner...</option>
            <option v-for="service in services" :key="service.service_id" :value="service.service_id">
              {{ service.service_name }}
            </option>
          </select>
        </div>

        <!-- Message -->
        <div class="form-group">
          <label>Message <span class="required">*</span></label>
          <textarea
            v-model="form.message"
            rows="6"
            placeholder="Décrivez votre problème en détail..."
            :class="{ error: errors.message }"
          ></textarea>
          <p v-if="errors.message" class="error-msg">{{ errors.message }}</p>
        </div>

        <!-- Actions -->
        <div class="form-actions">
          <button @click="$router.back()" class="btn btn-outline">Annuler</button>
          <button @click="submitTicket" class="btn btn-primary" :disabled="submitting">
            <svg v-if="!submitting" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="22" y1="2" x2="11" y2="13"/>
              <polygon points="22 2 15 22 11 13 2 9 22 2"/>
            </svg>
            <span class="spinner-sm" v-else></span>
            {{ submitting ? 'Envoi...' : 'Envoyer le ticket' }}
          </button>
        </div>

      </div>
    </div>

    <!-- Toast -->
    <div v-if="toast.show" :class="['toast', toast.type]">{{ toast.message }}</div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, reactive } from 'vue'
import { useAuthStore } from '../../stores/authStore'
import { useRouter } from 'vue-router'
import axios from 'axios'

const auth   = useAuthStore()
const router = useRouter()

const departments = ref<any[]>([])
const services    = ref<any[]>([])
const submitting  = ref(false)
const aiLoading   = ref(false)
const toast       = ref({ show: false, message: '', type: 'success' })

const form = reactive({
  subject: '',
  department_id: '',
  service_id: '',
  priority: 'medium',
  message: ''
})

const errors = reactive({ subject: '', message: '' })

const showToast = (message: string, type: 'success' | 'error' = 'success') => {
  toast.value = { show: true, message, type }
  setTimeout(() => { toast.value.show = false }, 3000)
}

const validate = () => {
  errors.subject = ''
  errors.message = ''
  let valid = true
  if (!form.subject.trim()) { errors.subject = 'Le sujet est obligatoire'; valid = false }
  if (!form.message.trim()) { errors.message = 'Le message est obligatoire'; valid = false }
  return valid
}

// ✨ AI Subject Suggestion
const suggestSubject = async () => {
  if (!form.message.trim()) return
  aiLoading.value = true
  try {
    const response = await fetch('https://api.anthropic.com/v1/messages', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        model: 'claude-sonnet-4-20250514',
        max_tokens: 100,
        messages: [{
          role: 'user',
          content: `Tu es un assistant de support client. Génère UN SEUL sujet court (max 8 mots) pour ce ticket de support. Réponds UNIQUEMENT avec le sujet, sans guillemets ni ponctuation finale.

Message du client: "${form.message}"`
        }]
      })
    })
    const data = await response.json()
    const suggested = data.content?.[0]?.text?.trim()
    if (suggested) {
      form.subject = suggested
      showToast('✨ Sujet généré par l\'IA')
    }
  } catch {
    showToast('Erreur IA, réessayez', 'error')
  } finally {
    aiLoading.value = false
  }
}

onMounted(async () => {
  if (auth.token) axios.defaults.headers.common['Authorization'] = `Bearer ${auth.token}`
  try {
    const [deptRes, svcRes] = await Promise.all([
      axios.get('http://192.168.153.128:8000/api/client/departments'),
      axios.get('http://192.168.153.128:8000/api/client/services')
    ])
    departments.value = deptRes.data
    services.value    = svcRes.data
  } catch {
    // pas bloquant
  }
})

const submitTicket = async () => {
  if (!validate()) return
  submitting.value = true
  try {
    await axios.post('http://192.168.153.128:8000/api/client/tickets', {
      ticket_subject:       form.subject,
      ticket_department_id: form.department_id || null,
      ticket_service_id:    form.service_id    || null,
      ticket_priority:      form.priority,
      ticket_message:       form.message
    })
    showToast('Ticket envoyé avec succès ✓')
    setTimeout(() => router.push('/client/tickets'), 1500)
  } catch {
    showToast('Erreur lors de l\'envoi du ticket', 'error')
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
* { box-sizing: border-box; }
.new-ticket-page { padding: 1.75rem 2rem; font-family: 'Segoe UI', system-ui, sans-serif; background: #f7f7f5; min-height: 100vh; }
.page-header { margin-bottom: 1.5rem; }
.page-header h1 { font-size: 22px; font-weight: 500; color: #1a1a1a; margin: 0 0 2px; }
.page-header p { font-size: 13px; color: #999; margin: 0; }
.form-wrapper { max-width: 640px; }
.form-card { background: #fff; border-radius: 14px; border: 0.5px solid #e5e5e0; padding: 1.75rem; display: flex; flex-direction: column; gap: 1.25rem; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group label { font-size: 13px; font-weight: 500; color: #333; }
.required { color: #993C1D; }

/* AI Input wrapper */
.input-with-ai { display: flex; gap: 8px; align-items: center; }
.input-with-ai input { flex: 1; }
.btn-ai {
  display: flex; align-items: center; gap: 5px;
  padding: 9px 14px;
  background: linear-gradient(135deg, #7F77DD, #534AB7);
  color: white; border: none; border-radius: 8px;
  font-size: 12px; font-weight: 600; cursor: pointer;
  white-space: nowrap; transition: all 0.2s;
  box-shadow: 0 2px 8px rgba(83,74,183,0.3);
}
.btn-ai:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(83,74,183,0.4); }
.btn-ai:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
.hint-msg { font-size: 11px; color: #aaa; margin: 0; }

.form-group input,
.form-group select,
.form-group textarea { padding: 9px 12px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; color: #1a1a1a; background: #fff; transition: border-color 0.2s; font-family: inherit; resize: vertical; }
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus { outline: none; border-color: #7F77DD; }
.form-group input.error,
.form-group textarea.error { border-color: #F5C4B3; }
.error-msg { font-size: 12px; color: #993C1D; margin: 0; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.form-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 8px; }
.btn { display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; font-size: 13px; transition: opacity 0.15s, transform 0.15s; }
.btn:hover:not(:disabled) { opacity: 0.9; transform: translateY(-1px); }
.btn:disabled { opacity: 0.6; cursor: not-allowed; }
.btn-primary { background: #534AB7; color: white; }
.btn-outline { background: #EEEDFE; color: #534AB7; border: 0.5px solid #CECBF6; }
.spinner-sm { width: 14px; height: 14px; border: 2px solid rgba(255,255,255,0.3); border-top-color: white; border-radius: 50%; animation: spin 0.7s linear infinite; display: inline-block; }
.spinner-sm-dark { width: 12px; height: 12px; border: 2px solid rgba(255,255,255,0.4); border-top-color: white; border-radius: 50%; animation: spin 0.7s linear infinite; display: inline-block; }
@keyframes spin { to { transform: rotate(360deg); } }
.toast { position: fixed; bottom: 24px; right: 24px; padding: 12px 20px; border-radius: 10px; font-size: 13px; font-weight: 500; box-shadow: 0 4px 16px rgba(0,0,0,0.12); z-index: 2000; animation: slideUp 0.3s ease; }
.toast.success { background: #E1F5EE; color: #085041; border: 0.5px solid #9FE1CB; }
.toast.error   { background: #FAECE7; color: #993C1D; border: 0.5px solid #F5C4B3; }
@keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
@media (max-width: 600px) { .new-ticket-page { padding: 1rem; } .form-row { grid-template-columns: 1fr; } .input-with-ai { flex-direction: column; } .btn-ai { width: 100%; justify-content: center; } }
</style>