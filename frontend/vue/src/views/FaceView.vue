<template>
  <div class="face-view animate-fadeIn">
    <div class="page-header">
      <h1>Face Detection</h1>
      <div class="flex gap-3">
        <button class="btn btn-secondary btn-sm">📥 Export</button>
        <button class="btn btn-primary" @click="showModal = true">+ New Collection</button>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div class="stat-card" v-for="(s, i) in faceStats" :key="i">
        <div class="stat-icon">{{ s.icon }}</div>
        <div class="stat-value">{{ s.value }}</div>
        <div class="stat-label">{{ s.label }}</div>
      </div>
    </div>

    <!-- Collections -->
    <div class="grid grid-3">
      <div v-for="collection in collections" :key="collection.id" class="card collection-card">
        <div class="collection-preview" :style="{ background: collection.gradient }">
          <div class="face-grid">
            <div v-for="n in 6" :key="n" class="face-thumb">
              {{ collection.faces[n - 1] || '👤' }}
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="flex justify-between items-center" style="margin-bottom: 8px;">
            <h4 style="margin: 0;">{{ collection.name }}</h4>
            <span class="badge badge-accent">{{ collection.count }} faces</span>
          </div>
          <p style="font-size: 13px; color: var(--theme-textSecondary); margin-bottom: 12px;">{{ collection.description }}</p>
          <div class="flex gap-2">
            <button class="btn btn-secondary btn-sm" style="flex: 1;">View Collection</button>
            <button class="btn btn-ghost btn-sm">✏️</button>
            <button class="btn btn-ghost btn-sm" style="color: var(--theme-danger);">🗑️</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Detections -->
    <div class="card" style="margin-top: 24px;">
      <div class="card-header">
        <h3>Recent Detections</h3>
      </div>
      <div class="card-body">
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>Face</th>
                <th>Label</th>
                <th>Collection</th>
                <th>Confidence</th>
                <th>Detected</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="detection in detections" :key="detection.id">
                <td>
                  <div class="face-avatar">{{ detection.emoji }}</div>
                </td>
                <td style="font-weight: 600;">{{ detection.label }}</td>
                <td><span class="badge badge-accent">{{ detection.collection }}</span></td>
                <td>
                  <div class="confidence-bar">
                    <div class="confidence-fill" :style="{ width: detection.confidence + '%' }"></div>
                    <span class="confidence-text">{{ detection.confidence }}%</span>
                  </div>
                </td>
                <td style="color: var(--theme-textSecondary);">{{ detection.time }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <Teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
        <div class="modal">
          <div class="modal-header">
            <h2>New Face Collection</h2>
            <button class="btn btn-ghost btn-sm" @click="showModal = false">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Collection Name</label>
                <input v-model="newCollection.name" class="input" placeholder="Enter collection name" />
              </div>
              <div>
                <label class="form-label">Description</label>
                <input v-model="newCollection.description" class="input" placeholder="Brief description" />
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" @click="showModal = false">Cancel</button>
            <button class="btn btn-primary" @click="createCollection">Create Collection</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const showModal = ref(false)
const newCollection = ref({ name: '', description: '' })

const faceStats = ref([
  { icon: '🔍', value: '456', label: 'Total Faces' },
  { icon: '📁', value: '12', label: 'Collections' },
  { icon: '✅', value: '94%', label: 'Accuracy' },
  { icon: '⚡', value: '23ms', label: 'Avg Response' },
])

const collections = ref([
  {
    id: 1, name: 'Employees', description: 'Company team members for access control',
    count: 45, gradient: 'linear-gradient(135deg, #667eea, #764ba2)',
    faces: ['👨', '👩', '👨', '👩', '👨', '👩']
  },
  {
    id: 2, name: 'VIP Clients', description: 'Important clients for personalized service',
    count: 23, gradient: 'linear-gradient(135deg, #f093fb, #f5576c)',
    faces: ['👨', '👩', '👨', '👩', '👨', '👩']
  },
  {
    id: 3, name: 'Visitors', description: 'Regular visitors and guests',
    count: 128, gradient: 'linear-gradient(135deg, #4facfe, #00f2fe)',
    faces: ['👨', '👩', '👨', '👩', '👨', '👩']
  },
])

const detections = ref([
  { id: 1, emoji: '👨', label: 'John Smith', collection: 'Employees', confidence: 98, time: '2 min ago' },
  { id: 2, emoji: '👩', label: 'Sarah Chen', collection: 'VIP Clients', confidence: 95, time: '5 min ago' },
  { id: 3, emoji: '👨', label: 'Marcus Rivera', collection: 'Employees', confidence: 92, time: '12 min ago' },
  { id: 4, emoji: '👩', label: 'Elena Kozlov', collection: 'Visitors', confidence: 87, time: '1 hour ago' },
])

function createCollection() {
  if (newCollection.value.name) {
    const gradients = [
      'linear-gradient(135deg, #43e97b, #38f9d7)',
      'linear-gradient(135deg, #fa709a, #fee140)',
      'linear-gradient(135deg, #a18cd1, #fbc2eb)',
    ]
    collections.value.push({
      id: Date.now(),
      ...newCollection.value,
      count: 0,
      gradient: gradients[collections.value.length % gradients.length],
      faces: []
    })
    newCollection.value = { name: '', description: '' }
    showModal.value = false
  }
}
</script>

<style scoped>
.collection-card {
  transition: all var(--transition);

  &:hover {
    transform: translateY(-4px);
    box-shadow: var(--theme-glow), var(--theme-shadow);
    border-color: var(--theme-accent1);
  }
}

.collection-preview {
  height: 120px;
  padding: 16px;
}

.face-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 8px;
}

.face-thumb {
  width: 100%;
  aspect-ratio: 1;
  background: rgba(255,255,255,0.2);
  border-radius: var(--radius-sm);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
}

.face-avatar {
  width: 40px; height: 40px;
  border-radius: 50%;
  background: var(--theme-gradientSubtle);
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
}

.confidence-bar {
  position: relative;
  width: 100px; height: 8px;
  background: var(--theme-surface);
  border-radius: 4px;
  overflow: hidden;
}

.confidence-fill {
  height: 100%;
  background: var(--theme-gradient);
  border-radius: 4px;
  transition: width 1s ease;
}

.confidence-text {
  position: absolute;
  right: 0; top: -18px;
  font-size: 12px;
  font-weight: 600;
  color: var(--theme-text);
}

.form-label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: var(--theme-text);
  margin-bottom: 4px;
}
</style>
