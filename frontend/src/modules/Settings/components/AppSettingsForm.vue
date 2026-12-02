<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import { api } from '@/services/api'
import { useAuthStore } from '@/modules/Authentication/stores/auth'
import { useBrandingStore, type BrandingData } from '../stores/branding'
import FileDropzone from '@/components/FileDropzone.vue'

const auth = useAuthStore()
const branding = useBrandingStore()
const canEdit = auth.can('settings.manage')

const form = reactive({ app_title: '', footer_text: '' })
const files = reactive<{ app_logo: File | null; favicon: File | null; login_logo: File | null }>({ app_logo: null, favicon: null, login_logo: null })
const removed = reactive({ app_logo: false, favicon: false, login_logo: false })
const urls = reactive<{ app_logo: string | null; favicon: string | null; login_logo: string | null }>({ app_logo: null, favicon: null, login_logo: null })

const loading = ref(true)
const saving = ref(false)
const notice = ref('')
const error = ref('')
const fieldErrors = ref<Record<string, string[]>>({})

function hydrate(d: BrandingData) {
  form.app_title = d.app_title
  form.footer_text = d.footer_text ?? ''
  urls.app_logo = d.app_logo_url
  urls.favicon = d.favicon_url
  urls.login_logo = d.login_logo_url
  files.app_logo = files.favicon = files.login_logo = null
  removed.app_logo = removed.favicon = removed.login_logo = false
}

onMounted(async () => {
  try { hydrate((await api.get('/admin/settings/app')).data.data) }
  catch (e: any) { error.value = e.response?.data?.message ?? 'Unable to load settings.' }
  finally { loading.value = false }
})

async function save() {
  saving.value = true; notice.value = ''; error.value = ''; fieldErrors.value = {}
  const fd = new FormData()
  fd.append('app_title', form.app_title)
  fd.append('footer_text', form.footer_text)
  for (const k of ['app_logo', 'favicon', 'login_logo'] as const) {
    if (files[k]) fd.append(k, files[k] as File)
    if (removed[k]) fd.append(`remove_${k}`, '1')
  }
  try {
    const data: BrandingData = (await api.post('/admin/settings/app', fd)).data.data
    hydrate(data)
    branding.apply(data) // sidebar, login page and favicon update immediately
    notice.value = 'Appearance and branding saved.'
  } catch (e: any) {
    fieldErrors.value = e.response?.data?.errors ?? {}
    error.value = e.response?.data?.message ?? 'Unable to save settings.'
  } finally { saving.value = false }
}
const err = (k: string) => fieldErrors.value[k] ?? []
</script>

<template>
  <form class="card stack" novalidate @submit.prevent="save">
    <div>
      <h2 class="h">Appearance &amp; branding</h2>
      <p class="muted">Title, logos and footer text for your admin experience.</p>
    </div>

    <p v-if="loading" class="muted">Loading…</p>
    <template v-else>
      <p v-if="notice" class="notice" role="status">{{ notice }}</p>
      <p v-if="error" class="error-text" role="alert">{{ error }}</p>
      <p v-if="!canEdit" class="tag-note">You can view these settings but not change them.</p>

      <div class="grid2">
        <div class="field">
          <label for="app-title">App Title *</label>
          <input id="app-title" v-model="form.app_title" class="input" maxlength="100" required :disabled="!canEdit" />
          <span v-for="m in err('app_title')" :key="m" class="error-text">{{ m }}</span>
        </div>
        <div class="field">
          <label for="footer-text">Footer Text</label>
          <input id="footer-text" v-model="form.footer_text" class="input" maxlength="255" :disabled="!canEdit" />
          <span v-for="m in err('footer_text')" :key="m" class="error-text">{{ m }}</span>
        </div>
      </div>

      <fieldset class="uploads" :disabled="!canEdit">
        <div>
          <FileDropzone v-model:file="files.app_logo" v-model:removed="removed.app_logo" input-id="app-logo" label="App Logo" :current-url="urls.app_logo" hint="PNG, JPG or WebP · max 2 MB · shown in the sidebar" />
          <span v-for="m in err('app_logo')" :key="m" class="error-text">{{ m }}</span>
        </div>
        <div>
          <FileDropzone v-model:file="files.favicon" v-model:removed="removed.favicon" input-id="favicon" label="Favicon Logo" :current-url="urls.favicon" accept="image/png,image/jpeg,image/webp,image/x-icon,image/vnd.microsoft.icon" :max-mb="0.5" hint="Square PNG or ICO · max 512 KB · browser tab icon" />
          <span v-for="m in err('favicon')" :key="m" class="error-text">{{ m }}</span>
        </div>
        <div>
          <FileDropzone v-model:file="files.login_logo" v-model:removed="removed.login_logo" input-id="login-logo" label="Login Logo" :current-url="urls.login_logo" hint="PNG, JPG or WebP · max 2 MB · shown on the sign-in page" />
          <span v-for="m in err('login_logo')" :key="m" class="error-text">{{ m }}</span>
        </div>
      </fieldset>

      <div v-if="canEdit" class="row-gap">
        <button class="btn btn-primary" :disabled="saving || !form.app_title.trim()">{{ saving ? 'Saving…' : 'Save changes' }}</button>
      </div>
    </template>
  </form>
</template>

<style scoped>
.h { margin: 0; font-size: 1.15rem; }
.muted { color: var(--color-text-muted); margin: 0.2rem 0 0; }
.grid2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem; }
.uploads { border: 0; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; }
.notice { background: var(--color-success-soft); color: var(--color-success); padding: 0.5rem 0.8rem; border-radius: 8px; margin: 0; }
</style>
