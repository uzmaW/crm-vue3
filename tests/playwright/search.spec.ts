import { test, expect } from '@playwright/test';

// Tests for the RAG search interface
// Requires authentication

test.describe('RAG Search', () => {
  test.beforeEach(async ({ page }) => {
    // Login
    await page.goto('/site/login');
    await page.fill('input[name="LoginForm[username]"]', 'admin');
    await page.fill('input[name="LoginForm[password]"]', 'admin123');
    await page.click('button[type="submit"]');
    await page.waitForURL('/');
  });

  test('should display search page', async ({ page }) => {
    await page.goto('/rag/search/index');
    await expect(page.locator('h1')).toContainText('Search');
    await expect(page.locator('input[name="q"]')).toBeVisible();
  });

  test('should show search form', async ({ page }) => {
    await page.goto('/rag/search/index');
    await expect(page.locator('form')).toBeVisible();
    await expect(page.locator('button[type="submit"]')).toBeVisible();
  });

  test('should perform search', async ({ page }) => {
    await page.goto('/rag/search/index');
    await page.fill('input[name="q"]', 'test query');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    await expect(page.locator('.rag-search')).toBeVisible();
  });

  test('should show empty state for no results', async ({ page }) => {
    await page.goto('/rag/search/index?q=nonexistentquery12345');
    await expect(page.locator('.alert-info')).toBeVisible();
  });

  test('should display knowledge bases', async ({ page }) => {
    await page.goto('/rag/search/index');
    await expect(page.locator('.card')).toBeVisible();
  });
});

test.describe('Knowledge Base Management', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/site/login');
    await page.fill('input[name="LoginForm[username]"]', 'admin');
    await page.fill('input[name="LoginForm[password]"]', 'admin123');
    await page.click('button[type="submit"]');
    await page.waitForURL('/');
  });

  test('should display knowledge base list', async ({ page }) => {
    await page.goto('/rag/rag/index');
    await expect(page.locator('h1')).toContainText('Knowledge Bases');
  });

  test('should show create form', async ({ page }) => {
    await page.goto('/rag/rag/create-knowledge-base');
    await expect(page.locator('input[name="KnowledgeBase[name]"]')).toBeVisible();
  });
});
