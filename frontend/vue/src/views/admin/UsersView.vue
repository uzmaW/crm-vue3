<template>
  <div class="users-view animate-fadeIn">
    <div class="page-header">
      <h1>User Management</h1>
      <div class="flex gap-3">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input v-model="search" class="input" placeholder="Search users..." />
        </div>
        <button type="button" class="btn btn-primary" @click="showModal = true">+ Add User</button>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div class="stat-card" v-for="(s, i) in userStats" :key="i">
        <div class="stat-icon">{{ s.icon }}</div>
        <div class="stat-value">{{ s.value }}</div>
        <div class="stat-label">{{ s.label }}</div>
      </div>
    </div>

    <!-- Users Table -->
    <div class="card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>User</th>
              <th>Email</th>
              <th>Roles</th>
              <th>Status</th>
              <th>Last Login</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="user in filteredUsers" :key="user.id">
              <td>
                <div class="user-cell">
                  <div class="user-avatar" :style="{ background: user.color }">
                    {{ user.full_name ? user.full_name.charAt(0) : user.username.charAt(0) }}
                  </div>
                  <div>
                    <div style="font-weight: 600;">{{ user.full_name || user.username }}</div>
                    <div style="font-size: 12px; color: var(--theme-textSecondary);">@{{ user.username }}</div>
                  </div>
                </div>
              </td>
              <td>{{ user.email }}</td>
              <td>
                <div class="flex gap-1" style="flex-wrap: wrap;">
                  <span v-for="role in user.roles" :key="role" :class="['badge', roleBadgeClass(role)]">{{ role }}</span>
                </div>
              </td>
              <td>
                <span :class="['badge', statusClass(user.status)]">{{ user.status }}</span>
              </td>
              <td>{{ user.last_login || 'Never' }}</td>
              <td>
                <div class="flex gap-2">
                  <button type="button" class="btn btn-ghost btn-sm" @click="viewUser(user)">👁️</button>
                  <button type="button" class="btn btn-ghost btn-sm" @click="editUser(user)">✏️</button>
                  <button type="button" class="btn btn-ghost btn-sm" style="color: var(--theme-danger);" @click="deleteUser(user.id)" :disabled="user.is_system">🗑️</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Add User Modal -->
    <Teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
        <div class="modal">
          <div class="modal-header">
            <h2>{{ editingUser ? 'Edit User' : 'Add User' }}</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="closeModal">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Username</label>
                <input v-model="formData.username" class="input" placeholder="Enter username" :disabled="editingUser" />
              </div>
              <div>
                <label class="form-label">Full Name</label>
                <input v-model="formData.full_name" class="input" placeholder="Enter full name" />
              </div>
              <div>
                <label class="form-label">Email</label>
                <input v-model="formData.email" class="input" type="email" placeholder="user@example.com" />
              </div>
              <div v-if="!editingUser">
                <label class="form-label">Password</label>
                <input v-model="formData.password" class="input" type="password" placeholder="Enter password" />
              </div>
              <div>
                <label class="form-label">Status</label>
                <select v-model="formData.status" class="input">
                  <option :value="10">Active</option>
                  <option :value="9">Inactive</option>
                </select>
              </div>
              <div>
                <label class="form-label">Roles</label>
                <div class="roles-checkboxes">
                  <label v-for="role in availableRoles" :key="role.name" class="checkbox-label">
                    <input type="checkbox" :value="role.name" v-model="formData.roles" />
                    <span>{{ role.label }}</span>
                  </label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeModal">Cancel</button>
            <button type="button" class="btn btn-primary" @click="saveUser">{{ editingUser ? 'Save Changes' : 'Add User' }}</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const search = ref('')
const showModal = ref(false)
const editingUser = ref(null)
const formData = ref({ username: '', full_name: '', email: '', password: '', status: 10, roles: [] })

const userStats = ref([
  { icon: '👥', value: '24', label: 'Total Users' },
  { icon: '✅', value: '20', label: 'Active' },
  { icon: '⏸️', value: '3', label: 'Inactive' },
  { icon: '🔑', value: '4', label: 'Roles' },
])

const availableRoles = ref([
  { name: 'admin', label: 'Administrator' },
  { name: 'manager', label: 'Manager' },
  { name: 'user', label: 'Regular User' },
  { name: 'viewer', label: 'Viewer' },
])

const users = ref([
  { id: 1, username: 'admin', full_name: 'System Admin', email: 'admin@example.com', status: 'active', roles: ['admin'], last_login: '2 hours ago', color: 'linear-gradient(135deg, #7c3aed, #a78bfa)', is_system: true },
  { id: 2, username: 'john.doe', full_name: 'John Doe', email: 'john@example.com', status: 'active', roles: ['manager'], last_login: '1 day ago', color: 'linear-gradient(135deg, #06b6d4, #67e8f9)', is_system: false },
  { id: 3, username: 'jane.smith', full_name: 'Jane Smith', email: 'jane@example.com', status: 'active', roles: ['user'], last_login: '3 days ago', color: 'linear-gradient(135deg, #10b981, #6ee7b7)', is_system: false },
  { id: 4, username: 'bob.wilson', full_name: 'Bob Wilson', email: 'bob@example.com', status: 'inactive', roles: ['viewer'], last_login: '2 weeks ago', color: 'linear-gradient(135deg, #f59e0b, #fbbf24)', is_system: false },
  { id: 5, username: 'sarah.connor', full_name: 'Sarah Connor', email: 'sarah@example.com', status: 'active', roles: ['manager', 'user'], last_login: '5 hours ago', color: 'linear-gradient(135deg, #ef4444, #fca5a5)', is_system: false },
])

const filteredUsers = computed(() => {
  if (!search.value) return users.value
  const q = search.value.toLowerCase()
  return users.value.filter(u =>
    u.username.toLowerCase().includes(q) ||
    u.full_name.toLowerCase().includes(q) ||
    u.email.toLowerCase().includes(q)
  )
})

function roleBadgeClass(role) {
  return { admin: 'badge-danger', manager: 'badge-accent', user: 'badge-success', viewer: 'badge-info' }[role] || 'badge-info'
}

function statusClass(status) {
  return { active: 'badge-success', inactive: 'badge-warning' }[status] || 'badge-info'
}

function viewUser(user) {
  router.push(`/admin/users/${user.id}`)
}

function editUser(user) {
  editingUser.value = user
  formData.value = {
    username: user.username,
    full_name: user.full_name,
    email: user.email,
    password: '',
    status: user.status === 'active' ? 10 : 9,
    roles: [...user.roles]
  }
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  editingUser.value = null
  formData.value = { username: '', full_name: '', email: '', password: '', status: 10, roles: [] }
}

function deleteUser(id) {
  if (confirm('Delete this user?')) {
    users.value = users.value.filter(u => u.id !== id)
  }
}

function saveUser() {
  if (editingUser.value) {
    editingUser.value.full_name = formData.value.full_name
    editingUser.value.email = formData.value.email
    editingUser.value.status = formData.value.status === 10 ? 'active' : 'inactive'
    editingUser.value.roles = [...formData.value.roles]
  } else if (formData.value.username && formData.value.email) {
    users.value.push({
      id: Date.now(),
      username: formData.value.username,
      full_name: formData.value.full_name,
      email: formData.value.email,
      status: formData.value.status === 10 ? 'active' : 'inactive',
      roles: [...formData.value.roles],
      last_login: 'Never',
      color: `linear-gradient(135deg, hsl(${Math.random() * 360}, 70%, 60%), hsl(${Math.random() * 360}, 70%, 70%))`,
      is_system: false
    })
  }
  closeModal()
}
</script>

<style scoped>
.user-cell {
  display: flex;
  align-items: center;
  gap: 12px;
}

.user-avatar {
  width: 40px;
  height: 40px;
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 700;
  font-size: 16px;
}

.roles-checkboxes {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.checkbox-label {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  cursor: pointer;
  font-size: 13px;
  transition: all var(--transition);
}

.checkbox-label:hover {
  border-color: var(--theme-accent1);
}

.checkbox-label input:checked + span {
  color: var(--theme-accent1);
}

.form-label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: var(--theme-text);
  margin-bottom: 4px;
}
</style>
