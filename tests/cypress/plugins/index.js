// Cypress plugins configuration

const fs = require('fs')
const path = require('path')

module.exports = (on, config) => {
  // Register plugins
  
  // Code coverage plugin
  on('task', {
    // Log messages to terminal
    log(message) {
      console.log(message)
      return null
    },
    
    // Read file
    readFile(filename) {
      return fs.readFileSync(filename, 'utf8')
    },
    
    // Write file
    writeFile({ filename, content }) {
      fs.writeFileSync(filename, content)
      return null
    },
    
    // Check if file exists
    fileExists(filename) {
      return fs.existsSync(filename)
    },
    
    // Get file stats
    fileStats(filename) {
      return fs.statSync(filename)
    }
  })

  // Environment variable validation
  if (!config.env.APP_URL) {
    console.warn('Warning: APP_URL environment variable not set, using default')
    config.env.APP_URL = 'http://localhost:8080'
  }

  if (!config.env.API_URL) {
    console.warn('Warning: API_URL environment variable not set, using default')
    config.env.API_URL = 'http://localhost:8080/api'
  }

  // Set baseUrl from environment
  config.baseUrl = config.env.APP_URL

  // Dynamic viewport configuration
  on('before:browser:launch', (browser, launchOptions) => {
    // Set window size
    if (browser.name === 'chrome') {
      launchOptions.args.push('--window-size=1280,720')
    }
    
    // Disable extensions for consistent testing
    launchOptions.args.push('--disable-extensions')
    
    // Disable GPU for CI environments
    if (process.env.CI) {
      launchOptions.args.push('--disable-gpu')
    }
    
    return launchOptions
  })

  // Handle uncaught exceptions
  process.on('uncaughtException', (err) => {
    console.error('Uncaught Exception:', err)
    process.exit(1)
  })

  // Handle unhandled promise rejections
  process.on('unhandledRejection', (err) => {
    console.error('Unhandled Rejection:', err)
    process.exit(1)
  })

  return config
}
