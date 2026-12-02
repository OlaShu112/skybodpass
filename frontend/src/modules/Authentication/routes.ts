import type { RouteRecordRaw } from 'vue-router'

const users = () => import('./views/UsersView.vue')
const u = (path: string, title: string, props: Record<string, string>): RouteRecordRaw => ({
  path, component: users, props: { title, ...props }, meta: { title, permission: 'users.view' },
})

const profile = () => import('./views/ProfileView.vue')

export const appRoutes: RouteRecordRaw[] = [
  // Own account: any signed-in user (no permission needed)
  { path: '/profile', component: profile, props: { tab: 'profile' }, meta: { title: 'Edit profile' } },
  { path: '/profile/password', component: profile, props: { tab: 'password' }, meta: { title: 'Change password' } },
  u('/users', 'All Users', { subtitle: 'Every account on the platform.' }),
  u('/users/workers', 'Carers and Workers', { type: 'worker', subtitle: 'Carer and worker accounts with their compliance status.' }),
  u('/users/providers', 'Providers', { type: 'provider', subtitle: 'Care providers and client organisations.' }),
  u('/users/administrators', 'Administrators', { type: 'administrator', subtitle: 'Platform administrators.' }),
  u('/users/staff', 'Staff Accounts', { type: 'staff', subtitle: 'Head office, franchise and business staff.' }),
  u('/users/referral-partners', 'Referral Partners', { type: 'referral_partner', subtitle: 'External referral partners.' }),
  u('/users/suspended', 'Suspended Accounts', { status: 'suspended', subtitle: 'Accounts that cannot currently sign in. Reactivate from here.' }),
]

export const publicRoutes: RouteRecordRaw[] = [
  { path: '/login', name: 'login', component: () => import('./views/LoginView.vue'), meta: { guest: true } },
]
