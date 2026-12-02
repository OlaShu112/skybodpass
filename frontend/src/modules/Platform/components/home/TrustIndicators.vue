
<script setup lang="ts">
/*
|--------------------------------------------------------------------------
| Skybod Care Pass
|--------------------------------------------------------------------------
| Platform Trust Indicators
|--------------------------------------------------------------------------
|
| Public-facing healthcare platform capability indicators.
|
| Features:
| - Type-safe component data
| - Responsive grid layout
| - Reusable icon component
| - Accessible semantic markup
| - Healthcare brand colour integration
| - Scoped component styling
|
*/

import Icon from '@/components/Icon.vue'

/*
|--------------------------------------------------------------------------
| TypeScript Interfaces
|--------------------------------------------------------------------------
*/

interface TrustIndicator {
    id: string
    icon: string
    title: string
    description: string
}

/*
|--------------------------------------------------------------------------
| Platform Capability Indicators
|--------------------------------------------------------------------------
*/

const indicators: ReadonlyArray<TrustIndicator> = [
    {
        id: 'digital-compliance',

        icon: 'shield',

        title: 'Digital Compliance',

        description:
            'Centralised compliance management',
    },

    {
        id: 'connected-workforce',

        icon: 'user-check',

        title: 'Connected Workforce',

        description:
            'Connecting carers and providers',
    },

    {
        id: 'document-verification',

        icon: 'file-check',

        title: 'Document Verification',

        description:
            'Structured verification processes',
    },

    {
        id: 'healthcare-management',

        icon: 'building',

        title: 'Healthcare Management',

        description:
            'Integrated business solutions',
    },
]
</script>

<template>
    <section
        id="trust-indicators"
        class="trust-indicators"
        aria-label="Skybod Care Pass platform capabilities"
    >
        <div class="trust-indicators__container">

            <!-- Platform Capability List -->

            <ul class="trust-indicators__grid">

                <li
                    v-for="indicator in indicators"
                    :key="indicator.id"
                    class="trust-indicators__item"
                >

                    <!-- Capability Icon -->

                    <div
                        class="trust-indicators__icon"
                        aria-hidden="true"
                    >
                        <Icon
                            :name="indicator.icon"
                            :size="28"
                        />
                    </div>

                    <!-- Capability Information -->

                    <div class="trust-indicators__content">

                        <h2 class="trust-indicators__title">
                            {{ indicator.title }}
                        </h2>

                        <p class="trust-indicators__description">
                            {{ indicator.description }}
                        </p>

                    </div>

                </li>

            </ul>

        </div>
    </section>
</template>

<style scoped>
/*
|--------------------------------------------------------------------------
| Component Design Tokens
|--------------------------------------------------------------------------
*/

.trust-indicators {
    --trust-primary: var(
        --color-primary,
        #005eb8
    );

    --trust-secondary: var(
        --color-secondary,
        #41b6e6
    );

    --trust-navy: var(
        --color-navy,
        #0f172a
    );

    --trust-background: #f0f7ff;

    --trust-text: #64748b;

    --trust-border: #dce7f3;

    --trust-icon-background: #e0eeff;

    position: relative;

    display: block;

    width: 100%;
    min-width: 0;

    padding: 34px 0;

    background: var(--trust-background);

    border-bottom: 1px solid var(--trust-border);

    box-sizing: border-box;

    font-family:
        Inter,
        -apple-system,
        BlinkMacSystemFont,
        'Segoe UI',
        sans-serif;
}

/*
|--------------------------------------------------------------------------
| Main Container
|--------------------------------------------------------------------------
*/

.trust-indicators__container {
    width: min(
        1320px,
        calc(100% - 96px)
    );

    margin-inline: auto;

    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| Capability Grid
|--------------------------------------------------------------------------
*/

.trust-indicators__grid {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    align-items: stretch;

    gap: 0;

    margin: 0;
    padding: 0;

    list-style: none;
}

/*
|--------------------------------------------------------------------------
| Individual Capability
|--------------------------------------------------------------------------
*/

.trust-indicators__item {
    position: relative;

    display: flex;
    align-items: center;

    gap: 16px;

    min-width: 0;

    padding: 10px 24px;

    box-sizing: border-box;
}

.trust-indicators__item:first-child {
    padding-left: 0;
}

.trust-indicators__item:last-child {
    padding-right: 0;
}

/*
|--------------------------------------------------------------------------
| Vertical Separators
|--------------------------------------------------------------------------
*/

.trust-indicators__item:not(:last-child)::after {
    position: absolute;

    top: 12%;
    right: 0;
    bottom: 12%;

    width: 1px;

    background: var(--trust-border);

    content: '';
}

/*
|--------------------------------------------------------------------------
| Icon Container
|--------------------------------------------------------------------------
*/

.trust-indicators__icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 58px;
    height: 58px;

    background: var(--trust-icon-background);

    border: 1px solid rgba(0, 94, 184, 0.08);
    border-radius: 14px;

    color: var(--trust-primary);

    box-sizing: border-box;

    transition:
        background-color 220ms ease,
        border-color 220ms ease,
        color 220ms ease,
        transform 220ms ease;
}

.trust-indicators__icon :deep(svg) {
    display: block;

    flex-shrink: 0;
}

/*
|--------------------------------------------------------------------------
| Capability Content
|--------------------------------------------------------------------------
*/

.trust-indicators__content {
    display: flex;
    flex-direction: column;

    justify-content: center;

    gap: 5px;

    min-width: 0;
}

/*
|--------------------------------------------------------------------------
| Capability Title
|--------------------------------------------------------------------------
*/

.trust-indicators__title {
    margin: 0;

    color: var(--trust-navy);

    font-size: 0.95rem;

    font-weight: 700;

    line-height: 1.45;

    letter-spacing: -0.015em;

    overflow-wrap: break-word;
}

/*
|--------------------------------------------------------------------------
| Capability Description
|--------------------------------------------------------------------------
*/

.trust-indicators__description {
    margin: 0;

    color: var(--trust-text);

    font-size: 0.8rem;

    font-weight: 400;

    line-height: 1.65;

    overflow-wrap: break-word;
}

/*
|--------------------------------------------------------------------------
| Desktop Hover Interaction
|--------------------------------------------------------------------------
*/

@media (hover: hover) and (pointer: fine) {
    .trust-indicators__item:hover
    .trust-indicators__icon {
        background: var(--trust-primary);

        border-color: var(--trust-primary);

        color: #ffffff;

        transform: translateY(-3px);
    }
}

/*
|--------------------------------------------------------------------------
| Large Desktop
|--------------------------------------------------------------------------
*/

@media (min-width: 1600px) {
    .trust-indicators {
        padding: 40px 0;
    }

    .trust-indicators__item {
        gap: 20px;

        padding-inline: 28px;
    }

    .trust-indicators__icon {
        width: 64px;
        height: 64px;
    }

    .trust-indicators__title {
        font-size: 1rem;
    }

    .trust-indicators__description {
        font-size: 0.85rem;
    }
}

/*
|--------------------------------------------------------------------------
| Laptop
|--------------------------------------------------------------------------
*/

@media (max-width: 1199px) {
    .trust-indicators__container {
        width: calc(100% - 80px);
    }

    .trust-indicators__item {
        gap: 12px;

        padding-inline: 16px;
    }

    .trust-indicators__icon {
        width: 50px;
        height: 50px;

        border-radius: 12px;
    }

    .trust-indicators__title {
        font-size: 0.875rem;
    }

    .trust-indicators__description {
        font-size: 0.75rem;
    }
}

/*
|--------------------------------------------------------------------------
| Tablet
|--------------------------------------------------------------------------
*/

@media (max-width: 991px) {
    .trust-indicators {
        padding: 28px 0;
    }

    .trust-indicators__container {
        width: calc(100% - 56px);
    }

    .trust-indicators__grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 0;
    }

    .trust-indicators__item {
        padding: 20px;
    }

    .trust-indicators__item:first-child,
    .trust-indicators__item:last-child {
        padding: 20px;
    }

    .trust-indicators__item:nth-child(odd) {
        padding-left: 0;
    }

    .trust-indicators__item:nth-child(even) {
        padding-right: 0;
    }

    .trust-indicators__item:nth-child(even)::after {
        display: none;
    }

    .trust-indicators__item:nth-child(-n + 2) {
        border-bottom: 1px solid var(--trust-border);
    }

    .trust-indicators__icon {
        width: 56px;
        height: 56px;
    }

    .trust-indicators__title {
        font-size: 0.95rem;
    }

    .trust-indicators__description {
        font-size: 0.8rem;
    }
}

/*
|--------------------------------------------------------------------------
| Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 767px) {
    .trust-indicators {
        padding: 18px 0;
    }

    .trust-indicators__container {
        width: calc(100% - 40px);
    }

    .trust-indicators__grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .trust-indicators__item,
    .trust-indicators__item:first-child,
    .trust-indicators__item:last-child {
        flex-direction: column;

        align-items: center;

        justify-content: flex-start;

        gap: 12px;

        padding: 22px 12px;

        text-align: center;
    }

    .trust-indicators__content {
        align-items: center;

        gap: 6px;
    }

    .trust-indicators__icon {
        width: 52px;
        height: 52px;
    }

    .trust-indicators__title {
        font-size: 0.85rem;
    }

    .trust-indicators__description {
        font-size: 0.75rem;
    }
}

/*
|--------------------------------------------------------------------------
| Small Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 359px) {
    .trust-indicators__container {
        width: calc(100% - 32px);
    }

    .trust-indicators__grid {
        grid-template-columns: 1fr;
    }

    .trust-indicators__item,
    .trust-indicators__item:first-child,
    .trust-indicators__item:last-child {
        flex-direction: row;

        align-items: center;

        padding: 18px 0;

        text-align: left;
    }

    .trust-indicators__content {
        align-items: flex-start;
    }

    .trust-indicators__item::after {
        display: none;
    }

    .trust-indicators__item:not(:last-child) {
        border-bottom: 1px solid var(--trust-border);
    }
}

/*
|--------------------------------------------------------------------------
| Reduced Motion Accessibility
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {
    .trust-indicators__icon {
        transition: none;
    }

    .trust-indicators__item:hover
    .trust-indicators__icon {
        transform: none;
    }
}

/*
|--------------------------------------------------------------------------
| Print Styling
|--------------------------------------------------------------------------
*/

@media print {
    .trust-indicators {
        padding: 20px 0;

        background: #ffffff;

        break-inside: avoid;
    }

    .trust-indicators__container {
        width: 100%;
    }

    .trust-indicators__icon {
        background: #ffffff;

        border: 1px solid #dce7f3;

        color: #005eb8;
    }

    .trust-indicators__grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }
}
</style>
