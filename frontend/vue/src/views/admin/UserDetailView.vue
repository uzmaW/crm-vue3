<template>
  <div class="user-detail-view animate-fadeIn">
    <div class="page-header">
      <div class="flex gap-3" style="align-items: center;">
        <button type="button" class="btn btn-ghost" @click="router.push('/admin/users')">← Back</button>
        <h1>{{ editing ? 'Edit User' : (user ? (user.full_name || user.username) : 'User Not Found') }}</h1>
      </div>
      <div class="flex gap-3" v-if="user">
        <button type="button" class="btn btn-secondary" @click="startEdit" v-if="!editing">Edit</button>
        <button type="button" class="btn btn-primary" @click="saveUser" v-if="editing">Save Changes</button>
        <button type="button" class="btn btn-secondary" @click="cancelEdit" v-if="editing">Cancel</button>
      </div>
    </div>

    <div v-if="user" class="detail-grid">
      <!-- User Info Card -->
      <div class="card">
        <div class="card-header"><h3>User Info</h3></div>
        <div class="card-body" style="display: flex; flex-direction: column; gap: 16px;">
          <div class="user-profile-header">
            <div class="user-avatar-lg" :style="{ background: user.color }">
              {{ (user.full_name || user.username).charAt(0) }}
            </div>
            <div v-if="editing">
              <label class="form-label">Full Name</label>
              <input v-model="editData.full_name" class="input" placeholder="Full name" />
            </div>
            <span v-else style="font-size: 18px; font-weight: 600;">{{ user.full_name || 'No name set' }}</span>
          </div>
          <div>
            <label class="form-label">Username</label>
            <input v-if="editing" v-model="editData.username" class="input" placeholder="Username" disabled style="opacity: 0.6;" />
            <span v-else class="field-value">@{{ user.username }}</span>
          </div>
          <div>
            <label class="form-label">Email</label>
            <input v-if="editing" v-model="editData.email" class="input" type="email" placeholder="Email" />
            <span v-else class="field-value">{{ user.email }}</span>
          </div>
          <div v-if="editing">
            <label class="form-label">New Password (leave blank to keep current)</label>
            <input v-model="editData.password" class="input" type="password" placeholder="••••••••" />
          </div>
          <div>
            <label class="form-label">Status</label>
            <select v-if="editing" v-model="editData.status" class="input">
              <option :value="10">Active</option>
              <option :value="9">Inactive</option>
            </select>
            <span v-else :class="['badge', user.status === 'active' ? 'badge-success' : 'badge-warning']">{{ user.status }}</span>
          </div>
          <div v-if="!editing">
            <label class="form-label">Last Login</label>
            <span class="field-value">{{ user.last_login || 'Never' }}</span>
          </div>
          <div v-if="!editing">
            <label class="form-label">Created</label>
            <span class="field-value">{{ user.created }}</span>
          </div>
        </div>
      </div>

      <!-- Roles Card -->
      <div class="card">
        <div class="card-header">
          <h3>Roles & Permissions</h3>
        </div>
        <div class="card-body">
          <div v-if="editing" style="margin-bottom: 20px;">
            <label class="form-label" style="margin-bottom: 8px;">Assign Roles</label>
            <div class="roles-checkboxes">
              <label v-for="role in allRoles" :key="role.name" class="checkbox-label">
                <input type="checkbox" :value="role.name" v-model="editData.roles" />
                <div>
                  <div style="font-weight: 600;">{{ role.label }}</div>
                  <div style="font-size: 11px; color: var(--theme-textSecondary);">{{ role.description }}</div>
                </div>
              </label>
            </div>
          </div>

          <div style="margin-bottom: 16px;">
            <h4 style="font-size: 13px; font-weight: 600; color: var(--theme-textSecondary); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">Current Roles</h4>
            <div class="flex gap-1" style="flex-wrap: wrap;">
              <span v-for="role in user.roles" :key="role" :class="['badge', roleBadgeClass(role)]">{{ role }}</span>
              <span v-if="!user.roles.length" style="color: var(--theme-textSecondary); font-size: 13px;">No roles assigned</span>
            </div>
          </div>

          <div>
            <h4 style="font-size: 13px; font-weight: 600; color: var(--theme-textSecondary); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">Effective Permissions</h4>
            <div class="permissions-grid">
              <div v-for="(perms, module) in groupedPermissions" :key="module" class="permission-group">
                <div class="permission-module">{{ module }}</div>
                <div class="permission-items">
                  <span v-for="perm in perms" :key="perm.name" class="badge badge-success" style="font-size: 11px;">{{ perm.label }}</span>
                </div>
              </div>
              <span v-if="!Object.keys(groupedPermissions).length" style="color: var(--theme-textSecondary); font-size: 13px;">No permissions</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="card">
      <div class="card-body" style="text-align: center; padding: 48px;">
        <p style="color: var(--theme-textSecondary);">User not found.</p>
        <button type="button" class="btn btn-primary" style="margin-top: 16px;" @click="router.push('/admin/users')">Back to Users</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const allRoles = ref([
  { name: 'admin', label: 'Administrator', description: 'Full system access' },
  { name: 'manager', label: 'Manager', description: 'Manage CRM, Pages, most features' },
  { name: 'user', label: 'Regular User', description: 'Basic access to view and edit own data' },
  { name: 'viewer', label: 'Viewer', description: 'Read-only access' },
])

const allPermissions = ref([
  { name: 'dashboard.view', label: 'View Dashboard', module: 'Dashboard' },
  { name: 'dashboard.stats', label: 'View Stats', module: 'Dashboard' },
  { name: 'crm.view', label: 'View CRM', module: 'CRM' },
  { name: 'crm.contacts.create', label: 'Create Contacts', module: 'CRM' },
  { name: 'crm.contacts.update', label: 'Update Contacts', module: 'CRM' },
  { name: 'crm.contacts.delete', label: 'Delete Contacts', module: 'CRM' },
  { name: 'crm.companies.create', label: 'Create Companies', module: 'CRM' },
  { name: 'crm.companies.update', label: 'Update Companies', module: 'CRM' },
  { name: 'crm.companies.delete', label: 'Delete Companies', module: 'CRM' },
  { name: 'crm.deals.create', label: 'Create Deals', module: 'CRM' },
  { name: 'crm.deals.update', label: 'Update Deals', module: 'CRM' },
  { name: 'crm.deals.delete', label: 'Delete Deals', module: 'CRM' },
  { name: 'pages.view', label: 'View Pages', module: 'Pages' },
  { name: 'pages.create', label: 'Create Pages', module: 'Pages' },
  { name: 'pages.update', label: 'Update Pages', module: 'Pages' },
  { name: 'pages.delete', label: 'Delete Pages', module: 'Pages' },
  { name: 'media.view', label: 'View Media', module: 'Media' },
  { name: 'media.upload', label: 'Upload Media', module: 'Media' },
  { name: 'media.delete', label: 'Delete Media', module: 'Media' },
  { name: 'ai.view', label: 'View AI', module: 'AI' },
  { name: 'ai.agents.create', label: 'Create Agents', module: 'AI' },
  { name: 'ai.chat', label: 'Use AI Chat', module: 'AI' },
  { name: 'rag.view', label: 'View RAG', module: 'RAG' },
  { name: 'rag.knowledge-bases.create', label: 'Create KBs', module: 'RAG' },
  { name: 'rag.chat', label: 'Use RAG Chat', module: 'RAG' },
  { name: 'users.view', label: 'View Users', module: 'Users' },
  { name: 'users.create', label: 'Create Users', module: 'Users' },
  { name: 'users.update', label: 'Update Users', module: 'Users' },
  { name: 'users.delete', label: 'Delete Users', module: 'Users' },
  { name: 'users.assign-roles', label: 'Assign Roles', module: 'Users' },
  { name: 'roles.view', label: 'View Roles', module: 'Roles' },
  { name: 'roles.create', label: 'Create Roles', module: 'Roles' },
  { name: 'roles.update', label: 'Update Roles', module: 'Roles' },
  { name: 'roles.delete', label: 'Delete Roles', module: 'Roles' },
  { name: 'roles.assign-permissions', label: 'Assign Permissions', module: 'Roles' },
  { name: 'tenants.view', label: 'View Tenants', module: 'Tenants' },
  { name: 'tenants.create', label: 'Create Tenants', module: 'Tenants' },
  { name: 'tenants.update', label: 'Update Tenants', module: 'Tenants' },
  { name: 'tenants.delete', label: 'Delete Tenants', module: 'Tenants' },
  { name: 'booking.view', label: 'View Bookings', module: 'Booking' },
  { name: 'booking.create', label: 'Create Bookings', module: 'Booking' },
  { name: 'kpi.view', label: 'View KPIs', module: 'KPI' },
  { name: 'cache.manage', label: 'Manage Cache', module: 'Cache' },
])

const users = ref([
  { id: 1, username: 'admin', full_name: 'System Admin', email: 'admin@example.com', status: 'active', roles: ['admin'], last_login: '2 hours ago', created: 'Jan 1, 2024', color: 'linear-gradient(135deg, #7c3aed, #a78bfa)', is_system: true },
  { id: 2, username: 'john.doe', full_name: 'John Doe', email: 'john@example.com', status: 'active', roles: ['manager'], last_login: '1 day ago', created: 'Feb 15, 2024', color: 'linear-gradient(135deg, #06b6d4, #67e8f9)', is_system: false },
  { id: 3, username: 'jane.smith', full_name: 'Jane Smith', email: 'jane@example.com', status: 'active', roles: ['user'], last_login: '3 days ago', created: 'Mar 20, 2024', color: 'linear-gradient(135deg, #10b981, #6ee7b7)', is_system: false },
  { id: 4, username: 'bob.wilson', full_name: 'Bob Wilson', email: 'bob@example.com', status: 'inactive', roles: ['viewer'], last_login: '2 weeks ago', created: 'Apr 10, 2024', color: 'linear-gradient(135deg, #f59e0b, #fbbf24)', is_system: false },
  { id: 5, username: 'sarah.connor', full_name: 'Sarah Connor', email: 'sarah@example.com', status: 'active', roles: ['manager', 'user'], last_login: '5 hours ago', created: 'May 5, 2024', color: 'linear-gradient(135deg, #ef4444, #fca5a5)', is_system: false },
])

const editing = ref(false)
const editData = ref({ username: '', full_name: '', email: '', password: '', status: 10, roles: [] })

const user = computed(() => {
  return users.value.find(u => u.id === Number(route.params.id))
})

const rolePermissionsMap = {
  admin: allPermissions.value.map(p => p.name),
  manager: allPermissions.value.filter(p => !p.name.startsWith('users.') && !p.name.startsWith('roles.') && !p.name.startsWith('cache.')).map(p => p.name),
  user: ['dashboard.view', 'dashboard.stats', 'crm.view', 'crm.contacts.create', 'crm.contacts.update', 'crm.companies.create', 'crm.companies.update', 'crm.deals.create', 'crm.deals.update', 'pages.view', 'pages.create', 'pages.update', 'media.view', 'media.upload', 'ai.view', 'ai.chat', 'rag.view', 'rag.chat', 'booking.view', 'booking.create', 'booking.update', 'kpi.view'],
  viewer: ['dashboard.view', 'dashboard.stats', 'crm.view', 'pages.view', 'media.view', 'ai.view', 'rag.view', 'booking.view', 'kpi.view'],
}

const groupedPermissions = computed(() => {
  if (!user.value) return {}
  const permNames = new Set()
  for (const roleName of user.value.roles) {
    const perms = rolePermissionsMap[roleName] || []
    perms.forEach(p => permNames.add(p))
  }
  const groups = {}
  for (const perm of allPermissions.value) {
    if (permNames.has(perm.name)) {
      if (!groups[perm.module]) groups[perm.module] = []
      groups[perm.module].push(perm)
    }
  }
  return groups
})

function roleBadgeClass(role) {
  return { admin: 'badge-danger', manager: 'badge-accent', user: 'badge-success', viewer: 'badge-info' }[role] || 'badge-info'
}

function startEdit() {
  if (user.value) {
    editData.value = {
      username: user.value.username,
      full_name: user.value.full_name,
      email: user.value.email,
      password: '',
      status: user.value.status === 'active' ? 10 : 9,
      roles: [...user.value.roles]
    }
    editing.value = true
  }
}

function cancelEdit() {
  editing.value = false
}

function saveUser() {
  if (user.value && editData.value.username) {
    Object.assign(user.value, {
      full_name: editData.value.full_name,
      email: editData.value.email,
      status: editData.value.status === 10 ? 'active' : 'inactive',
      roles: [...editData.value.roles]
    })
    editing.value = false
  }
}

onMounted(() => {
  if (user.value) {
    editData.value = {
      username: user.value.username,
      full_name: user.value.full_name,
      email: user.value.email,
      password: '',
      status: user.value.status === 'active' ? 10 : 9,
      roles: [...user.value.roles]
    }
  }
})
</script>

<style scoped>
.detail-grid {
  display: grid;
  grid-template-columns: 1fr 1.5fr;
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

.user-profile-header {
  display: flex;
  align-items: center;
  gap: 16px;
}

.user-avatar-lg {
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

.roles-checkboxes {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.checkbox-label {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 10px 14px;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  cursor: pointer;
  transition: all var(--transition);
}

.checkbox-label:hover {
  border-color: var(--theme-accent1);
}

.checkbox-label input:checked ~ div {
  color: var(--theme-accent1);
}

.permissions-grid {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.permission-group {
  padding: 10px;
  background: var(--theme-surface);
  border-radius: var(--radius-md);
}

.permission-module {
  font-size: 12px;
  font-weight: 700;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin-bottom: 6px;
}

.permission-items {
  display: flex;
  flex-wrap: wrap;
  gap: 4px;
}

@media (max-width: 768px) {
  .detail-grid {
    grid-template-columns: 1fr;
  }
}
</style>
