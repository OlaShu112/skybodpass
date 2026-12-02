<script setup lang="ts">
import { computed, reactive, ref, watch } from 'vue'
import { api } from '@/services/api'
import { useAuthStore } from '@/modules/Authentication/stores/auth'
import DataTable from './DataTable.vue'
import Modal from './Modal.vue'
import Icon from './Icon.vue'
import StatusBadge from './StatusBadge.vue'
import TrafficLight from './TrafficLight.vue'
import type { CrudConfig, CrudField, CrudAction } from './crud'

const props = defineProps<{ config: CrudConfig }>()
const auth = useAuthStore()
const table = ref<InstanceType<typeof DataTable>>()

const display = (key: string, v: any): string => {
  if (v === null || v === undefined || v === '') return '—'
  if (typeof v === 'boolean') return v ? 'Yes' : 'No'
  if (Array.isArray(v)) return v.join(', ')
  if (typeof v === 'string' && /^\d{4}-\d\d-\d\dT/.test(v)) return new Date(v).toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' })
  return String(v)
}

const filterValues = reactive<Record<string, string>>({})
const params = computed(() => ({ ...(props.config.defaultParams ?? {}), ...Object.fromEntries(Object.entries(filterValues).filter(([, v]) => v)) }))

const fetcher = async (p: Record<string, any>) => (await api.get(props.config.endpoint, { params: p })).data

const canCreate = computed(() => !props.config.readOnly && !!props.config.fields && auth.can(props.config.permissions?.create))
const canUpdate = computed(() => !props.config.readOnly && !props.config.noEdit && !!props.config.fields && auth.can(props.config.permissions?.update))
const canDelete = computed(() => !props.config.readOnly && auth.can(props.config.permissions?.delete))
const hasRowActions = computed(() => canUpdate.value || canDelete.value || visibleActions().length > 0)
const visibleActions = (row?: any) => (props.config.actions ?? []).filter((a) => auth.can(a.permission) && (!row || !a.show || a.show(row)))

// ---------- form modal ----------
const open = ref(false)
const editing = ref<any | null>(null)
const form = reactive<Record<string, any>>({})
const errors = ref<Record<string, string[]>>({})
const formError = ref('')
const conflicts = ref<any[]>([])
const saving = ref(false)
const optionCache = reactive<Record<string, { value: any; label: string }[]>>({})

const formFields = computed(() => (props.config.fields ?? []).filter((f) => !(f.createOnly && editing.value)))

async function loadOptions(f: CrudField) {
  if (!f.optionsUrl || optionCache[f.key]) return
  const res = await api.get(f.optionsUrl)
  optionCache[f.key] = res.data.data.map((o: any) => ({ value: o[f.optionValue ?? 'id'], label: o[f.optionLabel ?? 'name'] }))
}

async function openForm(row?: any) {
  editing.value = row ?? null
  errors.value = {}; formError.value = ''; conflicts.value = []
  Object.keys(form).forEach((k) => delete form[k])
  for (const f of props.config.fields ?? []) {
    const existing = row?.[f.key]
    form[f.key] = f.type === 'tags' ? (Array.isArray(existing) ? existing.join(', ') : '')
      : f.type === 'checkbox' ? (existing ?? f.default ?? false)
      : (existing ?? f.default ?? '')
  }
  open.value = true
  await Promise.all((props.config.fields ?? []).map(loadOptions))
}

function payload() {
  const out: Record<string, any> = {}
  for (const f of formFields.value) {
    const v = form[f.key]
    if (f.type === 'tags') out[f.key] = String(v).split(/[,\n]/).map((s) => s.trim()).filter(Boolean)
    else if (f.type === 'number') out[f.key] = v === '' || v === null ? null : Number(v)
    else if (v === '' && !f.required) out[f.key] = null
    else out[f.key] = v
  }
  return out
}

async function save() {
  saving.value = true; errors.value = {}; formError.value = ''; conflicts.value = []
  try {
    editing.value
      ? await api.put(`${props.config.endpoint}/${editing.value.id}`, payload())
      : await api.post(props.config.endpoint, payload())
    open.value = false
    table.value?.reload()
  } catch (e: any) {
    const d = e.response?.data
    errors.value = d?.errors ?? {}
    conflicts.value = d?.conflicts ?? []
    formError.value = d?.message ?? 'Unable to save.'
  } finally {
    saving.value = false
  }
}

// ---------- delete + row actions ----------
const confirmRow = ref<any | null>(null)
const confirmAction = ref<{ action: CrudAction; row: any } | null>(null)
const opError = ref('')

async function doDelete() {
  opError.value = ''
  try {
    await api.delete(`${props.config.endpoint}/${confirmRow.value.id}`)
    confirmRow.value = null
    table.value?.reload()
  } catch (e: any) { opError.value = e.response?.data?.message ?? 'Unable to delete.' }
}

async function runAction(action: CrudAction, row: any) {
  opError.value = ''
  try {
    await api.request({ url: action.url(row), method: action.method ?? 'post', data: action.body?.(row) })
    confirmAction.value = null
    table.value?.reload()
  } catch (e: any) { opError.value = e.response?.data?.message ?? 'Action failed.'; confirmAction.value = null }
}
const clickAction = (a: CrudAction, row: any) => (a.confirm ? (confirmAction.value = { action: a, row }) : runAction(a, row))

watch(() => props.config, () => table.value?.reload())
</script>

<template>
  <div>
    <div class="page-head">
      <div>
        <h1>{{ config.title }}</h1>
        <p v-if="config.subtitle">{{ config.subtitle }}</p>
      </div>
      <button v-if="canCreate" class="btn btn-primary" @click="openForm()">
        <Icon name="plus" /> {{ config.createLabel ?? `New ${config.entity}` }}
      </button>
    </div>

    <p v-if="opError" class="error-text" role="alert">{{ opError }}</p>

    <DataTable
      ref="table" :columns="config.columns" :fetcher="fetcher" :params="params"
      :search-placeholder="config.searchPlaceholder ?? `Search ${config.entity}s…`"
      :default-sort="config.defaultSort" :default-dir="config.defaultDir"
    >
      <template v-if="config.filters?.length" #toolbar>
        <select v-for="f in config.filters" :key="f.key" v-model="filterValues[f.key]" class="input" :aria-label="f.label">
          <option value="">{{ f.label }}</option>
          <option v-for="o in f.options" :key="o.value" :value="o.value">{{ o.label }}</option>
        </select>
      </template>

      <template v-for="c in config.columns" :key="c.key" #[`cell-${c.key}`]="{ row, value }">
        <StatusBadge v-if="config.badges?.includes(c.key)" :value="value" />
        <TrafficLight v-else-if="config.traffic?.includes(c.key)" :status="value" />
        <template v-else>{{ display(c.key, value) }}</template>
      </template>

      <template v-if="hasRowActions" #actions="{ row }">
        <span class="row-gap">
          <button v-for="a in visibleActions(row)" :key="a.label" class="btn btn-sm" :class="a.danger ? 'btn-danger' : 'btn-secondary'" @click="clickAction(a, row)">{{ a.label }}</button>
          <button v-if="canUpdate" class="btn btn-ghost btn-sm" :aria-label="`Edit ${config.entity}`" @click="openForm(row)"><Icon name="pencil" :size="16" /></button>
          <button v-if="canDelete" class="btn btn-ghost btn-sm" :aria-label="`Delete ${config.entity}`" @click="confirmRow = row"><Icon name="trash" :size="16" /></button>
        </span>
      </template>
    </DataTable>

    <!-- create / edit -->
    <Modal v-if="open" :title="editing ? `Edit ${config.entity}` : (config.createLabel ?? `New ${config.entity}`)" @close="open = false">
      <form id="crud-form" @submit.prevent="save">
        <div v-for="f in formFields" :key="f.key" class="field">
          <label v-if="f.type !== 'checkbox'" :for="`f-${f.key}`">{{ f.label }}<span v-if="f.required"> *</span></label>

          <select v-if="f.type === 'select'" :id="`f-${f.key}`" v-model="form[f.key]" class="input" :required="f.required">
            <option value="">Select…</option>
            <option v-for="o in f.options ?? optionCache[f.key] ?? []" :key="o.value" :value="o.value">{{ o.label }}</option>
          </select>
          <textarea v-else-if="f.type === 'textarea' || f.type === 'tags'" :id="`f-${f.key}`" v-model="form[f.key]" class="input" rows="3" :required="f.required" />
          <label v-else-if="f.type === 'checkbox'" class="row-gap"><input v-model="form[f.key]" type="checkbox" /> {{ f.label }}</label>
          <input v-else :id="`f-${f.key}`" v-model="form[f.key]" class="input" :type="f.type" :required="f.required" :autocomplete="f.type === 'password' ? 'new-password' : 'off'" />

          <span v-if="f.help" class="tag-note">{{ f.help }}</span>
          <span v-for="m in errors[f.key] ?? []" :key="m" class="error-text">{{ m }}</span>
        </div>

        <p v-if="formError" class="error-text" role="alert">{{ formError }}</p>
        <ul v-if="conflicts.length" class="error-text">
          <li v-for="(c, i) in conflicts" :key="i">{{ c.postcode }} overlaps {{ c.conflicts_with }} in {{ c.territory }}</li>
        </ul>
      </form>
      <template #footer>
        <button class="btn btn-secondary" @click="open = false">Cancel</button>
        <button class="btn btn-primary" form="crud-form" :disabled="saving">{{ saving ? 'Saving…' : 'Save' }}</button>
      </template>
    </Modal>

    <!-- delete confirmation -->
    <Modal v-if="confirmRow" :title="`Delete ${config.entity}`" @close="confirmRow = null">
      <p>Are you sure you want to delete <strong>{{ confirmRow.name ?? confirmRow.person ?? `#${confirmRow.id}` }}</strong>? This is recorded in the audit log.</p>
      <p v-if="opError" class="error-text">{{ opError }}</p>
      <template #footer>
        <button class="btn btn-secondary" @click="confirmRow = null">Cancel</button>
        <button class="btn btn-danger" @click="doDelete">Delete</button>
      </template>
    </Modal>

    <Modal v-if="confirmAction" :title="confirmAction.action.label" @close="confirmAction = null">
      <p>{{ confirmAction.action.confirm }}</p>
      <template #footer>
        <button class="btn btn-secondary" @click="confirmAction = null">Cancel</button>
        <button class="btn" :class="confirmAction.action.danger ? 'btn-danger' : 'btn-primary'" @click="runAction(confirmAction.action, confirmAction.row)">Confirm</button>
      </template>
    </Modal>
  </div>
</template>
