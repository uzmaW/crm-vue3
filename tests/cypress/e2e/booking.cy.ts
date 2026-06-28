/// <reference types="cypress" />

import { login, logout } from '../support/auth'

describe('Booking Management - E2E Tests', () => {
  const baseUrl = Cypress.config('baseUrl') || 'http://localhost:8080'

  beforeEach(() => {
    // Login before each test
    login()
    cy.visit(`${baseUrl}/vue/dist/booking`)
    cy.wait(1000)
  })

  afterEach(() => {
    // Logout after each test
    logout()
  })

  // Booking List View Tests
  describe('Booking List View', () => {
    it('should load and display the booking list', () => {
      cy.get('.booking-view').should('be.visible')
      cy.get('.page-header h1').should('contain', 'Booking Management')
    })

    it('should display booking statistics', () => {
      cy.get('.stats-grid').should('be.visible')
      cy.get('.stat-card').should('have.length.gt', 0)
      cy.get('.stat-card').each(($el) => {
        cy.wrap($el).should('contain', 'Total Bookings', 'Confirmed', 'Pending', 'Cancelled')
      })
    })

    it('should display upcoming bookings', () => {
      cy.get('.upcoming-grid').should('be.visible')
      cy.get('.upcoming-card').should('have.length.gt', 0)
    })

    it('should filter bookings by status', () => {
      cy.get('.filter-select select').select('confirmed')
      cy.wait(500)
      cy.get('.upcoming-card').should('be.visible')
    })

    it('should search bookings', () => {
      cy.get('.search-box input').type('Team Meeting')
      cy.wait(500)
      cy.get('.upcoming-card').should('have.length.gt', 0)
      cy.get('.search-box button').click() // Clear search
    })
  })

  // Booking Calendar View Tests
  describe('Booking Calendar View', () => {
    beforeEach(() => {
      cy.visit(`${baseUrl}/vue/dist/booking/calendar`)
      cy.wait(1000)
    })

    it('should load and display the calendar', () => {
      cy.get('.booking-calendar-view').should('be.visible')
      cy.get('.page-header h1').should('contain', 'Booking Calendar')
    })

    it('should display calendar navigation', () => {
      cy.get('.calendar-nav').should('be.visible')
      cy.get('.nav-btn').should('have.length', 2)
      cy.get('.nav-title h2').should('be.visible')
    })

    it('should switch between calendar views', () => {
      const views = ['month', 'week', 'day', 'list']
      
      views.forEach(view => {
        cy.get('.view-selector').should('be.visible')
        cy.contains('.view-btn', view === 'month' ? '📅' : view === 'week' ? '📅' : view === 'day' ? '📅' : '📋').click()
        cy.wait(500)
        cy.get(`.calendar-${view}-view`).should('be.visible')
      })
    })

    it('should navigate to today', () => {
      cy.get('.btn').contains('Today').click()
      cy.wait(500)
      // Today's date should be visible
      cy.get('.calendar-day.today').should('exist')
    })

    it('should display month view with proper grid', () => {
      cy.get('.calendar-month-view').should('be.visible')
      cy.get('.weekdays').should('be.visible')
      cy.get('.weekday').should('have.length', 7)
      cy.get('.calendar-grid').should('be.visible')
      cy.get('.calendar-day').should('have.length', 42) // 6 weeks
    })

    it('should display events on calendar days', () => {
      cy.get('.calendar-day.has-event').should('exist')
      cy.get('.day-event').should('have.length.gt', 0)
    })

    it('should open create modal from calendar view', () => {
      cy.get('.btn').contains('New Event').click()
      cy.get('.modal-overlay').should('be.visible')
      cy.get('.modal').should('contain', 'Create New Booking')
      cy.get('.modal-close').click()
    })

    it('should select a date to view day details', () => {
      cy.get('.calendar-day:not(.other-month):first').click()
      cy.wait(500)
      // Should switch to day view or show day details
      cy.get('.calendar-day-view').should('exist')
    })
  })

  // Booking Schedule View Tests
  describe('Booking Schedule View', () => {
    beforeEach(() => {
      cy.visit(`${baseUrl}/vue/dist/booking/schedule`)
      cy.wait(1000)
    })

    it('should load and display the scheduler', () => {
      cy.get('.booking-schedule-view').should('be.visible')
      cy.get('.page-header h1').should('contain', 'Booking Scheduler')
    })

    it('should display availability summary', () => {
      cy.get('.availability-summary').should('be.visible')
      cy.get('.summary-card').should('have.length', 4)
      cy.get('.summary-card').each(($el) => {
        cy.wrap($el).should('contain', 'Available Slots', 'Booked', 'Total Slots', 'Availability')
      })
    })

    it('should display time slot grid', () => {
      cy.get('.time-grid').should('be.visible')
      cy.get('.grid-header').should('be.visible')
      cy.get('.time-row').should('have.length.gt', 0)
    })

    it('should select time slots', () => {
      cy.get('.time-row.available:first').click()
      cy.get('.time-row.selected').should('exist')
    })

    it('should navigate between days', () => {
      cy.get('.nav-btn').first().click() // Previous day
      cy.wait(500)
      cy.get('.date-input').invoke('val').should('not.be.empty')
      
      cy.get('.nav-btn').last().click() // Next day
      cy.wait(500)
      cy.get('.date-input').invoke('val').should('not.be.empty')
    })

    it('should open quick book modal', () => {
      cy.get('.btn').contains('Quick Book').click()
      cy.get('.modal-overlay').should('be.visible')
      cy.get('.modal').should('contain', 'Quick Book')
      cy.get('.modal-close').click()
    })

    it('should display recurring booking options', () => {
      cy.get('.recurring-section').should('be.visible')
      cy.get('.recurring-select').select('weekly')
      cy.get('.recurring-input').type('5')
      cy.get('.btn').contains('Create Recurring').should('be.visible')
    })
  })

  // Create Booking Tests
  describe('Create Booking', () => {
    beforeEach(() => {
      cy.visit(`${baseUrl}/vue/dist/booking`)
      cy.wait(1000)
    })

    it('should create a new booking', () => {
      cy.get('.btn').contains('New Booking').click()
      cy.wait(500)
      
      cy.get('.modal').should('be.visible')
      cy.get('.form-input[type="text"]').first().type('Test Booking')
      cy.get('.form-input[type="date"]').type('2026-07-15')
      cy.get('.form-input[type="time"]').first().type('10:00')
      cy.get('.form-input[type="time"]').last().type('11:00')
      cy.get('.form-input[type="text"]').eq(1).type('Test Location')
      cy.get('.form-textarea').type('Test Description')
      
      cy.get('.btn').contains('Create Booking').click()
      cy.wait(1000)
      
      // Should show success or redirect
      cy.get('.modal-overlay').should('not.exist')
    })

    it('should validate required fields', () => {
      cy.get('.btn').contains('New Booking').click()
      cy.wait(500)
      
      cy.get('.modal').should('be.visible')
      cy.get('.btn').contains('Create Booking').should('be.disabled')
      
      cy.get('.form-input[type="text"]').first().type('Test')
      cy.get('.btn').contains('Create Booking').should('not.be.disabled')
    })
  })

  // View/Edit/Delete Booking Tests
  describe('Manage Existing Bookings', () => {
    beforeEach(() => {
      cy.visit(`${baseUrl}/vue/dist/booking`)
      cy.wait(1000)
    })

    it('should view booking details', () => {
      cy.get('.upcoming-card:first').click()
      cy.wait(500)
      cy.get('.modal-overlay').should('be.visible')
      cy.get('.modal').should('be.visible')
      cy.get('.modal-close').click()
    })

    it('should edit booking details', () => {
      cy.get('.upcoming-card:first').click()
      cy.wait(500)
      cy.get('.btn').contains('Edit').click()
      cy.wait(500)
      cy.get('.edit-input').should('exist')
      cy.get('.btn').contains('Save').should('exist')
      cy.get('.modal-close').click()
    })

    it('should cancel a booking', () => {
      cy.get('.upcoming-card:first').click()
      cy.wait(500)
      
      // Confirm cancellation dialog
      cy.window().then((win) => {
        cy.stub(win, 'confirm').returns(true)
      })
      
      cy.get('.btn').contains('Delete').click()
      cy.wait(1000)
      cy.get('.modal-overlay').should('not.exist')
    })
  })

  // Navigation Tests
  describe('Navigation', () => {
    it('should navigate between booking views', () => {
      const views = [
        { path: '/booking', name: 'List' },
        { path: '/booking/calendar', name: 'Calendar' },
        { path: '/booking/schedule', name: 'Schedule' }
      ]
      
      views.forEach(view => {
        cy.visit(`${baseUrl}/vue/dist${view.path}`)
        cy.wait(500)
        cy.get('.page-header h1').should('be.visible')
      })
    })

    it('should maintain view tabs state', () => {
      cy.visit(`${baseUrl}/vue/dist/booking`)
      cy.wait(500)
      
      cy.get('.view-tabs .tab-btn').first().click()
      cy.wait(500)
      cy.url().should('include', '/booking')
      
      cy.get('.view-tabs .tab-btn').eq(1).click()
      cy.wait(500)
      cy.url().should('include', '/booking/calendar')
      
      cy.get('.view-tabs .tab-btn').last().click()
      cy.wait(500)
      cy.url().should('include', '/booking/schedule')
    })
  })

  // Responsive Tests
  describe('Responsive Design', () => {
    it('should display properly on mobile', () => {
      cy.viewport('iphone-6')
      cy.visit(`${baseUrl}/vue/dist/booking`)
      cy.wait(1000)
      
      cy.get('.booking-view').should('be.visible')
      cy.get('.stats-grid').should('be.visible')
    })

    it('should display properly on tablet', () => {
      cy.viewport('ipad-2')
      cy.visit(`${baseUrl}/vue/dist/booking/calendar`)
      cy.wait(1000)
      
      cy.get('.booking-calendar-view').should('be.visible')
      cy.get('.calendar-grid').should('be.visible')
    })
  })
})
