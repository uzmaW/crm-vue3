import { test, expect, beforeEach } from '@playwright/test'

// Test configuration
const baseUrl = process.env.APP_URL || 'http://localhost:8080'

// Mock authentication function
const login = async (page) => {
  await page.goto(`${baseUrl}/vue/dist/`)
  await page.waitForLoadState('networkidle')
  
  // Set mock authentication in localStorage
  await page.evaluate(() => {
    localStorage.setItem('app-session', 'mock-session-token')
    localStorage.setItem('app-user', JSON.stringify({
      id: 1,
      username: 'testuser',
      email: 'test@example.com',
      role: 'admin'
    }))
    localStorage.setItem('app-authenticated', 'true')
  })
}

// Mock data for cache management
const mockCacheStats = {
  success: true,
  hitRate: 85.5,
  totalKeys: 1250,
  usedMemory: '256 MB',
  limitMemory: '512 MB',
  healthScore: 92,
  healthStatus: 'Excellent'
}

const mockCacheModules = {
  success: true,
  modules: [
    {
      name: 'User Cache',
      keys: 500,
      size: '100 MB',
      hitRate: 92.5,
      ttl: '1 hour'
    },
    {
      name: 'Product Cache',
      keys: 350,
      size: '80 MB',
      hitRate: 88.3,
      ttl: '2 hours'
    },
    {
      name: 'Order Cache',
      keys: 200,
      size: '50 MB',
      hitRate: 82.1,
      ttl: '30 minutes'
    },
    {
      name: 'Session Cache',
      keys: 200,
      size: '26 MB',
      hitRate: 75.4,
      ttl: '24 hours'
    }
  ]
}

const mockCacheKeys = {
  success: true,
  keys: [
    {
      id: 1,
      key: 'user:123:profile',
      module: 'user',
      size: '2.5 KB',
      ttl: 3600,
      createdAt: '2026-06-29T10:00:00Z'
    },
    {
      id: 2,
      key: 'product:456:details',
      module: 'product',
      size: '1.8 KB',
      ttl: 7200,
      createdAt: '2026-06-29T10:05:00Z'
    },
    {
      id: 3,
      key: 'order:789:items',
      module: 'order',
      size: '3.2 KB',
      ttl: 1800,
      createdAt: '2026-06-29T10:10:00Z'
    }
  ],
  total: 3,
  page: 1,
  perPage: 10
}

// Test suite for Cache Management
TEST.describe('Cache Management', () => {
  TEST.beforeEach(async ({ page }) => {
    await login(page)
    
    // Mock API endpoints
    await page.route('/api/cache/stats', route => {
      route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify(mockCacheStats)
      })
    })
    
    await page.route('/api/cache/modules', route => {
      route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify(mockCacheModules)
      })
    })
    
    await page.route('/api/cache/keys*', route => {
      route.fulfill({
        status: 200,
        contentType: 'application/json',
        body: JSON.stringify(mockCacheKeys)
      })
    })
    
    // Navigate to cache management page
    await page.goto(`${baseUrl}/vue/dist/cache`)
    await page.waitForSelector('.cache-management')
    await page.waitForLoadState('networkidle')
  })

  // Page Load Tests
  TEST.describe('Page Load and Rendering', () => {
    TEST('should load cache management page successfully', async ({ page }) => {
      await expect(page).toHaveURL(`${baseUrl}/vue/dist/cache`)
      await expect(page.locator('.cache-management')).toBeVisible()
    })

    TEST('should display page header with correct title', async ({ page }) => {
      const header = page.locator('.page-header h1')
      await expect(header).toBeVisible()
      await expect(header).toHaveText('Cache Management')
    })

    TEST('should display page subtitle', async ({ page }) => {
      const subtitle = page.locator('.page-header .subtitle')
      await expect(subtitle).toBeVisible()
      await expect(subtitle).toContainText('Monitor, analyze, and optimize')
    })

    TEST('should display last updated timestamp', async ({ page }) => {
      const lastUpdated = page.locator('.last-updated')
      await expect(lastUpdated).toBeVisible()
      await expect(lastUpdated).toContainText('Last Updated')
    })

    TEST('should display refresh button', async ({ page }) => {
      const refreshBtn = page.locator('.btn').filter({ hasText: 'Refresh' })
      await expect(refreshBtn).toBeVisible()
    })
  })

  // Overview Cards Tests
  TEST.describe('Overview Cards', () => {
    TEST('should display overview cards grid', async ({ page }) => {
      const overviewGrid = page.locator('.overview-grid')
      await expect(overviewGrid).toBeVisible()
      
      const overviewCards = page.locator('.overview-card')
      await expect(overviewCards).toHaveCount(4)
    })

    TEST('should display hit rate card with correct data', async ({ page }) => {
      const hitRateCard = page.locator('.overview-card').nth(0)
      await expect(hitRateCard).toBeVisible()
      
      const icon = hitRateCard.locator('.overview-icon')
      await expect(icon).toContainText('📊')
      
      const value = hitRateCard.locator('.overview-value')
      await expect(value).toHaveText('85.5%')
      
      const label = hitRateCard.locator('.overview-label')
      await expect(label).toHaveText('Hit Rate')
    })

    TEST('should display total keys card', async ({ page }) => {
      const totalKeysCard = page.locator('.overview-card').nth(1)
      await expect(totalKeysCard).toBeVisible()
      
      const icon = totalKeysCard.locator('.overview-icon')
      await expect(icon).toContainText('🗝️')
      
      const label = totalKeysCard.locator('.overview-label')
      await expect(label).toHaveText('Total Keys')
    })

    TEST('should display memory usage card', async ({ page }) => {
      const memoryCard = page.locator('.overview-card').nth(2)
      await expect(memoryCard).toBeVisible()
      
      const icon = memoryCard.locator('.overview-icon')
      await expect(icon).toContainText('💽')
      
      const label = memoryCard.locator('.overview-label')
      await expect(label).toHaveText('Memory Used')
    })

    TEST('should display health score card', async ({ page }) => {
      const healthCard = page.locator('.overview-card').nth(3)
      await expect(healthCard).toBeVisible()
      
      const icon = healthCard.locator('.overview-icon')
      await expect(icon).toContainText('🏥')
      
      const label = healthCard.locator('.overview-label')
      await expect(label).toHaveText('Health Score')
      
      const healthValue = healthCard.locator('.overview-value')
      await expect(healthValue).toHaveText('92')
    })
  })

  // Module Statistics Tests
  TEST.describe('Module Statistics', () => {
    TEST('should display module statistics section', async ({ page }) => {
      const section = page.locator('.section').filter({ hasText: 'Module Cache Statistics' })
      await expect(section).toBeVisible()
    })

    TEST('should display module cards', async ({ page }) => {
      const moduleGrid = page.locator('.module-grid')
      await expect(moduleGrid).toBeVisible()
      
      const moduleCards = page.locator('.module-card')
      await expect(moduleCards).toHaveCount(4)
    })

    TEST('should display module card with all elements', async ({ page }) => {
      const moduleCard = page.locator('.module-card').first()
      await expect(moduleCard).toBeVisible()
      
      const header = moduleCard.locator('.module-header')
      await expect(header).toBeVisible()
      
      const icon = moduleCard.locator('.module-icon')
      await expect(icon).toContainText('📁')
      
      const info = moduleCard.locator('.module-info')
      await expect(info).toBeVisible()
      
      const title = info.locator('h3')
      await expect(title).toHaveText('User Cache')
      
      const ttl = info.locator('.module-ttl')
      await expect(ttl).toHaveText('1 hour')
      
      const stats = moduleCard.locator('.module-stats')
      await expect(stats).toBeVisible()
    })

    TEST('should display module statistics', async ({ page }) => {
      const moduleCard = page.locator('.module-card').first()
      const moduleStats = moduleCard.locator('.module-stat')
      await expect(moduleStats).toHaveCount(3)
      
      const keysStat = moduleStats.nth(0)
      await expect(keysStat.locator('.stat-value')).toHaveText('500')
      await expect(keysStat.locator('.stat-label')).toHaveText('Keys')
    })

    TEST('should display module actions', async ({ page }) => {
      const moduleCard = page.locator('.module-card').first()
      const actions = moduleCard.locator('.module-actions')
      await expect(actions).toBeVisible()
      
      const warmBtn = actions.locator('.btn').filter({ hasText: 'Warm' })
      await expect(warmBtn).toBeVisible()
      
      const clearBtn = actions.locator('.btn').filter({ hasText: 'Clear' })
      await expect(clearBtn).toBeVisible()
    })
  })

  // Module Actions Tests
  TEST.describe('Module Actions', () => {
    TEST('should warm cache for a module', async ({ page }) => {
      const moduleCard = page.locator('.module-card').first()
      const warmBtn = moduleCard.locator('.btn').filter({ hasText: 'Warm' })
      
      await page.route('/api/cache/warm?module=user', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ success: true, message: 'Cache warmed successfully' })
        })
      })
      
      await warmBtn.click()
      await page.waitForResponse('/api/cache/warm')
      
      // Should show success or refresh the data
      await expect(moduleCard).toBeVisible()
    })

    TEST('should clear cache for a module', async ({ page }) => {
      const moduleCard = page.locator('.module-card').first()
      const clearBtn = moduleCard.locator('.btn').filter({ hasText: 'Clear' })
      
      await page.route('/api/cache/clear?module=user', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ success: true, message: 'Cache cleared successfully' })
        })
      })
      
      await clearBtn.click()
      await page.waitForResponse('/api/cache/clear')
      
      // Should show success or refresh the data
      await expect(moduleCard).toBeVisible()
    })
  })

  // Cache Keys Table Tests
  TEST.describe('Cache Keys Table', () => {
    TEST('should display cache keys section', async ({ page }) => {
      const section = page.locator('.section').filter({ hasText: 'Cache Keys' })
      await expect(section).toBeVisible()
    })

    TEST('should display table controls', async ({ page }) => {
      const tableControls = page.locator('.table-controls')
      await expect(tableControls).toBeVisible()
      
      const searchBox = tableControls.locator('.search-box')
      await expect(searchBox).toBeVisible()
      
      const filterSelect = tableControls.locator('.filter-select')
      await expect(filterSelect).toBeVisible()
    })

    TEST('should display keys table', async ({ page }) => {
      const keysTable = page.locator('.keys-table')
      await expect(keysTable).toBeVisible()
      
      const tableHeader = keysTable.locator('.keys-table-header')
      await expect(tableHeader).toBeVisible()
      
      const tableBody = keysTable.locator('.keys-table-body')
      await expect(tableBody).toBeVisible()
    })

    TEST('should display table headers', async ({ page }) => {
      const tableHeader = page.locator('.keys-table-header')
      const headers = tableHeader.locator('th')
      await expect(headers).toHaveCount(5)
      
      const expectedHeaders = ['Key', 'Module', 'Size', 'TTL', 'Actions']
      for (const header of expectedHeaders) {
        await expect(headers.filter({ hasText: header })).toBeVisible()
      }
    })

    TEST('should display table rows', async ({ page }) => {
      const tableRows = page.locator('.keys-table-row')
      await expect(tableRows).toHaveCount(3)
    })

    TEST('should display row actions', async ({ page }) => {
      const tableRow = page.locator('.keys-table-row').first()
      const actions = tableRow.locator('.action-btn')
      await expect(actions).toHaveCount(3)
    })
  })

  // Search and Filter Tests
  TEST.describe('Search and Filter', () => {
    TEST('should search cache keys', async ({ page }) => {
      const searchInput = page.locator('.search-box input')
      await searchInput.fill('user')
      await page.waitForTimeout(500)
      
      // Should filter the table
      const tableRows = page.locator('.keys-table-row')
      await expect(tableRows).toHaveCount(1)
    })

    TEST('should clear search', async ({ page }) => {
      const searchInput = page.locator('.search-box input')
      await searchInput.fill('user')
      await page.waitForTimeout(500)
      
      const clearBtn = page.locator('.search-box button')
      await clearBtn.click()
      
      // Should clear the search and show all rows
      await expect(searchInput).toHaveValue('')
      const tableRows = page.locator('.keys-table-row')
      await expect(tableRows).toHaveCount(3)
    })

    TEST('should filter cache keys by module', async ({ page }) => {
      const filterSelect = page.locator('.filter-select select')
      await filterSelect.selectOption('user')
      await page.waitForTimeout(500)
      
      // Should filter the table
      const tableRows = page.locator('.keys-table-row')
      await expect(tableRows).toHaveCount(1)
    })
  })

  // Row Actions Tests
  TEST.describe('Row Actions', () => {
    TEST('should view key details', async ({ page }) => {
      const tableRow = page.locator('.keys-table-row').first()
      const viewBtn = tableRow.locator('.action-btn').filter({ hasText: '👁️' })
      
      await viewBtn.click()
      await page.waitForTimeout(500)
      
      // Should open modal with key details
      const modalOverlay = page.locator('.modal-overlay')
      await expect(modalOverlay).toBeVisible()
      
      const modal = page.locator('.modal')
      await expect(modal).toBeVisible()
      
      // Close modal
      const closeBtn = modal.locator('.modal-close')
      await closeBtn.click()
    })

    TEST('should delete cache key', async ({ page }) => {
      const tableRow = page.locator('.keys-table-row').first()
      const deleteBtn = tableRow.locator('.action-btn').filter({ hasText: '🗑️' })
      
      await page.route('/api/cache/delete', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ success: true, message: 'Key deleted successfully' })
        })
      })
      
      // Confirm deletion
      page.on('dialog', dialog => dialog.accept())
      
      await deleteBtn.click()
      await page.waitForResponse('/api/cache/delete')
      
      // Should show success or refresh the table
      await expect(page.locator('.keys-table')).toBeVisible()
    })

    TEST('should extend TTL for cache key', async ({ page }) => {
      const tableRow = page.locator('.keys-table-row').first()
      const extendBtn = tableRow.locator('.action-btn').filter({ hasText: '⏳' })
      
      await page.route('/api/cache/extend-ttl', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ success: true, message: 'TTL extended successfully' })
        })
      })
      
      await extendBtn.click()
      await page.waitForResponse('/api/cache/extend-ttl')
      
      // Should show success message
      await expect(page.locator('.keys-table')).toBeVisible()
    })
  })

  // Bulk Actions Tests
  TEST.describe('Bulk Actions', () => {
    TEST('should select multiple keys', async ({ page }) => {
      const firstRow = page.locator('.keys-table-row').first()
      const firstCheckbox = firstRow.locator('input[type="checkbox"]')
      await firstCheckbox.check()
      
      const secondRow = page.locator('.keys-table-row').nth(1)
      const secondCheckbox = secondRow.locator('input[type="checkbox"]')
      await secondCheckbox.check()
      
      const selectedCount = page.locator('.selected-count')
      await expect(selectedCount).toContainText('2')
    })

    TEST('should select all keys', async ({ page }) => {
      const selectAllCheckbox = page.locator('input[type="checkbox"]').first()
      await selectAllCheckbox.check()
      
      const selectedCount = page.locator('.selected-count')
      await expect(selectedCount).toBeVisible()
    })

    TEST('should perform bulk delete', async ({ page }) => {
      const firstRow = page.locator('.keys-table-row').first()
      const firstCheckbox = firstRow.locator('input[type="checkbox"]')
      await firstCheckbox.check()
      
      await page.route('/api/cache/bulk-delete', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ success: true, message: 'Keys deleted successfully' })
        })
      })
      
      // Confirm deletion
      page.on('dialog', dialog => dialog.accept())
      
      const bulkDeleteBtn = page.locator('.btn').filter({ hasText: 'Bulk Delete' })
      await bulkDeleteBtn.click()
      await page.waitForResponse('/api/cache/bulk-delete')
      
      // Should show success or refresh the table
      await expect(page.locator('.keys-table')).toBeVisible()
    })
  })

  // Global Actions Tests
  TEST.describe('Global Actions', () => {
    TEST('should display global actions section', async ({ page }) => {
      const globalActions = page.locator('.global-actions')
      await expect(globalActions).toBeVisible()
    })

    TEST('should display global action buttons', async ({ page }) => {
      const globalActions = page.locator('.global-actions')
      const actionBtns = globalActions.locator('.btn')
      await expect(actionBtns).toHaveCount(3)
    })

    TEST('should clear all cache', async ({ page }) => {
      await page.route('/api/cache/clear-all', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ success: true, message: 'All cache cleared successfully' })
        })
      })
      
      const clearAllBtn = page.locator('.btn').filter({ hasText: 'Clear All' })
      await clearAllBtn.click()
      await page.waitForResponse('/api/cache/clear-all')
      
      // Should show success or refresh the page
      await expect(page.locator('.global-actions')).toBeVisible()
    })

    TEST('should flush entire cache', async ({ page }) => {
      await page.route('/api/cache/flush', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ success: true, message: 'Cache flushed successfully' })
        })
      })
      
      const flushBtn = page.locator('.btn').filter({ hasText: 'Flush Cache' })
      await flushBtn.click()
      await page.waitForResponse('/api/cache/flush')
      
      // Should show success or refresh the page
      await expect(page.locator('.global-actions')).toBeVisible()
    })

    TEST('should warm all cache', async ({ page }) => {
      await page.route('/api/cache/warm-all', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ success: true, message: 'All cache warmed successfully' })
        })
      })
      
      const warmAllBtn = page.locator('.btn').filter({ hasText: 'Warm All' })
      await warmAllBtn.click()
      await page.waitForResponse('/api/cache/warm-all')
      
      // Should show success or refresh the page
      await expect(page.locator('.global-actions')).toBeVisible()
    })
  })

  // Refresh Functionality Tests
  TEST.describe('Refresh Functionality', () => {
    TEST('should refresh cache statistics', async ({ page }) => {
      const initialHitRate = await page.locator('.overview-card').nth(0).locator('.overview-value').textContent()
      
      // Update mock data
      mockCacheStats.hitRate = 90.2
      
      await page.route('/api/cache/stats', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify(mockCacheStats)
        })
      })
      
      const refreshBtn = page.locator('.btn').filter({ hasText: 'Refresh' })
      await refreshBtn.click()
      await page.waitForResponse('/api/cache/stats')
      
      // Should update the data
      const updatedHitRate = await page.locator('.overview-card').nth(0).locator('.overview-value').textContent()
      expect(updatedHitRate).toContain('90.2')
    })

    TEST('should update last updated timestamp after refresh', async ({ page }) => {
      const initialTime = await page.locator('.last-updated span').textContent()
      
      await page.route('/api/cache/stats', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({
            ...mockCacheStats,
            lastUpdated: new Date().toISOString()
          })
        })
      })
      
      const refreshBtn = page.locator('.btn').filter({ hasText: 'Refresh' })
      await refreshBtn.click()
      await page.waitForResponse('/api/cache/stats')
      
      const updatedTime = await page.locator('.last-updated span').textContent()
      expect(updatedTime).not.toEqual(initialTime)
    })
  })

  // Responsive Design Tests
  TEST.describe('Responsive Design', () => {
    const viewportSizes = [
      { name: 'Mobile', width: 375, height: 667 },
      { name: 'Tablet', width: 768, height: 1024 },
      { name: 'Desktop', width: 1280, height: 720 },
      { name: 'Large Desktop', width: 1920, height: 1080 }
    ]

    for (const viewport of viewportSizes) {
      TEST(`should display properly on ${viewport.name} viewport`, async ({ page }) => {
        await page.setViewportSize({ width: viewport.width, height: viewport.height })
        
        await expect(page.locator('.cache-management')).toBeVisible()
        await expect(page.locator('.overview-grid')).toBeVisible()
        await expect(page.locator('.module-grid')).toBeVisible()
        await expect(page.locator('.keys-table')).toBeVisible()
      })
    }
  })

  // Navigation Tests
  TEST.describe('Navigation', () => {
    TEST('should navigate to cache management from sidebar', async ({ page }) => {
      await login(page)
      await page.goto(`${baseUrl}/vue/dist/`)
      await page.waitForLoadState('networkidle')
      
      const cacheLink = page.locator('a[href*="cache"]')
      await cacheLink.click()
      await page.waitForURL(`${baseUrl}/vue/dist/cache`)
      
      await expect(page).toHaveURL(`${baseUrl}/vue/dist/cache`)
      await expect(page.locator('.cache-management')).toBeVisible()
    })

    TEST('should maintain scroll position after refresh', async ({ page }) => {
      await page.evaluate(() => {
        window.scrollTo(0, 500)
      })
      
      const refreshBtn = page.locator('.btn').filter({ hasText: 'Refresh' })
      await refreshBtn.click()
      await page.waitForLoadState('networkidle')
      
      const scrollPosition = await page.evaluate(() => window.scrollY)
      expect(scrollPosition).toBeGreaterThan(400)
    })
  })

  // Error Handling Tests
  TEST.describe('Error Handling', () => {
    TEST('should handle API errors gracefully', async ({ page }) => {
      await page.route('/api/cache/stats', route => {
        route.fulfill({
          status: 500,
          contentType: 'application/json',
          body: JSON.stringify({ error: 'Internal Server Error' })
        })
      })
      
      await page.reload()
      await page.waitForLoadState('networkidle')
      
      // Should still display the page with error state or fallback data
      await expect(page.locator('.cache-management')).toBeVisible()
    })

    TEST('should display loading state initially', async ({ page }) => {
      // Slow down the API response
      await page.route('/api/cache/stats', route => {
        setTimeout(() => {
          route.fulfill({
            status: 200,
            contentType: 'application/json',
            body: JSON.stringify(mockCacheStats)
          })
        }, 1000)
      })
      
      await page.reload()
      
      // Should show loading state
      await expect(page.locator('.loading-state')).toBeVisible({ timeout: 2000 })
    })
  })

  // Performance Tests
  TEST.describe('Performance', () => {
    TEST('should load cache management page within acceptable time', async ({ page }) => {
      const startTime = Date.now()
      
      await login(page)
      await page.goto(`${baseUrl}/vue/dist/cache`)
      await page.waitForSelector('.cache-management')
      
      const endTime = Date.now()
      const loadTime = endTime - startTime
      
      expect(loadTime).toBeLessThan(5000) // Should load in under 5 seconds
    })

    TEST('should handle multiple refreshes without errors', async ({ page }) => {
      for (let i = 0; i < 5; i++) {
        const refreshBtn = page.locator('.btn').filter({ hasText: 'Refresh' })
        await refreshBtn.click()
        await page.waitForLoadState('networkidle')
      }
      
      await expect(page.locator('.cache-management')).toBeVisible()
    })
  })
})
