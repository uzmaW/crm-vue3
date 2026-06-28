// Custom Cypress commands

// Command to check if an element exists
Cypress.Commands.add('exists', { prevSubject: true }, (subject) => {
  return subject.length > 0
})

// Command to check if an element does not exist
Cypress.Commands.add('notExists', { prevSubject: true }, (subject) => {
  return subject.length === 0
})

// Command to check if an element is visible
Cypress.Commands.add('isVisible', { prevSubject: true }, (subject) => {
  return subject.is(':visible')
})

// Command to check if an element is hidden
Cypress.Commands.add('isHidden', { prevSubject: true }, (subject) => {
  return subject.is(':hidden')
})

// Command to check if an element is disabled
Cypress.Commands.add('isDisabled', { prevSubject: true }, (subject) => {
  return subject.is(':disabled')
})

// Command to check if an element is enabled
Cypress.Commands.add('isEnabled', { prevSubject: true }, (subject) => {
  return !subject.is(':disabled')
})

// Command to get element's computed style
Cypress.Commands.add('getStyle', { prevSubject: true }, (subject, property) => {
  return subject.css(property)
})

// Command to check if an element has a specific class
Cypress.Commands.add('hasClass', { prevSubject: true }, (subject, className) => {
  return subject.hasClass(className)
})

// Command to check if an element has a specific attribute
Cypress.Commands.add('hasAttr', { prevSubject: true }, (subject, attr) => {
  return subject.attr(attr) !== undefined
})

// Command to get element's text content
Cypress.Commands.add('getText', { prevSubject: true }, (subject) => {
  return subject.text()
})

// Command to check if an element contains specific text
Cypress.Commands.add('containsText', { prevSubject: true }, (subject, text) => {
  return subject.text().includes(text)
})

// Command to check if an element contains specific HTML
Cypress.Commands.add('containsHtml', { prevSubject: true }, (subject, html) => {
  return subject.html().includes(html)
})

// Command to select an option by text
Cypress.Commands.add('selectByText', { prevSubject: true }, (subject, text) => {
  return subject.select(text)
})

// Command to select an option by value
Cypress.Commands.add('selectByValue', { prevSubject: true }, (subject, value) => {
  return subject.select(value)
})

// Command to check if an element is in the viewport
Cypress.Commands.add('isInViewport', { prevSubject: true }, (subject) => {
  const rect = subject[0].getBoundingClientRect()
  return (
    rect.top >= 0 &&
    rect.left >= 0 &&
    rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
    rect.right <= (window.innerWidth || document.documentElement.clientWidth)
  )
})

// Command to scroll to an element
Cypress.Commands.add('scrollToElement', { prevSubject: true }, (subject) => {
  return subject.scrollIntoView()
})

// Command to wait for an element to exist
Cypress.Commands.add('waitForExist', (selector, timeout = 5000) => {
  cy.get('body').then(($body) => {
    const startTime = Date.now()
    
    const checkExistence = () => {
      const $element = $body.find(selector)
      if ($element.length > 0) {
        return true
      }
      if (Date.now() - startTime > timeout) {
        return false
      }
      return false
    }
    
    return cy.wrap(null).should(() => {
      const exists = checkExistence()
      if (exists) {
        expect(exists).to.be.true
      } else {
        expect(exists, `Element ${selector} does not exist`).to.be.true
      }
    })
  })
})

// Command to wait for an element to be visible
Cypress.Commands.add('waitForVisible', (selector, timeout = 5000) => {
  cy.get('body').then(($body) => {
    const startTime = Date.now()
    
    const checkVisibility = () => {
      const $element = $body.find(selector)
      if ($element.length > 0 && $element.is(':visible')) {
        return true
      }
      if (Date.now() - startTime > timeout) {
        return false
      }
      return false
    }
    
    return cy.wrap(null).should(() => {
      const visible = checkVisibility()
      if (visible) {
        expect(visible).to.be.true
      } else {
        expect(visible, `Element ${selector} is not visible`).to.be.true
      }
    })
  })
})

// Command to wait for an element to be hidden
Cypress.Commands.add('waitForHidden', (selector, timeout = 5000) => {
  cy.get('body').then(($body) => {
    const startTime = Date.now()
    
    const checkHidden = () => {
      const $element = $body.find(selector)
      if ($element.length === 0 || $element.is(':hidden')) {
        return true
      }
      if (Date.now() - startTime > timeout) {
        return false
      }
      return false
    }
    
    return cy.wrap(null).should(() => {
      const hidden = checkHidden()
      if (hidden) {
        expect(hidden).to.be.true
      } else {
        expect(hidden, `Element ${selector} is still visible`).to.be.true
      }
    })
  })
})

// Command to take a screenshot of a specific element
Cypress.Commands.add('screenshotElement', { prevSubject: true }, (subject, name) => {
  return subject.screenshot(name)
})

// Command to compare screenshots
Cypress.Commands.add('compareScreenshot', (name, options = {}) => {
  return cy.screenshot(name, options)
})
