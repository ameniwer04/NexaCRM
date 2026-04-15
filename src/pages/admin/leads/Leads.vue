<template>
  <div class="leads-page">
    <div class="page-header">
      <h1>Gestion des Prospects</h1>
      <button @click="createNewLead" class="btn-primary">
        + Nouveau Prospect
      </button>
    </div>

    <div class="content">
      <div v-if="loading" class="loading">Chargement des prospects...</div>
      <div v-else-if="leads.length === 0" class="empty">Aucun prospect trouvé</div>
      <div v-else>
        <pre>{{ leads }}</pre>   <!-- Temporaire pour tester -->
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import apiClient from '@/services/axios'   // ← Chemin corrigé

const router = useRouter()
const leads = ref<any[]>([])
const loading = ref(true)

const fetchLeads = async () => {
  try {
    loading.value = true
    const response = await apiClient.get('/leads')
    leads.value = response.data.data || response.data
  } catch (error) {
    console.error('Erreur lors du chargement des leads:', error)
  } finally {
    loading.value = false
  }
}

const createNewLead = () => {
  alert('Fonction "Nouveau Prospect" sera ajoutée bientôt')
  // router.push('/admin/leads/new')
}

onMounted(() => {
  fetchLeads()
})
</script>

<style scoped>
.leads-page {
  padding: 24px;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
}

.btn-primary {
  background: #3498db;
  color: white;
  padding: 10px 18px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 15px;
}

.btn-primary:hover {
  background: #2980b9;
}

.loading, .empty {
  text-align: center;
  padding: 60px 20px;
  color: #666;
  font-size: 18px;
}
</style>