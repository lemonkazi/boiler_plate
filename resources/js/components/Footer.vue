<template>
    <footer class="site-footer" role="contentinfo" aria-label="Site footer">
        <div class="footer-wave">
            <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,40 Q360,80 720,40 Q1080,0 1440,40 L1440,80 L0,80 Z" fill="#0a1628" />
            </svg>
        </div>
        <div class="max-w-site mx-auto px-6 lg:px-10 pt-8 pb-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="sm:col-span-2 lg:col-span-1">
                    <div class="flex items-baseline gap-0.5 mb-4" aria-label="HEMA">
                        <img src="/assets/hema_logo_3.png" alt="HEMA – Innovative Healthcare Projects logo" class="logo-img" width="120"
                            height="44" />
                    </div>
                    <p class="text-[13px] leading-relaxed text-gray-400 mb-6 max-w-[240px]">
                        Delivering innovative engineering solutions for healthcare and industrial sectors with 20+ years of trusted
                        excellence.
                    </p>
                    <div class="flex gap-2" aria-label="Social media links">
                        <a href="#" class="social-btn" aria-label="Facebook">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z" />
                            </svg>
                        </a>
                        <a href="#" class="social-btn" aria-label="Twitter / X">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                            </svg>
                        </a>
                        <a href="#" class="social-btn" aria-label="LinkedIn">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M6.94 5a2 2 0 11-4-.002 2 2 0 014 .002zM7 8.48H3V21h4V8.48zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68z" />
                            </svg>
                        </a>
                        <a href="#" class="social-btn" aria-label="Instagram">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <rect x="2" y="2" width="20" height="20" rx="5" />
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" />
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                            </svg>
                        </a>
                        <a href="#" class="social-btn" aria-label="YouTube">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M21.582 7.186a2.7 2.7 0 00-1.897-1.908C18.04 5 12 5 12 5s-6.04 0-7.685.278A2.7 2.7 0 002.418 7.186 28.33 28.33 0 002.1 12a28.33 28.33 0 00.318 4.814 2.7 2.7 0 001.897 1.908C5.96 19 12 19 12 19s6.04 0 7.685-.278a2.7 2.7 0 001.897-1.908A28.33 28.33 0 0021.9 12a28.33 28.33 0 00-.318-4.814zM9.75 15.02V8.98l5.72 3.02-5.72 3.02z" />
                            </svg>
                        </a>
                    </div>
                </div>
                <nav aria-label="Quick links">
                    <h3 class="footer-col-title">Quick Links</h3>
                    <ul class="flex flex-col mt-1" role="list">
                        <li><router-link to="/" class="flink">Home</router-link></li>
                        <li><router-link to="/#services" class="flink">Services</router-link></li>
                        <li><router-link to="/projects" class="flink">Projects</router-link></li>
                        <li><router-link to="/about" class="flink">About Us</router-link></li>
                        <li><router-link to="/contact" class="flink">Contact</router-link></li>
                    </ul>
                </nav>
                <nav aria-label="Our services">
                    <h3 class="footer-col-title">Our Services</h3>
                    <ul class="flex flex-col mt-1" role="list">
                        <li><router-link to="/services/hospital-engineering" class="flink">Hospital Engineering</router-link></li>
                        <li><router-link to="/services/medical-equipment" class="flink">Medical Equipment</router-link></li>
                        <li><router-link to="/services/industrial-solutions" class="flink">Industrial Solutions</router-link></li>
                        <li><router-link to="/services/project-management" class="flink">Project Management</router-link></li>
                        <li><router-link to="/services/after-sales-service" class="flink">Maintenance</router-link></li>
                    </ul>
                </nav>
                <div>
                    <h3 class="footer-col-title">Get in Touch</h3>
                    <ul class="flex flex-col gap-3 mt-1 mb-5" role="list">
                        <li class="flex items-start gap-3 text-[13px]">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#BE185D]" fill="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path
                                    d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z" />
                            </svg>
                            <span class="text-gray-300">Dhaka, Bangladesh</span>
                        </li>
                        <li class="flex items-center gap-3 text-[13px]">
                            <svg class="w-4 h-4 shrink-0 text-[#BE185D]" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="tel:+880123456789" class="text-gray-300 hover:text-white transition-colors">+680 123 456 789</a>
                        </li>
                        <li class="flex items-center gap-3 text-[13px]">
                            <svg class="w-4 h-4 shrink-0 text-[#BE185D]" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:info@hema-bd.com"
                                class="text-gray-300 hover:text-white transition-colors">info@hema-bd.com</a>
                        </li>
                    </ul>
                    <p class="text-[12.5px] text-gray-400 mb-2">Subscribe to our newsletter</p>
                    <div class="newsletter-wrap">
                        <label for="newsletter-email" class="sr-only">Email address</label>
                        <input id="newsletter-email" type="email" placeholder="Your email" autocomplete="email" />
                        <button type="button" aria-label="Subscribe to newsletter">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-white/[.07]">
            <div
                class="max-w-site mx-auto px-6 lg:px-10 py-4 flex flex-col sm:flex-row justify-between items-center gap-2 text-[12px] text-gray-500">
                <p>© 2025 HEMA. All rights reserved.</p>
                <nav aria-label="Legal links" class="flex gap-6">
                    <a href="#" class="hover:text-brand transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-brand transition-colors">Terms of Service</a>
                    <a href="#" class="hover:text-brand transition-colors">Sitemap</a>
                </nav>
            </div>
        </div>
    </footer>
</template>

<script setup>
</script>
