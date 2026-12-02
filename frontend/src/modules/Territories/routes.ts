import type { RouteRecordRaw } from 'vue-router'
import CrudView from '@/components/CrudView.vue'
import type { CrudConfig } from '@/components/crud'

const config: CrudConfig = {
  title: 'Territories',
  subtitle: 'Postcode areas assigned to franchises. Overlapping postcodes between territories are rejected.',
  entity: 'territory',
  endpoint: '/admin/territories',
  defaultSort: 'name',
  defaultDir: 'asc',
  columns: [
    { key: 'name', label: 'Territory', sortable: true },
    { key: 'franchise', label: 'Franchise' },
    { key: 'postcodes_text', label: 'Postcodes' },
    { key: 'status', label: 'Status', sortable: true },
  ],
  badges: ['status'],
  permissions: { create: 'territories.create', update: 'territories.update', delete: 'territories.delete' },
  filters: [{ key: 'status', label: 'All statuses', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] }],
  fields: [
    { key: 'tenant_id', label: 'Franchise', type: 'select', required: true, optionsUrl: '/admin/franchises?per_page=100&status=active' },
    { key: 'name', label: 'Territory name', type: 'text', required: true },
    { key: 'postcodes', label: 'Postcodes', type: 'tags', help: 'Comma or line separated postcode districts or sectors, e.g. B1, B2, M1 4AB.' },
    { key: 'status', label: 'Status', type: 'select', default: 'active', options: [{ value: 'active', label: 'Active' }, { value: 'inactive', label: 'Inactive' }] },
  ],
}

export const appRoutes: RouteRecordRaw[] = [
  { path: '/territories', component: CrudView, props: { config }, meta: { title: 'Territories', permission: 'territories.view' } },
]

export const publicRoutes: RouteRecordRaw[] = []
