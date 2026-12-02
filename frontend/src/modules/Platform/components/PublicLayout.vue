<script setup lang="ts">
import { ref } from 'vue'
import { useBrandingStore } from '@/modules/Settings/stores/branding'
import { useAuthStore } from '@/modules/Authentication/stores/auth'
import { site } from '../siteConfig'
import Icon from '@/components/Icon.vue'

import skybodLogo from '@/assets/images/branding/skybodpasslogo.png'

const branding = useBrandingStore()
const auth = useAuthStore()
const open = ref(false)
</script>

<template>
    <div class="site" id="top">

        <!-- Accessibility -->
        <a href="#main" class="skip">
            Skip to content
        </a>

        <!-- ==========================================
             TOP CONTACT BAR
        =========================================== -->

        <div class="topbar">
            <div class="container bar">

                <a :href="site.phoneHref">
                    {{ site.phone }}
                </a>

                <a :href="`mailto:${site.email}`">
                    {{ site.email }}
                </a>

            </div>
        </div>

        <!-- ==========================================
             WEBSITE HEADER
        =========================================== -->

        <header class="head">
            <div class="container bar">

                <!-- Skybod Care Pass Logo -->

                <RouterLink
                    to="/"
                    class="logo"
                    aria-label="Skybod Care Pass home"
                >
                    <img
                        :src="skybodLogo"
                        alt=""
                        class="brand-logo"
                    />

                    <span class="word">
                        <b>SKYBOD</b>
                        <small>HEALTHCARE</small>
                    </span>

                </RouterLink>

                <!-- Main Navigation -->

                <nav
                    class="nav"
                    :class="{ open }"
                    aria-label="Main navigation"
                >
                    <a
                        v-for="n in site.nav"
                        :key="n.href"
                        :href="n.href"
                        @click="open = false"
                    >
                        {{ n.label }}
                    </a>
                </nav>

                <!-- Authentication Actions -->

                <div class="actions">

                    <RouterLink
                        v-if="auth.isAuthenticated"
                        to="/admin"
                        class="btn btn-secondary"
                    >
                        Dashboard
                    </RouterLink>

                    <template v-else>

                        <RouterLink
                            to="/login"
                            class="btn btn-secondary"
                        >
                            Login
                        </RouterLink>

                        <a
                            :href="site.carerSignupUrl"
                            class="btn btn-primary"
                        >
                            Sign up
                        </a>

                    </template>

                    <!-- Mobile Navigation Button -->

                    <button
                        type="button"
                        class="burger"
                        :aria-expanded="open"
                        aria-label="Toggle menu"
                        @click="open = !open"
                    >
                        <Icon
                            :name="open ? 'x' : 'menu'"
                            :size="22"
                        />
                    </button>

                </div>

            </div>
        </header>

        <!-- ==========================================
             MAIN WEBSITE CONTENT
        =========================================== -->

        <main id="main">
            <RouterView />
        </main>

        <!-- ==========================================
             WEBSITE FOOTER
        =========================================== -->

        <footer class="foot">

            <div class="container grid">

                <!-- Company Branding -->

                <div>

                    <div class="logo light">

                        <img
                            :src="skybodLogo"
                            alt=""
                            class="brand-logo"
                        />

                        <span class="word">
                            <b>SKYBOD</b>
                            <small>CARE PASS</small>
                        </span>

                    </div>

                    <p class="tag">
                        Digital compliance passport for
                        self-employed carers and care
                        providers across the UK.
                    </p>

                </div>

                <!-- Quick Links -->

                <div>

                    <h4>Quick links</h4>

                    <a
                        v-for="n in site.nav"
                        :key="n.href"
                        :href="n.href"
                    >
                        {{ n.label }}
                    </a>

                </div>

                <!-- Contact Information -->

                <div>

                    <h4>Contact</h4>

                    <a :href="site.phoneHref">
                        {{ site.phone }}
                    </a>

                    <a :href="`mailto:${site.email}`">
                        {{ site.email }}
                    </a>

                    <RouterLink to="/login">
                        Staff and member login
                    </RouterLink>

                </div>

            </div>

            <!-- Legal Information -->

            <div class="container legal">

                <span>
                    {{ branding.footerText }}
                </span>

                <span>

                    <RouterLink to="/privacy">
                        Privacy Policy
                    </RouterLink>

                    ·

                    <RouterLink to="/terms">
                        Terms of Service
                    </RouterLink>

                </span>

            </div>

        </footer>

        <!-- ==========================================
             WHATSAPP FLOATING BUTTON
        =========================================== -->

        <a
            :href="site.whatsapp"
            class="wa"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Chat with us on WhatsApp"
        >
            <Icon
                name="message"
                :size="26"
            />
        </a>

    </div>
</template>

<style scoped>

/* ==========================================
   PUBLIC WEBSITE LAYOUT
========================================== */

.site {
    background: var(--color-bg);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    scroll-behavior: smooth;
}

main {
    flex: 1;
    min-width: 0;
}

/* ==========================================
   ACCESSIBILITY
========================================== */

.skip {
    position: absolute;
    left: -999px;
}

.skip:focus {
    left: 1rem;
    top: 1rem;
    z-index: 100;
    background: #ffffff;
    padding: 0.5rem 1rem;
}

/* ==========================================
   CONTAINER
========================================== */

:deep(.container) {
    width: min(1180px, 100% - 2rem);
    margin-inline: auto;
}

.container {
    width: min(1180px, 100% - 2rem);
    margin-inline: auto;
}

/* ==========================================
   TOP CONTACT BAR
========================================== */

.topbar {
    background: var(--color-navy);
    color: #cbd5e1;
    font-size: 0.85rem;
}

.topbar .bar {
    display: flex;
    justify-content: flex-end;
    gap: 1.5rem;
    padding: 0.45rem 0;
}

.topbar a {
    color: #cbd5e1;
    text-decoration: none;
}

.topbar a:hover {
    color: #ffffff;
}

/* ==========================================
   WEBSITE HEADER
========================================== */

.head {
    position: sticky;
    top: 0;
    z-index: 40;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(6px);
    border-bottom: 1px solid var(--color-border);
}

.head .bar {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    padding: 0.7rem 0;
}

/* ==========================================
   SKYBOD CARE PASS BRAND LOGO
========================================== */

.logo {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    flex-shrink: 0;
}

/* Header Logo */

.head .logo img.brand-logo {
    display: block;
    width: 55px;
    height: 55px;
    object-fit: contain;
    flex-shrink: 0;
    background: transparent;
}

/* Footer Logo */

.foot .logo img.brand-logo {
    display: block;
    width: 65px;
    height: 65px;
    object-fit: contain;
    flex-shrink: 0;
    background: transparent;
}

/* ==========================================
   BRAND TYPOGRAPHY
========================================== */

.logo .word {
    display: flex;
    flex-direction: column;
    justify-content: center;
    line-height: 1.15;
    white-space: nowrap;
}

.logo .word b {
    font-size: 22px;
    font-weight: 800;
    letter-spacing: 1.2px;
    color: #0F172A;
}

.logo .word small {
    margin-top: 3px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 2.5px;
    color: #005EB8;
}

/* Footer Brand Typography */

.foot .logo .word b {
    color: #FFFFFF;
}

.foot .logo .word small {
    color: #41B6E6;
}

/* ==========================================
   MAIN NAVIGATION
========================================== */

.nav {
    display: flex;
    gap: 1.4rem;
    margin-left: auto;
}

.nav a {
    color: var(--color-navy);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 0.3rem 0;
    border-bottom: 2px solid transparent;
    white-space: nowrap;
    transition:
        color 200ms ease,
        border-color 200ms ease;
}

.nav a:hover {
    color: var(--color-primary);
    border-bottom-color: var(--color-secondary);
}

/* ==========================================
   AUTHENTICATION ACTIONS
========================================== */

.actions {
    display: flex;
    gap: 0.6rem;
    align-items: center;
    flex-shrink: 0;
}

/* ==========================================
   MOBILE MENU BUTTON
========================================== */

.burger {
    display: none;
    background: none;
    border: 0;
    color: var(--color-navy);
    cursor: pointer;
    padding: 0.4rem;
}

/* ==========================================
   WEBSITE FOOTER
========================================== */

.foot {
    background: var(--color-navy);
    color: #cbd5e1;
    margin-top: 4rem;
}

.foot .grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr 1fr;
    gap: 2rem;
    padding: 3rem 0 2rem;
}

.foot h4 {
    color: #ffffff;
    margin: 0 0 0.8rem;
}

.foot a {
    display: block;
    color: #cbd5e1;
    text-decoration: none;
    padding: 0.2rem 0;
    transition: color 200ms ease;
}

.foot a:hover {
    color: #ffffff;
}

.tag {
    max-width: 22rem;
    margin-top: 1rem;
    line-height: 1.7;
}

/* ==========================================
   FOOTER LEGAL INFORMATION
========================================== */

.legal {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
    padding: 1.1rem 0 1.5rem;
    font-size: 0.85rem;
}

.legal a {
    display: inline;
    color: #cbd5e1;
}

/* ==========================================
   WHATSAPP FLOATING BUTTON
========================================== */

.wa {
    position: fixed;
    right: 1.1rem;
    bottom: 1.1rem;
    z-index: 60;
    width: 54px;
    height: 54px;
    border-radius: 50%;
    background: var(--color-success);
    color: #ffffff;
    display: grid;
    place-items: center;
    box-shadow: 0 6px 20px rgba(5, 150, 105, 0.45);
    transition: transform 200ms ease;
}

.wa:hover {
    transform: scale(1.06);
}

/* ==========================================
   RESPONSIVE — SMALL DESKTOP
========================================== */

@media (max-width: 1100px) {

    .head .bar {
        gap: 1rem;
    }

    .nav {
        gap: 0.9rem;
    }

    .nav a {
        font-size: 0.88rem;
    }

}

/* ==========================================
   RESPONSIVE — TABLET NAVIGATION
========================================== */

@media (max-width: 900px) {

    .burger {
        display: block;
    }

    .nav {
        position: absolute;
        left: 0;
        right: 0;
        top: 100%;
        background: #ffffff;
        flex-direction: column;
        gap: 0;
        padding: 0.5rem 1rem 1rem;
        border-bottom: 1px solid var(--color-border);
        display: none;
        margin: 0;
    }

    .nav.open {
        display: flex;
    }

    .nav a {
        padding: 0.7rem 0;
    }

    .actions {
        margin-left: auto;
    }

}

/* ==========================================
   RESPONSIVE — FOOTER
========================================== */

@media (max-width: 800px) {

    .foot .grid {
        grid-template-columns: 1fr;
    }

}

/* ==========================================
   RESPONSIVE — MOBILE BRANDING
========================================== */

@media (max-width: 767px) {

    .head .logo img.brand-logo {
        width: 42px;
        height: 42px;
    }

    .foot .logo img.brand-logo {
        width: 55px;
        height: 55px;
    }

    .logo {
        gap: 8px;
    }

    .logo .word b {
        font-size: 18px;
    }

    .logo .word small {
        font-size: 10px;
        letter-spacing: 2px;
    }

}

/* ==========================================
   RESPONSIVE — SMALL MOBILE
========================================== */

@media (max-width: 520px) {

    .actions .btn-secondary {
        display: none;
    }

    .head .bar {
        gap: 0.5rem;
    }

    .actions {
        gap: 0.35rem;
    }

    .topbar .bar {
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.4rem 1rem;
        font-size: 0.78rem;
    }

    .wa {
        width: 48px;
        height: 48px;
        right: 0.8rem;
        bottom: 0.8rem;
    }

}

/* ==========================================
   ACCESSIBILITY — REDUCED MOTION
========================================== */

@media (prefers-reduced-motion: reduce) {

    .site {
        scroll-behavior: auto;
    }

    .nav a,
    .foot a,
    .wa {
        transition: none;
    }

    .wa:hover {
        transform: none;
    }

}

</style>