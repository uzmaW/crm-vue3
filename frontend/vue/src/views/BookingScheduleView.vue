<template>
  <div class="booking-schedule-view">
    <!-- Notification Toast -->
    <Teleport to="body">
      <Transition name="fade">
        <div v-if="notification.show" class="notification-toast" :class="notification.type" style="position: fixed; top: 20px; right: 20px; z-index: 9999; padding: 12px 20px; border-radius: 8px; color: white; font-weight: 500; box-shadow: 0 4px 20px rgba(0,0,0,0.3);" :style="{ background: notification.type === 'error' ? '#ef4444' : notification.type === 'success' ? '#10b981' : '#3b82f6' }">
          {{ notification.message }}
        </div>
      </Transition>
    </Teleport>
    <!-- Page Header -->
    <Transition name="fade" appear>
      <div class="page-header animate-fade-in">
        <div class="header-left">
          <h1 class="animate-fade-in-up">⏰ Booking Scheduler</h1>
          <p class="subtitle animate-fade-in-up delay-100">Find and book available time slots with ease</p>
        </div>
        <div class="header-right animate-fade-in-up delay-200">
          <div class="date-nav">
            <button type="button" @click="prevDay" class="nav-btn transition-all hover-scale" :disabled="!canGoPrev">
              <span>←</span>
            </button>
            <button type="button" @click="nextDay" class="nav-btn transition-all hover-scale" :disabled="!canGoNext">
              <span>→</span>
            </button>
            <input type="date" v-model="selectedDate" @change="loadSlots" class="date-input transition-colors" />
            <button type="button" @click="goToToday" class="btn btn-sm btn-secondary hover-scale hover-glow">
              <span>Today</span>
            </button>
          </div>
          <button type="button" @click="openCreateModal" class="btn btn-primary hover-scale hover-glow">
            <span>+ Quick Book</span>
          </button>
        </div>
      </div>
    </Transition>

    <!-- Loading State -->
    <Transition name="fade">
      <div v-if="loading" class="loading-state">
        <div class="loading-spinner animate-fade-in-scale">
          <div class="spinner animate-spin"></div>
          <span class="animate-pulse">Loading availability...</span>
        </div>
      </div>
    </Transition>

    <Transition name="fade" appear>
      <div v-if="!loading" class="schedule-container">
        <!-- Date Header -->
        <div class="date-header animate-fade-in-up">
          <h2>{{ formattedDate }}</h2>
          <p class="animate-pulse-slow">{{ dayOfWeek }}</p>
        </div>

      <!-- Availability Summary -->
      <TransitionGroup name="stagger-summary" tag="div" class="availability-summary">
        <div 
          class="summary-card card-animate card-hover"
          v-for="(card, idx) in summaryCards" 
          :key="card.label"
          :style="{ animationDelay: idx * 0.1 + 's' }"
        >
          <div class="summary-icon animate-bounce-in" :style="{ animationDelay: (idx * 0.1 + 0.1) + 's' }">{{ card.icon }}</div>
          <div class="summary-content">
            <span class="summary-value kpi-value-animate" :style="{ animationDelay: (idx * 0.1 + 0.2) + 's' }">{{ card.value }}</span>
            <span class="summary-label animate-fade-in" :style="{ animationDelay: (idx * 0.1 + 0.3) + 's' }">{{ card.label }}</span>
          </div>
        </div>
      </TransitionGroup>

      <!-- Time Slot Grid -->
      <Transition name="fade" appear>
        <div class="time-grid animate-fade-in delay-200">
          <div class="grid-header">
            <div class="header-cell time-col">Time</div>
            <div class="header-cell status-col">Status</div>
            <div class="header-cell booking-col">Booking</div>
            <div class="header-cell actions-col">Actions</div>
          </div>
          
          <div class="grid-body">
            <TransitionGroup name="stagger-slots">
              <div 
                v-for="(slot, idx) in timeSlots" 
                :key="idx" 
                class="time-row card-hover"
                :class="{
                  'available': slot.available,
                  'booked': slot.booked,
                  'selected': selectedSlot === idx
                }"
                @click="selectSlot(idx)"
                :style="{ animationDelay: idx * 0.02 + 's' }"
              >
            <div class="cell time-col">
              <span class="time-value">{{ slot.time }}</span>
            </div>
            
            <div class="cell status-col">
              <span v-if="slot.available" class="status-badge available">Available</span>
              <span v-if="slot.booked" class="status-badge booked">Booked</span>
              <span v-if="!slot.available && !slot.booked" class="status-badge unavailable">Unavailable</span>
            </div>
            
            <div class="cell booking-col">
              <span v-if="slot.booked" class="booking-info">
                <strong>{{ slot.booking_title }}</strong>
                <br />
                <small>{{ slot.booking_id ? `ID: ${slot.booking_id}` : '' }}</small>
              </span>
              <span v-else class="booking-info empty">-</span>
            </div>
            
            <div class="cell actions-col">
              <button type="button" v-if="slot.available" @click.stop="openQuickBook(idx)" class="action-btn book-btn" title="Quick Book">
                <span>📅</span>
              </button>
              <button type="button" v-if="slot.booked" @click.stop="viewBooking(slot)" class="action-btn view-btn" title="View Booking">
                <span>👁️</span>
              </button>
              <button type="button" v-if="slot.booked" @click.stop="rescheduleSlot(idx)" class="action-btn reschedule-btn" title="Reschedule">
                <span>🔄</span>
              </button>
            </div>
          </div>
            </TransitionGroup>
        </div>
      </div>
      </Transition>

      <!-- Bulk Actions -->
      <div class="bulk-actions" v-if="selectedSlots.length > 0">
        <p>Selected: {{ selectedSlots.length }} slot(s)</p>
        <button type="button" @click="blockSlots" class="btn btn-secondary" :disabled="loading">
          <span>🚫 Block Selected</span>
        </button>
        <button type="button" @click="clearSelection" class="btn btn-secondary">
          <span>✕ Clear Selection</span>
        </button>
      </div>

      <!-- Time Range Selector -->
      <div class="time-range-selector">
        <h3>Select Time Range</h3>
        <div class="range-controls">
          <select v-model="startTime" class="time-select">
            <option v-for="time in availableTimes" :key="time" :value="time">{{ time }}</option>
          </select>
          <span class="range-separator">to</span>
          <select v-model="endTime" class="time-select">
            <option v-for="time in availableTimes" :key="time" :value="time">{{ time }}</option>
          </select>
          <button type="button" @click="findAvailableRange" class="btn btn-primary" :disabled="!startTime || !endTime">
            <span>🔍 Find Availability</span>
          </button>
        </div>
      </div>

      <!-- Recurring Booking -->
      <div class="recurring-section">
        <h3>Recurring Booking</h3>
        <div class="recurring-controls">
          <select v-model="recurringType" class="recurring-select">
            <option value="none">One Time</option>
            <option value="daily">Daily</option>
            <option value="weekly">Weekly</option>
            <option value="monthly">Monthly</option>
            <option value="custom">Custom...</option>
          </select>
          
          <div v-if="recurringType !== 'none' && recurringType !== 'custom'" class="recurring-options">
            <input type="number" v-model="recurringCount" min="1" max="52" placeholder="Occurrences" class="recurring-input" />
            <button type="button" @click="createRecurringBooking" class="btn btn-primary" :disabled="!recurringType || recurringCount < 1">
              <span>🔄 Create Recurring</span>
            </button>
          </div>
          
          <div v-if="recurringType === 'custom'" class="custom-recurring">
            <select v-model="customRecurring" class="recurring-select">
              <option value="every-2-days">Every 2 Days</option>
              <option value="every-3-days">Every 3 Days</option>
              <option value="weekdays">Weekdays Only</option>
              <option value="every-monday">Every Monday</option>
              <option value="every-friday">Every Friday</option>
            </select>
            <button type="button" @click="createRecurringBooking" class="btn btn-primary" :disabled="!customRecurring">
              <span>🔄 Create Custom</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Upcoming Available Slots -->
      <div class="upcoming-section" v-if="upcomingAvailable.length > 0">
        <h3>Next Available Slots</h3>
        <div class="upcoming-grid">
          <div v-for="(date, idx) in upcomingAvailable.slice(0, 5)" :key="idx" class="upcoming-card"
            @click="selectDateForBooking(date.date)">
            <div class="upcoming-date">
              <span class="day">{{ formatDate(date.date, 'day') }}</span>
              <span class="month">{{ formatDate(date.date, 'month') }}</span>
            </div>
            <div class="upcoming-info">
              <p class="weekday">{{ formatDate(date.date, 'weekday') }}</p>
              <p class="slots-count">{{ date.available_slots.length }} slots available</p>
            </div>
            <button type="button" class="book-now-btn">Book Now</button>
          </div>
        </div>
      </div>
      </div>
    </Transition>

    <!-- Quick Book Modal -->
    <div v-if="showQuickBookModal" class="modal-overlay" @click="closeQuickBookModal">
      <div class="modal" @click.stop>
        <div class="modal-header" style="background: #10b981">
          <h3>Quick Book</h3>
          <button type="button" @click="closeQuickBookModal" class="modal-close">✕</button>
        </div>
        
        <div class="modal-body">
          <div class="form-row">
            <label>📝 Title *</label>
            <input type="text" v-model="quickBook.title" placeholder="Event title" class="form-input" />
          </div>
          <div class="form-row">
            <label>📅 Date</label>
            <input type="date" v-model="quickBook.date" class="form-input" />
          </div>
          <div class="form-row">
            <label>⏰ Time Slot</label>
            <select v-model="quickBook.timeSlot" class="form-input">
              <option v-for="slot in availableSlots" :key="slot.time" :value="slot.time">
                {{ slot.time }} - {{ calculateEndTime(slot.time) }}
              </option>
            </select>
          </div>
          <div class="form-row">
            <label>📍 Location</label>
            <input type="text" v-model="quickBook.location" placeholder="Location or online link" class="form-input" />
          </div>
          <div class="form-row">
            <label>📝 Description</label>
            <textarea v-model="quickBook.description" placeholder="Event description" class="form-input form-textarea"></textarea>
          </div>
          <div class="form-row">
            <label>🎨 Color</label>
            <input type="color" v-model="quickBook.color" class="form-input" />
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" @click="confirmQuickBook" class="btn btn-primary" :disabled="!quickBook.title">
            <span>✅ Confirm Booking</span>
          </button>
          <button type="button" @click="closeQuickBookModal" class="btn btn-secondary">
            <span>Cancel</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Booking Details Modal -->
    <div v-if="showBookingModal" class="modal-overlay" @click="closeBookingModal">
      <div class="modal" @click.stop>
        <div class="modal-header" :style="{ background: selectedBooking?.color || '#3b82f6' }">
          <h3>{{ selectedBooking?.title }}</h3>
          <button type="button" @click="closeBookingModal" class="modal-close">✕</button>
        </div>
        
        <div class="modal-body">
          <div class="detail-grid">
            <div class="detail-card">
              <div class="detail-icon">📅</div>
              <div class="detail-content">
                <span class="detail-label">Date</span>
                <span class="detail-value">{{ formatDate(selectedBooking?.start_time, 'full') }}</span>
              </div>
            </div>
            <div class="detail-card">
              <div class="detail-icon">⏰</div>
              <div class="detail-content">
                <span class="detail-label">Time</span>
                <span class="detail-value">{{ formatTime(selectedBooking?.start_time) }} - {{ formatTime(selectedBooking?.end_time) }}</span>
              </div>
            </div>
            <div class="detail-card">
              <div class="detail-icon">📍</div>
              <div class="detail-content">
                <span class="detail-label">Location</span>
                <span class="detail-value">{{ selectedBooking?.location || 'N/A' }}</span>
              </div>
            </div>
            <div class="detail-card">
              <div class="detail-icon">👤</div>
              <div class="detail-content">
                <span class="detail-label">Organizer</span>
                <span class="detail-value">{{ selectedBooking?.organizer || 'N/A' }}</span>
              </div>
            </div>
            <div class="detail-card">
              <div class="detail-icon">🏷️</div>
              <div class="detail-content">
                <span class="detail-label">Status</span>
                <span class="detail-value">
                  <span class="status-badge" :class="selectedBooking?.status || 'confirmed'">
                    {{ selectedBooking?.status || 'confirmed' }}
                  </span>
                </span>
              </div>
            </div>
            <div class="detail-card full-width">
              <div class="detail-icon">📝</div>
              <div class="detail-content">
                <span class="detail-label">Description</span>
                <span class="detail-value">{{ selectedBooking?.description || 'No description' }}</span>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" @click="rescheduleBooking" class="btn btn-secondary">
            <span>🔄 Reschedule</span>
          </button>
          <button type="button" @click="cancelBooking" class="btn btn-danger">
            <span>❌ Cancel Booking</span>
          </button>
          <button type="button" @click="closeBookingModal" class="btn btn-secondary">
            <span>Close</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Reschedule Modal -->
    <div v-if="showRescheduleModal" class="modal-overlay" @click="closeRescheduleModal">
      <div class="modal" @click.stop>
        <div class="modal-header" style="background: #f59e0b">
          <h3>Reschedule Booking</h3>
          <button type="button" @click="closeRescheduleModal" class="modal-close">✕</button>
        </div>
        
        <div class="modal-body">
          <div class="form-row">
            <label>📅 New Date</label>
            <input type="date" v-model="rescheduleData.date" class="form-input" />
          </div>
          <div class="form-row">
            <label>⏰ New Start Time</label>
            <input type="time" v-model="rescheduleData.start_time" class="form-input" />
          </div>
          <div class="form-row">
            <label>⏰ New End Time</label>
            <input type="time" v-model="rescheduleData.end_time" class="form-input" />
          </div>
          
          <div class="available-slots-preview" v-if="rescheduleAvailable.length > 0">
            <h4>Available Slots on {{ rescheduleData.date }}</h4>
            <div class="slot-chips">
              <button type="button" v-for="slot in rescheduleAvailable" :key="slot.time" 
                @click="selectRescheduleSlot(slot)" 
                class="slot-chip"
                :class="{ selected: rescheduleData.start_time === slot.time }">
                {{ slot.time }}
              </button>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" @click="confirmReschedule" class="btn btn-primary" :disabled="!rescheduleData.date || !rescheduleData.start_time || !rescheduleData.end_time">
            <span>✅ Confirm Reschedule</span>
          </button>
          <button type="button" @click="closeRescheduleModal" class="btn btn-secondary">
            <span>Cancel</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useBookingStore } from '@/stores/booking'
import { useThemeStore } from '@/stores/theme'
import { storeToRefs } from 'pinia'

const bookingStore = useBookingStore()
const themeStore = useThemeStore()

const { slots, loading } = storeToRefs(bookingStore)

// Notification system
const notification = ref({ show: false, message: '', type: 'info' })
function showNotification(message, type = 'info') {
  notification.value = { show: true, message, type }
  setTimeout(() => { notification.value.show = false }, 3000)
}

// State
const selectedDate = ref(new Date().toISOString().split('T')[0])
const selectedSlot = ref(null)
const selectedSlots = ref([])
const showQuickBookModal = ref(false)
const showBookingModal = ref(false)
const showRescheduleModal = ref(false)
const selectedBooking = ref(null)
const timeSlots = ref([])
const upcomingAvailable = ref([])
const startTime = ref('')
const endTime = ref('')
const recurringType = ref('none')
const recurringCount = ref(1)
const customRecurring = ref('')
const rescheduleData = ref({
  date: '',
  start_time: '',
  end_time: ''
})
const rescheduleAvailable = ref([])

// Quick book form
const quickBook = ref({
  title: '',
  date: '',
  timeSlot: '',
  location: '',
  description: '',
  color: '#3b82f6'
})

// Time options
const availableTimes = ref([
  '00:00', '01:00', '02:00', '03:00', '04:00', '05:00', '06:00', '07:00', '08:00',
  '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00',
  '18:00', '19:00', '20:00', '21:00', '22:00', '23:00'
])

// Computed properties
const formattedDate = computed(() => {
  const date = new Date(selectedDate.value)
  return date.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' })
})

const dayOfWeek = computed(() => {
  const date = new Date(selectedDate.value)
  return date.toLocaleDateString('en-US', { weekday: 'long' })
})

const availableSlots = computed(() => {
  return timeSlots.value.filter(s => s.available)
})

const bookedSlots = computed(() => {
  return timeSlots.value.filter(s => s.booked)
})

const totalSlots = computed(() => {
  return timeSlots.value
})

const availabilityRate = computed(() => {
  const total = timeSlots.value.length
  const available = availableSlots.value.length
  return total > 0 ? Math.round((available / total) * 100) : 0
})

// Summary cards for animation
const summaryCards = computed(() => [
  { icon: '✅', value: availableSlots.value.length, label: 'Available Slots' },
  { icon: '❌', value: bookedSlots.value.length, label: 'Booked' },
  { icon: '📅', value: totalSlots.value.length, label: 'Total Slots' },
  { icon: '⏳', value: availabilityRate.value + '%', label: 'Availability' }
])

const canGoPrev = computed(() => {
  const today = new Date().toISOString().split('T')[0]
  return selectedDate.value > today
})

const canGoNext = computed(() => {
  const maxDate = new Date()
  maxDate.setMonth(maxDate.getMonth() + 6)
  const maxDateStr = maxDate.toISOString().split('T')[0]
  return selectedDate.value < maxDateStr
})

// Theme colors
const themeColors = computed(() => themeStore.currentTheme.colors)

// Methods
const loadSlots = async () => {
  try {
    await bookingStore.fetchSlots(selectedDate.value)
    updateTimeSlots()
    loadUpcomingAvailability()
  } catch (error) {
    console.error('Failed to load slots:', error)
    updateTimeSlots() // Load mock data
  }
}

const updateTimeSlots = () => {
  if (slots.value && slots.value.length > 0) {
    timeSlots.value = slots.value.map(slot => ({
      time: slot.time,
      available: slot.available,
      booked: slot.booked,
      booking_id: slot.booking_id,
      booking_title: slot.booking_title
    }))
  } else {
    // Generate time slots for the day
    const slots = []
    for (let hour = 0; hour < 24; hour++) {
      const time = `${String(hour).padStart(2, '0')}:00`
      // Mock some bookings
      const isBooked = Math.random() > 0.7
      slots.push({
        time,
        available: !isBooked,
        booked: isBooked,
        booking_id: isBooked ? Math.floor(Math.random() * 100) : null,
        booking_title: isBooked ? `Booking #${Math.floor(Math.random() * 100)}` : null
      })
    }
    timeSlots.value = slots
  }
}

const loadUpcomingAvailability = async () => {
  try {
    const dates = []
    const today = new Date()
    
    for (let i = 1; i <= 14; i++) {
      const date = new Date(today)
      date.setDate(date.getDate() + i)
      const dateStr = date.toISOString().split('T')[0]
      
      // Mock data
      const available = Math.random() > 0.3
      const slotCount = available ? Math.floor(Math.random() * 10) + 5 : 0
      const slots = []
      for (let j = 0; j < slotCount; j++) {
        const hour = Math.floor(Math.random() * 12) + 8
        slots.push(`${String(hour).padStart(2, '0')}:00`)
      }
      
      dates.push({
        date: dateStr,
        available: available,
        available_slots: slots
      })
    }
    
    upcomingAvailable.value = dates.filter(d => d.available)
  } catch (error) {
    console.error('Failed to load upcoming availability:', error)
  }
}

const prevDay = () => {
  const date = new Date(selectedDate.value)
  date.setDate(date.getDate() - 1)
  selectedDate.value = date.toISOString().split('T')[0]
}

const nextDay = () => {
  const date = new Date(selectedDate.value)
  date.setDate(date.getDate() + 1)
  selectedDate.value = date.toISOString().split('T')[0]
}

const goToToday = () => {
  selectedDate.value = new Date().toISOString().split('T')[0]
}

const selectSlot = (index) => {
  const slot = timeSlots.value[index]
  if (!slot.available) return
  
  if (selectedSlots.value.includes(index)) {
    selectedSlots.value = selectedSlots.value.filter(i => i !== index)
  } else {
    selectedSlots.value.push(index)
  }
}

const clearSelection = () => {
  selectedSlots.value = []
}

const selectDateForBooking = (date) => {
  selectedDate.value = date
  showQuickBookModal.value = true
  quickBook.value.date = date
}

const openCreateModal = () => {
  showQuickBookModal.value = true
  quickBook.value = {
    title: '',
    date: selectedDate.value,
    timeSlot: '',
    location: '',
    description: '',
    color: '#3b82f6'
  }
}

const closeQuickBookModal = () => {
  showQuickBookModal.value = false
  quickBook.value = {
    title: '',
    date: '',
    timeSlot: '',
    location: '',
    description: '',
    color: '#3b82f6'
  }
}

const openQuickBook = () => {
  const slotIndex = selectedSlot.value
  if (slotIndex === null || !timeSlots.value[slotIndex]?.available) return
  
  const slot = timeSlots.value[slotIndex]
  showQuickBookModal.value = true
  quickBook.value = {
    title: '',
    date: selectedDate.value,
    timeSlot: slot.time,
    location: '',
    description: '',
    color: '#3b82f6'
  }
}

const confirmQuickBook = async () => {
  if (!quickBook.value.title || !quickBook.value.timeSlot) return
  
  try {
    const [hours, minutes] = quickBook.value.timeSlot.split(':')
    const startTime = `${quickBook.value.date}T${hours}:${minutes}:00`
    const endTime = `${quickBook.value.date}T${String(parseInt(hours) + 1).padStart(2, '0')}:${minutes}:00`
    
    await bookingStore.createBooking({
      title: quickBook.value.title,
      start_time: startTime,
      end_time: endTime,
      date: quickBook.value.date,
      location: quickBook.value.location,
      description: quickBook.value.description,
      color: quickBook.value.color,
      status: 'confirmed'
    })
    
    closeQuickBookModal()
    await loadSlots()
  } catch (error) {
    console.error('Failed to create booking:', error)
    showNotification('Failed to create booking. Please try again.', 'error')
  }
}

const viewBooking = (slot) => {
  if (!slot.booked) return
  
  // Find booking details
  const booking = bookingStore.bookings.find(b => b.id === slot.booking_id)
  if (booking) {
    selectedBooking.value = booking
    showBookingModal.value = true
  }
}

const closeBookingModal = () => {
  showBookingModal.value = false
  selectedBooking.value = null
}

const rescheduleSlot = (slotIndex) => {
  const slot = timeSlots.value[slotIndex]
  if (!slot.booked) return
  
  selectedBooking.value = bookingStore.bookings.find(b => b.id === slot.booking_id)
  showRescheduleModal.value = true
  
  // Load available slots for today
  rescheduleData.value = {
    date: selectedDate.value,
    start_time: '',
    end_time: ''
  }
  loadRescheduleSlots()
}

const loadRescheduleSlots = async () => {
  try {
    const response = await fetch(`/api/booking/availability?date=${rescheduleData.value.date}`)
    if (response.ok) {
      const data = await response.json()
      if (data.success && data.slots) {
        rescheduleAvailable.value = data.slots.map(slot => ({
          time: slot,
          available: true
        }))
      }
    }
  } catch (error) {
    console.error('Failed to load reschedule slots:', error)
    // Mock data
    rescheduleAvailable.value = [
      { time: '09:00', available: true },
      { time: '10:00', available: true },
      { time: '11:00', available: true },
      { time: '14:00', available: true },
      { time: '15:00', available: true }
    ]
  }
}

const selectRescheduleSlot = (slot) => {
  rescheduleData.value.start_time = slot.time
  // Set end time to 1 hour later
  const [hours] = slot.time.split(':')
  rescheduleData.value.end_time = `${String(parseInt(hours) + 1).padStart(2, '0')}:00`
}

const closeRescheduleModal = () => {
  showRescheduleModal.value = false
  rescheduleData.value = {
    date: '',
    start_time: '',
    end_time: ''
  }
  rescheduleAvailable.value = []
}

const confirmReschedule = async () => {
  if (!rescheduleData.value.date || !rescheduleData.value.start_time || !rescheduleData.value.end_time) return
  
  try {
    const startTime = `${rescheduleData.value.date}T${rescheduleData.value.start_time}`
    const endTime = `${rescheduleData.value.date}T${rescheduleData.value.end_time}`
    
    await bookingStore.rescheduleBooking(
      selectedBooking.value.id,
      startTime,
      endTime
    )
    
    closeRescheduleModal()
    await loadSlots()
  } catch (error) {
    console.error('Failed to reschedule:', error)
    showNotification('Failed to reschedule. Please try again.', 'error')
  }
}

const rescheduleBooking = () => {
  if (!selectedBooking.value) return
  showRescheduleModal.value = true
  
  // Pre-fill with current data
  const startTime = new Date(selectedBooking.value.start_time).toISOString().split('T')[1].split(':')[0]
  const endTime = new Date(selectedBooking.value.end_time).toISOString().split('T')[1].split(':')[0]
  
  rescheduleData.value = {
    date: selectedBooking.value.date,
    start_time: `${startTime}:00`,
    end_time: `${endTime}:00`
  }
  
  loadRescheduleSlots()
}

const cancelBooking = async () => {
  if (!selectedBooking.value || !confirm('Are you sure you want to cancel this booking?')) return
  
  try {
    await bookingStore.cancelBooking(selectedBooking.value.id)
    closeBookingModal()
    await loadSlots()
  } catch (error) {
    console.error('Failed to cancel booking:', error)
    showNotification('Failed to cancel booking. Please try again.', 'error')
  }
}

const findAvailableRange = async () => {
  if (!startTime.value || !endTime.value) return
  
  try {
    const response = await fetch(`/api/booking/availability?date=${selectedDate.value}&start=${startTime.value}&end=${endTime.value}`)
    if (response.ok) {
      const data = await response.json()
      if (data.success) {
        showNotification(`Found ${data.available ? 'available' : 'no available'} slots for the selected range`, data.available ? 'success' : 'info')
      }
    }
  } catch (error) {
    console.error('Failed to check availability:', error)
  }
}

const createRecurringBooking = async () => {
  if (!recurringType.value || recurringCount.value < 1) return
  
  try {
    const bookings = []
    const startDate = new Date(selectedDate.value)
    
    for (let i = 0; i < recurringCount.value; i++) {
      const date = new Date(startDate)
      
      switch (recurringType.value) {
        case 'daily':
          date.setDate(startDate.getDate() + i)
          break
        case 'weekly':
          date.setDate(startDate.getDate() + (i * 7))
          break
        case 'monthly':
          date.setMonth(startDate.getMonth() + i)
          break
      }
      
      const dateStr = date.toISOString().split('T')[0]
      const startTime = `${dateStr}T${startTime.value || '10:00'}:00`
      const endTime = `${dateStr}T${endTime.value || '11:00'}:00`
      
      bookings.push({
        title: `Recurring Booking ${i + 1}`,
        start_time: startTime,
        end_time: endTime,
        date: dateStr,
        location: 'Recurring Location',
        description: `Recurring booking created on ${selectedDate.value}`,
        color: '#8b5cf6',
        status: 'confirmed'
      })
    }
    
    // Create all bookings
    for (const booking of bookings) {
      await bookingStore.createBooking(booking)
    }
    
    showNotification(`Created ${bookings.length} recurring bookings`, 'success')
    await loadSlots()
  } catch (error) {
    console.error('Failed to create recurring bookings:', error)
    showNotification('Failed to create recurring bookings. Please try again.', 'error')
  }
}

const calculateEndTime = (startTime) => {
  const [hours] = startTime.split(':')
  return `${String(parseInt(hours) + 1).padStart(2, '0')}:00`
}

const formatDate = (dateStr, type = 'full') => {
  if (!dateStr) return ''
  const date = new Date(dateStr)
  
  switch (type) {
    case 'day':
      return date.getDate()
    case 'month':
      return date.toLocaleDateString('en-US', { month: 'short' })
    case 'weekday':
      return date.toLocaleDateString('en-US', { weekday: 'short' })
    case 'full':
    default:
      return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
  }
}

const formatTime = (timeStr) => {
  if (!timeStr) return ''
  const time = new Date(timeStr)
  return time.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
}

const blockSlots = async () => {
  if (selectedSlots.value.length === 0) return
  
  // This would typically call an API to block/unblock slots
  showNotification(`Would block ${selectedSlots.value.length} slots`, 'info')
  clearSelection()
}

// Load initial data
onMounted(async () => {
  await loadSlots()
})

// Watch date changes
watch(selectedDate, async () => {
  await loadSlots()
})
</script>

<style scoped>
.booking-schedule-view {
  padding: 20px;
  min-height: calc(100vh - 80px);
}

/* ==================== ANIMATION TRANSITIONS ==================== */

/* Fade transition */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* Stagger summary cards */
.stagger-summary-move,
.stagger-summary-enter-active,
.stagger-summary-leave-active {
  transition: all 0.5s ease;
}
.stagger-summary-enter-from,
.stagger-summary-leave-to {
  opacity: 0;
  transform: translateY(20px);
}
.stagger-summary-leave-active {
  position: absolute;
}

/* Stagger slots */
.stagger-slots-move,
.stagger-slots-enter-active,
.stagger-slots-leave-active {
  transition: all 0.5s ease;
}
.stagger-slots-enter-from,
.stagger-slots-leave-to {
  opacity: 0;
  transform: translateX(-20px);
}
.stagger-slots-leave-active {
  position: absolute;
}

/* Modal transitions */
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}
.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 20px;
}

.header-left h1 {
  margin: 0;
  font-size: 28px;
  font-weight: 700;
}

.header-left .subtitle {
  color: var(--text-secondary);
  margin: 5px 0 0 0;
  font-size: 14px;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.date-nav {
  display: flex;
  align-items: center;
  gap: 8px;
}

.date-input {
  padding: 8px 12px;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 6px;
  font-size: 14px;
  color: var(--text);
  cursor: pointer;
}

.date-input:focus {
  outline: none;
  border-color: var(--accent1);
}

.loading-state {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 400px;
}

.loading-spinner {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
}

.spinner {
  width: 40px;
  height: 40px;
  border: 3px solid var(--border);
  border-top-color: var(--accent1);
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.schedule-container {
  max-width: 1200px;
}

.date-header {
  margin-bottom: 20px;
}

.date-header h2 {
  margin: 0 0 5px 0;
  font-size: 24px;
  font-weight: 600;
}

.date-header p {
  margin: 0;
  color: var(--text-secondary);
  font-size: 14px;
}

.availability-summary {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
  margin-bottom: 25px;
}

.summary-card {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 15px 20px;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 10px;
}

.summary-icon {
  width: 45px;
  height: 45px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 10px;
  font-size: 20px;
}

.summary-content {
  display: flex;
  flex-direction: column;
}

.summary-value {
  font-size: 20px;
  font-weight: 700;
  color: var(--text);
}

.summary-label {
  font-size: 12px;
  color: var(--text-secondary);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.time-grid {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 12px;
  overflow: hidden;
  margin-bottom: 25px;
}

.grid-header {
  display: grid;
  grid-template-columns: 80px 100px 1fr 120px;
  background: var(--bg-secondary);
  padding: 12px 20px;
  font-weight: 600;
  font-size: 13px;
  color: var(--text-secondary);
  border-bottom: 1px solid var(--border);
}

.header-cell {
  text-align: left;
}

.grid-body {
  max-height: 400px;
  overflow-y: auto;
}

.time-row {
  display: grid;
  grid-template-columns: 80px 100px 1fr 120px;
  padding: 12px 20px;
  border-bottom: 1px solid var(--border);
  cursor: pointer;
  transition: all 0.2s ease;
}

.time-row:hover {
  background: var(--bg-card-hover);
}

.time-row.selected {
  background: rgba(59, 130, 246, 0.1);
}

.time-row.available:hover {
  background: rgba(16, 185, 129, 0.1);
}

.time-row.booked {
  background: rgba(239, 68, 68, 0.05);
}

.cell {
  display: flex;
  align-items: center;
  padding: 4px 0;
}

.time-value {
  font-weight: 600;
  color: var(--text);
}

.status-badge {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 12px;
  font-size: 11px;
  font-weight: 600;
}

.status-badge.available {
  background: rgba(16, 185, 129, 0.2);
  color: #10b981;
}

.status-badge.booked {
  background: rgba(239, 68, 68, 0.2);
  color: #ef4444;
}

.status-badge.unavailable {
  background: rgba(107, 114, 128, 0.2);
  color: #6b7280;
}

.booking-info {
  font-size: 13px;
}

.booking-info.empty {
  color: var(--text-secondary);
}

.booking-info strong {
  display: block;
  font-size: 13px;
  margin-bottom: 2px;
}

.booking-info small {
  font-size: 11px;
  color: var(--text-secondary);
}

.action-btn {
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
  transition: all 0.2s ease;
}

.action-btn.book-btn {
  background: rgba(16, 185, 129, 0.2);
  color: #10b981;
}

.action-btn.book-btn:hover {
  background: rgba(16, 185, 129, 0.3);
}

.action-btn.view-btn {
  background: rgba(59, 130, 246, 0.2);
  color: #3b82f6;
}

.action-btn.view-btn:hover {
  background: rgba(59, 130, 246, 0.3);
}

.action-btn.reschedule-btn {
  background: rgba(245, 158, 11, 0.2);
  color: #f59e0b;
}

.action-btn.reschedule-btn:hover {
  background: rgba(245, 158, 11, 0.3);
}

.bulk-actions {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 15px;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 10px;
  margin-bottom: 25px;
}

.bulk-actions p {
  margin: 0;
  font-weight: 600;
}

.time-range-selector {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 25px;
}

.time-range-selector h3 {
  margin: 0 0 15px 0;
  font-size: 16px;
  font-weight: 600;
}

.range-controls {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.time-select {
  padding: 10px 12px;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 6px;
  font-size: 14px;
  color: var(--text);
  cursor: pointer;
  min-width: 100px;
}

.time-select:focus {
  outline: none;
  border-color: var(--accent1);
}

.range-separator {
  color: var(--text-secondary);
  font-weight: 600;
  padding: 0 5px;
}

.recurring-section {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 25px;
}

.recurring-section h3 {
  margin: 0 0 15px 0;
  font-size: 16px;
  font-weight: 600;
}

.recurring-controls {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.recurring-select {
  padding: 10px 12px;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 6px;
  font-size: 14px;
  color: var(--text);
  cursor: pointer;
  max-width: 200px;
}

.recurring-options {
  display: flex;
  align-items: center;
  gap: 10px;
}

.recurring-input {
  width: 80px;
  padding: 10px 12px;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 6px;
  font-size: 14px;
  color: var(--text);
}

.recurring-input:focus {
  outline: none;
  border-color: var(--accent1);
}

.custom-recurring {
  display: flex;
  align-items: center;
  gap: 10px;
}

.upcoming-section {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 20px;
}

.upcoming-section h3 {
  margin: 0 0 15px 0;
  font-size: 16px;
  font-weight: 600;
}

.upcoming-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
}

.upcoming-card {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 15px;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.upcoming-card:hover {
  background: var(--bg-card-hover);
  transform: translateY(-2px);
}

.upcoming-date {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-width: 50px;
  padding: 8px;
  background: var(--accent1);
  border-radius: 8px;
  color: white;
}

.upcoming-date .day {
  font-size: 18px;
  font-weight: 700;
  line-height: 1;
}

.upcoming-date .month {
  font-size: 11px;
  text-transform: uppercase;
  margin-top: 2px;
}

.upcoming-info {
  flex: 1;
}

.upcoming-info .weekday {
  margin: 0;
  font-size: 13px;
  font-weight: 600;
}

.upcoming-info .slots-count {
  margin: 0;
  font-size: 12px;
  color: var(--text-secondary);
}

.book-now-btn {
  padding: 8px 16px;
  background: var(--accent1);
  color: white;
  border: none;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
}

.book-now-btn:hover {
  opacity: 0.9;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 12px;
  width: 90%;
  max-width: 500px;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-header {
  padding: 20px;
  color: white;
  border-radius: 12px 12px 0 0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.modal-header h3 {
  margin: 0;
  font-size: 18px;
}

.modal-close {
  background: rgba(255, 255, 255, 0.2);
  border: none;
  width: 32px;
  height: 32px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.modal-close:hover {
  background: rgba(255, 255, 255, 0.3);
}

.modal-body {
  padding: 20px;
}

.detail-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 15px;
}

.detail-card {
  display: flex;
  gap: 12px;
  padding: 15px;
  background: var(--bg-secondary);
  border-radius: 8px;
}

.detail-card.full-width {
  grid-column: 1 / -1;
}

.detail-icon {
  font-size: 20px;
}

.detail-content {
  display: flex;
  flex-direction: column;
}

.detail-label {
  font-size: 11px;
  color: var(--text-secondary);
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 2px;
}

.detail-value {
  font-size: 14px;
  font-weight: 600;
  color: var(--text);
}

.form-row {
  margin-bottom: 15px;
}

.form-row label {
  display: block;
  margin-bottom: 5px;
  font-weight: 600;
  color: var(--text-secondary);
  font-size: 13px;
}

.form-input {
  width: 100%;
  padding: 10px 12px;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 6px;
  font-size: 14px;
  color: var(--text);
  transition: all 0.2s ease;
}

.form-input:focus {
  outline: none;
  border-color: var(--accent1);
  box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
}

.form-input::placeholder {
  color: var(--text-secondary);
}

.form-textarea {
  min-height: 80px;
  resize: vertical;
}

.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  padding: 20px;
  border-top: 1px solid var(--border);
}

.btn {
  padding: 10px 20px;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.btn-sm {
  padding: 8px 16px;
  font-size: 13px;
}

.btn-primary {
  background: var(--accent1);
  color: white;
}

.btn-primary:hover {
  opacity: 0.9;
  transform: translateY(-1px);
}

.btn-secondary {
  background: var(--bg-secondary);
  color: var(--text);
  border: 1px solid var(--border);
}

.btn-secondary:hover {
  background: var(--bg-card-hover);
}

.btn-danger {
  background: #ef4444;
  color: white;
}

.btn-danger:hover {
  background: #dc2626;
}

.btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.nav-btn {
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 6px;
  cursor: pointer;
  font-size: 16px;
  transition: all 0.2s ease;
}

.nav-btn:hover:not(:disabled) {
  background: var(--bg-card-hover);
}

.nav-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.available-slots-preview {
  margin-top: 20px;
  padding-top: 20px;
  border-top: 1px solid var(--border);
}

.available-slots-preview h4 {
  margin: 0 0 10px 0;
  font-size: 14px;
  font-weight: 600;
}

.slot-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.slot-chip {
  padding: 8px 12px;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 20px;
  font-size: 12px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.slot-chip:hover {
  background: var(--bg-card-hover);
}

.slot-chip.selected {
  background: var(--accent1);
  color: white;
  border-color: var(--accent1);
}
</style>
