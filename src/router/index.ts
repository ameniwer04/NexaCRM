import { createRouter, createWebHistory } from 'vue-router'
import type { RouteRecordRaw } from 'vue-router'
import { useAuthStore } from '../stores/authStore'

const routes: RouteRecordRaw[] = [
  // ROOT
  {
    path: '/',
    redirect: '/login'
  },

  {
    path: '/login',
    name: 'Login',
    component: () => import('../pages/Login.vue'),
    meta: { requiresGuest: true }
  },

 // ─── ADMIN ─────────────────────────────
{
  path: '/admin',
  component: () => import('../layouts/AdminLayout.vue'),
  meta: { requiresAuth: true, role: 'admin' },
  children: [
    { path: '', redirect: '/admin/dashboard' },

    { path: 'dashboard', component: () => import('../pages/admin/Dashboard.vue') },
    { path: 'clients',   component: () => import('../pages/admin/Clients.vue') },

    // Leads avec gestion plus robuste
    {
      path: 'leads',
      component: () => import('../pages/admin/leads/Leads.vue'),
      children: [
        { 
          path: '', 
          name: 'leads',
          component: () => import('../pages/admin/leads/Leads.vue') 
        },
        { 
          path: 'kanban', 
          name: 'lead-kanban',
          component: () => import('../pages/admin/leads/Leadskanban.vue') 
        },
        { 
          path: ':id', 
          name: 'lead-detail',
          component: () => import('../pages/admin/leads/Leaddetail.vue'),
          props: true 
        }
      ]
    },

    { path: 'projects',  component: () => import('../pages/admin/Projects.vue') },
    { path: 'tasks',     component: () => import('../pages/admin/Tasks.vue') },
    { path: 'tickets',   component: () => import('../pages/admin/Tickets.vue') },
    { path: 'invoices',  component: () => import('../pages/admin/Invoices.vue') },
    { path: 'payments',  component: () => import('../pages/admin/Payments.vue') },
    { path: 'expenses',  component: () => import('../pages/admin/Expenses.vue') },
    { path: 'contracts', component: () => import('../pages/admin/Contracts.vue') },
    { path: 'proposals', component: () => import('../pages/admin/Proposals.vue') },
    { path: 'users',     component: () => import('../pages/admin/Users.vue') },
    { path: 'stats',     component: () => import('../pages/admin/Stats.vue') },
  ]
},
  // ─── STAFF ─────────────────────────────
  {
    path: '/staff',
    component: () => import('../layouts/StaffLayout.vue'),
    meta: { requiresAuth: true, role: 'staff' },
    children: [
      { path: '', redirect: '/staff/dashboard' },
      { path: 'dashboard', component: () => import('../pages/staff/Dashboard.vue') },
      { path: 'clients',   component: () => import('../pages/staff/Clients.vue') },
      { path: 'leads',     component: () => import('../pages/staff/Leads.vue') },
      { path: 'projects',  component: () => import('../pages/staff/Projects.vue') },
      { path: 'tasks',     component: () => import('../pages/staff/Tasks.vue') },
      { path: 'tickets',   component: () => import('../pages/staff/Tickets.vue') }
    ]
  },

  // ─── CLIENT ────────────────────────────
  {
    path: '/client',
    component: () => import('../layouts/ClientLayout.vue'),
    meta: { requiresAuth: true, role: 'client' },
    children: [
      { path: '', redirect: '/client/dashboard' },
      { path: 'dashboard', component: () => import('../pages/client/Dashboard.vue') },
      { path: 'projects', component: () => import('../pages/client/Projects.vue') },
      { path: 'tickets', component: () => import('../pages/client/Tickets.vue') },
      { path: 'invoices', component: () => import('../pages/client/Invoices.vue') },
      { path: 'payments', component: () => import('../pages/client/Payments.vue') },
      { path: 'contracts', component: () => import('../pages/client/Contracts.vue') },
      { path: 'proposals', component: () => import('../pages/client/Proposals.vue') },
      { path: 'estimates', component: () => import('../pages/client/Estimates.vue') },
      { path: 'files', component: () => import('../pages/client/Files.vue') },
      { path: 'knowledgebase', component: () => import('../pages/client/Knowledgebase.vue') },
      { path: 'newticket', component: () => import('../pages/client/Newticket.vue') },
      { path: 'profile', component: () => import('../pages/client/Profile.vue') },
      { path: 'subscriptions', component: () => import('../pages/client/Subscriptions.vue') },
      { path: 'commandes', component: () => import('../pages/client/Commandes.vue') }
    ]
  },

  // FALLBACK
  {
    path: '/:pathMatch(.*)*',
    redirect: '/login'
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach(async (to) => {
  const authStore = useAuthStore()

  authStore.checkAuth()

  const isAuth = authStore.isAuthenticated
  const role = authStore.user?.role ?? authStore.user?.position

  if (to.meta.requiresAuth && !isAuth) {
    return '/login'
  }

  if (to.meta.requiresAuth && to.meta.role && role !== to.meta.role) {
    return `/${role}/dashboard`
  }

  if (to.meta.requiresGuest && isAuth) {
    return `/${role}/dashboard`
  }
})

export default router