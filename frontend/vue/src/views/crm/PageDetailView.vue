<template>
  <div class="page-detail-view animate-fadeIn">
    <div class="page-header">
      <div class="flex gap-3" style="align-items: center;">
        <button type="button" class="btn btn-ghost" @click="router.push('/pages')">← Back</button>
        <h1>{{ editing ? 'Edit Page' : (page ? page.title : 'Page Not Found') }}</h1>
      </div>
      <div class="flex gap-3" v-if="page">
        <button type="button" class="btn btn-secondary" @click="startEdit" v-if="!editing">Edit</button>
        <button type="button" class="btn btn-primary" @click="savePage" v-if="editing">Save Changes</button>
        <button type="button" class="btn btn-secondary" @click="cancelEdit" v-if="editing">Cancel</button>
      </div>
    </div>

    <div v-if="page" class="detail-grid">
      <div class="card">
        <div class="card-header"><h3>Page Info</h3></div>
        <div class="card-body" style="display: flex; flex-direction: column; gap: 16px;">
          <div>
            <label class="form-label">Title</label>
            <input v-if="editing" v-model="editData.title" class="input" placeholder="Page title" />
            <span v-else class="field-value">{{ page.title }}</span>
          </div>
          <div>
            <label class="form-label">Slug</label>
            <input v-if="editing" v-model="editData.slug" class="input" placeholder="page-slug" />
            <span v-else class="field-value">{{ page.slug }}</span>
          </div>
          <div>
            <label class="form-label">Template</label>
            <select v-if="editing" v-model="editData.template" class="input">
              <option v-for="tpl in templateOptions" :key="tpl" :value="tpl">{{ tpl }}</option>
            </select>
            <span v-else class="field-value">
              <span class="badge badge-accent">{{ page.template }}</span>
              <button type="button" class="btn btn-ghost btn-sm" style="margin-left: 8px;" @click="router.push(`/pages/templates/${page.template.toLowerCase()}`)">View Template →</button>
            </span>
          </div>
          <div>
            <label class="form-label">Status</label>
            <select v-if="editing" v-model="editData.status" class="input">
              <option value="draft">Draft</option>
              <option value="published">Published</option>
              <option value="archived">Archived</option>
            </select>
            <span v-else :class="['badge', statusClass(page.status)]">{{ page.status }}</span>
          </div>
          <div>
            <label class="form-label">Author</label>
            <input v-if="editing" v-model="editData.author" class="input" placeholder="Author name" />
            <span v-else class="field-value">{{ page.author }}</span>
          </div>
          <div>
            <label class="form-label">Description</label>
            <input v-if="editing" v-model="editData.description" class="input" placeholder="Short description for SEO" />
            <span v-else class="field-value">{{ page.description || 'No description' }}</span>
          </div>
          <div v-if="!editing">
            <label class="form-label">Last Updated</label>
            <span class="field-value">{{ page.updated }}</span>
          </div>
        </div>
      </div>

      <div class="card content-card">
        <div class="card-header">
          <h3>Page Content</h3>
        </div>
        <div class="card-body" style="padding: 0;">
          <div v-if="!editing">
            <div v-if="page.content" class="content-display" v-html="page.content"></div>
            <div v-else class="content-empty">
              <div class="template-icon">{{ templateIcon(page.template) }}</div>
              <p>No content yet. Click Edit to add content.</p>
            </div>
          </div>
          <SecureHtmlEditor v-else v-model="editData.content" placeholder="Start writing your page content..." />
        </div>
      </div>
    </div>

    <div v-else class="card">
      <div class="card-body" style="text-align: center; padding: 48px;">
        <p style="color: var(--theme-textSecondary);">Page not found.</p>
        <button type="button" class="btn btn-primary" style="margin-top: 16px;" @click="router.push('/pages')">Back to Pages</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import SecureHtmlEditor from '@/components/pages/SecureHtmlEditor.vue'

const route = useRoute()
const router = useRouter()

const templateOptions = ['Default', 'Landing', 'Blog', 'Contact']

const pages = ref([
  { id: 1, title: 'Home Page', slug: '/home', template: 'Landing', status: 'published', author: 'Admin', updated: '2 hours ago', description: 'Main landing page', content: '<h2>Welcome Home</h2><p>This is the home page content.</p>' },
  { id: 2, title: 'About Us', slug: '/about', template: 'Default', status: 'published', author: 'Admin', updated: '1 day ago', description: 'About our company', content: '<h2>About Us</h2><p>We are a technology company.</p>' },
  { id: 3, title: 'Services', slug: '/services', template: 'Default', status: 'published', author: 'John', updated: '3 days ago', description: 'Our services', content: '<h2>Our Services</h2><p>We offer consulting, development, and support.</p>' },
  { id: 4, title: 'Blog Post: AI Trends', slug: '/blog/ai-trends', template: 'Blog', status: 'draft', author: 'Sarah', updated: '1 week ago', description: 'AI industry trends', content: '<h2>AI Trends in 2024</h2><p>Artificial intelligence is transforming industries...</p>' },
  { id: 5, title: 'Contact Us', slug: '/contact', template: 'Contact', status: 'published', author: 'Admin', updated: '2 weeks ago', description: 'Contact information', content: '<h2>Get In Touch</h2><p>Email us at info@example.com</p>' },
  { id: 6, title: 'Pricing Page', slug: '/pricing', template: 'Landing', status: 'archived', author: 'John', updated: '1 month ago', description: 'Pricing plans', content: '<h2>Pricing</h2><p>Choose the plan that works for you.</p>' },
])

const editing = ref(false)
const editData = ref({ title: '', slug: '', template: 'Default', status: 'draft', author: '', description: '', content: '' })

const page = computed(() => {
  return pages.value.find(p => p.id === Number(route.params.id))
})

function statusClass(status) {
  return { published: 'badge-success', draft: 'badge-warning', archived: 'badge-info' }[status] || 'badge-info'
}

function templateIcon(template) {
  return { Default: '📄', Landing: '🚀', Blog: '✍️', Contact: '📬' }[template] || '📄'
}

function startEdit() {
  if (page.value) {
    editData.value = {
      title: page.value.title,
      slug: page.value.slug,
      template: page.value.template,
      status: page.value.status,
      author: page.value.author,
      description: page.value.description || '',
      content: page.value.content || ''
    }
    editing.value = true
  }
}

function cancelEdit() {
  editing.value = false
}

function savePage() {
  if (page.value && editData.value.title) {
    Object.assign(page.value, {
      title: editData.value.title,
      slug: editData.value.slug,
      template: editData.value.template,
      status: editData.value.status,
      author: editData.value.author,
      description: editData.value.description,
      content: editData.value.content,
      updated: 'just now'
    })
    editing.value = false
  }
}

onMounted(() => {
  if (page.value) {
    editData.value = {
      title: page.value.title,
      slug: page.value.slug,
      template: page.value.template,
      status: page.value.status,
      author: page.value.author,
      description: page.value.description || '',
      content: page.value.content || ''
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

.content-card {
  grid-column: 1 / -1;
}

.content-display {
  padding: 16px;
  background: var(--theme-bg);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  min-height: 300px;
  line-height: 1.7;
}

.content-display :deep(h1) { font-size: 24px; margin-bottom: 12px; }
.content-display :deep(h2) { font-size: 20px; margin-bottom: 10px; }
.content-display :deep(h3) { font-size: 16px; margin-bottom: 8px; }
.content-display :deep(p) { margin-bottom: 12px; }
.content-display :deep(.hero) { text-align: center; padding: 40px; background: var(--theme-gradientSubtle); border-radius: var(--radius-md); margin-bottom: 16px; }
.content-display :deep(.cta) { text-align: center; padding: 32px; background: var(--theme-accent1); color: white; border-radius: var(--radius-md); margin-bottom: 16px; }
.content-display :deep(.cta a) { color: white; }
.content-display :deep(.features) { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
.content-display :deep(.feature) { padding: 16px; background: var(--theme-surface); border: 1px solid var(--theme-border); border-radius: var(--radius-md); }

.content-empty {
  text-align: center;
  padding: 48px;
  color: var(--theme-textSecondary);
}

.template-icon {
  font-size: 48px;
  margin-bottom: 12px;
}

@media (max-width: 768px) {
  .detail-grid {
    grid-template-columns: 1fr;
  }
}
</style>
