<script setup lang="ts">
import { computed, onBeforeUnmount, ref, watch } from 'vue'
import Icon from './Icon.vue'

/**
 * Drag-and-drop / click image picker with preview, Remove and replace.
 * The parent owns the state: `file` (a newly chosen File), `currentUrl` (what is saved) and `removed`.
 */
const props = withDefaults(defineProps<{
  label: string
  file: File | null
  currentUrl?: string | null
  removed?: boolean
  accept?: string
  maxMb?: number
  hint?: string
  round?: boolean
  inputId: string
}>(), { currentUrl: null, removed: false, accept: 'image/png,image/jpeg,image/webp', maxMb: 2, hint: '', round: false })

const emit = defineEmits<{
  (e: 'update:file', f: File | null): void
  (e: 'update:removed', v: boolean): void
}>()

const input = ref<HTMLInputElement>()
const dragging = ref(false)
const error = ref('')
const preview = ref<string | null>(null)

const allowed = computed(() => props.accept.split(',').map((s) => s.trim()))
const shownUrl = computed(() => preview.value ?? (props.removed ? null : props.currentUrl))
const hasImage = computed(() => !!shownUrl.value)

watch(() => props.file, (f) => {
  if (preview.value) URL.revokeObjectURL(preview.value)
  preview.value = f ? URL.createObjectURL(f) : null
}, { immediate: true })
onBeforeUnmount(() => { if (preview.value) URL.revokeObjectURL(preview.value) })

function pick(f?: File | null) {
  error.value = ''
  if (!f) return
  const okType = allowed.value.some((a) => a === f.type || (a.endsWith('/*') && f.type.startsWith(a.slice(0, -1))) || (a === 'image/x-icon' && f.name.endsWith('.ico')))
  if (!okType) { error.value = `Unsupported file type. Use ${allowed.value.map((a) => a.split('/')[1]).join(', ')}.`; return }
  if (f.size > props.maxMb * 1024 * 1024) { error.value = `File is too large. Maximum ${props.maxMb} MB.`; return }
  emit('update:file', f)
  emit('update:removed', false)
}

function onDrop(e: DragEvent) { dragging.value = false; pick(e.dataTransfer?.files?.[0]) }
function onChange(e: Event) { const el = e.target as HTMLInputElement; pick(el.files?.[0]); el.value = '' }
function open() { input.value?.click() }
function remove() { error.value = ''; emit('update:file', null); emit('update:removed', true) }
function undo() { emit('update:removed', false) }
</script>

<template>
  <div class="dz-field">
    <label :for="inputId" class="dz-label">{{ label }}</label>

    <div
      class="dz" :class="{ dragging, round, filled: hasImage }" role="button" tabindex="0"
      :aria-label="hasImage ? `${label}: drag and drop or click to replace` : `${label}: drag and drop a file here or click`"
      @click="open" @keydown.enter.prevent="open" @keydown.space.prevent="open"
      @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="onDrop"
    >
      <img v-if="shownUrl" :src="shownUrl" :alt="`${label} preview`" class="dz-img" />
      <div v-else class="dz-empty"><Icon name="upload" :size="26" /><span>Drag and drop a file here or click</span></div>
      <span v-if="hasImage" class="dz-replace">Drag and drop or click to replace</span>
    </div>

    <input :id="inputId" ref="input" type="file" class="sr-only" :accept="accept" @change="onChange" />

    <div class="dz-meta">
      <span v-if="file" class="dz-name">{{ file.name }} · {{ Math.max(1, Math.round(file.size / 1024)) }} KB (not saved yet)</span>
      <span v-else-if="removed" class="dz-name">Will be removed when you save. <button type="button" class="link" @click="undo">Undo</button></span>
      <span v-else-if="hint" class="dz-hint">{{ hint }}</span>
      <button v-if="hasImage" type="button" class="btn btn-ghost btn-sm danger" @click="remove"><Icon name="trash" :size="14" /> Remove</button>
    </div>
    <p v-if="error" class="error-text" role="alert">{{ error }}</p>
  </div>
</template>

<style scoped>
.dz-field { display: grid; gap: 0.4rem; }
.dz-label { font-size: 0.85rem; font-weight: 600; color: var(--color-navy); }
.dz { position: relative; display: grid; place-items: center; min-height: 150px; padding: 1rem; border: 2px dashed var(--color-border); border-radius: 12px; background: var(--color-surface-2); color: var(--color-text-muted); cursor: pointer; text-align: center; transition: border-color 0.15s, background 0.15s; }
.dz:hover, .dz:focus-visible, .dz.dragging { border-color: var(--color-primary); background: var(--color-primary-soft); outline: none; }
.dz.round { width: 170px; height: 170px; min-height: 0; border-radius: 50%; padding: 0; overflow: hidden; }
.dz-empty { display: grid; gap: 0.4rem; justify-items: center; font-size: 0.85rem; padding: 0.5rem; }
.dz-img { max-width: 100%; max-height: 120px; object-fit: contain; }
.dz.round .dz-img { width: 100%; height: 100%; max-height: none; object-fit: cover; }
.dz-replace { position: absolute; left: 0; right: 0; bottom: 0; padding: 0.35rem; font-size: 0.75rem; background: rgba(15, 23, 42, 0.65); color: #fff; opacity: 0; transition: opacity 0.15s; }
.dz:hover .dz-replace, .dz:focus-visible .dz-replace { opacity: 1; }
.dz-meta { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; flex-wrap: wrap; min-height: 28px; }
.dz-name, .dz-hint { font-size: 0.8rem; color: var(--color-text-muted); }
.danger { color: var(--color-danger); }
.link { background: none; border: 0; color: var(--color-primary); cursor: pointer; text-decoration: underline; font: inherit; padding: 0; }
.sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); }
</style>
