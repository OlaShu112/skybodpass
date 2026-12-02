
<script setup lang="ts">

import carersImage from '@/assets/images/website/solutions/carers.jpeg'
import providersImage from '@/assets/images/website/solutions/providers.jpeg'
import recruitmentImage from '@/assets/images/website/solutions/recruitment-partners.jpeg'
import franchiseImage from '@/assets/images/website/solutions/franchise-business.jpeg'
/*
|--------------------------------------------------------------------------
| Skybod Care Pass
|--------------------------------------------------------------------------
| Healthcare Solutions Section
|--------------------------------------------------------------------------
|
| Presents the four primary healthcare solutions through reusable,
| responsive and accessible photographic solution cards.
|
| Architecture:
| - Vue 3 Composition API
| - TypeScript interfaces
| - Reusable SolutionCard component
| - Data-driven rendering
| - Responsive grid system
| - Accessible semantic structure
| - Scoped healthcare brand styling
|
*/

import SolutionCard from './SolutionCard.vue'

/*
|--------------------------------------------------------------------------
| TypeScript Interfaces
|--------------------------------------------------------------------------
*/

interface HealthcareSolution {
    id: string
    title: string
    description: string
    image: string
    imageAlt: string
    imagePosition: string
    icon: string
    category: string
    href: string
    linkLabel: string
}

/*
|--------------------------------------------------------------------------
| Healthcare Solutions
|--------------------------------------------------------------------------
*/

const solutions: ReadonlyArray<HealthcareSolution> = [
    {
        id: 'healthcare-workers',

        title: 'Carers & Healthcare Workers',

        description:
            'Take control of your healthcare career. Build your digital compliance passport, manage your professional documents and discover suitable healthcare opportunities.',

        image:
            carersImage,

        imageAlt:
            'Healthcare professional supporting an elderly resident',

        imagePosition: 'center center',

        icon: 'user-check',

        category: 'For Professionals',

        href: '#carers',

        linkLabel: 'Learn more',
    },

    {
        id: 'care-providers',

        title: 'Care Providers',

        description:
            'Simplify recruitment, review workforce compliance and connect with healthcare professionals through one centralised platform.',

        image:
            providersImage,

        imageAlt:
            'Care provider management team working with healthcare professionals',

        imagePosition: 'center center',

        icon: 'building',

        category: 'For Organisations',

        href: '#providers',

        linkLabel: 'Learn more',
    },

    {
        id: 'recruitment-partners',

        title: 'Recruitment Partners',

        description:
            'Explore opportunities to connect healthcare talent with employers, coordinate recruitment activities and develop professional partnerships.',

        image:
            recruitmentImage,

        imageAlt:
            'Healthcare recruitment consultant meeting a professional candidate',

        imagePosition: 'center center',

        icon: 'user',

        category: 'For Partners',

        href: '#recruitment',

        linkLabel: 'Learn more',
    },

    {
        id: 'franchise-business',

        title: 'Franchise & Business',

        description:
            'Discover healthcare franchise opportunities, business development partnerships and connected digital management solutions.',

        image:
            franchiseImage,

        imageAlt:
            'Healthcare business professionals discussing organisational development',

        imagePosition: 'center center',

        icon: 'briefcase',

        category: 'For Businesses',

        href: '#franchise',

        linkLabel: 'Learn more',
    },
]
</script>

<template>
    <section
        id="who"
        class="healthcare-solutions"
        aria-labelledby="healthcare-solutions-heading"
    >
        <div class="healthcare-solutions__container">

            <!-- Section Heading -->

            <header class="healthcare-solutions__header">

                <!-- Section Eyebrow -->

                <div class="healthcare-solutions__eyebrow">

                    <span
                        class="healthcare-solutions__eyebrow-line"
                        aria-hidden="true"
                    ></span>

                    <span>Our Solutions</span>

                    <span
                        class="healthcare-solutions__eyebrow-line"
                        aria-hidden="true"
                    ></span>

                </div>

                <!-- Main Section Title -->

                <h2
                    id="healthcare-solutions-heading"
                    class="healthcare-solutions__title"
                >
                    Connecting every part

                    <span class="healthcare-solutions__highlight">
                        of healthcare.
                    </span>
                </h2>

                <!-- Section Description -->

                <p class="healthcare-solutions__description">
                    One connected platform designed around
                    the needs of healthcare professionals,
                    care providers, recruitment partners
                    and businesses.
                </p>

            </header>

            <!-- Healthcare Solution Cards -->

            <ul class="healthcare-solutions__grid">

                <li
                    v-for="solution in solutions"
                    :key="solution.id"
                    class="healthcare-solutions__item"
                >
                    <SolutionCard
                        :id="solution.id"
                        :title="solution.title"
                        :description="solution.description"
                        :image="solution.image"
                        :image-alt="solution.imageAlt"
                        :image-position="solution.imagePosition"
                        :icon="solution.icon"
                        :category="solution.category"
                        :href="solution.href"
                        :link-label="solution.linkLabel"
                    />
                </li>

            </ul>

            <!-- Section Footer -->

            <div class="healthcare-solutions__footer">

                <div class="healthcare-solutions__support">

                    <div
                        class="healthcare-solutions__support-icon"
                        aria-hidden="true"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="28"
                            height="28"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path
                                d="M21 11.5a8.38 8.38 0 0 1-.9 3.8
                                8.5 8.5 0 0 1-7.6 4.7
                                8.38 8.38 0 0 1-3.8-.9
                                L3 21l1.9-5.7
                                a8.38 8.38 0 0 1-.9-3.8
                                8.5 8.5 0 0 1 4.7-7.6
                                8.38 8.38 0 0 1 3.8-.9
                                h.5a8.48 8.48 0 0 1 8 8z"
                            />

                            <path d="M9 12h.01" />
                            <path d="M12 12h.01" />
                            <path d="M15 12h.01" />
                        </svg>
                    </div>

                    <div class="healthcare-solutions__support-content">

                        <h3>
                            Not sure which solution is right for you?
                        </h3>

                        <p>
                            Speak to our team to discover how
                            Skybod Care Pass can support your
                            healthcare journey.
                        </p>

                    </div>

                </div>

                <!-- Contact Button -->

                <a
                    href="#contact"
                    class="healthcare-solutions__contact-button"
                >
                    <span>Talk to Our Team</span>

                    <svg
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
    </section>
</template>

<style scoped>
/*
|--------------------------------------------------------------------------
| Section Design Tokens
|--------------------------------------------------------------------------
*/

.healthcare-solutions {
    --solutions-primary: var(
        --color-primary,
        #005eb8
    );

    --solutions-secondary: var(
        --color-secondary,
        #41b6e6
    );

    --solutions-navy: var(
        --color-navy,
        #0f172a
    );

    --solutions-text: #64748b;

    --solutions-white: #ffffff;

    --solutions-background: #f0f7ff;

    --solutions-border: #dce7f3;

    --solutions-gap: 24px;

    position: relative;

    display: block;

    width: 100%;
    min-width: 0;

    padding: 100px 0;

    background: var(--solutions-white);

    box-sizing: border-box;

    font-family:
        Inter,
        -apple-system,
        BlinkMacSystemFont,
        'Segoe UI',
        sans-serif;

    scroll-margin-top: 110px;
}

/*
|--------------------------------------------------------------------------
| Main Container
|--------------------------------------------------------------------------
*/

.healthcare-solutions__container {
    width: min(
        1320px,
        calc(100% - 96px)
    );

    min-width: 0;

    margin-inline: auto;

    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| Section Header
|--------------------------------------------------------------------------
*/

.healthcare-solutions__header {
    display: flex;

    flex-direction: column;

    align-items: center;

    max-width: 900px;

    margin: 0 auto 52px;

    text-align: center;
}

/*
|--------------------------------------------------------------------------
| Section Eyebrow
|--------------------------------------------------------------------------
*/

.healthcare-solutions__eyebrow {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 12px;

    margin-bottom: 20px;

    color: var(--solutions-primary);

    font-size: 0.78rem;

    font-weight: 700;

    line-height: 1.6;

    letter-spacing: 0.14em;

    text-transform: uppercase;
}

.healthcare-solutions__eyebrow-line {
    display: inline-block;

    flex-shrink: 0;

    width: 30px;
    height: 2px;

    background: var(--solutions-secondary);
}

/*
|--------------------------------------------------------------------------
| Section Title
|--------------------------------------------------------------------------
*/

.healthcare-solutions__title {
    max-width: 850px;

    margin: 0 0 22px;

    color: var(--solutions-navy);

    font-size: clamp(
        2rem,
        3.5vw,
        3.2rem
    );

    font-weight: 750;

    line-height: 1.2;

    letter-spacing: -0.04em;

    overflow-wrap: break-word;
}

.healthcare-solutions__highlight {
    color: var(--solutions-primary);
}

/*
|--------------------------------------------------------------------------
| Section Description
|--------------------------------------------------------------------------
*/

.healthcare-solutions__description {
    max-width: 760px;

    margin: 0;

    color: var(--solutions-text);

    font-size: 1.05rem;

    font-weight: 400;

    line-height: 1.85;
}

/*
|--------------------------------------------------------------------------
| Healthcare Solutions Grid
|--------------------------------------------------------------------------
*/

.healthcare-solutions__grid {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    align-items: stretch;

    gap: var(--solutions-gap);

    margin: 0;
    padding: 0;

    list-style: none;
}

/*
|--------------------------------------------------------------------------
| Individual Grid Item
|--------------------------------------------------------------------------
*/

.healthcare-solutions__item {
    display: flex;

    flex-direction: column;

    min-width: 0;

    height: 100%;

    margin: 0;
    padding: 0;
}

.healthcare-solutions__item > * {
    flex: 1;

    min-width: 0;
}

/*
|--------------------------------------------------------------------------
| Section Footer
|--------------------------------------------------------------------------
*/

.healthcare-solutions__footer {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 28px;

    margin-top: 44px;

    padding: 28px 32px;

    background: var(--solutions-background);

    border: 1px solid var(--solutions-border);

    border-radius: 12px;

    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| Support Information
|--------------------------------------------------------------------------
*/

.healthcare-solutions__support {
    display: flex;

    align-items: center;

    gap: 20px;

    min-width: 0;
}

.healthcare-solutions__support-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 62px;
    height: 62px;

    background: #e0eeff;

    border: 1px solid rgba(0, 94, 184, 0.08);

    border-radius: 14px;

    color: var(--solutions-primary);
}

.healthcare-solutions__support-content {
    display: flex;

    flex-direction: column;

    gap: 7px;

    min-width: 0;
}

.healthcare-solutions__support-content h3 {
    margin: 0;

    color: var(--solutions-navy);

    font-size: 1.1rem;

    font-weight: 700;

    line-height: 1.5;

    letter-spacing: -0.02em;
}

.healthcare-solutions__support-content p {
    max-width: 650px;

    margin: 0;

    color: var(--solutions-text);

    font-size: 0.9rem;

    font-weight: 400;

    line-height: 1.7;
}

/*
|--------------------------------------------------------------------------
| Contact Button
|--------------------------------------------------------------------------
*/

.healthcare-solutions__contact-button {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    gap: 14px;

    min-height: 54px;

    padding: 14px 24px;

    background: var(--solutions-primary);

    border: 1px solid var(--solutions-primary);

    border-radius: 8px;

    color: var(--solutions-white);

    font-size: 0.9rem;

    font-weight: 600;

    line-height: 1.5;

    text-align: center;

    text-decoration: none;

    box-sizing: border-box;

    transition:
        background-color 220ms ease,
        border-color 220ms ease,
        box-shadow 220ms ease,
        transform 220ms ease;
}

.healthcare-solutions__contact-button svg {
    flex-shrink: 0;

    transition: transform 220ms ease;
}

.healthcare-solutions__contact-button:hover {
    background: #004b94;

    border-color: #004b94;

    color: var(--solutions-white);

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(0, 94, 184, 0.18);
}

.healthcare-solutions__contact-button:hover svg {
    transform: translateX(3px);
}

/*
|--------------------------------------------------------------------------
| Keyboard Accessibility
|--------------------------------------------------------------------------
*/

.healthcare-solutions__contact-button:focus-visible {
    outline: 3px solid var(--solutions-primary);

    outline-offset: 5px;
}

/*
|--------------------------------------------------------------------------
| Large Desktop
|--------------------------------------------------------------------------
*/

@media (min-width: 1600px) {
    .healthcare-solutions {
        --solutions-gap: 28px;

        padding: 120px 0;
    }

    .healthcare-solutions__header {
        margin-bottom: 60px;
    }

    .healthcare-solutions__footer {
        margin-top: 50px;

        padding: 32px 36px;
    }
}

/*
|--------------------------------------------------------------------------
| Laptop
|--------------------------------------------------------------------------
*/

@media (max-width: 1199px) {
    .healthcare-solutions {
        --solutions-gap: 24px;

        padding: 85px 0;
    }

    .healthcare-solutions__container {
        width: calc(100% - 80px);
    }

    .healthcare-solutions__grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .healthcare-solutions__header {
        margin-bottom: 44px;
    }
}

/*
|--------------------------------------------------------------------------
| Tablet
|--------------------------------------------------------------------------
*/

@media (max-width: 991px) {
    .healthcare-solutions {
        padding: 75px 0;
    }

    .healthcare-solutions__container {
        width: calc(100% - 56px);
    }

    .healthcare-solutions__description {
        font-size: 1rem;
    }

    .healthcare-solutions__footer {
        flex-direction: column;

        align-items: flex-start;

        gap: 22px;

        padding: 26px;
    }

    .healthcare-solutions__contact-button {
        align-self: flex-start;
    }
}

/*
|--------------------------------------------------------------------------
| Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 767px) {
    .healthcare-solutions {
        --solutions-gap: 24px;

        padding: 60px 0;

        scroll-margin-top: 80px;
    }

    .healthcare-solutions__container {
        width: calc(100% - 40px);
    }

    .healthcare-solutions__header {
        margin-bottom: 34px;
    }

    .healthcare-solutions__eyebrow {
        gap: 9px;

        margin-bottom: 16px;

        font-size: 0.7rem;

        letter-spacing: 0.11em;
    }

    .healthcare-solutions__eyebrow-line {
        width: 22px;
    }

    .healthcare-solutions__title {
        margin-bottom: 18px;

        font-size: clamp(
            1.9rem,
            6vw,
            2.5rem
        );

        letter-spacing: -0.03em;
    }

    .healthcare-solutions__description {
        font-size: 0.95rem;

        line-height: 1.75;
    }

    .healthcare-solutions__grid {
        grid-template-columns: 1fr;
    }

    .healthcare-solutions__footer {
        align-items: stretch;

        gap: 22px;

        margin-top: 30px;

        padding: 24px 20px;
    }

    .healthcare-solutions__support {
        flex-direction: column;

        align-items: center;

        gap: 16px;

        text-align: center;
    }

    .healthcare-solutions__support-icon {
        width: 56px;
        height: 56px;
    }

    .healthcare-solutions__support-content h3 {
        font-size: 1rem;
    }

    .healthcare-solutions__support-content p {
        font-size: 0.85rem;
    }

    .healthcare-solutions__contact-button {
        align-self: stretch;

        width: 100%;
    }
}

/*
|--------------------------------------------------------------------------
| Small Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 375px) {
    .healthcare-solutions__container {
        width: calc(100% - 32px);
    }

    .healthcare-solutions__title {
        font-size: 1.8rem;
    }

    .healthcare-solutions__footer {
        padding: 20px 16px;
    }
}

/*
|--------------------------------------------------------------------------
| Reduced Motion Accessibility
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {
    .healthcare-solutions__contact-button,
    .healthcare-solutions__contact-button svg {
        transition: none;
    }

    .healthcare-solutions__contact-button:hover,
    .healthcare-solutions__contact-button:hover svg {
        transform: none;
    }
}

/*
|--------------------------------------------------------------------------
| Print Styling
|--------------------------------------------------------------------------
*/

@media print {
    .healthcare-solutions {
        padding: 30px 0;

        background: #ffffff;
    }

    .healthcare-solutions__container {
        width: 100%;
    }

    .healthcare-solutions__header {
        margin-bottom: 24px;
    }

    .healthcare-solutions__grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 16px;
    }

    .healthcare-solutions__item {
        break-inside: avoid;
    }

    .healthcare-solutions__footer {
        display: none;
    }
}
</style>

