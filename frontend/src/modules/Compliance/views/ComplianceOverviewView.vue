<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '@/services/api'
import TrafficLight from '@/components/TrafficLight.vue'

const data = ref<Record<string, number> | null>(null)
const error = ref('')
onMounted(async () => {
  try { data.value = (await api.get('/admin/compliance/overview')).data.data } catch (e: any) { error.value = e.response?.data?.message ?? 'Unable to load.' }
})

const lights = [
  { key: 'green', title: 'Compliant', text: 'All mandatory requirements are satisfied and verified. Eligible for placement, subject to other booking requirements.' },
  { key: 'amber', title: 'Action required', text: 'Documents approaching expiry, incomplete checks or outstanding non-critical requirements. Eligibility depends on what is outstanding.' },
  { key: 'red', title: 'Non-compliant', text: 'Expired mandatory documents, failed checks or unmet critical requirements. Placement is blocked.' },
  { key: 'grey', title: 'Not assessed', text: 'New registration or assessment not completed. Not yet cleared for placement.' },
]
</script>

<template>
  <div>
    <div class="page-head"><div><h1>Compliance Overview</h1><p>Traffic-light status across every carer and provider.</p></div></div>
    <p v-if="error" class="error-text" role="alert">{{ error }}</p>
    <div class="grid">
      <RouterLink v-for="l in lights" :key="l.key" :to="{ path: '/admin/compliance/passports', query: { compliance_status: l.key } }" class="card light">
        <TrafficLight :status="l.key" />
        <div class="num">{{ data ? data[l.key] : '—' }}</div>
        <p>{{ l.text }}</p>
      </RouterLink>
    </div>
    <div class="card" style="margin-top: 1rem">
      <strong>{{ data?.expiring_30_days ?? '—' }}</strong> verified documents expire within 30 days.
      <RouterLink to="/admin/compliance/expiring">View expiring documents</RouterLink>
    </div>
  </div>
</template>

<style scoped>
.grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; }
.light { text-decoration: none; color: inherit; }
.light:hover { border-color: var(--color-primary); }
.num { font-size: 2.3rem; font-weight: 700; color: var(--color-navy); margin: 0.4rem 0; }
.light p { margin: 0; color: var(--color-text-muted); font-size: 0.88rem; }
</style>
