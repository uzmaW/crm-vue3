<template>
  <div class="crm-overview animate-fadeIn">
    <div class="page-header">
      <h1>CRM Overview</h1>
      <div class="flex gap-3">
        <button type="button" class="btn btn-secondary btn-sm" @click="exportData">📥 Export</button>
        <router-link to="/crm/deals" class="btn btn-primary btn-sm">+ New Deal</router-link>
      </div>
    </div>

    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div class="stat-card" v-for="(s, i) in crmStats" :key="i">
        <div class="stat-icon">{{ s.icon }}</div>
        <div class="stat-value">{{ s.value }}</div>
        <div class="stat-label">{{ s.label }}</div>
      </div>
    </div>

    <!-- Pipeline -->
    <div class="card" style="margin-bottom: 24px;">
      <div class="card-header">
        <h3>Deal Pipeline</h3>
      </div>
      <div class="card-body">
        <div class="pipeline">
          <div v-for="stage in pipeline" :key="stage.name" class="pipeline-stage">
            <div class="stage-header">
              <span class="stage-name">{{ stage.name }}</span>
              <span class="badge badge-accent">{{ stage.deals.length }}</span>
            </div>
            <div class="stage-value">{{ formatCurrency(stage.value) }}</div>
            <div class="stage-deals">
              <div v-for="deal in stage.deals" :key="deal.id" class="deal-card">
                <div class="deal-title">{{ deal.title }}</div>
                <div class="deal-meta">
                  <span>{{ formatCurrency(deal.amount) }}</span>
                  <span>{{ deal.contact }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="card">
      <div class="card-header">
        <h3>Recent Activity</h3>
      </div>
      <div class="card-body">
        <div v-for="activity in recentActivity" :key="activity.id" class="activity-row">
          <div class="activity-dot" :style="{ background: activity.color }"></div>
          <div class="activity-info">
            <div class="activity-text">{{ activity.text }}</div>
            <div class="activity-time">{{ activity.time }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { formatCurrency } from '../composables/useFormatters'

const router = useRouter()

function exportData() {
  const data = JSON.stringify({ stats: crmStats.value, pipeline: pipeline.value }, null, 2)
  const blob = new Blob([data], { type: 'application/json' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = 'crm-export.json'
  a.click()
  URL.revokeObjectURL(url)
}

const crmStats = ref([
  { icon: '👤', value: '2,847', label: 'Total Contacts' },
  { icon: '💰', value: '$48.2K', label: 'Pipeline Value' },
  { icon: '✅', value: '23', label: 'Won This Month' },
  { icon: '📈', value: '67%', label: 'Win Rate' },
])

const pipeline = ref([
  {
    name: 'Lead', value: 12400,
    deals: [
      { id: 1, title: 'Acme Corp', amount: 5000, contact: 'John Doe' },
      { id: 2, title: 'TechStart', amount: 7400, contact: 'Jane Smith' },
    ]
  },
  {
    name: 'Proposal', value: 18900,
    deals: [
      { id: 3, title: 'Global Inc', amount: 12000, contact: 'Bob Wilson' },
      { id: 4, title: 'DataFlow', amount: 6900, contact: 'Alice Brown' },
    ]
  },
  {
    name: 'Negotiation', value: 9800,
    deals: [
      { id: 5, title: 'CloudBase', amount: 9800, contact: 'Charlie Davis' },
    ]
  },
  {
    name: 'Closed Won', value: 24500,
    deals: [
      { id: 6, title: 'MegaCorp', amount: 15000, contact: 'Eva Martinez' },
      { id: 7, title: 'InnovateCo', amount: 9500, contact: 'Frank Lee' },
    ]
  },
])

const recentActivity = ref([
  { id: 1, text: 'New deal "Acme Corp" created by John', time: '2 hours ago', color: 'var(--theme-accent1)' },
  { id: 2, text: 'Contact Sarah Chen updated their profile', time: '4 hours ago', color: 'var(--theme-success)' },
  { id: 3, text: 'Deal "Global Inc" moved to Proposal stage', time: '6 hours ago', color: 'var(--theme-accent2)' },
  { id: 4, text: 'New company "TechStart" added to CRM', time: '1 day ago', color: 'var(--theme-warning)' },
  { id: 5, text: 'Deal "MegaCorp" marked as Won', time: '2 days ago', color: 'var(--theme-success)' },
])
</script>

<style scoped>
.pipeline {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  overflow-x: auto;
}

.pipeline-stage {
  min-width: 220px;
}

.stage-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 4px;
}

.stage-name {
  font-weight: 600;
  font-size: 14px;
  color: var(--theme-text);
}

.stage-value {
  font-size: 13px;
  color: var(--theme-textSecondary);
  margin-bottom: 12px;
}

.stage-deals {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.deal-card {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  padding: 12px;
  transition: all var(--transition);
  cursor: pointer;

  &:hover {
    border-color: var(--theme-accent1);
    box-shadow: var(--theme-glow);
    transform: translateY(-1px);
  }
}

.deal-title {
  font-weight: 600;
  font-size: 13px;
  color: var(--theme-text);
  margin-bottom: 4px;
}

.deal-meta {
  display: flex;
  justify-content: space-between;
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.activity-row {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 12px 0;
  border-bottom: 1px solid var(--theme-border);

  &:last-child { border-bottom: none; }
}

.activity-dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  margin-top: 6px;
  flex-shrink: 0;
}

.activity-text {
  font-size: 14px;
  color: var(--theme-text);
}

.activity-time {
  font-size: 12px;
  color: var(--theme-textSecondary);
  margin-top: 2px;
}

@media (max-width: 1024px) {
  .pipeline { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
  .pipeline { grid-template-columns: 1fr; }
}
</style>
