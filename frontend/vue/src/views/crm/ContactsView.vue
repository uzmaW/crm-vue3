<template>
  <div class="contacts-view animate-fadeIn">
    <div class="page-header">
      <h1>Contacts</h1>
      <div class="flex gap-3">
        <div class="search-bar">
          <span class="search-icon">🔍</span>
          <input v-model="search" class="input" placeholder="Search contacts..." />
        </div>
        <button type="button" class="btn btn-primary" @click="showModal = true">+ Add Contact</button>
      </div>
    </div>

    <div class="card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Contact</th>
              <th>Email</th>
              <th>Company</th>
              <th>Phone</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="contact in filteredContacts" :key="contact.id" class="animate-slideIn">
              <td>
                <div class="flex items-center gap-3">
                  <div class="avatar" :style="{ background: themeStore.theme.colors.gradient }">
                    {{ contact.name.charAt(0) }}
                  </div>
                  <span style="font-weight: 600;">{{ contact.name }}</span>
                </div>
              </td>
              <td>{{ contact.email }}</td>
              <td>{{ contact.company }}</td>
              <td>{{ contact.phone }}</td>
              <td>
                <span :class="['badge', contact.status === 'active' ? 'badge-success' : 'badge-warning']">
                  {{ contact.status }}
                </span>
              </td>
              <td>
                <div class="flex gap-2">
                  <button type="button" class="btn btn-ghost btn-sm" @click="editContact(contact)">✏️</button>
                  <button type="button" class="btn btn-ghost btn-sm" style="color: var(--theme-danger);" @click="deleteContact(contact.id)">🗑️</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Add Contact Modal -->
    <Teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
        <div class="modal">
          <div class="modal-header">
            <h2>Add Contact</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="showModal = false">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Full Name</label>
                <input v-model="newContact.name" class="input" placeholder="Enter full name" />
              </div>
              <div>
                <label class="form-label">Email</label>
                <input v-model="newContact.email" class="input" placeholder="email@example.com" />
              </div>
              <div>
                <label class="form-label">Company</label>
                <input v-model="newContact.company" class="input" placeholder="Company name" />
              </div>
              <div>
                <label class="form-label">Phone</label>
                <input v-model="newContact.phone" class="input" placeholder="+1 (555) 000-0000" />
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showModal = false">Cancel</button>
            <button type="button" class="btn btn-primary" @click="addContact">Add Contact</button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useThemeStore } from '../../stores/theme'

const themeStore = useThemeStore()
const search = ref('')
const showModal = ref(false)
const newContact = ref({ name: '', email: '', company: '', phone: '' })

const contacts = ref([
  { id: 1, name: 'Sarah Chen', email: 'sarah@acme.com', company: 'Acme Corp', phone: '+1 (555) 123-4567', status: 'active' },
  { id: 2, name: 'Marcus Rivera', email: 'marcus@techstart.io', company: 'TechStart', phone: '+1 (555) 234-5678', status: 'active' },
  { id: 3, name: 'Aisha Patel', email: 'aisha@globalinc.com', company: 'Global Inc', phone: '+1 (555) 345-6789', status: 'inactive' },
  { id: 4, name: 'James Wilson', email: 'james@dataflow.co', company: 'DataFlow', phone: '+1 (555) 456-7890', status: 'active' },
  { id: 5, name: 'Elena Kozlov', email: 'elena@cloudbase.io', company: 'CloudBase', phone: '+1 (555) 567-8901', status: 'active' },
  { id: 6, name: 'David Kim', email: 'david@megacorp.com', company: 'MegaCorp', phone: '+1 (555) 678-9012', status: 'inactive' },
])

const filteredContacts = computed(() => {
  if (!search.value) return contacts.value
  const q = search.value.toLowerCase()
  return contacts.value.filter(c => c.name.toLowerCase().includes(q) || c.email.toLowerCase().includes(q) || c.company.toLowerCase().includes(q))
})

function addContact() {
  if (newContact.value.name && newContact.value.email) {
    contacts.value.push({ id: Date.now(), ...newContact.value, status: 'active' })
    newContact.value = { name: '', email: '', company: '', phone: '' }
    showModal.value = false
  }
}

function editContact(contact) {
  newContact.value = { name: contact.name, email: contact.email, company: contact.company, phone: contact.phone }
  showModal.value = true
}

function deleteContact(id) {
  if (confirm('Delete this contact?')) {
    contacts.value = contacts.value.filter(c => c.id !== id)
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

.avatar {
  width: 36px; height: 36px;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: white; font-weight: 700; font-size: 14px;
  flex-shrink: 0;
}
</style>
