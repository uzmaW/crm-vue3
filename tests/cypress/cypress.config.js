const { defineConfig } = require('cypress')

module.exports = defineConfig({
  e2e: {
    // Base URL for the application
    baseUrl: 'http://localhost:8080',
    
    // Test files location
    specPattern: 'tests/cypress/e2e/**/*.{js,jsx,ts,tsx}',
    
    // Support files
    supportFile: 'tests/cypress/support/index.js',
    supportFolder: 'tests/cypress/support',
    
    // Fixtures folder
    fixturesFolder: 'tests/cypress/fixtures',
    
    // Plugins file
    pluginsFile: 'tests/cypress/plugins/index.js',
    
    // Screenshots and videos configuration
    screenshotsFolder: 'tests/cypress/screenshots',
    videosFolder: 'tests/cypress/videos',
    
    // Video recording
    video: false,
    videoCompression: 32,
    
    // Screenshots on failure
    screenshotOnRunFailure: true,
    
    // Chrome Web Security
    chromeWebSecurity: false,
    
    // Default command timeout
    defaultCommandTimeout: 10000,
    
    // Request timeout
    requestTimeout: 10000,
    
    // Response timeout
    responseTimeout: 10000,
    
    // Page load timeout
    pageLoadTimeout: 60000,
    
    // Number of tests to run in parallel
    numTestsKeptInMemory: 10,
    
    // Retries configuration
    retries: {
      runMode: 2,
      openMode: 0
    },
    
    // Test isolation
    testIsolation: true,
    
    // Environment variables
    env: {
      // Application URL
      APP_URL: 'http://localhost:8080',
      
      // API URL
      API_URL: 'http://localhost:8080/api',
      
      // Test user credentials
      TEST_USERNAME: 'testuser',
      TEST_PASSWORD: 'testpassword',
      
      // Enable debug mode
      DEBUG: false,
      
      // Enable mock data
      MOCK_DATA: true,
      
      // Disable animations for tests
      DISABLE_ANIMATIONS: true
    },
    
    // Browser configuration
    browsers: [
      {
        name: 'chrome',
        family: 'chromium',
        displayName: 'Chrome',
        version: 'latest',
        path: null,
        majorVersion: null,
        minSupportedMajorVersion: 64
      },
      {
        name: 'electron',
        family: 'chromium',
        displayName: 'Electron',
        version: 'latest',
        path: null,
        majorVersion: null,
        minSupportedMajorVersion: 1.8
      }
    ],
    
    // Viewport configuration
    viewportWidth: 1280,
    viewportHeight: 720,
    
    // User agent
    userAgent: null,
    
    // Headless mode
    headless: true,
    
    // Devtools
    devtools: false,
    
    // Slow down commands for debugging
    slowTestThreshold: 5000
  },
  
  // Component testing configuration
  component: {
    devServer: {
      framework: 'vue',
      bundler: 'vite'
    },
    specPattern: 'tests/cypress/components/**/*.{js,jsx,ts,tsx}'
  },
  
  // Experimental features
  experimental: {
    // Interactive mode
    interactiveMode: false,
    
    // Studio mode
    studio: false,
    
    // Shadow DOM support
    shadowDom: true
  },
  
  // Node version check
  nodeVersion: 'auto',
  
  // Project ID
  projectId: 'yii2-erp'
})
