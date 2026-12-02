
<script setup lang="ts">

import healthcareWorkforce from '@/assets/images/website/hero/healthcare-workforce.jpeg'
import careProviders from '@/assets/images/website/hero/care-providers.jpeg'
import digitalCarePassport from '@/assets/images/website/hero/digital-care-passport.jpeg'
import healthcareBusiness from '@/assets/images/website/hero/healthcare-business.jpeg'
/*
|--------------------------------------------------------------------------
| Skybod Care Pass
|--------------------------------------------------------------------------
| Public Homepage Hero Slider
|--------------------------------------------------------------------------
|
| Responsive healthcare hero carousel.
|
| Features:
| - Automatic slide rotation
| - Manual navigation
| - Accessible pagination
| - Pause and resume controls
| - Reduced motion support
| - Touch gesture navigation
| - Image loading fallbacks
| - Existing website configuration integration
|
*/

import {
    computed,
    onMounted,
    onBeforeUnmount,
    ref,
    watch,
} from 'vue'

import { site } from '../../siteConfig'

/*
|--------------------------------------------------------------------------
| TypeScript Interfaces
|--------------------------------------------------------------------------
*/

interface HeroSlide {
    id: number
    eyebrow: string
    title: string
    highlight: string
    description: string
    image: string
    imageAlt: string
    imagePosition: string
    primaryLabel: string
    primaryHref: string
    secondaryLabel: string
    secondaryHref: string
}

/*
|--------------------------------------------------------------------------
| Slider Configuration
|--------------------------------------------------------------------------
*/

const AUTOPLAY_INTERVAL = 6000
const SWIPE_THRESHOLD = 50

/*
|--------------------------------------------------------------------------
| Hero Slide Content
|--------------------------------------------------------------------------
*/

const slides: HeroSlide[] = [
    {
        id: 1,

        eyebrow: 'Connected Healthcare Workforce',

        title: 'Empowering people.',

        highlight: 'Connecting care.',

        description:
            'One intelligent platform for healthcare professionals, care providers, compliance and business management.',

        image:
            healthcareWorkforce,

        imageAlt:
            'Healthcare professional supporting an elderly resident',

        imagePosition: 'center center',

        primaryLabel: 'Become a Carer',

        primaryHref: site.carerSignupUrl,

        secondaryLabel: 'Explore Our Solutions',

        secondaryHref: '#who',
    },

    {
        id: 2,

        eyebrow: 'Care Provider Solutions',

        title: 'Build a workforce',

        highlight: 'you can trust.',

        description:
            'Connect with healthcare professionals, simplify recruitment and make informed workforce decisions with clear compliance information.',

        image:
            careProviders,

        imageAlt:
            'Healthcare professionals working together in a care environment',

        imagePosition: 'center center',

        primaryLabel: 'Book a Free Demo',

        primaryHref: site.demoUrl,

        secondaryLabel: 'Discover Provider Solutions',

        secondaryHref: '#providers',
    },

    {
        id: 3,

        eyebrow: 'Digital Care Passport',

        title: 'Your compliance.',

        highlight: 'Your opportunities.',

        description:
            'Manage your professional documents, track verification progress and build a digital compliance passport that supports your healthcare career.',

        image:
            digitalCarePassport,

        imageAlt:
            'Healthcare professional reviewing digital compliance information',

        imagePosition: 'center center',

        primaryLabel: 'Create Your Care Passport',

        primaryHref: site.carerSignupUrl,

        secondaryLabel: 'How It Works',

        secondaryHref: '#carers',
    },

    {
        id: 4,

        eyebrow: 'Healthcare Business Solutions',

        title: 'Building the future',

        highlight: 'of healthcare.',

        description:
            'Discover opportunities for healthcare organisations, recruitment partnerships and business development through connected digital technology.',

        image:
            healthcareBusiness,

        imageAlt:
            'Healthcare business professionals collaborating in a meeting',

        imagePosition: 'center center',

        primaryLabel: 'Talk to Our Team',

        primaryHref: '#contact',

        secondaryLabel: 'Explore Our Solutions',

        secondaryHref: '#who',
    },
]

/*
|--------------------------------------------------------------------------
| Reactive State
|--------------------------------------------------------------------------
*/

const activeIndex = ref(0)

const isPlaying = ref(true)

const isHovered = ref(false)

const hasFocus = ref(false)

const prefersReducedMotion = ref(false)

const isPageHidden = ref(false)

const failedImages = ref<number[]>([])

const touchStartX = ref(0)

const touchStartY = ref(0)

let autoplayTimer: ReturnType<typeof setInterval> | null = null

let motionQuery: MediaQueryList | null = null

/*
|--------------------------------------------------------------------------
| Computed Properties
|--------------------------------------------------------------------------
*/

const currentSlide = computed<HeroSlide>(
    () => slides[activeIndex.value] ?? slides[0]!,
)

const totalSlides = computed(
    () => slides.length,
)

const currentSlideNumber = computed(
    () => String(activeIndex.value + 1).padStart(2, '0'),
)

const totalSlideNumber = computed(
    () => String(totalSlides.value).padStart(2, '0'),
)

const canAutoplay = computed(
    () =>
        isPlaying.value &&
       // !isHovered.value &&
        !hasFocus.value &&
        !prefersReducedMotion.value &&
        !isPageHidden.value,
)

/*
|--------------------------------------------------------------------------
| Slide Navigation
|--------------------------------------------------------------------------
*/

function goToSlide(index: number): void {
    if (totalSlides.value === 0) {
        return
    }

    activeIndex.value =
        (index + totalSlides.value) % totalSlides.value
}

function nextSlide(): void {
    goToSlide(activeIndex.value + 1)
}

function previousSlide(): void {
    goToSlide(activeIndex.value - 1)
}

function selectSlide(index: number): void {
    stopAutoplay()

    goToSlide(index)

    startAutoplay()
}

function navigateNext(): void {
    selectSlide(activeIndex.value + 1)
}

function navigatePrevious(): void {
    selectSlide(activeIndex.value - 1)
}

/*
|--------------------------------------------------------------------------
| Automatic Rotation
|--------------------------------------------------------------------------
*/

function startAutoplay(): void {
    stopAutoplay()

    if (!canAutoplay.value) {
        return
    }

    autoplayTimer = setInterval(() => {
        nextSlide()
    }, AUTOPLAY_INTERVAL)
}

function stopAutoplay(): void {
    if (autoplayTimer !== null) {
        clearInterval(autoplayTimer)

        autoplayTimer = null
    }
}

function toggleAutoplay(): void {
    isPlaying.value = !isPlaying.value
}

/*
|--------------------------------------------------------------------------
| Mouse Interaction
|--------------------------------------------------------------------------
*/

function handleMouseEnter(): void {
    isHovered.value = true
}

function handleMouseLeave(): void {
    isHovered.value = false
}

/*
|--------------------------------------------------------------------------
| Keyboard Accessibility
|--------------------------------------------------------------------------
*/

function handleKeydown(event: KeyboardEvent): void {
    switch (event.key) {
        case 'ArrowLeft':
            event.preventDefault()
            navigatePrevious()
            break

        case 'ArrowRight':
            event.preventDefault()
            navigateNext()
            break

        case 'Home':
            event.preventDefault()
            selectSlide(0)
            break

        case 'End':
            event.preventDefault()
            selectSlide(totalSlides.value - 1)
            break
    }
}

function handleFocusIn(): void {
    hasFocus.value = true
}

function handleFocusOut(event: FocusEvent): void {
    const container = event.currentTarget as HTMLElement

    const nextTarget = event.relatedTarget

    if (
        nextTarget instanceof Node &&
        container.contains(nextTarget)
    ) {
        return
    }

    hasFocus.value = false
}

/*
|--------------------------------------------------------------------------
| Touch Gesture Navigation
|--------------------------------------------------------------------------
*/

function handleTouchStart(event: TouchEvent): void {
    const touch = event.changedTouches[0]

    if (!touch) {
        return
    }

    touchStartX.value = touch.clientX

    touchStartY.value = touch.clientY
}

function handleTouchEnd(event: TouchEvent): void {
    const touch = event.changedTouches[0]

    if (!touch) {
        return
    }

    const horizontalDistance =
        touchStartX.value - touch.clientX

    const verticalDistance =
        touchStartY.value - touch.clientY

    if (
        Math.abs(horizontalDistance) <
        Math.abs(verticalDistance)
    ) {
        return
    }

    if (
        Math.abs(horizontalDistance) <
        SWIPE_THRESHOLD
    ) {
        return
    }

    if (horizontalDistance > 0) {
        navigateNext()
    } else {
        navigatePrevious()
    }
}

/*
|--------------------------------------------------------------------------
| Image Error Handling
|--------------------------------------------------------------------------
*/

function handleImageError(slideId: number): void {
    if (!failedImages.value.includes(slideId)) {
        failedImages.value.push(slideId)
    }
}

function hasImageFailed(slideId: number): boolean {
    return failedImages.value.includes(slideId)
}

/*
|--------------------------------------------------------------------------
| Accessibility Preferences
|--------------------------------------------------------------------------
*/

function handleMotionPreference(
    event: MediaQueryListEvent,
): void {
    prefersReducedMotion.value = event.matches
}

function handleVisibilityChange(): void {
    isPageHidden.value = document.hidden
}

/*
|--------------------------------------------------------------------------
| Reactive Watchers
|--------------------------------------------------------------------------
*/

watch(canAutoplay, (enabled) => {
    if (enabled) {
        startAutoplay()
    } else {
        stopAutoplay()
    }
})

/*
|--------------------------------------------------------------------------
| Component Lifecycle
|--------------------------------------------------------------------------
*/

onMounted(() => {
    motionQuery = window.matchMedia(
        '(prefers-reduced-motion: reduce)',
    )

    prefersReducedMotion.value =
        motionQuery.matches

    motionQuery.addEventListener(
        'change',
        handleMotionPreference,
    )

    isPageHidden.value = document.hidden

    document.addEventListener(
        'visibilitychange',
        handleVisibilityChange,
    )

    startAutoplay()
})

onBeforeUnmount(() => {
    stopAutoplay()

    motionQuery?.removeEventListener(
        'change',
        handleMotionPreference,
    )

    document.removeEventListener(
        'visibilitychange',
        handleVisibilityChange,
    )
})
</script>

<template>
    <section
        id="hero"
        class="skybod-hero"
        aria-label="Skybod Care Pass introduction"
        aria-roledescription="carousel"
        @mouseenter="handleMouseEnter"
        @mouseleave="handleMouseLeave"
        @focusin="handleFocusIn"
        @focusout="handleFocusOut"
        @keydown="handleKeydown"
        @touchstart.passive="handleTouchStart"
        @touchend.passive="handleTouchEnd"
    >
        <!-- Background Photographs -->

        <div class="skybod-hero__backgrounds">
            <div
                v-for="(slide, index) in slides"
                :key="slide.id"
                class="skybod-hero__background"
                :class="{
                    'is-active': activeIndex === index,
                }"
                aria-hidden="true"
            >
                <img
                    v-if="!hasImageFailed(slide.id)"
                    :src="slide.image"
                    alt=""
                    class="skybod-hero__image"
                    :style="{
                        objectPosition: slide.imagePosition,
                    }"
                    :loading="index === 0 ? 'eager' : 'lazy'"
                    :fetchpriority="
                        index === 0 ? 'high' : 'low'
                    "
                    decoding="async"
                    @error="handleImageError(slide.id)"
                />

                <div
                    v-else
                    class="skybod-hero__fallback"
                ></div>
            </div>
        </div>

        <!-- Dark Photographic Overlay -->

        <div
            class="skybod-hero__overlay"
            aria-hidden="true"
        ></div>

        <!-- Decorative Elements -->

        <div
            class="skybod-hero__decoration"
            aria-hidden="true"
        ></div>

        <!-- Main Hero Content -->

        <div class="skybod-hero__container">
            <div
                class="skybod-hero__content"
                aria-roledescription="slide"
                role="group"
                :aria-label="
                    `${activeIndex + 1} of ${totalSlides}`
                "
                :aria-live="canAutoplay ? 'off' : 'polite'"
            >
                <Transition
                    name="hero-content"
                    mode="out-in"
                >
                    <div
                        :key="currentSlide.id"
                        class="skybod-hero__content-inner"
                    >
                        <!-- Eyebrow -->

                        <div class="skybod-hero__eyebrow">
                            <span
                                class="skybod-hero__eyebrow-line"
                                aria-hidden="true"
                            ></span>

                            <span>
                                {{ currentSlide.eyebrow }}
                            </span>
                        </div>

                        <!-- Main Heading -->

                        <h1 class="skybod-hero__title">
                            <span>
                                {{ currentSlide.title }}
                            </span>

                            <span
                                class="skybod-hero__highlight"
                            >
                                {{ currentSlide.highlight }}
                            </span>
                        </h1>

                        <!-- Description -->

                        <p class="skybod-hero__description">
                            {{ currentSlide.description }}
                        </p>

                        <!-- Action Buttons -->

                        <div class="skybod-hero__actions">
                            <a
                                :href="currentSlide.primaryHref"
                                class="
                                    skybod-hero__button
                                    skybod-hero__button--primary
                                "
                            >
                                <span>
                                    {{ currentSlide.primaryLabel }}
                                </span>

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="20"
                                    height="20"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </a>

                            <a
                                :href="currentSlide.secondaryHref"
                                class="
                                    skybod-hero__button
                                    skybod-hero__button--secondary
                                "
                            >
                                {{ currentSlide.secondaryLabel }}
                            </a>
                        </div>
                    </div>
                </Transition>
            </div>

            <!-- Slider Controls -->

            <div class="skybod-hero__controls">
                <!-- Slide Counter -->

                <div
                    class="skybod-hero__counter"
                    aria-hidden="true"
                >
                    <span
                        class="skybod-hero__counter-current"
                    >
                        {{ currentSlideNumber }}
                    </span>

                    <span
                        class="skybod-hero__counter-divider"
                    ></span>

                    <span
                        class="skybod-hero__counter-total"
                    >
                        {{ totalSlideNumber }}
                    </span>
                </div>

                <!-- Pagination -->

                <div
                    class="skybod-hero__pagination"
                    role="group"
                    aria-label="Choose a slide"
                >
                    <button
                        v-for="(slide, index) in slides"
                        :key="slide.id"
                        type="button"
                        class="skybod-hero__dot"
                        :class="{
                            'is-active': activeIndex === index,
                        }"
                        :aria-label="
                            `Show slide ${index + 1}: ${slide.eyebrow}`
                        "
                        :aria-current="
                            activeIndex === index
                                ? 'true'
                                : undefined
                        "
                        @click="selectSlide(index)"
                    >
                        <span></span>
                    </button>
                </div>

                <!-- Navigation Buttons -->

                <div class="skybod-hero__navigation">
                    <button
                        type="button"
                        class="skybod-hero__control-button"
                        aria-label="Previous slide"
                        @click="navigatePrevious"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="22"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </button>

                    <button
                        v-if="!prefersReducedMotion"
                        type="button"
                        class="skybod-hero__control-button"
                        :aria-label="
                            isPlaying
                                ? 'Pause automatic slide rotation'
                                : 'Resume automatic slide rotation'
                        "
                        @click="toggleAutoplay"
                    >
                        <!-- Pause Icon -->

                        <svg
                            v-if="isPlaying"
                            xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            aria-hidden="true"
                        >
                            <path d="M9 5v14" />
                            <path d="M15 5v14" />
                        </svg>

                        <!-- Play Icon -->

                        <svg
                            v-else
                            xmlns="http://www.w3.org/2000/svg"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="m8 5 12 7-12 7z" />
                        </svg>
                    </button>

                    <button
                        type="button"
                        class="skybod-hero__control-button"
                        aria-label="Next slide"
                        @click="navigateNext"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="22"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Bottom Brand Accent -->

        <div
            class="skybod-hero__accent"
            aria-hidden="true"
        ></div>
    </section>
</template>

<style scoped>
/*
|--------------------------------------------------------------------------
| Hero Design Tokens
|--------------------------------------------------------------------------
*/

.skybod-hero {
    --hero-primary: #005eb8;
    --hero-secondary: #41b6e6;
    --hero-navy: #0f172a;
    --hero-white: #ffffff;
    --hero-text: #e2e8f0;
    --hero-height: 720px;

    position: relative;
    isolation: isolate;
    display: flex;
    align-items: stretch;

    width: 100%;
    min-width: 0;
    min-height: var(--hero-height);

    overflow: hidden;

    background: var(--hero-navy);
    color: var(--hero-white);

    font-family:
        Inter,
        -apple-system,
        BlinkMacSystemFont,
        'Segoe UI',
        sans-serif;
}

/*
|--------------------------------------------------------------------------
| Background Photographs
|--------------------------------------------------------------------------
*/

.skybod-hero__backgrounds {
    position: absolute;
    inset: 0;
    z-index: -3;
    overflow: hidden;
}

.skybod-hero__background {
    position: absolute;
    inset: 0;

    opacity: 0;
    visibility: hidden;

    transition:
        opacity 900ms ease,
        visibility 900ms ease;
}

.skybod-hero__background.is-active {
    opacity: 1;
    visibility: visible;
}

.skybod-hero__image {
    display: block;

    width: 100%;
    height: 100%;

    object-fit: cover;

    transform: scale(1.04);

    transition: transform 7000ms ease-out;
}

.skybod-hero__background.is-active
.skybod-hero__image {
    transform: scale(1);
}

/*
|--------------------------------------------------------------------------
| Missing Image Fallback
|--------------------------------------------------------------------------
*/

.skybod-hero__fallback {
    position: absolute;
    inset: 0;

    background:
        radial-gradient(
            ellipse at 85% 20%,
            rgba(65, 182, 230, 0.3),
            transparent 55%
        ),
        linear-gradient(
            125deg,
            #0f172a 0%,
            #12345a 55%,
            #005eb8 100%
        );
}

/*
|--------------------------------------------------------------------------
| Photographic Overlay
|--------------------------------------------------------------------------
*/

.skybod-hero__overlay {
    position: absolute;
    inset: 0;
    z-index: -2;

    pointer-events: none;

    background:
        linear-gradient(
            90deg,
            rgba(15, 23, 42, 0.96) 0%,
            rgba(15, 23, 42, 0.88) 25%,
            rgba(15, 23, 42, 0.66) 50%,
            rgba(15, 23, 42, 0.24) 78%,
            rgba(15, 23, 42, 0.1) 100%
        ),
        linear-gradient(
            0deg,
            rgba(15, 23, 42, 0.65),
            transparent 35%
        );
}

/*
|--------------------------------------------------------------------------
| Decorative Elements
|--------------------------------------------------------------------------
*/

.skybod-hero__decoration {
    position: absolute;

    right: -180px;
    bottom: -350px;

    z-index: -1;

    width: 650px;
    height: 650px;

    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 50%;

    pointer-events: none;
}

/*
|--------------------------------------------------------------------------
| Content Container
|--------------------------------------------------------------------------
*/

.skybod-hero__container {
    position: relative;

    display: flex;
    flex-direction: column;
    justify-content: center;

    width: min(
        1320px,
        calc(100% - 96px)
    );

    min-width: 0;
    min-height: var(--hero-height);

    margin-inline: auto;

    padding-top: 70px;
    padding-bottom: 120px;

    box-sizing: border-box;
}

.skybod-hero__content {
    display: flex;
    align-items: center;

    width: 100%;
    max-width: 790px;

    min-height: 420px;
}

.skybod-hero__content-inner {
    width: 100%;
}

/*
|--------------------------------------------------------------------------
| Hero Eyebrow
|--------------------------------------------------------------------------
*/

.skybod-hero__eyebrow {
    display: flex;
    align-items: center;

    gap: 14px;

    margin-bottom: 26px;

    color: var(--hero-secondary);

    font-size: 0.78rem;
    font-weight: 700;
    line-height: 1.6;

    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.skybod-hero__eyebrow-line {
    flex-shrink: 0;

    display: inline-block;

    width: 38px;
    height: 2px;

    background: var(--hero-secondary);
}

/*
|--------------------------------------------------------------------------
| Hero Heading
|--------------------------------------------------------------------------
*/

.skybod-hero__title {
    display: flex;
    flex-direction: column;

    gap: 5px;

    max-width: 850px;

    margin: 0 0 26px;

    color: var(--hero-white);

    font-size: clamp(
        2.8rem,
        5.3vw,
        4.75rem
    );

    font-weight: 750;
    line-height: 1.1;

    letter-spacing: -0.045em;

    overflow-wrap: break-word;
}

.skybod-hero__highlight {
    display: block;

    color: var(--hero-secondary);
}

/*
|--------------------------------------------------------------------------
| Hero Description
|--------------------------------------------------------------------------
*/

.skybod-hero__description {
    max-width: 650px;

    margin: 0;

    color: var(--hero-text);

    font-size: clamp(
        1rem,
        1.4vw,
        1.2rem
    );

    font-weight: 400;
    line-height: 1.85;
}

/*
|--------------------------------------------------------------------------
| Hero Action Buttons
|--------------------------------------------------------------------------
*/

.skybod-hero__actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;

    gap: 16px;

    margin-top: 38px;
}

.skybod-hero__button {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 14px;

    min-height: 58px;

    padding: 16px 28px;

    border: 1px solid transparent;
    border-radius: 8px;

    box-sizing: border-box;

    font-family: inherit;
    font-size: 0.95rem;
    font-weight: 600;
    line-height: 1.4;

    text-align: center;
    text-decoration: none;

    cursor: pointer;

    transition:
        background-color 200ms ease,
        border-color 200ms ease,
        box-shadow 200ms ease,
        transform 200ms ease;
}

.skybod-hero__button--primary {
    background: var(--hero-primary);
    border-color: var(--hero-primary);

    color: var(--hero-white);

    box-shadow:
        0 8px 24px rgba(0, 94, 184, 0.25);
}

.skybod-hero__button--primary:hover {
    background: #004b94;
    border-color: #004b94;

    color: var(--hero-white);

    transform: translateY(-2px);

    box-shadow:
        0 12px 30px rgba(0, 94, 184, 0.35);
}

.skybod-hero__button--secondary {
    background: rgba(255, 255, 255, 0.06);

    border-color: rgba(255, 255, 255, 0.65);

    color: var(--hero-white);

    backdrop-filter: blur(8px);
}

.skybod-hero__button--secondary:hover {
    background: var(--hero-white);
    border-color: var(--hero-white);

    color: var(--hero-navy);

    transform: translateY(-2px);
}

.skybod-hero__button svg {
    flex-shrink: 0;
}

/*
|--------------------------------------------------------------------------
| Slider Controls
|--------------------------------------------------------------------------
*/

.skybod-hero__controls {
    position: absolute;

    right: 0;
    bottom: 38px;
    left: 0;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 24px;
}

/*
|--------------------------------------------------------------------------
| Slide Counter
|--------------------------------------------------------------------------
*/

.skybod-hero__counter {
    display: flex;
    align-items: center;

    gap: 12px;

    font-variant-numeric: tabular-nums;
}

.skybod-hero__counter-current {
    color: var(--hero-white);

    font-size: 1.4rem;
    font-weight: 600;
}

.skybod-hero__counter-divider {
    display: block;

    width: 42px;
    height: 1px;

    background: rgba(255, 255, 255, 0.45);
}

.skybod-hero__counter-total {
    color: #cbd5e1;

    font-size: 0.85rem;
    font-weight: 500;
}

/*
|--------------------------------------------------------------------------
| Pagination Indicators
|--------------------------------------------------------------------------
*/

.skybod-hero__pagination {
    display: flex;
    align-items: center;
    justify-content: center;

    gap: 5px;
}

.skybod-hero__dot {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: 28px;
    height: 36px;

    padding: 0;

    background: transparent;
    border: 0;
    border-radius: 20px;

    cursor: pointer;

    transition: width 250ms ease;
}

.skybod-hero__dot span {
    display: block;

    width: 9px;
    height: 9px;

    background: rgba(255, 255, 255, 0.55);
    border-radius: 20px;

    transition:
        width 250ms ease,
        background-color 250ms ease;
}

.skybod-hero__dot:hover span {
    background: var(--hero-white);
}

.skybod-hero__dot.is-active {
    width: 44px;
}

.skybod-hero__dot.is-active span {
    width: 36px;

    background: var(--hero-secondary);
}

/*
|--------------------------------------------------------------------------
| Navigation Buttons
|--------------------------------------------------------------------------
*/

.skybod-hero__navigation {
    display: flex;
    align-items: center;

    gap: 10px;
}

.skybod-hero__control-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: 48px;
    height: 48px;

    padding: 0;

    background: rgba(255, 255, 255, 0.08);

    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 50%;

    color: var(--hero-white);

    backdrop-filter: blur(8px);

    cursor: pointer;

    transition:
        background-color 200ms ease,
        border-color 200ms ease,
        color 200ms ease;
}

.skybod-hero__control-button:hover {
    background: var(--hero-white);
    border-color: var(--hero-white);

    color: var(--hero-navy);
}

/*
|--------------------------------------------------------------------------
| Brand Accent
|--------------------------------------------------------------------------
*/

.skybod-hero__accent {
    position: absolute;

    right: 0;
    bottom: 0;
    left: 0;

    height: 4px;

    background: linear-gradient(
        90deg,
        var(--hero-primary),
        var(--hero-secondary)
    );
}

/*
|--------------------------------------------------------------------------
| Content Transition
|--------------------------------------------------------------------------
*/

.hero-content-enter-active,
.hero-content-leave-active {
    transition:
        opacity 250ms ease,
        transform 250ms ease;
}

.hero-content-enter-from {
    opacity: 0;

    transform: translateY(18px);
}

.hero-content-leave-to {
    opacity: 0;

    transform: translateY(-12px);
}

/*
|--------------------------------------------------------------------------
| Accessibility
|--------------------------------------------------------------------------
*/

.skybod-hero__button:focus-visible,
.skybod-hero__control-button:focus-visible,
.skybod-hero__dot:focus-visible {
    outline: 3px solid var(--hero-secondary);
    outline-offset: 5px;
}

/*
|--------------------------------------------------------------------------
| Large Desktop
|--------------------------------------------------------------------------
*/

@media (min-width: 1600px) {
    .skybod-hero {
        --hero-height: 780px;
    }
}

/*
|--------------------------------------------------------------------------
| Laptop
|--------------------------------------------------------------------------
*/

@media (max-width: 1199px) {
    .skybod-hero {
        --hero-height: 680px;
    }

    .skybod-hero__container {
        width: calc(100% - 80px);
    }

    .skybod-hero__content {
        max-width: 690px;
    }
}

/*
|--------------------------------------------------------------------------
| Tablet
|--------------------------------------------------------------------------
*/

@media (max-width: 991px) {
    .skybod-hero {
        --hero-height: 650px;
    }

    .skybod-hero__container {
        width: calc(100% - 56px);
    }

    .skybod-hero__overlay {
        background: linear-gradient(
            90deg,
            rgba(15, 23, 42, 0.94),
            rgba(15, 23, 42, 0.76) 55%,
            rgba(15, 23, 42, 0.35)
        );
    }

    .skybod-hero__title {
        font-size: clamp(
            2.6rem,
            6vw,
            3.8rem
        );
    }
}

/*
|--------------------------------------------------------------------------
| Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 767px) {
    .skybod-hero {
        --hero-height: 690px;
    }

    .skybod-hero__container {
        width: calc(100% - 40px);

        padding-top: 48px;
        padding-bottom: 110px;
    }

    .skybod-hero__content {
        min-height: 440px;
    }

    .skybod-hero__overlay {
        background: linear-gradient(
            90deg,
            rgba(15, 23, 42, 0.92),
            rgba(15, 23, 42, 0.72)
        );
    }

    .skybod-hero__eyebrow {
        gap: 10px;

        margin-bottom: 20px;

        font-size: 0.7rem;

        letter-spacing: 0.11em;
    }

    .skybod-hero__eyebrow-line {
        width: 24px;
    }

    .skybod-hero__title {
        gap: 5px;

        margin-bottom: 22px;

        font-size: clamp(
            2.2rem,
            7.5vw,
            3.3rem
        );

        letter-spacing: -0.035em;
    }

    .skybod-hero__description {
        font-size: 1rem;
        line-height: 1.75;
    }

    .skybod-hero__actions {
        flex-direction: column;
        align-items: stretch;

        gap: 12px;

        margin-top: 28px;
    }

    .skybod-hero__button {
        width: 100%;

        min-height: 54px;

        padding: 14px 20px;
    }

    .skybod-hero__controls {
        bottom: 25px;

        gap: 10px;
    }

    .skybod-hero__counter {
        display: none;
    }

    .skybod-hero__control-button {
        width: 42px;
        height: 42px;
    }

    .skybod-hero__navigation {
        gap: 7px;
    }

    .skybod-hero__dot {
        width: 24px;
    }

    .skybod-hero__dot.is-active {
        width: 34px;
    }

    .skybod-hero__dot.is-active span {
        width: 28px;
    }
}

/*
|--------------------------------------------------------------------------
| Small Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 375px) {
    .skybod-hero__container {
        width: calc(100% - 32px);
    }

    .skybod-hero__title {
        font-size: 2rem;
    }

    .skybod-hero__description {
        font-size: 0.95rem;
    }

    .skybod-hero__button {
        font-size: 0.85rem;
    }
}

/*
|--------------------------------------------------------------------------
| Reduced Motion
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {
    .skybod-hero *,
    .skybod-hero *::before,
    .skybod-hero *::after {
        animation: none !important;
        transition: none !important;
    }

    .skybod-hero__image,
    .skybod-hero__button:hover {
        transform: none;
    }
}

/*
|--------------------------------------------------------------------------
| Print
|--------------------------------------------------------------------------
*/

@media print {
    .skybod-hero {
        min-height: auto;

        background: #ffffff;
        color: #0f172a;
    }

    .skybod-hero__container {
        min-height: auto;

        padding: 30px 0;
    }

    .skybod-hero__content {
        min-height: auto;
    }

    .skybod-hero__backgrounds,
    .skybod-hero__overlay,
    .skybod-hero__decoration,
    .skybod-hero__controls,
    .skybod-hero__actions,
    .skybod-hero__accent {
        display: none;
    }

    .skybod-hero__title,
    .skybod-hero__highlight,
    .skybod-hero__description,
    .skybod-hero__eyebrow {
        color: #0f172a;
    }
}
</style>

