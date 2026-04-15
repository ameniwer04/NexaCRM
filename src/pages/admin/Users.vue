<<template>
  <div class="user-dashboard">

    <!-- Stats Bar -->
    <div class="stats-bar">
      <div class="stat-card">
        <span class="stat-number">{{ myTickets.length }}</span>
        <span class="stat-label">Mes tickets</span>
      </div>
      <div class="stat-card">
        <span class="stat-number green">{{ openTickets }}</span>
        <span class="stat-label">Ouverts</span>
      </div>
      <div class="stat-card">
        <span class="stat-number red">{{ closedTickets }}</span>
        <span class="stat-label">Fermés</span>
      </div>
    </div>

    <!-- Tickets Table -->
    <div v-if="loading" class="loading">Chargement...</div>
    <div v-else-if="error" class="error-msg">{{ error }}</div>
    <div v-else class="table-container">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Sujet</th>
            <th>Status</th>
            <th>Date création</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="ticket in filteredTickets" :key="ticket.ticket_id">
            <td>#{{ ticket.ticket_id }}</td>
            <td>{{ ticket.creator_name ?? '—' }}</td>
            <td>{{ ticket.ticket_subject }}</td>
            <td>
              <span :class="['status-badge', ticket.ticket_status == 1 ? 'Ouvert' : 'Fermé']">{{ ticket.ticket_status == 1 ? 'Ouvert' : 'Fermé' }}</span>
            </td>
            <td>{{ ticket.ticket_created ? ticket.ticket_created.substring(0,10) : "-" }}</td>
          </tr>
          <tr v-if="filteredTickets.length === 0">
            <td colspan="4" style="text-align:center; padding:30px; color:#999">Aucun ticket trouvé</td>
          </tr>
        </tbody>
      </table>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from '../../services/axios'

interface Ticket {
  id: number
  subject: string
  status: string
  created_at: string
}

const myTickets = ref<Ticket[]>([])
const searchQuery = ref('')
const loading = ref(false)
const error = ref('')

const openTickets = computed(() => myTickets.value.filter(t => t.ticket_status === 1).length)
const closedTickets = computed(() => myTickets.value.filter(t => t.ticket_status === 2).length)

const filteredTickets = computed(() => {
  if (!searchQuery.value) return myTickets.value
  const q = searchQuery.value.toLowerCase()
  return myTickets.value.filter(t => t.ticket_subject?.toLowerCase().includes(q))
})

const fetchTickets = async () => {
  loading.value = true
  error.value = ''
  try {
    const res = await axios.get('/my-tickets') // API spécifique user
    myTickets.value = res.data
  } catch (e) {
    error.value = 'Erreur lors du chargement des tickets'
  } finally {
    loading.value = false
  }
}

onMounted(fetchTickets)
</script>

<style scoped>
.user-dashboard { animation: fadeIn 0.5s; padding: 20px; font-family: 'Inter', sans-serif; }
.stats-bar { display: flex; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
.stat-card { background: white; border-radius: 10px; padding: 16px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); display: flex; flex-direction: column; gap: 4px; min-width: 160px; border: 1px solid #f0f0f0; }
.stat-number { font-size: 28px; font-weight: 700; color: #333; }
.stat-number.green { color: #27ae60; }
.stat-number.red { color: #e74c3c; }
.stat-label { font-size: 12px; color: #888; font-weight: 500; }

.table-container { background: white; border-radius: 12px; overflow-x: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
.table { width: 100%; border-collapse: collapse; }
.table th, .table td { padding: 15px; text-align: left; border-bottom: 1px solid #e0e0e0; }
.table th { background: #f8f9fa; font-weight: 600; color: #666; font-size: 14px; }
.table tr:hover { background: #f8f9fa; }

.status-badge { padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; }
.status-badge.open { background: #f8d7da; color: #721c24; }
.status-badge.closed { background: #d4edda; color: #155724; }

.loading { text-align: center; padding: 50px; color: #667eea; font-size: 18px; }
.error-msg { text-align: center; padding: 50px; color: #e74c3c; }

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>>