import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    component: () => import('./components/layout/AppLayout.vue'),
    children: [
      { path: '', name: 'dashboard', component: () => import('./views/DashboardView.vue') },

      // CRM
      { path: 'crm', name: 'crm', component: () => import('./views/CrmView.vue') },
      { path: 'crm/contacts', name: 'crm-contacts', component: () => import('./views/crm/ContactsView.vue') },
      { path: 'crm/deals', name: 'crm-deals', component: () => import('./views/crm/DealsView.vue') },
      { path: 'crm/companies', name: 'crm-companies', component: () => import('./views/crm/CompaniesView.vue') },
      { path: 'crm/companies/:id', name: 'crm-company-detail', component: () => import('./views/crm/CompanyDetailView.vue') },

      // Content
      { path: 'media', name: 'media', component: () => import('./views/MediaView.vue') },
      { path: 'pages', name: 'pages', component: () => import('./views/PagesView.vue') },
      { path: 'pages/:id', name: 'page-detail', component: () => import('./views/crm/PageDetailView.vue') },
      { path: 'pages/templates/:name', name: 'template-detail', component: () => import('./views/crm/TemplateDetailView.vue') },

      // Face
      { path: 'face', name: 'face', component: () => import('./views/FaceView.vue') },

      // Tenants
      { path: 'tenants', name: 'tenants', component: () => import('./views/TenantsView.vue') },

      // Administration
      { path: 'admin/users', name: 'admin-users', component: () => import('./views/admin/UsersView.vue') },
      { path: 'admin/users/:id', name: 'admin-user-detail', component: () => import('./views/admin/UserDetailView.vue') },
      { path: 'admin/roles', name: 'admin-roles', component: () => import('./views/admin/RolesView.vue') },
      { path: 'admin/roles/:id', name: 'admin-role-detail', component: () => import('./views/admin/RoleDetailView.vue') },

      // AI Agents
      { path: 'ai/agents', name: 'ai-agents', component: () => import('./views/ai/AgentsView.vue') },
      { path: 'ai/agents/:id', name: 'ai-agent-detail', component: () => import('./views/ai/AgentDetailView.vue') },
      { path: 'ai/agents/:id/chat', name: 'ai-agent-chat', component: () => import('./views/ai/AgentChatView.vue') },

      // AI Chat
      { path: 'ai/chat', name: 'ai-chat', component: () => import('./views/ai-chat/AiChatView.vue') },

      // RAG
      { path: 'rag', name: 'rag', component: () => import('./views/rag/RagView.vue') },
      { path: 'rag/kb/:id', name: 'rag-kb-detail', component: () => import('./views/rag/KbDetailView.vue') },
      { path: 'rag/kb/:id/chat', name: 'rag-chat', component: () => import('./views/rag/RagChatView.vue') },
      { path: 'rag/search', name: 'rag-search', component: () => import('./views/rag/RagSearchView.vue') },

      // ERP Features
      { path: 'kpi', name: 'kpi', component: () => import('./views/KpiDashboardView.vue') },
      { path: 'booking', name: 'booking', component: () => import('./views/BookingView.vue') },
      { path: 'booking/calendar', name: 'booking-calendar', component: () => import('./views/BookingCalendarView.vue') },
      { path: 'booking/schedule', name: 'booking-schedule', component: () => import('./views/BookingScheduleView.vue') },
      { path: 'cache', name: 'cache', component: () => import('./views/CacheManagementView.vue') },
      { path: ':pathMatch(.*)*', name: 'not-found', component: () => import('./views/DashboardView.vue') },
    ]
  }
]

const router = createRouter({
  history: createWebHistory('/vue/'),
  routes
})

export default router
