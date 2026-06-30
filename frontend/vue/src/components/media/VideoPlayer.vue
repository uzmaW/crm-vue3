<template>
  <div class="video-player" :class="{ 'fullscreen': isFullscreen, 'loading': loading, 'error': error }">
    <div class="player-container" ref="playerContainer">
      <!-- Video Element -->
      <video
        ref="videoElement"
        :src="videoSrc"
        :poster="poster"
        :loop="loop"
        :autoplay="autoplay"
        :muted="muted"
        :controls="false"
        preload="auto"
        @click="togglePlay"
        @dblclick="toggleFullscreen"
        @timeupdate="handleTimeUpdate"
        @loadedmetadata="handleLoadedMetadata"
        @waiting="handleWaiting"
        @playing="handlePlaying"
        @ended="handleEnded"
        @error="handleError"
      />

      <!-- Custom Controls -->
      <div class="custom-controls" :class="{ 'hidden': !showControls && !error }" @mousemove="handleControlHover">
        <!-- Timeline -->
        <div class="timeline-container">
          <div class="timeline" ref="timeline" @click="seek">
            <div class="buffered" :style="{ width: bufferedPercent + '%' }"></div>
            <div class="progress" :style="{ width: progressPercent + '%' }"></div>
            <div class="thumb" :style="{ left: progressPercent + '%' }"></div>
          </div>
          <div class="time-display">
            <span>{{ formatTime(currentTime) }}</span>
            <span class="separator">/</span>
            <span>{{ formatTime(duration) }}</span>
          </div>
        </div>

        <!-- Main Controls -->
        <div class="main-controls">
          <button type="button" class="control-btn" @click.stop="togglePlay" title="Play/Pause">
            <span v-if="!isPlaying">▶️</span>
            <span v-else>⏸️</span>
          </button>
          
          <button type="button" class="control-btn" @click.stop="skip(-10)" title="Rewind 10s">
            <span>⏪</span>
          </button>
          
          <button type="button" class="control-btn" @click.stop="skip(10)" title="Forward 10s">
            <span>⏩</span>
          </button>

          <!-- Volume -->
          <div class="volume-control">
            <button type="button" class="control-btn" @click.stop="toggleMute" title="Mute">
              <span v-if="muted || volume === 0">🔇</span>
              <span v-else-if="volume < 0.3">🔊</span>
              <span v-else-if="volume < 0.7">🔈</span>
              <span v-else>🔉</span>
            </button>
            <div class="volume-slider" @click.stop="">
              <input
                type="range"
                min="0"
                max="1"
                step="0.01"
                v-model="volume"
                @input="handleVolumeChange"
              />
            </div>
          </div>

          <!-- Time Display Mobile -->
          <div class="time-mobile">
            <span>{{ formatTime(currentTime) }} / {{ formatTime(duration) }}</span>
          </div>

          <!-- Speed -->
          <div class="speed-control">
            <button type="button" class="control-btn" @click.stop="toggleSpeed" title="Playback Speed">
              <span>{{ speed }}x</span>
            </button>
          </div>

          <!-- Fullscreen -->
          <button type="button" class="control-btn" @click.stop="toggleFullscreen" title="Fullscreen">
            <span v-if="!isFullscreen">⛶</span>
            <span v-else>⛷️</span>
          </button>
        </div>
      </div>

      <!-- Loading Spinner -->
      <div class="loading-spinner" v-if="loading">
        <div class="spinner"></div>
      </div>

      <!-- Error State -->
      <div class="error-message" v-if="error">
        <span>❌ {{ error }}</span>
        <button type="button" @click="retry">Retry</button>
      </div>

      <!-- Overlay Controls (for touch devices) -->
      <div class="overlay-controls" v-if="showOverlay" @click="togglePlay">
        <button type="button" class="overlay-btn" @click.stop="togglePlay">
          <span v-if="!isPlaying">▶️</span>
          <span v-else>⏸️</span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue'

const props = defineProps({
  src: {
    type: String,
    required: true
  },
  poster: {
    type: String,
    default: ''
  },
  autoplay: {
    type: Boolean,
    default: false
  },
  loop: {
    type: Boolean,
    default: false
  },
  muted: {
    type: Boolean,
    default: false
  },
  defaultVolume: {
    type: Number,
    default: 0.7,
    validator: (v) => v >= 0 && v <= 1
  },
  speedOptions: {
    type: Array,
    default: () => [0.25, 0.5, 0.75, 1, 1.25, 1.5, 2]
  }
})

const emit = defineEmits(['play', 'pause', 'ended', 'error', 'timeupdate', 'ready'])

// Refs
const videoElement = ref(null)
const playerContainer = ref(null)
const timeline = ref(null)

// State
const isPlaying = ref(false)
const currentTime = ref(0)
const duration = ref(0)
const buffered = ref(0)
const loading = ref(false)
const error = ref(null)
const showControls = ref(true)
const showOverlay = ref(false)
const isFullscreen = ref(false)
const volume = ref(props.defaultVolume)
const speedIndex = ref(2) // Default to 1x (index 2 in [0.25, 0.5, 0.75, 1, ...])
const hovered = ref(false)

// Computed
const videoSrc = computed(() => props.src)
const speed = computed(() => props.speedOptions[speedIndex.value])
const progressPercent = computed(() => duration.value > 0 ? (currentTime.value / duration.value) * 100 : 0)
const bufferedPercent = computed(() => duration.value > 0 ? (buffered.value / duration.value) * 100 : 0)

// Methods
const togglePlay = () => {
  if (!videoElement.value) return
  
  if (isPlaying.value) {
    videoElement.value.pause()
    emit('pause')
  } else {
    videoElement.value.play().catch(e => {
      console.error('Play failed:', e)
      error.value = 'Playback failed'
    })
    emit('play')
  }
  isPlaying.value = !isPlaying.value
}

const skip = (seconds) => {
  if (!videoElement.value || duration.value === 0) return
  const newTime = Math.max(0, Math.min(duration.value, currentTime.value + seconds))
  videoElement.value.currentTime = newTime
}

const seek = (e) => {
  if (!videoElement.value || duration.value === 0) return
  const rect = timeline.value.getBoundingClientRect()
  const percent = (e.clientX - rect.left) / rect.width
  videoElement.value.currentTime = percent * duration.value
}

const toggleMute = () => {
  if (!videoElement.value) return
  volume.value = muted.value ? props.defaultVolume : 0
}

const handleVolumeChange = () => {
  if (!videoElement.value) return
  videoElement.value.volume = volume.value
}

const toggleSpeed = () => {
  speedIndex.value = (speedIndex.value + 1) % props.speedOptions.length
  if (videoElement.value) {
    videoElement.value.playbackRate = speed.value
  }
}

const toggleFullscreen = async () => {
  try {
    if (!isFullscreen.value) {
      await playerContainer.value.requestFullscreen()
    } else {
      await document.exitFullscreen()
    }
    isFullscreen.value = !isFullscreen.value
  } catch (e) {
    console.error('Fullscreen error:', e)
  }
}

const handleTimeUpdate = () => {
  if (!videoElement.value) return
  currentTime.value = videoElement.value.currentTime
  emit('timeupdate', currentTime.value)
}

const handleLoadedMetadata = () => {
  if (!videoElement.value) return
  duration.value = videoElement.value.duration
  videoElement.value.volume = volume.value
  videoElement.value.playbackRate = speed.value
  emit('ready', { duration: duration.value })
  
  // Update buffered
  if (videoElement.value.buffered.length > 0) {
    buffered.value = videoElement.value.buffered.end(videoElement.value.buffered.length - 1)
  }
}

const handleWaiting = () => {
  loading.value = true
}

const handlePlaying = () => {
  loading.value = false
  isPlaying.value = true
  emit('play')
}

const handleEnded = () => {
  isPlaying.value = false
  emit('ended')
  if (props.loop) {
    videoElement.value.currentTime = 0
    videoElement.value.play()
  }
}

const handleError = (e) => {
  error.value = 'Video error: ' + e.message
  emit('error', e)
  loading.value = false
}

const retry = () => {
  error.value = null
  loading.value = true
  if (videoElement.value) {
    videoElement.value.load()
  }
}

const formatTime = (seconds) => {
  if (isNaN(seconds) || !isFinite(seconds)) return '0:00'
  
  const hrs = Math.floor(seconds / 3600)
  const mins = Math.floor((seconds % 3600) / 60)
  const secs = Math.floor(seconds % 60)
  
  if (hrs > 0) {
    return `${hrs}:${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`
  }
  return `${mins}:${secs.toString().padStart(2, '0')}`
}

const handleControlHover = () => {
  showControls.value = true
  if (hoverTimer) clearTimeout(hoverTimer)
  hoverTimer = setTimeout(() => {
    showControls.value = false
  }, 3000)
}

// Watchers
watch(() => props.muted, (newVal) => {
  if (videoElement.value) {
    videoElement.value.muted = newVal
  }
})

watch(() => props.src, (newSrc) => {
  if (videoElement.value && newSrc !== videoElement.value.src) {
    loading.value = true
    error.value = null
    videoElement.value.src = newSrc
    if (props.autoplay) {
      videoElement.value.load()
      videoElement.value.play().catch(() => {})
    }
  }
})

// Fullscreen events
const handleFullscreenChange = () => {
  isFullscreen.value = !!document.fullscreenElement
}

// Lifecycle
let hoverTimer = null

onMounted(() => {
  if (videoElement.value) {
    videoElement.value.volume = volume.value
    videoElement.value.playbackRate = speed.value
    
    // Check if autoplay is requested
    if (props.autoplay) {
      videoElement.value.play().catch(e => {
        console.log('Autoplay prevented:', e)
      })
    }
  }
  
  document.addEventListener('fullscreenchange', handleFullscreenChange)
  
  // Handle mobile/touch devices
  const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0
  if (isTouchDevice) {
    showOverlay.value = true
  }
})

onBeforeUnmount(() => {
  if (hoverTimer) clearTimeout(hoverTimer)
  document.removeEventListener('fullscreenchange', handleFullscreenChange)
})

// Expose methods
defineExpose({
  play: () => {
    if (videoElement.value) {
      videoElement.value.play()
      isPlaying.value = true
    }
  },
  pause: () => {
    if (videoElement.value) {
      videoElement.value.pause()
      isPlaying.value = false
    }
  },
  getCurrentTime: () => currentTime.value,
  getDuration: () => duration.value,
  seekTo: (time) => {
    if (videoElement.value) {
      videoElement.value.currentTime = time
    }
  }
})
</script>

<style scoped>
.video-player {
  position: relative;
  width: 100%;
  max-width: 100%;
  background: var(--theme-bgCard);
  border-radius: var(--radius-lg);
  overflow: hidden;
  border: 1px solid var(--theme-border);
  transition: all 0.3s ease;
}

.video-player.fullscreen {
  width: 100vw;
  height: 100vh;
  max-width: none;
  border-radius: 0;
  border: none;
}

.player-container {
  position: relative;
  width: 100%;
  padding-top: 56.25%; /* 16:9 Aspect Ratio */
  background: #000;
  cursor: pointer;
}

.player-container video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: contain;
  background: #000;
}

.custom-controls {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: linear-gradient(transparent, rgba(0,0,0,0.8));
  padding: 16px;
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.custom-controls.hidden {
  opacity: 0;
  transform: translateY(100%);
  pointer-events: none;
}

.custom-controls:hover {
  opacity: 1;
  transform: translateY(0);
}

.timeline-container {
  margin-bottom: 12px;
}

.timeline {
  position: relative;
  height: 6px;
  background: rgba(255,255,255,0.2);
  border-radius: 3px;
  cursor: pointer;
  overflow: hidden;
}

.timeline .buffered {
  position: absolute;
  top: 0;
  left: 0;
  height: 100%;
  background: rgba(255,255,255,0.4);
  border-radius: 3px;
}

.timeline .progress {
  position: absolute;
  top: 0;
  left: 0;
  height: 100%;
  background: var(--theme-accent1);
  border-radius: 3px;
  transition: width 0.1s linear;
}

.timeline .thumb {
  position: absolute;
  top: 50%;
  left: 0;
  width: 12px;
  height: 12px;
  background: var(--theme-accent1);
  border-radius: 50%;
  transform: translate(-50%, -50%);
  opacity: 0;
  transition: opacity 0.2s;
}

.timeline:hover .thumb {
  opacity: 1;
}

.time-display {
  display: flex;
  align-items: center;
  gap: 4px;
  font-size: 12px;
  color: rgba(255,255,255,0.8);
}

.time-display .separator {
  color: rgba(255,255,255,0.5);
}

.main-controls {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}

.control-btn {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: rgba(255,255,255,0.15);
  border: none;
  color: white;
  font-size: 16px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.control-btn:hover {
  background: rgba(255,255,255,0.3);
  transform: scale(1.05);
}

.control-btn:active {
  transform: scale(0.95);
}

.volume-control {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-left: auto;
}

.volume-slider {
  width: 80px;
  height: 4px;
}

.volume-slider input {
  width: 100%;
  height: 100%;
  -webkit-appearance: none;
  appearance: none;
  background: rgba(255,255,255,0.3);
  border-radius: 2px;
  outline: none;
}

.volume-slider input::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 12px;
  height: 12px;
  background: white;
  border-radius: 50%;
  cursor: pointer;
}

.volume-slider input::-moz-range-thumb {
  width: 12px;
  height: 12px;
  background: white;
  border-radius: 50%;
  cursor: pointer;
  border: none;
}

.speed-control {
  display: flex;
  align-items: center;
}

.speed-control .control-btn {
  font-size: 14px;
  font-weight: 600;
}

.time-mobile {
  display: none;
  font-size: 12px;
  color: rgba(255,255,255,0.8);
}

.loading-spinner {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  display: flex;
  align-items: center;
  justify-content: center;
}

.spinner {
  width: 40px;
  height: 40px;
  border: 3px solid rgba(255,255,255,0.2);
  border-top-color: var(--theme-accent1);
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.error-message {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background: rgba(0,0,0,0.8);
  padding: 20px;
  border-radius: var(--radius-md);
  text-align: center;
  color: white;
}

.error-message span {
  display: block;
  margin-bottom: 12px;
  font-size: 16px;
}

.error-message button {
  padding: 8px 16px;
  background: var(--theme-accent1);
  border: none;
  color: white;
  border-radius: var(--radius-sm);
  cursor: pointer;
  font-size: 14px;
  transition: opacity 0.2s;
}

.error-message button:hover {
  opacity: 0.8;
}

.overlay-controls {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  pointer-events: none;
}

.overlay-btn {
  pointer-events: all;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background: rgba(255,255,255,0.9);
  border: none;
  font-size: 24px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
  box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

.overlay-btn:hover {
  transform: scale(1.1);
  box-shadow: 0 6px 30px rgba(0,0,0,0.5);
}

@media (max-width: 768px) {
  .volume-control {
    display: none;
  }
  
  .time-display {
    display: none;
  }
  
  .time-mobile {
    display: block;
  }
  
  .main-controls {
    justify-content: center;
  }
}
</style>
