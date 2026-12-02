<script setup lang="ts">
import { computed } from 'vue'
import { useAuthStore } from '@/modules/Authentication/stores/auth'
import AppSettingsForm from '../components/AppSettingsForm.vue'
import RolesView from '@/modules/Security/views/RolesView.vue'

const props = defineProps<{ tab: 'app' | 'roles' }>()
const auth = useAuthStore()

const tabs = computed(() => [
  { key: 'app', label: 'App Settings', to: '/admin/settings', show: auth.can('settings.view') },
  { key: 'roles', label: 'Role Management', to: '/admin/settings/roles', show: auth.can('roles.view') },
].filter((t) => t.show))
</script>

<template>
  <div>
    <div class="page-head"><div><h1>Platform Settings</h1><p>Configure how the platform looks and who can do what.</p></div></div>

    <nav class="tabs" aria-label="Settings sections">
      <RouterLink v-for="t in tabs" :key="t.key" :to="t.to" class="tab" :class="{ active: t.key === props.tab }" :aria-current="t.key === props.tab ? 'page' : undefined">{{ t.label }}</RouterLink>
    </nav>

    <AppSettingsForm v-if="tab === 'app'" />
    <RolesView v-else />
  </div>
</template>

<style scoped>
.tabs { display: flex; gap: 0.25rem; border-bottom: 1px solid var(--color-border); margin-bottom: 1.25rem; }
.tab { padding: 0.65rem 1.1rem; text-decoration: none; color: var(--color-text-muted); font-weight: 600; border-bottom: 3px solid transparent; margin-bottom: -1px; }
.tab:hover { color: var(--color-primary); }
.tab.active { color: var(--color-primary); border-bottom-color: var(--color-primary); }
</style>
