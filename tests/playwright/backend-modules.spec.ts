import { test, expect } from '@playwright/test';

// These tests require authentication
// Run with: npx playwright test --project=chromium

test.describe('Tenant Management', () => {
  test.beforeEach(async ({ page }) => {
    // Login first
    await page.goto('/site/login');
    await page.fill('input[name="LoginForm[username]"]', 'admin');
    await page.fill('input[name="LoginForm[password]"]', 'admin123');
    await page.click('button[type="submit"]');
    await page.waitForURL('/');
  });

  test('should display tenant list', async ({ page }) => {
    await page.goto('/tenant/tenant/index');
    await expect(page.locator('h1')).toContainText('Tenants');
  });

  test('should show create tenant form', async ({ page }) => {
    await page.goto('/tenant/tenant/create');
    await expect(page.locator('input[name="Tenant[name]"]')).toBeVisible();
    await expect(page.locator('input[name="Tenant[domain]"]')).toBeVisible();
    await expect(page.locator('input[name="Tenant[slug]"]')).toBeVisible();
  });
});

test.describe('CRM Module', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/site/login');
    await page.fill('input[name="LoginForm[username]"]', 'admin');
    await page.fill('input[name="LoginForm[password]"]', 'admin123');
    await page.click('button[type="submit"]');
    await page.waitForURL('/');
  });

  test('should display contacts list', async ({ page }) => {
    await page.goto('/crm/contact/index');
    await expect(page.locator('h1')).toContainText('Contacts');
  });

  test('should show create contact form', async ({ page }) => {
    await page.goto('/crm/contact/create');
    await expect(page.locator('input[name="Contact[first_name]"]')).toBeVisible();
    await expect(page.locator('input[name="Contact[last_name]"]')).toBeVisible();
    await expect(page.locator('input[name="Contact[email]"]')).toBeVisible();
  });

  test('should display companies list', async ({ page }) => {
    await page.goto('/crm/company/index');
    await expect(page.locator('h1')).toContainText('Companies');
  });

  test('should display deals list', async ({ page }) => {
    await page.goto('/crm/deal/index');
    await expect(page.locator('h1')).toContainText('Deals');
  });
});

test.describe('Page Management', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/site/login');
    await page.fill('input[name="LoginForm[username]"]', 'admin');
    await page.fill('input[name="LoginForm[password]"]', 'admin123');
    await page.click('button[type="submit"]');
    await page.waitForURL('/');
  });

  test('should display pages list', async ({ page }) => {
    await page.goto('/page/page/index');
    await expect(page.locator('h1')).toContainText('Pages');
  });

  test('should show create page form', async ({ page }) => {
    await page.goto('/page/page/create');
    await expect(page.locator('input[name="Page[title]"]')).toBeVisible();
    await expect(page.locator('input[name="Page[slug]"]')).toBeVisible();
    await expect(page.locator('textarea[name="Page[content]"]')).toBeVisible();
  });
});

test.describe('AI Chat Module', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/site/login');
    await page.fill('input[name="LoginForm[username]"]', 'admin');
    await page.fill('input[name="LoginForm[password]"]', 'admin123');
    await page.click('button[type="submit"]');
    await page.waitForURL('/');
  });

  test('should display chat sessions', async ({ page }) => {
    await page.goto('/ai-chat/chat/index');
    await expect(page.locator('h1')).toContainText('AI Chat');
  });
});
