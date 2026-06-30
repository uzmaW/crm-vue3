<template>
  <div class="agents-view animate-fadeIn">
    <div class="page-header">
      <h1>AI Agents</h1>
      <div class="flex gap-3">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input v-model="search" class="input" placeholder="Search agents..." />
        </div>
        <button type="button" class="btn btn-primary" @click="showModal = true">+ Create Agent</button>
      </div>
    </div>

    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div class="stat-card" v-for="(s, i) in agentStats" :key="i">
        <div class="stat-icon">{{ s.icon }}</div>
        <div class="stat-value">{{ s.value }}</div>
        <div class="stat-label">{{ s.label }}</div>
      </div>
    </div>

    <div class="grid grid-3">
      <div v-for="agent in filteredAgents" :key="agent.id" class="card agent-card">
        <div class="agent-header" :style="{ background: agentGradient(agent.provider) }">
          <div class="agent-avatar">{{ agentIcon(agent.provider) }}</div>
          <div>
            <h3 style="margin: 0; color: white;">{{ agent.name }}</h3>
            <span class="provider-badge">{{ agent.provider }} / {{ agent.model }}</span>
          </div>
        </div>
        <div class="card-body">
          <p class="agent-desc">{{ agent.system_prompt || 'No system prompt set' }}</p>
          <div class="agent-meta">
            <div class="meta-item">
              <span class="meta-value">{{ agent.conversations_count || 0 }}</span>
              <span class="meta-label">Conversations</span>
            </div>
            <div class="meta-item">
              <span class="meta-value">{{ agent.tasks_count || 0 }}</span>
              <span class="meta-label">Tasks</span>
            </div>
            <div class="meta-item">
              <span :class="['badge', agent.status === 'active' ? 'badge-success' : 'badge-warning']">{{ agent.status }}</span>
            </div>
          </div>
          <div class="flex gap-2" style="margin-top: 16px;">
            <router-link :to="`/ai/agents/${agent.id}/chat`" class="btn btn-primary btn-sm" style="flex: 1;">💬 Chat</router-link>
            <router-link :to="`/ai/agents/${agent.id}`" class="btn btn-secondary btn-sm">👁️</router-link>
            <button type="button" class="btn btn-ghost btn-sm" style="color: var(--theme-danger);" @click="deleteAgent(agent.id)">🗑️</button>
          </div>
        </div>
      </div>
    </div>

    <Teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
        <div class="modal">
          <div class="modal-header">
            <h2>Create Agent</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="showModal = false">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Agent Name</label>
                <input v-model="newAgent.name" class="input" placeholder="e.g. Sales Assistant" />
              </div>
              <div>
                <label class="form-label">Provider</label>
                <select v-model="newAgent.provider" class="input">
                  <option value="openai">OpenAI</option>
                  <option value="ollama">Ollama (Local)</option>
                </select>
              </div>
              <div>
                <label class="form-label">Model</label>
                <select v-model="newAgent.model" class="input">
                  <template v-if="newAgent.provider === 'openai'">
                    <option>gpt-4o</option>
                    <option>gpt-4o-mini</option>
                    <option>gpt-4-turbo</option>
                    <option>gpt-3.5-turbo</option>
                  </template>
                  <template v-else>
                    <option>llama3</option>
                    <option>llama3:70b</option>
                    <option>mistral</option>
                    <option>codellama</option>
                    <option>phi3</option>
                  </template>
                </select>
              </div>
              <div>
                <label class="form-label">System Prompt</label>
                <textarea v-model="newAgent.system_prompt" class="input" rows="4" placeholder="You are a helpful assistant..."></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showModal = false">Cancel</button>
            <button type="button" class="btn btn-primary" @click="createAgent">Create Agent</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAiStore } from '../../stores/ai'

const aiStore = useAiStore()
const search = ref('')
const showModal = ref(false)
const newAgent = ref({ name: '', provider: 'openai', model: 'gpt-4o', system_prompt: '' })

const agentStats = ref([
  { icon: '🤖', value: '12', label: 'Total Agents' },
  { icon: '✅', value: '9', label: 'Active' },
  { icon: '💬', value: '1,247', label: 'Conversations' },
  { icon: '⚡', value: '3,891', label: 'Tasks Run' },
])

const agents = ref([
  { id: 1, name: 'Sales Assistant', provider: 'openai', model: 'gpt-4o', system_prompt: 'You are a sales expert helping close deals and manage CRM pipelines.', status: 'active', conversations_count: 342, tasks_count: 891 },
  { id: 2, name: 'Support Agent', provider: 'openai', model: 'gpt-4o-mini', system_prompt: 'You are a customer support agent resolving issues professionally.', status: 'active', conversations_count: 567, tasks_count: 1203 },
  { id: 3, name: 'Code Reviewer', provider: 'ollama', model: 'codellama', system_prompt: 'You review code for bugs, security issues, and best practices.', status: 'active', conversations_count: 89, tasks_count: 456 },
  { id: 4, name: 'Content Writer', provider: 'openai', model: 'gpt-4o', system_prompt: 'You create engaging marketing content and blog posts.', status: 'active', conversations_count: 234, tasks_count: 678 },
  { id: 5, name: 'Data Analyst', provider: 'ollama', model: 'llama3', system_prompt: 'You analyze data and provide insights with charts and summaries.', status: 'inactive', conversations_count: 45, tasks_count: 123 },
  { id: 6, name: 'Translator', provider: 'openai', model: 'gpt-4o-mini', system_prompt: 'You translate text accurately between multiple languages.', status: 'active', conversations_count: 170, tasks_count: 540 },
])

const filteredAgents = computed(() => {
  if (!search.value) return agents.value
  const q = search.value.toLowerCase()
  return agents.value.filter(a => a.name.toLowerCase().includes(q) || a.provider.toLowerCase().includes(q))
})

function agentGradient(provider) {
  return provider === 'openai'
    ? 'linear-gradient(135deg, #10a37f, #1a7f64)'
    : 'linear-gradient(135deg, #6366f1, #8b5cf6)'
}

function agentIcon(provider) {
  return provider === 'openai' ? '🧠' : '🦙'
}

function createAgent() {
  if (newAgent.value.name) {
    agents.value.push({
      id: Date.now(),
      ...newAgent.value,
      status: 'active',
      conversations_count: 0,
      tasks_count: 0
    })
    newAgent.value = { name: '', provider: 'openai', model: 'gpt-4o', system_prompt: '' }
    showModal.value = false
  }
}

function deleteAgent(id) {
  if (confirm('Delete this agent?')) {
    agents.value = agents.value.filter(a => a.id !== id)
  }
}
</script>

<style scoped>
.agent-card {
  overflow: hidden;
  transition: all var(--transition);
  &:hover {
    transform: translateY(-4px);
    box-shadow: var(--theme-glow), var(--theme-shadow);
    border-color: var(--theme-accent1);
  }
}

.agent-header {
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 12px;
}

.agent-avatar {
  width: 48px; height: 48px;
  border-radius: var(--radius-md);
  background: rgba(255,255,255,0.2);
  display: flex; align-items: center; justify-content: center;
  font-size: 24px;
}

.provider-badge {
  font-size: 12px;
  color: rgba(255,255,255,0.8);
  font-weight: 500;
}

.agent-desc {
  font-size: 13px;
  color: var(--theme-textSecondary);
  margin-bottom: 12px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.agent-meta {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 12px 0;
  border-top: 1px solid var(--theme-border);
}

.meta-item {
  text-align: center;
}

.meta-value {
  display: block;
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
}

.meta-label {
  font-size: 11px;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.form-label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: var(--theme-text);
  margin-bottom: 4px;
}

textarea.input {
  resize: vertical;
  min-height: 80px;
  font-family: var(--font-sans);
}

select.input {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  padding-right: 36px;
}
</style>
