<template>
  <div class="page">

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card stat-card--purple">
        <div class="stat-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
        <div><div class="stat-number">{{ contracts.length }}</div><div class="stat-label">Total contrats</div></div>
      </div>
      <div class="stat-card stat-card--green">
        <div class="stat-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg></div>
        <div><div class="stat-number">{{ contracts.filter(c => c.doc_status === 'active').length }}</div><div class="stat-label">Actifs</div></div>
      </div>
      <div class="stat-card stat-card--gray">
        <div class="stat-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
        <div><div class="stat-number">{{ contracts.filter(c => c.doc_status === 'expired').length }}</div><div class="stat-label">Expirés</div></div>
      </div>
    </div>

    <!-- Header -->
    <div class="page-header">
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input v-model="searchQuery" type="text" placeholder="Rechercher un contrat..." />
      </div>
      <select v-model="statusFilter">
        <option value="">Tous les statuts</option>
        <option value="draft">Brouillon</option>
        <option value="active">Actif</option>
        <option value="expired">Expiré</option>
      </select>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="state-msg"><span class="spinner"></span> Chargement...</div>

    <!-- Table -->
    <div v-else class="table-container">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Valeur</th>
            <th>Date début</th>
            <th>Date fin</th>
            <th>Statut</th>
            <th>Signé</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="c in filteredContracts" :key="c.doc_id">
            <td class="td-id">#{{ c.doc_id }}</td>
            <td class="td-title">{{ c.doc_title ?? '—' }}</td>
            <td class="td-amount">{{ c.doc_value ? Number(c.doc_value).toLocaleString('fr-FR') + ' TND' : '—' }}</td>
            <td>{{ c.doc_date_start?.substring(0, 10) ?? '—' }}</td>
            <td>{{ c.doc_date_end?.substring(0, 10) ?? '—' }}</td>
            <td><span :class="['badge', 'badge--' + (c.doc_status ?? 'gray')]">{{ getStatusLabel(c.doc_status) }}</span></td>
            <td>
              <span :class="['badge', c.doc_signed_status === 'signed' ? 'badge--green' : 'badge--gray']">
                {{ c.doc_signed_status === 'signed' ? 'Signé' : 'En attente' }}
              </span>
            </td>
          </tr>
          <tr v-if="filteredContracts.length === 0">
            <td colspan="7" class="td-empty">Aucun contrat trouvé</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from '../../services/axios'

const contracts   = ref<any[]>([])
const searchQuery = ref('')
const statusFilter = ref('')
const loading     = ref(false)

const getStatusLabel = (s: string) => ({ draft: 'Brouillon', active: 'Actif', expired: 'Expiré', awaiting: 'En attente' }[s] ?? s ?? '—')

const filteredContracts = computed(() => {
  return contracts.value.filter(c => {
    const q = searchQuery.value.toLowerCase()
    const matchSearch = !q || c.doc_title?.toLowerCase().includes(q) || c.doc_id?.toString().includes(q)
    const matchStatus = !statusFilter.value || c.doc_status === statusFilter.value
    return matchSearch && matchStatus
  })
})

onMounted(async () => {
  loading.value = true
  try { const res = await axios.get('/contracts'); contracts.value = res.data }
  catch (e) { console.error(e) }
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
.stat-card--gray { background: #F1EFE8; border-color: #D3D1C7; }
.stat-card--gray .stat-icon { background: #888780; color: #fff; }
.stat-card--gray .stat-number { color: #444441; }
.stat-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.stat-number { font-size: 22px; font-weight: 500; }
.stat-label { font-size: 12px; color: #888; }
.page-header { display: flex; align-items: center; gap: 12px; margin-bottom: 1.25rem; flex-wrap: wrap; }
.search-box { position: relative; flex: 1; max-width: 340px; }
.search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; pointer-events: none; }
.search-box input { width: 100%; padding: 9px 14px 9px 36px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; background: #fff; }
.search-box input:focus { outline: none; border-color: #7F77DD; }
.page-header select { padding: 9px 12px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; background: #fff; cursor: pointer; }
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
.td-title { font-weight: 500; }
.td-amount { font-weight: 600; color: #534AB7; }
.td-empty { text-align: center; padding: 2rem; color: #bbb; }
.badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
.badge--green   { background: #E1F5EE; color: #085041; }
.badge--gray    { background: #F1EFE8; color: #444441; }
.badge--draft   { background: #F1EFE8; color: #444441; }
.badge--active  { background: #E1F5EE; color: #085041; }
.badge--expired { background: #FCEBEB; color: #A32D2D; }
.badge--awaiting { background: #FAEEDA; color: #633806; }
</style>