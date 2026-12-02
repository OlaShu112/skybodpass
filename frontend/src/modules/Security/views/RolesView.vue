<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import { api } from '@/services/api'
import { useAuthStore } from '@/modules/Authentication/stores/auth'
import Modal from '@/components/Modal.vue'
import Icon from '@/components/Icon.vue'
import StatusBadge from '@/components/StatusBadge.vue'

interface Perm { id: number; key: string; description: string }
interface Group { group: string; permissions: Perm[] }

const auth = useAuthStore()
const roles = ref<any[]>([])
const groups = ref<Group[]>([])
const loading = ref(true)
const error = ref('')

const open = ref(false)
const editing = ref<any | null>(null)
const form = reactive({ name: '', description: '' })
const selected = ref<Set<number>>(new Set())
const formError = ref('')
const fieldErrors = ref<Record<string, string[]>>({})
const saving = ref(false)
const toDelete = ref<any | null>(null)

const allIds = computed(() => groups.value.flatMap((g) => g.permissions.map((p) => p.id)))

async function load() {
  loading.value = true
  try { roles.value = (await api.get('/admin/roles')).data.data } catch (e: any) { error.value = e.response?.data?.message ?? 'Unable to load roles.' } finally { loading.value = false }
}
onMounted(async () => {
  await load()
  try { groups.value = (await api.get('/admin/roles/permissions')).data.data } catch { /* shown on open */ }
})

async function openForm(role?: any) {
  formError.value = ''; fieldErrors.value = {}
  editing.value = role ?? null
  form.name = role?.name ?? ''
  form.description = role?.description ?? ''
  selected.value = new Set()
  if (role) {
    const full = (await api.get(`/admin/roles/${role.id}`)).data.data
    selected.value = new Set(full.permissions.map((p: any) => p.id))
  }
  open.value = true
}

const toggle = (id: number) => { selected.value.has(id) ? selected.value.delete(id) : selected.value.add(id); selected.value = new Set(selected.value) }
const groupAll = (g: Group) => g.permissions.every((p) => selected.value.has(p.id))
function toggleGroup(g: Group) {
  const on = !groupAll(g)
  g.permissions.forEach((p) => (on ? selected.value.add(p.id) : selected.value.delete(p.id)))
  selected.value = new Set(selected.value)
}

async function save() {
  saving.value = true; formError.value = ''; fieldErrors.value = {}
  const body = { name: form.name, description: form.description || null, permission_ids: [...selected.value] }
  try {
    editing.value ? await api.put(`/admin/roles/${editing.value.id}`, body) : await api.post('/admin/roles', body)
    open.value = false
    await load()
  } catch (e: any) {
    fieldErrors.value = e.response?.data?.errors ?? {}
    formError.value = e.response?.data?.message ?? 'Unable to save the role.'
  } finally { saving.value = false }
}

async function remove() {
  try { await api.delete(`/admin/roles/${toDelete.value.id}`); toDelete.value = null; error.value = ''; await load() }
  catch (e: any) { error.value = e.response?.data?.message ?? 'Unable to delete.'; toDelete.value = null }
}
</script>

<template>
  <div>
    <div class="page-head">
      <div><h1>Roles</h1><p>Create roles and choose exactly what each can do. Assign them to users under Role Assignments.</p></div>
      <button v-if="auth.can('roles.create')" class="btn btn-primary" @click="openForm()"><Icon name="plus" /> New role</button>
    </div>
    <p v-if="error" class="error-text" role="alert">{{ error }}</p>

    <div class="table-wrap">
      <table class="dt">
        <thead><tr><th>Role</th><th>Description</th><th>Permissions</th><th>Users</th><th>Type</th><th style="width:1%">Action</th></tr></thead>
        <tbody>
          <tr v-if="loading"><td colspan="6" class="empty">Loading…</td></tr>
          <tr v-for="r in roles" :key="r.id">
            <td><strong>{{ r.name }}</strong></td>
            <td class="muted">{{ r.description ?? '—' }}</td>
            <td>{{ r.is_super_admin ? 'All' : r.permissions_count }}</td>
            <td>{{ r.users_count }}</td>
            <td><StatusBadge :value="r.is_super_admin ? 'active' : r.is_system ? 'info' : 'neutral'" /> <span class="muted small">{{ r.is_super_admin ? 'Super admin' : r.is_system ? 'Built-in' : 'Custom' }}</span></td>
            <td style="white-space:nowrap">
              <button v-if="auth.can('roles.update') && !r.is_super_admin" class="btn btn-ghost btn-sm" :aria-label="`Edit ${r.name}`" @click="openForm(r)"><Icon name="pencil" :size="16" /></button>
              <button v-if="auth.can('roles.delete') && !r.is_system" class="btn btn-ghost btn-sm" :aria-label="`Delete ${r.name}`" @click="toDelete = r"><Icon name="trash" :size="16" /></button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <Modal v-if="open" wide :title="editing ? `Edit role: ${editing.name}` : 'New role'" @close="open = false">
      <div class="field"><label for="rn">Role name *</label><input id="rn" v-model="form.name" class="input" required /><span v-for="m in fieldErrors.name ?? []" :key="m" class="error-text">{{ m }}</span></div>
      <div class="field"><label for="rd">Description</label><input id="rd" v-model="form.description" class="input" /></div>

      <div class="row-gap" style="justify-content: space-between">
        <strong>Permissions ({{ selected.size }} selected)</strong>
        <span class="row-gap">
          <button class="btn btn-ghost btn-sm" @click="selected = new Set(allIds)">Select all</button>
          <button class="btn btn-ghost btn-sm" @click="selected = new Set()">Clear</button>
        </span>
      </div>
      <p class="tag-note">Tip: every role that should open the admin portal needs <em>admin.access</em>.</p>

      <fieldset v-for="g in groups" :key="g.group" class="group">
        <legend><label class="row-gap"><input type="checkbox" :checked="groupAll(g)" @change="toggleGroup(g)" /> <strong>{{ g.group }}</strong></label></legend>
        <label v-for="p in g.permissions" :key="p.id" class="perm"><input type="checkbox" :checked="selected.has(p.id)" @change="toggle(p.id)" /> {{ p.description }} <code>{{ p.key }}</code></label>
      </fieldset>

      <p v-if="formError" class="error-text" role="alert">{{ formError }}</p>
      <template #footer>
        <button class="btn btn-secondary" @click="open = false">Cancel</button>
        <button class="btn btn-primary" :disabled="saving || !form.name" @click="save">{{ saving ? 'Saving…' : 'Save role' }}</button>
      </template>
    </Modal>

    <Modal v-if="toDelete" title="Delete role" @close="toDelete = null">
      <p>Delete the role <strong>{{ toDelete.name }}</strong>? Roles that are still assigned to users cannot be deleted.</p>
      <template #footer>
        <button class="btn btn-secondary" @click="toDelete = null">Cancel</button>
        <button class="btn btn-danger" @click="remove">Delete</button>
      </template>
    </Modal>
  </div>
</template>

<style scoped>
.muted { color: var(--color-text-muted); }
.small { font-size: 0.8rem; }
.group { border: 1px solid var(--color-border); border-radius: 8px; margin: 0.75rem 0 0; padding: 0.4rem 0.9rem 0.7rem; display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 0.35rem 1rem; }
.group legend { padding: 0 0.4rem; grid-column: 1 / -1; }
.perm { font-size: 0.88rem; display: flex; gap: 0.4rem; align-items: baseline; flex-wrap: wrap; }
.perm code { color: var(--color-text-muted); font-size: 0.75rem; }
</style>
