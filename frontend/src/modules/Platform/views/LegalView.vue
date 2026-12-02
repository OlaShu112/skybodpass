<script setup lang="ts">
import { useBrandingStore } from '@/modules/Settings/stores/branding'

defineProps<{ title: string }>()
const branding = useBrandingStore()
</script>

<template>
  <section class="legal">
    <div class="wrap card">
      <h1>{{ title }}</h1>
      <p>The full {{ title.toLowerCase() }} for {{ branding.appTitle }} will be published here once it has been supplied and approved by Skybod Healthcare Ltd.</p>
      <p>In the meantime, please contact us at <a href="mailto:info@skybodcarepass.com">info@skybodcarepass.com</a>.</p>
      <RouterLink to="/">← Back to home</RouterLink>
    </div>
  </section>
</template>

<style scoped>
.legal { padding: 4rem 1rem; }
.wrap { max-width: 720px; margin: 0 auto; }
</style>
