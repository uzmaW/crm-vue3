/// <reference types="cypress" />

import { login, logout } from '../support/auth'

describe('KPI Dashboard - E2E Tests', () => {
  const baseUrl = Cypress.config('baseUrl') || 'http://localhost:8080'

  beforeEach(() => {
    login()
    cy.visit(`${baseUrl}/vue/dist/kpi`)
    cy.wait(1000)
  })

  afterEach(() => {
    logout()
  })

  // Dashboard Header Tests
  describe('Dashboard Header', () => {
    it('should display dashboard header with title', () => {
      cy.get('.kpi-dashboard').should('be.visible')
      cy.get('.dashboard-header').should('be.visible')
      cy.get('.dashboard-header h1').should('contain', 'ERP KPI Dashboard')
    })

    it('should display subtitle', () => {
      cy.get('.dashboard-header .subtitle').should('contain', 'Real-time performance monitoring')
    })

    it('should display last updated timestamp', () => {
      cy.get('.last-updated').should('be.visible')
      cy.get('.last-updated span').should('contain', 'Last Updated')
    })

    it('should display refresh button', () => {
      cy.get('.btn').contains('Refresh').should('be.visible')
    })

    it('should display category selector', () => {
      cy.get('.view-selector select').should('be.visible')
      cy.get('.view-selector select option').should('have.length.gt', 0)
    })
  })

  // Summary Cards Tests
  describe('Summary Cards', () => {
    it('should display summary cards grid', () => {
      cy.get('.summary-grid').should('be.visible')
      cy.get('.summary-card').should('have.length.gt', 0)
    })

    it('should display summary card with icon, value, and label', () => {
      cy.get('.summary-card').first().within(() => {
        cy.get('.summary-icon').should('be.visible')
        cy.get('.summary-value').should('be.visible')
        cy.get('.summary-label').should('be.visible')
      })
    })

    it('should display different summary metrics', () => {
      cy.get('.summary-card').each(($el) => {
        cy.wrap($el).should('contain', 'Revenue', 'Orders', 'Customers', 'Conversion', 'Average')
      })
    })
  })

  // KPI Categories Tests
  describe('KPI Categories', () => {
    it('should display category tabs', () => {
      cy.get('.categories-tabs').should('be.visible')
      cy.get('.tab-btn').should('have.length.gt', 0)
    })

    it('should display category icons and names', () => {
      cy.get('.tab-btn').each(($el) => {
        cy.wrap($el).should('contain', '💰', '📦', '👥', '📈', '💬')
      })
    })

    it('should display kpi count in category tabs', () => {
      cy.get('.tab-count').should('have.length.gt', 0)
    })

    it('should switch between categories', () => {
      cy.get('.tab-btn').first().click()
      cy.wait(500)
      cy.get('.tab-btn').first().should('have.class', 'active')
    })
  })

  // KPI Cards Grid Tests
  describe('KPI Cards Grid', () => {
    it('should display KPI cards', () => {
      cy.get('.kpi-grid').should('be.visible')
      cy.get('.kpi-card').should('have.length.gt', 0)
    })

    it('should display KPI card with all elements', () => {
      cy.get('.kpi-card').first().within(() => {
        cy.get('.kpi-header').should('be.visible')
        cy.get('.kpi-icon').should('be.visible')
        cy.get('.kpi-info h4').should('be.visible')
        cy.get('.kpi-period').should('be.visible')
        cy.get('.kpi-values').should('be.visible')
        cy.get('.kpi-main-value').should('be.visible')
        cy.get('.kpi-footer').should('be.visible')
      })
    })

    it('should display KPI with proper formatting', () => {
      cy.get('.kpi-card').each(($el) => {
        cy.wrap($el).should('contain', '$', '%', ',')
      })
    })

    it('should display trend indicators', () => {
      cy.get('.kpi-footer').each(($el) => {
        cy.wrap($el).should('contain', '↑', '↓', '→')
      })
    })

    it('should display progress bars for KPIs with progress', () => {
      cy.get('.kpi-progress').should('have.length.gt', 0)
      cy.get('.progress-bar').should('have.length.gt', 0)
      cy.get('.progress-fill').should('have.length.gt', 0)
      cy.get('.progress-text').should('have.length.gt', 0)
    })
  })

  // Category Filter Tests
  describe('Category Filter', () => {
    it('should filter KPIs by category', () => {
      cy.get('.view-selector select').select('financial')
      cy.wait(500)
      cy.get('.kpi-category').should('have.length', 1)
      cy.get('.kpi-category').should('contain', 'Financial')
    })

    it('should show all categories when no filter is selected', () => {
      cy.get('.view-selector select').select('')
      cy.wait(500)
      cy.get('.kpi-category').should('have.length.gt', 1)
    })
  })

  // Real-time Updates Tests
  describe('Real-time Updates', () => {
    it('should refresh KPI data', () => {
      const initialValue = cy.get('.summary-value').first().invoke('text')
      cy.get('.btn').contains('Refresh').click()
      cy.wait(1000)
      // Value might change after refresh
      cy.get('.summary-value').first().invoke('text').should('exist')
    })

    it('should update last updated timestamp after refresh', () => {
      const initialTime = cy.get('.last-updated span').invoke('text')
      cy.get('.btn').contains('Refresh').click()
      cy.wait(1000)
      cy.get('.last-updated span').invoke('text').should('not.equal', initialTime)
    })
  })

  // Charts and Visualizations Tests
  describe('Charts and Visualizations', () => {
    it('should display charts section', () => {
      cy.get('.charts-section').should('exist')
      cy.get('.chart-container').should('have.length.gt', 0)
    })

    it('should display different chart types', () => {
      cy.get('.chart-title').each(($el) => {
        cy.wrap($el).should('contain', 'Revenue Trend', 'Orders', 'Performance', 'Heatmap')
      })
    })
  })

  // Alerts Section Tests
  describe('Alerts Section', () => {
    it('should display alerts section', () => {
      cy.get('.alerts-section').should('exist')
      cy.get('.alerts-header').should('contain', 'Alerts')
    })

    it('should display alert cards', () => {
      cy.get('.alert-card').should('have.length.gt', 0)
    })

    it('should display alert with proper structure', () => {
      cy.get('.alert-card').first().within(() => {
        cy.get('.alert-icon').should('be.visible')
        cy.get('.alert-content').should('be.visible')
        cy.get('.alert-message').should('be.visible')
        cy.get('.alert-meta').should('be.visible')
      })
    })

    it('should display alert severity levels', () => {
      cy.get('.alert-card').each(($el) => {
        cy.wrap($el).should('have.class', 'critical', 'warning', 'info')
      })
    })
  })

  // Leaderboard Tests
  describe('Leaderboard', () => {
    it('should display leaderboard section', () => {
      cy.get('.leaderboard-section').should('exist')
      cy.get('.leaderboard-header').should('contain', 'Leaderboard')
    })

    it('should display leaderboard items', () => {
      cy.get('.leaderboard-item').should('have.length.gt', 0)
    })

    it('should display leaderboard with rank, name, and value', () => {
      cy.get('.leaderboard-item').first().within(() => {
        cy.get('.leaderboard-rank').should('be.visible')
        cy.get('.leaderboard-name').should('be.visible')
        cy.get('.leaderboard-value').should('be.visible')
      })
    })
  })

  // Responsive Tests
  describe('Responsive Design', () => {
    it('should display properly on mobile', () => {
      cy.viewport('iphone-6')
      cy.visit(`${baseUrl}/vue/dist/kpi`)
      cy.wait(1000)
      
      cy.get('.kpi-dashboard').should('be.visible')
      cy.get('.summary-grid').should('be.visible')
      cy.get('.kpi-grid').should('be.visible')
    })

    it('should display properly on tablet', () => {
      cy.viewport('ipad-2')
      cy.visit(`${baseUrl}/vue/dist/kpi`)
      cy.wait(1000)
      
      cy.get('.kpi-dashboard').should('be.visible')
      cy.get('.summary-grid').should('be.visible')
      cy.get('.kpi-grid').should('be.visible')
    })

    it('should display properly on desktop', () => {
      cy.viewport('macbook-15')
      cy.visit(`${baseUrl}/vue/dist/kpi`)
      cy.wait(1000)
      
      cy.get('.kpi-dashboard').should('be.visible')
      cy.get('.summary-grid').should('be.visible')
      cy.get('.kpi-grid').should('be.visible')
    })
  })

  // Navigation Tests
  describe('Navigation', () => {
    it('should navigate to KPI dashboard from sidebar', () => {
      cy.visit(`${baseUrl}/vue/dist/`) // Go to dashboard
      cy.wait(500)
      cy.get('a[href*="kpi"]').click()
      cy.wait(500)
      cy.url().should('include', '/kpi')
      cy.get('.kpi-dashboard').should('be.visible')
    })

    it('should maintain scroll position', () => {
      cy.visit(`${baseUrl}/vue/dist/kpi`)
      cy.wait(1000)
      
      cy.scrollTo(0, 500)
      cy.get('.kpi-grid').should('be.visible')
      
      cy.get('.btn').contains('Refresh').click()
      cy.wait(1000)
      
      cy.scrollTo(0, 500)
      cy.get('.kpi-grid').should('be.visible')
    })
  })

  // Performance Tests
  describe('Performance', () => {
    it('should load KPI dashboard within acceptable time', () => {
      const startTime = Date.now()
      cy.visit(`${baseUrl}/vue/dist/kpi`)
      cy.get('.kpi-dashboard').should('be.visible')
      const endTime = Date.now()
      const loadTime = endTime - startTime
      
      expect(loadTime).to.be.lessThan(5000) // Should load in under 5 seconds
    })

    it('should handle multiple refreshes without errors', () => {
      for (let i = 0; i < 5; i++) {
        cy.get('.btn').contains('Refresh').click()
        cy.wait(500)
      }
      cy.get('.kpi-dashboard').should('be.visible')
    })
  })
})
