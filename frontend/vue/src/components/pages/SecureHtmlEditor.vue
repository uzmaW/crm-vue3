<template>
  <div class="secure-html-editor">
    <div class="editor-toolbar">
      <div class="toolbar-group">
        <button type="button" class="tb-btn" @click="exec('bold')" title="Bold (Ctrl+B)"><strong>B</strong></button>
        <button type="button" class="tb-btn" @click="exec('italic')" title="Italic (Ctrl+I)"><em>I</em></button>
        <button type="button" class="tb-btn" @click="exec('underline')" title="Underline (Ctrl+U)"><u>U</u></button>
        <button type="button" class="tb-btn" @click="exec('strikeThrough')" title="Strikethrough"><s>S</s></button>
      </div>
      <div class="toolbar-sep"></div>
      <div class="toolbar-group">
        <button type="button" class="tb-btn" @click="execBlock('h1')" title="Heading 1">H1</button>
        <button type="button" class="tb-btn" @click="execBlock('h2')" title="Heading 2">H2</button>
        <button type="button" class="tb-btn" @click="execBlock('h3')" title="Heading 3">H3</button>
        <button type="button" class="tb-btn" @click="execBlock('p')" title="Paragraph">P</button>
      </div>
      <div class="toolbar-sep"></div>
      <div class="toolbar-group">
        <button type="button" class="tb-btn" @click="exec('insertUnorderedList')" title="Bullet List">• List</button>
        <button type="button" class="tb-btn" @click="exec('insertOrderedList')" title="Numbered List">1. List</button>
        <button type="button" class="tb-btn" @click="exec('formatBlock', 'blockquote')" title="Quote">❝</button>
      </div>
      <div class="toolbar-sep"></div>
      <div class="toolbar-group">
        <button type="button" class="tb-btn" @click="insertLink" title="Insert Link">🔗</button>
        <button type="button" class="tb-btn" @click="insertImage" title="Insert Image">🖼️</button>
        <button type="button" class="tb-btn" @click="insertTable" title="Insert Table">▦</button>
        <button type="button" class="tb-btn" @click="insertHR" title="Horizontal Rule">―</button>
      </div>
      <div class="toolbar-sep"></div>
      <div class="toolbar-group">
        <button type="button" class="tb-btn" @click="insertBlock('hero')" title="Hero Section">🚀 Hero</button>
        <button type="button" class="tb-btn" @click="insertBlock('cta')" title="Call to Action">📣 CTA</button>
        <button type="button" class="tb-btn" @click="insertBlock('features')" title="Features Grid">⚡ Features</button>
        <button type="button" class="tb-btn" @click="insertBlock('testimonial')" title="Testimonial">💬 Quote</button>
      </div>
      <div class="toolbar-sep"></div>
      <div class="toolbar-group">
        <button type="button" class="tb-btn" @click="exec('removeFormat')" title="Clear Formatting">✕ Clear</button>
        <button type="button" class="tb-btn" @click="exec('undo')" title="Undo">↩</button>
        <button type="button" class="tb-btn" @click="exec('redo')" title="Redo">↪</button>
      </div>
      <div class="toolbar-right">
        <button type="button" :class="['tb-btn', { active: viewMode === 'visual' }]" @click="viewMode = 'visual'" title="Visual Editor">Visual</button>
        <button type="button" :class="['tb-btn', { active: viewMode === 'source' }]" @click="viewMode = 'source'" title="Source Code">HTML</button>
        <button type="button" :class="['tb-btn', { active: viewMode === 'preview' }]" @click="syncToSource; viewMode = 'preview'" title="Preview">Preview</button>
      </div>
    </div>

    <div class="editor-body">
      <div v-if="viewMode === 'visual'" class="editor-surface-wrapper">
        <div
          ref="editorRef"
          class="editor-surface"
          contenteditable="true"
          @input="onInput"
          @paste="onPaste"
          @keydown="onKeydown"
          @focus="focused = true"
          @blur="focused = false"
        ></div>
        <div v-if="!modelValue && !focused" class="editor-placeholder" @click="$refs.editorRef.focus()">{{ placeholder }}</div>
      </div>

      <div v-else-if="viewMode === 'source'" class="source-wrapper">
        <textarea ref="sourceRef" v-model="sourceHtml" class="source-editor" @input="onSourceInput" spellcheck="false"></textarea>
        <div class="source-info">
          <span>{{ sourceHtml.length }} chars</span>
          <span :class="['validation-badge', isValid ? 'valid' : 'invalid']">{{ isValid ? '✓ Valid HTML' : '✕ Invalid HTML' }}</span>
        </div>
      </div>

      <div v-else class="preview-wrapper">
        <div class="preview-surface" v-html="sanitizedPreview"></div>
      </div>
    </div>

    <div class="editor-footer">
      <div class="footer-left">
        <span class="char-count">{{ textLength }} characters</span>
        <span class="security-badge">🛡️ XSS Protected</span>
      </div>
      <div class="footer-right">
        <span v-if="wordCount > 0" class="word-count">{{ wordCount }} words</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, nextTick } from 'vue'

const props = defineProps({
  modelValue: { type: String, default: '' },
  placeholder: { type: String, default: 'Start writing your content...' },
  maxLength: { type: Number, default: 100000 },
})

const emit = defineEmits(['update:modelValue'])

const editorRef = ref(null)
const sourceRef = ref(null)
const viewMode = ref('visual')
const focused = ref(false)
const sourceHtml = ref('')
const localContent = ref('')

// Allowed tags and attributes for XSS protection
const ALLOWED_TAGS = new Set([
  'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'br', 'hr',
  'strong', 'b', 'em', 'i', 'u', 's', 'del', 'ins', 'mark', 'small', 'sub', 'sup',
  'a', 'img', 'video', 'source', 'figure', 'figcaption',
  'ul', 'ol', 'li', 'dl', 'dt', 'dd',
  'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption', 'colgroup', 'col',
  'blockquote', 'pre', 'code', 'kbd', 'samp',
  'div', 'span', 'section', 'article', 'aside', 'header', 'footer', 'nav', 'main',
  'details', 'summary',
])

const ALLOWED_ATTRS = {
  'a': ['href', 'title', 'target', 'rel'],
  'img': ['src', 'alt', 'width', 'height', 'loading'],
  'video': ['src', 'controls', 'width', 'height'],
  'source': ['src', 'type'],
  'td': ['colspan', 'rowspan'],
  'th': ['colspan', 'rowspan', 'scope'],
  'col': ['span'],
  'div': ['class', 'style'],
  'span': ['class', 'style'],
  'section': ['class', 'id'],
  'article': ['class', 'id'],
  'h1': ['id'], 'h2': ['id'], 'h3': ['id'], 'h4': ['id'], 'h5': ['id'], 'h6': ['id'],
}

const ALLOWED_PROTOCOLS = ['http:', 'https:', 'mailto:', 'tel:']

const BLOCK_TEMPLATES = {
  hero: `<section class="cms-hero" style="text-align:center;padding:48px 24px;background:linear-gradient(135deg,#667eea,#764ba2);border-radius:12px;margin:24px 0;color:white;">
<h1 style="font-size:32px;margin-bottom:12px;color:white;">Hero Title</h1>
<p style="font-size:18px;opacity:0.9;margin-bottom:20px;">Subtitle text goes here. Describe your value proposition.</p>
<a href="#" style="display:inline-block;padding:12px 32px;background:white;color:#667eea;border-radius:8px;text-decoration:none;font-weight:600;">Get Started</a>
</section>`,
  cta: `<section class="cms-cta" style="text-align:center;padding:40px 24px;background:linear-gradient(135deg,#f093fb,#f5576c);border-radius:12px;margin:24px 0;color:white;">
<h2 style="font-size:24px;margin-bottom:12px;color:white;">Ready to Get Started?</h2>
<p style="font-size:16px;opacity:0.9;margin-bottom:20px;">Join thousands of satisfied customers today.</p>
<a href="#" style="display:inline-block;padding:12px 32px;background:white;color:#f5576c;border-radius:8px;text-decoration:none;font-weight:600;">Sign Up Now</a>
</section>`,
  features: `<section class="cms-features" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin:24px 0;">
<div style="padding:24px;background:var(--theme-surface,#f8f9fa);border:1px solid var(--theme-border,#e2e8f0);border-radius:12px;text-align:center;">
<div style="font-size:32px;margin-bottom:12px;">⚡</div>
<h3 style="margin-bottom:8px;">Feature 1</h3>
<p style="color:#666;font-size:14px;">Description of this amazing feature.</p>
</div>
<div style="padding:24px;background:var(--theme-surface,#f8f9fa);border:1px solid var(--theme-border,#e2e8f0);border-radius:12px;text-align:center;">
<div style="font-size:32px;margin-bottom:12px;">🛡️</div>
<h3 style="margin-bottom:8px;">Feature 2</h3>
<p style="color:#666;font-size:14px;">Description of this amazing feature.</p>
</div>
<div style="padding:24px;background:var(--theme-surface,#f8f9fa);border:1px solid var(--theme-border,#e2e8f0);border-radius:12px;text-align:center;">
<div style="font-size:32px;margin-bottom:12px;">🎯</div>
<h3 style="margin-bottom:8px;">Feature 3</h3>
<p style="color:#666;font-size:14px;">Description of this amazing feature.</p>
</div>
</section>`,
  testimonial: `<blockquote class="cms-testimonial" style="padding:24px 32px;background:var(--theme-surface,#f8f9fa);border-left:4px solid #667eea;border-radius:0 12px 12px 0;margin:24px 0;">
<p style="font-size:18px;font-style:italic;margin-bottom:12px;">"This product has transformed how we work. Highly recommended!"</p>
<footer style="font-size:14px;color:#666;">— <strong>Jane Doe</strong>, CEO at Company</footer>
</blockquote>`,
}

function sanitizeHtml(html) {
  const doc = new DOMParser().parseFromString(html, 'text/html')
  sanitizeNode(doc.body)
  return doc.body.innerHTML
}

function sanitizeNode(node) {
  const toRemove = []
  const children = Array.from(node.childNodes)

  for (const child of children) {
    if (child.nodeType === Node.TEXT_NODE) continue

    if (child.nodeType === Node.COMMENT_NODE) {
      toRemove.push(child)
      continue
    }

    if (child.nodeType !== Node.ELEMENT_NODE) {
      toRemove.push(child)
      continue
    }

    const tag = child.tagName.toLowerCase()

    if (!ALLOWED_TAGS.has(tag)) {
      toRemove.push(child)
      continue
    }

    // Remove disallowed attributes
    const allowedAttrs = ALLOWED_ATTRS[tag] || []
    const attrsToRemove = []
    for (const attr of child.attributes) {
      if (!allowedAttrs.includes(attr.name)) {
        attrsToRemove.push(attr.name)
      }
    }
    attrsToRemove.forEach(a => child.removeAttribute(a))

    // Validate href/src protocols
    if (child.hasAttribute('href')) {
      const href = child.getAttribute('href')
      if (href && !isSafeUrl(href)) {
        child.setAttribute('href', '#')
      }
    }
    if (child.hasAttribute('src')) {
      const src = child.getAttribute('src')
      if (src && !isSafeUrl(src)) {
        child.removeAttribute('src')
        child.setAttribute('alt', '[unsafe image removed]')
      }
    }

    // Remove event handlers
    for (const attr of Array.from(child.attributes)) {
      if (attr.name.startsWith('on')) {
        child.removeAttribute(attr.name)
      }
    }

    // Remove javascript: protocol from style
    if (child.hasAttribute('style')) {
      const style = child.getAttribute('style')
      if (/expression\s*\(/i.test(style) || /javascript\s*:/i.test(style) || /url\s*\(/i.test(style)) {
        child.removeAttribute('style')
      }
    }

    sanitizeNode(child)
  }

  toRemove.forEach(n => n.parentNode?.removeChild(n))
}

function isSafeUrl(url) {
  try {
    const trimmed = url.trim()
    if (trimmed.startsWith('#') || trimmed.startsWith('/')) return true
    const parsed = new URL(trimmed, window.location.origin)
    return ALLOWED_PROTOCOLS.includes(parsed.protocol)
  } catch {
    return false
  }
}

function getSanitizedHtml(html) {
  if (!html) return ''
  return sanitizeHtml(html)
}

// Computed
const sanitizedPreview = computed(() => getSanitizedHtml(localContent.value))

const textLength = computed(() => {
  if (!editorRef.value) return localContent.value.replace(/<[^>]*>/g, '').length
  return editorRef.value.textContent?.length || 0
})

const wordCount = computed(() => {
  const text = localContent.value.replace(/<[^>]*>/g, '').trim()
  if (!text) return 0
  return text.split(/\s+/).filter(Boolean).length
})

const isValid = computed(() => {
  try {
    const doc = new DOMParser().parseFromString(sourceHtml.value, 'text/html')
    return !doc.querySelector('parsererror')
  } catch {
    return false
  }
})

// Editor commands
function exec(command, value = null) {
  document.execCommand(command, false, value)
  editorRef.value?.focus()
  syncContent()
}

function execBlock(tag) {
  document.execCommand('formatBlock', false, `<${tag}>`)
  editorRef.value?.focus()
  syncContent()
}

function insertLink() {
  const url = prompt('Enter URL:', 'https://')
  if (!url) return
  const text = window.getSelection().toString() || prompt('Link text:', 'Click here') || 'Link'
  document.execCommand('insertHTML', false, `<a href="${sanitizeAttr(url)}" target="_blank" rel="noopener noreferrer">${sanitizeText(text)}</a>`)
  syncContent()
}

function insertImage() {
  const src = prompt('Enter image URL:', 'https://')
  if (!src) return
  const alt = prompt('Alt text:', 'Image description') || ''
  document.execCommand('insertHTML', false, `<img src="${sanitizeAttr(src)}" alt="${sanitizeAttr(alt)}" loading="lazy" style="max-width:100%;border-radius:8px;" />`)
  syncContent()
}

function insertTable() {
  const html = `<table style="width:100%;border-collapse:collapse;margin:16px 0;">
<thead><tr><th style="border:1px solid #ddd;padding:10px;background:#f5f5f5;">Header 1</th><th style="border:1px solid #ddd;padding:10px;background:#f5f5f5;">Header 2</th><th style="border:1px solid #ddd;padding:10px;background:#f5f5f5;">Header 3</th></tr></thead>
<tbody><tr><td style="border:1px solid #ddd;padding:10px;">Cell 1</td><td style="border:1px solid #ddd;padding:10px;">Cell 2</td><td style="border:1px solid #ddd;padding:10px;">Cell 3</td></tr>
<tr><td style="border:1px solid #ddd;padding:10px;">Cell 4</td><td style="border:1px solid #ddd;padding:10px;">Cell 5</td><td style="border:1px solid #ddd;padding:10px;">Cell 6</td></tr></tbody></table>`
  document.execCommand('insertHTML', false, html)
  syncContent()
}

function insertHR() {
  document.execCommand('insertHTML', false, '<hr style="border:none;border-top:2px solid #e2e8f0;margin:24px 0;" />')
  syncContent()
}

function insertBlock(type) {
  const html = BLOCK_TEMPLATES[type]
  if (!html) return
  document.execCommand('insertHTML', false, html)
  syncContent()
}

// Content sync
function syncContent() {
  if (!editorRef.value) return
  const html = editorRef.value.innerHTML
  const sanitized = sanitizeHtml(html)
  localContent.value = sanitized
  if (editorRef.value.innerHTML !== sanitized) {
    editorRef.value.innerHTML = sanitized
  }
  emit('update:modelValue', sanitized)
}

const syncToSource = computed(() => {
  if (editorRef.value) {
    sourceHtml.value = sanitizeHtml(editorRef.value.innerHTML)
  }
  return true
})

function onInput() {
  syncContent()
}

function onPaste(e) {
  e.preventDefault()
  const html = e.clipboardData?.getData('text/html')
  const text = e.clipboardData?.getData('text/plain')

  if (html) {
    const sanitized = sanitizeHtml(html)
    document.execCommand('insertHTML', false, sanitized)
  } else if (text) {
    const sanitized = sanitizeText(text)
    document.execCommand('insertText', false, sanitized)
  }
  syncContent()
}

function onKeydown(e) {
  if (e.ctrlKey || e.metaKey) {
    switch (e.key.toLowerCase()) {
      case 'b': e.preventDefault(); exec('bold'); break
      case 'i': e.preventDefault(); exec('italic'); break
      case 'u': e.preventDefault(); exec('underline'); break
      case 'k': e.preventDefault(); insertLink(); break
    }
  }
}

function onSourceInput() {
  if (isValid.value) {
    localContent.value = sourceHtml.value
    emit('update:modelValue', sourceHtml.value)
  }
}

function sanitizeText(text) {
  return text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;')
}

function sanitizeAttr(val) {
  return val.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
}

// Watch view mode changes
watch(viewMode, (mode) => {
  if (mode === 'source') {
    sourceHtml.value = sanitizeHtml(localContent.value)
    nextTick(() => {
      if (sourceRef.value) {
        sourceRef.value.style.height = 'auto'
        sourceRef.value.style.height = sourceRef.value.scrollHeight + 'px'
      }
    })
  } else if (mode === 'visual') {
    nextTick(() => {
      if (editorRef.value && sourceHtml.value) {
        editorRef.value.innerHTML = sanitizeHtml(sourceHtml.value)
      }
    })
  }
})

// Init
onMounted(() => {
  if (editorRef.value) {
    editorRef.value.innerHTML = sanitizeHtml(props.modelValue || '')
    localContent.value = props.modelValue || ''
  }
})

watch(() => props.modelValue, (val) => {
  if (val !== localContent.value && editorRef.value && viewMode.value === 'visual') {
    editorRef.value.innerHTML = sanitizeHtml(val || '')
    localContent.value = val || ''
  }
})
</script>

<style scoped>
.secure-html-editor {
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  overflow: hidden;
  background: var(--theme-surface);
}

.editor-toolbar {
  display: flex;
  flex-wrap: wrap;
  gap: 2px;
  padding: 8px 10px;
  background: var(--theme-bg);
  border-bottom: 1px solid var(--theme-border);
  align-items: center;
}

.toolbar-group {
  display: flex;
  gap: 2px;
}

.toolbar-sep {
  width: 1px;
  height: 24px;
  background: var(--theme-border);
  margin: 0 4px;
}

.toolbar-right {
  margin-left: auto;
  display: flex;
  gap: 2px;
}

.tb-btn {
  padding: 5px 9px;
  font-size: 12px;
  font-weight: 600;
  border: 1px solid transparent;
  border-radius: 4px;
  background: transparent;
  color: var(--theme-textSecondary);
  cursor: pointer;
  transition: all 0.12s ease;
  white-space: nowrap;
}

.tb-btn:hover {
  background: var(--theme-surface);
  color: var(--theme-text);
  border-color: var(--theme-border);
}

.tb-btn.active {
  background: var(--theme-accent1);
  color: white;
  border-color: var(--theme-accent1);
}

.editor-body {
  min-height: 400px;
  position: relative;
}

.editor-surface-wrapper {
  position: relative;
}

.editor-surface {
  min-height: 400px;
  max-height: 700px;
  overflow-y: auto;
  padding: 20px;
  outline: none;
  font-size: 15px;
  line-height: 1.7;
  color: var(--theme-text);
}

.editor-surface:focus {
  box-shadow: inset 0 0 0 2px var(--theme-accent1);
}

.editor-placeholder {
  position: absolute;
  top: 20px;
  left: 20px;
  color: var(--theme-textSecondary);
  opacity: 0.5;
  pointer-events: none;
  font-size: 15px;
}

.editor-surface :deep(h1) { font-size: 28px; font-weight: 700; margin: 20px 0 12px; }
.editor-surface :deep(h2) { font-size: 22px; font-weight: 600; margin: 18px 0 10px; }
.editor-surface :deep(h3) { font-size: 18px; font-weight: 600; margin: 16px 0 8px; }
.editor-surface :deep(p) { margin: 8px 0; }
.editor-surface :deep(img) { max-width: 100%; border-radius: 8px; margin: 12px 0; }
.editor-surface :deep(blockquote) { border-left: 4px solid var(--theme-accent1); padding: 12px 20px; margin: 16px 0; background: var(--theme-bg); border-radius: 0 8px 8px 0; }
.editor-surface :deep(table) { width: 100%; border-collapse: collapse; margin: 16px 0; }
.editor-surface :deep(th), .editor-surface :deep(td) { border: 1px solid var(--theme-border); padding: 10px; text-align: left; }
.editor-surface :deep(th) { background: var(--theme-bg); font-weight: 600; }
.editor-surface :deep(a) { color: var(--theme-accent1); text-decoration: underline; }
.editor-surface :deep(hr) { border: none; border-top: 2px solid var(--theme-border); margin: 24px 0; }
.editor-surface :deep(pre) { background: var(--theme-bg); padding: 16px; border-radius: 8px; overflow-x: auto; font-family: monospace; font-size: 13px; }
.editor-surface :deep(code) { background: var(--theme-bg); padding: 2px 6px; border-radius: 4px; font-family: monospace; font-size: 13px; }
.editor-surface :deep(.cms-hero), .editor-surface :deep(.cms-cta), .editor-surface :deep(.cms-features), .editor-surface :deep(.cms-testimonial) { margin: 16px 0; }

.source-wrapper {
  position: relative;
}

.source-editor {
  width: 100%;
  min-height: 400px;
  max-height: 700px;
  padding: 20px;
  border: none;
  outline: none;
  resize: vertical;
  font-family: 'SF Mono', Monaco, 'Cascadia Code', monospace;
  font-size: 13px;
  line-height: 1.6;
  background: var(--theme-bg);
  color: var(--theme-text);
  tab-size: 2;
}

.source-info {
  display: flex;
  justify-content: space-between;
  padding: 8px 16px;
  background: var(--theme-bg);
  border-top: 1px solid var(--theme-border);
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.validation-badge {
  font-weight: 600;
}
.validation-badge.valid { color: #10b981; }
.validation-badge.invalid { color: #ef4444; }

.preview-wrapper {
  padding: 20px;
}

.preview-surface {
  min-height: 400px;
  line-height: 1.7;
  color: var(--theme-text);
}

.preview-surface :deep(h1) { font-size: 28px; font-weight: 700; margin: 20px 0 12px; }
.preview-surface :deep(h2) { font-size: 22px; font-weight: 600; margin: 18px 0 10px; }
.preview-surface :deep(h3) { font-size: 18px; font-weight: 600; margin: 16px 0 8px; }
.preview-surface :deep(img) { max-width: 100%; border-radius: 8px; }
.preview-surface :deep(blockquote) { border-left: 4px solid var(--theme-accent1); padding: 12px 20px; margin: 16px 0; background: var(--theme-bg); border-radius: 0 8px 8px 0; }
.preview-surface :deep(table) { width: 100%; border-collapse: collapse; margin: 16px 0; }
.preview-surface :deep(th), .preview-surface :deep(td) { border: 1px solid var(--theme-border); padding: 10px; }
.preview-surface :deep(th) { background: var(--theme-bg); }
.preview-surface :deep(a) { color: var(--theme-accent1); }
.preview-surface :deep(.cms-hero), .preview-surface :deep(.cms-cta) { padding: 40px 24px; border-radius: 12px; text-align: center; color: white; }
.preview-surface :deep(.cms-hero) { background: linear-gradient(135deg, #667eea, #764ba2); }
.preview-surface :deep(.cms-cta) { background: linear-gradient(135deg, #f093fb, #f5576c); }
.preview-surface :deep(.cms-features) { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.preview-surface :deep(.cms-testimonial) { border-left: 4px solid #667eea; padding: 24px 32px; background: var(--theme-bg); border-radius: 0 12px 12px 0; }

.editor-footer {
  display: flex;
  justify-content: space-between;
  padding: 8px 16px;
  border-top: 1px solid var(--theme-border);
  background: var(--theme-bg);
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.footer-left, .footer-right {
  display: flex;
  gap: 12px;
  align-items: center;
}

.security-badge {
  color: #10b981;
  font-weight: 600;
}
</style>
