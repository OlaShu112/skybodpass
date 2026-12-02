<script setup lang="ts">
import { reactive, ref, watch } from 'vue'
import { api } from '@/services/api'
import { useAuthStore } from '@/modules/Authentication/stores/auth'
import { downloadFile } from '@/utils/download'
import DataTable from '@/components/DataTable.vue'
import Modal from '@/components/Modal.vue'
import Icon from '@/components/Icon.vue'

const auth = useAuthStore()
const table = ref<InstanceType<typeof DataTable>>()
const allVersions = ref(false)
const params = ref<Record<string, any>>({})
watch(allVersions, (v) => { params.value = v ? { all_versions: 1 } : {} })

const fetcher = async (p: Record<string, any>) => (await api.get('/admin/compliance/evidence', { params: p })).data
const error = ref('')
const size = (b: number) => (b > 1048576 ? `${(b / 1048576).toFixed(1)} MB` : `${Math.max(1, Math.round(b / 1024))} KB`)
const fmt = (d: string) => new Date(d).toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' })

// ---------- upload / new version ----------
const modal = ref<'new' | 'version' | null>(null)
const target = ref<any | null>(null)
const form = reactive({ source: '', notes: '', retention_until: '' })
const file = ref<File | null>(null)
const formError = ref('')
const saving = ref(false)

function openNew() { modal.value = 'new'; target.value = null; reset() }
function openVersion(row: any) { modal.value = 'version'; target.value = row; reset(); form.source = row.source ?? '' }
function reset() { form.source = ''; form.notes = ''; form.retention_until = ''; file.value = null; formError.value = '' }

async function submit() {
  if (!file.value) return
  saving.value = true; formError.value = ''
  const fd = new FormData()
  fd.append('file', file.value)
  fd.append('source', form.source)
  fd.append('notes', form.notes)
  if (form.retention_until && modal.value === 'new') fd.append('retention_until', form.retention_until)
  try {
    if (modal.value === 'version') await api.post(`/admin/compliance/evidence/${target.value.id}/versions`, fd)
    else await api.post('/admin/compliance/evidence', fd)
    modal.value = null
    detail.value = null
    table.value?.reload()
  } catch (e: any) {
    const errs = e.response?.data?.errors
    formError.value = errs ? Object.values(errs).flat().join(' ') : (e.response?.data?.message ?? 'Upload failed.')
  } finally { saving.value = false }
}

// ---------- detail ----------
const detail = ref<any | null>(null)
async function openDetail(row: any) {
  error.value = ''
  try { detail.value = (await api.get(`/admin/compliance/evidence/${row.id}`)).data.data } catch (e: any) { error.value = e.response?.data?.message ?? 'Unable to load.' }
}
async function download(id: number, name: string) {
  error.value = ''
  try { await downloadFile(`/admin/compliance/evidence/${id}/download`, name) } catch (e: any) { error.value = e.message }
}

// ---------- delete ----------
const toDelete = ref<any | null>(null)
async function remove() {
  try { await api.delete(`/admin/compliance/evidence/${toDelete.value.id}`); toDelete.value = null; detail.value = null; table.value?.reload() }
  catch (e: any) { error.value = e.response?.data?.message ?? 'Unable to remove.'; toDelete.value = null }
}
</script>

<template>
  <div>
    <div class="page-head">
      <div><h1>Evidence Management</h1><p>Every verification decision has a traceable, versioned evidence record. Evidence is never overwritten: corrections create a new version.</p></div>
      <button v-if="auth.can('evidence.upload')" class="btn btn-primary" @click="openNew"><Icon name="upload" /> Upload evidence</button>
    </div>
    <p v-if="error" class="error-text" role="alert">{{ error }}</p>

    <DataTable
      ref="table" :fetcher="fetcher" :params="params" search-placeholder="Search by reference, file or source…"
      :columns="[{ key: 'label', label: 'Reference' }, { key: 'original_name', label: 'File' }, { key: 'subject', label: 'Linked to' }, { key: 'source', label: 'Source' }, { key: 'uploaded_by', label: 'Uploaded by' }, { key: 'created_at', label: 'Uploaded' }]"
    >
      <template #toolbar><label class="row-gap"><input v-model="allVersions" type="checkbox" /> Show all versions</label></template>
      <template #cell-label="{ row }"><strong>{{ row.label }}</strong> <span v-if="!row.is_current" class="badge badge-neutral">Superseded</span></template>
      <template #cell-created_at="{ value }">{{ fmt(value) }}</template>
      <template #actions="{ row }">
        <span class="row-gap">
          <button class="btn btn-secondary btn-sm" @click="openDetail(row)">Details</button>
          <button v-if="auth.can('evidence.download')" class="btn btn-ghost btn-sm" aria-label="Download" @click="download(row.id, row.original_name)"><Icon name="download" :size="16" /></button>
        </span>
      </template>
    </DataTable>

    <!-- upload / new version -->
    <Modal v-if="modal" :title="modal === 'new' ? 'Upload evidence' : `New version of ${target.reference}`" @close="modal = null">
      <p v-if="modal === 'version'" class="tag-note">The current file is kept as version {{ target.version }}. This creates version {{ target.version + 1 }}.</p>
      <div class="field"><label for="ef">File (PDF, JPG, PNG or WebP, max 10 MB) *</label><input id="ef" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp" @change="file = ($event.target as HTMLInputElement).files?.[0] ?? null" /></div>
      <div class="field"><label for="es">Source *</label><input id="es" v-model="form.source" class="input" placeholder="Where did this evidence come from?" /></div>
      <div class="field"><label for="en">Verification performed *</label><textarea id="en" v-model="form.notes" class="input" rows="3" placeholder="Explain the check that was carried out." /></div>
      <div v-if="modal === 'new'" class="field"><label for="er">Retain until (optional)</label><input id="er" v-model="form.retention_until" type="date" class="input" /></div>
      <p v-if="formError" class="error-text" role="alert">{{ formError }}</p>
      <template #footer>
        <button class="btn btn-secondary" @click="modal = null">Cancel</button>
        <button class="btn btn-primary" :disabled="!file || !form.source || !form.notes || saving" @click="submit">{{ saving ? 'Uploading…' : 'Save evidence' }}</button>
      </template>
    </Modal>

    <!-- details -->
    <Modal v-if="detail" drawer :title="detail.label" @close="detail = null">
      <div class="stack">
        <dl class="kv">
          <dt>File</dt><dd>{{ detail.original_name }} · {{ size(detail.size) }}</dd>
          <dt>Source</dt><dd>{{ detail.source }}</dd>
          <dt>Notes</dt><dd>{{ detail.notes }}</dd>
          <dt>Linked to</dt><dd>{{ detail.subject ?? '—' }}</dd>
          <dt>Uploaded by</dt><dd>{{ detail.uploaded_by }} · {{ fmt(detail.created_at) }}</dd>
          <dt>Retention</dt><dd>{{ detail.retention_until ?? 'Not set' }}</dd>
          <dt>SHA-256</dt><dd><code class="hash">{{ detail.checksum }}</code></dd>
        </dl>
        <div class="row-gap">
          <button v-if="auth.can('evidence.download')" class="btn btn-primary btn-sm" @click="download(detail.id, detail.original_name)"><Icon name="download" :size="16" /> Download (verifies integrity)</button>
          <button v-if="auth.can('evidence.upload') && detail.is_current" class="btn btn-secondary btn-sm" @click="openVersion(detail)">Add new version</button>
          <button v-if="auth.can('evidence.delete')" class="btn btn-danger btn-sm" @click="toDelete = detail">Remove</button>
        </div>
        <section>
          <h4>Versions</h4>
          <ul class="list"><li v-for="v in detail.versions" :key="v.id"><span>v{{ v.version }} <span v-if="v.is_current" class="badge badge-success">Current</span> · {{ v.original_name }}</span><small class="muted">{{ fmt(v.created_at) }}</small></li></ul>
        </section>
        <section>
          <h4>Access history</h4>
          <ul class="list">
            <li v-for="(a, i) in detail.access_history" :key="i"><span>{{ a.user ?? 'Unknown' }} · {{ a.action.replace('_', ' ') }}</span><small class="muted">{{ fmt(a.when) }}</small></li>
            <li v-if="!detail.access_history.length" class="muted">No access recorded.</li>
          </ul>
        </section>
      </div>
    </Modal>

    <Modal v-if="toDelete" title="Remove evidence" @close="toDelete = null">
      <p>Remove <strong>{{ toDelete.label }}</strong>? Evidence under retention cannot be removed. This is recorded in the audit log.</p>
      <template #footer>
        <button class="btn btn-secondary" @click="toDelete = null">Cancel</button>
        <button class="btn btn-danger" @click="remove">Remove</button>
      </template>
    </Modal>
  </div>
</template>

<style scoped>
.muted { color: var(--color-text-muted); }
h4 { margin: 0 0 0.5rem; }
.list { list-style: none; margin: 0; padding: 0; }
.list li { display: flex; justify-content: space-between; gap: 1rem; padding: 0.5rem 0; border-bottom: 1px solid #eaf1fa; }
.hash { font-size: 0.72rem; word-break: break-all; }
</style>
