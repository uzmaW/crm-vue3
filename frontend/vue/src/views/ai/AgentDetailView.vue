<template>
  <div class="agent-detail animate-fadeIn">
    <div class="page-header">
      <div class="flex items-center gap-3">
        <router-link to="/ai/agents" class="btn btn-ghost btn-sm">← Back</router-link>
        <h1>{{ agent.name }}</h1>
        <span :class="['badge', agent.status === 'active' ? 'badge-success' : 'badge-warning']">{{ agent.status }}</span>
      </div>
      <div class="flex gap-3">
        <router-link :to="`/ai/agents/${agent.id}/chat`" class="btn btn-primary">💬 Start Chat</router-link>
        <button type="button" class="btn btn-secondary btn-sm" @click="editAgent">✏️ Edit</button>
      </div>
    </div>

    <div class="grid grid-3" style="margin-bottom: 24px;">
      <div class="stat-card">
        <div class="stat-icon">💬</div>
        <div class="stat-value">{{ agent.conversations_count || 0 }}</div>
        <div class="stat-label">Conversations</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">⚡</div>
        <div class="stat-value">{{ agent.tasks_count || 0 }}</div>
        <div class="stat-label">Tasks Run</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">🎯</div>
        <div class="stat-value">{{ agent.success_rate || 96 }}%</div>
        <div class="stat-label">Success Rate</div>
      </div>
    </div>

    <div class="grid grid-2">
      <!-- Agent Info -->
      <div class="card">
        <div class="card-header"><h3>Agent Configuration</h3></div>
        <div class="card-body">
          <div class="info-grid">
            <div class="info-item">
              <span class="info-label">Provider</span>
              <span class="info-value">
                <span :class="['badge', agent.provider === 'openai' ? 'badge-success' : 'badge-accent']">
                  {{ agent.provider === 'openai' ? '🧠 OpenAI' : '🦙 Ollama' }}
                </span>
              </span>
            </div>
            <div class="info-item">
              <span class="info-label">Model</span>
              <span class="info-value">{{ agent.model }}</span>
            </div>
            <div class="info-item">
              <span class="info-label">Created</span>
              <span class="info-value">{{ agent.created_at || '2 days ago' }}</span>
            </div>
            <div class="info-item">
              <span class="info-label">Last Active</span>
              <span class="info-value">{{ agent.last_active || '5 min ago' }}</span>
            </div>
          </div>
          <div style="margin-top: 16px;">
            <span class="info-label">System Prompt</span>
            <div class="system-prompt">{{ agent.system_prompt || 'No system prompt configured.' }}</div>
          </div>
        </div>
      </div>

      <!-- Recent Conversations -->
      <div class="card">
        <div class="card-header">
          <h3>Recent Conversations</h3>
          <router-link :to="`/ai/agents/${agent.id}/chat`" class="btn btn-ghost btn-sm">New Chat →</router-link>
        </div>
        <div class="card-body">
          <div v-for="conv in conversations" :key="conv.id" class="conv-row">
            <div class="conv-icon">💬</div>
            <div class="conv-info">
              <div class="conv-title">{{ conv.title || 'Untitled conversation' }}</div>
              <div class="conv-meta">{{ conv.messages_count || 0 }} messages • {{ conv.time }}</div>
            </div>
            <router-link :to="`/ai/agents/${agent.id}/chat?conv=${conv.id}`" class="btn btn-ghost btn-sm">→</router-link>
          </div>
          <div v-if="!conversations.length" class="empty-state" style="padding: 30px;">
            <div class="empty-icon">💬</div>
            <div class="empty-desc">No conversations yet. Start chatting!</div>
          </div>
        </div>
      </div>

      <!-- Recent Tasks -->
      <div class="card" style="grid-column: span 2;">
        <div class="card-header"><h3>Recent Tasks</h3></div>
        <div class="card-body">
          <div class="table-wrapper">
            <table>
              <thead>
                <tr>
                  <th>Task</th>
                  <th>Type</th>
                  <th>Status</th>
                  <th>Duration</th>
                  <th>Created</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="task in tasks" :key="task.id">
                  <td style="font-weight: 600;">{{ task.title || `Task #${task.id}` }}</td>
                  <td><span class="badge badge-accent">{{ task.type }}</span></td>
                  <td>
                    <span :class="['badge', taskStatusClass(task.status)]">{{ task.status }}</span>
                  </td>
                  <td>{{ task.duration || '1.2s' }}</td>
                  <td style="color: var(--theme-textSecondary);">{{ task.time }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Agent Modal -->
    <Teleport to="body">
      <div v-if="showEdit" class="modal-overlay" @click.self="showEdit = false">
        <div class="modal">
          <div class="modal-header">
            <h2>Edit Agent</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="showEdit = false">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="info-label">Agent Name</label>
                <input v-model="editForm.name" class="input" placeholder="Agent name" />
              </div>
              <div>
                <label class="info-label">Model</label>
                <select v-model="editForm.model" class="input">
                  <option>gpt-4o</option>
                  <option>gpt-4o-mini</option>
                  <option>gpt-4-turbo</option>
                  <option>gpt-3.5-turbo</option>
                  <option>llama3</option>
                  <option>codellama</option>
                </select>
              </div>
              <div>
                <label class="info-label">System Prompt</label>
                <textarea v-model="editForm.system_prompt" class="input" rows="4" style="resize: vertical; min-height: 80px; font-family: var(--font-sans);"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showEdit = false">Cancel</button>
            <button type="button" class="btn btn-primary" @click="saveAgent">Save Changes</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()

const agent = ref({
  id: route.params.id || 1,
  name: 'Sales Assistant',
  provider: 'openai',
  model: 'gpt-4o',
  system_prompt: 'You are a sales expert helping close deals and manage CRM pipelines. You have access to the CRM data and can provide insights on deals, contacts, and companies.',
  status: 'active',
  conversations_count: 342,
  tasks_count: 891,
  success_rate: 96,
  created_at: '2 days ago',
  last_active: '5 min ago'
})

const showEdit = ref(false)
const editForm = ref({ name: '', model: '', system_prompt: '' })

const conversations = ref([
  { id: 1, title: 'Q4 Pipeline Review', messages_count: 24, time: '2 hours ago' },
  { id: 2, title: 'Deal strategy for Acme Corp', messages_count: 18, time: '5 hours ago' },
  { id: 3, title: 'Lead scoring discussion', messages_count: 12, time: '1 day ago' },
  { id: 4, title: 'Follow-up email templates', messages_count: 8, time: '2 days ago' },
])

const tasks = ref([
  { id: 1, title: 'Generate sales report', type: 'completion', status: 'completed', duration: '3.2s', time: '1 hour ago' },
  { id: 2, title: 'Analyze deal pipeline', type: 'chat', status: 'completed', duration: '1.8s', time: '3 hours ago' },
  { id: 3, title: 'Draft follow-up emails', type: 'completion', status: 'running', duration: '...', time: '5 min ago' },
  { id: 4, title: 'Score new leads', type: 'chat', status: 'completed', duration: '2.1s', time: '6 hours ago' },
  { id: 5, title: 'Competitor analysis', type: 'completion', status: 'failed', duration: '0.5s', time: '1 day ago' },
])

function taskStatusClass(status) {
  return { completed: 'badge-success', running: 'badge-info', pending: 'badge-warning', failed: 'badge-danger' }[status] || 'badge-info'
}

function editAgent() {
  editForm.value = { name: agent.value.name, model: agent.value.model, system_prompt: agent.value.system_prompt }
  showEdit.value = true
}

function saveAgent() {
  agent.value.name = editForm.value.name
  agent.value.model = editForm.value.model
  agent.value.system_prompt = editForm.value.system_prompt
  showEdit.value = false
}
</script>

<style scoped>
.info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
}

.info-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.info-label {
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--theme-textSecondary);
}

.info-value {
  font-size: 14px;
  font-weight: 500;
  color: var(--theme-text);
}

.system-prompt {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  padding: 12px;
  font-size: 13px;
  color: var(--theme-text);
  line-height: 1.6;
  margin-top: 6px;
}

.conv-row {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 0;
  border-bottom: 1px solid var(--theme-border);
  &:last-child { border-bottom: none; }
}

.conv-icon {
  font-size: 20px;
  width: 36px; height: 36px;
  background: var(--theme-gradientSubtle);
  border-radius: var(--radius-md);
  display: flex; align-items: center; justify-content: center;
}

.conv-info { flex: 1; min-width: 0; }
.conv-title { font-weight: 600; font-size: 14px; color: var(--theme-text); }
.conv-meta { font-size: 12px; color: var(--theme-textSecondary); margin-top: 2px; }
</style>
