import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useAiChatStore = defineStore('aiChat', () => {
  const sessions = ref([])
  const currentSession = ref(null)
  const messages = ref([])
  const loading = ref(false)
  const sending = ref(false)

  async function fetchSessions() {
    loading.value = true
    try {
      const res = await fetch('/api/ai-chat/sessions')
      const data = await res.json()
      sessions.value = data.items || data
    } catch { sessions.value = [] }
    loading.value = false
  }

  async function createSession(data) {
    try {
      const res = await fetch('/api/ai-chat/sessions', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      })
      const session = await res.json()
      sessions.value.unshift(session)
      return session
    } catch { return null }
  }

  async function fetchMessages(sessionId) {
    try {
      const res = await fetch(`/api/ai-chat/sessions/${sessionId}/messages`)
      const data = await res.json()
      messages.value = data.items || data
    } catch { messages.value = [] }
  }

  async function sendMessage(sessionId, content) {
    sending.value = true
    try {
      const res = await fetch(`/api/ai-chat/sessions/${sessionId}/send`, {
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

  return { sessions, currentSession, messages, loading, sending, fetchSessions, createSession, fetchMessages, sendMessage }
})
