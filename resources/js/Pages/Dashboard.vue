<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    stats: { type: Object, default: () => ({}) },
    recentDecks: { type: Array, default: () => [] },
    myDecks: { type: Array, default: () => [] },
    favoriteDecks: { type: Array, default: () => [] },
    recommendedDecks: { type: Array, default: () => [] },
    dueDecks: { type: Array, default: () => [] },
    activeSessions: { type: Array, default: () => [] },
});

const firstActiveSession = computed(() => props.activeSessions[0] ?? null);
const firstDueDeck = computed(() => props.dueDecks[0] ?? null);
const sessionHref = (session) => route('study.session', [session.deck_id ?? session.deck?.id, session.id]);
const deckHref = (deck) => route('decks.show', deck.id);
const dueCount = (deck) => deck.due_count ?? deck.progress?.due_count ?? 0;
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-sky-400">Your study space</p>
                    <h1 class="app-title mt-1">Dashboard</h1>
                    <p class="mt-2 text-sm app-muted">Review what matters now, then get on with your day.</p>
                </div>
                <Link :href="route('decks.create')" class="app-button-secondary self-start sm:self-auto">Create deck</Link>
            </div>
        </template>

        <div class="space-y-6">
            <section v-if="firstActiveSession || firstDueDeck" class="app-surface overflow-hidden p-5 sm:p-6" aria-labelledby="next-up-heading">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-sky-400">Next up</p>
                        <template v-if="firstActiveSession">
                            <h2 id="next-up-heading" class="mt-2 text-xl font-bold text-white sm:text-2xl">
                                Continue {{ firstActiveSession.deck?.title ?? 'your study session' }}
                            </h2>
                            <p class="mt-2 text-sm app-muted">
                                {{ firstActiveSession.answered_count ?? 0 }} of {{ firstActiveSession.total_cards ?? 0 }} cards answered.
                            </p>
                        </template>
                        <template v-else>
                            <h2 id="next-up-heading" class="mt-2 text-xl font-bold text-white sm:text-2xl">Review {{ firstDueDeck.title }}</h2>
                            <p class="mt-2 text-sm app-muted">
                                {{ dueCount(firstDueDeck) }} {{ dueCount(firstDueDeck) === 1 ? 'card is' : 'cards are' }} ready to review.
                            </p>
                        </template>
                    </div>
                    <Link v-if="firstActiveSession" :href="sessionHref(firstActiveSession)" class="app-button-primary shrink-0 text-center">Resume session</Link>
                    <Link v-else :href="route('study.show', firstDueDeck.id)" class="app-button-primary shrink-0 text-center">Review now</Link>
                </div>
            </section>

            <section class="grid grid-cols-2 gap-3 lg:grid-cols-4" aria-label="Study summary">
                <div class="app-surface p-4 sm:p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide app-muted">Streak</p>
                    <p class="mt-2 text-2xl font-bold text-white">{{ stats.current_streak ?? 0 }} <span class="text-sm font-medium app-muted">days</span></p>
                </div>
                <div class="app-surface p-4 sm:p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide app-muted">XP</p>
                    <p class="mt-2 text-2xl font-bold text-white">{{ stats.total_xp ?? 0 }}</p>
                </div>
                <div class="app-surface p-4 sm:p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide app-muted">Due</p>
                    <p class="mt-2 text-2xl font-bold text-white">{{ stats.review_due_count ?? 0 }}</p>
                </div>
                <div class="app-surface p-4 sm:p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide app-muted">Decks</p>
                    <p class="mt-2 text-2xl font-bold text-white">{{ stats.decks_count ?? 0 }}</p>
                </div>
            </section>

            <section v-if="dueDecks.length > 1" class="app-surface p-5 sm:p-6" aria-labelledby="due-heading">
                <h2 id="due-heading" class="text-xl font-bold text-white">More to review</h2>
                <p class="mt-1 text-sm app-muted">Decks with cards ready today.</p>
                <div class="mt-5 divide-y divide-[var(--app-border)]">
                    <Link v-for="deck in dueDecks.slice(1, 5)" :key="deck.id" :href="route('study.show', deck.id)" class="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">
                        <div class="min-w-0">
                            <h3 class="truncate font-semibold text-white">{{ deck.title }}</h3>
                            <p class="mt-1 text-sm app-muted">{{ dueCount(deck) }} due</p>
                        </div>
                        <span class="text-sm font-semibold text-sky-400">Review</span>
                    </Link>
                </div>
            </section>

            <div class="grid gap-6 xl:grid-cols-2">
                <section class="app-surface p-5 sm:p-6" aria-labelledby="library-heading">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <h2 id="library-heading" class="text-xl font-bold text-white">Your decks</h2>
                            <p class="mt-1 text-sm app-muted">Decks you can edit and study.</p>
                        </div>
                        <Link :href="route('decks.index')" class="text-sm font-semibold text-sky-400 hover:text-sky-300">View all</Link>
                    </div>
                    <div v-if="myDecks.length" class="mt-5 divide-y divide-[var(--app-border)]">
                        <Link v-for="deck in myDecks.slice(0, 4)" :key="deck.id" :href="deckHref(deck)" class="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">
                            <div class="min-w-0">
                                <h3 class="truncate font-semibold text-white">{{ deck.title }}</h3>
                                <p class="mt-1 text-sm app-muted">{{ deck.cards_count ?? 0 }} cards · {{ deck.visibility }}</p>
                            </div>
                            <span class="text-sm font-semibold text-sky-400">Open</span>
                        </Link>
                    </div>
                    <div v-else class="mt-5 rounded-xl border border-dashed border-[var(--app-border)] p-5">
                        <p class="text-sm app-muted">You have not made a deck yet.</p>
                        <Link :href="route('decks.create')" class="mt-3 inline-flex text-sm font-semibold text-sky-400">Create your first deck</Link>
                    </div>
                </section>

                <section class="app-surface p-5 sm:p-6" aria-labelledby="discover-heading">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <h2 id="discover-heading" class="text-xl font-bold text-white">Discover</h2>
                            <p class="mt-1 text-sm app-muted">Public decks from other learners.</p>
                        </div>
                        <Link :href="route('public.decks.index')" class="text-sm font-semibold text-sky-400 hover:text-sky-300">Browse all</Link>
                    </div>
                    <div v-if="recommendedDecks.length" class="mt-5 divide-y divide-[var(--app-border)]">
                        <Link v-for="deck in recommendedDecks.slice(0, 4)" :key="deck.id" :href="deckHref(deck)" class="block py-4 first:pt-0 last:pb-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <h3 class="truncate font-semibold text-white">{{ deck.title }}</h3>
                                    <p class="mt-1 text-sm app-muted">{{ deck.cards_count ?? 0 }} cards · {{ deck.user?.name ?? 'Community' }}</p>
                                </div>
                                <span class="shrink-0 text-xs font-semibold text-slate-400">{{ deck.favorites_count ?? 0 }} saves</span>
                            </div>
                        </Link>
                    </div>
                    <p v-else class="mt-5 text-sm app-muted">No recommendations yet. Browse the community to find a deck.</p>
                </section>
            </div>

            <section v-if="favoriteDecks.length" class="app-surface p-5 sm:p-6" aria-labelledby="saved-heading">
                <h2 id="saved-heading" class="text-xl font-bold text-white">Saved decks</h2>
                <p class="mt-1 text-sm app-muted">Quick access to decks from the community.</p>
                <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <Link v-for="deck in favoriteDecks" :key="deck.id" :href="deckHref(deck)" class="app-surface-soft p-4 transition hover:border-sky-500/50">
                        <h3 class="font-semibold text-white">{{ deck.title }}</h3>
                        <p class="mt-1 text-sm app-muted">{{ deck.cards_count ?? 0 }} cards</p>
                    </Link>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
