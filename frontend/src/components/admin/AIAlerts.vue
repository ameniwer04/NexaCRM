<template>
  <div class="alerts-card">
    <!-- Header -->
    <div class="alerts-header">
      <div class="header-left">
        <div class="pulse-dot"></div>
        <h3 class="alerts-title">Alertes Intelligentes</h3>
        <div class="ai-chip">
          <svg viewBox="0 0 24 24" fill="none" class="chip-icon">
            <path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2z" fill="currentColor" opacity=".1"/>
            <path d="M9 9h.01M15 9h.01M9.5 14.5c.83.67 2.17 1 2.5 1s1.67-.33 2.5-1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/>
          </svg>
          ML · Live
        </div>
      </div>
      <button @click="loadAlerts" class="refresh-btn" :class="{ spinning: loading }">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M21 3v5h-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </button>
    </div>

    <!-- Count badge -->
    <div v-if="!loading && alerts.length" class="alerts-meta">
      <span class="meta-count">{{ alerts.length }} alerte{{ alerts.length > 1 ? 's' : '' }} détectée{{ alerts.length > 1 ? 's' : '' }}</span>
      <span class="meta-dot">·</span>
      <span class="meta-time">{{ lastUpdate }}</span>
    </div>

    <!-- Skeleton -->
    <div v-if="loading" class="skeleton-list">
      <div class="skeleton-alert" v-for="i in 3" :key="i" :style="`animation-delay:${i*0.1}s`"></div>
    </div>

    <!-- Alerts -->
    <TransitionGroup v-else-if="alerts.length" name="alert-list" tag="div" class="alerts-list">
      <div
        v-for="(alert, i) in sortedAlerts"
        :key="i"
        class="alert-row"
        :class="alert.type"
        @click="goTo(alert.link)"
        :style="`animation-delay:${i*0.08}s`"
      >
        <!-- Left accent -->
        <div class="alert-accent" :class="alert.type"></div>

        <!-- Icon -->
        <div class="alert-icon-wrap" :class="alert.type">
          <span class="alert-emoji">{{ alert.icon }}</span>
        </div>

        <!-- Content -->
        <div class="alert-content">
          <div class="alert-top">
            <span class="alert-title">{{ alert.title }}</span>
            <span class="alert-badge" :class="alert.type">{{ badgeLabel(alert.type) }}</span>
          </div>
          <p class="alert-message">{{ alert.message }}</p>
        </div>

        <!-- Arrow -->
        <div class="alert-arrow">
          <svg viewBox="0 0 24 24" fill="none">
            <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
      </div>
    </TransitionGroup>

    <!-- Empty -->
    <div v-else class="alerts-empty">
      <div class="empty-icon">✅</div>
      <p class="empty-title">Tout va bien !</p>
      <p class="empty-sub">Aucune alerte détectée par l'IA</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import apiClient from '@/services/axios'

const router  = useRouter()
const loading = ref(true)
const alerts  = ref([])
const lastUpdate = ref('')

const ML_URL = import.meta.env.VITE_ML_URL || 'http://192.168.153.128:8001'

const sortedAlerts = computed(() =>
  [...alerts.value].sort((a, b) => (a.priority ?? 99) - (b.priority ?? 99))
)

function badgeLabel(type) {
  return { danger: 'Critique', warning: 'Attention', info: 'Info' }[type] ?? type
}

async function loadAlerts() {
  loading.value = true
  try {
    const response = await apiClient.get('/alerts')
    const result = response.data
    if (result.success) {
      alerts.value = result.alerts
      lastUpdate.value = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })
    }
  } catch (err) {
    console.error('Alerts ML error:', err)
    alerts.value = []
  } finally {
    loading.value = false
  }
}
function goTo(link) { if (link) router.push(link) }

onMounted(() => loadAlerts())
</script>

<style scoped>
/* ── Card ── */
.alerts-card {
  background: #ffffff;
  border-radius: 16px;
  padding: 20px;
  border: 1px solid #f1f5f9;
  box-shadow: 0 2px 16px rgba(0,0,0,0.06);
  margin-bottom: 20px;
  font-family: 'Segoe UI', system-ui, sans-serif;
}

/* ── Header ── */
.alerts-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 6px;
}
.header-left {
  display: flex;
  align-items: center;
  gap: 10px;
}

.pulse-dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  background: #22c55e;
  box-shadow: 0 0 0 0 rgba(34,197,94,0.4);
  animation: pulse-green 2s ease-in-out infinite;
  flex-shrink: 0;
}
@keyframes pulse-green {
  0%, 100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.4); }
  50% { box-shadow: 0 0 0 6px rgba(34,197,94,0); }
}

.alerts-title {
  margin: 0;
  font-size: 15px;
  font-weight: 700;
  color: #0f172a;
  letter-spacing: -0.2px;
}

.ai-chip {
  display: flex;
  align-items: center;
  gap: 4px;
  background: linear-gradient(135deg, #eef2ff, #e0e7ff);
  color: #4f46e5;
  font-size: 11px;
  font-weight: 600;
  padding: 3px 9px;
  border-radius: 20px;
  border: 1px solid rgba(99,102,241,0.2);
  letter-spacing: 0.3px;
}
.chip-icon { width: 12px; height: 12px; }

.refresh-btn {
  width: 32px; height: 32px;
  border-radius: 8px;
  border: 1px solid #e2e8f0;
  background: #f8fafc;
  color: #64748b;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: all 0.2s;
}
.refresh-btn:hover { background: #f1f5f9; color: #334155; border-color: #cbd5e1; }
.refresh-btn svg { width: 15px; height: 15px; }
.refresh-btn.spinning svg { animation: spin 0.8s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

/* ── Meta ── */
.alerts-meta {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-bottom: 14px;
}
.meta-count { font-size: 12px; color: #64748b; font-weight: 500; }
.meta-dot { color: #cbd5e1; font-size: 12px; }
.meta-time { font-size: 12px; color: #94a3b8; }

/* ── Skeleton ── */
.skeleton-list { display: flex; flex-direction: column; gap: 10px; margin-top: 14px; }
.skeleton-alert {
  height: 64px;
  border-radius: 12px;
  background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
}
@keyframes shimmer {
  0% { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}

/* ── Alerts List ── */
.alerts-list { display: flex; flex-direction: column; gap: 8px; }

.alert-row {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 14px;
  border-radius: 12px;
  cursor: pointer;
  position: relative;
  overflow: hidden;
  transition: transform 0.15s, box-shadow 0.15s;
  animation: slide-in 0.3s ease both;
}
@keyframes slide-in {
  from { opacity: 0; transform: translateY(6px); }
  to   { opacity: 1; transform: translateY(0); }
}
.alert-row:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 16px rgba(0,0,0,0.08);
}

.alert-row.danger  { background: #fef2f2; }
.alert-row.warning { background: #fffbeb; }
.alert-row.info    { background: #eff6ff; }

/* Left accent bar */
.alert-accent {
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 3px;
  border-radius: 0 3px 3px 0;
}
.alert-accent.danger  { background: #ef4444; }
.alert-accent.warning { background: #f59e0b; }
.alert-accent.info    { background: #3b82f6; }

/* Icon */
.alert-icon-wrap {
  width: 38px; height: 38px;
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.alert-icon-wrap.danger  { background: rgba(239,68,68,0.12); }
.alert-icon-wrap.warning { background: rgba(245,158,11,0.12); }
.alert-icon-wrap.info    { background: rgba(59,130,246,0.12); }
.alert-emoji { font-size: 18px; }

/* Content */
.alert-content { flex: 1; min-width: 0; }
.alert-top {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 3px;
}
.alert-title {
  font-size: 13px;
  font-weight: 600;
  color: #1e293b;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.alert-badge {
  font-size: 10px;
  font-weight: 700;
  padding: 2px 7px;
  border-radius: 20px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  flex-shrink: 0;
}
.alert-badge.danger  { background: #fee2e2; color: #dc2626; }
.alert-badge.warning { background: #fef3c7; color: #d97706; }
.alert-badge.info    { background: #dbeafe; color: #2563eb; }

.alert-message {
  margin: 0;
  font-size: 12px;
  color: #64748b;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Arrow */
.alert-arrow {
  color: #cbd5e1;
  flex-shrink: 0;
  transition: transform 0.2s, color 0.2s;
}
.alert-arrow svg { width: 16px; height: 16px; }
.alert-row:hover .alert-arrow { transform: translateX(3px); color: #94a3b8; }

/* ── Empty ── */
.alerts-empty {
  text-align: center;
  padding: 24px 0 8px;
}
.empty-icon { font-size: 32px; margin-bottom: 8px; }
.empty-title { margin: 0 0 4px; font-size: 14px; font-weight: 600; color: #334155; }
.empty-sub { margin: 0; font-size: 12px; color: #94a3b8; }

/* ── Transitions ── */
.alert-list-enter-active { transition: all 0.25s ease; }
.alert-list-enter-from { opacity: 0; transform: translateX(-10px); }
.alert-list-leave-active { transition: all 0.2s ease; }
.alert-list-leave-to { opacity: 0; transform: translateX(10px); }
</style>