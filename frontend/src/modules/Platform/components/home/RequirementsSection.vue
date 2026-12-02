
<script setup lang="ts">
/*
|--------------------------------------------------------------------------
| Skybod Care Pass
|--------------------------------------------------------------------------
| Professional Compliance Requirements
|--------------------------------------------------------------------------
|
| Public-facing healthcare registration and document requirements.
|
| Features:
| - Type-safe requirements configuration
| - Eight professional document categories
| - Expandable requirement details
| - Accessible accordion functionality
| - Responsive requirements grid
| - Registration URL integration
| - Role-specific compliance guidance
| - Scoped healthcare brand styling
|
| IMPORTANT:
| This component provides general onboarding guidance.
| Actual requirements must be determined by the applicable role,
| provider, jurisdiction and authorised compliance processes.
|
*/

import { ref } from 'vue'

import { site } from '../../siteConfig'

import Icon from '@/components/Icon.vue'

/*
|--------------------------------------------------------------------------
| TypeScript Types
|--------------------------------------------------------------------------
*/

type RequirementCategory =
    | 'general'
    | 'role-specific'
    | 'where-applicable'

interface ProfessionalRequirement {
    id: string
    icon: string
    title: string
    description: string
    category: RequirementCategory
    documents: ReadonlyArray<string>
    guidance: string
}

/*
|--------------------------------------------------------------------------
| Requirement Category Labels
|--------------------------------------------------------------------------
*/

const categoryLabels:
    Record<RequirementCategory, string> = {

    general: 'General requirement',

    'role-specific': 'Role dependent',

    'where-applicable': 'Where applicable',
}

/*
|--------------------------------------------------------------------------
| Professional Requirements
|--------------------------------------------------------------------------
*/

const requirements:
    ReadonlyArray<ProfessionalRequirement> = [

    {
        id: 'identity',

        icon: 'user-check',

        title: 'Identity Verification',

        description:
            'Provide appropriate documentation to establish your identity and professional profile.',

        category: 'general',

        documents: [
            'Valid passport',
            'Accepted photographic identification',
            'Supporting identity documentation',
        ],

        guidance:
            'Accepted identity documents depend on the applicable verification process.',
    },

    {
        id: 'right-to-work',

        icon: 'file-check',

        title: 'Right to Work',

        description:
            'Provide appropriate evidence of your permission to undertake employment in the United Kingdom.',

        category: 'general',

        documents: [
            'Eligible right-to-work documentation',
            'Home Office share code, where applicable',
            'Supporting immigration documentation, where required',
        ],

        guidance:
            'Employers must complete the applicable right-to-work checks. Uploading documents alone does not establish employment eligibility.',
    },

    {
        id: 'dbs',

        icon: 'shield',

        title: 'DBS and Background Checks',

        description:
            'Provide appropriate criminal record or background check information for your intended healthcare role.',

        category: 'role-specific',

        documents: [
            'Relevant DBS certificate',
            'DBS Update Service details, where applicable',
            'Additional background checks, where required',
        ],

        guidance:
            'The appropriate level of DBS check depends on the role and its legal eligibility requirements. Equivalent schemes may apply elsewhere in the UK.',
    },

    {
        id: 'training',

        icon: 'file-check',

        title: 'Mandatory Healthcare Training',

        description:
            'Maintain relevant training certificates and evidence of professional learning and development.',

        category: 'role-specific',

        documents: [
            'Safeguarding training',
            'Infection prevention and control',
            'Moving and handling',
            'Basic life support, where required',
            'Other role-specific training certificates',
        ],

        guidance:
            'Training requirements and renewal intervals depend on your responsibilities, employer policies and applicable standards.',
    },

    {
        id: 'qualifications',

        icon: 'file-check',

        title: 'Professional Qualifications',

        description:
            'Provide evidence of relevant healthcare qualifications, competencies and professional achievements.',

        category: 'role-specific',

        documents: [
            'Healthcare qualification certificates',
            'Care Certificate evidence, where applicable',
            'Relevant vocational qualifications',
            'Professional competency assessments',
        ],

        guidance:
            'Qualification requirements vary between healthcare roles. Additional competency assessments may be necessary.',
    },

    {
        id: 'references',

        icon: 'user-check',

        title: 'Professional References',

        description:
            'Provide suitable professional referees who can support the assessment of your employment experience.',

        category: 'general',

        documents: [
            'Previous employer contact details',
            'Professional referee information',
            'Employment references',
            'Alternative references, where accepted',
        ],

        guidance:
            'Reference requirements depend on the recruitment process. References may need to be obtained directly from the referee.',
    },

    {
        id: 'employment-history',

        icon: 'briefcase',

        title: 'Employment History',

        description:
            'Maintain an accurate record of your previous employment, healthcare experience and professional responsibilities.',

        category: 'general',

        documents: [
            'Current curriculum vitae (CV)',
            'Previous employment information',
            'Relevant healthcare experience',
            'Explanations of employment gaps, where required',
        ],

        guidance:
            'Provide accurate and complete information to support appropriate recruitment and suitability assessments.',
    },

    {
        id: 'professional-registration',

        icon: 'shield',

        title: 'Professional Registration',

        description:
            'Provide evidence of current professional registration where your healthcare role requires it.',

        category: 'where-applicable',

        documents: [
            'NMC registration, where required',
            'HCPC registration, where required',
            'Other relevant professional registration',
            'Registration number and supporting evidence',
        ],

        guidance:
            'Not every healthcare role requires statutory professional registration. Applicable registration should be checked against the relevant professional register.',
    },
]

/*
|--------------------------------------------------------------------------
| Expandable Requirement State
|--------------------------------------------------------------------------
*/

const expandedRequirements = ref<string[]>([])

/*
|--------------------------------------------------------------------------
| Requirement State Helpers
|--------------------------------------------------------------------------
*/

function isExpanded(id: string): boolean {
    return expandedRequirements.value.includes(id)
}

function toggleRequirement(id: string): void {
    if (isExpanded(id)) {
        expandedRequirements.value =
            expandedRequirements.value.filter(
                requirementId => requirementId !== id,
            )

        return
    }

    expandedRequirements.value = [
        ...expandedRequirements.value,
        id,
    ]
}

/*
|--------------------------------------------------------------------------
| Expand All Requirements
|--------------------------------------------------------------------------
*/

function expandAll(): void {
    expandedRequirements.value =
        requirements.map(
            requirement => requirement.id,
        )
}

/*
|--------------------------------------------------------------------------
| Collapse All Requirements
|--------------------------------------------------------------------------
*/

function collapseAll(): void {
    expandedRequirements.value = []
}
</script>

<template>
    <section
        id="requirements"
        class="professional-requirements"
        aria-labelledby="requirements-heading"
    >
        <div class="professional-requirements__container">

            <!-- Section Header -->

            <header class="professional-requirements__header">

                <div class="professional-requirements__eyebrow">

                    <span
                        class="professional-requirements__eyebrow-line"
                        aria-hidden="true"
                    ></span>

                    <span>
                        Professional Requirements
                    </span>

                    <span
                        class="professional-requirements__eyebrow-line"
                        aria-hidden="true"
                    ></span>

                </div>

                <h2
                    id="requirements-heading"
                    class="professional-requirements__heading"
                >
                    Be prepared. Be professional.

                    <span>
                        Be care ready.
                    </span>
                </h2>

                <p class="professional-requirements__intro">
                    Prepare your professional documents,
                    qualifications and supporting evidence
                    for a smoother healthcare onboarding
                    experience with Skybod Care Pass.
                </p>

            </header>

            <!-- Requirements Toolbar -->

            <div class="requirements-toolbar">

                <div class="requirements-toolbar__information">

                    <span
                        class="requirements-toolbar__icon"
                        aria-hidden="true"
                    >
                        <Icon
                            name="file-check"
                            :size="22"
                        />
                    </span>

                    <div>

                        <h3>
                            Professional document checklist
                        </h3>

                        <p>
                            {{ requirements.length }}
                            document categories to help
                            you prepare.
                        </p>

                    </div>

                </div>

                <!-- Expand and Collapse Controls -->

                <div class="requirements-toolbar__actions">

                    <button
                        type="button"
                        class="requirements-toolbar__button"
                        :disabled="
                            expandedRequirements.length
                                === requirements.length
                        "
                        @click="expandAll"
                    >
                        Expand all
                    </button>

                    <span
                        class="requirements-toolbar__separator"
                        aria-hidden="true"
                    ></span>

                    <button
                        type="button"
                        class="requirements-toolbar__button"
                        :disabled="
                            expandedRequirements.length === 0
                        "
                        @click="collapseAll"
                    >
                        Collapse all
                    </button>

                </div>

            </div>

            <!-- Professional Requirements Grid -->

            <ul class="professional-requirements__grid">

                <li
                    v-for="requirement in requirements"
                    :key="requirement.id"
                    class="professional-requirements__item"
                >

                    <article
                        class="requirement-card"
                        :class="{
                            'requirement-card--expanded':
                                isExpanded(requirement.id),
                        }"
                        :aria-labelledby="
                            `requirement-${requirement.id}-heading`
                        "
                    >

                        <!-- Requirement Card Header -->

                        <div class="requirement-card__header">

                            <div
                                class="requirement-card__icon"
                                aria-hidden="true"
                            >
                                <Icon
                                    :name="requirement.icon"
                                    :size="28"
                                />
                            </div>

                            <span
                                class="requirement-card__category"
                                :class="
                                    `category--${requirement.category}`
                                "
                            >
                                {{
                                    categoryLabels[
                                        requirement.category
                                    ]
                                }}
                            </span>

                        </div>

                        <!-- Requirement Title -->

                        <h3
                            :id="
                                `requirement-${requirement.id}-heading`
                            "
                            class="requirement-card__title"
                        >
                            {{ requirement.title }}
                        </h3>

                        <!-- Requirement Description -->

                        <p class="requirement-card__description">
                            {{ requirement.description }}
                        </p>

                        <!-- Expandable Details Button -->

                        <button
                            :id="
                                `requirement-${requirement.id}-toggle`
                            "
                            type="button"
                            class="requirement-card__toggle"
                            :aria-expanded="
                                isExpanded(requirement.id)
                            "
                            :aria-controls="
                                `requirement-${requirement.id}-details`
                            "
                            @click="
                                toggleRequirement(requirement.id)
                            "
                        >

                            <span>
                                {{
                                    isExpanded(requirement.id)
                                        ? 'Hide document details'
                                        : 'View document details'
                                }}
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
                                class="requirement-card__chevron"
                                :class="{
                                    'is-expanded':
                                        isExpanded(requirement.id),
                                }"
                                aria-hidden="true"
                            >
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </button>

                        <!-- Expandable Document Details -->

                        <div
                            v-show="isExpanded(requirement.id)"
                            :id="
                                `requirement-${requirement.id}-details`
                            "
                            class="requirement-card__details"
                            role="region"
                            :aria-labelledby="
                                `requirement-${requirement.id}-toggle`
                            "
                        >

                            <h4>
                                Examples of supporting documents
                            </h4>

                            <ul class="requirement-card__documents">

                                <li
                                    v-for="document in requirement.documents"
                                    :key="document"
                                >

                                    <span
                                        class="requirement-card__check"
                                        aria-hidden="true"
                                    >
                                        <Icon
                                            name="check"
                                            :size="15"
                                        />
                                    </span>

                                    <span>
                                        {{ document }}
                                    </span>

                                </li>

                            </ul>

                            <!-- Additional Guidance -->

                            <div class="requirement-card__guidance">

                                <p>
                                    {{ requirement.guidance }}
                                </p>

                            </div>

                        </div>

                    </article>

                </li>

            </ul>

            <!-- Important Compliance Information -->

            <aside class="requirements-notice">

                <div
                    class="requirements-notice__icon"
                    aria-hidden="true"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="28"
                        height="28"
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

                <div class="requirements-notice__content">

                    <h3>
                        Important compliance information
                    </h3>

                    <p>
                        Documentation requirements may vary
                        depending on your healthcare role,
                        location, provider and applicable
                        regulatory obligations.
                    </p>

                    <p>
                        Document submission does not
                        automatically establish compliance,
                        professional suitability or employment
                        eligibility. Additional checks may
                        be required before placement.
                    </p>

                    <p>
                        Only submit sensitive personal
                        documents through the authorised
                        Skybod Care Pass portal.
                    </p>

                </div>

            </aside>

            <!-- Registration Call to Action -->

            <div class="requirements-cta">

                <div class="requirements-cta__content">

                    <span class="requirements-cta__eyebrow">
                        Your next step
                    </span>

                    <h3>
                        Ready to build your professional profile?
                    </h3>

                    <p>
                        Create your account and begin preparing
                        your digital care passport with
                        Skybod Care Pass.
                    </p>

                </div>

                <div class="requirements-cta__actions">

                    <a
                        :href="site.carerSignupUrl"
                        class="
                            requirements-cta__button
                            requirements-cta__button--primary
                        "
                    >

                        <span>
                            Begin Your Registration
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
                        href="#contact"
                        class="
                            requirements-cta__button
                            requirements-cta__button--outline
                        "
                    >
                        Need Assistance?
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

.professional-requirements {
    --requirements-primary: var(
        --color-primary,
        #005eb8
    );

    --requirements-secondary: var(
        --color-secondary,
        #41b6e6
    );

    --requirements-navy: #0f172a;

    --requirements-white: #ffffff;

    --requirements-background: #f0f7ff;

    --requirements-text: #64748b;

    --requirements-border: #dce7f3;

    position: relative;

    display: block;

    width: 100%;
    min-width: 0;

    padding: 110px 0;

    background: var(--requirements-background);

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

.professional-requirements__container {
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

.professional-requirements__header {
    display: flex;

    flex-direction: column;

    align-items: center;

    max-width: 900px;

    margin: 0 auto 48px;

    text-align: center;
}

.professional-requirements__eyebrow {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 12px;

    margin-bottom: 20px;

    color: var(--requirements-primary);

    font-size: 0.78rem;
    font-weight: 700;

    line-height: 1.6;

    letter-spacing: 0.14em;

    text-transform: uppercase;
}

.professional-requirements__eyebrow-line {
    flex-shrink: 0;

    width: 30px;
    height: 2px;

    background: var(--requirements-secondary);
}

.professional-requirements__heading {
    margin: 0 0 22px;

    color: var(--requirements-navy);

    font-size: clamp(
        2rem,
        3.5vw,
        3.2rem
    );

    font-weight: 750;

    line-height: 1.2;

    letter-spacing: -0.04em;
}

.professional-requirements__heading span {
    color: var(--requirements-primary);
}

.professional-requirements__intro {
    max-width: 760px;

    margin: 0;

    color: var(--requirements-text);

    font-size: 1.05rem;

    line-height: 1.85;
}

/*
|--------------------------------------------------------------------------
| Requirements Toolbar
|--------------------------------------------------------------------------
*/

.requirements-toolbar {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 20px;

    margin-bottom: 26px;

    padding: 20px 24px;

    background: var(--requirements-white);

    border: 1px solid var(--requirements-border);

    border-radius: 12px;

    box-sizing: border-box;
}

.requirements-toolbar__information {
    display: flex;

    align-items: center;

    gap: 14px;

    min-width: 0;
}

.requirements-toolbar__icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 48px;
    height: 48px;

    background: #e0eeff;

    border-radius: 10px;

    color: var(--requirements-primary);
}

.requirements-toolbar__information h3 {
    margin: 0 0 5px;

    color: var(--requirements-navy);

    font-size: 1rem;

    font-weight: 700;

    line-height: 1.5;
}

.requirements-toolbar__information p {
    margin: 0;

    color: var(--requirements-text);

    font-size: 0.8rem;

    line-height: 1.6;
}

/*
|--------------------------------------------------------------------------
| Toolbar Actions
|--------------------------------------------------------------------------
*/

.requirements-toolbar__actions {
    display: flex;

    flex-shrink: 0;

    align-items: center;

    gap: 16px;
}

.requirements-toolbar__button {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    min-height: 44px;

    padding: 8px 4px;

    background: transparent;

    border: 0;

    color: var(--requirements-primary);

    font-family: inherit;

    font-size: 0.85rem;

    font-weight: 600;

    cursor: pointer;
}

.requirements-toolbar__button:hover:not(:disabled) {
    text-decoration: underline;

    text-underline-offset: 4px;
}

.requirements-toolbar__button:disabled {
    color: #64748b;

    cursor: not-allowed;

    opacity: 0.65;
}

.requirements-toolbar__separator {
    width: 1px;
    height: 20px;

    background: var(--requirements-border);
}

/*
|--------------------------------------------------------------------------
| Requirements Grid
|--------------------------------------------------------------------------
*/

.professional-requirements__grid {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    align-items: start;

    gap: 24px;

    margin: 0;
    padding: 0;

    list-style: none;
}

.professional-requirements__item {
    display: flex;

    flex-direction: column;

    min-width: 0;

    height: 100%;
}

/*
|--------------------------------------------------------------------------
| Requirement Card
|--------------------------------------------------------------------------
*/

.requirement-card {
    display: flex;

    flex-direction: column;

    flex: 1;

    min-width: 0;

    padding: 26px;

    background: var(--requirements-white);

    border: 1px solid var(--requirements-border);

    border-radius: 14px;

    box-shadow:
        0 4px 12px rgba(15, 23, 42, 0.035);

    box-sizing: border-box;

    transition:
        border-color 220ms ease,
        box-shadow 220ms ease;
}

.requirement-card--expanded {
    border-color: rgba(0, 94, 184, 0.35);

    box-shadow:
        0 10px 25px rgba(0, 94, 184, 0.07);
}

/*
|--------------------------------------------------------------------------
| Requirement Card Header
|--------------------------------------------------------------------------
*/

.requirement-card__header {
    display: flex;

    flex-direction: column;

    align-items: flex-start;

    gap: 18px;

    margin-bottom: 18px;
}

/*
|--------------------------------------------------------------------------
| Requirement Icon
|--------------------------------------------------------------------------
*/

.requirement-card__icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 58px;
    height: 58px;

    background: #e8f2ff;

    border: 1px solid rgba(0, 94, 184, 0.08);

    border-radius: 12px;

    color: var(--requirements-primary);

    transition:
        background-color 220ms ease,
        color 220ms ease;
}

/*
|--------------------------------------------------------------------------
| Requirement Category
|--------------------------------------------------------------------------
*/

.requirement-card__category {
    display: inline-flex;

    align-items: center;

    padding: 6px 10px;

    border: 1px solid transparent;

    border-radius: 5px;

    font-size: 0.65rem;

    font-weight: 600;

    line-height: 1.5;
}

.category--general {
    background: #e8f2ff;

    border-color: #dcecff;

    color: #005eb8;
}

.category--role-specific {
    background: #f1f5f9;

    border-color: #e2e8f0;

    color: #475569;
}

.category--where-applicable {
    background: #f8fafc;

    border-color: #e2e8f0;

    color: #475569;
}

/*
|--------------------------------------------------------------------------
| Requirement Title
|--------------------------------------------------------------------------
*/

.requirement-card__title {
    margin: 0 0 12px;

    color: var(--requirements-navy);

    font-size: 1.15rem;

    font-weight: 700;

    line-height: 1.45;

    letter-spacing: -0.02em;

    overflow-wrap: break-word;
}

/*
|--------------------------------------------------------------------------
| Requirement Description
|--------------------------------------------------------------------------
*/

.requirement-card__description {
    flex: 1;

    margin: 0 0 22px;

    color: var(--requirements-text);

    font-size: 0.85rem;

    line-height: 1.8;

    overflow-wrap: break-word;
}

/*
|--------------------------------------------------------------------------
| Expandable Details Button
|--------------------------------------------------------------------------
*/

.requirement-card__toggle {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 10px;

    width: 100%;

    min-height: 48px;

    margin-top: auto;

    padding: 14px 0 0;

    background: transparent;

    border: 0;

    border-top: 1px solid var(--requirements-border);

    color: var(--requirements-primary);

    font-family: inherit;

    font-size: 0.8rem;

    font-weight: 700;

    line-height: 1.5;

    text-align: left;

    cursor: pointer;
}

.requirement-card__toggle:hover {
    color: #004b94;
}

.requirement-card__chevron {
    flex-shrink: 0;

    transition: transform 220ms ease;
}

.requirement-card__chevron.is-expanded {
    transform: rotate(180deg);
}

/*
|--------------------------------------------------------------------------
| Expandable Document Details
|--------------------------------------------------------------------------
*/

.requirement-card__details {
    margin-top: 18px;

    padding-top: 18px;

    border-top: 1px solid var(--requirements-border);
}

.requirement-card__details h4 {
    margin: 0 0 16px;

    color: var(--requirements-navy);

    font-size: 0.8rem;

    font-weight: 700;

    line-height: 1.6;
}

/*
|--------------------------------------------------------------------------
| Supporting Documents
|--------------------------------------------------------------------------
*/

.requirement-card__documents {
    display: flex;

    flex-direction: column;

    gap: 12px;

    margin: 0;
    padding: 0;

    list-style: none;
}

.requirement-card__documents li {
    display: flex;

    align-items: flex-start;

    gap: 9px;

    color: #334155;

    font-size: 0.8rem;

    line-height: 1.65;
}

.requirement-card__check {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 20px;
    height: 20px;

    background: #e0eeff;

    border-radius: 50%;

    color: var(--requirements-primary);
}

/*
|--------------------------------------------------------------------------
| Additional Requirement Guidance
|--------------------------------------------------------------------------
*/

.requirement-card__guidance {
    margin-top: 18px;

    padding: 14px;

    background: #f8fafc;

    border-left: 3px solid var(--requirements-primary);

    border-radius: 4px;
}

.requirement-card__guidance p {
    margin: 0;

    color: #475569;

    font-size: 0.75rem;

    line-height: 1.75;
}

/*
|--------------------------------------------------------------------------
| Important Compliance Notice
|--------------------------------------------------------------------------
*/

.requirements-notice {
    display: flex;

    align-items: flex-start;

    gap: 20px;

    margin-top: 32px;

    padding: 28px;

    background: var(--requirements-white);

    border: 1px solid var(--requirements-border);

    border-left: 4px solid var(--requirements-primary);

    border-radius: 10px;

    box-sizing: border-box;
}

.requirements-notice__icon {
    display: inline-flex;

    flex-shrink: 0;

    align-items: center;
    justify-content: center;

    width: 52px;
    height: 52px;

    background: #e0eeff;

    border-radius: 12px;

    color: var(--requirements-primary);
}

.requirements-notice__content {
    min-width: 0;
}

.requirements-notice__content h3 {
    margin: 0 0 12px;

    color: var(--requirements-navy);

    font-size: 1.05rem;

    font-weight: 700;

    line-height: 1.5;
}

.requirements-notice__content p {
    max-width: 1050px;

    margin: 0 0 10px;

    color: var(--requirements-text);

    font-size: 0.875rem;

    line-height: 1.8;
}

.requirements-notice__content p:last-child {
    margin-bottom: 0;
}

/*
|--------------------------------------------------------------------------
| Registration Call to Action
|--------------------------------------------------------------------------
*/

.requirements-cta {
    position: relative;

    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 32px;

    margin-top: 36px;

    padding: 36px;

    overflow: hidden;

    background:
        radial-gradient(
            circle at 95% 10%,
            rgba(65, 182, 230, 0.24),
            transparent 45%
        ),
        linear-gradient(
            135deg,
            #005eb8,
            #003e7a
        );

    border-radius: 14px;

    box-sizing: border-box;
}

.requirements-cta__content {
    min-width: 0;
}

.requirements-cta__eyebrow {
    display: block;

    margin-bottom: 10px;

    color: #bdeaff;

    font-size: 0.7rem;

    font-weight: 700;

    letter-spacing: 0.12em;

    text-transform: uppercase;
}

.requirements-cta__content h3 {
    max-width: 650px;

    margin: 0 0 12px;

    color: #ffffff;

    font-size: clamp(
        1.4rem,
        2.5vw,
        1.9rem
    );

    font-weight: 700;

    line-height: 1.4;

    letter-spacing: -0.025em;
}

.requirements-cta__content p {
    max-width: 650px;

    margin: 0;

    color: #e0efff;

    font-size: 0.9rem;

    line-height: 1.8;
}

/*
|--------------------------------------------------------------------------
| Registration Actions
|--------------------------------------------------------------------------
*/

.requirements-cta__actions {
    display: flex;

    flex-shrink: 0;

    flex-wrap: wrap;

    align-items: center;

    gap: 12px;
}

.requirements-cta__button {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 12px;

    min-height: 52px;

    padding: 14px 22px;

    border: 1px solid transparent;

    border-radius: 8px;

    box-sizing: border-box;

    font-size: 0.85rem;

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

.requirements-cta__button--primary {
    background: #ffffff;

    border-color: #ffffff;

    color: var(--requirements-primary);
}

.requirements-cta__button--primary:hover {
    background: #e8f2ff;

    border-color: #e8f2ff;

    color: #004b94;

    transform: translateY(-2px);
}

.requirements-cta__button--outline {
    background: transparent;

    border-color: rgba(255, 255, 255, 0.65);

    color: #ffffff;
}

.requirements-cta__button--outline:hover {
    background: rgba(255, 255, 255, 0.12);

    border-color: #ffffff;

    color: #ffffff;
}

.requirements-cta__button svg {
    flex-shrink: 0;
}

/*
|--------------------------------------------------------------------------
| Keyboard Accessibility
|--------------------------------------------------------------------------
*/

.requirements-toolbar__button:focus-visible,
.requirement-card__toggle:focus-visible {
    outline: 3px solid var(--requirements-primary);

    outline-offset: 4px;

    border-radius: 4px;
}

.requirements-cta__button:focus-visible {
    outline: 3px solid #ffffff;

    outline-offset: 5px;
}

/*
|--------------------------------------------------------------------------
| Desktop Hover Effects
|--------------------------------------------------------------------------
*/

@media (hover: hover) and (pointer: fine) {
    .requirement-card:hover {
        border-color: rgba(0, 94, 184, 0.3);

        box-shadow:
            0 10px 28px rgba(15, 23, 42, 0.07);
    }

    .requirement-card:hover
    .requirement-card__icon {
        background: var(--requirements-primary);

        color: var(--requirements-white);
    }
}

/*
|--------------------------------------------------------------------------
| Large Desktop
|--------------------------------------------------------------------------
*/

@media (min-width: 1600px) {
    .professional-requirements {
        padding: 130px 0;
    }

    .professional-requirements__grid {
        gap: 28px;
    }

    .requirement-card {
        padding: 30px;
    }

    .requirement-card__title {
        font-size: 1.25rem;
    }

    .requirement-card__description {
        font-size: 0.9rem;
    }
}

/*
|--------------------------------------------------------------------------
| Laptop
|--------------------------------------------------------------------------
*/

@media (max-width: 1199px) {
    .professional-requirements {
        padding: 90px 0;
    }

    .professional-requirements__container {
        width: calc(100% - 80px);
    }

    .professional-requirements__grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .requirement-card__header {
        flex-direction: row;

        align-items: center;

        justify-content: space-between;
    }

    .requirements-cta {
        flex-direction: column;

        align-items: flex-start;
    }
}

/*
|--------------------------------------------------------------------------
| Tablet
|--------------------------------------------------------------------------
*/

@media (max-width: 991px) {
    .professional-requirements {
        padding: 75px 0;
    }

    .professional-requirements__container {
        width: calc(100% - 56px);
    }

    .professional-requirements__header {
        margin-bottom: 36px;
    }

    .professional-requirements__intro {
        font-size: 1rem;
    }

    .requirement-card {
        padding: 24px;
    }

    .requirements-cta {
        padding: 30px;
    }
}

/*
|--------------------------------------------------------------------------
| Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 767px) {
    .professional-requirements {
        padding: 60px 0;

        scroll-margin-top: 80px;
    }

    .professional-requirements__container {
        width: calc(100% - 40px);
    }

    .professional-requirements__eyebrow {
        gap: 9px;

        margin-bottom: 16px;

        font-size: 0.7rem;

        letter-spacing: 0.1em;
    }

    .professional-requirements__eyebrow-line {
        width: 20px;
    }

    .professional-requirements__heading {
        margin-bottom: 18px;

        font-size: clamp(
            1.9rem,
            6vw,
            2.5rem
        );

        letter-spacing: -0.03em;
    }

    .professional-requirements__intro {
        font-size: 0.95rem;

        line-height: 1.75;
    }

    .requirements-toolbar {
        flex-direction: column;

        align-items: stretch;

        gap: 14px;

        padding: 18px;
    }

    .requirements-toolbar__actions {
        justify-content: center;

        padding-top: 12px;

        border-top: 1px solid var(--requirements-border);
    }

    .professional-requirements__grid {
        grid-template-columns: 1fr;

        gap: 20px;
    }

    .requirement-card {
        padding: 24px;

        border-radius: 12px;
    }

    .requirement-card__icon {
        width: 52px;
        height: 52px;
    }

    .requirement-card__title {
        font-size: 1.15rem;
    }

    .requirement-card__description {
        margin-bottom: 18px;
    }

    .requirements-notice {
        flex-direction: column;

        gap: 16px;

        margin-top: 26px;

        padding: 22px;
    }

    .requirements-notice__content h3 {
        font-size: 1rem;
    }

    .requirements-notice__content p {
        font-size: 0.85rem;
    }

    .requirements-cta {
        gap: 24px;

        margin-top: 28px;

        padding: 26px 22px;

        text-align: center;
    }

    .requirements-cta__actions {
        flex-direction: column;

        align-items: stretch;

        width: 100%;
    }

    .requirements-cta__button {
        width: 100%;
    }
}

/*
|--------------------------------------------------------------------------
| Small Mobile
|--------------------------------------------------------------------------
*/

@media (max-width: 375px) {
    .professional-requirements__container {
        width: calc(100% - 32px);
    }

    .requirement-card {
        padding: 20px;
    }

    .requirement-card__header {
        gap: 10px;
    }

    .requirement-card__category {
        font-size: 0.6rem;
    }

    .requirements-toolbar__information h3 {
        font-size: 0.9rem;
    }

    .requirements-cta {
        padding: 24px 18px;
    }
}

/*
|--------------------------------------------------------------------------
| Reduced Motion Accessibility
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {
    .requirement-card,
    .requirement-card__icon,
    .requirement-card__chevron,
    .requirements-cta__button {
        transition: none;
    }

    .requirements-cta__button:hover {
        transform: none;
    }
}

/*
|--------------------------------------------------------------------------
| Print Styling
|--------------------------------------------------------------------------
*/

@media print {
    .professional-requirements {
        padding: 30px 0;

        background: #ffffff;
    }

    .professional-requirements__container {
        width: 100%;
    }

    .professional-requirements__grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 16px;
    }

    .requirement-card {
        box-shadow: none;

        break-inside: avoid;
    }

    .requirement-card__details {
        display: block !important;
    }

    .requirements-toolbar__actions,
    .requirement-card__toggle,
    .requirements-cta {
        display: none !important;
    }
}
</style>
