<!-- src/pages/client/Files.vue -->
<template>
  <div class="files-page">

    <div class="page-header">
      <div>
        <h1>Mes Fichiers</h1>
        <p>Accédez à tous vos fichiers partagés</p>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">{{ files.length }}</div>
        <div class="stat-label">Fichiers</div>
      </div>
      <div class="stat-card stat-card--purple">
        <div class="stat-number">{{ totalSize }}</div>
        <div class="stat-label">Taille totale</div>
      </div>
    </div>

    <!-- Filtres -->
    <div class="filters-bar">
      <div class="search-box">
        <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input v-model="searchQuery" type="text" placeholder="Rechercher un fichier..." />
      </div>
      <select v-model="typeFilter">
        <option value="">Tous les types</option>
        <option value="pdf">PDF</option>
        <option value="image">Images</option>
        <option value="doc">Documents</option>
        <option value="other">Autres</option>
      </select>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="state-msg">
      <span class="spinner"></span> Chargement...
    </div>

    <!-- Grid -->
    <div v-else class="files-grid">
      <div
        v-for="file in filteredFiles"
        :key="file.file_id"
        class="file-card"
      >
        <div class="file-icon">{{ getFileIcon(file.file_name) }}</div>
        <div class="file-info">
          <p class="file-name">{{ file.file_name }}</p>
          <p class="file-meta">
            {{ file.file_date ? file.file_date.substring(0, 10) : '—' }}
            <span v-if="file.file_size"> · {{ formatSize(file.file_size) }}</span>
          </p>
        </div>
        <button @click="downloadFile(file)" class="btn btn-download" :disabled="downloadLoading === file.file_id">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          {{ downloadLoading === file.file_id ? '...' : 'Télécharger' }}
        </button>
      </div>

      <div v-if="filteredFiles.length === 0" class="no-data">
        Aucun fichier trouvé
      </div>
    </div>

    <!-- Toast -->
    <div v-if="toast.show" :class="['toast', toast.type]">{{ toast.message }}</div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '../../stores/authStore'
import axios from 'axios'

const auth = useAuthStore()
const files          = ref<any[]>([])
const searchQuery    = ref('')
const typeFilter     = ref('')
const loading        = ref(false)
const downloadLoading = ref<number | null>(null)
const toast          = ref({ show: false, message: '', type: 'success' })

const showToast = (message: string, type: 'success' | 'error' = 'success') => {
  toast.value = { show: true, message, type }
  setTimeout(() => { toast.value.show = false }, 3000)
}

const getFileIcon = (name: string) => {
  if (!name) return '📄'
  const ext = name.split('.').pop()?.toLowerCase()
  const icons: any = { pdf: '📕', png: '🖼️', jpg: '🖼️', jpeg: '🖼️', gif: '🖼️', doc: '📝', docx: '📝', xls: '📊', xlsx: '📊', zip: '📦', rar: '📦' }
  return icons[ext ?? ''] || '📄'
}

const getFileType = (name: string) => {
  if (!name) return 'other'
  const ext = name.split('.').pop()?.toLowerCase()
  if (ext === 'pdf') return 'pdf'
  if (['png', 'jpg', 'jpeg', 'gif', 'webp'].includes(ext ?? '')) return 'image'
  if (['doc', 'docx', 'xls', 'xlsx', 'txt'].includes(ext ?? '')) return 'doc'
  return 'other'
}

const formatSize = (bytes: number) => {
  if (bytes < 1024) return `${bytes} o`
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} Ko`
  return `${(bytes / (1024 * 1024)).toFixed(1)} Mo`
}

const totalSize = computed(() => {
  const total = files.value.reduce((sum, f) => sum + Number(f.file_size ?? 0), 0)
  return formatSize(total)
})

const filteredFiles = computed(() =>
  files.value.filter(f => {
    const matchesSearch = f.file_name?.toLowerCase().includes(searchQuery.value.toLowerCase())
    const matchesType = !typeFilter.value || getFileType(f.file_name) === typeFilter.value
    return matchesSearch && matchesType
  })
)

onMounted(async () => {
  if (auth.token) axios.defaults.headers.common['Authorization'] = `Bearer ${auth.token}`
  loading.value = true
  try {
    const res = await axios.get('http://192.168.180.129:8000/api/client/files')
   files.value = res.data.data ?? res.data
  } catch (error: any) {
    console.error('Erreur chargement des fichiers:', error)
    showToast('Erreur lors du chargement', 'error')
  } finally {
    loading.value = false
  }
})

const downloadFile = async (file: any) => {
  downloadLoading.value = file.file_id
  try {
    const res = await axios.get(`http://192.168.180.129:8000/api/files/${file.file_id}/download`, { responseType: 'blob' })
    const url = window.URL.createObjectURL(new Blob([res.data]))
    const link = document.createElement('a')
    link.href = url
    link.setAttribute('download', file.file_name)
    document.body.appendChild(link)
    link.click()
    link.remove()
    window.URL.revokeObjectURL(url)
    showToast(`${file.file_name} téléchargé`)
  } catch {
    showToast('Erreur lors du téléchargement', 'error')
  } finally {
    downloadLoading.value = null
  }
}
</script>

<style scoped>
* { box-sizing: border-box; }
.files-page { padding: 1.75rem 2rem; font-family: 'Segoe UI', system-ui, sans-serif; background: #f7f7f5; min-height: 100vh; }
.page-header { margin-bottom: 1.5rem; }
.page-header h1 { font-size: 22px; font-weight: 500; color: #1a1a1a; margin: 0 0 2px; }
.page-header p { font-size: 13px; color: #999; margin: 0; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 12px; margin-bottom: 1.5rem; max-width: 320px; }
.stat-card { background: #f1efe8; border-radius: 10px; padding: 14px 16px; text-align: center; border: 0.5px solid #e5e3db; }
.stat-card--purple { background: #EEEDFE; border-color: #CECBF6; }
.stat-number { font-size: 20px; font-weight: 500; color: #1a1a1a; }
.stat-label { font-size: 12px; color: #888; margin-top: 2px; }
.filters-bar { display: flex; gap: 10px; margin-bottom: 1.25rem; flex-wrap: wrap; }
.search-box { position: relative; flex: 1; min-width: 200px; }
.search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #999; pointer-events: none; }
.search-box input { width: 100%; padding: 9px 14px 9px 36px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; background: #fff; }
.search-box input:focus { outline: none; border-color: #7F77DD; }
.filters-bar select { padding: 9px 12px; border: 0.5px solid #ddddd8; border-radius: 8px; font-size: 13px; background: #fff; cursor: pointer; }
.state-msg { display: flex; align-items: center; gap: 8px; color: #888; font-size: 14px; padding: 2rem 0; }
.spinner { width: 16px; height: 16px; border: 2px solid #ddd; border-top-color: #534AB7; border-radius: 50%; animation: spin 0.7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.files-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 12px; }
.file-card { background: #fff; border-radius: 12px; border: 0.5px solid #e5e5e0; padding: 1rem 1.25rem; display: flex; align-items: center; gap: 12px; transition: transform 0.15s, box-shadow 0.15s; }
.file-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.07); }
.file-icon { font-size: 28px; flex-shrink: 0; }
.file-info { flex: 1; min-width: 0; }
.file-name { font-size: 13px; font-weight: 500; color: #1a1a1a; margin: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.file-meta { font-size: 11px; color: #999; margin: 3px 0 0; }
.btn-download { display: flex; align-items: center; gap: 5px; padding: 7px 12px; border: 0.5px solid #CECBF6; border-radius: 8px; background: #EEEDFE; color: #534AB7; cursor: pointer; font-size: 12px; font-weight: 500; white-space: nowrap; transition: opacity 0.15s; flex-shrink: 0; }
.btn-download:hover:not(:disabled) { opacity: 0.85; }
.btn-download:disabled { opacity: 0.5; cursor: not-allowed; }
.no-data { text-align: center; padding: 3rem; color: #bbb; font-size: 15px; grid-column: 1/-1; }
.toast { position: fixed; bottom: 24px; right: 24px; padding: 12px 20px; border-radius: 10px; font-size: 13px; font-weight: 500; box-shadow: 0 4px 16px rgba(0,0,0,0.12); z-index: 2000; animation: slideUp 0.3s ease; }
.toast.success { background: #E1F5EE; color: #085041; border: 0.5px solid #9FE1CB; }
.toast.error   { background: #FAECE7; color: #993C1D; border: 0.5px solid #F5C4B3; }
@keyframes slideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
@media (max-width: 600px) { .files-page { padding: 1rem; } .files-grid { grid-template-columns: 1fr; } }
</style>