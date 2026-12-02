
<script setup lang="ts">
/*
|--------------------------------------------------------------------------
| Skybod Care Pass
|--------------------------------------------------------------------------
| Public Homepage
|--------------------------------------------------------------------------
|
| This view assembles the public-facing homepage components.
| Business logic, presentation, content and configuration are
| maintained separately within the Platform module.
|
| The homepage provides a concise overview of the platform,
| healthcare solutions and business opportunities.
|
*/

import HeroSlider from '../components/home/HeroSlider.vue'
import TrustIndicators from '../components/home/TrustIndicators.vue'
import SolutionsSection from '../components/home/SolutionsSection.vue'
import CarePassportSection from '../components/home/CarePassportSection.vue'
import HowItWorksSection from '../components/home/HowItWorksSection.vue'
import ProviderSection from '../components/home/ProviderSection.vue'
import RecruitmentSection from '../components/home/RecruitmentSection.vue'
import FranchiseSection from '../components/home/FranchiseSection.vue'
import BenefitsSection from '../components/home/BenefitsSection.vue'
import FAQSection from '../components/home/FAQSection.vue'
import ContactSection from '../components/home/ContactSection.vue'
import CallToActionSection from '../components/home/CallToActionSection.vue'
</script>

<template>
    <div
        id="homepage"
        class="public-home"
    >
        <!-- 01. Homepage Hero -->
        <HeroSlider />

        <!-- 02. Platform Trust Indicators -->
        <TrustIndicators />

        <!-- 03. Healthcare Solutions -->
        <SolutionsSection />

        <!-- 04. Digital Compliance Passport -->
        <CarePassportSection />

        <!-- 05. Platform Workflow -->
        <HowItWorksSection />

        <!-- 06. Care Provider Solutions -->
        <ProviderSection />

        <!-- 07. Recruitment Partnerships -->
        <RecruitmentSection />

        <!-- 08. Franchise and Business Solutions -->
        <FranchiseSection />

        <!-- 09. Platform Benefits -->
        <BenefitsSection />

        <!-- 10. Frequently Asked Questions -->
        <FAQSection />

        <!-- 11. Contact and Support -->
        <ContactSection />

        <!-- 12. Final Call to Action -->
        <CallToActionSection />

    </div>
</template>

<style scoped>
/*
|--------------------------------------------------------------------------
| Public Homepage Foundation
|--------------------------------------------------------------------------
*/

.public-home {
    position: relative;
    display: flex;
    flex-direction: column;
    width: 100%;
    min-width: 0;
    overflow: clip;
    background: var(--color-white, #ffffff);
}

/*
|--------------------------------------------------------------------------
| Section Navigation
|--------------------------------------------------------------------------
*/

.public-home :deep(section[id]) {
    scroll-margin-top: 100px;
}

/*
|--------------------------------------------------------------------------
| Responsive Design
|--------------------------------------------------------------------------
*/

@media (max-width: 767px) {
    .public-home :deep(section[id]) {
        scroll-margin-top: 80px;
    }
}

/*
|--------------------------------------------------------------------------
| Accessibility
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {
    .public-home {
        scroll-behavior: auto;
    }
}
</style>
