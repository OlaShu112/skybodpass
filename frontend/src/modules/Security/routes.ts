import type { RouteRecordRaw } from 'vue-router'
import CrudView from '@/components/CrudView.vue'
import type { CrudConfig } from '@/components/crud'

const read = (c: Omit<CrudConfig, 'entity' | 'readOnly'> & { entity?: string }): { config: CrudConfig } => ({ config: { entity: 'record', readOnly: true, ...c } })

export const appRoutes: RouteRecordRaw[] = [
  { path: '/security/roles', component: () => import('./views/RolesView.vue'), meta: { title: 'Roles', permission: 'roles.view' } },
  { path: '/security/permissions', component: () => import('./views/PermissionsView.vue'), meta: { title: 'Permissions', permission: 'roles.view' } },
  { path: '/security/role-assignments', component: () => import('./views/RoleAssignmentsView.vue'), meta: { title: 'Role Assignments', permission: 'roles.view' } },
  {
    path: '/security/sessions', component: CrudView, meta: { title: 'Active Sessions', permission: 'security.view' },
    props: read({
      title: 'Active Sessions', subtitle: 'Everyone currently signed in. Revoking a session signs that device out immediately.', endpoint: '/admin/security/sessions',
      columns: [{ key: 'name', label: 'User' }, { key: 'email', label: 'Email' }, { key: 'ip_address', label: 'IP address' }, { key: 'user_agent', label: 'Device' }, { key: 'last_active', label: 'Last active' }, { key: 'current', label: 'This session' }],
      actions: [{ label: 'Revoke', url: (r) => `/admin/security/sessions/${r.id}`, method: 'delete', show: (r) => !r.current, permission: 'security.manage', danger: true, confirm: 'Sign this session out?' }],
    }),
  },
  {
    path: '/security/login-history', component: CrudView, meta: { title: 'Login History', permission: 'security.view' },
    props: read({
      title: 'Login History', subtitle: 'Sign-ins, sign-outs and failed attempts.', endpoint: '/admin/security/login-history', searchPlaceholder: 'Search by email…',
      columns: [{ key: 'created_at', label: 'When' }, { key: 'email', label: 'Email' }, { key: 'event', label: 'Event' }, { key: 'ip_address', label: 'IP address' }],
      badges: ['event'],
      filters: [{ key: 'event', label: 'All events', options: ['login', 'logout', 'failed', 'suspended_attempt'].map((v) => ({ value: v, label: v.replace('_', ' ') })) }],
    }),
  },
  {
    path: '/security/events', component: CrudView, meta: { title: 'Security Events', permission: 'security.view' },
    props: read({
      title: 'Security Events', subtitle: 'Failed and blocked sign-in attempts that may need attention.', endpoint: '/admin/security/events', searchPlaceholder: 'Search by email…',
      columns: [{ key: 'created_at', label: 'When' }, { key: 'email', label: 'Email' }, { key: 'event', label: 'Event' }, { key: 'ip_address', label: 'IP address' }, { key: 'user_agent', label: 'Device' }],
      badges: ['event'],
    }),
  },
  {
    path: '/security/audit-logs', component: CrudView, meta: { title: 'Audit Logs', permission: 'audit.view' },
    props: read({
      title: 'Audit Logs', subtitle: 'Append-only record of sensitive actions: who did what, and when.', endpoint: '/admin/audit-logs', searchPlaceholder: 'Search actions…',
      columns: [{ key: 'when', label: 'When' }, { key: 'actor', label: 'Actor' }, { key: 'action', label: 'Action' }, { key: 'subject', label: 'Record' }, { key: 'details', label: 'Details' }, { key: 'ip_address', label: 'IP' }],
    }),
  },
]

export const publicRoutes: RouteRecordRaw[] = []
