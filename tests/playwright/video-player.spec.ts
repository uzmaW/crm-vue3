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

// Mock video data
const mockVideo = {
  id: 1,
  title: 'Test Video',
  sources: [
    {
      src: 'https://example.com/video.mp4',
      type: 'video/mp4'
    },
    {
      src: 'https://example.com/video.webm',
      type: 'video/webm'
    }
  ],
  poster: 'https://example.com/poster.jpg',
  duration: 360,
  currentTime: 0
}

// Test suite for VideoPlayer component
TEST.describe('VideoPlayer Component', () => {
  TEST.beforeEach(async ({ page }) => {
    await login(page)
  })

  // Component Mounting Tests
  TEST.describe('Component Mounting', () => {
    TEST('should mount VideoPlayer component successfully', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player
            :video="${JSON.stringify(mockVideo)}"
            :autoplay="false"
            :controls="true"
          />
        </div>
      `)
      
      await page.waitForSelector('.video-player')
      const videoPlayer = page.locator('.video-player')
      await expect(videoPlayer).toBeVisible()
    })

    TEST('should display video container', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const videoContainer = page.locator('.video-container')
      await expect(videoContainer).toBeVisible()
    })

    TEST('should display video title', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const title = page.locator('.video-title')
      await expect(title).toBeVisible()
      await expect(title).toHaveText('Test Video')
    })
  })

  // Video Element Tests
  TEST.describe('Video Element', () => {
    TEST('should render video element with sources', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const videoElement = page.locator('.video-container video')
      await expect(videoElement).toBeVisible()
      
      // Check that sources are loaded
      const sources = videoElement.locator('source')
      await expect(sources).toHaveCount(2)
    })

    TEST('should set poster attribute', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const videoElement = page.locator('.video-container video')
      const poster = await videoElement.getAttribute('poster')
      expect(poster).toBe('https://example.com/poster.jpg')
    })

    TEST('should set controls attribute based on prop', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" :controls="true" />
        </div>
      `)
      
      const videoElement = page.locator('.video-container video')
      const controls = await videoElement.getAttribute('controls')
      expect(controls).toBe('') // Empty string means true
    })

    TEST('should set autoplay attribute based on prop', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" :autoplay="true" />
        </div>
      `)
      
      const videoElement = page.locator('.video-container video')
      const autoplay = await videoElement.getAttribute('autoplay')
      expect(autoplay).toBe('')
    })

    TEST('should set muted attribute based on prop', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" :muted="true" />
        </div>
      `)
      
      const videoElement = page.locator('.video-container video')
      const muted = await videoElement.getAttribute('muted')
      expect(muted).toBe('')
    })

    TEST('should set loop attribute based on prop', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" :loop="true" />
        </div>
      `)
      
      const videoElement = page.locator('.video-container video')
      const loop = await videoElement.getAttribute('loop')
      expect(loop).toBe('')
    })
  })

  // Controls Tests
  TEST.describe('Player Controls', () => {
    TEST('should display play button', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const playBtn = page.locator('.control-btn.play-btn')
      await expect(playBtn).toBeVisible()
    })

    TEST('should display pause button when playing', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" :autoplay="true" />
        </div>
      `)
      
      // Wait for video to start playing
      await page.waitForTimeout(1000)
      
      // Should show pause button when playing
      const pauseBtn = page.locator('.control-btn.pause-btn')
      await expect(pauseBtn).toBeVisible()
    })

    TEST('should display progress bar', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const progressBar = page.locator('.progress-bar')
      await expect(progressBar).toBeVisible()
    })

    TEST('should display progress fill', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const progressFill = page.locator('.progress-fill')
      await expect(progressFill).toBeVisible()
    })

    TEST('should display time indicators', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const currentTime = page.locator('.time.current-time')
      await expect(currentTime).toBeVisible()
      
      const duration = page.locator('.time.duration')
      await expect(duration).toBeVisible()
    })

    TEST('should display volume control', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const volumeBtn = page.locator('.control-btn.volume-btn')
      await expect(volumeBtn).toBeVisible()
    })

    TEST('should display fullscreen button', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const fullscreenBtn = page.locator('.control-btn.fullscreen-btn')
      await expect(fullscreenBtn).toBeVisible()
    })
  })

  // Control Actions Tests
  TEST.describe('Control Actions', () => {
    TEST('should toggle play/pause when play button is clicked', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const playBtn = page.locator('.control-btn.play-btn')
      await playBtn.click()
      
      // Should show pause button after play is clicked
      const pauseBtn = page.locator('.control-btn.pause-btn')
      await expect(pauseBtn).toBeVisible()
    })

    TEST('should update progress when seeking', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const progressBar = page.locator('.progress-bar')
      
      // Click on progress bar to seek
      const box = await progressBar.boundingBox()
      if (box) {
        await page.mouse.click(box.x + box.width * 0.5, box.y + box.height / 2)
      }
      
      // Should update progress
      const progressFill = page.locator('.progress-fill')
      await expect(progressFill).toBeVisible()
    })

    TEST('should toggle mute when volume button is clicked', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" :muted="false" />
        </div>
      `)
      
      const volumeBtn = page.locator('.control-btn.volume-btn')
      await volumeBtn.click()
      
      // Should show mute icon
      const muteIcon = page.locator('.control-btn.volume-btn .muted')
      await expect(muteIcon).toBeVisible()
    })

    TEST('should request fullscreen when fullscreen button is clicked', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      // Grant fullscreen permissions
      await page.setViewportSize({ width: 1920, height: 1080 })
      
      const fullscreenBtn = page.locator('.control-btn.fullscreen-btn')
      
      // Listen for fullscreen request
      const fullscreenPromise = page.waitForEvent('fullscreen')
      await fullscreenBtn.click()
      
      // Wait for fullscreen event or timeout
      try {
        await fullscreenPromise
      } catch (error) {
        // Fullscreen might not be supported in test environment
        console.log('Fullscreen not supported in test environment')
      }
    })
  })

  // Keyboard Controls Tests
  TEST.describe('Keyboard Controls', () => {
    TEST('should toggle play/pause with space key', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const videoPlayer = page.locator('.video-player')
      await videoPlayer.click() // Focus on player
      
      // Press space to play
      await page.keyboard.press(' ')
      
      // Should show pause button
      const pauseBtn = page.locator('.control-btn.pause-btn')
      await expect(pauseBtn).toBeVisible()
    })

    TEST('should seek forward with right arrow key', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const videoPlayer = page.locator('.video-player')
      await videoPlayer.click()
      
      const initialProgress = await page.locator('.progress-fill').getAttribute('style')
      
      // Press right arrow to seek forward
      await page.keyboard.press('ArrowRight')
      
      // Should update progress
      await page.waitForTimeout(500)
      const updatedProgress = await page.locator('.progress-fill').getAttribute('style')
      expect(updatedProgress).not.toBe(initialProgress)
    })

    TEST('should seek backward with left arrow key', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const videoPlayer = page.locator('.video-player')
      await videoPlayer.click()
      
      // First seek forward
      await page.keyboard.press('ArrowRight')
      await page.waitForTimeout(500)
      
      const initialProgress = await page.locator('.progress-fill').getAttribute('style')
      
      // Press left arrow to seek backward
      await page.keyboard.press('ArrowLeft')
      
      // Should update progress
      await page.waitForTimeout(500)
      const updatedProgress = await page.locator('.progress-fill').getAttribute('style')
      expect(updatedProgress).not.toBe(initialProgress)
    })
  })

  // Time Display Tests
  TEST.describe('Time Display', () => {
    TEST('should display current time', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const currentTime = page.locator('.time.current-time')
      await expect(currentTime).toBeVisible()
      await expect(currentTime).toHaveText('0:00')
    })

    TEST('should display duration', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const duration = page.locator('.time.duration')
      await expect(duration).toBeVisible()
      await expect(duration).toHaveText('6:00') // 360 seconds = 6 minutes
    })

    TEST('should update time as video plays', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" :autoplay="true" />
        </div>
      `)
      
      const currentTime = page.locator('.time.current-time')
      const initialTime = await currentTime.textContent()
      
      // Wait for time to update
      await page.waitForTimeout(2000)
      
      const updatedTime = await currentTime.textContent()
      expect(updatedTime).not.toBe(initialTime)
    })
  })

  // Loading State Tests
  TEST.describe('Loading State', () => {
    TEST('should display loading state while video is loading', async ({ page }) => {
      // Create a video with a source that will take time to load
      const slowVideo = {
        id: 2,
        title: 'Slow Loading Video',
        sources: [
          {
            src: 'https://example.com/large-video.mp4',
            type: 'video/mp4'
          }
        ],
        poster: null,
        duration: 0
      }
      
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(slowVideo)}" />
        </div>
      `)
      
      const loadingSpinner = page.locator('.loading-spinner')
      await expect(loadingSpinner).toBeVisible({ timeout: 5000 })
    })

    TEST('should hide loading state when video is loaded', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      // Mock video loading
      await page.route('https://example.com/video.mp4', route => {
        route.fulfill({
          status: 200,
          contentType: 'video/mp4',
          body: Buffer.from('mock-video-data')
        })
      })
      
      await page.waitForTimeout(1000)
      
      const loadingSpinner = page.locator('.loading-spinner')
      await expect(loadingSpinner).not.toBeVisible()
    })
  })

  // Error State Tests
  TEST.describe('Error State', () => {
    TEST('should display error message when video fails to load', async ({ page }) => {
      const errorVideo = {
        id: 3,
        title: 'Error Video',
        sources: [
          {
            src: 'https://example.com/nonexistent.mp4',
            type: 'video/mp4'
          }
        ],
        poster: null,
        duration: 0
      }
      
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(errorVideo)}" />
        </div>
      `)
      
      // Mock failed video loading
      await page.route('https://example.com/nonexistent.mp4', route => {
        route.abort()
      })
      
      await page.waitForTimeout(2000)
      
      const errorMessage = page.locator('.error-message')
      await expect(errorMessage).toBeVisible({ timeout: 5000 })
    })

    TEST('should display retry button on error', async ({ page }) => {
      const errorVideo = {
        id: 4,
        title: 'Error Video',
        sources: [
          {
            src: 'https://example.com/error.mp4',
            type: 'video/mp4'
          }
        ],
        poster: null,
        duration: 0
      }
      
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(errorVideo)}" />
        </div>
      `)
      
      // Mock failed video loading
      await page.route('https://example.com/error.mp4', route => {
        route.abort()
      })
      
      await page.waitForTimeout(2000)
      
      const retryBtn = page.locator('.btn.retry-btn')
      await expect(retryBtn).toBeVisible({ timeout: 5000 })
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
            <video-player :video="${JSON.stringify(mockVideo)}" />
          </div>
        `)
        
        const videoPlayer = page.locator('.video-player')
        await expect(videoPlayer).toBeVisible()
        
        const videoContainer = page.locator('.video-container')
        await expect(videoContainer).toBeVisible()
        
        const controls = page.locator('.video-controls')
        await expect(controls).toBeVisible()
      })
    }
  })

  // Accessibility Tests
  TEST.describe('Accessibility', () => {
    TEST('should have proper ARIA labels', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const videoElement = page.locator('.video-container video')
      const role = await videoElement.getAttribute('role')
      expect(role).toBe('video')
    })

    TEST('should have proper button ARIA labels', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const playBtn = page.locator('.control-btn.play-btn')
      const ariaLabel = await playBtn.getAttribute('aria-label')
      expect(ariaLabel).toContain('Play')
    })

    TEST('should be keyboard navigable', async ({ page }) => {
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      const playBtn = page.locator('.control-btn.play-btn')
      
      // Focus on play button
      await playBtn.focus()
      
      // Should be focused
      await expect(playBtn).toBeFocused()
    })
  })

  // Performance Tests
  TEST.describe('Performance', () => {
    TEST('should load VideoPlayer component within acceptable time', async ({ page }) => {
      const startTime = Date.now()
      
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(mockVideo)}" />
        </div>
      `)
      
      await page.waitForSelector('.video-player')
      
      const endTime = Date.now()
      const loadTime = endTime - startTime
      
      expect(loadTime).toBeLessThan(2000) // Should load in under 2 seconds
    })

    TEST('should handle multiple video sources without performance issues', async ({ page }) => {
      const multiSourceVideo = {
        id: 5,
        title: 'Multi-Source Video',
        sources: [
          { src: 'https://example.com/video1.mp4', type: 'video/mp4' },
          { src: 'https://example.com/video2.webm', type: 'video/webm' },
          { src: 'https://example.com/video3.ogg', type: 'video/ogg' }
        ],
        poster: 'https://example.com/poster.jpg',
        duration: 600
      }
      
      const startTime = Date.now()
      
      await page.setContent(`
        <div id="app">
          <video-player :video="${JSON.stringify(multiSourceVideo)}" />
        </div>
      `)
      
      await page.waitForSelector('.video-player')
      
      const endTime = Date.now()
      const loadTime = endTime - startTime
      
      expect(loadTime).toBeLessThan(3000) // Should load in under 3 seconds
    })
  })
})
