<template>
    <section aria-label="Featured highlights slider" class="slider-wrap" id="heroSlider"
        @mouseenter="stopAutoplay" @mouseleave="startAutoplay"
        @touchstart="handleTouchStart" @touchend="handleTouchEnd"
        tabindex="0" @keydown="handleKeyDown"
    >
        <article
            v-for="(slide, index) in slides"
            :key="index"
            class="slide"
            :class="{ 'active': currentSlideIndex === index }"
            :aria-hidden="currentSlideIndex !== index"
        >
            <div class="slide-bg-layer" role="img" :aria-label="slide.alt" :style="{ backgroundImage: slide.bgImage }"></div>
            <div class="slide-overlay" :style="{ background: slide.overlayGradient }"></div>
            <div class="slide-content">
                <div class="slide-inner">
                    <span class="sl-tag inline-block bg-white/14 border border-white/22 text-white/88 text-[10.5px] font-bold tracking-widest uppercase px-3 py-1 rounded-full mb-4 backdrop-blur-sm text-white">
                        {{ slide.tag }}
                    </span>
                    <h1 class="sl-title text-white font-extrabold text-[1.9rem] sm:text-[2.4rem] md:text-[2.7rem] leading-[1.15] tracking-tight mb-3">
                        <span v-html="slide.title"></span>
                    </h1>
                    <p class="sl-sub text-white/80 text-[14.5px] leading-relaxed mb-7 max-w-md">
                        {{ slide.subtitle }}
                    </p>
                    <div class="sl-btns flex flex-wrap gap-3">
                        <router-link :to="slide.button1Link" class="btn-brand">
                            {{ slide.button1Text }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </router-link>
                        <router-link :to="slide.button2Link" class="btn-ghost">{{ slide.button2Text }}</router-link>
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

        <!-- Arrows -->
        <button class="sl-arrow prev" aria-label="Previous slide" @click="prevSlide">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
        <button class="sl-arrow next" aria-label="Next slide" @click="nextSlide">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Dots -->
        <div class="sl-dots" role="tablist" aria-label="Slide indicators">
            <button
                v-for="(slide, index) in slides"
                :key="index"
                class="sdot"
                :class="{ 'active': currentSlideIndex === index }"
                role="tab"
                :aria-selected="currentSlideIndex === index"
                :aria-label="'Slide ' + (index + 1)"
                @click="goTo(index)"
            ></button>
        </div>
    </section>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const currentSlideIndex = ref(0);
const autoplayTimer = ref(null);
const INTERVAL = 5500; // 5.5 seconds

const slides = [
    {
        tag: 'Est. 2000 · Dhaka, Bangladesh',
        title: 'Innovative Solutions<br />for Healthcare &amp; Industry',
        subtitle: 'Delivering excellence in hospital engineering, medical equipment, and industrial project management across Bangladesh.',
        button1Text: 'Explore Services',
        button1Link: '/#services',
        button2Text: 'View Projects',
        button2Link: '/projects',
        alt: 'Modern hospital operating room',
        bgImage: `linear-gradient(155deg,rgba(8,18,50,.82) 0%,rgba(190,24,93,.4) 100%), url('https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=1600&auto=format&fit=crop')`,
        overlayGradient: `linear-gradient(90deg,rgba(5,10,30,.5) 38%,transparent 100%)`,
    },
    {
        tag: 'Industrial Excellence',
        title: 'Pharmaceutical &amp;<br />Industrial Plants',
        subtitle: 'Turnkey construction and commissioning of GMP-compliant pharmaceutical manufacturing facilities.',
        button1Text: 'View Projects',
        button1Link: '/projects',
        button2Text: 'Get a Quote',
        button2Link: '/contact',
        alt: 'Pharmaceutical manufacturing plant',
        bgImage: `linear-gradient(155deg,rgba(5,22,15,.80) 0%,rgba(21,128,61,.38) 100%), url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1600&auto=format&fit=crop')`,
        overlayGradient: `linear-gradient(90deg,rgba(5,22,15,.48) 35%,transparent 100%)`,
    },
    {
        tag: 'Power &amp; Infrastructure',
        title: 'Power Plants &amp;<br />Critical Infrastructure',
        subtitle: 'Engineering, procurement, and construction services for power generation and large-scale infrastructure projects.',
        button1Text: 'About HEMA',
        button1Link: '/about',
        button2Text: 'Contact Us',
        button2Link: '/contact',
        alt: 'Power plant infrastructure at sunset',
        bgImage: `linear-gradient(155deg,rgba(8,18,50,.84) 0%,rgba(120,80,10,.38) 100%), url('https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?w=1600&auto=format&fit=crop')`,
        overlayGradient: `linear-gradient(90deg,rgba(8,18,50,.52) 38%,transparent 100%)`,
    },
];

const goTo = (index) => {
    const newIndex = (index + slides.length) % slides.length;
    currentSlideIndex.value = newIndex;
    startAutoplay(); // Reset autoplay timer on manual navigation
};

const nextSlide = () => {
    goTo(currentSlideIndex.value + 1);
};

const prevSlide = () => {
    goTo(currentSlideIndex.value - 1);
};

const startAutoplay = () => {
    stopAutoplay(); // Clear any existing timer
    autoplayTimer.value = setInterval(() => {
        nextSlide();
    }, INTERVAL);
};

const stopAutoplay = () => {
    if (autoplayTimer.value) {
        clearInterval(autoplayTimer.value);
        autoplayTimer.value = null;
    }
};

// Touch/Swipe support
let startX = 0;
const handleTouchStart = (e) => {
    startX = e.touches[0].clientX;
    stopAutoplay();
};

const handleTouchEnd = (e) => {
    const diff = e.changedTouches[0].clientX - startX;
    if (Math.abs(diff) > 50) { // Threshold for a swipe
        if (diff < 0) {
            nextSlide();
        } else {
            prevSlide();
        }
    }
    startAutoplay();
};

// Keyboard Accessibility
const handleKeyDown = (e) => {
    if (e.key === 'ArrowLeft') {
        prevSlide();
    } else if (e.key === 'ArrowRight') {
        nextSlide();
    }
};

onMounted(() => {
    startAutoplay();
});

onUnmounted(() => {
    stopAutoplay();
});
</script>

<style scoped>
/* Component-specific styles can go here if needed, but most should be global via style.css */
</style>
