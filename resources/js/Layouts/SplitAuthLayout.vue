<script setup>
import { Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Navbar from '@/Components/Navbar.vue';

defineProps({
    title: {
        type: String,
        default: '',
    },
    subtitle: {
        type: String,
        default: '',
    },
    activeTab: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <div class="app-shell flex min-h-screen flex-col">
        <Navbar :can-login="false" :can-register="false" />

        <main class="flex min-h-screen flex-1 items-center justify-center px-4 pb-10 pt-24 sm:px-6">
            <div class="w-full max-w-md">
                <div class="app-surface px-6 py-7 sm:px-8 sm:py-8">
                    <div class="mb-7 flex justify-center">
                        <Link :href="route('home')" class="inline-flex items-center gap-3 rounded-lg" aria-label="FlashLearn home">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/5 p-0.5 ring-1 ring-white/10">
                                <ApplicationLogo class="h-full w-full" />
                            </span>
                            <span class="text-xl font-extrabold tracking-tight text-white">FlashLearn</span>
                        </Link>
                    </div>

                    <div v-if="title" class="mb-7 text-center">
                        <h1 class="text-2xl font-extrabold tracking-tight text-white">{{ title }}</h1>
                        <p v-if="subtitle" class="mt-2 text-sm leading-6 text-[var(--app-text-muted)]">{{ subtitle }}</p>
                    </div>

                    <nav v-if="activeTab" aria-label="Account access" class="mb-7 grid grid-cols-2 rounded-lg bg-black/20 p-1">
                        <Link
                            :href="route('login')"
                            class="rounded-md px-3 py-2 text-center text-sm font-bold transition"
                            :class="activeTab === 'login' ? 'bg-[var(--app-surface-strong)] text-white shadow' : 'text-[var(--app-text-muted)] hover:text-white'"
                            :aria-current="activeTab === 'login' ? 'page' : undefined"
                        >
                            Log in
                        </Link>
                        <Link
                            :href="route('register')"
                            class="rounded-md px-3 py-2 text-center text-sm font-bold transition"
                            :class="activeTab === 'register' ? 'bg-[var(--app-surface-strong)] text-white shadow' : 'text-[var(--app-text-muted)] hover:text-white'"
                            :aria-current="activeTab === 'register' ? 'page' : undefined"
                        >
                            Create account
                        </Link>
                    </nav>

                    <slot />
                </div>
            </div>
        </main>
    </div>
</template>
