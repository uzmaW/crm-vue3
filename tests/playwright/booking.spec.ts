import { test, expect } from '@playwright/test';

test.describe('Booking System', () => {
  test.beforeEach(async ({ page }) => {
    // Setup if needed
  });

  test.describe('Navigation', () => {
    test('should navigate to booking page', async ({ page }) => {
      await page.goto('/booking');
      await expect(page).toHaveURL(/booking/);
      await expect(page.locator('h1')).toContainText(/Booking|Schedule/i);
    });

    test('should navigate to calendar view', async ({ page }) => {
      await page.goto('/booking/calendar');
      await expect(page).toHaveURL(/booking\/calendar/);
    });

    test('should navigate to schedule view', async ({ page }) => {
      await page.goto('/booking/schedule');
      await expect(page).toHaveURL(/booking\/schedule/);
    });
  });

  test.describe('Booking List', () => {
    test('should display booking list header', async ({ page }) => {
      await page.goto('/booking');
      const header = page.locator('.page-header, .view-header');
      await expect(header).toBeVisible();
    });

    test('should display booking table', async ({ page }) => {
      await page.goto('/booking');
      const table = page.locator('table, .data-grid');
      await expect(table).toBeVisible();
    });

    test('should display booking rows', async ({ page }) => {
      await page.goto('/booking');
      const rows = page.locator('tr, .grid-tbody tr');
      await expect(rows).toHaveCount(6); // 5 bookings + header
    });

    test('should display booking columns', async ({ page }) => {
      await page.goto('/booking');
      const headerCells = page.locator('th, .grid-thead th');
      await expect(headerCells).toHaveCount(7); // id, title, start, end, status, organizer, location, actions
    });

    test('should display booking status with colors', async ({ page }) => {
      await page.goto('/booking');
      const statusCells = page.locator('td, .grid-tbody td').filter({ hasText: /confirmed|pending|cancelled/i });
      await expect(statusCells).toHaveCount(5);
    });

    test('should display booking actions', async ({ page }) => {
      await page.goto('/booking');
      const actionButtons = page.locator('.btn, button').filter({ hasText: /Edit|View|Cancel|Delete/i });
      await expect(actionButtons).toHaveCount(10); // 2 actions per booking * 5 bookings
    });
  });

  test.describe('Calendar View', () => {
    test('should display calendar component', async ({ page }) => {
      await page.goto('/booking/calendar');
      const calendar = page.locator('.calendar, .fc');
      await expect(calendar).toBeVisible();
    });

    test('should display calendar header', async ({ page }) => {
      await page.goto('/booking/calendar');
      const header = page.locator('.fc-header, .calendar-header');
      await expect(header).toBeVisible();
    });

    test('should display calendar grid', async ({ page }) => {
      await page.goto('/booking/calendar');
      const grid = page.locator('.fc-view, .calendar-grid');
      await expect(grid).toBeVisible();
    });

    test('should display events on calendar', async ({ page }) => {
      await page.goto('/booking/calendar');
      const events = page.locator('.fc-event, .calendar-event');
      await expect(events).toHaveCount(5);
    });

    test('should display event colors', async ({ page }) => {
      await page.goto('/booking/calendar');
      const events = page.locator('.fc-event, .calendar-event');
      const firstEvent = events.first();
      await expect(firstEvent).toHaveAttribute('style', /color/);
    });

    test('should navigate between calendar views', async ({ page }) => {
      await page.goto('/booking/calendar');
      
      // Check if view buttons exist
      const viewButtons = page.locator('.fc-button, button').filter({ hasText: /month|week|day|today/i });
      await expect(viewButtons).toHaveCount(4);
    });

    test('should navigate to next/previous month', async ({ page }) => {
      await page.goto('/booking/calendar');
      
      const nextButton = page.locator('.fc-prev-button, button').filter({ hasText: /next|>/i });
      const prevButton = page.locator('.fc-next-button, button').filter({ hasText: /prev|</i });
      
      await expect(nextButton).toBeVisible();
      await expect(prevButton).toBeVisible();
    });
  });

  test.describe('Schedule View', () => {
    test('should display schedule slots', async ({ page }) => {
      await page.goto('/booking/schedule');
      const slots = page.locator('.slot, .time-slot');
      await expect(slots).toHaveCount(10); // Example: 10 slots
    });

    test('should display time slots', async ({ page }) => {
      await page.goto('/booking/schedule');
      const timeCells = page.locator('.slot-time, .time-cell');
      await expect(timeCells).toHaveCount(6); // 6 time slots
    });

    test('should show available and booked slots', async ({ page }) => {
      await page.goto('/booking/schedule');
      const availableSlots = page.locator('.slot:not(.booked), .time-slot:not(.booked)');
      const bookedSlots = page.locator('.slot.booked, .time-slot.booked');
      
      await expect(availableSlots).toHaveCount(4);
      await expect(bookedSlots).toHaveCount(2);
    });

    test('should display slot booking information', async ({ page }) => {
      await page.goto('/booking/schedule');
      const bookedSlot = page.locator('.slot.booked, .time-slot.booked').first();
      await expect(bookedSlot).toHaveText(/Team Meeting|Client Call/i);
    });

    test('should allow selecting a slot', async ({ page }) => {
      await page.goto('/booking/schedule');
      const availableSlot = page.locator('.slot:not(.booked), .time-slot:not(.booked)').first();
      await availableSlot.click();
      
      // Should show booking modal or form
      const modal = page.locator('.modal, .dialog, .booking-form');
      await expect(modal).toBeVisible();
    });
  });

  test.describe('Booking Creation', () => {
    test('should display create booking button', async ({ page }) => {
      await page.goto('/booking');
      const createButton = page.locator('.btn-primary, button').filter({ hasText: /Create|New|Add/i });
      await expect(createButton).toBeVisible();
    });

    test('should open booking form when create button clicked', async ({ page }) => {
      await page.goto('/booking');
      const createButton = page.locator('.btn-primary, button').filter({ hasText: /Create|New|Add/i });
      await createButton.click();
      
      const form = page.locator('.booking-form, .modal');
      await expect(form).toBeVisible();
    });

    test('should display form fields', async ({ page }) => {
      // Mock API
      await page.route('**/booking/create', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ success: true, booking: { id: 1, title: 'New Booking' } })
        });
      });

      await page.goto('/booking');
      const createButton = page.locator('.btn-primary, button').filter({ hasText: /Create|New|Add/i });
      await createButton.click();

      const form = page.locator('.booking-form, .modal');
      await expect(form.locator('input[name="title"], input[name*="title"], input[type="text"]')).toHaveCount(1);
      await expect(form.locator('input[type="datetime-local"], input[type="date"]')).toHaveCount(2); // start and end
      await expect(form.locator('select[name="location"], input[name*="location"]')).toHaveCount(1);
    });

    test('should submit booking form', async ({ page }) => {
      // Mock API
      await page.route('**/booking/create', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ 
            success: true, 
            booking: { 
              id: 999, 
              title: 'Test Booking',
              start_time: '2026-07-10T10:00:00',
              end_time: '2026-07-10T11:00:00',
              status: 'confirmed',
              color: '#3b82f6'
            }
          })
        });
      });

      await page.goto('/booking');
      const createButton = page.locator('.btn-primary, button').filter({ hasText: /Create|New|Add/i });
      await createButton.click();

      const form = page.locator('.booking-form, .modal');
      await form.locator('input[name="title"], input[type="text"]').first().fill('Test Booking');
      await form.locator('input[type="datetime-local"]').first().fill('2026-07-10T10:00:00');
      await form.locator('input[type="datetime-local"]').nth(1).fill('2026-07-10T11:00:00');
      
      const submitButton = form.locator('.btn-primary, button[type="submit"]').first();
      await submitButton.click();

      // Should close modal and show success message
      await expect(form).toBeHidden();
      
      // Check if new booking appears in list
      const newBooking = page.locator('tr, .grid-tbody tr').filter({ hasText: /Test Booking/i });
      await expect(newBooking).toBeVisible();
    });

    test('should show validation errors', async ({ page }) => {
      await page.goto('/booking');
      const createButton = page.locator('.btn-primary, button').filter({ hasText: /Create|New|Add/i });
      await createButton.click();

      const form = page.locator('.booking-form, .modal');
      const submitButton = form.locator('.btn-primary, button[type="submit"]').first();
      await submitButton.click();

      // Should show validation errors
      const errors = page.locator('.error, .help-block, .validation-error');
      await expect(errors).toHaveCount(2); // title, start_time, end_time required
    });
  });

  test.describe('Booking Actions', () => {
    test('should view booking details', async ({ page }) => {
      await page.goto('/booking');
      const viewButton = page.locator('.btn, button').filter({ hasText: /View/i }).first();
      await viewButton.click();
      
      const detailsModal = page.locator('.modal, .dialog');
      await expect(detailsModal).toBeVisible();
    });

    test('should edit booking', async ({ page }) => {
      await page.route('**/booking/reschedule', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ success: true, message: 'Rescheduled' })
        });
      });

      await page.goto('/booking');
      const editButton = page.locator('.btn, button').filter({ hasText: /Edit|Reschedule/i }).first();
      await editButton.click();
      
      const editForm = page.locator('.modal, .dialog');
      await expect(editForm).toBeVisible();
      
      // Change time
      await editForm.locator('input[type="datetime-local"]').first().fill('2026-07-10T10:00:00');
      await editForm.locator('.btn-primary, button[type="submit"]').first().click();
      
      await expect(editForm).toBeHidden();
    });

    test('should cancel booking', async ({ page }) => {
      await page.route('**/booking/cancel', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({ success: true, message: 'Cancelled' })
        });
      });

      await page.goto('/booking');
      const cancelButton = page.locator('.btn, button').filter({ hasText: /Cancel/i }).first();
      await cancelButton.click();
      
      // Should confirm
      const confirmButton = page.locator('.btn-danger, button').filter({ hasText: /Confirm|Yes/i });
      await confirmButton.click();
      
      // Should update status
      const firstRow = page.locator('tr, .grid-tbody tr').nth(1);
      await expect(firstRow).toHaveText(/cancelled/i);
    });
  });

  test.describe('Filters and Search', () => {
    test('should filter by status', async ({ page }) => {
      await page.goto('/booking');
      const filterSelect = page.locator('select[name="status"], select.filter-select');
      await filterSelect.selectOption('confirmed');
      
      const rows = page.locator('tr, .grid-tbody tr');
      // Should show only confirmed bookings
      const visibleRows = await rows.count();
      expect(visibleRows).toBeGreaterThan(1);
    });

    test('should search bookings', async ({ page }) => {
      await page.goto('/booking');
      const searchInput = page.locator('input[type="search"], input.search-box');
      await searchInput.fill('Team Meeting');
      
      const rows = page.locator('tr, .grid-tbody tr');
      const visibleRows = await rows.count();
      expect(visibleRows).toBe(2); // header + 1 matching row
    });

    test('should clear search', async ({ page }) => {
      await page.goto('/booking');
      const searchInput = page.locator('input[type="search"], input.search-box');
      await searchInput.fill('Team Meeting');
      await searchInput.clear();
      
      const rows = page.locator('tr, .grid-tbody tr');
      const visibleRows = await rows.count();
      expect(visibleRows).toBe(6); // header + all bookings
    });
  });

  test.describe('Statistics', () => {
    test('should display booking statistics', async ({ page }) => {
      await page.goto('/booking');
      const stats = page.locator('.stats, .dashboard-stats');
      await expect(stats).toBeVisible();
    });

    test('should display total bookings count', async ({ page }) => {
      await page.goto('/booking');
      const totalStat = page.locator('.stat').filter({ hasText: /Total/i });
      await expect(totalStat).toHaveText('5');
    });

    test('should display confirmed bookings count', async ({ page }) => {
      await page.goto('/booking');
      const confirmedStat = page.locator('.stat').filter({ hasText: /Confirmed/i });
      await expect(confirmedStat).toHaveText('4');
    });

    test('should display pending bookings count', async ({ page }) => {
      await page.goto('/booking');
      const pendingStat = page.locator('.stat').filter({ hasText: /Pending/i });
      await expect(pendingStat).toHaveText('1');
    });
  });

  test.describe('API Integration', () => {
    test('should fetch bookings from API', async ({ page }) => {
      // Mock API
      await page.route('/api/booking/index', route => {
        route.fulfill({
          status: 200,
          contentType: 'application/json',
          body: JSON.stringify({
            success: true,
            bookings: [
              { id: 1, title: 'Mock Booking', start_time: '2026-07-10T10:00:00', end_time: '2026-07-10T11:00:00', date: '2026-07-10', status: 'confirmed', color: '#3b82f6' }
            ],
            stats: { total: 1, confirmed: 1, pending: 0, cancelled: 0 }
          })
        });
      });

      await page.goto('/booking');
      const rows = page.locator('tr, .grid-tbody tr');
      await expect(rows).toHaveCount(2); // header + 1 booking
    });

    test('should handle API errors', async ({ page }) => {
      // Mock API error
      await page.route('/api/booking/index', route => {
        route.fulfill({
          status: 500,
          contentType: 'application/json',
          body: JSON.stringify({ success: false, message: 'Server error' })
        });
      });

      await page.goto('/booking');
      // Should load mock data
      const rows = page.locator('tr, .grid-tbody tr');
      await expect(rows).toHaveCount(6); // header + 5 mock bookings
    });
  });

  test.describe('Responsive Design', () => {
    test('should adjust layout on mobile', async ({ page }) => {
      await page.setViewportSize({ width: 640, height: 480 });
      await page.goto('/booking');
      
      const table = page.locator('table, .data-grid');
      // Should be scrollable or stacked
      await expect(table).toHaveCSS('overflow-x', 'auto');
    });

    test('should hide some columns on mobile', async ({ page }) => {
      await page.setViewportSize({ width: 640, height: 480 });
      await page.goto('/booking');
      
      const headerCells = page.locator('th, .grid-thead th');
      const visibleCells = await headerCells.count();
      expect(visibleCells).toBeLessThan(7); // Some columns hidden
    });

    test('should have mobile-friendly calendar', async ({ page }) => {
      await page.setViewportSize({ width: 640, height: 480 });
      await page.goto('/booking/calendar');
      
      const calendar = page.locator('.calendar, .fc');
      await expect(calendar).toBeVisible();
    });
  });

  test.describe('Accessibility', () => {
    test('should have proper heading structure', async ({ page }) => {
      await page.goto('/booking');
      const headings = page.locator('h1, h2, h3');
      await expect(headings).toHaveCount(3); // h1 + h2 + h3
    });

    test('should have labeled form fields', async ({ page }) => {
      await page.goto('/booking');
      const createButton = page.locator('.btn-primary, button').filter({ hasText: /Create|New|Add/i });
      await createButton.click();
      
      const form = page.locator('.booking-form, .modal');
      const labels = form.locator('label');
      await expect(labels).toHaveCount(5); // title, start, end, location, description
    });

    test('should have keyboard navigable calendar', async ({ page }) => {
      await page.goto('/booking/calendar');
      const calendar = page.locator('.calendar, .fc');
      await calendar.focus();
      
      // Should be able to navigate with arrow keys
      await page.keyboard.press('ArrowRight');
      await expect(calendar).toBeFocused();
    });
  });
});
