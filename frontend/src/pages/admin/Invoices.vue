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
            <th>QR</th> <!-- ✅ New Column -->
            <th>Client</th>
            <th>Montant</th>
            <th>Statut</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="invoice in filteredInvoices" :key="invoice.bill_invoiceid">
            <!-- ID -->
            <td class="td-id">#{{ invoice.bill_invoiceid }}</td>

            <!-- QR Code Section -->
            <td class="td-qr">
              <div class="qr-container">
                <div class="qr-wrapper" v-html="invoice.qr_code_svg"></div>
                
                <!-- Modal popup on hover -->
                <div class="qr-fixed-modal">
                  <div class="modal-content">
                    <h3>Détails de la Facture</h3>
                    <div class="modal-body">
                      <div class="qr-large-box" v-html="invoice.qr_code_svg"></div>
                      <div class="invoice-info">
                        <p><strong>ID:</strong> #{{ invoice.bill_invoiceid }}</p>
                        <p><strong>Client:</strong> {{ getClientName(invoice.bill_clientid) }}</p>
                        <p><strong>Montant:</strong> {{ Number(invoice.bill_final_amount).toLocaleString('fr-FR') }} TND</p>
                        <p><strong>Date:</strong> {{ invoice.bill_date ? invoice.bill_date.substring(0, 10) : '—' }}</p>
                        <span class="scan-hint">📷 Scannez للتثبت</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </td>

            <!-- Client -->
            <td>{{ getClientName(invoice.bill_clientid) }}</td>

            <!-- Montant -->
            <td class="td-amount">
              {{ Number(invoice.bill_final_amount).toLocaleString('fr-FR') }} TND
            </td>

            <!-- Statut -->
            <td>
              <span :class="['status-badge', invoice.bill_status]">
                {{ statusLabel(invoice.bill_status) }}
              </span>
            </td>

            <!-- Date -->
            <td class="td-date">
              {{ invoice.bill_date ? invoice.bill_date.substring(0, 10) : '—' }}
            </td>

            <!-- Actions -->
            <td>
              <div class="action-buttons">
                <button @click="editInvoice(invoice)" class="btn-icon btn-icon--edit" title="Modifier">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                  </svg>
                </button>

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

          <!-- Empty State -->
          <tr v-if="filteredInvoices.length === 0">
            <td colspan="7" class="td-empty">Aucune facture trouvée</td>
          </tr>
        </tbody>

      </table>
    </div>

    <!-- Modal Paiement -->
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

        <!-- ✅ QR Preview in Payment Modal -->
        <div class="pay-invoice-info" v-if="payingInvoice">
          <div class="pay-qr-preview" v-html="payingInvoice.qr_code_svg"></div>
          <div class="pay-text-info">
            <span class="pay-invoice-label">Facture</span>
            <span class="pay-invoice-id">#{{ payingInvoice.bill_invoiceid }}</span>
            <span class="pay-invoice-sep">·</span>
            <span class="pay-invoice-client">{{ getClientName(payingInvoice.bill_clientid) }}</span>
            <div class="pay-invoice-amount">{{ Number(payingInvoice.bill_final_amount).toLocaleString('fr-FR') }} TND</div>
          </div>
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
          <!-- ✅ Show QR Preview when editing -->
          <div v-if="editingInvoice" class="edit-qr-preview">
             <div class="qr-box" v-html="editingInvoice.qr_code_svg"></div>
             <p>Aperçu du QR Code</p>
          </div>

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
  qr_code_svg?: string // ✅ New Field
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
  bill_date: new Date().toISOString().substring(0, 10)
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
      axios.get('http://192.168.153.128:8000/api/invoices'),
      axios.get('http://192.168.153.128:8000/api/clients')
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

const openPayModal = (invoice: Invoice) => {
  payingInvoice.value = invoice
  payForm.value = emptyPayForm()
  payForm.value.payment_amount = invoice.bill_final_amount
  showPayModal.value = true
}

const closePayModal = () => {
  showPayModal.value  = false
  payingInvoice.value = null
  payForm.value        = emptyPayForm()
}

const savePayment = async () => {
  if (!payingInvoice.value) return
  savingPay.value = true
  try {
    await axios.post('http://192.168.153.128:8000/api/payments', {
      payment_invoiceid:      payingInvoice.value.bill_invoiceid,
      payment_clientid:        payingInvoice.value.bill_clientid,
      payment_amount:          payForm.value.payment_amount,
      payment_date:            payForm.value.payment_date,
      payment_gateway:         payForm.value.payment_gateway,
      payment_transaction_id: payForm.value.payment_transaction_id,
      payment_notes:          payForm.value.payment_notes,
      payment_type:            'manual',
    })

    await axios.put(`http://192.168.153.128:8000/api/invoices/${payingInvoice.value.bill_invoiceid}`, {
      bill_status: 'paid'
    })

    await fetchInvoices()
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

/* Stats */
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin-bottom: 1.5rem; }
.stat-card { border-radius: 12px; padding: 1rem 1.25rem; display: flex; align-items: center; gap: 14px; border: 0.5px solid transparent; transition: transform 0.15s ease; }
.stat-card--purple { background: #EEEDFE; border-color: #CECBF6; }
.stat-card--green { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--orange { background: #FAECE7; border-color: #F5C4B3; }
.stat-card__icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
.stat-card__number { font-size: 22px; font-weight: 500; }
.stat-card__label { font-size: 12px; color: #888; }

/* Table & QR */
.td-qr { width: 60px; text-align: center; }
.qr-wrapper :deep(svg) {
    width: 35px;
    height: 35px;
    background: white;
    padding: 2px;
    border-radius: 4px;
    border: 1px solid #eee;
}

/* Payment QR Preview */
.pay-invoice-info { display: flex; align-items: center; gap: 15px; padding: 1.25rem; background: #EEEDFE; border-bottom: 0.5px solid #CECBF6; }
.pay-qr-preview :deep(svg) { width: 60px; height: 60px; background: white; padding: 4px; border-radius: 8px; }
.pay-invoice-amount { font-size: 18px; font-weight: 700; color: #534AB7; margin-top: 4px; }

/* Edit QR Preview */
.edit-qr-preview { text-align: center; margin-bottom: 20px; padding: 15px; background: #fafaf8; border-radius: 10px; border: 1px dashed #ddd; }
.edit-qr-preview .qr-box :deep(svg) { width: 100px; height: 100px; margin: 0 auto; }
.edit-qr-preview p { font-size: 11px; color: #999; margin-top: 8px; text-transform: uppercase; }

/* Header & Search */
.page-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 1.25rem; }
.search-box { position: relative; flex: 1; max-width: 340px; }
.search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; }
.search-box input { width: 100%; padding: 9px 14px 9px 36px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; }

/* Buttons */
.btn-primary { display: flex; align-items: center; gap: 6px; background: #534AB7; color: #fff; border: none; border-radius: 8px; padding: 9px 16px; cursor: pointer; }
.btn-secondary { background: #f1efe8; color: #444; border: 0.5px solid #ddddd8; border-radius: 8px; padding: 9px 16px; cursor: pointer; }

/* Modal */
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.35); display: flex; align-items: center; justify-content: center; z-index: 1000; }
.modal-content { background: #fff; border-radius: 14px; width: 90%; max-width: 560px; max-height: 90vh; overflow-y: auto; }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 1.25rem 1.5rem; border-bottom: 0.5px solid #ededeb; }
.modal-form { padding: 1.25rem 1.5rem; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group input, select, textarea { padding: 9px 12px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; }

/* Badges */
.status-badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
.status-badge.paid { background: #E1F5EE; color: #085041; }
.status-badge.unpaid { background: #FAECE7; color: #993C1D; }

/* Table UI */
.table-container { background: #fff; border-radius: 12px; border: 0.5px solid #e5e5e0; overflow: hidden; }
.table { width: 100%; border-collapse: collapse; font-size: 13px; }
.table th { padding: 12px 16px; text-align: left; background: #fafaf8; color: #999; font-size: 11px; text-transform: uppercase; }
.table td { padding: 12px 16px; border-bottom: 0.5px solid #f1f1ee; }

.action-buttons { display: flex; gap: 6px; }
.btn-icon { width: 30px; height: 30px; border-radius: 6px; border: 1px solid #eee; background: white; cursor: pointer; display: flex; align-items: center; justify-content: center; }

/* Toast */
.toast { position: fixed; bottom: 24px; right: 24px; padding: 12px 20px; border-radius: 10px; z-index: 2000; }
.toast.success { background: #E1F5EE; color: #085041; border: 0.5px solid #9FE1CB; }
<style scoped>
.qr-container {
    position: relative;
    cursor: zoom-in;
    display: inline-block;
}

.qr-wrapper {
    width: 35px;
    height: 35px;
}

/* التنسيق للـ SVG اللي يجي من الباكند */
.qr-wrapper :deep(svg), .qr-large :deep(svg) {
    width: 100% !important;
    height: 100% !important;
}

<style scoped>
.qr-container {
    position: relative;
    display: inline-block;
}

.qr-wrapper {
    width: 35px;
    height: 35px;
    cursor: pointer;
    border: 1px solid #eee;
    padding: 2px;
    border-radius: 4px;
}

.qr-wrapper :deep(svg) {
    width: 100% !important;
    height: 100% !important;
}

/* النافذة تولي Fixed يعني تظهر في وسط الشاشة بالنسبة للمتصفح مش للجدول */
.qr-fixed-modal {
    display: none;
    position: fixed; /* تخرج من سياق الجدول */
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%); /* تجيبها في الوسط بالضبط */
    z-index: 9999; /* تطلع فوق كل شيء */
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    border: 1px solid #ddd;
    width: 350px;
}

.qr-container:hover .qr-fixed-modal {
    display: block;
    animation: zoomIn 0.2s ease-out;
}

.modal-content h3 {
    margin-top: 0;
    font-size: 16px;
    color: #333;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
    text-align: center;
}

.modal-body {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    margin-top: 15px;
}

.qr-large-box {
    width: 180px;
    height: 180px;
    background: #f9f9f9;
    padding: 10px;
    border-radius: 10px;
}

.qr-large-box :deep(svg) {
    width: 100% !important;
    height: 100% !important;
}

.invoice-info {
    width: 100%;
    text-align: left;
    font-size: 13px;
    color: #555;
}

.invoice-info p {
    margin: 5px 0;
}

.scan-hint {
    display: block;
    text-align: center;
    margin-top: 10px;
    font-weight: bold;
    color: #2ecc71;
}

@keyframes zoomIn {
    from { opacity: 0; transform: translate(-50%, -50%) scale(0.8); }
    to { opacity: 1; transform: translate(-50%, -50%) scale(1); }
}
</style>