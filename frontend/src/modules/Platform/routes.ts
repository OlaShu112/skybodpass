import type { RouteRecordRaw } from 'vue-router'

// Admin portal pages (mounted under /admin by the router)
export const appRoutes: RouteRecordRaw[] = [
  { path: '', name: 'dashboard', component: () => import('./views/DashboardView.vue'), meta: { title: 'Dashboard', permission: 'dashboard.view' } },
  { path: '/forbidden', name: 'forbidden', component: () => import('./views/ForbiddenView.vue'), meta: { title: 'Access restricted' } },
]

// Public website (top level). "/" is the homepage; the portal lives at /admin and sign-in at /login.
const layout = () => import('./components/PublicLayout.vue')

export const publicRoutes: RouteRecordRaw[] = [
  {
    path: '/',
    component: layout,
    children: [
      { path: '', name: 'home', component: () => import('./views/HomeView.vue'), meta: { title: 'Compliance & Jobs Marketplace for the UK Care Industry' } },
      { path: 'privacy', component: () => import('./views/LegalView.vue'), props: { title: 'Privacy Policy' }, meta: { title: 'Privacy Policy' } },
      { path: 'terms', component: () => import('./views/LegalView.vue'), props: { title: 'Terms of Service' }, meta: { title: 'Terms of Service' } },
    ],
  },
]
