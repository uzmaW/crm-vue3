<template>
  <div class="kb-detail animate-fadeIn">
    <div class="page-header">
      <div class="flex items-center gap-3">
        <router-link to="/rag" class="btn btn-ghost btn-sm">← Back</router-link>
        <h1>{{ kb.name }}</h1>
        <span :class="['badge', statusClass(kb.status)]">{{ kb.status }}</span>
      </div>
      <div class="flex gap-3">
        <router-link :to="`/rag/kb/${kb.id}/chat`" class="btn btn-primary">💬 Chat with KB</router-link>
        <button type="button" class="btn btn-secondary" @click="showAddDoc = true">+ Add Document</button>
      </div>
    </div>

    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div class="stat-card"><div class="stat-icon">📄</div><div class="stat-value">{{ kb.document_count }}</div><div class="stat-label">Documents</div></div>
      <div class="stat-card"><div class="stat-icon">🧩</div><div class="stat-value">{{ kb.chunk_count }}</div><div class="stat-label">Chunks</div></div>
      <div class="stat-card"><div class="stat-icon">💬</div><div class="stat-value">{{ kb.chats_count }}</div><div class="stat-label">Chats</div></div>
      <div class="stat-card"><div class="stat-icon">🎯</div><div class="stat-value">{{ kb.accuracy || 94 }}%</div><div class="stat-label">Accuracy</div></div>
    </div>

    <div class="grid grid-2">
      <!-- Documents -->
      <div class="card">
        <div class="card-header">
          <h3>Documents</h3>
          <button type="button" class="btn btn-ghost btn-sm" @click="showAddDoc = true">+ Add</button>
        </div>
        <div class="card-body">
          <div v-for="doc in documents" :key="doc.id" class="doc-row">
            <span class="doc-icon">{{ docIcon(doc.type) }}</span>
            <div class="doc-info">
              <div class="doc-title">{{ doc.title }}</div>
              <div class="doc-meta">{{ doc.type }} • {{ doc.chunk_count }} chunks • {{ doc.time }}</div>
            </div>
            <span :class="['badge', docStatusClass(doc.status)]">{{ doc.status }}</span>
          </div>
        </div>
      </div>

      <!-- Recent Chats -->
      <div class="card">
        <div class="card-header">
          <h3>Recent Chats</h3>
          <router-link :to="`/rag/kb/${kb.id}/chat`" class="btn btn-ghost btn-sm">New Chat →</router-link>
        </div>
        <div class="card-body">
          <div v-for="chat in chats" :key="chat.id" class="chat-row">
            <span class="chat-icon">💬</span>
            <div class="chat-info">
              <div class="chat-title">{{ chat.title || 'RAG Chat' }}</div>
              <div class="chat-meta">{{ chat.messages_count || 0 }} messages • {{ chat.time }}</div>
            </div>
            <router-link :to="`/rag/kb/${kb.id}/chat?chat=${chat.id}`" class="btn btn-ghost btn-sm">→</router-link>
          </div>
        </div>
      </div>
    </div>

    <!-- Add Document Modal -->
    <Teleport to="body">
      <div v-if="showAddDoc" class="modal-overlay" @click.self="showAddDoc = false">
        <div class="modal">
          <div class="modal-header">
            <h2>Add Document</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="showAddDoc = false">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Document Title</label>
                <input v-model="newDoc.title" class="input" placeholder="Enter document title" />
              </div>
              <div>
                <label class="form-label">Type</label>
                <select v-model="newDoc.type" class="input">
                  <option value="text">Text Content</option>
                  <option value="file">File Upload</option>
                  <option value="url">URL Import</option>
                </select>
              </div>
              <div v-if="newDoc.type === 'text'">
                <label class="form-label">Content</label>
                <textarea v-model="newDoc.content" class="input" rows="8" placeholder="Paste your document content here..."></textarea>
              </div>
              <div v-else-if="newDoc.type === 'url'">
                <label class="form-label">URL</label>
                <input v-model="newDoc.url" class="input" placeholder="https://example.com/doc" />
              </div>
              <div v-else>
                <label class="form-label">Upload File</label>
                <div class="upload-zone">
                  <span style="font-size: 32px;">📁</span>
                  <p>Drag & drop or click to browse</p>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showAddDoc = false">Cancel</button>
            <button type="button" class="btn btn-primary" @click="addDocument">Add Document</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()
const showAddDoc = ref(false)
const newDoc = ref({ title: '', type: 'text', content: '', url: '' })

const kb = ref({
  id: route.params.id || 1,
  name: 'Product Documentation',
  description: 'Complete product guides, API docs and tutorials',
  document_count: 156,
  chunk_count: 4500,
  chats_count: 234,
  status: 'ready',
  accuracy: 94
})

const documents = ref([
  { id: 1, title: 'Getting Started Guide', type: 'text', chunk_count: 45, status: 'indexed', time: '2 hours ago' },
  { id: 2, title: 'API Reference v2', type: 'file', chunk_count: 120, status: 'indexed', time: '1 day ago' },
  { id: 3, title: 'Video Tutorials', type: 'url', chunk_count: 34, status: 'indexed', time: '3 days ago' },
  { id: 4, title: 'FAQ Database', type: 'text', chunk_count: 89, status: 'processing', time: '5 hours ago' },
  { id: 5, title: 'Release Notes 2024', type: 'file', chunk_count: 23, status: 'indexed', time: '1 week ago' },
])

const chats = ref([
  { id: 1, title: 'How to integrate API?', messages_count: 12, time: '2 hours ago' },
  { id: 2, title: 'Feature comparison', messages_count: 8, time: '1 day ago' },
  { id: 3, title: 'Troubleshooting guide', messages_count: 15, time: '3 days ago' },
])

function docIcon(type) {
  return { text: '📝', file: '📄', url: '🔗' }[type] || '📄'
}

function statusClass(status) {
  return { ready: 'badge-success', processing: 'badge-warning', error: 'badge-danger' }[status] || 'badge-info'
}

function docStatusClass(status) {
  return { indexed: 'badge-success', processing: 'badge-warning', pending: 'badge-info' }[status] || 'badge-info'
}

function addDocument() {
  if (newDoc.value.title) {
    documents.value.unshift({
      id: Date.now(),
      title: newDoc.value.title,
      type: newDoc.value.type,
      chunk_count: 0,
      status: 'processing',
      time: 'just now'
    })
    newDoc.value = { title: '', type: 'text', content: '', url: '' }
    showAddDoc.value = false
  }
}
</script>

<style scoped>
.doc-row, .chat-row {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 0;
  border-bottom: 1px solid var(--theme-border);
  &:last-child { border-bottom: none; }
}

.doc-icon, .chat-icon {
  width: 36px; height: 36px;
  background: var(--theme-gradientSubtle);
  border-radius: var(--radius-md);
  display: flex; align-items: center; justify-content: center;
  font-size: 16px;
}

.doc-info, .chat-info { flex: 1; min-width: 0; }
.doc-title, .chat-title { font-weight: 600; font-size: 14px; color: var(--theme-text); }
.doc-meta, .chat-meta { font-size: 12px; color: var(--theme-textSecondary); margin-top: 2px; }

.form-label { display: block; font-size: 13px; font-weight: 600; color: var(--theme-text); margin-bottom: 4px; }
textarea.input { resize: vertical; font-family: var(--font-sans); }

select.input {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat; background-position: right 12px center; padding-right: 36px;
}

.upload-zone {
  border: 2px dashed var(--theme-border);
  border-radius: var(--radius-lg);
  padding: 32px;
  text-align: center;
  cursor: pointer;
  transition: all var(--transition);
  &:hover { border-color: var(--theme-accent1); background: var(--theme-gradientSubtle); }
  p { font-size: 13px; color: var(--theme-textSecondary); margin-top: 8px; }
}
</style>
