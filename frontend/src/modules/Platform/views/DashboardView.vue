<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useDashboardStore } from '../stores/dashboard'
import { useUiStore } from '../stores/ui'
import Icon from '@/components/Icon.vue'
import StatusBadge from '@/components/StatusBadge.vue'

const store = useDashboardStore()
const ui = useUiStore()
const customise = ref(false)

onMounted(() => store.load())

const stat = (k: string) => store.data?.stats[k] ?? 0
const n = (v: number) => v.toLocaleString('en-GB')

const cards = computed(() => [
  { label: 'Registered carers', value: n(stat('registered_carers')), tone: 'blue' },
  { label: 'Active providers', value: n(stat('active_providers')), tone: 'blue' },
  { label: 'Pending verification', value: n(stat('pending_verification')), tone: 'amber' },
  { label: 'Active franchises', value: n(stat('active_franchises')), tone: 'blue' },
  { label: 'Registered businesses', value: n(stat('registered_businesses')), tone: 'blue' },
  { label: 'Expiring documents', value: n(stat('expiring_documents')), tone: 'red' },
  { label: 'Active placements', value: n(stat('active_placements')), tone: 'blue' },
  { label: 'Compliance rate', value: `${stat('compliance_rate')}%`, tone: 'green' },
])

// Donut: stroke-dasharray segments around a circle of circumference 100 (r = 15.9155)
const segments = computed(() => {
  const c = store.data?.compliance_status
  if (!c || !c.total) return []
  const parts = [
    { label: 'Compliant', value: c.compliant, color: '#16a34a' },
    { label: 'Action required', value: c.action_required, color: '#f59e0b' },
    { label: 'Non-compliant', value: c.non_compliant, color: '#dc2626' },
    { label: 'Not assessed', value: c.not_assessed, color: '#94a3b8' },
  ]
  let offset = 25 // start at 12 o'clock
  return parts.map((p) => {
    const pct = (p.value / c.total) * 100
    const seg = { ...p, pct, dash: `${pct} ${100 - pct}`, offset }
    offset -= pct
    return seg
  })
})

const maxActivity = computed(() => Math.max(1, ...(store.data?.verification_activity ?? []).map((a) => a.count)))

const widgetList = [
  { key: 'stats', label: 'Key figures' },
  { key: 'compliance', label: 'Compliance status' },
  { key: 'activity', label: 'Verification activity' },
  { key: 'queue', label: 'Verification queue' },
]
</script>

<template>
  <div>
    <div class="page-head">
      <div>
        <h1>Platform Overview</h1>
        <p>Healthcare workforce, verification and business management</p>
      </div>
      <div class="row-gap">
        <button class="btn btn-secondary" @click="store.load()">Refresh</button>
        <button class="btn btn-secondary" :aria-expanded="customise" @click="customise = !customise"><Icon name="settings" :size="16" /> Customise</button>
      </div>
    </div>

    <div v-if="customise" class="card customise">
      <strong>Show on dashboard</strong>
      <label v-for="w in widgetList" :key="w.key" class="row-gap"><input type="checkbox" :checked="ui.widgets[w.key]" @change="ui.toggleWidget(w.key)" /> {{ w.label }}</label>
    </div>

    <p v-if="store.error" class="error-text" role="alert">{{ store.error }}</p>

    <section v-if="ui.widgets.stats" class="stats">
      <div v-for="c in cards" :key="c.label" class="card stat">
        <div class="label">{{ c.label }}</div>
        <div class="value" :class="c.tone">{{ store.data ? c.value : '—' }}</div>
      </div>
    </section>

    <section v-if="ui.widgets.compliance || ui.widgets.activity" class="charts">
      <div v-if="ui.widgets.compliance" class="card">
        <h3>Compliance status</h3>
        <div class="donut-row">
          <div class="donut">
            <svg viewBox="0 0 42 42" role="img" :aria-label="`Compliance status of ${store.data?.compliance_status.total ?? 0} carers`">
              <circle cx="21" cy="21" r="15.9155" fill="none" stroke="#e8edf5" stroke-width="6" />
              <circle
                v-for="s in segments" :key="s.label" cx="21" cy="21" r="15.9155" fill="none" :stroke="s.color" stroke-width="6"
                :stroke-dasharray="s.dash" :stroke-dashoffset="s.offset"
              />
            </svg>
            <div class="donut-centre"><strong>{{ n(store.data?.compliance_status.total ?? 0) }}</strong><span>Carers</span></div>
          </div>
          <ul class="legend">
            <li><span class="sw" style="background:#16a34a" /> Compliant <b>{{ n(store.data?.compliance_status.compliant ?? 0) }}</b></li>
            <li><span class="sw" style="background:#f59e0b" /> Action required <b>{{ n(store.data?.compliance_status.action_required ?? 0) }}</b></li>
            <li><span class="sw" style="background:#dc2626" /> Non-compliant <b>{{ n(store.data?.compliance_status.non_compliant ?? 0) }}</b></li>
            <li><span class="sw" style="background:#94a3b8" /> Not assessed <b>{{ n(store.data?.compliance_status.not_assessed ?? 0) }}</b></li>
          </ul>
        </div>
      </div>

      <div v-if="ui.widgets.activity" class="card">
        <h3>Verification activity <span class="muted small">last 10 days</span></h3>
        <div class="bars" role="img" aria-label="Verification decisions per day">
          <div v-for="(a, i) in store.data?.verification_activity ?? []" :key="a.date" class="bar-col" :title="`${a.label}: ${a.count} decisions`">
            <div class="bar" :class="{ last: i === (store.data?.verification_activity.length ?? 0) - 1 }" :style="{ height: `${(a.count / maxActivity) * 100}%` }" />
            <span class="bar-label">{{ a.label.slice(0, 2) }}</span>
          </div>
        </div>
      </div>
    </section>

    <section v-if="ui.widgets.queue" class="card">
      <div class="row-gap" style="justify-content: space-between">
        <h3>Verification Queue</h3>
        <RouterLink to="/admin/compliance/verification-queue">View all requests</RouterLink>
      </div>
      <div class="table-wrap">
        <table class="dt">
          <thead><tr><th>Applicant</th><th>Document</th><th>Priority</th><th>Status</th><th>Action</th></tr></thead>
          <tbody>
            <tr v-if="!store.data?.verification_queue.length"><td colspan="5" class="empty">No cases are waiting for review.</td></tr>
            <tr v-for="q in store.data?.verification_queue ?? []" :key="q.id">
              <td>{{ q.applicant }}</td><td>{{ q.document }}</td>
              <td><StatusBadge :value="q.priority" /></td><td><StatusBadge :value="q.status" /></td>
              <td><RouterLink :to="{ path: '/admin/compliance/verification-queue', query: { case: q.id } }">Review</RouterLink></td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</template>

<style scoped>
.customise { display: flex; gap: 1.25rem; flex-wrap: wrap; align-items: center; margin-bottom: 1rem; }
.stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; margin-bottom: 1rem; }
.stat .label { color: var(--color-text-muted); font-size: 0.9rem; }
.stat .value { font-size: 2.1rem; font-weight: 700; margin-top: 0.2rem; }
.value.blue { color: var(--color-primary); }
.value.amber { color: var(--color-warning); }
.value.red { color: var(--color-danger); }
.value.green { color: var(--color-success); }
.charts { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 1rem; margin-bottom: 1rem; }
.donut-row { display: flex; gap: 1.5rem; align-items: center; flex-wrap: wrap; }
.donut { position: relative; width: 170px; height: 170px; }
.donut svg { width: 100%; height: 100%; }
.donut-centre { position: absolute; inset: 0; display: grid; place-content: center; text-align: center; }
.donut-centre strong { font-size: 1.5rem; color: var(--color-navy); }
.donut-centre span { font-size: 0.8rem; color: var(--color-text-muted); }
.legend { list-style: none; margin: 0; padding: 0; flex: 1; min-width: 180px; }
.legend li { display: flex; align-items: center; gap: 0.5rem; padding: 0.35rem 0; }
.legend b { margin-left: auto; }
.sw { width: 11px; height: 11px; border-radius: 50%; }
.bars { display: flex; align-items: flex-end; gap: 0.5rem; height: 170px; padding-top: 0.5rem; }
.bar-col { flex: 1; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; gap: 0.3rem; }
.bar { width: 100%; background: var(--color-secondary); border-radius: 5px 5px 0 0; min-height: 3px; }
.bar.last { background: var(--color-primary); }
.bar-label { font-size: 0.72rem; color: var(--color-text-muted); }
.small { font-size: 0.8rem; font-weight: 400; }
.muted { color: var(--color-text-muted); }
h3 { font-size: 1.05rem; }
</style>
