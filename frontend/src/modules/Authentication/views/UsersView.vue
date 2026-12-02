<script setup lang="ts">
import { computed } from 'vue'
import CrudView from '@/components/CrudView.vue'
import type { CrudConfig } from '@/components/crud'

const props = defineProps<{ title: string; subtitle?: string; type?: string; status?: string }>()

const typeOptions = [
  { value: 'worker', label: 'Carer / worker' },
  { value: 'provider', label: 'Provider' },
  { value: 'staff', label: 'Staff' },
  { value: 'administrator', label: 'Administrator' },
  { value: 'referral_partner', label: 'Referral partner' },
]

const config = computed<CrudConfig>(() => ({
  title: props.title,
  subtitle: props.subtitle,
  entity: 'user',
  endpoint: '/admin/users',
  defaultParams: { ...(props.type ? { type: props.type } : {}), ...(props.status ? { status: props.status } : {}) },
  defaultSort: 'created_at',
  searchPlaceholder: 'Search by name or email…',
  columns: [
    { key: 'name', label: 'Name', sortable: true },
    { key: 'email', label: 'Email', sortable: true },
    ...(props.type ? [] : [{ key: 'type', label: 'Type', sortable: true }]),
    { key: 'status', label: 'Status', sortable: true },
    { key: 'compliance_status', label: 'Compliance', sortable: true },
    { key: 'roles', label: 'Roles' },
    { key: 'last_login_at', label: 'Last sign-in', sortable: true },
  ],
  badges: ['status', 'type'],
  traffic: ['compliance_status'],
  permissions: { create: 'users.create', update: 'users.update', delete: 'users.delete' },
  filters: props.type || props.status ? [] : [
    { key: 'type', label: 'All types', options: typeOptions.map((o) => ({ value: o.value, label: o.label })) },
    { key: 'status', label: 'All statuses', options: [{ value: 'active', label: 'Active' }, { value: 'suspended', label: 'Suspended' }, { value: 'terminated', label: 'Terminated' }] },
  ],
  fields: [
    { key: 'name', label: 'Full name', type: 'text', required: true },
    { key: 'email', label: 'Email', type: 'email', required: true },
    { key: 'phone', label: 'Phone', type: 'text' },
    { key: 'type', label: 'Account type', type: 'select', options: typeOptions, required: true, default: props.type ?? 'staff' },
    { key: 'status', label: 'Status', type: 'select', options: [{ value: 'active', label: 'Active' }, { value: 'suspended', label: 'Suspended' }], default: 'active' },
    { key: 'password', label: 'Password', type: 'password', help: 'Minimum 10 characters. Leave blank when editing to keep the current password.' },
  ],
  actions: [
    { label: 'Suspend', url: (r) => `/admin/users/${r.id}/suspend`, show: (r) => r.status === 'active', permission: 'users.suspend', danger: true, confirm: 'Suspend this account? The user is signed out immediately and cannot sign in until reactivated.' },
    { label: 'Reactivate', url: (r) => `/admin/users/${r.id}/reactivate`, show: (r) => r.status !== 'active', permission: 'users.suspend' },
  ],
}))
</script>

<template>
  <CrudView :key="`${type}-${status}`" :config="config" />
</template>
