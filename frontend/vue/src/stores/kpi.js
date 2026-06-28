import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useKpiStore = defineStore('kpi', {
  state: () => ({
    kpis: {},
    categories: [],
    summary: {},
    charts: {},
    heatmap: { rows: [] },
    leaderboard: [],
    alerts: { critical: [], warning: [], info: [] },
    loading: false,
    error: null,
    lastUpdated: null
  }),

  getters: {
    getKpi: (state) => (category, key) => {
      return state.kpis[category]?.find(k => k.key === key) || null
    },
    
    getCategoryKpis: (state) => (category) => {
      return state.kpis[category] || []
    },
    
    getAlertsBySeverity: (state) => (severity) => {
      return state.alerts[severity] || []
    },
    
    getAllAlerts: (state) => {
      return [...state.alerts.critical, ...state.alerts.warning, ...state.alerts.info]
    },
    
    getTopPerformer: (state) => {
      return state.leaderboard[0] || null
    },
    
    isHealthy: (state) => {
      const critical = state.alerts.critical.length
      const warning = state.alerts.warning.length
      return critical === 0 && warning === 0
    },
    
    overallScore: (state) => {
      const allKpis = Object.values(state.kpis).flat()
      if (allKpis.length === 0) return 0
      const totalProgress = allKpis.reduce((sum, kpi) => sum + (kpi.progress || 0), 0)
      return Math.round(totalProgress / allKpis.length)
    }
  },

  actions: {
    async fetchDashboard() {
      this.loading = true
      this.error = null
      
      try {
        const response = await fetch('/api/kpi/dashboard')
        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`)
        }
        const data = await response.json()
        
        if (data.success) {
          this.kpis = data.kpis
          this.summary = data.summary
          this.charts = data.charts
          this.heatmap = data.heatmap
          this.leaderboard = data.leaderboard
          this.lastUpdated = data.lastUpdated
        }
      } catch (err) {
        this.error = err.message
        console.error('Failed to fetch KPI dashboard:', err)
        // Load mock data for demo
        this.loadMockData()
      } finally {
        this.loading = false
      }
    },
    
    async fetchCategories() {
      try {
        const response = await fetch('/api/kpi/categories')
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        
        if (data.success) {
          this.categories = data.categories
        }
      } catch (err) {
        console.error('Failed to fetch KPI categories:', err)
        // Load mock categories
        this.categories = [
          { key: 'financial', name: 'Financial', icon: '💰', color: '#10b981', description: 'Revenue, expenses, and profitability metrics' },
          { key: 'sales', name: 'Sales', icon: '🛒', color: '#3b82f6', description: 'Sales performance and conversion metrics' },
          { key: 'customers', name: 'Customers', icon: '👥', color: '#8b5cf6', description: 'Customer acquisition and retention metrics' },
          { key: 'operations', name: 'Operations', icon: '🔧', color: '#f59e0b', description: 'Productivity and efficiency metrics' },
          { key: 'technical', name: 'Technical', icon: '🖥️', color: '#06b6d4', description: 'System performance and reliability metrics' }
        ]
      }
    },
    
    async fetchAlerts() {
      try {
        const response = await fetch('/api/kpi/alerts')
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        
        if (data.success) {
          this.alerts = data
        }
      } catch (err) {
        console.error('Failed to fetch KPI alerts:', err)
        // Load mock alerts
        this.alerts = {
          critical: [],
          warning: [],
          info: []
        }
      }
    },
    
    async fetchRealtime() {
      try {
        const response = await fetch('/api/kpi/realtime')
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        
        if (data.success) {
          // Update KPIs with realtime data
          data.updates.forEach(update => {
            for (const category in this.kpis) {
              const kpi = this.kpis[category].find(k => k.key === update.kpi)
              if (kpi) {
                kpi.value = update.newValue
                kpi.formatted = update.newValue
              }
            }
          })
          this.lastUpdated = data.timestamp
        }
      } catch (err) {
        console.error('Failed to fetch realtime KPIs:', err)
      }
    },
    
    async fetchAll() {
      await Promise.all([
        this.fetchDashboard(),
        this.fetchCategories(),
        this.fetchAlerts()
      ])
    },
    
    async refresh() {
      await this.fetchAll()
    },
    
    async startRealtimeUpdates(interval = 30000) {
      // Fetch realtime updates every 30 seconds
      this.realtimeInterval = setInterval(() => {
        this.fetchRealtime()
      }, interval)
    },
    
    stopRealtimeUpdates() {
      if (this.realtimeInterval) {
        clearInterval(this.realtimeInterval)
      }
    },
    
    loadMockData() {
      // Load comprehensive mock data for demo
      this.kpis = {
        financial: [
          { key: 'revenue', name: 'Total Revenue', value: '$2,450,000', formatted: '$2.45M', target: '$3,000,000', progress: 81.67, trend: '+12.5%', trendDirection: 'up', color: '#10b981', icon: '💰', period: 'This Quarter', gauge: { min: 0, max: 3000000, value: 2450000 } },
          { key: 'profit_margin', name: 'Profit Margin', value: '24.5%', formatted: '24.5%', target: '25%', progress: 98, trend: '+2.1%', trendDirection: 'up', color: '#10b981', icon: '📈', period: 'This Quarter' },
          { key: 'expenses', name: 'Operating Expenses', value: '$1,850,000', formatted: '$1.85M', target: '$1,800,000', progress: 102.78, trend: '+4.2%', trendDirection: 'down', color: '#ef4444', icon: '💸', period: 'This Quarter' },
          { key: 'cash_flow', name: 'Cash Flow', value: '$600,000', formatted: '$600K', target: '$500,000', progress: 120, trend: '+8.3%', trendDirection: 'up', color: '#10b981', icon: '💵', period: 'This Month' }
        ],
        sales: [
          { key: 'total_sales', name: 'Total Sales', value: '1,247', formatted: '1.25K', target: '1,500', progress: 83.13, trend: '+15.2%', trendDirection: 'up', color: '#3b82f6', icon: '🛒', period: 'This Quarter' },
          { key: 'avg_deal_size', name: 'Average Deal Size', value: '$2,500', formatted: '$2.5K', target: '$3,000', progress: 83.33, trend: '+7.1%', trendDirection: 'up', color: '#3b82f6', icon: '💼', period: 'This Quarter' },
          { key: 'conversion_rate', name: 'Conversion Rate', value: '28.5%', formatted: '28.5%', target: '30%', progress: 95, trend: '+3.2%', trendDirection: 'up', color: '#10b981', icon: '🎯', period: 'This Quarter' },
          { key: 'sales_growth', name: 'Sales Growth', value: '18.2%', formatted: '18.2%', target: '20%', progress: 91, trend: '+2.5%', trendDirection: 'up', color: '#10b981', icon: '📊', period: 'YoY' }
        ],
        customers: [
          { key: 'total_customers', name: 'Total Customers', value: '2,847', formatted: '2.85K', target: '3,000', progress: 94.9, trend: '+12%', trendDirection: 'up', color: '#8b5cf6', icon: '👥', period: 'All Time' },
          { key: 'active_customers', name: 'Active Customers', value: '2,156', formatted: '2.16K', target: '2,500', progress: 86.24, trend: '+8.5%', trendDirection: 'up', color: '#8b5cf6', icon: '✅', period: 'This Month' },
          { key: 'retention_rate', name: 'Retention Rate', value: '92.5%', formatted: '92.5%', target: '95%', progress: 97.37, trend: '+1.2%', trendDirection: 'up', color: '#10b981', icon: '🔄', period: 'This Quarter' },
          { key: 'nps', name: 'Net Promoter Score', value: '72', formatted: '72', target: '80', progress: 90, trend: '+4', trendDirection: 'up', color: '#10b981', icon: '⭐', period: 'This Quarter' }
        ],
        operations: [
          { key: 'productivity', name: 'Employee Productivity', value: '88%', formatted: '88%', target: '90%', progress: 97.78, trend: '+2.3%', trendDirection: 'up', color: '#f59e0b', icon: '⚡', period: 'This Month' },
          { key: 'utilization', name: 'Resource Utilization', value: '75%', formatted: '75%', target: '85%', progress: 88.24, trend: '-2.1%', trendDirection: 'down', color: '#f59e0b', icon: '🔧', period: 'This Month' },
          { key: 'on_time_delivery', name: 'On-Time Delivery', value: '96%', formatted: '96%', target: '98%', progress: 97.96, trend: '+1.5%', trendDirection: 'up', color: '#10b981', icon: '📦', period: 'This Quarter' },
          { key: 'quality_score', name: 'Quality Score', value: '94', formatted: '94/100', target: '95', progress: 98.95, trend: '+0.8', trendDirection: 'up', color: '#10b981', icon: '✨', period: 'This Quarter' }
        ],
        technical: [
          { key: 'uptime', name: 'System Uptime', value: '99.9%', formatted: '99.9%', target: '100%', progress: 99.9, trend: '+0.1%', trendDirection: 'up', color: '#10b981', icon: '🖥️', period: 'Last 30 Days' },
          { key: 'response_time', name: 'API Response Time', value: '120ms', formatted: '120 ms', target: '100ms', progress: 83.33, trend: '-15%', trendDirection: 'up', color: '#3b82f6', icon: '⚡', period: 'Last Hour' },
          { key: 'error_rate', name: 'Error Rate', value: '0.02%', formatted: '0.02%', target: '0%', progress: 99.98, trend: '-0.01%', trendDirection: 'up', color: '#10b981', icon: '🛡️', period: 'Last 7 Days' },
          { key: 'requests', name: 'API Requests', value: '48,293', formatted: '48.3K', target: '50,000', progress: 96.59, trend: '+8.5%', trendDirection: 'up', color: '#3b82f6', icon: '📡', period: 'Today' }
        ]
      }
      
      this.summary = {
        totalRevenue: '$2,450,000',
        totalCustomers: '2,847',
        totalSales: '1,247',
        activeProjects: '42',
        systemHealth: '99.9%'
      }
      
      this.heatmap = {
        rows: [
          ['Module', 'Usage', 'Satisfaction', 'Issues'],
          ['CRM', '92%', '95%', '5'],
          ['AI Agents', '88%', '92%', '8'],
          ['RAG Chatbot', '85%', '88%', '12'],
          ['Media Library', '80%', '90%', '3'],
          ['Face Detection', '75%', '91%', '2']
        ]
      }
      
      this.leaderboard = [
        { rank: 1, name: 'Sarah Chen', score: 98, deals: 45, revenue: '$125,000', avatar: 'SC' },
        { rank: 2, name: 'John Doe', score: 95, deals: 38, revenue: '$110,000', avatar: 'JD' },
        { rank: 3, name: 'Mike Johnson', score: 92, deals: 32, revenue: '$95,000', avatar: 'MJ' },
        { rank: 4, name: 'Elena Kozlov', score: 88, deals: 28, revenue: '$85,000', avatar: 'EK' },
        { rank: 5, name: 'James Wilson', score: 85, deals: 25, revenue: '$75,000', avatar: 'JW' }
      ]
      
      this.alerts = {
        critical: [
          { id: 1, title: 'High Error Rate on API Gateway', message: 'Error rate has increased to 0.5% in the last hour', kpi: 'error_rate', severity: 'critical', timestamp: new Date().toISOString(), status: 'unresolved' }
        ],
        warning: [
          { id: 2, title: 'Low Conversion Rate', message: 'Conversion rate dropped to 25% this week', kpi: 'conversion_rate', severity: 'warning', timestamp: new Date().toISOString(), status: 'investigating' }
        ],
        info: [
          { id: 3, title: 'New Revenue Record', message: 'Monthly revenue exceeded $2M for the first time', kpi: 'revenue', severity: 'info', timestamp: new Date().toISOString(), status: 'resolved' }
        ]
      }
      
      this.lastUpdated = new Date().toISOString()
      this.categories = [
        { key: 'financial', name: 'Financial', icon: '💰', color: '#10b981', description: 'Revenue, expenses, and profitability metrics' },
        { key: 'sales', name: 'Sales', icon: '🛒', color: '#3b82f6', description: 'Sales performance and conversion metrics' },
        { key: 'customers', name: 'Customers', icon: '👥', color: '#8b5cf6', description: 'Customer acquisition and retention metrics' },
        { key: 'operations', name: 'Operations', icon: '🔧', color: '#f59e0b', description: 'Productivity and efficiency metrics' },
        { key: 'technical', name: 'Technical', icon: '🖥️', color: '#06b6d4', description: 'System performance and reliability metrics' }
      ]
    }
  }
})
