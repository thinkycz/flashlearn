<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';

defineProps({
    canLogin: { type: Boolean },
    canRegister: { type: Boolean },
});

const categories = [
    { name: 'Medicine', icon: 'medical_services' },
    { name: 'Languages', icon: 'language' },
    { name: 'Science', icon: 'science' },
    { name: 'History', icon: 'history_edu' },
    { name: 'Tech', icon: 'code' }
];

const popularDecks = [
    { title: 'Medical Terminology', learners: '1.2m learners', rating: '4.9', category: 'SCIENCE', icon: 'stethoscope', color: 'text-[#60A5FA]', bg: 'bg-[#1E293B]', iconBg: 'bg-[#1E293B]' },
    { title: 'JLPT N5 Japanese', learners: '850k learners', rating: '4.8', category: 'LANGUAGE', icon: 'translate', color: 'text-[#A78BFA]', bg: 'bg-[#2E2442]', border: 'border-[#4C1D95]' },
    { title: 'Organic Chemistry', learners: '450k learners', rating: '4.7', category: 'SCIENCE', icon: 'experiment', color: 'text-[#34D399]', bg: 'bg-[#1C3632]' },
    { title: 'World Capitals', learners: '200k learners', rating: '4.9', category: 'GEOGRAPHY', icon: 'public', color: 'text-[#FB923C]', bg: 'bg-[#3A2420]' }
];

const testimonials = [
    { name: 'Sarah Jenkins', role: 'Medical student', quote: "This app completely changed the way I study for medical school. The spaced repetition algorithm is far superior to anything else I've tried.", initial: 'S', color: 'bg-teal-200 text-teal-800' },
    { name: 'Mark Peterson', role: 'Bilingual Developer', quote: "I learned more Japanese vocabulary in 3 months with FlashLearn than I did in 2 years of traditional classes. Absolutely essential.", initial: 'M', color: 'bg-orange-200 text-orange-800' },
    { name: 'Elena Rodriguez', role: 'History Teacher', quote: "Creating decks is so intuitive. The interface is clean, modern, and keeps me focused on what matters: learning.", initial: 'E', color: 'bg-rose-200 text-rose-800' }
];
</script>

<template>
    <Head title="FlashLearn - Master any subject" />

    <div class="min-h-screen bg-[var(--app-bg)] font-['Lexend',sans-serif] text-white selection:bg-sky-500/30">
        <Navbar :can-login="canLogin" :can-register="canRegister" />

        <main class="pt-32 pb-20">
            <!-- Hero Section -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row items-center gap-16">
                
                <!-- Left Content -->
                <div class="lg:w-1/2 flex flex-col items-start text-left">
                    <div class="mb-8 inline-flex items-center gap-2 rounded-full bg-primary/20 px-4 py-1.5 text-primary">
                        <span class="material-symbols-outlined text-sm">auto_awesome</span>
                        New! AI DECK GENERATOR
                    </div>

                    <h1 class="text-5xl sm:text-6xl font-extrabold tracking-tight leading-[1.1] mb-6">
                        Learn <br class="hidden sm:block" />
                        anything with <br />
                        <span class="bg-gradient-to-r from-[#61c8ff] to-[#0da6f2] bg-clip-text text-transparent">flashcards</span>
                    </h1>

                    <p class="mb-10 max-w-lg text-lg font-medium leading-relaxed app-muted">
                        Join a community of 5 million learners sharing over 1 million decks. Master any subject with active recall and spaced repetition.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto">
                        <Link :href="route('register')" class="app-button-primary inline-flex w-full justify-center gap-2 px-8 py-4 text-center text-lg sm:w-auto">
                            Start Learning Now
                            <span class="material-symbols-outlined text-xl">arrow_forward</span>
                        </Link>
                        <Link :href="route('public.decks.index')" class="app-button-secondary w-full px-8 py-4 text-center text-lg sm:w-auto">
                            Browse Decks
                        </Link>
                    </div>
                    
                    <div class="mt-8 flex items-center gap-4">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full border-2 border-[#111827] bg-[#2DD4BF] flex items-center justify-center font-bold text-teal-900 text-sm">A</div>
                            <div class="w-10 h-10 rounded-full border-2 border-[#111827] bg-[#818CF8] flex items-center justify-center font-bold text-indigo-900 text-sm">M</div>
                            <div class="w-10 h-10 rounded-full border-2 border-[#111827] bg-[#F472B6] flex items-center justify-center font-bold text-pink-900 text-sm">C</div>
                            <div class="w-10 h-10 rounded-full border-2 border-[#111827] bg-[#34D399] flex items-center justify-center font-bold text-emerald-900 text-sm">D</div>
                        </div>
                        <div class="text-sm font-medium">
                            <div class="flex items-center text-yellow-400 mb-0.5">
                                <svg v-for="i in 5" :key="i" class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                <span class="text-white ml-2">4.9/5</span>
                            </div>
                            <span class="app-muted">from 10k+ reviews</span>
                        </div>
                    </div>
                </div>

                <!-- Right Content (Visual) -->
                <div class="lg:w-1/2 w-full max-w-lg mx-auto lg:max-w-none relative mt-10 lg:mt-0">
                    <div class="relative flex w-full aspect-square items-center justify-center overflow-hidden rounded-[2.5rem] border border-[var(--app-border)] bg-[linear-gradient(180deg,#16272f_0%,#101c22_100%)] md:aspect-video lg:aspect-square xl:aspect-video">
                        
                        <!-- The Flashcard -->
                        <div class="relative z-10 flex h-[380px] w-[300px] rotate-6 transform flex-col items-center justify-center rounded-[2rem] bg-gradient-to-br from-[#1bb7ff] to-[#0c8ddd] p-8 shadow-2xl transition duration-500 hover:rotate-2 sm:h-[420px] sm:w-[340px]">
                            
                            <div class="w-16 h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center mb-6">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                            </div>
                            
                            <h3 class="text-3xl font-extrabold text-white text-center mb-4">Neuroplasticity</h3>
                            <p class="text-blue-50 text-center font-medium leading-relaxed">
                                The ability of the brain to form and reorganize synaptic connections.
                            </p>
                            
                            <div class="absolute bottom-8 left-0 w-full text-center tracking-[0.2em] font-bold text-xs text-white/70 uppercase">
                                Tap to flip
                            </div>
                        </div>

                        <!-- Badge Overlay -->
                        <div class="absolute bottom-12 right-6 z-20 flex animate-bounce items-center gap-3 rounded-2xl border border-[var(--app-border)] bg-[var(--app-surface)] px-4 py-3 shadow-xl sm:right-12">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-white">Mastered!</div>
                                <div class="text-xs text-gray-400">Just now</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Categories -->
            <div class="mt-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap justify-center gap-4">
                    <Link :href="route('public.decks.index', { category: cat.name })" v-for="cat in categories" :key="cat.name" class="flex items-center gap-2 rounded-full border border-slate-700 bg-slate-800 px-6 py-3 text-sm font-bold text-slate-200 transition-all hover:border-primary/50 hover:text-primary">
                        <span class="material-symbols-outlined text-[20px]">{{ cat.icon }}</span>
                        {{ cat.name }}
                    </Link>
                </div>
            </div>

            <!-- How it works -->
            <div id="features" class="mt-32 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center border-t border-gray-800/50 pt-24">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-6 tracking-tight">How it works</h2>
                <p class="text-gray-400 max-w-2xl mx-auto text-lg mb-20 font-medium">Mastering new topics is easier than ever with our proven 3-step process powered by cognitive science.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 max-w-5xl mx-auto">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-[#1E3A8A]/30 text-blue-500 rounded-2xl flex items-center justify-center mb-8 border border-[#1E3A8A]">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Pick or Create a Deck</h3>
                        <p class="text-gray-400 font-medium leading-relaxed">Choose from millions of pre-made cards or easily build your own custom study sets from scratch.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-[#5B21B6]/30 text-purple-400 rounded-2xl flex items-center justify-center mb-8 border border-[#5B21B6]">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Smart Repetition</h3>
                        <p class="text-gray-400 font-medium leading-relaxed">Our algorithm schedules reviews at the optimal time to ensure information sticks in your long-term memory.</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-[#065F46]/30 text-emerald-400 rounded-2xl flex items-center justify-center mb-8 border border-[#065F46]">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Track Your Mastery</h3>
                        <p class="text-gray-400 font-medium leading-relaxed">Visualize your progress with detailed analytics, daily streaks, and heatmaps of your learning journey.</p>
                    </div>
                </div>
            </div>

            <!-- Popular Decks -->
            <div class="mt-32 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-t border-gray-800/50 pt-24">
                <div class="flex flex-col sm:flex-row justify-between items-end mb-12 gap-6">
                    <div>
                        <h2 class="text-3xl md:text-4xl font-extrabold mb-3 tracking-tight">Popular Decks</h2>
                        <p class="text-gray-400 text-lg font-medium">Top-rated resources from our global community.</p>
                    </div>
                    <Link :href="route('public.decks.index')" class="text-blue-400 hover:text-blue-300 font-bold flex items-center gap-1 group">
                        View All
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </Link>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Cards -->
                    <div v-for="deck in popularDecks" :key="deck.title" class="group flex flex-col justify-between p-6 rounded-[2rem] border transition duration-300 hover:-translate-y-1 block h-full min-h-[220px]" :class="[deck.bg, deck.border || 'border-transparent']">
                        <div class="flex justify-center flex-1 items-center pb-6">
                            <span class="material-symbols-outlined text-6xl opacity-90 transition-transform duration-300 group-hover:scale-110" :class="deck.color">{{ deck.icon }}</span>
                        </div>
                        <div class="border-t border-white/10 pt-4 mt-auto">
                            <h3 class="font-extrabold text-white text-lg truncate">{{ deck.title }}</h3>
                            <p class="text-sm font-medium text-gray-400 mt-1">{{ deck.learners }}</p>
                            
                            <div class="mt-4 flex items-center justify-between">
                                <div class="flex items-center text-yellow-400 text-sm font-bold bg-yellow-400/10 px-2 py-1 rounded-md">
                                    <span class="material-symbols-outlined mr-1 text-sm [font-variation-settings:'FILL'_1]">star</span>
                                    {{ deck.rating }}
                                </div>
                                <span class="text-[10px] font-black uppercase tracking-widest text-gray-500">{{ deck.category }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonials -->
            <div class="mt-32 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center border-t border-gray-800/50 pt-24">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-16 tracking-tight">Loved by learners everywhere</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                    <div v-for="t in testimonials" :key="t.name" class="bg-[#1F2937] p-8 rounded-3xl border border-gray-800 flex flex-col h-full relative">
                        <div class="flex text-yellow-400 mb-6">
                            <svg v-for="i in 5" :key="i" class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        </div>
                        <p class="text-gray-300 font-medium italic mb-8 leading-relaxed flex-grow text-lg">"{{ t.quote }}"</p>
                        <div class="flex items-center gap-4 mt-auto">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg" :class="t.color">{{ t.initial }}</div>
                            <div>
                                <h4 class="font-extrabold text-white">{{ t.name }}</h4>
                                <p class="text-sm font-medium text-gray-500">{{ t.role }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="mt-32 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-gradient-to-tr from-[#38BDF8] to-[#818CF8] rounded-[3rem] p-10 md:p-16 text-center shadow-2xl relative overflow-hidden">
                    <div class="relative z-10">
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6">Ready to master your next subject?</h2>
                        <p class="text-xl text-white/90 font-medium mb-12 max-w-2xl mx-auto">Join millions of learners today. Start for free, upgrade anytime for advanced AI features.</p>

                        <div class="flex flex-col sm:flex-row justify-center gap-4">
                            <Link :href="route('register')" class="px-8 py-4 bg-white text-indigo-600 font-bold rounded-full shadow-lg hover:shadow-xl hover:-translate-y-1 transition text-lg">
                                Get Started Free
                            </Link>
                            <Link :href="route('public.decks.index')" class="px-8 py-4 bg-transparent border-2 border-white/30 hover:border-white text-white font-bold rounded-full transition text-lg">
                                Browse Decks
                            </Link>
                        </div>
                    </div>
                    
                    <!-- Decorative background patterns -->
                    <div class="absolute -top-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-[#38BDF8]/30 rounded-full blur-3xl pointer-events-none"></div>
                </div>
            </div>
        </main>

        <Footer />
    </div>
</template>

<style>
html {
    scroll-behavior: smooth;
}
</style>
