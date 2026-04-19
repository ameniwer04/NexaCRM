<!-- src/pages/client/Contracts.vue -->
<template>
  <div class="contracts-page">

    <div class="page-header">
      <div>
        <h1>Mes Contrats</h1>
        <p>Consultez et signez vos contrats</p>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">{{ contracts.length }}</div>
        <div class="stat-label">Total</div>
      </div>
      <div class="stat-card stat-card--green">
        <div class="stat-number">{{ contracts.filter(c => c.contract_status === 'accepted').length }}</div>
        <div class="stat-label">Signés</div>
      </div>
      <div class="stat-card stat-card--orange">
        <div class="stat-number">{{ contracts.filter(c => c.contract_status === 'sent').length }}</div>
        <div class="stat-label">En attente</div>
      </div>
      <div class="stat-card stat-card--red">
        <div class="stat-number">{{ contracts.filter(c => c.contract_status === 'declined').length }}</div>
        <div class="stat-label">Refusés</div>
      </div>
    </div>

    <!-- Filtres -->
    <div class="filters-bar">
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input v-model="searchQuery" type="text" placeholder="Rechercher un contrat..." />
      </div>
      <select v-model="statusFilter">
        <option value="">Tous les contrats</option>
        <option value="draft">Brouillon</option>
        <option value="sent">Envoyé</option>
        <option value="accepted">Signé</option>
        <option value="declined">Refusé</option>
      </select>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="state-msg">
      <span class="spinner"></span> Chargement...
    </div>

    <!-- Grid -->
    <div v-else class="contracts-grid">
      <div
        v-for="contract in filteredContracts"
        :key="contract.contract_id"
        class="contract-card"
      >
        <div class="card-header">
          <div>
            <h3>{{ contract.contract_subject || `Contrat #${contract.contract_id}` }}</h3>
            <p class="card-date">📅 {{ contract.contract_start_date ? contract.contract_start_date.substring(0, 10) : '—' }}</p>
          </div>
          <span :class="['status-badge', contract.contract_status]">
            {{ getStatusLabel(contract.contract_status) }}
          </span>
        </div>

        <div class="card-details">
          <div class="detail-row" v-if="contract.contract_end_date">
            <span class="detail-label">Fin du contrat</span>
            <span class="detail-value due">{{ contract.contract_end_date.substring(0, 10) }}</span>
          </div>
          <div class="detail-row" v-if="contract.contract_value">
            <span class="detail-label">Valeur</span>
            <span class="detail-value amount">{{ Number(contract.contract_value).toLocaleString('fr-FR') }} TND</span>
          </div>
          <div class="detail-row" v-if="contract.contract_type">
            <span class="detail-label">Type</span>
            <span class="detail-value">{{ contract.contract_type }}</span>
          </div>
        </div>

        <div class="card-footer">
          <button @click="selectedContract = contract" class="btn btn-outline">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            Voir
          </button>
          <button @click="downloadPDF(contract)" class="btn btn-pdf" :disabled="pdfLoading === contract.contract_id">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            {{ pdfLoading === contract.contract_id ? '...' : 'PDF' }}
          </button>
          <button
            v-if="contract.contract_status === 'sent'"
            @click="signContract(contract)"
            class="btn btn-success"
            :disabled="signLoading === contract.contract_id"
          >
            ✍️ {{ signLoading === contract.contract_id ? '...' : 'Signer' }}
          </button>
        </div>
      </div>

      <div v-if="filteredContracts.length === 0" class="no-data">
        Aucun contrat trouvé
      </div>
    </div>

    <!-- Toast -->
    <div v-if="toast.show" :class="['toast', toast.type]">{{ toast.message }}</div>

    <!-- Modal -->
    <div v-if="selectedContract" class="modal-overlay" @click.self="selectedContract = null">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ selectedContract.contract_subject || `Contrat #${selectedContract.contract_id}` }}</h2>
          <button @click="selectedContract = null" class="close-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </button>
        </div>
        <div class="modal-body">
          <div class="modal-section">
            <div class="section-title">Informations</div>
            <div class="info-row">
              <span class="info-label">Statut</span>
              <span :class="['status-badge', selectedContract.contract_status]">{{ getStatusLabel(selectedContract.contract_status) }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Début</span>
              <span class="info-value">{{ selectedContract.contract_start_date?.substring(0, 10) ?? '—' }}</span>
            </div>
            <div class="info-row" v-if="selectedContract.contract_end_date">
              <span class="info-label">Fin</span>
              <span class="info-value due">{{ selectedContract.contract_end_date.substring(0, 10) }}</span>
            </div>
            <div class="info-row" v-if="selectedContract.contract_value">
              <span class="info-label">Valeur</span>
              <span class="info-value amount">{{ Number(selectedContract.contract_value).toLocaleString('fr-FR') }} TND</span>
            </div>
            <div class="info-row" v-if="selectedContract.contract_type">
              <span class="info-label">Type</span>
              <span class="info-value">{{ selectedContract.contract_type }}</span>
            </div>
          </div>
          <div class="modal-section" v-if="selectedContract.contract_description">
            <div class="section-title">Description</div>
            <p class="notes-text">{{ selectedContract.contract_description }}</p>
          </div>
        </div>
        <div class="modal-footer">
          <button @click="downloadPDF(selectedContract)" class="btn btn-pdf">📄 PDF</button>
          <button v-if="selectedContract.contract_status === 'sent'" @click="signContract(selectedContract); selectedContract = null" class="btn btn-success">✍️ Signer</button>
          <button @click="selectedContract = null" class="btn btn-primary">Fermer</button>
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
const contracts      = ref<any[]>([])
const searchQuery    = ref('')
const statusFilter   = ref('')
const loading        = ref(false)
const selectedContract = ref<any>(null)
const pdfLoading     = ref<number | null>(null)
const signLoading    = ref<number | null>(null)
const toast          = ref({ show: false, message: '', type: 'success' })

const showToast = (message: string, type: 'success' | 'error' = 'success') => {
  toast.value = { show: true, message, type }
  setTimeout(() => { toast.value.show = false }, 3000)
}

const getStatusLabel = (status: string) => {
  const labels: any = { draft: 'Brouillon', sent: 'En attente', accepted: 'Signé', declined: 'Refusé' }
  return labels[status] || status
}

const filteredContracts = computed(() =>
  contracts.value.filter(c => {
    const matchesSearch = c.contract_id?.toString().includes(searchQuery.value) || c.contract_subject?.toLowerCase().includes(searchQuery.value.toLowerCase())
    const matchesStatus = !statusFilter.value || c.contract_status === statusFilter.value
    return matchesSearch && matchesStatus
  })
)

onMounted(async () => {
  if (auth.token) axios.defaults.headers.common['Authorization'] = `Bearer ${auth.token}`
  loading.value = true
  try {
    const res = await axios.get('http://192.168.153.128:8000/api/client/contracts')
    contracts.value = res.data
  } catch (error: any) {
    console.error('Erreur chargement des contrats:', error)
    showToast('Erreur lors du chargement', 'error')
  } finally {
    loading.value = false
  }
})

const downloadPDF = async (contract: any) => {
  pdfLoading.value = contract.contract_id
  try {
    const res = await axios.get(`http://192.168.153.128:8000/api/contracts/${contract.contract_id}/pdf`, { responseType: 'blob' })
    const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/pdf' }))
    const link = document.createElement('a')
    link.href = url
    link.setAttribute('download', `contrat-${contract.contract_id}.pdf`)
    document.body.appendChild(link)
    link.click()
    link.remove()
    window.URL.revokeObjectURL(url)
    showToast(`Contrat #${contract.contract_id} téléchargé`)
  } catch {
    showToast('Erreur téléchargement PDF', 'error')
  } finally {
    pdfLoading.value = null
  }
}

const signContract = async (contract: any) => {
  if (!confirm(`Signer le contrat "${contract.contract_subject || '#' + contract.contract_id}" ?`)) return
  signLoading.value = contract.contract_id
  try {
    await axios.post(`http://192.168.153.128:8000/api/contracts/${contract.contract_id}/sign`)
    const idx = contracts.value.findIndex(c => c.contract_id === contract.contract_id)
    if (idx !== -1) contracts.value[idx].contract_status = 'accepted'
    showToast(`Contrat signé avec succès ✓`)
  } catch {
    showToast('Erreur lors de la signature', 'error')
  } finally {
    signLoading.value = null
  }
}
</script>

<style scoped>
* { box-sizing: border-box; }
.contracts-page { padding: 1.75rem 2rem; font-family: 'Segoe UI', system-ui, sans-serif; background: #f7f7f5; min-height: 100vh; }
.page-header { margin-bottom: 1.5rem; }
.page-header h1 { font-size: 22px; font-weight: 500; color: #1a1a1a; margin: 0 0 2px; }
.page-header p { font-size: 13px; color: #999; margin: 0; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 12px; margin-bottom: 1.5rem; }
.stat-card { background: #f1efe8; border-radius: 10px; padding: 14px 16px; text-align: center; border: 0.5px solid #e5e3db; }
.stat-card--green  { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--orange { background: #FAECE7; border-color: #F5C4B3; }
.stat-card--red    { background: #FDE8E8; border-color: #F5B3B3; }
.stat-number { font-size: 20px; font-weight: 500; color: #1a1a1a; }
.stat-label { font-size: 12px; color: #888; margin-top: 2px; }
.filters-bar { display: flex; gap: 10px; margin-bottom: 1.25rem; flex-wrap: wrap; }
.search-box { position: relative; flex: 1; min-width: 200px; }
.search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; pointer-events: none; }
.search-box input { width: 100%; padding: 9px 14px 9px 36px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; background: #fff; color: #1a1a1a; }
.search-box input:focus { outline: none; border-color: #7F77DD; }
.filters-bar select { padding: 9px 12px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; background: #fff; color: #1a1a1a; cursor: pointer; }
.state-msg { display: flex; align-items: center; gap: 8px; color: #888; font-size: 14px; padding: 2rem 0; }
.spinner { width: 16px; height: 16px; border: 2px solid #ddd; border-top-color: #534AB7; border-radius: 50%; animation: spin 0.7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.contracts-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
.contract-card { background: #fff; border-radius: 12px; border: 0.5px solid #e5e5e0; padding: 1.25rem; display: flex; flex-direction: column; gap: 12px; transition: transform 0.15s, box-shadow 0.15s; }
.contract-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.07); }
.card-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
.card-header h3 { margin: 0; font-size: 15px; font-weight: 500; color: #1a1a1a; }
.card-date { color: #999; font-size: 12px; margin: 3px 0 0; }
.status-badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; white-space: nowrap; flex-shrink: 0; }
.status-badge.draft    { background: #F1EFE8; color: #444441; }
.status-badge.sent     { background: #EEEDFE; color: #534AB7; }
.status-badge.accepted { background: #E1F5EE; color: #085041; }
.status-badge.declined { background: #FDE8E8; color: #991B1B; }
.card-details { display: flex; flex-direction: column; }
.detail-row { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 0.5px solid #f1f1ee; }
.detail-row:last-child { border-bottom: none; }
.detail-label { font-size: 12px; color: #999; }
.detail-value { font-size: 13px; color: #1a1a1a; font-weight: 500; }
.detail-value.amount { font-size: 15px; color: #534AB7; font-weight: 600; }
.detail-value.due { color: #D85A30; }
.card-footer { display: flex; gap: 8px; }
.btn { display: flex; align-items: center; justify-content: center; gap: 5px; padding: 8px 12px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; font-size: 12px; flex: 1; transition: opacity 0.15s, transform 0.15s; }
.btn:hover:not(:disabled) { transform: translateY(-1px); opacity: 0.9; }
.btn:disabled { opacity: 0.5; cursor: not-allowed; }
.btn-primary { background: #534AB7; color: white; }
.btn-outline { background: #EEEDFE; color: #534AB7; border: 0.5px solid #CECBF6; }
.btn-pdf     { background: #FAECE7; color: #993C1D; border: 0.5px solid #F5C4B3; }
.btn-success { background: #E1F5EE; color: #085041; border: 0.5px solid #9FE1CB; }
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
.info-value.amount { font-size: 16px; color: #534AB7; font-weight: 600; }
.info-value.due { color: #D85A30; }
.notes-text { font-size: 13px; color: #555; line-height: 1.6; margin: 0; }
.modal-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 1rem 1.5rem; border-top: 0.5px solid #ededeb; flex-wrap: wrap; }
@media (max-width: 600px) { .contracts-page { padding: 1rem; } .contracts-grid { grid-template-columns: 1fr; } .stats-grid { grid-template-columns: repeat(2, 1fr); } }
</style>