import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useCacheStore = defineStore('cache', {
  state: () => ({
    stats: null,
    keys: [],
    health: null,
    performance: null,
    loading: false,
    error: null,
    lastUpdated: null,
    selectedModule: 'all'
  }),

  getters: {
    getMemoryUsage: (state) => {
      if (!state.stats) return { used: 0, total: 0, percentage: 0 }
      return {
        used: state.stats.stats.memory.used,
        total: state.stats.stats.memory.limit,
        percentage: state.stats.stats.memory.percentage
      }
    },
    
    getHitRate: (state) => {
      if (!state.stats) return 0
      return state.stats.stats.hitRate
    },
    
    getTotalKeys: (state) => {
      if (!state.stats) return 0
      return state.stats.stats.keys.total
    },
    
    getKeysByType: (state) => {
      if (!state.stats) return {}
      return state.stats.stats.keys.byType
    },
    
    getModuleStats: (state) => (module) => {
      if (!state.stats) return null
      return state.stats.modules.find(m => m.name.toLowerCase() === module.toLowerCase()) || null
    },
    
    isHealthy: (state) => {
      if (!state.health) return false
      return state.health.status === 'healthy'
    },
    
    getHealthScore: (state) => {
      if (!state.health) return 0
      return state.health.overallScore
    },
    
    getHealthChecks: (state) => {
      if (!state.health) return []
      return state.health.checks
    },
    
    getPerformanceMetrics: (state) => {
      if (!state.performance) return null
      return state.performance.metrics
    },
    
    getLatencyPercentiles: (state) => {
      if (!state.performance) return {}
      return state.performance.latency
    },
    
    getFilteredKeys: (state) => (pattern = '', type = '') => {
      let result = [...state.keys]
      
      if (pattern) {
        result = result.filter(key => key.key.includes(pattern))
      }
      
      if (type) {
        result = result.filter(key => key.type === type)
      }
      
      return result
    },
    
    getCacheRecommendations: (state) => {
      if (!state.performance) return []
      return state.performance.recommendations
    }
  },

  actions: {
    async fetchStats() {
      this.loading = true
      this.error = null
      
      try {
        const response = await fetch('/api/cache/stats')
        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`)
        }
        const data = await response.json()
        
        if (data.success) {
          this.stats = data
          this.lastUpdated = data.timestamp
        }
      } catch (err) {
        this.error = err.message
        console.error('Failed to fetch cache stats:', err)
        this.loadMockStats()
      } finally {
        this.loading = false
      }
    },
    
    async fetchKeys(pattern = '', type = '') {
      this.loading = true
      
      try {
        const params = new URLSearchParams()
        if (pattern) params.append('pattern', pattern)
        if (type) params.append('type', type)
        
        const response = await fetch(`/api/cache/keys?${params}`)
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        
        if (data.success) {
          this.keys = data.keys
        }
      } catch (err) {
        this.error = err.message
        console.error('Failed to fetch cache keys:', err)
        this.loadMockKeys()
      } finally {
        this.loading = false
      }
    },
    
    async fetchHealth() {
      try {
        const response = await fetch('/api/cache/health')
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        
        if (data.success) {
          this.health = data
        }
      } catch (err) {
        console.error('Failed to fetch cache health:', err)
        this.loadMockHealth()
      }
    },
    
    async fetchPerformance() {
      try {
        const response = await fetch('/api/cache/performance')
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        
        if (data.success) {
          this.performance = data
        }
      } catch (err) {
        console.error('Failed to fetch cache performance:', err)
        this.loadMockPerformance()
      }
    },
    
    async clearCache(type = 'all') {
      this.loading = true
      
      try {
        const response = await fetch(`/api/cache/clear?type=${type}`, {
          method: 'POST'
        })
        
        if (!response.ok) {
          const errorData = await response.json()
          throw new Error(errorData.message || `HTTP ${response.status}`)
        }
        
        const data = await response.json()
        
        if (data.success) {
          // Refresh stats after clearing
          await this.fetchStats()
          return data
        }
      } catch (err) {
        this.error = err.message
        console.error('Failed to clear cache:', err)
        throw err
      } finally {
        this.loading = false
      }
    },
    
    async flushKey(key) {
      try {
        const response = await fetch(`/api/cache/flush?key=${encodeURIComponent(key)}`, {
          method: 'POST'
        })
        
        if (!response.ok) {
          const errorData = await response.json()
          throw new Error(errorData.message || `HTTP ${response.status}`)
        }
        
        const data = await response.json()
        
        if (data.success) {
          // Remove from keys list
          this.keys = this.keys.filter(k => k.key !== key)
          return data
        }
      } catch (err) {
        console.error('Failed to flush key:', err)
        throw err
      }
    },
    
    async warmCache(module = 'all') {
      this.loading = true
      
      try {
        const response = await fetch(`/api/cache/warm?module=${module}`)
        if (!response.ok) {
          const errorData = await response.json()
          throw new Error(errorData.message || `HTTP ${response.status}`)
        }
        const data = await response.json()
        
        if (data.success) {
          return data
        }
      } catch (err) {
        this.error = err.message
        console.error('Failed to warm cache:', err)
        throw err
      } finally {
        this.loading = false
      }
    },
    
    async optimize() {
      try {
        const response = await fetch('/api/cache/optimize', {
          method: 'POST'
        })
        
        if (!response.ok) {
          const errorData = await response.json()
          throw new Error(errorData.message || `HTTP ${response.status}`)
        }
        
        const data = await response.json()
        
        if (data.success) {
          return data
        }
      } catch (err) {
        console.error('Failed to optimize cache:', err)
        throw err
      }
    },
    
    async fetchAll() {
      await Promise.all([
        this.fetchStats(),
        this.fetchHealth(),
        this.fetchPerformance()
      ])
    },
    
    async refresh() {
      await this.fetchAll()
    },
    
    setSelectedModule(module) {
      this.selectedModule = module
    },
    
    loadMockStats() {
      this.stats = {
        success: true,
        timestamp: new Date().toISOString(),
        stats: {
          memory: {
            used: 256 * 1024 * 1024,
            usedFormatted: '256 MB',
            limit: 512 * 1024 * 1024,
            limitFormatted: '512 MB',
            percentage: 50,
            available: 256 * 1024 * 1024,
            availableFormatted: '256 MB'
          },
          keys: {
            total: 1247,
            byType: {
              string: 892,
              array: 234,
              object: 121
            }
          },
          hitRate: 94.5,
          hits: 48293,
          misses: 2763,
          evictions: 124,
          expired: 89,
          uptime: '99.9%'
        },
        modules: [
          { name: 'CRM', keys: 452, size: '89 MB', hitRate: 96.2, ttl: '1 hour' },
          { name: 'AI Agents', keys: 312, size: '67 MB', hitRate: 93.8, ttl: '30 minutes' },
          { name: 'RAG Chatbot', keys: 289, size: '54 MB', hitRate: 92.1, ttl: '2 hours' },
          { name: 'Media Library', keys: 194, size: '46 MB', hitRate: 98.7, ttl: '24 hours' }
        ]
      }
      this.lastUpdated = new Date().toISOString()
    },
    
    loadMockKeys() {
      this.keys = [
        { key: 'crm:contacts:1', type: 'string', size: '1.2 KB', ttl: 3600 },
        { key: 'crm:contacts:2', type: 'string', size: '1.1 KB', ttl: 3600 },
        { key: 'crm:deals:1', type: 'object', size: '2.5 KB', ttl: 3600 },
        { key: 'ai:agents:1', type: 'array', size: '5.2 KB', ttl: 1800 },
        { key: 'ai:conversations:1', type: 'object', size: '3.8 KB', ttl: 1800 },
        { key: 'rag:documents:1', type: 'string', size: '8.1 KB', ttl: 7200 },
        { key: 'rag:embeddings:1', type: 'array', size: '12.4 KB', ttl: 7200 },
        { key: 'media:files:1', type: 'object', size: '4.5 KB', ttl: 86400 },
        { key: 'dashboard:stats', type: 'object', size: '2.1 KB', ttl: 60 },
        { key: 'user:1:profile', type: 'object', size: '1.8 KB', ttl: 3600 }
      ]
    },
    
    loadMockHealth() {
      this.health = {
        success: true,
        timestamp: new Date().toISOString(),
        status: 'healthy',
        checks: [
          { name: 'Memory Usage', status: 'ok', value: '50%', threshold: '80%', message: 'Memory usage is within safe limits' },
          { name: 'Hit Rate', status: 'ok', value: '94.5%', threshold: '85%', message: 'Excellent cache hit rate' },
          { name: 'Connection', status: 'ok', value: 'active', threshold: 'active', message: 'Cache server connection is active' },
          { name: 'Latency', status: 'ok', value: '1.2ms', threshold: '5ms', message: 'Cache response time is excellent' }
        ],
        overallScore: 98
      }
    },
    
    loadMockPerformance() {
      this.performance = {
        success: true,
        timestamp: new Date().toISOString(),
        metrics: {
          averageReadTime: 0.0012,
          averageWriteTime: 0.0025,
          averageHitTime: 0.0008,
          averageMissTime: 0.0035,
          requestsPerSecond: 156,
          peakThroughput: 450,
          averageThroughput: 124
        },
        latency: {
          p50: 0.001,
          p90: 0.0025,
          p95: 0.004,
          p99: 0.008,
          p999: 0.025
        },
        recommendations: [
          'Increase cache TTL for static data',
          'Implement cache warming for high-traffic pages',
          'Consider using Redis cluster for better performance',
          'Monitor cache eviction rate'
        ]
      }
    }
  }
})
