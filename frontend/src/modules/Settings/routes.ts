import type { RouteRecordRaw } from 'vue-router'

const view = () => import('./views/SettingsView.vue')

export const appRoutes: RouteRecordRaw[] = [
  { path: '/settings', component: view, props: { tab: 'app' }, meta: { title: 'Platform Settings', permission: 'settings.view' } },
  { path: '/settings/branding', component: view, props: { tab: 'app' }, meta: { title: 'Branding', permission: 'settings.view' } },
  { path: '/settings/roles', component: view, props: { tab: 'roles' }, meta: { title: 'Role Management', permission: 'roles.view' } },
]

export const publicRoutes: RouteRecordRaw[] = []
