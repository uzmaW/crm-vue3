<template>
  <aside :class="['sidebar', { collapsed: appStore.sidebarCollapsed, 'hidden-mobile': !appStore.sidebarOpen }]">
    <div class="sidebar-brand transition-all">
      <div class="brand-icon animate-bounce-in">Y</div>
      <Transition name="brand-text">
        <span v-show="!appStore.sidebarCollapsed" class="brand-text">Yii2 Vue3</span>
      </Transition>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section">
        <Transition name="section-title">
          <div v-show="!appStore.sidebarCollapsed" class="nav-section-title">Main</div>
        </Transition>
        <router-link to="/" class="nav-item nav-item-animate" :class="{ active: $route.path === '/' }" @click="closeMobile">
          <span class="nav-icon">📊</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">Dashboard</span>
          </Transition>
        </router-link>
      </div>

      <div class="nav-section">
        <Transition name="section-title">
          <div v-show="!appStore.sidebarCollapsed" class="nav-section-title">CRM</div>
        </Transition>
        <router-link to="/crm" class="nav-item nav-item-animate" :class="{ active: $route.path === '/crm' }" @click="closeMobile">
          <span class="nav-icon">👥</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">CRM Overview</span>
          </Transition>
        </router-link>
        <router-link to="/crm/contacts" class="nav-item nav-item-animate" :class="{ active: $route.path === '/crm/contacts' }" @click="closeMobile">
          <span class="nav-icon">👤</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">Contacts</span>
          </Transition>
        </router-link>
        <router-link to="/crm/deals" class="nav-item nav-item-animate" :class="{ active: $route.path === '/crm/deals' }" @click="closeMobile">
          <span class="nav-icon">💰</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">Deals</span>
          </Transition>
        </router-link>
        <router-link to="/crm/companies" class="nav-item nav-item-animate" :class="{ active: $route.path === '/crm/companies' }" @click="closeMobile">
          <span class="nav-icon">🏢</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">Companies</span>
          </Transition>
        </router-link>
      </div>

      <div class="nav-section">
        <Transition name="section-title">
          <div v-show="!appStore.sidebarCollapsed" class="nav-section-title">AI</div>
        </Transition>
        <router-link to="/ai/agents" class="nav-item nav-item-animate" :class="{ active: $route.path.startsWith('/ai/agents') }" @click="closeMobile">
          <span class="nav-icon">🤖</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">AI Agents</span>
          </Transition>
        </router-link>
        <router-link to="/ai/chat" class="nav-item nav-item-animate" :class="{ active: $route.path === '/ai/chat' }" @click="closeMobile">
          <span class="nav-icon">💬</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">AI Chat</span>
          </Transition>
        </router-link>
      </div>

      <div class="nav-section">
        <Transition name="section-title">
          <div v-show="!appStore.sidebarCollapsed" class="nav-section-title">RAG</div>
        </Transition>
        <router-link to="/rag" class="nav-item nav-item-animate" :class="{ active: $route.path.startsWith('/rag') && $route.path !== '/rag/search' }" @click="closeMobile">
          <span class="nav-icon">📚</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">Knowledge Bases</span>
          </Transition>
        </router-link>
        <router-link to="/rag/search" class="nav-item nav-item-animate" :class="{ active: $route.path === '/rag/search' }" @click="closeMobile">
          <span class="nav-icon">🔍</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">RAG Search</span>
          </Transition>
        </router-link>
      </div>

      <div class="nav-section">
        <Transition name="section-title">
          <div v-show="!appStore.sidebarCollapsed" class="nav-section-title">Content</div>
        </Transition>
        <router-link to="/media" class="nav-item nav-item-animate" :class="{ active: $route.path === '/media' }" @click="closeMobile">
          <span class="nav-icon">🖼️</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">Media Library</span>
          </Transition>
        </router-link>
        <router-link to="/pages" class="nav-item nav-item-animate" :class="{ active: $route.path === '/pages' }" @click="closeMobile">
          <span class="nav-icon">📄</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">Page CMS</span>
          </Transition>
        </router-link>
      </div>

      <div class="nav-section">
        <Transition name="section-title">
          <div v-show="!appStore.sidebarCollapsed" class="nav-section-title">Recognition</div>
        </Transition>
        <router-link to="/face" class="nav-item nav-item-animate" :class="{ active: $route.path === '/face' }" @click="closeMobile">
          <span class="nav-icon">🔍</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">Face Detection</span>
          </Transition>
        </router-link>
      </div>

      <div class="nav-section">
        <Transition name="section-title">
          <div v-show="!appStore.sidebarCollapsed" class="nav-section-title">Administration</div>
        </Transition>
        <router-link to="/tenants" class="nav-item nav-item-animate" :class="{ active: $route.path === '/tenants' }" @click="closeMobile">
          <span class="nav-icon">🏢</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">Tenants</span>
          </Transition>
        </router-link>
        <router-link to="/admin/users" class="nav-item nav-item-animate" :class="{ active: $route.path.startsWith('/admin/users') }" @click="closeMobile">
          <span class="nav-icon">👥</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">Users</span>
          </Transition>
        </router-link>
        <router-link to="/admin/roles" class="nav-item nav-item-animate" :class="{ active: $route.path.startsWith('/admin/roles') }" @click="closeMobile">
          <span class="nav-icon">🔑</span>
          <Transition name="nav-text">
            <span v-show="!appStore.sidebarCollapsed">Roles & Permissions</span>
          </Transition>
        </router-link>
      </div>
    </nav>

    <Transition name="sidebar-footer">
      <div class="sidebar-footer" v-show="!appStore.sidebarCollapsed" @click="appStore.toggleSidebarCollapse()">
        <div class="nav-item" style="cursor: pointer;">
          <span class="nav-icon icon-spin">◀️</span>
          <span>Collapse</span>
        </div>
      </div>
    </Transition>
    <Transition name="sidebar-footer">
      <div class="sidebar-footer" v-show="appStore.sidebarCollapsed" @click="appStore.toggleSidebarCollapse()">
        <div class="nav-item" style="cursor: pointer; justify-content: center;">
          <span class="nav-icon icon-spin">▶️</span>
        </div>
      </div>
    </Transition>
  </aside>
</template>

<script setup>
import { useAppStore } from '../../stores/app'
const appStore = useAppStore()

function closeMobile() {
  if (window.innerWidth <= 768) appStore.sidebarOpen = false
}
</script>

<style scoped>
.sidebar {
  transition: width 0.3s ease, transform 0.3s ease;
}

.sidebar * {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.sidebar-brand {
  padding: 16px;
  display: flex;
  align-items: center;
  gap: 12px;
  border-bottom: 1px solid var(--theme-border);
  margin-bottom: 8px;
}

.brand-icon {
  width: 36px;
  height: 36px;
  background: var(--theme-gradient);
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  font-weight: bold;
  color: white;
}

.brand-text {
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
  white-space: nowrap;
}

/* Brand text transition */
.brand-text-enter-active,
.brand-text-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
  absolute: true;
}
.brand-text-enter-from,
.brand-text-leave-to {
  opacity: 0;
  transform: translateX(-10px);
}

.nav-section {
  margin-bottom: 8px;
}

.nav-section-title {
  padding: 8px 16px 4px;
  font-size: 11px;
  font-weight: 600;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

/* Section title transition */
.section-title-enter-active,
.section-title-leave-active {
  transition: opacity 0.15s ease, transform 0.15s ease;
  absolute: true;
}
.section-title-enter-from,
.section-title-leave-to {
  opacity: 0;
  transform: translateY(-5px);
}

/* Nav text transition */
.nav-text-enter-active,
.nav-text-leave-active {
  transition: opacity 0.15s ease, transform 0.15s ease;
  absolute: true;
}
.nav-text-enter-from,
.nav-text-leave-to {
  opacity: 0;
  transform: translateX(-10px);
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  color: var(--theme-textSecondary);
  border-radius: var(--radius-md);
  margin: 0 8px;
}

.nav-item:hover {
  color: var(--theme-text);
  background: var(--theme-bgCardHover);
}

.nav-item.active {
  color: var(--theme-accent1);
  background: var(--theme-gradientSubtle);
}

.nav-icon {
  font-size: 16px;
  width: 20px;
  text-align: center;
  transition: all 0.2s ease;
}

.nav-item:hover .nav-icon,
.nav-item.active .nav-icon {
  transform: scale(1.1);
}

.nav-item.active .nav-icon {
  color: var(--theme-accent1);
}

/* Sidebar footer transition */
.sidebar-footer-enter-active,
.sidebar-footer-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
  absolute: true;
}
.sidebar-footer-enter-from,
.sidebar-footer-leave-to {
  opacity: 0;
  transform: translateY(10px);
}

.sidebar-footer {
  padding: 8px;
  border-top: 1px solid var(--theme-border);
  transition: all 0.2s ease;
}

.sidebar-footer:hover {
  background: var(--theme-bgCardHover);
}
</style>
