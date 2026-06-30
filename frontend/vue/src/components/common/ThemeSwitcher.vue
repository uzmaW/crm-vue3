<template>
  <div class="theme-switcher" ref="switcherRef">
    <button type="button" 
      class="btn btn-ghost btn-sm btn-ripple hover-scale hover-glow"
      @click="toggleDropdown"
      :title="'Theme: ' + themeStore.theme.name"
    >
      <span class="theme-icon-current" :style="{ color: themeStore.theme.colors.accent1 }">{{ themeStore.theme.icon }}</span>
    </button>
    <Transition name="theme-dropdown">
      <div v-if="open" class="theme-grid dropdown-animate">
        <div
          v-for="(t, key) in themeStore.themes"
          :key="key"
          :class="['theme-option', { active: themeStore.currentTheme === key }]"
          @click="selectTheme(key)"
        >
          <div class="theme-swatch" :style="{ background: t.colors.gradient }"></div>
          <div class="theme-info">
            <div class="theme-name">{{ t.name }}</div>
            <div class="theme-icon">{{ t.icon }}</div>
          </div>
          <Transition name="check-icon">
            <span v-if="themeStore.currentTheme === key" class="check-icon">✓</span>
          </Transition>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue'
import { useThemeStore } from '../../stores/theme'

const themeStore = useThemeStore()
const open = ref(false)
const switcherRef = ref(null)

function toggleDropdown() {
  open.value = !open.value
}

function selectTheme(key) {
  themeStore.setTheme(key)
  open.value = false
}

function handleClickOutside(e) {
  if (switcherRef.value && !switcherRef.value.contains(e.target)) open.value = false
}

// Close dropdown on theme change
watch(() => themeStore.currentTheme, () => {
  open.value = false
})

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
  // Add theme transition class to html element
  document.documentElement.classList.add('theme-transition')
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
  document.documentElement.classList.remove('theme-transition')
})
</script>

<style scoped>
.theme-dropdown-enter-active {
  animation: fadeInScale 0.2s ease-out forwards;
  transform-origin: top right;
}
.theme-dropdown-leave-active {
  animation: fadeInScale 0.15s ease-out reverse;
  transform-origin: top right;
}
.theme-dropdown-enter-from,
.theme-dropdown-leave-to {
  opacity: 0;
  transform: scale(0.8);
}

.check-icon-enter-active,
.check-icon-leave-active {
  transition: all 0.2s ease;
}
.check-icon-enter-from,
.check-icon-leave-to {
  opacity: 0;
  transform: scale(0.5);
}
.check-icon-enter-to,
.check-icon-leave-from {
  opacity: 1;
  transform: scale(1);
}

.theme-icon-current {
  font-size: 18px;
  transition: all 0.3s ease;
}

.theme-switcher {
  position: relative;
}

.theme-grid {
  position: absolute;
  top: 100%;
  right: 0;
  z-index: 1000;
  min-width: 200px;
  margin-top: 8px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  box-shadow: var(--theme-shadow);
  overflow: hidden;
  animation: fadeInScale 0.2s ease-out forwards;
}

.theme-option {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  cursor: pointer;
  transition: all 0.2s ease;
  border-bottom: 1px solid var(--theme-border);
}

.theme-option:last-child {
  border-bottom: none;
}

.theme-option:hover {
  background: var(--theme-bgCardHover);
  transform: translateX(4px);
}

.theme-option.active {
  background: var(--theme-gradientSubtle);
}

.theme-swatch {
  width: 36px;
  height: 36px;
  border-radius: var(--radius-md);
  flex-shrink: 0;
  transition: transform 0.2s ease;
}

.theme-option:hover .theme-swatch {
  transform: scale(1.1);
}

.theme-info {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.theme-name {
  font-size: 14px;
  font-weight: 500;
  color: var(--theme-text);
}

.theme-icon {
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.check-icon {
  color: var(--theme-accent1);
  font-weight: bold;
  margin-left: auto;
}
</style>
