<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '@/services/api'

const groups = ref<{ group: string; permissions: { id: number; key: string; description: string }[] }[]>([])
const error = ref('')
onMounted(async () => {
  try { groups.value = (await api.get('/admin/roles/permissions')).data.data } catch (e: any) { error.value = e.response?.data?.message ?? 'Unable to load permissions.' }
})
</script>

<template>
  <div>
    <div class="page-head"><div><h1>Permissions</h1><p>Every permission available to roles. Permissions are defined by the platform; roles combine them.</p></div></div>
    <p v-if="error" class="error-text" role="alert">{{ error }}</p>
    <div class="grid">
      <section v-for="g in groups" :key="g.group" class="card">
        <h3>{{ g.group }}</h3>
        <ul><li v-for="p in g.permissions" :key="p.id">{{ p.description }} <code>{{ p.key }}</code></li></ul>
      </section>
    </div>
  </div>
</template>

<style scoped>
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem; }
h3 { font-size: 1rem; }
ul { list-style: none; margin: 0; padding: 0; }
li { padding: 0.3rem 0; border-bottom: 1px solid #eaf1fa; font-size: 0.9rem; }
li:last-child { border: 0; }
code { color: var(--color-text-muted); font-size: 0.75rem; }
</style>
