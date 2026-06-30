<template>
  <div class="rag-chat-view animate-fadeIn">
    <div class="page-header">
      <div class="flex items-center gap-3">
        <router-link to="/rag" class="btn btn-ghost btn-sm">← Back</router-link>
        <h1>{{ kb.name }} - RAG Chat</h1>
      </div>
    </div>

    <div class="chat-layout">
      <div class="chat-sidebar">
        <div class="chat-sidebar-header">
          <h3>Chat Sessions</h3>
          <button type="button" class="btn btn-primary btn-sm" @click="newChat">+ New</button>
        </div>
        <div class="conversation-list">
          <div v-for="chat in chats" :key="chat.id" :class="['conv-item', { active: activeChatId === chat.id }]" @click="selectChat(chat)">
            <span class="conv-icon">💬</span>
            <div class="conv-text">
              <div class="conv-title">{{ chat.title || 'RAG Chat' }}</div>
              <div class="conv-preview">{{ chat.time }}</div>
            </div>
          </div>
        </div>
      </div>

      <div class="chat-main">
        <div class="chat-messages" ref="messagesContainer">
          <div v-if="!messages.length" class="chat-empty">
            <div class="chat-empty-icon">📚</div>
            <h3>RAG Chat</h3>
            <p>Ask questions about your knowledge base. Answers are grounded in your documents.</p>
          </div>
          <div v-for="msg in messages" :key="msg.id" :class="['message', msg.role]">
            <div class="message-avatar">{{ msg.role === 'user' ? '👤' : '📚' }}</div>
            <div class="message-content">
              <div class="message-header">
                <span class="message-role">{{ msg.role === 'user' ? 'You' : 'RAG Assistant' }}</span>
                <span class="message-time">{{ msg.time }}</span>
              </div>
              <div class="message-text" v-html="formatMessage(msg.content)"></div>
              <div v-if="msg.sources && msg.sources.length" class="message-sources">
                <span class="sources-label">📎 Sources:</span>
                <span v-for="(src, i) in msg.sources" :key="i" class="source-tag">{{ src }}</span>
              </div>
            </div>
          </div>
          <div v-if="sending" class="message assistant">
            <div class="message-avatar">📚</div>
            <div class="message-content">
              <div class="typing-indicator"><span></span><span></span><span></span></div>
            </div>
          </div>
        </div>
        <div class="chat-input-area">
          <div class="chat-input-wrapper">
            <textarea v-model="inputText" class="chat-input" placeholder="Ask a question about your documents..." @keydown.enter.exact.prevent="send" rows="1"></textarea>
            <button type="button" class="btn btn-primary send-btn" @click="send" :disabled="!inputText.trim() || sending">➤</button>
          </div>
          <div class="chat-input-hint">Answers are retrieved from your knowledge base documents</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, nextTick } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()
const messagesContainer = ref(null)
const inputText = ref('')
const sending = ref(false)
const activeChatId = ref(null)

const kb = ref({
  id: route.params.id || 1,
  name: 'Product Documentation',
  document_count: 156
})

const chats = ref([
  { id: 1, title: 'API Integration Help', time: '2 hours ago' },
  { id: 2, title: 'Feature Questions', time: '1 day ago' },
  { id: 3, title: 'Setup Troubleshooting', time: '3 days ago' },
])

const messages = ref([
  { id: 1, role: 'user', content: 'How do I authenticate with the API?', time: '10:00 AM' },
  { id: 2, role: 'assistant', content: 'Based on the Product Documentation, here\'s how to authenticate:\n\n1. **Get your API key** from the Settings → API section\n2. **Include it in headers**:\n   ```\n   Authorization: Bearer YOUR_API_KEY\n   ```\n3. **Rate limits**: 1000 requests per hour per key\n\nThe API uses OAuth 2.0 Bearer tokens. All requests must be made over HTTPS.', time: '10:00 AM', sources: ['API Reference v2', 'Getting Started Guide'] },
])

function selectChat(chat) {
  activeChatId.value = chat.id
}

function newChat() {
  const chat = { id: Date.now(), title: 'New RAG Chat', time: 'just now' }
  chats.value.unshift(chat)
  activeChatId.value = chat.id
  messages.value = []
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
      content: `Based on the knowledge base documents, here's what I found regarding "${text.substring(0, 30)}...":\n\nThe relevant documentation indicates that this feature is covered in the getting started guide. Here are the key points:\n\n1. **Configuration**: Set up the required environment variables\n2. **Implementation**: Use the provided SDK methods\n3. **Testing**: Run the verification script\n\nWould you like more details on any of these points?`,
      time: new Date().toLocaleTimeString(),
      sources: ['Getting Started Guide', 'FAQ Database']
    })
    sending.value = false
    nextTick(() => scrollToBottom())
  }, 2000)
}

function formatMessage(content) {
  return content
    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
    .replace(/```([\s\S]*?)```/g, '<pre><code>$1</code></pre>')
    .replace(/\n/g, '<br>')
}

function scrollToBottom() {
  if (messagesContainer.value) messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight
}
</script>

<style scoped>
.chat-layout {
  display: flex;
  height: calc(100vh - 160px);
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
  display: flex;
  align-items: center;
  justify-content: space-between;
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
.conv-text { flex: 1; }
.conv-title { font-size: 13px; font-weight: 600; color: var(--theme-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.conv-preview { font-size: 11px; color: var(--theme-textSecondary); }

.chat-main { flex: 1; display: flex; flex-direction: column; }
.chat-messages { flex: 1; overflow-y: auto; padding: 20px; }

.chat-empty {
  display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; text-align: center;
  h3 { margin: 16px 0 8px; font-size: 20px; color: var(--theme-text); }
  p { font-size: 14px; color: var(--theme-textSecondary); max-width: 400px; }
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
  :deep(pre) { background: var(--theme-bg); padding: 12px; border-radius: var(--radius-sm); overflow-x: auto; margin: 8px 0; }
  :deep(code) { font-family: var(--font-mono); font-size: 13px; }
  .user & { background: var(--theme-gradientSubtle); border-color: var(--theme-accent1); }
}

.message-sources {
  display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px;
  align-items: center;
}

.sources-label { font-size: 12px; color: var(--theme-textSecondary); }

.source-tag {
  font-size: 11px;
  background: var(--theme-gradientSubtle);
  color: var(--theme-accent1);
  padding: 2px 8px;
  border-radius: var(--radius-full);
  font-weight: 500;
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
.chat-input-hint { font-size: 11px; color: var(--theme-textSecondary); margin-top: 6px; text-align: center; }

@media (max-width: 768px) { .chat-sidebar { display: none; } }
</style>
