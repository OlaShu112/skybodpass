<script setup lang="ts">
import { computed } from 'vue'

const props = withDefaults(defineProps<{ status: string | null | undefined; label?: boolean }>(), { label: true })

const map: Record<string, string> = { green: 'Compliant', amber: 'Action required', red: 'Non-compliant', grey: 'Not assessed' }
const key = computed(() => (props.status && map[props.status] ? props.status : 'grey'))
</script>

<template>
  <span class="tl" :class="`tl-${key}`" :title="map[key]">
    <span class="tl-dot" />
    <span v-if="label">{{ map[key] }}</span>
  </span>
</template>
