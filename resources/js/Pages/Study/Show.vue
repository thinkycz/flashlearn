<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppIcon from '@/Components/AppIcon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    deck: { type: Object, required: true },
    progress: { type: Object, default: () => ({}) },
    activeSession: { type: Object, default: null },
});

const form = useForm({ mode: 'review' });
const cardCount = computed(() => props.deck.cards_count ?? props.deck.cards?.length ?? 0);
const reviewCount = computed(() => (props.progress.due_count ?? 0) + (props.progress.new_count ?? 0));

const startStudy = (mode) => {
    form.mode = mode;
    form.post(route('study.start', props.deck.id), { preserveScroll: true });
};
</script>

<template>
    <Head :title="`Study ${deck.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-sky-400">{{ deck.category || 'General' }}</p>
                    <h1 class="app-title mt-2">Study {{ deck.title }}</h1>
                    <p class="mt-2 text-sm app-muted">Choose the session that fits what you need today.</p>
                </div>
                <Link :href="route('decks.show', deck.id)" class="text-sm font-semibold text-sky-400 hover:text-sky-300">Back to deck</Link>
            </div>
        </template>

        <div class="mx-auto max-w-4xl space-y-6">
            <section v-if="activeSession" class="app-surface border-sky-500/40 p-5 sm:p-6" aria-labelledby="resume-heading">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-sky-400">In progress</p>
                        <h2 id="resume-heading" class="mt-2 text-xl font-bold text-white">Continue your {{ activeSession.mode === 'all' ? 'full-deck practice' : 'review' }}</h2>
                        <p class="mt-2 text-sm app-muted">{{ activeSession.answered_count ?? 0 }} of {{ activeSession.total_cards ?? 0 }} cards answered.</p>
                    </div>
                    <Link :href="route('study.session', [deck.id, activeSession.id])" class="app-button-primary shrink-0 text-center">Resume session</Link>
                </div>
            </section>

            <section class="app-surface p-5 sm:p-6" aria-labelledby="study-summary-heading">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 id="study-summary-heading" class="text-xl font-bold text-white">Today’s progress</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-6 app-muted">{{ deck.description || 'Work through this deck at your own pace.' }}</p>
                    </div>
                    <span class="shrink-0 rounded-full border border-[var(--app-border)] px-3 py-1.5 text-sm font-semibold app-muted">{{ cardCount }} cards total</span>
                </div>
                <dl class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="app-surface-soft p-4"><dt class="text-xs font-semibold uppercase tracking-wide app-muted">Due</dt><dd class="mt-2 text-2xl font-bold text-white">{{ progress.due_count ?? 0 }}</dd></div>
                    <div class="app-surface-soft p-4"><dt class="text-xs font-semibold uppercase tracking-wide app-muted">New</dt><dd class="mt-2 text-2xl font-bold text-white">{{ progress.new_count ?? Math.max(cardCount - (progress.studied_count ?? 0), 0) }}</dd></div>
                    <div class="app-surface-soft p-4"><dt class="text-xs font-semibold uppercase tracking-wide app-muted">Studied</dt><dd class="mt-2 text-2xl font-bold text-white">{{ progress.studied_count ?? 0 }}</dd></div>
                    <div class="app-surface-soft p-4"><dt class="text-xs font-semibold uppercase tracking-wide app-muted">Mastered</dt><dd class="mt-2 text-2xl font-bold text-white">{{ progress.mastered_count ?? 0 }}</dd></div>
                </dl>
            </section>

            <section class="grid gap-4 md:grid-cols-2" aria-labelledby="choose-session-heading">
                <h2 id="choose-session-heading" class="sr-only">Choose a study session</h2>
                <article class="app-surface flex flex-col p-5 sm:p-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-500/15 text-sky-300"><AppIcon name="clock" class="h-5 w-5" /></div>
                    <h3 class="mt-4 text-xl font-bold text-white">Review what’s ready</h3>
                    <p class="mt-2 text-sm leading-6 app-muted">Study due cards first, then cards you have not seen yet. This is the best everyday choice.</p>
                    <p class="mt-4 text-sm font-semibold text-white">{{ reviewCount }} {{ reviewCount === 1 ? 'card' : 'cards' }} ready</p>
                    <button type="button" class="app-button-primary mt-auto w-full" :disabled="form.processing || reviewCount === 0" @click="startStudy('review')">
                        {{ form.processing && form.mode === 'review' ? 'Starting…' : 'Start review' }}
                    </button>
                    <p v-if="reviewCount === 0" class="mt-3 text-xs app-muted">Nothing is due or new right now. You can still practise the full deck.</p>
                </article>

                <article class="app-surface flex flex-col p-5 sm:p-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-700 text-slate-200"><AppIcon name="cards" class="h-5 w-5" /></div>
                    <h3 class="mt-4 text-xl font-bold text-white">Practise the full deck</h3>
                    <p class="mt-2 text-sm leading-6 app-muted">Go through every card in deck order, even if it is not due yet.</p>
                    <p class="mt-4 text-sm font-semibold text-white">{{ cardCount }} {{ cardCount === 1 ? 'card' : 'cards' }} total</p>
                    <button type="button" class="app-button-secondary mt-auto w-full" :disabled="form.processing || cardCount === 0" @click="startStudy('all')">
                        {{ form.processing && form.mode === 'all' ? 'Starting…' : 'Practise all cards' }}
                    </button>
                </article>
            </section>

            <p v-if="form.errors.mode || form.errors.deck" class="rounded-xl bg-rose-500/10 p-4 text-sm text-rose-200" role="alert">{{ form.errors.mode || form.errors.deck }}</p>
            <p v-if="cardCount === 0" class="rounded-xl border border-dashed border-[var(--app-border)] p-4 text-sm app-muted">This deck has no cards yet. Add one before starting a session.</p>
        </div>
    </AuthenticatedLayout>
</template>
