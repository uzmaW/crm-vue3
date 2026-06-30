<template>
  <div class="chat-view animate-fadeIn">
    <div class="chat-layout">
      <!-- Sidebar: Conversations -->
      <div class="chat-sidebar">
        <div class="chat-sidebar-header">
          <h3>{{ agent.name }}</h3>
          <button type="button" class="btn btn-primary btn-sm" @click="newConversation">+ New Chat</button>
        </div>
        <div class="conversation-list">
          <div
            v-for="conv in conversations"
            :key="conv.id"
            :class="['conv-item', { active: activeConvId === conv.id }]"
            @click="selectConversation(conv)"
          >
            <span class="conv-icon">💬</span>
            <div class="conv-text">
              <div class="conv-title">{{ conv.title || 'Untitled' }}</div>
              <div class="conv-preview">{{ conv.last_message || 'Start a conversation...' }}</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Chat Area -->
      <div class="chat-main">
        <div class="chat-messages" ref="messagesContainer">
          <div v-if="!messages.length" class="chat-empty">
            <div class="chat-empty-icon">{{ agent.provider === 'openai' ? '🧠' : '🦙' }}</div>
            <h3>Chat with {{ agent.name }}</h3>
            <p>{{ agent.system_prompt || 'Start a conversation with your AI agent.' }}</p>
          </div>
          <div v-for="msg in messages" :key="msg.id" :class="['message', msg.role]">
            <div class="message-avatar">
              {{ msg.role === 'user' ? '👤' : (agent.provider === 'openai' ? '🧠' : '🦙') }}
            </div>
            <div class="message-content">
              <div class="message-header">
                <span class="message-role">{{ msg.role === 'user' ? 'You' : agent.name }}</span>
                <span class="message-time">{{ msg.time || 'now' }}</span>
              </div>
              <div class="message-text" v-html="formatMessage(msg.content)"></div>
              <div v-if="msg.tokens" class="message-tokens">{{ msg.tokens }} tokens</div>
            </div>
          </div>
          <div v-if="sending" class="message assistant">
            <div class="message-avatar">{{ agent.provider === 'openai' ? '🧠' : '🦙' }}</div>
            <div class="message-content">
              <div class="typing-indicator">
                <span></span><span></span><span></span>
              </div>
            </div>
          </div>
        </div>

        <div class="chat-input-area">
          <div class="chat-input-wrapper">
            <textarea
              v-model="inputText"
              class="chat-input"
              placeholder="Type your message..."
              @keydown.enter.exact.prevent="sendMessage"
              rows="1"
              ref="inputEl"
            ></textarea>
            <button type="button" class="btn btn-primary send-btn" @click="sendMessage" :disabled="!inputText.trim() || sending">
              {{ sending ? '⏳' : '➤' }}
            </button>
          </div>
          <div class="chat-input-hint">Press Enter to send, Shift+Enter for new line</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, nextTick, onMounted } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()
const messagesContainer = ref(null)
const inputEl = ref(null)
const inputText = ref('')
const sending = ref(false)
const activeConvId = ref(null)

const agent = ref({
  id: route.params.id || 1,
  name: 'Sales Assistant',
  provider: 'openai',
  model: 'gpt-4o',
  system_prompt: 'You are a sales expert helping close deals.'
})

const conversations = ref([
  { id: 1, title: 'Q4 Pipeline Review', last_message: 'Let me analyze the current pipeline...', time: '2 hours ago' },
  { id: 2, title: 'Deal strategy for Acme Corp', last_message: 'Based on the data, I recommend...', time: '5 hours ago' },
  { id: 3, title: 'Lead scoring discussion', last_message: 'The top leads to prioritize are...', time: '1 day ago' },
])

const messages = ref([
  { id: 1, role: 'user', content: 'What are our top deals this quarter?', time: '2:30 PM' },
  { id: 2, role: 'assistant', content: 'Based on your CRM data, here are the top deals for Q4:\n\n1. **Enterprise License** - $12,500 (Proposal stage)\n2. **Cloud Migration** - $28,000 (Proposal stage)\n3. **Annual Support** - $15,000 (Closed Won)\n\nThe Cloud Migration deal with CloudBase has the highest potential value. Would you like me to suggest a strategy to close it?', time: '2:30 PM', tokens: 156 },
])

function selectConversation(conv) {
  activeConvId.value = conv.id
}

function newConversation() {
  const conv = { id: Date.now(), title: 'New conversation', last_message: '', time: 'now' }
  conversations.value.unshift(conv)
  activeConvId.value = conv.id
  messages.value = []
}

async function sendMessage() {
  const text = inputText.value.trim()
  if (!text || sending.value) return

  messages.value.push({ id: Date.now(), role: 'user', content: text, time: new Date().toLocaleTimeString() })
  inputText.value = ''
  sending.value = true

  await nextTick()
  scrollToBottom()

  // Simulate AI response
  setTimeout(() => {
    messages.value.push({
      id: Date.now() + 1,
      role: 'assistant',
      content: generateResponse(text),
      time: new Date().toLocaleTimeString(),
      tokens: Math.floor(Math.random() * 200) + 50
    })
    sending.value = false
    nextTick(() => scrollToBottom())
  }, 1500)
}

function generateResponse(input) {
  const responses = [
    `I've analyzed your request about "${input.substring(0, 30)}...". Here's what I found:\n\nThe current pipeline shows strong momentum. I recommend focusing on the high-value deals first and scheduling follow-ups with the key stakeholders.`,
    `Great question! Based on the CRM data, here are my insights:\n\n1. **Priority Actions**: Follow up with Acme Corp (deal value: $12.5K)\n2. **Risk Assessment**: Two deals are at risk of going cold\n3. **Opportunity**: New lead from TechStart looks promising\n\nShall I draft follow-up emails for any of these?`,
    `Let me break this down for you:\n\n**Analysis**\nThe data suggests a 23% increase in pipeline value this quarter. The Sales team has been performing well with a 67% win rate.\n\n**Recommendations**\n- Schedule a review meeting for the Cloud Migration deal\n- Assign a new rep to the DataFlow lead\n- Update the pipeline stages for accuracy`,
  ]
  return responses[Math.floor(Math.random() * responses.length)]
}

function formatMessage(content) {
  return content
    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
    .replace(/\n/g, '<br>')
}

function scrollToBottom() {
  if (messagesContainer.value) {
    messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight
  }
}

onMounted(() => { scrollToBottom() })
</script>

<style scoped>
.chat-layout {
  display: flex;
  height: calc(100vh - 112px);
  border-radius: var(--radius-lg);
  overflow: hidden;
  border: 1px solid var(--theme-border);
}

.chat-sidebar {
  width: 280px;
  background: var(--theme-bgSecondary);
  border-right: 1px solid var(--theme-border);
  display: flex;
  flex-direction: column;
  flex-shrink: 0;
}

.chat-sidebar-header {
  padding: 16px;
  border-bottom: 1px solid var(--theme-border);
  display: flex;
  align-items: center;
  justify-content: space-between;

  h3 { font-size: 15px; font-weight: 600; }
}

.conversation-list {
  flex: 1;
  overflow-y: auto;
  padding: 8px;
}

.conv-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  border-radius: var(--radius-md);
  cursor: pointer;
  transition: all var(--transition);
  margin-bottom: 4px;

  &:hover { background: var(--theme-gradientSubtle); }
  &.active { background: var(--theme-gradientSubtle); border-left: 3px solid var(--theme-accent1); }
}

.conv-icon { font-size: 16px; flex-shrink: 0; }
.conv-text { flex: 1; min-width: 0; }
.conv-title { font-size: 13px; font-weight: 600; color: var(--theme-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.conv-preview { font-size: 12px; color: var(--theme-textSecondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px; }

.chat-main {
  flex: 1;
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.chat-messages {
  flex: 1;
  overflow-y: auto;
  padding: 20px;
}

.chat-empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100%;
  text-align: center;

  h3 { margin: 16px 0 8px; font-size: 20px; color: var(--theme-text); }
  p { font-size: 14px; color: var(--theme-textSecondary); max-width: 400px; }
}

.chat-empty-icon { font-size: 64px; opacity: 0.6; }

.message {
  display: flex;
  gap: 12px;
  margin-bottom: 20px;
  animation: fadeIn 0.3s ease-out;

  &.user { flex-direction: row-reverse; }
}

.message-avatar {
  width: 36px; height: 36px;
  border-radius: 50%;
  background: var(--theme-gradientSubtle);
  display: flex; align-items: center; justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.message-content {
  max-width: 70%;
  min-width: 0;
}

.message-header {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 4px;
}

.message-role { font-size: 13px; font-weight: 600; color: var(--theme-text); }
.message-time { font-size: 11px; color: var(--theme-textSecondary); }

.message-text {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  padding: 12px 16px;
  font-size: 14px;
  line-height: 1.6;
  color: var(--theme-text);

  .user & {
    background: var(--theme-gradientSubtle);
    border-color: var(--theme-accent1);
  }
}

.message-tokens {
  font-size: 11px;
  color: var(--theme-textSecondary);
  margin-top: 4px;
  text-align: right;
}

.typing-indicator {
  display: flex;
  gap: 4px;
  padding: 12px 16px;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);

  span {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--theme-textSecondary);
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
  padding: 16px 20px;
  border-top: 1px solid var(--theme-border);
  background: var(--theme-bgSecondary);
}

.chat-input-wrapper {
  display: flex;
  gap: 8px;
  align-items: flex-end;
}

.chat-input {
  flex: 1;
  padding: 12px 16px;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  color: var(--theme-text);
  font-size: 14px;
  font-family: var(--font-sans);
  resize: none;
  max-height: 120px;
  min-height: 44px;
  transition: border-color var(--transition);

  &:focus {
    outline: none;
    border-color: var(--theme-accent1);
  }

  &::placeholder { color: var(--theme-textSecondary); }
}

.send-btn {
  width: 44px; height: 44px;
  border-radius: 50%;
  padding: 0;
  font-size: 18px;
  flex-shrink: 0;
}

.chat-input-hint {
  font-size: 11px;
  color: var(--theme-textSecondary);
  margin-top: 6px;
  text-align: center;
}

@media (max-width: 768px) {
  .chat-sidebar { display: none; }
  .message-content { max-width: 90%; }
}
</style>
