<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/modules/Authentication/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const signOut = async () => { await auth.logout(); router.push({ name: 'login' }) }
</script>

<template>
  <div class="card box">
    <h1>Access restricted</h1>
    <p>Your account does not have permission to open this page. If you need access, ask a Super Admin to assign you the right role.</p>
    <p class="muted">Signed in as {{ auth.user?.email }} ({{ auth.roles.join(', ') || 'no role assigned' }}).</p>
    <button class="btn btn-secondary" @click="signOut">Sign out</button>
  </div>
</template>

<style scoped>
.box { max-width: 520px; margin: 3rem auto; text-align: center; }
.muted { color: var(--color-text-muted); }
</style>
