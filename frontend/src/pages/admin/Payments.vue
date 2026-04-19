<template>
  <div class="page">

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card stat-card--purple">
        <div class="stat-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div>
        <div><div class="stat-number">{{ payments.length }}</div><div class="stat-label">Total paiements</div></div>
      </div>
      <div class="stat-card stat-card--green">
        <div class="stat-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        <div><div class="stat-number">{{ totalAmount }}</div><div class="stat-label">Total TND</div></div>
      </div>
    </div>

    <!-- Header -->
    <div class="page-header">
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input v-model="searchQuery" type="text" placeholder="Rechercher un paiement..." />
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="state-msg"><span class="spinner"></span> Chargement...</div>

    <!-- Table -->
    <div v-else class="table-container">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Montant</th>
            <th>Gateway</th>
            <th>Transaction</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in filteredPayments" :key="p.payment_id">
            <td class="td-id">#{{ p.payment_id }}</td>
            <td>{{ p.payment_date?.substring(0, 10) ?? '—' }}</td>
            <td class="td-amount">{{ Number(p.payment_amount).toLocaleString('fr-FR') }} TND</td>
            <td><span class="gateway-badge">{{ p.payment_gateway ?? '—' }}</span></td>
            <td class="td-mono">{{ p.payment_transaction_id ?? '—' }}</td>
            <td class="td-notes">{{ p.payment_notes ?? '—' }}</td>
          </tr>
          <tr v-if="filteredPayments.length === 0">
            <td colspan="6" class="td-empty">Aucun paiement trouvé</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from '../../services/axios'

const payments    = ref<any[]>([])
const searchQuery = ref('')
const loading     = ref(false)

const totalAmount = computed(() =>
  payments.value.reduce((s, p) => s + Number(p.payment_amount ?? 0), 0).toLocaleString('fr-FR')
)

const filteredPayments = computed(() => {
  if (!searchQuery.value) return payments.value
  const q = searchQuery.value.toLowerCase()
  return payments.value.filter(p =>
    p.payment_id?.toString().includes(q) ||
    p.payment_gateway?.toLowerCase().includes(q) ||
    p.payment_transaction_id?.toLowerCase().includes(q)
  )
})

onMounted(async () => {
  loading.value = true
  try {
    const res = await axios.get('/payments')
    payments.value = res.data
  } catch (e) { console.error(e) }
  finally { loading.value = false }
})
</script>

<style scoped>
* { box-sizing: border-box; }
.page { padding: 1.75rem 2rem; font-family: 'Segoe UI', system-ui, sans-serif; background: #f7f7f5; min-height: 100vh; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin-bottom: 1.5rem; }
.stat-card { border-radius: 12px; padding: 1rem 1.25rem; display: flex; align-items: center; gap: 14px; border: 0.5px solid transparent; }
.stat-card--purple { background: #EEEDFE; border-color: #CECBF6; }
.stat-card--purple .stat-icon { background: #534AB7; color: #fff; }
.stat-card--purple .stat-number { color: #3C3489; }
.stat-card--green { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--green .stat-icon { background: #1D9E75; color: #fff; }
.stat-card--green .stat-number { color: #085041; }
.stat-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.stat-number { font-size: 22px; font-weight: 500; }
.stat-label { font-size: 12px; color: #888; }
.page-header { margin-bottom: 1.25rem; }
.search-box { position: relative; max-width: 340px; }
.search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; pointer-events: none; }
.search-box input { width: 100%; padding: 9px 14px 9px 36px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; background: #fff; }
.search-box input:focus { outline: none; border-color: #7F77DD; }
.state-msg { display: flex; align-items: center; gap: 8px; color: #888; font-size: 14px; padding: 2rem 0; }
.spinner { width: 16px; height: 16px; border: 2px solid #ddd; border-top-color: #534AB7; border-radius: 50%; animation: spin 0.7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.table-container { background: #fff; border-radius: 12px; border: 0.5px solid #e5e5e0; overflow-x: auto; }
.table { width: 100%; border-collapse: collapse; font-size: 13px; }
.table th { padding: 11px 16px; text-align: left; font-size: 11px; font-weight: 500; color: #999; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 0.5px solid #ededeb; background: #fafaf8; }
.table td { padding: 13px 16px; border-bottom: 0.5px solid #f1f1ee; color: #1a1a1a; vertical-align: middle; }
.table tbody tr:last-child td { border-bottom: none; }
.table tbody tr:hover td { background: #fafaf8; }
.td-id { color: #999; }
.td-amount { font-weight: 600; color: #534AB7; }
.td-mono { font-family: monospace; font-size: 12px; color: #666; }
.td-notes { color: #888; max-width: 200px; }
.td-empty { text-align: center; padding: 2rem; color: #bbb; }
.gateway-badge { background: #EEEDFE; color: #534AB7; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
</style>