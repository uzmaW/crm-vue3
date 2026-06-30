<template>
  <div class="booking-view">
    <!-- Header -->
    <div class="page-header">
      <div class="header-left">
        <h1>📅 Booking Management</h1>
        <p class="subtitle">Manage your appointments, meetings, and events</p>
      </div>
      <div class="header-right">
        <div class="view-tabs">
          <router-link to="/booking" class="tab-btn" :class="{ active: currentRoute === 'list' }">
            📋 List
          </router-link>
          <router-link to="/booking/calendar" class="tab-btn" :class="{ active: currentRoute === 'calendar' }">
            📆 Calendar
          </router-link>
          <router-link to="/booking/schedule" class="tab-btn" :class="{ active: currentRoute === 'schedule' }">
            ⏰ Schedule
          </router-link>
        </div>
        <button type="button" @click="openCreateModal" class="btn btn-primary">
          <span>+ New Booking</span>
        </button>
      </div>
    </div>

    <!-- Stats Overview -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon" style="background: #3b82f620; color: #3b82f6">📅</div>
        <div class="stat-content">
          <span class="stat-value">{{ stats.total }}</span>
          <span class="stat-label">Total Bookings</span>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background: #10b98120; color: #10b981">✅</div>
        <div class="stat-content">
          <span class="stat-value">{{ stats.confirmed }}</span>
          <span class="stat-label">Confirmed</span>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background: #f59e0b20; color: #f59e0b">⏳</div>
        <div class="stat-content">
          <span class="stat-value">{{ stats.pending }}</span>
          <span class="stat-label">Pending</span>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background: #ef444420; color: #ef4444">❌</div>
        <div class="stat-content">
          <span class="stat-value">{{ stats.cancelled }}</span>
          <span class="stat-label">Cancelled</span>
        </div>
      </div>
    </div>

    <!-- Upcoming Bookings -->
    <div class="section">
      <h2>⏰ Upcoming Bookings</h2>
      <div class="upcoming-grid">
        <div v-for="(booking, idx) in upcomingBookings" :key="idx" class="upcoming-card" :style="{ borderLeftColor: booking.color }">
          <div class="upcoming-date">
            <span class="day">{{ formatDate(booking.start_time, 'day') }}</span>
            <span class="month">{{ formatDate(booking.start_time, 'month') }}</span>
          </div>
          <div class="upcoming-info">
            <h4>{{ booking.title }}</h4>
            <p class="time">{{ formatTimeRange(booking.start_time, booking.end_time) }}</p>
            <p class="location">{{ booking.location }}</p>
          </div>
          <div class="upcoming-actions">
            <span class="status-badge" :class="booking.status">{{ booking.status }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Booking List -->
    <div class="section">
      <h2>📋 All Bookings</h2>
      <div class="toolbar">
        <div class="search-box">
          <span>🔍</span>
          <input 
            type="text" 
            v-model="searchQuery" 
            placeholder="Search bookings..." 
            @input="debounceSearch"
          />
          <button type="button" v-if="searchQuery" @click="clearSearch" class="btn btn-sm">✕</button>
        </div>
        <div class="filter-select">
          <select v-model="selectedStatus" @change="filterByStatus">
            <option value="">All Status</option>
            <option value="confirmed">Confirmed</option>
            <option value="pending">Pending</option>
            <option value="cancelled">Cancelled</option>
          </select>
        </div>
      </div>

      <div class="table-container">
        <table class="booking-table">
          <thead>
            <tr>
              <th>Title</th>
              <th>Date & Time</th>
              <th>Organizer</th>
              <th>Location</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="6" class="loading-cell">
                <div class="spinner"></div>
                <span>Loading bookings...</span>
              </td>
            </tr>
            <tr v-else-if="filteredBookings.length === 0">
              <td colspan="6" class="empty-cell">No bookings found</td>
            </tr>
            <tr v-for="(booking, idx) in filteredBookings" :key="idx" :class="{ 'cancelled': booking.status === 'cancelled' }">
              <td>
                <strong>{{ booking.title }}</strong>
                <p v-if="booking.description" class="description">{{ truncate(booking.description, 50) }}</p>
              </td>
              <td>{{ formatDateTimeRange(booking.start_time, booking.end_time) }}</td>
              <td>{{ booking.organizer }}</td>
              <td>{{ booking.location }}</td>
              <td>
                <span class="status-badge" :class="booking.status">{{ booking.status }}</span>
              </td>
              <td>
                <button type="button" @click="viewBooking(booking)" class="btn btn-sm" title="View">
                  👁️
                </button>
                <button type="button" @click="editBooking(booking)" class="btn btn-sm btn-secondary" title="Edit">
                  ✏️
                </button>
                <button type="button" @click="rescheduleBooking(booking)" class="btn btn-sm btn-secondary" title="Reschedule">
                  📅
                </button>
                <button type="button" @click="confirmCancel(booking)" class="btn btn-sm btn-danger" title="Cancel">
                  ✕
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="pagination" v-if="totalPages > 1">
        <button type="button" @click="prevPage" :disabled="currentPage === 1" class="btn btn-sm">← Previous</button>
        <span>Page {{ currentPage }} of {{ totalPages }} ({{ totalItems }} items)</span>
        <button type="button" @click="nextPage" :disabled="currentPage >= totalPages" class="btn btn-sm">Next →</button>
      </div>
    </div>

    <!-- Create/Edit Booking Modal -->
    <div class="modal-overlay" v-if="showBookingModal" @click="closeModal">
      <div class="booking-modal" @click.stop>
        <div class="modal-header">
          <h2>{{ isEditing ? 'Edit Booking' : 'Create New Booking' }}</h2>
          <button type="button" @click="closeModal" class="close-btn">✕</button>
        </div>
        <form @submit.prevent="submitBooking">
          <div class="modal-body">
            <div class="form-grid">
              <div class="form-group">
                <label for="title">Title *</label>
                <input 
                  type="text" 
                  id="title" 
                  v-model="bookingForm.title" 
                  placeholder="Meeting title..."
                  required
                />
              </div>
              <div class="form-group">
                <label for="organizer">Organizer *</label>
                <input 
                  type="text" 
                  id="organizer" 
                  v-model="bookingForm.organizer" 
                  placeholder="Who is organizing?"
                  required
                />
              </div>
              <div class="form-group">
                <label for="start_time">Start Date & Time *</label>
                <input 
                  type="datetime-local" 
                  id="start_time" 
                  v-model="bookingForm.start_time" 
                  required
                />
              </div>
              <div class="form-group">
                <label for="end_time">End Date & Time *</label>
                <input 
                  type="datetime-local" 
                  id="end_time" 
                  v-model="bookingForm.end_time" 
                  required
                />
              </div>
              <div class="form-group full-width">
                <label for="location">Location</label>
                <input 
                  type="text" 
                  id="location" 
                  v-model="bookingForm.location" 
                  placeholder="Where is it happening?"
                />
              </div>
              <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea 
                  id="description" 
                  v-model="bookingForm.description" 
                  placeholder="Add details about this booking..."
                  rows="3"
                ></textarea>
              </div>
              <div class="form-group">
                <label for="color">Color</label>
                <input type="color" id="color" v-model="bookingForm.color" />
              </div>
              <div class="form-group">
                <label for="status">Status</label>
                <select id="status" v-model="bookingForm.status">
                  <option value="confirmed">Confirmed</option>
                  <option value="pending">Pending</option>
                  <option value="cancelled">Cancelled</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" @click="closeModal" class="btn btn-secondary">
              Cancel
            </button>
            <button type="submit" class="btn btn-primary" :disabled="submitting">
              <span v-if="submitting">Saving...</span>
              <span v-else>{{ isEditing ? 'Save Changes' : 'Create Booking' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Booking Details Modal -->
    <div class="modal-overlay" v-if="showDetailsModal" @click="closeDetailsModal">
      <div class="details-modal" @click.stop>
        <div class="modal-header">
          <h2>{{ selectedBooking?.title }}</h2>
          <button type="button" @click="closeDetailsModal" class="close-btn">✕</button>
        </div>
        <div class="modal-body">
          <div class="details-grid">
            <div class="detail-item">
              <span class="detail-label">Date</span>
              <span class="detail-value">{{ formatDate(selectedBooking?.start_time) }}</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Time</span>
              <span class="detail-value">{{ formatTimeRange(selectedBooking?.start_time, selectedBooking?.end_time) }}</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Duration</span>
              <span class="detail-value">{{ calculateDuration(selectedBooking?.start_time, selectedBooking?.end_time) }}</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Organizer</span>
              <span class="detail-value">{{ selectedBooking?.organizer }}</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Location</span>
              <span class="detail-value">{{ selectedBooking?.location }}</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Status</span>
              <span class="detail-value">
                <span class="status-badge" :class="selectedBooking?.status">{{ selectedBooking?.status }}</span>
              </span>
            </div>
          </div>
          <div class="details-description" v-if="selectedBooking?.description">
            <h4>Description</h4>
            <p>{{ selectedBooking.description }}</p>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" @click="closeDetailsModal" class="btn btn-secondary">Close</button>
          <button type="button" @click="editBooking(selectedBooking)" class="btn btn-primary">Edit</button>
        </div>
      </div>
    </div>

    <!-- Reschedule Modal -->
    <div class="modal-overlay" v-if="showRescheduleModal" @click="closeRescheduleModal">
      <div class="reschedule-modal" @click.stop>
        <div class="modal-header">
          <h2>Reschedule Booking: {{ reschedulingBooking?.title }}</h2>
          <button type="button" @click="closeRescheduleModal" class="close-btn">✕</button>
        </div>
        <form @submit.prevent="submitReschedule">
          <div class="modal-body">
            <div class="form-group">
              <label for="reschedule_start">New Start Date & Time</label>
              <input 
                type="datetime-local" 
                id="reschedule_start" 
                v-model="rescheduleForm.start_time"
                required
              />
            </div>
            <div class="form-group">
              <label for="reschedule_end">New End Date & Time</label>
              <input 
                type="datetime-local" 
                id="reschedule_end" 
                v-model="rescheduleForm.end_time"
                required
              />
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" @click="closeRescheduleModal" class="btn btn-secondary">
              Cancel
            </button>
            <button type="submit" class="btn btn-primary" :disabled="submitting">
              <span v-if="submitting">Updating...</span>
              <span v-else>Save Changes</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal-overlay" v-if="showConfirmModal" @click="cancelConfirm">
      <div class="confirm-modal" @click.stop>
        <div class="modal-header">
          <h2>Confirm Action</h2>
          <button type="button" @click="cancelConfirm" class="close-btn">✕</button>
        </div>
        <div class="modal-body">
          <p>{{ confirmMessage }}</p>
        </div>
        <div class="modal-footer">
          <button type="button" @click="cancelConfirm" class="btn btn-secondary">Cancel</button>
          <button type="button" @click="confirmAction" class="btn btn-danger" :disabled="submitting">
            <span v-if="submitting">Processing...</span>
            <span v-else>Confirm</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Toast Messages -->
    <div class="toast" v-if="showToast" :class="toastType">
      <span>{{ toastMessage }}</span>
      <button type="button" @click="hideToast" class="toast-close">✕</button>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" v-if="loading">
      <div class="loading-content">
        <div class="spinner"></div>
        <span>Loading...</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useBookingStore } from '../stores/booking'

const route = useRoute()
const router = useRouter()
const bookingStore = useBookingStore()

// State
const loading = ref(true)
const searchQuery = ref('')
const selectedStatus = ref('')
const currentPage = ref(1)
const itemsPerPage = ref(10)
const showBookingModal = ref(false)
const showDetailsModal = ref(false)
const showRescheduleModal = ref(false)
const showConfirmModal = ref(false)
const isEditing = ref(false)
const submitting = ref(false)
const showToast = ref(false)
const toastMessage = ref('')
const toastType = ref('success')

const bookingForm = ref({
  id: null,
  title: '',
  start_time: '',
  end_time: '',
  date: '',
  organizer: '',
  location: '',
  description: '',
  status: 'confirmed',
  color: '#3b82f6'
})

const rescheduleForm = ref({
  start_time: '',
  end_time: ''
})

const selectedBooking = ref(null)
const reschedulingBooking = ref(null)
const confirmActionFn = ref(null)
const confirmMessage = ref('')

// Computed
const currentRoute = computed(() => {
  const path = route.path
  if (path.includes('/calendar')) return 'calendar'
  if (path.includes('/schedule')) return 'schedule'
  return 'list'
})

const bookings = computed(() => bookingStore.bookings)
const stats = computed(() => bookingStore.getBookingStats)

const filteredBookings = computed(() => {
  let result = [...bookings.value]
  
  // Apply search
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    result = result.filter(b => 
      b.title.toLowerCase().includes(query) ||
      b.description?.toLowerCase().includes(query) ||
      b.location.toLowerCase().includes(query) ||
      b.organizer.toLowerCase().includes(query)
    )
  }
  
  // Apply status filter
  if (selectedStatus.value) {
    result = result.filter(b => b.status === selectedStatus.value)
  }
  
  return result
})

const upcomingBookings = computed(() => bookingStore.getUpcomingBookings)

const totalItems = computed(() => filteredBookings.value.length)
const totalPages = computed(() => Math.ceil(totalItems.value / itemsPerPage.value))
const paginatedBookings = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value
  return filteredBookings.value.slice(start, end)
})

// Methods
const formatDate = (dateStr, part = null) => {
  if (!dateStr) return ''
  const date = new Date(dateStr)
  
  if (part === 'day') {
    return date.getDate()
  }
  
  if (part === 'month') {
    return date.toLocaleString('default', { month: 'short' })
  }
  
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

const formatTime = (dateStr) => {
  if (!dateStr) return ''
  const date = new Date(dateStr)
  return date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
}

const formatTimeRange = (startStr, endStr) => {
  if (!startStr || !endStr) return ''
  const start = new Date(startStr)
  const end = new Date(endStr)
  return `${formatTime(startStr)} - ${formatTime(endStr)}`
}

const formatDateTimeRange = (startStr, endStr) => {
  if (!startStr || !endStr) return ''
  const start = new Date(startStr)
  const end = new Date(endStr)
  
  const sameDay = start.toDateString() === end.toDateString()
  
  if (sameDay) {
    return `${formatDate(startStr)}, ${formatTimeRange(startStr, endStr)}`
  }
  return `${formatDate(startStr)} ${formatTime(startStr)} - ${formatDate(endStr)} ${formatTime(endStr)}`
}

const calculateDuration = (startStr, endStr) => {
  if (!startStr || !endStr) return ''
  const start = new Date(startStr)
  const end = new Date(endStr)
  const diffMs = end - start
  
  const hours = Math.floor(diffMs / (1000 * 60 * 60))
  const minutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60))
  
  if (hours > 0) {
    return `${hours}h ${minutes}m`
  }
  return `${minutes}m`
}

const truncate = (str, length) => {
  if (!str) return ''
  if (str.length <= length) return str
  return str.substring(0, length) + '...'
}

const debounceSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    currentPage.value = 1
  }, 300)
}

const clearSearch = () => {
  searchQuery.value = ''
  currentPage.value = 1
}

const filterByStatus = () => {
  currentPage.value = 1
}

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--
  }
}

const nextPage = () => {
  if (currentPage.value < totalPages.value) {
    currentPage.value++
  }
}

const openCreateModal = () => {
  isEditing.value = false
  bookingForm.value = {
    title: '',
    start_time: '',
    end_time: '',
    date: '',
    organizer: '',
    location: '',
    description: '',
    status: 'confirmed',
    color: '#3b82f6'
  }
  showBookingModal.value = true
}

const closeModal = () => {
  showBookingModal.value = false
  isEditing.value = false
  bookingForm.value = {
    title: '',
    start_time: '',
    end_time: '',
    date: '',
    organizer: '',
    location: '',
    description: '',
    status: 'confirmed',
    color: '#3b82f6'
  }
}

const viewBooking = (booking) => {
  selectedBooking.value = booking
  showDetailsModal.value = true
}

const closeDetailsModal = () => {
  showDetailsModal.value = false
  selectedBooking.value = null
}

const editBooking = (booking) => {
  closeDetailsModal()
  closeRescheduleModal()
  
  isEditing.value = true
  bookingForm.value = {
    ...booking,
    id: booking.id
  }
  showBookingModal.value = true
}

const rescheduleBooking = (booking) => {
  reschedulingBooking.value = booking
  rescheduleForm.value = {
    start_time: booking.start_time,
    end_time: booking.end_time
  }
  showRescheduleModal.value = true
}

const closeRescheduleModal = () => {
  showRescheduleModal.value = false
  reschedulingBooking.value = null
  rescheduleForm.value = {
    start_time: '',
    end_time: ''
  }
}

const confirmCancel = (booking) => {
  selectedBooking.value = booking
  confirmMessage.value = `Are you sure you want to cancel the booking "${booking.title}"? This action cannot be undone.`
  confirmActionFn.value = async () => {
    try {
      submitting.value = true
      await bookingStore.cancelBooking(booking.id)
      showToastMessage(`Booking "${booking.title}" cancelled successfully`, 'success')
      await refresh()
    } catch (err) {
      showToastMessage(err.message || 'Failed to cancel booking', 'error')
    } finally {
      submitting.value = false
      cancelConfirm()
    }
  }
  showConfirmModal.value = true
}

const cancelConfirm = () => {
  showConfirmModal.value = false
  confirmActionFn.value = null
  confirmMessage.value = ''
  selectedBooking.value = null
}

const confirmAction = () => {
  if (confirmActionFn.value) {
    confirmActionFn.value()
  }
}

const submitBooking = async () => {
  submitting.value = true
  
  try {
    const formData = { ...bookingForm.value }
    
    // Ensure date is set
    if (formData.start_time) {
      formData.date = formData.start_time.split('T')[0]
    }
    
    if (isEditing.value) {
      // Update existing booking
      await bookingStore.rescheduleBooking(formData.id, formData.start_time, formData.end_time)
      showToastMessage(`Booking "${formData.title}" updated successfully`, 'success')
      
      // Update local booking
      const index = bookings.value.findIndex(b => b.id === formData.id)
      if (index !== -1) {
        bookings.value[index] = formData
      }
    } else {
      // Create new booking
      const newBooking = await bookingStore.createBooking(formData)
      showToastMessage(`Booking "${newBooking.title}" created successfully`, 'success')
      
      // Add to local bookings
      bookings.value.push(newBooking)
    }
    
    closeModal()
    await refresh()
  } catch (err) {
    showToastMessage(err.message || 'Failed to save booking', 'error')
  } finally {
    submitting.value = false
  }
}

const submitReschedule = async () => {
  submitting.value = true
  
  try {
    if (reschedulingBooking.value) {
      await bookingStore.rescheduleBooking(
        reschedulingBooking.value.id,
        rescheduleForm.value.start_time,
        rescheduleForm.value.end_time
      )
      
      showToastMessage(`Booking "${reschedulingBooking.value.title}" rescheduled successfully`, 'success')
      
      // Update local booking
      const index = bookings.value.findIndex(b => b.id === reschedulingBooking.value.id)
      if (index !== -1) {
        bookings.value[index].start_time = rescheduleForm.value.start_time
        bookings.value[index].end_time = rescheduleForm.value.end_time
        bookings.value[index].date = rescheduleForm.value.start_time.split('T')[0]
      }
      
      closeRescheduleModal()
      await refresh()
    }
  } catch (err) {
    showToastMessage(err.message || 'Failed to reschedule booking', 'error')
  } finally {
    submitting.value = false
  }
}

const refresh = async () => {
  loading.value = true
  try {
    await bookingStore.fetchBookings()
  } finally {
    loading.value = false
  }
}

const showToastMessage = (message, type = 'success') => {
  toastMessage.value = message
  toastType.value = type
  showToast.value = true
  setTimeout(() => {
    hideToast()
  }, 5000)
}

const hideToast = () => {
  showToast.value = false
}

// Lifecycle
let searchTimeout = null

onMounted(async () => {
  await refresh()
})

onUnmounted(() => {
  if (searchTimeout) clearTimeout(searchTimeout)
})

// Watch for route changes
watch(() => route.path, async () => {
  await refresh()
})
</script>

<style scoped>
.booking-view {
  padding: 24px;
  position: relative;
}

.page-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 24px;
  flex-wrap: wrap;
  gap: 16px;
}

.page-header h1 {
  font-size: 28px;
  font-weight: 800;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 8px;
}

.page-header .subtitle {
  font-size: 14px;
  color: var(--theme-textSecondary);
  margin: 4px 0 0 0;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 12px;
}

.view-tabs {
  display: flex;
  gap: 8px;
}

.tab-btn {
  padding: 8px 16px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  text-decoration: none;
}

.tab-btn:hover {
  border-color: var(--theme-accent1);
}

.tab-btn.active {
  background: var(--theme-gradient);
  border-color: transparent;
  color: white;
}

.tab-btn.router-link-active {
  background: var(--theme-gradient);
  border-color: transparent;
  color: white;
}

/* Stats Grid */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.stat-card {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px 20px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  transition: all 0.3s ease;
}

.stat-card:hover {
  border-color: var(--theme-accent1);
  box-shadow: var(--theme-glow);
  transform: translateY(-2px);
}

.stat-icon {
  width: 40px;
  height: 40px;
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.stat-content {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.stat-value {
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
  background: var(--theme-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.stat-label {
  font-size: 12px;
  color: var(--theme-textSecondary);
}

/* Section */
.section {
  margin-bottom: 24px;
}

.section h2 {
  font-size: 20px;
  font-weight: 700;
  color: var(--theme-text);
  margin-bottom: 16px;
  display: flex;
  align-items: center;
  gap: 8px;
}

/* Upcoming Grid */
.upcoming-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.upcoming-card {
  display: flex;
  gap: 16px;
  padding: 20px;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-left-width: 4px;
  border-radius: var(--radius-lg);
  transition: all 0.3s ease;
  position: relative;
}

.upcoming-card:hover {
  box-shadow: var(--theme-glow);
  transform: translateY(-2px);
}

.upcoming-date {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  width: 50px;
  background: var(--theme-surface);
  border-radius: var(--radius-md);
  padding: 8px;
  flex-shrink: 0;
}

.upcoming-date .day {
  font-size: 20px;
  font-weight: 700;
  color: var(--theme-text);
  line-height: 1;
}

.upcoming-date .month {
  font-size: 11px;
  font-weight: 600;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  margin-top: 4px;
}

.upcoming-info {
  flex: 1;
  min-width: 0;
}

.upcoming-info h4 {
  font-size: 14px;
  font-weight: 600;
  color: var(--theme-text);
  margin: 0 0 4px 0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.upcoming-info .time {
  font-size: 12px;
  color: var(--theme-textSecondary);
  margin: 0 0 4px 0;
}

.upcoming-info .location {
  font-size: 12px;
  color: var(--theme-textSecondary);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.upcoming-actions {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  justify-content: center;
}

/* Toolbar */
.toolbar {
  display: flex;
  gap: 12px;
  margin-bottom: 16px;
  flex-wrap: wrap;
}

.search-box {
  position: relative;
  display: flex;
  align-items: center;
  flex: 1;
  min-width: 240px;
}

.search-box input {
  flex: 1;
  padding: 8px 36px 8px 12px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 14px;
}

.search-box input:focus {
  outline: none;
  border-color: var(--theme-accent1);
}

.search-box span {
  position: absolute;
  left: 12px;
  color: var(--theme-textSecondary);
}

.search-box button {
  margin-left: -32px;
}

.filter-select select {
  padding: 8px 12px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 14px;
  cursor: pointer;
}

.filter-select select:focus {
  outline: none;
  border-color: var(--theme-accent1);
}

/* Table */
.table-container {
  overflow-x: auto;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  background: var(--theme-bgCard);
}

.booking-table {
  width: 100%;
  border-collapse: collapse;
}

.booking-table th {
  padding: 14px 16px;
  text-align: left;
  font-size: 12px;
  font-weight: 600;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  border-bottom: 1px solid var(--theme-border);
  background: var(--theme-surface);
}

.booking-table td {
  padding: 14px 16px;
  font-size: 14px;
  color: var(--theme-text);
  border-bottom: 1px solid var(--theme-border);
}

.booking-table tr:hover td {
  background: var(--theme-bgCardHover);
}

.booking-table tr.cancelled td {
  opacity: 0.6;
}

.booking-table tr.cancelled {
  background: rgba(239, 68, 68, 0.05);
}

.booking-table td:first-child {
  font-weight: 500;
}

.booking-table .description {
  font-size: 12px;
  color: var(--theme-textSecondary);
  margin: 4px 0 0 0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 200px;
}

.status-badge {
  display: inline-block;
  padding: 4px 10px;
  border-radius: var(--radius-full);
  font-size: 11px;
  font-weight: 600;
}

.status-badge.confirmed {
  background: #d1fae5;
  color: #065f46;
}

.status-badge.pending {
  background: #fef3c7;
  color: #92400e;
}

.status-badge.cancelled {
  background: #fee2e2;
  color: #991b1b;
}

.booking-table .btn {
  padding: 4px 8px;
  font-size: 12px;
  margin: 0 2px;
}

.loading-cell, .empty-cell {
  padding: 40px;
  text-align: center;
  font-size: 13px;
  color: var(--theme-textSecondary);
}

.spinner {
  display: inline-block;
  width: 20px;
  height: 20px;
  border: 2px solid var(--theme-border);
  border-top-color: var(--theme-accent1);
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin-right: 8px;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  padding: 16px;
}

.pagination button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* Modals */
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
  z-index: 10000;
}

.booking-modal,
.details-modal,
.reschedule-modal,
.confirm-modal {
  width: 90%;
  max-width: 600px;
  max-height: 90vh;
  overflow-y: auto;
  background: var(--theme-bgCard);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
}

.modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 24px;
  border-bottom: 1px solid var(--theme-border);
}

.modal-header h2 {
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
  margin: 0;
}

.close-btn {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: var(--theme-surface);
  border: none;
  color: var(--theme-text);
  cursor: pointer;
  font-size: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
}

.close-btn:hover {
  background: var(--theme-accent1);
  color: white;
}

.modal-body {
  padding: 24px;
}

.modal-footer {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
  padding: 20px 24px;
  border-top: 1px solid var(--theme-border);
}

.modal-footer .btn {
  min-width: 100px;
}

/* Form */
.form-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-group.full-width {
  grid-column: span 2;
}

.form-group label {
  font-size: 13px;
  font-weight: 500;
  color: var(--theme-text);
}

.form-group input,
.form-group textarea,
.form-group select {
  padding: 10px 12px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 14px;
  font-family: inherit;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
  outline: none;
  border-color: var(--theme-accent1);
}

.form-group textarea {
  resize: vertical;
  min-height: 80px;
}

.form-group input[type="color"] {
  padding: 6px;
  height: 40px;
  width: 100%;
  cursor: pointer;
  border: none;
  background: none;
}

.form-group input[type="color"]::-webkit-color-swatch-wrapper {
  padding: 0;
}

.form-group input[type="color"]::-webkit-color-swatch {
  border: 2px solid var(--theme-border);
  border-radius: var(--radius-md);
  cursor: pointer;
}

/* Details Modal */
.details-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 16px;
  margin-bottom: 20px;
}

.detail-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.detail-label {
  font-size: 12px;
  font-weight: 600;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.detail-value {
  font-size: 14px;
  color: var(--theme-text);
}

.details-description {
  margin-top: 16px;
}

.details-description h4 {
  font-size: 14px;
  font-weight: 600;
  color: var(--theme-text);
  margin: 0 0 8px 0;
}

.details-description p {
  font-size: 13px;
  color: var(--theme-textSecondary);
  line-height: 1.5;
  margin: 0;
}

/* Toast */
.toast {
  position: fixed;
  bottom: 24px;
  right: 24px;
  padding: 16px 24px;
  border-radius: var(--radius-lg);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
  z-index: 10001;
  animation: slideIn 0.3s ease;
}

.toast.success {
  background: #d1fae5;
  color: #065f46;
  border-left: 4px solid #10b981;
}

.toast.error {
  background: #fee2e2;
  color: #991b1b;
  border-left: 4px solid #ef4444;
}

.toast-close {
  margin-left: 12px;
  background: none;
  border: none;
  color: inherit;
  cursor: pointer;
  font-size: 16px;
  opacity: 0.7;
  padding: 0 4px;
}

.toast-close:hover {
  opacity: 1;
}

@keyframes slideIn {
  from {
    transform: translateX(100%);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

/* Loading Overlay */
.loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10000;
}

.loading-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
  background: var(--theme-bgCard);
  padding: 32px;
  border-radius: var(--radius-lg);
  border: 1px solid var(--theme-border);
}

.loading-content .spinner {
  width: 40px;
  height: 40px;
  border-width: 3px;
}

/* Responsive */
@media (max-width: 1024px) {
  .upcoming-grid {
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  }
  
  .form-grid {
    grid-template-columns: 1fr;
  }
  
  .form-group.full-width {
    grid-column: span 1;
  }
}

@media (max-width: 640px) {
  .page-header {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .view-tabs {
    width: 100%;
    overflow-x: auto;
  }
  
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .upcoming-grid {
    grid-template-columns: 1fr;
  }
  
  .toolbar {
    flex-direction: column;
    gap: 8px;
  }
  
  .search-box {
    width: 100%;
  }
  
  .booking-modal,
  .details-modal,
  .reschedule-modal,
  .confirm-modal {
    width: 95%;
    margin: 16px;
  }
  
  .modal-footer {
    flex-direction: column;
    gap: 8px;
  }
  
  .modal-footer .btn {
    width: 100%;
  }
}
</style>
