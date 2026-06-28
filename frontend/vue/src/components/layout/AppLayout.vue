<template>
  <div class="app-layout">
    <Sidebar />
    <div class="main-content">
      <Topbar />
      <div class="content-area">
        <router-view v-slot="{ Component }">
          <Transition name="page" mode="out-in">
            <component :is="Component" />
          </Transition>
        </router-view>
      </div>
    </div>
  </div>
</template>

<script setup>
import Sidebar from './Sidebar.vue'
import Topbar from './Topbar.vue'
</script>

<style scoped>
/* Page transitions */
.page-enter-active,
.page-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
}
.page-enter-from {
  opacity: 0;
  transform: translateY(20px);
}
.page-leave-to {
  opacity: 0;
  transform: translateY(-20px);
}

/* Main content area */
.app-layout {
  min-height: 100vh;
  display: flex;
}

.main-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  transition: all 0.3s ease;
}

.content-area {
  flex: 1;
  padding: 24px;
  background: var(--theme-bg);
  transition: all 0.3s ease;
}

/* Smooth transitions for all child elements */
* {
  transition: background-color 0.3s ease, border-color 0.3s ease;
}

/* Focus states */
:focus-visible {
  outline: 2px solid var(--theme-accent1);
  outline-offset: 2px;
}

/* Selection */
::selection {
  background: var(--theme-accent1);
  color: white;
}

/* Scrollbar styling */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: var(--theme-bg);
}

::-webkit-scrollbar-thumb {
  background: var(--theme-border);
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: var(--theme-accent2);
}
</style>
