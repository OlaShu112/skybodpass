<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '@/services/api'
import { useAuthStore } from '@/modules/Authentication/stores/auth'
import DataTable from '@/components/DataTable.vue'
import Modal from '@/components/Modal.vue'
import Icon from '@/components/Icon.vue'
import StatusBadge from '@/components/StatusBadge.vue'

const auth = useAuthStore()
const table = ref<InstanceType<typeof DataTable>>()
const roles = ref<any[]>([])
const roleFilter = ref('')
const params = ref<Record<string, any>>({})

const open = ref(false)
const userQuery = ref('')
const userResults = ref<any[]>([])
const pickedUser = ref<any | null>(null)
const roleId = ref<number | ''>('')
const formError = ref('')
const saving = ref(false)
const toRemove = ref<any | null>(null)
const opError = ref('')

onMounted(async () => { roles.value = (await api.get('/admin/roles')).data.data })

const fetcher = async (p: Record<string, any>) => (await api.get('/admin/role-assignments', { params: p })).data
const applyFilter = () => { params.value = roleFilter.value ? { role_id: roleFilter.value } : {} }

let t: ReturnType<typeof setTimeout>
function searchUsers() {
  clearTimeout(t)
  t = setTimeout(async () => {
    if (userQuery.value.trim().length < 2) { userResults.value = []; return }
    userResults.value = (await api.get('/admin/users', { params: { search: userQuery.value, per_page: 8 } })).data.data
  }, 250)
}

function openForm() { open.value = true; userQuery.value = ''; userResults.value = []; pickedUser.value = null; roleId.value = ''; formError.value = '' }

async function assign() {
  saving.value = true; formError.value = ''
  try {
    await api.post('/admin/role-assignments', { user_id: pickedUser.value.id, role_id: roleId.value })
    open.value = false
    table.value?.reload()
  } catch (e: any) { formError.value = e.response?.data?.message ?? 'Unable to assign the role.' } finally { saving.value = false }
}

async function remove() {
  opError.value = ''
  try { await api.delete(`/admin/role-assignments/${toRemove.value.id}`); toRemove.value = null; table.value?.reload() }
  catch (e: any) { opError.value = e.response?.data?.message ?? 'Unable to remove.'; toRemove.value = null }
}
</script>

<template>
  <div>
    <div class="page-head">
      <div><h1>Role Assignments</h1><p>Give users the roles that control what they can see and do.</p></div>
      <button v-if="auth.can('roles.assign')" class="btn btn-primary" @click="openForm"><Icon name="plus" /> Assign role</button>
    </div>
    <p v-if="opError" class="error-text" role="alert">{{ opError }}</p>

    <DataTable
      ref="table" :fetcher="fetcher" :params="params" search-placeholder="Search by user name or email…"
      :columns="[{ key: 'user', label: 'User' }, { key: 'email', label: 'Email' }, { key: 'user_type', label: 'Type' }, { key: 'role', label: 'Role' }, { key: 'assigned_at', label: 'Assigned' }]"
    >
      <template #toolbar>
        <select v-model="roleFilter" class="input" aria-label="Filter by role" @change="applyFilter">
          <option value="">All roles</option>
          <option v-for="r in roles" :key="r.id" :value="r.id">{{ r.name }}</option>
        </select>
      </template>
      <template #cell-user_type="{ value }"><StatusBadge :value="value" /></template>
      <template #cell-assigned_at="{ value }">{{ value ? new Date(value).toLocaleDateString('en-GB') : '—' }}</template>
      <template v-if="auth.can('roles.assign')" #actions="{ row }">
        <button class="btn btn-ghost btn-sm" :aria-label="`Remove ${row.role} from ${row.user}`" @click="toRemove = row"><Icon name="trash" :size="16" /></button>
      </template>
    </DataTable>

    <Modal v-if="open" title="Assign role" @close="open = false">
      <div class="field">
        <label for="usr">User</label>
        <input v-if="!pickedUser" id="usr" v-model="userQuery" class="input" placeholder="Type a name or email…" autocomplete="off" @input="searchUsers" />
        <div v-else class="row-gap"><strong>{{ pickedUser.name }}</strong> <span class="muted">{{ pickedUser.email }}</span> <button class="btn btn-ghost btn-sm" @click="pickedUser = null">Change</button></div>
        <ul v-if="!pickedUser && userResults.length" class="results">
          <li v-for="u in userResults" :key="u.id"><button @click="pickedUser = u">{{ u.name }} <span class="muted">· {{ u.email }}</span></button></li>
        </ul>
      </div>
      <div class="field">
        <label for="rol">Role</label>
        <select id="rol" v-model="roleId" class="input"><option value="">Select a role…</option><option v-for="r in roles" :key="r.id" :value="r.id">{{ r.name }}</option></select>
      </div>
      <p v-if="formError" class="error-text" role="alert">{{ formError }}</p>
      <template #footer>
        <button class="btn btn-secondary" @click="open = false">Cancel</button>
        <button class="btn btn-primary" :disabled="!pickedUser || !roleId || saving" @click="assign">Assign</button>
      </template>
    </Modal>

    <Modal v-if="toRemove" title="Remove role" @close="toRemove = null">
      <p>Remove <strong>{{ toRemove.role }}</strong> from <strong>{{ toRemove.user }}</strong>? They lose that access immediately.</p>
      <template #footer>
        <button class="btn btn-secondary" @click="toRemove = null">Cancel</button>
        <button class="btn btn-danger" @click="remove">Remove</button>
      </template>
    </Modal>
  </div>
</template>

<style scoped>
.muted { color: var(--color-text-muted); }
.results { list-style: none; margin: 0.25rem 0 0; padding: 0.25rem; border: 1px solid var(--color-border); border-radius: 8px; }
.results button { width: 100%; text-align: left; padding: 0.45rem 0.6rem; background: none; border: 0; border-radius: 6px; cursor: pointer; font: inherit; }
.results button:hover { background: var(--color-primary-soft); }
</style>
