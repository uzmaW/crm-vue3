import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useRagStore = defineStore('rag', () => {
  const knowledgeBases = ref([])
  const currentKB = ref(null)
  const documents = ref([])
  const chats = ref([])
  const currentChat = ref(null)
  const messages = ref([])
  const searchResults = ref([])
  const stats = ref({ totalKBs: 0, totalDocs: 0, totalChunks: 0, readyKBs: 0 })
  const loading = ref(false)
  const sending = ref(false)

  async function fetchKnowledgeBases() {
    loading.value = true
    try {
      const res = await fetch('/api/rag/knowledge-bases')
      const data = await res.json()
      knowledgeBases.value = data.items || data
    } catch { knowledgeBases.value = [] }
    loading.value = false
  }

  async function fetchKnowledgeBase(id) {
    loading.value = true
    try {
      const res = await fetch(`/api/rag/knowledge-bases/${id}`)
      currentKB.value = await res.json()
    } catch { currentKB.value = null }
    loading.value = false
  }

  async function createKnowledgeBase(data) {
    try {
      const res = await fetch('/api/rag/knowledge-bases', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      })
      const kb = await res.json()
      knowledgeBases.value.unshift(kb)
      return kb
    } catch { return null }
  }

  async function fetchDocuments(kbId) {
    try {
      const res = await fetch(`/api/rag/knowledge-bases/${kbId}/documents`)
      const data = await res.json()
      documents.value = data.items || data
    } catch { documents.value = [] }
  }

  async function addDocument(kbId, data) {
    try {
      const res = await fetch(`/api/rag/knowledge-bases/${kbId}/documents`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      })
      const doc = await res.json()
      documents.value.unshift(doc)
      return doc
    } catch { return null }
  }

  async function fetchChats(kbId) {
    try {
      const res = await fetch(`/api/rag/knowledge-bases/${kbId}/chats`)
      const data = await res.json()
      chats.value = data.items || data
    } catch { chats.value = [] }
  }

  async function createChat(kbId, title) {
    try {
      const res = await fetch(`/api/rag/knowledge-bases/${kbId}/chats`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ title })
      })
      const chat = await res.json()
      chats.value.unshift(chat)
      return chat
    } catch { return null }
  }

  async function fetchMessages(chatId) {
    try {
      const res = await fetch(`/api/rag/chats/${chatId}/messages`)
      const data = await res.json()
      messages.value = data.items || data
    } catch { messages.value = [] }
  }

  async function sendMessage(chatId, content) {
    sending.value = true
    try {
      const res = await fetch(`/api/rag/chats/${chatId}/send`, {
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

  async function search(query, kbId) {
    loading.value = true
    try {
      const url = kbId ? `/api/rag/search?q=${encodeURIComponent(query)}&kb_id=${kbId}` : `/api/rag/search?q=${encodeURIComponent(query)}`
      const res = await fetch(url)
      const data = await res.json()
      searchResults.value = data.results || data
    } catch { searchResults.value = [] }
    loading.value = false
  }

  async function fetchStats() {
    try {
      const res = await fetch('/api/rag/stats')
      stats.value = await res.json()
    } catch { /* use defaults */ }
  }

  return {
    knowledgeBases, currentKB, documents, chats, currentChat, messages, searchResults, stats, loading, sending,
    fetchKnowledgeBases, fetchKnowledgeBase, createKnowledgeBase,
    fetchDocuments, addDocument,
    fetchChats, createChat, fetchMessages, sendMessage,
    search, fetchStats
  }
})
