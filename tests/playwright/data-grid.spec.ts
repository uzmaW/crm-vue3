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

// Mock data for DataGrid
const mockData = [
  { id: 1, name: 'John Doe', email: 'john@example.com', status: 'active', role: 'Admin', createdAt: '2026-01-01' },
  { id: 2, name: 'Jane Smith', email: 'jane@example.com', status: 'inactive', role: 'User', createdAt: '2026-01-02' },
  { id: 3, name: 'Mike Johnson', email: 'mike@example.com', status: 'active', role: 'Editor', createdAt: '2026-01-03' },
  { id: 4, name: 'Sarah Chen', email: 'sarah@example.com', status: 'pending', role: 'User', createdAt: '2026-01-04' },
  { id: 5, name: 'David Wilson', email: 'david@example.com', status: 'active', role: 'Admin', createdAt: '2026-01-05' }
]

const mockColumns = [
  { key: 'id', label: 'ID', sortable: true, type: 'number' },
  { key: 'name', label: 'Name', sortable: true, type: 'string' },
  { key: 'email', label: 'Email', sortable: true, type: 'string' },
  { key: 'status', label: 'Status', sortable: true, type: 'string' },
  { key: 'role', label: 'Role', sortable: true, type: 'string' },
  { key: 'createdAt', label: 'Created At', sortable: true, type: 'date' }
]

// Test suite for DataGrid component
TEST.describe('DataGrid Component', () => {
  TEST.beforeEach(async ({ page }) => {
    await login(page)
  })

  // Component Mounting Tests
  TEST.describe('Component Mounting', () => {
    TEST('should mount DataGrid component successfully', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
          />
        </div>
      `)
      
      await page.waitForSelector('.data-grid')
      const dataGrid = page.locator('.data-grid')
      await expect(dataGrid).toBeVisible()
    })

    TEST('should display grid container', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const gridContainer = page.locator('.grid-table-container')
      await expect(gridContainer).toBeVisible()
    })

    TEST('should display table element', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const table = page.locator('.grid-table')
      await expect(table).toBeVisible()
    })
  })

  // Header Tests
  TEST.describe('Grid Header', () => {
    TEST('should display grid header with title', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            title="Users"
            description="List of all users"
          />
        </div>
      `)
      
      const gridHeader = page.locator('.grid-header')
      await expect(gridHeader).toBeVisible()
      
      const title = gridHeader.locator('.grid-title')
      await expect(title).toBeVisible()
      await expect(title).toHaveText('Users')
      
      const description = gridHeader.locator('.grid-description')
      await expect(description).toBeVisible()
      await expect(description).toHaveText('List of all users')
    })

    TEST('should display search box when searchable', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :searchable="true"
          />
        </div>
      `)
      
      const searchBox = page.locator('.search-box')
      await expect(searchBox).toBeVisible()
      
      const searchInput = searchBox.locator('input')
      await expect(searchInput).toBeVisible()
      await expect(searchInput).toHaveAttribute('placeholder', 'Search...')
    })

    TEST('should not display search box when not searchable', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :searchable="false"
          />
        </div>
      `)
      
      const searchBox = page.locator('.search-box')
      await expect(searchBox).not.toBeVisible()
    })

    TEST('should display filter when filterable', async ({ page }) => {
      const filterableColumns = mockColumns.map(col => ({
        ...col,
        filterable: true
      }))
      
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(filterableColumns)}"
            :filterable="true"
          />
        </div>
      `)
      
      const filterSelect = page.locator('.filter-select')
      await expect(filterSelect).toBeVisible()
    })

    TEST('should display actions slot when provided', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
          >
            <template #actions>
              <button>Custom Action</button>
            </template>
          </data-grid>
        </div>
      `)
      
      const gridActions = page.locator('.grid-actions')
      await expect(gridActions).toBeVisible()
    })
  })

  // Table Header Tests
  TEST.describe('Table Header', () => {
    TEST('should display table header with column names', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const tableHeader = page.locator('.grid-thead')
      await expect(tableHeader).toBeVisible()
      
      const headerCells = tableHeader.locator('th')
      await expect(headerCells).toHaveCount(6)
    })

    TEST('should display column labels', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const headerCells = page.locator('.grid-thead th')
      const expectedLabels = ['ID', 'Name', 'Email', 'Status', 'Role', 'Created At']
      
      for (let i = 0; i < expectedLabels.length; i++) {
        await expect(headerCells.nth(i)).toContainText(expectedLabels[i])
      }
    })

    TEST('should display sort indicators on sortable columns', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const sortableHeaders = page.locator('.grid-thead th.sortable')
      await expect(sortableHeaders).toHaveCount(6)
      
      const sortIndicators = page.locator('.sort-indicator')
      await expect(sortIndicators).toHaveCount(6)
    })

    TEST('should not display sort indicators on non-sortable columns', async ({ page }) => {
      const nonSortableColumns = mockColumns.map(col => ({
        ...col,
        sortable: col.key === 'id' ? false : true
      }))
      
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(nonSortableColumns)}" />
        </div>
      `)
      
      const nonSortableHeaders = page.locator('.grid-thead th:not(.sortable)')
      await expect(nonSortableHeaders).toHaveCount(1)
    })
  })

  // Sorting Tests
  TEST.describe('Sorting', () => {
    TEST('should sort by column when header is clicked', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const nameHeader = page.locator('.grid-thead th').filter({ hasText: 'Name' })
      await nameHeader.click()
      
      // Should show ascending sort indicator
      await expect(nameHeader).toHaveClass(/sorted-asc/)
      
      // Click again to sort descending
      await nameHeader.click()
      await expect(nameHeader).toHaveClass(/sorted-desc/)
    })

    TEST('should show different sort indicators', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const nameHeader = page.locator('.grid-thead th').filter({ hasText: 'Name' })
      
      // Initial state - should show default sort indicator
      const initialIndicator = nameHeader.locator('.sort-indicator')
      await expect(initialIndicator).toContainText('↕')
      
      // Click to sort ascending
      await nameHeader.click()
      const ascIndicator = nameHeader.locator('.sort-indicator')
      await expect(ascIndicator).toContainText('↑')
      
      // Click to sort descending
      await nameHeader.click()
      const descIndicator = nameHeader.locator('.sort-indicator')
      await expect(descIndicator).toContainText('↓')
    })

    TEST('should sort data correctly', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      // Click on Name column to sort ascending
      const nameHeader = page.locator('.grid-thead th').filter({ hasText: 'Name' })
      await nameHeader.click()
      
      // Check first row data (should be alphabetically first)
      const firstRow = page.locator('.grid-tbody tr').first()
      const firstCell = firstRow.locator('td').nth(1) // Name column
      await expect(firstCell).toContainText('David Wilson') // Alphabetically first
    })
  })

  // Table Body Tests
  TEST.describe('Table Body', () => {
    TEST('should display table body with data rows', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const tableBody = page.locator('.grid-tbody')
      await expect(tableBody).toBeVisible()
      
      const dataRows = tableBody.locator('tr')
      await expect(dataRows).toHaveCount(5)
    })

    TEST('should display correct number of cells per row', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const firstRow = page.locator('.grid-tbody tr').first()
      const cells = firstRow.locator('td')
      await expect(cells).toHaveCount(6)
    })

    TEST('should display correct data in cells', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const firstRow = page.locator('.grid-tbody tr').first()
      const cells = firstRow.locator('td')
      
      await expect(cells.nth(0)).toContainText('1') // ID
      await expect(cells.nth(1)).toContainText('John Doe') // Name
      await expect(cells.nth(2)).toContainText('john@example.com') // Email
      await expect(cells.nth(3)).toContainText('active') // Status
      await expect(cells.nth(4)).toContainText('Admin') // Role
      await expect(cells.nth(5)).toContainText('2026-01-01') // Created At
    })
  })

  // Search Tests
  TEST.describe('Search', () => {
    TEST('should filter data when searching', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :searchable="true"
          />
        </div>
      `)
      
      const searchInput = page.locator('.search-box input')
      await searchInput.fill('John')
      
      await page.waitForTimeout(500) // Wait for debounce
      
      // Should filter to only John Doe
      const dataRows = page.locator('.grid-tbody tr')
      await expect(dataRows).toHaveCount(1)
      
      const firstCell = dataRows.first().locator('td').nth(1)
      await expect(firstCell).toContainText('John Doe')
    })

    TEST('should clear search when clear button is clicked', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :searchable="true"
          />
        </div>
      `)
      
      const searchInput = page.locator('.search-box input')
      await searchInput.fill('John')
      await page.waitForTimeout(500)
      
      // Should show clear button
      const clearBtn = page.locator('.clear-btn')
      await expect(clearBtn).toBeVisible()
      
      // Click clear button
      await clearBtn.click()
      
      // Should clear search and show all rows
      await expect(searchInput).toHaveValue('')
      const dataRows = page.locator('.grid-tbody tr')
      await expect(dataRows).toHaveCount(5)
    })

    TEST('should search across all string columns', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :searchable="true"
          />
        </div>
      `)
      
      const searchInput = page.locator('.search-box input')
      await searchInput.fill('Admin')
      
      await page.waitForTimeout(500)
      
      // Should filter to rows with 'Admin' in any column
      const dataRows = page.locator('.grid-tbody tr')
      await expect(dataRows).toHaveCount(2) // John Doe and David Wilson are Admins
    })
  })

  // Pagination Tests
  TEST.describe('Pagination', () => {
    TEST('should display pagination controls', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :pagination="true"
            :items-per-page="2"
          />
        </div>
      `)
      
      const paginationInfo = page.locator('.pagination-info')
      await expect(paginationInfo).toBeVisible()
      
      const perPageSelect = page.locator('.per-page select')
      await expect(perPageSelect).toBeVisible()
    })

    TEST('should display correct pagination info', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :pagination="true"
            :items-per-page="2"
          />
        </div>
      `)
      
      const paginationInfo = page.locator('.pagination-info')
      await expect(paginationInfo).toContainText('Showing 1 - 2 of 5')
    })

    TEST('should change items per page', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :pagination="true"
            :items-per-page="2"
          />
        </div>
      `)
      
      const perPageSelect = page.locator('.per-page select')
      await perPageSelect.selectOption('10')
      
      const paginationInfo = page.locator('.pagination-info')
      await expect(paginationInfo).toContainText('Showing 1 - 5 of 5')
    })

    TEST('should display correct number of rows based on pagination', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :pagination="true"
            :items-per-page="2"
          />
        </div>
      `)
      
      const dataRows = page.locator('.grid-tbody tr')
      await expect(dataRows).toHaveCount(2)
    })
  })

  // Selection Tests
  TEST.describe('Row Selection', () => {
    TEST('should select row when checkbox is clicked', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :selectable="true"
          />
        </div>
      `)
      
      const firstRowCheckbox = page.locator('.grid-tbody tr').first().locator('input[type="checkbox"]')
      await firstRowCheckbox.check()
      
      // Should show as selected
      await expect(firstRowCheckbox).toBeChecked()
    })

    TEST('should select all rows when select all checkbox is clicked', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :selectable="true"
          />
        </div>
      `)
      
      const selectAllCheckbox = page.locator('.grid-thead th.selection-col input[type="checkbox"]')
      await selectAllCheckbox.check()
      
      // Should select all rows
      const rowCheckboxes = page.locator('.grid-tbody tr input[type="checkbox"]')
      for (const checkbox of await rowCheckboxes.all()) {
        await expect(checkbox).toBeChecked()
      }
    })

    TEST('should deselect all rows when select all checkbox is unchecked', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :selectable="true"
          />
        </div>
      `)
      
      const selectAllCheckbox = page.locator('.grid-thead th.selection-col input[type="checkbox"]')
      await selectAllCheckbox.check()
      await selectAllCheckbox.uncheck()
      
      // Should deselect all rows
      const rowCheckboxes = page.locator('.grid-tbody tr input[type="checkbox"]')
      for (const checkbox of await rowCheckboxes.all()) {
        await expect(checkbox).not.toBeChecked()
      }
    })

    TEST('should display selected count', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :selectable="true"
          />
        </div>
      `)
      
      const firstRowCheckbox = page.locator('.grid-tbody tr').first().locator('input[type="checkbox"]')
      const secondRowCheckbox = page.locator('.grid-tbody tr').nth(1).locator('input[type="checkbox"]')
      
      await firstRowCheckbox.check()
      await secondRowCheckbox.check()
      
      const selectedCount = page.locator('.toolbar-left').filter({ hasText: '2' })
      await expect(selectedCount).toBeVisible()
    })
  })

  // Empty State Tests
  TEST.describe('Empty State', () => {
    TEST('should display empty state when no data', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="[]" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const emptyState = page.locator('.empty')
      await expect(emptyState).toBeVisible()
    })

    TEST('should display empty state message', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="[]"
            :columns="${JSON.stringify(mockColumns)}"
            empty-message="No data available"
          />
        </div>
      `)
      
      const emptyState = page.locator('.empty')
      await expect(emptyState).toContainText('No data available')
    })
  })

  // Loading State Tests
  TEST.describe('Loading State', () => {
    TEST('should display loading state when loading', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="[]"
            :columns="${JSON.stringify(mockColumns)}"
            :loading="true"
          />
        </div>
      `)
      
      const loadingState = page.locator('.loading')
      await expect(loadingState).toBeVisible()
      
      const loadingSpinner = page.locator('.loading-spinner')
      await expect(loadingSpinner).toBeVisible()
    })

    TEST('should hide loading state when not loading', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :loading="false"
          />
        </div>
      `)
      
      const loadingState = page.locator('.loading')
      await expect(loadingState).not.toBeVisible()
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
        
        await page.setContent(`
          <div id="app">
            <data-grid
              :data="${JSON.stringify(mockData)}"
              :columns="${JSON.stringify(mockColumns)}"
              :searchable="true"
              :pagination="true"
            />
          </div>
        `)
        
        const dataGrid = page.locator('.data-grid')
        await expect(dataGrid).toBeVisible()
        
        const table = page.locator('.grid-table')
        await expect(table).toBeVisible()
        
        const header = page.locator('.grid-header')
        await expect(header).toBeVisible()
      })
    }
  })

  // Accessibility Tests
  TEST.describe('Accessibility', () => {
    TEST('should have proper ARIA labels for sortable headers', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      const nameHeader = page.locator('.grid-thead th').filter({ hasText: 'Name' })
      const ariaLabel = await nameHeader.getAttribute('aria-label')
      expect(ariaLabel).toContain('Name')
    })

    TEST('should have proper ARIA labels for selection checkboxes', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :selectable="true"
          />
        </div>
      `)
      
      const selectAllCheckbox = page.locator('.grid-thead th.selection-col input[type="checkbox"]')
      const ariaLabel = await selectAllCheckbox.getAttribute('aria-label')
      expect(ariaLabel).toContain('Select all')
    })

    TEST('should be keyboard navigable', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(mockData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :searchable="true"
          />
        </div>
      `)
      
      const searchInput = page.locator('.search-box input')
      
      // Focus on search input
      await searchInput.focus()
      
      // Should be focused
      await expect(searchInput).toBeFocused()
    })
  })

  // Performance Tests
  TEST.describe('Performance', () => {
    TEST('should load DataGrid component within acceptable time', async ({ page }) => {
      const startTime = Date.now()
      
      await page.setContent(`
        <div id="app">
          <data-grid :data="${JSON.stringify(mockData)}" :columns="${JSON.stringify(mockColumns)}" />
        </div>
      `)
      
      await page.waitForSelector('.data-grid')
      
      const endTime = Date.now()
      const loadTime = endTime - startTime
      
      expect(loadTime).toBeLessThan(1000) // Should load in under 1 second
    })

    TEST('should handle large datasets without performance issues', async ({ page }) => {
      // Create large dataset
      const largeData = []
      for (let i = 1; i <= 100; i++) {
        largeData.push({
          id: i,
          name: `User ${i}`,
          email: `user${i}@example.com`,
          status: i % 3 === 0 ? 'active' : i % 3 === 1 ? 'inactive' : 'pending',
          role: i % 2 === 0 ? 'Admin' : 'User',
          createdAt: `2026-01-${String(i).padStart(2, '0')}`
        })
      }
      
      const startTime = Date.now()
      
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(largeData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :pagination="true"
            :items-per-page="10"
          />
        </div>
      `)
      
      await page.waitForSelector('.data-grid')
      
      const endTime = Date.now()
      const loadTime = endTime - startTime
      
      expect(loadTime).toBeLessThan(2000) // Should load in under 2 seconds
    })

    TEST('should handle search on large datasets efficiently', async ({ page }) => {
      // Create large dataset
      const largeData = []
      for (let i = 1; i <= 100; i++) {
        largeData.push({
          id: i,
          name: `User ${i}`,
          email: `user${i}@example.com`,
          status: 'active',
          role: 'User',
          createdAt: `2026-01-01`
        })
      }
      
      await page.setContent(`
        <div id="app">
          <data-grid
            :data="${JSON.stringify(largeData)}"
            :columns="${JSON.stringify(mockColumns)}"
            :searchable="true"
          />
        </div>
      `)
      
      const searchInput = page.locator('.search-box input')
      
      const startTime = Date.now()
      await searchInput.fill('User 50')
      await page.waitForTimeout(500) // Wait for debounce
      const endTime = Date.now()
      const searchTime = endTime - startTime
      
      expect(searchTime).toBeLessThan(1000) // Should search in under 1 second
      
      // Should filter to only User 50
      const dataRows = page.locator('.grid-tbody tr')
      await expect(dataRows).toHaveCount(1)
    })
  })
})
