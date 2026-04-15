<template>
  <div class="tasks-page">

    <!-- Stats Bar -->
    <div class="stats-bar">
      <div class="stat-card">
        <span class="stat-number">{{ tasks.length }}</span>
        <span class="stat-label">Total des tâches</span>
      </div>
      <div class="stat-card">
        <span class="stat-number green">{{ completedTasks }}</span>
        <span class="stat-label">Tâches Terminées</span>
      </div>
      <div class="stat-card">
        <span class="stat-number red">{{ pendingTasks }}</span>
        <span class="stat-label">Tâches en cours</span>
      </div>
    </div>

    <!-- Header Actions -->
    <div class="page-header">
      <div class="header-actions">
        <button @click="showAddModal = true" class="btn-primary">+ Ajouter une tâche</button>
        <div class="search-box">
          <input type="text" v-model="searchQuery" placeholder="Rechercher une tâche..." />
          <span class="search-icon">🔍</span>
        </div>
      </div>
    </div>

    <div v-if="loading" class="loading">Chargement...</div>
    <div v-else-if="error" class="error-msg">{{ error }}</div>

    <div v-else class="table-container">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nom de la tâche</th>
            <th>Assigné à</th>
            <th>Statut</th>
            <th>Date limite</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="task in filteredTasks" :key="task.task_id">
            <td>#{{ task.task_id }}</td>
            <td>{{ task.task_title }}</td>
            <td>{{ task.task_creatorid === 2 ? "Admin" : task.task_creatorid }}</td>
            <td>
              <span :class="['status-badge', task.task_status]">{{ task.task_status == 1 ? 'En attente' : task.task_status == 2 ? 'En cours' : 'Terminé' }}</span>
            </td>
            <td>{{ task.task_date_due ? new Date(task.task_date_due).toLocaleDateString('fr-FR') : '-' }}</td>
            <td>
              <div class="action-buttons">
                <button @click="editTask(task)" class="btn-icon" title="Modifier">✏️</button>
                <button @click="deleteTask(task.task_id)" class="btn-icon" title="Supprimer">🗑️</button>
              </div>
            </td>
          </tr>
          <tr v-if="filteredTasks.length === 0">
            <td colspan="6" style="text-align:center; padding:30px; color:#999">Aucune tâche trouvée</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal Ajout/Modification -->
    <div v-if="showAddModal" class="modal" @click.self="closeModal">
      <div class="modal-content">
        <div class="modal-header">
          <h2>{{ editingTask ? 'Modifier la tâche' : 'Ajouter une tâche' }}</h2>
          <button @click="closeModal" class="close-btn">&times;</button>
        </div>
        <form @submit.prevent="saveTask" class="form">
          <div class="form-row">
            <div class="form-group">
              <label>Nom de la tâche *</label>
              <input type="text" v-model="taskForm.name" required />
            </div>
            <div class="form-group">
              <label>Assigné à</label>
              <input type="text" v-model="taskForm.assignee" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Statut</label>
              <select v-model="taskForm.status">
                <option value="pending">En cours</option>
                <option value="completed">Terminée</option>
              </select>
            </div>
            <div class="form-group">
              <label>Date limite</label>
              <input type="date" v-model="taskForm.due_date" />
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

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from '../../services/axios'

interface Task {
  id: number
  name: string
  assignee: string
  status: string
  due_date: string
}

const tasks = ref<Task[]>([])
const searchQuery = ref('')
const showAddModal = ref(false)
const editingTask = ref<Task | null>(null)
const loading = ref(false)
const saving = ref(false)
const error = ref('')

const emptyForm = { name: '', assignee: '', status: 'pending', due_date: '' }
const taskForm = ref({ ...emptyForm })

const completedTasks = computed(() => tasks.value.filter(t => t.task_status === 3 || t.task_status === 'completed').length)
const pendingTasks = computed(() => tasks.value.filter(t => t.task_status === 1 || t.task_status === 'pending').length)

const filteredTasks = computed(() => {
  if (!searchQuery.value) return tasks.value
  const q = searchQuery.value.toLowerCase()
  return tasks.value.filter(t => t.task_title.toLowerCase().includes(q) || t.task_creatorid?.toString().toLowerCase().includes(q))
})

const fetchTasks = async () => {
  loading.value = true
  error.value = ''
  try { tasks.value = (await axios.get('/tasks')).data }
  catch (e) { error.value = 'Erreur lors du chargement des tâches' }
  finally { loading.value = false }
}

const saveTask = async () => {
  saving.value = true
  try {
    if (editingTask.value) await axios.put(`/tasks/${editingTask.value.task_id}`, taskForm.value)
    else await axios.post('/tasks', taskForm.value)
    await fetchTasks()
    closeModal()
  } catch (e) { alert('Erreur lors de l\'enregistrement') }
  finally { saving.value = false }
}

const editTask = (task: Task) => {
  editingTask.value = task
  taskForm.value = { ...task }
  showAddModal.value = true
}

const deleteTask = async (id: number) => {
  if (!confirm('Supprimer cette tâche ?')) return
  try { await axios.delete(`/tasks/${id}`); await fetchTasks() }
  catch (e) { alert('Erreur lors de la suppression') }
}

const closeModal = () => {
  showAddModal.value = false
  editingTask.value = null
  taskForm.value = { ...emptyForm }
}

onMounted(fetchTasks)
</script>

<style scoped>
.tasks-page { animation: fadeIn 0.5s; padding: 20px; font-family: 'Inter', sans-serif; }
.stats-bar { display: flex; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
.stat-card { background: white; border-radius: 10px; padding: 16px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); display: flex; flex-direction: column; gap: 4px; min-width: 160px; border: 1px solid #f0f0f0; }
.stat-number { font-size: 28px; font-weight: 700; color: #333; }
.stat-number.green { color: #27ae60; }
.stat-number.red { color: #e74c3c; }
.stat-label { font-size: 12px; color: #888; font-weight: 500; }

.page-header { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
.btn-primary, .btn-secondary { border-radius: 8px; padding: 10px 20px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; transition: transform 0.2s; }
.btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
.btn-primary:hover:not(:disabled) { transform: translateY(-2px); }
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }
.btn-secondary { background: #6c757d; color: white; }

.search-box { position: relative; }
.search-box input { padding: 10px 40px 10px 15px; border: 2px solid #e0e0e0; border-radius: 8px; width: 300px; font-size: 14px; transition: border-color 0.3s; }
.search-box input:focus { outline: none; border-color: #667eea; }
.search-icon { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); }

.table-container { background: white; border-radius: 12px; overflow-x: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
.table { width: 100%; border-collapse: collapse; }
.table th, .table td { padding: 15px; text-align: left; border-bottom: 1px solid #e0e0e0; }
.table th { background: #f8f9fa; font-weight: 600; color: #666; font-size: 14px; }
.table tr:hover { background: #f8f9fa; }

.status-badge { padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; }
.status-badge.completed { background: #d4edda; color: #155724; }
.status-badge.pending { background: #f8d7da; color: #721c24; }

.modal { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000; }
.modal-content { background: white; border-radius: 12px; width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto; }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 20px; border-bottom: 1px solid #e0e0e0; }
.close-btn { background: none; border: none; font-size: 28px; cursor: pointer; color: #999; }
.close-btn:hover { color: #333; }
.form { padding: 20px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 15px; }
.form-group label { font-weight: 600; color: #333; font-size: 14px; }
.form-group input, .form-group select { padding: 10px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.3s; }
.form-group input:focus, .form-group select:focus { outline: none; border-color: #667eea; }
.modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #e0e0e0; }

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>