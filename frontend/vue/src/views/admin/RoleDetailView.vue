<template>
  <div class="role-detail-view animate-fadeIn">
    <div class="page-header">
      <div class="flex gap-3" style="align-items: center;">
        <button type="button" class="btn btn-ghost" @click="router.push('/admin/roles')">← Back</button>
        <h1>{{ editing ? 'Edit Role' : (role ? role.label : 'Role Not Found') }}</h1>
        <span v-if="role?.is_system" class="badge badge-warning">System Role</span>
      </div>
      <div class="flex gap-3" v-if="role">
        <button type="button" class="btn btn-secondary" @click="startEdit" v-if="!editing">Edit</button>
        <button type="button" class="btn btn-primary" @click="saveRole" v-if="editing">Save Changes</button>
        <button type="button" class="btn btn-secondary" @click="cancelEdit" v-if="editing">Cancel</button>
      </div>
    </div>

    <div v-if="role" class="detail-grid">
      <!-- Role Info Card -->
      <div class="card">
        <div class="card-header"><h3>Role Info</h3></div>
        <div class="card-body" style="display: flex; flex-direction: column; gap: 16px;">
          <div class="role-profile-header">
            <div class="role-icon-lg" :style="{ background: role.color }">
              {{ role.name.charAt(0).toUpperCase() }}
            </div>
            <div v-if="editing">
              <label class="form-label">Role Label</label>
              <input v-model="editData.label" class="input" placeholder="Role label" />
            </div>
            <span v-else style="font-size: 18px; font-weight: 600;">{{ role.label }}</span>
          </div>
          <div>
            <label class="form-label">Name (slug)</label>
            <input v-if="editing" v-model="editData.name" class="input" placeholder="role-slug" :disabled="role.is_system" style="opacity: 0.6;" />
            <span v-else class="field-value">{{ role.name }}</span>
          </div>
          <div>
            <label class="form-label">Description</label>
            <textarea v-if="editing" v-model="editData.description" class="input" rows="3" placeholder="Role description"></textarea>
            <span v-else class="field-value">{{ role.description || 'No description' }}</span>
          </div>
          <div v-if="!editing">
            <label class="form-label">Users with this role</label>
            <span class="field-value">{{ role.user_count }} users</span>
          </div>
        </div>
      </div>

      <!-- Permissions Card -->
      <div class="card permissions-card">
        <div class="card-header">
          <h3>Permissions</h3>
          <div v-if="editing" class="flex gap-2">
            <button type="button" class="btn btn-ghost btn-sm" @click="selectAllPermissions">Select All</button>
            <button type="button" class="btn btn-ghost btn-sm" @click="deselectAllPermissions">Deselect All</button>
          </div>
        </div>
        <div class="card-body">
          <div class="permissions-modules">
            <div v-for="mod in modules" :key="mod.name" class="module-group">
              <div class="module-header" @click="mod.expanded = !mod.expanded">
                <div class="flex gap-2" style="align-items: center;">
                  <span class="module-toggle">{{ mod.expanded ? '▼' : '▶' }}</span>
                  <h4 class="module-name">{{ mod.label }}</h4>
                  <span class="module-count">{{ getModulePermCount(mod.name) }}/{{ mod.permissions.length }}</span>
                </div>
                <label v-if="editing" class="toggle-all" @click.stop>
                  <input type="checkbox" :checked="isModuleFullySelected(mod)" @change="toggleModule(mod)" />
                  <span style="font-size: 12px; color: var(--theme-textSecondary);">All</span>
                </label>
              </div>
              <div v-if="mod.expanded" class="module-permissions">
                <label v-for="perm in mod.permissions" :key="perm.name" class="perm-checkbox" :class="{ disabled: !editing }">
                  <input type="checkbox" :value="perm.name" v-model="editData.permissions" :disabled="!editing" />
                  <div>
                    <div style="font-weight: 500; font-size: 13px;">{{ perm.label }}</div>
                    <div style="font-size: 11px; color: var(--theme-textSecondary);">{{ perm.name }}</div>
                  </div>
                </label>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="card">
      <div class="card-body" style="text-align: center; padding: 48px;">
        <p style="color: var(--theme-textSecondary);">Role not found.</p>
        <button type="button" class="btn btn-primary" style="margin-top: 16px;" @click="router.push('/admin/roles')">Back to Roles</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const roles = ref([
  { id: 1, name: 'admin', label: 'Administrator', description: 'Full system access with all permissions.', user_count: 1, color: 'linear-gradient(135deg, #ef4444, #fca5a5)', is_system: true },
  { id: 2, name: 'manager', label: 'Manager', description: 'Can manage CRM, Pages, and most features.', user_count: 2, color: 'linear-gradient(135deg, #7c3aed, #a78bfa)', is_system: false },
  { id: 3, name: 'user', label: 'Regular User', description: 'Basic access to view and edit own data.', user_count: 15, color: 'linear-gradient(135deg, #10b981, #6ee7b7)', is_system: false },
  { id: 4, name: 'viewer', label: 'Viewer', description: 'Read-only access.', user_count: 6, color: 'linear-gradient(135deg, #06b6d4, #67e8f9)', is_system: false },
])

const allPermissions = ref([
  { name: 'dashboard.view', label: 'View Dashboard', module: 'dashboard' },
  { name: 'dashboard.stats', label: 'View Statistics', module: 'dashboard' },
  { name: 'crm.view', label: 'View CRM', module: 'crm' },
  { name: 'crm.contacts.create', label: 'Create Contacts', module: 'crm' },
  { name: 'crm.contacts.update', label: 'Update Contacts', module: 'crm' },
  { name: 'crm.contacts.delete', label: 'Delete Contacts', module: 'crm' },
  { name: 'crm.companies.create', label: 'Create Companies', module: 'crm' },
  { name: 'crm.companies.update', label: 'Update Companies', module: 'crm' },
  { name: 'crm.companies.delete', label: 'Delete Companies', module: 'crm' },
  { name: 'crm.deals.create', label: 'Create Deals', module: 'crm' },
  { name: 'crm.deals.update', label: 'Update Deals', module: 'crm' },
  { name: 'crm.deals.delete', label: 'Delete Deals', module: 'crm' },
  { name: 'pages.view', label: 'View Pages', module: 'pages' },
  { name: 'pages.create', label: 'Create Pages', module: 'pages' },
  { name: 'pages.update', label: 'Update Pages', module: 'pages' },
  { name: 'pages.delete', label: 'Delete Pages', module: 'pages' },
  { name: 'media.view', label: 'View Media', module: 'media' },
  { name: 'media.upload', label: 'Upload Media', module: 'media' },
  { name: 'media.delete', label: 'Delete Media', module: 'media' },
  { name: 'ai.view', label: 'View AI', module: 'ai' },
  { name: 'ai.agents.create', label: 'Create Agents', module: 'ai' },
  { name: 'ai.agents.update', label: 'Update Agents', module: 'ai' },
  { name: 'ai.agents.delete', label: 'Delete Agents', module: 'ai' },
  { name: 'ai.chat', label: 'Use AI Chat', module: 'ai' },
  { name: 'rag.view', label: 'View RAG', module: 'rag' },
  { name: 'rag.knowledge-bases.create', label: 'Create Knowledge Bases', module: 'rag' },
  { name: 'rag.knowledge-bases.update', label: 'Update Knowledge Bases', module: 'rag' },
  { name: 'rag.knowledge-bases.delete', label: 'Delete Knowledge Bases', module: 'rag' },
  { name: 'rag.chat', label: 'Use RAG Chat', module: 'rag' },
  { name: 'users.view', label: 'View Users', module: 'users' },
  { name: 'users.create', label: 'Create Users', module: 'users' },
  { name: 'users.update', label: 'Update Users', module: 'users' },
  { name: 'users.delete', label: 'Delete Users', module: 'users' },
  { name: 'users.assign-roles', label: 'Assign Roles', module: 'users' },
  { name: 'roles.view', label: 'View Roles', module: 'roles' },
  { name: 'roles.create', label: 'Create Roles', module: 'roles' },
  { name: 'roles.update', label: 'Update Roles', module: 'roles' },
  { name: 'roles.delete', label: 'Delete Roles', module: 'roles' },
  { name: 'roles.assign-permissions', label: 'Assign Permissions', module: 'roles' },
  { name: 'tenants.view', label: 'View Tenants', module: 'tenants' },
  { name: 'tenants.create', label: 'Create Tenants', module: 'tenants' },
  { name: 'tenants.update', label: 'Update Tenants', module: 'tenants' },
  { name: 'tenants.delete', label: 'Delete Tenants', module: 'tenants' },
  { name: 'booking.view', label: 'View Bookings', module: 'booking' },
  { name: 'booking.create', label: 'Create Bookings', module: 'booking' },
  { name: 'booking.update', label: 'Update Bookings', module: 'booking' },
  { name: 'booking.delete', label: 'Delete Bookings', module: 'booking' },
  { name: 'kpi.view', label: 'View KPIs', module: 'kpi' },
  { name: 'cache.manage', label: 'Manage Cache', module: 'cache' },
])

const rolePermissionsMap = {
  admin: allPermissions.value.map(p => p.name),
  manager: allPermissions.value.filter(p => !p.name.startsWith('users.') && !p.name.startsWith('roles.') && !p.name.startsWith('cache.')).map(p => p.name),
  user: ['dashboard.view', 'dashboard.stats', 'crm.view', 'crm.contacts.create', 'crm.contacts.update', 'crm.companies.create', 'crm.companies.update', 'crm.deals.create', 'crm.deals.update', 'pages.view', 'pages.create', 'pages.update', 'media.view', 'media.upload', 'ai.view', 'ai.chat', 'rag.view', 'rag.chat', 'booking.view', 'booking.create', 'booking.update', 'kpi.view'],
  viewer: ['dashboard.view', 'dashboard.stats', 'crm.view', 'pages.view', 'media.view', 'ai.view', 'rag.view', 'booking.view', 'kpi.view'],
}

const modules = reactive([
  { name: 'dashboard', label: 'Dashboard', expanded: true, permissions: allPermissions.value.filter(p => p.module === 'dashboard') },
  { name: 'crm', label: 'CRM', expanded: true, permissions: allPermissions.value.filter(p => p.module === 'crm') },
  { name: 'pages', label: 'Pages', expanded: false, permissions: allPermissions.value.filter(p => p.module === 'pages') },
  { name: 'media', label: 'Media', expanded: false, permissions: allPermissions.value.filter(p => p.module === 'media') },
  { name: 'ai', label: 'AI', expanded: false, permissions: allPermissions.value.filter(p => p.module === 'ai') },
  { name: 'rag', label: 'RAG', expanded: false, permissions: allPermissions.value.filter(p => p.module === 'rag') },
  { name: 'users', label: 'Users', expanded: false, permissions: allPermissions.value.filter(p => p.module === 'users') },
  { name: 'roles', label: 'Roles', expanded: false, permissions: allPermissions.value.filter(p => p.module === 'roles') },
  { name: 'tenants', label: 'Tenants', expanded: false, permissions: allPermissions.value.filter(p => p.module === 'tenants') },
  { name: 'booking', label: 'Booking', expanded: false, permissions: allPermissions.value.filter(p => p.module === 'booking') },
  { name: 'kpi', label: 'KPI', expanded: false, permissions: allPermissions.value.filter(p => p.module === 'kpi') },
  { name: 'cache', label: 'Cache', expanded: false, permissions: allPermissions.value.filter(p => p.module === 'cache') },
])

const editing = ref(false)
const editData = ref({ name: '', label: '', description: '', permissions: [] })

const role = computed(() => {
  return roles.value.find(r => r.id === Number(route.params.id))
})

function getModulePermCount(modName) {
  const modPerms = allPermissions.value.filter(p => p.module === modName).map(p => p.name)
  return editData.value.permissions.filter(p => modPerms.includes(p)).length
}

function isModuleFullySelected(mod) {
  const modPermNames = mod.permissions.map(p => p.name)
  return modPermNames.every(p => editData.value.permissions.includes(p))
}

function toggleModule(mod) {
  const modPermNames = mod.permissions.map(p => p.name)
  if (isModuleFullySelected(mod)) {
    editData.value.permissions = editData.value.permissions.filter(p => !modPermNames.includes(p))
  } else {
    for (const p of modPermNames) {
      if (!editData.value.permissions.includes(p)) {
        editData.value.permissions.push(p)
      }
    }
  }
}

function selectAllPermissions() {
  editData.value.permissions = allPermissions.value.map(p => p.name)
}

function deselectAllPermissions() {
  editData.value.permissions = []
}

function startEdit() {
  if (role.value) {
    editData.value = {
      name: role.value.name,
      label: role.value.label,
      description: role.value.description,
      permissions: [...(rolePermissionsMap[role.value.name] || [])]
    }
    editing.value = true
  }
}

function cancelEdit() {
  editing.value = false
}

function saveRole() {
  if (role.value && editData.value.label) {
    rolePermissionsMap[role.value.name] = [...editData.value.permissions]
    Object.assign(role.value, {
      label: editData.value.label,
      description: editData.value.description
    })
    editing.value = false
  }
}

onMounted(() => {
  if (role.value) {
    editData.value = {
      name: role.value.name,
      label: role.value.label,
      description: role.value.description,
      permissions: [...(rolePermissionsMap[role.value.name] || [])]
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

.role-profile-header {
  display: flex;
  align-items: center;
  gap: 16px;
}

.role-icon-lg {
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

.permissions-card {
  grid-column: 1 / -1;
}

.module-group {
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  margin-bottom: 8px;
  overflow: hidden;
}

.module-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 16px;
  background: var(--theme-surface);
  cursor: pointer;
  user-select: none;
  transition: background var(--transition);
}

.module-header:hover {
  background: var(--theme-bgCardHover);
}

.module-toggle {
  font-size: 10px;
  color: var(--theme-textSecondary);
  width: 12px;
}

.module-name {
  margin: 0;
  font-size: 14px;
  font-weight: 600;
  color: var(--theme-text);
}

.module-count {
  font-size: 11px;
  color: var(--theme-textSecondary);
  background: var(--theme-bg);
  padding: 2px 8px;
  border-radius: 10px;
}

.toggle-all {
  display: flex;
  align-items: center;
  gap: 6px;
  cursor: pointer;
}

.module-permissions {
  padding: 8px 16px;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 4px;
}

.perm-checkbox {
  display: flex;
  align-items: flex-start;
  gap: 8px;
  padding: 8px 10px;
  border-radius: var(--radius-sm);
  cursor: pointer;
  transition: background var(--transition);
}

.perm-checkbox:hover:not(.disabled) {
  background: var(--theme-gradientSubtle);
}

.perm-checkbox.disabled {
  cursor: default;
  opacity: 0.7;
}

@media (max-width: 768px) {
  .detail-grid {
    grid-template-columns: 1fr;
  }
}
</style>
