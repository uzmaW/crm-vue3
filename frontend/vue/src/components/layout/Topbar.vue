<template>
  <header class="topbar">
    <div class="topbar-left">
      <button type="button" class="btn btn-ghost menu-toggle" @click="appStore.toggleSidebar()">☰</button>
      <h2 class="topbar-title">{{ pageTitle }}</h2>
    </div>
    <div class="topbar-right">
      <ThemeSwitcher />
      <button type="button" class="btn btn-ghost btn-sm" title="Notifications">🔔</button>
      <div class="user-avatar" :style="{ background: themeStore.theme.colors.gradient }">
        {{ userInitials }}
      </div>
    </div>
  </header>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useAppStore } from '../../stores/app'
import { useThemeStore } from '../../stores/theme'
import ThemeSwitcher from '../common/ThemeSwitcher.vue'

const route = useRoute()
const appStore = useAppStore()
const themeStore = useThemeStore()

const pageTitles = {
  '/': 'Dashboard',
  '/crm': 'CRM Overview',
  '/crm/contacts': 'Contacts',
  '/crm/deals': 'Deals',
  '/crm/companies': 'Companies',
  '/media': 'Media Library',
  '/pages': 'Page CMS',
  '/face': 'Face Detection',
  '/tenants': 'Tenant Management',
  '/ai/agents': 'AI Agents',
  '/ai/chat': 'AI Chat',
  '/rag': 'RAG Chatbot',
  '/rag/search': 'RAG Search',
}

const pageTitle = computed(() => pageTitles[route.path] || 'Dashboard')
const userInitials = computed(() => 'AD')
</script>

<style scoped>
.user-avatar {
  width: 36px; height: 36px;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: white;
  font-size: 14px; font-weight: 700;
}
</style>
