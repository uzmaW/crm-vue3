<template>
  <div class="media-view animate-fadeIn">
    <div class="page-header">
      <h1>Media Library</h1>
      <div class="flex gap-3">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input v-model="search" class="input" placeholder="Search files..." />
        </div>
        <button type="button" class="btn btn-primary" @click="showUpload = true">📤 Upload Files</button>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div class="stat-card" v-for="(s, i) in mediaStats" :key="i">
        <div class="stat-icon">{{ s.icon }}</div>
        <div class="stat-value">{{ s.value }}</div>
        <div class="stat-label">{{ s.label }}</div>
      </div>
    </div>

    <!-- View Toggle -->
    <div class="flex justify-between items-center" style="margin-bottom: 16px;">
      <div class="flex gap-2">
        <button type="button" :class="['btn', viewMode === 'grid' ? 'btn-primary' : 'btn-ghost', 'btn-sm']" @click="viewMode = 'grid'">▦ Grid</button>
        <button type="button" :class="['btn', viewMode === 'list' ? 'btn-primary' : 'btn-ghost', 'btn-sm']" @click="viewMode = 'list'">☰ List</button>
      </div>
      <div class="flex gap-2">
        <button type="button" v-for="filter in filters" :key="filter" :class="['btn', activeFilter === filter ? 'btn-primary' : 'btn-ghost', 'btn-sm']" @click="activeFilter = filter">{{ filter }}</button>
      </div>
    </div>

    <!-- Grid View -->
    <div v-if="viewMode === 'grid'" class="media-grid">
      <div v-for="file in filteredFiles" :key="file.id" class="media-item" @click="selectFile(file)">
        <div class="media-preview" :style="{ background: file.preview }">
          <span class="media-type-icon">{{ file.icon }}</span>
        </div>
        <div class="media-info">
          <div class="media-name">{{ file.name }}</div>
          <div class="media-meta">{{ file.size }} • {{ file.type }}</div>
        </div>
      </div>
    </div>

    <!-- List View -->
    <div v-else class="card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>File</th>
              <th>Type</th>
              <th>Size</th>
              <th>Modified</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="file in filteredFiles" :key="file.id">
              <td>
                <div class="flex items-center gap-3">
                  <span style="font-size: 24px;">{{ file.icon }}</span>
                  <span style="font-weight: 600;">{{ file.name }}</span>
                </div>
              </td>
              <td><span class="badge badge-accent">{{ file.type }}</span></td>
              <td>{{ file.size }}</td>
              <td>{{ file.modified }}</td>
              <td>
                <div class="flex gap-2">
                  <button type="button" class="btn btn-ghost btn-sm" @click.stop="downloadFile(file)">📥</button>
                  <button type="button" class="btn btn-ghost btn-sm" style="color: var(--theme-danger);" @click.stop="deleteFile(file.id)">🗑️</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Upload Modal -->
    <Teleport to="body">
      <div v-if="showUpload" class="modal-overlay" @click.self="showUpload = false">
        <div class="modal">
          <div class="modal-header">
            <h2>Upload Files</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="showUpload = false">✕</button>
          </div>
          <div class="modal-body">
            <div class="upload-zone">
              <div class="upload-icon">📁</div>
              <p>Drag & drop files here or click to browse</p>
              <p style="font-size: 12px; color: var(--theme-textSecondary);">Supports: JPG, PNG, GIF, PDF, MP4</p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showUpload = false">Cancel</button>
            <button type="button" class="btn btn-primary" @click="uploadFiles">Upload</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const search = ref('')
const viewMode = ref('grid')
const activeFilter = ref('All')
const showUpload = ref(false)
const selectedFile = ref(null)

const filters = ['All', 'Images', 'Documents', 'Videos']

const mediaStats = ref([
  { icon: '📁', value: '1,203', label: 'Total Files' },
  { icon: '🖼️', value: '847', label: 'Images' },
  { icon: '📄', value: '289', label: 'Documents' },
  { icon: '💾', value: '2.4 GB', label: 'Storage Used' },
])

const previewColors = [
  'linear-gradient(135deg, #667eea, #764ba2)',
  'linear-gradient(135deg, #f093fb, #f5576c)',
  'linear-gradient(135deg, #4facfe, #00f2fe)',
  'linear-gradient(135deg, #43e97b, #38f9d7)',
  'linear-gradient(135deg, #fa709a, #fee140)',
  'linear-gradient(135deg, #a18cd1, #fbc2eb)',
]

const files = ref([
  { id: 1, name: 'hero-banner.jpg', type: 'Image', size: '2.4 MB', modified: '2 hours ago', icon: '🖼️', filter: 'Images', preview: previewColors[0] },
  { id: 2, name: 'company-logo.png', type: 'Image', size: '156 KB', modified: '1 day ago', icon: '🖼️', filter: 'Images', preview: previewColors[1] },
  { id: 3, name: 'annual-report.pdf', type: 'Document', size: '4.8 MB', modified: '3 days ago', icon: '📄', filter: 'Documents', preview: previewColors[2] },
  { id: 4, name: 'product-demo.mp4', type: 'Video', size: '48.2 MB', modified: '1 week ago', icon: '🎬', filter: 'Videos', preview: previewColors[3] },
  { id: 5, name: 'team-photo.jpg', type: 'Image', size: '3.1 MB', modified: '2 weeks ago', icon: '🖼️', filter: 'Images', preview: previewColors[4] },
  { id: 6, name: 'presentation.pptx', type: 'Document', size: '12.5 MB', modified: '3 weeks ago', icon: '📄', filter: 'Documents', preview: previewColors[5] },
])

const filteredFiles = computed(() => {
  let result = files.value
  if (activeFilter.value !== 'All') result = result.filter(f => f.filter === activeFilter.value)
  if (search.value) {
    const q = search.value.toLowerCase()
    result = result.filter(f => f.name.toLowerCase().includes(q))
  }
  return result
})

function selectFile(file) {
  selectedFile.value = file
}

function downloadFile(file) {
  const content = `File: ${file.name}\nType: ${file.type}\nSize: ${file.size}\nModified: ${file.modified}`
  const blob = new Blob([content], { type: 'text/plain' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = file.name
  a.click()
  URL.revokeObjectURL(url)
}

function deleteFile(id) {
  if (confirm('Delete this file?')) {
    files.value = files.value.filter(f => f.id !== id)
    if (selectedFile.value?.id === id) selectedFile.value = null
  }
}

function uploadFiles() {
  showUpload.value = false
}
</script>

<style scoped>
.media-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 16px;
}

.media-item {
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  overflow: hidden;
  cursor: pointer;
  transition: all var(--transition);

  &:hover {
    transform: translateY(-4px);
    box-shadow: var(--theme-glow), var(--theme-shadow);
    border-color: var(--theme-accent1);
  }
}

.media-preview {
  height: 140px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.media-type-icon {
  font-size: 36px;
  filter: drop-shadow(0 2px 8px rgba(0,0,0,0.3));
}

.media-info {
  padding: 12px;
}

.media-name {
  font-weight: 600;
  font-size: 13px;
  color: var(--theme-text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.media-meta {
  font-size: 12px;
  color: var(--theme-textSecondary);
  margin-top: 2px;
}

.upload-zone {
  border: 2px dashed var(--theme-border);
  border-radius: var(--radius-lg);
  padding: 48px 24px;
  text-align: center;
  transition: all var(--transition);
  cursor: pointer;

  &:hover {
    border-color: var(--theme-accent1);
    background: var(--theme-gradientSubtle);
  }
}

.upload-icon {
  font-size: 48px;
  margin-bottom: 12px;
}
</style>
