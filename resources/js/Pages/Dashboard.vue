<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
    stats: Object,
    recentDecks: Array,
    myDecks: Array,
    favoriteDecks: Array,
    recommendedDecks: Array,
});

const deckHref = (deck) => route('decks.show', deck.id);
const dashboardGradients = [
    'from-sky-500 via-cyan-500 to-blue-700',
    'from-violet-500 via-fuchsia-500 to-indigo-700',
    'from-emerald-500 via-teal-500 to-cyan-700',
    'from-amber-500 via-orange-500 to-rose-600',
];
const panelGradient = (index) => dashboardGradients[index % dashboardGradients.length];
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout :hide-sidebar="true">
        <template #header>
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-extrabold tracking-tight text-white">Dashboard</h1>
                <p class="text-sm font-medium text-slate-400">
                    Review what is due, jump back into your decks, and keep your streak moving.
                </p>
            </div>
        </template>

        <div class="space-y-8">
            <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="app-surface p-6">
                    <p class="text-sm font-semibold text-slate-400">Current streak</p>
                    <p class="mt-3 text-3xl font-extrabold text-white">{{ stats.current_streak ?? 0 }}</p>
                    <p class="mt-2 text-sm text-slate-500">Days studied in a row</p>
                </div>
                <div class="app-surface p-6">
                    <p class="text-sm font-semibold text-slate-400">Total XP</p>
                    <p class="mt-3 text-3xl font-extrabold text-white">{{ stats.total_xp ?? 0 }}</p>
                    <p class="mt-2 text-sm text-slate-500">Earned from completed sessions</p>
                </div>
                <div class="app-surface p-6">
                    <p class="text-sm font-semibold text-slate-400">Reviews due</p>
                    <p class="mt-3 text-3xl font-extrabold text-white">{{ stats.review_due_count ?? 0 }}</p>
                    <p class="mt-2 text-sm text-slate-500">Cards ready right now</p>
                </div>
                <div class="app-surface p-6">
                    <p class="text-sm font-semibold text-slate-400">Your library</p>
                    <p class="mt-3 text-3xl font-extrabold text-white">{{ stats.decks_count ?? 0 }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ stats.favorites_count ?? 0 }} saved favorites</p>
                </div>
            </section>

            <section class="grid gap-8 xl:grid-cols-[1.3fr_1fr]">
                <div class="app-surface p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-white">Recent study decks</h2>
                            <p class="mt-1 text-sm text-slate-400">Pick up where you left off.</p>
                        </div>
                        <Link :href="route('decks.index')" class="text-sm font-semibold text-sky-400 hover:text-sky-300 transition">
                            View library
                        </Link>
                    </div>

                    <div v-if="recentDecks.length" class="mt-6 grid gap-4 md:grid-cols-2">
                        <Link
                            v-for="(deck, index) in recentDecks"
                            :key="deck.id"
                            :href="deckHref(deck)"
                            class="relative flex min-h-[300px] flex-col overflow-hidden rounded-[30px] border border-white/10 p-5 shadow-[0_22px_70px_rgba(2,12,18,0.24)] transition hover:-translate-y-0.5"
                        >
                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.14),transparent_28%)]"></div>
                            <div class="absolute inset-0 bg-gradient-to-br opacity-95" :class="panelGradient(index)"></div>
                            <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(7,17,24,0.08)_0%,rgba(7,17,24,0.32)_42%,rgba(7,17,24,0.72)_100%)]"></div>

                            <div class="relative z-10">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-white/80">{{ deck.category || 'General' }}</p>
                                        <h3 class="mt-3 text-lg font-bold text-white">{{ deck.title }}</h3>
                                    </div>
                                    <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-white/90 backdrop-blur">
                                        Resume
                                    </span>
                                </div>

                                <div class="mt-10 flex h-20 items-end">
                                    <div class="rounded-3xl border border-white/12 bg-black/10 px-4 py-3 backdrop-blur-sm">
                                        <span class="material-symbols-outlined text-4xl text-white/80">history</span>
                                    </div>
                                </div>
                            </div>

                            <div class="relative z-10 mt-6 flex flex-1 flex-col">
                                <p class="text-sm text-slate-100/85">By {{ deck.user?.name || 'Unknown creator' }}</p>
                                <p class="mt-3 line-clamp-3 text-sm leading-6 text-white/72">
                                    Jump back into this deck and continue your recent study streak.
                                </p>

                                <div class="mt-6 flex items-center justify-between text-sm text-white/70">
                                    <span>{{ deck.cards_count ?? deck.cards?.length ?? 0 }} cards</span>
                                    <span>Recent</span>
                                </div>

                                <div class="mt-auto pt-6">
                                    <div class="rounded-2xl bg-white/90 px-4 py-2.5 text-center text-sm font-bold text-slate-950">
                                        Open deck
                                    </div>
                                </div>
                            </div>
                        </Link>
                    </div>
                    <div v-else class="mt-6 rounded-2xl border border-dashed border-[var(--app-border)] bg-[var(--app-surface-soft)]/40 p-6 text-sm text-slate-400">
                        No recent sessions yet. Start with one of your decks below.
                    </div>
                </div>

                <div class="app-surface p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-white">Quick actions</h2>
                            <p class="mt-1 text-sm text-slate-400">The shortest path back into study mode.</p>
                        </div>
                    </div>

                    <div class="mt-6 space-y-3">
                        <Link :href="route('decks.create')" class="flex items-center justify-between rounded-xl bg-[#0da6f2] px-5 py-4 font-bold text-white transition hover:brightness-110">
                            Create a new deck
                            <span aria-hidden="true">+</span>
                        </Link>
                        <Link :href="route('public.decks.index')" class="flex items-center justify-between rounded-xl border border-[var(--app-border)] bg-[var(--app-surface-soft)] px-5 py-4 font-semibold text-white transition hover:bg-slate-700/50">
                            Explore community decks
                            <span aria-hidden="true">→</span>
                        </Link>
                        <Link :href="route('profile.show', $page.props.auth.user.id)" class="flex items-center justify-between rounded-xl border border-[var(--app-border)] bg-[var(--app-surface-soft)] px-5 py-4 font-semibold text-white transition hover:bg-slate-700/50">
                            View your profile
                            <span aria-hidden="true">→</span>
                        </Link>
                    </div>
                </div>
            </section>

            <section class="grid gap-8 xl:grid-cols-2">
                <div class="app-surface p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-white">Your decks</h2>
                            <p class="mt-1 text-sm text-slate-400">Recently updated decks you own.</p>
                        </div>
                        <Link :href="route('decks.index')" class="text-sm font-semibold text-sky-400 hover:text-sky-300 transition">
                            Manage decks
                        </Link>
                    </div>

                    <div v-if="myDecks.length" class="mt-6 space-y-4">
                        <Link
                            v-for="deck in myDecks"
                            :key="deck.id"
                            :href="deckHref(deck)"
                            class="flex items-center justify-between gap-4 rounded-xl border border-[var(--app-border)] bg-[var(--app-surface-soft)] px-5 py-4 transition hover:bg-slate-700/40"
                        >
                            <div>
                                <h3 class="font-bold text-white">{{ deck.title }}</h3>
                                <p class="mt-1 text-sm text-slate-400">{{ deck.cards_count }} cards • {{ deck.visibility }}</p>
                            </div>
                            <span class="text-sm font-semibold text-sky-400">Open</span>
                        </Link>
                    </div>
                    <div v-else class="mt-6 rounded-2xl border border-dashed border-[var(--app-border)] bg-[var(--app-surface-soft)]/40 p-6 text-sm text-slate-400">
                        You have not created a deck yet.
                    </div>
                </div>

                <div class="app-surface p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-white">Recommended</h2>
                            <p class="mt-1 text-sm text-slate-400">Popular public decks worth studying next.</p>
                        </div>
                        <Link :href="route('public.decks.index')" class="text-sm font-semibold text-sky-400 hover:text-sky-300 transition">
                            Browse all
                        </Link>
                    </div>

                    <div v-if="recommendedDecks.length" class="mt-6 space-y-4">
                        <Link
                            v-for="(deck, index) in recommendedDecks"
                            :key="deck.id"
                            :href="deckHref(deck)"
                            class="relative flex min-h-[152px] flex-col overflow-hidden rounded-[30px] border border-white/10 px-5 py-5 shadow-[0_22px_70px_rgba(2,12,18,0.2)] transition hover:-translate-y-0.5"
                        >
                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.12),transparent_30%)]"></div>
                            <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(255,255,255,0.03),rgba(255,255,255,0))]"></div>
                            <div class="absolute inset-y-0 left-0 w-2 bg-gradient-to-b" :class="panelGradient(index)"></div>

                            <div class="relative ml-3 flex flex-1 flex-col">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-white/65">{{ deck.category || 'General' }}</p>
                                        <h3 class="mt-2 font-bold text-white">{{ deck.title }}</h3>
                                    </div>
                                    <div class="rounded-2xl border border-white/12 bg-white/6 px-3 py-2 backdrop-blur-sm">
                                        <span class="material-symbols-outlined text-lg text-white/80">trending_up</span>
                                    </div>
                                </div>

                                <p class="mt-3 text-sm text-slate-400">
                                    {{ deck.cards_count }} cards • {{ deck.favorites_count }} saves • {{ deck.user?.name }}
                                </p>

                                <div class="mt-auto pt-5">
                                    <div class="inline-flex rounded-2xl bg-white/90 px-4 py-2 text-sm font-bold text-slate-950">
                                        View deck
                                    </div>
                                </div>
                            </div>
                        </Link>
                    </div>
                    <div v-else class="mt-6 rounded-2xl border border-dashed border-[var(--app-border)] bg-[var(--app-surface-soft)]/40 p-6 text-sm text-slate-400">
                        No public recommendations yet.
                    </div>
                </div>
            </section>

            <section v-if="favoriteDecks.length" class="app-surface p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-white">Saved decks</h2>
                        <p class="mt-1 text-sm text-slate-400">Quick access to decks you have favorited.</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <Link
                        v-for="deck in favoriteDecks"
                        :key="deck.id"
                        :href="deckHref(deck)"
                        class="app-surface-soft p-5 transition hover:border-slate-500"
                    >
                        <h3 class="font-bold text-white">{{ deck.title }}</h3>
                        <p class="mt-2 text-sm text-slate-400">{{ deck.cards_count }} cards • {{ deck.user?.name }}</p>
                    </Link>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
