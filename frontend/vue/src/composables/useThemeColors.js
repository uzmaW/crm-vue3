import { useColorMode } from '@vueuse/core'
import { computed } from 'vue'

export function useThemeColors() {
  const getStyle = (property) => {
    return getComputedStyle(document.documentElement).getPropertyValue(property).trim()
  }

  const colors = computed(() => ({
    bg: getStyle('--theme-bg'),
    bgSecondary: getStyle('--theme-bgSecondary'),
    bgCard: getStyle('--theme-bgCard'),
    surface: getStyle('--theme-surface'),
    border: getStyle('--theme-border'),
    text: getStyle('--theme-text'),
    textSecondary: getStyle('--theme-textSecondary'),
    accent1: getStyle('--theme-accent1'),
    accent2: getStyle('--theme-accent2'),
    accent3: getStyle('--theme-accent3'),
    success: getStyle('--theme-success'),
    warning: getStyle('--theme-warning'),
    danger: getStyle('--theme-danger'),
    gradient: getStyle('--theme-gradient'),
    glow: getStyle('--theme-glow'),
    shadow: getStyle('--theme-shadow'),
  }))

  return { colors }
}
