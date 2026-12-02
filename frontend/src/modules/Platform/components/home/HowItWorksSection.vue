
<script setup lang="ts">
/*
|--------------------------------------------------------------------------
| Skybod Care Pass
|--------------------------------------------------------------------------
| Healthcare Onboarding Process
|--------------------------------------------------------------------------
|
| Public-facing healthcare professional onboarding journey.
|
| Features:
| - Six-stage onboarding process
| - Type-safe process configuration
| - Data-driven component rendering
| - Responsive process cards
| - Visual step indicators
| - Desktop process connectors
| - Existing registration URL integration
| - Accessible semantic markup
| - Scoped healthcare brand styling
|
*/

import { site } from '../../siteConfig'

import Icon from '@/components/Icon.vue'

/*
|--------------------------------------------------------------------------
| TypeScript Interfaces
|--------------------------------------------------------------------------
*/

interface OnboardingStep {
    id: string
    number: string
    icon: string
    title: string
    description: string
    highlights: ReadonlyArray<string>
}

/*
|--------------------------------------------------------------------------
| Healthcare Onboarding Steps
|--------------------------------------------------------------------------
*/

const steps: ReadonlyArray<OnboardingStep> = [
    {
        id: 'registration',

        number: '01',

        icon: 'user',

        title: 'Create your account',

        description:
            'Begin your healthcare journey by registering for a Skybod Care Pass professional account.',

        highlights: [
            'Account registration',
            'Contact information',
            'Account verification',
        ],
    },

    {
        id: 'professional-profile',

        number: '02',

        icon: 'user-check',

        title: 'Complete your profile',

        description:
            'Build your professional profile with your healthcare experience, qualifications and employment information.',

        highlights: [
            'Personal information',
            'Employment history',
            'Professional qualifications',
        ],
    },

    {
        id: 'document-upload',

        number: '03',

        icon: 'upload',

        title: 'Upload your documents',

        description:
            'Submit the professional credentials and supporting documentation required for your compliance assessment.',

        highlights: [
            'Identity and right to work',
            'DBS documentation',
            'Training and references',
        ],
    },

    {
        id: 'document-verification',

        number: '04',

        icon: 'shield',

        title: 'Document verification',

        description:
            'Authorised reviewers assess submitted documentation and identify any additional evidence that may be required.',

        highlights: [
            'Document review',
            'Evidence assessment',
            'Verification feedback',
        ],
    },

    {
        id: 'digital-passport',

        number: '05',

        icon: 'file-check',

        title: 'Build your care passport',

        description:
            'View your digital care passport and monitor the progress of your professional verification and compliance requirements.',

        highlights: [
            'Digital compliance profile',
            'Verification indicators',
            'Document expiry tracking',
        ],
    },

    {
        id: 'healthcare-opportunities',

        number: '06',

        icon: 'briefcase',

        title: 'Explore opportunities',

        description:
            'Discover suitable healthcare opportunities based on your professional profile and applicable provider requirements.',

        highlights: [
            'Healthcare opportunities',
            'Professional development',
            'Workforce connections',
        ],
    },
]
</script>

<template>
    <section
        id="how-it-works"
        class="onboarding-process"
        aria-labelledby="onboarding-process-heading"
    >
        <div class="onboarding-process__container">

            <!-- Section Header -->

            <header class="onboarding-process__header">

                <!-- Section Eyebrow -->

                <div class="onboarding-process__eyebrow">

                    <span
                        class="onboarding-process__eyebrow-line"
                        aria-hidden="true"
                    ></span>

                    <span>
                        How It Works
                    </span>

                    <span
                        class="onboarding-process__eyebrow-line"
                        aria-hidden="true"
                    ></span>

                </div>

                <!-- Section Heading -->

                <h2
                    id="onboarding-process-heading"
                    class="onboarding-process__heading"
                >
                    Your healthcare journey

                    <span>
                        starts here.
                    </span>
                </h2>

                <!-- Section Introduction -->

                <p class="onboarding-process__intro">
                    From creating your professional account
                    to building your digital care passport,
                    Skybod Care Pass is designed to simplify
                    your healthcare onboarding journey.
                </p>

            </header>

            <!-- Onboarding Process Grid -->

            <ol class="onboarding-process__grid">

                <li
                    v-for="(step, index) in steps"
                    :key="step.id"
                    class="onboarding-process__item"
                >

                    <article
                        class="onboarding-card"
                        :aria-labelledby="
                            `onboarding-${step.id}-heading`
                        "
                    >

                        <!-- Card Header -->

                        <div class="onboarding-card__header">

                            <!-- Process Icon -->

                            <div
                                class="onboarding-card__icon"
                                aria-hidden="true"
                            >
                                <Icon
                                    :name="step.icon"
                                    :size="30"
                                />
                            </div>

                            <!-- Step Number -->

                            <div
                                class="onboarding-card__number"
                                aria-hidden="true"
                            >
                                {{ step.number }}
                            </div>

                        </div>

                        <!-- Step Label -->

                        <span class="onboarding-card__step">
                            Step {{ index + 1 }}
                        </span>

                        <!-- Process Heading -->

                        <h3
                            :id="`onboarding-${step.id}-heading`"
                            class="onboarding-card__title"
                        >
                            {{ step.title }}
                        </h3>

                        <!-- Process Description -->

                        <p class="onboarding-card__description">
                            {{ step.description }}
                        </p>

                        <!-- Process Highlights -->

                        <ul class="onboarding-card__highlights">

                            <li
                                v-for="highlight in step.highlights"
                                :key="highlight"
                                class="onboarding-card__highlight"
                            >

                                <span
                                    class="onboarding-card__check"
                                    aria-hidden="true"
                                >
                                    <Icon
                                        name="check"
                                        :size="15"
                                    />
                                </span>

                                <span>
                                    {{ highlight }}
                                </span>

                            </li>

                        </ul>

                    </article>

                    <!-- Process Connector -->

                    <div
                        v-if="index < steps.length - 1"
                        class="onboarding-process__connector"
                        aria-hidden="true"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M5 12h14" />

                            <path d="m12 5 7 7-7 7" />
                        </svg>

                    </div>

                </li>

            </ol>

            <!-- Important Information -->

            <aside class="onboarding-process__notice">

                <div
                    class="onboarding-process__notice-icon"
                    aria-hidden="true"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle
                            cx="12"
                            cy="12"
                            r="9"
                        />

                        <path d="M12 11v5" />

                        <path d="M12 8h.01" />
                    </svg>
                </div>

                <div class="onboarding-process__notice-content">

                    <h3>
                        Professional verification matters
                    </h3>

                    <p>
                        Registration and document submission
                        do not automatically confirm employment
                        eligibility. Verification outcomes and
                        placement decisions remain subject to
                        applicable regulatory, professional
                        and provider requirements.
                    </p>

                </div>

            </aside>

            <!-- Registration Call to Action -->

            <div class="onboarding-process__footer">

                <h3>
                    Ready to take the first step?
                </h3>

                <p>
                    Start building your professional
                    healthcare profile with Skybod Care Pass.
                </p>

                <div class="onboarding-process__actions">

                    <!-- Registration Button -->

                    <a
                        :href="site.carerSignupUrl"
                        class="
                            onboarding-process__button
                            onboarding-process__button--primary
                        "
                    >

                        <span>
                            Start Your Healthcare Journey
                        </span>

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

                    <!-- Requirements Button -->

                    <a
                        href="#requirements"
                        class="
                            onboarding-process__button
                            onboarding-process__button--outline
                        "
                    >
                        View Requirements
                    </a>

                </div>

            </div>

        </div>
    </section>
</template>

<style scoped>
/*
|--------------------------------------------------------------------------
| Component Design Tokens
|--------------------------------------------------------------------------
*/

.onboarding-process {
    --process-primary: var(
        --color-primary,
        #005eb8
    );

    --process-secondary: var(
        --color-secondary,
        #41b6e6
    );

    --process-navy: #0f172a;

    --process-white: #ffffff;

    --process-background: #f0f7ff;

    --process-text: #64748b;

    --process-border: #dce7f3;

    --process-gap: 32px;

    position: relative;

    display: block;

    width: 100%;
    min-width: 0;

    padding: 110px 0;

    background: var(--process-white);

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

.onboarding-process__container {
    width: min(
        1320px,
        calc(100% - 96px)
    );

    margin-inline: auto;

    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| Section Header
|--------------------------------------------------------------------------
*/

.onboarding-process__header {
    display: flex;

    flex-direction: column;

    align-items: center;

    max-width: 850px;

    margin: 0 auto 56px;

    text-align: center;
}

/*
|--------------------------------------------------------------------------
| Section Eyebrow
|--------------------------------------------------------------------------
*/

.onboarding-process__eyebrow {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 12px;

    margin-bottom: 20px;

    color: var(--process-primary);

    font-size: 0.78rem;
    font-weight: 700;
    line-height: 1.6;

    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.onboarding-process__eyebrow-line {
    display: inline-block;

    flex-shrink: 0;

    width: 30px;
    height: 2px;

    background: var(--process-secondary);
}

/*
|--------------------------------------------------------------------------
| Section Heading
|--------------------------------------------------------------------------
*/

.onboarding-process__heading {
    margin: 0 0 22px;

    color: var(--process-navy);

    font-size: clamp(
        2rem,
        3.5vw,
        3.2rem
    );

    font-weight: 750;

    line-height: 1.2;

    letter-spacing: -0.04em;
}

.onboarding-process__heading span {
    color: var(--process-primary);
}

/*
|--------------------------------------------------------------------------
| Section Introduction
|--------------------------------------------------------------------------
*/

.onboarding-process__intro {
    max-width: 740px;

    margin: 0;

    color: var(--process-text);

    font-size: 1.05rem;

    line-height: 1.85;
}

/*
|--------------------------------------------------------------------------
| Onboarding Process Grid
|--------------------------------------------------------------------------
*/

.onboarding-process__grid {
    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    align-items: stretch;

    gap: var(--process-gap);

    margin: 0;
    padding: 0;

    list-style: none;
}

.onboarding-process__item {
    position: relative;

    display: flex;

    flex-direction: column;

    min-width: 0;

    height: 100%;
}

/*
|--------------------------------------------------------------------------
| Individual Onboarding Card
|--------------------------------------------------------------------------
*/

.onboarding-card {
    position: relative;

    display: flex;

    flex-direction: column;

    flex: 1;

    min-width: 0;

    padding: 30px;

    background: var(--process-background);

    border: 1px solid var(--process-border);

    border-radius: 14px;

    box-sizing: border-box;

    transition:
        background-color 250ms ease,
        border-color 250ms ease,
        box-shadow 250ms ease,
        transform 250ms ease;
}

/*
|--------------------------------------------------------------------------
| Card Header
|--------------------------------------------------------------------------
*/

.onboarding-card__header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 16px;

    margin-bottom: 26px;
}

/*
|--------------------------------------------------------------------------
| Process Icon
|--------------------------------------------------------------------------
*/

.onboarding-card__icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 64px;
    height: 64px;

    background: var(--process-primary);

    border-radius: 14px;

    color: var(--process-white);

    box-shadow:
        0 6px 18px rgba(0, 94, 184, 0.14);

    transition:
        transform 250ms ease,
        background-color 250ms ease;
}

.onboarding-card__icon :deep(svg) {
    display: block;

    flex-shrink: 0;
}

/*
|--------------------------------------------------------------------------
| Decorative Step Number
|--------------------------------------------------------------------------
*/

.onboarding-card__number {
    color: #b5cce5;

    font-size: clamp(
        2.5rem,
        4vw,
        3.5rem
    );

    font-weight: 800;

    line-height: 1;

    letter-spacing: -0.06em;

    font-variant-numeric: tabular-nums;

    user-select: none;
}

/*
|--------------------------------------------------------------------------
| Step Label
|--------------------------------------------------------------------------
*/

.onboarding-card__step {
    display: block;

    margin-bottom: 10px;

    color: var(--process-primary);

    font-size: 0.72rem;
    font-weight: 700;

    line-height: 1.5;

    letter-spacing: 0.1em;

    text-transform: uppercase;
}

/*
|--------------------------------------------------------------------------
| Process Title
|--------------------------------------------------------------------------
*/

.onboarding-card__title {
    margin: 0 0 14px;

    color: var(--process-navy);

    font-size: 1.3rem;
    font-weight: 700;

    line-height: 1.4;

    letter-spacing: -0.025em;

    overflow-wrap: break-word;
}

/*
|--------------------------------------------------------------------------
| Process Description
|--------------------------------------------------------------------------
*/

.onboarding-card__description {
    flex: 1;

    margin: 0 0 24px;

    color: var(--process-text);

    font-size: 0.9rem;

    line-height: 1.8;

    overflow-wrap: break-word;
}

/*
|--------------------------------------------------------------------------
| Process Highlights
|--------------------------------------------------------------------------
*/

.onboarding-card__highlights {
    display: flex;

    flex-direction: column;

    gap: 12px;

    margin: 0;
    padding: 20px 0 0;

    border-top: 1px solid var(--process-border);

    list-style: none;
}

.onboarding-card__highlight {
    display: flex;

    align-items: flex-start;

    gap: 10px;

    color: #334155;

    font-size: 0.82rem;

    line-height: 1.6;
}

/*
|--------------------------------------------------------------------------
| Highlight Check Icon
|--------------------------------------------------------------------------
*/

.onboarding-card__check {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 22px;
    height: 22px;

    background: #dcecff;

    border-radius: 50%;

    color: var(--process-primary);
}

/*
|--------------------------------------------------------------------------
| Desktop Process Connectors
|--------------------------------------------------------------------------
*/

.onboarding-process__connector {
    position: absolute;

    top: 50%;

    right: calc(
        -1 * var(--process-gap)
    );

    z-index: 2;

    display: flex;

    align-items: center;
    justify-content: center;

    width: var(--process-gap);
    height: 32px;

    color: var(--process-primary);

    transform: translateY(-50%);

    pointer-events: none;
}

.onboarding-process__item:nth-child(3n)
.onboarding-process__connector {
    display: none;
}

/*
|--------------------------------------------------------------------------
| Important Information Notice
|--------------------------------------------------------------------------
*/

.onboarding-process__notice {
    display: flex;

    align-items: flex-start;

    gap: 18px;

    margin-top: 32px;

    padding: 24px 28px;

    background: #f8fafc;

    border: 1px solid var(--process-border);

    border-left: 4px solid var(--process-primary);

    border-radius: 8px;

    box-sizing: border-box;
}

.onboarding-process__notice-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 44px;
    height: 44px;

    background: #e0eeff;

    border-radius: 10px;

    color: var(--process-primary);
}

.onboarding-process__notice-content {
    min-width: 0;
}

.onboarding-process__notice-content h3 {
    margin: 0 0 7px;

    color: var(--process-navy);

    font-size: 0.95rem;
    font-weight: 700;

    line-height: 1.5;
}

.onboarding-process__notice-content p {
    max-width: 1050px;

    margin: 0;

    color: var(--process-text);

    font-size: 0.85rem;

    line-height: 1.8;
}

/*
|--------------------------------------------------------------------------
| Section Footer
|--------------------------------------------------------------------------
*/

.onboarding-process__footer {
    display: flex;

    flex-direction: column;

    align-items: center;

    max-width: 800px;

    margin: 52px auto 0;

    text-align: center;
}

.onboarding-process__footer h3 {
    margin: 0 0 12px;

    color: var(--process-navy);

    font-size: clamp(
        1.4rem,
        2.5vw,
        1.8rem
    );

    font-weight: 700;

    line-height: 1.4;

    letter-spacing: -0.025em;
}

.onboarding-process__footer p {
    margin: 0;

    color: var(--process-text);

    font-size: 0.95rem;

    line-height: 1.8;
}

/*
|--------------------------------------------------------------------------
| Action Buttons
|--------------------------------------------------------------------------
*/

.onboarding-process__actions {
    display: flex;

    flex-wrap: wrap;

    align-items: center;
    justify-content: center;

    gap: 14px;

    margin-top: 26px;
}

.onboarding-process__button {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 12px;

    min-height: 54px;

    padding: 14px 24px;

    border: 1px solid transparent;

    border-radius: 8px;

    box-sizing: border-box;

    font-size: 0.9rem;
    font-weight: 600;

    line-height: 1.5;

    text-align: center;
    text-decoration: none;

    transition:
        background-color 220ms ease,
        border-color 220ms ease,
        color 220ms ease,
        box-shadow 220ms ease,
        transform 220ms ease;
}

/*
|--------------------------------------------------------------------------
| Primary Button
|--------------------------------------------------------------------------
*/

.onboarding-process__button--primary {
    background: var(--process-primary);

    border-color: var(--process-primary);

    color: var(--process-white);
}

.onboarding-process__button--primary:hover {
    background: #004b94;

    border-color: #004b94;

    color: var(--process-white);

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(0, 94, 184, 0.18);
}

/*
|--------------------------------------------------------------------------
| Outline Button
|--------------------------------------------------------------------------
*/

.onboarding-process__button--outline {
    background: transparent;

    border-color: var(--process-primary);

    color: var(--process-primary);
}

.onboarding-process__button--outline:hover {
    background: var(--process-primary);

    color: var(--process-white);
}

/*
|--------------------------------------------------------------------------
| Button Accessibility
|--------------------------------------------------------------------------
*/

.onboarding-process__button:focus-visible {
    outline: 3px solid var(--process-primary);

    outline-offset: 5px;
}

.onboarding-process__button svg {
    flex-shrink: 0;
}

/*
|--------------------------------------------------------------------------
| Desktop Hover Effects
|--------------------------------------------------------------------------
*/

@media (hover: hover) and (pointer: fine) {
    .onboarding-card:hover {
        background: var(--process-white);

        border-color: rgba(0, 94, 184, 0.25);

        box-shadow:
            0 14px 35px rgba(15, 23, 42, 0.08);

        transform: translateY(-5px);
    }

    .onboarding-card:hover
    .onboarding-card__icon {
        background: #004b94;

        transform: translateY(-3px);
    }
}

/*
|--------------------------------------------------------------------------
| Large Desktop
|--------------------------------------------------------------------------
*/

@media (min-width: 1600px) {
    .onboarding-process {
        --process-gap: 36px;

        padding: 130px 0;
    }

    .onboarding-process__header {
        margin-bottom: 64px;
    }

    .onboarding-card {
        padding: 34px;
    }

    .onboarding-card__title {
        font-size: 1.4rem;
    }

    .onboarding-card__description {
        font-size: 0.95rem;
    }
}

/*
|--------------------------------------------------------------------------
| Laptop
|--------------------------------------------------------------------------
*/

@media (max-width: 1199px) {
    .onboarding-process {
        --process-gap: 24px;

        padding: 90px 0;
    }

    .onboarding-process__container {
        width: calc(100% - 80px);
    }

    .onboarding-card {
        padding: 24px;
    }

    .onboarding-card__icon {
        width: 58px;
        height: 58px;
    }

    .onboarding-card__title {
        font-size: 1.2rem;
    }

    .onboarding-process__connector svg {
        width: 19px;
        height: 19px;
    }
}

/*
|--------------------------------------------------------------------------
| Tablet
|--------------------------------------------------------------------------
*/

@media (max-width: 991px) {
    .onboarding-process {
        --process-gap: 24px;

        padding: 75px 0;
    }

    .onboarding-process__container {
        width: calc(100% - 56px);
    }

    .onboarding-process__header {
        margin-bottom: 44px;
    }

    .onboarding-process__grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .onboarding-process__item:nth-child(3n)
    .onboarding-process__connector {
        display: flex;
    }

    .onboarding-process__item:nth-child(2n)
    .onboarding-process__connector {
        display: none;
    }

    .onboarding-card {
        padding: 28px;
    }

    .onboarding-process__intro {
        font-size: 1rem;
    }
}

/*
|--------------------------------------------------------------------------
| Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 767px) {
    .onboarding-process {
        --process-gap: 28px;

        padding: 60px 0;

        scroll-margin-top: 80px;
    }

    .onboarding-process__container {
        width: calc(100% - 40px);
    }

    .onboarding-process__header {
        margin-bottom: 34px;
    }

    .onboarding-process__eyebrow {
        gap: 9px;

        margin-bottom: 16px;

        font-size: 0.7rem;

        letter-spacing: 0.11em;
    }

    .onboarding-process__eyebrow-line {
        width: 22px;
    }

    .onboarding-process__heading {
        margin-bottom: 18px;

        font-size: clamp(
            1.9rem,
            6vw,
            2.5rem
        );

        letter-spacing: -0.03em;
    }

    .onboarding-process__intro {
        font-size: 0.95rem;

        line-height: 1.75;
    }

    .onboarding-process__grid {
        grid-template-columns: 1fr;
    }

    .onboarding-card {
        padding: 24px;

        border-radius: 12px;
    }

    .onboarding-card__header {
        margin-bottom: 22px;
    }

    .onboarding-card__icon {
        width: 56px;
        height: 56px;

        border-radius: 12px;
    }

    .onboarding-card__number {
        font-size: 3rem;
    }

    .onboarding-card__title {
        font-size: 1.2rem;
    }

    .onboarding-card__description {
        margin-bottom: 20px;
    }

    .onboarding-card__highlights {
        padding-top: 16px;
    }

    /*
    | Vertical mobile connectors
    */

    .onboarding-process__item
    .onboarding-process__connector,
    .onboarding-process__item:nth-child(2n)
    .onboarding-process__connector,
    .onboarding-process__item:nth-child(3n)
    .onboarding-process__connector {
        position: absolute;

        top: auto;

        right: auto;

        bottom: calc(
            -1 * var(--process-gap)
        );

        left: 50%;

        display: flex;

        width: 28px;
        height: var(--process-gap);

        transform:
            translateX(-50%)
            rotate(90deg);
    }

    .onboarding-process__notice {
        gap: 12px;

        margin-top: 28px;

        padding: 20px 16px;
    }

    .onboarding-process__notice-icon {
        width: 38px;
        height: 38px;
    }

    .onboarding-process__notice-content h3 {
        font-size: 0.9rem;
    }

    .onboarding-process__notice-content p {
        font-size: 0.8rem;
    }

    .onboarding-process__footer {
        margin-top: 36px;
    }

    .onboarding-process__footer p {
        font-size: 0.9rem;
    }

    .onboarding-process__actions {
        flex-direction: column;

        align-items: stretch;

        width: 100%;
    }

    .onboarding-process__button {
        width: 100%;
    }
}

/*
|--------------------------------------------------------------------------
| Small Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 375px) {
    .onboarding-process__container {
        width: calc(100% - 32px);
    }

    .onboarding-card {
        padding: 20px;
    }

    .onboarding-card__title {
        font-size: 1.15rem;
    }

    .onboarding-process__notice {
        flex-direction: column;
    }
}

/*
|--------------------------------------------------------------------------
| Reduced Motion Accessibility
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {
    .onboarding-card,
    .onboarding-card__icon,
    .onboarding-process__button {
        transition: none;
    }

    .onboarding-card:hover,
    .onboarding-card:hover
    .onboarding-card__icon,
    .onboarding-process__button:hover {
        transform: none;
    }
}

/*
|--------------------------------------------------------------------------
| Print Styling
|--------------------------------------------------------------------------
*/

@media print {
    .onboarding-process {
        padding: 30px 0;

        background: #ffffff;
    }

    .onboarding-process__container {
        width: 100%;
    }

    .onboarding-process__grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 16px;
    }

    .onboarding-card {
        background: #ffffff;

        box-shadow: none;

        break-inside: avoid;
    }

    .onboarding-process__connector,
    .onboarding-process__actions {
        display: none !important;
    }
}
</style>
