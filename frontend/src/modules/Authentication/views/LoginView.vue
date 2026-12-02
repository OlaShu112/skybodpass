<script setup lang="ts">
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useBrandingStore } from '@/modules/Settings/stores/branding'
import skybodLogo from '@/assets/images/branding/skybodpasslogo.png'

const auth = useAuthStore()
const branding = useBrandingStore()
const router = useRouter()
const route = useRoute()

const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

/*
|--------------------------------------------------------------------------
| Admin Portal Redirect
|--------------------------------------------------------------------------
*/

const target = () => {
    const r = String(route.query.redirect ?? '')
    return r.startsWith('/admin') ? r : '/admin'
}

/*
|--------------------------------------------------------------------------
| User Authentication
|--------------------------------------------------------------------------
*/

async function submit() {
    error.value = ''
    loading.value = true

    try {
        await auth.login(email.value, password.value)
        router.push(target())

    } catch (e: any) {
        error.value =
            e.response?.data?.errors?.email?.[0] ??
            (
                e.response?.status === 429
                    ? 'Too many attempts. Please wait a minute and try again.'
                    : 'Unable to sign in.'
            )

    } finally {
        loading.value = false
    }
}
</script>

<template>
    <main class="login">

        <!-- Skybod Healthcare Branding -->

        <section class="brand">

            <img
                :src="branding.loginLogoUrl || skybodLogo"
                alt="Skybod Healthcare logo"
                class="logo-img"
            />

            <h1>Skybod Healthcare</h1>

            <p>
                Workforce, compliance and franchise
                management for healthcare.
            </p>

            <RouterLink to="/" class="back">
                ← Back to website
            </RouterLink>

        </section>

        <!-- Login Panel -->

        <section class="panel">

            <form
                class="card form"
                @submit.prevent="submit"
            >

                <h2>Sign in</h2>

                <div class="field">

                    <label for="email">Email</label>

                    <input
                        id="email"
                        v-model="email"
                        class="input"
                        type="email"
                        autocomplete="username"
                        required
                    />

                </div>

                <div class="field">

                    <label for="password">Password</label>

                    <input
                        id="password"
                        v-model="password"
                        class="input"
                        type="password"
                        autocomplete="current-password"
                        required
                    />

                </div>

                <p
                    v-if="error"
                    class="error-text"
                    role="alert"
                >
                    {{ error }}
                </p>

                <button
                    type="submit"
                    class="btn btn-primary"
                    style="width: 100%"
                    :disabled="loading"
                >
                    {{ loading ? 'Signing in…' : 'Sign in' }}
                </button>

            </form>

            <p
                v-if="branding.footerText"
                class="foot"
            >
                {{ branding.footerText }}
            </p>

        </section>

    </main>
</template>

<style scoped>

/* Login Layout */

.login {
    min-height: 100%;
    display: grid;
    grid-template-columns: 1fr 1fr;
}

/* Branding Section */

.brand {
    background: linear-gradient(
        160deg,
        var(--color-navy),
        var(--color-primary)
    );
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 4rem;
}

/* Skybod Healthcare Logo */

.logo-img {
    display: block;
    width: 90px;
    height: 90px;
    object-fit: contain;
    align-self: flex-start;
    background: transparent;
    border: none;
    border-radius: 0;
    box-shadow: none;
    padding: 0;
    margin-bottom: 1.25rem;
}

/* Company Name */

.brand h1 {
    color: #fff;
    font-size: 2.25rem;
    font-weight: 700;
}

/* Company Description */

.brand p {
    color: #cfe6ff;
    max-width: 28rem;
}

/* Back to Website */

.back {
    color: #cfe6ff;
    margin-top: 1.5rem;
}

/* Login Panel */

.panel {
    display: grid;
    align-content: center;
    justify-items: center;
    gap: 1rem;
    padding: 1rem;
}

/* Login Form */

.form {
    width: min(400px, 92vw);
}

/* Copyright */

.foot {
    color: var(--color-text-muted);
    font-size: 0.8rem;
    text-align: center;
}

/* Responsive Layout */

@media (max-width: 800px) {

    .login {
        grid-template-columns: 1fr;
    }

    .brand {
        padding: 2rem;
    }

    .logo-img {
        width: 70px;
        height: 70px;
    }

    .brand h1 {
        font-size: 1.85rem;
    }

}

</style>