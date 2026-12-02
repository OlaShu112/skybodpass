<script setup lang="ts">
import { reactive, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '@/services/api'
import DataTable from '@/components/DataTable.vue'
import Modal from '@/components/Modal.vue'
import TrafficLight from '@/components/TrafficLight.vue'
import StatusBadge from '@/components/StatusBadge.vue'

const route = useRoute()
const filters = reactive({ compliance_status: (route.query.compliance_status as string) ?? '', type: '' })
const params = ref<Record<string, any>>({})
watch(filters, () => { params.value = Object.fromEntries(Object.entries(filters).filter(([, v]) => v)) }, { immediate: true })

const fetcher = async (p: Record<string, any>) => (await api.get('/admin/compliance/passports', { params: p })).data

const passport = ref<any | null>(null)
const loadError = ref('')
async function view(row: any) {
  loadError.value = ''
  try { passport.value = (await api.get(`/admin/compliance/passports/${row.id}`)).data.data } catch (e: any) { loadError.value = e.response?.data?.message ?? 'Unable to load the passport.' }
}

const stateLabel: Record<string, [string, string]> = {
  verified: ['Verified', 'badge-success'], expiring: ['Expiring soon', 'badge-warning'], pending: ['Pending review', 'badge-warning'],
  expired: ['Expired', 'badge-danger'], rejected: ['Rejected', 'badge-danger'], missing: ['Missing', 'badge-neutral'],
}
const eligibility: Record<string, string> = { eligible: 'Eligible for placement', requires_assessment: 'Requires assessment', blocked: 'Placement blocked', not_cleared: 'Not yet cleared for placement' }
const barColour = (s: string) => ({ green: '#16a34a', amber: '#f59e0b', red: '#dc2626', grey: '#94a3b8' } as Record<string, string>)[s]
</script>

<template>
  <div>
    <div class="page-head"><div><h1>Compliance Passports</h1><p>Each carer's and provider's compliance record, with traffic-light status and placement eligibility.</p></div></div>
    <p v-if="loadError" class="error-text" role="alert">{{ loadError }}</p>

    <DataTable
      :fetcher="fetcher" :params="params" default-sort="compliance_score" default-dir="asc" search-placeholder="Search by name or email…"
      :columns="[{ key: 'ref', label: 'Reference' }, { key: 'name', label: 'Name', sortable: true }, { key: 'compliance_status', label: 'Status', sortable: true }, { key: 'compliance_score', label: 'Score', sortable: true }, { key: 'eligibility', label: 'Placement eligibility' }]"
    >
      <template #toolbar>
        <select v-model="filters.compliance_status" class="input" aria-label="Filter by status">
          <option value="">All statuses</option><option value="green">Compliant</option><option value="amber">Action required</option><option value="red">Non-compliant</option><option value="grey">Not assessed</option>
        </select>
        <select v-model="filters.type" class="input" aria-label="Filter by type"><option value="">Carers and providers</option><option value="worker">Carers</option><option value="provider">Providers</option></select>
      </template>
      <template #cell-compliance_status="{ value }"><TrafficLight :status="value" /></template>
      <template #cell-compliance_score="{ value }">{{ value }}%</template>
      <template #cell-eligibility="{ value }">{{ eligibility[value] ?? value }}</template>
      <template #actions="{ row }"><button class="btn btn-secondary btn-sm" @click="view(row)">View passport</button></template>
    </DataTable>

    <Modal v-if="passport" :title="`Compliance passport · ${passport.ref}`" @close="passport = null">
      <div class="head">
        <div><h2>{{ passport.ref }}</h2><span class="muted">{{ passport.name }}</span></div>
        <TrafficLight :status="passport.status" />
      </div>
      <div class="score">
        <strong :style="{ color: barColour(passport.status) }">{{ passport.score }}%</strong>
        <div class="bar-wrap"><span class="muted">Compliance score</span><div class="bar"><div :style="{ width: passport.score + '%', background: barColour(passport.status) }" /></div></div>
      </div>
      <ul class="items">
        <li v-for="it in passport.items" :key="it.document_type_id">
          <span>{{ it.name }} <small v-if="it.critical" class="muted">· critical</small> <small v-if="it.overridden" class="muted">· override active</small></span>
          <span class="badge" :class="stateLabel[it.state]?.[1]">{{ stateLabel[it.state]?.[0] ?? it.state }}</span>
        </li>
        <li v-if="!passport.items.length" class="muted">No mandatory requirements are configured for this account type.</li>
      </ul>
      <div class="elig"><span class="muted">Placement eligibility</span><strong>{{ eligibility[passport.eligibility] }}</strong></div>
    </Modal>
  </div>
</template>

<style scoped>
.muted { color: var(--color-text-muted); }
.head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
h2 { margin: 0; }
.score { display: flex; gap: 1rem; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid var(--color-border); }
.score strong { font-size: 2.4rem; }
.bar-wrap { flex: 1; }
.bar { height: 10px; background: var(--color-neutral-soft); border-radius: 999px; overflow: hidden; margin-top: 0.3rem; }
.bar div { height: 100%; border-radius: 999px; }
.items { list-style: none; margin: 0; padding: 0; }
.items li { display: flex; justify-content: space-between; align-items: center; padding: 0.7rem 0; border-bottom: 1px solid #eaf1fa; }
.elig { display: flex; justify-content: space-between; padding-top: 1rem; }
</style>
