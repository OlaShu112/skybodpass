<script setup lang="ts">
import { computed, watch } from 'vue'
import { useRoute } from 'vue-router'
import { navigation, adminPath } from '@/modules/Platform/navigation'
import { useBrandingStore } from '@/modules/Settings/stores/branding'
import { useUiStore } from '@/modules/Platform/stores/ui'
import { useAuthStore } from '@/modules/Authentication/stores/auth'
import { useDashboardStore } from '@/modules/Platform/stores/dashboard'
import Icon from './Icon.vue'

const route = useRoute()
const ui = useUiStore()
const auth = useAuthStore()
const dash = useDashboardStore()
const branding = useBrandingStore()

/*
|--------------------------------------------------------------------------
| Permission-Based Navigation
|--------------------------------------------------------------------------
*/

const groups = computed(() =>
    navigation
        .map((g) => ({
            ...g,
            items: g.items.filter((it) =>
                auth.can(it.permission)
            ),
        }))
        .filter((g) => g.items.length),
)

/*
|--------------------------------------------------------------------------
| Navigation State
|--------------------------------------------------------------------------
*/

const isOpen = (key: string) =>
    key in ui.openGroups
        ? ui.openGroups[key]
        : key === 'overview'

const isActive = (path: string) =>
    route.path === adminPath(path)

const hasActive = (g: { items: { path: string }[] }) =>
    g.items.some((it) => isActive(it.path))

/*
|--------------------------------------------------------------------------
| Keep Active Navigation Group Open
|--------------------------------------------------------------------------
*/

watch(
    () => route.path,
    () => {
        const g = groups.value.find(hasActive)

        if (g && !isOpen(g.key)) {
            ui.setGroup(g.key, true)
        }
    },
    { immediate: true },
)

/*
|--------------------------------------------------------------------------
| Expand Sidebar
|--------------------------------------------------------------------------
*/

function expandTo(key: string) {
    ui.collapsed = false
    ui.setGroup(key, true)
}
</script>

<template>
    <aside
        class="sidebar"
        :class="{ collapsed: ui.collapsed }"
        aria-label="Main navigation"
    >

        <!-- ==========================================
             SKYBOD HEALTHCARE BRANDING
        =========================================== -->

        <div
            class="brand"
            :class="{ 'brand-collapsed': ui.collapsed }"
            aria-label="Skybod Healthcare"
        >

            <!-- Uploaded Logo -->

            <img
                v-if="branding.appLogoUrl"
                :src="branding.appLogoUrl"
                alt=""
                class="brand-logo"
                :class="{ small: ui.collapsed }"
            />

            <!-- Company Name -->

            <div
                v-if="!ui.collapsed"
                class="brand-text"
            >
                <span class="brand-name">
                    SKYBOD
                </span>

                <span class="brand-sub">
                    HEALTHCARE
                </span>
            </div>

            <!-- Collapsed Fallback -->

            <span
                v-if="ui.collapsed && !branding.appLogoUrl"
                class="brand-mini"
            >
                SB
            </span>

        </div>

        <!-- ==========================================
             SIDEBAR NAVIGATION
        =========================================== -->

        <nav>

            <!-- Expanded Navigation -->

            <template v-if="!ui.collapsed">

                <section
                    v-for="g in groups"
                    :key="g.key"
                    class="group"
                >

                    <!-- Navigation Group Header -->

                    <button
                        type="button"
                        class="group-head"
                        :aria-expanded="isOpen(g.key)"
                        @click="ui.setGroup(g.key, !isOpen(g.key))"
                    >

                        <Icon
                            :name="g.icon"
                            :size="16"
                        />

                        <span class="grow">
                            {{ g.label }}
                        </span>

                        <Icon
                            :name="
                                isOpen(g.key)
                                    ? 'chevron-down'
                                    : 'chevron-right'
                            "
                            :size="14"
                        />

                    </button>

                    <!-- Navigation Items -->

                    <ul v-show="isOpen(g.key)">

                        <li
                            v-for="it in g.items"
                            :key="g.key + it.path + it.label"
                        >

                            <RouterLink
                                :to="adminPath(it.path)"
                                class="item"
                                :class="{ active: isActive(it.path) }"
                            >

                                <Icon
                                    :name="it.icon"
                                    :size="16"
                                />

                                <span class="grow">
                                    {{ it.label }}
                                </span>

                                <!-- Verification Queue Badge -->

                                <span
                                    v-if="
                                        it.path ===
                                            '/compliance/verification-queue'
                                        && dash.pending
                                    "
                                    class="count"
                                >
                                    {{ dash.pending }}
                                </span>

                                <!-- Coming Soon Badge -->

                                <span
                                    v-else-if="it.soon"
                                    class="soon"
                                >
                                    Soon
                                </span>

                            </RouterLink>

                        </li>

                    </ul>

                </section>

            </template>

            <!-- Collapsed Navigation -->

            <template v-else>

                <button
                    v-for="g in groups"
                    :key="g.key"
                    type="button"
                    class="mini"
                    :class="{ active: hasActive(g) }"
                    :title="g.label"
                    :aria-label="g.label"
                    @click="expandTo(g.key)"
                >

                    <Icon
                        :name="g.icon"
                        :size="20"
                    />

                </button>

            </template>

        </nav>

        <!-- ==========================================
             SIDEBAR COLLAPSE BUTTON
        =========================================== -->

        <button
            type="button"
            class="collapse"
            :aria-label="
                ui.collapsed
                    ? 'Expand sidebar'
                    : 'Collapse sidebar'
            "
            @click="ui.toggleCollapsed()"
        >

            <Icon
                :name="
                    ui.collapsed
                        ? 'chevrons-right'
                        : 'chevrons-left'
                "
                :size="18"
            />

            <span v-if="!ui.collapsed">
                Collapse
            </span>

        </button>

    </aside>
</template>

<style scoped>

/* ==========================================
   SIDEBAR LAYOUT
========================================== */

.sidebar {
    background: var(--color-sidebar);
    color: var(--color-sidebar-text);
    width: var(--sidebar-width);
    display: flex;
    flex-direction: column;
    height: 100vh;
    position: sticky;
    top: 0;
    flex-shrink: 0;
    transition: width 0.15s ease;
}

.sidebar.collapsed {
    width: var(--sidebar-collapsed);
}

/* ==========================================
   SKYBOD HEALTHCARE BRANDING
========================================== */

.brand {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 10px;
    min-height: 80px;
    padding: 1.15rem 1rem;
    line-height: 1.1;
    background: transparent;
    flex-shrink: 0;
    box-sizing: border-box;
}

/* ==========================================
   UPLOADED BRAND LOGO
========================================== */

.brand-logo {
    display: block;
    width: 46px;
    height: 46px;
    max-width: 46px;
    max-height: 46px;
    object-fit: contain;
    object-position: center;
    flex-shrink: 0;

    background: transparent;
    border: none;
    border-radius: 0;
    padding: 0;
    margin: 0;
    box-shadow: none;
}

/* ==========================================
   COMPANY NAME
========================================== */

.brand-text {
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 4px;
    min-width: 0;
    white-space: nowrap;
}

.brand-name {
    display: block;
    color: #FFFFFF;
    font-weight: 800;
    font-size: 1.45rem;
    letter-spacing: 0.04em;
    line-height: 1.05;
}

.brand-sub {
    display: block;
    color: #41B6E6;
    font-size: 0.68rem;
    font-weight: 600;
    letter-spacing: 0.18em;
    line-height: 1.2;
}

/* ==========================================
   COLLAPSED SIDEBAR BRANDING
========================================== */

.brand.brand-collapsed {
    justify-content: center;
    padding: 1rem 0.25rem;
    gap: 0;
}

.brand-logo.small {
    width: 36px;
    height: 36px;
    max-width: 36px;
    max-height: 36px;
    object-fit: contain;
    padding: 0;
    background: transparent;
}

.brand-mini {
    color: #FFFFFF;
    font-weight: 800;
    text-align: center;
    font-size: 1.1rem;
    letter-spacing: 0.04em;
}

/* ==========================================
   NAVIGATION CONTAINER
========================================== */

nav {
    flex: 1;
    overflow-y: auto;
    padding: 0.25rem 0.6rem 1rem;
}

/* ==========================================
   NAVIGATION GROUPS
========================================== */

.group {
    margin-top: 0.5rem;
}

.group-head {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 0.55rem;
    background: none;
    border: 0;
    color: #9db2e8;
    font: inherit;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 0.55rem 0.5rem;
    cursor: pointer;
    text-align: left;
}

.group-head:hover {
    color: #FFFFFF;
}

.grow {
    flex: 1;
}

ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

/* ==========================================
   NAVIGATION ITEMS
========================================== */

.item {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.5rem 0.7rem;
    border-radius: 8px;
    color: var(--color-sidebar-text);
    text-decoration: none;
    font-size: 0.9rem;
}

.item:hover {
    background: var(--color-sidebar-hover);
    color: #FFFFFF;
}

.item.active {
    background: rgba(255, 255, 255, 0.16);
    color: #FFFFFF;
    font-weight: 600;
}

/* ==========================================
   VERIFICATION QUEUE BADGE
========================================== */

.count {
    background: var(--color-secondary);
    color: var(--color-navy);
    border-radius: 999px;
    padding: 0 0.5rem;
    font-size: 0.75rem;
    font-weight: 700;
}

/* ==========================================
   COMING SOON BADGE
========================================== */

.soon {
    font-size: 0.62rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    opacity: 0.6;
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 4px;
    padding: 0 0.3rem;
}

/* ==========================================
   COLLAPSED NAVIGATION ITEMS
========================================== */

.mini {
    display: grid;
    place-items: center;
    width: 100%;
    padding: 0.75rem 0;
    background: none;
    border: 0;
    color: var(--color-sidebar-text);
    cursor: pointer;
    border-radius: 8px;
}

.mini:hover,
.mini.active {
    background: var(--color-sidebar-hover);
    color: #FFFFFF;
}

/* ==========================================
   COLLAPSE BUTTON
========================================== */

.collapse {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    margin: 0.5rem;
    padding: 0.55rem;
    background: var(--color-sidebar-hover);
    border: 0;
    border-radius: 8px;
    color: #FFFFFF;
    cursor: pointer;
    font: inherit;
    font-size: 0.85rem;
}

/* ==========================================
   RESPONSIVE DESIGN
========================================== */

@media (max-width: 800px) {

    .sidebar {
        display: none;
    }

}

/* ==========================================
   REDUCED MOTION ACCESSIBILITY
========================================== */

@media (prefers-reduced-motion: reduce) {

    .sidebar {
        transition: none;
    }

}

</style>