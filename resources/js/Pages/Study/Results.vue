<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    deck: { type: Object, required: true },
    session: { type: Object, required: true },
    answers: { type: Array, default: () => [] },
});

const accuracy = computed(() => props.session.total_cards
    ? Math.round(((props.session.knew_count ?? 0) / props.session.total_cards) * 100)
    : 0);
const answerFront = (answer) => answer.front_text ?? answer.front_text_snapshot ?? answer.card?.front_text ?? 'Card no longer available';
const answerBack = (answer) => answer.back_text ?? answer.back_text_snapshot ?? answer.card?.back_text ?? 'The saved answer is unavailable.';
</script>

<template>
    <Head :title="`Results for ${deck.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-emerald-300">Session complete</p>
                    <h1 class="app-title mt-1">{{ deck.title }}</h1>
                    <p class="mt-2 text-sm app-muted">A clear look at what you remembered and what to review next.</p>
                </div>
                <Link :href="route('decks.show', deck.id)" class="text-sm font-semibold text-sky-400 hover:text-sky-300">Back to deck</Link>
            </div>
        </template>

        <div class="space-y-6">
            <section class="grid grid-cols-3 gap-3" aria-label="Session summary">
                <div class="app-surface p-4 sm:p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide app-muted">Accuracy</p>
                    <p class="mt-2 text-2xl font-bold text-white sm:text-3xl">{{ accuracy }}%</p>
                </div>
                <div class="app-surface p-4 sm:p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide app-muted">XP</p>
                    <p class="mt-2 text-2xl font-bold text-white sm:text-3xl">{{ session.xp_earned ?? 0 }}</p>
                </div>
                <div class="app-surface p-4 sm:p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide app-muted">Knew</p>
                    <p class="mt-2 text-2xl font-bold text-white sm:text-3xl">{{ session.knew_count ?? 0 }}<span class="text-sm font-medium app-muted">/{{ session.total_cards ?? 0 }}</span></p>
                </div>
            </section>

            <section class="app-surface p-5 sm:p-6" aria-labelledby="next-step-heading">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 id="next-step-heading" class="text-xl font-bold text-white">What next?</h2>
                        <p class="mt-1 text-sm app-muted">Review again now, or return when the cards are due.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <Link :href="route('study.show', deck.id)" class="app-button-primary">Study again</Link>
                        <Link :href="route('dashboard')" class="app-button-secondary">Dashboard</Link>
                    </div>
                </div>
            </section>

            <section class="app-surface p-5 sm:p-6" aria-labelledby="answers-heading">
                <h2 id="answers-heading" class="text-xl font-bold text-white">Answer breakdown</h2>
                <p class="mt-1 text-sm app-muted">Use missed answers to decide what needs another pass.</p>

                <ol v-if="answers.length" class="mt-5 space-y-3">
                    <li v-for="(answer, index) in answers" :key="answer.id ?? index" class="app-surface-soft p-4 sm:p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <p class="font-semibold text-white"><span class="mr-2 app-muted">{{ index + 1 }}.</span>{{ answerFront(answer) }}</p>
                                <p class="mt-2 whitespace-pre-line text-sm leading-6 app-muted">{{ answerBack(answer) }}</p>
                            </div>
                            <span class="shrink-0 self-start rounded-full px-3 py-1 text-xs font-semibold" :class="answer.result === 'knew' ? 'bg-emerald-500/10 text-emerald-300' : 'bg-rose-500/10 text-rose-300'">
                                {{ answer.result === 'knew' ? 'Knew it' : 'Review again' }}
                            </span>
                        </div>
                    </li>
                </ol>
                <p v-else class="mt-5 text-sm app-muted">No answer details are available for this session.</p>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
