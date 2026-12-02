import type { RouteRecordRaw } from 'vue-router'
import CrudView from '@/components/CrudView.vue'
import type { CrudConfig } from '@/components/crud'

const config: CrudConfig = {
  title: 'Independent Businesses',
  subtitle: 'Independent business registrations, approvals and workspaces.',
  entity: 'business',
  endpoint: '/admin/businesses',
  defaultSort: 'name',
  defaultDir: 'asc',
  columns: [
    { key: 'name', label: 'Name', sortable: true },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'contact_email', label: 'Contact email' },
    { key: 'territories', label: 'Territories' },
    { key: 'users', label: 'Users' },
    { key: 'created_at', label: 'Created', sortable: true },
  ],
  badges: ['status'],
  permissions: { create: 'businesses.create', update: 'businesses.update', delete: 'businesses.delete' },
  filters: [{ key: 'status', label: 'All statuses', options: [{ value: 'pending', label: 'Pending approval' }, { value: 'active', label: 'Active' }, { value: 'suspended', label: 'Suspended' }] }],
  fields: [
    { key: 'name', label: 'Name', type: 'text', required: true },
    { key: 'contact_email', label: 'Contact email', type: 'email' },
    { key: 'contact_phone', label: 'Contact phone', type: 'text' },
    { key: 'address', label: 'Address', type: 'textarea' },
    { key: 'status', label: 'Status', type: 'select', default: 'pending', options: [{ value: 'pending', label: 'Pending approval' }, { value: 'active', label: 'Active' }, { value: 'suspended', label: 'Suspended' }] },
  ],
  actions: [
    { label: 'Approve', url: (r) => `/admin/businesses/${r.id}/status`, body: () => ({ status: 'active' }), show: (r) => r.status === 'pending', permission: 'businesses.status' },
    { label: 'Suspend', url: (r) => `/admin/businesses/${r.id}/status`, body: () => ({ status: 'suspended' }), show: (r) => r.status === 'active', permission: 'businesses.status', danger: true, confirm: 'Suspend this business? Its users lose access until it is reactivated.' },
    { label: 'Reactivate', url: (r) => `/admin/businesses/${r.id}/status`, body: () => ({ status: 'active' }), show: (r) => r.status === 'suspended', permission: 'businesses.status' },
  ],
}

export const appRoutes: RouteRecordRaw[] = [
  { path: '/businesses', component: CrudView, props: { config }, meta: { title: 'Independent Businesses', permission: 'businesses.view' } },
]

export const publicRoutes: RouteRecordRaw[] = []
