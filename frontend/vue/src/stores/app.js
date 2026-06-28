import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useAppStore = defineStore('app', () => {
  const sidebarOpen = ref(true)
  const sidebarCollapsed = ref(false)
  const loading = ref(false)
  const notifications = ref([])

  function toggleSidebar() { sidebarOpen.value = !sidebarOpen.value }
  function toggleSidebarCollapse() { sidebarCollapsed.value = !sidebarCollapsed.value }

  function addNotification(notification) {
    const id = Date.now()
    notifications.value.push({ id, ...notification })
    setTimeout(() => removeNotification(id), 5000)
  }

  function removeNotification(id) {
    notifications.value = notifications.value.filter(n => n.id !== id)
  }

  return { sidebarOpen, sidebarCollapsed, loading, notifications, toggleSidebar, toggleSidebarCollapse, addNotification, removeNotification }
})
