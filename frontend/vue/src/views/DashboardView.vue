<template>
  <div class="landing">
    <!-- Hero Section -->
    <section class="hero">
      <div class="hero-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="orb orb-4"></div>
      </div>
      <div class="hero-grid-overlay"></div>
      <div class="hero-content">
        <div class="hero-badge animate-fadeIn">
          <span class="badge-dot"></span>
          Platform v2.0 — Now with AI Agents & RAG
        </div>
        <h1 class="hero-title animate-fadeIn" style="animation-delay: 0.1s">
          <span class="hero-line">Your Unified</span>
          <span class="hero-line gradient-text">Operations Suite</span>
        </h1>
        <p class="hero-subtitle animate-fadeIn" style="animation-delay: 0.2s">
          CRM, AI Agents, RAG Chatbot, Face Detection, Media Library, Page CMS
          — all powered by a multi-tenant architecture with real-time collaboration.
        </p>
        <div class="hero-actions animate-fadeIn" style="animation-delay: 0.3s">
          <router-link to="/crm" class="btn btn-primary btn-lg">
            <span>🚀</span> Enter Dashboard
          </router-link>
          <router-link to="/ai/agents" class="btn btn-secondary btn-lg">
            <span>🤖</span> Explore AI
          </router-link>
        </div>
        <div class="hero-stats animate-fadeIn" style="animation-delay: 0.4s">
          <div class="hero-stat" v-for="stat in heroStats" :key="stat.label">
            <span class="hero-stat-value">{{ stat.value }}</span>
            <span class="hero-stat-label">{{ stat.label }}</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Key Metrics Infographic -->
    <section class="metrics-section">
      <div class="section-header animate-fadeIn">
        <span class="section-tag">Live Metrics</span>
        <h2 class="section-title">Platform at a <span class="gradient-text">glance</span></h2>
      </div>
      <div class="metrics-grid">
        <div v-for="(metric, i) in metricsData" :key="metric.label" class="metric-card animate-fadeIn" :style="{ animationDelay: i * 0.1 + 's' }">
          <div class="metric-ring-wrap">
            <svg class="metric-ring-svg" viewBox="0 0 100 100">
              <circle cx="50" cy="50" r="42" fill="none" stroke="var(--theme-surface)" stroke-width="6" />
              <circle cx="50" cy="50" r="42" fill="none" :stroke="metric.color" stroke-width="6"
                stroke-linecap="round" :stroke-dasharray="`${metric.perc * 2.64} 264`"
                transform="rotate(-90 50 50)" class="metric-ring-fill" />
            </svg>
            <div class="metric-ring-label">
              <span class="metric-ring-value">{{ metric.displayValue }}</span>
              <span class="metric-ring-sublabel">{{ metric.subLabel }}</span>
            </div>
          </div>
          <div class="metric-info">
            <span class="metric-title">{{ metric.label }}</span>
            <span class="metric-subtitle">{{ metric.description }}</span>
          </div>
          <div class="metric-sparkline" v-if="metric.sparkline">
            <div v-for="(val, j) in metric.sparkline" :key="j"
              class="sparkline-bar" :style="{ height: (val / Math.max(...metric.sparkline) * 100) + '%', background: metric.color }" />
          </div>
        </div>
      </div>
    </section>

    <!-- Modules Showcase -->
    <section class="modules-section">
      <div class="section-header animate-fadeIn">
        <span class="section-tag">Modules</span>
        <h2 class="section-title">Everything you need, <span class="gradient-text">nothing you don't</span></h2>
        <p class="section-desc">8 integrated modules that work together seamlessly. Pick what you need, scale when you're ready.</p>
      </div>

      <div class="modules-showcase-grid">
        <router-link
          v-for="(mod, i) in modules"
          :key="mod.key"
          :to="mod.route"
          class="module-showcase animate-fadeIn"
          :style="{ animationDelay: i * 0.08 + 's' }"
        >
          <div class="module-showcase-glow" :style="{ background: mod.color }"></div>
          <div class="module-showcase-inner">
            <div class="module-showcase-header">
              <div class="module-showcase-icon" :style="{ background: mod.color + '20' }">
                <span>{{ mod.icon }}</span>
              </div>
              <span class="module-showcase-trend">{{ mod.trend }}</span>
            </div>
            <h3 class="module-showcase-name">{{ mod.name }}</h3>
            <p class="module-showcase-desc">{{ mod.description }}</p>

            <div class="module-showcase-stats">
              <div class="module-stat" v-for="(val, key) in mod.stats" :key="key">
                <span class="module-stat-value">{{ formatStatValue(val) }}</span>
                <span class="module-stat-label">{{ key }}</span>
              </div>
            </div>

            <div class="module-showcase-capabilities">
              <div class="capability-list">
                <span v-for="(cap, ci) in mod.capabilities.slice(0, 3)" :key="ci" class="capability-pill">
                  {{ cap }}
                </span>
              </div>
            </div>

            <div class="module-showcase-footer">
              <div class="module-satisfaction">
                <span class="satisfaction-label">Satisfaction</span>
                <div class="satisfaction-bar">
                  <div class="satisfaction-fill" :style="{ width: mod.satisfaction + '%', background: mod.color }"></div>
                </div>
                <span class="satisfaction-value">{{ mod.satisfaction }}%</span>
              </div>
              <span class="module-showcase-link">
                Explore <span class="link-arrow">→</span>
              </span>
            </div>
          </div>
        </router-link>
      </div>
    </section>

    <!-- System Health & Activity -->
    <section class="system-section">
      <div class="system-grid">
        <!-- System Health -->
        <div class="card animate-fadeIn">
          <div class="card-header">
            <h3>⚡ System Health</h3>
            <span class="badge badge-success">All Systems Operational</span>
          </div>
          <div class="card-body">
            <div class="health-grid">
              <div class="health-item" v-for="(item, i) in systemHealth" :key="i">
                <div class="health-bar">
                  <div class="health-bar-header">
                    <span class="health-bar-label">{{ item.label }}</span>
                    <span class="health-bar-value">{{ item.value }}%</span>
                  </div>
                  <div class="health-bar-track">
                    <div class="health-bar-fill" :class="item.class" :style="{ width: item.value + '%' }"></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="health-metrics">
              <div class="health-metric">
                <span class="health-metric-value">{{ stats.performance?.avgResponseTime || 1.2 }}s</span>
                <span class="health-metric-label">Avg Response</span>
              </div>
              <div class="health-metric">
                <span class="health-metric-value">{{ stats.performance?.requestsPerSecond || 156 }}/s</span>
                <span class="health-metric-label">Requests/sec</span>
              </div>
              <div class="health-metric">
                <span class="health-metric-value">{{ stats.performance?.cacheHitRate || 94.5 }}%</span>
                <span class="health-metric-label">Cache Hit</span>
              </div>
              <div class="health-metric">
                <span class="health-metric-value">{{ stats.systemUptime || '99.9%' }}</span>
                <span class="health-metric-label">Uptime</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Activity -->
        <div class="card animate-fadeIn" style="animation-delay: 0.1s">
          <div class="card-header">
            <h3>📊 Recent Activity</h3>
            <span class="badge badge-info">{{ stats.recentActivity?.length || 0 }} events</span>
          </div>
          <div class="card-body">
            <div class="activity-timeline">
              <div v-for="activity in (stats.recentActivity || []).slice(0, 6)" :key="activity.id" class="activity-item">
                <div class="activity-icon">{{ activity.icon }}</div>
                <div class="activity-content">
                  <div class="activity-action">{{ activity.action }}</div>
                  <div class="activity-detail">{{ activity.detail }}</div>
                </div>
                <span class="activity-time">{{ activity.time }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Tech Stack -->
    <section class="tech-section">
      <div class="section-header animate-fadeIn">
        <span class="section-tag">Tech Stack</span>
        <h2 class="section-title">Built with <span class="gradient-text">modern tools</span></h2>
      </div>
      <div class="tech-grid">
        <div v-for="(tech, i) in techStack" :key="tech.name" class="tech-card animate-fadeIn" :style="{ animationDelay: i * 0.06 + 's' }">
          <span class="tech-icon">{{ tech.icon }}</span>
          <span class="tech-name">{{ tech.name }}</span>
          <span class="tech-role">{{ tech.role }}</span>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="landing-footer">
      <div class="footer-content">
        <div class="footer-brand">
          <div class="footer-logo" :style="{ background: themeStore.theme.colors.gradient }">P</div>
          <span class="footer-name">Nexus Platform</span>
        </div>
        <p class="footer-text">Multi-tenant operations suite with AI-powered workflows.</p>
        <div class="footer-links">
          <router-link to="/crm">CRM</router-link>
          <router-link to="/ai/agents">AI Agents</router-link>
          <router-link to="/rag">RAG</router-link>
          <router-link to="/media">Media</router-link>
          <router-link to="/tenants">Tenants</router-link>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useThemeStore } from '../stores/theme'
import { useDashboardStore } from '../stores/dashboard'

const themeStore = useThemeStore()
const dashboardStore = useDashboardStore()

onMounted(async () => {
  await dashboardStore.fetchAll()
})

const stats = computed(() => dashboardStore.stats || {})

const heroStats = computed(() => {
  const s = stats.value
  const modules = s.modules || {}
  return [
    { value: formatNumber(modules.crm?.contacts || 2847), label: 'Contacts' },
    { value: formatNumber(modules.aiAgents?.agents || 12), label: 'AI Agents' },
    { value: formatNumber(modules.rag?.documents || 342), label: 'Documents' },
    { value: formatNumber(s.apiCalls || 48293), label: 'API Calls' },
  ]
})

const metricsData = computed(() => {
  const s = stats.value
  const modules = s.modules || {}
  const perf = s.performance || {}
  const sys = s.systemLoad || {}
  return [
    {
      label: 'AI Accuracy',
      description: 'Across all models',
      value: 94,
      perc: 94,
      displayValue: '94%',
      subLabel: 'accuracy',
      color: '#10b981',
      sparkline: modules.aiAgents?.growth || [8, 10, 12, 15, 11, 18, 20],
    },
    {
      label: 'Avg Response',
      description: 'AI agent latency',
      value: 75,
      perc: 75,
      displayValue: (perf.avgResponseTime || 1.2) + 's',
      subLabel: 'response',
      color: '#06b6d4',
      sparkline: modules.aiChat?.growth || [15, 20, 25, 30, 28, 35, 40],
    },
    {
      label: 'Win Rate',
      description: 'CRM deal closures',
      value: 67,
      perc: 67,
      displayValue: '67%',
      subLabel: 'win rate',
      color: '#7c3aed',
      sparkline: modules.crm?.growth || [12, 15, 18, 14, 22, 19, 25],
    },
    {
      label: 'System Uptime',
      description: 'Platform reliability',
      value: 99,
      perc: 99,
      displayValue: s.systemUptime || '99.9%',
      subLabel: 'uptime',
      color: '#f59e0b',
      sparkline: [99, 99.9, 99.9, 100, 99.8, 99.9, 99.9],
    },
  ]
})

const modules = computed(() => {
  return dashboardStore.modules.length > 0 ? dashboardStore.modules : defaultModules
})

const defaultModules = [
  { key: 'crm', name: 'CRM', description: 'Customer Relationship Management', icon: '👥', color: '#06b6d4', route: '/crm', trend: '+12%', stats: { contacts: 2847, deals: 342, companies: 156 }, capabilities: ['Contact management with 360° view', 'Deal pipeline with stages', 'Company profiles and relationships'], satisfaction: 95 },
  { key: 'ai_agents', name: 'AI Agents', description: 'Autonomous AI Agents for Business', icon: '🤖', color: '#10b981', route: '/ai/agents', trend: '+8%', stats: { agents: 12, active: 9, conversations: 1247 }, capabilities: ['Create and train custom AI agents', 'Multi-agent orchestration', 'Task automation and scheduling'], satisfaction: 92 },
  { key: 'ai_chat', name: 'AI Chat', description: 'Intelligent Conversational AI', icon: '💬', color: '#f59e0b', route: '/ai/chat', trend: '+23%', stats: { sessions: 89, messages: 3421, satisfaction: 92 }, capabilities: ['Multi-model support (GPT-4, Claude, Ollama)', 'Context-aware conversations', 'Session history and persistence'], satisfaction: 92 },
  { key: 'rag', name: 'RAG Chatbot', description: 'Retrieval-Augmented Generation', icon: '📚', color: '#ef4444', route: '/rag', trend: '+15%', stats: { documents: 342, chunks: 12400, queries: 892 }, capabilities: ['Knowledge base management', 'Document ingestion and chunking', 'Semantic search with vector DB'], satisfaction: 88 },
  { key: 'media', name: 'Media Library', description: 'Digital Asset Management', icon: '🎨', color: '#8b5cf6', route: '/media', trend: '+5%', stats: { files: 1203, storage: '2.4 GB', types: 12 }, capabilities: ['Upload and organize media files', 'Image optimization and thumbnails', 'CDN-ready asset delivery'], satisfaction: 90 },
  { key: 'pages', name: 'Page CMS', description: 'Content Management System', icon: '📄', color: '#ec4899', route: '/pages', trend: '+3%', stats: { pages: 89, templates: 12, drafts: 8 }, capabilities: ['WYSIWYG page editor', 'Drag-and-drop layout builder', 'Template gallery'], satisfaction: 87 },
  { key: 'face', name: 'Face Detection', description: 'AI-Powered Facial Recognition', icon: '🔍', color: '#14b8a6', route: '/face', trend: '+18%', stats: { detections: 456, accuracy: 94, collections: 8 }, capabilities: ['Real-time face detection', 'Face recognition and matching', 'Collection management'], satisfaction: 91 },
  { key: 'tenants', name: 'Tenant Manager', description: 'Multi-Tenant Workspace Administration', icon: '🏢', color: '#6366f1', route: '/tenants', trend: '+2%', stats: { tenants: 8, active: 6, users: 1247 }, capabilities: ['Multi-tenant workspace isolation', 'User role and permission management', 'Resource allocation and quotas'], satisfaction: 93 },
]

const systemHealth = computed(() => {
  const sys = stats.value.systemLoad || { cpu: 42, memory: 68, disk: 34, network: 23 }
  return [
    { label: 'CPU Usage', value: sys.cpu, class: sys.cpu < 70 ? 'health-good' : sys.cpu < 90 ? 'health-warn' : 'health-bad' },
    { label: 'Memory', value: sys.memory, class: sys.memory < 70 ? 'health-good' : sys.memory < 90 ? 'health-warn' : 'health-bad' },
    { label: 'Disk I/O', value: sys.disk, class: sys.disk < 70 ? 'health-good' : sys.disk < 90 ? 'health-warn' : 'health-bad' },
    { label: 'Network', value: sys.network, class: sys.network < 70 ? 'health-good' : sys.network < 90 ? 'health-warn' : 'health-bad' },
  ]
})

const techStack = ref([
  { name: 'Vue 3', icon: '💚', role: 'Frontend' },
  { name: 'Vite', icon: '⚡', role: 'Build Tool' },
  { name: 'Pinia', icon: '🍍', role: 'State' },
  { name: 'Yii2', icon: '🔷', role: 'Backend Framework' },
  { name: 'PHP 8.2', icon: '🐘', role: 'Runtime' },
  { name: 'MySQL', icon: '🗄️', role: 'Database' },
  { name: 'OpenAI', icon: '🧠', role: 'AI Provider' },
  { name: 'Ollama', icon: '🦙', role: 'Local AI' },
  { name: 'WebSocket', icon: '📡', role: 'Realtime' },
  { name: 'Docker', icon: '🐳', role: 'Deploy' },
])

function formatNumber(n) {
  if (typeof n === 'string') return n
  return n >= 1000 ? (n / 1000).toFixed(1) + 'k' : String(n)
}

function formatStatValue(val) {
  if (typeof val === 'string') return val
  return formatNumber(val)
}
</script>

<style scoped>
/* ===== HERO ===== */
.landing {
  padding: 0;
  margin: -24px;
  width: calc(100% + 48px);
}

.hero {
  position: relative;
  min-height: 80vh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  padding: 60px 40px;
}

.hero-orbs {
  position: absolute;
  inset: 0;
  pointer-events: none;
}

.orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.35;
  animation: orbFloat 20s ease-in-out infinite;
}

.orb-1 { width: 400px; height: 400px; background: var(--theme-accent1); top: -10%; left: -5%; }
.orb-2 { width: 350px; height: 350px; background: var(--theme-accent2); top: 50%; right: -8%; animation-delay: -5s; animation-duration: 25s; }
.orb-3 { width: 250px; height: 250px; background: var(--theme-accent3); bottom: -5%; left: 30%; animation-delay: -10s; animation-duration: 18s; }
.orb-4 { width: 200px; height: 200px; background: var(--theme-success); top: 20%; right: 25%; animation-delay: -15s; animation-duration: 22s; }

@keyframes orbFloat {
  0%, 100% { transform: translate(0, 0) scale(1); }
  25% { transform: translate(30px, -40px) scale(1.1); }
  50% { transform: translate(-20px, 20px) scale(0.95); }
  75% { transform: translate(15px, 30px) scale(1.05); }
}

.hero-grid-overlay {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(var(--theme-border) 1px, transparent 1px),
    linear-gradient(90deg, var(--theme-border) 1px, transparent 1px);
  background-size: 60px 60px;
  opacity: 0.15;
  mask-image: radial-gradient(ellipse at center, black 30%, transparent 70%);
  -webkit-mask-image: radial-gradient(ellipse at center, black 30%, transparent 70%);
}

.hero-content {
  position: relative;
  text-align: center;
  max-width: 800px;
  z-index: 1;
}

.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 16px;
  background: var(--theme-gradientSubtle);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-full);
  font-size: 13px;
  font-weight: 500;
  color: var(--theme-textSecondary);
  margin-bottom: 24px;
}

.badge-dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  background: var(--theme-success);
  animation: pulse 2s ease-in-out infinite;
}

.hero-title {
  font-size: clamp(36px, 6vw, 72px);
  font-weight: 800;
  line-height: 1.1;
  letter-spacing: -0.03em;
  margin-bottom: 20px;
}

.hero-line { display: block; }

.gradient-text {
  background: var(--theme-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.hero-subtitle {
  font-size: clamp(16px, 2vw, 20px);
  color: var(--theme-textSecondary);
  line-height: 1.6;
  max-width: 600px;
  margin: 0 auto 32px;
}

.hero-actions {
  display: flex;
  gap: 12px;
  justify-content: center;
  flex-wrap: wrap;
  margin-bottom: 48px;
}

.hero-actions .btn {
  padding: 14px 28px;
  font-size: 16px;
  font-weight: 600;
  border-radius: var(--radius-lg);
  display: inline-flex;
  align-items: center;
  gap: 8px;
  text-decoration: none;
}

.hero-stats {
  display: flex;
  gap: 40px;
  justify-content: center;
  flex-wrap: wrap;
}

.hero-stat {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 4px;
}

.hero-stat-value {
  font-size: 24px;
  font-weight: 700;
  color: var(--theme-text);
}

.hero-stat-label {
  font-size: 13px;
  color: var(--theme-textSecondary);
}

/* ===== SECTIONS ===== */
.section-header {
  text-align: center;
  margin-bottom: 48px;
}

.section-tag {
  display: inline-block;
  padding: 4px 12px;
  background: var(--theme-gradientSubtle);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-full);
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: var(--theme-accent1);
  margin-bottom: 16px;
}

.section-title {
  font-size: clamp(24px, 4vw, 40px);
  font-weight: 800;
  color: var(--theme-text);
  letter-spacing: -0.02em;
  margin-bottom: 12px;
}

.section-desc {
  font-size: 16px;
  color: var(--theme-textSecondary);
  max-width: 500px;
  margin: 0 auto;
}

/* ===== METRICS INFOGRAPHIC ===== */
.metrics-section {
  padding: 60px 0;
}

.metrics-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}

.metric-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 16px;
  padding: 28px 20px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-xl);
  transition: all 0.3s;
}

.metric-card:hover {
  border-color: var(--theme-accent1);
  box-shadow: var(--theme-glow);
  transform: translateY(-3px);
}

.metric-ring-wrap {
  position: relative;
  width: 100px;
  height: 100px;
}

.metric-ring-svg {
  width: 100%;
  height: 100%;
}

.metric-ring-fill {
  transition: stroke-dasharray 1.5s ease-in-out;
}

.metric-ring-label {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.metric-ring-value {
  font-size: 22px;
  font-weight: 700;
  background: var(--theme-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.metric-ring-sublabel {
  font-size: 10px;
  color: var(--theme-textSecondary);
  font-weight: 500;
}

.metric-info {
  text-align: center;
}

.metric-title {
  display: block;
  font-size: 14px;
  font-weight: 600;
  color: var(--theme-text);
  margin-bottom: 2px;
}

.metric-subtitle {
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.metric-sparkline {
  display: flex;
  align-items: flex-end;
  gap: 3px;
  height: 40px;
  width: 100%;
}

.sparkline-bar {
  flex: 1;
  min-width: 4px;
  border-radius: 2px 2px 0 0;
  transition: all 0.3s ease;
  opacity: 0.6;
}

.metric-card:hover .sparkline-bar {
  opacity: 1;
}

/* ===== MODULES SHOWCASE ===== */
.modules-section {
  padding: 60px 0;
}

.modules-showcase-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;
}

.module-showcase {
  position: relative;
  border-radius: var(--radius-xl);
  overflow: hidden;
  text-decoration: none;
  color: inherit;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.module-showcase:hover {
  transform: translateY(-4px);
}

.module-showcase-glow {
  position: absolute;
  inset: -1px;
  border-radius: inherit;
  opacity: 0;
  transition: opacity 0.4s;
  filter: blur(20px);
  z-index: 0;
}

.module-showcase:hover .module-showcase-glow {
  opacity: 0.2;
}

.module-showcase-inner {
  position: relative;
  z-index: 1;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: inherit;
  padding: 24px;
  height: 100%;
  display: flex;
  flex-direction: column;
  transition: border-color 0.3s, box-shadow 0.3s;
}

.module-showcase:hover .module-showcase-inner {
  border-color: var(--theme-accent1);
  box-shadow: 0 0 30px rgba(0, 0, 0, 0.15);
}

.module-showcase-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  margin-bottom: 16px;
}

.module-showcase-icon {
  width: 56px;
  height: 56px;
  border-radius: var(--radius-lg);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
}

.module-showcase-trend {
  padding: 4px 10px;
  border-radius: var(--radius-full);
  font-size: 12px;
  font-weight: 600;
  background: rgba(34, 197, 94, 0.1);
  color: #22c55e;
}

.module-showcase-name {
  font-size: 20px;
  font-weight: 700;
  color: var(--theme-text);
  margin-bottom: 4px;
}

.module-showcase-desc {
  font-size: 13px;
  color: var(--theme-textSecondary);
  margin-bottom: 16px;
  line-height: 1.5;
}

.module-showcase-stats {
  display: flex;
  gap: 16px;
  margin-bottom: 16px;
  padding: 12px;
  background: var(--theme-surface);
  border-radius: var(--radius-md);
}

.module-stat {
  text-align: center;
  flex: 1;
}

.module-stat-value {
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
}

.module-stat-label {
  font-size: 11px;
  color: var(--theme-textSecondary);
  margin-top: 2px;
  display: block;
  text-transform: capitalize;
}

.module-showcase-capabilities {
  flex: 1;
  margin-bottom: 16px;
}

.capability-list {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.capability-pill {
  padding: 4px 10px;
  background: var(--theme-gradientSubtle);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-full);
  font-size: 11px;
  font-weight: 500;
  color: var(--theme-accent1);
  transition: all 0.2s;
  cursor: default;
}

.capability-pill:hover {
  background: var(--theme-accent1);
  color: white;
  border-color: transparent;
  transform: translateY(-1px);
}

.module-showcase-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.module-satisfaction {
  display: flex;
  align-items: center;
  gap: 8px;
  flex: 1;
  max-width: 200px;
}

.satisfaction-label {
  font-size: 11px;
  color: var(--theme-textSecondary);
  white-space: nowrap;
}

.satisfaction-bar {
  flex: 1;
  height: 4px;
  background: var(--theme-surface);
  border-radius: 2px;
  overflow: hidden;
}

.satisfaction-fill {
  height: 100%;
  border-radius: 2px;
  transition: width 1s ease-in-out;
}

.satisfaction-value {
  font-size: 12px;
  font-weight: 600;
  color: var(--theme-text);
  white-space: nowrap;
}

.module-showcase-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 16px;
  background: var(--theme-gradient);
  color: white;
  border-radius: var(--radius-md);
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s;
}

.module-showcase:hover .module-showcase-link {
  transform: translateX(4px);
  box-shadow: var(--theme-glowAccent);
}

.link-arrow {
  transition: transform 0.2s;
}

.module-showcase:hover .link-arrow {
  transform: translateX(3px);
}

/* ===== SYSTEM SECTION ===== */
.system-section {
  padding: 60px 0;
}

.system-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;
}

.health-grid {
  display: flex;
  flex-direction: column;
  gap: 16px;
  margin-bottom: 24px;
}

.health-metrics {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
  padding-top: 16px;
  border-top: 1px solid var(--theme-border);
}

.health-metric {
  text-align: center;
}

.health-metric-value {
  display: block;
  font-size: 18px;
  font-weight: 700;
  background: var(--theme-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.health-metric-label {
  font-size: 11px;
  color: var(--theme-textSecondary);
}

/* ===== TECH STACK ===== */
.tech-section {
  padding: 60px 0;
}

.tech-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 12px;
}

.tech-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  padding: 20px 12px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  transition: all 0.3s;
}

.tech-card:hover {
  border-color: var(--theme-accent1);
  transform: translateY(-2px);
  box-shadow: var(--theme-glow);
}

.tech-icon { font-size: 28px; }
.tech-name { font-size: 13px; font-weight: 600; color: var(--theme-text); }
.tech-role { font-size: 11px; color: var(--theme-textSecondary); }

/* ===== FOOTER ===== */
.landing-footer {
  padding: 48px 0;
  border-top: 1px solid var(--theme-border);
  margin-top: 40px;
}

.footer-content { text-align: center; }

.footer-brand {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  margin-bottom: 12px;
}

.footer-logo {
  width: 32px; height: 32px;
  border-radius: var(--radius-md);
  display: flex; align-items: center; justify-content: center;
  color: white; font-weight: 700; font-size: 16px;
}

.footer-name {
  font-size: 16px;
  font-weight: 700;
  color: var(--theme-text);
}

.footer-text {
  font-size: 14px;
  color: var(--theme-textSecondary);
  margin-bottom: 16px;
}

.footer-links {
  display: flex;
  gap: 20px;
  justify-content: center;
}

.footer-links a {
  font-size: 13px;
  color: var(--theme-textSecondary);
  text-decoration: none;
  transition: color 0.2s;
}

.footer-links a:hover { color: var(--theme-accent1); }

/* ===== RESPONSIVE ===== */
@media (max-width: 1280px) {
  .modules-showcase-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 1024px) {
  .metrics-grid { grid-template-columns: repeat(2, 1fr); }
  .system-grid { grid-template-columns: 1fr; }
  .tech-grid { grid-template-columns: repeat(4, 1fr); }
}

@media (max-width: 640px) {
  .hero { padding: 40px 20px; min-height: 70vh; }
  .hero-stats { gap: 24px; }
  .metrics-grid { grid-template-columns: 1fr; }
  .modules-showcase-grid { grid-template-columns: 1fr; }
  .tech-grid { grid-template-columns: repeat(3, 1fr); }
  .health-metrics { grid-template-columns: repeat(2, 1fr); }
}
</style>
