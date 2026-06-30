<template>
  <div class="booking-calendar-view">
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
          <h1 class="animate-fade-in-up">📆 Booking Calendar</h1>
          <p class="subtitle animate-fade-in-up delay-100">Interactive calendar view for all your bookings and events</p>
        </div>
        <div class="header-right animate-fade-in-up delay-200">
          <div class="view-selector">
            <button type="button" 
              @click="changeView('month')" 
              class="view-btn transition-all hover-scale"
              :class="{ active: currentView === 'month' }"
            >
              <span>📅 Month</span>
            </button>
            <button type="button" 
              @click="changeView('week')" 
              class="view-btn transition-all hover-scale"
              :class="{ active: currentView === 'week' }"
            >
              <span>📅 Week</span>
            </button>
            <button type="button" 
              @click="changeView('day')" 
              class="view-btn transition-all hover-scale"
              :class="{ active: currentView === 'day' }"
            >
              <span>📅 Day</span>
            </button>
            <button type="button" 
              @click="changeView('list')" 
              class="view-btn transition-all hover-scale"
              :class="{ active: currentView === 'list' }"
            >
              <span>📋 List</span>
            </button>
          </div>
          <button type="button" @click="goToToday" class="btn btn-secondary hover-scale hover-glow">
            <span>📍 Today</span>
          </button>
          <button type="button" @click="openCreateModal" class="btn btn-primary hover-scale hover-glow">
            <span>+ New Event</span>
          </button>
        </div>
      </div>
    </Transition>

    <!-- Calendar Navigation -->
    <Transition name="fade" appear>
      <div class="calendar-nav animate-fade-in delay-100">
        <button type="button" @click="prev" class="nav-btn hover-scale transition-all">
          <span>←</span>
        </button>
        <button type="button" @click="next" class="nav-btn hover-scale transition-all">
          <span>→</span>
        </button>
        <div class="nav-title animate-pulse-slow">
          <h2>{{ calendarTitle }}</h2>
        </div>
      </div>
    </Transition>

    <!-- Loading State -->
    <Transition name="fade">
      <div v-if="loading" class="loading-state">
        <div class="loading-spinner animate-fade-in-scale">
          <div class="spinner animate-spin"></div>
          <span class="animate-pulse">Loading calendar...</span>
        </div>
      </div>
    </Transition>

    <!-- Calendar Grid -->
    <Transition name="fade" appear>
      <div v-if="!loading" class="calendar-container">
      <!-- Month View -->
      <Transition name="view-fade" appear>
        <div v-if="currentView === 'month'" class="calendar-month-view" v-show="currentView === 'month'">
          <div class="weekdays">
            <div v-for="day in weekdays" :key="day" class="weekday animate-fade-in" :style="{ animationDelay: day === 'Sun' ? '0s' : (weekdays.indexOf(day) * 0.05) + 's' }">
              <span>{{ day }}</span>
            </div>
          </div>
          
          <div class="calendar-grid">
            <TransitionGroup name="calendar-day">
              <div v-for="(day, idx) in calendarDays" :key="idx" class="calendar-day card-hover"
                :class="{
                  'other-month': !day.inMonth,
                  'today': day.isToday,
                  'has-event': day.hasEvent,
                  'selected': selectedDate === day.date
                }"
                @click="selectDate(day)"
                :style="{ animationDelay: (idx * 0.02) + 's' }"
              >
                <div class="day-number">
                  <span>{{ day.day }}</span>
                </div>
                <Transition name="events-fade">
                  <div class="day-events" v-if="day.events && day.events.length > 0">
                    <div v-for="(event, eidx) in day.events.slice(0, 3)" :key="eidx" 
                      class="day-event animate-bounce-in"
                      :style="{ 
                        backgroundColor: event.color, 
                        borderColor: darkenColor(event.color, 20),
                        animationDelay: (eidx * 0.05) + 's'
                      }"
                      :title="event.title">
                      <span class="event-title">{{ truncate(event.title, 15) }}</span>
                    </div>
                    <Transition name="fade">
                      <div v-if="day.events.length > 3" class="more-events animate-pulse">
                        <span>+{{ day.events.length - 3 }} more</span>
                      </div>
                    </Transition>
                  </div>
                </Transition>
              </div>
            </TransitionGroup>
          </div>
        </div>
      </Transition>

      <!-- Week View -->
      <div v-if="currentView === 'week'" class="calendar-week-view">
        <div class="week-header">
          <div v-for="(day, idx) in weekDates" :key="idx" class="week-day-header">
            <span class="day-name">{{ formatDate(day, 'weekday') }}</span>
            <span class="day-date">{{ formatDate(day, 'day') }}</span>
          </div>
        </div>
        
        <div class="week-time-slots">
          <div class="time-col">
            <div v-for="(time, idx) in timeSlots" :key="idx" class="time-slot">
              <span>{{ time }}</span>
            </div>
          </div>
          
          <div v-for="(day, didx) in weekDates" :key="didx" class="day-col">
            <div v-for="(time, tidx) in timeSlots" :key="tidx" class="time-cell"
              :class="{ 'has-event': hasEvent(day, time) }"
              @click="createBookingAt(day, time)">
              <div v-for="(event, eidx) in getEventsForDayAndTime(day, time)" :key="eidx" 
                class="week-event"
                :style="{ 
                  backgroundColor: event.color, 
                  borderColor: darkenColor(event.color, 20),
                  top: calculateEventTop(event.start_time),
                  height: calculateEventHeight(event.start_time, event.end_time)
                }">
                <span class="event-title">{{ truncate(event.title, 20) }}</span>
                <span class="event-time">{{ formatTime(event.start_time) }} - {{ formatTime(event.end_time) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Day View -->
      <div v-if="currentView === 'day'" class="calendar-day-view">
        <div class="day-header">
          <h3>{{ formatDate(selectedDate || today, 'full') }}</h3>
        </div>
        
        <div class="day-time-slots">
          <div class="time-col">
            <div v-for="(time, idx) in timeSlots" :key="idx" class="time-slot">
              <span>{{ time }}</span>
            </div>
          </div>
          
          <div class="day-col">
            <div v-for="(time, tidx) in timeSlots" :key="tidx" class="time-cell"
              @click="createBookingAt(selectedDate || today, time)">
              <div v-for="(event, eidx) in getEventsForDay(selectedDate || today)" :key="eidx" 
                class="day-event"
                :style="{ 
                  backgroundColor: event.color, 
                  borderColor: darkenColor(event.color, 20),
                  top: calculateEventTop(event.start_time),
                  height: calculateEventHeight(event.start_time, event.end_time)
                }">
                <div class="event-content">
                  <span class="event-time">{{ formatTime(event.start_time) }} - {{ formatTime(event.end_time) }}</span>
                  <span class="event-title">{{ event.title }}</span>
                  <span class="event-location" v-if="event.location">📍 {{ event.location }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- List View -->
      <div v-if="currentView === 'list'" class="calendar-list-view">
        <div class="list-controls">
          <input type="text" v-model="listSearch" placeholder="Search events..." class="search-input" />
          <select v-model="listFilter" class="filter-select">
            <option value="">All Status</option>
            <option value="confirmed">Confirmed</option>
            <option value="pending">Pending</option>
            <option value="cancelled">Cancelled</option>
          </select>
        </div>
        
        <div class="event-list">
          <div v-for="(event, idx) in filteredEvents" :key="idx" class="event-list-item"
            :style="{ borderLeftColor: event.color }"
            @click="selectEvent(event)">
            <div class="event-list-date">
              <span class="date-day">{{ formatDate(event.start, 'day') }}</span>
              <span class="date-month">{{ formatDate(event.start, 'month') }}</span>
            </div>
            <div class="event-list-info">
              <h4>{{ event.title }}</h4>
              <p class="time">{{ formatTime(event.start) }} - {{ formatTime(event.end) }}</p>
              <p class="location" v-if="event.location">📍 {{ event.location }}</p>
              <span class="status-badge" :class="event.status || 'confirmed'">{{ event.status || 'confirmed' }}</span>
            </div>
          </div>
        </div>
      </div>
      </div>
    </Transition>

    <!-- Event Details Modal -->
    <div v-if="showEventModal" class="modal-overlay" @click="closeEventModal">
      <div class="modal" @click.stop>
        <div class="modal-header" :style="{ background: selectedEvent?.color || '#3b82f6' }">
          <h3 v-if="!editingEvent">{{ selectedEvent?.title }}</h3>
          <input v-else v-model="editData.title" class="edit-input" />
          <button type="button" @click="closeEventModal" class="modal-close">✕</button>
        </div>
        
        <div class="modal-body">
          <div class="modal-section" v-if="!editingEvent">
            <div class="detail-row">
              <span class="detail-label">📅 Date</span>
              <span class="detail-value">{{ formatDate(selectedEvent?.start, 'full') }}</span>
            </div>
            <div class="detail-row">
              <span class="detail-label">⏰ Time</span>
              <span class="detail-value">{{ formatTime(selectedEvent?.start) }} - {{ formatTime(selectedEvent?.end) }}</span>
            </div>
            <div class="detail-row" v-if="selectedEvent?.location">
              <span class="detail-label">📍 Location</span>
              <span class="detail-value">{{ selectedEvent?.location }}</span>
            </div>
            <div class="detail-row" v-if="selectedEvent?.description">
              <span class="detail-label">📝 Description</span>
              <span class="detail-value">{{ selectedEvent?.description }}</span>
            </div>
            <div class="detail-row">
              <span class="detail-label">👤 Organizer</span>
              <span class="detail-value">{{ selectedEvent?.organizer || 'N/A' }}</span>
            </div>
            <div class="detail-row">
              <span class="detail-label">🏷️ Status</span>
              <span class="detail-value">
                <span class="status-badge" :class="selectedEvent?.status || 'confirmed'">
                  {{ selectedEvent?.status || 'confirmed' }}
                </span>
              </span>
            </div>
          </div>

          <div class="modal-section" v-else>
            <div class="form-row">
              <label>📅 Date</label>
              <input type="date" v-model="editData.date" class="form-input" />
            </div>
            <div class="form-row">
              <label>⏰ Start Time</label>
              <input type="time" v-model="editData.start_time" class="form-input" />
            </div>
            <div class="form-row">
              <label>⏰ End Time</label>
              <input type="time" v-model="editData.end_time" class="form-input" />
            </div>
            <div class="form-row">
              <label>📍 Location</label>
              <input type="text" v-model="editData.location" class="form-input" />
            </div>
            <div class="form-row">
              <label>📝 Description</label>
              <textarea v-model="editData.description" class="form-input form-textarea"></textarea>
            </div>
            <div class="form-row">
              <label>🎨 Color</label>
              <input type="color" v-model="editData.color" class="form-input" />
            </div>
            <div class="form-row">
              <label>🏷️ Status</label>
              <select v-model="editData.status" class="form-input">
                <option value="confirmed">Confirmed</option>
                <option value="pending">Pending</option>
                <option value="cancelled">Cancelled</option>
              </select>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" v-if="!editingEvent" @click="editEvent" class="btn btn-secondary">
            <span>✏️ Edit</span>
          </button>
          <button type="button" v-if="editingEvent" @click="saveEvent" class="btn btn-primary">
            <span>💾 Save</span>
          </button>
          <button type="button" @click="deleteEvent" class="btn btn-danger">
            <span>🗑️ Delete</span>
          </button>
          <button type="button" @click="closeEventModal" class="btn btn-secondary">
            <span>Close</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Create Booking Modal -->
    <div v-if="showCreateModal" class="modal-overlay" @click="closeCreateModal">
      <div class="modal" @click.stop>
        <div class="modal-header" style="background: #3b82f6">
          <h3>Create New Booking</h3>
          <button type="button" @click="closeCreateModal" class="modal-close">✕</button>
        </div>
        
        <div class="modal-body">
          <div class="form-row">
            <label>📝 Title *</label>
            <input type="text" v-model="newBooking.title" placeholder="Event title" class="form-input" />
          </div>
          <div class="form-row">
            <label>📅 Date</label>
            <input type="date" v-model="newBooking.date" class="form-input" />
          </div>
          <div class="form-row">
            <label>⏰ Start Time</label>
            <input type="time" v-model="newBooking.start_time" class="form-input" />
          </div>
          <div class="form-row">
            <label>⏰ End Time</label>
            <input type="time" v-model="newBooking.end_time" class="form-input" />
          </div>
          <div class="form-row">
            <label>📍 Location</label>
            <input type="text" v-model="newBooking.location" placeholder="Location or online link" class="form-input" />
          </div>
          <div class="form-row">
            <label>📝 Description</label>
            <textarea v-model="newBooking.description" placeholder="Event description" class="form-input form-textarea"></textarea>
          </div>
          <div class="form-row">
            <label>🎨 Color</label>
            <input type="color" v-model="newBooking.color" class="form-input" />
          </div>
          <div class="form-row">
            <label>🏷️ Status</label>
            <select v-model="newBooking.status" class="form-input">
              <option value="confirmed">Confirmed</option>
              <option value="pending">Pending</option>
              <option value="cancelled">Cancelled</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" @click="createBooking" class="btn btn-primary" :disabled="!newBooking.title">
            <span>📅 Create Booking</span>
          </button>
          <button type="button" @click="closeCreateModal" class="btn btn-secondary">
            <span>Cancel</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Event Tooltip -->
    <div v-if="showTooltip && tooltipEvent" class="event-tooltip" 
      :style="{ top: tooltipY + 'px', left: tooltipX + 'px' }">
      <h4>{{ tooltipEvent.title }}</h4>
      <p>{{ formatTime(tooltipEvent.start) }} - {{ formatTime(tooltipEvent.end) }}</p>
      <p v-if="tooltipEvent.location">📍 {{ tooltipEvent.location }}</p>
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

// Notification system
const notification = ref({ show: false, message: '', type: 'info' })
function showNotification(message, type = 'info') {
  notification.value = { show: true, message, type }
  setTimeout(() => { notification.value.show = false }, 3000)
}

const { events, loading } = storeToRefs(bookingStore)

// Calendar state
const currentView = ref('month')
const currentDate = ref(new Date())
const selectedDate = ref('')
const showEventModal = ref(false)
const showCreateModal = ref(false)
const editingEvent = ref(false)
const selectedEvent = ref(null)
const showTooltip = ref(false)
const tooltipEvent = ref(null)
const tooltipX = ref(0)
const tooltipY = ref(0)
const listSearch = ref('')
const listFilter = ref('')

// New booking form
const newBooking = ref({
  title: '',
  date: new Date().toISOString().split('T')[0],
  start_time: '10:00',
  end_time: '11:00',
  location: '',
  description: '',
  color: '#3b82f6',
  status: 'confirmed'
})

// Edit form
const editData = ref({})

// Calendar configuration
const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']
const timeSlots = ref([
  '00:00', '01:00', '02:00', '03:00', '04:00', '05:00', '06:00', '07:00', '08:00', 
  '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00',
  '18:00', '19:00', '20:00', '21:00', '22:00', '23:00'
])

const today = computed(() => new Date().toISOString().split('T')[0])

// Computed properties
const calendarTitle = computed(() => {
  const date = currentDate.value
  if (currentView.value === 'month') {
    return date.toLocaleString('default', { month: 'long', year: 'numeric' })
  } else if (currentView.value === 'week') {
    const weekStart = new Date(date)
    weekStart.setDate(weekStart.getDate() - weekStart.getDay())
    const weekEnd = new Date(weekStart)
    weekEnd.setDate(weekEnd.getDate() + 6)
    return `${weekStart.toLocaleDateString()} - ${weekEnd.toLocaleDateString()}`
  } else if (currentView.value === 'day') {
    return date.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' })
  }
  return ''
})

const calendarDays = computed(() => {
  const year = currentDate.value.getFullYear()
  const month = currentDate.value.getMonth()
  const days = []
  
  // Get first day of month
  const firstDay = new Date(year, month, 1)
  const startDay = firstDay.getDay()
  
  // Get last day of month
  const lastDay = new Date(year, month + 1, 0)
  const daysInMonth = lastDay.getDate()
  
  // Add days from previous month
  const prevMonthLastDay = new Date(year, month, 0).getDate()
  for (let i = startDay - 1; i >= 0; i--) {
    const day = prevMonthLastDay - i
    days.push({
      day,
      date: new Date(year, month - 1, day).toISOString().split('T')[0],
      inMonth: false,
      isToday: false,
      hasEvent: false,
      events: []
    })
  }
  
  // Add days from current month
  for (let day = 1; day <= daysInMonth; day++) {
    const dateStr = new Date(year, month, day).toISOString().split('T')[0]
    const isToday = dateStr === today.value
    const dayEvents = events.value.filter(e => {
      const startDate = e.start.split('T')[0]
      const endDate = e.end ? e.end.split('T')[0] : startDate
      return dateStr >= startDate && dateStr <= endDate
    })
    
    days.push({
      day,
      date: dateStr,
      inMonth: true,
      isToday,
      hasEvent: dayEvents.length > 0,
      events: dayEvents
    })
  }
  
  // Add days from next month
  const remainingDays = 42 - days.length
  for (let day = 1; day <= remainingDays; day++) {
    days.push({
      day,
      date: new Date(year, month + 1, day).toISOString().split('T')[0],
      inMonth: false,
      isToday: false,
      hasEvent: false,
      events: []
    })
  }
  
  return days
})

const weekDates = computed(() => {
  const date = new Date(currentDate.value)
  const weekStart = new Date(date)
  weekStart.setDate(weekStart.getDate() - weekStart.getDay())
  
  const dates = []
  for (let i = 0; i < 7; i++) {
    const day = new Date(weekStart)
    day.setDate(weekStart.getDate() + i)
    dates.push(day.toISOString().split('T')[0])
  }
  return dates
})

const filteredEvents = computed(() => {
  let filtered = [...events.value]
  
  if (listSearch.value) {
    const search = listSearch.value.toLowerCase()
    filtered = filtered.filter(e => 
      e.title.toLowerCase().includes(search) ||
      (e.location && e.location.toLowerCase().includes(search))
    )
  }
  
  if (listFilter.value) {
    filtered = filtered.filter(e => e.status === listFilter.value)
  }
  
  return filtered.sort((a, b) => new Date(a.start) - new Date(b.start))
})

// Theme colors
const themeColors = computed(() => themeStore.currentTheme.colors)

// Methods
const changeView = (view) => {
  currentView.value = view
}

const goToToday = () => {
  currentDate.value = new Date()
  selectedDate.value = today.value
}

const prev = () => {
  if (currentView.value === 'month') {
    currentDate.value.setMonth(currentDate.value.getMonth() - 1)
  } else if (currentView.value === 'week') {
    currentDate.value.setDate(currentDate.value.getDate() - 7)
  } else if (currentView.value === 'day') {
    currentDate.value.setDate(currentDate.value.getDate() - 1)
  }
}

const next = () => {
  if (currentView.value === 'month') {
    currentDate.value.setMonth(currentDate.value.getMonth() + 1)
  } else if (currentView.value === 'week') {
    currentDate.value.setDate(currentDate.value.getDate() + 7)
  } else if (currentView.value === 'day') {
    currentDate.value.setDate(currentDate.value.getDate() + 1)
  }
}

const selectDate = (day) => {
  if (!day.inMonth) return
  selectedDate.value = day.date
  if (currentView.value === 'month') {
    changeView('day')
  }
}

const formatDate = (dateStr, type = 'full') => {
  if (!dateStr) return ''
  const date = new Date(dateStr)
  
  switch (type) {
    case 'weekday':
      return date.toLocaleDateString('en-US', { weekday: 'short' })
    case 'day':
      return date.getDate()
    case 'month':
      return date.toLocaleDateString('en-US', { month: 'short' })
    case 'full':
    default:
      return date.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' })
  }
}

const formatTime = (timeStr) => {
  if (!timeStr) return ''
  const time = new Date(timeStr)
  return time.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
}

const formatTimeRange = (start, end) => {
  return `${formatTime(start)} - ${formatTime(end)}`
}

const truncate = (str, length) => {
  if (!str) return ''
  if (str.length <= length) return str
  return str.substring(0, length) + '...'
}

const darkenColor = (color, amount) => {
  // Simple color darkening - for demo purposes
  return color
}

const hasEvent = (dateStr, time) => {
  return events.value.some(e => {
    const eventDate = e.start.split('T')[0]
    const eventTime = e.start.split('T')[1]?.split(':')[0] || '00'
    return eventDate === dateStr && eventTime === time.split(':')[0]
  })
}

const getEventsForDay = (dateStr) => {
  return events.value.filter(e => {
    const startDate = e.start.split('T')[0]
    const endDate = e.end ? e.end.split('T')[0] : startDate
    return dateStr >= startDate && dateStr <= endDate
  })
}

const getEventsForDayAndTime = (dateStr, time) => {
  return events.value.filter(e => {
    const startDate = e.start.split('T')[0]
    const startTime = e.start.split('T')[1]
    return startDate === dateStr && startTime >= time && startTime < addHours(time, 1)
  })
}

const addHours = (time, hours) => {
  const [h, m] = time.split(':')
  const total = parseInt(h) + hours
  return `${String(total).padStart(2, '0')}:${m}`
}

const calculateEventTop = (startTime) => {
  const [hours] = startTime.split('T')[1]?.split(':') || ['0']
  return `${parseInt(hours) * 40}px`
}

const calculateEventHeight = (startTime, endTime) => {
  const startHour = parseInt(startTime.split('T')[1]?.split(':')[0] || '0')
  const endHour = parseInt(endTime.split('T')[1]?.split(':')[0] || '1')
  const duration = Math.max(1, endHour - startHour)
  return `${duration * 40}px`
}

const openCreateModal = () => {
  showCreateModal.value = true
  newBooking.value = {
    title: '',
    date: selectedDate.value || today.value,
    start_time: '10:00',
    end_time: '11:00',
    location: '',
    description: '',
    color: '#3b82f6',
    status: 'confirmed'
  }
}

const closeCreateModal = () => {
  showCreateModal.value = false
}

const createBookingAt = (date, time) => {
  selectedDate.value = date
  newBooking.value = {
    title: '',
    date: date,
    start_time: time,
    end_time: addHours(time, 1),
    location: '',
    description: '',
    color: '#3b82f6',
    status: 'confirmed'
  }
  showCreateModal.value = true
}

const createBooking = async () => {
  if (!newBooking.value.title) return
  
  try {
    const startDateTime = `${newBooking.value.date}T${newBooking.value.start_time}:00`
    const endDateTime = `${newBooking.value.date}T${newBooking.value.end_time}:00`
    
    await bookingStore.createBooking({
      title: newBooking.value.title,
      start_time: startDateTime,
      end_time: endDateTime,
      date: newBooking.value.date,
      location: newBooking.value.location,
      description: newBooking.value.description,
      color: newBooking.value.color,
      status: newBooking.value.status
    })
    
    closeCreateModal()
    await bookingStore.fetchCalendar(currentView.value)
  } catch (error) {
    console.error('Failed to create booking:', error)
    showNotification('Failed to create booking. Please try again.', 'error')
  }
}

const selectEvent = (event) => {
  selectedEvent.value = event
  showEventModal.value = true
  editingEvent.value = false
}

const editEvent = () => {
  editingEvent.value = true
  editData.value = {
    ...selectedEvent.value,
    start: selectedEvent.value.start,
    end: selectedEvent.value.end
  }
}

const saveEvent = async () => {
  try {
    await bookingStore.rescheduleBooking(
      selectedEvent.value.id,
      editData.value.start,
      editData.value.end
    )
    
    editingEvent.value = false
    showEventModal.value = false
    await bookingStore.fetchCalendar(currentView.value)
  } catch (error) {
    console.error('Failed to save event:', error)
    showNotification('Failed to save event. Please try again.', 'error')
  }
}

const deleteEvent = async () => {
  if (!confirm('Are you sure you want to delete this event?')) return
  
  try {
    await bookingStore.cancelBooking(selectedEvent.value.id)
    
    showEventModal.value = false
    await bookingStore.fetchCalendar(currentView.value)
  } catch (error) {
    console.error('Failed to delete event:', error)
    showNotification('Failed to delete event. Please try again.', 'error')
  }
}

const closeEventModal = () => {
  showEventModal.value = false
  selectedEvent.value = null
  editingEvent.value = false
}

const showEventTooltip = (event, x, y) => {
  tooltipEvent.value = event
  tooltipX.value = x + 10
  tooltipY.value = y + 10
  showTooltip.value = true
}

const hideEventTooltip = () => {
  showTooltip.value = false
}

// Fetch data on mount
onMounted(async () => {
  await bookingStore.fetchCalendar(currentView.value)
})

// Watch view changes
watch(currentView, async (newView) => {
  await bookingStore.fetchCalendar(newView)
})

// Watch date changes
watch(currentDate, async () => {
  if (currentView.value !== 'month') {
    await bookingStore.fetchCalendar(currentView.value)
  }
})
</script>

<style scoped>
.booking-calendar-view {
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

/* View fade transition */
.view-fade-enter-active,
.view-fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}
.view-fade-enter-from,
.view-fade-leave-to {
  opacity: 0;
  transform: translateY(10px);
}

/* Calendar day transitions */
.calendar-day-move,
.calendar-day-enter-active,
.calendar-day-leave-active {
  transition: all 0.5s ease;
}
.calendar-day-enter-from,
.calendar-day-leave-to {
  opacity: 0;
  transform: translateY(20px);
}
.calendar-day-leave-active {
  position: absolute;
}

/* Events fade */
.events-fade-enter-active,
.events-fade-leave-active {
  transition: all 0.3s ease;
}
.events-fade-enter-from,
.events-fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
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
}

.view-selector {
  display: flex;
  gap: 5px;
}

.view-btn {
  padding: 8px 16px;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.2s ease;
  font-size: 13px;
}

.view-btn:hover {
  background: var(--bg-card-hover);
}

.view-btn.active {
  background: var(--accent1);
  color: white;
  border-color: var(--accent1);
}

.calendar-nav {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 20px;
}

.nav-btn {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 8px;
  cursor: pointer;
  font-size: 20px;
  transition: all 0.2s ease;
}

.nav-btn:hover {
  background: var(--bg-card-hover);
}

.nav-title h2 {
  margin: 0;
  font-size: 18px;
  font-weight: 600;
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

.calendar-container {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 12px;
  overflow: hidden;
}

.calendar-month-view {
  padding: 20px;
}

.weekdays {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 5px;
  margin-bottom: 10px;
}

.weekday {
  text-align: center;
  padding: 10px;
  font-weight: 600;
  font-size: 12px;
  color: var(--text-secondary);
  text-transform: uppercase;
}

.calendar-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 5px;
}

.calendar-day {
  aspect-ratio: 1;
  min-height: 100px;
  padding: 8px;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease;
  position: relative;
  overflow: hidden;
}

.calendar-day:hover {
  background: var(--bg-card-hover);
}

.calendar-day.other-month {
  opacity: 0.5;
}

.calendar-day.today {
  border-color: var(--accent1);
  background: rgba(59, 130, 246, 0.1);
}

.calendar-day.has-event {
  background: rgba(59, 130, 246, 0.05);
}

.calendar-day.selected {
  background: var(--accent1);
  color: white;
}

.day-number {
  text-align: right;
  font-weight: 600;
  margin-bottom: 4px;
}

.day-events {
  display: flex;
  flex-direction: column;
  gap: 2px;
  margin-top: 4px;
}

.day-event {
  padding: 2px 4px;
  border-radius: 4px;
  font-size: 10px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  cursor: pointer;
  transition: all 0.2s ease;
}

.day-event:hover {
  opacity: 0.8;
}

.event-title {
  font-size: 10px;
  font-weight: 500;
}

.more-events {
  padding: 2px 4px;
  background: var(--bg-card-hover);
  border-radius: 4px;
  font-size: 10px;
  color: var(--text-secondary);
  text-align: center;
  cursor: pointer;
}

.more-events:hover {
  background: var(--border);
}

.calendar-week-view,
.calendar-day-view {
  padding: 20px;
}

.week-header {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 5px;
  margin-bottom: 10px;
}

.week-day-header {
  text-align: center;
  padding: 10px;
  background: var(--bg-secondary);
  border-radius: 6px;
}

.day-name {
  display: block;
  font-size: 11px;
  color: var(--text-secondary);
  margin-bottom: 2px;
}

.day-date {
  display: block;
  font-size: 14px;
  font-weight: 600;
}

.week-time-slots,
.day-time-slots {
  display: grid;
  grid-template-columns: 60px repeat(7, 1fr);
  gap: 5px;
  border-top: 1px solid var(--border);
  border-left: 1px solid var(--border);
}

.time-col {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.time-slot {
  padding: 8px;
  text-align: right;
  font-size: 11px;
  color: var(--text-secondary);
  border-right: 1px solid var(--border);
  border-bottom: 1px solid var(--border);
}

.day-col {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.time-cell {
  min-height: 40px;
  padding: 4px;
  border-right: 1px solid var(--border);
  border-bottom: 1px solid var(--border);
  position: relative;
  cursor: pointer;
  transition: all 0.2s ease;
}

.time-cell:hover {
  background: var(--bg-card-hover);
}

.time-cell.has-event {
  background: rgba(59, 130, 246, 0.05);
}

.week-event,
.day-event {
  position: absolute;
  left: 4px;
  right: 4px;
  padding: 4px 8px;
  background: var(--accent1);
  border-radius: 4px;
  font-size: 11px;
  color: white;
  cursor: pointer;
  transition: all 0.2s ease;
  z-index: 10;
}

.week-event:hover,
.day-event:hover {
  opacity: 0.9;
  transform: scale(1.02);
}

.event-time {
  display: block;
  font-size: 10px;
  opacity: 0.8;
  margin-top: 2px;
}

.event-location {
  display: block;
  font-size: 10px;
  opacity: 0.8;
  margin-top: 2px;
}

.event-content {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.calendar-list-view {
  padding: 20px;
}

.list-controls {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}

.search-input {
  flex: 1;
  padding: 10px 15px;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 8px;
  font-size: 14px;
  color: var(--text);
}

.search-input::placeholder {
  color: var(--text-secondary);
}

.search-input:focus {
  outline: none;
  border-color: var(--accent1);
}

.filter-select {
  padding: 10px 15px;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 8px;
  font-size: 14px;
  color: var(--text);
  cursor: pointer;
}

.event-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.event-list-item {
  display: flex;
  gap: 15px;
  padding: 15px;
  background: var(--bg-secondary);
  border-left: 4px solid var(--accent1);
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.event-list-item:hover {
  background: var(--bg-card-hover);
  transform: translateX(2px);
}

.event-list-date {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-width: 50px;
  padding: 5px;
  background: rgba(59, 130, 246, 0.1);
  border-radius: 6px;
}

.date-day {
  font-size: 20px;
  font-weight: 700;
  line-height: 1;
}

.date-month {
  font-size: 11px;
  color: var(--text-secondary);
  text-transform: uppercase;
  margin-top: 2px;
}

.event-list-info {
  flex: 1;
}

.event-list-info h4 {
  margin: 0 0 5px 0;
  font-size: 15px;
}

.event-list-info .time {
  margin: 0 0 5px 0;
  font-size: 13px;
  color: var(--text-secondary);
}

.event-list-info .location {
  margin: 0 0 5px 0;
  font-size: 12px;
  color: var(--text-secondary);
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

.modal-section {
  margin-bottom: 20px;
}

.detail-row {
  display: flex;
  justify-content: space-between;
  padding: 12px 0;
  border-bottom: 1px solid var(--border);
}

.detail-row:last-child {
  border-bottom: none;
}

.detail-label {
  font-weight: 600;
  color: var(--text-secondary);
}

.detail-value {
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

.event-tooltip {
  position: fixed;
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: 8px;
  padding: 12px;
  font-size: 13px;
  box-shadow: var(--shadow);
  z-index: 1001;
  max-width: 250px;
}

.event-tooltip h4 {
  margin: 0 0 5px 0;
  font-size: 14px;
}

.event-tooltip p {
  margin: 0 0 5px 0;
  color: var(--text-secondary);
  font-size: 12px;
}

.status-badge {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 12px;
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
}

.status-badge.confirmed {
  background: rgba(16, 185, 129, 0.2);
  color: #10b981;
}

.status-badge.pending {
  background: rgba(245, 158, 11, 0.2);
  color: #f59e0b;
}

.status-badge.cancelled {
  background: rgba(239, 68, 68, 0.2);
  color: #ef4444;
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
</style>
