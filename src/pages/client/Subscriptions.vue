<!-- src/pages/client/Subscriptions.vue -->
<template>
  <div class="subscriptions-page">

    <div class="page-header">
      <div>
        <h1>Mes Abonnements</h1>
        <p>Gérez vos abonnements actifs</p>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">{{ subscriptions.length }}</div>
        <div class="stat-label">Total</div>
      </div>
      <div class="stat-card stat-card--green">
        <div class="stat-number">{{ subscriptions.filter(s => s.subscription_status === 'active').length }}</div>
        <div class="stat-label">Actifs</div>
      </div>
      <div class="stat-card stat-card--orange">
        <div class="stat-number">{{ subscriptions.filter(s => s.subscription_status === 'on_trial').length }}</div>
        <div class="stat-label">Essai</div>
      </div>
      <div class="stat-card stat-card--gray">
        <div class="stat-number">{{ subscriptions.filter(s => s.subscription_status === 'cancelled').length }}</div>
        <div class="stat-label">Annulés</div>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="state-msg">
      <span class="spinner"></span> Chargement...
    </div>

    <!-- Grid -->
    <div v-else class="subscriptions-grid">
      <div
        v-for="sub in subscriptions"
        :key="sub.subscription_id"
        class="sub-card"
        :class="{ 'sub-card--active': sub.subscription_status === 'active' }"
      >
        <div class="sub-header">
          <div>
            <h3>{{ sub.subscription_name || `Abonnement #${sub.subscription_id}` }}</h3>
            <p class="sub-date">Depuis le {{ sub.subscription_date ? sub.subscription_date.substring(0, 10) : '—' }}</p>
          </div>
          <span :class="['status-badge', sub.subscription_status]">
            {{ getStatusLabel(sub.subscription_status) }}
          </span>
        </div>

        <div class="sub-price">
          <span class="price-amount">{{ Number(sub.subscription_total).toLocaleString('fr-FR') }} TND</span>
          <span class="price-period">/ {{ getCycleLabel(sub.subscription_cycle) }}</span>
        </div>

        <div class="sub-details">
          <div class="detail-row" v-if="sub.subscription_next_billing_date">
            <span class="detail-label">Prochain paiement</span>
            <span class="detail-value due">{{ sub.subscription_next_billing_date.substring(0, 10) }}</span>
          </div>
          <div class="detail-row" v-if="sub.subscription_end_date">
            <span class="detail-label">Fin</span>
            <span class="detail-value">{{ sub.subscription_end_date.substring(0, 10) }}</span>
          </div>
        </div>

        <div class="sub-footer">
          <button @click="selectedSub = sub" class="btn btn-outline">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            Détails
          </button>
          <button
            v-if="sub.subscription_status === 'active'"
            @click="cancelSubscription(sub)"
            class="btn btn-danger"
            :disabled="cancelLoading === sub.subscription_id"
          >
            {{ cancelLoading === sub.subscription_id ? '...' : 'Annuler' }}
          </button>
        </div>
      </div>

      <div v-if="subscriptions.length === 0" class="no-data">
        Aucun abonnement trouvé
      </div>
    </div>

    <!-- Toast -->
    <div v-if="toast.show" :class="['toast', toast.type]">{{ toast.message }}</div>

    <!-- Modal -->
    <div v-if="selectedSub" class="modal-overlay" @click.self="selectedSub = null">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ selectedSub.subscription_name || `Abonnement #${selectedSub.subscription_id}` }}</h2>
          <button @click="selectedSub = null" class="close-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </button>
        </div>
        <div class="modal-body">
          <div class="modal-section">
            <div class="section-title">Informations</div>
            <div class="info-row">
              <span class="info-label">Statut</span>
              <span :class="['status-badge', selectedSub.subscription_status]">{{ getStatusLabel(selectedSub.subscription_status) }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Montant</span>
              <span class="info-value amount">{{ Number(selectedSub.subscription_total).toLocaleString('fr-FR') }} TND / {{ getCycleLabel(selectedSub.subscription_cycle) }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Début</span>
              <span class="info-value">{{ selectedSub.subscription_date?.substring(0, 10) ?? '—' }}</span>
            </div>
            <div class="info-row" v-if="selectedSub.subscription_next_billing_date">
              <span class="info-label">Prochain paiement</span>
              <span class="info-value due">{{ selectedSub.subscription_next_billing_date.substring(0, 10) }}</span>
            </div>
            <div class="info-row" v-if="selectedSub.subscription_end_date">
              <span class="info-label">Fin</span>
              <span class="info-value">{{ selectedSub.subscription_end_date.substring(0, 10) }}</span>
            </div>
          </div>
          <div class="modal-section" v-if="selectedSub.subscription_description">
            <div class="section-title">Description</div>
            <p class="notes-text">{{ selectedSub.subscription_description }}</p>
          </div>
        </div>
        <div class="modal-footer">
          <button v-if="selectedSub.subscription_status === 'active'" @click="cancelSubscription(selectedSub); selectedSub = null" class="btn btn-danger">Annuler l'abonnement</button>
          <button @click="selectedSub = null" class="btn btn-primary">Fermer</button>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../../stores/authStore'
import axios from 'axios'

const auth = useAuthStore()
const subscriptions = ref<any[]>([])
const loading       = ref(false)
const selectedSub   = ref<any>(null)
const cancelLoading = ref<number | null>(null)
const toast         = ref({ show: false, message: '', type: 'success' })

const showToast = (message: string, type: 'success' | 'error' = 'success') => {
  toast.value = { show: true, message, type }
  setTimeout(() => { toast.value.show = false }, 3000)
}

const getStatusLabel = (status: string) => {
  const labels: any = { active: 'Actif', on_trial: 'Essai', cancelled: 'Annulé', paused: 'Pausé' }
  return labels[status] || status
}

const getCycleLabel = (cycle: string) => {
  const labels: any = { monthly: 'mois', quarterly: 'trimestre', biannually: '6 mois', annually: 'an' }
  return labels[cycle] || cycle
}

onMounted(async () => {
  if (auth.token) axios.defaults.headers.common['Authorization'] = `Bearer ${auth.token}`
  loading.value = true
  try {
    const res = await axios.get('http://192.168.180.129:8000/api/client/subscriptions')
    subscriptions.value = res.data.data ?? res.data
  } catch (error: any) {
    console.error('Erreur chargement des abonnements:', error)
    showToast('Erreur lors du chargement', 'error')
  } finally {
    loading.value = false
  }
})

const cancelSubscription = async (sub: any) => {
  if (!confirm(`Annuler l'abonnement "${sub.subscription_name || '#' + sub.subscription_id}" ?`)) return
  cancelLoading.value = sub.subscription_id
  try {
    await axios.post(`http://192.168.180.129:8000/api/subscriptions/${sub.subscription_id}/cancel`)
    const idx = subscriptions.value.findIndex(s => s.subscription_id === sub.subscription_id)
    if (idx !== -1) subscriptions.value[idx].subscription_status = 'cancelled'
    showToast('Abonnement annulé')
  } catch {
    showToast('Erreur lors de l\'annulation', 'error')
  } finally {
    cancelLoading.value = null
  }
}
</script>

<style scoped>
* { box-sizing: border-box; }
.subscriptions-page { padding: 1.75rem 2rem; font-family: 'Segoe UI', system-ui, sans-serif; background: #f7f7f5; min-height: 100vh; }
.page-header { margin-bottom: 1.5rem; }
.page-header h1 { font-size: 22px; font-weight: 500; color: #1a1a1a; margin: 0 0 2px; }
.page-header p { font-size: 13px; color: #999; margin: 0; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 12px; margin-bottom: 1.5rem; }
.stat-card { background: #f1efe8; border-radius: 10px; padding: 14px 16px; text-align: center; border: 0.5px solid #e5e3db; }
.stat-card--green  { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--orange { background: #FAECE7; border-color: #F5C4B3; }
.stat-card--gray   { background: #F1EFE8; border-color: #D3D1C7; }
.stat-number { font-size: 20px; font-weight: 500; color: #1a1a1a; }
.stat-label { font-size: 12px; color: #888; margin-top: 2px; }
.state-msg { display: flex; align-items: center; gap: 8px; color: #888; font-size: 14px; padding: 2rem 0; }
.spinner { width: 16px; height: 16px; border: 2px solid #ddd; border-top-color: #534AB7; border-radius: 50%; animation: spin 0.7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.subscriptions-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
.sub-card { background: #fff; border-radius: 12px; border: 0.5px solid #e5e5e0; padding: 1.25rem; display: flex; flex-direction: column; gap: 12px; transition: transform 0.15s, box-shadow 0.15s; }
.sub-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.07); }
.sub-card--active { border-color: #9FE1CB; }
.sub-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
.sub-header h3 { margin: 0; font-size: 15px; font-weight: 500; color: #1a1a1a; }
.sub-date { color: #999; font-size: 12px; margin: 3px 0 0; }
.sub-price { display: flex; align-items: baseline; gap: 4px; padding: 10px 0; border-bottom: 0.5px solid #f1f1ee; }
.price-amount { font-size: 22px; font-weight: 600; color: #534AB7; }
.price-period { font-size: 13px; color: #999; }
.status-badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; white-space: nowrap; flex-shrink: 0; }
.status-badge.active    { background: #E1F5EE; color: #085041; }
.status-badge.on_trial  { background: #EEEDFE; color: #534AB7; }
.status-badge.cancelled { background: #F1EFE8; color: #444441; }
.status-badge.paused    { background: #FAECE7; color: #993C1D; }
.sub-details { display: flex; flex-direction: column; }
.detail-row { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 0.5px solid #f1f1ee; }
.detail-row:last-child { border-bottom: none; }
.detail-label { font-size: 12px; color: #999; }
.detail-value { font-size: 13px; color: #1a1a1a; font-weight: 500; }
.detail-value.due { color: #D85A30; }
.sub-footer { display: flex; gap: 8px; }
.btn { display: flex; align-items: center; justify-content: center; gap: 5px; padding: 8px 12px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; font-size: 12px; flex: 1; transition: opacity 0.15s, transform 0.15s; }
.btn:hover:not(:disabled) { transform: translateY(-1px); opacity: 0.9; }
.btn:disabled { opacity: 0.5; cursor: not-allowed; }
.btn-primary { background: #534AB7; color: white; }
.btn-outline { background: #EEEDFE; color: #534AB7; border: 0.5px solid #CECBF6; }
.btn-danger  { background: #FDE8E8; color: #991B1B; border: 0.5px solid #F5B3B3; }
.no-data { text-align: center; padding: 3rem; color: #bbb; font-size: 15px; grid-column: 1/-1; }
.toast { position: fixed; bottom: 24px; right: 24px; padding: 12px 20px; border-radius: 10px; font-size: 13px; font-weight: 500; box-shadow: 0 4px 16px rgba(0,0,0,0.12); z-index: 2000; animation: slideUp 0.3s ease; }
.toast.success { background: #E1F5EE; color: #085041; border: 0.5px solid #9FE1CB; }
.toast.error   { background: #FAECE7; color: #993C1D; border: 0.5px solid #F5C4B3; }
@keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.35); display: flex; align-items: center; justify-content: center; z-index: 1000; }
.modal-content { background: #fff; border-radius: 14px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto; border: 0.5px solid #e5e5e0; }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem; border-bottom: 0.5px solid #ededeb; }
.modal-header h2 { font-size: 16px; font-weight: 500; color: #1a1a1a; margin: 0; }
.close-btn { width: 32px; height: 32px; border-radius: 8px; border: 0.5px solid #e5e5e0; background: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #999; }
.close-btn:hover { background: #f1efe8; }
.modal-body { padding: 1.25rem 1.5rem; display: flex; flex-direction: column; gap: 1.25rem; }
.modal-section { display: flex; flex-direction: column; gap: 2px; }
.section-title { font-size: 11px; font-weight: 500; color: #999; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; }
.info-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 0.5px solid #f1f1ee; }
.info-row:last-child { border-bottom: none; }
.info-label { font-size: 13px; color: #888; }
.info-value { font-size: 13px; color: #1a1a1a; font-weight: 500; }
.info-value.amount { font-size: 15px; color: #534AB7; font-weight: 600; }
.info-value.due { color: #D85A30; }
.notes-text { font-size: 13px; color: #555; line-height: 1.6; margin: 0; }
.modal-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 1rem 1.5rem; border-top: 0.5px solid #ededeb; }
@media (max-width: 600px) { .subscriptions-page { padding: 1rem; } .subscriptions-grid { grid-template-columns: 1fr; } .stats-grid { grid-template-columns: repeat(2, 1fr); } }
</style>