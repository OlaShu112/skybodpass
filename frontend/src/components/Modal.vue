<script setup lang="ts">
import { onMounted, onBeforeUnmount } from 'vue'
import Icon from './Icon.vue'

withDefaults(defineProps<{ title: string; wide?: boolean; drawer?: boolean }>(), { wide: false, drawer: false })
const emit = defineEmits<{ (e: 'close'): void }>()

const onKey = (e: KeyboardEvent) => { if (e.key === 'Escape') emit('close') }
onMounted(() => window.addEventListener('keydown', onKey))
onBeforeUnmount(() => window.removeEventListener('keydown', onKey))
</script>

<template>
  <div class="overlay" :class="{ right: drawer }" @mousedown.self="emit('close')">
    <div :class="drawer ? 'drawer' : ['modal', { wide }]" role="dialog" aria-modal="true" :aria-label="title">
      <div class="modal-head">
        <h3>{{ title }}</h3>
        <button class="btn btn-ghost btn-sm" aria-label="Close" @click="emit('close')"><Icon name="x" /></button>
      </div>
      <div class="modal-body"><slot /></div>
      <div v-if="$slots.footer" class="modal-foot"><slot name="footer" /></div>
    </div>
  </div>
</template>
