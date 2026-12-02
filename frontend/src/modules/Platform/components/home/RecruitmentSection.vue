
<script setup lang="ts">
/*
|--------------------------------------------------------------------------
| Skybod Care Pass
|--------------------------------------------------------------------------
| Recruitment Partner Solutions
|--------------------------------------------------------------------------
|
| Public-facing recruitment and talent management section.
|
| Features:
| - Recruitment partner information
| - Candidate sourcing
| - Applicant tracking
| - Interview coordination
| - Professional verification
| - Candidate placement
| - Recruitment analytics
| - Interactive dashboard preview
| - Recruitment partnership enquiries
| - Responsive layouts
| - Accessible semantic markup
| - Scoped healthcare brand styling
|
| IMPORTANT:
| All dashboard records are illustrative.
| Production recruitment data must be retrieved from the
| authenticated and tenant-isolated Laravel API.
|
*/

import { computed, ref } from 'vue'

import { site } from '../../siteConfig'

import Icon from '@/components/Icon.vue'

/*
|--------------------------------------------------------------------------
| TypeScript Interfaces
|--------------------------------------------------------------------------
*/

interface RecruitmentFeature {
    id: string
    icon: string
    title: string
    description: string
}

interface RecruitmentMetric {
    id: string
    icon: string
    label: string
    value: number
    description: string
}

interface PipelineStage {
    id: string
    label: string
    count: number
    completed: boolean
}

interface RecruitmentBenefit {
    id: string
    title: string
    description: string
}

type CandidateStatus =
    | 'new'
    | 'screening'
    | 'interview'
    | 'verification'
    | 'placed'

interface RecruitmentCandidate {
    id: string
    reference: string
    role: string
    status: CandidateStatus
}

type CandidateFilter =
    | 'all'
    | CandidateStatus

interface RecruitmentFilter {
    value: CandidateFilter
    label: string
}

/*
|--------------------------------------------------------------------------
| Recruitment Features
|--------------------------------------------------------------------------
*/

const features: ReadonlyArray<RecruitmentFeature> = [
    {
        id: 'candidate-sourcing',

        icon: 'user',

        title: 'Candidate Sourcing',

        description:
            'Connect with healthcare professionals and organise suitable candidates for available workforce opportunities.',
    },

    {
        id: 'applicant-tracking',

        icon: 'dashboard',

        title: 'Applicant Tracking',

        description:
            'Manage candidate applications and monitor recruitment progress through structured recruitment workflows.',
    },

    {
        id: 'interview-management',

        icon: 'clock',

        title: 'Interview Management',

        description:
            'Coordinate interview arrangements, candidate assessments and recruitment follow-up activities.',
    },

    {
        id: 'professional-verification',

        icon: 'shield',

        title: 'Professional Verification',

        description:
            'Review authorised professional verification information and identify outstanding compliance requirements.',
    },

    {
        id: 'candidate-placement',

        icon: 'user-check',

        title: 'Candidate Placement',

        description:
            'Support suitable candidate placements by connecting recruitment activities with healthcare provider requirements.',
    },

    {
        id: 'recruitment-analytics',

        icon: 'gauge',

        title: 'Recruitment Analytics',

        description:
            'Monitor recruitment activity, application progress and placement performance through structured reporting.',
    },
]

/*
|--------------------------------------------------------------------------
| Illustrative Recruitment Metrics
|--------------------------------------------------------------------------
*/

const metrics: ReadonlyArray<RecruitmentMetric> = [
    {
        id: 'new-candidates',

        icon: 'user',

        label: 'New candidates',

        value: 48,

        description: 'Candidate registrations',
    },

    {
        id: 'under-review',

        icon: 'file-check',

        label: 'Under review',

        value: 26,

        description: 'Application screening',
    },

    {
        id: 'interviews',

        icon: 'clock',

        label: 'Interviews',

        value: 14,

        description: 'Interview stage',
    },

    {
        id: 'placements',

        icon: 'user-check',

        label: 'Placements',

        value: 12,

        description: 'Completed placements',
    },
]

/*
|--------------------------------------------------------------------------
| Illustrative Recruitment Pipeline
|--------------------------------------------------------------------------
*/

const pipeline: ReadonlyArray<PipelineStage> = [
    {
        id: 'sourcing',

        label: 'Candidate sourcing',

        count: 48,

        completed: false,
    },

    {
        id: 'screening',

        label: 'Application screening',

        count: 26,

        completed: false,
    },

    {
        id: 'interview',

        label: 'Interview coordination',

        count: 14,

        completed: false,
    },

    {
        id: 'verification',

        label: 'Compliance review',

        count: 10,

        completed: false,
    },

    {
        id: 'placement',

        label: 'Successful placement',

        count: 12,

        completed: true,
    },
]

/*
|--------------------------------------------------------------------------
| Illustrative Candidate Records
|--------------------------------------------------------------------------
*/

const candidates:
    ReadonlyArray<RecruitmentCandidate> = [

    {
        id: 'candidate-001',

        reference: 'SCP-R001',

        role: 'Healthcare Assistant',

        status: 'new',
    },

    {
        id: 'candidate-002',

        reference: 'SCP-R002',

        role: 'Support Worker',

        status: 'screening',
    },

    {
        id: 'candidate-003',

        reference: 'SCP-R003',

        role: 'Senior Care Assistant',

        status: 'interview',
    },

    {
        id: 'candidate-004',

        reference: 'SCP-R004',

        role: 'Registered Nurse',

        status: 'verification',
    },

    {
        id: 'candidate-005',

        reference: 'SCP-R005',

        role: 'Healthcare Assistant',

        status: 'placed',
    },
]

/*
|--------------------------------------------------------------------------
| Candidate Status Configuration
|--------------------------------------------------------------------------
*/

const statusLabels:
    Record<CandidateStatus, string> = {

    new: 'New application',

    screening: 'Under review',

    interview: 'Interview stage',

    verification: 'Compliance review',

    placed: 'Placed',
}

/*
|--------------------------------------------------------------------------
| Recruitment Filters
|--------------------------------------------------------------------------
*/

const filters:
    ReadonlyArray<RecruitmentFilter> = [

    {
        value: 'all',
        label: 'All candidates',
    },

    {
        value: 'new',
        label: 'New applications',
    },

    {
        value: 'screening',
        label: 'Under review',
    },

    {
        value: 'interview',
        label: 'Interviews',
    },

    {
        value: 'verification',
        label: 'Compliance review',
    },

    {
        value: 'placed',
        label: 'Placed',
    },
]

/*
|--------------------------------------------------------------------------
| Recruitment Partnership Benefits
|--------------------------------------------------------------------------
*/

const benefits:
    ReadonlyArray<RecruitmentBenefit> = [

    {
        id: 'centralised-recruitment',

        title: 'Centralised Recruitment',

        description:
            'Organise recruitment activities and candidate information within one connected workspace.',
    },

    {
        id: 'provider-connections',

        title: 'Provider Connections',

        description:
            'Support collaboration between recruitment partners and healthcare organisations.',
    },

    {
        id: 'compliance-visibility',

        title: 'Compliance Visibility',

        description:
            'Identify outstanding professional requirements and authorised verification information.',
    },

    {
        id: 'business-growth',

        title: 'Scalable Business Operations',

        description:
            'Support structured recruitment processes as your healthcare recruitment business grows.',
    },
]

/*
|--------------------------------------------------------------------------
| Reactive Dashboard State
|--------------------------------------------------------------------------
*/

const selectedFilter =
    ref<CandidateFilter>('all')

/*
|--------------------------------------------------------------------------
| Computed Candidate Records
|--------------------------------------------------------------------------
*/

const filteredCandidates = computed(() => {
    if (selectedFilter.value === 'all') {
        return candidates
    }

    return candidates.filter(
        candidate =>
            candidate.status === selectedFilter.value,
    )
})

/*
|--------------------------------------------------------------------------
| Pipeline Calculations
|--------------------------------------------------------------------------
*/

const maximumPipelineCount = Math.max(
    1,
    ...pipeline.map(stage => stage.count),
)

function getPipelinePercentage(
    count: number,
): number {
    return Math.min(
        100,
        Math.max(
            0,
            (count / maximumPipelineCount) * 100,
        ),
    )
}

/*
|--------------------------------------------------------------------------
| Number Formatting
|--------------------------------------------------------------------------
*/

const numberFormatter =
    new Intl.NumberFormat('en-GB')

function formatNumber(value: number): string {
    return numberFormatter.format(value)
}

/*
|--------------------------------------------------------------------------
| Dashboard Filter Reset
|--------------------------------------------------------------------------
*/

function resetFilter(): void {
    selectedFilter.value = 'all'
}
</script>

<template>
    <section
        id="recruitment"
        class="recruitment-section"
        aria-labelledby="recruitment-heading"
    >
        <div class="recruitment-container">

            <!-- Main Recruitment Layout -->

            <div class="recruitment-layout">

                <!-- Left: Recruitment Dashboard -->

                <div class="recruitment-visual">

                    <div
                        class="recruitment-decoration"
                        aria-hidden="true"
                    ></div>

                    <article
                        class="recruitment-dashboard"
                        aria-labelledby="recruitment-dashboard-heading"
                    >

                        <!-- Dashboard Header -->

                        <header class="dashboard-header">

                            <div class="dashboard-brand">

                                <div
                                    class="dashboard-brand-icon"
                                    aria-hidden="true"
                                >
                                    <Icon
                                        name="user-check"
                                        :size="28"
                                    />
                                </div>

                                <div>

                                    <h3
                                        id="recruitment-dashboard-heading"
                                    >
                                        SKYBOD RECRUITMENT
                                    </h3>

                                    <p>
                                        Talent Management Workspace
                                    </p>

                                </div>

                            </div>

                            <span class="demo-label">
                                Demo
                            </span>

                        </header>

                        <!-- Dashboard Body -->

                        <div class="dashboard-body">

                            <div class="dashboard-welcome">

                                <div>

                                    <h4>
                                        Recruitment overview
                                    </h4>

                                    <p>
                                        Monitor your recruitment activities
                                    </p>

                                </div>

                                <span class="example-label">
                                    Example data
                                </span>

                            </div>

                            <!-- Recruitment Metrics -->

                            <div class="recruitment-metrics">

                                <div
                                    v-for="metric in metrics"
                                    :key="metric.id"
                                    class="metric-card"
                                >

                                    <div class="metric-header">

                                        <span>
                                            {{ metric.label }}
                                        </span>

                                        <div
                                            class="metric-icon"
                                            aria-hidden="true"
                                        >
                                            <Icon
                                                :name="metric.icon"
                                                :size="18"
                                            />
                                        </div>

                                    </div>

                                    <strong class="metric-value">
                                        {{
                                            formatNumber(
                                                metric.value
                                            )
                                        }}
                                    </strong>

                                    <span class="metric-description">
                                        {{ metric.description }}
                                    </span>

                                </div>

                            </div>

                            <!-- Recruitment Pipeline -->

                            <section
                                class="pipeline-panel"
                                aria-labelledby="pipeline-heading"
                            >

                                <div class="panel-heading">

                                    <h4 id="pipeline-heading">
                                        Recruitment pipeline
                                    </h4>

                                    <p>
                                        Illustrative activity by stage
                                    </p>

                                </div>

                                <ul class="pipeline-list">

                                    <li
                                        v-for="stage in pipeline"
                                        :key="stage.id"
                                        class="pipeline-stage"
                                    >

                                        <div class="pipeline-stage-header">

                                            <span>
                                                {{ stage.label }}
                                            </span>

                                            <strong>
                                                {{
                                                    formatNumber(
                                                        stage.count
                                                    )
                                                }}
                                            </strong>

                                        </div>

                                        <div
                                            class="pipeline-track"
                                            role="meter"
                                            :aria-label="stage.label"
                                            :aria-valuemin="0"
                                            :aria-valuemax="
                                                maximumPipelineCount
                                            "
                                            :aria-valuenow="stage.count"
                                        >

                                            <div
                                                class="pipeline-fill"
                                                :class="{
                                                    'pipeline-fill--success':
                                                        stage.completed,
                                                }"
                                                :style="{
                                                    width:
                                                        getPipelinePercentage(
                                                            stage.count
                                                        ) + '%',
                                                }"
                                            ></div>

                                        </div>

                                    </li>

                                </ul>

                                <p class="pipeline-caption">
                                    Stage counts represent example
                                    recruitment activity and are not
                                    conversion rates.
                                </p>

                            </section>

                            <!-- Interactive Candidate Panel -->

                            <section
                                class="candidate-panel"
                                aria-labelledby="candidate-heading"
                            >

                                <div class="candidate-panel-header">

                                    <div class="panel-heading">

                                        <h4 id="candidate-heading">
                                            Candidate activity
                                        </h4>

                                        <p>
                                            Demonstration records
                                        </p>

                                    </div>

                                    <span class="candidate-count">
                                        {{ filteredCandidates.length }}
                                        records
                                    </span>

                                </div>

                                <!-- Functional Candidate Filter -->

                                <div class="candidate-filter">

                                    <label for="recruitment-status-filter">
                                        Filter by recruitment stage
                                    </label>

                                    <select
                                        id="recruitment-status-filter"
                                        v-model="selectedFilter"
                                    >

                                        <option
                                            v-for="filter in filters"
                                            :key="filter.value"
                                            :value="filter.value"
                                        >
                                            {{ filter.label }}
                                        </option>

                                    </select>

                                </div>

                                <!-- Candidate Records -->

                                <ul
                                    v-if="filteredCandidates.length"
                                    class="candidate-list"
                                >

                                    <li
                                        v-for="candidate
                                            in filteredCandidates"
                                        :key="candidate.id"
                                        class="candidate-record"
                                    >

                                        <div
                                            class="candidate-avatar"
                                            aria-hidden="true"
                                        >
                                            <Icon
                                                name="user"
                                                :size="19"
                                            />
                                        </div>

                                        <div class="candidate-information">

                                            <h5>
                                                {{ candidate.role }}
                                            </h5>

                                            <p>
                                                {{ candidate.reference }}
                                            </p>

                                        </div>

                                        <span
                                            class="candidate-status"
                                            :class="
                                                `status--${candidate.status}`
                                            "
                                        >

                                            <span
                                                class="status-dot"
                                                aria-hidden="true"
                                            ></span>

                                            {{
                                                statusLabels[
                                                    candidate.status
                                                ]
                                            }}

                                        </span>

                                    </li>

                                </ul>

                                <!-- Empty State -->

                                <div
                                    v-else
                                    class="candidate-empty"
                                >

                                    <Icon
                                        name="user"
                                        :size="32"
                                    />

                                    <h5>
                                        No matching candidates
                                    </h5>

                                    <p>
                                        Select another recruitment stage.
                                    </p>

                                    <button
                                        type="button"
                                        @click="resetFilter"
                                    >
                                        Show all candidates
                                    </button>

                                </div>

                                <p
                                    class="recruitment-sr-only"
                                    role="status"
                                    aria-live="polite"
                                >
                                    {{ filteredCandidates.length }}
                                    demonstration records displayed.
                                </p>

                            </section>

                        </div>

                        <!-- Dashboard Footer -->

                        <footer class="dashboard-footer">

                            <Icon
                                name="shield"
                                :size="20"
                                aria-hidden="true"
                            />

                            <p>
                                Interactive dashboard preview.
                                All candidate records and statistics
                                are fictional demonstration data.
                            </p>

                        </footer>

                    </article>

                    <p class="visual-caption">
                        Skybod Care Pass — Recruitment partner
                        workspace preview
                    </p>

                </div>

                <!-- Right: Recruitment Information -->

                <div class="recruitment-content">

                    <div class="recruitment-eyebrow">

                        <span
                            class="eyebrow-line"
                            aria-hidden="true"
                        ></span>

                        <span>
                            Recruitment Partner Solutions
                        </span>

                    </div>

                    <h2
                        id="recruitment-heading"
                        class="recruitment-heading"
                    >
                        Smarter recruitment.

                        <span>
                            Stronger connections.
                        </span>
                    </h2>

                    <p class="recruitment-intro">
                        Connect healthcare talent with the
                        right opportunities through an
                        integrated recruitment and workforce
                        management platform.
                    </p>

                    <p class="recruitment-description">
                        Skybod Care Pass is designed to support
                        recruitment agencies and healthcare
                        staffing businesses with candidate
                        management, professional verification,
                        recruitment coordination and workforce
                        placement activities.
                    </p>

                    <!-- Recruitment Features -->

                    <ul class="recruitment-features">

                        <li
                            v-for="feature in features"
                            :key="feature.id"
                            class="recruitment-feature"
                        >

                            <div
                                class="feature-icon"
                                aria-hidden="true"
                            >
                                <Icon
                                    :name="feature.icon"
                                    :size="24"
                                />
                            </div>

                            <div class="feature-content">

                                <h3>
                                    {{ feature.title }}
                                </h3>

                                <p>
                                    {{ feature.description }}
                                </p>

                            </div>

                        </li>

                    </ul>

                    <!-- Recruitment Actions -->

                    <div class="recruitment-actions">

                        <a
                            href="#contact"
                            class="
                                recruitment-button
                                recruitment-button--primary
                            "
                        >

                            <span>
                                Become a Recruitment Partner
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

                        <a
                            :href="site.demoUrl"
                            class="
                                recruitment-button
                                recruitment-button--outline
                            "
                        >
                            Book a Demo
                        </a>

                    </div>

                </div>

            </div>

            <!-- Recruitment Partnership Benefits -->

            <div class="recruitment-benefits">

                <header class="benefits-header">

                    <span>
                        Connected Recruitment
                    </span>

                    <h3>
                        Built for recruitment businesses
                    </h3>

                    <p>
                        A connected approach to healthcare
                        recruitment, workforce collaboration
                        and business management.
                    </p>

                </header>

                <ul class="benefits-grid">

                    <li
                        v-for="(benefit, index) in benefits"
                        :key="benefit.id"
                        class="benefit-card"
                    >

                        <span
                            class="benefit-number"
                            aria-hidden="true"
                        >
                            {{ String(index + 1).padStart(2, '0') }}
                        </span>

                        <h4>
                            {{ benefit.title }}
                        </h4>

                        <p>
                            {{ benefit.description }}
                        </p>

                    </li>

                </ul>

            </div>

            <!-- Recruitment Governance Notice -->

            <aside class="recruitment-notice">

                <div
                    class="notice-icon"
                    aria-hidden="true"
                >
                    <Icon
                        name="shield"
                        :size="25"
                    />
                </div>

                <div>

                    <h3>
                        Responsible and professional recruitment
                    </h3>

                    <p>
                        Recruitment partners must comply with
                        applicable recruitment, employment,
                        data protection and professional
                        obligations. Candidate information
                        should only be accessed and shared
                        for authorised purposes. Platform
                        verification indicators do not replace
                        applicable recruitment or placement checks.
                    </p>

                </div>

            </aside>

        </div>
    </section>
</template>

<style scoped>
/*
|--------------------------------------------------------------------------
| Component Design Tokens
|--------------------------------------------------------------------------
*/

.recruitment-section {
    --recruitment-primary: var(
        --color-primary,
        #005eb8
    );

    --recruitment-secondary: var(
        --color-secondary,
        #41b6e6
    );

    --recruitment-navy: #0f172a;
    --recruitment-white: #ffffff;
    --recruitment-background: #f0f7ff;
    --recruitment-text: #64748b;
    --recruitment-border: #dce7f3;
    --recruitment-success: #059669;

    position: relative;

    display: block;

    width: 100%;
    min-width: 0;

    padding: 110px 0;

    background: var(--recruitment-background);

    box-sizing: border-box;

    font-family:
        Inter,
        -apple-system,
        BlinkMacSystemFont,
        'Segoe UI',
        sans-serif;

    scroll-margin-top: 110px;
}

.recruitment-section *,
.recruitment-section *::before,
.recruitment-section *::after {
    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| Main Container
|--------------------------------------------------------------------------
*/

.recruitment-container {
    width: min(
        1320px,
        calc(100% - 96px)
    );

    margin-inline: auto;
}

/*
|--------------------------------------------------------------------------
| Main Recruitment Layout
|--------------------------------------------------------------------------
*/

.recruitment-layout {
    display: grid;

    grid-template-columns:
        minmax(0, 1fr)
        minmax(0, 1fr);

    align-items: center;

    gap: clamp(
        40px,
        5vw,
        80px
    );
}

.recruitment-content {
    min-width: 0;
}

/*
|--------------------------------------------------------------------------
| Recruitment Eyebrow
|--------------------------------------------------------------------------
*/

.recruitment-eyebrow {
    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 20px;

    color: var(--recruitment-primary);

    font-size: 0.78rem;
    font-weight: 700;

    line-height: 1.6;

    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.eyebrow-line {
    flex-shrink: 0;

    width: 34px;
    height: 2px;

    background: var(--recruitment-secondary);
}

/*
|--------------------------------------------------------------------------
| Section Heading
|--------------------------------------------------------------------------
*/

.recruitment-heading {
    margin: 0 0 24px;

    color: var(--recruitment-navy);

    font-size: clamp(
        2rem,
        3.8vw,
        3.3rem
    );

    font-weight: 750;
    line-height: 1.2;

    letter-spacing: -0.04em;
}

.recruitment-heading span {
    color: var(--recruitment-primary);
}

/*
|--------------------------------------------------------------------------
| Section Introduction
|--------------------------------------------------------------------------
*/

.recruitment-intro {
    margin: 0 0 16px;

    color: #334155;

    font-size: 1.08rem;
    font-weight: 500;

    line-height: 1.8;
}

.recruitment-description {
    margin: 0 0 32px;

    color: var(--recruitment-text);

    font-size: 0.95rem;

    line-height: 1.85;
}

/*
|--------------------------------------------------------------------------
| Recruitment Features
|--------------------------------------------------------------------------
*/

.recruitment-features {
    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 24px;

    margin: 0;
    padding: 0;

    list-style: none;
}

.recruitment-feature {
    display: flex;

    flex-direction: column;

    align-items: flex-start;

    gap: 14px;

    min-width: 0;
}

.feature-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 50px;
    height: 50px;

    background: #ffffff;

    border: 1px solid #dce7f3;
    border-radius: 10px;

    color: var(--recruitment-primary);

    transition:
        background-color 220ms ease,
        color 220ms ease,
        transform 220ms ease;
}

.feature-content {
    min-width: 0;
}

.feature-content h3 {
    margin: 0 0 8px;

    color: var(--recruitment-navy);

    font-size: 0.95rem;
    font-weight: 700;

    line-height: 1.5;
}

.feature-content p {
    margin: 0;

    color: var(--recruitment-text);

    font-size: 0.85rem;

    line-height: 1.75;
}

/*
|--------------------------------------------------------------------------
| Recruitment Action Buttons
|--------------------------------------------------------------------------
*/

.recruitment-actions {
    display: flex;

    flex-wrap: wrap;

    align-items: center;

    gap: 14px;

    margin-top: 34px;
}

.recruitment-button {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 12px;

    min-height: 54px;

    padding: 14px 22px;

    border: 1px solid transparent;
    border-radius: 8px;

    font-size: 0.88rem;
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

.recruitment-button--primary {
    background: var(--recruitment-primary);

    border-color: var(--recruitment-primary);

    color: #ffffff;
}

.recruitment-button--primary:hover {
    background: #004b94;

    border-color: #004b94;

    color: #ffffff;

    transform: translateY(-2px);
}

.recruitment-button--outline {
    background: transparent;

    border-color: var(--recruitment-primary);

    color: var(--recruitment-primary);
}

.recruitment-button--outline:hover {
    background: var(--recruitment-primary);

    color: #ffffff;
}

.recruitment-button svg {
    flex-shrink: 0;
}

/*
|--------------------------------------------------------------------------
| Dashboard Visual Container
|--------------------------------------------------------------------------
*/

.recruitment-visual {
    position: relative;

    isolation: isolate;

    min-width: 0;

    padding: 24px;
}

.recruitment-decoration {
    position: absolute;

    inset: 0;

    z-index: -1;

    background:
        radial-gradient(
            circle at 10% 10%,
            rgba(65, 182, 230, 0.28),
            transparent 50%
        ),
        linear-gradient(
            145deg,
            #dcecff,
            #e8f2ff
        );

    border: 1px solid #cfe0f2;
    border-radius: 26px;
}

/*
|--------------------------------------------------------------------------
| Recruitment Dashboard
|--------------------------------------------------------------------------
*/

.recruitment-dashboard {
    display: flex;

    flex-direction: column;

    width: 100%;

    overflow: hidden;

    background: #ffffff;

    border: 1px solid var(--recruitment-border);
    border-radius: 16px;

    box-shadow:
        0 20px 55px rgba(15, 23, 42, 0.12);
}

/*
|--------------------------------------------------------------------------
| Dashboard Header
|--------------------------------------------------------------------------
*/

.dashboard-header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 12px;

    padding: 22px;

    border-bottom: 1px solid var(--recruitment-border);
}

.dashboard-brand {
    display: flex;

    align-items: center;

    gap: 12px;

    min-width: 0;
}

.dashboard-brand-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 48px;
    height: 48px;

    background: var(--recruitment-primary);

    border-radius: 10px;

    color: #ffffff;
}

.dashboard-brand h3 {
    margin: 0 0 5px;

    color: var(--recruitment-navy);

    font-size: 0.9rem;
    font-weight: 800;

    line-height: 1.4;
}

.dashboard-brand p {
    margin: 0;

    color: var(--recruitment-text);

    font-size: 0.72rem;

    line-height: 1.5;
}

.demo-label,
.example-label {
    flex-shrink: 0;

    padding: 6px 9px;

    background: #f1f5f9;

    border: 1px solid #e2e8f0;
    border-radius: 5px;

    color: #475569;

    font-size: 0.65rem;
    font-weight: 600;
}

.demo-label {
    text-transform: uppercase;
}

/*
|--------------------------------------------------------------------------
| Dashboard Body
|--------------------------------------------------------------------------
*/

.dashboard-body {
    display: flex;

    flex-direction: column;

    gap: 20px;

    min-width: 0;

    padding: 22px;

    background: #f8fafc;
}

.dashboard-welcome {
    display: flex;

    align-items: flex-start;
    justify-content: space-between;

    gap: 10px;
}

.dashboard-welcome h4 {
    margin: 0 0 6px;

    color: var(--recruitment-navy);

    font-size: 1.1rem;
    font-weight: 750;
}

.dashboard-welcome p {
    margin: 0;

    color: var(--recruitment-text);

    font-size: 0.72rem;

    line-height: 1.5;
}

/*
|--------------------------------------------------------------------------
| Recruitment Metrics
|--------------------------------------------------------------------------
*/

.recruitment-metrics {
    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 12px;
}

.metric-card {
    display: flex;

    flex-direction: column;

    gap: 11px;

    min-width: 0;

    padding: 16px;

    background: #ffffff;

    border: 1px solid #e2e8f0;
    border-radius: 9px;
}

.metric-header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 8px;
}

.metric-header > span {
    color: var(--recruitment-text);

    font-size: 0.72rem;
    font-weight: 500;

    line-height: 1.5;
}

.metric-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 32px;
    height: 32px;

    background: #e8f2ff;

    border-radius: 7px;

    color: var(--recruitment-primary);
}

.metric-value {
    color: var(--recruitment-navy);

    font-size: 1.9rem;
    font-weight: 750;

    line-height: 1;

    letter-spacing: -0.04em;

    font-variant-numeric: tabular-nums;
}

.metric-description {
    color: var(--recruitment-text);

    font-size: 0.65rem;

    line-height: 1.5;
}

/*
|--------------------------------------------------------------------------
| Dashboard Panels
|--------------------------------------------------------------------------
*/

.pipeline-panel,
.candidate-panel {
    min-width: 0;

    padding: 18px;

    background: #ffffff;

    border: 1px solid #e2e8f0;
    border-radius: 10px;
}

.panel-heading {
    margin-bottom: 18px;
}

.panel-heading h4 {
    margin: 0 0 6px;

    color: var(--recruitment-navy);

    font-size: 0.9rem;
    font-weight: 700;

    line-height: 1.5;
}

.panel-heading p {
    margin: 0;

    color: var(--recruitment-text);

    font-size: 0.7rem;

    line-height: 1.5;
}

/*
|--------------------------------------------------------------------------
| Recruitment Pipeline
|--------------------------------------------------------------------------
*/

.pipeline-list {
    display: flex;

    flex-direction: column;

    gap: 16px;

    margin: 0;
    padding: 0;

    list-style: none;
}

.pipeline-stage {
    display: flex;

    flex-direction: column;

    gap: 8px;
}

.pipeline-stage-header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 12px;
}

.pipeline-stage-header span {
    color: #475569;

    font-size: 0.72rem;

    line-height: 1.5;
}

.pipeline-stage-header strong {
    color: var(--recruitment-navy);

    font-size: 0.75rem;
    font-weight: 700;

    font-variant-numeric: tabular-nums;
}

.pipeline-track {
    width: 100%;
    height: 8px;

    overflow: hidden;

    background: #e8eef5;

    border-radius: 10px;
}

.pipeline-fill {
    height: 100%;

    background:
        linear-gradient(
            90deg,
            #005eb8,
            #41b6e6
        );

    border-radius: 10px;
}

.pipeline-fill--success {
    background: var(--recruitment-success);
}

.pipeline-caption {
    margin: 16px 0 0;

    color: var(--recruitment-text);

    font-size: 0.65rem;

    line-height: 1.6;
}

/*
|--------------------------------------------------------------------------
| Candidate Panel
|--------------------------------------------------------------------------
*/

.candidate-panel-header {
    display: flex;

    align-items: flex-start;
    justify-content: space-between;

    gap: 12px;
}

.candidate-count {
    flex-shrink: 0;

    padding: 5px 8px;

    background: #f1f5f9;

    border-radius: 5px;

    color: #475569;

    font-size: 0.65rem;
    font-weight: 600;
}

/*
|--------------------------------------------------------------------------
| Candidate Filter
|--------------------------------------------------------------------------
*/

.candidate-filter {
    display: flex;

    flex-direction: column;

    gap: 8px;

    margin-bottom: 12px;
}

.candidate-filter label {
    color: #475569;

    font-size: 0.7rem;
    font-weight: 600;
}

.candidate-filter select {
    display: block;

    width: 100%;

    min-height: 44px;

    padding: 9px 12px;

    background: #ffffff;

    border: 1px solid #cbd5e1;
    border-radius: 6px;

    color: var(--recruitment-navy);

    font-family: inherit;

    font-size: 0.75rem;

    cursor: pointer;
}

.candidate-filter select:hover {
    border-color: var(--recruitment-primary);
}

/*
|--------------------------------------------------------------------------
| Candidate Records
|--------------------------------------------------------------------------
*/

.candidate-list {
    display: flex;

    flex-direction: column;

    margin: 0;
    padding: 0;

    list-style: none;
}

.candidate-record {
    display: flex;

    align-items: center;

    gap: 10px;

    min-width: 0;

    padding: 13px 0;

    border-bottom: 1px solid #edf2f7;
}

.candidate-record:last-child {
    border-bottom: 0;
}

.candidate-avatar {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 36px;
    height: 36px;

    background: #e8f2ff;

    border-radius: 50%;

    color: var(--recruitment-primary);
}

.candidate-information {
    flex: 1;

    min-width: 0;
}

.candidate-information h5 {
    margin: 0 0 5px;

    color: var(--recruitment-navy);

    font-size: 0.75rem;
    font-weight: 600;

    line-height: 1.5;
}

.candidate-information p {
    margin: 0;

    color: var(--recruitment-text);

    font-size: 0.65rem;
}

/*
|--------------------------------------------------------------------------
| Recruitment Status Indicators
|--------------------------------------------------------------------------
*/

.candidate-status {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;

    gap: 5px;

    padding: 6px 8px;

    border-radius: 5px;

    font-size: 0.6rem;
    font-weight: 600;

    line-height: 1.4;
}

.status-dot {
    flex-shrink: 0;

    width: 6px;
    height: 6px;

    background: currentColor;

    border-radius: 50%;
}

.status--new {
    background: #e8f2ff;

    color: #005eb8;
}

.status--screening {
    background: #f1f5f9;

    color: #475569;
}

.status--interview {
    background: #eff6ff;

    color: #1d4ed8;
}

.status--verification {
    background: #fffbeb;

    color: #92400e;
}

.status--placed {
    background: #ecfdf5;

    color: #047857;
}

/*
|--------------------------------------------------------------------------
| Candidate Empty State
|--------------------------------------------------------------------------
*/

.candidate-empty {
    display: flex;

    flex-direction: column;

    align-items: center;

    gap: 12px;

    padding: 28px 12px;

    color: var(--recruitment-primary);

    text-align: center;
}

.candidate-empty h5 {
    margin: 0;

    color: var(--recruitment-navy);

    font-size: 0.9rem;
}

.candidate-empty p {
    margin: 0;

    color: var(--recruitment-text);

    font-size: 0.75rem;
}

.candidate-empty button {
    min-height: 44px;

    padding: 10px 16px;

    background: #e8f2ff;

    border: 1px solid #dce7f3;
    border-radius: 6px;

    color: var(--recruitment-primary);

    font-family: inherit;

    font-size: 0.75rem;
    font-weight: 600;

    cursor: pointer;
}

/*
|--------------------------------------------------------------------------
| Dashboard Footer
|--------------------------------------------------------------------------
*/

.dashboard-footer {
    display: flex;

    align-items: flex-start;

    gap: 10px;

    padding: 18px 22px;

    border-top: 1px solid var(--recruitment-border);

    color: var(--recruitment-primary);
}

.dashboard-footer :deep(svg) {
    flex-shrink: 0;
}

.dashboard-footer p {
    margin: 0;

    color: var(--recruitment-text);

    font-size: 0.7rem;

    line-height: 1.7;
}

.visual-caption {
    margin: 18px 0 0;

    color: var(--recruitment-text);

    font-size: 0.72rem;

    line-height: 1.6;

    text-align: center;
}

/*
|--------------------------------------------------------------------------
| Recruitment Benefits
|--------------------------------------------------------------------------
*/

.recruitment-benefits {
    margin-top: 85px;

    padding-top: 60px;

    border-top: 1px solid var(--recruitment-border);
}

.benefits-header {
    max-width: 760px;

    margin: 0 auto 36px;

    text-align: center;
}

.benefits-header > span {
    display: block;

    margin-bottom: 14px;

    color: var(--recruitment-primary);

    font-size: 0.72rem;
    font-weight: 700;

    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.benefits-header h3 {
    margin: 0 0 16px;

    color: var(--recruitment-navy);

    font-size: clamp(
        1.6rem,
        3vw,
        2.2rem
    );

    font-weight: 750;

    line-height: 1.3;

    letter-spacing: -0.03em;
}

.benefits-header p {
    margin: 0;

    color: var(--recruitment-text);

    font-size: 0.95rem;

    line-height: 1.8;
}

.benefits-grid {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 24px;

    margin: 0;
    padding: 0;

    list-style: none;
}

.benefit-card {
    min-width: 0;

    padding: 28px;

    background: #ffffff;

    border: 1px solid var(--recruitment-border);
    border-radius: 12px;

    transition:
        border-color 220ms ease,
        box-shadow 220ms ease,
        transform 220ms ease;
}

.benefit-number {
    display: block;

    margin-bottom: 22px;

    color: #b5cce5;

    font-size: 2.8rem;
    font-weight: 800;

    line-height: 1;

    letter-spacing: -0.06em;
}

.benefit-card h4 {
    margin: 0 0 12px;

    color: var(--recruitment-navy);

    font-size: 1.05rem;
    font-weight: 700;

    line-height: 1.5;
}

.benefit-card p {
    margin: 0;

    color: var(--recruitment-text);

    font-size: 0.85rem;

    line-height: 1.8;
}

/*
|--------------------------------------------------------------------------
| Recruitment Governance Notice
|--------------------------------------------------------------------------
*/

.recruitment-notice {
    display: flex;

    align-items: flex-start;

    gap: 18px;

    margin-top: 32px;

    padding: 24px;

    background: #ffffff;

    border: 1px solid var(--recruitment-border);
    border-left: 4px solid var(--recruitment-primary);

    border-radius: 8px;
}

.notice-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 48px;
    height: 48px;

    background: #e8f2ff;

    border-radius: 10px;

    color: var(--recruitment-primary);
}

.recruitment-notice h3 {
    margin: 0 0 8px;

    color: var(--recruitment-navy);

    font-size: 0.95rem;
    font-weight: 700;

    line-height: 1.5;
}

.recruitment-notice p {
    margin: 0;

    color: var(--recruitment-text);

    font-size: 0.85rem;

    line-height: 1.8;
}

/*
|--------------------------------------------------------------------------
| Keyboard Accessibility
|--------------------------------------------------------------------------
*/

.recruitment-button:focus-visible,
.candidate-filter select:focus-visible,
.candidate-empty button:focus-visible {
    outline: 3px solid var(--recruitment-primary);

    outline-offset: 4px;
}

.recruitment-sr-only {
    position: absolute;

    width: 1px;
    height: 1px;

    padding: 0;
    margin: -1px;

    overflow: hidden;

    clip: rect(0, 0, 0, 0);

    white-space: nowrap;

    border: 0;
}

/*
|--------------------------------------------------------------------------
| Desktop Hover Effects
|--------------------------------------------------------------------------
*/

@media (hover: hover) and (pointer: fine) {
    .recruitment-feature:hover
    .feature-icon {
        background: var(--recruitment-primary);

        color: #ffffff;

        transform: translateY(-2px);
    }

    .benefit-card:hover {
        border-color: rgba(0, 94, 184, 0.3);

        box-shadow:
            0 12px 30px rgba(15, 23, 42, 0.07);

        transform: translateY(-4px);
    }
}

/*
|--------------------------------------------------------------------------
| Large Desktop
|--------------------------------------------------------------------------
*/

@media (min-width: 1600px) {
    .recruitment-section {
        padding: 130px 0;
    }

    .recruitment-visual {
        padding: 30px;
    }

    .feature-content p {
        font-size: 0.9rem;
    }
}

/*
|--------------------------------------------------------------------------
| Laptop
|--------------------------------------------------------------------------
*/

@media (max-width: 1199px) {
    .recruitment-section {
        padding: 90px 0;
    }

    .recruitment-container {
        width: calc(100% - 80px);
    }

    .recruitment-layout {
        gap: 32px;
    }

    .recruitment-visual {
        padding: 16px;
    }

    .dashboard-header,
    .dashboard-body,
    .dashboard-footer {
        padding: 18px;
    }

    .metric-card {
        padding: 13px;
    }

    .metric-value {
        font-size: 1.65rem;
    }

    .benefits-grid {
        gap: 18px;
    }

    .benefit-card {
        padding: 22px;
    }
}

/*
|--------------------------------------------------------------------------
| Tablet
|--------------------------------------------------------------------------
*/

@media (max-width: 991px) {
    .recruitment-section {
        padding: 75px 0;
    }

    .recruitment-container {
        width: calc(100% - 56px);
    }

    .recruitment-layout {
        grid-template-columns: 1fr;

        gap: 44px;
    }

    .recruitment-content {
        order: -1;

        max-width: 800px;
    }

    .recruitment-visual {
        width: 100%;

        max-width: 680px;

        margin-inline: auto;

        padding: 24px;
    }

    .recruitment-feature {
        flex-direction: row;
    }

    .recruitment-benefits {
        margin-top: 60px;

        padding-top: 45px;
    }

    .benefits-grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }
}

/*
|--------------------------------------------------------------------------
| Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 767px) {
    .recruitment-section {
        padding: 60px 0;

        scroll-margin-top: 80px;
    }

    .recruitment-container {
        width: calc(100% - 40px);
    }

    .recruitment-eyebrow {
        margin-bottom: 16px;

        font-size: 0.7rem;

        letter-spacing: 0.1em;
    }

    .recruitment-heading {
        margin-bottom: 20px;

        font-size: clamp(
            1.9rem,
            6vw,
            2.5rem
        );
    }

    .recruitment-intro {
        font-size: 1rem;
    }

    .recruitment-description {
        margin-bottom: 26px;

        font-size: 0.9rem;
    }

    .recruitment-features {
        grid-template-columns: 1fr;

        gap: 22px;
    }

    .recruitment-actions {
        flex-direction: column;

        align-items: stretch;

        margin-top: 28px;
    }

    .recruitment-button {
        width: 100%;
    }

    .recruitment-visual {
        padding: 10px;
    }

    .recruitment-decoration {
        border-radius: 18px;
    }

    .recruitment-dashboard {
        border-radius: 12px;
    }

    .dashboard-header,
    .dashboard-body,
    .dashboard-footer {
        padding: 14px;
    }

    .dashboard-body {
        gap: 16px;
    }

    .dashboard-brand {
        gap: 9px;
    }

    .dashboard-brand-icon {
        width: 40px;
        height: 40px;
    }

    .dashboard-brand h3 {
        font-size: 0.75rem;
    }

    .dashboard-brand p {
        font-size: 0.65rem;
    }

    .dashboard-welcome h4 {
        font-size: 0.95rem;
    }

    .recruitment-metrics {
        gap: 9px;
    }

    .metric-card {
        padding: 12px;
    }

    .metric-icon {
        width: 26px;
        height: 26px;
    }

    .metric-value {
        font-size: 1.5rem;
    }

    .pipeline-panel,
    .candidate-panel {
        padding: 13px;
    }

    .candidate-record {
        flex-wrap: wrap;
    }

    .candidate-information {
        flex-basis: calc(100% - 46px);
    }

    .candidate-status {
        margin-left: 46px;
    }

    .recruitment-benefits {
        margin-top: 45px;

        padding-top: 36px;
    }

    .benefits-grid {
        grid-template-columns: 1fr;

        gap: 16px;
    }

    .benefit-card {
        padding: 24px;
    }

    .recruitment-notice {
        flex-direction: column;

        gap: 14px;

        padding: 20px;
    }
}

/*
|--------------------------------------------------------------------------
| Small Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 375px) {
    .recruitment-container {
        width: calc(100% - 32px);
    }

    .recruitment-visual {
        padding: 7px;
    }

    .dashboard-header,
    .dashboard-body,
    .dashboard-footer {
        padding: 12px;
    }

    .dashboard-welcome {
        flex-wrap: wrap;
    }

    .dashboard-brand h3 {
        font-size: 0.7rem;
    }

    .metric-card {
        padding: 10px;
    }

    .metric-header {
        flex-direction: column;

        align-items: flex-start;
    }
}

/*
|--------------------------------------------------------------------------
| Reduced Motion Accessibility
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {
    .feature-icon,
    .recruitment-button,
    .benefit-card {
        transition: none;
    }

    .recruitment-feature:hover
    .feature-icon,
    .recruitment-button:hover,
    .benefit-card:hover {
        transform: none;
    }
}

/*
|--------------------------------------------------------------------------
| Print Styling
|--------------------------------------------------------------------------
*/

@media print {
    .recruitment-section {
        padding: 30px 0;

        background: #ffffff;
    }

    .recruitment-container {
        width: 100%;
    }

    .recruitment-layout {
        grid-template-columns: 1fr;
    }

    .recruitment-content {
        order: -1;
    }

    .recruitment-actions,
    .recruitment-decoration,
    .candidate-filter {
        display: none;
    }

    .recruitment-visual {
        padding: 0;
    }

    .recruitment-dashboard {
        box-shadow: none;

        break-inside: avoid;
    }

    .benefits-grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .benefit-card {
        break-inside: avoid;
    }
}
</style>
