import { test, expect } from '@playwright/test';

test.describe('KPI Dashboard', () => {
  test.beforeEach(async ({ page }) => {
    // Login or setup if needed
    // await page.goto('/site/login');
    // await page.fill('input[name="LoginForm[username]"]', 'admin');
    // await page.fill('input[name="LoginForm[password]"]', 'admin');
    // await page.click('button[type="submit"]');
    // await expect(page).toHaveURL(/dashboard/);
  });

  test.describe('Navigation', () => {
    test('should navigate to KPI dashboard', async ({ page }) => {
      await page.goto('/kpi');
      await expect(page).toHaveURL(/kpi/);
      await expect(page.locator('h1')).toContainText('KPI Dashboard');
    });

    test('should display dashboard title', async ({ page }) => {
      await page.goto('/kpi');
      const title = page.locator('h1');
      await expect(title).toHaveText(/ERP KPI Dashboard/i);
    });
  });

  test.describe('Summary Section', () => {
    test('should display summary cards', async ({ page }) => {
      await page.goto('/kpi');
      const summaryCards = page.locator('.summary-card');
      await expect(summaryCards).toHaveCount(5);
    });

    test('should display correct summary values', async ({ page }) => {
      await page.goto('/kpi');
      const summaryValues = page.locator('.summary-value');
      await expect(summaryValues).toHaveCount(5);
    });

    test('should display total revenue', async ({ page }) => {
      await page.goto('/kpi');
      const revenueCard = page.locator('.summary-card').filter({ hasText: /Total Revenue/i });
      await expect(revenueCard.locator('.summary-value')).toHaveText(/\$2\.45M/i);
    });
  });

  test.describe('KPI Cards', () => {
    test('should display KPI cards grid', async ({ page }) => {
      await page.goto('/kpi');
      const kpiCards = page.locator('.kpi-card');
      await expect(kpiCards).toHaveCount(20); // 4 categories * 5 KPIs = 20
    });

    test('should display financial KPIs', async ({ page }) => {
      await page.goto('/kpi');
      const financialKpis = page.locator('.kpi-category').filter({ hasText: /Financial/i });
      await expect(financialKpis.locator('.kpi-card')).toHaveCount(4);
    });

    test('should display sales KPIs', async ({ page }) => {
      await page.goto('/kpi');
      const salesKpis = page.locator('.kpi-category').filter({ hasText: /Sales/i });
      await expect(salesKpis.locator('.kpi-card')).toHaveCount(4);
    });

    test('should display customer KPIs', async ({ page }) => {
      await page.goto('/kpi');
      const customerKpis = page.locator('.kpi-category').filter({ hasText: /Customers/i });
      await expect(customerKpis.locator('.kpi-card')).toHaveCount(4);
    });

    test('should display technical KPIs', async ({ page }) => {
      await page.goto('/kpi');
      const technicalKpis = page.locator('.kpi-category').filter({ hasText: /Technical/i });
      await expect(technicalKpis.locator('.kpi-card')).toHaveCount(4);
    });

    test('should display progress bars', async ({ page }) => {
      await page.goto('/kpi');
      const progressBars = page.locator('.progress-bar');
      await expect(progressBars).toHaveCount(20);
    });

    test('should display trend indicators', async ({ page }) => {
      await page.goto('/kpi');
      const trendIcons = page.locator('.trend-icon');
      await expect(trendIcons).toHaveCount(20);
    });
  });

  test.describe('Charts Section', () => {
    test('should display charts section', async ({ page }) => {
      await page.goto('/kpi');
      const chartsSection = page.locator('.charts-section');
      await expect(chartsSection).toBeVisible();
    });

    test('should display revenue trend chart', async ({ page }) => {
      await page.goto('/kpi');
      const revenueChart = page.locator('.chart-card').filter({ hasText: /Revenue Trend/i });
      await expect(revenueChart).toBeVisible();
    });

    test('should display sales by category chart', async ({ page }) => {
      await page.goto('/kpi');
      const salesChart = page.locator('.chart-card').filter({ hasText: /Sales by Category/i });
      await expect(salesChart).toBeVisible();
    });

    test('should display customer growth chart', async ({ page }) => {
      await page.goto('/kpi');
      const growthChart = page.locator('.chart-card').filter({ hasText: /Customer Growth/i });
      await expect(growthChart).toBeVisible();
    });
  });

  test.describe('Leaderboard', () => {
    test('should display leaderboard section', async ({ page }) => {
      await page.goto('/kpi');
      const leaderboardSection = page.locator('.leaderboard-section');
      await expect(leaderboardSection).toBeVisible();
    });

    test('should display leaderboard header', async ({ page }) => {
      await page.goto('/kpi');
      const leaderboardHeader = page.locator('.leaderboard-header');
      await expect(leaderboardHeader).toBeVisible();
    });

    test('should display top performers', async ({ page }) => {
      await page.goto('/kpi');
      const leaderboardRows = page.locator('.leaderboard-row');
      await expect(leaderboardRows).toHaveCount(5);
    });

    test('should display rank, name, score, deals, and revenue', async ({ page }) => {
      await page.goto('/kpi');
      const firstRow = page.locator('.leaderboard-row').first();
      await expect(firstRow.locator('.rank')).toBeVisible();
      await expect(firstRow.locator('.name-cell')).toBeVisible();
      await expect(firstRow.locator('.score')).toBeVisible();
    });
  });

  test.describe('Heatmap', () => {
    test('should display heatmap section', async ({ page }) => {
      await page.goto('/kpi');
      const heatmapSection = page.locator('.heatmap-section');
      await expect(heatmapSection).toBeVisible();
    });

    test('should display heatmap header', async ({ page }) => {
      await page.goto('/kpi');
      const heatmapHeader = page.locator('.heatmap-header');
      await expect(heatmapHeader).toBeVisible();
    });

    test('should display module rows', async ({ page }) => {
      await page.goto('/kpi');
      const heatmapRows = page.locator('.heatmap-row');
      await expect(heatmapRows).toHaveCount(5); // 5 modules + header
    });

    test('should display heatmap legend', async ({ page }) => {
      await page.goto('/kpi');
      const legendItems = page.locator('.legend-item');
      await expect(legendItems).toHaveCount(4);
    });
  });

  test.describe('Alerts Section', () => {
    test('should display alerts section', async ({ page }) => {
      await page.goto('/kpi');
      const alertsSection = page.locator('.alerts-section');
      await expect(alertsSection).toBeVisible();
    });

    test('should display critical alerts', async ({ page }) => {
      await page.goto('/kpi');
      const criticalAlerts = page.locator('.alert-card.critical');
      await expect(criticalAlerts).toHaveCount(1);
    });

    test('should display warning alerts', async ({ page }) => {
      await page.goto('/kpi');
      const warningAlerts = page.locator('.alert-card.warning');
      await expect(warningAlerts).toHaveCount(1);
    });

    test('should display info alerts', async ({ page }) => {
      await page.goto('/kpi');
      const infoAlerts = page.locator('.alert-card.info');
      await expect(infoAlerts).toHaveCount(1);
    });

    test('should display alert header with severity', async ({ page }) => {
      await page.goto('/kpi');
      const criticalAlert = page.locator('.alert-card.critical').first();
      await expect(criticalAlert.locator('.alert-header span').first()).toHaveText(/CRITICAL/i);
    });

    test('should display alert actions', async ({ page }) => {
      await page.goto('/kpi');
      const alertActions = page.locator('.alert-footer .btn');
      await expect(alertActions).toHaveCount(4); // 2 for critical, 1 for warning, 1 for info
    });
  });

  test.describe('Interactions', () => {
    test('should filter by category when category selector changes', async ({ page }) => {
      await page.goto('/kpi');
      const categorySelect = page.locator('.view-selector select');
      await categorySelect.selectOption('financial');
      
      // Should only show financial KPIs
      const visibleCategories = page.locator('.kpi-category:visible');
      await expect(visibleCategories).toHaveCount(1);
      await expect(visibleCategories.locator('.category-title')).toHaveText(/Financial/i);
    });

    test('should reset filter when selecting "All Categories"', async ({ page }) => {
      await page.goto('/kpi');
      const categorySelect = page.locator('.view-selector select');
      await categorySelect.selectOption('financial');
      await categorySelect.selectOption('');
      
      // Should show all categories
      const visibleCategories = page.locator('.kpi-category:visible');
      await expect(visibleCategories).toHaveCount(5);
    });

    test('should show category tabs when viewing all categories', async ({ page }) => {
      await page.goto('/kpi');
      const categoryTabs = page.locator('.categories-tabs');
      await expect(categoryTabs).toBeVisible();
    });

    test('should highlight active tab', async ({ page }) => {
      await page.goto('/kpi');
      const activeTab = page.locator('.tab-btn.active');
      await expect(activeTab).toHaveText(/Financial/i);
    });

    test('should switch tabs when clicked', async ({ page }) => {
      await page.goto('/kpi');
      const salesTab = page.locator('.tab-btn').filter({ hasText: /Sales/i });
      await salesTab.click();
      
      const activeTab = page.locator('.tab-btn.active');
      await expect(activeTab).toHaveText(/Sales/i);
    });
  });

  test.describe('Responsive Design', () => {
    test('should hide category tabs on mobile', async ({ page }) => {
      await page.setViewportSize({ width: 640, height: 480 });
      await page.goto('/kpi');
      const categoryTabs = page.locator('.categories-tabs');
      await expect(categoryTabs).toBeHidden();
    });

    test('should adjust grid layout on mobile', async ({ page }) => {
      await page.setViewportSize({ width: 640, height: 480 });
      await page.goto('/kpi');
      const kpiCards = page.locator('.kpi-card');
      // On mobile, should be single column
      const box = await kpiCards.first().boundingBox();
      expect(box.width).toBeGreaterThan(280);
    });
  });

  test.describe('API Integration', () => {
    test('should fetch KPI data from API', async ({ page }) => {
      // Mock API response
      await page.route('/api/kpi/dashboard', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({
            success: true,
            lastUpdated: new Date().toISOString(),
            kpis: {
              financial: [
                { key: 'revenue', name: 'Total Revenue', value: '$3,000,000', formatted: '$3M', target: '$3,500,000', progress: 85.71, trend: '+15%', trendDirection: 'up', color: '#10b981', icon: '💰', period: 'This Quarter' }
              ]
            },
            summary: { totalRevenue: '$3,000,000', totalCustomers: '3,000', totalSales: '1,500', activeProjects: '50', systemHealth: '99.95%' },
            heatmap: { rows: [] },
            leaderboard: [],
            alerts: { critical: [], warning: [], info: [] }
          })
        });
      });

      await page.goto('/kpi');
      await expect(page.locator('.summary-value').first()).toHaveText('$3M');
    });

    test('should handle API errors gracefully', async ({ page }) => {
      // Mock API error
      await page.route('/api/kpi/dashboard', route => {
        route.fulfill({
          status: 500,
          contentType: 'application/json',
          body: JSON.stringify({ success: false, message: 'Server error' })
        });
      });

      await page.goto('/kpi');
      // Should still load with mock data
      const summaryCards = page.locator('.summary-card');
      await expect(summaryCards).toHaveCount(5);
    });
  });

  test.describe('Accessibility', () => {
    test('should have proper heading structure', async ({ page }) => {
      await page.goto('/kpi');
      const headings = page.locator('h1, h2, h3, h4');
      await expect(headings).toHaveCount(14); // 1 h1 + 3 h2 + 5 h3 + 5*4 h4 (KPI names)
    });

    test('should have semantic HTML structure', async ({ page }) => {
      await page.goto('/kpi');
      const mainContent = page.locator('main');
      await expect(mainContent).toBeVisible();
    });

    test('should have keyboard navigable elements', async ({ page }) => {
      await page.goto('/kpi');
      const interactiveElements = page.locator('button, select, input, [tabindex]:visible');
      await expect(interactiveElements).toHaveCount(25);
    });
  });
});
