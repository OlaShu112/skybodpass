
<script setup lang="ts">
/*
|--------------------------------------------------------------------------
| Skybod Care Pass
|--------------------------------------------------------------------------
| Franchise and Healthcare Business Solutions
|--------------------------------------------------------------------------
|
| Public-facing enterprise business management section.
|
| Features:
| - Multi-branch management
| - Franchise operations
| - Workforce administration
| - Financial management
| - Centralised compliance
| - Business intelligence
| - Interactive branch filtering
| - Illustrative financial performance chart
| - Responsive enterprise dashboard
| - Accessible semantic markup
| - Scoped healthcare brand styling
|
| IMPORTANT:
| All business records, financial figures and compliance
| scores displayed in this component are fictional.
|
| Production data must be retrieved from authenticated,
| authorised and tenant-isolated Laravel API endpoints.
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

interface BusinessFeature {
    id: string
    icon: string
    title: string
    description: string
}

interface BusinessMetric {
    id: string
    icon: string
    label: string
    value: string
    description: string
}

interface RevenueRecord {
    month: string
    revenue: number
}

type BranchStatus =
    | 'active'
    | 'review'
    | 'onboarding'

type BranchFilter =
    | 'all'
    | BranchStatus

interface BusinessBranch {
    id: string
    name: string
    reference: string
    workforce: number
    compliance: number | null
    status: BranchStatus
}

interface BusinessBenefit {
    id: string
    icon: string
    title: string
    description: string
}

/*
|--------------------------------------------------------------------------
| Business Management Features
|--------------------------------------------------------------------------
*/

const features: ReadonlyArray<BusinessFeature> = [
    {
        id: 'multi-branch',

        icon: 'building',

        title: 'Multi-Branch Management',

        description:
            'Manage multiple healthcare locations, operational teams and business activities through a centralised management environment.',
    },

    {
        id: 'franchise-operations',

        icon: 'briefcase',

        title: 'Franchise Operations',

        description:
            'Support structured franchise administration, operational standards and coordination across participating healthcare businesses.',
    },

    {
        id: 'workforce-administration',

        icon: 'user-check',

        title: 'Workforce Administration',

        description:
            'Organise employee information, workforce requirements and operational responsibilities across business locations.',
    },

    {
        id: 'financial-management',

        icon: 'dashboard',

        title: 'Financial Management',

        description:
            'Maintain visibility across business revenue, invoicing, operational expenditure and financial performance.',
    },

    {
        id: 'centralised-compliance',

        icon: 'shield',

        title: 'Centralised Compliance',

        description:
            'Monitor authorised compliance information, verification activities and outstanding operational requirements.',
    },

    {
        id: 'business-intelligence',

        icon: 'gauge',

        title: 'Business Intelligence',

        description:
            'Support informed business decisions through structured reporting, operational insights and performance monitoring.',
    },
]

/*
|--------------------------------------------------------------------------
| Illustrative Business Metrics
|--------------------------------------------------------------------------
*/

const metrics: ReadonlyArray<BusinessMetric> = [
    {
        id: 'branches',

        icon: 'building',

        label: 'Active branches',

        value: '8',

        description: 'Operational locations',
    },

    {
        id: 'workforce',

        icon: 'user',

        label: 'Workforce members',

        value: '248',

        description: 'Registered professionals',
    },

    {
        id: 'revenue',

        icon: 'dashboard',

        label: 'Monthly revenue',

        value: '£84,250',

        description: 'Illustrative June revenue',
    },

    {
        id: 'compliance',

        icon: 'shield',

        label: 'Compliance score',

        value: '96%',

        description: 'Illustrative business indicator',
    },
]

/*
|--------------------------------------------------------------------------
| Illustrative Revenue Records
|--------------------------------------------------------------------------
*/

const revenueRecords:
    ReadonlyArray<RevenueRecord> = [

    {
        month: 'Jan',
        revenue: 42000,
    },

    {
        month: 'Feb',
        revenue: 51000,
    },

    {
        month: 'Mar',
        revenue: 48000,
    },

    {
        month: 'Apr',
        revenue: 65000,
    },

    {
        month: 'May',
        revenue: 72000,
    },

    {
        month: 'Jun',
        revenue: 84250,
    },
]

/*
|--------------------------------------------------------------------------
| Illustrative Business Branches
|--------------------------------------------------------------------------
*/

const branches: ReadonlyArray<BusinessBranch> = [
    {
        id: 'branch-001',

        name: 'Sheffield',

        reference: 'SCP-B001',

        workforce: 64,

        compliance: 98,

        status: 'active',
    },

    {
        id: 'branch-002',

        name: 'Manchester',

        reference: 'SCP-B002',

        workforce: 52,

        compliance: 94,

        status: 'active',
    },

    {
        id: 'branch-003',

        name: 'Leeds',

        reference: 'SCP-B003',

        workforce: 38,

        compliance: 82,

        status: 'review',
    },

    {
        id: 'branch-004',

        name: 'Nottingham',

        reference: 'SCP-B004',

        workforce: 0,

        compliance: null,

        status: 'onboarding',
    },
]

/*
|--------------------------------------------------------------------------
| Branch Status Configuration
|--------------------------------------------------------------------------
*/

const statusLabels: Record<BranchStatus, string> = {
    active: 'Active',

    review: 'Under review',

    onboarding: 'Onboarding',
}

const filters: ReadonlyArray<{
    value: BranchFilter
    label: string
}> = [
    {
        value: 'all',
        label: 'All branches',
    },

    {
        value: 'active',
        label: 'Active branches',
    },

    {
        value: 'review',
        label: 'Under review',
    },

    {
        value: 'onboarding',
        label: 'Onboarding',
    },
]

/*
|--------------------------------------------------------------------------
| Business Benefits
|--------------------------------------------------------------------------
*/

const benefits: ReadonlyArray<BusinessBenefit> = [
    {
        id: 'centralised-control',

        icon: 'dashboard',

        title: 'Centralised Business Control',

        description:
            'Maintain operational visibility across multiple business locations from one connected workspace.',
    },

    {
        id: 'scalable-infrastructure',

        icon: 'building',

        title: 'Scalable Infrastructure',

        description:
            'Support expanding healthcare businesses with structured organisation and branch management.',
    },

    {
        id: 'operational-governance',

        icon: 'shield',

        title: 'Operational Governance',

        description:
            'Support consistent operational standards, authorised access and accountable business processes.',
    },

    {
        id: 'performance-visibility',

        icon: 'gauge',

        title: 'Performance Visibility',

        description:
            'Monitor operational and financial indicators to support informed business planning.',
    },
]

/*
|--------------------------------------------------------------------------
| Reactive Branch Filtering
|--------------------------------------------------------------------------
*/

const selectedFilter = ref<BranchFilter>('all')

const filteredBranches = computed(() => {
    if (selectedFilter.value === 'all') {
        return branches
    }

    return branches.filter(
        branch =>
            branch.status === selectedFilter.value,
    )
})

function resetFilter(): void {
    selectedFilter.value = 'all'
}

/*
|--------------------------------------------------------------------------
| Currency and Number Formatting
|--------------------------------------------------------------------------
*/

const currencyFormatter = new Intl.NumberFormat(
    'en-GB',
    {
        style: 'currency',
        currency: 'GBP',
        maximumFractionDigits: 0,
    },
)

const numberFormatter =
    new Intl.NumberFormat('en-GB')

function formatCurrency(value: number): string {
    return currencyFormatter.format(value)
}

function formatNumber(value: number): string {
    return numberFormatter.format(value)
}

/*
|--------------------------------------------------------------------------
| Revenue Chart Configuration
|--------------------------------------------------------------------------
*/

const chartMaximum = 100000

const chartTop = 15

const chartBottom = 155

const chartHeight = chartBottom - chartTop

const chartTicks = [
    100000,
    75000,
    50000,
    25000,
    0,
]

function getChartX(index: number): number {
    const start = 55

    const end = 445

    const intervals = Math.max(
        1,
        revenueRecords.length - 1,
    )

    return start + (
        index * (end - start) / intervals
    )
}

function getChartY(value: number): number {
    const normalisedValue = Math.min(
        chartMaximum,
        Math.max(0, value),
    )

    return chartBottom - (
        normalisedValue /
        chartMaximum
    ) * chartHeight
}

/*
|--------------------------------------------------------------------------
| Revenue Line and Area Paths
|--------------------------------------------------------------------------
*/

const revenueLinePath = computed(() => {
    return revenueRecords
        .map((record, index) => {
            const command =
                index === 0 ? 'M' : 'L'

            return `${command} ${
                getChartX(index)
            } ${
                getChartY(record.revenue)
            }`
        })
        .join(' ')
})

const revenueAreaPath = computed(() => {
    if (!revenueRecords.length) {
        return ''
    }

    const firstX = getChartX(0)

    const lastX = getChartX(
        revenueRecords.length - 1,
    )

    return [
        revenueLinePath.value,

        `L ${lastX} ${chartBottom}`,

        `L ${firstX} ${chartBottom}`,

        'Z',
    ].join(' ')
})

/*
|--------------------------------------------------------------------------
| Compliance Indicator Styling
|--------------------------------------------------------------------------
|
| These thresholds are demonstration-only.
| Actual compliance scoring must be determined by
| approved backend business rules.
|
*/

function getComplianceClass(
    score: number | null,
): string {
    if (score === null) {
        return 'compliance--unavailable'
    }

    if (score >= 90) {
        return 'compliance--good'
    }

    if (score >= 75) {
        return 'compliance--review'
    }

    return 'compliance--attention'
}

function getComplianceLabel(
    score: number | null,
): string {
    if (score === null) {
        return 'Not assessed'
    }

    return `${score}%`
}
</script>

<template>
    <section
        id="franchise"
        class="franchise-section"
        aria-labelledby="franchise-heading"
    >
        <div
            class="franchise-background"
            aria-hidden="true"
        ></div>

        <div class="franchise-container">

            <!-- Main Business Layout -->

            <div class="franchise-layout">

                <!-- Left: Business Information -->

                <div class="franchise-content">

                    <div class="franchise-eyebrow">

                        <span
                            class="eyebrow-line"
                            aria-hidden="true"
                        ></span>

                        <span>
                            Franchise &amp; Business Solutions
                        </span>

                    </div>

                    <h2
                        id="franchise-heading"
                        class="franchise-heading"
                    >
                        Build your business.

                        <span>
                            Expand with confidence.
                        </span>
                    </h2>

                    <p class="franchise-intro">
                        One connected digital platform
                        for healthcare entrepreneurs,
                        franchise operators and growing
                        healthcare organisations.
                    </p>

                    <p class="franchise-description">
                        Skybod Care Pass is designed to
                        bring healthcare business operations,
                        workforce administration, financial
                        oversight and compliance management
                        together within a scalable digital
                        business environment.
                    </p>

                    <!-- Business Features -->

                    <ul class="business-features">

                        <li
                            v-for="feature in features"
                            :key="feature.id"
                            class="business-feature"
                        >

                            <div
                                class="business-feature-icon"
                                aria-hidden="true"
                            >
                                <Icon
                                    :name="feature.icon"
                                    :size="24"
                                />
                            </div>

                            <div class="business-feature-content">

                                <h3>
                                    {{ feature.title }}
                                </h3>

                                <p>
                                    {{ feature.description }}
                                </p>

                            </div>

                        </li>

                    </ul>

                    <!-- Business Actions -->

                    <div class="franchise-actions">

                        <a
                            href="#contact"
                            class="
                                franchise-button
                                franchise-button--primary
                            "
                        >

                            <span>
                                Explore Business Opportunities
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
                                franchise-button
                                franchise-button--outline
                            "
                        >
                            Book a Demo
                        </a>

                    </div>

                </div>

                <!-- Right: Business Dashboard -->

                <div class="franchise-visual">

                    <div
                        class="dashboard-decoration"
                        aria-hidden="true"
                    ></div>

                    <article
                        class="business-dashboard"
                        aria-labelledby="business-dashboard-heading"
                    >

                        <!-- Dashboard Header -->

                        <header class="dashboard-header">

                            <div class="dashboard-brand">

                                <div
                                    class="dashboard-brand-icon"
                                    aria-hidden="true"
                                >
                                    <Icon
                                        name="building"
                                        :size="28"
                                    />
                                </div>

                                <div>

                                    <h3
                                        id="business-dashboard-heading"
                                    >
                                        SKYBOD BUSINESS
                                    </h3>

                                    <p>
                                        Enterprise Management Workspace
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
                                        Business overview
                                    </h4>

                                    <p>
                                        Your business network at a glance
                                    </p>

                                </div>

                                <span class="example-label">
                                    Example data
                                </span>

                            </div>

                            <!-- Business Metrics -->

                            <div class="business-metrics">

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
                                        {{ metric.value }}
                                    </strong>

                                    <span class="metric-description">
                                        {{ metric.description }}
                                    </span>

                                </div>

                            </div>

                            <!-- Revenue Performance Chart -->

                            <section
                                class="revenue-panel"
                                aria-labelledby="revenue-heading"
                            >

                                <div class="panel-heading">

                                    <div>

                                        <h4 id="revenue-heading">
                                            Business revenue overview
                                        </h4>

                                        <p>
                                            Illustrative six-month performance
                                        </p>

                                    </div>

                                    <span class="revenue-period">
                                        Jan – Jun
                                    </span>

                                </div>

                                <div class="revenue-legend">

                                    <span
                                        class="revenue-legend-dot"
                                        aria-hidden="true"
                                    ></span>

                                    Monthly revenue

                                </div>

                                <svg
                                    viewBox="0 0 470 185"
                                    class="revenue-chart"
                                    role="img"
                                    aria-label="
                                        Illustrative monthly revenue
                                        from January to June
                                    "
                                >

                                    <defs>

                                        <linearGradient
                                            id="franchise-revenue-gradient"
                                            x1="0"
                                            y1="0"
                                            x2="0"
                                            y2="1"
                                        >

                                            <stop
                                                offset="0%"
                                                stop-color="#005eb8"
                                                stop-opacity="0.24"
                                            />

                                            <stop
                                                offset="100%"
                                                stop-color="#41b6e6"
                                                stop-opacity="0.02"
                                            />

                                        </linearGradient>

                                    </defs>

                                    <!-- Chart Grid -->

                                    <g
                                        v-for="tick in chartTicks"
                                        :key="tick"
                                    >

                                        <line
                                            x1="48"
                                            :y1="getChartY(tick)"
                                            x2="460"
                                            :y2="getChartY(tick)"
                                            stroke="#e2e8f0"
                                            stroke-dasharray="4 4"
                                        />

                                        <text
                                            x="39"
                                            :y="getChartY(tick) + 4"
                                            text-anchor="end"
                                            font-size="10"
                                            fill="#64748b"
                                        >
                                            {{
                                                tick === 0
                                                    ? '£0'
                                                    : `£${tick / 1000}k`
                                            }}
                                        </text>

                                    </g>

                                    <!-- Revenue Area -->

                                    <path
                                        :d="revenueAreaPath"
                                        fill="
                                            url(#franchise-revenue-gradient)
                                        "
                                    />

                                    <!-- Revenue Line -->

                                    <path
                                        :d="revenueLinePath"
                                        fill="none"
                                        stroke="#005eb8"
                                        stroke-width="3"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />

                                    <!-- Revenue Data Points -->

                                    <g
                                        v-for="(record, index)
                                            in revenueRecords"
                                        :key="record.month"
                                    >

                                        <title>
                                            {{ record.month }}:
                                            {{
                                                formatCurrency(
                                                    record.revenue
                                                )
                                            }}
                                        </title>

                                        <circle
                                            :cx="getChartX(index)"
                                            :cy="
                                                getChartY(
                                                    record.revenue
                                                )
                                            "
                                            r="4.5"
                                            fill="#005eb8"
                                            stroke="#ffffff"
                                            stroke-width="2"
                                        />

                                        <text
                                            :x="getChartX(index)"
                                            y="177"
                                            text-anchor="middle"
                                            font-size="10"
                                            fill="#64748b"
                                        >
                                            {{ record.month }}
                                        </text>

                                    </g>

                                </svg>

                                <!-- Accessible Revenue Data -->

                                <table class="franchise-sr-only">

                                    <caption>
                                        Illustrative monthly revenue
                                    </caption>

                                    <thead>

                                        <tr>

                                            <th scope="col">
                                                Month
                                            </th>

                                            <th scope="col">
                                                Revenue
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        <tr
                                            v-for="record
                                                in revenueRecords"
                                            :key="record.month"
                                        >

                                            <th scope="row">
                                                {{ record.month }}
                                            </th>

                                            <td>
                                                {{
                                                    formatCurrency(
                                                        record.revenue
                                                    )
                                                }}
                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                            </section>

                            <!-- Branch Management Panel -->

                            <section
                                class="branch-panel"
                                aria-labelledby="branch-heading"
                            >

                                <div class="panel-heading">

                                    <div>

                                        <h4 id="branch-heading">
                                            Branch performance
                                        </h4>

                                        <p>
                                            Example business locations
                                        </p>

                                    </div>

                                    <span class="branch-count">
                                        {{ filteredBranches.length }}
                                        records
                                    </span>

                                </div>

                                <!-- Branch Filter -->

                                <div class="branch-filter">

                                    <label for="franchise-branch-filter">
                                        Filter by branch status
                                    </label>

                                    <select
                                        id="franchise-branch-filter"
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

                                <!-- Branch Records -->

                                <ul
                                    v-if="filteredBranches.length"
                                    class="branch-list"
                                >

                                    <li
                                        v-for="branch
                                            in filteredBranches"
                                        :key="branch.id"
                                        class="branch-record"
                                    >

                                        <div
                                            class="branch-icon"
                                            aria-hidden="true"
                                        >
                                            <Icon
                                                name="building"
                                                :size="21"
                                            />
                                        </div>

                                        <div class="branch-information">

                                            <h5>
                                                {{ branch.name }}
                                            </h5>

                                            <p>
                                                {{ branch.reference }}
                                                ·
                                                {{
                                                    formatNumber(
                                                        branch.workforce
                                                    )
                                                }}
                                                workforce
                                            </p>

                                            <span class="branch-status">
                                                {{
                                                    statusLabels[
                                                        branch.status
                                                    ]
                                                }}
                                            </span>

                                        </div>

                                        <div class="branch-compliance">

                                            <span
                                                class="compliance-indicator"
                                                :class="
                                                    getComplianceClass(
                                                        branch.compliance
                                                    )
                                                "
                                            >

                                                {{
                                                    getComplianceLabel(
                                                        branch.compliance
                                                    )
                                                }}

                                            </span>

                                            <small>
                                                Compliance
                                            </small>

                                        </div>

                                    </li>

                                </ul>

                                <!-- Empty State -->

                                <div
                                    v-else
                                    class="branch-empty"
                                >

                                    <Icon
                                        name="building"
                                        :size="32"
                                    />

                                    <h5>
                                        No matching branches
                                    </h5>

                                    <p>
                                        Select another branch status.
                                    </p>

                                    <button
                                        type="button"
                                        @click="resetFilter"
                                    >
                                        Show all branches
                                    </button>

                                </div>

                                <p
                                    class="franchise-sr-only"
                                    role="status"
                                    aria-live="polite"
                                >
                                    {{ filteredBranches.length }}
                                    demonstration branches displayed.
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
                                Illustrative enterprise dashboard.
                                All financial figures, business
                                locations and compliance scores
                                are fictional demonstration data.
                            </p>

                        </footer>

                    </article>

                    <p class="visual-caption">
                        Skybod Care Pass — Enterprise business
                        management interface preview
                    </p>

                </div>

            </div>

            <!-- Enterprise Business Benefits -->

            <div class="business-benefits">

                <header class="benefits-header">

                    <span>
                        Connected Enterprise Management
                    </span>

                    <h3>
                        Designed for growing healthcare businesses
                    </h3>

                    <p>
                        Supporting structured business operations,
                        organisational growth and responsible
                        healthcare management.
                    </p>

                </header>

                <ul class="benefits-grid">

                    <li
                        v-for="benefit in benefits"
                        :key="benefit.id"
                        class="benefit-card"
                    >

                        <div
                            class="benefit-icon"
                            aria-hidden="true"
                        >
                            <Icon
                                :name="benefit.icon"
                                :size="28"
                            />
                        </div>

                        <h4>
                            {{ benefit.title }}
                        </h4>

                        <p>
                            {{ benefit.description }}
                        </p>

                    </li>

                </ul>

            </div>

            <!-- Enterprise Governance Notice -->

            <aside class="business-notice">

                <div
                    class="notice-icon"
                    aria-hidden="true"
                >
                    <Icon
                        name="shield"
                        :size="26"
                    />
                </div>

                <div>

                    <h3>
                        Responsible healthcare business operations
                    </h3>

                    <p>
                        Franchise operators and healthcare
                        businesses remain responsible for
                        applicable regulatory, financial,
                        employment and data protection obligations.
                        Platform management tools support business
                        administration but do not replace
                        professional advice, regulatory approvals
                        or statutory responsibilities.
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

.franchise-section {
    --franchise-primary: var(
        --color-primary,
        #005eb8
    );

    --franchise-secondary: var(
        --color-secondary,
        #41b6e6
    );

    --franchise-navy: #0f172a;
    --franchise-white: #ffffff;
    --franchise-light: #f0f7ff;
    --franchise-muted: #cbd5e1;
    --franchise-text: #64748b;
    --franchise-border: #dce7f3;
    --franchise-success: #059669;

    position: relative;

    isolation: isolate;

    display: block;

    width: 100%;
    min-width: 0;

    overflow: hidden;

    padding: 110px 0;

    background: var(--franchise-navy);

    color: var(--franchise-white);

    box-sizing: border-box;

    font-family:
        Inter,
        -apple-system,
        BlinkMacSystemFont,
        'Segoe UI',
        sans-serif;

    scroll-margin-top: 110px;
}

.franchise-section *,
.franchise-section *::before,
.franchise-section *::after {
    box-sizing: border-box;
}

/*
|--------------------------------------------------------------------------
| Background Decoration
|--------------------------------------------------------------------------
*/

.franchise-background {
    position: absolute;

    inset: 0;

    z-index: -1;

    pointer-events: none;

    background:
        radial-gradient(
            circle at 95% 15%,
            rgba(0, 94, 184, 0.22),
            transparent 42%
        ),
        radial-gradient(
            circle at 0% 100%,
            rgba(65, 182, 230, 0.08),
            transparent 35%
        ),
        linear-gradient(
            135deg,
            #0f172a,
            #12243e
        );
}

/*
|--------------------------------------------------------------------------
| Main Container
|--------------------------------------------------------------------------
*/

.franchise-container {
    width: min(
        1320px,
        calc(100% - 96px)
    );

    margin-inline: auto;
}

/*
|--------------------------------------------------------------------------
| Main Layout
|--------------------------------------------------------------------------
*/

.franchise-layout {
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

.franchise-content {
    min-width: 0;
}

/*
|--------------------------------------------------------------------------
| Section Eyebrow
|--------------------------------------------------------------------------
*/

.franchise-eyebrow {
    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 20px;

    color: var(--franchise-secondary);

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

    background: var(--franchise-secondary);
}

/*
|--------------------------------------------------------------------------
| Section Heading
|--------------------------------------------------------------------------
*/

.franchise-heading {
    margin: 0 0 24px;

    color: #ffffff;

    font-size: clamp(
        2rem,
        3.8vw,
        3.3rem
    );

    font-weight: 750;

    line-height: 1.2;

    letter-spacing: -0.04em;
}

.franchise-heading span {
    color: var(--franchise-secondary);
}

/*
|--------------------------------------------------------------------------
| Section Introduction
|--------------------------------------------------------------------------
*/

.franchise-intro {
    margin: 0 0 16px;

    color: #e2e8f0;

    font-size: 1.08rem;
    font-weight: 500;

    line-height: 1.8;
}

.franchise-description {
    margin: 0 0 32px;

    color: var(--franchise-muted);

    font-size: 0.95rem;

    line-height: 1.85;
}

/*
|--------------------------------------------------------------------------
| Business Features
|--------------------------------------------------------------------------
*/

.business-features {
    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 26px 22px;

    margin: 0;
    padding: 0;

    list-style: none;
}

.business-feature {
    display: flex;

    flex-direction: column;

    align-items: flex-start;

    gap: 14px;

    min-width: 0;
}

.business-feature-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 50px;
    height: 50px;

    background: rgba(65, 182, 230, 0.1);

    border: 1px solid rgba(
        65,
        182,
        230,
        0.2
    );

    border-radius: 10px;

    color: var(--franchise-secondary);

    transition:
        background-color 220ms ease,
        color 220ms ease,
        transform 220ms ease;
}

.business-feature-content {
    min-width: 0;
}

.business-feature-content h3 {
    margin: 0 0 8px;

    color: #ffffff;

    font-size: 0.95rem;
    font-weight: 700;

    line-height: 1.5;
}

.business-feature-content p {
    margin: 0;

    color: var(--franchise-muted);

    font-size: 0.85rem;

    line-height: 1.75;
}

/*
|--------------------------------------------------------------------------
| Business Action Buttons
|--------------------------------------------------------------------------
*/

.franchise-actions {
    display: flex;

    flex-wrap: wrap;

    align-items: center;

    gap: 14px;

    margin-top: 34px;
}

.franchise-button {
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

.franchise-button--primary {
    background: var(--franchise-primary);

    border-color: var(--franchise-primary);

    color: #ffffff;
}

.franchise-button--primary:hover {
    background: #004b94;

    border-color: #41b6e6;

    color: #ffffff;

    transform: translateY(-2px);
}

.franchise-button--outline {
    background: transparent;

    border-color: #94a3b8;

    color: #ffffff;
}

.franchise-button--outline:hover {
    background: #ffffff;

    border-color: #ffffff;

    color: var(--franchise-navy);
}

.franchise-button svg {
    flex-shrink: 0;
}

.franchise-button:focus-visible {
    outline: 3px solid var(--franchise-secondary);

    outline-offset: 5px;
}

/*
|--------------------------------------------------------------------------
| Dashboard Visual Container
|--------------------------------------------------------------------------
*/

.franchise-visual {
    position: relative;

    isolation: isolate;

    min-width: 0;

    padding: 24px;
}

.dashboard-decoration {
    position: absolute;

    inset: 0;

    z-index: -1;

    background:
        linear-gradient(
            145deg,
            rgba(65, 182, 230, 0.13),
            rgba(255, 255, 255, 0.04)
        );

    border: 1px solid rgba(
        255,
        255,
        255,
        0.12
    );

    border-radius: 26px;
}

/*
|--------------------------------------------------------------------------
| Business Dashboard
|--------------------------------------------------------------------------
*/

.business-dashboard {
    display: flex;

    flex-direction: column;

    width: 100%;

    overflow: hidden;

    background: #ffffff;

    border: 1px solid var(--franchise-border);
    border-radius: 16px;

    color: var(--franchise-navy);

    box-shadow:
        0 24px 60px rgba(0, 0, 0, 0.25);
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

    border-bottom: 1px solid var(--franchise-border);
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

    background: var(--franchise-primary);

    border-radius: 10px;

    color: #ffffff;
}

.dashboard-brand h3 {
    margin: 0 0 5px;

    color: var(--franchise-navy);

    font-size: 0.95rem;
    font-weight: 800;

    line-height: 1.4;
}

.dashboard-brand p {
    margin: 0;

    color: var(--franchise-text);

    font-size: 0.72rem;

    line-height: 1.5;
}

.demo-label,
.example-label,
.revenue-period,
.branch-count {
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

    color: var(--franchise-navy);

    font-size: 1.1rem;
    font-weight: 750;
}

.dashboard-welcome p {
    margin: 0;

    color: var(--franchise-text);

    font-size: 0.72rem;

    line-height: 1.5;
}

/*
|--------------------------------------------------------------------------
| Business Metrics
|--------------------------------------------------------------------------
*/

.business-metrics {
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
    color: var(--franchise-text);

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

    color: var(--franchise-primary);
}

.metric-value {
    color: var(--franchise-navy);

    font-size: clamp(
        1.25rem,
        2vw,
        1.9rem
    );

    font-weight: 750;

    line-height: 1.1;

    letter-spacing: -0.04em;

    font-variant-numeric: tabular-nums;

    overflow-wrap: anywhere;
}

.metric-description {
    color: var(--franchise-text);

    font-size: 0.65rem;

    line-height: 1.5;
}

/*
|--------------------------------------------------------------------------
| Dashboard Panels
|--------------------------------------------------------------------------
*/

.revenue-panel,
.branch-panel {
    min-width: 0;

    padding: 18px;

    background: #ffffff;

    border: 1px solid #e2e8f0;
    border-radius: 10px;
}

.panel-heading {
    display: flex;

    align-items: flex-start;
    justify-content: space-between;

    gap: 10px;

    margin-bottom: 18px;
}

.panel-heading h4 {
    margin: 0 0 6px;

    color: var(--franchise-navy);

    font-size: 0.9rem;
    font-weight: 700;

    line-height: 1.5;
}

.panel-heading p {
    margin: 0;

    color: var(--franchise-text);

    font-size: 0.7rem;

    line-height: 1.5;
}

/*
|--------------------------------------------------------------------------
| Revenue Chart
|--------------------------------------------------------------------------
*/

.revenue-legend {
    display: flex;

    align-items: center;

    gap: 8px;

    margin-bottom: 16px;

    color: #475569;

    font-size: 0.7rem;
}

.revenue-legend-dot {
    width: 10px;
    height: 10px;

    background: var(--franchise-primary);

    border-radius: 50%;
}

.revenue-chart {
    display: block;

    width: 100%;
    height: auto;

    overflow: visible;
}

/*
|--------------------------------------------------------------------------
| Branch Filter
|--------------------------------------------------------------------------
*/

.branch-filter {
    display: flex;

    flex-direction: column;

    gap: 8px;

    margin-bottom: 12px;
}

.branch-filter label {
    color: #475569;

    font-size: 0.72rem;
    font-weight: 600;
}

.branch-filter select {
    display: block;

    width: 100%;

    min-height: 44px;

    padding: 9px 12px;

    background: #ffffff;

    border: 1px solid #cbd5e1;
    border-radius: 6px;

    color: var(--franchise-navy);

    font-family: inherit;

    font-size: 0.75rem;

    cursor: pointer;
}

.branch-filter select:hover {
    border-color: var(--franchise-primary);
}

/*
|--------------------------------------------------------------------------
| Branch Records
|--------------------------------------------------------------------------
*/

.branch-list {
    display: flex;

    flex-direction: column;

    margin: 0;
    padding: 0;

    list-style: none;
}

.branch-record {
    display: flex;

    align-items: center;

    gap: 12px;

    min-width: 0;

    padding: 14px 0;

    border-bottom: 1px solid #edf2f7;
}

.branch-record:last-child {
    border-bottom: 0;
}

.branch-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 40px;
    height: 40px;

    background: #e8f2ff;

    border-radius: 9px;

    color: var(--franchise-primary);
}

.branch-information {
    flex: 1;

    min-width: 0;
}

.branch-information h5 {
    margin: 0 0 5px;

    color: var(--franchise-navy);

    font-size: 0.82rem;
    font-weight: 700;

    line-height: 1.5;
}

.branch-information p {
    margin: 0 0 5px;

    color: var(--franchise-text);

    font-size: 0.65rem;

    line-height: 1.5;
}

.branch-status {
    color: #475569;

    font-size: 0.65rem;
    font-weight: 500;
}

/*
|--------------------------------------------------------------------------
| Branch Compliance Indicators
|--------------------------------------------------------------------------
*/

.branch-compliance {
    display: flex;

    flex-shrink: 0;

    flex-direction: column;

    align-items: flex-end;

    gap: 6px;
}

.compliance-indicator {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    min-width: 48px;

    padding: 6px 8px;

    border-radius: 5px;

    font-size: 0.7rem;
    font-weight: 700;

    font-variant-numeric: tabular-nums;
}

.compliance--good {
    background: #ecfdf5;

    color: #047857;
}

.compliance--review {
    background: #fffbeb;

    color: #92400e;
}

.compliance--attention {
    background: #fef2f2;

    color: #b91c1c;
}

.compliance--unavailable {
    background: #f1f5f9;

    color: #475569;
}

.branch-compliance small {
    color: var(--franchise-text);

    font-size: 0.6rem;
}

/*
|--------------------------------------------------------------------------
| Branch Empty State
|--------------------------------------------------------------------------
*/

.branch-empty {
    display: flex;

    flex-direction: column;

    align-items: center;

    gap: 12px;

    padding: 28px 12px;

    color: var(--franchise-primary);

    text-align: center;
}

.branch-empty h5 {
    margin: 0;

    color: var(--franchise-navy);

    font-size: 0.9rem;
}

.branch-empty p {
    margin: 0;

    color: var(--franchise-text);

    font-size: 0.75rem;
}

.branch-empty button {
    min-height: 44px;

    padding: 10px 16px;

    background: #e8f2ff;

    border: 1px solid #dce7f3;
    border-radius: 6px;

    color: var(--franchise-primary);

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

    border-top: 1px solid var(--franchise-border);

    color: var(--franchise-primary);
}

.dashboard-footer :deep(svg) {
    flex-shrink: 0;
}

.dashboard-footer p {
    margin: 0;

    color: var(--franchise-text);

    font-size: 0.7rem;

    line-height: 1.7;
}

.visual-caption {
    margin: 18px 0 0;

    color: var(--franchise-muted);

    font-size: 0.72rem;

    line-height: 1.6;

    text-align: center;
}

/*
|--------------------------------------------------------------------------
| Enterprise Benefits
|--------------------------------------------------------------------------
*/

.business-benefits {
    margin-top: 85px;

    padding-top: 60px;

    border-top: 1px solid rgba(
        255,
        255,
        255,
        0.12
    );
}

.benefits-header {
    max-width: 760px;

    margin: 0 auto 36px;

    text-align: center;
}

.benefits-header > span {
    display: block;

    margin-bottom: 14px;

    color: var(--franchise-secondary);

    font-size: 0.72rem;
    font-weight: 700;

    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.benefits-header h3 {
    margin: 0 0 16px;

    color: #ffffff;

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

    color: var(--franchise-muted);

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

    background: rgba(
        255,
        255,
        255,
        0.045
    );

    border: 1px solid rgba(
        255,
        255,
        255,
        0.12
    );

    border-radius: 12px;

    transition:
        background-color 220ms ease,
        border-color 220ms ease,
        transform 220ms ease;
}

.benefit-icon {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    width: 58px;
    height: 58px;

    margin-bottom: 22px;

    background: rgba(
        65,
        182,
        230,
        0.12
    );

    border-radius: 12px;

    color: var(--franchise-secondary);
}

.benefit-card h4 {
    margin: 0 0 12px;

    color: #ffffff;

    font-size: 1.05rem;
    font-weight: 700;

    line-height: 1.5;
}

.benefit-card p {
    margin: 0;

    color: var(--franchise-muted);

    font-size: 0.85rem;

    line-height: 1.8;
}

/*
|--------------------------------------------------------------------------
| Business Governance Notice
|--------------------------------------------------------------------------
*/

.business-notice {
    display: flex;

    align-items: flex-start;

    gap: 18px;

    margin-top: 32px;

    padding: 24px;

    background: rgba(
        255,
        255,
        255,
        0.045
    );

    border: 1px solid rgba(
        255,
        255,
        255,
        0.12
    );

    border-left: 4px solid var(
        --franchise-secondary
    );

    border-radius: 8px;
}

.notice-icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 48px;
    height: 48px;

    background: rgba(
        65,
        182,
        230,
        0.12
    );

    border-radius: 10px;

    color: var(--franchise-secondary);
}

.business-notice h3 {
    margin: 0 0 8px;

    color: #ffffff;

    font-size: 0.95rem;
    font-weight: 700;

    line-height: 1.5;
}

.business-notice p {
    margin: 0;

    color: var(--franchise-muted);

    font-size: 0.85rem;

    line-height: 1.8;
}

/*
|--------------------------------------------------------------------------
| Accessibility
|--------------------------------------------------------------------------
*/

.branch-filter select:focus-visible,
.branch-empty button:focus-visible {
    outline: 3px solid var(--franchise-primary);

    outline-offset: 4px;
}

.franchise-sr-only {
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
    .business-feature:hover
    .business-feature-icon {
        background: var(--franchise-primary);

        color: #ffffff;

        transform: translateY(-2px);
    }

    .benefit-card:hover {
        background: rgba(
            255,
            255,
            255,
            0.08
        );

        border-color: rgba(
            65,
            182,
            230,
            0.35
        );

        transform: translateY(-4px);
    }
}

/*
|--------------------------------------------------------------------------
| Large Desktop
|--------------------------------------------------------------------------
*/

@media (min-width: 1600px) {
    .franchise-section {
        padding: 130px 0;
    }

    .franchise-visual {
        padding: 30px;
    }

    .business-feature-content p {
        font-size: 0.9rem;
    }
}

/*
|--------------------------------------------------------------------------
| Laptop
|--------------------------------------------------------------------------
*/

@media (max-width: 1199px) {
    .franchise-section {
        padding: 90px 0;
    }

    .franchise-container {
        width: calc(100% - 80px);
    }

    .franchise-layout {
        gap: 32px;
    }

    .franchise-visual {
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
    .franchise-section {
        padding: 75px 0;
    }

    .franchise-container {
        width: calc(100% - 56px);
    }

    .franchise-layout {
        grid-template-columns: 1fr;

        gap: 44px;
    }

    .franchise-content {
        max-width: 800px;
    }

    .franchise-visual {
        width: 100%;

        max-width: 680px;

        margin-inline: auto;

        padding: 24px;
    }

    .business-feature {
        flex-direction: row;
    }

    .business-benefits {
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
    .franchise-section {
        padding: 60px 0;

        scroll-margin-top: 80px;
    }

    .franchise-container {
        width: calc(100% - 40px);
    }

    .franchise-eyebrow {
        margin-bottom: 16px;

        font-size: 0.7rem;

        letter-spacing: 0.1em;
    }

    .franchise-heading {
        margin-bottom: 20px;

        font-size: clamp(
            1.9rem,
            6vw,
            2.5rem
        );
    }

    .franchise-intro {
        font-size: 1rem;
    }

    .franchise-description {
        margin-bottom: 26px;

        font-size: 0.9rem;
    }

    .business-features {
        grid-template-columns: 1fr;

        gap: 22px;
    }

    .franchise-actions {
        flex-direction: column;

        align-items: stretch;

        margin-top: 28px;
    }

    .franchise-button {
        width: 100%;
    }

    .franchise-visual {
        padding: 10px;
    }

    .dashboard-decoration {
        border-radius: 18px;
    }

    .business-dashboard {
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
        font-size: 0.8rem;
    }

    .dashboard-brand p {
        font-size: 0.65rem;
    }

    .dashboard-welcome h4 {
        font-size: 0.95rem;
    }

    .business-metrics {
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
        font-size: 1.4rem;
    }

    .revenue-panel,
    .branch-panel {
        padding: 13px;
    }

    .branch-record {
        gap: 9px;
    }

    .branch-icon {
        width: 32px;
        height: 32px;
    }

    .branch-information h5 {
        font-size: 0.75rem;
    }

    .business-benefits {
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

    .business-notice {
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
    .franchise-container {
        width: calc(100% - 32px);
    }

    .franchise-visual {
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
        font-size: 0.72rem;
    }

    .metric-card {
        padding: 10px;
    }

    .metric-header {
        flex-direction: column;

        align-items: flex-start;
    }

    .metric-value {
        font-size: 1.15rem;
    }

    .branch-record {
        flex-wrap: wrap;
    }

    .branch-information {
        flex-basis: calc(100% - 44px);
    }

    .branch-compliance {
        align-items: flex-start;

        margin-left: 41px;
    }
}

/*
|--------------------------------------------------------------------------
| Reduced Motion
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {
    .business-feature-icon,
    .franchise-button,
    .benefit-card {
        transition: none;
    }

    .business-feature:hover
    .business-feature-icon,
    .franchise-button:hover,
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
    .franchise-section {
        padding: 30px 0;

        background: #ffffff;

        color: #0f172a;
    }

    .franchise-container {
        width: 100%;
    }

    .franchise-layout {
        grid-template-columns: 1fr;
    }

    .franchise-background,
    .dashboard-decoration,
    .franchise-actions,
    .branch-filter {
        display: none;
    }

    .franchise-heading,
    .business-feature-content h3,
    .benefits-header h3,
    .benefit-card h4,
    .business-notice h3 {
        color: #0f172a;
    }

    .franchise-heading span,
    .franchise-eyebrow,
    .benefits-header > span {
        color: #005eb8;
    }

    .franchise-intro,
    .franchise-description,
    .business-feature-content p,
    .benefits-header p,
    .benefit-card p,
    .business-notice p,
    .visual-caption {
        color: #475569;
    }

    .franchise-visual {
        padding: 0;
    }

    .business-dashboard {
        box-shadow: none;

        break-inside: avoid;
    }

    .benefits-grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .benefit-card,
    .business-notice {
        border: 1px solid #dce7f3;

        break-inside: avoid;
    }
}
</style>
