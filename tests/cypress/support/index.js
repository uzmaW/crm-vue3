// Import and register custom commands and utilities
import './auth'
import './commands'

// Global test setup
before(() => {
  // Run before all tests
  Cypress.automock = false
  
  // Set default viewport
  Cypress.config('viewportWidth', 1280)
  Cypress.config('viewportHeight', 720)
  
  // Set default request timeout
  Cypress.config('defaultCommandTimeout', 10000)
  Cypress.config('requestTimeout', 10000)
  Cypress.config('responseTimeout', 10000)
})

// Global test cleanup
after(() => {
  // Run after all tests
  // Clean up any test data
  localStorage.clear()
})
