import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useAiStore = defineStore('ai', () => {
  const agents = ref([])
  const currentAgent = ref(null)
  const conversations = ref([])
  const currentConversation = ref(null)
  const messages = ref([])
  const tasks = ref([])
  const stats = ref({ totalAgents: 0, activeAgents: 0, totalConversations: 0, totalTasks: 0 })
  const loading = ref(false)
  const sending = ref(false)

  async function fetchAgents() {
    loading.value = true
    try {
      const res = await fetch('/api/ai/agents')
      const data = await res.json()
      agents.value = data.items || data
    } catch { agents.value = [] }
    loading.value = false
  }

  async function fetchAgent(id) {
    loading.value = true
    try {
      const res = await fetch(`/api/ai/agents/${id}`)
      currentAgent.value = await res.json()
    } catch { currentAgent.value = null }
    loading.value = false
  }

  async function fetchConversations(agentId) {
    try {
      const res = await fetch(`/api/ai/agents/${agentId}/conversations`)
      const data = await res.json()
      conversations.value = data.items || data
    } catch { conversations.value = [] }
  }

  async function fetchMessages(conversationId) {
    try {
      const res = await fetch(`/api/ai/conversations/${conversationId}/messages`)
      const data = await res.json()
      messages.value = data.items || data
    } catch { messages.value = [] }
  }

  async function sendMessage(conversationId, content) {
    sending.value = true
    try {
      const res = await fetch(`/api/ai/conversations/${conversationId}/send`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ content })
      })
      const data = await res.json()
      if (data.userMessage) messages.value.push(data.userMessage)
      if (data.assistantMessage) messages.value.push(data.assistantMessage)
      return data
    } catch { return null }
    sending.value = false
  }

  async function createConversation(agentId, title) {
    try {
      const res = await fetch(`/api/ai/agents/${agentId}/conversations`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ title })
      })
      const conv = await res.json()
      conversations.value.unshift(conv)
      return conv
    } catch { return null }
  }

  async function fetchTasks(agentId) {
    try {
      const res = await fetch(`/api/ai/agents/${agentId}/tasks`)
      const data = await res.json()
      tasks.value = data.items || data
    } catch { tasks.value = [] }
  }

  async function fetchStats() {
    try {
      const res = await fetch('/api/ai/stats')
      stats.value = await res.json()
    } catch { /* use defaults */ }
  }

  return {
    agents, currentAgent, conversations, currentConversation, messages, tasks, stats, loading, sending,
    fetchAgents, fetchAgent, fetchConversations, fetchMessages, sendMessage, createConversation, fetchTasks, fetchStats
  }
})
