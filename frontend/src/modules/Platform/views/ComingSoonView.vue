<script setup lang="ts">
import { useRoute } from 'vue-router'
import Icon from '@/components/Icon.vue'

const route = useRoute()
</script>

<template>
  <div class="card soon">
    <Icon :name="(route.meta.icon as string) ?? 'settings'" :size="36" />
    <h1>{{ route.meta.title }}</h1>
    <p>This section is part of the planned scope and is scheduled for a later build phase. The navigation is in place so the structure stays stable as modules are added.</p>
    <RouterLink to="/admin">Back to dashboard</RouterLink>
  </div>
</template>

<style scoped>
.soon { text-align: center; padding: 3rem 1.5rem; max-width: 560px; margin: 2rem auto; color: var(--color-primary); }
.soon p { color: var(--color-text-muted); }
</style>
