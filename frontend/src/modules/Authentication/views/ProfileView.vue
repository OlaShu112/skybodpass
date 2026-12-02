<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import { api } from '@/services/api'
import { useAuthStore } from '../stores/auth'
import FileDropzone from '@/components/FileDropzone.vue'
import Icon from '@/components/Icon.vue'

const props = defineProps<{ tab: 'profile' | 'password' }>()
const auth = useAuthStore()

// ---------------- edit profile ----------------
const form = reactive({ name: '', phone: '' })
const avatar = ref<File | null>(null)
const avatarRemoved = ref(false)
const currentAvatar = ref<string | null>(null)
const email = ref('')
const pNotice = ref('')
const pError = ref('')
const pErrors = ref<Record<string, string[]>>({})
const pSaving = ref(false)

onMounted(async () => {
  try {
    const d = (await api.get('/profile')).data.data
    form.name = d.name; form.phone = d.phone ?? ''; email.value = d.email; currentAvatar.value = d.avatar_url
  } catch (e: any) { pError.value = e.response?.data?.message ?? 'Unable to load your profile.' }
})

async function saveProfile() {
  pSaving.value = true; pNotice.value = ''; pError.value = ''; pErrors.value = {}
  const fd = new FormData()
  fd.append('name', form.name)
  fd.append('phone', form.phone)
  if (avatar.value) fd.append('avatar', avatar.value)
  if (avatarRemoved.value) fd.append('remove_avatar', '1')
  try {
    const d = (await api.post('/profile', fd)).data.data
    currentAvatar.value = d.avatar_url; avatar.value = null; avatarRemoved.value = false
    auth.patchUser({ name: d.name, phone: d.phone, avatar_url: d.avatar_url })
    pNotice.value = 'Your profile has been updated.'
  } catch (e: any) {
    pErrors.value = e.response?.data?.errors ?? {}
    pError.value = e.response?.data?.message ?? 'Unable to save your profile.'
  } finally { pSaving.value = false }
}

// ---------------- change password ----------------
const pw = reactive({ current_password: '', password: '', password_confirmation: '' })
const show = ref(false)
const wNotice = ref('')
const wError = ref('')
const wErrors = ref<Record<string, string[]>>({})
const wSaving = ref(false)

const rules = computed(() => [
  { label: 'At least 10 characters', ok: pw.password.length >= 10 },
  { label: 'An uppercase and a lowercase letter', ok: /[a-z]/.test(pw.password) && /[A-Z]/.test(pw.password) },
  { label: 'A number', ok: /\d/.test(pw.password) },
  { label: 'Matches the confirmation', ok: pw.password.length > 0 && pw.password === pw.password_confirmation },
])
const canSubmit = computed(() => !!pw.current_password && rules.value.every((r) => r.ok))

async function changePassword() {
  wSaving.value = true; wNotice.value = ''; wError.value = ''; wErrors.value = {}
  try {
    wNotice.value = (await api.put('/profile/password', pw)).data.message
    pw.current_password = pw.password = pw.password_confirmation = ''
  } catch (e: any) {
    wErrors.value = e.response?.data?.errors ?? {}
    wError.value = e.response?.data?.errors ? '' : (e.response?.data?.message ?? 'Unable to change the password.')
  } finally { wSaving.value = false }
}
const e1 = (o: Record<string, string[]>, k: string) => o[k] ?? []
</script>

<template>
  <div>
    <div class="page-head"><div><h1>My account</h1><p>Manage your personal details and sign-in security.</p></div></div>

    <nav class="tabs" aria-label="Account sections">
      <RouterLink to="/admin/profile" class="tab" :class="{ active: tab === 'profile' }">Edit profile</RouterLink>
      <RouterLink to="/admin/profile/password" class="tab" :class="{ active: tab === 'password' }">Change password</RouterLink>
    </nav>

    <!-- Edit profile -->
    <form v-if="tab === 'profile'" class="card form" novalidate @submit.prevent="saveProfile">
      <p v-if="pNotice" class="notice" role="status">{{ pNotice }}</p>
      <p v-if="pError" class="error-text" role="alert">{{ pError }}</p>

      <div class="layout">
        <div class="photo">
          <FileDropzone v-model:file="avatar" v-model:removed="avatarRemoved" input-id="avatar" label="Profile photo" round :current-url="currentAvatar" hint="PNG, JPG or WebP · max 2 MB" />
          <span v-for="m in e1(pErrors, 'avatar')" :key="m" class="error-text">{{ m }}</span>
        </div>
        <div class="fields">
          <div class="field">
            <label for="pf-name">Full name *</label>
            <input id="pf-name" v-model="form.name" class="input" required autocomplete="name" />
            <span v-for="m in e1(pErrors, 'name')" :key="m" class="error-text">{{ m }}</span>
          </div>
          <div class="field">
            <label for="pf-phone">Phone number</label>
            <input id="pf-phone" v-model="form.phone" class="input" type="tel" autocomplete="tel" placeholder="+44 7879 000000" />
            <span v-for="m in e1(pErrors, 'phone')" :key="m" class="error-text">{{ m }}</span>
          </div>
          <div class="field">
            <label for="pf-email">Email</label>
            <input id="pf-email" class="input" :value="email" disabled />
            <span class="tag-note">Your sign-in email can only be changed by a Super Admin.</span>
          </div>
          <div><button class="btn btn-primary" :disabled="pSaving || !form.name.trim()">{{ pSaving ? 'Saving…' : 'Save profile' }}</button></div>
        </div>
      </div>
    </form>

    <!-- Change password -->
    <form v-else class="card form narrow" novalidate @submit.prevent="changePassword">
      <p v-if="wNotice" class="notice" role="status">{{ wNotice }}</p>
      <p v-if="wError" class="error-text" role="alert">{{ wError }}</p>

      <div class="field">
        <label for="pw-cur">Current password *</label>
        <input id="pw-cur" v-model="pw.current_password" class="input" :type="show ? 'text' : 'password'" autocomplete="current-password" />
        <span v-for="m in e1(wErrors, 'current_password')" :key="m" class="error-text">{{ m }}</span>
      </div>
      <div class="field">
        <label for="pw-new">New password *</label>
        <input id="pw-new" v-model="pw.password" class="input" :type="show ? 'text' : 'password'" autocomplete="new-password" />
        <span v-for="m in e1(wErrors, 'password')" :key="m" class="error-text">{{ m }}</span>
      </div>
      <div class="field">
        <label for="pw-conf">Confirm new password *</label>
        <input id="pw-conf" v-model="pw.password_confirmation" class="input" :type="show ? 'text' : 'password'" autocomplete="new-password" />
      </div>
      <label class="row-gap"><input v-model="show" type="checkbox" /> Show passwords</label>

      <ul class="rules" aria-label="Password requirements">
        <li v-for="r in rules" :key="r.label" :class="{ ok: r.ok }"><Icon :name="r.ok ? 'check' : 'x'" :size="14" /> {{ r.label }}</li>
      </ul>
      <p class="tag-note">Changing your password signs out all your other devices.</p>
      <div><button class="btn btn-primary" :disabled="wSaving || !canSubmit">{{ wSaving ? 'Updating…' : 'Update password' }}</button></div>
    </form>
  </div>
</template>

<style scoped>
.tabs { display: flex; gap: 0.25rem; border-bottom: 1px solid var(--color-border); margin-bottom: 1.25rem; }
.tab { padding: 0.65rem 1.1rem; text-decoration: none; color: var(--color-text-muted); font-weight: 600; border-bottom: 3px solid transparent; margin-bottom: -1px; }
.tab:hover { color: var(--color-primary); }
.tab.active { color: var(--color-primary); border-bottom-color: var(--color-primary); }
.form { max-width: 860px; }
.form.narrow { max-width: 480px; display: grid; gap: 0.25rem; }
.layout { display: grid; grid-template-columns: 200px 1fr; gap: 2rem; align-items: start; }
@media (max-width: 700px) { .layout { grid-template-columns: 1fr; } }
.notice { background: var(--color-success-soft); color: var(--color-success); padding: 0.5rem 0.8rem; border-radius: 8px; margin-top: 0; }
.rules { list-style: none; margin: 0.5rem 0; padding: 0; display: grid; gap: 0.25rem; font-size: 0.85rem; color: var(--color-text-muted); }
.rules li { display: flex; align-items: center; gap: 0.4rem; }
.rules li.ok { color: var(--color-success); }
</style>
