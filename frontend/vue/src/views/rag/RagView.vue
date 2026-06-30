<template>
  <div class="rag-view animate-fadeIn">
    <div class="page-header">
      <h1>RAG Chatbot</h1>
      <div class="flex gap-3">
        <router-link to="/rag/search" class="btn btn-secondary btn-sm">🔍 Search</router-link>
        <button type="button" class="btn btn-primary" @click="showCreateKB = true">+ New Knowledge Base</button>
      </div>
    </div>

    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div class="stat-card" v-for="(s, i) in ragStats" :key="i">
        <div class="stat-icon">{{ s.icon }}</div>
        <div class="stat-value">{{ s.value }}</div>
        <div class="stat-label">{{ s.label }}</div>
      </div>
    </div>

    <div class="grid grid-3">
      <div v-for="kb in knowledgeBases" :key="kb.id" class="card kb-card">
        <div class="kb-header" :style="{ background: kbGradient(kb.status) }">
          <div class="kb-icon">📚</div>
          <div>
            <h3 style="margin: 0; color: white;">{{ kb.name }}</h3>
            <span class="kb-meta">{{ kb.document_count || 0 }} documents</span>
          </div>
          <span :class="['badge', statusClass(kb.status)]" style="margin-left: auto;">{{ kb.status }}</span>
        </div>
        <div class="card-body">
          <p class="kb-desc">{{ kb.description || 'No description' }}</p>
          <div class="kb-stats-row">
            <div class="ks-item">
              <span class="ks-value">{{ kb.document_count || 0 }}</span>
              <span class="ks-label">Docs</span>
            </div>
            <div class="ks-item">
              <span class="ks-value">{{ kb.chunk_count || 0 }}</span>
              <span class="ks-label">Chunks</span>
            </div>
            <div class="ks-item">
              <span class="ks-value">{{ kb.chats_count || 0 }}</span>
              <span class="ks-label">Chats</span>
            </div>
          </div>
          <div class="flex gap-2" style="margin-top: 16px;">
            <router-link :to="`/rag/kb/${kb.id}`" class="btn btn-primary btn-sm" style="flex: 1;">Open →</router-link>
            <router-link :to="`/rag/kb/${kb.id}/chat`" class="btn btn-secondary btn-sm">💬</router-link>
          </div>
        </div>
      </div>
    </div>

    <Teleport to="body">
      <div v-if="showCreateKB" class="modal-overlay" @click.self="showCreateKB = false">
        <div class="modal">
          <div class="modal-header">
            <h2>New Knowledge Base</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="showCreateKB = false">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Name</label>
                <input v-model="newKB.name" class="input" placeholder="e.g. Product Documentation" />
              </div>
              <div>
                <label class="form-label">Description</label>
                <textarea v-model="newKB.description" class="input" rows="3" placeholder="What is this knowledge base about?"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showCreateKB = false">Cancel</button>
            <button type="button" class="btn btn-primary" @click="createKB">Create Knowledge Base</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const showCreateKB = ref(false)
const newKB = ref({ name: '', description: '' })

const ragStats = ref([
  { icon: '📚', value: '8', label: 'Knowledge Bases' },
  { icon: '📄', value: '342', label: 'Documents' },
  { icon: '🧩', value: '12.4K', label: 'Chunks' },
  { icon: '💬', value: '891', label: 'RAG Chats' },
])

const knowledgeBases = ref([
  { id: 1, name: 'Product Documentation', description: 'Complete product guides, API docs and tutorials', document_count: 156, chunk_count: 4500, chats_count: 234, status: 'ready' },
  { id: 2, name: 'Company Wiki', description: 'Internal knowledge, processes and policies', document_count: 89, chunk_count: 2100, chats_count: 156, status: 'ready' },
  { id: 3, name: 'Customer Support FAQ', description: 'Common questions and support ticket resolutions', document_count: 67, chunk_count: 890, chats_count: 345, status: 'ready' },
  { id: 4, name: 'Legal Documents', description: 'Contracts, terms of service and compliance docs', document_count: 23, chunk_count: 560, chats_count: 12, status: 'processing' },
  { id: 5, name: 'Research Papers', description: 'Academic papers and research findings', document_count: 45, chunk_count: 1800, chats_count: 67, status: 'ready' },
  { id: 6, name: 'Codebase Docs', description: 'Architecture decisions and code documentation', document_count: 34, chunk_count: 890, chats_count: 78, status: 'error' },
])

function kbGradient(status) {
  return {
    ready: 'linear-gradient(135deg, #10b981, #34d399)',
    processing: 'linear-gradient(135deg, #f59e0b, #fbbf24)',
    error: 'linear-gradient(135deg, #ef4444, #fca5a5)'
  }[status] || 'linear-gradient(135deg, #6b7280, #9ca3af)'
}

function statusClass(status) {
  return { ready: 'badge-success', processing: 'badge-warning', error: 'badge-danger' }[status] || 'badge-info'
}

function createKB() {
  if (newKB.value.name) {
    knowledgeBases.value.unshift({
      id: Date.now(), ...newKB.value,
      document_count: 0, chunk_count: 0, chats_count: 0, status: 'processing'
    })
    newKB.value = { name: '', description: '' }
    showCreateKB.value = false
  }
}
</script>

<style scoped>
.kb-card {
  overflow: hidden;
  transition: all var(--transition);
  &:hover {
    transform: translateY(-4px);
    box-shadow: var(--theme-glow), var(--theme-shadow);
    border-color: var(--theme-accent1);
  }
}

.kb-header {
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 12px;
}

.kb-icon { font-size: 28px; }
.kb-meta { font-size: 12px; color: rgba(255,255,255,0.8); }

.kb-desc {
  font-size: 13px;
  color: var(--theme-textSecondary);
  margin-bottom: 12px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.kb-stats-row {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
  padding: 12px 0;
  border-top: 1px solid var(--theme-border);
}

.ks-item { text-align: center; }
.ks-value { display: block; font-size: 16px; font-weight: 700; color: var(--theme-text); }
.ks-label { font-size: 11px; color: var(--theme-textSecondary); text-transform: uppercase; }

.form-label { display: block; font-size: 13px; font-weight: 600; color: var(--theme-text); margin-bottom: 4px; }
textarea.input { resize: vertical; font-family: var(--font-sans); }
</style>
