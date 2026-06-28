import { defineStore } from 'pinia'

export const useDashboardStore = defineStore('dashboard', {
  state: () => ({
    stats: null,
    modules: [],
    systemHealth: null,
    loading: false,
    error: null,
    lastFetched: null
  }),

  getters: {
    totalUsers: (state) => state.stats?.totalUsers || 0,
    activeModules: (state) => state.stats?.activeModules || 0,
    systemUptime: (state) => state.stats?.systemUptime || '99.9%',
    apiCalls: (state) => state.stats?.apiCalls || 0,
    moduleStats: (state) => {
      const modules = state.stats?.modules || {}
      return [
        { key: 'crm', label: 'CRM', count: modules.crm?.contacts || 0, trend: modules.crm?.trend || '+12%', icon: '👥', color: '#06b6d4' },
        { key: 'ai_agents', label: 'AI Agents', count: modules.aiAgents?.agents || 0, trend: modules.aiAgents?.trend || '+8%', icon: '🤖', color: '#10b981' },
        { key: 'ai_chat', label: 'AI Chat', count: modules.aiChat?.sessions || 0, trend: modules.aiChat?.trend || '+23%', icon: '💬', color: '#f59e0b' },
        { key: 'rag', label: 'RAG', count: modules.rag?.documents || 0, trend: modules.rag?.trend || '+15%', icon: '📚', color: '#ef4444' },
        { key: 'media', label: 'Media', count: modules.media?.files || 0, trend: modules.media?.trend || '+5%', icon: '🎨', color: '#8b5cf6' },
        { key: 'pages', label: 'Pages', count: modules.pages?.pages || 0, trend: modules.pages?.trend || '+3%', icon: '📄', color: '#ec4899' },
        { key: 'face', label: 'Face Detection', count: modules.face?.detections || 0, trend: modules.face?.trend || '+18%', icon: '🔍', color: '#14b8a6' },
        { key: 'tenants', label: 'Tenants', count: modules.tenants?.tenants || 0, trend: modules.tenants?.trend || '+2%', icon: '🏢', color: '#6366f1' }
      ]
    },
    recentActivity: (state) => state.stats?.recentActivity || [],
    quickStats: (state) => {
      if (!state.stats) return []
      return [
        { label: 'Total Users', value: state.stats.totalUsers || 0, change: '+12%', positive: true },
        { label: 'Active Modules', value: state.stats.activeModules || 0, change: '+2', positive: true },
        { label: 'System Uptime', value: state.stats.systemUptime || '99.9%', change: '+0.1%', positive: true },
        { label: 'API Calls (24h)', value: state.stats.apiCalls || 0, change: '+15%', positive: true }
      ]
    }
  },

  actions: {
    async fetchStats() {
      this.loading = true
      this.error = null
      try {
        const response = await fetch('/api/dashboard/stats')
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        this.stats = data
        this.lastFetched = Date.now()
      } catch (err) {
        this.error = err.message
        console.error('Failed to fetch dashboard stats:', err)
      } finally {
        this.loading = false
      }
    },

    async fetchModules() {
      try {
        const response = await fetch('/api/dashboard/modules')
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        this.modules = data
      } catch (err) {
        console.error('Failed to fetch dashboard modules:', err)
      }
    },

    async fetchAll() {
      this.loading = true
      try {
        await Promise.all([this.fetchStats(), this.fetchModules()])
      } finally {
        this.loading = false
      }
    },

    async refresh() {
      await this.fetchAll()
    }
  }
})
