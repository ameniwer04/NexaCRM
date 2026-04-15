<!-- src/pages/staff/Leads.vue -->
<template>
  <div class="dashboard">
    <div class="page-header">
      <h1>Leads / Prospects</h1>
      <p>Gérez vos prospects et opportunités</p>
    </div>

    <!-- Stats Leads -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">🎯</div>
        <div class="stat-info">
          <h3>Total Leads</h3>
          <p class="stat-number">{{ totalLeads }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">🔥</div>
        <div class="stat-info">
          <h3>Leads Chauds</h3>
          <p class="stat-number">{{ hotLeads }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📅</div>
        <div class="stat-info">
          <h3>À suivre cette semaine</h3>
          <p class="stat-number">{{ thisWeek }}</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-info">
          <h3>Potentiel estimé</h3>
          <p class="stat-number">{{ estimatedValue }} DT</p>
        </div>
      </div>
    </div>

    <!-- Liste des Leads -->
    <div class="table-card">
      <div class="table-header">
        <h3>Liste de mes Leads</h3>
      </div>
      <table class="data-table">
        <thead>
          <tr>
            <th>Nom / Entreprise</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Source</th>
            <th>Statut</th>
            <th>Valeur estimée</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="lead in leads" :key="lead.id">
            <td>{{ lead.name }}</td>
            <td>{{ lead.contact }}</td>
            <td>{{ lead.email }}</td>
            <td>{{ lead.source }}</td>
            <td>
              <span :class="'status-badge ' + lead.status">
                {{ lead.status === 'hot' ? 'Chaud' : lead.status === 'warm' ? 'Tiède' : 'Froid' }}
              </span>
            </td>
            <td class="value">{{ lead.value }} DT</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'

const totalLeads = ref(18)
const hotLeads = ref(7)
const thisWeek = ref(5)
const estimatedValue = ref(42500)

const leads = ref([
  {
    id: 1,
    name: "Karim Ben Romdhane - ElectroShop",
    contact: "Karim Ben Romdhane",
    email: "karim@electroshop.tn",
    source: "Facebook",
    status: "hot",
    value: 12500
  },
  {
    id: 2,
    name: "Société Médicale El Amal",
    contact: "Dr. Leila Saidi",
    email: "leila@elamal.tn",
    source: "LinkedIn",
    status: "warm",
    value: 8500
  },
  {
    id: 3,
    name: "Auto Plus Tunisie",
    contact: "Mohamed Feki",
    email: "mohamed@autoplus.tn",
    source: "Site Web",
    status: "hot",
    value: 21500
  },
  {
    id: 4,
    name: "Café des Arts",
    contact: "Aya Mansour",
    email: "aya@cafedesarts.tn",
    source: "Référence",
    status: "warm",
    value: 0
  }
])

onMounted(() => {
  console.log('✅ Page Staff Leads chargée avec succès')
})
</script>

<style scoped>
/* نفس ستايل الـ Admin Dashboard */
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
.table-header h3 {
  color: #333;
  font-size: 18px;
  margin-bottom: 20px;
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
.value {
  font-weight: 600;
  color: #10b981;
}

.status-badge { 
  padding: 6px 14px; 
  border-radius: 9999px; 
  font-size: 13px; 
  font-weight: 500; 
}
.status-badge.hot { background: #fee2e2; color: #ef4444; }
.status-badge.warm { background: #fef3c7; color: #d97706; }
.status-badge.cold { background: #e0f2fe; color: #0369a1; }

@keyframes fadeIn { 
  from { opacity: 0; transform: translateY(10px); } 
  to { opacity: 1; transform: translateY(0); } 
}
</style>