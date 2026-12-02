<script setup lang="ts">
import { onMounted, reactive, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '@/services/api'
import { useAuthStore } from '@/modules/Authentication/stores/auth'
import { useDashboardStore } from '@/modules/Platform/stores/dashboard'
import { downloadFile } from '@/utils/download'
import DataTable from '@/components/DataTable.vue'
import Modal from '@/components/Modal.vue'
import StatusBadge from '@/components/StatusBadge.vue'

const auth = useAuthStore()
const dash = useDashboardStore()
const route = useRoute()
const table = ref<InstanceType<typeof DataTable>>()

// ---------- filters ----------
const filters = reactive({ status: 'open', priority: '', assigned_to: '', document_type_id: '', tenant_id: '', date_from: '', date_to: '', mine: false })
const params = ref<Record<string, any>>({})
watch(filters, () => {
  params.value = Object.fromEntries(Object.entries(filters).filter(([, v]) => v !== '' && v !== false))
}, { immediate: true, deep: true })

const officers = ref<{ id: number; name: string; senior: boolean }[]>([])
const docTypes = ref<any[]>([])
const orgs = ref<any[]>([])

onMounted(async () => {
  const [o, d, f] = await Promise.all([
    api.get('/admin/compliance/queue/officers'),
    api.get('/admin/compliance/requirements', { params: { per_page: 100 } }),
    auth.can('franchises.view') ? api.get('/admin/franchises', { params: { per_page: 100 } }) : Promise.resolve({ data: { data: [] } }),
  ])
  officers.value = o.data.data; docTypes.value = d.data.data; orgs.value = f.data.data
  if (route.query.case) openCase(Number(route.query.case))
})

const fetcher = async (p: Record<string, any>) => (await api.get('/admin/compliance/queue', { params: p })).data

// ---------- bulk assignment ----------
const selection = ref<number[]>([])
const bulkOfficer = ref<number | ''>('')
const notice = ref('')
const error = ref('')

async function bulkAssign() {
  error.value = ''; notice.value = ''
  try {
    const r = await api.post('/admin/compliance/queue/bulk-assign', { case_ids: selection.value, officer_id: bulkOfficer.value })
    notice.value = r.data.message
    table.value?.clearSelection(); bulkOfficer.value = ''
    refresh()
  } catch (e: any) { error.value = e.response?.data?.message ?? 'Bulk assignment failed.' }
}

function refresh() { table.value?.reload(); dash.load() }

// ---------- case drawer ----------
const c = ref<any | null>(null)
const mode = ref<'' | 'reject' | 'correction' | 'escalate'>('')
const reason = ref('')
const approveNotes = ref('')
const seniorId = ref<number | ''>('')
const assignee = ref<number | ''>('')
const actionError = ref('')
const busy = ref(false)

async function openCase(id: number) {
  mode.value = ''; reason.value = ''; approveNotes.value = ''; actionError.value = ''; seniorId.value = ''; assignee.value = ''
  c.value = (await api.get(`/admin/compliance/queue/${id}`)).data.data
}
const isOpen = () => c.value && ['pending', 'in_review', 'escalated'].includes(c.value.status)

async function act(path: string, body: Record<string, any> = {}) {
  busy.value = true; actionError.value = ''
  try {
    await api.post(`/admin/compliance/queue/${c.value.id}/${path}`, body)
    await openCase(c.value.id)
    refresh()
  } catch (e: any) {
    const errs = e.response?.data?.errors
    actionError.value = errs ? Object.values(errs).flat().join(' ') : (e.response?.data?.message ?? 'Action failed.')
  } finally { busy.value = false }
}

function submitReason() {
  if (reason.value.trim().length < 3) { actionError.value = 'A reason is required.'; return }
  if (mode.value === 'reject') act('reject', { reason: reason.value })
  else if (mode.value === 'correction') act('request-correction', { reason: reason.value })
  else if (mode.value === 'escalate') {
    if (!seniorId.value) { actionError.value = 'Choose a senior officer.'; return }
    act('escalate', { senior_id: seniorId.value, reason: reason.value })
  }
}

// ---------- evidence ----------
const evFile = ref<File | null>(null)
const evSource = ref('')
const evNotes = ref('')
const evBusy = ref(false)
const evError = ref('')

async function uploadEvidence() {
  if (!evFile.value) return
  evBusy.value = true; evError.value = ''
  const fd = new FormData()
  fd.append('file', evFile.value)
  fd.append('source', evSource.value)
  fd.append('notes', evNotes.value)
  fd.append('verification_case_id', String(c.value.id))
  fd.append('compliance_document_id', String(c.value.document.id))
  fd.append('user_id', String(c.value.applicant_id))
  try {
    await api.post('/admin/compliance/evidence', fd)
    evFile.value = null; evSource.value = ''; evNotes.value = ''
    await openCase(c.value.id)
  } catch (e: any) {
    const errs = e.response?.data?.errors
    evError.value = errs ? Object.values(errs).flat().join(' ') : (e.response?.data?.message ?? 'Upload failed.')
  } finally { evBusy.value = false }
}
async function dl(ev: any) {
  try { await downloadFile(`/admin/compliance/evidence/${ev.id}/download`, ev.original_name) } catch (e: any) { evError.value = e.message }
}

const fmt = (d: string) => new Date(d).toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' })
const previewUrl = () => `/api/admin/compliance/documents/${c.value.document.id}/preview`
</script>

<template>
  <div>
    <div class="page-head">
      <div><h1>Verification Queue</h1><p>Review submitted documents, record decisions with evidence, and escalate complex cases.</p></div>
    </div>

    <p v-if="notice" class="notice" role="status">{{ notice }}</p>
    <p v-if="error" class="error-text" role="alert">{{ error }}</p>

    <div class="toolbar">
      <select v-model="filters.status" class="input" aria-label="Status">
        <option value="open">Open cases</option><option value="pending">Pending</option><option value="in_review">In review</option><option value="escalated">Escalated</option>
        <option value="approved">Approved</option><option value="rejected">Rejected</option><option value="correction_requested">Correction requested</option><option value="all">All</option>
      </select>
      <select v-model="filters.priority" class="input" aria-label="Priority"><option value="">Any priority</option><option value="urgent">Urgent</option><option value="high">High</option><option value="normal">Normal</option></select>
      <select v-model="filters.assigned_to" class="input" aria-label="Assigned to"><option value="">Anyone</option><option value="none">Unassigned</option><option v-for="o in officers" :key="o.id" :value="o.id">{{ o.name }}</option></select>
      <select v-model="filters.document_type_id" class="input" aria-label="Document type"><option value="">Any document</option><option v-for="d in docTypes" :key="d.id" :value="d.id">{{ d.name }}</option></select>
      <select v-if="orgs.length" v-model="filters.tenant_id" class="input" aria-label="Organisation"><option value="">Any organisation</option><option v-for="o in orgs" :key="o.id" :value="o.id">{{ o.name }}</option></select>
      <label class="row-gap">From <input v-model="filters.date_from" type="date" class="input" /></label>
      <label class="row-gap">To <input v-model="filters.date_to" type="date" class="input" /></label>
      <label class="row-gap"><input v-model="filters.mine" type="checkbox" /> My cases</label>
    </div>

    <div v-if="selection.length && auth.can('verification.assign')" class="card bulk">
      <strong>{{ selection.length }} selected</strong>
      <select v-model="bulkOfficer" class="input" style="width:auto" aria-label="Assign to officer"><option value="">Assign to…</option><option v-for="o in officers" :key="o.id" :value="o.id">{{ o.name }}</option></select>
      <button class="btn btn-primary btn-sm" :disabled="!bulkOfficer" @click="bulkAssign">Assign selected</button>
      <button class="btn btn-ghost btn-sm" @click="table?.clearSelection()">Clear</button>
    </div>

    <DataTable
      ref="table" :fetcher="fetcher" :params="params" selectable search-placeholder="Search by reference or applicant…" empty-text="No cases match these filters."
      :columns="[{ key: 'reference', label: 'Case' }, { key: 'applicant', label: 'Applicant' }, { key: 'document_type', label: 'Document' }, { key: 'priority', label: 'Priority' }, { key: 'status', label: 'Status' }, { key: 'assigned_to', label: 'Assigned to' }, { key: 'organisation', label: 'Organisation' }, { key: 'created_at', label: 'Submitted' }]"
      @selection="selection = $event"
    >
      <template #cell-priority="{ value }"><StatusBadge :value="value" /></template>
      <template #cell-status="{ value }"><StatusBadge :value="value" /></template>
      <template #cell-assigned_to="{ value }">{{ value ?? 'Unassigned' }}</template>
      <template #cell-created_at="{ value }">{{ new Date(value).toLocaleDateString('en-GB') }}</template>
      <template #actions="{ row }"><button class="btn btn-secondary btn-sm" @click="openCase(row.id)">Review</button></template>
    </DataTable>

    <Modal v-if="c" drawer :title="`${c.reference} · ${c.applicant}`" @close="c = null">
      <div class="stack">
        <dl class="kv">
          <dt>Status</dt><dd><StatusBadge :value="c.status" /> <StatusBadge :value="c.priority" /></dd>
          <dt>Applicant</dt><dd>{{ c.applicant }} · {{ c.applicant_name }}</dd>
          <dt>Document</dt><dd>{{ c.document.type }}</dd>
          <dt>Issued / expires</dt><dd>{{ c.document.issued_at ?? '—' }} / {{ c.document.expires_at ?? '—' }}</dd>
          <dt>Organisation</dt><dd>{{ c.organisation ?? '—' }}</dd>
          <dt>Assigned to</dt><dd>{{ c.assigned_to ?? 'Unassigned' }}</dd>
          <dt v-if="c.decision_reason">Decision note</dt><dd v-if="c.decision_reason">{{ c.decision_reason }}</dd>
        </dl>

        <!-- secure preview -->
        <section>
          <h4>Document preview</h4>
          <template v-if="c.document.has_file">
            <img v-if="c.document.mime?.startsWith('image/')" :src="previewUrl()" alt="Submitted document" class="preview" />
            <iframe v-else :src="previewUrl()" title="Submitted document" class="preview" />
          </template>
          <p v-else class="muted">No file is stored for this document.</p>
        </section>

        <p v-if="actionError" class="error-text" role="alert">{{ actionError }}</p>

        <!-- decisions -->
        <section v-if="isOpen()">
          <h4>Decision</h4>
          <div v-if="auth.can('verification.assign')" class="row-gap" style="margin-bottom: .6rem">
            <select v-model="assignee" class="input" style="width:auto" aria-label="Assign to"><option value="">Assign to…</option><option v-for="o in officers" :key="o.id" :value="o.id">{{ o.name }}</option></select>
            <button class="btn btn-secondary btn-sm" :disabled="!assignee || busy" @click="act('assign', { officer_id: assignee })">Assign</button>
            <select class="input" style="width:auto" aria-label="Priority" :value="c.priority" @change="act('priority', { priority: ($event.target as HTMLSelectElement).value })">
              <option value="normal">Normal</option><option value="high">High</option><option value="urgent">Urgent</option>
            </select>
          </div>

          <div v-if="auth.can('verification.review')">
            <div v-if="!mode" class="stack">
              <textarea v-model="approveNotes" class="input" rows="2" placeholder="Optional note for the audit trail…" aria-label="Approval note" />
              <div class="row-gap">
                <button class="btn btn-success" :disabled="busy" @click="act('approve', { notes: approveNotes || null })">Approve</button>
                <button class="btn btn-danger" :disabled="busy" @click="mode = 'reject'">Reject…</button>
                <button class="btn btn-secondary" :disabled="busy" @click="mode = 'correction'">Request correction…</button>
                <button v-if="auth.can('verification.escalate')" class="btn btn-secondary" :disabled="busy" @click="mode = 'escalate'">Escalate…</button>
              </div>
            </div>
            <div v-else class="stack">
              <div v-if="mode === 'escalate'" class="field">
                <label for="sr">Senior compliance officer</label>
                <select id="sr" v-model="seniorId" class="input"><option value="">Select…</option><option v-for="o in officers.filter((x) => x.senior)" :key="o.id" :value="o.id">{{ o.name }}</option></select>
              </div>
              <div class="field">
                <label for="rs">Reason (required)</label>
                <textarea id="rs" v-model="reason" class="input" rows="3" />
              </div>
              <div class="row-gap">
                <button class="btn btn-primary" :disabled="busy" @click="submitReason">Confirm {{ mode === 'reject' ? 'rejection' : mode === 'correction' ? 'correction request' : 'escalation' }}</button>
                <button class="btn btn-ghost" @click="mode = ''; reason = ''">Back</button>
              </div>
            </div>
          </div>
        </section>

        <!-- evidence -->
        <section>
          <h4>Evidence</h4>
          <ul class="list">
            <li v-for="e in c.evidence" :key="e.id">
              <span><strong>{{ e.reference }}</strong> v{{ e.version }} · {{ e.original_name }}<br /><small class="muted">{{ e.notes }}</small></span>
              <button v-if="auth.can('evidence.download')" class="btn btn-ghost btn-sm" @click="dl(e)">Download</button>
            </li>
            <li v-if="!c.evidence.length" class="muted">No evidence attached yet.</li>
          </ul>
          <div v-if="auth.can('evidence.upload')" class="stack ev">
            <input type="file" accept=".pdf,.jpg,.jpeg,.png,.webp" aria-label="Evidence file" @change="evFile = ($event.target as HTMLInputElement).files?.[0] ?? null" />
            <input v-model="evSource" class="input" placeholder="Source (e.g. Home Office RTW check, DBS update service)" aria-label="Evidence source" />
            <textarea v-model="evNotes" class="input" rows="2" placeholder="What verification was performed?" aria-label="Evidence notes" />
            <p v-if="evError" class="error-text" role="alert">{{ evError }}</p>
            <button class="btn btn-secondary btn-sm" :disabled="!evFile || !evSource || !evNotes || evBusy" @click="uploadEvidence">{{ evBusy ? 'Uploading…' : 'Attach evidence' }}</button>
          </div>
        </section>

        <!-- history -->
        <section>
          <h4>Review history</h4>
          <ul class="list">
            <li v-for="h in c.history" :key="h.id"><span><StatusBadge :value="h.decision" /> {{ h.actor ?? 'System' }}<span v-if="h.reason"> — {{ h.reason }}</span></span><small class="muted">{{ fmt(h.when) }}</small></li>
            <li v-if="!c.history.length" class="muted">No decisions recorded yet.</li>
          </ul>
        </section>
      </div>
    </Modal>
  </div>
</template>

<style scoped>
.notice { background: var(--color-success-soft); color: var(--color-success); padding: 0.5rem 0.8rem; border-radius: 8px; }
.bulk { display: flex; gap: 0.75rem; align-items: center; margin-bottom: 0.9rem; flex-wrap: wrap; }
.preview { width: 100%; min-height: 320px; border: 1px solid var(--color-border); border-radius: 8px; background: var(--color-surface-2); object-fit: contain; }
h4 { margin: 0 0 0.5rem; }
.list { list-style: none; margin: 0; padding: 0; }
.list li { display: flex; justify-content: space-between; gap: 1rem; padding: 0.5rem 0; border-bottom: 1px solid #eaf1fa; align-items: flex-start; }
.ev { margin-top: 0.75rem; padding: 0.75rem; background: var(--color-surface-2); border-radius: 8px; }
.muted { color: var(--color-text-muted); }
</style>
