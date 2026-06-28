import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useCrmStore = defineStore('crm', () => {
  const contacts = ref([])
  const companies = ref([])
  const deals = ref([])
  const stats = ref({ totalContacts: 0, totalCompanies: 0, totalDeals: 0, totalRevenue: 0 })
  const loading = ref(false)

  async function fetchContacts() {
    loading.value = true
    try {
      const res = await fetch('/api/crm/contacts')
      const data = await res.json()
      contacts.value = data.items || data
    } catch { contacts.value = [] }
    loading.value = false
  }

  async function fetchCompanies() {
    loading.value = true
    try {
      const res = await fetch('/api/crm/companies')
      const data = await res.json()
      companies.value = data.items || data
    } catch { companies.value = [] }
    loading.value = false
  }

  async function fetchDeals() {
    loading.value = true
    try {
      const res = await fetch('/api/crm/deals')
      const data = await res.json()
      deals.value = data.items || data
    } catch { deals.value = [] }
    loading.value = false
  }

  async function fetchStats() {
    try {
      const res = await fetch('/api/crm/stats')
      stats.value = await res.json()
    } catch { /* use defaults */ }
  }

  return { contacts, companies, deals, stats, loading, fetchContacts, fetchCompanies, fetchDeals, fetchStats }
})
