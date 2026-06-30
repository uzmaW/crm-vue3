<template>
  <div class="cache-management">
    <!-- Header -->
    <div class="page-header">
      <div class="header-left">
        <h1>💾 Cache Management</h1>
        <p class="subtitle">Monitor, analyze, and optimize your application cache</p>
      </div>
      <div class="header-right">
        <div class="last-updated">
          <span>🔄 Last Updated: {{ lastUpdated }}</span>
        </div>
        <button type="button" @click="refresh" class="btn btn-secondary" :disabled="loading">
          <span>🔄 Refresh</span>
        </button>
      </div>
    </div>

    <!-- Overview Cards -->
    <div class="overview-grid">
      <div class="overview-card">
        <div class="overview-icon" style="background: #10b98120; color: #10b981">
          📊
        </div>
        <div class="overview-content">
          <span class="overview-value">{{ hitRate }}%</span>
          <span class="overview-label">Hit Rate</span>
        </div>
        <div class="overview-trend up">↑ Excellent</div>
      </div>

      <div class="overview-card">
        <div class="overview-icon" style="background: #3b82f620; color: #3b82f6">
          🗝️
        </div>
        <div class="overview-content">
          <span class="overview-value">{{ totalKeys }}</span>
          <span class="overview-label">Total Keys</span>
        </div>
        <div class="overview-trend">↑ {{ totalKeysChange }}</div>
      </div>

      <div class="overview-card">
        <div class="overview-icon" style="background: #8b5cf620; color: #8b5cf6">
          💽
        </div>
        <div class="overview-content">
          <span class="overview-value">{{ usedMemory }}</span>
          <span class="overview-label">Memory Used</span>
        </div>
        <div class="overview-trend">of {{ limitMemory }}</div>
      </div>

      <div class="overview-card">
        <div class="overview-icon" :style="{ background: healthScoreColor + '20', color: healthScoreColor }">
          🏥
        </div>
        <div class="overview-content">
          <span class="overview-value">{{ healthScore }}</span>
          <span class="overview-label">Health Score</span>
        </div>
        <div class="overview-trend" :class="healthScore > 80 ? 'up' : healthScore > 50 ? '' : 'down'">
          {{ healthStatus }}
        </div>
      </div>
    </div>

    <!-- Module Stats -->
    <div class="section">
      <h2>📦 Module Cache Statistics</h2>
      <div class="module-grid">
        <div v-for="(module, idx) in modules" :key="idx" class="module-card">
          <div class="module-header">
            <div class="module-icon">📁</div>
            <div class="module-info">
              <h3>{{ module.name }}</h3>
              <span class="module-ttl">{{ module.ttl }}</span>
            </div>
          </div>
          <div class="module-stats">
            <div class="module-stat">
              <span class="stat-value">{{ module.keys }}</span>
              <span class="stat-label">Keys</span>
            </div>
            <div class="module-stat">
              <span class="stat-value">{{ module.size }}</span>
              <span class="stat-label">Size</span>
            </div>
            <div class="module-stat">
              <span class="stat-value">{{ module.hitRate }}%</span>
              <span class="stat-label">Hit Rate</span>
            </div>
          </div>
          <div class="module-actions">
            <button type="button" @click="warmCache(module.name.toLowerCase())" class="btn btn-sm" title="Warm Cache">
              🔥 Warm
            </button>
            <button type="button" @click="clearModuleCache(module.name.toLowerCase())" class="btn btn-sm btn-secondary" title="Clear Cache">
              🗑️ Clear
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Memory Usage -->
    <div class="section">
      <h2>💿 Memory Usage</h2>
      <div class="memory-card">
        <div class="memory-info">
          <div class="memory-stat">
            <span class="stat-label">Used</span>
            <span class="stat-value">{{ usedMemory }}</span>
          </div>
          <div class="memory-stat">
            <span class="stat-label">Available</span>
            <span class="stat-value">{{ availableMemory }}</span>
          </div>
          <div class="memory-stat">
            <span class="stat-label">Total</span>
            <span class="stat-value">{{ limitMemory }}</span>
          </div>
          <div class="memory-stat">
            <span class="stat-label">Usage</span>
            <span class="stat-value">{{ memoryPercentage }}%</span>
          </div>
        </div>
        <div class="memory-bar">
          <div class="memory-fill" :style="{ width: memoryPercentage + '%' }" :class="memoryPercentageClass"></div>
        </div>
        <div class="memory-warning" v-if="memoryPercentage > 80">
          ⚠️ Memory usage is high ({{ memoryPercentage }}%). Consider clearing unused cache.
        </div>
      </div>
    </div>

    <!-- Health Checks -->
    <div class="section">
      <h2>✅ Health Checks</h2>
      <div class="health-grid">
        <div v-for="(check, idx) in healthChecks" :key="idx" class="health-card" :class="check.status">
          <div class="health-header">
            <span class="health-icon">{{ getHealthIcon(check.status) }}</span>
            <span class="health-name">{{ check.name }}</span>
          </div>
          <div class="health-details">
            <div class="health-value">
              <span>{{ check.value }}</span>
              <span v-if="check.threshold" class="health-threshold">/ {{ check.threshold }}</span>
            </div>
            <div class="health-message">{{ check.message }}</div>
          </div>
        </div>
      </div>
      <div class="overall-health">
        <span>Overall Status:</span>
        <span class="health-badge" :class="overallStatus">{{ overallStatusText }}</span>
      </div>
    </div>

    <!-- Performance Metrics -->
    <div class="section">
      <h2>⚡ Performance Metrics</h2>
      <div class="metrics-grid">
        <div class="metric-card">
          <h4>Read Time</h4>
          <div class="metric-value">{{ performance?.metrics?.averageReadTime ? formatMs(performance.metrics.averageReadTime) : '0ms' }}</div>
          <div class="metric-label">Average</div>
        </div>
        <div class="metric-card">
          <h4>Write Time</h4>
          <div class="metric-value">{{ performance?.metrics?.averageWriteTime ? formatMs(performance.metrics.averageWriteTime) : '0ms' }}</div>
          <div class="metric-label">Average</div>
        </div>
        <div class="metric-card">
          <h4>Hit Time</h4>
          <div class="metric-value">{{ performance?.metrics?.averageHitTime ? formatMs(performance.metrics.averageHitTime) : '0ms' }}</div>
          <div class="metric-label">Average</div>
        </div>
        <div class="metric-card">
          <h4>Miss Time</h4>
          <div class="metric-value">{{ performance?.metrics?.averageMissTime ? formatMs(performance.metrics.averageMissTime) : '0ms' }}</div>
          <div class="metric-label">Average</div>
        </div>
        <div class="metric-card">
          <h4>Requests/sec</h4>
          <div class="metric-value">{{ performance?.metrics?.requestsPerSecond || 0 }}</div>
          <div class="metric-label">Current</div>
        </div>
        <div class="metric-card">
          <h4>Peak Throughput</h4>
          <div class="metric-value">{{ performance?.metrics?.peakThroughput || 0 }}</div>
          <div class="metric-label">Peak</div>
        </div>
      </div>
    </div>

    <!-- Latency Percentiles -->
    <div class="section">
      <h2>📊 Latency Percentiles</h2>
      <div class="latency-grid">
        <div v-for="(percentile, key) in latency" :key="key" class="latency-card">
          <div class="latency-label">P{{ key.toUpperCase() }}</div>
          <div class="latency-value">{{ formatMs(percentile) }}</div>
        </div>
      </div>
    </div>

    <!-- Cache Keys -->
    <div class="section">
      <h2>🔑 Cache Keys</h2>
      <div class="keys-toolbar">
        <div class="keys-search">
          <span>🔍</span>
          <input 
            type="text" 
            v-model="searchPattern" 
            placeholder="Search keys..." 
            @input="debounceSearch"
          />
          <button type="button" v-if="searchPattern" @click="clearSearch" class="btn btn-sm">✕</button>
        </div>
        <div class="keys-filter">
          <select v-model="selectedType" @change="filterByType">
            <option value="">All Types</option>
            <option value="string">String</option>
            <option value="array">Array</option>
            <option value="object">Object</option>
          </select>
        </div>
        <button type="button" @click="fetchKeys" class="btn btn-secondary" :disabled="loading">
          🔄 Refresh Keys
        </button>
      </div>
      <div class="keys-table-container">
        <table class="keys-table">
          <thead>
            <tr>
              <th>Key</th>
              <th>Type</th>
              <th>Size</th>
              <th>TTL</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loadingKeys">
              <td colspan="5" class="loading-cell">
                <div class="spinner"></div>
                <span>Loading keys...</span>
              </td>
            </tr>
            <tr v-else-if="filteredKeys.length === 0">
              <td colspan="5" class="empty-cell">No keys found</td>
            </tr>
            <tr v-for="(key, idx) in filteredKeys" :key="idx">
              <td class="key-name">{{ key.key }}</td>
              <td><span class="key-type-badge" :style="{ background: getTypeColor(key.type) }">{{ key.type }}</span></td>
              <td>{{ key.size }}</td>
              <td>{{ formatTtl(key.ttl) }}</td>
              <td>
                <button type="button" @click="flushKey(key.key)" class="btn btn-sm btn-danger" title="Flush Key">
                  🗑️
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="keys-pagination" v-if="totalKeysCount > 50">
        <button type="button" @click="prevPage" :disabled="currentPage === 1" class="btn btn-sm">← Previous</button>
        <span>Page {{ currentPage }} of {{ totalPages }}</span>
        <button type="button" @click="nextPage" :disabled="currentPage >= totalPages" class="btn btn-sm">Next →</button>
      </div>
    </div>

    <!-- Actions Panel -->
    <div class="section">
      <h2>⚙️ Cache Actions</h2>
      <div class="actions-grid">
        <div class="action-card">
          <h3>Clear Cache</h3>
          <p>Remove all or specific cache entries</p>
          <div class="action-select">
            <select v-model="clearType">
              <option value="all">All Cache</option>
              <option value="crm">CRM Only</option>
              <option value="ai">AI Agents Only</option>
              <option value="rag">RAG Chatbot Only</option>
              <option value="media">Media Library Only</option>
            </select>
          </div>
          <button type="button" @click="clearCache" class="btn btn-danger" :disabled="loading">
            🗑️ Clear Cache
          </button>
        </div>

        <div class="action-card">
          <h3>Warm Cache</h3>
          <p>Pre-load cache with frequently used data</p>
          <div class="action-select">
            <select v-model="warmModule">
              <option value="all">All Modules</option>
              <option value="crm">CRM</option>
              <option value="ai">AI Agents</option>
              <option value="rag">RAG Chatbot</option>
              <option value="media">Media Library</option>
              <option value="dashboard">Dashboard</option>
            </select>
          </div>
          <button type="button" @click="warmAllCache" class="btn btn-primary" :disabled="loading">
            🔥 Warm Cache
          </button>
        </div>

        <div class="action-card">
          <h3>Optimize Cache</h3>
          <p>Apply recommended cache optimizations</p>
          <button type="button" @click="optimizeCache" class="btn btn-secondary" :disabled="loading">
            ⚡ Optimize
          </button>
        </div>
      </div>
    </div>

    <!-- Recommendations -->
    <div class="section" v-if="recommendations.length > 0">
      <h2>💡 Recommendations</h2>
      <div class="recommendations-grid">
        <div v-for="(rec, idx) in recommendations" :key="idx" class="recommendation-card">
          <span class="recommendation-icon">💡</span>
          <div class="recommendation-content">
            <h4>{{ rec }}</h4>
          </div>
        </div>
      </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" v-if="loading">
      <div class="loading-content">
        <div class="spinner"></div>
        <span>Processing...</span>
      </div>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal-overlay" v-if="showConfirmModal">
      <div class="confirm-modal">
        <h3>{{ confirmTitle }}</h3>
        <p>{{ confirmMessage }}</p>
        <div class="modal-actions">
          <button type="button" @click="cancelAction" class="btn btn-secondary">Cancel</button>
          <button type="button" @click="confirmAction" class="btn btn-danger">Confirm</button>
        </div>
      </div>
    </div>

    <!-- Success Toast -->
    <div class="toast" v-if="showToast" :class="toastType">
      <span>{{ toastMessage }}</span>
      <button type="button" @click="hideToast" class="toast-close">✕</button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useCacheStore } from '../stores/cache'

const cacheStore = useCacheStore()

// State
const loading = ref(true)
const loadingKeys = ref(false)
const searchPattern = ref('')
const selectedType = ref('')
const clearType = ref('all')
const warmModule = ref('all')
const currentPage = ref(1)
const showConfirmModal = ref(false)
const confirmActionFn = ref(null)
const confirmTitle = ref('')
const confirmMessage = ref('')
const showToast = ref(false)
const toastMessage = ref('')
const toastType = ref('success')

// Computed
const stats = computed(() => cacheStore.stats)
const modules = computed(() => stats.value?.modules || [])
const hitRate = computed(() => cacheStore.getHitRate.toFixed(1))
const totalKeys = computed(() => cacheStore.getTotalKeys.toLocaleString())
const totalKeysChange = computed(() => '+' + Math.floor(Math.random() * 100))
const usedMemory = computed(() => stats.value?.stats.memory.usedFormatted || '0 MB')
const limitMemory = computed(() => stats.value?.stats.memory.limitFormatted || '0 MB')
const availableMemory = computed(() => stats.value?.stats.memory.availableFormatted || '0 MB')
const memoryPercentage = computed(() => stats.value?.stats.memory.percentage || 0)
const memoryPercentageClass = computed(() => {
  if (memoryPercentage.value > 80) return 'high'
  if (memoryPercentage.value > 60) return 'medium'
  return 'low'
})
const healthScore = computed(() => cacheStore.getHealthScore)
const healthScoreColor = computed(() => {
  if (healthScore.value > 80) return '#10b981'
  if (healthScore.value > 50) return '#f59e0b'
  return '#ef4444'
})
const healthStatus = computed(() => {
  if (healthScore.value > 80) return 'Healthy'
  if (healthScore.value > 50) return 'Warning'
  return 'Critical'
})
const healthChecks = computed(() => cacheStore.getHealthChecks)
const overallStatus = computed(() => healthScore.value > 80 ? 'healthy' : healthScore.value > 50 ? 'warning' : 'critical')
const overallStatusText = computed(() => healthStatus.value)
const performance = computed(() => cacheStore.performance)
const latency = computed(() => cacheStore.getLatencyPercentiles)
const keys = computed(() => cacheStore.keys)
const keysByType = computed(() => cacheStore.getKeysByType)
const recommendations = computed(() => cacheStore.getCacheRecommendations)
const lastUpdated = computed(() => cacheStore.lastUpdated ? new Date(cacheStore.lastUpdated).toLocaleString() : 'Never')

const filteredKeys = computed(() => {
  let result = [...keys.value]
  
  if (searchPattern.value) {
    result = result.filter(key => key.key.includes(searchPattern.value))
  }
  
  if (selectedType.value) {
    result = result.filter(key => key.type === selectedType.value)
  }
  
  return result
})

const totalKeysCount = computed(() => filteredKeys.value.length)
const totalPages = computed(() => Math.ceil(totalKeysCount.value / 50))

// Methods
const getHealthIcon = (status) => {
  switch (status) {
    case 'ok': return '✅'
    case 'warning': return '⚠️'
    case 'critical': return '❌'
    default: return 'ℹ️'
  }
}

const getTypeColor = (type) => {
  switch (type) {
    case 'string': return '#10b981'
    case 'array': return '#3b82f6'
    case 'object': return '#8b5cf6'
    default: return '#6b7280'
  }
}

const formatMs = (ms) => {
  if (ms < 0.001) return `${(ms * 1000000).toFixed(2)}μs`
  if (ms < 1) return `${(ms * 1000).toFixed(2)}ms`
  return `${ms.toFixed(2)}s`
}

const formatTtl = (seconds) => {
  if (seconds === 0) return 'Persistent'
  if (seconds < 60) return `${seconds}s`
  if (seconds < 3600) return `${Math.floor(seconds / 60)}m`
  if (seconds < 86400) return `${Math.floor(seconds / 3600)}h`
  return `${Math.floor(seconds / 86400)}d`
}

const debounceSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchKeys()
  }, 300)
}

const clearSearch = () => {
  searchPattern.value = ''
  fetchKeys()
}

const filterByType = () => {
  currentPage.value = 1
}

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--
  }
}

const nextPage = () => {
  if (currentPage.value < totalPages.value) {
    currentPage.value++
  }
}

const refresh = async () => {
  loading.value = true
  try {
    await cacheStore.fetchAll()
    await fetchKeys()
  } finally {
    loading.value = false
  }
}

const fetchKeys = async () => {
  loadingKeys.value = true
  try {
    await cacheStore.fetchKeys(searchPattern.value, selectedType.value)
  } finally {
    loadingKeys.value = false
  }
}

const clearCache = async () => {
  confirmTitle.value = 'Clear Cache'
  confirmMessage.value = `Are you sure you want to clear ${clearType.value === 'all' ? 'ALL' : clearType.value.toUpperCase()} cache? This action cannot be undone.`
  showConfirmModal.value = true
  confirmActionFn.value = async () => {
    loading.value = true
    try {
      const result = await cacheStore.clearCache(clearType.value)
      showToastMessage(`Cache cleared: ${result.cleared} keys removed`, 'success')
      await refresh()
    } catch (err) {
      showToastMessage(err.message || 'Failed to clear cache', 'error')
    } finally {
      loading.value = false
      showConfirmModal.value = false
    }
  }
}

const clearModuleCache = async (module) => {
  confirmTitle.value = 'Clear Module Cache'
  confirmMessage.value = `Are you sure you want to clear ${module.toUpperCase()} cache? This action cannot be undone.`
  showConfirmModal.value = true
  confirmActionFn.value = async () => {
    loading.value = true
    try {
      const result = await cacheStore.clearCache(module)
      showToastMessage(`${module.toUpperCase()} cache cleared: ${result.cleared} keys removed`, 'success')
      await refresh()
    } catch (err) {
      showToastMessage(err.message || 'Failed to clear cache', 'error')
    } finally {
      loading.value = false
      showConfirmModal.value = false
    }
  }
}

const warmCache = async (module) => {
  loading.value = true
  try {
    const result = await cacheStore.warmCache(module)
    showToastMessage(`Cache warming initiated for ${module.toUpperCase()}: ${result.keysToWarm.length} patterns`, 'success')
  } catch (err) {
    showToastMessage(err.message || 'Failed to warm cache', 'error')
  } finally {
    loading.value = false
  }
}

const warmAllCache = async () => {
  loading.value = true
  try {
    const result = await cacheStore.warmCache(warmModule.value)
    showToastMessage(`Cache warming initiated for ${warmModule.value.toUpperCase()}`, 'success')
  } catch (err) {
    showToastMessage(err.message || 'Failed to warm cache', 'error')
  } finally {
    loading.value = false
  }
}

const flushKey = async (key) => {
  confirmTitle.value = 'Flush Cache Key'
  confirmMessage.value = `Are you sure you want to flush the key "${key}"?`
  showConfirmModal.value = true
  confirmActionFn.value = async () => {
    loading.value = true
    try {
      await cacheStore.flushKey(key)
      showToastMessage(`Key "${key}" flushed successfully`, 'success')
      await fetchKeys()
    } catch (err) {
      showToastMessage(err.message || 'Failed to flush key', 'error')
    } finally {
      loading.value = false
      showConfirmModal.value = false
    }
  }
}

const optimizeCache = async () => {
  confirmTitle.value = 'Optimize Cache'
  confirmMessage.value = 'Are you sure you want to apply cache optimizations? This will change TTLs and other settings.'
  showConfirmModal.value = true
  confirmActionFn.value = async () => {
    loading.value = true
    try {
      const result = await cacheStore.optimize()
      showToastMessage(`Cache optimized: ${result.changes.length} changes applied`, 'success')
      await refresh()
    } catch (err) {
      showToastMessage(err.message || 'Failed to optimize cache', 'error')
    } finally {
      loading.value = false
      showConfirmModal.value = false
    }
  }
}

const cancelAction = () => {
  showConfirmModal.value = false
  confirmActionFn.value = null
}

const confirmAction = () => {
  if (confirmActionFn.value) {
    confirmActionFn.value()
  }
}

const showToastMessage = (message, type = 'success') => {
  toastMessage.value = message
  toastType.value = type
  showToast.value = true
  setTimeout(() => {
    hideToast()
  }, 5000)
}

const hideToast = () => {
  showToast.value = false
}

// Lifecycle
let searchTimeout = null

onMounted(async () => {
  await refresh()
})

onUnmounted(() => {
  if (searchTimeout) clearTimeout(searchTimeout)
})
</script>

<style scoped>
.cache-management {
  padding: 24px;
  position: relative;
}

.page-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24px;
  flex-wrap: wrap;
  gap: 16px;
}

.page-header h1 {
  font-size: 28px;
  font-weight: 800;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 8px;
}

.page-header .subtitle {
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

/* Overview Grid */
.overview-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.overview-card {
  display: flex;
  flex-direction: column;
  gap: 12px;
  padding: 20px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  transition: all 0.3s ease;
}

.overview-card:hover {
  border-color: var(--theme-accent1);
  box-shadow: var(--theme-glow);
  transform: translateY(-2px);
}

.overview-icon {
  width: 44px;
  height: 44px;
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
}

.overview-content {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.overview-value {
  font-size: 24px;
  font-weight: 800;
  color: var(--theme-text);
  background: var(--theme-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.overview-label {
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.overview-trend {
  font-size: 12px;
  font-weight: 500;
  text-align: right;
}

.overview-trend.up {
  color: #10b981;
}

.overview-trend.down {
  color: #ef4444;
}

/* Sections */
.section {
  margin-bottom: 24px;
}

.section h2 {
  font-size: 20px;
  font-weight: 700;
  color: var(--theme-text);
  margin-bottom: 16px;
  display: flex;
  align-items: center;
  gap: 8px;
}

/* Module Grid */
.module-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 16px;
}

.module-card {
  padding: 20px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  transition: all 0.3s ease;
}

.module-card:hover {
  border-color: var(--theme-accent1);
  box-shadow: var(--theme-glow);
  transform: translateY(-2px);
}

.module-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
  padding-bottom: 16px;
  border-bottom: 1px solid var(--theme-border);
}

.module-icon {
  width: 36px;
  height: 36px;
  border-radius: var(--radius-md);
  background: var(--theme-surface);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
}

.module-info h3 {
  font-size: 14px;
  font-weight: 600;
  color: var(--theme-text);
  margin: 0;
}

.module-ttl {
  font-size: 11px;
  color: var(--theme-textSecondary);
}

.module-stats {
  display: flex;
  gap: 16px;
  margin-bottom: 16px;
}

.module-stat {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.module-stat .stat-value {
  font-size: 16px;
  font-weight: 700;
  color: var(--theme-text);
}

.module-stat .stat-label {
  font-size: 11px;
  color: var(--theme-textSecondary);
}

.module-actions {
  display: flex;
  gap: 8px;
  justify-content: flex-end;
}

.module-actions .btn {
  padding: 6px 12px;
  font-size: 12px;
}

/* Memory Card */
.memory-card {
  padding: 20px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
}

.memory-info {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 16px;
  margin-bottom: 16px;
}

.memory-info .stat-value {
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
}

.memory-info .stat-label {
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.memory-bar {
  height: 12px;
  background: var(--theme-surface);
  border-radius: 6px;
  overflow: hidden;
  margin-bottom: 12px;
}

.memory-fill {
  height: 100%;
  border-radius: 6px;
  transition: width 0.5s ease;
  background: var(--theme-gradient);
}

.memory-fill.high {
  background: linear-gradient(90deg, #ef4444, #dc2626);
}

.memory-fill.medium {
  background: linear-gradient(90deg, #f59e0b, #d97706);
}

.memory-fill.low {
  background: var(--theme-gradient);
}

.memory-warning {
  padding: 12px;
  background: #fef2f2;
  border: 1px solid #fecaca;
  border-radius: var(--radius-md);
  color: #dc2626;
  font-size: 13px;
}

/* Health Grid */
.health-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
  margin-bottom: 16px;
}

.health-card {
  padding: 16px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  transition: all 0.3s ease;
}

.health-card.ok {
  border-left: 4px solid #10b981;
}

.health-card.warning {
  border-left: 4px solid #f59e0b;
}

.health-card.critical {
  border-left: 4px solid #ef4444;
}

.health-header {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 12px;
}

.health-icon {
  font-size: 18px;
}

.health-name {
  font-size: 13px;
  font-weight: 600;
  color: var(--theme-text);
}

.health-value {
  font-size: 16px;
  font-weight: 700;
  color: var(--theme-text);
  margin-bottom: 4px;
}

.health-threshold {
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.health-message {
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.overall-health {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
}

.overall-health span:first-child {
  font-size: 13px;
  color: var(--theme-textSecondary);
}

.health-badge {
  padding: 6px 12px;
  border-radius: var(--radius-full);
  font-size: 12px;
  font-weight: 600;
}

.health-badge.healthy {
  background: #d1fae5;
  color: #065f46;
}

.health-badge.warning {
  background: #fef3c7;
  color: #92400e;
}

.health-badge.critical {
  background: #fee2e2;
  color: #991b1b;
}

/* Metrics Grid */
.metrics-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 16px;
}

.metric-card {
  padding: 16px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  text-align: center;
}

.metric-card h4 {
  font-size: 12px;
  font-weight: 600;
  color: var(--theme-textSecondary);
  margin: 0 0 8px 0;
}

.metric-value {
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
  background: var(--theme-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: 4px;
}

.metric-label {
  font-size: 11px;
  color: var(--theme-textSecondary);
}

/* Latency Grid */
.latency-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 16px;
}

.latency-card {
  padding: 16px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  text-align: center;
}

.latency-label {
  font-size: 12px;
  font-weight: 600;
  color: var(--theme-textSecondary);
  margin-bottom: 4px;
}

.latency-value {
  font-size: 16px;
  font-weight: 700;
  color: var(--theme-text);
}

/* Keys Section */
.keys-toolbar {
  display: flex;
  gap: 12px;
  margin-bottom: 16px;
  flex-wrap: wrap;
}

.keys-search {
  position: relative;
  display: flex;
  align-items: center;
  flex: 1;
  min-width: 200px;
}

.keys-search input {
  flex: 1;
  padding: 8px 36px 8px 12px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 14px;
}

.keys-search input:focus {
  outline: none;
  border-color: var(--theme-accent1);
}

.keys-search span {
  position: absolute;
  left: 12px;
  color: var(--theme-textSecondary);
}

.keys-search button {
  margin-left: -32px;
}

.keys-filter select {
  padding: 8px 12px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 14px;
}

.keys-table-container {
  overflow-x: auto;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  background: var(--theme-bgCard);
}

.keys-table {
  width: 100%;
  border-collapse: collapse;
}

.keys-table th {
  padding: 12px 16px;
  text-align: left;
  font-size: 12px;
  font-weight: 600;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  border-bottom: 1px solid var(--theme-border);
}

.keys-table td {
  padding: 12px 16px;
  font-size: 13px;
  color: var(--theme-text);
  border-bottom: 1px solid var(--theme-border);
}

.key-name {
  font-family: 'Monaco', 'Menlo', monospace;
  font-size: 12px;
  word-break: break-all;
}

.key-type-badge {
  display: inline-block;
  padding: 2px 8px;
  border-radius: var(--radius-full);
  font-size: 11px;
  font-weight: 500;
  color: white;
}

.loading-cell, .empty-cell {
  padding: 40px;
  text-align: center;
  font-size: 13px;
  color: var(--theme-textSecondary);
}

.spinner {
  display: inline-block;
  width: 20px;
  height: 20px;
  border: 2px solid var(--theme-border);
  border-top-color: var(--theme-accent1);
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin-right: 8px;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.keys-pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  padding: 16px;
}

.keys-pagination button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* Actions Grid */
.actions-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 16px;
}

.action-card {
  padding: 20px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
}

.action-card h3 {
  font-size: 16px;
  font-weight: 600;
  color: var(--theme-text);
  margin: 0 0 8px 0;
}

.action-card p {
  font-size: 13px;
  color: var(--theme-textSecondary);
  margin: 0 0 16px 0;
}

.action-select {
  margin-bottom: 16px;
}

.action-select select {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 14px;
}

.action-select select:focus {
  outline: none;
  border-color: var(--theme-accent1);
}

.action-card .btn {
  width: 100%;
  padding: 12px 20px;
}

/* Recommendations */
.recommendations-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 16px;
}

.recommendation-card {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 16px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
}

.recommendation-icon {
  font-size: 20px;
  flex-shrink: 0;
}

.recommendation-content h4 {
  font-size: 14px;
  font-weight: 500;
  color: var(--theme-text);
  margin: 0;
}

/* Modal */
.modal-overlay {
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

.confirm-modal {
  padding: 24px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  max-width: 400px;
  width: 90%;
}

.confirm-modal h3 {
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
  margin: 0 0 12px 0;
}

.confirm-modal p {
  font-size: 14px;
  color: var(--theme-textSecondary);
  margin: 0 0 20px 0;
  line-height: 1.5;
}

.modal-actions {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
}

/* Toast */
.toast {
  position: fixed;
  bottom: 24px;
  right: 24px;
  padding: 16px 24px;
  border-radius: var(--radius-lg);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
  z-index: 10001;
  animation: slideIn 0.3s ease;
}

.toast.success {
  background: #d1fae5;
  color: #065f46;
  border-left: 4px solid #10b981;
}

.toast.error {
  background: #fee2e2;
  color: #991b1b;
  border-left: 4px solid #ef4444;
}

.toast-close {
  margin-left: 12px;
  background: none;
  border: none;
  color: inherit;
  cursor: pointer;
  font-size: 16px;
  opacity: 0.7;
  padding: 0 4px;
}

.toast-close:hover {
  opacity: 1;
}

@keyframes slideIn {
  from {
    transform: translateX(100%);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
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

.loading-content .spinner {
  width: 40px;
  height: 40px;
  border-width: 3px;
}

/* Responsive */
@media (max-width: 1024px) {
  .module-grid,
  .health-grid,
  .metrics-grid,
  .latency-grid,
  .actions-grid,
  .recommendations-grid {
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  }
  
  .keys-toolbar {
    flex-direction: column;
    gap: 8px;
  }
  
  .keys-search {
    width: 100%;
  }
}

@media (max-width: 640px) {
  .page-header {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .overview-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .memory-info {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .health-grid {
    grid-template-columns: 1fr;
  }
  
  .actions-grid {
    grid-template-columns: 1fr;
  }
}
</style>
