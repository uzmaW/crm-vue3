<template>
  <div class="roles-view animate-fadeIn">
    <div class="page-header">
      <h1>Roles & Permissions</h1>
      <button type="button" class="btn btn-primary" @click="showModal = true">+ Add Role</button>
    </div>

    <!-- Stats -->
    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div class="stat-card" v-for="(s, i) in roleStats" :key="i">
        <div class="stat-icon">{{ s.icon }}</div>
        <div class="stat-value">{{ s.value }}</div>
        <div class="stat-label">{{ s.label }}</div>
      </div>
    </div>

    <!-- Roles Grid -->
    <div class="grid grid-2">
      <div v-for="role in roles" :key="role.id" class="card role-card">
        <div class="card-body">
          <div class="role-header">
            <div class="role-icon" :style="{ background: role.color }">
              {{ role.name.charAt(0).toUpperCase() }}
            </div>
            <div style="flex: 1;">
              <div class="flex gap-2" style="align-items: center;">
                <h3 style="margin: 0;">{{ role.label }}</h3>
                <span v-if="role.is_system" class="badge badge-warning" style="font-size: 10px;">System</span>
              </div>
              <div style="font-size: 13px; color: var(--theme-textSecondary); margin-top: 2px;">{{ role.name }}</div>
            </div>
          </div>
          <p style="font-size: 13px; color: var(--theme-textSecondary); margin: 12px 0;">{{ role.description }}</p>

          <div class="role-meta">
            <div class="meta-item">
              <span class="meta-value">{{ role.user_count }}</span>
              <span class="meta-label">Users</span>
            </div>
            <div class="meta-item">
              <span class="meta-value">{{ role.permission_count }}</span>
              <span class="meta-label">Permissions</span>
            </div>
          </div>

          <div style="margin-top: 12px;">
            <div style="font-size: 11px; font-weight: 600; color: var(--theme-textSecondary); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">Modules</div>
            <div class="flex gap-1" style="flex-wrap: wrap;">
              <span v-for="mod in role.modules" :key="mod" class="badge badge-accent" style="font-size: 11px;">{{ mod }}</span>
            </div>
          </div>

          <div class="flex gap-2" style="margin-top: 16px;">
            <button type="button" class="btn btn-secondary btn-sm" style="flex: 1;" @click="viewRole(role)">Manage Permissions</button>
            <button type="button" class="btn btn-ghost btn-sm" @click="editRole(role)">✏️</button>
            <button type="button" class="btn btn-ghost btn-sm" style="color: var(--theme-danger);" @click="deleteRole(role.id)" :disabled="role.is_system">🗑️</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Add/Edit Role Modal -->
    <Teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
        <div class="modal">
          <div class="modal-header">
            <h2>{{ editingRole ? 'Edit Role' : 'Add Role' }}</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="closeModal">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Role Name (slug)</label>
                <input v-model="formData.name" class="input" placeholder="e.g. editor" :disabled="editingRole?.is_system" />
              </div>
              <div>
                <label class="form-label">Label</label>
                <input v-model="formData.label" class="input" placeholder="e.g. Editor" />
              </div>
              <div>
                <label class="form-label">Description</label>
                <textarea v-model="formData.description" class="input" rows="3" placeholder="Describe this role's purpose"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeModal">Cancel</button>
            <button type="button" class="btn btn-primary" @click="saveRole">{{ editingRole ? 'Save Changes' : 'Add Role' }}</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const showModal = ref(false)
const editingRole = ref(null)
const formData = ref({ name: '', label: '', description: '' })

const roleStats = ref([
  { icon: '🔑', value: '4', label: 'Total Roles' },
  { icon: '🛡️', value: '44', label: 'Permissions' },
  { icon: '👥', value: '24', label: 'Assigned Users' },
  { icon: '📦', value: '12', label: 'Modules' },
])

const roles = ref([
  { id: 1, name: 'admin', label: 'Administrator', description: 'Full system access with all permissions. Can manage all modules, users, and settings.', user_count: 1, permission_count: 44, modules: ['Dashboard', 'CRM', 'Pages', 'Media', 'AI', 'RAG', 'Users', 'Roles', 'Tenants', 'Booking', 'KPI', 'Cache'], color: 'linear-gradient(135deg, #ef4444, #fca5a5)', is_system: true },
  { id: 2, name: 'manager', label: 'Manager', description: 'Can manage CRM, Pages, and most features. Cannot manage users or system settings.', user_count: 2, permission_count: 38, modules: ['Dashboard', 'CRM', 'Pages', 'Media', 'AI', 'RAG', 'Tenants', 'Booking', 'KPI'], color: 'linear-gradient(135deg, #7c3aed, #a78bfa)', is_system: false },
  { id: 3, name: 'user', label: 'Regular User', description: 'Basic access to view and edit own data. Can use CRM, Pages, AI Chat, and RAG.', user_count: 15, permission_count: 22, modules: ['Dashboard', 'CRM', 'Pages', 'Media', 'AI', 'RAG', 'Booking', 'KPI'], color: 'linear-gradient(135deg, #10b981, #6ee7b7)', is_system: false },
  { id: 4, name: 'viewer', label: 'Viewer', description: 'Read-only access. Can view data across modules but cannot create or edit.', user_count: 6, permission_count: 9, modules: ['Dashboard', 'CRM', 'Pages', 'Media', 'AI', 'RAG', 'Booking', 'KPI'], color: 'linear-gradient(135deg, #06b6d4, #67e8f9)', is_system: false },
])

function viewRole(role) {
  router.push(`/admin/roles/${role.id}`)
}

function editRole(role) {
  editingRole.value = role
  formData.value = { name: role.name, label: role.label, description: role.description }
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  editingRole.value = null
  formData.value = { name: '', label: '', description: '' }
}

function deleteRole(id) {
  if (confirm('Delete this role? Users with this role will lose its permissions.')) {
    roles.value = roles.value.filter(r => r.id !== id)
  }
}

function saveRole() {
  if (editingRole.value) {
    editingRole.value.label = formData.value.label
    editingRole.value.description = formData.value.description
  } else if (formData.value.name && formData.value.label) {
    roles.value.push({
      id: Date.now(),
      name: formData.value.name,
      label: formData.value.label,
      description: formData.value.description,
      user_count: 0,
      permission_count: 0,
      modules: [],
      color: `linear-gradient(135deg, hsl(${Math.random() * 360}, 70%, 60%), hsl(${Math.random() * 360}, 70%, 70%))`,
      is_system: false
    })
  }
  closeModal()
}
</script>

<style scoped>
.role-card {
  transition: all var(--transition);
}

.role-card:hover {
  transform: translateY(-2px);
  box-shadow: var(--theme-glow);
  border-color: var(--theme-accent1);
}

.role-header {
  display: flex;
  align-items: center;
  gap: 14px;
}

.role-icon {
  width: 48px;
  height: 48px;
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 700;
  font-size: 20px;
}

.role-meta {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
  padding: 12px 0;
  border-top: 1px solid var(--theme-border);
}

.meta-item {
  text-align: center;
}

.meta-value {
  display: block;
  font-size: 20px;
  font-weight: 700;
  color: var(--theme-text);
}

.meta-label {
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
