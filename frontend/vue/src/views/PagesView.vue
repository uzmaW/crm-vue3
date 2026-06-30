<template>
  <div class="pages-view animate-fadeIn">
    <div class="page-header">
      <h1>Page CMS</h1>
        <button type="button" class="btn btn-primary" @click="editingPage = null; newPage = { title: '', slug: '', template: 'Default' }; showModal = true">+ Create Page</button>
    </div>

    <!-- Stats -->
    <div class="grid grid-4" style="margin-bottom: 24px;">
      <div class="stat-card" v-for="(s, i) in pageStats" :key="i">
        <div class="stat-icon">{{ s.icon }}</div>
        <div class="stat-value">{{ s.value }}</div>
        <div class="stat-label">{{ s.label }}</div>
      </div>
    </div>

    <!-- Pages List -->
    <div class="card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Page</th>
              <th>Template</th>
              <th>Status</th>
              <th>Author</th>
              <th>Updated</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="page in pages" :key="page.id">
              <td>
                <div>
                  <div style="font-weight: 600;">{{ page.title }}</div>
                  <div style="font-size: 12px; color: var(--theme-textSecondary);">{{ page.slug }}</div>
                </div>
              </td>
              <td><span class="badge badge-accent">{{ page.template }}</span></td>
              <td>
                <span :class="['badge', statusClass(page.status)]">{{ page.status }}</span>
              </td>
              <td>{{ page.author }}</td>
              <td>{{ page.updated }}</td>
              <td>
                <div class="flex gap-2">
                  <button type="button" class="btn btn-ghost btn-sm" @click="viewPage(page)">👁️</button>
                  <button type="button" class="btn btn-ghost btn-sm" @click="editPage(page)">✏️</button>
                  <button type="button" class="btn btn-ghost btn-sm" style="color: var(--theme-danger);" @click="deletePage(page.id)">🗑️</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Templates -->
    <div class="card" style="margin-top: 24px;">
      <div class="card-header">
        <h3>Page Templates</h3>
      </div>
      <div class="card-body">
        <div class="grid grid-3">
          <div v-for="tpl in templates" :key="tpl.name" class="template-card" @click="router.push(`/pages/templates/${tpl.name.toLowerCase()}`)" style="cursor: pointer;">
            <div class="template-preview" :style="{ background: tpl.gradient }">
              <span style="font-size: 32px;">{{ tpl.icon }}</span>
            </div>
            <div class="template-info">
              <h4>{{ tpl.name }}</h4>
              <p>{{ tpl.description }}</p>
              <span class="badge badge-info">{{ tpl.pages }} pages</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <Teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
        <div class="modal">
          <div class="modal-header">
            <h2>{{ editingPage ? 'Edit Page' : 'Create Page' }}</h2>
            <button type="button" class="btn btn-ghost btn-sm" @click="closeModal">✕</button>
          </div>
          <div class="modal-body">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div>
                <label class="form-label">Page Title</label>
                <input v-model="newPage.title" class="input" placeholder="Enter page title" />
              </div>
              <div>
                <label class="form-label">Slug</label>
                <input v-model="newPage.slug" class="input" placeholder="page-slug" />
              </div>
              <div>
                <label class="form-label">Template</label>
                <select v-model="newPage.template" class="input">
                  <option>Default</option>
                  <option>Landing</option>
                  <option>Blog</option>
                  <option>Contact</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeModal">Cancel</button>
            <button type="button" class="btn btn-primary" @click="createPage">{{ editingPage ? 'Save Changes' : 'Create Page' }}</button>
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

const showModal = ref(false)
const editingPage = ref(null)
const newPage = ref({ title: '', slug: '', template: 'Default' })

const pageStats = ref([
  { icon: '📄', value: '89', label: 'Total Pages' },
  { icon: '✅', value: '67', label: 'Published' },
  { icon: '📝', value: '15', label: 'Drafts' },
  { icon: '📦', value: '7', label: 'Templates' },
])

const pages = ref([
  { id: 1, title: 'Home Page', slug: '/home', template: 'Landing', status: 'published', author: 'Admin', updated: '2 hours ago' },
  { id: 2, title: 'About Us', slug: '/about', template: 'Default', status: 'published', author: 'Admin', updated: '1 day ago' },
  { id: 3, title: 'Services', slug: '/services', template: 'Default', status: 'published', author: 'John', updated: '3 days ago' },
  { id: 4, title: 'Blog Post: AI Trends', slug: '/blog/ai-trends', template: 'Blog', status: 'draft', author: 'Sarah', updated: '1 week ago' },
  { id: 5, title: 'Contact Us', slug: '/contact', template: 'Contact', status: 'published', author: 'Admin', updated: '2 weeks ago' },
  { id: 6, title: 'Pricing Page', slug: '/pricing', template: 'Landing', status: 'archived', author: 'John', updated: '1 month ago' },
])

const templates = ref([
  { name: 'Default', description: 'Standard page layout with header and content area', icon: '📄', pages: 34, gradient: 'linear-gradient(135deg, #667eea, #764ba2)' },
  { name: 'Landing', description: 'Marketing landing page with hero section', icon: '🚀', pages: 18, gradient: 'linear-gradient(135deg, #f093fb, #f5576c)' },
  { name: 'Blog', description: 'Blog post layout with sidebar', icon: '✍️', pages: 22, gradient: 'linear-gradient(135deg, #4facfe, #00f2fe)' },
  { name: 'Contact', description: 'Contact form with map integration', icon: '📬', pages: 8, gradient: 'linear-gradient(135deg, #43e97b, #38f9d7)' },
])

function statusClass(status) {
  return { published: 'badge-success', draft: 'badge-warning', archived: 'badge-info' }[status] || 'badge-info'
}

function viewPage(page) {
  router.push(`/pages/${page.id}`)
}

function editPage(page) {
  router.push(`/pages/${page.id}`)
}

function closeModal() {
  showModal.value = false
  editingPage.value = null
  newPage.value = { title: '', slug: '', template: 'Default' }
}

function deletePage(id) {
  if (confirm('Delete this page?')) {
    pages.value = pages.value.filter(p => p.id !== id)
  }
}

function createPage() {
  if (newPage.value.title) {
    if (editingPage.value) {
      editingPage.value.title = newPage.value.title
      editingPage.value.slug = newPage.value.slug
      editingPage.value.template = newPage.value.template
      editingPage.value.updated = 'just now'
    } else {
      pages.value.unshift({
        id: Date.now(),
        ...newPage.value,
        status: 'draft',
        author: 'Admin',
        updated: 'just now'
      })
    }
    newPage.value = { title: '', slug: '', template: 'Default' }
    editingPage.value = null
    showModal.value = false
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

.template-card {
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-lg);
  overflow: hidden;
  transition: all var(--transition);

  &:hover {
    transform: translateY(-2px);
    box-shadow: var(--theme-glow);
    border-color: var(--theme-accent1);
  }
}

.template-preview {
  height: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.template-info {
  padding: 16px;

  h4 { font-size: 14px; font-weight: 600; margin-bottom: 4px; }
  p { font-size: 12px; color: var(--theme-textSecondary); margin-bottom: 8px; }
}
</style>
