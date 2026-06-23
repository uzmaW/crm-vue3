import { test, expect } from '@playwright/test';

test.describe('Authentication', () => {
  test.describe('Login', () => {
    test('should display login form', async ({ page }) => {
      await page.goto('/site/login');
      await expect(page.locator('input[name="LoginForm[username]"]')).toBeVisible();
      await expect(page.locator('input[name="LoginForm[password]"]')).toBeVisible();
      await expect(page.locator('button[type="submit"]')).toBeVisible();
    });

    test('should show validation errors for empty fields', async ({ page }) => {
      await page.goto('/site/login');
      await page.click('button[type="submit"]');
      await expect(page.locator('.help-block')).toBeVisible();
    });

    test('should navigate to forgot password', async ({ page }) => {
      await page.goto('/site/login');
      await page.click('text=Forgot your password');
      await expect(page).toHaveURL(/request-password-reset/);
    });
  });

  test.describe('Signup', () => {
    test('should display signup form', async ({ page }) => {
      await page.goto('/site/signup');
      await expect(page.locator('input[name="SignupForm[username]"]')).toBeVisible();
      await expect(page.locator('input[name="SignupForm[email]"]')).toBeVisible();
      await expect(page.locator('input[name="SignupForm[password]"]')).toBeVisible();
    });

    test('should show validation errors for invalid email', async ({ page }) => {
      await page.goto('/site/signup');
      await page.fill('input[name="SignupForm[username]"]', 'testuser');
      await page.fill('input[name="SignupForm[email]"]', 'invalid-email');
      await page.click('button[type="submit"]');
      await expect(page.locator('.help-block')).toBeVisible();
    });
  });
});

test.describe('Contact Form', () => {
  test('should display contact form', async ({ page }) => {
    await page.goto('/site/contact');
    await expect(page.locator('input[name="ContactForm[name]"]')).toBeVisible();
    await expect(page.locator('input[name="ContactForm[email]"]')).toBeVisible();
    await expect(page.locator('textarea[name="ContactForm[body]"]')).toBeVisible();
  });

  test('should show validation errors for empty fields', async ({ page }) => {
    await page.goto('/site/contact');
    await page.click('button[type="submit"]');
    await expect(page.locator('.help-block')).toBeVisible();
  });
});
