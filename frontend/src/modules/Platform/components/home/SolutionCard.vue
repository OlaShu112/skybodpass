
<script setup lang="ts">
/*
|--------------------------------------------------------------------------
| Skybod Care Pass
|--------------------------------------------------------------------------
| Reusable Healthcare Solution Card
|--------------------------------------------------------------------------
|
| A reusable public-facing solution card for healthcare professionals,
| care providers, recruitment partners and franchise businesses.
|
| Features:
| - Type-safe component properties
| - Responsive photographic layout
| - Image loading and error handling
| - Accessible navigation
| - Configurable icons and content
| - Optional category labels
| - Internal and external navigation
| - Scoped component styling
|
*/

import {
    computed,
    ref,
    watch,
} from 'vue'

import Icon from '@/components/Icon.vue'

/*
|--------------------------------------------------------------------------
| TypeScript Interfaces
|--------------------------------------------------------------------------
*/

interface SolutionCardProps {
    id: string
    title: string
    description: string
    image: string
    imageAlt: string
    icon: string
    href: string
    category?: string
    linkLabel?: string
    imagePosition?: string
    external?: boolean
}

/*
|--------------------------------------------------------------------------
| Component Properties
|--------------------------------------------------------------------------
*/

const props = withDefaults(
    defineProps<SolutionCardProps>(),
    {
        category: '',
        linkLabel: 'Learn more',
        imagePosition: 'center center',
        external: false,
    },
)

/*
|--------------------------------------------------------------------------
| Reactive State
|--------------------------------------------------------------------------
*/

const imageLoaded = ref(false)

const imageFailed = ref(false)

/*
|--------------------------------------------------------------------------
| Computed Properties
|--------------------------------------------------------------------------
*/

const headingId = computed(
    () => `solution-${props.id}-heading`,
)

const descriptionId = computed(
    () => `solution-${props.id}-description`,
)

const linkAriaLabel = computed(
    () => `${props.linkLabel} about ${props.title}`,
)

const linkTarget = computed(
    () => props.external ? '_blank' : undefined,
)

const linkRel = computed(
    () => props.external
        ? 'noopener noreferrer'
        : undefined,
)

/*
|--------------------------------------------------------------------------
| Image Loading
|--------------------------------------------------------------------------
*/

function handleImageLoad(): void {
    imageLoaded.value = true

    imageFailed.value = false
}

function handleImageError(): void {
    imageLoaded.value = false

    imageFailed.value = true
}

/*
|--------------------------------------------------------------------------
| Image Change Watcher
|--------------------------------------------------------------------------
*/

watch(
    () => props.image,
    () => {
        imageLoaded.value = false

        imageFailed.value = false
    },
)
</script>

<template>
    <article
        :id="`solution-${id}`"
        class="solution-card"
        :aria-labelledby="headingId"
        :aria-describedby="descriptionId"
    >
        <!-- Solution Photograph -->

        <div class="solution-card__media">

            <!-- Loading Placeholder -->

            <div
                v-if="!imageLoaded && !imageFailed"
                class="solution-card__placeholder"
                aria-hidden="true"
            ></div>

            <!-- Healthcare Photograph -->

            <img
                v-if="!imageFailed"
                :key="image"
                :src="image"
                :alt="imageAlt"
                class="solution-card__image"
                :class="{
                    'is-loaded': imageLoaded,
                }"
                :style="{
                    objectPosition: imagePosition,
                }"
                loading="lazy"
                decoding="async"
                width="640"
                height="420"
                @load="handleImageLoad"
                @error="handleImageError"
            />

            <!-- Image Fallback -->

            <div
                v-else
                class="solution-card__fallback"
                aria-hidden="true"
            >
                <div
                    class="solution-card__fallback-icon"
                >
                    <Icon
                        :name="icon"
                        :size="54"
                    />
                </div>
            </div>

            <!-- Photographic Overlay -->

            <div
                class="solution-card__image-overlay"
                aria-hidden="true"
            ></div>

            <!-- Optional Category -->

            <span
                v-if="category"
                class="solution-card__category"
            >
                {{ category }}
            </span>

        </div>

        <!-- Solution Content -->

        <div class="solution-card__body">

            <!-- Solution Icon -->

            <div
                class="solution-card__icon"
                aria-hidden="true"
            >
                <Icon
                    :name="icon"
                    :size="27"
                />
            </div>

            <!-- Solution Heading -->

            <h3
                :id="headingId"
                class="solution-card__title"
            >
                {{ title }}
            </h3>

            <!-- Solution Description -->

            <p
                :id="descriptionId"
                class="solution-card__description"
            >
                {{ description }}
            </p>

            <!-- Card Footer -->

            <div class="solution-card__footer">

                <a
                    :href="href"
                    :target="linkTarget"
                    :rel="linkRel"
                    :aria-label="linkAriaLabel"
                    class="solution-card__link"
                >
                    <span>
                        {{ linkLabel }}
                    </span>

                    <!-- External Link Icon -->

                    <svg
                        v-if="external"
                        xmlns="http://www.w3.org/2000/svg"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M13 5h6v6" />
                        <path d="m19 5-9 9" />
                        <path
                            d="M19 13v6H5V5h6"
                        />
                    </svg>

                    <!-- Internal Link Arrow -->

                    <svg
                        v-else
                        xmlns="http://www.w3.org/2000/svg"
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>

                </a>

            </div>

        </div>

    </article>
</template>

<style scoped>
/*
|--------------------------------------------------------------------------
| Solution Card Design Tokens
|--------------------------------------------------------------------------
*/

.solution-card {
    --solution-primary: var(
        --color-primary,
        #005eb8
    );

    --solution-secondary: var(
        --color-secondary,
        #41b6e6
    );

    --solution-navy: var(
        --color-navy,
        #0f172a
    );

    --solution-white: #ffffff;

    --solution-text: #64748b;

    --solution-border: #dce7f3;

    --solution-background: #f0f7ff;

    --solution-icon-background: #e8f2ff;

    --solution-radius: 14px;

    --solution-image-height: 240px;

    position: relative;

    display: flex;
    flex-direction: column;

    width: 100%;
    min-width: 0;
    height: 100%;

    overflow: hidden;

    background: var(--solution-white);

    border: 1px solid var(--solution-border);
    border-radius: var(--solution-radius);

    box-shadow:
        0 4px 12px rgba(15, 23, 42, 0.04);

    box-sizing: border-box;

    font-family:
        Inter,
        -apple-system,
        BlinkMacSystemFont,
        'Segoe UI',
        sans-serif;

    transition:
        transform 300ms ease,
        box-shadow 300ms ease,
        border-color 300ms ease;
}

/*
|--------------------------------------------------------------------------
| Photographic Media Container
|--------------------------------------------------------------------------
*/

.solution-card__media {
    position: relative;

    isolation: isolate;

    display: block;

    width: 100%;
    height: var(--solution-image-height);

    flex-shrink: 0;

    overflow: hidden;

    background: var(--solution-background);
}

/*
|--------------------------------------------------------------------------
| Healthcare Photograph
|--------------------------------------------------------------------------
*/

.solution-card__image {
    position: absolute;

    inset: 0;

    display: block;

    width: 100%;
    height: 100%;

    object-fit: cover;

    opacity: 0;

    transform: scale(1);

    transition:
        opacity 400ms ease,
        transform 600ms ease;
}

.solution-card__image.is-loaded {
    opacity: 1;
}

/*
|--------------------------------------------------------------------------
| Image Loading Placeholder
|--------------------------------------------------------------------------
*/

.solution-card__placeholder {
    position: absolute;

    inset: 0;

    background: linear-gradient(
        110deg,
        #e2ebf5 20%,
        #f0f7ff 45%,
        #e2ebf5 70%
    );

    background-size: 200% 100%;

    animation:
        solution-image-loading 1.6s
        ease-in-out infinite;
}

@keyframes solution-image-loading {
    from {
        background-position: 200% 0;
    }

    to {
        background-position: -200% 0;
    }
}

/*
|--------------------------------------------------------------------------
| Missing Image Fallback
|--------------------------------------------------------------------------
*/

.solution-card__fallback {
    position: absolute;

    inset: 0;

    display: flex;

    align-items: center;
    justify-content: center;

    background:
        radial-gradient(
            circle at 85% 15%,
            rgba(65, 182, 230, 0.4),
            transparent 55%
        ),
        linear-gradient(
            135deg,
            #e0eeff,
            #f0f7ff
        );
}

.solution-card__fallback-icon {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    width: 104px;
    height: 104px;

    background: rgba(255, 255, 255, 0.75);

    border: 1px solid rgba(0, 94, 184, 0.12);
    border-radius: 24px;

    color: var(--solution-primary);
}

/*
|--------------------------------------------------------------------------
| Photographic Overlay
|--------------------------------------------------------------------------
*/

.solution-card__image-overlay {
    position: absolute;

    inset: 0;

    z-index: 1;

    pointer-events: none;

    background: linear-gradient(
        0deg,
        rgba(15, 23, 42, 0.18),
        transparent 55%
    );
}

/*
|--------------------------------------------------------------------------
| Optional Category Label
|--------------------------------------------------------------------------
*/

.solution-card__category {
    position: absolute;

    top: 16px;
    left: 16px;

    z-index: 2;

    display: inline-flex;

    align-items: center;

    max-width: calc(100% - 32px);

    padding: 7px 12px;

    background: rgba(255, 255, 255, 0.94);

    border: 1px solid rgba(255, 255, 255, 0.6);
    border-radius: 5px;

    color: var(--solution-primary);

    font-size: 0.68rem;
    font-weight: 700;
    line-height: 1.4;

    letter-spacing: 0.055em;
    text-transform: uppercase;

    backdrop-filter: blur(8px);

    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| Solution Content
|--------------------------------------------------------------------------
*/

.solution-card__body {
    position: relative;

    z-index: 3;

    display: flex;
    flex-direction: column;

    flex: 1;

    min-width: 0;

    padding: 0 26px 26px;

    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| Solution Icon
|--------------------------------------------------------------------------
*/

.solution-card__icon {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    width: 62px;
    height: 62px;

    margin-top: -31px;
    margin-bottom: 22px;

    background: var(--solution-icon-background);

    border: 4px solid var(--solution-white);
    border-radius: 14px;

    color: var(--solution-primary);

    box-shadow:
        0 5px 15px rgba(0, 94, 184, 0.1);

    box-sizing: border-box;

    transition:
        background-color 250ms ease,
        color 250ms ease,
        transform 250ms ease;
}

.solution-card__icon :deep(svg) {
    display: block;

    flex-shrink: 0;
}

/*
|--------------------------------------------------------------------------
| Solution Heading
|--------------------------------------------------------------------------
*/

.solution-card__title {
    margin: 0 0 14px;

    color: var(--solution-navy);

    font-size: clamp(
        1.15rem,
        1.5vw,
        1.35rem
    );

    font-weight: 700;

    line-height: 1.4;

    letter-spacing: -0.025em;

    overflow-wrap: break-word;
}

/*
|--------------------------------------------------------------------------
| Solution Description
|--------------------------------------------------------------------------
*/

.solution-card__description {
    flex: 1;

    margin: 0 0 26px;

    color: var(--solution-text);

    font-size: 0.925rem;
    font-weight: 400;

    line-height: 1.8;

    overflow-wrap: break-word;
}

/*
|--------------------------------------------------------------------------
| Card Footer
|--------------------------------------------------------------------------
*/

.solution-card__footer {
    display: flex;

    align-items: center;

    margin-top: auto;

    padding-top: 20px;

    border-top: 1px solid var(--solution-border);
}

/*
|--------------------------------------------------------------------------
| Learn More Link
|--------------------------------------------------------------------------
*/

.solution-card__link {
    display: inline-flex;

    align-items: center;

    gap: 10px;

    min-height: 44px;

    color: var(--solution-primary);

    font-size: 0.9rem;
    font-weight: 700;

    line-height: 1.5;

    text-decoration: none;

    transition:
        color 200ms ease,
        gap 200ms ease;
}

.solution-card__link svg {
    display: block;

    flex-shrink: 0;

    transition: transform 200ms ease;
}

.solution-card__link:hover {
    color: #004b94;
}

.solution-card__link:hover span {
    text-decoration: underline;

    text-underline-offset: 4px;
}

.solution-card__link:hover svg {
    transform: translateX(4px);
}

/*
|--------------------------------------------------------------------------
| Desktop Hover Effects
|--------------------------------------------------------------------------
*/

@media (hover: hover) and (pointer: fine) {
    .solution-card:hover {
        transform: translateY(-7px);

        border-color: rgba(0, 94, 184, 0.3);

        box-shadow:
            0 16px 38px rgba(15, 23, 42, 0.11);
    }

    .solution-card:hover
    .solution-card__image {
        transform: scale(1.06);
    }

    .solution-card:hover
    .solution-card__icon {
        background: var(--solution-primary);

        color: var(--solution-white);

        transform: translateY(-3px);
    }
}

/*
|--------------------------------------------------------------------------
| Keyboard Accessibility
|--------------------------------------------------------------------------
*/

.solution-card:focus-within {
    border-color: var(--solution-primary);

    box-shadow:
        0 0 0 3px rgba(0, 94, 184, 0.1);
}

.solution-card__link:focus-visible {
    outline: 3px solid var(--solution-primary);

    outline-offset: 5px;

    border-radius: 3px;
}

/*
|--------------------------------------------------------------------------
| Large Desktop
|--------------------------------------------------------------------------
*/

@media (min-width: 1600px) {
    .solution-card {
        --solution-image-height: 260px;
    }

    .solution-card__body {
        padding-inline: 30px;

        padding-bottom: 30px;
    }

    .solution-card__title {
        font-size: 1.4rem;
    }

    .solution-card__description {
        font-size: 1rem;
    }
}

/*
|--------------------------------------------------------------------------
| Laptop
|--------------------------------------------------------------------------
*/

@media (max-width: 1199px) {
    .solution-card {
        --solution-image-height: 230px;
    }

    .solution-card__body {
        padding-inline: 24px;

        padding-bottom: 24px;
    }
}

/*
|--------------------------------------------------------------------------
| Tablet
|--------------------------------------------------------------------------
*/

@media (max-width: 991px) {
    .solution-card {
        --solution-image-height: 250px;
    }

    .solution-card__title {
        font-size: 1.25rem;
    }
}

/*
|--------------------------------------------------------------------------
| Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 767px) {
    .solution-card {
        --solution-image-height: 240px;

        --solution-radius: 12px;
    }

    .solution-card__body {
        padding-inline: 22px;

        padding-bottom: 22px;
    }

    .solution-card__icon {
        width: 58px;
        height: 58px;

        margin-top: -29px;
        margin-bottom: 18px;
    }

    .solution-card__title {
        font-size: 1.25rem;
    }

    .solution-card__description {
        margin-bottom: 20px;

        font-size: 0.9rem;
    }

    .solution-card__footer {
        padding-top: 14px;
    }
}

/*
|--------------------------------------------------------------------------
| Small Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 375px) {
    .solution-card {
        --solution-image-height: 210px;
    }

    .solution-card__body {
        padding-inline: 18px;

        padding-bottom: 18px;
    }

    .solution-card__title {
        font-size: 1.15rem;
    }
}

/*
|--------------------------------------------------------------------------
| Reduced Motion Accessibility
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {
    .solution-card,
    .solution-card__image,
    .solution-card__icon,
    .solution-card__link,
    .solution-card__link svg {
        transition: none;
    }

    .solution-card__placeholder {
        animation: none;
    }

    .solution-card:hover,
    .solution-card:hover
    .solution-card__image,
    .solution-card:hover
    .solution-card__icon,
    .solution-card__link:hover svg {
        transform: none;
    }
}

/*
|--------------------------------------------------------------------------
| Print Styling
|--------------------------------------------------------------------------
*/

@media print {
    .solution-card {
        break-inside: avoid;

        box-shadow: none;

        border: 1px solid #cbd5e1;
    }

    .solution-card__media {
        height: 150px;
    }

    .solution-card__placeholder {
        animation: none;
    }

    .solution-card__icon {
        box-shadow: none;
    }

    .solution-card__image-overlay {
        display: none;
    }
}
</style>
