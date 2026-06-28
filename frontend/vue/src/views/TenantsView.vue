<template>
  <div class="tenants-view animate-fadeIn">
    <div class="page-header">
      <h1>Tenant Management</h1>
      <button class="btn btn-primary" @click="showModal = true">+ Add Tenant</button>
    </div>

    <!-- Stats -->
    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div class="stat-card" v-for="(s, i) in tenantStats" :key="i">
        <div class="stat-icon">{{ s.icon }}</div>
        <div class="stat-value">{{ s.value }}</div>
        <div class="stat-label">{{ s.label }}</div>
      </div>
    </div>

    <!-- Tenants Grid -->
    <div class="grid grid-3">
      <div v-for="tenant in tenants" :key="tenant.id" class="card tenant-card">
        <div class="tenant-header" :style="{ background: tenant.gradient }">
          <div class="tenant-logo">{{ tenant.name.charAt(0) }}</div>
          <div>
            <h3 style="margin: 0; color: white;">{{ tenant.name }}</h3>
            <span style="font-size: 13px; color: rgba(255,255,255,0.8);">{{ tenant.domain }}</span>
          </div>
          <span :class="['badge', tenant.status === 'active' ? 'badge-success' : 'badge-warning']" style="margin-left: auto;">
            {{ tenant.status }}
          </span>
        </div>
        <div class="card-body">
          <div class="tenant-stats">
            <div class="ts-item">
              <span class="ts-value">{{ tenant.users }}</span>
              <span class="ts-label">Users</span>
            </div>
            <div class="ts-item">
              <span class="ts-value">{{ tenant.contacts }}</span>
              <span class="ts-label">Contacts</span>
            </div>
            <div class="ts-item">
              <span class="ts-value">{{ tenant.storage }}</span>
              <span class="ts-label">Storage</span>
            </div>
          </div>
          <div class="tenant-features">
            <span v-for="feature in tenant.features" :key="feature" class="badge badge-accent">{{ feature }}</span>
          </div>
          <div class="flex gap-2" style="margin-top: 16px;">
            <button class="btn btn-secondary btn-sm" style="flex: 1;">Manage</button>
            <button class="btn btn-ghost btn-sm">⚙️</button>
            <button class="btn btn-ghost btn-sm" style="color: var(--theme-danger);">🗑️</button>
          </div>
        </div>
      </div>
    </div>

    <Teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
        <div class="modal">
          <div class="modal-header">
            <h2>Add Tenant</h2>
            <button class="btn btn-ghost btn-sm" @click="showModal = false">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Tenant Name</label>
                <input v-model="newTenant.name" class="input" placeholder="Enter tenant name" />
              </div>
              <div>
                <label class="form-label">Domain</label>
                <input v-model="newTenant.domain" class="input" placeholder="example.com" />
              </div>
              <div>
                <label class="form-label">Slug</label>
                <input v-model="newTenant.slug" class="input" placeholder="tenant-slug" />
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" @click="showModal = false">Cancel</button>
            <button class="btn btn-primary" @click="addTenant">Add Tenant</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const showModal = ref(false)
const newTenant = ref({ name: '', domain: '', slug: '' })

const tenantStats = ref([
  { icon: '🏢', value: '8', label: 'Total Tenants' },
  { icon: '✅', value: '6', label: 'Active' },
  { icon: '👥', value: '234', label: 'Total Users' },
  { icon: '💾', value: '12.8 GB', label: 'Total Storage' },
])

const gradients = [
  'linear-gradient(135deg, #667eea, #764ba2)',
  'linear-gradient(135deg, #f093fb, #f5576c)',
  'linear-gradient(135deg, #4facfe, #00f2fe)',
  'linear-gradient(135deg, #43e97b, #38f9d7)',
  'linear-gradient(135deg, #fa709a, #fee140)',
  'linear-gradient(135deg, #a18cd1, #fbc2eb)',
]

const tenants = ref([
  { id: 1, name: 'Acme Corporation', domain: 'acme.app.io', slug: 'acme', status: 'active', users: 45, contacts: 1200, storage: '2.4 GB', features: ['CRM', 'AI', 'RAG'], gradient: gradients[0] },
  { id: 2, name: 'TechStart Inc', domain: 'techstart.app.io', slug: 'techstart', status: 'active', users: 28, contacts: 890, storage: '1.8 GB', features: ['CRM', 'Pages'], gradient: gradients[1] },
  { id: 3, name: 'Global Solutions', domain: 'global.app.io', slug: 'global', status: 'active', users: 67, contacts: 2340, storage: '4.2 GB', features: ['CRM', 'AI', 'Face'], gradient: gradients[2] },
  { id: 4, name: 'DataFlow Analytics', domain: 'dataflow.app.io', slug: 'dataflow', status: 'active', users: 19, contacts: 560, storage: '1.2 GB', features: ['CRM', 'RAG'], gradient: gradients[3] },
  { id: 5, name: 'CloudBase Systems', domain: 'cloudbase.app.io', slug: 'cloudbase', status: 'inactive', users: 34, contacts: 780, storage: '2.1 GB', features: ['CRM'], gradient: gradients[4] },
  { id: 6, name: 'MegaCorp Enterprise', domain: 'megacorp.app.io', slug: 'megacorp', status: 'active', users: 89, contacts: 4500, storage: '6.8 GB', features: ['CRM', 'AI', 'RAG', 'Face', 'Pages'], gradient: gradients[5] },
])

function addTenant() {
  if (newTenant.value.name) {
    tenants.value.push({
      id: Date.now(),
      ...newTenant.value,
      status: 'active',
      users: 0, contacts: 0, storage: '0 GB',
      features: [],
      gradient: gradients[tenants.value.length % gradients.length]
    })
    newTenant.value = { name: '', domain: '', slug: '' }
    showModal.value = false
  }
}
</script>

<style scoped>
.tenant-card {
  overflow: hidden;
  transition: all var(--transition);

  &:hover {
    transform: translateY(-4px);
    box-shadow: var(--theme-glow), var(--theme-shadow);
    border-color: var(--theme-accent1);
  }
}

.tenant-header {
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 12px;
}

.tenant-logo {
  width: 44px; height: 44px;
  border-radius: var(--radius-md);
  background: rgba(255,255,255,0.2);
  display: flex; align-items: center; justify-content: center;
  color: white; font-weight: 700; font-size: 20px;
}

.tenant-stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
  margin-bottom: 12px;
}

.ts-item {
  text-align: center;
}

.ts-value {
  display: block;
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
}

.ts-label {
  font-size: 11px;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.tenant-features {
  display: flex;
  flex-wrap: wrap;
  gap: 4px;
}

.form-label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: var(--theme-text);
  margin-bottom: 4px;
}
</style>
