import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router'
import { useAuthStore } from '@/modules/Authentication/stores/auth'
import { useBrandingStore } from '@/modules/Settings/stores/branding'
import { allNavItems, ADMIN_BASE } from '@/modules/Platform/navigation'

// Every module contributes routes via src/modules/<Module>/routes.ts
//   publicRoutes: public website + sign-in (top level, e.g. "/" and "/login")
//   appRoutes:    Super Admin portal pages; mounted under /admin inside the app layout
const moduleRoutes = import.meta.glob<{ appRoutes: RouteRecordRaw[]; publicRoutes: RouteRecordRaw[] }>(
  '../modules/*/routes.ts',
  { eager: true },
)
const modules = Object.values(moduleRoutes)
const appRoutes = modules.flatMap((m) => m.appRoutes)

// Any sidebar item without a built page gets a "coming soon" placeholder, so the whole
// navigation resolves and the structure is stable while modules are added later.
const registered = new Set(appRoutes.map((r) => (r.path === '' ? '/' : r.path)))
const placeholders: RouteRecordRaw[] = allNavItems()
  .filter((it) => !registered.has(it.path))
  .map((it) => ({
    path: it.path,
    component: () => import('@/modules/Platform/views/ComingSoonView.vue'),
    meta: { title: it.label, icon: it.icon },
  }))

/** Module routes are written relative to the portal ("/users"); mount them under /admin. */
const underAdmin = (r: RouteRecordRaw): RouteRecordRaw => ({ ...r, path: r.path === '' ? '' : ADMIN_BASE + r.path }) as RouteRecordRaw

const router = createRouter({
  history: createWebHistory(),
  scrollBehavior: (to) => (to.hash ? { el: to.hash, behavior: 'smooth', top: 80 } : { top: 0 }),
  routes: [
    ...modules.flatMap((m) => m.publicRoutes),
    {
      path: ADMIN_BASE,
      component: () => import('@/layouts/AppLayout.vue'),
      meta: { auth: true },
      children: [...appRoutes, ...placeholders].map(underAdmin),
    },
    { path: '/:pathMatch(.*)*', redirect: '/' },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()
  if (!auth.ready) await auth.fetchUser()

  if (to.meta.auth && !auth.isAuthenticated) return { name: 'login', query: { redirect: to.fullPath } }
  if (to.meta.guest && auth.isAuthenticated) return { path: ADMIN_BASE }

  // Each route declares the permission it needs; the API enforces the same rule.
  const needed = to.matched.map((r) => r.meta.permission).filter(Boolean) as string[]
  if (needed.some((p) => !auth.can(p)) && to.name !== 'forbidden') return { name: 'forbidden' }
})

router.afterEach((to) => {
  const branding = useBrandingStore()
  document.title = to.meta.title ? `${to.meta.title} · ${branding.appTitle}` : branding.appTitle
})

export default router
