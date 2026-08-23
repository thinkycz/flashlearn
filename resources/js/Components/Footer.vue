<script setup>
import { Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const year = new Date().getFullYear();
</script>

<template>
    <footer class="border-t border-[var(--app-border)] bg-[#0a151b]">
        <div class="app-container flex flex-col gap-8 py-10 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <Link :href="route('home')" class="inline-flex items-center gap-2.5 rounded-lg" aria-label="FlashLearn home">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5 p-0.5 ring-1 ring-white/10">
                        <ApplicationLogo class="h-full w-full" />
                    </span>
                    <span class="text-lg font-extrabold tracking-tight text-white">FlashLearn</span>
                </Link>
                <p class="mt-3 max-w-md text-sm leading-6 text-[var(--app-text-muted)]">
                    Create flashcard decks, review what is due, and keep learning at a steady pace.
                </p>
            </div>

            <nav aria-label="Footer navigation" class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-semibold text-[var(--app-text-muted)]">
                <Link :href="route('public.decks.index')" class="transition hover:text-white">Browse decks</Link>
                <Link :href="$page.props.auth?.user ? route('dashboard') : route('login')" class="transition hover:text-white">
                    {{ $page.props.auth?.user ? 'Dashboard' : 'Log in' }}
                </Link>
                <Link v-if="!$page.props.auth?.user" :href="route('register')" class="transition hover:text-white">Create account</Link>
            </nav>
        </div>

        <div class="border-t border-[var(--app-border)]">
            <div class="app-container py-5 text-xs text-[var(--app-text-soft)]">
                © {{ year }} FlashLearn
            </div>
        </div>
    </footer>
</template>
