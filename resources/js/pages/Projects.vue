<template>
    <main class="min-h-screen">
        <!-- Hero Section -->
        <section class="bg-white dark:bg-slate-900 pt-16 pb-12 border-b border-slate-200 dark:border-slate-800">
            <div class="max-w-[1100px] mx-auto px-6 lg:px-10 text-center">
                <span
                    class="inline-block py-1 px-3 mb-4 text-xs font-bold tracking-widest text-primary uppercase bg-primary/10 rounded-full">Our
                Showcase</span>
                <h2 class="text-4xl md:text-6xl font-black text-slate-900 dark:text-white mb-6 tracking-tight">
                    Engineering Excellence
                </h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    Explore our portfolio of cutting-edge healthcare infrastructure projects across Bangladesh, setting
                    new standards in medical facility design.
                </p>
            </div>
        </section>

        <!-- Filter Bar -->
        <section
            class="sticky top-[64px] z-40 bg-white dark:bg-slate-900 shadow-sm border-b border-slate-200 dark:border-slate-800">
            <div class="max-w-[1100px] mx-auto px-6 lg:px-10 py-6">
                <div class="flex flex-wrap items-center justify-center gap-2 md:gap-4">
                    <button
                        v-for="cat in categories"
                        :key="cat.id"
                        @click="activeFilter = cat.id"
                        :class="[
                            'px-6 py-2 rounded-full text-sm transition-all',
                            activeFilter === cat.id
                                ? 'bg-primary text-white font-bold shadow-lg shadow-primary/20'
                                : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-primary hover:text-primary text-slate-600 dark:text-slate-300 font-semibold'
                        ]"
                    >
                        {{ cat.name }}
                    </button>
                </div>
            </div>
        </section>

        <!-- Project Grid -->
        <section class="max-w-[1100px] mx-auto px-6 lg:px-10 py-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <TransitionGroup name="list">
                    <div
                        v-for="project in filteredProjects"
                        :key="project.id"
                        class="group relative overflow-hidden rounded-xl bg-slate-900 aspect-[4/5] cursor-pointer"
                        @click="viewProject(project)"
                    >
                        <img :alt="project.title"
                            class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-110 opacity-90 group-hover:opacity-60"
                            :src="project.image" />
                        <div
                            class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 backdrop-blur-sm bg-black/40">
                            <h3 class="text-2xl font-bold text-white mb-4">{{ project.title }}</h3>
                            <p class="text-white/80 text-sm mb-6">{{ project.location }}</p>
                            <button
                                class="px-6 py-2 bg-white text-primary font-bold rounded-full text-sm hover:bg-slate-100 transition-colors">
                                View Project
                            </button>
                        </div>
                    </div>
                </TransitionGroup>
            </div>

            <!-- Empty State -->
            <div v-if="filteredProjects.length === 0" class="text-center py-20">
                <p class="text-gray-500">No projects found in this category.</p>
            </div>

            <!-- Load More Button -->
            <div v-if="filteredProjects.length > 0" class="flex justify-center mt-16">
                <button
                    class="flex items-center gap-2 px-8 py-3 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-900 dark:text-white text-base font-bold rounded-lg transition-all">
                    Load More Projects <span class="material-symbols-outlined text-[20px]">expand_more</span>
                </button>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="bg-primary text-white py-16">
            <div class="max-w-[1100px] mx-auto px-6 lg:px-10">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div>
                        <p class="text-4xl font-black mb-1">150+</p>
                        <p class="text-white/80 text-sm font-medium uppercase tracking-wider">Projects Completed</p>
                    </div>
                    <div>
                        <p class="text-4xl font-black mb-1">45+</p>
                        <p class="text-white/80 text-sm font-medium uppercase tracking-wider">Hospital Partners</p>
                    </div>
                    <div>
                        <p class="text-4xl font-black mb-1">12</p>
                        <p class="text-white/80 text-sm font-medium uppercase tracking-wider">Cities Served</p>
                    </div>
                    <div>
                        <p class="text-4xl font-black mb-1">28+</p>
                        <p class="text-white/80 text-sm font-medium uppercase tracking-wider">Years Experience</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-background-light dark:bg-background-dark">
            <div class="max-w-3xl mx-auto px-6 text-center">
                <h2 class="text-3xl font-black text-slate-900 dark:text-white mb-6">Ready to start your next healthcare infrastructure project?</h2>
                <p class="text-slate-600 dark:text-slate-400 mb-10 text-lg leading-relaxed">
                    Our team of consultants and engineers are ready to bring world-class medical standards to your facility.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button class="px-8 py-4 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/30 hover:-translate-y-1 transition-all">
                        Get Free Consultation
                    </button>
                    <button class="px-8 py-4 bg-white dark:bg-slate-800 text-slate-900 dark:text-white border border-slate-200 dark:border-slate-700 font-bold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all">
                        Download Portfolio PDF
                    </button>
                </div>
            </div>
        </section>
    </main>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();

const activeFilter = ref('all');

const categories = [
    { id: 'all', name: 'All Projects' },
    { id: 'icu', name: 'ICU & Critical Care' },
    { id: 'construction', name: 'Hospital Construction' },
    { id: 'medical', name: 'Medical Equipment' },
    { id: 'consultancy', name: 'Consultancy' },
];

const projects = ref([
    {
        id: 1,
        title: 'City Medical Center',
        location: 'Dhaka, Bangladesh',
        category: 'construction',
        image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCpyvmlMQ03v_8QEJg88orxO0JTgNlm8cVoI8Gxhw4Z3klJwkiG5POIYqTkY0jDoo0syL61oo9HVsXKgKU6l2OuyTzgQqhvr8CQSgqq-v6ItVo_F-66f_NoU2d_kZ2n5aKWvFMCloi9jCRO7S2Ii604jdhgxgmQG5RXFUbmaY83gGiFhdWB-NqwNbb31821MVQ5MIZur3zsfaY5sjdwsM6S3ReWmMyM4cjsg6wfd7tV8Hc9Fz4Wo6v0YQndx84-8p8eWWCaXY1hwA',
    },
    {
        id: 2,
        title: 'Dhaka Central ICU Upgrade',
        location: 'Dhaka, Bangladesh',
        category: 'icu',
        image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDfrnjLdHmTljFV2BzWIulq0prqjLaTTkwbh6fQzD5ycPM60sFhKcL9gBjSlM0628IVa7HGzolhHYUxp-6nKnpAEtqEQOKAPNw9-8eGxivTF0cdkjP_c1q8M24lOnmGRuKRDcLV0U8E5X19Bz-7YwNM99abI_hbs7qraar5IJkdnrjd0_ei5FqNYY-h90oY41dxygiZRwWlbsW8zlgxmhP6cPMCuRw-zBW7AGdpdSyHzbUG0VRlGxHrNNnSkmwFKqEjpxwTp76rng',
    },
    {
        id: 3,
        title: 'Green Life Hospital',
        location: 'Dhanmondi, Dhaka',
        category: 'construction',
        image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAy_unyYpHhi7wExdsBgBQ1b3oIAvNWMzTn5czbIsvFApGDztlB03-LsaIhKz6OX7qBausUmSDNrfOh3Yl9wNd3HtFYg-hNvJJS853hM0HFsHDqIRJak3budI5rIANECioUyTqiop2auiJEvNpbnAX26iCtS5SH8PtPV4NHyx3AURG7xATuM1w1ii3-W4GM2j-VhBmtHnwuJ9tLvzGTaUNTMYgC9lVfoHlKP2404zsJ5K6zejBOyEHOrzzD_WzdHPOb7iOa1qS4fw',
    },
    {
        id: 4,
        title: 'United Hospital Expansion',
        location: 'Gulshan, Dhaka',
        category: 'consultancy',
        image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuB7ZH_2Or3AhJhH6htuZNU7BSiR363_2chZee4elbPiEsHRI72ksGCVpTzuP-TZu6dQ5V2fXySZaFs-kP-Tp1KJ9R4rP5V8a79rIQFJmXaFrbMRdrMXMW68NcOXDns3erqLjCJEvLb2hjpnNQ6i2L3tRp4o-Hh9WhCVVDGhbjCt-BvhFadx6AH8tjjTZoHtDo2a8m5JIy3ODccdqu4vnrMoUIpIInXO8Ir-_NHrbuG58wA_PzpYZtVDOIg5pPnAtwxqlW2GzXAS0w',
    },
    {
        id: 5,
        title: 'Evercare Lab Setup',
        location: 'Chattogram, Bangladesh',
        category: 'medical',
        image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuD_xj4shP38Zn5x-aHuUKB2LNLGSJyxSJviHXcqyih58jTtQnXJU7w5JYtDdL22XEZ1KrIK6O8bohE2H1GPu0x4zDdAfSUXNlEsI5Z3sEmVuR4Vjp_3b1qPZUhalDwDW0Tl7d8IKyRJqxYYoagisSRkyRjW3_13_OxGXJT5yQ_RGOlA-NQ4pgBGsgmyL8uLNwu3O97L2hHbUj7wcVxzjRMkCKWb_NAbjQxOPXsOsnzsqqGMEYs5FTla0DMDCsrpgD3il4CJ9cGrzA',
    },
    {
        id: 6,
        title: 'Square Hospital Renovation',
        location: 'Panthapath, Dhaka',
        category: 'icu',
        image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuA2J0lPADb_RtgRDxzLWXEWduUUdpxwTJHd7mdc_RbuCWA0apsHQbad5LvYf7P0wr4KoD1-K4rNc6ocjCAis7UoBs6BPTIS6fC-xmefU5gdUsn_YjRzQ-y7OI3gKLMF9KLC36yOABmkaN5ep3f4MW1JEWjNjQJQmwRmQYakYpkk_bpvoAcy_T4bZRDHaAdPrBwwTa93-yVmHsCu9HHvbuFw7LJggFPSSPWchKvZTfLsl1Ynkp-rAEVEKkabSXIWh4N7Rgk_SD4MhA',
    },
]);

const filteredProjects = computed(() => {
    if (activeFilter.value === 'all') return projects.value;
    return projects.value.filter(p => p.category === activeFilter.value);
});

const viewProject = (project) => {
    // Navigate to a project detail page or service page as a placeholder
    router.push('/services/design-engineering');
};

onMounted(() => {
    window.scrollTo(0, 0);
});
</script>

<style scoped>
.list-enter-active,
.list-leave-active {
  transition: all 0.5s ease;
}
.list-enter-from,
.list-leave-to {
  opacity: 0;
  transform: scale(0.9);
}
</style>
