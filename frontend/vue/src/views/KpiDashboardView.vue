<template>
  <div class="kpi-dashboard">
    <!-- Dashboard Header -->
    <Transition name="fade" appear>
      <div class="dashboard-header animate-fade-in">
        <div class="header-left">
          <h1 class="animate-fade-in-up">📊 ERP KPI Dashboard</h1>
          <p class="subtitle animate-fade-in-up delay-100">Real-time performance monitoring and analytics</p>
        </div>
        <div class="header-right animate-fade-in-up delay-200">
          <div class="last-updated">
            <span class="animate-pulse-slow">🔄 Last Updated: {{ lastUpdated }}</span>
          </div>
          <button type="button" @click="refresh" class="btn btn-secondary hover-scale hover-glow" :disabled="loading">
            <Transition name="spin" mode="out-in">
              <span v-if="!loading" key="refresh">🔄 Refresh</span>
              <span v-else key="loading" class="animate-spin">🌀</span>
            </Transition>
          </button>
          <div class="view-selector">
            <select v-model="activeCategory" @change="changeCategory" class="transition-colors">
              <option value="">All Categories</option>
              <option v-for="cat in categories" :key="cat.key" :value="cat.key">{{ cat.name }}</option>
            </select>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Summary Cards -->
    <TransitionGroup name="stagger-fade" tag="div" class="summary-grid">
      <div 
        class="summary-card card-animate card-hover"
        v-for="(item, idx) in summary" 
        :key="idx"
        :style="{ animationDelay: idx * 0.1 + 's' }"
      >
        <div class="summary-icon animate-bounce-in" :style="{ background: item.color + '20', color: item.color, animationDelay: (idx * 0.1 + 0.2) + 's' }">
          {{ item.icon }}
        </div>
        <div class="summary-content">
          <span class="summary-value kpi-value-animate" :style="{ animationDelay: (idx * 0.1 + 0.3) + 's' }">{{ item.value }}</span>
          <span class="summary-label animate-fade-in" :style="{ animationDelay: (idx * 0.1 + 0.4) + 's' }">{{ item.label }}</span>
        </div>
      </div>
    </TransitionGroup>

    <!-- KPI Categories Tabs -->
    <Transition name="fade" appear>
      <div class="categories-tabs" v-if="!activeCategory" v-show="!activeCategory">
        <button type="button" 
          v-for="(cat, idx) in categories" 
          :key="cat.key"
          :class="['tab-btn transition-all hover-lift', { active: activeTab === cat.key }]"
          @click="activeTab = cat.key"
          :style="{ animationDelay: idx * 0.05 + 's' }"
        >
          <span class="animate-bounce-in" :style="{ animationDelay: (idx * 0.05 + 0.1) + 's' }">{{ cat.icon }}</span>
          <span class="animate-fade-in" :style="{ animationDelay: (idx * 0.05 + 0.15) + 's' }">{{ cat.name }}</span>
          <span class="tab-count animate-fade-in" :style="{ animationDelay: (idx * 0.05 + 0.2) + 's' }">{{ getKpiCount(cat.key) }}</span>
        </button>
      </div>
    </Transition>

    <!-- KPI Cards Grid -->
    <div class="kpi-grid">
      <template v-for="(category, catKey) in kpis">
        <Transition name="category-fade" appear>
          <div v-if="!activeCategory || activeCategory === catKey" :key="catKey" class="kpi-category" v-show="!activeCategory || activeCategory === catKey">
            <Transition name="fade">
              <h3 v-if="!activeCategory" class="category-title animate-fade-in-up">
                <span>{{ getCategoryIcon(catKey) }}</span>
                <span>{{ catKey.charAt(0).toUpperCase() + catKey.slice(1) }}</span>
              </h3>
            </Transition>
            
            <TransitionGroup name="stagger-kpi" tag="div" class="kpi-cards">
              <div 
                v-for="(kpi, idx) in category" 
                :key="idx"
                class="kpi-card card-hover"
                :class="{ 
                  'trend-up': kpi.trendDirection === 'up' && !kpi.trend.includes('-'), 
                  'trend-down': kpi.trendDirection === 'down' || kpi.trend.includes('-') 
                }"
                :style="{ animationDelay: idx * 0.05 + 's' }"
              >
                <div class="kpi-header">
                  <div class="kpi-icon animate-bounce-in" :style="{ background: kpi.color + '20', color: kpi.color, animationDelay: (idx * 0.05 + 0.1) + 's' }">
                    {{ kpi.icon }}
                  </div>
                  <div class="kpi-info">
                    <h4 class="animate-fade-in" :style="{ animationDelay: (idx * 0.05 + 0.15) + 's' }">{{ kpi.name }}</h4>
                    <span class="kpi-period animate-fade-in" :style="{ animationDelay: (idx * 0.05 + 0.2) + 's' }">{{ kpi.period }}</span>
                  </div>
                </div>
                
                <div class="kpi-values">
                  <div class="kpi-main-value animate-fade-in-up" :style="{ animationDelay: (idx * 0.05 + 0.25) + 's' }">
                    <span>{{ kpi.formatted }}</span>
                  </div>
                  <Transition name="progress-grow" appear>
                    <div class="kpi-progress" v-if="kpi.progress">
                      <div class="progress-bar animate-progress">
                        <div class="progress-fill" :style="{ width: kpi.progress + '%', background: kpi.color }"></div>
                      </div>
                      <span class="progress-text animate-fade-in" :style="{ animationDelay: (idx * 0.05 + 0.35) + 's' }">{{ kpi.progress.toFixed(1) }}%</span>
                    </div>
                  </Transition>
                  <div class="kpi-target animate-fade-in" v-if="kpi.target" :style="{ animationDelay: (idx * 0.05 + 0.4) + 's' }">
                    <span>Target: {{ kpi.target }}</span>
                  </div>
                </div>

                <div class="kpi-footer">
                  <div class="kpi-trend animate-bounce-in" :style="{ animationDelay: (idx * 0.05 + 0.45) + 's' }">
                    <span v-if="kpi.trendDirection === 'up' && !kpi.trend.includes('-')" class="trend-icon">↑</span>
                    <span v-else-if="kpi.trendDirection === 'down' || kpi.trend.includes('-')" class="trend-icon down">↓</span>
                    <span v-else class="trend-icon">→</span>
                    <span class="trend-value animate-color-pulse">{{ kpi.trend }}</span>
                  </div>
                </div>
              </div>
            </TransitionGroup>
          </div>
        </Transition>
      </template>
    </div>

    <!-- Charts Section -->
    <Transition name="fade" appear>
      <div class="charts-section" v-show="!loading">
        <h2 class="animate-fade-in-up">📈 Visual Analytics</h2>
        <TransitionGroup name="stagger-chart" tag="div" class="charts-grid">
          <!-- Revenue Trend Chart -->
          <div class="chart-card card-animate card-hover" key="revenue" :style="{ animationDelay: '0s' }">
            <h3 class="animate-fade-in">📊 Revenue Trend</h3>
            <div class="chart-placeholder chart-animate">
              <LineChart :data="revenueChart" :options="chartOptions" />
            </div>
          </div>

          <!-- Sales by Category -->
          <div class="chart-card card-animate card-hover" key="sales" :style="{ animationDelay: '0.1s' }">
            <h3 class="animate-fade-in delay-100">🎯 Sales by Category</h3>
            <div class="chart-placeholder chart-animate delay-100">
              <PieChart :data="salesPieChart" :options="pieChartOptions" />
            </div>
          </div>

          <!-- Customer Growth -->
          <div class="chart-card card-animate card-hover" key="customers" :style="{ animationDelay: '0.2s' }">
            <h3 class="animate-fade-in delay-200">👥 Customer Growth</h3>
            <div class="chart-placeholder chart-animate delay-200">
              <BarChart :data="customerBarChart" :options="barChartOptions" />
            </div>
          </div>
        </TransitionGroup>
      </div>
    </Transition>

    <!-- Leaderboard -->
    <Transition name="fade" appear>
      <div class="leaderboard-section" v-show="!loading">
        <h2 class="animate-fade-in-up">🏆 Top Performers</h2>
        <div class="leaderboard">
          <div class="leaderboard-header">
            <span>Rank</span>
            <span>Name</span>
            <span>Score</span>
            <span>Deals</span>
            <span>Revenue</span>
          </div>
          <div class="leaderboard-rows">
            <TransitionGroup name="stagger-leaderboard">
              <div 
                v-for="(person, idx) in leaderboard" 
                :key="idx" 
                class="leaderboard-row table-row-hover"
                :class="{ 'top-3': idx < 3 }"
                :style="{ animationDelay: idx * 0.05 + 's' }"
              >
                <span class="rank animate-bounce-in" :style="{ animationDelay: (idx * 0.05 + 0.1) + 's' }">{{ idx + 1 }}</span>
                <div class="name-cell">
                  <div class="avatar animate-scale" :style="{ background: getAvatarColor(idx), animationDelay: (idx * 0.05 + 0.15) + 's' }">{{ person.avatar }}</div>
                  <span class="animate-fade-in" :style="{ animationDelay: (idx * 0.05 + 0.2) + 's' }">{{ person.name }}</span>
                </div>
                <span class="score animate-fade-in" :style="{ animationDelay: (idx * 0.05 + 0.25) + 's' }">{{ person.score }}</span>
                <span class="animate-fade-in" :style="{ animationDelay: (idx * 0.05 + 0.3) + 's' }">{{ person.deals }}</span>
                <span class="animate-fade-in" :style="{ animationDelay: (idx * 0.05 + 0.35) + 's' }">{{ person.revenue }}</span>
              </div>
            </TransitionGroup>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Heatmap -->
    <Transition name="fade" appear>
      <div class="heatmap-section" v-show="!loading">
        <h2 class="animate-fade-in-up">📊 Module Performance Heatmap</h2>
        <Transition name="heatmap-fade">
          <div class="heatmap" v-show="heatmapData.rows.length > 0">
            <div class="heatmap-header">
              <span v-for="(col, idx) in heatmapData.rows[0]" :key="idx" class="animate-fade-in" :style="{ animationDelay: idx * 0.05 + 's' }">{{ col }}</span>
            </div>
            <TransitionGroup name="heatmap-row">
              <div 
                v-for="(row, rowIdx) in heatmapData.rows.slice(1)" 
                :key="rowIdx" 
                class="heatmap-row"
                :style="{ animationDelay: rowIdx * 0.05 + 's' }"
              >
                <span class="heatmap-label animate-fade-in-left" :style="{ animationDelay: (rowIdx * 0.05 + 0.1) + 's' }">{{ row[0] }}</span>
                <span 
                  v-for="(val, colIdx) in row.slice(1)" 
                  :key="colIdx" 
                  class="heatmap-cell animate-fade-in"
                  :class="getHeatmapClass(val, colIdx)"
                  :style="{ animationDelay: (rowIdx * 0.05 + 0.15 + colIdx * 0.03) + 's' }"
                >
                  {{ val }}
                </span>
              </div>
            </TransitionGroup>
          </div>
        </Transition>
        <div class="heatmap-legend">
          <div v-for="(range, idx) in heatmapLegend" :key="idx" class="legend-item animate-fade-in" :style="{ animationDelay: idx * 0.05 + 's' }">
            <span class="legend-color" :style="{ background: range.color }"></span>
            <span>{{ range.label }}</span>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Alerts Section -->
    <Transition name="fade" appear>
      <div class="alerts-section" v-show="!loading">
        <h2 class="animate-fade-in-up">🔔 Alerts & Notifications</h2>
        <TransitionGroup name="stagger-alerts" tag="div" class="alerts-container">
          <div v-for="(alert, idx) in alerts.critical" :key="'c-' + idx" class="alert-card critical animate-fade-in-right" :style="{ animationDelay: idx * 0.1 + 's' }">
            <div class="alert-header animate-bounce-in" :style="{ animationDelay: (idx * 0.1 + 0.1) + 's' }">
              <span class="animate-pulse">🔴 CRITICAL</span>
              <span>{{ alert.title }}</span>
            </div>
            <div class="alert-body">
              <p class="animate-fade-in" :style="{ animationDelay: (idx * 0.1 + 0.2) + 's' }">{{ alert.message }}</p>
              <p class="alert-meta animate-fade-in" :style="{ animationDelay: (idx * 0.1 + 0.25) + 's' }">KPI: {{ alert.kpi }} | {{ alert.timestamp }}</p>
            </div>
            <div class="alert-footer">
              <button type="button" class="btn btn-sm hover-scale">Acknowledge</button>
              <button type="button" class="btn btn-sm btn-secondary hover-scale">Snooze</button>
            </div>
          </div>

          <div v-for="(alert, idx) in alerts.warning" :key="'w-' + idx" class="alert-card warning animate-fade-in-right" :style="{ animationDelay: (alerts.critical.length + idx) * 0.1 + 's' }">
            <div class="alert-header animate-bounce-in" :style="{ animationDelay: (alerts.critical.length + idx) * 0.1 + 0.1 + 's' }">
              <span class="animate-pulse">🟡 WARNING</span>
              <span>{{ alert.title }}</span>
            </div>
            <div class="alert-body">
              <p class="animate-fade-in" :style="{ animationDelay: (alerts.critical.length + idx) * 0.1 + 0.2 + 's' }">{{ alert.message }}</p>
              <p class="alert-meta animate-fade-in" :style="{ animationDelay: (alerts.critical.length + idx) * 0.1 + 0.25 + 's' }">KPI: {{ alert.kpi }} | {{ alert.timestamp }}</p>
            </div>
            <div class="alert-footer">
              <button type="button" class="btn btn-sm hover-scale">Investigate</button>
            </div>
          </div>

          <div v-for="(alert, idx) in alerts.info" :key="'i-' + idx" class="alert-card info animate-fade-in-right" :style="{ animationDelay: (alerts.critical.length + alerts.warning.length + idx) * 0.1 + 's' }">
            <div class="alert-header animate-bounce-in" :style="{ animationDelay: (alerts.critical.length + alerts.warning.length + idx) * 0.1 + 0.1 + 's' }">
              <span>🟢 INFO</span>
              <span>{{ alert.title }}</span>
            </div>
            <div class="alert-body">
              <p class="animate-fade-in" :style="{ animationDelay: (alerts.critical.length + alerts.warning.length + idx) * 0.1 + 0.2 + 's' }">{{ alert.message }}</p>
              <p class="alert-meta animate-fade-in" :style="{ animationDelay: (alerts.critical.length + alerts.warning.length + idx) * 0.1 + 0.25 + 's' }">KPI: {{ alert.kpi }} | {{ alert.timestamp }}</p>
            </div>
          </div>
        </TransitionGroup>
      </div>
    </Transition>

    <!-- Loading Overlay -->
    <Transition name="fade">
      <div class="loading-overlay" v-if="loading">
        <div class="loading-content animate-fade-in-scale">
          <div class="spinner animate-spin"></div>
          <span class="animate-pulse">Loading KPI Data...</span>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useKpiStore } from '../stores/kpi'

// Mock chart components (in a real app, use Chart.js, ApexCharts, or similar)
const LineChart = { template: '<canvas ref="chart"></canvas>' }
const PieChart = { template: '<canvas ref="chart"></canvas>' }
const BarChart = { template: '<canvas ref="chart"></canvas>' }

const kpiStore = useKpiStore()

// State
const loading = ref(true)
const activeTab = ref('financial')
const activeCategory = ref('')
const categories = ref([])
const kpis = ref({})
const summary = ref({})
const alerts = ref({ critical: [], warning: [], info: [] })
const leaderboard = ref([])
const heatmapData = ref({ rows: [] })
const lastUpdated = ref('')

// Computed
const financialKpis = computed(() => kpis.value.financial || [])
const salesKpis = computed(() => kpis.value.sales || [])
const customersKpis = computed(() => kpis.value.customers || [])
const operationsKpis = computed(() => kpis.value.operations || [])
const technicalKpis = computed(() => kpis.value.technical || [])

const revenueChart = computed(() => ({
  labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
  datasets: [
    {
      label: 'This Year',
      data: [200000, 250000, 300000, 350000, 400000, 450000],
      borderColor: '#3b82f6',
      backgroundColor: 'rgba(59, 130, 246, 0.1)',
      fill: true,
    },
    {
      label: 'Last Year',
      data: [180000, 220000, 260000, 290000, 330000, 360000],
      borderColor: '#8b5cf6',
      backgroundColor: 'rgba(139, 92, 246, 0.1)',
      fill: true,
    },
  ],
}))

const salesPieChart = computed(() => ({
  labels: ['Software', 'Services', 'Consulting', 'Training'],
  datasets: [{
    data: [35, 25, 20, 20],
    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6'],
  }],
}))

const customerBarChart = computed(() => ({
  labels: ['Q1', 'Q2', 'Q3', 'Q4'],
  datasets: [
    {
      label: 'New Customers',
      data: [450, 520, 680, 820],
      backgroundColor: '#10b981',
    },
    {
      label: 'Churned',
      data: [120, 95, 80, 65],
      backgroundColor: '#ef4444',
    },
  ],
}))

const chartOptions = ref({
  responsive: true,
  maintainAspectRatio: false,
})

const pieChartOptions = ref({
  responsive: true,
  maintainAspectRatio: false,
})

const barChartOptions = ref({
  responsive: true,
  maintainAspectRatio: false,
})

const heatmapLegend = computed(() => [
  { color: '#22c55e', label: 'Excellent (>90%)' },
  { color: '#86efac', label: 'Good (80-90%)' },
  { color: '#fbbf24', label: 'Average (70-80%)' },
  { color: '#f87171', label: 'Poor (<70%)' },
])

// Methods
const getKpiCount = (category) => {
  const catKpis = kpis.value[category] || []
  return catKpis.length
}

const getCategoryIcon = (key) => {
  const cat = categories.value.find(c => c.key === key)
  return cat ? cat.icon : '📊'
}

const getAvatarColor = (idx) => {
  const colors = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444']
  return colors[idx % colors.length]
}

const getHeatmapClass = (value, colIdx) => {
  const num = parseFloat(value.replace('%', '').replace(',', ''))
  if (num >= 90) return 'heat-excellent'
  if (num >= 80) return 'heat-good'
  if (num >= 70) return 'heat-average'
  return 'heat-poor'
}

const changeCategory = () => {
  activeTab.value = activeCategory.value
}

const refresh = async () => {
  loading.value = true
  try {
    await kpiStore.fetchAll()
    loadData()
  } finally {
    loading.value = false
  }
}

const loadData = () => {
  categories.value = kpiStore.categories
  kpis.value = kpiStore.kpis
  summary.value = [
    { icon: '💰', label: 'Total Revenue', value: kpiStore.summary.totalRevenue, color: '#10b981' },
    { icon: '👥', label: 'Total Customers', value: kpiStore.summary.totalCustomers, color: '#8b5cf6' },
    { icon: '🛒', label: 'Total Sales', value: kpiStore.summary.totalSales, color: '#3b82f6' },
    { icon: '📦', label: 'Active Projects', value: kpiStore.summary.activeProjects, color: '#f59e0b' },
    { icon: '🖥️', label: 'System Health', value: kpiStore.summary.systemHealth, color: '#10b981' },
  ]
  alerts.value = kpiStore.alerts
  leaderboard.value = kpiStore.leaderboard
  heatmapData.value = kpiStore.heatmap
  lastUpdated.value = kpiStore.lastUpdated
  loading.value = false
}

// Lifecycle
onMounted(async () => {
  await refresh()
})
</script>

<style scoped>
.kpi-dashboard {
  padding: 24px;
  position: relative;
}

/* ==================== ANIMATION TRANSITIONS ==================== */

/* Fade transition */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* Stagger fade for summary cards */
.stagger-fade-move,
.stagger-fade-enter-active,
.stagger-fade-leave-active {
  transition: all 0.5s ease;
}
.stagger-fade-enter-from,
.stagger-fade-leave-to {
  opacity: 0;
  transform: translateY(20px);
}
.stagger-fade-leave-active {
  position: absolute;
}

/* Category fade */
.category-fade-enter-active,
.category-fade-leave-active {
  transition: all 0.3s ease;
}
.category-fade-enter-from,
.category-fade-leave-to {
  opacity: 0;
  transform: translateY(10px);
}

/* Stagger KPI cards */
.stagger-kpi-move,
.stagger-kpi-enter-active,
.stagger-kpi-leave-active {
  transition: all 0.5s ease;
}
.stagger-kpi-enter-from,
.stagger-kpi-leave-to {
  opacity: 0;
  transform: translateX(-20px);
}
.stagger-kpi-leave-active {
  position: absolute;
}

/* Progress grow */
.progress-grow-enter-active {
  transition: all 0.5s ease;
}
.progress-grow-enter-from {
  opacity: 0;
  transform: scaleX(0);
}

/* Stagger charts */
.stagger-chart-move,
.stagger-chart-enter-active,
.stagger-chart-leave-active {
  transition: all 0.5s ease;
}
.stagger-chart-enter-from,
.stagger-chart-leave-to {
  opacity: 0;
  transform: translateY(20px);
}
.stagger-chart-leave-active {
  position: absolute;
}

/* Stagger leaderboard */
.stagger-leaderboard-move,
.stagger-leaderboard-enter-active,
.stagger-leaderboard-leave-active {
  transition: all 0.5s ease;
}
.stagger-leaderboard-enter-from,
.stagger-leaderboard-leave-to {
  opacity: 0;
  transform: translateX(-20px);
}
.stagger-leaderboard-leave-active {
  position: absolute;
}

/* Heatmap fade */
.heatmap-fade-enter-active,
.heatmap-fade-leave-active {
  transition: opacity 0.3s ease;
}
.heatmap-fade-enter-from,
.heatmap-fade-leave-to {
  opacity: 0;
}

/* Heatmap row */
.heatmap-row-move,
.heatmap-row-enter-active,
.heatmap-row-leave-active {
  transition: all 0.3s ease;
}
.heatmap-row-enter-from,
.heatmap-row-leave-to {
  opacity: 0;
  transform: translateX(-10px);
}
.heatmap-row-leave-active {
  position: absolute;
}

/* Stagger alerts */
.stagger-alerts-move,
.stagger-alerts-enter-active,
.stagger-alerts-leave-active {
  transition: all 0.5s ease;
}
.stagger-alerts-enter-from,
.stagger-alerts-leave-to {
  opacity: 0;
  transform: translateX(20px);
}
.stagger-alerts-leave-active {
  position: absolute;
}

/* Spin transition */
.spin-enter-active,
.spin-leave-active {
  transition: all 0.2s ease;
}
.spin-enter-from,
.spin-leave-to {
  opacity: 0;
  transform: rotate(-90deg);
}

.dashboard-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24px;
  flex-wrap: wrap;
  gap: 16px;
}

.dashboard-header h1 {
  font-size: 28px;
  font-weight: 800;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 8px;
}

.dashboard-header .subtitle {
  font-size: 14px;
  color: var(--theme-textSecondary);
  margin: 4px 0 0 0;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 12px;
}

.last-updated {
  font-size: 13px;
  color: var(--theme-textSecondary);
}

.last-updated span {
  display: flex;
  align-items: center;
  gap: 4px;
}

.view-selector select {
  padding: 8px 12px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 14px;
  cursor: pointer;
}

.view-selector select:focus {
  outline: none;
  border-color: var(--theme-accent1);
}

/* Summary Grid */
.summary-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.summary-card {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px 20px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  transition: all 0.3s ease;
}

.summary-card:hover {
  border-color: var(--theme-accent1);
  box-shadow: var(--theme-glow);
  transform: translateY(-2px);
}

.summary-icon {
  width: 44px;
  height: 44px;
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
}

.summary-content {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.summary-value {
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
  background: var(--theme-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.summary-label {
  font-size: 12px;
  color: var(--theme-textSecondary);
}

/* Category Tabs */
.categories-tabs {
  display: flex;
  gap: 8px;
  margin-bottom: 24px;
  flex-wrap: wrap;
}

.tab-btn {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 10px 16px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  color: var(--theme-text);
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
}

.tab-btn:hover {
  border-color: var(--theme-accent1);
  background: var(--theme-surface);
}

.tab-btn.active {
  background: var(--theme-gradient);
  border-color: transparent;
  color: white;
}

.tab-count {
  padding: 2px 8px;
  background: var(--theme-surface);
  border-radius: var(--radius-full);
  font-size: 11px;
  color: var(--theme-textSecondary);
}

.tab-btn.active .tab-count {
  background: rgba(255,255,255,0.2);
  color: white;
}

/* KPI Grid */
.kpi-grid {
  margin-bottom: 24px;
}

.kpi-category {
  margin-bottom: 24px;
}

.kpi-category:last-child {
  margin-bottom: 0;
}

.category-title {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
  margin-bottom: 16px;
  padding: 12px 16px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
}

.kpi-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 16px;
}

.kpi-card {
  padding: 20px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  transition: all 0.3s ease;
}

.kpi-card:hover {
  border-color: var(--theme-accent1);
  box-shadow: var(--theme-glow);
  transform: translateY(-2px);
}

.kpi-card.trend-up {
  border-left: 4px solid #10b981;
}

.kpi-card.trend-down {
  border-left: 4px solid #ef4444;
}

.kpi-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
}

.kpi-icon {
  width: 40px;
  height: 40px;
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.kpi-info {
  flex: 1;
}

.kpi-info h4 {
  font-size: 14px;
  font-weight: 600;
  color: var(--theme-text);
  margin: 0 0 4px 0;
}

.kpi-period {
  font-size: 11px;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.kpi-values {
  margin-bottom: 16px;
}

.kpi-main-value {
  font-size: 28px;
  font-weight: 800;
  color: var(--theme-text);
  background: var(--theme-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: 8px;
}

.kpi-progress {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 8px;
}

.progress-bar {
  flex: 1;
  height: 8px;
  background: var(--theme-surface);
  border-radius: 4px;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  border-radius: 4px;
  transition: width 1s ease-in-out;
}

.progress-text {
  font-size: 12px;
  font-weight: 600;
  color: var(--theme-text);
  min-width: 40px;
  text-align: right;
}

.kpi-target {
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.kpi-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.kpi-trend {
  display: flex;
  align-items: center;
  gap: 4px;
  font-size: 13px;
}

.trend-icon {
  font-size: 14px;
}

.trend-icon.down {
  color: #ef4444;
}

.trend-value {
  font-weight: 600;
  color: var(--theme-text);
}

.kpi-card.trend-up .trend-value {
  color: #10b981;
}

.kpi-card.trend-down .trend-value {
  color: #ef4444;
}

/* Charts Section */
.charts-section {
  margin-bottom: 24px;
}

.charts-section h2 {
  font-size: 20px;
  font-weight: 700;
  color: var(--theme-text);
  margin-bottom: 16px;
}

.charts-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 16px;
}

.chart-card {
  padding: 20px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
}

.chart-card h3 {
  font-size: 16px;
  font-weight: 600;
  color: var(--theme-text);
  margin-bottom: 16px;
}

.chart-placeholder {
  height: 250px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--theme-surface);
  border-radius: var(--radius-md);
  color: var(--theme-textSecondary);
}

/* Leaderboard */
.leaderboard-section {
  margin-bottom: 24px;
}

.leaderboard-section h2 {
  font-size: 20px;
  font-weight: 700;
  color: var(--theme-text);
  margin-bottom: 16px;
}

.leaderboard {
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  overflow: hidden;
}

.leaderboard-header {
  display: grid;
  grid-template-columns: 60px 200px 1fr 1fr 1fr;
  gap: 16px;
  padding: 16px 20px;
  background: var(--theme-surface);
  font-size: 12px;
  font-weight: 600;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  border-bottom: 1px solid var(--theme-border);
}

.leaderboard-rows {
  display: flex;
  flex-direction: column;
}

.leaderboard-row {
  display: grid;
  grid-template-columns: 60px 200px 1fr 1fr 1fr;
  gap: 16px;
  padding: 16px 20px;
  align-items: center;
  border-bottom: 1px solid var(--theme-border);
  transition: background 0.2s ease;
}

.leaderboard-row:hover {
  background: var(--theme-bgCardHover);
}

.leaderboard-row.top-3 {
  background: var(--theme-gradientSubtle);
}

.rank {
  font-size: 16px;
  font-weight: 700;
  color: var(--theme-text);
}

.name-cell {
  display: flex;
  align-items: center;
  gap: 10px;
}

.avatar {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 12px;
  font-weight: 600;
}

.name-cell span {
  font-size: 14px;
  font-weight: 500;
  color: var(--theme-text);
}

.score {
  font-size: 14px;
  font-weight: 600;
  color: var(--theme-accent1);
}

/* Heatmap */
.heatmap-section {
  margin-bottom: 24px;
}

.heatmap-section h2 {
  font-size: 20px;
  font-weight: 700;
  color: var(--theme-text);
  margin-bottom: 16px;
}

.heatmap {
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  overflow: hidden;
}

.heatmap-header {
  display: grid;
  grid-template-columns: 150px repeat(4, 1fr);
  gap: 1px;
  padding: 12px 16px;
  background: var(--theme-surface);
  font-size: 12px;
  font-weight: 600;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  border-bottom: 2px solid var(--theme-border);
}

.heatmap-row {
  display: grid;
  grid-template-columns: 150px repeat(4, 1fr);
  gap: 1px;
  align-items: center;
}

.heatmap-label {
  padding: 12px 16px;
  background: var(--theme-bgCard);
  font-size: 13px;
  font-weight: 500;
  color: var(--theme-text);
}

.heatmap-cell {
  padding: 12px 16px;
  background: var(--theme-bgCard);
  font-size: 13px;
  font-weight: 600;
  color: var(--theme-text);
  text-align: center;
}

.heatmap-cell.heat-excellent {
  background: #22c55e;
  color: white;
}

.heatmap-cell.heat-good {
  background: #86efac;
  color: #065f46;
}

.heatmap-cell.heat-average {
  background: #fbbf24;
  color: #78350f;
}

.heatmap-cell.heat-poor {
  background: #f87171;
  color: white;
}

.heatmap-legend {
  display: flex;
  gap: 16px;
  margin-top: 16px;
  justify-content: flex-end;
}

.legend-item {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.legend-color {
  width: 20px;
  height: 20px;
  border-radius: 4px;
}

/* Alerts */
.alerts-section {
  margin-bottom: 24px;
}

.alerts-section h2 {
  font-size: 20px;
  font-weight: 700;
  color: var(--theme-text);
  margin-bottom: 16px;
}

.alerts-container {
  display: grid;
  gap: 16px;
}

.alert-card {
  padding: 20px;
  border-radius: var(--radius-lg);
  border-left: 4px solid;
}

.alert-card.critical {
  background: #fef2f2;
  border-left-color: #dc2626;
  border: 1px solid #fecaca;
}

.alert-card.warning {
  background: #fef9c3;
  border-left-color: #d97706;
  border: 1px solid #fde68a;
}

.alert-card.info {
  background: #ecfdf5;
  border-left-color: #059669;
  border: 1px solid #a7f3d0;
}

.alert-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 12px;
}

.alert-header span:first-child {
  font-size: 12px;
  font-weight: 600;
  padding: 4px 8px;
  border-radius: var(--radius-full);
  background: rgba(220, 38, 38, 0.1);
  color: #dc2626;
}

.alert-card.warning .alert-header span:first-child {
  background: rgba(217, 119, 6, 0.1);
  color: #d97706;
}

.alert-card.info .alert-header span:first-child {
  background: rgba(5, 150, 105, 0.1);
  color: #059669;
}

.alert-header span:last-child {
  font-size: 14px;
  font-weight: 600;
  color: var(--theme-text);
}

.alert-body {
  margin-bottom: 12px;
}

.alert-body p {
  font-size: 13px;
  color: var(--theme-textSecondary);
  margin: 0 0 4px 0;
}

.alert-meta {
  font-size: 11px;
  color: var(--theme-textSecondary);
}

.alert-footer {
  display: flex;
  gap: 8px;
  justify-content: flex-end;
}

.alert-footer .btn {
  padding: 6px 12px;
  font-size: 12px;
}

/* Loading Overlay */
.loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10000;
}

.loading-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
  background: var(--theme-bgCard);
  padding: 32px;
  border-radius: var(--radius-lg);
  border: 1px solid var(--theme-border);
}

.spinner {
  width: 40px;
  height: 40px;
  border: 3px solid var(--theme-border);
  border-top-color: var(--theme-accent1);
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 1024px) {
  .categories-tabs {
    display: none;
  }
  
  .kpi-cards {
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  }
  
  .charts-grid {
    grid-template-columns: 1fr;
  }
  
  .leaderboard-header,
  .leaderboard-row {
    grid-template-columns: 50px 150px 1fr 1fr;
    gap: 8px;
  }
  
  .name-cell span {
    font-size: 12px;
  }
}

@media (max-width: 640px) {
  .dashboard-header h1 {
    font-size: 20px;
  }
  
  .header-right {
    flex-direction: column;
    gap: 8px;
  }
  
  .summary-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .kpi-cards {
    grid-template-columns: 1fr;
  }
  
  .heatmap-header,
  .heatmap-row {
    grid-template-columns: 120px repeat(2, 1fr);
    gap: 1px;
  }
  
  .heatmap-cell:nth-child(n+3) {
    display: none;
  }
}
</style>
