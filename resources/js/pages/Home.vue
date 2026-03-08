<template>
    <main id="main-content">
        <HeroSlider />

        <!-- ─────────────────────────────────────────
            SERVICES
            ───────────────────────────────────────── -->
        <section id="services" class="py-0 md:py-0 bg-white" aria-labelledby="services-heading">
            <div class="max-w-site mx-auto px-6 lg:px-10">
                <header class="mb-8">
                    <h2 id="services-heading" class="sec-title">Our Services</h2>
                    <span class="sec-label">Expert Solutions for Every Need</span>
                </header>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" role="list">
                    <article class="lift bg-white border border-gray-100 rounded-xl p-5 shadow-sm fu d1" role="listitem">
                        <div class="svc-icon" style="background:#FCE7F3;" aria-hidden="true">
                            <svg class="w-5 h-5" style="color:#BE185D;" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                                <line x1="12" y1="8" x2="12" y2="14" />
                                <line x1="9" y1="11" x2="15" y2="11" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-[14.5px] text-dark mb-1.5">Hospital Engineering</h3>
                        <p class="text-muted text-[12.5px] leading-relaxed mb-3">World-class hospital infrastructure design,
                            planning, and construction to the highest professional standards.
                        </p>
                        <router-link to="/contact"
                            class="text-brand text-[12.5px] font-semibold hover:underline inline-flex items-center gap-0.5">Learn More
                        <span aria-hidden="true">›</span></router-link>
                    </article>
                    <article class="lift bg-white border border-gray-100 rounded-xl p-5 shadow-sm fu d2" role="listitem">
                        <div class="svc-icon" style="background:#FFF7ED;" aria-hidden="true">
                            <svg class="w-5 h-5" style="color:#EA580C;" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 2L4 5v6c0 5.25 3.5 10.15 8 11.5C16.5 21.15 20 16.25 20 11V5l-8-3z" />
                                <polyline points="12 8 10 12 14 12 12 16" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-[14.5px] text-dark mb-1.5">Medical Equipment</h3>
                        <p class="text-muted text-[12.5px] leading-relaxed mb-3">Supply, installation, and maintenance of
                            cutting-edge medical devices from leading global manufacturers.
                        </p>
                        <router-link to="/contact"
                            class="text-brand text-[12.5px] font-semibold hover:underline inline-flex items-center gap-0.5">Learn More
                        <span aria-hidden="true">›</span></router-link>
                    </article>
                    <article class="lift bg-white border border-gray-100 rounded-xl p-5 shadow-sm fu d3" role="listitem">
                        <div class="svc-icon" style="background:#DCFCE7;" aria-hidden="true">
                            <svg class="w-5 h-5" style="color:#15803D;" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="3" width="20" height="14" rx="2" />
                                <polyline points="8 21 12 17 16 21" />
                                <line x1="12" y1="17" x2="12" y2="10" />
                                <polyline points="9 13 12 10 15 13" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-[14.5px] text-dark mb-1.5">Industrial Solutions</h3>
                        <p class="text-muted text-[12.5px] leading-relaxed mb-3">Turnkey delivery for pharmaceutical plants,
                            factories, and complex industrial facilities.
                        </p>
                        <router-link to="/contact"
                            class="text-brand text-[12.5px] font-semibold hover:underline inline-flex items-center gap-0.5">Learn More
                        <span aria-hidden="true">›</span></router-link>
                    </article>
                    <article class="lift bg-white border border-gray-100 rounded-xl p-5 shadow-sm fu d4" role="listitem">
                        <div class="svc-icon" style="background:#F5F3FF;" aria-hidden="true">
                            <svg class="w-5 h-5" style="color:#7C3AED;" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="3" />
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-[14.5px] text-dark mb-1.5">Project Management</h3>
                        <p class="text-muted text-[12.5px] leading-relaxed mb-3">End-to-end project oversight to international
                            standards — on time, on budget, exceeding expectations.
                        </p>
                        <router-link to="/contact"
                            class="text-brand text-[12.5px] font-semibold hover:underline inline-flex items-center gap-0.5">Learn More
                        <span aria-hidden="true">›</span></router-link>
                    </article>
                </div>
            </div>
        </section>
        <!-- ─────────────────────────────────────────
            FEATURED PROJECTS
            ───────────────────────────────────────── -->
        <section id="projects" class="py-8 md:py-8 bg-white" aria-labelledby="projects-heading">
            <div class="max-w-site mx-auto px-6 lg:px-10">
                <header class="mb-6">
                    <h2 id="projects-heading" class="sec-title">Featured Projects</h2>
                    <span class="sec-label">Portfolio</span>
                    <div class="flex flex-wrap gap-2 text-[12.5px] font-semibold" role="group" aria-label="Filter projects"
                        id="filterTabs">
                        <button data-f="all" class="ftab px-4 py-1.5 rounded-full"
                            :class="{ 'bg-brand text-white': activeProjectFilter === 'all', 'bg-gray-100 text-gray-600 hover:bg-gray-200': activeProjectFilter !== 'all' }"
                            @click="activeProjectFilter = 'all'">All</button>
                        <button data-f="healthcare"
                            :class="{ 'bg-brand text-white': activeProjectFilter === 'healthcare', 'bg-gray-100 text-gray-600 hover:bg-gray-200': activeProjectFilter !== 'healthcare' }"
                            @click="activeProjectFilter = 'healthcare'">Healthcare</button>
                        <button data-f="industrial"
                            :class="{ 'bg-brand text-white': activeProjectFilter === 'industrial', 'bg-gray-100 text-gray-600 hover:bg-gray-200': activeProjectFilter !== 'industrial' }"
                            @click="activeProjectFilter = 'industrial'">Industrial</button>
                        <button data-f="infrastructure"
                            :class="{ 'bg-brand text-white': activeProjectFilter === 'infrastructure', 'bg-gray-100 text-gray-600 hover:bg-gray-200': activeProjectFilter !== 'infrastructure' }"
                            @click="activeProjectFilter = 'infrastructure'">Infrastructure</button>
                    </div>
                </header>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="projGrid">
                    <router-link v-for="project in filteredFeaturedProjects" :key="project.id" :to="project.link" class="pc h-48 sm:h-52" :data-cat="project.category"
                        :aria-label="project.title + ' project details'">
                        <img :src="project.image" :alt="project.title" loading="lazy" width="600" height="400" />
                        <div class="pc-ov">
                            <h3 class="text-white font-bold text-[12.5px] mb-2">{{ project.title }}</h3>
                            <span class="inline-block text-white text-[11px] font-semibold px-3 py-1 rounded-md"
                                :style="{ background: project.buttonBg }">View Details</span>
                        </div>
                    </router-link>
                </div>
            </div>
        </section>
        <!-- ─────────────────────────────────────────
            Ongoing PROJECTS
            ───────────────────────────────────────── -->
        <section id="ongoing-projects" class="py-8 md:py-8 bg-white" aria-labelledby="ongoing-projects-heading">
            <div class="max-w-site mx-auto px-6 lg:px-10">
                <header class="mb-6">
                    <h2 id="ongoing-projects-heading" class="sec-title">Ongoing Projects</h2>
                    <span class="sec-label">Ongoing Projects</span>
                    <div class="flex flex-wrap gap-2 text-[12.5px] font-semibold" role="group" aria-label="Filter projects"
                        id="filterTabs">
                        <button data-f="all" class="ftab px-4 py-1.5 rounded-full"
                            :class="{ 'bg-brand text-white': activeOngoingProjectFilter === 'all', 'bg-gray-100 text-gray-600 hover:bg-gray-200': activeOngoingProjectFilter !== 'all' }"
                            @click="activeOngoingProjectFilter = 'all'">All</button>
                        <button data-f="healthcare"
                            :class="{ 'bg-brand text-white': activeOngoingProjectFilter === 'healthcare', 'bg-gray-100 text-gray-600 hover:bg-gray-200': activeOngoingProjectFilter !== 'healthcare' }"
                            @click="activeOngoingProjectFilter = 'healthcare'">Healthcare</button>
                        <button data-f="industrial"
                            :class="{ 'bg-brand text-white': activeOngoingProjectFilter === 'industrial', 'bg-gray-100 text-gray-600 hover:bg-gray-200': activeOngoingProjectFilter !== 'industrial' }"
                            @click="activeOngoingProjectFilter = 'industrial'">Industrial</button>
                        <button data-f="infrastructure"
                            :class="{ 'bg-brand text-white': activeOngoingProjectFilter === 'infrastructure', 'bg-gray-100 text-gray-600 hover:bg-gray-200': activeOngoingProjectFilter !== 'infrastructure' }"
                            @click="activeOngoingProjectFilter = 'infrastructure'">Infrastructure</button>
                    </div>
                </header>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="projGrid">
                    <router-link v-for="project in filteredOngoingProjects" :key="project.id" :to="project.link" class="pc h-48 sm:h-52" :data-cat="project.category"
                        :aria-label="project.title + ' project details'">
                        <img :src="project.image" :alt="project.title" loading="lazy" width="600" height="400" />
                        <div class="pc-ov">
                            <h3 class="text-white font-bold text-[12.5px] mb-2">{{ project.title }}</h3>
                            <span class="inline-block text-white text-[11px] font-semibold px-3 py-1 rounded-md"
                                :style="{ background: project.buttonBg }">View Details</span>
                        </div>
                    </router-link>
                </div>
            </div>
        </section>
        <!-- ─────────────────────────────────────────
            WHY HEMA / ABOUT
            ───────────────────────────────────────── -->
        <section id="about" class="why-bg py-8 md:py-8" aria-labelledby="about-heading">
            <div class="max-w-site mx-auto px-6 lg:px-10">
                <header class="mb-8">
                    <h2 id="about-heading" class="sec-title">Why Choose HEMA?</h2>
                    <span class="sec-label">Our Strengths</span>
                </header>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <article class="lift bg-white rounded-xl p-5 shadow-sm flex gap-4 items-start">
                        <div class="w-11 h-11 rounded-full flex items-center justify-center shrink-0"
                            style="background:linear-gradient(135deg,#BE185D,#9D174D); box-shadow:0 4px 14px rgba(190,24,93,.3);"
                            aria-hidden="true">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-[14px] text-dark mb-1">20+ Years of Experience</h3>
                            <p class="text-muted text-[12.5px] leading-relaxed">Proudly serving clients since 2000 with deep expertise
                                in healthcare and industrial projects throughout Bangladesh.
                            </p>
                        </div>
                    </article>
                    <article class="lift bg-white rounded-xl p-5 shadow-sm flex gap-4 items-start">
                        <div class="w-11 h-11 rounded-full flex items-center justify-center shrink-0"
                            style="background:linear-gradient(135deg,#BE185D,#9D174D); box-shadow:0 4px 14px rgba(190,24,93,.3);"
                            aria-hidden="true">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 2L4 5v6c0 5.25 3.5 10.15 8 11.5C16.5 21.15 20 16.25 20 11V5l-8-3z" />
                                <polyline points="9 12 11 14 15 10" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-[14px] text-dark mb-1">Quality &amp; Reliability</h3>
                            <p class="text-muted text-[12.5px] leading-relaxed">Every project executed to the highest international
                                standards, ensuring optimal facility performance for decades.
                            </p>
                        </div>
                    </article>
                    <article class="lift bg-white rounded-xl p-5 shadow-sm flex gap-4 items-start">
                        <div class="w-11 h-11 rounded-full flex items-center justify-center shrink-0"
                            style="background:linear-gradient(135deg,#BE185D,#9D174D); box-shadow:0 4px 14px rgba(190,24,93,.3);"
                            aria-hidden="true">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 00-3-3.87" />
                                <path d="M16 3.13a4 4 0 010 7.75" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-[14px] text-dark mb-1">Client-Focused Approach</h3>
                            <p class="text-muted text-[12.5px] leading-relaxed">We listen, plan, and deliver. Every decision aligns
                                with your goals and budget from project kickoff to handover.
                            </p>
                        </div>
                    </article>
                </div>
                <!-- Stats row -->
                <div
                    class="mt-7 bg-white rounded-xl border border-gray-100 shadow-sm px-6 py-5 flex flex-wrap justify-around gap-5">
                    <div class="text-center">
                        <p class="font-extrabold text-[1.8rem] leading-none" style="color:#BE185D;">20+</p>
                        <p class="text-muted text-[12px] mt-1">Years in Business</p>
                    </div>
                    <div class="stat-div hidden sm:block"></div>
                    <div class="text-center">
                        <p class="font-extrabold text-[1.8rem] leading-none" style="color:#BE185D;">200+</p>
                        <p class="text-muted text-[12px] mt-1">Projects Completed</p>
                    </div>
                    <div class="stat-div hidden sm:block"></div>
                    <div class="text-center">
                        <p class="font-extrabold text-[1.8rem] leading-none" style="color:#BE185D;">50+</p>
                        <p class="text-muted text-[12px] mt-1">Happy Clients</p>
                    </div>
                    <div class="stat-div hidden sm:block"></div>
                    <div class="text-center">
                        <p class="font-extrabold text-[1.8rem] leading-none" style="color:#BE185D;">15+</p>
                        <p class="text-muted text-[12px] mt-1">Expert Engineers</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- ─────────────────────────────────────────
            CONTACT
            ───────────────────────────────────────── -->
        <section id="contact" class="py-8 md:py-8 bg-slate-50" aria-labelledby="contact-heading">
            <div class="max-w-site mx-auto px-6 lg:px-10">
                <header class="mb-8">
                    <h2 id="contact-heading" class="sec-title">Contact Us</h2>
                    <span class="sec-label">We're here to help — any time</span>
                </header>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-7">
                    <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
                        <form class="flex flex-col gap-4" novalidate>
                            <div>
                                <label for="name" class="block text-[12.5px] font-semibold text-dark mb-1">Your Name</label>
                                <input id="name" type="text" placeholder="John Smith" autocomplete="name"
                                    class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-[13px] placeholder:text-gray-300 transition-all outline-none focus:border-brand focus:shadow-brand-outline"
                                     />
                            </div>
                            <div>
                                <label for="email" class="block text-[12.5px] font-semibold text-dark mb-1">Email Address</label>
                                <input id="email" type="email" placeholder="john@example.com" autocomplete="email"
                                    class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-[13px] placeholder:text-gray-300 transition-all outline-none focus:border-brand focus:shadow-brand-outline"
                                     />
                            </div>
                            <div>
                                <label for="message" class="block text-[12.5px] font-semibold text-dark mb-1">Message</label>
                                <textarea id="message" rows="4" placeholder="Tell us about your project…"
                                    class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-[13px] placeholder:text-gray-300 resize-none transition-all outline-none focus:border-brand focus:shadow-brand-outline"
                                    ></textarea>
                            </div>
                            <button type="submit"
                                class="w-full text-white font-semibold text-[13.5px] py-2.5 rounded-lg transition-colors bg-brand hover:bg-brand-dk">
                            Send Message
                            </button>
                        </form>
                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="rounded-xl overflow-hidden border border-gray-100 shadow-sm" style="height:220px;">
                            <iframe title="HEMA office location on Google Maps"
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3650.795!2d90.4152!3d23.7946!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjPCsDQ3JzQwLjYiTiA5MMKwMjQnNTQuNyJF!5e0!3m2!1sen!2sbd!4v1700000000000"
                                width="100%" height="220" style="border:0;display:block;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <div
                                class="flex items-center gap-3 bg-white border border-gray-100 rounded-xl px-4 py-3 flex-1 shadow-sm">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0" style="background:#FCE7F3;"
                                    aria-hidden="true">
                                    <svg class="w-4 h-4" style="color:#BE185D;" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10.5px] text-muted font-medium">Call Us</p>
                                    <p class="text-dark text-[13px] font-semibold">+880 123 456 789</p>
                                </div>
                            </div>
                            <div
                                class="flex items-center gap-3 bg-white border border-gray-100 rounded-xl px-4 py-3 flex-1 shadow-sm">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0" style="background:#FCE7F3;"
                                    aria-hidden="true">
                                    <svg class="w-4 h-4" style="color:#BE185D;" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10.5px] text-muted font-medium">Email Us</p>
                                    <p class="text-[13px] font-semibold" style="color:#BE185D;">info@hema-bd.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</template>

<script setup>
import HeroSlider from '../components/HeroSlider.vue';
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

// Project Filtering Logic
const activeProjectFilter = ref('all');
const activeOngoingProjectFilter = ref('all');

const featuredProjects = ref([
    {
        id: 1,
        title: 'Modern Hospital Installation',
        category: 'healthcare',
        image: 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=600&auto=format&fit=crop',
        link: '/contact',
        buttonBg: '#BE185D',
    },
    {
        id: 2,
        title: 'Pharmaceutical Plant',
        category: 'industrial',
        image: 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&auto=format&fit=crop',
        link: '/contact',
        buttonBg: 'rgba(255,255,255,.20)',
    },
    {
        id: 3,
        title: 'Power Plant Project',
        category: 'infrastructure',
        image: 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?w=600&auto=format&fit=crop',
        link: '/contact',
        buttonBg: 'rgba(255,255,255,.20)',
    },
    {
        id: 4,
        title: 'Industrial Pumps',
        category: 'industrial',
        image: 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=600&auto=format&fit=crop',
        link: '/contact',
        buttonBg: 'rgba(255,255,255,.20)',
    },
]);

const ongoingProjects = ref([
    {
        id: 5,
        title: 'Modern Hospital Installation',
        category: 'healthcare',
        image: 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=600&auto=format&fit=crop',
        link: '/contact',
        buttonBg: '#BE185D',
    },
    {
        id: 6,
        title: 'Pharmaceutical Plant',
        category: 'industrial',
        image: 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&auto=format&fit=crop',
        link: '/contact',
        buttonBg: 'rgba(255,255,255,.20)',
    },
    {
        id: 7,
        title: 'Power Plant Project',
        category: 'infrastructure',
        image: 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?w=600&auto=format&fit=crop',
        link: '/contact',
        buttonBg: 'rgba(255,255,255,.20)',
    },
    {
        id: 8,
        title: 'Industrial Pumps',
        category: 'industrial',
        image: 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=600&auto=format&fit=crop',
        link: '/contact',
        buttonBg: 'rgba(255,255,255,.20)',
    },
]);

const filteredFeaturedProjects = computed(() => {
    if (activeProjectFilter.value === 'all') {
        return featuredProjects.value;
    }
    return featuredProjects.value.filter(project => project.category === activeProjectFilter.value);
});

const filteredOngoingProjects = computed(() => {
    if (activeOngoingProjectFilter.value === 'all') {
        return ongoingProjects.value;
    }
    return ongoingProjects.value.filter(project => project.category === activeOngoingProjectFilter.value);
});

// Scroll Spy and Active Nav Logic
const setActive = (id) => {
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        // Check if the link's href matches the current route's hash or a specific data-section
        const linkHref = link.getAttribute('href');
        const linkSection = link.dataset.section;

        if (linkHref && linkHref.includes('#' + id)) {
            link.classList.add('active');
        } else if (linkSection === id) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
};

const spySections = ['services', 'projects', 'about', 'contact']
    .map(id => document.getElementById(id));

let spyObserver;

onMounted(() => {
    spyObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                setActive(entry.target.id);
            }
        });
    }, { rootMargin: '-40% 0px -50% 0px' });

    spySections.forEach(section => {
        if (section) spyObserver.observe(section);
    });
});

onUnmounted(() => {
    spySections.forEach(section => {
        if (section) spyObserver.unobserve(section);
    });
});
</script>

<style scoped>
/* Custom focus styles for form inputs */
.focus\:border-brand:focus {
    border-color: #BE185D;
}
.focus\:shadow-brand-outline:focus {
    box-shadow: 0 0 0 3px rgba(190,24,93,.1);
}
</style>