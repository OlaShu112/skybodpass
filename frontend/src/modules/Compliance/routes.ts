import type { RouteRecordRaw } from 'vue-router'
import CrudView from '@/components/CrudView.vue'
import type { CrudConfig } from '@/components/crud'

const categories = ['identity', 'right_to_work', 'dbs', 'qualification', 'training', 'reference', 'other'].map((v) => ({ value: v, label: v.replace(/_/g, ' ').replace(/^\w/, (c) => c.toUpperCase()) }))

const requirements: CrudConfig = {
  title: 'Compliance Requirements',
  subtitle: 'What every carer or provider must provide. Mandatory + critical requirements turn the traffic light red when missing or expired.',
  entity: 'requirement',
  endpoint: '/admin/compliance/requirements',
  defaultSort: 'name', defaultDir: 'asc',
  columns: [
    { key: 'name', label: 'Requirement', sortable: true }, { key: 'category', label: 'Category', sortable: true }, { key: 'applies_to', label: 'Applies to', sortable: true },
    { key: 'is_mandatory', label: 'Mandatory' }, { key: 'is_critical', label: 'Critical' }, { key: 'validity_months', label: 'Valid (months)' }, { key: 'is_active', label: 'Active' },
  ],
  permissions: { create: 'compliance.manage', update: 'compliance.manage', delete: 'compliance.manage' },
  fields: [
    { key: 'name', label: 'Name', type: 'text', required: true },
    { key: 'category', label: 'Category', type: 'select', options: categories, required: true, default: 'other' },
    { key: 'applies_to', label: 'Applies to', type: 'select', options: [{ value: 'worker', label: 'Carers / workers' }, { value: 'provider', label: 'Providers' }], required: true, default: 'worker' },
    { key: 'is_mandatory', label: 'Mandatory', type: 'checkbox', default: true },
    { key: 'is_critical', label: 'Critical (placement blocked when missing or expired)', type: 'checkbox', default: true },
    { key: 'validity_months', label: 'Validity (months)', type: 'number', help: 'Leave blank if the document does not expire.' },
    { key: 'expiry_warning_days', label: 'Warn before expiry (days)', type: 'number', default: 30 },
    { key: 'is_active', label: 'Active', type: 'checkbox', default: true },
  ],
}

const overrides: CrudConfig = {
  title: 'Compliance Overrides',
  subtitle: 'Time-limited exceptions that treat a requirement as satisfied. Every override needs a reason and an end date, and is audited.',
  entity: 'override',
  endpoint: '/admin/compliance/overrides',
  noEdit: true,
  columns: [{ key: 'person', label: 'Person' }, { key: 'requirement', label: 'Requirement' }, { key: 'reason', label: 'Reason' }, { key: 'approved_by', label: 'Approved by' }, { key: 'expires_at', label: 'Expires' }],
  permissions: { create: 'compliance.override', delete: 'compliance.override' },
  createLabel: 'New override',
  fields: [
    { key: 'user_id', label: 'Carer / provider', type: 'select', required: true, optionsUrl: '/admin/users?type=worker,provider&per_page=100', help: 'Showing the first 100; refine in Users if needed.' },
    { key: 'document_type_id', label: 'Requirement', type: 'select', required: true, optionsUrl: '/admin/compliance/requirements?per_page=100' },
    { key: 'reason', label: 'Reason (min. 10 characters)', type: 'textarea', required: true },
    { key: 'expires_at', label: 'Override ends on', type: 'date', required: true },
  ],
}

const read = (c: Omit<CrudConfig, 'entity' | 'readOnly'>): { config: CrudConfig } => ({ config: { entity: 'record', readOnly: true, ...c } })

export const appRoutes: RouteRecordRaw[] = [
  { path: '/compliance', component: () => import('./views/ComplianceOverviewView.vue'), meta: { title: 'Compliance Overview', permission: 'compliance.view' } },
  { path: '/compliance/verification-queue', component: () => import('./views/VerificationQueueView.vue'), meta: { title: 'Verification Queue', permission: 'verification.view' } },
  { path: '/compliance/passports', component: () => import('./views/PassportsView.vue'), meta: { title: 'Compliance Passports', permission: 'compliance.view' } },
  { path: '/compliance/evidence', component: () => import('./views/EvidenceView.vue'), meta: { title: 'Evidence Management', permission: 'evidence.view' } },
  { path: '/compliance/requirements', component: CrudView, props: { config: requirements }, meta: { title: 'Compliance Requirements', permission: 'compliance.view' } },
  { path: '/compliance/overrides', component: CrudView, props: { config: overrides }, meta: { title: 'Compliance Overrides', permission: 'compliance.view' } },
  {
    path: '/compliance/expiring', component: CrudView, meta: { title: 'Expiring Documents', permission: 'compliance.view' },
    props: read({
      title: 'Expiring Documents', subtitle: 'Verified documents that are expired or expire within 60 days.', endpoint: '/admin/compliance/expiring',
      columns: [{ key: 'person', label: 'Person' }, { key: 'document', label: 'Document' }, { key: 'expires_at', label: 'Expires' }, { key: 'days_left', label: 'Days left' }, { key: 'state', label: 'State' }], badges: ['state'],
    }),
  },
  {
    path: '/compliance/history', component: CrudView, meta: { title: 'Compliance History', permission: 'compliance.view' },
    props: read({
      title: 'Compliance History', subtitle: 'Every verification decision, newest first.', endpoint: '/admin/compliance/history', searchPlaceholder: 'Search by case reference…',
      columns: [{ key: 'when', label: 'When' }, { key: 'case', label: 'Case' }, { key: 'decision', label: 'Decision' }, { key: 'reason', label: 'Reason' }, { key: 'officer', label: 'Officer' }], badges: ['decision'],
    }),
  },
]

export const publicRoutes: RouteRecordRaw[] = []
