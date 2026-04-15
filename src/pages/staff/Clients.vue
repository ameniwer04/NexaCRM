<!-- src/pages/staff/Clients.vue -->
<template>
  <div class="dashboard">
    <div class="page-header">
      <h1>Clients</h1>
      <p>Gérez vos clients assignés</p>
    </div>

    <!-- Stats Clients -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
          <h3>Total Clients</h3>
          <p class="stat-number">{{ totalClients }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-info">
          <h3>Clients Actifs</h3>
          <p class="stat-number">{{ activeClients }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📞</div>
        <div class="stat-info">
          <h3>Contactés récemment</h3>
          <p class="stat-number">{{ recentContacts }}</p>
        </div>
      </div>
    </div>

    <!-- Liste des Clients -->
    <div class="table-card">
      <div class="table-header">
        <h3>Liste de mes clients</h3>
      </div>
      <table class="data-table">
        <thead>
          <tr>
            <th>Entreprise</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Statut</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="client in clients" :key="client.id">
            <td>{{ client.company || client.name }}</td>
            <td>{{ client.contact_person || '-' }}</td>
            <td>{{ client.email }}</td>
            <td>{{ client.phone || '-' }}</td>
            <td>
              <span :class="'status-badge ' + (client.status || 'active')">
                {{ client.status === 'active' ? 'Actif' : 'Inactif' }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'

const totalClients = ref(12)
const activeClients = ref(9)
const recentContacts = ref(5)

const clients = ref([
  { id: 1, company: "TechVision SARL", contact_person: "Ahmed Ben Ali", email: "ahmed@techvision.tn", phone: "+216 98 123 456", status: "active" },
  { id: 2, company: "MediCare Plus", contact_person: "Sarah Karray", email: "sarah@medicare.tn", phone: "+216 71 555 888", status: "active" },
  { id: 3, company: "Alpha Solutions", contact_person: "Mohamed Trabelsi", email: "mohamed@alpha.tn", phone: "+216 92 777 333", status: "active" },
])

onMounted(() => {
  console.log('✅ Page Staff Clients chargée')
})
</script>

<style scoped>

.dashboard { animation: fadeIn 0.5s; }
.page-header { margin-bottom: 30px; }
.page-header h1 { font-size: 28px; font-weight: bold; color: #333; }
.page-header p { color: #666; margin-top: 5px; }

.stats-grid { 
  display: grid; 
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
  gap: 20px; 
  margin-bottom: 30px; 
}
.stat-card { 
  background: white; 
  padding: 20px; 
  border-radius: 12px; 
  display: flex; 
  align-items: center; 
  gap: 15px; 
  box-shadow: 0 2px 10px rgba(0,0,0,0.05); 
}
.stat-icon { font-size: 48px; }
.stat-info h3 { font-size: 14px; color: #666; margin-bottom: 5px; }
.stat-number { font-size: 28px; font-weight: bold; color: #333; }

.table-card {
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.table-header {
  margin-bottom: 20px;
}
.table-header h3 {
  color: #333;
  font-size: 18px;
}

.data-table { 
  width: 100%; 
  border-collapse: collapse; 
}
.data-table th, .data-table td { 
  padding: 14px 12px; 
  text-align: left; 
  border-bottom: 1px solid #eee; 
}
.data-table th { 
  background: #f8f9fa; 
  font-weight: 600; 
  color: #555; 
}
.status-badge { 
  padding: 5px 12px; 
  border-radius: 9999px; 
  font-size: 13px; 
  font-weight: 500; 
}
.status-badge.active { 
  background: #d4edda; 
  color: #155724; 
}

@keyframes fadeIn { 
  from { opacity: 0; transform: translateY(10px); } 
  to { opacity: 1; transform: translateY(0); } 
}
</style>