<template>
  <div class="template-detail-view animate-fadeIn">
    <div class="page-header">
      <div class="flex gap-3" style="align-items: center;">
        <button type="button" class="btn btn-ghost" @click="router.push('/pages')">← Back</button>
        <h1>{{ template ? template.name + ' Template' : 'Template Not Found' }}</h1>
      </div>
      <div class="flex gap-3" v-if="template">
        <button type="button" class="btn btn-secondary" @click="editing = true" v-if="!editing">Edit Template</button>
        <button type="button" class="btn btn-primary" @click="saveTemplate" v-if="editing">Save</button>
        <button type="button" class="btn btn-secondary" @click="editing = false" v-if="editing">Cancel</button>
      </div>
    </div>

    <div v-if="template" class="template-content">
      <div class="detail-grid">
        <div class="card">
          <div class="card-header"><h3>Template Info</h3></div>
          <div class="card-body" style="display: flex; flex-direction: column; gap: 16px;">
            <div>
              <label class="form-label">Name</label>
              <input v-if="editing" v-model="editData.name" class="input" />
              <span v-else class="field-value">{{ template.name }}</span>
            </div>
            <div>
              <label class="form-label">Description</label>
              <input v-if="editing" v-model="editData.description" class="input" />
              <span v-else class="field-value">{{ template.description }}</span>
            </div>
            <div>
              <label class="form-label">Icon</label>
              <div v-if="editing" class="icon-picker">
                <button type="button" v-for="icon in iconOptions" :key="icon" :class="['icon-option', { active: editData.icon === icon }]" @click="editData.icon = icon">{{ icon }}</button>
              </div>
              <span v-else class="field-value" style="font-size: 24px;">{{ template.icon }}</span>
            </div>
            <div>
              <label class="form-label">Pages Using This Template</label>
              <span class="field-value">{{ template.pages }} pages</span>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header"><h3>Layout Structure</h3></div>
          <div class="card-body">
            <div v-if="!editing" class="layout-preview">
              <div v-for="(section, idx) in template.layout" :key="idx" class="layout-section" :style="{ borderColor: section.color }">
                <div class="section-badge" :style="{ background: section.color }">{{ section.type }}</div>
                <div class="section-name">{{ section.name }}</div>
                <div class="section-desc">{{ section.description }}</div>
              </div>
            </div>
            <div v-else class="layout-editor">
              <div v-for="(section, idx) in editData.layout" :key="idx" class="layout-section-edit">
                <div class="flex gap-2" style="align-items: center; margin-bottom: 8px;">
                  <select v-model="section.type" class="input" style="flex: 1;">
                    <option>header</option>
                    <option>hero</option>
                    <option>content</option>
                    <option>sidebar</option>
                    <option>features</option>
                    <option>cta</option>
                    <option>footer</option>
                  </select>
                  <input v-model="section.name" class="input" style="flex: 2;" placeholder="Section name" />
                  <button type="button" class="btn btn-ghost btn-sm" style="color: var(--theme-danger);" @click="editData.layout.splice(idx, 1)">✕</button>
                </div>
                <input v-model="section.description" class="input" placeholder="Description" />
              </div>
              <button type="button" class="btn btn-secondary btn-sm" style="margin-top: 12px;" @click="addSection">+ Add Section</button>
            </div>
          </div>
        </div>
      </div>

      <div class="card" style="margin-top: 24px;">
        <div class="card-header"><h3>Preview</h3></div>
        <div class="card-body">
          <div class="template-preview-large" :style="{ background: template.gradient }">
            <div v-for="(section, idx) in template.layout" :key="idx" class="preview-section">
              <div class="preview-section-label">{{ section.name }}</div>
            </div>
          </div>
        </div>
      </div>

      <div class="card" style="margin-top: 24px;">
        <div class="card-header">
          <h3>Pages Using This Template</h3>
        </div>
        <div class="card-body">
          <div v-if="pagesWithTemplate.length === 0" style="color: var(--theme-textSecondary); padding: 16px 0;">No pages using this template yet.</div>
          <div v-else class="pages-list">
            <div v-for="pg in pagesWithTemplate" :key="pg.id" class="page-item" @click="router.push(`/pages/${pg.id}`)">
              <div>
                <div style="font-weight: 600;">{{ pg.title }}</div>
                <div style="font-size: 12px; color: var(--theme-textSecondary);">{{ pg.slug }}</div>
              </div>
              <div class="flex gap-2" style="align-items: center;">
                <span :class="['badge', statusClass(pg.status)]">{{ pg.status }}</span>
                <span style="color: var(--theme-textSecondary); font-size: 12px;">{{ pg.updated }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="card">
      <div class="card-body" style="text-align: center; padding: 48px;">
        <p style="color: var(--theme-textSecondary);">Template not found.</p>
        <button type="button" class="btn btn-primary" style="margin-top: 16px;" @click="router.push('/pages')">Back to Pages</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const iconOptions = ['📄', '🚀', '✍️', '📬', '🏠', '🛒', '📊', '🎯', '💡', '🔧']

const templatesData = ref([
  {
    name: 'Default', description: 'Standard page layout with header and content area', icon: '📄', pages: 34, gradient: 'linear-gradient(135deg, #667eea, #764ba2)',
    layout: [
      { type: 'header', name: 'Navigation', description: 'Top navigation bar with logo and menu', color: '#667eea' },
      { type: 'content', name: 'Main Content', description: 'Primary content area with text and images', color: '#764ba2' },
      { type: 'footer', name: 'Footer', description: 'Footer with links and copyright', color: '#4a5568' },
    ]
  },
  {
    name: 'Landing', description: 'Marketing landing page with hero section', icon: '🚀', pages: 18, gradient: 'linear-gradient(135deg, #f093fb, #f5576c)',
    layout: [
      { type: 'header', name: 'Navigation', description: 'Sticky navigation with CTA button', color: '#f093fb' },
      { type: 'hero', name: 'Hero Section', description: 'Large hero with headline, subtitle, and CTA', color: '#f5576c' },
      { type: 'features', name: 'Features Grid', description: '3-column feature highlights', color: '#f093fb' },
      { type: 'cta', name: 'Call to Action', description: 'Bottom CTA section with sign-up form', color: '#f5576c' },
      { type: 'footer', name: 'Footer', description: 'Footer with social links', color: '#4a5568' },
    ]
  },
  {
    name: 'Blog', description: 'Blog post layout with sidebar', icon: '✍️', pages: 22, gradient: 'linear-gradient(135deg, #4facfe, #00f2fe)',
    layout: [
      { type: 'header', name: 'Navigation', description: 'Site header with search', color: '#4facfe' },
      { type: 'content', name: 'Article Content', description: 'Main blog post content area', color: '#00f2fe' },
      { type: 'sidebar', name: 'Sidebar', description: 'Related posts and categories', color: '#4facfe' },
      { type: 'footer', name: 'Footer', description: 'Site footer', color: '#4a5568' },
    ]
  },
  {
    name: 'Contact', description: 'Contact form with map integration', icon: '📬', pages: 8, gradient: 'linear-gradient(135deg, #43e97b, #38f9d7)',
    layout: [
      { type: 'header', name: 'Navigation', description: 'Site header', color: '#43e97b' },
      { type: 'hero', name: 'Contact Header', description: 'Contact info and office location', color: '#38f9d7' },
      { type: 'content', name: 'Contact Form', description: 'Form with name, email, message fields', color: '#43e97b' },
      { type: 'footer', name: 'Footer', description: 'Site footer', color: '#4a5568' },
    ]
  },
])

const pages = ref([
  { id: 1, title: 'Home Page', slug: '/home', template: 'Landing', status: 'published', author: 'Admin', updated: '2 hours ago', description: 'Main landing page', content: '<h2>Welcome Home</h2>' },
  { id: 2, title: 'About Us', slug: '/about', template: 'Default', status: 'published', author: 'Admin', updated: '1 day ago', description: 'About our company', content: '<h2>About Us</h2>' },
  { id: 3, title: 'Services', slug: '/services', template: 'Default', status: 'published', author: 'John', updated: '3 days ago', description: 'Our services', content: '<h2>Services</h2>' },
  { id: 4, title: 'Blog Post: AI Trends', slug: '/blog/ai-trends', template: 'Blog', status: 'draft', author: 'Sarah', updated: '1 week ago', description: 'AI trends', content: '<h2>AI Trends</h2>' },
  { id: 5, title: 'Contact Us', slug: '/contact', template: 'Contact', status: 'published', author: 'Admin', updated: '2 weeks ago', description: 'Contact info', content: '<h2>Contact</h2>' },
  { id: 6, title: 'Pricing Page', slug: '/pricing', template: 'Landing', status: 'archived', author: 'John', updated: '1 month ago', description: 'Pricing', content: '<h2>Pricing</h2>' },
])

const editing = ref(false)
const editData = ref({ name: '', description: '', icon: '📄', layout: [] })

const template = computed(() => {
  const name = route.params.name
  return templatesData.value.find(t => t.name.toLowerCase() === name)
})

const pagesWithTemplate = computed(() => {
  if (!template.value) return []
  return pages.value.filter(p => p.template === template.value.name)
})

function statusClass(status) {
  return { published: 'badge-success', draft: 'badge-warning', archived: 'badge-info' }[status] || 'badge-info'
}

function addSection() {
  editData.value.layout.push({ type: 'content', name: 'New Section', description: 'Section description', color: '#667eea' })
}

function saveTemplate() {
  if (template.value && editData.value.name) {
    template.value.name = editData.value.name
    template.value.description = editData.value.description
    template.value.icon = editData.value.icon
    template.value.layout = JSON.parse(JSON.stringify(editData.value.layout))
    editing.value = false
  }
}

onMounted(() => {
  if (template.value) {
    editData.value = {
      name: template.value.name,
      description: template.value.description,
      icon: template.value.icon,
      layout: JSON.parse(JSON.stringify(template.value.layout))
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

.icon-picker {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.icon-option {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  border: 2px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-surface);
  cursor: pointer;
  transition: all 0.15s ease;
}

.icon-option:hover {
  border-color: var(--theme-accent1);
}

.icon-option.active {
  border-color: var(--theme-accent1);
  background: var(--theme-gradientSubtle);
}

.layout-preview {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.layout-section {
  padding: 16px;
  border: 2px solid;
  border-radius: var(--radius-md);
  background: var(--theme-surface);
}

.section-badge {
  display: inline-block;
  padding: 2px 8px;
  border-radius: var(--radius-sm);
  color: white;
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
  margin-bottom: 8px;
}

.section-name {
  font-weight: 600;
  font-size: 14px;
  margin-bottom: 4px;
}

.section-desc {
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.layout-editor {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.layout-section-edit {
  padding: 12px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-surface);
}

.template-preview-large {
  padding: 24px;
  border-radius: var(--radius-lg);
  display: flex;
  flex-direction: column;
  gap: 12px;
  min-height: 300px;
}

.preview-section {
  padding: 16px;
  background: rgba(255, 255, 255, 0.15);
  border-radius: var(--radius-md);
  backdrop-filter: blur(4px);
}

.preview-section-label {
  color: white;
  font-weight: 600;
  font-size: 14px;
}

.pages-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.page-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 16px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  cursor: pointer;
  transition: all 0.15s ease;
}

.page-item:hover {
  background: var(--theme-bgCardHover);
  border-color: var(--theme-accent1);
}

@media (max-width: 768px) {
  .detail-grid {
    grid-template-columns: 1fr;
  }
}
</style>
