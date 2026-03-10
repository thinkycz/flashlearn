<script setup>
import { Link } from '@inertiajs/vue3';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

defineProps({
    title: String,
    subtitle: String,
    activeTab: String,
});
</script>

<template>
    <div class="min-h-screen bg-[#101c22] text-white font-sans flex flex-col justify-between selection:bg-sky-500/30">
        <Navbar />

        <main class="flex-1 flex items-center justify-center p-4 sm:p-6 pb-12 lg:pb-16 pt-28 lg:pt-36">
            <div class="w-full max-w-[1080px] overflow-hidden rounded-[32px] border border-[var(--app-border)] bg-[var(--app-surface)] shadow-2xl">
                <div class="grid min-h-[620px] md:grid-cols-2">
                    <div class="relative hidden overflow-hidden bg-[linear-gradient(160deg,#0da6f2_0%,#0b8ecf_38%,#13232c_100%)] p-12 text-white md:flex md:flex-col md:justify-center">
                        <div class="absolute inset-0 app-grid-bg opacity-20"></div>
                        <div class="absolute inset-0 app-hero-glow"></div>
                        <div class="relative z-10">
                            <div class="mb-8 inline-flex items-center gap-4 rounded-[26px] border border-white/15 bg-white/10 px-5 py-4 backdrop-blur">
                                <div class="flex h-14 w-14 items-center justify-center rounded-3xl bg-[#07161d]/30 p-1 ring-1 ring-white/10">
                                    <ApplicationLogo class="h-full w-full" />
                                </div>
                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.26em] text-white/80">FlashLearn</p>
                                    <p class="mt-1 text-sm font-medium text-white/80">Focused recall, built around every card.</p>
                                </div>
                            </div>
                            <div class="mb-8 overflow-hidden rounded-3xl shadow-2xl shadow-slate-950/30">
                                <img
                                    class="h-64 w-full object-cover"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDV_2GBqQ_YugU_jOXhawHKO0LnHY8hd47bLEHQspUCCDnYAx9WfS4AyvRqmczNsqPvZaIefhCC_4ETNBXPOvMREqToEHnyeqdl73S8F1OG27-Tdn4xpsV0G-09BTUY-nP782p43TeCVZciRBEI7iXWczM6O-4wdCC0ItCNtfAE35619FEZLhcFcDXmouHj_yyhD0gmvwlXkK-BncRtnJ78b9j9gvUTZIadAxZJsQs-9wHQdwTuikppuq1V3EGjSBBaPBUibycgv6bn"
                                    alt="Learning illustration"
                                />
                            </div>
                            <p class="app-section-kicker">Unified product system</p>
                            <h2 class="mt-3 text-3xl font-extrabold tracking-tight">{{ title === 'Create an account' ? 'Join the next wave of learners' : 'Accelerate Your Future' }}</h2>
                            <p class="mt-4 rounded-2xl bg-white/10 p-4 text-sm leading-7 text-white/90 backdrop-blur">
                                Learn anything with one coherent FlashLearn experience, from onboarding through daily review.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col justify-center bg-[#13232c] p-10 lg:p-14">
                        <div class="mb-10">
                            <h1 class="text-[30px] font-extrabold tracking-tight text-white mb-2">{{ title }}</h1>
                            <p class="text-[var(--app-text-muted)] text-[15px] font-medium">{{ subtitle }}</p>
                        </div>

                        <div v-if="activeTab" class="mb-10 flex border-b border-[var(--app-border)]">
                        <Link 
                            :href="route('login')" 
                            class="relative flex-1 pb-4 text-center text-sm font-bold transition"
                            :class="activeTab === 'login' ? 'text-[#0da6f2]' : 'text-slate-500 hover:text-slate-200'"
                        >
                            Login
                            <div v-if="activeTab === 'login'" class="absolute bottom-[-1px] left-0 w-full h-[2px] bg-[#0da6f2]"></div>
                        </Link>
                        <Link 
                            :href="route('register')" 
                            class="relative flex-1 pb-4 text-center text-sm font-bold transition"
                            :class="activeTab === 'register' ? 'text-white' : 'text-slate-500 hover:text-slate-200'"
                        >
                            Register
                            <div v-if="activeTab === 'register'" class="absolute bottom-[-1px] left-0 w-full h-[2px] bg-white"></div>
                        </Link>
                        </div>

                        <slot />
                    </div>
                </div>
            </div>
        </main>

        <Footer />
    </div>
</template>
