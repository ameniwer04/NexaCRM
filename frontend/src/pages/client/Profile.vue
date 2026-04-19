<!-- src/pages/client/Profile.vue -->
<template>
  <div class="profile-page">
    <div class="page-header">
      <h1>Mon Profil</h1>
      <p>Gérez vos informations personnelles</p>
    </div>

    <div class="profile-container">
      <!-- Photo de profil + infos de base -->
      <div class="profile-card">
        <div class="avatar-section">
          <div class="avatar">
            {{ auth.user?.name?.charAt(0)?.toUpperCase() || 'C' }}
          </div>
          <div class="avatar-info">
            <h2>{{ auth.user?.name || 'Client' }}</h2>
            <p class="email">{{ auth.user?.email }}</p>
            <span class="role-badge">Client</span>
          </div>
        </div>

        <!-- Formulaire de modification -->
        <form @submit.prevent="updateProfile" class="profile-form">
          <div class="form-grid">
            <div class="form-group">
              <label>Nom complet</label>
              <input v-model="form.name" type="text" required />
            </div>

            <div class="form-group">
              <label>Email</label>
              <input v-model="form.email" type="email" required />
            </div>

            <div class="form-group">
              <label>Téléphone</label>
              <input v-model="form.phone" type="tel" placeholder="+216 XX XXX XXX" />
            </div>

            <div class="form-group">
              <label>Société (optionnel)</label>
              <input v-model="form.company" type="text" />
            </div>

            <div class="form-group full-width">
              <label>Adresse</label>
              <textarea v-model="form.address" rows="2"></textarea>
            </div>
          </div>

          <div class="form-actions">
            <button type="button" @click="resetForm" class="btn btn-secondary">
              Annuler
            </button>
            <button type="submit" class="btn btn-primary" :disabled="loading">
              {{ loading ? 'Enregistrement...' : 'Enregistrer les modifications' }}
            </button>
          </div>
        </form>
      </div>

      <!-- Carte Sécurité / Mot de passe -->
      <div class="security-card">
        <h3>🔒 Sécurité</h3>
        <p>Changer votre mot de passe</p>
        
        <button @click="changePassword" class="btn btn-outline">
          Changer le mot de passe
        </button>

        <div class="mt-6">
          <h4>Connexion</h4>
          <p>Dernière connexion : <strong>{{ lastLogin }}</strong></p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../../stores/authStore'

const auth = useAuthStore()

const form = ref({
  name: '',
  email: '',
  phone: '',
  company: '',
  address: ''
})

const loading = ref(false)
const lastLogin = ref('Aujourd’hui à 14:30') // À remplacer par vraie donnée

onMounted(() => {
  // Charger les données du profil
  if (auth.user) {
    form.value.name = auth.user.name || ''
    form.value.email = auth.user.email || ''
    form.value.phone = auth.user.phone || ''
    form.value.company = auth.user.company || ''
    form.value.address = auth.user.address || ''
  }
})

const updateProfile = async () => {
  loading.value = true
  try {
    // Ici tu feras l'appel API plus tard
    // await axios.put('/api/client/profile', form.value)
    
    console.log('Profil mis à jour :', form.value)
    alert('✅ Profil mis à jour avec succès !')
  } catch (error) {
    alert('❌ Erreur lors de la mise à jour')
  } finally {
    loading.value = false
  }
}

const resetForm = () => {
  if (auth.user) {
    form.value.name = auth.user.name || ''
    form.value.email = auth.user.email || ''
    form.value.phone = auth.user.phone || ''
    form.value.company = auth.user.company || ''
    form.value.address = auth.user.address || ''
  }
}

const changePassword = () => {
  alert('Fonctionnalité "Changer le mot de passe" sera ajoutée bientôt.')
}
</script>

<style scoped>
.profile-page { padding: 20px; max-width: 1100px; margin: 0 auto; }

.page-header {
  margin-bottom: 30px;
}
.page-header h1 {
  font-size: 28px;
  font-weight: bold;
  color: #333;
}
.page-header p {
  color: #666;
  font-size: 16px;
}

.profile-container {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 25px;
}

.profile-card {
  background: white;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.avatar-section {
  display: flex;
  align-items: center;
  gap: 20px;
  margin-bottom: 30px;
  padding-bottom: 25px;
  border-bottom: 1px solid #eee;
}

.avatar {
  width: 90px;
  height: 90px;
  background: linear-gradient(135deg, #007bff, #00c6ff);
  color: white;
  font-size: 36px;
  font-weight: bold;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
}

.avatar-info h2 {
  margin: 0;
  font-size: 24px;
  color: #333;
}

.email {
  color: #666;
  margin: 5px 0;
}

.role-badge {
  background: #e3f2fd;
  color: #1976d2;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 500;
}

.profile-form {
  margin-top: 10px;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
}

.form-group.full-width {
  grid-column: span 2;
}

.form-group label {
  display: block;
  margin-bottom: 6px;
  font-weight: 500;
  color: #555;
}

.form-group input,
.form-group textarea {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 15px;
}

.form-group textarea {
  resize: vertical;
}

.form-actions {
  margin-top: 25px;
  display: flex;
  gap: 12px;
  justify-content: flex-end;
}

.btn {
  padding: 12px 24px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 500;
  font-size: 15px;
}

.btn-primary {
  background: #007bff;
  color: white;
}

.btn-secondary {
  background: #f1f1f1;
  color: #333;
}

.btn-outline {
  border: 2px solid #007bff;
  background: transparent;
  color: #007bff;
  padding: 11px 22px;
}

.security-card {
  background: white;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  height: fit-content;
}

.security-card h3 {
  margin-top: 0;
  color: #333;
}

.mt-6 {
  margin-top: 25px;
}

@media (max-width: 992px) {
  .profile-container {
    grid-template-columns: 1fr;
  }
}
</style>