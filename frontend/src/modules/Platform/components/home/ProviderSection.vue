
<script setup lang="ts">
/*
|--------------------------------------------------------------------------
| Skybod Care Pass
|--------------------------------------------------------------------------
| Healthcare Provider Solutions
|--------------------------------------------------------------------------
|
| Public-facing introduction to healthcare provider solutions.
|
| Features:
| - Workforce management overview
| - Healthcare recruitment solutions
| - Shift and scheduling management
| - Candidate management
| - Compliance monitoring
| - Timesheet management
| - Invoicing management
| - Illustrative provider dashboard
| - Responsive workforce activity chart
| - Provider registration integration
| - Accessible semantic markup
| - Scoped healthcare brand styling
|
| IMPORTANT:
| Dashboard statistics and workforce records are illustrative.
| Actual provider information must be retrieved from the
| authenticated and tenant-isolated Laravel API.
|
*/

import { site } from '../../siteConfig'

import Icon from '@/components/Icon.vue'

/*
|--------------------------------------------------------------------------
| TypeScript Interfaces
|--------------------------------------------------------------------------
*/

interface ProviderFeature {
    id: string
    icon: string
    title: string
    description: string
}

interface ProviderMetric {
    id: string
    icon: string
    label: string
    value: number
    description: string
}

interface WorkforceActivity {
    day: string
    scheduled: number
    completed: number
}

type ComplianceStatus =
    | 'verified'
    | 'pending'
    | 'expiring'

interface WorkforceApplication {
    id: string
    reference: string
    role: string
    status: ComplianceStatus
}

interface ProviderOrganisation {
    id: string
    title: string
    description: string
}

/*
|--------------------------------------------------------------------------
| Provider Features
|--------------------------------------------------------------------------
*/

const features: ReadonlyArray<ProviderFeature> = [
    {
        id: 'recruitment',

        icon: 'user-check',

        title: 'Workforce Recruitment',

        description:
            'Connect with healthcare professionals and manage recruitment activities through a centralised workforce platform.',
    },

    {
        id: 'shift-management',

        icon: 'clock',

        title: 'Shift Management',

        description:
            'Organise staffing requirements, publish available shifts and coordinate workforce schedules.',
    },

    {
        id: 'compliance',

        icon: 'shield',

        title: 'Compliance Monitoring',

        description:
            'Review professional verification information and identify compliance requirements before placement.',
    },

    {
        id: 'candidate-management',

        icon: 'user',

        title: 'Candidate Management',

        description:
            'Manage applications, review professional profiles and support informed recruitment decisions.',
    },

    {
        id: 'timesheets',

        icon: 'file-check',

        title: 'Digital Timesheets',

        description:
            'Support the recording, review and approval of workforce hours through structured timesheet workflows.',
    },

    {
        id: 'invoicing',

        icon: 'dashboard',

        title: 'Invoicing Management',

        description:
            'Bring workforce billing, invoice records and related financial activities into one organised environment.',
    },
]

/*
|--------------------------------------------------------------------------
| Supported Organisation Types
|--------------------------------------------------------------------------
*/

const organisations:
    ReadonlyArray<ProviderOrganisation> = [

    {
        id: 'care-homes',

        title: 'Care Homes',

        description:
            'Residential and nursing care organisations.',
    },

    {
        id: 'healthcare-agencies',

        title: 'Healthcare Agencies',

        description:
            'Healthcare staffing and recruitment businesses.',
    },

    {
        id: 'supported-living',

        title: 'Supported Living',

        description:
            'Supported living and independent care services.',
    },

    {
        id: 'domiciliary-care',

        title: 'Domiciliary Care',

        description:
            'Home care and community-based care providers.',
    },
]

/*
|--------------------------------------------------------------------------
| Illustrative Dashboard Metrics
|--------------------------------------------------------------------------
*/

const metrics: ReadonlyArray<ProviderMetric> = [
    {
        id: 'professionals',

        icon: 'user',

        label: 'Active professionals',

        value: 128,

        description: 'Workforce profiles',
    },

    {
        id: 'shifts',

        icon: 'clock',

        label: 'Open shifts',

        value: 24,

        description: 'Staffing requirements',
    },

    {
        id: 'applications',

        icon: 'briefcase',

        label: 'Pending applications',

        value: 36,

        description: 'Awaiting review',
    },

    {
        id: 'compliance',

        icon: 'shield',

        label: 'Compliance reviews',

        value: 8,

        description: 'Requires attention',
    },
]

/*
|--------------------------------------------------------------------------
| Illustrative Workforce Activity
|--------------------------------------------------------------------------
*/

const workforceActivity:
    ReadonlyArray<WorkforceActivity> = [

    {
        day: 'Mon',
        scheduled: 43,
        completed: 32,
    },

    {
        day: 'Tue',
        scheduled: 65,
        completed: 48,
    },

    {
        day: 'Wed',
        scheduled: 51,
        completed: 39,
    },

    {
        day: 'Thu',
        scheduled: 79,
        completed: 60,
    },

    {
        day: 'Fri',
        scheduled: 68,
        completed: 52,
    },

    {
        day: 'Sat',
        scheduled: 91,
        completed: 73,
    },

    {
        day: 'Sun',
        scheduled: 80,
        completed: 64,
    },
]

/*
|--------------------------------------------------------------------------
| Illustrative Workforce Applications
|--------------------------------------------------------------------------
*/

const applications:
    ReadonlyArray<WorkforceApplication> = [

    {
        id: 'application-001',

        reference: 'SCP-001028',

        role: 'Healthcare Assistant',

        status: 'verified',
    },

    {
        id: 'application-002',

        reference: 'SCP-001029',

        role: 'Support Worker',

        status: 'pending',
    },

    {
        id: 'application-003',

        reference: 'SCP-001030',

        role: 'Senior Carer',

        status: 'expiring',
    },
]

/*
|--------------------------------------------------------------------------
| Compliance Status Configuration
|--------------------------------------------------------------------------
*/

const statusLabels:
    Record<ComplianceStatus, string> = {

    verified: 'Verified',

    pending: 'Pending review',

    expiring: 'Expiring soon',
}

/*
|--------------------------------------------------------------------------
| Workforce Chart Configuration
|--------------------------------------------------------------------------
*/

const chartMaximum = 100

const chartHeight = 140

const chartTicks = [
    100,
    75,
    50,
    25,
    0,
]

/*
|--------------------------------------------------------------------------
| Chart Helpers
|--------------------------------------------------------------------------
*/

function getBarHeight(value: number): number {
    const normalisedValue = Math.min(
        chartMaximum,
        Math.max(0, value),
    )

    return (
        normalisedValue / chartMaximum
    ) * chartHeight
}

function getChartY(value: number): number {
    return 155 - getBarHeight(value)
}

function getChartX(index: number): number {
    return 55 + index * 59
}

/*
|--------------------------------------------------------------------------
| Number Formatting
|--------------------------------------------------------------------------
*/

const numberFormatter = new Intl.NumberFormat(
    'en-GB',
)

function formatNumber(value: number): string {
    return numberFormatter.format(value)
}
</script>

<template>
    <section
        id="providers"
        class="provider-section"
        aria-labelledby="provider-section-heading"
    >
        <div class="provider-section__container">

            <!-- Main Provider Layout -->

            <div class="provider-section__layout">

                <!-- Left: Provider Information -->

                <div class="provider-section__content">

                    <div class="provider-section__eyebrow">

                        <span
                            class="provider-section__eyebrow-line"
                            aria-hidden="true"
                        ></span>

                        <span>
                            Healthcare Provider Solutions
                        </span>

                    </div>

                    <h2
                        id="provider-section-heading"
                        class="provider-section__heading"
                    >
                        Build a workforce

                        <span>
                            you can trust.
                        </span>
                    </h2>

                    <p class="provider-section__intro">
                        Bring your healthcare recruitment,
                        workforce operations and compliance
                        management together through one
                        connected digital platform.
                    </p>

                    <p class="provider-section__description">
                        Skybod Care Pass is designed to help
                        healthcare organisations simplify
                        workforce onboarding, coordinate
                        staffing requirements and maintain
                        visibility across professional
                        verification and business operations.
                    </p>

                    <!-- Provider Features -->

                    <ul class="provider-features">

                        <li
                            v-for="feature in features"
                            :key="feature.id"
                            class="provider-feature"
                        >

                            <div
                                class="provider-feature__icon"
                                aria-hidden="true"
                            >
                                <Icon
                                    :name="feature.icon"
                                    :size="23"
                                />
                            </div>

                            <div class="provider-feature__content">

                                <h3>
                                    {{ feature.title }}
                                </h3>

                                <p>
                                    {{ feature.description }}
                                </p>

                            </div>

                        </li>

                    </ul>

                    <!-- Provider Action Buttons -->

                    <div class="provider-section__actions">

                        <a
                            :href="site.providerSignupUrl"
                            class="
                                provider-button
                                provider-button--primary
                            "
                        >
                            <span>
                                Register as a Provider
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
                                provider-button
                                provider-button--outline
                            "
                        >
                            Book a Demo
                        </a>

                    </div>

                </div>

                <!-- Right: Provider Dashboard Preview -->

                <div class="provider-section__visual">

                    <div
                        class="provider-section__decoration"
                        aria-hidden="true"
                    ></div>

                    <article
                        class="provider-dashboard"
                        aria-labelledby="provider-dashboard-heading"
                    >

                        <!-- Dashboard Header -->

                        <header class="provider-dashboard__header">

                            <div class="provider-dashboard__brand">

                                <div
                                    class="provider-dashboard__brand-icon"
                                    aria-hidden="true"
                                >
                                    <Icon
                                        name="building"
                                        :size="28"
                                    />
                                </div>

                                <div>

                                    <h3
                                        id="provider-dashboard-heading"
                                    >
                                        SKYBOD PROVIDER
                                    </h3>

                                    <p>
                                        Workforce Management
                                    </p>

                                </div>

                            </div>

                            <span class="provider-dashboard__demo">
                                Demo
                            </span>

                        </header>

                        <!-- Dashboard Main Content -->

                        <div class="provider-dashboard__body">

                            <!-- Dashboard Welcome -->

                            <div class="provider-dashboard__welcome">

                                <div>

                                    <h4>
                                        Workforce overview
                                    </h4>

                                    <p>
                                        Your organisation at a glance
                                    </p>

                                </div>

                                <span class="provider-dashboard__period">
                                    Example data
                                </span>

                            </div>

                            <!-- Workforce Metrics -->

                            <div class="provider-metrics">

                                <div
                                    v-for="metric in metrics"
                                    :key="metric.id"
                                    class="provider-metric"
                                >

                                    <div class="provider-metric__header">

                                        <span>
                                            {{ metric.label }}
                                        </span>

                                        <div
                                            class="provider-metric__icon"
                                            aria-hidden="true"
                                        >
                                            <Icon
                                                :name="metric.icon"
                                                :size="18"
                                            />
                                        </div>

                                    </div>

                                    <strong class="provider-metric__value">
                                        {{ formatNumber(metric.value) }}
                                    </strong>

                                    <span class="provider-metric__description">
                                        {{ metric.description }}
                                    </span>

                                </div>

                            </div>

                            <!-- Workforce Activity Chart -->

                            <section
                                class="provider-chart"
                                aria-labelledby="provider-chart-heading"
                            >

                                <div class="provider-chart__header">

                                    <div>

                                        <h4
                                            id="provider-chart-heading"
                                        >
                                            Workforce activity
                                        </h4>

                                        <p>
                                            Illustrative weekly shift activity
                                        </p>

                                    </div>

                                </div>

                                <!-- Chart Legend -->

                                <div class="provider-chart__legend">

                                    <span>

                                        <i
                                            class="
                                                provider-chart__legend-dot
                                                provider-chart__legend-dot--scheduled
                                            "
                                            aria-hidden="true"
                                        ></i>

                                        Scheduled

                                    </span>

                                    <span>

                                        <i
                                            class="
                                                provider-chart__legend-dot
                                                provider-chart__legend-dot--completed
                                            "
                                            aria-hidden="true"
                                        ></i>

                                        Completed

                                    </span>

                                </div>

                                <!-- SVG Workforce Chart -->

                                <svg
                                    viewBox="0 0 470 185"
                                    class="provider-chart__svg"
                                    role="img"
                                    aria-label="
                                        Illustrative weekly chart
                                        comparing scheduled and
                                        completed healthcare shifts
                                    "
                                >

                                    <!-- Chart Grid Lines -->

                                    <g
                                        v-for="tick in chartTicks"
                                        :key="tick"
                                    >

                                        <line
                                            x1="38"
                                            :y1="getChartY(tick)"
                                            x2="465"
                                            :y2="getChartY(tick)"
                                            stroke="#e2e8f0"
                                            stroke-dasharray="4 4"
                                        />

                                        <text
                                            x="28"
                                            :y="getChartY(tick) + 4"
                                            text-anchor="end"
                                            fill="#64748b"
                                            font-size="10"
                                        >
                                            {{ tick }}
                                        </text>

                                    </g>

                                    <!-- Chart Data -->

                                    <g
                                        v-for="(activity, index)
                                            in workforceActivity"
                                        :key="activity.day"
                                    >

                                        <title>
                                            {{ activity.day }}:
                                            {{ activity.scheduled }}
                                            scheduled shifts,
                                            {{ activity.completed }}
                                            completed shifts
                                        </title>

                                        <!-- Scheduled Shifts -->

                                        <rect
                                            :x="getChartX(index)"
                                            :y="
                                                getChartY(
                                                    activity.scheduled
                                                )
                                            "
                                            width="16"
                                            :height="
                                                getBarHeight(
                                                    activity.scheduled
                                                )
                                            "
                                            rx="3"
                                            fill="#005eb8"
                                        />

                                        <!-- Completed Shifts -->

                                        <rect
                                            :x="getChartX(index) + 20"
                                            :y="
                                                getChartY(
                                                    activity.completed
                                                )
                                            "
                                            width="16"
                                            :height="
                                                getBarHeight(
                                                    activity.completed
                                                )
                                            "
                                            rx="3"
                                            fill="#41b6e6"
                                        />

                                        <!-- Day Label -->

                                        <text
                                            :x="getChartX(index) + 18"
                                            y="177"
                                            text-anchor="middle"
                                            fill="#64748b"
                                            font-size="10"
                                        >
                                            {{ activity.day }}
                                        </text>

                                    </g>

                                </svg>

                                <!-- Accessible Chart Data -->

                                <table class="provider-sr-only">

                                    <caption>
                                        Illustrative weekly workforce
                                        activity data
                                    </caption>

                                    <thead>

                                        <tr>

                                            <th scope="col">
                                                Day
                                            </th>

                                            <th scope="col">
                                                Scheduled
                                            </th>

                                            <th scope="col">
                                                Completed
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        <tr
                                            v-for="activity
                                                in workforceActivity"
                                            :key="activity.day"
                                        >

                                            <th scope="row">
                                                {{ activity.day }}
                                            </th>

                                            <td>
                                                {{ activity.scheduled }}
                                            </td>

                                            <td>
                                                {{ activity.completed }}
                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                            </section>

                            <!-- Recent Applications -->

                            <section
                                class="provider-applications"
                                aria-labelledby="provider-applications-heading"
                            >

                                <div class="provider-applications__header">

                                    <h4
                                        id="provider-applications-heading"
                                    >
                                        Recent workforce applications
                                    </h4>

                                    <span>
                                        Example records
                                    </span>

                                </div>

                                <ul class="provider-applications__list">

                                    <li
                                        v-for="application in applications"
                                        :key="application.id"
                                        class="provider-application"
                                    >

                                        <div
                                            class="provider-application__avatar"
                                            aria-hidden="true"
                                        >
                                            <Icon
                                                name="user"
                                                :size="20"
                                            />
                                        </div>

                                        <div class="provider-application__info">

                                            <h5>
                                                {{ application.role }}
                                            </h5>

                                            <p>
                                                {{ application.reference }}
                                            </p>

                                        </div>

                                        <span
                                            class="provider-application__status"
                                            :class="
                                                `status--${application.status}`
                                            "
                                        >

                                            <span
                                                class="provider-status-dot"
                                                aria-hidden="true"
                                            ></span>

                                            {{
                                                statusLabels[
                                                    application.status
                                                ]
                                            }}

                                        </span>

                                    </li>

                                </ul>

                            </section>

                        </div>

                        <!-- Dashboard Footer -->

                        <footer class="provider-dashboard__footer">

                            <svg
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
                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                />

                                <path d="M12 11v5" />

                                <path d="M12 8h.01" />
                            </svg>

                            <p>
                                Illustrative dashboard preview.
                                All statistics and workforce
                                records are demonstration data.
                            </p>

                        </footer>

                    </article>

                    <p class="provider-section__caption">
                        Skybod Care Pass — Provider workforce
                        management interface preview
                    </p>

                </div>

            </div>

            <!-- Supported Healthcare Organisations -->

            <div class="provider-organisations">

                <header class="provider-organisations__header">

                    <span>
                        Connected Healthcare Organisations
                    </span>

                    <h3>
                        Designed for healthcare providers
                    </h3>

                    <p>
                        Supporting different healthcare
                        organisations and workforce
                        management requirements.
                    </p>

                </header>

                <ul class="provider-organisations__grid">

                    <li
                        v-for="organisation in organisations"
                        :key="organisation.id"
                        class="provider-organisation"
                    >

                        <div
                            class="provider-organisation__icon"
                            aria-hidden="true"
                        >
                            <Icon
                                name="building"
                                :size="28"
                            />
                        </div>

                        <h4>
                            {{ organisation.title }}
                        </h4>

                        <p>
                            {{ organisation.description }}
                        </p>

                    </li>

                </ul>

            </div>

            <!-- Provider Compliance Notice -->

            <aside class="provider-notice">

                <div
                    class="provider-notice__icon"
                    aria-hidden="true"
                >
                    <Icon
                        name="shield"
                        :size="24"
                    />
                </div>

                <div>

                    <h3>
                        Responsible workforce management
                    </h3>

                    <p>
                        Healthcare providers remain responsible
                        for applicable recruitment, suitability,
                        regulatory and employment checks.
                        Platform verification indicators support
                        informed decision-making but do not
                        replace provider responsibilities.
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

.provider-section {
    --provider-primary: var(
        --color-primary,
        #005eb8
    );

    --provider-secondary: var(
        --color-secondary,
        #41b6e6
    );

    --provider-navy: #0f172a;
    --provider-white: #ffffff;
    --provider-background: #f0f7ff;
    --provider-text: #64748b;
    --provider-border: #dce7f3;

    --provider-success: #059669;
    --provider-success-bg: #ecfdf5;

    --provider-warning: #b45309;
    --provider-warning-bg: #fffbeb;

    --provider-pending: #475569;
    --provider-pending-bg: #f1f5f9;

    position: relative;

    display: block;

    width: 100%;
    min-width: 0;

    padding: 110px 0;

    background: var(--provider-white);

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

.provider-section__container {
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

.provider-section__layout {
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

.provider-section__content {
    min-width: 0;
}

/*
|--------------------------------------------------------------------------
| Section Eyebrow
|--------------------------------------------------------------------------
*/

.provider-section__eyebrow {
    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 20px;

    color: var(--provider-primary);

    font-size: 0.78rem;
    font-weight: 700;
    line-height: 1.6;

    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.provider-section__eyebrow-line {
    flex-shrink: 0;

    width: 34px;
    height: 2px;

    background: var(--provider-secondary);
}

/*
|--------------------------------------------------------------------------
| Section Heading
|--------------------------------------------------------------------------
*/

.provider-section__heading {
    margin: 0 0 24px;

    color: var(--provider-navy);

    font-size: clamp(
        2rem,
        3.8vw,
        3.3rem
    );

    font-weight: 750;
    line-height: 1.2;

    letter-spacing: -0.04em;
}

.provider-section__heading span {
    color: var(--provider-primary);
}

/*
|--------------------------------------------------------------------------
| Section Introduction
|--------------------------------------------------------------------------
*/

.provider-section__intro {
    margin: 0 0 16px;

    color: #334155;

    font-size: 1.08rem;
    font-weight: 500;
    line-height: 1.8;
}

.provider-section__description {
    margin: 0 0 32px;

    color: var(--provider-text);

    font-size: 0.95rem;
    line-height: 1.85;
}

/*
|--------------------------------------------------------------------------
| Provider Features
|--------------------------------------------------------------------------
*/

.provider-features {
    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 24px 20px;

    margin: 0;
    padding: 0;

    list-style: none;
}

.provider-feature {
    display: flex;

    flex-direction: column;

    align-items: flex-start;

    gap: 13px;

    min-width: 0;
}

/*
|--------------------------------------------------------------------------
| Feature Icons
|--------------------------------------------------------------------------
*/

.provider-feature__icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 48px;
    height: 48px;

    background: #e8f2ff;

    border: 1px solid #dcecff;
    border-radius: 10px;

    color: var(--provider-primary);

    transition:
        background-color 220ms ease,
        color 220ms ease;
}

.provider-feature__content {
    min-width: 0;
}

.provider-feature__content h3 {
    margin: 0 0 8px;

    color: var(--provider-navy);

    font-size: 0.95rem;
    font-weight: 700;
    line-height: 1.5;
}

.provider-feature__content p {
    margin: 0;

    color: var(--provider-text);

    font-size: 0.82rem;
    line-height: 1.75;
}

/*
|--------------------------------------------------------------------------
| Provider Action Buttons
|--------------------------------------------------------------------------
*/

.provider-section__actions {
    display: flex;

    flex-wrap: wrap;

    align-items: center;

    gap: 14px;

    margin-top: 34px;
}

.provider-button {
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

.provider-button--primary {
    background: var(--provider-primary);

    border-color: var(--provider-primary);

    color: var(--provider-white);
}

.provider-button--primary:hover {
    background: #004b94;

    border-color: #004b94;

    color: var(--provider-white);

    transform: translateY(-2px);
}

.provider-button--outline {
    background: transparent;

    border-color: var(--provider-primary);

    color: var(--provider-primary);
}

.provider-button--outline:hover {
    background: var(--provider-primary);

    color: var(--provider-white);
}

.provider-button:focus-visible {
    outline: 3px solid var(--provider-primary);

    outline-offset: 5px;
}

.provider-button svg {
    flex-shrink: 0;
}

/*
|--------------------------------------------------------------------------
| Dashboard Visual Container
|--------------------------------------------------------------------------
*/

.provider-section__visual {
    position: relative;

    isolation: isolate;

    min-width: 0;

    padding: 24px;
}

.provider-section__decoration {
    position: absolute;

    inset: 0;

    z-index: -1;

    background:
        radial-gradient(
            circle at 90% 10%,
            rgba(65, 182, 230, 0.24),
            transparent 50%
        ),
        linear-gradient(
            135deg,
            #e0eeff,
            #f0f7ff
        );

    border: 1px solid #dce7f3;

    border-radius: 26px;
}

/*
|--------------------------------------------------------------------------
| Provider Dashboard
|--------------------------------------------------------------------------
*/

.provider-dashboard {
    display: flex;

    flex-direction: column;

    width: 100%;

    overflow: hidden;

    background: var(--provider-white);

    border: 1px solid var(--provider-border);
    border-radius: 16px;

    box-shadow:
        0 20px 55px rgba(15, 23, 42, 0.12);

    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| Dashboard Header
|--------------------------------------------------------------------------
*/

.provider-dashboard__header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 12px;

    padding: 22px;

    border-bottom: 1px solid var(--provider-border);
}

.provider-dashboard__brand {
    display: flex;

    align-items: center;

    gap: 12px;

    min-width: 0;
}

.provider-dashboard__brand-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 48px;
    height: 48px;

    background: var(--provider-primary);

    border-radius: 10px;

    color: var(--provider-white);
}

.provider-dashboard__brand h3 {
    margin: 0 0 5px;

    color: var(--provider-navy);

    font-size: 0.95rem;
    font-weight: 800;
    line-height: 1.4;
}

.provider-dashboard__brand p {
    margin: 0;

    color: var(--provider-text);

    font-size: 0.75rem;
    line-height: 1.5;
}

.provider-dashboard__demo {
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
| Dashboard Main Body
|--------------------------------------------------------------------------
*/

.provider-dashboard__body {
    display: flex;

    flex-direction: column;

    gap: 22px;

    min-width: 0;

    padding: 22px;

    background: #f8fafc;
}

.provider-dashboard__welcome {
    display: flex;

    align-items: flex-start;
    justify-content: space-between;

    gap: 10px;
}

.provider-dashboard__welcome h4 {
    margin: 0 0 6px;

    color: var(--provider-navy);

    font-size: 1.1rem;
    font-weight: 750;
}

.provider-dashboard__welcome p {
    margin: 0;

    color: var(--provider-text);

    font-size: 0.75rem;
    line-height: 1.5;
}

.provider-dashboard__period {
    flex-shrink: 0;

    padding: 6px 9px;

    background: #ffffff;

    border: 1px solid #e2e8f0;
    border-radius: 5px;

    color: #64748b;

    font-size: 0.65rem;
}

/*
|--------------------------------------------------------------------------
| Workforce Metrics
|--------------------------------------------------------------------------
*/

.provider-metrics {
    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 12px;
}

.provider-metric {
    display: flex;

    flex-direction: column;

    gap: 12px;

    min-width: 0;

    padding: 16px;

    background: #ffffff;

    border: 1px solid #e2e8f0;
    border-radius: 9px;

    box-sizing: border-box;
}

.provider-metric__header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 8px;
}

.provider-metric__header > span {
    color: var(--provider-text);

    font-size: 0.72rem;
    font-weight: 500;
    line-height: 1.5;
}

.provider-metric__icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 32px;
    height: 32px;

    background: #e8f2ff;

    border-radius: 7px;

    color: var(--provider-primary);
}

.provider-metric__value {
    color: var(--provider-navy);

    font-size: 1.9rem;
    font-weight: 750;
    line-height: 1;

    letter-spacing: -0.04em;

    font-variant-numeric: tabular-nums;
}

.provider-metric__description {
    color: var(--provider-text);

    font-size: 0.65rem;
    line-height: 1.5;
}

/*
|--------------------------------------------------------------------------
| Workforce Activity Chart
|--------------------------------------------------------------------------
*/

.provider-chart {
    min-width: 0;

    padding: 18px;

    background: #ffffff;

    border: 1px solid #e2e8f0;
    border-radius: 10px;
}

.provider-chart__header {
    margin-bottom: 16px;
}

.provider-chart__header h4 {
    margin: 0 0 6px;

    color: var(--provider-navy);

    font-size: 0.9rem;
    font-weight: 700;
}

.provider-chart__header p {
    margin: 0;

    color: var(--provider-text);

    font-size: 0.7rem;
    line-height: 1.5;
}

.provider-chart__legend {
    display: flex;

    flex-wrap: wrap;

    align-items: center;

    gap: 14px;

    margin-bottom: 18px;
}

.provider-chart__legend > span {
    display: inline-flex;

    align-items: center;

    gap: 6px;

    color: #475569;

    font-size: 0.68rem;
}

.provider-chart__legend-dot {
    display: inline-block;

    width: 9px;
    height: 9px;

    border-radius: 2px;
}

.provider-chart__legend-dot--scheduled {
    background: #005eb8;
}

.provider-chart__legend-dot--completed {
    background: #41b6e6;
}

.provider-chart__svg {
    display: block;

    width: 100%;
    height: auto;

    overflow: visible;
}

/*
|--------------------------------------------------------------------------
| Workforce Applications
|--------------------------------------------------------------------------
*/

.provider-applications {
    min-width: 0;

    padding: 18px;

    background: #ffffff;

    border: 1px solid #e2e8f0;
    border-radius: 10px;
}

.provider-applications__header {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 10px;

    margin-bottom: 12px;
}

.provider-applications__header h4 {
    margin: 0;

    color: var(--provider-navy);

    font-size: 0.85rem;
    font-weight: 700;
    line-height: 1.5;
}

.provider-applications__header > span {
    color: var(--provider-text);

    font-size: 0.65rem;
}

.provider-applications__list {
    display: flex;

    flex-direction: column;

    margin: 0;
    padding: 0;

    list-style: none;
}

.provider-application {
    display: flex;

    align-items: center;

    gap: 10px;

    min-width: 0;

    padding: 13px 0;

    border-bottom: 1px solid #edf2f7;
}

.provider-application:last-child {
    border-bottom: 0;
}

.provider-application__avatar {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 36px;
    height: 36px;

    background: #e8f2ff;

    border-radius: 50%;

    color: var(--provider-primary);
}

.provider-application__info {
    flex: 1;

    min-width: 0;
}

.provider-application__info h5 {
    margin: 0 0 5px;

    color: var(--provider-navy);

    font-size: 0.75rem;
    font-weight: 600;
    line-height: 1.5;
}

.provider-application__info p {
    margin: 0;

    color: var(--provider-text);

    font-size: 0.65rem;
}

/*
|--------------------------------------------------------------------------
| Compliance Status Indicators
|--------------------------------------------------------------------------
*/

.provider-application__status {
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

.provider-status-dot {
    flex-shrink: 0;

    width: 6px;
    height: 6px;

    background: currentColor;

    border-radius: 50%;
}

.status--verified {
    background: var(--provider-success-bg);

    color: var(--provider-success);
}

.status--pending {
    background: var(--provider-pending-bg);

    color: var(--provider-pending);
}

.status--expiring {
    background: var(--provider-warning-bg);

    color: var(--provider-warning);
}

/*
|--------------------------------------------------------------------------
| Dashboard Footer
|--------------------------------------------------------------------------
*/

.provider-dashboard__footer {
    display: flex;

    align-items: flex-start;

    gap: 9px;

    padding: 18px 22px;

    border-top: 1px solid var(--provider-border);

    color: var(--provider-primary);
}

.provider-dashboard__footer svg {
    flex-shrink: 0;
}

.provider-dashboard__footer p {
    margin: 0;

    color: var(--provider-text);

    font-size: 0.7rem;
    line-height: 1.7;
}

.provider-section__caption {
    margin: 18px 0 0;

    color: var(--provider-text);

    font-size: 0.72rem;
    line-height: 1.6;

    text-align: center;
}

/*
|--------------------------------------------------------------------------
| Supported Healthcare Organisations
|--------------------------------------------------------------------------
*/

.provider-organisations {
    margin-top: 85px;

    padding-top: 60px;

    border-top: 1px solid var(--provider-border);
}

.provider-organisations__header {
    max-width: 760px;

    margin: 0 auto 36px;

    text-align: center;
}

.provider-organisations__header > span {
    display: block;

    margin-bottom: 14px;

    color: var(--provider-primary);

    font-size: 0.72rem;
    font-weight: 700;

    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.provider-organisations__header h3 {
    margin: 0 0 16px;

    color: var(--provider-navy);

    font-size: clamp(
        1.6rem,
        3vw,
        2.2rem
    );

    font-weight: 750;
    line-height: 1.3;

    letter-spacing: -0.03em;
}

.provider-organisations__header p {
    margin: 0;

    color: var(--provider-text);

    font-size: 0.95rem;
    line-height: 1.8;
}

.provider-organisations__grid {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 24px;

    margin: 0;
    padding: 0;

    list-style: none;
}

.provider-organisation {
    display: flex;

    flex-direction: column;

    align-items: center;

    min-width: 0;

    padding: 30px 22px;

    background: var(--provider-background);

    border: 1px solid var(--provider-border);
    border-radius: 12px;

    text-align: center;

    transition:
        background-color 220ms ease,
        border-color 220ms ease,
        transform 220ms ease,
        box-shadow 220ms ease;
}

.provider-organisation__icon {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    width: 60px;
    height: 60px;

    margin-bottom: 20px;

    background: #e0eeff;

    border-radius: 12px;

    color: var(--provider-primary);
}

.provider-organisation h4 {
    margin: 0 0 12px;

    color: var(--provider-navy);

    font-size: 1.05rem;
    font-weight: 700;
    line-height: 1.5;
}

.provider-organisation p {
    margin: 0;

    color: var(--provider-text);

    font-size: 0.85rem;
    line-height: 1.75;
}

/*
|--------------------------------------------------------------------------
| Provider Compliance Notice
|--------------------------------------------------------------------------
*/

.provider-notice {
    display: flex;

    align-items: flex-start;

    gap: 18px;

    margin-top: 32px;

    padding: 24px;

    background: #f8fafc;

    border: 1px solid var(--provider-border);
    border-left: 4px solid var(--provider-primary);

    border-radius: 8px;
}

.provider-notice__icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 46px;
    height: 46px;

    background: #e0eeff;

    border-radius: 10px;

    color: var(--provider-primary);
}

.provider-notice h3 {
    margin: 0 0 8px;

    color: var(--provider-navy);

    font-size: 0.95rem;
    font-weight: 700;
    line-height: 1.5;
}

.provider-notice p {
    margin: 0;

    color: var(--provider-text);

    font-size: 0.85rem;
    line-height: 1.8;
}

/*
|--------------------------------------------------------------------------
| Screen Reader Accessibility
|--------------------------------------------------------------------------
*/

.provider-sr-only {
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
    .provider-feature:hover
    .provider-feature__icon {
        background: var(--provider-primary);

        color: #ffffff;
    }

    .provider-organisation:hover {
        background: #ffffff;

        border-color: rgba(0, 94, 184, 0.25);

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
    .provider-section {
        padding: 130px 0;
    }

    .provider-section__visual {
        padding: 30px;
    }

    .provider-feature__content p {
        font-size: 0.9rem;
    }
}

/*
|--------------------------------------------------------------------------
| Laptop
|--------------------------------------------------------------------------
*/

@media (max-width: 1199px) {
    .provider-section {
        padding: 90px 0;
    }

    .provider-section__container {
        width: calc(100% - 80px);
    }

    .provider-section__layout {
        gap: 32px;
    }

    .provider-section__visual {
        padding: 16px;
    }

    .provider-dashboard__header,
    .provider-dashboard__body,
    .provider-dashboard__footer {
        padding: 18px;
    }

    .provider-metric {
        padding: 13px;
    }

    .provider-metric__header > span {
        font-size: 0.68rem;
    }

    .provider-metric__value {
        font-size: 1.65rem;
    }

    .provider-organisations__grid {
        gap: 18px;
    }

    .provider-organisation {
        padding: 24px 16px;
    }
}

/*
|--------------------------------------------------------------------------
| Tablet
|--------------------------------------------------------------------------
*/

@media (max-width: 991px) {
    .provider-section {
        padding: 75px 0;
    }

    .provider-section__container {
        width: calc(100% - 56px);
    }

    .provider-section__layout {
        grid-template-columns: 1fr;

        gap: 44px;
    }

    .provider-section__content {
        max-width: 800px;
    }

    .provider-section__visual {
        width: 100%;

        max-width: 680px;

        margin-inline: auto;

        padding: 24px;

        box-sizing: border-box;
    }

    .provider-features {
        gap: 28px;
    }

    .provider-feature {
        flex-direction: row;
    }

    .provider-organisations {
        margin-top: 60px;

        padding-top: 45px;
    }

    .provider-organisations__grid {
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
    .provider-section {
        padding: 60px 0;

        scroll-margin-top: 80px;
    }

    .provider-section__container {
        width: calc(100% - 40px);
    }

    .provider-section__eyebrow {
        margin-bottom: 16px;

        font-size: 0.7rem;

        letter-spacing: 0.1em;
    }

    .provider-section__heading {
        margin-bottom: 20px;

        font-size: clamp(
            1.9rem,
            6vw,
            2.5rem
        );
    }

    .provider-section__intro {
        font-size: 1rem;
    }

    .provider-section__description {
        margin-bottom: 26px;

        font-size: 0.9rem;
    }

    .provider-features {
        grid-template-columns: 1fr;

        gap: 22px;
    }

    .provider-feature {
        flex-direction: row;

        gap: 14px;
    }

    .provider-section__actions {
        flex-direction: column;

        align-items: stretch;

        margin-top: 28px;
    }

    .provider-button {
        width: 100%;
    }

    .provider-section__visual {
        padding: 10px;
    }

    .provider-section__decoration {
        border-radius: 18px;
    }

    .provider-dashboard {
        border-radius: 12px;
    }

    .provider-dashboard__header,
    .provider-dashboard__body,
    .provider-dashboard__footer {
        padding: 14px;
    }

    .provider-dashboard__body {
        gap: 16px;
    }

    .provider-dashboard__brand {
        gap: 9px;
    }

    .provider-dashboard__brand-icon {
        width: 40px;
        height: 40px;
    }

    .provider-dashboard__brand h3 {
        font-size: 0.8rem;
    }

    .provider-dashboard__brand p {
        font-size: 0.65rem;
    }

    .provider-dashboard__welcome h4 {
        font-size: 0.95rem;
    }

    .provider-dashboard__period {
        font-size: 0.6rem;
    }

    .provider-metrics {
        gap: 9px;
    }

    .provider-metric {
        gap: 9px;

        padding: 12px;
    }

    .provider-metric__icon {
        width: 26px;
        height: 26px;
    }

    .provider-metric__value {
        font-size: 1.5rem;
    }

    .provider-metric__description {
        font-size: 0.6rem;
    }

    .provider-chart,
    .provider-applications {
        padding: 13px;
    }

    .provider-applications__header {
        flex-wrap: wrap;
    }

    .provider-application {
        flex-wrap: wrap;
    }

    .provider-application__info {
        flex-basis: calc(100% - 46px);
    }

    .provider-application__status {
        margin-left: 46px;
    }

    .provider-organisations {
        margin-top: 45px;

        padding-top: 36px;
    }

    .provider-organisations__header {
        margin-bottom: 28px;
    }

    .provider-organisations__grid {
        grid-template-columns: 1fr;

        gap: 16px;
    }

    .provider-organisation {
        padding: 26px 22px;
    }

    .provider-notice {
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
    .provider-section__container {
        width: calc(100% - 32px);
    }

    .provider-section__visual {
        padding: 7px;
    }

    .provider-dashboard__header,
    .provider-dashboard__body,
    .provider-dashboard__footer {
        padding: 12px;
    }

    .provider-dashboard__welcome {
        flex-wrap: wrap;
    }

    .provider-metric {
        padding: 10px;
    }

    .provider-metric__header {
        align-items: flex-start;

        flex-direction: column;
    }

    .provider-dashboard__brand h3 {
        font-size: 0.72rem;
    }
}

/*
|--------------------------------------------------------------------------
| Reduced Motion Accessibility
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {
    .provider-feature__icon,
    .provider-button,
    .provider-organisation {
        transition: none;
    }

    .provider-button:hover,
    .provider-organisation:hover {
        transform: none;
    }
}

/*
|--------------------------------------------------------------------------
| Print Styling
|--------------------------------------------------------------------------
*/

@media print {
    .provider-section {
        padding: 30px 0;

        background: #ffffff;
    }

    .provider-section__container {
        width: 100%;
    }

    .provider-section__layout {
        grid-template-columns: 1fr;
    }

    .provider-section__actions,
    .provider-section__decoration {
        display: none;
    }

    .provider-section__visual {
        padding: 0;
    }

    .provider-dashboard {
        box-shadow: none;

        break-inside: avoid;
    }

    .provider-organisations__grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .provider-organisation {
        break-inside: avoid;
    }
}
</style>
