<template>
  <div class="data-grid" :class="{ 'loading': loading, 'empty': filteredData.length === 0 }">
    <!-- Header with Title and Actions -->
    <div class="grid-header" v-if="title || actions || searchable || filterable">
      <div class="header-left">
        <h3 v-if="title" class="grid-title">{{ title }}</h3>
        <div v-if="description" class="grid-description">{{ description }}</div>
      </div>
      <div class="header-right">
        <!-- Search -->
        <div class="search-box" v-if="searchable">
          <span class="search-icon">🔍</span>
          <input
            type="text"
            v-model="searchQuery"
            :placeholder="searchPlaceholder || 'Search...'"
            @input="debounceSearch"
          />
          <button type="button" v-if="searchQuery" @click="clearSearch" class="clear-btn">✕</button>
        </div>
        
        <!-- Filters -->
        <div class="filter-select" v-if="filterable && columnFilters.length > 0">
          <select v-model="activeFilter" @change="applyFilter">
            <option value="">All</option>
            <option v-for="(col, idx) in columnFilters" :key="idx" :value="col.key">{{ col.label }}</option>
          </select>
        </div>
        
        <!-- Actions Slot -->
        <div class="grid-actions" v-if="actions">
          <slot name="actions"></slot>
        </div>
      </div>
    </div>

    <!-- Grid Toolbar -->
    <div class="grid-toolbar" v-if="toolbar">
      <div class="toolbar-left">
        <button type="button" 
          v-if="selectable" 
          @click="selectAll" 
          class="btn btn-sm"
          :class="{ 'btn-primary': allSelected, 'btn-secondary': !allSelected }"
        >
          <span v-if="allSelected">✓ Deselect All</span>
          <span v-else>✓ Select All</span>
        </button>
        <button type="button" v-if="selectable && selectedRows.length > 0" @click="deselectAll" class="btn btn-sm btn-secondary">
          Clear Selection ({{ selectedRows.length }})
        </button>
      </div>
      <div class="toolbar-right">
        <div class="pagination-info" v-if="pagination">
          Showing {{ paginationFrom }} - {{ paginationTo }} of {{ totalItems }}
        </div>
        <div class="per-page" v-if="pagination">
          <select v-model="itemsPerPage" @change="onPerPageChange">
            <option v-for="opt in perPageOptions" :key="opt" :value="opt">{{ opt }}</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="grid-table-container" :style="{ maxHeight: maxHeight }">
      <table class="grid-table">
        <!-- Table Header -->
        <thead class="grid-thead">
          <tr>
            <th v-if="selectable" class="selection-col">
              <input type="checkbox" v-model="allSelected" @change="toggleSelectAll" />
            </th>
            <th v-for="(col, idx) in processedColumns" :key="idx"
              :class="{ 'sortable': col.sortable, 'sorted': sortColumn === col.key, 'sorted-asc': sortDirection === 'asc' && sortColumn === col.key, 'sorted-desc': sortDirection === 'desc' && sortColumn === col.key }"
              @click="sortBy(col)"
            >
              <div class="th-content">
                <span>{{ col.label }}</span>
                <span v-if="col.sortable" class="sort-indicator">
                  <span v-if="sortColumn !== col.key">↕</span>
                  <span v-else-if="sortDirection === 'asc'">↑</span>
                  <span v-else>↓</span>
                </span>
              </div>
              <div v-if="col.description" class="th-description">{{ col.description }}</div>
            </th>
          </tr>
        </thead>

        <!-- Table Body -->
        <tbody class="grid-tbody">
          <tr v-if="loading">
            <td :colspan="columnCount" class="loading-cell">
              <div class="loading-spinner">
                <div class="spinner"></div>
                <span>Loading...</span>
              </div>
            </td>
          </tr>
          
          <tr v-else-if="filteredData.length === 0">
            <td :colspan="columnCount" class="empty-cell">
              <div class="empty-state">
                <span class="empty-icon">📊</span>
                <h4>No Data Available</h4>
                <p v-if="searchQuery">No results found for "{{ searchQuery }}"</p>
                <p v-else-if="activeFilter">No results for selected filter</p>
                <p v-else>There are no items to display</p>
              </div>
            </td>
          </tr>
          
          <tr v-for="(row, rowIdx) in filteredData" :key="rowIdx"
            :class="{ 'selected': selectable && selectedRows.includes(row[idxKey]), 'hoverable': hoverable }"
            @click="selectable ? toggleSelect(row) : null"
          >
            <td v-if="selectable" class="selection-col">
              <input type="checkbox" 
                :checked="selectedRows.includes(row[idxKey])" 
                @change="toggleSelect(row)" 
                @click.stop
              />
            </td>
            <td v-for="(col, colIdx) in processedColumns" :key="colIdx" :class="col.cellClass || ''">
              <slot :name="`cell-${col.key}`" :row="row" :value="row[col.key]">
                <div v-if="col.formatter" v-html="col.formatter(row[col.key], row)"></div>
                <template v-else>
                  <span>{{ formatValue(row[col.key], col) }}</span>
                </template>
              </slot>
            </td>
          </tr>
        </tbody>

        <!-- Table Footer (Summary Row) -->
        <tfoot class="grid-tfoot" v-if="showSummary">
          <tr>
            <td v-if="selectable"></td>
            <td v-for="(col, idx) in processedColumns" :key="idx">
              <slot :name="`summary-${col.key}`">
                <span v-if="col.summary">{{ col.summary }}</span>
              </slot>
            </td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Pagination -->
    <div class="grid-pagination" v-if="pagination">
      <div class="pagination-left">
        <span class="items-per-page">
          Show {{ itemsPerPage }} per page
        </span>
      </div>
      <div class="pagination-center">
        <button type="button" 
          @click="prevPage" 
          :disabled="!hasPrevPage"
          class="btn btn-sm"
          :class="{ 'btn-secondary': !hasPrevPage }"
        >
          ← Previous
        </button>
        <span class="page-info">
          Page <input 
            type="number" 
            v-model.number="currentPage" 
            @change="goToPage"
            min="1" 
            :max="totalPages"
          /> of {{ totalPages }}
        </span>
        <button type="button" 
          @click="nextPage" 
          :disabled="!hasNextPage"
          class="btn btn-sm"
          :class="{ 'btn-secondary': !hasNextPage }"
        >
          Next →
        </button>
      </div>
      <div class="pagination-right">
        <span class="total-items">Total: {{ totalItems }} items</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted, useSlots } from 'vue'

const props = defineProps({
  data: {
    type: Array,
    required: true
  },
  columns: {
    type: Array,
    required: true
  },
  title: {
    type: String,
    default: ''
  },
  description: {
    type: String,
    default: ''
  },
  idxKey: {
    type: String,
    default: 'id'
  },
  searchable: {
    type: Boolean,
    default: false
  },
  searchPlaceholder: {
    type: String,
    default: 'Search...'
  },
  searchColumns: {
    type: Array,
    default: () => []
  },
  filterable: {
    type: Boolean,
    default: false
  },
  columnFilters: {
    type: Array,
    default: () => []
  },
  sortable: {
    type: Boolean,
    default: true
  },
  selectable: {
    type: Boolean,
    default: false
  },
  pagination: {
    type: [Boolean, Object],
    default: false
  },
  perPageOptions: {
    type: Array,
    default: () => [10, 25, 50, 100]
  },
  defaultPerPage: {
    type: Number,
    default: 10
  },
  showSummary: {
    type: Boolean,
    default: false
  },
  hoverable: {
    type: Boolean,
    default: true
  },
  loading: {
    type: Boolean,
    default: false
  },
  maxHeight: {
    type: String,
    default: 'auto'
  },
  actions: {
    type: Boolean,
    default: false
  },
  toolbar: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['sort', 'filter', 'search', 'select', 'page-change', 'per-page-change'])

const slots = useSlots()

// State
const searchQuery = ref('')
const activeFilter = ref('')
const sortColumn = ref(null)
const sortDirection = ref('asc')
const selectedRows = ref([])
const currentPage = ref(1)
const itemsPerPage = ref(props.defaultPerPage)
const allSelected = ref(false)

// Computed
const processedColumns = computed(() => {
  return props.columns.map(col => ({
    ...col,
    sortable: col.sortable !== undefined ? col.sortable : props.sortable
  }))
})

const columnCount = computed(() => {
  return props.selectable ? processedColumns.value.length + 1 : processedColumns.value.length
})

const filteredData = computed(() => {
  let result = [...props.data]
  
  // Apply search
  if (searchQuery.value && props.searchable) {
    const searchCols = props.searchColumns.length > 0 ? props.searchColumns : processedColumns.value.map(c => c.key)
    const query = searchQuery.value.toLowerCase()
    result = result.filter(row => {
      return searchCols.some(col => {
        const value = row[col]
        if (value === undefined || value === null) return false
        return String(value).toLowerCase().includes(query)
      })
    })
  }
  
  // Apply filter
  if (activeFilter.value && props.filterable) {
    const filter = props.columnFilters.find(f => f.key === activeFilter.value)
    if (filter && filter.filter) {
      result = result.filter(filter.filter)
    }
  }
  
  // Apply sorting
  if (sortColumn.value) {
    const col = processedColumns.value.find(c => c.key === sortColumn.value)
    if (col) {
      result.sort((a, b) => {
        const aVal = a[col.key]
        const bVal = b[col.key]
        
        if (col.compare) {
          return sortDirection.value === 'asc' ? col.compare(aVal, bVal) : col.compare(bVal, aVal)
        }
        
        if (aVal < bVal) return sortDirection.value === 'asc' ? -1 : 1
        if (aVal > bVal) return sortDirection.value === 'asc' ? 1 : -1
        return 0
      })
    }
  }
  
  return result
})

const totalItems = computed(() => {
  return filteredData.value.length
})

const totalPages = computed(() => {
  if (!props.pagination) return 1
  const perPage = props.pagination?.perPage || itemsPerPage.value
  return Math.ceil(totalItems.value / perPage)
})

const hasPrevPage = computed(() => {
  return currentPage.value > 1
})

const hasNextPage = computed(() => {
  return currentPage.value < totalPages.value
})

const paginationFrom = computed(() => {
  const perPage = props.pagination?.perPage || itemsPerPage.value
  return (currentPage.value - 1) * perPage + 1
})

const paginationTo = computed(() => {
  const perPage = props.pagination?.perPage || itemsPerPage.value
  const to = currentPage.value * perPage
  return Math.min(to, totalItems.value)
})

const paginatedData = computed(() => {
  if (!props.pagination) return filteredData.value
  const perPage = props.pagination?.perPage || itemsPerPage.value
  const start = (currentPage.value - 1) * perPage
  const end = start + perPage
  return filteredData.value.slice(start, end)
})

// Methods
const sortBy = (col) => {
  if (!col.sortable) return
  
  if (sortColumn.value === col.key) {
    // Toggle direction
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortColumn.value = col.key
    sortDirection.value = 'asc'
  }
  
  emit('sort', { column: sortColumn.value, direction: sortDirection.value })
}

const debounceSearch = () => {
  // Simple debounce - in production use a proper debounce utility
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    emit('search', searchQuery.value)
  }, 300)
}

const clearSearch = () => {
  searchQuery.value = ''
  emit('search', '')
}

const applyFilter = () => {
  emit('filter', activeFilter.value)
}

const toggleSelect = (row) => {
  const id = row[props.idxKey]
  const index = selectedRows.value.indexOf(id)
  
  if (index === -1) {
    selectedRows.value.push(id)
  } else {
    selectedRows.value.splice(index, 1)
  }
  
  emit('select', selectedRows.value)
  updateAllSelected()
}

const toggleSelectAll = () => {
  if (allSelected.value) {
    selectedRows.value = []
  } else {
    selectedRows.value = filteredData.value.map(row => row[props.idxKey])
  }
  
  emit('select', selectedRows.value)
}

const selectAll = () => {
  selectedRows.value = filteredData.value.map(row => row[props.idxKey])
  emit('select', selectedRows.value)
  updateAllSelected()
}

const deselectAll = () => {
  selectedRows.value = []
  emit('select', [])
  updateAllSelected()
}

const updateAllSelected = () => {
  const allIds = filteredData.value.map(row => row[props.idxKey])
  allSelected.value = selectedRows.value.length > 0 && 
    allSelected.value && 
    selectedRows.value.length === allIds.length
}

const nextPage = () => {
  if (hasNextPage.value) {
    currentPage.value++
    emit('page-change', currentPage.value)
  }
}

const prevPage = () => {
  if (hasPrevPage.value) {
    currentPage.value--
    emit('page-change', currentPage.value)
  }
}

const goToPage = () => {
  if (currentPage.value < 1) currentPage.value = 1
  if (currentPage.value > totalPages.value) currentPage.value = totalPages.value
  emit('page-change', currentPage.value)
}

const onPerPageChange = () => {
  currentPage.value = 1
  emit('per-page-change', itemsPerPage.value)
}

const formatValue = (value, col) => {
  if (value === undefined || value === null) {
    return col.nullText || '-'
  }
  
  if (col.type === 'date') {
    return formatDate(value)
  }
  
  if (col.type === 'currency') {
    return formatCurrency(value, col.currencyOptions)
  }
  
  if (col.type === 'number') {
    return formatNumber(value, col.numberOptions)
  }
  
  if (col.type === 'boolean') {
    return formatBoolean(value)
  }
  
  if (col.formatter) {
    return col.formatter(value)
  }
  
  return value
}

const formatDate = (value) => {
  if (!value) return '-'
  const date = new Date(value)
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

const formatCurrency = (value, options = {}) => {
  const symbol = options.symbol || '$'
  const decimals = options.decimals || 2
  const num = Number(value)
  if (isNaN(num)) return '-'
  return `${symbol}${num.toFixed(decimals)}`
}

const formatNumber = (value, options = {}) => {
  const num = Number(value)
  if (isNaN(num)) return '-'
  const decimals = options?.decimals || 0
  return num.toLocaleString('en-US', { maximumFractionDigits: decimals })
}

const formatBoolean = (value) => {
  return value ? 'Yes' : 'No'
}

// Lifecycle
let searchTimeout = null

onMounted(() => {
  // Initialize selection state
  updateAllSelected()
})

onUnmounted(() => {
  if (searchTimeout) clearTimeout(searchTimeout)
})

// Watchers
watch(() => props.data, () => {
  // Reset selection when data changes
  selectedRows.value = []
  allSelected.value = false
  emit('select', [])
}, { deep: true })

watch(() => props.selectable, (newVal) => {
  if (!newVal) {
    selectedRows.value = []
    allSelected.value = false
  }
})

// Expose methods
defineExpose({
  getSelected: () => selectedRows.value,
  getFilteredData: () => filteredData.value,
  clearSelection: deselectAll,
  refresh: () => {},
  search: (query) => { searchQuery.value = query }
})
</script>

<style scoped>
.data-grid {
  position: relative;
  width: 100%;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
}

.data-grid.loading .grid-table {
  opacity: 0.5;
  pointer-events: none;
}

/* Header */
.grid-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 20px;
  border-bottom: 1px solid var(--theme-border);
  flex-wrap: wrap;
  gap: 16px;
}

.header-left {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.grid-title {
  font-size: 18px;
  font-weight: 700;
  color: var(--theme-text);
  margin: 0;
}

.grid-description {
  font-size: 13px;
  color: var(--theme-textSecondary);
}

.header-right {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.search-box {
  position: relative;
  display: flex;
  align-items: center;
}

.search-box input {
  padding: 8px 36px 8px 12px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 14px;
  width: 240px;
  transition: all 0.2s ease;
}

.search-box input:focus {
  outline: none;
  border-color: var(--theme-accent1);
  box-shadow: 0 0 0 2px rgba(124, 58, 237, 0.1);
}

.search-box input::placeholder {
  color: var(--theme-textSecondary);
}

.search-icon {
  position: absolute;
  left: 12px;
  pointer-events: none;
  font-size: 14px;
  opacity: 0.6;
}

.clear-btn {
  position: absolute;
  right: 8px;
  background: none;
  border: none;
  color: var(--theme-textSecondary);
  cursor: pointer;
  font-size: 14px;
  padding: 2px 6px;
  border-radius: 4px;
  transition: all 0.2s;
}

.clear-btn:hover {
  background: var(--theme-surface);
  color: var(--theme-text);
}

.filter-select select {
  padding: 8px 12px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-md);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 14px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.filter-select select:focus {
  outline: none;
  border-color: var(--theme-accent1);
}

.grid-actions {
  display: flex;
  gap: 8px;
}

/* Toolbar */
.grid-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 20px;
  border-bottom: 1px solid var(--theme-border);
  flex-wrap: wrap;
  gap: 12px;
}

.toolbar-left, .toolbar-right {
  display: flex;
  align-items: center;
  gap: 12px;
}

.toolbar-right {
  margin-left: auto;
}

.pagination-info {
  font-size: 13px;
  color: var(--theme-textSecondary);
}

.per-page select {
  padding: 6px 10px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-sm);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 13px;
  cursor: pointer;
}

.per-page select:focus {
  outline: none;
}

/* Table Container */
.grid-table-container {
  overflow-x: auto;
  overflow-y: auto;
  border-bottom: 1px solid var(--theme-border);
}

/* Table */
.grid-table {
  width: 100%;
  border-collapse: collapse;
  table-layout: fixed;
}

.grid-thead {
  position: sticky;
  top: 0;
  z-index: 10;
  background: var(--theme-bgCard);
}

.grid-thead tr {
  border-bottom: 2px solid var(--theme-border);
}

.grid-thead th {
  padding: 14px 16px;
  text-align: left;
  font-size: 12px;
  font-weight: 600;
  color: var(--theme-textSecondary);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  user-select: none;
  cursor: default;
  background: var(--theme-bgCard);
  position: sticky;
  top: 0;
}

.grid-thead th.sortable {
  cursor: pointer;
  transition: background 0.2s;
}

.grid-thead th.sortable:hover {
  background: var(--theme-surface);
}

.grid-thead th.sortable.sorted {
  background: var(--theme-gradientSubtle);
}

.th-content {
  display: flex;
  align-items: center;
  gap: 6px;
}

.th-description {
  font-size: 11px;
  color: var(--theme-textSecondary);
  font-weight: normal;
  text-transform: none;
  letter-spacing: normal;
  margin-top: 4px;
}

.sort-indicator {
  font-size: 12px;
  opacity: 0.5;
}

.grid-thead th.sortable.sorted .sort-indicator {
  opacity: 1;
}

.grid-tbody tr {
  border-bottom: 1px solid var(--theme-border);
  transition: background 0.15s ease;
}

.grid-tbody tr:hover {
  background: var(--theme-bgCardHover);
}

.grid-tbody tr.hoverable:hover {
  cursor: pointer;
}

.grid-tbody tr.selected {
  background: var(--theme-gradientSubtle);
}

.grid-tbody td {
  padding: 14px 16px;
  font-size: 14px;
  color: var(--theme-text);
  vertical-align: middle;
}

.grid-tbody td:first-child {
  padding-left: 16px;
}

.grid-tbody td:last-child {
  padding-right: 16px;
}

.selection-col {
  width: 48px;
  text-align: center;
}

.selection-col input[type="checkbox"] {
  width: 18px;
  height: 18px;
  accent-color: var(--theme-accent1);
  cursor: pointer;
}

/* Loading State */
.loading-cell {
  padding: 60px 20px;
  text-align: center;
}

.loading-spinner {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}

.spinner {
  width: 32px;
  height: 32px;
  border: 3px solid var(--theme-border);
  border-top-color: var(--theme-accent1);
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.loading-spinner span {
  font-size: 14px;
  color: var(--theme-textSecondary);
}

/* Empty State */
.empty-cell {
  padding: 60px 20px;
  text-align: center;
}

.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}

.empty-icon {
  font-size: 48px;
  opacity: 0.5;
}

.empty-state h4 {
  font-size: 16px;
  font-weight: 600;
  color: var(--theme-text);
  margin: 0;
}

.empty-state p {
  font-size: 13px;
  color: var(--theme-textSecondary);
  margin: 0;
}

/* Footer */
.grid-tfoot {
  border-top: 2px solid var(--theme-border);
}

.grid-tfoot td {
  padding: 12px 16px;
  font-size: 13px;
  font-weight: 600;
  color: var(--theme-text);
  background: var(--theme-surface);
}

/* Pagination */
.grid-pagination {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 20px;
  border-top: 1px solid var(--theme-border);
  flex-wrap: wrap;
  gap: 16px;
}

.pagination-left, .pagination-right {
  display: flex;
  align-items: center;
}

.pagination-center {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  justify-content: center;
}

.items-per-page {
  font-size: 13px;
  color: var(--theme-textSecondary);
}

.page-info {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  color: var(--theme-text);
}

.page-info input {
  width: 50px;
  padding: 4px 8px;
  border: 1px solid var(--theme-border);
  border-radius: var(--radius-sm);
  background: var(--theme-bgCard);
  color: var(--theme-text);
  font-size: 13px;
  text-align: center;
}

.page-info input:focus {
  outline: none;
  border-color: var(--theme-accent1);
}

.total-items {
  font-size: 13px;
  color: var(--theme-textSecondary);
}

/* Responsive */
@media (max-width: 768px) {
  .grid-header {
    flex-direction: column;
    align-items: stretch;
  }
  
  .header-left {
    align-items: flex-start;
  }
  
  .header-right {
    width: 100%;
  }
  
  .search-box input {
    width: 100%;
  }
  
  .grid-toolbar {
    flex-direction: column;
    align-items: stretch;
  }
  
  .toolbar-right {
    margin-left: 0;
    justify-content: space-between;
  }
  
  .grid-pagination {
    flex-direction: column;
    text-align: center;
  }
  
  .pagination-center {
    order: -1;
  }
}
</style>
