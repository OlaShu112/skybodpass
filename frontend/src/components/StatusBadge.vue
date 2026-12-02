<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{ value: string | null | undefined }>()

const success = ['verified', 'approved', 'active', 'compliant', 'green', 'eligible', 'login', 'current', 'paid']
const warning = ['pending', 'expiring', 'amber', 'high', 'action_required', 'requires_assessment', 'correction_requested', 'escalated', 'suspended']
const danger = ['rejected', 'expired', 'red', 'urgent', 'non_compliant', 'blocked', 'failed', 'terminated', 'suspended_attempt', 'integrity_failure']
const info = ['in_review', 'info', 'normal', 'inactive_info']

const labels: Record<string, string> = {
  green: 'Compliant', amber: 'Action required', red: 'Non-compliant', grey: 'Not assessed',
  requires_assessment: 'Requires assessment', not_cleared: 'Not cleared', correction_requested: 'Correction requested',
  in_review: 'In review', suspended_attempt: 'Blocked sign-in', failed: 'Failed sign-in',
}

const variant = computed(() => {
  const v = (props.value ?? '').toLowerCase()
  if (success.includes(v)) return 'badge-success'
  if (danger.includes(v)) return 'badge-danger'
  if (warning.includes(v)) return 'badge-warning'
  if (info.includes(v)) return 'badge-info'
  return 'badge-neutral'
})

const label = computed(() => {
  const v = (props.value ?? '').toLowerCase()
  if (!v) return '—'
  return labels[v] ?? v.replace(/_/g, ' ').replace(/^\w/, (c) => c.toUpperCase())
})
</script>

<template>
  <span class="badge" :class="variant">{{ label }}</span>
</template>
