
<script setup lang="ts">
/*
|--------------------------------------------------------------------------
| Skybod Care Pass
|--------------------------------------------------------------------------
| Digital Care Passport Section
|--------------------------------------------------------------------------
|
| Public-facing introduction to the Skybod Digital Care Passport.
|
| Features:
| - Illustrative compliance dashboard
| - Circular compliance score indicator
| - Traffic-light compliance statuses
| - Document verification overview
| - Professional credential management
| - Responsive two-column layout
| - Accessible semantic markup
| - Existing registration URL integration
| - Scoped healthcare brand styling
|
| IMPORTANT:
| All passport information displayed in this component is illustrative.
| Actual compliance information must come from the authenticated API.
|
*/

import { computed } from 'vue'

import { site } from '../../siteConfig'

import Icon from '@/components/Icon.vue'

/*
|--------------------------------------------------------------------------
| TypeScript Types
|--------------------------------------------------------------------------
*/

type ComplianceStatus =
    | 'verified'
    | 'expiring'
    | 'pending'
    | 'expired'

interface ComplianceDocument {
    id: string
    title: string
    description: string
    status: ComplianceStatus
}

interface PassportFeature {
    id: string
    icon: string
    title: string
    description: string
}

interface StatusConfiguration {
    label: string
    className: string
}

/*
|--------------------------------------------------------------------------
| Illustrative Passport Data
|--------------------------------------------------------------------------
*/

const passport = {
    name: 'Healthcare Professional',

    reference: 'SCP-001028',

    role: 'Healthcare Assistant',

    score: 96,

    status: 'High compliance',
}

/*
|--------------------------------------------------------------------------
| Compliance Status Configuration
|--------------------------------------------------------------------------
*/

const statusConfiguration:
    Record<ComplianceStatus, StatusConfiguration> = {

    verified: {
        label: 'Verified',
        className: 'status--verified',
    },

    expiring: {
        label: 'Expiring soon',
        className: 'status--expiring',
    },

    pending: {
        label: 'Pending review',
        className: 'status--pending',
    },

    expired: {
        label: 'Expired',
        className: 'status--expired',
    },
}

/*
|--------------------------------------------------------------------------
| Illustrative Compliance Documents
|--------------------------------------------------------------------------
*/

const documents: ReadonlyArray<ComplianceDocument> = [
    {
        id: 'identity',

        title: 'Identity verification',

        description: 'Professional identity documents',

        status: 'verified',
    },

    {
        id: 'right-to-work',

        title: 'Right to work',

        description: 'Employment eligibility documentation',

        status: 'verified',
    },

    {
        id: 'dbs',

        title: 'DBS check',

        description: 'Background check documentation',

        status: 'verified',
    },

    {
        id: 'references',

        title: 'Professional references',

        description: 'Employment reference checks',

        status: 'verified',
    },

    {
        id: 'training',

        title: 'Mandatory training',

        description: 'Training and certificate validity',

        status: 'expiring',
    },
]

/*
|--------------------------------------------------------------------------
| Passport Features
|--------------------------------------------------------------------------
*/

const features: ReadonlyArray<PassportFeature> = [
    {
        id: 'documents',

        icon: 'file-check',

        title: 'Your documents, in one place',

        description:
            'Organise your professional credentials, identity documents, training certificates and employment records.',
    },

    {
        id: 'compliance',

        icon: 'shield',

        title: 'Clear compliance visibility',

        description:
            'Understand your verification progress through straightforward compliance indicators.',
    },

    {
        id: 'expiry',

        icon: 'clock',

        title: 'Stay ahead of document expiry',

        description:
            'Keep track of important renewal dates and identify documents that require attention.',
    },

    {
        id: 'opportunities',

        icon: 'briefcase',

        title: 'Prepare for new opportunities',

        description:
            'Maintain an organised professional profile to support recruitment and workforce onboarding.',
    },
]

/*
|--------------------------------------------------------------------------
| Compliance Score Configuration
|--------------------------------------------------------------------------
*/

const circleRadius = 46

const circleCircumference =
    2 * Math.PI * circleRadius

const complianceScore = computed(() =>
    Math.min(
        100,
        Math.max(0, passport.score),
    ),
)

const circleOffset = computed(() =>
    circleCircumference -
    (
        complianceScore.value / 100
    ) * circleCircumference,
)

/*
|--------------------------------------------------------------------------
| Compliance Statistics
|--------------------------------------------------------------------------
*/

const verifiedCount = computed(() =>
    documents.filter(
        document => document.status === 'verified',
    ).length,
)

const attentionCount = computed(() =>
    documents.filter(
        document => document.status !== 'verified',
    ).length,
)

/*
|--------------------------------------------------------------------------
| Status Helpers
|--------------------------------------------------------------------------
*/

function getStatus(
    status: ComplianceStatus,
): StatusConfiguration {
    return statusConfiguration[status]
}
</script>

<template>
    <section
        id="carers"
        class="care-passport"
        aria-labelledby="care-passport-heading"
    >
        <div class="care-passport__container">

            <div class="care-passport__layout">

                <!-- Left: Passport Information -->

                <div class="care-passport__content">

                    <!-- Section Eyebrow -->

                    <div class="care-passport__eyebrow">

                        <span
                            class="care-passport__eyebrow-line"
                            aria-hidden="true"
                        ></span>

                        <span>Digital Care Passport</span>

                    </div>

                    <!-- Section Heading -->

                    <h2
                        id="care-passport-heading"
                        class="care-passport__heading"
                    >
                        Your professional identity.

                        <span>
                            Your compliance.
                        </span>

                        One digital passport.
                    </h2>

                    <!-- Introduction -->

                    <p class="care-passport__intro">
                        Take control of your healthcare career
                        with a centralised digital care passport
                        designed to bring your professional
                        credentials, compliance information and
                        healthcare opportunities together.
                    </p>

                    <!-- Passport Features -->

                    <ul class="care-passport__features">

                        <li
                            v-for="feature in features"
                            :key="feature.id"
                            class="care-passport__feature"
                        >

                            <div
                                class="care-passport__feature-icon"
                                aria-hidden="true"
                            >
                                <Icon
                                    :name="feature.icon"
                                    :size="24"
                                />
                            </div>

                            <div class="care-passport__feature-content">

                                <h3>
                                    {{ feature.title }}
                                </h3>

                                <p>
                                    {{ feature.description }}
                                </p>

                            </div>

                        </li>

                    </ul>

                    <!-- Action Buttons -->

                    <div class="care-passport__actions">

                        <a
                            :href="site.carerSignupUrl"
                            class="
                                care-passport__button
                                care-passport__button--primary
                            "
                        >
                            <span>
                                Create Your Care Passport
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
                            href="#requirements"
                            class="
                                care-passport__button
                                care-passport__button--outline
                            "
                        >
                            View Requirements
                        </a>

                    </div>

                </div>

                <!-- Right: Digital Passport Preview -->

                <div class="care-passport__visual">

                    <div
                        class="care-passport__decoration"
                        aria-hidden="true"
                    ></div>

                    <article
                        class="passport-preview"
                        aria-labelledby="passport-preview-heading"
                    >

                        <!-- Passport Header -->

                        <header class="passport-preview__header">

                            <div class="passport-preview__brand">

                                <div
                                    class="passport-preview__brand-icon"
                                    aria-hidden="true"
                                >
                                    <Icon
                                        name="shield"
                                        :size="28"
                                    />
                                </div>

                                <div>

                                    <h3
                                        id="passport-preview-heading"
                                    >
                                        SKYBOD CARE PASS
                                    </h3>

                                    <p>
                                        Digital Compliance Passport
                                    </p>

                                </div>

                            </div>

                            <span class="passport-preview__demo">
                                Demo
                            </span>

                        </header>

                        <!-- Professional Profile -->

                        <div class="passport-preview__profile">

                            <div
                                class="passport-preview__avatar"
                                aria-hidden="true"
                            >
                                <Icon
                                    name="user"
                                    :size="32"
                                />
                            </div>

                            <div class="passport-preview__identity">

                                <h4>
                                    {{ passport.name }}
                                </h4>

                                <p>
                                    {{ passport.role }}
                                </p>

                                <span>
                                    Passport ID:
                                    {{ passport.reference }}
                                </span>

                            </div>

                        </div>

                        <!-- Compliance Score -->

                        <div class="passport-preview__compliance">

                            <div
                                class="passport-preview__score"
                                role="img"
                                :aria-label="
                                    `Illustrative compliance score:
                                    ${complianceScore} percent`
                                "
                            >

                                <svg
                                    viewBox="0 0 120 120"
                                    class="passport-preview__score-svg"
                                    aria-hidden="true"
                                >

                                    <!-- Background Ring -->

                                    <circle
                                        cx="60"
                                        cy="60"
                                        :r="circleRadius"
                                        fill="none"
                                        stroke="#e2e8f0"
                                        stroke-width="9"
                                    />

                                    <!-- Compliance Progress Ring -->

                                    <circle
                                        cx="60"
                                        cy="60"
                                        :r="circleRadius"
                                        fill="none"
                                        stroke="#059669"
                                        stroke-width="9"
                                        stroke-linecap="round"
                                        :stroke-dasharray="
                                            circleCircumference
                                        "
                                        :stroke-dashoffset="
                                            circleOffset
                                        "
                                        transform="
                                            rotate(-90 60 60)
                                        "
                                    />

                                </svg>

                                <div
                                    class="passport-preview__score-value"
                                    aria-hidden="true"
                                >

                                    <strong>
                                        {{ complianceScore }}%
                                    </strong>

                                    <span>
                                        Compliance
                                    </span>

                                </div>

                            </div>

                            <!-- Compliance Summary -->

                            <div class="passport-preview__summary">

                                <h4>
                                    Compliance overview
                                </h4>

                                <div class="passport-preview__status">

                                    <span
                                        class="
                                            passport-preview__status-dot
                                            status--verified
                                        "
                                        aria-hidden="true"
                                    ></span>

                                    {{ passport.status }}

                                </div>

                                <p>
                                    {{ attentionCount }}
                                    {{ attentionCount === 1
                                        ? 'item requires'
                                        : 'items require'
                                    }}
                                    attention
                                </p>

                            </div>

                        </div>

                        <!-- Document Statistics -->

                        <div class="passport-preview__statistics">

                            <div class="passport-preview__statistic">

                                <strong>
                                    {{ documents.length }}
                                </strong>

                                <span>
                                    Checks displayed
                                </span>

                            </div>

                            <div class="passport-preview__statistic">

                                <strong class="text-verified">
                                    {{ verifiedCount }}
                                </strong>

                                <span>
                                    Verified
                                </span>

                            </div>

                            <div class="passport-preview__statistic">

                                <strong class="text-attention">
                                    {{ attentionCount }}
                                </strong>

                                <span>
                                    Needs attention
                                </span>

                            </div>

                        </div>

                        <!-- Verification Heading -->

                        <div class="passport-preview__documents-header">

                            <h4>
                                Document verification
                            </h4>

                            <span>
                                Example records
                            </span>

                        </div>

                        <!-- Compliance Document List -->

                        <ul class="passport-preview__documents">

                            <li
                                v-for="document in documents"
                                :key="document.id"
                                class="passport-preview__document"
                            >

                                <!-- Document Status Icon -->

                                <div
                                    class="passport-preview__document-icon"
                                    :class="
                                        getStatus(document.status)
                                            .className
                                    "
                                    aria-hidden="true"
                                >
                                    <Icon
                                        :name="
                                            document.status === 'verified'
                                                ? 'check'
                                                : document.status === 'expired'
                                                    ? 'file-check'
                                                    : 'clock'
                                        "
                                        :size="18"
                                    />
                                </div>

                                <!-- Document Information -->

                                <div class="passport-preview__document-info">

                                    <h5>
                                        {{ document.title }}
                                    </h5>

                                    <p>
                                        {{ document.description }}
                                    </p>

                                </div>

                                <!-- Traffic-Light Status -->

                                <span
                                    class="passport-preview__badge"
                                    :class="
                                        getStatus(document.status)
                                            .className
                                    "
                                >
                                    {{ getStatus(document.status).label }}
                                </span>

                            </li>

                        </ul>

                        <!-- Illustrative Data Notice -->

                        <footer class="passport-preview__footer">

                            <div
                                class="passport-preview__notice-icon"
                                aria-hidden="true"
                            >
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

                            <p>
                                Illustrative passport preview.
                                Actual compliance and placement
                                eligibility depend on completed
                                verification and provider requirements.
                            </p>

                        </footer>

                    </article>

                    <!-- Preview Caption -->

                    <p class="care-passport__caption">
                        Skybod Care Pass — Digital passport
                        interface preview
                    </p>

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

.care-passport {
    --passport-primary: #005eb8;
    --passport-secondary: #41b6e6;
    --passport-navy: #0f172a;
    --passport-white: #ffffff;
    --passport-background: #f0f7ff;
    --passport-text: #64748b;
    --passport-border: #dce7f3;

    --passport-success: #059669;
    --passport-success-bg: #ecfdf5;

    --passport-warning: #b45309;
    --passport-warning-bg: #fffbeb;

    --passport-danger: #b91c1c;
    --passport-danger-bg: #fef2f2;

    --passport-pending: #475569;
    --passport-pending-bg: #f1f5f9;

    position: relative;

    display: block;

    width: 100%;
    min-width: 0;

    padding: 110px 0;

    overflow: hidden;

    background: var(--passport-background);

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

.care-passport__container {
    width: min(
        1320px,
        calc(100% - 96px)
    );

    margin-inline: auto;

    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| Two-Column Layout
|--------------------------------------------------------------------------
*/

.care-passport__layout {
    display: grid;

    grid-template-columns:
        minmax(0, 1fr)
        minmax(0, 1fr);

    align-items: center;

    gap: clamp(
        40px,
        5vw,
        85px
    );
}

.care-passport__content {
    position: relative;

    min-width: 0;
}

/*
|--------------------------------------------------------------------------
| Section Eyebrow
|--------------------------------------------------------------------------
*/

.care-passport__eyebrow {
    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 22px;

    color: var(--passport-primary);

    font-size: 0.78rem;
    font-weight: 700;
    line-height: 1.6;

    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.care-passport__eyebrow-line {
    flex-shrink: 0;

    width: 34px;
    height: 2px;

    background: var(--passport-secondary);
}

/*
|--------------------------------------------------------------------------
| Section Heading
|--------------------------------------------------------------------------
*/

.care-passport__heading {
    margin: 0 0 24px;

    color: var(--passport-navy);

    font-size: clamp(
        2rem,
        3.5vw,
        3.2rem
    );

    font-weight: 750;
    line-height: 1.2;

    letter-spacing: -0.04em;
}

.care-passport__heading span {
    color: var(--passport-primary);
}

/*
|--------------------------------------------------------------------------
| Introduction
|--------------------------------------------------------------------------
*/

.care-passport__intro {
    margin: 0 0 36px;

    color: var(--passport-text);

    font-size: 1.025rem;
    font-weight: 400;
    line-height: 1.85;
}

/*
|--------------------------------------------------------------------------
| Feature List
|--------------------------------------------------------------------------
*/

.care-passport__features {
    display: flex;

    flex-direction: column;

    gap: 24px;

    margin: 0;
    padding: 0;

    list-style: none;
}

.care-passport__feature {
    display: flex;

    align-items: flex-start;

    gap: 16px;

    min-width: 0;
}

/*
|--------------------------------------------------------------------------
| Feature Icon
|--------------------------------------------------------------------------
*/

.care-passport__feature-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 52px;
    height: 52px;

    background: #e0eeff;

    border: 1px solid rgba(0, 94, 184, 0.08);
    border-radius: 12px;

    color: var(--passport-primary);

    transition:
        background-color 220ms ease,
        color 220ms ease;
}

.care-passport__feature-content {
    min-width: 0;
}

.care-passport__feature-content h3 {
    margin: 0 0 7px;

    color: var(--passport-navy);

    font-size: 1rem;
    font-weight: 700;
    line-height: 1.5;
}

.care-passport__feature-content p {
    margin: 0;

    color: var(--passport-text);

    font-size: 0.875rem;
    line-height: 1.75;
}

/*
|--------------------------------------------------------------------------
| Action Buttons
|--------------------------------------------------------------------------
*/

.care-passport__actions {
    display: flex;

    flex-wrap: wrap;

    align-items: center;

    gap: 14px;

    margin-top: 36px;
}

.care-passport__button {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 12px;

    min-height: 54px;

    padding: 14px 22px;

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
        transform 220ms ease;
}

.care-passport__button--primary {
    background: var(--passport-primary);

    border-color: var(--passport-primary);

    color: var(--passport-white);
}

.care-passport__button--primary:hover {
    background: #004b94;

    border-color: #004b94;

    color: var(--passport-white);

    transform: translateY(-2px);
}

.care-passport__button--outline {
    background: transparent;

    border-color: var(--passport-primary);

    color: var(--passport-primary);
}

.care-passport__button--outline:hover {
    background: var(--passport-primary);

    color: var(--passport-white);
}

.care-passport__button:focus-visible {
    outline: 3px solid var(--passport-primary);

    outline-offset: 5px;
}

/*
|--------------------------------------------------------------------------
| Passport Visual Container
|--------------------------------------------------------------------------
*/

.care-passport__visual {
    position: relative;

    isolation: isolate;

    min-width: 0;

    padding: 24px;
}

.care-passport__decoration {
    position: absolute;

    inset: 0;

    z-index: -1;

    background:
        radial-gradient(
            circle at 85% 15%,
            rgba(65, 182, 230, 0.25),
            transparent 55%
        ),
        linear-gradient(
            135deg,
            #dcecff,
            #e8f3ff
        );

    border: 1px solid rgba(0, 94, 184, 0.08);

    border-radius: 28px;
}

/*
|--------------------------------------------------------------------------
| Passport Dashboard Card
|--------------------------------------------------------------------------
*/

.passport-preview {
    position: relative;

    display: flex;

    flex-direction: column;

    width: 100%;

    overflow: hidden;

    background: var(--passport-white);

    border: 1px solid var(--passport-border);
    border-radius: 18px;

    box-shadow:
        0 20px 60px rgba(15, 23, 42, 0.12);

    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| Passport Header
|--------------------------------------------------------------------------
*/

.passport-preview__header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 12px;

    padding: 24px;

    background: var(--passport-white);

    border-bottom: 1px solid var(--passport-border);
}

.passport-preview__brand {
    display: flex;

    align-items: center;

    gap: 12px;

    min-width: 0;
}

.passport-preview__brand-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 50px;
    height: 50px;

    background: var(--passport-primary);

    border-radius: 12px;

    color: var(--passport-white);
}

.passport-preview__brand h3 {
    margin: 0 0 4px;

    color: var(--passport-navy);

    font-size: 0.95rem;
    font-weight: 800;

    line-height: 1.4;
    letter-spacing: 0.015em;
}

.passport-preview__brand p {
    margin: 0;

    color: var(--passport-text);

    font-size: 0.75rem;
    line-height: 1.5;
}

.passport-preview__demo {
    flex-shrink: 0;

    padding: 6px 10px;

    background: #f1f5f9;

    border: 1px solid #e2e8f0;
    border-radius: 5px;

    color: #475569;

    font-size: 0.65rem;
    font-weight: 700;

    text-transform: uppercase;
}

/*
|--------------------------------------------------------------------------
| Professional Profile
|--------------------------------------------------------------------------
*/

.passport-preview__profile {
    display: flex;

    align-items: center;

    gap: 15px;

    padding: 24px;
}

.passport-preview__avatar {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 64px;
    height: 64px;

    background: #e8f2ff;

    border: 1px solid #dce7f3;
    border-radius: 50%;

    color: var(--passport-primary);
}

.passport-preview__identity {
    min-width: 0;
}

.passport-preview__identity h4 {
    margin: 0 0 5px;

    color: var(--passport-navy);

    font-size: 1rem;
    font-weight: 700;
    line-height: 1.4;
}

.passport-preview__identity p {
    margin: 0 0 5px;

    color: var(--passport-text);

    font-size: 0.8rem;
    line-height: 1.5;
}

.passport-preview__identity span {
    color: var(--passport-primary);

    font-size: 0.7rem;
    font-weight: 600;
}

/*
|--------------------------------------------------------------------------
| Compliance Overview
|--------------------------------------------------------------------------
*/

.passport-preview__compliance {
    display: flex;

    align-items: center;

    gap: 22px;

    margin: 0 24px;

    padding: 18px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;
    border-radius: 12px;
}

/*
|--------------------------------------------------------------------------
| Circular Compliance Score
|--------------------------------------------------------------------------
*/

.passport-preview__score {
    position: relative;

    flex-shrink: 0;

    width: 120px;
    height: 120px;
}

.passport-preview__score-svg {
    display: block;

    width: 100%;
    height: 100%;
}

.passport-preview__score-value {
    position: absolute;

    inset: 0;

    display: flex;

    flex-direction: column;

    align-items: center;
    justify-content: center;

    gap: 4px;
}

.passport-preview__score-value strong {
    color: var(--passport-navy);

    font-size: 1.8rem;
    font-weight: 800;

    line-height: 1;

    font-variant-numeric: tabular-nums;
}

.passport-preview__score-value span {
    color: var(--passport-text);

    font-size: 0.65rem;
    font-weight: 500;
}

/*
|--------------------------------------------------------------------------
| Compliance Summary
|--------------------------------------------------------------------------
*/

.passport-preview__summary {
    min-width: 0;
}

.passport-preview__summary h4 {
    margin: 0 0 10px;

    color: var(--passport-navy);

    font-size: 0.9rem;
    font-weight: 700;
    line-height: 1.5;
}

.passport-preview__status {
    display: flex;

    align-items: center;

    gap: 7px;

    margin-bottom: 8px;

    color: var(--passport-success);

    font-size: 0.8rem;
    font-weight: 600;
}

.passport-preview__status-dot {
    flex-shrink: 0;

    width: 8px;
    height: 8px;

    border-radius: 50%;
}

.passport-preview__status-dot.status--verified {
    background: var(--passport-success);
}

.passport-preview__summary p {
    margin: 0;

    color: var(--passport-text);

    font-size: 0.75rem;
    line-height: 1.6;
}

/*
|--------------------------------------------------------------------------
| Compliance Statistics
|--------------------------------------------------------------------------
*/

.passport-preview__statistics {
    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 10px;

    padding: 24px;
}

.passport-preview__statistic {
    display: flex;

    flex-direction: column;

    align-items: center;

    gap: 7px;

    min-width: 0;

    padding: 14px 8px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;
    border-radius: 8px;

    text-align: center;
}

.passport-preview__statistic strong {
    color: var(--passport-navy);

    font-size: 1.4rem;
    font-weight: 750;

    line-height: 1;
}

.passport-preview__statistic span {
    color: var(--passport-text);

    font-size: 0.68rem;
    line-height: 1.5;
}

.passport-preview__statistic .text-verified {
    color: var(--passport-success);
}

.passport-preview__statistic .text-attention {
    color: var(--passport-warning);
}

/*
|--------------------------------------------------------------------------
| Document List Heading
|--------------------------------------------------------------------------
*/

.passport-preview__documents-header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 10px;

    padding: 0 24px 12px;
}

.passport-preview__documents-header h4 {
    margin: 0;

    color: var(--passport-navy);

    font-size: 0.9rem;
    font-weight: 700;
}

.passport-preview__documents-header span {
    color: var(--passport-text);

    font-size: 0.7rem;
}

/*
|--------------------------------------------------------------------------
| Document Verification List
|--------------------------------------------------------------------------
*/

.passport-preview__documents {
    display: flex;

    flex-direction: column;

    margin: 0;
    padding: 0 24px 12px;

    list-style: none;
}

.passport-preview__document {
    display: flex;

    align-items: center;

    gap: 11px;

    min-width: 0;

    padding: 14px 0;

    border-bottom: 1px solid #edf2f7;
}

.passport-preview__document:last-child {
    border-bottom: 0;
}

/*
|--------------------------------------------------------------------------
| Document Status Icons
|--------------------------------------------------------------------------
*/

.passport-preview__document-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 34px;
    height: 34px;

    border-radius: 8px;
}

.passport-preview__document-info {
    flex: 1;

    min-width: 0;
}

.passport-preview__document-info h5 {
    margin: 0 0 4px;

    color: var(--passport-navy);

    font-size: 0.8rem;
    font-weight: 600;

    line-height: 1.5;

    overflow-wrap: break-word;
}

.passport-preview__document-info p {
    margin: 0;

    color: var(--passport-text);

    font-size: 0.68rem;
    line-height: 1.5;
}

/*
|--------------------------------------------------------------------------
| Traffic-Light Compliance Badges
|--------------------------------------------------------------------------
*/

.passport-preview__badge {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    padding: 6px 9px;

    border-radius: 5px;

    font-size: 0.65rem;
    font-weight: 600;

    line-height: 1.4;

    text-align: center;
}

.status--verified {
    background: var(--passport-success-bg);

    color: var(--passport-success);
}

.status--expiring {
    background: var(--passport-warning-bg);

    color: var(--passport-warning);
}

.status--pending {
    background: var(--passport-pending-bg);

    color: var(--passport-pending);
}

.status--expired {
    background: var(--passport-danger-bg);

    color: var(--passport-danger);
}

/*
|--------------------------------------------------------------------------
| Illustrative Data Notice
|--------------------------------------------------------------------------
*/

.passport-preview__footer {
    display: flex;

    align-items: flex-start;

    gap: 10px;

    padding: 18px 24px;

    background: #f8fafc;

    border-top: 1px solid var(--passport-border);
}

.passport-preview__notice-icon {
    flex-shrink: 0;

    color: var(--passport-primary);
}

.passport-preview__footer p {
    margin: 0;

    color: var(--passport-text);

    font-size: 0.7rem;
    line-height: 1.7;
}

/*
|--------------------------------------------------------------------------
| Dashboard Caption
|--------------------------------------------------------------------------
*/

.care-passport__caption {
    margin: 18px 0 0;

    color: var(--passport-text);

    font-size: 0.75rem;
    line-height: 1.6;

    text-align: center;
}

/*
|--------------------------------------------------------------------------
| Desktop Hover Effects
|--------------------------------------------------------------------------
*/

@media (hover: hover) and (pointer: fine) {
    .care-passport__feature:hover
    .care-passport__feature-icon {
        background: var(--passport-primary);

        color: var(--passport-white);
    }
}

/*
|--------------------------------------------------------------------------
| Large Desktop
|--------------------------------------------------------------------------
*/

@media (min-width: 1600px) {
    .care-passport {
        padding: 130px 0;
    }

    .care-passport__visual {
        padding: 32px;
    }

    .care-passport__feature-content p {
        font-size: 0.95rem;
    }
}

/*
|--------------------------------------------------------------------------
| Laptop
|--------------------------------------------------------------------------
*/

@media (max-width: 1199px) {
    .care-passport {
        padding: 90px 0;
    }

    .care-passport__container {
        width: calc(100% - 80px);
    }

    .care-passport__layout {
        gap: 36px;
    }

    .care-passport__visual {
        padding: 16px;
    }

    .passport-preview__header,
    .passport-preview__profile {
        padding: 20px;
    }

    .passport-preview__compliance {
        margin-inline: 20px;

        gap: 14px;
    }

    .passport-preview__statistics {
        padding: 20px;
    }

    .passport-preview__documents-header {
        padding-inline: 20px;
    }

    .passport-preview__documents {
        padding-inline: 20px;
    }

    .passport-preview__footer {
        padding-inline: 20px;
    }
}

/*
|--------------------------------------------------------------------------
| Tablet
|--------------------------------------------------------------------------
*/

@media (max-width: 991px) {
    .care-passport {
        padding: 75px 0;
    }

    .care-passport__container {
        width: calc(100% - 56px);
    }

    .care-passport__layout {
        grid-template-columns: 1fr;

        gap: 44px;
    }

    .care-passport__content {
        max-width: 760px;
    }

    .care-passport__visual {
        width: 100%;

        max-width: 620px;

        margin-inline: auto;

        padding: 24px;

        box-sizing: border-box;
    }

    .care-passport__heading {
        font-size: clamp(
            2rem,
            4.5vw,
            3rem
        );
    }
}

/*
|--------------------------------------------------------------------------
| Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 767px) {
    .care-passport {
        padding: 60px 0;

        scroll-margin-top: 80px;
    }

    .care-passport__container {
        width: calc(100% - 40px);
    }

    .care-passport__heading {
        margin-bottom: 20px;

        font-size: clamp(
            1.9rem,
            6vw,
            2.5rem
        );

        letter-spacing: -0.03em;
    }

    .care-passport__eyebrow {
        margin-bottom: 16px;

        font-size: 0.7rem;
    }

    .care-passport__intro {
        margin-bottom: 28px;

        font-size: 0.95rem;

        line-height: 1.75;
    }

    .care-passport__features {
        gap: 22px;
    }

    .care-passport__feature {
        gap: 12px;
    }

    .care-passport__feature-icon {
        width: 46px;
        height: 46px;
    }

    .care-passport__feature-content h3 {
        font-size: 0.95rem;
    }

    .care-passport__feature-content p {
        font-size: 0.85rem;
    }

    .care-passport__actions {
        flex-direction: column;

        align-items: stretch;

        margin-top: 28px;
    }

    .care-passport__button {
        width: 100%;
    }

    .care-passport__visual {
        padding: 12px;
    }

    .care-passport__decoration {
        border-radius: 18px;
    }

    .passport-preview {
        border-radius: 12px;
    }

    .passport-preview__header,
    .passport-preview__profile {
        padding: 16px;
    }

    .passport-preview__brand-icon {
        width: 42px;
        height: 42px;
    }

    .passport-preview__brand h3 {
        font-size: 0.8rem;
    }

    .passport-preview__brand p {
        font-size: 0.65rem;
    }

    .passport-preview__avatar {
        width: 52px;
        height: 52px;
    }

    .passport-preview__identity h4 {
        font-size: 0.9rem;
    }

    .passport-preview__compliance {
        margin-inline: 16px;

        padding: 12px;

        gap: 12px;
    }

    .passport-preview__score {
        width: 100px;
        height: 100px;
    }

    .passport-preview__score-value strong {
        font-size: 1.5rem;
    }

    .passport-preview__score-value span {
        font-size: 0.58rem;
    }

    .passport-preview__summary h4 {
        font-size: 0.8rem;
    }

    .passport-preview__status {
        font-size: 0.72rem;
    }

    .passport-preview__statistics {
        gap: 7px;

        padding: 16px;
    }

    .passport-preview__statistic {
        padding: 12px 5px;
    }

    .passport-preview__statistic strong {
        font-size: 1.2rem;
    }

    .passport-preview__statistic span {
        font-size: 0.6rem;
    }

    .passport-preview__documents-header {
        padding-inline: 16px;
    }

    .passport-preview__documents {
        padding-inline: 16px;
    }

    .passport-preview__document {
        flex-wrap: wrap;

        gap: 9px;
    }

    .passport-preview__document-info {
        flex-basis: calc(100% - 45px);
    }

    .passport-preview__badge {
        margin-left: 43px;
    }

    .passport-preview__footer {
        padding: 16px;
    }
}

/*
|--------------------------------------------------------------------------
| Small Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 375px) {
    .care-passport__container {
        width: calc(100% - 32px);
    }

    .care-passport__visual {
        padding: 8px;
    }

    .passport-preview__compliance {
        flex-direction: column;

        text-align: center;
    }

    .passport-preview__status {
        justify-content: center;
    }

    .passport-preview__brand {
        gap: 8px;
    }

    .passport-preview__brand h3 {
        font-size: 0.72rem;
    }

    .passport-preview__demo {
        padding: 5px 7px;

        font-size: 0.58rem;
    }

    .passport-preview__documents-header {
        flex-wrap: wrap;
    }
}

/*
|--------------------------------------------------------------------------
| Reduced Motion Accessibility
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {
    .care-passport__button,
    .care-passport__feature-icon {
        transition: none;
    }

    .care-passport__button:hover {
        transform: none;
    }
}

/*
|--------------------------------------------------------------------------
| Print Styling
|--------------------------------------------------------------------------
*/

@media print {
    .care-passport {
        padding: 30px 0;

        background: #ffffff;
    }

    .care-passport__container {
        width: 100%;
    }

    .care-passport__layout {
        grid-template-columns: 1fr;
    }

    .care-passport__actions,
    .care-passport__decoration {
        display: none;
    }

    .care-passport__visual {
        padding: 0;
    }

    .passport-preview {
        box-shadow: none;

        break-inside: avoid;
    }
}
</style>
