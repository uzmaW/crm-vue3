<template>
  <div class="companies-view animate-fadeIn">
    <div class="page-header">
      <h1>Companies</h1>
      <div class="flex gap-3">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input v-model="search" class="input" placeholder="Search companies..." />
        </div>
        <button type="button" class="btn btn-primary" @click="showModal = true">+ Add Company</button>
      </div>
    </div>

    <div class="grid grid-3">
      <div v-for="company in filteredCompanies" :key="company.id" class="card company-card">
        <div class="card-body">
          <div class="company-header">
            <div class="company-logo" :style="{ background: company.color }">
              {{ company.name.charAt(0) }}
            </div>
            <div>
              <h4 style="margin: 0;">{{ company.name }}</h4>
              <span style="font-size: 13px; color: var(--theme-textSecondary);">{{ company.industry }}</span>
            </div>
          </div>
          <div class="company-stats">
            <div class="cs-item">
              <span class="cs-value">{{ company.contacts }}</span>
              <span class="cs-label">Contacts</span>
            </div>
            <div class="cs-item">
              <span class="cs-value">{{ company.deals }}</span>
              <span class="cs-label">Deals</span>
            </div>
            <div class="cs-item">
              <span class="cs-value">{{ formatCurrency(company.revenue) }}</span>
              <span class="cs-label">Revenue</span>
            </div>
          </div>
          <div class="flex gap-2" style="margin-top: 12px;">
            <button type="button" class="btn btn-secondary btn-sm" style="flex: 1;" @click="viewCompany(company)">View</button>
            <button type="button" class="btn btn-ghost btn-sm" @click="editCompany(company)">✏️</button>
          </div>
        </div>
      </div>
    </div>

    <Teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
        <div class="modal">
          <div class="modal-header">
            <h2>Add Company</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="showModal = false">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Company Name</label>
                <input v-model="newCompany.name" class="input" placeholder="Enter company name" />
              </div>
              <div>
                <label class="form-label">Industry</label>
                <input v-model="newCompany.industry" class="input" placeholder="e.g. Technology, Finance" />
              </div>
              <div>
                <label class="form-label">Website</label>
                <input v-model="newCompany.website" class="input" placeholder="https://example.com" />
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showModal = false">Cancel</button>
            <button type="button" class="btn btn-primary" @click="addCompany">Add Company</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { formatCurrency } from '../../composables/useFormatters'

const router = useRouter()

const search = ref('')
const showModal = ref(false)
const newCompany = ref({ name: '', industry: '', website: '' })

const colors = [
  'linear-gradient(135deg, #7c3aed, #a78bfa)',
  'linear-gradient(135deg, #06b6d4, #67e8f9)',
  'linear-gradient(135deg, #10b981, #6ee7b7)',
  'linear-gradient(135deg, #f59e0b, #fbbf24)',
  'linear-gradient(135deg, #ef4444, #fca5a5)',
  'linear-gradient(135deg, #ec4899, #f9a8d4)',
]

const companies = ref([
  { id: 1, name: 'Acme Corp', industry: 'Technology', contacts: 45, deals: 12, revenue: 125000, color: colors[0] },
  { id: 2, name: 'TechStart', industry: 'SaaS', contacts: 28, deals: 8, revenue: 89000, color: colors[1] },
  { id: 3, name: 'Global Inc', industry: 'Finance', contacts: 67, deals: 15, revenue: 234000, color: colors[2] },
  { id: 4, name: 'DataFlow', industry: 'Analytics', contacts: 19, deals: 5, revenue: 67000, color: colors[3] },
  { id: 5, name: 'CloudBase', industry: 'Cloud Services', contacts: 34, deals: 9, revenue: 156000, color: colors[4] },
  { id: 6, name: 'MegaCorp', industry: 'Enterprise', contacts: 89, deals: 23, revenue: 450000, color: colors[5] },
])

const filteredCompanies = computed(() => {
  if (!search.value) return companies.value
  const q = search.value.toLowerCase()
  return companies.value.filter(c => c.name.toLowerCase().includes(q) || c.industry.toLowerCase().includes(q))
})

function addCompany() {
  if (newCompany.value.name) {
    companies.value.push({
      id: Date.now(),
      ...newCompany.value,
      contacts: 0, deals: 0, revenue: 0,
      color: colors[companies.value.length % colors.length]
    })
    newCompany.value = { name: '', industry: '', website: '' }
    showModal.value = false
  }
}

function viewCompany(company) {
  router.push(`/crm/companies/${company.id}`)
}

function editCompany(company) {
  router.push(`/crm/companies/${company.id}`)
}
</script>

<style scoped>
.company-card {
  transition: all var(--transition);

  &:hover {
    transform: translateY(-4px);
    box-shadow: var(--theme-glow), var(--theme-shadow);
    border-color: var(--theme-accent1);
  }
}

.company-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
}

.company-logo {
  width: 48px; height: 48px;
  border-radius: var(--radius-md);
  display: flex; align-items: center; justify-content: center;
  color: white; font-weight: 700; font-size: 20px;
}

.company-stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
  padding: 12px 0;
  border-top: 1px solid var(--theme-border);
}

.cs-item {
  text-align: center;
}

.cs-value {
  display: block;
  font-size: 16px;
  font-weight: 700;
  color: var(--theme-text);
}

.cs-label {
  font-size: 11px;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.form-label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: var(--theme-text);
  margin-bottom: 4px;
}
</style>
