<template>
  <div class="stats-page">

    <!-- Header -->
    <div class="page-header">
      <h1 class="page-title">Statistiques</h1>
      <span class="page-subtitle">Vue d'ensemble · Aujourd'hui</span>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
      <div class="stat-card stat-card--purple">
        <div class="stat-card__icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
        </div>
        <div class="stat-card__body">
          <div class="stat-card__number">{{ totalClients }}</div>
          <div class="stat-card__label">Total clients</div>
        </div>
      </div>

      <div class="stat-card stat-card--green">
        <div class="stat-card__icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
        </div>
        <div class="stat-card__body">
          <div class="stat-card__number">{{ activeClients }}</div>
          <div class="stat-card__label">Clients actifs</div>
        </div>
      </div>

      <div class="stat-card stat-card--gray">
        <div class="stat-card__icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </div>
        <div class="stat-card__body">
          <div class="stat-card__number">{{ inactiveClients }}</div>
          <div class="stat-card__label">Clients inactifs</div>
        </div>
      </div>

      <div class="stat-card stat-card--orange">
        <div class="stat-card__icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
            <polyline points="14 2 14 8 20 8"/>
          </svg>
        </div>
        <div class="stat-card__body">
          <div class="stat-card__number">{{ openTickets }}</div>
          <div class="stat-card__label">Tickets ouverts</div>
        </div>
      </div>
    </div>

    <!-- Weekly Trend -->
    <div class="section">
      <div class="section-header">
        <h2 class="section-title">Clients ajoutés cette semaine</h2>
        <span class="section-badge">7 jours</span>
      </div>
      <div class="trend-wrapper">
        <div class="trend-bars">
          <div
            v-for="(day, index) in weeklyClients"
            :key="index"
            class="trend-col"
          >
            <div class="trend-tooltip">{{ day.count }}</div>
            <div
              class="trend-bar"
              :style="{ height: barHeight(day.count) + '%' }"
            ></div>
            <span class="trend-label">{{ day.day }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Tickets by Priority -->
    <div class="section">
      <div class="section-header">
        <h2 class="section-title">Tickets par priorité</h2>
        <span class="section-badge">{{ tickets.length }} total</span>
      </div>
      <div class="priority-list">
        <div class="priority-item">
          <div class="priority-meta">
            <div class="priority-dot priority-dot--high"></div>
            <span class="priority-name">Haute</span>
            <span class="priority-pct">{{ ticketHigh }}%</span>
          </div>
          <div class="priority-track">
            <div class="priority-fill priority-fill--high" :style="{ width: ticketHigh + '%' }"></div>
          </div>
        </div>

        <div class="priority-item">
          <div class="priority-meta">
            <div class="priority-dot priority-dot--medium"></div>
            <span class="priority-name">Moyenne</span>
            <span class="priority-pct">{{ ticketMedium }}%</span>
          </div>
          <div class="priority-track">
            <div class="priority-fill priority-fill--medium" :style="{ width: ticketMedium + '%' }"></div>
          </div>
        </div>

        <div class="priority-item">
          <div class="priority-meta">
            <div class="priority-dot priority-dot--low"></div>
            <span class="priority-name">Basse</span>
            <span class="priority-pct">{{ ticketLow }}%</span>
          </div>
          <div class="priority-track">
            <div class="priority-fill priority-fill--low" :style="{ width: ticketLow + '%' }"></div>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from "vue";
import axios from "../../services/axios";

const clients = ref<any[]>([]);
const tickets = ref<any[]>([]);

const totalClients    = computed(() => clients.value.length);
const activeClients   = computed(() => clients.value.filter(c => c.client_status === 'active').length);
const inactiveClients = computed(() => clients.value.filter(c => c.client_status === 'inactive').length);
const openTickets     = computed(() => tickets.value.filter(t => t.ticket_status === 1).length);

const ticketHigh   = ref(0);
const ticketMedium = ref(0);
const ticketLow    = ref(0);

const weeklyClients = ref([
  { day: "Lun", count: 20 },
  { day: "Mar", count: 35 },
  { day: "Mer", count: 25 },
  { day: "Jeu", count: 15 },
  { day: "Ven", count: 40 },
  { day: "Sam", count: 10 },
  { day: "Dim", count: 30 },
]);

const barHeight = (count: number): number => {
  const max = Math.max(...weeklyClients.value.map(d => d.count));
  return Math.round((count / max) * 100);
};

const fetchData = async () => {
  try {
    const resClients = await axios.get('/clients');
    clients.value = resClients.data;

    const resTickets = await axios.get('/tickets');
    tickets.value = resTickets.data;

    const total = tickets.value.length || 1;
    ticketHigh.value   = Math.round(tickets.value.filter(t => t.priority === 'high').length   / total * 100);
    ticketMedium.value = Math.round(tickets.value.filter(t => t.priority === 'medium').length / total * 100);
    ticketLow.value    = Math.round(tickets.value.filter(t => t.priority === 'low').length    / total * 100);
  } catch (err) {
    console.error(err);
  }
};

onMounted(fetchData);
</script>

<style scoped>
/* ─── Reset ─────────────────────────────── */
* { box-sizing: border-box; }

/* ─── Page ───────────────────────────────── */
.stats-page {
  padding: 1.75rem 2rem;
  font-family: 'Segoe UI', system-ui, sans-serif;
  background: #f7f7f5;
  min-height: 100vh;
}

/* ─── Header ─────────────────────────────── */
.page-header {
  display: flex;
  align-items: baseline;
  gap: 12px;
  margin-bottom: 1.75rem;
}

.page-title {
  font-size: 22px;
  font-weight: 500;
  color: #1a1a1a;
  margin: 0;
}

.page-subtitle {
  font-size: 13px;
  color: #9a9a94;
  font-weight: 400;
}

/* ─── Stat Cards Grid ────────────────────── */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 12px;
  margin-bottom: 2rem;
}

.stat-card {
  border-radius: 12px;
  padding: 1rem 1.25rem;
  display: flex;
  align-items: center;
  gap: 14px;
  cursor: pointer;
  transition: transform 0.15s ease, box-shadow 0.15s ease;
  border: 0.5px solid transparent;
}

.stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.07);
}

/* Color variants */
.stat-card--purple { background: #EEEDFE; border-color: #CECBF6; }
.stat-card--purple .stat-card__icon { background: #534AB7; color: #fff; }
.stat-card--purple .stat-card__number { color: #3C3489; }

.stat-card--green { background: #E1F5EE; border-color: #9FE1CB; }
.stat-card--green .stat-card__icon { background: #1D9E75; color: #fff; }
.stat-card--green .stat-card__number { color: #085041; }

.stat-card--gray { background: #F1EFE8; border-color: #D3D1C7; }
.stat-card--gray .stat-card__icon { background: #888780; color: #fff; }
.stat-card--gray .stat-card__number { color: #444441; }

.stat-card--orange { background: #FAECE7; border-color: #F5C4B3; }
.stat-card--orange .stat-card__icon { background: #D85A30; color: #fff; }
.stat-card--orange .stat-card__number { color: #993C1D; }

/* Card inner */
.stat-card__icon {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.stat-card__body {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.stat-card__number {
  font-size: 22px;
  font-weight: 500;
  line-height: 1.2;
}

.stat-card__label {
  font-size: 12px;
  color: #888;
  font-weight: 400;
}

/* ─── Sections ───────────────────────────── */
.section {
  background: #fff;
  border-radius: 12px;
  border: 0.5px solid #e5e5e0;
  padding: 1.25rem 1.5rem;
  margin-bottom: 1.25rem;
}

.section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 1.25rem;
}

.section-title {
  font-size: 14px;
  font-weight: 500;
  color: #1a1a1a;
  margin: 0;
}

.section-badge {
  font-size: 12px;
  color: #888;
  background: #f1efe8;
  padding: 3px 10px;
  border-radius: 20px;
  font-weight: 400;
}

/* ─── Weekly Trend ───────────────────────── */
.trend-wrapper {
  height: 110px;
  display: flex;
  align-items: flex-end;
}

.trend-bars {
  display: flex;
  align-items: flex-end;
  gap: 8px;
  width: 100%;
  height: 100%;
}

.trend-col {
  flex: 1;
  height: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-end;
  gap: 6px;
  position: relative;
}

.trend-col:hover .trend-tooltip {
  opacity: 1;
  transform: translateY(0);
}

.trend-tooltip {
  position: absolute;
  top: -4px;
  font-size: 11px;
  font-weight: 500;
  color: #534AB7;
  background: #EEEDFE;
  border: 0.5px solid #CECBF6;
  border-radius: 4px;
  padding: 2px 6px;
  opacity: 0;
  transform: translateY(4px);
  transition: opacity 0.15s ease, transform 0.15s ease;
  pointer-events: none;
  white-space: nowrap;
}

.trend-bar {
  width: 100%;
  border-radius: 4px 4px 3px 3px;
  background: #7F77DD;
  min-height: 4px;
  transition: height 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.trend-col:hover .trend-bar {
  background: #534AB7;
}

.trend-label {
  font-size: 11px;
  color: #9a9a94;
}

/* ─── Priority ───────────────────────────── */
.priority-list {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.priority-item {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.priority-meta {
  display: flex;
  align-items: center;
  gap: 8px;
}

.priority-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  flex-shrink: 0;
}

.priority-dot--high   { background: #D85A30; }
.priority-dot--medium { background: #EF9F27; }
.priority-dot--low    { background: #1D9E75; }

.priority-name {
  font-size: 13px;
  color: #555;
  flex: 1;
}

.priority-pct {
  font-size: 13px;
  font-weight: 500;
  color: #1a1a1a;
}

.priority-track {
  height: 6px;
  background: #ededeb;
  border-radius: 3px;
  overflow: hidden;
}

.priority-fill {
  height: 100%;
  border-radius: 3px;
  transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.priority-fill--high   { background: #D85A30; }
.priority-fill--medium { background: #EF9F27; }
.priority-fill--low    { background: #1D9E75; }

/* ─── Responsive ─────────────────────────── */
@media (max-width: 600px) {
  .stats-page { padding: 1.25rem; }
  .stats-grid { grid-template-columns: repeat(2, 1fr); }
  .stat-card__number { font-size: 20px; }
}
</style>