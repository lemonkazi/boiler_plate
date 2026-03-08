<template>
    <main class="flex-1">
        <div class="max-w-[1100px] mx-auto px-6 md:px-10 py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-24">
                <div class="space-y-12">
                    <div>
                        <h1 class="text-4xl font-bold text-[#0d121b] mb-4">Contact Us</h1>
                        <p class="text-[#4c669a] text-lg">We'd love to hear from you. Please fill out the form or
                            use our contact information below.
                        </p>
                    </div>
                    <div class="space-y-8">
                        <div class="flex items-start gap-4">
                            <div
                                class="flex-shrink-0 size-12 rounded-full flex items-center justify-center bg-brand-green/10 text-brand-green">
                                <span class="material-symbols-outlined">location_on</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-[#0d121b]">Address</h3>
                                <p class="text-[#4c669a]">House #24, Road #12, Gulshan-2, Dhaka 1212, Bangladesh</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div
                                class="flex-shrink-0 size-12 rounded-full flex items-center justify-center bg-brand-green/10 text-brand-green">
                                <span class="material-symbols-outlined">location_on</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-[#0d121b]">Phone</h3>
                                <p class="text-[#4c669a]">+880 1234-567890</p>
                                <p class="text-[#4c669a]">+880 9876-543210</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div
                                class="flex-shrink-0 size-12 rounded-full flex items-center justify-center bg-brand-green/10 text-brand-green">
                                <span class="material-symbols-outlined">location_on</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-[#0d121b]">Email</h3>
                                <p class="text-[#4c669a]">info@hema-bd.com</p>
                                <p class="text-[#4c669a]">support@hema-bd.com</p>
                            </div>
                        </div>
                    </div>
                    <div
                        class="w-full h-[300px] rounded-2xl overflow-hidden border border-[#e7ebf3] grayscale hover:grayscale-0 transition-all duration-500">
                        <img alt="Office Location Map" class="w-full h-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIJctXn0vvk60WUQ5umRzCVVqh3QQ_21baDQvGd_CcMb0xXCKYi3LhBEqPOdHXzda_o--k2hM0bsYxLHbEwB3DlR-3DKI_uklWgE6-dkk8eqoPwokWLS_AWfXaqAnf1gy8rJwAAba662geqgUPBtK6m3fdBkMTFxV0Igm45eqiG9k-LsyQeDROL4yPTMZwhsUgx8t4k2V48Ez6TBGuEJenvqVlnKI9V8QHEEPD6XlpSxxo6VQziMolC3ARAqh74jOhVt9ZNU8XEQ" />
                    </div>
                </div>
                <div class="bg-white p-8 md:p-10 rounded-3xl border border-[#e7ebf3] shadow-2xl shadow-brand-magenta/5">
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-[#0d121b]">Full Name</label>
                                <input
                                    class="w-full h-12 px-4 rounded-xl border-[#e2e8f0] focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                                    placeholder="Your Name" type="text" />
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-[#0d121b]">Phone Number</label>
                                <input
                                    class="w-full h-12 px-4 rounded-xl border-[#e2e8f0] focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                                    placeholder="Your Phone" type="tel" />
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-[#0d121b]">Email Address</label>
                            <input
                                class="w-full h-12 px-4 rounded-xl border-[#e2e8f0] focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                                placeholder="Your Email" type="email" />
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-[#0d121b]">Subject</label>
                            <input
                                class="w-full h-12 px-4 rounded-xl border-[#e2e8f0] focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                                placeholder="Inquiry Subject" type="text" />
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-[#0d121b]">Message</label>
                            <textarea
                                class="w-full p-4 rounded-xl border-[#e2e8f0] focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all resize-none"
                                placeholder="How can we help?" rows="4"></textarea>
                        </div>
                        <button
                            class="w-full bg-primary text-white font-bold py-4 rounded-xl hover:shadow-lg hover:shadow-primary/25 transition-all flex items-center justify-center gap-2"
                            type="submit">
                        Send Message
                        <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</template>

<script setup>
</script>
