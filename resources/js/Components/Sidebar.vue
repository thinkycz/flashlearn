<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const page = usePage();

// Calculate active state strictly or loosely based on current URL path
const isActive = (path) => {
    return page.url.startsWith(path);
};
</script>

<template>
    <aside class="hidden w-72 flex-col gap-8 pt-2 lg:flex">
        <Link :href="route('home')" class="flex items-center gap-3 rounded-[28px] border border-[var(--app-border)] bg-[var(--app-surface)] px-4 py-4">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 p-1 ring-1 ring-white/10">
                <ApplicationLogo class="h-full w-full" />
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-[var(--app-secondary)]">FlashLearn</p>
                <p class="mt-1 text-sm font-medium text-[var(--app-text-muted)]">Study with a cleaner system.</p>
            </div>
        </Link>

        <div>
            <p class="px-4 text-xs font-bold uppercase tracking-[0.2em] text-[var(--app-text-muted)]">Main menu</p>
            <nav class="mt-4 space-y-2 rounded-[28px] border border-[var(--app-border)] bg-[var(--app-surface)] p-3">
                <Link :href="route('dashboard')" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition" :class="isActive('/dashboard') ? 'bg-[#0da6f2] text-white shadow-lg shadow-sky-500/20' : 'text-slate-300 hover:bg-[var(--app-surface-soft)] hover:text-white'">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/></svg>
                    Dashboard
                </Link>
                <Link :href="route('decks.index')" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition" :class="isActive('/decks') ? 'bg-[#0da6f2] text-white shadow-lg shadow-sky-500/20' : 'text-slate-300 hover:bg-[var(--app-surface-soft)] hover:text-white'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    My Decks
                </Link>
                <Link :href="route('public.decks.index')" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition" :class="isActive('/community') ? 'bg-[#0da6f2] text-white shadow-lg shadow-sky-500/20' : 'text-slate-300 hover:bg-[var(--app-surface-soft)] hover:text-white'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Community Decks
                </Link>
                <Link v-if="$page.props.auth.user" :href="route('profile.show', $page.props.auth.user.id)" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition" :class="isActive('/profile') ? 'bg-[#0da6f2] text-white shadow-lg shadow-sky-500/20' : 'text-slate-300 hover:bg-[var(--app-surface-soft)] hover:text-white'">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                    My Profile
                </Link>
            </nav>
        </div>

        <div class="app-surface-soft p-5">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-sky-400">Design system</p>
            <p class="mt-2 text-sm text-[var(--app-text-muted)]">All product pages now share one visual language inspired by the strongest Stitch variants.</p>
            <Link :href="route('public.decks.index')" class="mt-4 inline-flex w-full items-center justify-center rounded-lg bg-[#0da6f2] px-4 py-2 text-sm font-semibold text-white transition hover:brightness-110">
                Explore decks
            </Link>
        </div>
    </aside>
</template>
