<!-- src/pages/client/Invoices.vue -->
<template>
  <div class="invoices-page">

    <!-- Header -->
    <div class="page-header">
      <div>
        <h1>Mes Factures</h1>
        <p>Suivez et téléchargez vos factures</p>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">{{ invoices.length }}</div>
        <div class="stat-label">Total</div>
      </div>
      <div class="stat-card stat-card--green">
        <div class="stat-number">{{ invoices.filter(i => i.bill_status === 'paid').length }}</div>
        <div class="stat-label">Payées</div>
      </div>
      <div class="stat-card stat-card--orange">
        <div class="stat-number">{{ invoices.filter(i => i.bill_status === 'unpaid').length }}</div>
        <div class="stat-label">Impayées</div>
      </div>
      <div class="stat-card stat-card--gray">
        <div class="stat-number">{{ invoices.filter(i => i.bill_status === 'draft').length }}</div>
        <div class="stat-label">Brouillons</div>
      </div>
      <div class="stat-card stat-card--purple">
        <div class="stat-number">{{ totalAmount }}</div>
        <div class="stat-label">Total TND</div>
      </div>
    </div>

    <!-- Filtres -->
    <div class="filters-bar">
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input v-model="searchQuery" type="text" placeholder="Rechercher une facture..." />
      </div>
      <select v-model="statusFilter">
        <option value="">Toutes les factures</option>
        <option value="paid">Payée</option>
        <option value="unpaid">Impayée</option>
        <option value="draft">Brouillon</option>
      </select>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="state-msg">
      <span class="spinner"></span> Chargement...
    </div>

    <!-- Invoices Grid -->
    <div v-else class="invoices-grid">
      <div
        v-for="invoice in filteredInvoices"
        :key="invoice.bill_invoiceid"
        class="invoice-card"
      >
        <div class="invoice-header">
          <div>
            <h3>Facture #{{ invoice.bill_invoiceid }}</h3>
            <p class="invoice-date">📅 {{ invoice.bill_date ? invoice.bill_date.substring(0, 10) : '—' }}</p>
          </div>
          <span :class="['status-badge', invoice.bill_status]">
            {{ getStatusLabel(invoice.bill_status) }}
          </span>
        </div>

        <div class="invoice-details">
          <div class="detail-row">
            <span class="detail-label">Montant</span>
            <span class="detail-value amount">{{ Number(invoice.bill_final_amount).toLocaleString('fr-FR') }} TND</span>
          </div>
          <div class="detail-row" v-if="invoice.bill_due_date">
            <span class="detail-label">Échéance</span>
            <span class="detail-value due">{{ invoice.bill_due_date.substring(0, 10) }}</span>
          </div>
          <div class="detail-row" v-if="Number(invoice.bill_subtotal) > 0">
            <span class="detail-label">Sous-total</span>
            <span class="detail-value">{{ Number(invoice.bill_subtotal).toLocaleString('fr-FR') }} TND</span>
          </div>
          <div class="detail-row" v-if="Number(invoice.bill_tax_total_amount) > 0">
            <span class="detail-label">Taxe</span>
            <span class="detail-value">{{ Number(invoice.bill_tax_total_amount).toLocaleString('fr-FR') }} TND</span>
          </div>
          <div class="detail-row" v-if="Number(invoice.bill_discount_amount) > 0">
            <span class="detail-label">Remise</span>
            <span class="detail-value discount">-{{ Number(invoice.bill_discount_amount).toLocaleString('fr-FR') }} TND</span>
          </div>
        </div>

        <div class="invoice-footer">
          <!-- Détails -->
          <button @click="selectedInvoice = invoice" class="btn btn-outline">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
            </svg>
            Détails
          </button>

          <!-- Télécharger PDF -->
          <button @click="downloadPDF(invoice)" class="btn btn-pdf" :disabled="pdfLoading === invoice.bill_invoiceid">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
              <polyline points="7 10 12 15 17 10"/>
              <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            {{ pdfLoading === invoice.bill_invoiceid ? '...' : 'PDF' }}
          </button>

          <!-- Payer (uniquement si impayée) -->
          <button
            v-if="invoice.bill_status === 'unpaid'"
            @click="payInvoice(invoice)"
            class="btn btn-success"
            :disabled="payLoading === invoice.bill_invoiceid"
          >
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
              <line x1="1" y1="10" x2="23" y2="10"/>
            </svg>
            {{ payLoading === invoice.bill_invoiceid ? '...' : 'Payer' }}
          </button>
        </div>
      </div>

      <div v-if="filteredInvoices.length === 0" class="no-invoices">
        Aucune facture trouvée
      </div>
    </div>

    <!-- Toast notification -->
    <div v-if="toast.show" :class="['toast', toast.type]">
      {{ toast.message }}
    </div>

    <!-- Modal Détails -->
    <div v-if="selectedInvoice" class="modal-overlay" @click.self="selectedInvoice = null">
      <div class="modal-content">
        <div class="modal-header">
          <h2>Facture #{{ selectedInvoice.bill_invoiceid }}</h2>
          <button @click="selectedInvoice = null" class="close-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
          </button>
        </div>

        <div class="modal-body">
          <div class="modal-section">
            <div class="section-title">Informations générales</div>
            <div class="info-row">
              <span class="info-label">Statut</span>
              <span :class="['status-badge', selectedInvoice.bill_status]">{{ getStatusLabel(selectedInvoice.bill_status) }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Date</span>
              <span class="info-value">{{ selectedInvoice.bill_date?.substring(0, 10) ?? '—' }}</span>
            </div>
            <div class="info-row" v-if="selectedInvoice.bill_due_date">
              <span class="info-label">Échéance</span>
              <span class="info-value due">{{ selectedInvoice.bill_due_date.substring(0, 10) }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Type</span>
              <span class="info-value">{{ selectedInvoice.bill_invoice_type ?? '—' }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Récurrent</span>
              <span class="info-value">{{ selectedInvoice.bill_recurring === 'yes' ? 'Oui' : 'Non' }}</span>
            </div>
          </div>

          <div class="modal-section">
            <div class="section-title">Montants</div>
            <div class="info-row" v-if="Number(selectedInvoice.bill_subtotal) > 0">
              <span class="info-label">Sous-total</span>
              <span class="info-value">{{ Number(selectedInvoice.bill_subtotal).toLocaleString('fr-FR') }} TND</span>
            </div>
            <div class="info-row" v-if="Number(selectedInvoice.bill_discount_amount) > 0">
              <span class="info-label">Remise</span>
              <span class="info-value discount">-{{ Number(selectedInvoice.bill_discount_amount).toLocaleString('fr-FR') }} TND</span>
            </div>
            <div class="info-row" v-if="Number(selectedInvoice.bill_tax_total_amount) > 0">
              <span class="info-label">Taxe ({{ selectedInvoice.bill_tax_total_percentage }}%)</span>
              <span class="info-value">{{ Number(selectedInvoice.bill_tax_total_amount).toLocaleString('fr-FR') }} TND</span>
            </div>
            <div class="info-row info-row--total">
              <span class="info-label">Total final</span>
              <span class="info-value amount">{{ Number(selectedInvoice.bill_final_amount).toLocaleString('fr-FR') }} TND</span>
            </div>
          </div>

          <div class="modal-section" v-if="selectedInvoice.bill_notes">
            <div class="section-title">Notes</div>
            <p class="notes-text">{{ selectedInvoice.bill_notes }}</p>
          </div>

          <div class="modal-section" v-if="selectedInvoice.bill_terms">
            <div class="section-title">Conditions</div>
            <p class="notes-text">{{ selectedInvoice.bill_terms }}</p>
          </div>
        </div>

        <div class="modal-footer">
          <button @click="downloadPDF(selectedInvoice)" class="btn btn-pdf">
            📄 Télécharger PDF
          </button>
          <button
            v-if="selectedInvoice.bill_status === 'unpaid'"
            @click="payInvoice(selectedInvoice); selectedInvoice = null"
            class="btn btn-success"
          >
            💳 Payer maintenant
          </button>
          <button @click="selectedInvoice = null" class="btn btn-primary">
            Fermer
          </button>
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

const invoices       = ref<any[]>([])
const searchQuery    = ref('')
const statusFilter   = ref('')
const loading        = ref(false)
const selectedInvoice = ref<any>(null)
const pdfLoading     = ref<number | null>(null)
const payLoading     = ref<number | null>(null)

const toast = ref({ show: false, message: '', type: 'success' })

const showToast = (message: string, type: 'success' | 'error' = 'success') => {
  toast.value = { show: true, message, type }
  setTimeout(() => { toast.value.show = false }, 3000)
}

const getStatusLabel = (status: string) => {
  const labels: any = { paid: 'Payée', unpaid: 'Impayée', draft: 'Brouillon' }
  return labels[status] || status
}

const totalAmount = computed(() =>
  invoices.value
    .reduce((sum, i) => sum + Number(i.bill_final_amount ?? 0), 0)
    .toLocaleString('fr-FR')
)

const filteredInvoices = computed(() => {
  return invoices.value.filter(invoice => {
    const matchesSearch =
      invoice.bill_invoiceid?.toString().includes(searchQuery.value) ||
      invoice.bill_final_amount?.toString().includes(searchQuery.value)
    const matchesStatus = !statusFilter.value || invoice.bill_status === statusFilter.value
    return matchesSearch && matchesStatus
  })
})

onMounted(async () => {
  if (auth.token) axios.defaults.headers.common['Authorization'] = `Bearer ${auth.token}`
  loading.value = true
  try {
    const res = await axios.get('http://192.168.180.129:8000/api/client/invoices')
    invoices.value = res.data.data || []
  } catch (error: any) {
    console.error('Erreur chargement des factures:', error)
    showToast('Erreur lors du chargement des factures', 'error')
  } finally {
    loading.value = false
  }
})

// ─── Télécharger PDF ──────────────────────────────────────────────────────────
const downloadPDF = async (invoice: any) => {
  pdfLoading.value = invoice.bill_invoiceid
  try {
    const res = await axios.get(
      `http://192.168.180.129:8000/api/invoices/${invoice.bill_invoiceid}/pdf`,
      { responseType: 'blob' }
    )
    const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/pdf' }))
    const link = document.createElement('a')
    link.href = url
    link.setAttribute('download', `facture-${invoice.bill_invoiceid}.pdf`)
    document.body.appendChild(link)
    link.click()
    link.remove()
    window.URL.revokeObjectURL(url)
    showToast(`Facture #${invoice.bill_invoiceid} téléchargée avec succès`)
  } catch {
    showToast('Erreur lors du téléchargement du PDF', 'error')
  } finally {
    pdfLoading.value = null
  }
}

// ─── Payer une facture ────────────────────────────────────────────────────────
const payInvoice = async (invoice: any) => {
  if (!confirm(`Confirmer le paiement de la facture #${invoice.bill_invoiceid} — ${Number(invoice.bill_final_amount).toLocaleString('fr-FR')} TND ?`)) return
  payLoading.value = invoice.bill_invoiceid
  try {
    await axios.post(`http://192.168.180.129:8000/api/invoices/${invoice.bill_invoiceid}/pay`)
    // Mettre à jour le statut localement
    const idx = invoices.value.findIndex(i => i.bill_invoiceid === invoice.bill_invoiceid)
    if (idx !== -1) invoices.value[idx].bill_status = 'paid'
    showToast(`Facture #${invoice.bill_invoiceid} payée avec succès ✓`)
  } catch {
    showToast('Erreur lors du paiement', 'error')
  } finally {
    payLoading.value = null
  }
}
</script>

<style scoped>
* { box-sizing: border-box; }

.invoices-page {
  padding: 1.75rem 2rem;
  font-family: 'Segoe UI', system-ui, sans-serif;
  background: #f7f7f5;
  min-height: 100vh;
}

/* ─── Header ─────────────────────────────── */
.page-header { margin-bottom: 1.5rem; }
.page-header h1 { font-size: 22px; font-weight: 500; color: #1a1a1a; margin: 0 0 2px; }
.page-header p  { font-size: 13px; color: #999; margin: 0; }

/* ─── Stats ──────────────────────────────── */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 12px; margin-bottom: 1.5rem;
}
.stat-card {
  background: #f1efe8; border-radius: 10px;
  padding: 14px 16px; text-align: center;
  border: 0.5px solid #e5e3db;
}
.stat-card--green  { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--orange { background: #FAECE7; border-color: #F5C4B3; }
.stat-card--gray   { background: #F1EFE8; border-color: #D3D1C7; }
.stat-card--purple { background: #EEEDFE; border-color: #CECBF6; }
.stat-number { font-size: 20px; font-weight: 500; color: #1a1a1a; }
.stat-label  { font-size: 12px; color: #888; margin-top: 2px; }

/* ─── Filters ────────────────────────────── */
.filters-bar { display: flex; gap: 10px; margin-bottom: 1.25rem; flex-wrap: wrap; }

.search-box { position: relative; flex: 1; min-width: 200px; }
.search-icon {
  position: absolute; left: 12px; top: 50%;
  transform: translateY(-50%); color: #999; pointer-events: none;
}
.search-box input {
  width: 100%; padding: 9px 14px 9px 36px;
  border: 0.5px solid #ddddd8; border-radius: 8px;
  font-size: 13px; background: #fff; color: #1a1a1a;
  transition: border-color 0.2s;
}
.search-box input:focus { outline: none; border-color: #7F77DD; }

.filters-bar select {
  padding: 9px 12px;
  border: 0.5px solid #ddddd8; border-radius: 8px;
  font-size: 13px; background: #fff; color: #1a1a1a; cursor: pointer;
}

/* ─── State ──────────────────────────────── */
.state-msg { display: flex; align-items: center; gap: 8px; color: #888; font-size: 14px; padding: 2rem 0; }
.spinner {
  width: 16px; height: 16px;
  border: 2px solid #ddd; border-top-color: #534AB7;
  border-radius: 50%; animation: spin 0.7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ─── Grid ───────────────────────────────── */
.invoices-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 16px;
}

.invoice-card {
  background: #fff; border-radius: 12px;
  border: 0.5px solid #e5e5e0; padding: 1.25rem;
  display: flex; flex-direction: column; gap: 12px;
  transition: transform 0.15s, box-shadow 0.15s;
}
.invoice-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.07); }

.invoice-header {
  display: flex; justify-content: space-between; align-items: flex-start;
}
.invoice-header h3 { margin: 0; font-size: 15px; font-weight: 500; color: #1a1a1a; }
.invoice-date { color: #999; font-size: 12px; margin: 3px 0 0; }

/* Status Badge */
.status-badge {
  padding: 3px 10px; border-radius: 20px;
  font-size: 11px; font-weight: 500; white-space: nowrap; flex-shrink: 0;
}
.status-badge.paid   { background: #E1F5EE; color: #085041; }
.status-badge.unpaid { background: #FAECE7; color: #993C1D; }
.status-badge.draft  { background: #F1EFE8; color: #444441; }

/* Detail Rows */
.invoice-details { display: flex; flex-direction: column; gap: 0; }
.detail-row {
  display: flex; justify-content: space-between; align-items: center;
  padding: 6px 0; border-bottom: 0.5px solid #f1f1ee;
}
.detail-row:last-child { border-bottom: none; }
.detail-label { font-size: 12px; color: #999; }
.detail-value { font-size: 13px; color: #1a1a1a; font-weight: 500; }
.detail-value.amount   { font-size: 15px; color: #534AB7; font-weight: 600; }
.detail-value.due      { color: #D85A30; }
.detail-value.discount { color: #1D9E75; }

/* Footer Buttons */
.invoice-footer { display: flex; gap: 8px; }

.btn {
  display: flex; align-items: center; justify-content: center; gap: 5px;
  padding: 8px 12px; border: none; border-radius: 8px;
  cursor: pointer; font-weight: 500; font-size: 12px; flex: 1;
  transition: opacity 0.15s, transform 0.15s;
}
.btn:hover:not(:disabled) { transform: translateY(-1px); opacity: 0.9; }
.btn:disabled { opacity: 0.5; cursor: not-allowed; }

.btn-primary  { background: #534AB7; color: white; }
.btn-outline  { background: #EEEDFE; color: #534AB7; border: 0.5px solid #CECBF6; }
.btn-pdf      { background: #FAECE7; color: #993C1D; border: 0.5px solid #F5C4B3; }
.btn-success  { background: #E1F5EE; color: #085041; border: 0.5px solid #9FE1CB; }

.no-invoices { text-align: center; padding: 3rem; color: #bbb; font-size: 15px; grid-column: 1/-1; }

/* ─── Toast ──────────────────────────────── */
.toast {
  position: fixed; bottom: 24px; right: 24px;
  padding: 12px 20px; border-radius: 10px;
  font-size: 13px; font-weight: 500;
  box-shadow: 0 4px 16px rgba(0,0,0,0.12);
  z-index: 2000; animation: slideUp 0.3s ease;
}
.toast.success { background: #E1F5EE; color: #085041; border: 0.5px solid #9FE1CB; }
.toast.error   { background: #FAECE7; color: #993C1D; border: 0.5px solid #F5C4B3; }
@keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

/* ─── Modal ──────────────────────────────── */
.modal-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,0.35);
  display: flex; align-items: center; justify-content: center; z-index: 1000;
}
.modal-content {
  background: #fff; border-radius: 14px;
  width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;
  border: 0.5px solid #e5e5e0;
}
.modal-header {
  display: flex; justify-content: space-between; align-items: center;
  padding: 1.25rem 1.5rem; border-bottom: 0.5px solid #ededeb;
}
.modal-header h2 { font-size: 16px; font-weight: 500; color: #1a1a1a; margin: 0; }
.close-btn {
  width: 32px; height: 32px; border-radius: 8px;
  border: 0.5px solid #e5e5e0; background: #fff;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; color: #999; transition: background 0.15s;
}
.close-btn:hover { background: #f1efe8; }

.modal-body { padding: 1.25rem 1.5rem; display: flex; flex-direction: column; gap: 1.25rem; }

.modal-section { display: flex; flex-direction: column; gap: 2px; }
.section-title {
  font-size: 11px; font-weight: 500; color: #999;
  text-transform: uppercase; letter-spacing: 0.05em;
  margin-bottom: 8px;
}
.info-row {
  display: flex; justify-content: space-between; align-items: center;
  padding: 8px 0; border-bottom: 0.5px solid #f1f1ee;
}
.info-row:last-child { border-bottom: none; }
.info-row--total { margin-top: 4px; padding-top: 10px; border-top: 0.5px solid #ddddd8; }
.info-label { font-size: 13px; color: #888; }
.info-value { font-size: 13px; color: #1a1a1a; font-weight: 500; }
.info-value.amount   { font-size: 16px; color: #534AB7; font-weight: 600; }
.info-value.due      { color: #D85A30; }
.info-value.discount { color: #1D9E75; }

.notes-text { font-size: 13px; color: #555; line-height: 1.6; margin: 0; }

.modal-footer {
  display: flex; justify-content: flex-end; gap: 10px;
  padding: 1rem 1.5rem; border-top: 0.5px solid #ededeb;
}

/* ─── Responsive ─────────────────────────── */
@media (max-width: 600px) {
  .invoices-page { padding: 1rem; }
  .invoices-grid { grid-template-columns: 1fr; }
  .stats-grid    { grid-template-columns: repeat(2, 1fr); }
}
</style>