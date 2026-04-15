<!-- src/pages/client/Payments.vue -->
<template>
  <div class="payments-page">

    <div class="page-header">
      <div>
        <h1>Mes Paiements</h1>
        <p>Historique de vos paiements</p>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">{{ payments.length }}</div>
        <div class="stat-label">Total</div>
      </div>
      <div class="stat-card stat-card--green">
        <div class="stat-number">{{ payments.filter(p => p.payment_status === 'completed').length }}</div>
        <div class="stat-label">Complétés</div>
      </div>
      <div class="stat-card stat-card--orange">
        <div class="stat-number">{{ payments.filter(p => p.payment_status === 'pending').length }}</div>
        <div class="stat-label">En attente</div>
      </div>
      <div class="stat-card stat-card--purple">
        <div class="stat-number">{{ totalAmount }}</div>
        <div class="stat-label">Total TND</div>
      </div>
    </div>

    <!-- Filtres -->
    <div class="filters-bar">
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input v-model="searchQuery" type="text" placeholder="Rechercher un paiement..." />
      </div>
      <select v-model="statusFilter">
        <option value="">Tous les paiements</option>
        <option value="completed">Complété</option>
        <option value="pending">En attente</option>
        <option value="failed">Échoué</option>
      </select>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="state-msg">
      <span class="spinner"></span> Chargement...
    </div>

    <!-- Table -->
    <div v-else class="table-wrapper">
      <table class="payments-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Date</th>
            <th>Montant</th>
            <th>Méthode</th>
            <th>Facture</th>
            <th>Statut</th>
            <th>Note</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="payment in filteredPayments" :key="payment.payment_id">
            <td class="id-col">{{ payment.payment_id }}</td>
            <td>{{ payment.payment_date ? payment.payment_date.substring(0, 10) : '—' }}</td>
            <td class="amount-col">{{ Number(payment.payment_amount).toLocaleString('fr-FR') }} TND</td>
            <td>{{ payment.payment_mode || '—' }}</td>
            <td>
              <span v-if="payment.payment_invoiceid" class="invoice-link">#{{ payment.payment_invoiceid }}</span>
              <span v-else>—</span>
            </td>
            <td>
              <span :class="['status-badge', payment.payment_status]">
                {{ getStatusLabel(payment.payment_status) }}
              </span>
            </td>
            <td class="note-col">{{ payment.payment_note || '—' }}</td>
          </tr>
          <tr v-if="filteredPayments.length === 0">
            <td colspan="7" class="no-data">Aucun paiement trouvé</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Toast -->
    <div v-if="toast.show" :class="['toast', toast.type]">{{ toast.message }}</div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '../../stores/authStore'
import axios from 'axios'

const auth = useAuthStore()
const payments     = ref<any[]>([])
const searchQuery  = ref('')
const statusFilter = ref('')
const loading      = ref(false)
const toast        = ref({ show: false, message: '', type: 'success' })

const showToast = (message: string, type: 'success' | 'error' = 'success') => {
  toast.value = { show: true, message, type }
  setTimeout(() => { toast.value.show = false }, 3000)
}

const getStatusLabel = (status: string) => {
  const labels: any = { completed: 'Complété', pending: 'En attente', failed: 'Échoué' }
  return labels[status] || status
}

const totalAmount = computed(() =>
  payments.value
    .filter(p => p.payment_status === 'completed')
    .reduce((sum, p) => sum + Number(p.payment_amount ?? 0), 0)
    .toLocaleString('fr-FR')
)

const filteredPayments = computed(() =>
  payments.value.filter(p => {
    const matchesSearch =
      p.payment_id?.toString().includes(searchQuery.value) ||
      p.payment_amount?.toString().includes(searchQuery.value) ||
      p.payment_invoiceid?.toString().includes(searchQuery.value)
    const matchesStatus = !statusFilter.value || p.payment_status === statusFilter.value
    return matchesSearch && matchesStatus
  })
)

onMounted(async () => {
  if (auth.token) axios.defaults.headers.common['Authorization'] = `Bearer ${auth.token}`
  loading.value = true
  try {
    const res = await axios.get('http://192.168.180.129:8000/api/client/payments')
    payments.value = res.data
  } catch (error: any) {
    console.error('Erreur chargement des paiements:', error)
    showToast('Erreur lors du chargement', 'error')
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
* { box-sizing: border-box; }
.payments-page { padding: 1.75rem 2rem; font-family: 'Segoe UI', system-ui, sans-serif; background: #f7f7f5; min-height: 100vh; }
.page-header { margin-bottom: 1.5rem; }
.page-header h1 { font-size: 22px; font-weight: 500; color: #1a1a1a; margin: 0 0 2px; }
.page-header p { font-size: 13px; color: #999; margin: 0; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 12px; margin-bottom: 1.5rem; }
.stat-card { background: #f1efe8; border-radius: 10px; padding: 14px 16px; text-align: center; border: 0.5px solid #e5e3db; }
.stat-card--green  { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--orange { background: #FAECE7; border-color: #F5C4B3; }
.stat-card--purple { background: #EEEDFE; border-color: #CECBF6; }
.stat-number { font-size: 20px; font-weight: 500; color: #1a1a1a; }
.stat-label { font-size: 12px; color: #888; margin-top: 2px; }
.filters-bar { display: flex; gap: 10px; margin-bottom: 1.25rem; flex-wrap: wrap; }
.search-box { position: relative; flex: 1; min-width: 200px; }
.search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; pointer-events: none; }
.search-box input { width: 100%; padding: 9px 14px 9px 36px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; background: #fff; }
.search-box input:focus { outline: none; border-color: #7F77DD; }
.filters-bar select { padding: 9px 12px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; background: #fff; cursor: pointer; }
.state-msg { display: flex; align-items: center; gap: 8px; color: #888; font-size: 14px; padding: 2rem 0; }
.spinner { width: 16px; height: 16px; border: 2px solid #ddd; border-top-color: #534AB7; border-radius: 50%; animation: spin 0.7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.table-wrapper { background: #fff; border-radius: 12px; border: 0.5px solid #e5e5e0; overflow: hidden; }
.payments-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.payments-table thead tr { background: #f7f7f5; border-bottom: 0.5px solid #e5e5e0; }
.payments-table th { padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 500; color: #999; text-transform: uppercase; letter-spacing: 0.04em; white-space: nowrap; }
.payments-table td { padding: 12px 16px; border-bottom: 0.5px solid #f1f1ee; color: #1a1a1a; vertical-align: middle; }
.payments-table tbody tr:last-child td { border-bottom: none; }
.payments-table tbody tr:hover { background: #fafafa; }
.id-col { color: #999; font-size: 12px; }
.amount-col { font-weight: 600; color: #534AB7; }
.invoice-link { background: #EEEDFE; color: #534AB7; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; }
.note-col { color: #888; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.status-badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; white-space: nowrap; }
.status-badge.completed { background: #E1F5EE; color: #085041; }
.status-badge.pending   { background: #FAECE7; color: #993C1D; }
.status-badge.failed    { background: #FDE8E8; color: #991B1B; }
.no-data { text-align: center; padding: 3rem; color: #bbb; font-size: 15px; }
.toast { position: fixed; bottom: 24px; right: 24px; padding: 12px 20px; border-radius: 10px; font-size: 13px; font-weight: 500; box-shadow: 0 4px 16px rgba(0,0,0,0.12); z-index: 2000; animation: slideUp 0.3s ease; }
.toast.success { background: #E1F5EE; color: #085041; border: 0.5px solid #9FE1CB; }
.toast.error   { background: #FAECE7; color: #993C1D; border: 0.5px solid #F5C4B3; }
@keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
@media (max-width: 768px) { .payments-page { padding: 1rem; } .table-wrapper { overflow-x: auto; } .stats-grid { grid-template-columns: repeat(2, 1fr); } }
</style>