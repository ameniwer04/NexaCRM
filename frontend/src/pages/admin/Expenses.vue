<template>
  <div class="page">

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card stat-card--orange">
        <div class="stat-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <div><div class="stat-number">{{ expenses.length }}</div><div class="stat-label">Total dépenses</div></div>
      </div>
      <div class="stat-card stat-card--red">
        <div class="stat-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
        <div><div class="stat-number">{{ totalAmount }}</div><div class="stat-label">Total TND</div></div>
      </div>
      <div class="stat-card stat-card--green">
        <div class="stat-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg></div>
        <div><div class="stat-number">{{ expenses.filter(e => e.expense_billable === 'yes').length }}</div><div class="stat-label">Facturables</div></div>
      </div>
    </div>

    <!-- Header -->
    <div class="page-header">
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input v-model="searchQuery" type="text" placeholder="Rechercher une dépense..." />
      </div>
      <button @click="showModal = true" class="btn-primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Ajouter
      </button>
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
            <th>Description</th>
            <th>Facturable</th>
            <th>Statut</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="e in filteredExpenses" :key="e.expense_id">
            <td class="td-id">#{{ e.expense_id }}</td>
            <td>{{ e.expense_date?.substring(0, 10) ?? '—' }}</td>
            <td class="td-amount">{{ Number(e.expense_amount).toLocaleString('fr-FR') }} TND</td>
            <td>{{ e.expense_description ?? '—' }}</td>
            <td>
              <span :class="['badge', e.expense_billable === 'yes' ? 'badge--green' : 'badge--gray']">
                {{ e.expense_billable === 'yes' ? 'Oui' : 'Non' }}
              </span>
            </td>
            <td>
              <span :class="['badge', e.expense_billing_status === 'billed' ? 'badge--blue' : 'badge--gray']">
                {{ e.expense_billing_status ?? '—' }}
              </span>
            </td>
            <td>
              <button @click="deleteExpense(e.expense_id)" class="btn-icon btn-delete" title="Supprimer">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
              </button>
            </td>
          </tr>
          <tr v-if="filteredExpenses.length === 0">
            <td colspan="7" class="td-empty">Aucune dépense trouvée</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
      <div class="modal-content">
        <div class="modal-header">
          <h2>Ajouter une dépense</h2>
          <button @click="showModal = false" class="close-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </button>
        </div>
        <form @submit.prevent="saveExpense" class="modal-form">
          <div class="form-row">
            <div class="form-group">
              <label>Montant (TND) <span class="required">*</span></label>
              <input type="number" v-model="form.expense_amount" min="0" step="0.01" required />
            </div>
            <div class="form-group">
              <label>Date</label>
              <input type="date" v-model="form.expense_date" />
            </div>
          </div>
          <div class="form-group">
            <label>Description</label>
            <input type="text" v-model="form.expense_description" />
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Facturable</label>
              <select v-model="form.expense_billable">
                <option value="yes">Oui</option>
                <option value="no">Non</option>
              </select>
            </div>
            <div class="form-group">
              <label>Type</label>
              <input type="text" v-model="form.expense_type" placeholder="ex: transport" />
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" @click="showModal = false" class="btn-secondary">Annuler</button>
            <button type="submit" class="btn-primary" :disabled="saving">{{ saving ? 'Enregistrement...' : 'Enregistrer' }}</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from '../../services/axios'

const expenses    = ref<any[]>([])
const searchQuery = ref('')
const loading     = ref(false)
const saving      = ref(false)
const showModal   = ref(false)

const form = ref({ expense_amount: 0, expense_date: '', expense_description: '', expense_billable: 'no', expense_type: '' })

const totalAmount = computed(() =>
  expenses.value.reduce((s, e) => s + Number(e.expense_amount ?? 0), 0).toLocaleString('fr-FR')
)

const filteredExpenses = computed(() => {
  if (!searchQuery.value) return expenses.value
  const q = searchQuery.value.toLowerCase()
  return expenses.value.filter(e =>
    e.expense_id?.toString().includes(q) ||
    e.expense_description?.toLowerCase().includes(q)
  )
})

onMounted(async () => {
  loading.value = true
  try { const res = await axios.get('/expenses'); expenses.value = res.data }
  catch (e) { console.error(e) }
  finally { loading.value = false }
})

const saveExpense = async () => {
  saving.value = true
  try {
    const res = await axios.post('/expenses', form.value)
    expenses.value.unshift(res.data)
    showModal.value = false
    form.value = { expense_amount: 0, expense_date: '', expense_description: '', expense_billable: 'no', expense_type: '' }
  } catch { alert('Erreur lors de l\'enregistrement.') }
  finally { saving.value = false }
}

const deleteExpense = async (id: number) => {
  if (!confirm('Supprimer cette dépense ?')) return
  try { await axios.delete(`/expenses/${id}`); expenses.value = expenses.value.filter(e => e.expense_id !== id) }
  catch { alert('Erreur lors de la suppression.') }
}
</script>

<style scoped>
* { box-sizing: border-box; }
.page { padding: 1.75rem 2rem; font-family: 'Segoe UI', system-ui, sans-serif; background: #f7f7f5; min-height: 100vh; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin-bottom: 1.5rem; }
.stat-card { border-radius: 12px; padding: 1rem 1.25rem; display: flex; align-items: center; gap: 14px; border: 0.5px solid transparent; }
.stat-card--orange { background: #FAECE7; border-color: #F5C4B3; }
.stat-card--orange .stat-icon { background: #D85A30; color: #fff; }
.stat-card--orange .stat-number { color: #993C1D; }
.stat-card--red { background: #FCEBEB; border-color: #F7C1C1; }
.stat-card--red .stat-icon { background: #E24B4A; color: #fff; }
.stat-card--red .stat-number { color: #A32D2D; }
.stat-card--green { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--green .stat-icon { background: #1D9E75; color: #fff; }
.stat-card--green .stat-number { color: #085041; }
.stat-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.stat-number { font-size: 22px; font-weight: 500; }
.stat-label { font-size: 12px; color: #888; }
.page-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 1.25rem; }
.search-box { position: relative; flex: 1; max-width: 340px; }
.search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; pointer-events: none; }
.search-box input { width: 100%; padding: 9px 14px 9px 36px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; background: #fff; }
.search-box input:focus { outline: none; border-color: #7F77DD; }
.btn-primary { display: flex; align-items: center; gap: 6px; background: #534AB7; color: #fff; border: none; border-radius: 8px; padding: 9px 16px; font-size: 13px; font-weight: 500; cursor: pointer; transition: background 0.2s; }
.btn-primary:hover:not(:disabled) { background: #3C3489; }
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }
.btn-secondary { background: #f1efe8; color: #444; border: 0.5px solid #ddddd8; border-radius: 8px; padding: 9px 16px; font-size: 13px; font-weight: 500; cursor: pointer; }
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
.td-amount { font-weight: 600; color: #D85A30; }
.td-empty { text-align: center; padding: 2rem; color: #bbb; }
.badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
.badge--green { background: #E1F5EE; color: #085041; }
.badge--gray  { background: #F1EFE8; color: #444441; }
.badge--blue  { background: #E6F1FB; color: #0C447C; }
.btn-icon { width: 30px; height: 30px; border-radius: 6px; border: 0.5px solid #e5e5e0; background: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #666; transition: background 0.15s; }
.btn-delete:hover { background: #FAECE7; border-color: #F5C4B3; color: #D85A30; }
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.35); display: flex; align-items: center; justify-content: center; z-index: 1000; }
.modal-content { background: #fff; border-radius: 14px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto; border: 0.5px solid #e5e5e0; }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem; border-bottom: 0.5px solid #ededeb; }
.modal-header h2 { font-size: 16px; font-weight: 500; color: #1a1a1a; margin: 0; }
.close-btn { width: 32px; height: 32px; border-radius: 8px; border: 0.5px solid #e5e5e0; background: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #999; }
.close-btn:hover { background: #f1efe8; }
.modal-form { padding: 1.25rem 1.5rem; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
.form-group label { font-size: 13px; font-weight: 500; color: #444; }
.required { color: #D85A30; }
.form-group input, .form-group select { padding: 9px 12px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; color: #1a1a1a; background: #fff; transition: border-color 0.2s; }
.form-group input:focus, .form-group select:focus { outline: none; border-color: #7F77DD; }
.modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 1rem; padding-top: 1rem; border-top: 0.5px solid #ededeb; }
</style>
