<template>
  <div class="rag-search-view animate-fadeIn">
    <div class="page-header">
      <div class="flex items-center gap-3">
        <router-link to="/rag" class="btn btn-ghost btn-sm">← Back</router-link>
        <h1>Search Knowledge Bases</h1>
      </div>
    </div>

    <div class="search-hero">
      <div class="search-bar-large">
        <input
          v-model="query"
          class="search-input-lg"
          placeholder="Search across all knowledge bases..."
          @keydown.enter="performSearch"
        />
        <button type="button" class="btn btn-primary search-btn" @click="performSearch" :disabled="!query.trim()">
          🔍 Search
        </button>
      </div>
      <div class="search-filters">
        <select v-model="selectedKB" class="input" style="width: auto;">
          <option value="">All Knowledge Bases</option>
          <option v-for="kb in knowledgeBases" :key="kb.id" :value="kb.id">{{ kb.name }}</option>
        </select>
        <select v-model="searchMode" class="input" style="width: auto;">
          <option value="hybrid">Hybrid Search</option>
          <option value="vector">Vector Search</option>
          <option value="fulltext">Full-text Search</option>
        </select>
      </div>
    </div>

    <div v-if="searchResults.length" class="search-results" style="margin-top: 24px;">
      <div class="flex justify-between items-center" style="margin-bottom: 16px;">
        <h3>{{ searchResults.length }} results found</h3>
        <span style="font-size: 13px; color: var(--theme-textSecondary);">Searched in {{ searchTime }}ms</span>
      </div>
      <div v-for="(result, i) in searchResults" :key="i" class="card search-result-card" style="margin-bottom: 12px;">
        <div class="card-body">
          <div class="result-header">
            <div class="result-title">{{ result.title }}</div>
            <div class="result-score">
              <span class="score-bar">
                <span class="score-fill" :style="{ width: (result.score * 100) + '%' }"></span>
              </span>
              <span class="score-text">{{ (result.score * 100).toFixed(0) }}% match</span>
            </div>
          </div>
          <div class="result-source">
            <span class="badge badge-accent">{{ result.kb_name }}</span>
            <span class="badge badge-info">{{ result.doc_type }}</span>
          </div>
          <div class="result-content" v-html="highlightQuery(result.content)"></div>
          <div class="result-footer">
            <span class="result-chunk">Chunk {{ result.chunk_index }} of {{ result.total_chunks }}</span>
            <button type="button" class="btn btn-ghost btn-sm" @click="openDocument(result)">Open Document →</button>
          </div>
        </div>
      </div>
    </div>

    <div v-else-if="searched" class="empty-state" style="margin-top: 60px;">
      <div class="empty-icon">🔍</div>
      <div class="empty-title">No results found</div>
      <div class="empty-desc">Try adjusting your search query or filters</div>
    </div>

    <div v-else class="search-suggestions" style="margin-top: 40px;">
      <h3 style="text-align: center; margin-bottom: 20px;">Popular Searches</h3>
      <div class="suggestions-grid">
        <button type="button" v-for="suggestion in suggestions" :key="suggestion" class="suggestion-chip" @click="query = suggestion; performSearch()">
          {{ suggestion }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const query = ref('')
const selectedKB = ref('')
const searchMode = ref('hybrid')
const searched = ref(false)
const searchTime = ref(0)
const searchResults = ref([])

const knowledgeBases = ref([
  { id: 1, name: 'Product Documentation' },
  { id: 2, name: 'Company Wiki' },
  { id: 3, name: 'Customer Support FAQ' },
  { id: 4, name: 'Research Papers' },
])

const suggestions = ref([
  'How to authenticate with API',
  'Database migration guide',
  'Deployment best practices',
  'Error handling patterns',
  'Performance optimization',
  'Security guidelines',
])

function performSearch() {
  if (!query.value.trim()) return
  searched.value = true
  const start = Date.now()

  // Simulated search results
  searchResults.value = [
    {
      title: 'API Authentication Guide',
      content: `To authenticate with the API, you need to obtain an API key from the settings panel. Include it in the Authorization header as a Bearer token. **${query.value}** is covered in section 3.2 of the documentation.`,
      score: 0.95,
      kb_name: 'Product Documentation',
      doc_type: 'text',
      chunk_index: 12,
      total_chunks: 45
    },
    {
      title: 'Getting Started with Authentication',
      content: `This section covers the basics of setting up authentication for your application. Follow these steps to configure your API keys and manage access tokens securely.`,
      score: 0.87,
      kb_name: 'Product Documentation',
      doc_type: 'text',
      chunk_index: 3,
      total_chunks: 28
    },
    {
      title: 'Security Best Practices',
      content: `Always use environment variables for API keys. Never commit secrets to version control. Use OAuth 2.0 for production applications and rotate keys regularly.`,
      score: 0.82,
      kb_name: 'Company Wiki',
      doc_type: 'text',
      chunk_index: 7,
      total_chunks: 34
    },
    {
      title: 'Troubleshooting Authentication Errors',
      content: `Common authentication errors include expired tokens, incorrect API key format, and missing required scopes. Check the error response body for detailed information.`,
      score: 0.78,
      kb_name: 'Customer Support FAQ',
      doc_type: 'text',
      chunk_index: 15,
      total_chunks: 67
    },
  ]

  searchTime.value = Date.now() - start
}

function highlightQuery(content) {
  if (!query.value) return content
  const regex = new RegExp(`(${query.value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi')
  return content.replace(regex, '<mark>$1</mark>')
}

function openDocument(result) {
  const kb = knowledgeBases.value.find(k => k.name === result.kb_name)
  if (kb) {
    router.push(`/rag/kb/${kb.id}`)
  }
}
</script>

<style scoped>
.search-hero {
  text-align: center;
  padding: 40px 0;
}

.search-bar-large {
  display: flex;
  gap: 12px;
  max-width: 700px;
  margin: 0 auto 16px;
}

.search-input-lg {
  flex: 1;
  padding: 16px 20px;
  background: var(--theme-surface);
  border: 2px solid var(--theme-border);
  border-radius: var(--radius-lg);
  color: var(--theme-text);
  font-size: 16px;
  font-family: var(--font-sans);
  transition: border-color var(--transition);

  &:focus {
    outline: none;
    border-color: var(--theme-accent1);
    box-shadow: 0 0 0 4px var(--theme-gradientSubtle);
  }

  &::placeholder { color: var(--theme-textSecondary); }
}

.search-btn {
  padding: 16px 24px;
  font-size: 16px;
}

.search-filters {
  display: flex;
  gap: 12px;
  justify-content: center;
}

.result-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 8px;
}

.result-title {
  font-size: 16px;
  font-weight: 700;
  color: var(--theme-text);
}

.result-score {
  display: flex;
  align-items: center;
  gap: 8px;
}

.score-bar {
  width: 60px; height: 6px;
  background: var(--theme-surface);
  border-radius: 3px;
  overflow: hidden;
}

.score-fill {
  height: 100%;
  background: var(--theme-gradient);
  border-radius: 3px;
}

.score-text {
  font-size: 12px;
  color: var(--theme-textSecondary);
  font-weight: 500;
}

.result-source {
  display: flex;
  gap: 6px;
  margin-bottom: 12px;
}

.result-content {
  font-size: 14px;
  line-height: 1.6;
  color: var(--theme-textSecondary);
  margin-bottom: 12px;

  :deep(mark) {
    background: var(--theme-gradientSubtle);
    color: var(--theme-accent1);
    padding: 1px 4px;
    border-radius: 3px;
    font-weight: 600;
  }
}

.result-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 12px;
  border-top: 1px solid var(--theme-border);
}

.result-chunk {
  font-size: 12px;
  color: var(--theme-textSecondary);
}

.suggestions-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  justify-content: center;
  max-width: 600px;
  margin: 0 auto;
}

.suggestion-chip {
  padding: 8px 16px;
  background: var(--theme-surface);
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-full);
  color: var(--theme-text);
  font-size: 13px;
  cursor: pointer;
  transition: all var(--transition);

  &:hover {
    border-color: var(--theme-accent1);
    background: var(--theme-gradientSubtle);
    color: var(--theme-accent1);
  }
}

select.input {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  padding-right: 36px;
}
</style>
