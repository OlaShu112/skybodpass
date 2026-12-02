<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/modules/Authentication/stores/auth'
import { useDashboardStore } from '@/modules/Platform/stores/dashboard'
import { useBrandingStore } from '@/modules/Settings/stores/branding'
import { allNavItems, adminPath } from '@/modules/Platform/navigation'
import SidebarNav from '@/components/SidebarNav.vue'
import Icon from '@/components/Icon.vue'


const auth = useAuthStore()
const dash = useDashboardStore()
const branding = useBrandingStore()
const router = useRouter()
const route = useRoute()

const search = ref('')
const menu = ref(false)
const menuWrap = ref<HTMLElement>()

const results = computed(() => {
  const q = search.value.trim().toLowerCase()
  if (!q) return []
  return allNavItems().filter((i) => auth.can(i.permission) && i.label.toLowerCase().includes(q)).slice(0, 8)
})
const initials = computed(() => (auth.user?.name ?? '?').split(' ').map((w) => w[0]).slice(0, 2).join('').toUpperCase())
const crumb = computed(() => `Head Office / ${auth.isSuperAdmin ? 'Super Admin' : (auth.roles[0] ?? 'Staff')}`)

function go(path: string) { search.value = ''; router.push(adminPath(path)) }
function goMenu(path: string) { menu.value = false; router.push(path) }
async function logout() {
  menu.value = false
  await auth.logout()
  router.push({ name: 'login' })
}

// close the account menu on outside click / Escape
const onDoc = (e: MouseEvent) => { if (menu.value && menuWrap.value && !menuWrap.value.contains(e.target as Node)) menu.value = false }
const onKey = (e: KeyboardEvent) => { if (e.key === 'Escape') menu.value = false }
onMounted(() => {
  document.addEventListener('click', onDoc)
  document.addEventListener('keydown', onKey)
  if (auth.can('dashboard.view')) dash.load() // feeds the queue badge in the sidebar
})
onBeforeUnmount(() => { document.removeEventListener('click', onDoc); document.removeEventListener('keydown', onKey) })
</script>

<template>
  <div class="shell">
    <SidebarNav />
    <div class="main">
      <header class="topbar">
        <div class="crumb">{{ crumb }}<span v-if="route.meta.title" class="muted"> · {{ route.meta.title }}</span></div>
        <div class="search">
          <Icon name="search" :size="16" />
          <input v-model="search" type="search" placeholder="Search platform…" aria-label="Search platform sections" @keydown.esc="search = ''" />
          <ul v-if="results.length" class="results">
            <li v-for="r in results" :key="r.path"><button @click="go(r.path)"><Icon :name="r.icon" :size="15" /> {{ r.label }}</button></li>
          </ul>
        </div>
        <div class="right">
          <select
            v-if="auth.workspaces.length > 1" class="input workspace" aria-label="Workspace" :value="auth.activeSlug ?? ''"
            @change="auth.switchWorkspace(($event.target as HTMLSelectElement).value)"
          >
            <option v-for="w in auth.workspaces" :key="w.slug" :value="w.slug">{{ w.name }}</option>
          </select>
          <span v-if="dash.pending" class="dot" :title="`${dash.pending} cases awaiting verification`" />

          <div ref="menuWrap" class="avatar-wrap">
            <button class="avatar" :aria-label="`Account menu for ${auth.user?.name}`" aria-haspopup="menu" :aria-expanded="menu" @click.stop="menu = !menu">
              <img v-if="auth.user?.avatar_url" :src="auth.user.avatar_url" :alt="auth.user.name" />
              <template v-else>{{ initials }}</template>
            </button>
            <div v-if="menu" class="menu" role="menu">
              <div class="who">
                <strong>{{ auth.user?.name }}</strong>
                <span class="muted">{{ auth.user?.email }}</span>
                <span class="muted">{{ auth.roles.join(', ') || 'No role' }}</span>
              </div>
              <button role="menuitem" @click="goMenu('/admin/profile')"><Icon name="user" :size="16" /> Edit profile</button>
              <button role="menuitem" @click="goMenu('/admin/profile/password')"><Icon name="lock" :size="16" /> Change password</button>
              <button role="menuitem" class="out" @click="logout"><Icon name="logout" :size="16" /> Log out</button>
            </div>
          </div>
        </div>
      </header>

      <main class="content"><RouterView :key="route.fullPath" /></main>
      <footer v-if="branding.footerText" class="foot">{{ branding.footerText }}</footer>
    </div>
  </div>
</template>

<style scoped>
.shell { display: flex; min-height: 100vh; }
.main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.topbar { position: sticky; top: 0; z-index: 20; display: flex; align-items: center; gap: 1.25rem; padding: 0.75rem 1.5rem; background: var(--color-surface); border-bottom: 1px solid var(--color-border); }
.crumb { font-size: 1.05rem; color: var(--color-navy); white-space: nowrap; }
.search { position: relative; flex: 1; max-width: 380px; margin-left: auto; display: flex; align-items: center; gap: 0.5rem; background: var(--color-surface-2); border-radius: 8px; padding: 0 0.75rem; color: var(--color-text-muted); }
.search input { flex: 1; border: 0; background: transparent; font: inherit; padding: 0.6rem 0; outline: none; }
.results { position: absolute; top: 110%; left: 0; right: 0; background: #fff; border: 1px solid var(--color-border); border-radius: 8px; box-shadow: var(--shadow-card); list-style: none; margin: 0; padding: 0.25rem; }
.results button { display: flex; gap: 0.6rem; align-items: center; width: 100%; text-align: left; padding: 0.5rem 0.6rem; background: none; border: 0; border-radius: 6px; cursor: pointer; font: inherit; color: var(--color-text); }
.results button:hover { background: var(--color-primary-soft); }
.right { display: flex; align-items: center; gap: 0.9rem; }
.workspace { width: auto; min-width: 180px; }
.dot { width: 11px; height: 11px; border-radius: 50%; background: var(--color-primary); }
.avatar-wrap { position: relative; }
.avatar { width: 40px; height: 40px; border-radius: 50%; border: 0; background: var(--color-primary-soft); color: var(--color-primary); font-weight: 700; cursor: pointer; overflow: hidden; padding: 0; display: grid; place-items: center; }
.avatar img { width: 100%; height: 100%; object-fit: cover; }
.menu { position: absolute; right: 0; top: 120%; min-width: 240px; background: #fff; border: 1px solid var(--color-border); border-radius: 10px; box-shadow: var(--shadow-card); padding: 0.4rem; z-index: 30; }
.menu .who { display: grid; padding: 0.5rem 0.6rem; border-bottom: 1px solid var(--color-border); margin-bottom: 0.3rem; font-size: 0.85rem; }
.menu button { display: flex; align-items: center; gap: 0.6rem; width: 100%; padding: 0.55rem 0.6rem; background: none; border: 0; border-radius: 6px; cursor: pointer; font: inherit; color: var(--color-text); text-align: left; }
.menu button:hover { background: var(--color-primary-soft); }
.menu button.out { color: var(--color-danger); border-top: 1px solid var(--color-border); border-radius: 0 0 6px 6px; margin-top: 0.3rem; }
.menu button.out:hover { background: var(--color-danger-soft); }
.content { flex: 1; padding: 1.5rem; max-width: 1500px; width: 100%; }
.foot { padding: 1rem 1.5rem; color: var(--color-text-muted); font-size: 0.85rem; border-top: 1px solid var(--color-border); background: var(--color-surface); }
.muted { color: var(--color-text-muted); }
</style>
