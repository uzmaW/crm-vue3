<template>
  <div class="company-detail-view animate-fadeIn">
    <div class="page-header">
      <div class="flex gap-3" style="align-items: center;">
        <button type="button" class="btn btn-ghost" @click="router.push('/crm/companies')">← Back</button>
        <h1>{{ editing ? 'Edit Company' : (company ? company.name : 'Company Not Found') }}</h1>
      </div>
      <div class="flex gap-3" v-if="company">
        <button type="button" class="btn btn-secondary" @click="startEdit" v-if="!editing">Edit</button>
        <button type="button" class="btn btn-primary" @click="saveCompany" v-if="editing">Save Changes</button>
        <button type="button" class="btn btn-secondary" @click="cancelEdit" v-if="editing">Cancel</button>
      </div>
    </div>

    <div v-if="company" class="detail-grid">
      <div class="card">
        <div class="card-header"><h3>Company Info</h3></div>
        <div class="card-body" style="display: flex; flex-direction: column; gap: 16px;">
          <div class="company-logo-section">
            <div class="company-logo" :style="{ background: company.color }">
              {{ company.name.charAt(0) }}
            </div>
            <div v-if="editing">
              <label class="form-label">Company Name</label>
              <input v-model="editData.name" class="input" placeholder="Company name" />
            </div>
            <span v-else class="field-value" style="font-size: 18px; font-weight: 600;">{{ company.name }}</span>
          </div>
          <div>
            <label class="form-label">Industry</label>
            <input v-if="editing" v-model="editData.industry" class="input" placeholder="e.g. Technology, Finance" />
            <span v-else class="field-value">{{ company.industry }}</span>
          </div>
          <div>
            <label class="form-label">Website</label>
            <input v-if="editing" v-model="editData.website" class="input" placeholder="https://example.com" />
            <span v-else class="field-value">{{ company.website || 'Not provided' }}</span>
          </div>
          <div>
            <label class="form-label">Email</label>
            <input v-if="editing" v-model="editData.email" class="input" placeholder="contact@company.com" />
            <span v-else class="field-value">{{ company.email || 'Not provided' }}</span>
          </div>
          <div>
            <label class="form-label">Phone</label>
            <input v-if="editing" v-model="editData.phone" class="input" placeholder="+1 (555) 123-4567" />
            <span v-else class="field-value">{{ company.phone || 'Not provided' }}</span>
          </div>
          <div>
            <label class="form-label">Address</label>
            <textarea v-if="editing" v-model="editData.address" class="input" rows="2" placeholder="Company address"></textarea>
            <span v-else class="field-value">{{ company.address || 'Not provided' }}</span>
          </div>
          <div>
            <label class="form-label">Notes</label>
            <textarea v-if="editing" v-model="editData.notes" class="input" rows="3" placeholder="Additional notes"></textarea>
            <span v-else class="field-value">{{ company.notes || 'No notes' }}</span>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3>Statistics</h3></div>
        <div class="card-body">
          <div class="stats-grid">
            <div class="stat-card">
              <div class="stat-value">{{ company.contacts }}</div>
              <div class="stat-label">Contacts</div>
            </div>
            <div class="stat-card">
              <div class="stat-value">{{ company.deals }}</div>
              <div class="stat-label">Deals</div>
            </div>
            <div class="stat-card">
              <div class="stat-value">{{ formatCurrency(company.revenue) }}</div>
              <div class="stat-label">Revenue</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="card">
      <div class="card-body" style="text-align: center; padding: 48px;">
        <p style="color: var(--theme-textSecondary);">Company not found.</p>
        <button type="button" class="btn btn-primary" style="margin-top: 16px;" @click="router.push('/crm/companies')">Back to Companies</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { formatCurrency } from '../../composables/useFormatters'

const route = useRoute()
const router = useRouter()

const colors = [
  'linear-gradient(135deg, #7c3aed, #a78bfa)',
  'linear-gradient(135deg, #06b6d4, #67e8f9)',
  'linear-gradient(135deg, #10b981, #6ee7b7)',
  'linear-gradient(135deg, #f59e0b, #fbbf24)',
  'linear-gradient(135deg, #ef4444, #fca5a5)',
  'linear-gradient(135deg, #ec4899, #f9a8d4)',
]

const companies = ref([
  { id: 1, name: 'Acme Corp', industry: 'Technology', contacts: 45, deals: 12, revenue: 125000, color: colors[0], website: 'https://acme.com', email: 'info@acme.com', phone: '+1 (555) 100-2000', address: '123 Tech Street, San Francisco, CA 94105', notes: 'Key enterprise client' },
  { id: 2, name: 'TechStart', industry: 'SaaS', contacts: 28, deals: 8, revenue: 89000, color: colors[1], website: 'https://techstart.io', email: 'hello@techstart.io', phone: '+1 (555) 200-3000', address: '456 Startup Ave, Austin, TX 78701', notes: '' },
  { id: 3, name: 'Global Inc', industry: 'Finance', contacts: 67, deals: 15, revenue: 234000, color: colors[2], website: 'https://globalinc.com', email: 'contact@globalinc.com', phone: '+1 (555) 300-4000', address: '789 Finance Blvd, New York, NY 10004', notes: 'International operations' },
  { id: 4, name: 'DataFlow', industry: 'Analytics', contacts: 19, deals: 5, revenue: 67000, color: colors[3], website: 'https://dataflow.ai', email: 'team@dataflow.ai', phone: '+1 (555) 400-5000', address: '321 Data Lane, Seattle, WA 98101', notes: '' },
  { id: 5, name: 'CloudBase', industry: 'Cloud Services', contacts: 34, deals: 9, revenue: 156000, color: colors[4], website: 'https://cloudbase.cloud', email: 'support@cloudbase.cloud', phone: '+1 (555) 500-6000', address: '654 Cloud Drive, Denver, CO 80202', notes: 'Partnership opportunity' },
  { id: 6, name: 'MegaCorp', industry: 'Enterprise', contacts: 89, deals: 23, revenue: 450000, color: colors[5], website: 'https://megacorp.com', email: 'enterprise@megacorp.com', phone: '+1 (555) 600-7000', address: '987 Enterprise Way, Chicago, IL 60601', notes: 'Fortune 500 client' },
])

const editing = ref(false)
const editData = ref({ name: '', industry: '', website: '', email: '', phone: '', address: '', notes: '' })

const company = computed(() => {
  return companies.value.find(c => c.id === Number(route.params.id))
})

function startEdit() {
  if (company.value) {
    editData.value = {
      name: company.value.name,
      industry: company.value.industry,
      website: company.value.website || '',
      email: company.value.email || '',
      phone: company.value.phone || '',
      address: company.value.address || '',
      notes: company.value.notes || ''
    }
    editing.value = true
  }
}

function cancelEdit() {
  editing.value = false
}

function saveCompany() {
  if (company.value && editData.value.name) {
    Object.assign(company.value, {
      name: editData.value.name,
      industry: editData.value.industry,
      website: editData.value.website,
      email: editData.value.email,
      phone: editData.value.phone,
      address: editData.value.address,
      notes: editData.value.notes
    })
    editing.value = false
  }
}

onMounted(() => {
  if (company.value) {
    editData.value = {
      name: company.value.name,
      industry: company.value.industry,
      website: company.value.website || '',
      email: company.value.email || '',
      phone: company.value.phone || '',
      address: company.value.address || '',
      notes: company.value.notes || ''
    }
  }
})
</script>

<style scoped>
.detail-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
}

.form-label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: var(--theme-text);
  margin-bottom: 4px;
}

.field-value {
  display: block;
  padding: 8px 0;
  font-size: 14px;
  color: var(--theme-text);
}

.company-logo-section {
  display: flex;
  align-items: center;
  gap: 16px;
}

.company-logo {
  width: 64px;
  height: 64px;
  border-radius: var(--radius-lg);
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 700;
  font-size: 28px;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

.stat-card {
  text-align: center;
  padding: 16px;
  background: var(--theme-bg);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
}

.stat-value {
  display: block;
  font-size: 24px;
  font-weight: 700;
  color: var(--theme-text);
  margin-bottom: 4px;
}

.stat-label {
  font-size: 12px;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

@media (max-width: 768px) {
  .detail-grid {
    grid-template-columns: 1fr;
  }
}
</style>
