<template>
  <div :data-theme="themeStore.currentTheme" class="app-root">
    <div class="bg-pattern"></div>
    <router-view />
    <div class="toast-container">
      <TransitionGroup name="toast">
        <div v-for="n in appStore.notifications" :key="n.id" :class="['toast', `toast-${n.type || 'success'}`]">
          <span>{{ n.message }}</span>
        </div>
      </TransitionGroup>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useThemeStore } from './stores/theme'
import { useAppStore } from './stores/app'

const themeStore = useThemeStore()
const appStore = useAppStore()

onMounted(() => { themeStore.applyTheme() })
</script>
