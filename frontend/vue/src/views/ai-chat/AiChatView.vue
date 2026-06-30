<template>
  <div class="aichat-view animate-fadeIn">
    <div class="page-header">
      <h1>AI Chat</h1>
      <button type="button" class="btn btn-primary" @click="showNewSession = true">+ New Chat</button>
    </div>

    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div class="stat-card" v-for="(s, i) in chatStats" :key="i">
        <div class="stat-icon">{{ s.icon }}</div>
        <div class="stat-value">{{ s.value }}</div>
        <div class="stat-label">{{ s.label }}</div>
      </div>
    </div>

    <!-- Chat Interface -->
    <div class="chat-layout" v-if="activeSession">
      <div class="chat-sidebar">
        <div class="chat-sidebar-header">
          <h3>Sessions</h3>
        </div>
        <div class="conversation-list">
          <div
            v-for="session in sessions"
            :key="session.id"
            :class="['conv-item', { active: activeSession?.id === session.id }]"
            @click="selectSession(session)"
          >
            <span class="conv-icon">🤖</span>
            <div class="conv-text">
              <div class="conv-title">{{ session.title || 'Chat Session' }}</div>
              <div class="conv-preview">{{ session.provider }} • {{ session.model }}</div>
            </div>
          </div>
        </div>
      </div>

      <div class="chat-main">
        <div class="chat-messages" ref="messagesContainer">
          <div v-if="!messages.length" class="chat-empty">
            <div class="chat-empty-icon">🤖</div>
            <h3>AI Chat</h3>
            <p>Powered by {{ activeSession.provider }} ({{ activeSession.model }})</p>
          </div>
          <div v-for="msg in messages" :key="msg.id" :class="['message', msg.role]">
            <div class="message-avatar">{{ msg.role === 'user' ? '👤' : '🤖' }}</div>
            <div class="message-content">
              <div class="message-header">
                <span class="message-role">{{ msg.role === 'user' ? 'You' : 'AI' }}</span>
                <span class="message-time">{{ msg.time }}</span>
              </div>
              <div class="message-text" v-html="formatMessage(msg.content)"></div>
            </div>
          </div>
          <div v-if="sending" class="message assistant">
            <div class="message-avatar">🤖</div>
            <div class="message-content">
              <div class="typing-indicator"><span></span><span></span><span></span></div>
            </div>
          </div>
        </div>
        <div class="chat-input-area">
          <div class="chat-input-wrapper">
            <textarea v-model="inputText" class="chat-input" placeholder="Ask me anything..." @keydown.enter.exact.prevent="send" rows="1"></textarea>
            <button type="button" class="btn btn-primary send-btn" @click="send" :disabled="!inputText.trim() || sending">➤</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Sessions List (no active session) -->
    <div v-else class="card">
      <div class="card-header"><h3>Chat Sessions</h3></div>
      <div class="card-body">
        <div class="table-wrapper">
          <table>
            <thead>
              <tr><th>Session</th><th>Provider</th><th>Model</th><th>Messages</th><th>Created</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <tr v-for="session in sessions" :key="session.id">
                <td style="font-weight: 600;">{{ session.title || 'Chat Session' }}</td>
                <td><span class="badge badge-accent">{{ session.provider }}</span></td>
                <td>{{ session.model }}</td>
                <td>{{ session.messages_count || 0 }}</td>
                <td style="color: var(--theme-textSecondary);">{{ session.time }}</td>
                <td>
                  <button type="button" class="btn btn-primary btn-sm" @click="selectSession(session)">Open →</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- New Session Modal -->
    <Teleport to="body">
      <div v-if="showNewSession" class="modal-overlay" @click.self="showNewSession = false">
        <div class="modal">
          <div class="modal-header">
            <h2>New Chat Session</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="showNewSession = false">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Session Title</label>
                <input v-model="newSession.title" class="input" placeholder="e.g. Research Assistant" />
              </div>
              <div>
                <label class="form-label">Provider</label>
                <select v-model="newSession.provider" class="input">
                  <option value="openai">OpenAI</option>
                  <option value="ollama">Ollama (Local)</option>
                </select>
              </div>
              <div>
                <label class="form-label">Model</label>
                <select v-model="newSession.model" class="input">
                  <template v-if="newSession.provider === 'openai'">
                    <option>gpt-4o</option><option>gpt-4o-mini</option><option>gpt-3.5-turbo</option>
                  </template>
                  <template v-else>
                    <option>llama3</option><option>mistral</option><option>phi3</option>
                  </template>
                </select>
              </div>
              <div>
                <label class="form-label">System Prompt (optional)</label>
                <textarea v-model="newSession.system_prompt" class="input" rows="3" placeholder="You are a helpful assistant..."></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showNewSession = false">Cancel</button>
            <button type="button" class="btn btn-primary" @click="createSession">Start Chat</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, nextTick } from 'vue'

const messagesContainer = ref(null)
const inputText = ref('')
const sending = ref(false)
const showNewSession = ref(false)
const activeSession = ref(null)

const newSession = ref({ title: '', provider: 'openai', model: 'gpt-4o', system_prompt: '' })

const chatStats = ref([
  { icon: '💬', value: '34', label: 'Total Sessions' },
  { icon: '📝', value: '1,247', label: 'Messages' },
  { icon: '🧠', value: '3.2M', label: 'Tokens Used' },
  { icon: '⚡', value: '1.2s', label: 'Avg Response' },
])

const sessions = ref([
  { id: 1, title: 'Research Assistant', provider: 'openai', model: 'gpt-4o', messages_count: 89, time: '2 hours ago' },
  { id: 2, title: 'Code Helper', provider: 'ollama', model: 'codellama', messages_count: 156, time: '1 day ago' },
  { id: 3, title: 'Writing Coach', provider: 'openai', model: 'gpt-4o-mini', messages_count: 45, time: '3 days ago' },
  { id: 4, title: 'Data Analyzer', provider: 'openai', model: 'gpt-4o', messages_count: 23, time: '1 week ago' },
])

const messages = ref([])

function selectSession(session) {
  activeSession.value = session
  messages.value = [
    { id: 1, role: 'user', content: 'Hello! Can you help me with a task?', time: '10:00 AM' },
    { id: 2, role: 'assistant', content: `Hello! I'm your AI assistant powered by ${session.provider} (${session.model}). How can I help you today?`, time: '10:00 AM' },
  ]
}

function createSession() {
  const session = { id: Date.now(), ...newSession.value, messages_count: 0, time: 'just now' }
  sessions.value.unshift(session)
  selectSession(session)
  showNewSession.value = false
  newSession.value = { title: '', provider: 'openai', model: 'gpt-4o', system_prompt: '' }
}

async function send() {
  const text = inputText.value.trim()
  if (!text || sending.value) return

  messages.value.push({ id: Date.now(), role: 'user', content: text, time: new Date().toLocaleTimeString() })
  inputText.value = ''
  sending.value = true
  await nextTick()
  scrollToBottom()

  setTimeout(() => {
    messages.value.push({
      id: Date.now() + 1, role: 'assistant',
      content: `I understand your question about "${text.substring(0, 40)}". Let me provide a comprehensive answer based on my training data and the context available to me. This is a simulated response - in production, this would call the ${activeSession.value?.provider || 'AI'} API.`,
      time: new Date().toLocaleTimeString()
    })
    sending.value = false
    nextTick(() => scrollToBottom())
  }, 1500)
}

function formatMessage(content) {
  return content.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>')
}

function scrollToBottom() {
  if (messagesContainer.value) messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight
}
</script>

<style scoped>
.chat-layout {
  display: flex;
  height: calc(100vh - 220px);
  border-radius: var(--radius-lg);
  overflow: hidden;
  border: 1px solid var(--theme-border);
}

.chat-sidebar {
  width: 260px;
  background: var(--theme-bgSecondary);
  border-right: 1px solid var(--theme-border);
  display: flex;
  flex-direction: column;
}

.chat-sidebar-header {
  padding: 16px;
  border-bottom: 1px solid var(--theme-border);
  h3 { font-size: 15px; font-weight: 600; }
}

.conversation-list { flex: 1; overflow-y: auto; padding: 8px; }

.conv-item {
  display: flex; align-items: center; gap: 10px;
  padding: 10px 12px; border-radius: var(--radius-md);
  cursor: pointer; transition: all var(--transition); margin-bottom: 4px;
  &:hover { background: var(--theme-gradientSubtle); }
  &.active { background: var(--theme-gradientSubtle); border-left: 3px solid var(--theme-accent1); }
}

.conv-icon { font-size: 16px; }
.conv-text { flex: 1; min-width: 0; }
.conv-title { font-size: 13px; font-weight: 600; color: var(--theme-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.conv-preview { font-size: 11px; color: var(--theme-textSecondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

.chat-main { flex: 1; display: flex; flex-direction: column; }
.chat-messages { flex: 1; overflow-y: auto; padding: 20px; }

.chat-empty {
  display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; text-align: center;
  h3 { margin: 16px 0 8px; font-size: 20px; color: var(--theme-text); }
  p { font-size: 14px; color: var(--theme-textSecondary); }
}

.chat-empty-icon { font-size: 64px; opacity: 0.6; }

.message {
  display: flex; gap: 12px; margin-bottom: 20px; animation: fadeIn 0.3s ease-out;
  &.user { flex-direction: row-reverse; }
}

.message-avatar {
  width: 36px; height: 36px; border-radius: 50%;
  background: var(--theme-gradientSubtle);
  display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;
}

.message-content { max-width: 70%; }
.message-header { display: flex; align-items: center; gap: 8px; margin-bottom: 4px; }
.message-role { font-size: 13px; font-weight: 600; color: var(--theme-text); }
.message-time { font-size: 11px; color: var(--theme-textSecondary); }

.message-text {
  background: var(--theme-surface); border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg); padding: 12px 16px; font-size: 14px; line-height: 1.6; color: var(--theme-text);
  .user & { background: var(--theme-gradientSubtle); border-color: var(--theme-accent1); }
}

.typing-indicator {
  display: flex; gap: 4px; padding: 12px 16px;
  background: var(--theme-surface); border: 1px solid var(--theme-border); border-radius: var(--radius-lg);
  span {
    width: 8px; height: 8px; border-radius: 50%; background: var(--theme-textSecondary);
    animation: typing 1.4s infinite;
    &:nth-child(2) { animation-delay: 0.2s; }
    &:nth-child(3) { animation-delay: 0.4s; }
  }
}

@keyframes typing {
  0%, 60%, 100% { transform: translateY(0); opacity: 0.4; }
  30% { transform: translateY(-4px); opacity: 1; }
}

.chat-input-area {
  padding: 16px 20px; border-top: 1px solid var(--theme-border); background: var(--theme-bgSecondary);
}

.chat-input-wrapper { display: flex; gap: 8px; align-items: flex-end; }

.chat-input {
  flex: 1; padding: 12px 16px; background: var(--theme-surface);
  border: 1px solid var(--theme-border); border-radius: var(--radius-lg);
  color: var(--theme-text); font-size: 14px; font-family: var(--font-sans);
  resize: none; max-height: 120px; min-height: 44px;
  &:focus { outline: none; border-color: var(--theme-accent1); }
  &::placeholder { color: var(--theme-textSecondary); }
}

.send-btn { width: 44px; height: 44px; border-radius: 50%; padding: 0; font-size: 18px; }

.form-label { display: block; font-size: 13px; font-weight: 600; color: var(--theme-text); margin-bottom: 4px; }

select.input {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat; background-position: right 12px center; padding-right: 36px;
}

textarea.input { resize: vertical; font-family: var(--font-sans); }

@media (max-width: 768px) { .chat-sidebar { display: none; } }
</style>
