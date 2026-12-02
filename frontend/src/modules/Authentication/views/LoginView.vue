<script setup lang="ts">
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useBrandingStore } from '@/modules/Settings/stores/branding'

const auth = useAuthStore()
const branding = useBrandingStore()
const router = useRouter()
const route = useRoute()

const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

/** Only follow redirects that stay inside the admin portal (prevents open redirects). */
const target = () => {
  const r = String(route.query.redirect ?? '')
  return r.startsWith('/admin') ? r : '/admin'
}

async function submit() {
  error.value = ''
  loading.value = true
  try {
    await auth.login(email.value, password.value)
    router.push(target())
  } catch (e: any) {
    error.value = e.response?.data?.errors?.email?.[0] ?? (e.response?.status === 429 ? 'Too many attempts. Please wait a minute and try again.' : 'Unable to sign in.')
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <main class="login">
    <section class="brand">
      <img v-if="branding.loginLogoUrl" :src="branding.loginLogoUrl" :alt="branding.appTitle" class="logo-img" />
      <div v-else class="logo">sp</div>
      <h1>{{ branding.appTitle }}</h1>
      <p>Workforce, compliance and franchise management for healthcare.</p>
      <RouterLink to="/" class="back">← Back to website</RouterLink>
    </section>

    <section class="panel">
      <form class="card form" @submit.prevent="submit">
        <h2>Sign in</h2>
        <div class="field">
          <label for="email">Email</label>
          <input id="email" v-model="email" class="input" type="email" autocomplete="username" required />
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input id="password" v-model="password" class="input" type="password" autocomplete="current-password" required />
        </div>
        <p v-if="error" class="error-text" role="alert">{{ error }}</p>
        <button class="btn btn-primary" style="width: 100%" :disabled="loading">{{ loading ? 'Signing in…' : 'Sign in' }}</button>
      </form>
      <p v-if="branding.footerText" class="foot">{{ branding.footerText }}</p>
    </section>
  </main>
</template>

<style scoped>
.login { min-height: 100%; display: grid; grid-template-columns: 1fr 1fr; }
.brand { background: linear-gradient(160deg, var(--color-navy), var(--color-primary)); color: #fff; display: flex; flex-direction: column; justify-content: center; padding: 4rem; }
.brand h1 { color: #fff; font-size: 2.25rem; }
.brand p { color: #cfe6ff; max-width: 28rem; }
.logo { width: 48px; height: 48px; border-radius: 12px; background: var(--color-secondary); color: var(--color-navy); display: grid; place-items: center; font-weight: 700; margin-bottom: 1rem; border-bottom: 3px solid var(--color-success); }
.logo-img { max-width: 220px; max-height: 90px; object-fit: contain; align-self: flex-start; background: #fff; border-radius: 12px; padding: 8px 12px; margin-bottom: 1.25rem; }
.back { color: #cfe6ff; margin-top: 1.5rem; }
.panel { display: grid; align-content: center; justify-items: center; gap: 1rem; padding: 1rem; }
.form { width: min(400px, 92vw); }
.foot { color: var(--color-text-muted); font-size: 0.8rem; text-align: center; }
@media (max-width: 800px) { .login { grid-template-columns: 1fr; } .brand { padding: 2rem; } }
</style>
