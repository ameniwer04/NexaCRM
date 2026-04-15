<template>
  <div class="invoices-page">

    <!-- Stats Bar -->
    <div class="stats-grid">
      <div class="stat-card stat-card--purple">
        <div class="stat-card__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
            <polyline points="14 2 14 8 20 8"/>
          </svg>
        </div>
        <div class="stat-card__body">
          <div class="stat-card__number">{{ invoices.length }}</div>
          <div class="stat-card__label">Total factures</div>
        </div>
      </div>
      <div class="stat-card stat-card--green">
        <div class="stat-card__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
        </div>
        <div class="stat-card__body">
          <div class="stat-card__number">{{ paidInvoices }}</div>
          <div class="stat-card__label">Factures payées</div>
        </div>
      </div>
      <div class="stat-card stat-card--orange">
        <div class="stat-card__icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
        </div>
        <div class="stat-card__body">
          <div class="stat-card__number">{{ unpaidInvoices }}</div>
          <div class="stat-card__label">Factures impayées</div>
        </div>
      </div>
    </div>

    <!-- Header Actions -->
    <div class="page-header">
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" v-model="searchQuery" placeholder="Rechercher une facture..." />
      </div>
      <button @click="showAddModal = true" class="btn-primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Ajouter une facture
      </button>
    </div>

    <!-- Loading / Error -->
    <div v-if="loading" class="state-msg">
      <span class="spinner"></span> Chargement...
    </div>
    <div v-else-if="error" class="error-msg">{{ error }}</div>

    <!-- Table -->
    <div v-else class="table-container">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Montant</th>
            <th>Statut</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="invoice in filteredInvoices" :key="invoice.bill_invoiceid">
            <td class="td-id">#{{ invoice.bill_invoiceid }}</td>
            <td>{{ getClientName(invoice.bill_clientid) }}</td>
            <td class="td-amount">{{ Number(invoice.bill_final_amount).toLocaleString('fr-FR') }} TND</td>
            <td>
              <span :class="['status-badge', invoice.bill_status]">
                {{ statusLabel(invoice.bill_status) }}
              </span>
            </td>
            <td class="td-date">{{ invoice.bill_date ? invoice.bill_date.substring(0, 10) : '—' }}</td>
            <td>
              <div class="action-buttons">
                <button @click="editInvoice(invoice)" class="btn-icon btn-icon--edit" title="Modifier">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                  </svg>
                </button>
                <!-- ✅ Bouton Payer — uniquement si unpaid -->
                <button
                  v-if="invoice.bill_status === 'unpaid'"
                  @click="openPayModal(invoice)"
                  class="btn-icon btn-icon--pay"
                  title="Enregistrer un paiement"
                >
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                    <line x1="1" y1="10" x2="23" y2="10"/>
                  </svg>
                </button>
                <button @click="deleteInvoice(invoice.bill_invoiceid)" class="btn-icon btn-icon--delete" title="Supprimer">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    <path d="M10 11v6"/><path d="M14 11v6"/>
                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                  </svg>
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="filteredInvoices.length === 0">
            <td colspan="6" class="td-empty">Aucune facture trouvée</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ✅ Modal Paiement -->
    <div v-if="showPayModal" class="modal-overlay" @click.self="closePayModal">
      <div class="modal-content">
        <div class="modal-header">
          <h2>Enregistrer un paiement</h2>
          <button @click="closePayModal" class="close-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
          </button>
        </div>

        <div class="pay-invoice-info" v-if="payingInvoice">
          <span class="pay-invoice-label">Facture</span>
          <span class="pay-invoice-id">#{{ payingInvoice.bill_invoiceid }}</span>
          <span class="pay-invoice-sep">·</span>
          <span class="pay-invoice-client">{{ getClientName(payingInvoice.bill_clientid) }}</span>
          <span class="pay-invoice-sep">·</span>
          <span class="pay-invoice-amount">{{ Number(payingInvoice.bill_final_amount).toLocaleString('fr-FR') }} TND</span>
        </div>

        <form @submit.prevent="savePayment" class="modal-form">
          <div class="form-row">
            <div class="form-group">
              <label>Montant payé (TND) <span class="required">*</span></label>
              <input type="number" v-model="payForm.payment_amount" min="0" step="0.01" required />
            </div>
            <div class="form-group">
              <label>Date de paiement <span class="required">*</span></label>
              <input type="date" v-model="payForm.payment_date" required />
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Méthode de paiement</label>
              <select v-model="payForm.payment_gateway">
                <option value="cash">Espèces</option>
                <option value="virement">Virement bancaire</option>
                <option value="cheque">Chèque</option>
                <option value="carte">Carte bancaire</option>
                <option value="konnect">Konnect</option>
                <option value="flouci">Flouci</option>
                <option value="other">Autre</option>
              </select>
            </div>
            <div class="form-group">
              <label>N° Transaction</label>
              <input type="text" v-model="payForm.payment_transaction_id" placeholder="Référence / N° chèque..." />
            </div>
          </div>

          <div class="form-group">
            <label>Notes</label>
            <textarea v-model="payForm.payment_notes" rows="3" placeholder="Notes optionnelles..."></textarea>
          </div>

          <div class="modal-footer">
            <button type="button" @click="closePayModal" class="btn-secondary">Annuler</button>
            <button type="submit" class="btn-primary" :disabled="savingPay">
              <svg v-if="!savingPay" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                <line x1="1" y1="10" x2="23" y2="10"/>
              </svg>
              <span v-if="savingPay" class="spinner-sm"></span>
              {{ savingPay ? 'Enregistrement...' : 'Enregistrer le paiement' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Ajout/Modification Facture -->
    <div v-if="showAddModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ editingInvoice ? 'Modifier la facture' : 'Ajouter une facture' }}</h2>
          <button @click="closeModal" class="close-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
          </button>
        </div>

        <form @submit.prevent="saveInvoice" class="modal-form">
          <div class="form-row">
            <div class="form-group">
              <label>Client <span class="required">*</span></label>
              <select v-model="invoiceForm.bill_clientid" required>
                <option v-for="c in clients" :key="c.client_id" :value="c.client_id">
                  {{ c.client_company_name }}
                </option>
              </select>
            </div>
            <div class="form-group">
              <label>Montant (TND) <span class="required">*</span></label>
              <input type="number" v-model="invoiceForm.bill_final_amount" min="0" step="0.01" required />
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Statut</label>
              <select v-model="invoiceForm.bill_status">
                <option value="paid">Payée</option>
                <option value="unpaid">Impayée</option>
                <option value="draft">Brouillon</option>
              </select>
            </div>
            <div class="form-group">
              <label>Date</label>
              <input type="date" v-model="invoiceForm.bill_date" />
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" @click="closeModal" class="btn-secondary">Annuler</button>
            <button type="submit" class="btn-primary" :disabled="saving">
              {{ saving ? 'Enregistrement...' : 'Enregistrer' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Toast -->
    <div v-if="toast.show" :class="['toast', toast.type]">{{ toast.message }}</div>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from '../../services/axios'

interface Invoice {
  bill_invoiceid: number
  bill_clientid: number
  bill_final_amount: number
  bill_status: string
  bill_date: string
}

const invoices = ref<Invoice[]>([])
const clients  = ref<any[]>([])
const searchQuery    = ref('')
const showAddModal   = ref(false)
const showPayModal   = ref(false)
const editingInvoice = ref<Invoice | null>(null)
const payingInvoice  = ref<Invoice | null>(null)
const loading    = ref(false)
const saving     = ref(false)
const savingPay  = ref(false)
const error      = ref('')
const toast      = ref({ show: false, message: '', type: 'success' })

const showToast = (message: string, type: 'success' | 'error' = 'success') => {
  toast.value = { show: true, message, type }
  setTimeout(() => { toast.value.show = false }, 3000)
}

const emptyForm = () => ({
  bill_clientid: clients.value[0]?.client_id ?? null,
  bill_final_amount: 0,
  bill_status: 'unpaid',
  bill_date: ''
})

const emptyPayForm = () => ({
  payment_amount: 0,
  payment_date: new Date().toISOString().substring(0, 10),
  payment_gateway: 'virement',
  payment_transaction_id: '',
  payment_notes: ''
})

const invoiceForm = ref(emptyForm())
const payForm     = ref(emptyPayForm())

const paidInvoices   = computed(() => invoices.value.filter(i => i.bill_status === 'paid').length)
const unpaidInvoices = computed(() => invoices.value.filter(i => i.bill_status === 'unpaid').length)

const getClientName = (id: number) =>
  clients.value.find(c => c.client_id === id)?.client_company_name ?? `Client #${id}`

const statusLabel = (status: string) => {
  if (status === 'paid')   return 'Payée'
  if (status === 'unpaid') return 'Impayée'
  return 'Brouillon'
}

const filteredInvoices = computed(() => {
  if (!searchQuery.value) return invoices.value
  const q = searchQuery.value.toLowerCase()
  return invoices.value.filter(i => {
    const clientName = getClientName(i.bill_clientid).toLowerCase()
    return (
      clientName.includes(q) ||
      i.bill_invoiceid?.toString().includes(q) ||
      i.bill_status?.toLowerCase().includes(q)
    )
  })
})

const fetchInvoices = async () => {
  loading.value = true
  error.value = ''
  try {
    const [resInvoices, resClients] = await Promise.all([
      axios.get('http://192.168.180.129:8000/api/invoices'),
      axios.get('http://192.168.180.129:8000/api/clients')
    ])
    invoices.value = Array.isArray(resInvoices.data) ? resInvoices.data : (resInvoices.data?.data ?? [])
    clients.value  = Array.isArray(resClients.data)  ? resClients.data  : (resClients.data?.data  ?? [])
  } catch {
    error.value = 'Erreur lors du chargement des factures.'
  } finally {
    loading.value = false
  }
}

const saveInvoice = async () => {
  saving.value = true
  try {
    if (editingInvoice.value) {
      await axios.put(`/invoices/${editingInvoice.value.bill_invoiceid}`, invoiceForm.value)
    } else {
      await axios.post('/invoices', invoiceForm.value)
    }
    await fetchInvoices()
    closeModal()
    showToast('Facture enregistrée ✓')
  } catch {
    showToast('Erreur lors de l\'enregistrement', 'error')
  } finally {
    saving.value = false
  }
}

// ✅ Ouvrir modal paiement
const openPayModal = (invoice: Invoice) => {
  payingInvoice.value = invoice
  payForm.value = emptyPayForm()
  payForm.value.payment_amount = invoice.bill_final_amount
  showPayModal.value = true
}

const closePayModal = () => {
  showPayModal.value  = false
  payingInvoice.value = null
  payForm.value       = emptyPayForm()
}

// ✅ Enregistrer paiement → marquer facture paid
const savePayment = async () => {
  if (!payingInvoice.value) return
  savingPay.value = true
  try {
    // 1. Créer le paiement
    await axios.post('http://192.168.180.129:8000/api/payments', {
      payment_invoiceid:      payingInvoice.value.bill_invoiceid,
      payment_clientid:       payingInvoice.value.bill_clientid,
      payment_amount:         payForm.value.payment_amount,
      payment_date:           payForm.value.payment_date,
      payment_gateway:        payForm.value.payment_gateway,
      payment_transaction_id: payForm.value.payment_transaction_id,
      payment_notes:          payForm.value.payment_notes,
      payment_type:           'manual',
    })

    // 2. Marquer la facture comme payée
    await axios.put(`http://192.168.180.129:8000/api/invoices/${payingInvoice.value.bill_invoiceid}`, {
      bill_status: 'paid'
    })

    // 3. Update local
    const idx = invoices.value.findIndex(i => i.bill_invoiceid === payingInvoice.value!.bill_invoiceid)
    if (idx !== -1) invoices.value[idx].bill_status = 'paid'

    closePayModal()
    showToast('Paiement enregistré ✓')
  } catch {
    showToast('Erreur lors de l\'enregistrement du paiement', 'error')
  } finally {
    savingPay.value = false
  }
}

const editInvoice = (invoice: Invoice) => {
  editingInvoice.value = invoice
  invoiceForm.value = { ...invoice }
  showAddModal.value = true
}

const deleteInvoice = async (id: number) => {
  if (!confirm('Supprimer cette facture ?')) return
  try {
    await axios.delete(`/invoices/${id}`)
    await fetchInvoices()
    showToast('Facture supprimée')
  } catch {
    showToast('Erreur lors de la suppression', 'error')
  }
}

const closeModal = () => {
  showAddModal.value   = false
  editingInvoice.value = null
  invoiceForm.value    = emptyForm()
}

onMounted(fetchInvoices)
</script>

<style scoped>
* { box-sizing: border-box; }

.invoices-page {
  padding: 1.75rem 2rem;
  font-family: 'Segoe UI', system-ui, sans-serif;
  background: #f7f7f5;
  min-height: 100vh;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 12px;
  margin-bottom: 1.5rem;
}

.stat-card { border-radius: 12px; padding: 1rem 1.25rem; display: flex; align-items: center; gap: 14px; border: 0.5px solid transparent; transition: transform 0.15s ease; cursor: default; }
.stat-card:hover { transform: translateY(-2px); }
.stat-card--purple { background: #EEEDFE; border-color: #CECBF6; }
.stat-card--purple .stat-card__icon { background: #534AB7; color: #fff; }
.stat-card--purple .stat-card__number { color: #3C3489; }
.stat-card--green { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--green .stat-card__icon { background: #1D9E75; color: #fff; }
.stat-card--green .stat-card__number { color: #085041; }
.stat-card--orange { background: #FAECE7; border-color: #F5C4B3; }
.stat-card--orange .stat-card__icon { background: #D85A30; color: #fff; }
.stat-card--orange .stat-card__number { color: #993C1D; }
.stat-card__icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.stat-card__number { font-size: 22px; font-weight: 500; line-height: 1.2; }
.stat-card__label { font-size: 12px; color: #888; }

.page-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 1.25rem; }
.search-box { position: relative; flex: 1; max-width: 340px; }
.search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; pointer-events: none; }
.search-box input { width: 100%; padding: 9px 14px 9px 36px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; background: #fff; color: #1a1a1a; transition: border-color 0.2s; }
.search-box input:focus { outline: none; border-color: #7F77DD; }

.btn-primary { display: flex; align-items: center; gap: 6px; background: #534AB7; color: #fff; border: none; border-radius: 8px; padding: 9px 16px; font-size: 13px; font-weight: 500; cursor: pointer; transition: background 0.2s, transform 0.15s; white-space: nowrap; }
.btn-primary:hover:not(:disabled) { background: #3C3489; transform: translateY(-1px); }
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }
.btn-secondary { background: #f1efe8; color: #444; border: 0.5px solid #ddddd8; border-radius: 8px; padding: 9px 16px; font-size: 13px; font-weight: 500; cursor: pointer; transition: background 0.2s; }
.btn-secondary:hover { background: #e5e3db; }

.state-msg { display: flex; align-items: center; gap: 8px; color: #888; font-size: 14px; padding: 2rem 0; }
.spinner { width: 16px; height: 16px; border: 2px solid #ddd; border-top-color: #534AB7; border-radius: 50%; animation: spin 0.7s linear infinite; }
.spinner-sm { width: 13px; height: 13px; border: 2px solid rgba(255,255,255,0.3); border-top-color: white; border-radius: 50%; animation: spin 0.7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.error-msg { background: #FAECE7; border: 0.5px solid #F5C4B3; color: #993C1D; border-radius: 8px; padding: 12px 16px; font-size: 13px; }

.table-container { background: #fff; border-radius: 12px; border: 0.5px solid #e5e5e0; overflow-x: auto; }
.table { width: 100%; border-collapse: collapse; font-size: 13px; }
.table th { padding: 11px 16px; text-align: left; font-size: 11px; font-weight: 500; color: #999; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 0.5px solid #ededeb; background: #fafaf8; }
.table td { padding: 13px 16px; border-bottom: 0.5px solid #f1f1ee; color: #1a1a1a; vertical-align: middle; }
.table tbody tr:last-child td { border-bottom: none; }
.table tbody tr:hover td { background: #fafaf8; }
.td-id { color: #999; font-variant-numeric: tabular-nums; }
.td-amount { font-weight: 500; font-variant-numeric: tabular-nums; }
.td-date { color: #666; }
.td-empty { text-align: center; padding: 2rem; color: #bbb; }

.status-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
.status-badge.paid   { background: #E1F5EE; color: #085041; }
.status-badge.unpaid { background: #FAECE7; color: #993C1D; }
.status-badge.draft  { background: #F1EFE8; color: #444441; }

.action-buttons { display: flex; gap: 6px; }
.btn-icon { width: 30px; height: 30px; border-radius: 6px; border: 0.5px solid #e5e5e0; background: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background 0.15s, border-color 0.15s; color: #666; }
.btn-icon--edit:hover   { background: #EEEDFE; border-color: #CECBF6; color: #534AB7; }
.btn-icon--pay:hover    { background: #E1F5EE; border-color: #9FE1CB; color: #085041; }
.btn-icon--delete:hover { background: #FAECE7; border-color: #F5C4B3; color: #D85A30; }

/* ✅ Pay invoice info bar */
.pay-invoice-info { display: flex; align-items: center; gap: 8px; padding: 10px 1.5rem; background: #EEEDFE; border-bottom: 0.5px solid #CECBF6; font-size: 13px; flex-wrap: wrap; }
.pay-invoice-label { color: #999; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; }
.pay-invoice-id { font-weight: 600; color: #534AB7; }
.pay-invoice-sep { color: #ccc; }
.pay-invoice-client { color: #1a1a1a; font-weight: 500; }
.pay-invoice-amount { color: #534AB7; font-weight: 600; }

.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.35); display: flex; align-items: center; justify-content: center; z-index: 1000; animation: fadeIn 0.2s ease; }
.modal-content { background: #fff; border-radius: 14px; width: 90%; max-width: 560px; max-height: 90vh; overflow-y: auto; border: 0.5px solid #e5e5e0; }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem; border-bottom: 0.5px solid #ededeb; }
.modal-header h2 { font-size: 16px; font-weight: 500; color: #1a1a1a; margin: 0; }
.close-btn { width: 32px; height: 32px; border-radius: 8px; border: 0.5px solid #e5e5e0; background: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #999; transition: background 0.15s, color 0.15s; }
.close-btn:hover { background: #f1efe8; color: #1a1a1a; }
.modal-form { padding: 1.25rem 1.5rem; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 4px; }
.form-group label { font-size: 13px; font-weight: 500; color: #444; }
.required { color: #D85A30; }
.form-group input,
.form-group select,
.form-group textarea { padding: 9px 12px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; color: #1a1a1a; background: #fff; transition: border-color 0.2s; font-family: inherit; resize: vertical; }
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus { outline: none; border-color: #7F77DD; }
.modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 1.25rem; padding-top: 1.25rem; border-top: 0.5px solid #ededeb; }

/* Toast */
.toast { position: fixed; bottom: 24px; right: 24px; padding: 12px 20px; border-radius: 10px; font-size: 13px; font-weight: 500; box-shadow: 0 4px 16px rgba(0,0,0,0.12); z-index: 2000; animation: slideUp 0.3s ease; }
.toast.success { background: #E1F5EE; color: #085041; border: 0.5px solid #9FE1CB; }
.toast.error   { background: #FAECE7; color: #993C1D; border: 0.5px solid #F5C4B3; }
@keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

@media (max-width: 600px) {
  .invoices-page { padding: 1rem; }
  .page-header { flex-direction: column; align-items: stretch; }
  .search-box { max-width: 100%; }
  .form-row { grid-template-columns: 1fr; }
  .stats-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>