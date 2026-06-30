<template>
  <div class="deals-view animate-fadeIn">
    <div class="page-header">
      <h1>Deals</h1>
      <div class="flex gap-3">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input v-model="search" class="input" placeholder="Search deals..." />
        </div>
        <button type="button" class="btn btn-primary" @click="showModal = true">+ New Deal</button>
      </div>
    </div>

    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div v-for="stage in stages" :key="stage.name" class="stat-card">
        <div class="stat-icon">{{ stage.icon }}</div>
        <div class="stat-value">{{ stage.count }}</div>
        <div class="stat-label">{{ stage.name }} - {{ formatCurrency(stage.value) }}</div>
      </div>
    </div>

    <div class="card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Deal</th>
              <th>Amount</th>
              <th>Contact</th>
              <th>Stage</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="deal in filteredDeals" :key="deal.id">
              <td style="font-weight: 600;">{{ deal.title }}</td>
              <td style="color: var(--theme-success); font-weight: 600;">{{ formatCurrency(deal.amount) }}</td>
              <td>{{ deal.contact }}</td>
              <td><span class="badge badge-accent">{{ deal.stage }}</span></td>
              <td>
                <span :class="['badge', statusClass(deal.status)]">{{ deal.status }}</span>
              </td>
              <td>
                <div class="flex gap-2">
                  <button type="button" class="btn btn-ghost btn-sm" @click="editDeal(deal)">✏️</button>
                  <button type="button" class="btn btn-ghost btn-sm" style="color: var(--theme-danger);" @click="deleteDeal(deal.id)">🗑️</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <Teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
        <div class="modal">
          <div class="modal-header">
            <h2>New Deal</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="showModal = false">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Deal Title</label>
                <input v-model="newDeal.title" class="input" placeholder="Enter deal title" />
              </div>
              <div>
                <label class="form-label">Amount ($)</label>
                <input v-model.number="newDeal.amount" class="input" type="number" placeholder="0.00" />
              </div>
              <div>
                <label class="form-label">Contact</label>
                <input v-model="newDeal.contact" class="input" placeholder="Contact name" />
              </div>
              <div>
                <label class="form-label">Stage</label>
                <select v-model="newDeal.stage" class="input">
                  <option>Lead</option>
                  <option>Proposal</option>
                  <option>Negotiation</option>
                  <option>Closed Won</option>
                  <option>Closed Lost</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showModal = false">Cancel</button>
            <button type="button" class="btn btn-primary" @click="addDeal">Create Deal</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { formatCurrency } from '../../composables/useFormatters'

const search = ref('')
const showModal = ref(false)
const newDeal = ref({ title: '', amount: 0, contact: '', stage: 'Lead' })

const stages = ref([
  { name: 'Lead', icon: '🎯', count: 12, value: 48000 },
  { name: 'Proposal', icon: '📋', count: 8, value: 92000 },
  { name: 'Negotiation', icon: '🤝', count: 5, value: 67000 },
  { name: 'Closed Won', icon: '✅', count: 23, value: 245000 },
])

const deals = ref([
  { id: 1, title: 'Enterprise License', amount: 12500, contact: 'Sarah Chen', stage: 'Proposal', status: 'open' },
  { id: 2, title: 'SaaS Platform Deal', amount: 8900, contact: 'Marcus Rivera', stage: 'Negotiation', status: 'open' },
  { id: 3, title: 'Consulting Package', amount: 4200, contact: 'Aisha Patel', stage: 'Lead', status: 'open' },
  { id: 4, title: 'Annual Support', amount: 15000, contact: 'James Wilson', stage: 'Closed Won', status: 'won' },
  { id: 5, title: 'Cloud Migration', amount: 28000, contact: 'Elena Kozlov', stage: 'Proposal', status: 'open' },
  { id: 6, title: 'Data Analytics Suite', amount: 9500, contact: 'David Kim', stage: 'Lead', status: 'lost' },
])

const filteredDeals = computed(() => {
  if (!search.value) return deals.value
  const q = search.value.toLowerCase()
  return deals.value.filter(d => d.title.toLowerCase().includes(q) || d.contact.toLowerCase().includes(q))
})

function statusClass(status) {
  return { open: 'badge-info', won: 'badge-success', lost: 'badge-danger' }[status] || 'badge-info'
}

function addDeal() {
  if (newDeal.value.title && newDeal.value.amount > 0) {
    deals.value.push({ id: Date.now(), ...newDeal.value, status: 'open' })
    newDeal.value = { title: '', amount: 0, contact: '', stage: 'Lead' }
    showModal.value = false
  }
}

function editDeal(deal) {
  newDeal.value = { title: deal.title, amount: deal.amount, contact: deal.contact, stage: deal.stage }
  showModal.value = true
}

function deleteDeal(id) {
  if (confirm('Delete this deal?')) {
    deals.value = deals.value.filter(d => d.id !== id)
  }
}
</script>

<style scoped>
.form-label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: var(--theme-text);
  margin-bottom: 4px;
}
select.input {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  padding-right: 36px;
}
</style>
