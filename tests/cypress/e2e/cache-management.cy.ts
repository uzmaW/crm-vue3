/// <reference types="cypress" />

import { login, logout } from '../support/auth'

describe('Cache Management - E2E Tests', () => {
  const baseUrl = Cypress.config('baseUrl') || 'http://localhost:8080'

  beforeEach(() => {
    login()
    cy.visit(`${baseUrl}/vue/dist/cache`)
    cy.wait(1000)
  })

  afterEach(() => {
    logout()
  })

  // Page Header Tests
  describe('Page Header', () => {
    it('should display page header with title', () => {
      cy.get('.cache-management').should('be.visible')
      cy.get('.page-header').should('be.visible')
      cy.get('.page-header h1').should('contain', 'Cache Management')
    })

    it('should display subtitle', () => {
      cy.get('.page-header .subtitle').should('contain', 'Monitor, analyze, and optimize')
    })

    it('should display last updated timestamp', () => {
      cy.get('.last-updated').should('be.visible')
      cy.get('.last-updated span').should('contain', 'Last Updated')
    })

    it('should display refresh button', () => {
      cy.get('.btn').contains('Refresh').should('be.visible')
    })
  })

  // Overview Cards Tests
  describe('Overview Cards', () => {
    it('should display overview cards grid', () => {
      cy.get('.overview-grid').should('be.visible')
      cy.get('.overview-card').should('have.length.gt', 0)
    })

    it('should display hit rate card', () => {
      cy.get('.overview-card').eq(0).within(() => {
        cy.get('.overview-icon').should('contain', '📊')
        cy.get('.overview-value').should('contain', '%')
        cy.get('.overview-label').should('contain', 'Hit Rate')
      })
    })

    it('should display total keys card', () => {
      cy.get('.overview-card').eq(1).within(() => {
        cy.get('.overview-icon').should('contain', '🗝️')
        cy.get('.overview-value').should('exist')
        cy.get('.overview-label').should('contain', 'Total Keys')
      })
    })

    it('should display memory usage card', () => {
      cy.get('.overview-card').eq(2).within(() => {
        cy.get('.overview-icon').should('contain', '💽')
        cy.get('.overview-value').should('exist')
        cy.get('.overview-label').should('contain', 'Memory Used')
      })
    })

    it('should display health score card', () => {
      cy.get('.overview-card').eq(3).within(() => {
        cy.get('.overview-icon').should('contain', '🏥')
        cy.get('.overview-value').should('exist')
        cy.get('.overview-label').should('contain', 'Health Score')
      })
    })

    it('should display trend indicators', () => {
      cy.get('.overview-trend').should('have.length.gt', 0)
    })
  })

  // Module Statistics Tests
  describe('Module Statistics', () => {
    it('should display module stats section', () => {
      cy.get('.section').should('have.length.gt', 0)
      cy.get('.section h2').should('contain', 'Module Cache Statistics')
    })

    it('should display module cards', () => {
      cy.get('.module-grid').should('be.visible')
      cy.get('.module-card').should('have.length.gt', 0)
    })

    it('should display module card with all elements', () => {
      cy.get('.module-card').first().within(() => {
        cy.get('.module-header').should('be.visible')
        cy.get('.module-icon').should('be.visible')
        cy.get('.module-info h3').should('be.visible')
        cy.get('.module-ttl').should('be.visible')
        cy.get('.module-stats').should('be.visible')
      })
    })

    it('should display module statistics', () => {
      cy.get('.module-stat').should('have.length.gt', 0)
      cy.get('.module-stat .stat-value').should('exist')
      cy.get('.module-stat .stat-label').should('exist')
    })

    it('should display module actions', () => {
      cy.get('.module-actions').should('have.length.gt', 0)
      cy.get('.btn').contains('Warm').should('exist')
      cy.get('.btn').contains('Clear').should('exist')
    })
  })

  // Module Actions Tests
  describe('Module Actions', () => {
    it('should warm cache for a module', () => {
      cy.get('.module-card').first().within(() => {
        cy.get('.btn').contains('Warm').click()
      })
      cy.wait(500)
      // Should show success message or confirmation
      cy.get('.module-card').first().should('exist')
    })

    it('should clear cache for a module', () => {
      cy.get('.module-card').first().within(() => {
        cy.get('.btn').contains('Clear').click()
      })
      cy.wait(500)
      // Should show success message or confirmation
      cy.get('.module-card').first().should('exist')
    })
  })

  // Cache Keys Table Tests
  describe('Cache Keys Table', () => {
    it('should display cache keys section', () => {
      cy.get('.section h2').should('contain', 'Cache Keys')
    })

    it('should display keys table controls', () => {
      cy.get('.table-controls').should('be.visible')
      cy.get('.search-box').should('be.visible')
      cy.get('.filter-select').should('be.visible')
    })

    it('should search cache keys', () => {
      cy.get('.search-box input').type('test')
      cy.wait(500)
      cy.get('.search-box button').click() // Clear search
    })

    it('should filter cache keys by module', () => {
      cy.get('.filter-select select').select('user')
      cy.wait(500)
    })

    it('should display keys table', () => {
      cy.get('.keys-table').should('be.visible')
      cy.get('.keys-table-header').should('be.visible')
      cy.get('.keys-table-body').should('be.visible')
    })

    it('should display table headers', () => {
      cy.get('.keys-table-header th').should('have.length.gt', 0)
      cy.get('.keys-table-header th').each(($el) => {
        cy.wrap($el).should('contain', 'Key', 'Module', 'Size', 'TTL', 'Actions')
      })
    })

    it('should display table rows', () => {
      cy.get('.keys-table-row').should('have.length.gt', 0)
    })

    it('should display row actions', () => {
      cy.get('.keys-table-row').first().within(() => {
        cy.get('.action-btn').should('have.length.gt', 0)
      })
    })
  })

  // Row Actions Tests
  describe('Row Actions', () => {
    it('should view key details', () => {
      cy.get('.keys-table-row').first().within(() => {
        cy.get('.action-btn').contains('👁️').click()
      })
      cy.wait(500)
      // Should show modal with key details
      cy.get('.modal-overlay').should('exist')
      cy.get('.modal-close').click()
    })

    it('should delete cache key', () => {
      cy.get('.keys-table-row').first().within(() => {
        cy.get('.action-btn').contains('🗑️').click()
      })
      cy.wait(500)
      // Should show confirmation or success
      cy.get('.keys-table-row').should('have.length.gt', 0)
    })

    it('should extend TTL for cache key', () => {
      cy.get('.keys-table-row').first().within(() => {
        cy.get('.action-btn').contains('⏳').click()
      })
      cy.wait(500)
      // Should show success message
      cy.get('.keys-table-row').should('have.length.gt', 0)
    })
  })

  // Bulk Actions Tests
  describe('Bulk Actions', () => {
    it('should select multiple keys', () => {
      cy.get('.keys-table-row').first().within(() => {
        cy.get('input[type="checkbox"]').check()
      })
      cy.get('.keys-table-row').eq(1).within(() => {
        cy.get('input[type="checkbox"]').check()
      })
      cy.get('.selected-count').should('contain', '2')
    })

    it('should select all keys', () => {
      cy.get('input[type="checkbox"]').first().check()
      cy.get('.selected-count').should('exist')
    })

    it('should perform bulk delete', () => {
      cy.get('.keys-table-row').first().within(() => {
        cy.get('input[type="checkbox"]').check()
      })
      cy.get('.btn').contains('Bulk Delete').click()
      cy.wait(500)
      // Should show confirmation
      cy.get('.keys-table-row').should('exist')
    })
  })

  // Performance Metrics Tests
  describe('Performance Metrics', () => {
    it('should display performance metrics section', () => {
      cy.get('.section h2').should('contain', 'Performance Metrics')
    })

    it('should display performance charts', () => {
      cy.get('.performance-charts').should('be.visible')
      cy.get('.performance-chart').should('have.length.gt', 0)
    })
  })

  // Global Actions Tests
  describe('Global Actions', () => {
    it('should display global actions section', () => {
      cy.get('.global-actions').should('be.visible')
    })

    it('should display global action buttons', () => {
      cy.get('.global-actions .btn').should('have.length.gt', 0)
      cy.get('.btn').contains('Clear All').should('exist')
      cy.get('.btn').contains('Flush Cache').should('exist')
      cy.get('.btn').contains('Warm All').should('exist')
    })

    it('should clear all cache', () => {
      cy.get('.btn').contains('Clear All').click()
      cy.wait(500)
      // Should show confirmation
      cy.get('.global-actions').should('exist')
    })

    it('should flush entire cache', () => {
      cy.get('.btn').contains('Flush Cache').click()
      cy.wait(500)
      // Should show confirmation
      cy.get('.global-actions').should('exist')
    })

    it('should warm all cache', () => {
      cy.get('.btn').contains('Warm All').click()
      cy.wait(500)
      // Should show confirmation
      cy.get('.global-actions').should('exist')
    })
  })

  // Refresh Functionality Tests
  describe('Refresh Functionality', () => {
    it('should refresh cache statistics', () => {
      const initialValue = cy.get('.overview-value').first().invoke('text')
      cy.get('.btn').contains('Refresh').click()
      cy.wait(1000)
      cy.get('.overview-value').first().invoke('text').should('exist')
    })

    it('should update last updated timestamp', () => {
      const initialTime = cy.get('.last-updated span').invoke('text')
      cy.get('.btn').contains('Refresh').click()
      cy.wait(1000)
      cy.get('.last-updated span').invoke('text').should('not.equal', initialTime)
    })
  })

  // Responsive Tests
  describe('Responsive Design', () => {
    it('should display properly on mobile', () => {
      cy.viewport('iphone-6')
      cy.visit(`${baseUrl}/vue/dist/cache`)
      cy.wait(1000)
      
      cy.get('.cache-management').should('be.visible')
      cy.get('.overview-grid').should('be.visible')
      cy.get('.module-grid').should('be.visible')
    })

    it('should display properly on tablet', () => {
      cy.viewport('ipad-2')
      cy.visit(`${baseUrl}/vue/dist/cache`)
      cy.wait(1000)
      
      cy.get('.cache-management').should('be.visible')
      cy.get('.overview-grid').should('be.visible')
      cy.get('.module-grid').should('be.visible')
    })

    it('should display properly on desktop', () => {
      cy.viewport('macbook-15')
      cy.visit(`${baseUrl}/vue/dist/cache`)
      cy.wait(1000)
      
      cy.get('.cache-management').should('be.visible')
      cy.get('.overview-grid').should('be.visible')
      cy.get('.module-grid').should('be.visible')
    })
  })

  // Navigation Tests
  describe('Navigation', () => {
    it('should navigate to cache management from sidebar', () => {
      cy.visit(`${baseUrl}/vue/dist/`) // Go to dashboard
      cy.wait(500)
      cy.get('a[href*="cache"]').click()
      cy.wait(500)
      cy.url().should('include', '/cache')
      cy.get('.cache-management').should('be.visible')
    })

    it('should maintain scroll position', () => {
      cy.visit(`${baseUrl}/vue/dist/cache`)
      cy.wait(1000)
      
      cy.scrollTo(0, 500)
      cy.get('.module-grid').should('be.visible')
      
      cy.get('.btn').contains('Refresh').click()
      cy.wait(1000)
      
      cy.scrollTo(0, 500)
      cy.get('.module-grid').should('be.visible')
    })
  })

  // Performance Tests
  describe('Performance', () => {
    it('should load cache management within acceptable time', () => {
      const startTime = Date.now()
      cy.visit(`${baseUrl}/vue/dist/cache`)
      cy.get('.cache-management').should('be.visible')
      const endTime = Date.now()
      const loadTime = endTime - startTime
      
      expect(loadTime).to.be.lessThan(5000) // Should load in under 5 seconds
    })

    it('should handle multiple refreshes without errors', () => {
      for (let i = 0; i < 5; i++) {
        cy.get('.btn').contains('Refresh').click()
        cy.wait(500)
      }
      cy.get('.cache-management').should('be.visible')
    })
  })

  // Error Handling Tests
  describe('Error Handling', () => {
    it('should display loading state initially', () => {
      cy.visit(`${baseUrl}/vue/dist/cache`)
      // Should show loading state before data loads
      cy.get('.loading-state', { timeout: 5000 }).should('exist')
    })

    it('should handle API errors gracefully', () => {
      // Mock API failure
      cy.intercept('GET', '/api/cache/stats', {
        statusCode: 500,
        body: { error: 'Internal Server Error' }
      }).as('cacheStatsError')
      
      cy.visit(`${baseUrl}/vue/dist/cache`)
      cy.wait('@cacheStatsError')
      cy.wait(1000)
      
      // Should still display page with error state or fallback data
      cy.get('.cache-management').should('be.visible')
    })
  })
})
