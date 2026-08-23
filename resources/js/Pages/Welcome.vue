<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import AppIcon from '@/Components/AppIcon.vue';
import Footer from '@/Components/Footer.vue';
import Navbar from '@/Components/Navbar.vue';

const props = defineProps({
    canLogin: {
        type: Boolean,
        default: true,
    },
    canRegister: {
        type: Boolean,
        default: true,
    },
    popularDecks: {
        type: [Array, Object],
        default: () => [],
    },
});

const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);
const primaryHref = computed(() => user.value
    ? route('dashboard')
    : route(props.canRegister ? 'register' : 'login'));
const primaryLabel = computed(() => user.value
    ? 'Open dashboard'
    : props.canRegister ? 'Create an account' : 'Log in');
const deckItems = computed(() => Array.isArray(props.popularDecks)
    ? props.popularDecks
    : props.popularDecks?.data ?? []);

const categories = [
    { name: 'Science', icon: 'chart' },
    { name: 'Languages', icon: 'globe' },
    { name: 'Technology', icon: 'cards' },
    { name: 'Geography', icon: 'globe' },
];
</script>

<template>
    <Head title="Learn with flashcards" />

    <div class="app-shell">
        <Navbar :can-login="canLogin" :can-register="canRegister" />

        <main>
            <section class="app-container grid min-h-[42rem] items-center gap-12 pb-16 pt-28 lg:grid-cols-[1.05fr_0.95fr] lg:py-32">
                <div>
                    <p class="app-section-kicker">A focused flashcard workspace</p>
                    <h1 class="mt-5 max-w-2xl text-5xl font-extrabold leading-[1.02] tracking-[-0.045em] text-white sm:text-6xl">
                        Remember more with a simpler study routine.
                    </h1>
                    <p class="mt-6 max-w-xl text-lg leading-8 text-[var(--app-text-muted)]">
                        Create your own decks or choose a public one. FlashLearn brings due cards forward so you always know what to study next.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <Link :href="primaryHref" class="app-button-primary min-h-12 px-6 text-base">
                            {{ primaryLabel }}
                            <AppIcon name="arrow-right" class="h-5 w-5" />
                        </Link>
                        <Link :href="route('public.decks.index')" class="app-button-secondary min-h-12 px-6 text-base">
                            Browse public decks
                        </Link>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-lg">
                    <div class="absolute inset-8 rounded-full bg-sky-400/15 blur-3xl"></div>
                    <div class="app-surface relative overflow-hidden p-5 sm:p-7">
                        <div class="mb-5 flex items-center justify-between text-sm text-[var(--app-text-muted)]">
                            <span class="font-semibold">Today’s review</span>
                            <span>1 of 8</span>
                        </div>
                        <div class="h-1.5 overflow-hidden rounded-full bg-black/25" aria-hidden="true">
                            <div class="h-full w-1/4 rounded-full bg-[var(--app-secondary)]"></div>
                        </div>

                        <div class="mt-7 flex min-h-64 flex-col items-center justify-center rounded-xl border border-[var(--app-border)] bg-[#10212a] p-8 text-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-400/10 text-[var(--app-secondary)]">
                                <AppIcon name="cards" class="h-6 w-6" />
                            </span>
                            <p class="mt-7 text-xs font-bold uppercase tracking-[0.18em] text-[var(--app-text-soft)]">Question</p>
                            <h2 class="mt-3 text-2xl font-bold text-white">What is active recall?</h2>
                            <p class="mt-7 text-sm font-medium text-[var(--app-text-muted)]">Reveal the answer, then rate how well you remembered it.</p>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-2 text-center text-xs font-bold text-[var(--app-text-muted)]" aria-hidden="true">
                            <span class="rounded-lg border border-[var(--app-border)] px-2 py-2.5">Didn’t know</span>
                            <span class="rounded-lg border border-[var(--app-border)] px-2 py-2.5">I knew it</span>
                        </div>
                    </div>
                </div>
            </section>

            <section aria-labelledby="how-it-works" class="border-y border-[var(--app-border)] bg-black/10 py-16 sm:py-20">
                <div class="app-container">
                    <div class="max-w-2xl">
                        <p class="app-section-kicker">How it works</p>
                        <h2 id="how-it-works" class="mt-3 text-3xl font-extrabold tracking-tight text-white">A clear path from deck to daily review</h2>
                    </div>

                    <div class="mt-10 grid gap-4 md:grid-cols-3">
                        <article class="app-surface-soft p-6">
                            <span class="text-sm font-extrabold text-[var(--app-secondary)]">01</span>
                            <h3 class="mt-4 text-lg font-bold text-white">Choose a deck</h3>
                            <p class="mt-2 text-sm leading-6 text-[var(--app-text-muted)]">Build cards for your topic or start with a public deck from the community.</p>
                        </article>
                        <article class="app-surface-soft p-6">
                            <span class="text-sm font-extrabold text-[var(--app-secondary)]">02</span>
                            <h3 class="mt-4 text-lg font-bold text-white">Review what is due</h3>
                            <p class="mt-2 text-sm leading-6 text-[var(--app-text-muted)]">Return to the cards that need attention, or practice the full deck whenever you want.</p>
                        </article>
                        <article class="app-surface-soft p-6">
                            <span class="text-sm font-extrabold text-[var(--app-secondary)]">03</span>
                            <h3 class="mt-4 text-lg font-bold text-white">Keep your momentum</h3>
                            <p class="mt-2 text-sm leading-6 text-[var(--app-text-muted)]">See recent activity and pick up an unfinished study session from your dashboard.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section aria-labelledby="browse-by-topic" class="app-container py-16 sm:py-20">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="app-section-kicker">Explore</p>
                        <h2 id="browse-by-topic" class="mt-3 text-3xl font-extrabold tracking-tight text-white">Find a topic to study</h2>
                    </div>
                    <Link :href="route('public.decks.index')" class="inline-flex items-center gap-2 text-sm font-bold text-[var(--app-secondary)] transition hover:text-white">
                        Browse all decks
                        <AppIcon name="arrow-right" class="h-4 w-4" />
                    </Link>
                </div>

                <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <Link
                        v-for="category in categories"
                        :key="category.name"
                        :href="route('public.decks.index', { category: category.name })"
                        class="app-surface-soft flex items-center gap-3 p-4 font-bold text-white transition hover:border-[var(--app-border-strong)] hover:bg-[var(--app-surface-strong)]"
                    >
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-400/10 text-[var(--app-secondary)]">
                            <AppIcon :name="category.icon" class="h-5 w-5" />
                        </span>
                        {{ category.name }}
                    </Link>
                </div>

                <div v-if="deckItems.length" class="mt-14">
                    <h3 class="text-xl font-bold text-white">Popular public decks</h3>
                    <div class="mt-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <Link
                            v-for="deck in deckItems.slice(0, 6)"
                            :key="deck.id"
                            :href="route('decks.show', deck.id)"
                            class="app-surface group p-5 transition hover:-translate-y-0.5 hover:border-[var(--app-border-strong)]"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-xs font-bold uppercase tracking-[0.16em] text-[var(--app-secondary)]">{{ deck.category || 'General' }}</span>
                                <span class="text-xs text-[var(--app-text-soft)]">{{ deck.cards_count ?? 0 }} cards</span>
                            </div>
                            <h4 class="mt-4 text-lg font-bold text-white group-hover:text-[var(--app-secondary)]">{{ deck.title }}</h4>
                            <p v-if="deck.description" class="mt-2 line-clamp-2 text-sm leading-6 text-[var(--app-text-muted)]">{{ deck.description }}</p>
                            <p v-if="deck.user?.name" class="mt-5 text-xs font-semibold text-[var(--app-text-soft)]">By {{ deck.user.name }}</p>
                        </Link>
                    </div>
                </div>
            </section>

            <section class="app-container pb-20">
                <div class="app-surface flex flex-col items-start justify-between gap-6 p-7 sm:flex-row sm:items-center sm:p-9">
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-white">Ready for your next review?</h2>
                        <p class="mt-2 text-sm leading-6 text-[var(--app-text-muted)]">Start with a community deck or continue from your dashboard.</p>
                    </div>
                    <Link :href="primaryHref" class="app-button-primary shrink-0">
                        {{ user ? 'Go to dashboard' : primaryLabel }}
                    </Link>
                </div>
            </section>
        </main>

        <Footer />
    </div>
</template>
