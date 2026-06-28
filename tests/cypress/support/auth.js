// Authentication utilities for Cypress tests

// Mock login function
Cypress.Commands.add('login', () => {
  // Set localStorage items that would be set after login
  localStorage.setItem('app-session', 'mock-session-token')
  localStorage.setItem('app-user', JSON.stringify({
    id: 1,
    username: 'testuser',
    email: 'test@example.com',
    role: 'admin'
  }))
  localStorage.setItem('app-authenticated', 'true')
})

// Mock logout function
Cypress.Commands.add('logout', () => {
  // Clear localStorage items
  localStorage.removeItem('app-session')
  localStorage.removeItem('app-user')
  localStorage.removeItem('app-authenticated')
})

// Export functions for direct use
export const login = () => {
  localStorage.setItem('app-session', 'mock-session-token')
  localStorage.setItem('app-user', JSON.stringify({
    id: 1,
    username: 'testuser',
    email: 'test@example.com',
    role: 'admin'
  }))
  localStorage.setItem('app-authenticated', 'true')
}

export const logout = () => {
  localStorage.removeItem('app-session')
  localStorage.removeItem('app-user')
  localStorage.removeItem('app-authenticated')
}

export const getSession = () => {
  return localStorage.getItem('app-session')
}

export const getUser = () => {
  const user = localStorage.getItem('app-user')
  return user ? JSON.parse(user) : null
}

export const isAuthenticated = () => {
  return localStorage.getItem('app-authenticated') === 'true'
}
