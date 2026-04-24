<template>
  <div class="chart-card" style="margin-bottom: 20px;">
    <div style="display:flex; align-items:center; gap:10px; margin-bottom:20px;">
      <h3 style="margin:0; color:#333;">Lead Scoring</h3>
      <span class="ai-badge">🤖 IA</span>
      <span v-if="!loading" style="margin-left:auto; font-size:12px; color:#999;">
        {{ leads.length }} leads analysés
      </span>
    </div>

    <div v-if="loading">
      <div class="skeleton-row" v-for="i in 4" :key="i"></div>
    </div>

    <div v-else-if="leads.length">
      <!-- Header -->
      <div class="ls-row header">
        <span>Nom</span>
        <span>Score IA</span>
        <span>Statut</span>
        <span>Raisons</span>
      </div>

      <div
        v-for="lead in leads.slice(0, 8)" :key="lead.lead_id"
        class="ls-row"
        @click="$router.push(`/admin/leads/${lead.lead_id}`)"
      >
        <span style="font-weight:500; color:#333;">{{ lead.name }}</span>

        <div style="display:flex; align-items:center; gap:8px;">
          <div class="bar-bg">
            <div class="bar-fill" :class="lead.label" :style="{width: lead.score + '%'}"></div>
          </div>
          <span style="font-weight:700; color:#333; font-size:13px; min-width:24px;">{{ lead.score }}</span>
        </div>

        <span class="score-badge" :class="lead.label">
          {{ lead.emoji }} {{ labelText(lead.label) }}
        </span>

        <div style="display:flex; flex-wrap:wrap; gap:4px;">
          <span v-for="(r, i) in lead.reasons.slice(0,2)" :key="i" class="reason-tag">
            {{ r }}
          </span>
        </div>
      </div>
    </div>

    <div v-else style="text-align:center; padding:30px; color:#999; font-size:13px;">
      Aucun lead actif trouvé
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const loading = ref(true)
const leads = ref([])

async function loadScores() {
  loading.value = true
  try {
    const { data } = await axios.get('http://127.0.0.1:8001/score-leads')
    if (data.success) leads.value = data.leads
  } catch (err) {
    console.error(err)
  } finally {
    loading.value = false
  }
}

function labelText(label) {
  return { hot: 'Chaud', warm: 'Tiède', cold: 'Froid' }[label] || label
}

onMounted(() => loadScores())
</script>

<style scoped>
.ai-badge {
  background: linear-gradient(135deg, #7c3aed, #4f46e5);
  color: white;
  padding: 2px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}
.ls-row {
  display: grid;
  grid-template-columns: 2fr 2fr 1fr 2fr;
  align-items: center;
  gap: 12px;
  padding: 10px 8px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 13px;
}
.ls-row:hover:not(.header) { background: #f8f9fa; }
.ls-row.header {
  font-size: 11px; color: #999;
  font-weight: 600; text-transform: uppercase;
  cursor: default; border-bottom: 1px solid #e0e0e0;
  margin-bottom: 4px;
}
.bar-bg {
  flex: 1; height: 6px;
  background: #e0e0e0; border-radius: 3px; overflow: hidden;
  min-width: 60px;
}
.bar-fill { height: 100%; border-radius: 3px; transition: width 0.8s ease; }
.bar-fill.hot  { background: #ef4444; }
.bar-fill.warm { background: #f59e0b; }
.bar-fill.cold { background: #3b82f6; }
.score-badge {
  padding: 3px 10px; border-radius: 20px;
  font-size: 11px; font-weight: 600; white-space: nowrap;
}
.score-badge.hot  { background: #fee2e2; color: #dc2626; }
.score-badge.warm { background: #fef3c7; color: #d97706; }
.score-badge.cold { background: #dbeafe; color: #2563eb; }
.reason-tag {
  background: #f0f0f0; color: #555;
  padding: 2px 7px; border-radius: 4px; font-size: 10px;
}
.skeleton-row {
  height: 42px; border-radius: 8px;
  background: #f0f0f0; margin-bottom: 8px;
  animation: pulse 1.5s infinite;
}
@keyframes pulse {
  0%, 100% { opacity: 0.5; } 50% { opacity: 1; }
}
</style>