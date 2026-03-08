<template>
    <header class="site-header" id="top" role="banner">
        <div class="header-inner">
            <!-- Logo -->
            <router-link to="/" class="shrink-0 leading-none" aria-label="HEMA homepage">
                <img src="/assets/hema_logo_3.png" alt="HEMA – Innovative Healthcare Projects logo" class="logo-img" width="120"
                    height="44" />
            </router-link>

            <!-- Desktop nav right-aligned -->
            <nav class="hidden md:flex items-center gap-0.5 ml-auto" aria-label="Main navigation">
                <router-link to="/" class="nav-link" active-class="active">Home</router-link>

                <!-- Services Dropdown -->
                <div class="relative group" @mouseleave="isDesktopServicesDropdownOpen = false">
                    <button
                        type="button"
                        class="nav-link inline-flex items-center gap-1"
                        aria-haspopup="true"
                        :aria-expanded="isDesktopServicesDropdownOpen"
                        @mouseenter="isDesktopServicesDropdownOpen = true"
                        @click="isDesktopServicesDropdownOpen = !isDesktopServicesDropdownOpen"
                    >
                        Services
                        <svg class="w-3 h-3 transition-transform duration-200"
                            :class="{ 'rotate-180': isDesktopServicesDropdownOpen }"
                            fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <!-- First Level -->
                    <ul
                        class="absolute left-0 top-full mt-2 w-56 bg-white border border-gray-100 rounded-lg shadow-xl
                        transition-all duration-200 z-50"
                        :class="{ 'opacity-0 invisible': !isDesktopServicesDropdownOpen, 'opacity-100 visible': isDesktopServicesDropdownOpen }"
                    >
                        <!-- Normal Item -->
                        <li>
                            <router-link to="/services/concept-development"
                                class="block px-4 py-2 text-[13px] text-gray-700 hover:bg-brand-lt hover:text-brand transition-colors">
                                Concept Development
                            </router-link>
                        </li>
                        <li>
                            <router-link to="/services/environmental-study"
                                class="block px-4 py-2 text-[13px] text-gray-700 hover:bg-brand-lt hover:text-brand transition-colors">
                                Environmental Study
                            </router-link>
                        </li>
                        <!-- Item WITH Sub-Sub Menu -->
                        <li class="relative group/sub" @mouseleave="isDesktopFeasibilityDropdownOpen = false">
                            <button
                                type="button"
                                class="w-full flex items-center justify-between px-4 py-2 text-[13px] text-gray-700 hover:bg-brand-lt hover:text-brand transition-colors"
                                :aria-expanded="isDesktopFeasibilityDropdownOpen"
                                @mouseenter="isDesktopFeasibilityDropdownOpen = true"
                                @click="isDesktopFeasibilityDropdownOpen = !isDesktopFeasibilityDropdownOpen"
                            >
                                Feasibility Study & Business Plan
                                <svg class="w-3 h-3 transition-transform duration-200"
                                    :class="{ 'rotate-90': isDesktopFeasibilityDropdownOpen }"
                                    fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                            <!-- Second Level (Sub-Sub Menu) -->
                            <ul
                                class="absolute left-full top-0 ml-1 w-52 bg-white border border-gray-100 rounded-lg shadow-xl
                                transition-all duration-200"
                                :class="{ 'opacity-0 invisible': !isDesktopFeasibilityDropdownOpen, 'opacity-100 visible': isDesktopFeasibilityDropdownOpen }"
                            >
                                <li>
                                    <router-link to="/services/technical-feasibility" class="block px-4 py-2 text-[13px] text-gray-700 hover:bg-brand-lt hover:text-brand">
                                        Technical Feasibility
                                    </router-link>
                                </li>
                                <li>
                                    <router-link to="/services/financial-feasibility" class="block px-4 py-2 text-[13px] text-gray-700 hover:bg-brand-lt hover:text-brand">
                                        Financial Feasibility
                                    </router-link>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <router-link to="/services/design-engineering"
                                class="block px-4 py-2 text-[13px] text-gray-700 hover:bg-brand-lt hover:text-brand transition-colors">
                                Design & Engineering
                            </router-link>
                        </li>
                        <li>
                            <router-link to="/services/construction-management"
                                class="block px-4 py-2 text-[13px] text-gray-700 hover:bg-brand-lt hover:text-brand transition-colors">
                                Construction Management
                            </router-link>
                        </li>
                        <li>
                            <router-link to="/services/technology-planning"
                                class="block px-4 py-2 text-[13px] text-gray-700 hover:bg-brand-lt hover:text-brand transition-colors">
                                Technology Planning
                            </router-link>
                        </li>
                        <li>
                            <router-link to="/services/supply-installation-testing"
                                class="block px-4 py-2 text-[13px] text-gray-700 hover:bg-brand-lt hover:text-brand transition-colors">
                                Supply,Installation,testing
                            </router-link>
                        </li>
                        <li>
                            <router-link to="/services/after-sales-service"
                                class="block px-4 py-2 text-[13px] text-gray-700 hover:bg-brand-lt hover:text-brand transition-colors">
                                After sales service & Maintenance
                            </router-link>
                        </li>
                    </ul>
                </div>
                <router-link to="/projects" class="nav-link" active-class="active">Projects</router-link>
                <router-link to="/about" class="nav-link" active-class="active">About Us</router-link>
                <router-link to="/contact" class="nav-link" active-class="active">Contact Us</router-link>
            </nav>

            <!-- Mobile hamburger -->
            <button
                class="md:hidden p-2 ml-auto rounded-lg text-gray-500 hover:bg-gray-100 transition-colors"
                aria-label="Open menu"
                :aria-expanded="isMobileMenuOpen"
                aria-controls="mobileMenu"
                @click="toggleMobileMenu"
            >
                <svg class="w-5 h-5" :class="{ 'hidden': isMobileMenuOpen }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg class="w-5 h-5" :class="{ 'hidden': !isMobileMenuOpen }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Mobile menu -->
        <nav
            id="mobileMenu"
            class="md:hidden bg-white border-t border-gray-100 px-5 py-3 flex flex-col gap-0.5"
            :class="{ 'hidden': !isMobileMenuOpen }"
            aria-label="Mobile navigation"
        >
            <router-link to="/" class="mob block px-3 py-2.5 text-[14px] font-medium text-gray-700 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors" active-class="active" @click="closeMobileMenu">
                Home
            </router-link>

            <!-- Services (Level 1) -->
            <div class="flex flex-col">
                <button
                    type="button"
                    class="mobile-toggle mob flex items-center justify-between px-3 py-2.5 text-[14px] font-medium text-gray-700 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors w-full"
                    :aria-expanded="isMobileServicesDropdownOpen"
                    data-target="mobileServicesMenu"
                    @click="toggleMobileServicesDropdown"
                >
                    <span>Services</span>
                    <svg class="w-4 h-4 transition-transform duration-200"
                        :class="{ 'rotate-180': isMobileServicesDropdownOpen }"
                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div
                    id="mobileServicesMenu"
                    class="mobile-submenu flex flex-col pl-4 mt-1 space-y-0.5"
                    :class="{ 'hidden': !isMobileServicesDropdownOpen }"
                >
                    <router-link to="/services/concept-development" class="mob block px-3 py-2 text-[13px] text-gray-600 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors" @click="closeMobileMenu">
                        Concept Development
                    </router-link>
                    <router-link to="/services/environmental-study" class="mob block px-3 py-2 text-[13px] text-gray-600 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors" @click="closeMobileMenu">
                        Environmental Study
                    </router-link>

                    <!-- Feasibility Study & Business Plan (Level 2 – has submenu) -->
                    <div class="flex flex-col">
                        <button
                            type="button"
                            class="mobile-toggle flex items-center justify-between px-3 py-2 text-[13px] text-gray-600 rounded-lg hover:bg-brand-lt hover:text-brand w-full"
                            :aria-expanded="isMobileFeasibilityDropdownOpen"
                            data-target="mobileMedicalSubmenu"
                            @click="toggleMobileFeasibilityDropdown"
                        >
                            <span>Feasibility Study & Business Plan</span>
                            <svg class="w-4 h-4 transition-transform duration-200"
                                :class="{ 'rotate-180': isMobileFeasibilityDropdownOpen }"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div
                            id="mobileMedicalSubmenu"
                            class="mobile-submenu flex flex-col pl-6 space-y-0.5 mt-1"
                            :class="{ 'hidden': !isMobileFeasibilityDropdownOpen }"
                        >
                            <router-link to="/services/technical-feasibility" class="block px-3 py-1.5 text-[12.5px] text-gray-500 rounded hover:bg-brand-lt hover:text-brand transition-colors" @click="closeMobileMenu">
                                Technical Feasibility
                            </router-link>
                            <router-link to="/services/financial-feasibility" class="block px-3 py-1.5 text-[12.5px] text-gray-500 rounded hover:bg-brand-lt hover:text-brand transition-colors" @click="closeMobileMenu">
                                Financial Feasibility
                            </router-link>
                        </div>
                    </div>

                    <router-link to="/services/design-engineering" class="mob block px-3 py-2 text-[13px] text-gray-600 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors" @click="closeMobileMenu">
                        Design & Engineering
                    </router-link>
                    <router-link to="/services/construction-management" class="mob block px-3 py-2 text-[13px] text-gray-600 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors" @click="closeMobileMenu">
                        Construction Management
                    </router-link>
                    <router-link to="/services/technology-planning" class="mob block px-3 py-2 text-[13px] text-gray-600 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors" @click="closeMobileMenu">
                        Technology Planning
                    </router-link>
                    <router-link to="/services/supply-installation-testing" class="mob block px-3 py-2 text-[13px] text-gray-600 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors" @click="closeMobileMenu">
                        Supply,Installation,testing
                    </router-link>
                    <router-link to="/services/after-sales-service" class="mob block px-3 py-2 text-[13px] text-gray-600 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors" @click="closeMobileMenu">
                        After sales service & Maintenance
                    </router-link>
                </div>
            </div>

            <router-link to="/projects" class="mob block px-3 py-2.5 text-[14px] font-medium text-gray-700 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors" active-class="active" @click="closeMobileMenu">
                Projects
            </router-link>
            <router-link to="/about" class="mob block px-3 py-2.5 text-[14px] font-medium text-gray-700 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors" active-class="active" @click="closeMobileMenu">
                About Us
            </router-link>
            <router-link to="/contact" class="mob block px-3 py-2.5 text-[14px] font-medium text-gray-700 rounded-lg hover:bg-brand-lt hover:text-brand transition-colors" active-class="active" @click="closeMobileMenu">
                Contact Us
            </router-link>
        </nav>
    </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import { useRoute } from 'vue-router';

const isMobileMenuOpen = ref(false);
const isDesktopServicesDropdownOpen = ref(false);
const isDesktopFeasibilityDropdownOpen = ref(false);
const isMobileServicesDropdownOpen = ref(false);
const isMobileFeasibilityDropdownOpen = ref(false);

const route = useRoute();

// Close mobile menu on route change
onMounted(() => {
    window.addEventListener('resize', handleResize);
    // Watch for route changes to close mobile menu
    // This is handled by @click="closeMobileMenu" on router-links,
    // but a general watcher can be useful for programmatic navigation
    // or if a link outside the menu triggers a route change.
    // However, for simplicity and direct user interaction, the @click on links is sufficient.
});

onUnmounted(() => {
    window.removeEventListener('resize', handleResize);
});

const handleResize = () => {
    if (window.innerWidth >= 768) { // md breakpoint
        isMobileMenuOpen.value = false;
        isMobileServicesDropdownOpen.value = false;
        isMobileFeasibilityDropdownOpen.value = false;
    }
};

const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
    if (!isMobileMenuOpen.value) {
        // Close all mobile sub-dropdowns when main mobile menu is closed
        isMobileServicesDropdownOpen.value = false;
        isMobileFeasibilityDropdownOpen.value = false;
    }
};

const closeMobileMenu = () => {
    isMobileMenuOpen.value = false;
    isMobileServicesDropdownOpen.value = false;
    isMobileFeasibilityDropdownOpen.value = false;
};

const toggleMobileServicesDropdown = (event) => {
    event.stopPropagation(); // Prevent closing parent menus
    isMobileServicesDropdownOpen.value = !isMobileServicesDropdownOpen.value;
    if (!isMobileServicesDropdownOpen.value) {
        isMobileFeasibilityDropdownOpen.value = false; // Close sub-submenu
    }
};

const toggleMobileFeasibilityDropdown = (event) => {
    event.stopPropagation(); // Prevent closing parent menus
    isMobileFeasibilityDropdownOpen.value = !isMobileFeasibilityDropdownOpen.value;
};

// Close desktop dropdowns when navigating
watch(route, () => {
    isDesktopServicesDropdownOpen.value = false;
    isDesktopFeasibilityDropdownOpen.value = false;
});

</script>

<style scoped>
/* Add any component-specific styles here if necessary */
/* The global style.css should handle most of the styling */

/*
 * FIX: Submenu hiding on hover.
 * We add an invisible bridge using a pseudo-element on the <ul>
 * to cover the gap (mt-2 or ml-1) between the trigger and the menu.
 */
.absolute.top-full::before {
    content: '';
    position: absolute;
    top: -12px;
    left: 0;
    width: 100%;
    height: 12px;
    background: transparent;
}

.absolute.left-full::before {
    content: '';
    position: absolute;
    top: 0;
    left: -12px;
    width: 12px;
    height: 100%;
    background: transparent;
}
</style>
