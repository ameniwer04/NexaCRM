<template>
  <div class="orders-page">

    <!-- Header -->
    <div class="page-header">
      <div>
        <h1>Mes Commandes</h1>
        <p>Gérez vos commandes et suivez leur statut</p>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">{{ orders.length }}</div>
        <div class="stat-label">Total</div>
      </div>
      <div class="stat-card stat-card--green">
        <div class="stat-number">{{ paidCount }}</div>
        <div class="stat-label">Payées</div>
      </div>
      <div class="stat-card stat-card--orange">
        <div class="stat-number">{{ unpaidCount }}</div>
        <div class="stat-label">Impayées</div>
      </div>
      <div class="stat-card stat-card--gray">
        <div class="stat-number">{{ draftCount }}</div>
        <div class="stat-label">Brouillons</div>
      </div>
      <div class="stat-card stat-card--purple">
        <div class="stat-number">{{ totalAmount }}</div>
        <div class="stat-label">Total TND</div>
      </div>
    </div>

    <!-- Filters -->
    <div class="filters-bar">
      <input v-model="searchQuery" placeholder="Rechercher..." />
      <select v-model="statusFilter">
        <option value="">Tous</option>
        <option value="paid">Payée</option>
        <option value="unpaid">Impayée</option>
        <option value="draft">Brouillon</option>
      </select>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="state-msg">Chargement...</div>

    <!-- Orders -->
    <div v-else class="orders-grid">
      <div v-for="order in filteredOrders" :key="order.bill_invoiceid" class="order-card">

        <div class="order-header">
          <h3>#{{ order.bill_invoiceid }}</h3>
          <span :class="['status-badge', order.bill_status]">
            {{ getStatusLabel(order.bill_status) }}
          </span>
        </div>

        <div class="order-details">
          <p><b>Montant:</b> {{ format(order.bill_final_amount) }} TND</p>
          <p v-if="order.bill_due_date"><b>Échéance:</b> {{ order.bill_due_date }}</p>
        </div>

        <div class="order-footer">
          <button class="btn btn-danger" @click="deleteOrder(order.bill_invoiceid)">
            Supprimer
          </button>
        </div>

      </div>

      <div v-if="filteredOrders.length === 0" class="no-orders">
        Aucune commande
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'
import { useAuthStore } from '../../stores/authStore'

const auth = useAuthStore()

// STATE
const orders = ref<any[]>([])
const searchQuery = ref('')
const statusFilter = ref('')
const loading = ref(false)

// API
const api = axios.create({
  baseURL: 'http://192.168.180.129:8000/api',
  headers: {
    Authorization: `Bearer ${auth.token}`
  }
})

// FETCH
onMounted(async () => {
  loading.value = true
  try {
    const res = await api.get('/client/invoices')

    orders.value = Array.isArray(res.data)
      ? res.data
      : (res.data?.data ?? [])

  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
})

// COMPUTED
const filteredOrders = computed(() => {
  return orders.value.filter(o => {
    const matchSearch =
      o.bill_invoiceid?.toString().includes(searchQuery.value)

    const matchStatus =
      !statusFilter.value || o.bill_status === statusFilter.value

    return matchSearch && matchStatus
  })
})

const totalAmount = computed(() =>
  orders.value.reduce((s, o) => s + Number(o.bill_final_amount || 0), 0)
)

const paidCount = computed(() =>
  orders.value.filter(o => o.bill_status === 'paid').length
)

const unpaidCount = computed(() =>
  orders.value.filter(o => o.bill_status === 'unpaid').length
)

const draftCount = computed(() =>
  orders.value.filter(o => o.bill_status === 'draft').length
)

// METHODS
const deleteOrder = async (id: number) => {
  if (!confirm('Supprimer ?')) return

  await api.delete(`/invoices/${id}`)
  orders.value = orders.value.filter(o => o.bill_invoiceid !== id)
}

const getStatusLabel = (s: string) => {
  return {
    paid: 'Payée',
    unpaid: 'Impayée',
    draft: 'Brouillon'
  }[s] || s
}

const format = (n: number) =>
  Number(n || 0).toLocaleString('fr-FR')
</script>

<style scoped>
.orders-page {
  padding: 20px;
  background: #f7f7f5;
  font-family: system-ui;
}

.page-header h1 {
  font-size: 22px;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 10px;
  margin: 20px 0;
}

.stat-card {
  background: #f1efe8;
  padding: 10px;
  border-radius: 8px;
  text-align: center;
}

.stat-card--green { background: #E1F5EE; }
.stat-card--orange { background: #FAECE7; }
.stat-card--gray { background: #F1EFE8; }
.stat-card--purple { background: #EEEDFE; }

.filters-bar {
  display: flex;
  gap: 10px;
  margin-bottom: 15px;
}

.orders-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px,1fr));
  gap: 15px;
}

.order-card {
  background: white;
  padding: 15px;
  border-radius: 10px;
}

.status-badge {
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 12px;
}

.status-badge.paid { background: #E1F5EE; }
.status-badge.unpaid { background: #FAECE7; }
.status-badge.draft { background: #F1EFE8; }

.btn {
  padding: 8px;
  border-radius: 6px;
  cursor: pointer;
}

.btn-danger {
  background: #FAECE7;
}

.no-orders {
  text-align: center;
  padding: 20px;
  color: #999;
}
</style>