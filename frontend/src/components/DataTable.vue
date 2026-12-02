<script setup lang="ts">
import { ref, watch, onMounted, onBeforeUnmount } from 'vue'
import Icon from './Icon.vue'

export interface Column { key: string; label: string; sortable?: boolean; width?: string }
interface Meta { current_page: number; last_page: number; per_page: number; total: number }

const props = withDefaults(defineProps<{
  columns: Column[]
  fetcher: (params: Record<string, any>) => Promise<{ data: any[]; meta: Meta }>
  params?: Record<string, any>
  selectable?: boolean
  search?: boolean
  searchPlaceholder?: string
  defaultSort?: string
  defaultDir?: 'asc' | 'desc'
  rowKey?: string
  emptyText?: string
}>(), {
  params: () => ({}), selectable: false, search: true, searchPlaceholder: 'Search…', defaultSort: '', defaultDir: 'desc',
  rowKey: 'id', emptyText: 'Nothing to show.',
})

const emit = defineEmits<{ (e: 'selection', ids: any[]): void; (e: 'loaded', rows: any[]): void }>()

const rows = ref<any[]>([])
const meta = ref<Meta>({ current_page: 1, last_page: 1, per_page: 15, total: 0 })
const loading = ref(false)
const error = ref('')
const page = ref(1)
const perPage = ref(15)
const query = ref('')
const sort = ref(props.defaultSort)
const dir = ref<'asc' | 'desc'>(props.defaultDir)
const selected = ref<Set<any>>(new Set())

let timer: ReturnType<typeof setTimeout> | undefined
let seq = 0

async function load() {
  const mine = ++seq
  loading.value = true
  error.value = ''
  try {
    const res = await props.fetcher({
      ...props.params, page: page.value, per_page: perPage.value,
      search: query.value || undefined, sort: sort.value || undefined, dir: sort.value ? dir.value : undefined,
    })
    if (mine !== seq) return // a newer request is in flight
    rows.value = res.data
    meta.value = res.meta
    if (page.value > res.meta.last_page && res.meta.last_page > 0) { page.value = res.meta.last_page; return load() }
    emit('loaded', rows.value)
  } catch (e: any) {
    if (mine === seq) error.value = e.response?.data?.message ?? 'Unable to load data.'
  } finally {
    if (mine === seq) loading.value = false
  }
}

function toggleSort(col: Column) {
  if (!col.sortable) return
  if (sort.value === col.key) dir.value = dir.value === 'asc' ? 'desc' : 'asc'
  else { sort.value = col.key; dir.value = 'asc' }
  page.value = 1
  load()
}

function onSearch() {
  clearTimeout(timer)
  timer = setTimeout(() => { page.value = 1; load() }, 300)
}

const go = (p: number) => { page.value = Math.min(Math.max(1, p), meta.value.last_page); load() }

function toggleRow(id: any) {
  selected.value.has(id) ? selected.value.delete(id) : selected.value.add(id)
  selected.value = new Set(selected.value)
  emit('selection', [...selected.value])
}
function toggleAll(e: Event) {
  const on = (e.target as HTMLInputElement).checked
  rows.value.forEach((r) => (on ? selected.value.add(r[props.rowKey]) : selected.value.delete(r[props.rowKey])))
  selected.value = new Set(selected.value)
  emit('selection', [...selected.value])
}
const allChecked = () => rows.value.length > 0 && rows.value.every((r) => selected.value.has(r[props.rowKey]))

function clearSelection() { selected.value = new Set(); emit('selection', []) }

watch(() => props.params, () => { page.value = 1; clearSelection(); load() }, { deep: true })
watch(perPage, () => { page.value = 1; load() })
onMounted(load)
onBeforeUnmount(() => clearTimeout(timer))

defineExpose({ reload: load, clearSelection })
</script>

<template>
  <div>
    <div v-if="search || $slots.toolbar" class="toolbar">
      <input v-if="search" v-model="query" class="input grow" type="search" :placeholder="searchPlaceholder" @input="onSearch" />
      <slot name="toolbar" />
    </div>

    <p v-if="error" class="error-text" role="alert">{{ error }} <button class="btn btn-ghost btn-sm" @click="load">Retry</button></p>

    <div class="table-wrap">
      <table class="dt">
        <thead>
          <tr>
            <th v-if="selectable" class="chk"><input type="checkbox" :checked="allChecked()" aria-label="Select all" @change="toggleAll" /></th>
            <th
              v-for="c in columns" :key="c.key" :class="{ sortable: c.sortable }" :style="c.width ? { width: c.width } : undefined"
              @click="toggleSort(c)"
            >
              {{ c.label }}
              <span v-if="c.sortable && sort === c.key">{{ dir === 'asc' ? '▲' : '▼' }}</span>
            </th>
            <th v-if="$slots.actions" style="width: 1%">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading && !rows.length"><td :colspan="columns.length + 2" class="empty">Loading…</td></tr>
          <tr v-else-if="!rows.length"><td :colspan="columns.length + 2" class="empty">{{ emptyText }}</td></tr>
          <template v-else>
            <tr v-for="row in rows" :key="row[rowKey]">
              <td v-if="selectable" class="chk">
                <input type="checkbox" :checked="selected.has(row[rowKey])" :aria-label="`Select row ${row[rowKey]}`" @change="toggleRow(row[rowKey])" />
              </td>
              <td v-for="c in columns" :key="c.key">
                <slot :name="`cell-${c.key}`" :row="row" :value="row[c.key]">{{ row[c.key] ?? '—' }}</slot>
              </td>
              <td v-if="$slots.actions" style="white-space: nowrap"><slot name="actions" :row="row" /></td>
            </tr>
          </template>
        </tbody>
      </table>
    </div>

    <div class="pager">
      <span>{{ meta.total }} result{{ meta.total === 1 ? '' : 's' }}<template v-if="loading"> · updating…</template></span>
      <span class="row-gap">
        <label>Rows
          <select v-model.number="perPage" class="input" style="width: auto; padding: 0.25rem">
            <option v-for="n in [10, 15, 25, 50, 100]" :key="n" :value="n">{{ n }}</option>
          </select>
        </label>
        <button class="btn btn-secondary btn-sm" :disabled="meta.current_page <= 1" aria-label="Previous page" @click="go(meta.current_page - 1)">Previous</button>
        <span>Page {{ meta.current_page }} of {{ meta.last_page }}</span>
        <button class="btn btn-secondary btn-sm" :disabled="meta.current_page >= meta.last_page" aria-label="Next page" @click="go(meta.current_page + 1)">Next</button>
      </span>
    </div>
  </div>
</template>
