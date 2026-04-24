<template>
  <div class="forecast-card">
    <div class="forecast-header">
      <h3>Prévision des revenus</h3>
      <div class="controls">
        <select v-model="selectedMonths" @change="loadForecast">
          <option :value="3">3 mois</option>
          <option :value="6">6 mois</option>
          <option :value="12">12 mois</option>
        </select>
        <span class="badge" v-if="meta">
          Modèle: {{ meta.model }} · {{ meta.trained_on }}
        </span>
      </div>
    </div>

    <!-- KPI Cards -->
    <div class="kpi-row" v-if="forecast.length">
      <div class="kpi">
        <span class="label">Prochain mois</span>
        <span class="value">{{ formatCurrency(forecast[0]?.predicted) }}</span>
      </div>
      <div class="kpi">
        <span class="label">Total {{ selectedMonths }} mois</span>
        <span class="value">{{ formatCurrency(totalForecast) }}</span>
      </div>
      <div class="kpi" :class="trendClass">
        <span class="label">Tendance</span>
        <span class="value">{{ trendPercent }}%</span>
      </div>
    </div>

    <!-- Chart -->
    <div class="chart-wrapper" v-if="!loading">
      <Line :data="chartData" :options="chartOptions" />
    </div>

    <!-- Skeleton loader -->
    <div class="skeleton" v-else>
      <div class="skeleton-bar" v-for="i in 6" :key="i"></div>
    </div>

    <!-- Confidence interval note -->
    <p class="note">
      La zone ombrée représente l'intervalle de confiance (±95%)
    </p>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Line } from 'vue-chartjs'
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Filler,
  Tooltip,
  Legend
} from 'chart.js'
import axios from 'axios'

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Filler, Tooltip, Legend)

const loading = ref(true)
const forecast = ref([])
const historical = ref([])
const meta = ref(null)
const selectedMonths = ref(6)

const totalForecast = computed(() =>
  forecast.value.reduce((sum, m) => sum + m.predicted, 0)
)

const trendPercent = computed(() => {
  if (forecast.value.length < 2) return 0
  const first = forecast.value[0].predicted
  const last = forecast.value[forecast.value.length - 1].predicted
  return Math.round(((last - first) / first) * 100)
})

const trendClass = computed(() => ({
  'trend-up': trendPercent.value > 0,
  'trend-down': trendPercent.value < 0
}))

const chartData = computed(() => ({
  labels: [
    ...historical.value.map(h => h.month),
    ...forecast.value.map(f => f.month + ' (prévu)')
  ],
  datasets: [
    {
      label: 'Revenus réels',
      data: historical.value.map(h => h.total),
      borderColor: '#7C3AED',
      backgroundColor: 'rgba(124, 58, 237, 0.1)',
      tension: 0.4,
      fill: true,
    },
    {
      label: 'Prévision',
      data: [
        ...Array(historical.value.length).fill(null),
        ...forecast.value.map(f => f.predicted)
      ],
      borderColor: '#10B981',
      borderDash: [6, 3],
      tension: 0.4,
      fill: false,
    },
    {
      label: 'Intervalle haut',
      data: [
        ...Array(historical.value.length).fill(null),
        ...forecast.value.map(f => f.upper)
      ],
      borderColor: 'transparent',
      backgroundColor: 'rgba(16, 185, 129, 0.15)',
      fill: '+1',  // fill jusqu'au dataset suivant
      pointRadius: 0,
    },
    {
      label: 'Intervalle bas',
      data: [
        ...Array(historical.value.length).fill(null),
        ...forecast.value.map(f => f.lower)
      ],
      borderColor: 'transparent',
      pointRadius: 0,
    }
  ]
}))

const chartOptions = {
  responsive: true,
  plugins: {
    tooltip: {
      callbacks: {
        label: (ctx) => `${ctx.dataset.label}: ${formatCurrency(ctx.raw)}`
      }
    }
  },
  scales: {
    y: {
      ticks: {
        callback: (val) => formatCurrency(val)
      }
    }
  }
}

async function loadForecast() {
  loading.value = true
  try {
    const { data } = await axios.get('/api/admin/forecast/revenue', {
      params: { months: selectedMonths.value }
    })
    forecast.value = data.forecast
    historical.value = data.historical
    meta.value = data.meta
  } catch (err) {
    console.error('Forecast error:', err)
  } finally {
    loading.value = false
  }
}

function formatCurrency(val) {
  if (!val) return '—'
  return new Intl.NumberFormat('fr-TN', {
    style: 'currency',
    currency: 'TND'
  }).format(val)
}

onMounted(() => loadForecast())
</script>