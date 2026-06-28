import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useBookingStore = defineStore('booking', {
  state: () => ({
    bookings: [],
    events: [],
    slots: [],
    availability: {},
    stats: {},
    loading: false,
    error: null,
    currentView: 'month',
    selectedDate: new Date().toISOString().split('T')[0]
  }),

  getters: {
    getBookingsByDate: (state) => (date) => {
      return state.bookings.filter(b => b.date === date)
    },
    
    getBookingsByStatus: (state) => (status) => {
      return state.bookings.filter(b => b.status === status)
    },
    
    getTodayBookings: (state) => {
      const today = new Date().toISOString().split('T')[0]
      return state.bookings.filter(b => b.date === today)
    },
    
    getUpcomingBookings: (state) => {
      const today = new Date()
      return state.bookings
        .filter(b => new Date(b.start_time) >= today)
        .sort((a, b) => new Date(a.start_time) - new Date(b.start_time))
        .slice(0, 5)
    },
    
    getBookingById: (state) => (id) => {
      return state.bookings.find(b => b.id === id) || null
    },
    
    getEventsByDate: (state) => (date) => {
      return state.events.filter(e => 
        e.start.includes(date) || e.end.includes(date) || e.allDay
      )
    },
    
    isDateAvailable: (state) => (date) => {
      const avail = state.availability[date]
      return avail ? avail.available : true
    },
    
    getAvailableSlots: (state) => (date) => {
      const avail = state.availability[date]
      return avail ? avail.slots : []
    },
    
    getUnavailableSlots: (state) => (date) => {
      const avail = state.availability[date]
      return avail ? avail.unavailable : []
    },
    
    getBookingStats: (state) => {
      return {
        total: state.bookings.length,
        confirmed: state.bookings.filter(b => b.status === 'confirmed').length,
        pending: state.bookings.filter(b => b.status === 'pending').length,
        cancelled: state.bookings.filter(b => b.status === 'cancelled').length,
        ...state.stats
      }
    }
  },

  actions: {
    async fetchBookings(params = {}) {
      this.loading = true
      this.error = null
      
      try {
        const query = new URLSearchParams(params).toString()
        const response = await fetch(`/api/booking/index?${query}`)
        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`)
        }
        const data = await response.json()
        
        if (data.success) {
          this.bookings = data.bookings
          this.stats = data.stats
        }
      } catch (err) {
        this.error = err.message
        console.error('Failed to fetch bookings:', err)
        // Load mock data
        this.loadMockData()
      } finally {
        this.loading = false
      }
    },
    
    async fetchCalendar(view = 'month', start, end) {
      this.loading = true
      this.currentView = view
      
      try {
        const params = new URLSearchParams({ view, start, end })
        const response = await fetch(`/api/booking/calendar?${params}`)
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        
        if (data.success) {
          this.events = data.events
        }
      } catch (err) {
        console.error('Failed to fetch calendar:', err)
        this.loadMockEvents()
      } finally {
        this.loading = false
      }
    },
    
    async fetchSlots(date) {
      try {
        const response = await fetch(`/api/booking/slots?date=${date}`)
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        
        if (data.success) {
          this.slots = data.slots
        }
      } catch (err) {
        console.error('Failed to fetch slots:', err)
        this.loadMockSlots(date)
      }
    },
    
    async fetchAvailability(date) {
      try {
        const response = await fetch(`/api/booking/availability?date=${date}`)
        if (!response.ok) throw new Error(`HTTP ${response.status}`)
        const data = await response.json()
        
        if (data.success) {
          this.availability[date] = data
        }
      } catch (err) {
        console.error('Failed to fetch availability:', err)
        this.availability[date] = { available: true, slots: [], unavailable: [] }
      }
    },
    
    async createBooking(bookingData) {
      this.loading = true
      
      try {
        const response = await fetch('/api/booking/create', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(bookingData)
        })
        
        if (!response.ok) {
          const errorData = await response.json()
          throw new Error(errorData.message || `HTTP ${response.status}`)
        }
        
        const data = await response.json()
        
        if (data.success) {
          this.bookings.push(data.booking)
          // Update events
          this.events.push({
            id: data.booking.id,
            title: data.booking.title,
            start: data.booking.start_time,
            end: data.booking.end_time,
            allDay: false,
            color: data.booking.color,
            borderColor: data.booking.color,
            textColor: '#ffffff'
          })
          return data.booking
        }
      } catch (err) {
        this.error = err.message
        console.error('Failed to create booking:', err)
        throw err
      } finally {
        this.loading = false
      }
    },
    
    async cancelBooking(id) {
      try {
        const response = await fetch(`/api/booking/cancel?id=${id}`, {
          method: 'POST'
        })
        
        if (!response.ok) {
          const errorData = await response.json()
          throw new Error(errorData.message || `HTTP ${response.status}`)
        }
        
        const data = await response.json()
        
        if (data.success) {
          const index = this.bookings.findIndex(b => b.id === id)
          if (index !== -1) {
            this.bookings[index].status = 'cancelled'
          }
          
          // Update events
          const eventIndex = this.events.findIndex(e => e.id === id)
          if (eventIndex !== -1) {
            this.events[eventIndex].color = '#6b7280'
            this.events[eventIndex].textColor = '#ffffff'
          }
          
          return true
        }
      } catch (err) {
        console.error('Failed to cancel booking:', err)
        throw err
      }
    },
    
    async rescheduleBooking(id, newStart, newEnd) {
      try {
        const response = await fetch(`/api/booking/reschedule?id=${id}`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ new_start: newStart, new_end: newEnd })
        })
        
        if (!response.ok) {
          const errorData = await response.json()
          throw new Error(errorData.message || `HTTP ${response.status}`)
        }
        
        const data = await response.json()
        
        if (data.success) {
          const index = this.bookings.findIndex(b => b.id === id)
          if (index !== -1) {
            this.bookings[index].start_time = newStart
            this.bookings[index].end_time = newEnd
          }
          
          // Update events
          const eventIndex = this.events.findIndex(e => e.id === id)
          if (eventIndex !== -1) {
            this.events[eventIndex].start = newStart
            this.events[eventIndex].end = newEnd
          }
          
          return true
        }
      } catch (err) {
        console.error('Failed to reschedule booking:', err)
        throw err
      }
    },
    
    async refresh() {
      await this.fetchBookings()
      await this.fetchCalendar()
    },
    
    loadMockData() {
      this.bookings = [
        { id: 1, title: 'Team Meeting', start_time: '2026-06-30T10:00:00', end_time: '2026-06-30T11:00:00', date: '2026-06-30', status: 'confirmed', organizer: 'John Doe', location: 'Conference Room A', description: 'Monthly team sync meeting', color: '#3b82f6' },
        { id: 2, title: 'Client Call', start_time: '2026-06-30T14:00:00', end_time: '2026-06-30T14:30:00', date: '2026-06-30', status: 'confirmed', organizer: 'Jane Smith', location: 'Online - Zoom', description: 'Client onboarding call', color: '#10b981' },
        { id: 3, title: 'Product Demo', start_time: '2026-07-01T09:30:00', end_time: '2026-07-01T10:30:00', date: '2026-07-01', status: 'pending', organizer: 'Mike Johnson', location: 'Demo Room', description: 'Product demonstration for new client', color: '#f59e0b' },
        { id: 4, title: 'Training Session', start_time: '2026-07-02T13:00:00', end_time: '2026-07-02T15:00:00', date: '2026-07-02', status: 'confirmed', organizer: 'Sarah Chen', location: 'Training Center', description: 'New employee training', color: '#8b5cf6' },
        { id: 5, title: 'Board Meeting', start_time: '2026-07-05T11:00:00', end_time: '2026-07-05T12:30:00', date: '2026-07-05', status: 'confirmed', organizer: 'David Wilson', location: 'Board Room', description: 'Quarterly board meeting', color: '#ef4444' }
      ]
      
      this.stats = {
        total: 5,
        confirmed: 4,
        pending: 1,
        cancelled: 0
      }
      
      this.loadMockEvents()
      this.loadMockSlots('2026-06-30')
    },
    
    loadMockEvents() {
      this.events = [
        { id: 1, title: 'Team Meeting', start: '2026-06-30T10:00:00', end: '2026-06-30T11:00:00', allDay: false, color: '#3b82f6', borderColor: '#1d4ed8', textColor: '#ffffff', className: 'fc-event-main' },
        { id: 2, title: 'Client Call', start: '2026-06-30T14:00:00', end: '2026-06-30T14:30:00', allDay: false, color: '#10b981', borderColor: '#059669', textColor: '#ffffff' },
        { id: 3, title: 'Product Demo', start: '2026-07-01T09:30:00', end: '2026-07-01T10:30:00', allDay: false, color: '#f59e0b', borderColor: '#d97706', textColor: '#ffffff' },
        { id: 4, title: 'All Day Event', start: '2026-07-03', end: '2026-07-03', allDay: true, color: '#8b5cf6', borderColor: '#7c3aed', textColor: '#ffffff' },
        { id: 5, title: 'Multi-day Event', start: '2026-07-05', end: '2026-07-07', allDay: true, color: '#ef4444', borderColor: '#dc2626', textColor: '#ffffff' }
      ]
    },
    
    loadMockSlots(date) {
      this.slots = [
        { time: '09:00', available: true, booked: false },
        { time: '09:30', available: true, booked: false },
        { time: '10:00', available: false, booked: true, booking_id: 1, booking_title: 'Team Meeting' },
        { time: '10:30', available: true, booked: false },
        { time: '11:00', available: true, booked: false },
        { time: '14:00', available: false, booked: true, booking_id: 2, booking_title: 'Client Call' }
      ]
    }
  }
})
