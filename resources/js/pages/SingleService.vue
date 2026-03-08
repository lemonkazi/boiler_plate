<template>
    <main class="min-h-screen">
        <!-- Full-Width Hero Section -->
        <section aria-label="Featured highlights slider" class="other-slider-wrap" id="heroSlider">
            <article class="slide active" aria-hidden="false">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: linear-gradient(to right, rgba(157,36,142,0.9) 0%, rgba(157,36,142,0.4) 50%, rgba(0,0,0,0.1) 100%), url('https://lh3.googleusercontent.com/aida-public/AB6AXuCIge7suO3ppiGIIfepaLuK3rzOJuvnUkOQjO_XoYOQh_dq6y3rFgCATVZFys9w1OcajoGM5QRs-1sAqV2bemGapFjbDclavMVGyfKwLdsZt-85XiP0O_52vh5zygMGtMjoGCczQMck7Pt3i_d-wW-WzXoNZfjCxF_f6fo9ppcOjMb1aDIp-XSh35QHlnC7konVb5PEwrXm9SpW_J_tYzbKuvlxZ4cK8qK2aEFY6fUWV_wlAc4W_Rj6zAziegx6zWgfix76fjywQA');"></div>
                <div class="slide-overlay" style="background:linear-gradient(90deg,rgba(8,18,50,.52) 38%,transparent 100%);">
                </div>
                <div class="slide-content">
                    <div class="slide-inner">
                        <span class="sl-tag inline-block bg-green-900/40 border border-green-600/30 text-white/88 text-[10.5px] font-bold tracking-widest uppercase px-3 py-1 rounded-full mb-4 backdrop-blur-sm text-white">
                        Premium Healthcare Solutions
                        </span>
                        <h2 class="sl-title text-white font-extrabold text-[1.9rem] sm:text-[2.4rem] md:text-[2.7rem] leading-[1.15] tracking-tight mb-3">
                            Hospital Engineering
                        </h2>
                        <p class="sl-sub text-white/80 text-[14.5px] leading-relaxed mb-7 max-w-md">
                            Engineering, procurement, and construction services for power generation and large-scale infrastructure
                            projects.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <router-link to="/projects" class="btn-ghost text-white px-8 py-4 rounded-lg font-bold text-base transition-all flex items-center gap-2">
                                View Our Projects <span class="material-symbols-outlined">arrow_forward</span>
                            </router-link>
                        </div>
                    </div>
                </div>
            </article>
            <!-- Wave -->
            <div class="slider-wave" aria-hidden="true">
                <svg viewBox="0 0 1440 70" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                    <path d="M0,70 L0,30 C240,64 480,4 720,28 C940,52 1200,8 1440,22 L1440,70 Z" fill="white" />
                </svg>
            </div>
        </section>

        <!-- About the Service Section -->
        <section class="py-8 bg-white dark:bg-background-dark overflow-hidden">
            <div class="max-w-site mx-auto px-6 lg:px-10">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="relative">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden shadow-2xl">
                            <img alt="Architectural render of a modern hospital corridor" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAr9RCCf8V0k4l453LQj_iIChGGYLqNczkl57sVFT6JyFdVEwGufw8d6JKS1lcdebG9jqeFFgg5ql0Z3SUJnEwJEh7kUPxUlpPz12ZJEbYkrxgx9xi7f6KNJQK_Ubo9pt5fnC7IyS_lhQRFbnBlgafwFhJzeC_tM-iHYkYwA0MXDevIc4SYNu2RNDW1J_qENZf86pXqXFtTFr7uQuhWH3aYbfOt52ZX_sQqM7jzI4fTIfpvzqgJz-lzEISzNSCMG-1v6JEr7HlySw"/>
                        </div>
                        <div class="absolute -bottom-8 -right-8 w-64 bg-primary p-8 rounded-xl shadow-xl hidden md:block">
                            <p class="text-4xl font-black text-white mb-1">28+</p>
                            <p class="text-blue-100 text-sm font-medium">Years of Medical Design Excellence</p>
                        </div>
                    </div>
                    <div class="space-y-8">
                        <div>
                            <h2 class="sec-title text-2xl font-bold">Excellence in Healthcare Architecture</h2>
                            <h3 class="sec-label uppercase text-brand text-xs font-bold tracking-widest mt-2">Patient-Centric Design Meets Operational Efficiency</h3>
                        </div>
                        <div class="space-y-6 text-gray-600 dark:text-gray-400 leading-relaxed text-lg">
                            <p class="text-sm leading-relaxed">
                                HEMA-BD specializes in functional flow, patient safety, and future-proofing medical facilities. Our approach integrates clinical requirements with cutting-edge design, ensuring that every square foot contributes to healing.
                            </p>
                            <p class="text-sm leading-relaxed">
                                We don't just design buildings; we architect systems of care. Our team understands the complex interplay between medical equipment, staff workflow, and patient experience, creating environments that reduce stress and optimize clinical outcomes.
                            </p>
                        </div>
                        <ul class="grid grid-cols-2 gap-4">
                            <li class="flex items-center gap-3 text-gray-800 dark:text-gray-200 font-semibold text-sm">
                                <span class="material-symbols-outlined text-green-600">check_circle</span> Evidence-Based Design
                            </li>
                            <li class="flex items-center gap-3 text-gray-800 dark:text-gray-200 font-semibold text-sm">
                                <span class="material-symbols-outlined text-green-600">check_circle</span> Infection Control Focus
                            </li>
                            <li class="flex items-center gap-3 text-gray-800 dark:text-gray-200 font-semibold text-sm">
                                <span class="material-symbols-outlined text-green-600">check_circle</span> Lean Operational Flow
                            </li>
                            <li class="flex items-center gap-3 text-gray-800 dark:text-gray-200 font-semibold text-sm">
                                <span class="material-symbols-outlined text-green-600">check_circle</span> Sustainable Engineering
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Key Features Section -->
        <section class="py-12 bg-background-light dark:bg-[#0a0f18]">
            <div class="max-w-site mx-auto px-6 lg:px-10">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-primary font-bold tracking-wider text-sm uppercase mb-4">Core Competencies</h2>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white">Comprehensive Planning Features</h3>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Feature 1 -->
                    <div class="bg-white dark:bg-background-dark p-6 rounded-xl shadow-sm hover:shadow-xl transition-shadow border border-gray-100 dark:border-gray-800 group">
                        <div class="w-14 h-14 text-primary rounded-lg flex items-center justify-center mb-6 transition-colors bg-green-500/10 group-hover:bg-green-600 group-hover:text-white">
                            <span class="material-symbols-outlined text-3xl">architecture</span>
                        </div>
                        <h4 class="text-xl font-bold mb-3 dark:text-white">Space Programming</h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">Optimization of departmental relationships and traffic flow patterns for maximum clinical efficiency.</p>
                    </div>
                    <!-- Feature 2 -->
                    <div class="bg-white dark:bg-background-dark p-6 rounded-xl shadow-sm hover:shadow-xl transition-shadow border border-gray-100 dark:border-gray-800 group">
                        <div class="w-14 h-14 text-primary rounded-lg flex items-center justify-center mb-6 transition-colors bg-green-500/10 group-hover:bg-green-600 group-hover:text-white">
                            <span class="material-symbols-outlined text-3xl">settings_input_component</span>
                        </div>
                        <h4 class="text-xl font-bold mb-3 dark:text-white">MEP Integration</h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">Specialized engineering for medical gases, HVAC systems with HEPA filtration, and redundant power.</p>
                    </div>
                    <!-- Feature 3 -->
                    <div class="bg-white dark:bg-background-dark p-6 rounded-xl shadow-sm hover:shadow-xl transition-shadow border border-gray-100 dark:border-gray-800 group">
                        <div class="w-14 h-14 text-primary rounded-lg flex items-center justify-center mb-6 transition-colors bg-green-500/10 group-hover:bg-green-600 group-hover:text-white">
                            <span class="material-symbols-outlined text-3xl">biotech</span>
                        </div>
                        <h4 class="text-xl font-bold mb-3 dark:text-white">Equipment Planning</h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">Strategic placement and infrastructure support for high-end imaging and surgical equipment.</p>
                    </div>
                    <!-- Feature 4 -->
                    <div class="bg-white dark:bg-background-dark p-6 rounded-xl shadow-sm hover:shadow-xl transition-shadow border border-gray-100 dark:border-gray-800 group">
                        <div class="w-14 h-14 text-primary rounded-lg flex items-center justify-center mb-6 transition-colors bg-green-500/10 group-hover:bg-green-600 group-hover:text-white">
                            <span class="material-symbols-outlined text-3xl">verified</span>
                        </div>
                        <h4 class="text-xl font-bold mb-3 dark:text-white">Compliance</h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">Ensuring all designs meet strict international healthcare standards (JCI) and local regulatory codes.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Strategic Process -->
        <section class="py-12 bg-white dark:bg-background-dark overflow-hidden">
            <div class="max-w-site mx-auto px-6 lg:px-10">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-4">
                    <div class="max-w-2xl">
                        <h2 class="text-primary font-bold tracking-wider text-sm uppercase mb-4">Our Methodology</h2>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-white">The Strategic Planning Process</h3>
                    </div>
                    <div class="text-gray-500 font-medium">A 4-step approach to project delivery</div>
                </div>
                <div class="grid md:grid-cols-4 gap-4 relative">
                    <!-- Connector Line -->
                    <div class="hidden md:block absolute top-10 left-0 w-full h-0.5 bg-gray-100 dark:bg-gray-800 z-0"></div>
                    <!-- Step 1 -->
                    <div class="relative z-10 space-y-6 text-center md:text-left">
                        <div class="w-20 h-20 bg-primary text-white rounded-2xl flex items-center justify-center mx-auto md:mx-0 shadow-lg shadow-primary/30">
                            <span class="text-2xl font-black">01</span>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2 dark:text-white">Discovery</h4>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Feasibility study, site analysis, and defining clinical objectives.</p>
                        </div>
                    </div>
                    <!-- Step 2 -->
                    <div class="relative z-10 space-y-6 text-center md:text-left">
                        <div class="w-20 h-20 bg-white dark:bg-gray-800 text-primary border-4 rounded-2xl flex items-center justify-center mx-auto md:mx-0 border-green-500/20">
                            <span class="text-2xl font-black">02</span>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2 dark:text-white">Concept</h4>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Preliminary zoning, departmental flow, and architectural vision.</p>
                        </div>
                    </div>
                    <!-- Step 3 -->
                    <div class="relative z-10 space-y-6 text-center md:text-left">
                        <div class="w-20 h-20 bg-white dark:bg-gray-800 text-primary border-4 rounded-2xl flex items-center justify-center mx-auto md:mx-0 border-green-500/20">
                            <span class="text-2xl font-black">03</span>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2 dark:text-white">Documentation</h4>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Detailed blueprints, MEP drawings, and technical specs.</p>
                        </div>
                    </div>
                    <!-- Step 4 -->
                    <div class="relative z-10 space-y-6 text-center md:text-left">
                        <div class="w-20 h-20 bg-white dark:bg-gray-800 text-primary border-4 rounded-2xl flex items-center justify-center mx-auto md:mx-0 border-green-500/20">
                            <span class="text-2xl font-black">04</span>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2 dark:text-white">Oversight</h4>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Construction management and final quality commissioning.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Branded Contact Section -->
        <section class="bg-navy py-12">
            <div class="max-w-site mx-auto px-6 lg:px-10">
                <div class="bg-navy-2 border border-white/10 rounded-3xl p-12 text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 blur-[100px] rounded-full bg-green-500/10"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 blur-[100px] rounded-full bg-purple-500/10"></div>
                    <div class="relative z-10 max-w-3xl mx-auto">
                        <h2 class="text-3xl md:text-4xl font-black text-white mb-6 leading-tight">Ready to Optimize Your Medical Infrastructure?</h2>
                        <p class="text-white/70 text-lg mb-10">Connect with our planning experts to discuss your upcoming project or renovation needs. We bring international standards to local healthcare.</p>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                            <router-link to="/contact" class="bg-white text-navy px-10 py-4 rounded-xl font-black hover:bg-gray-100 transition-all text-lg shadow-2xl">
                                Request a Consultation
                            </router-link>
                            <a class="text-white font-bold flex items-center gap-2 hover:text-brand transition-colors" href="tel:+880123456789">
                                <span class="material-symbols-outlined">call</span> Call +880 1700-000000
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</template>

<script setup>
import { onMounted } from 'vue';

onMounted(() => {
    window.scrollTo(0, 0);
});
</script>
