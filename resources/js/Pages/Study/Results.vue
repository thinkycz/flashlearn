<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    deck: Object,
    session: Object,
    answers: Array,
});

const accuracy = computed(() => {
    if (!props.session.total_cards) return 0;
    return Math.round((props.session.knew_count / props.session.total_cards) * 100);
});
</script>

<template>
    <Head :title="`Results for ${deck.title}`" />

    <AuthenticatedLayout :hide-sidebar="true">
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h1 class="app-title">Session complete</h1>
                    <p class="mt-2 text-sm font-medium app-muted">Results for {{ deck.title }}.</p>
                </div>
                <Link :href="route('decks.show', deck.id)" class="text-sm font-semibold text-sky-400 hover:text-sky-300 transition">
                    Back to deck
                </Link>
            </div>
        </template>

        <div class="space-y-8">
            <section class="grid gap-4 md:grid-cols-3">
                <div class="rounded-[30px] border border-cyan-300/15 bg-[linear-gradient(160deg,#0da6f2_0%,#4f46e5_100%)] p-6 shadow-[0_24px_70px_rgba(13,166,242,0.18)]">
                    <p class="text-sm text-white/75">Accuracy</p>
                    <p class="mt-3 text-3xl font-extrabold text-white">{{ accuracy }}%</p>
                </div>
                <div class="rounded-[30px] border border-emerald-300/15 bg-[linear-gradient(160deg,#0f766e_0%,#2dd4bf_100%)] p-6 shadow-[0_24px_70px_rgba(45,212,191,0.16)]">
                    <p class="text-sm text-white/75">XP earned</p>
                    <p class="mt-3 text-3xl font-extrabold text-white">{{ session.xp_earned }}</p>
                </div>
                <div class="rounded-[30px] border border-amber-300/15 bg-[linear-gradient(160deg,#b45309_0%,#f59e0b_100%)] p-6 shadow-[0_24px_70px_rgba(245,158,11,0.16)]">
                    <p class="text-sm text-white/75">Correct answers</p>
                    <p class="mt-3 text-3xl font-extrabold text-white">{{ session.knew_count }} / {{ session.total_cards }}</p>
                </div>
            </section>

            <section class="app-surface rounded-[28px] p-6">
                <div class="flex flex-wrap gap-3">
                    <Link :href="route('study.show', deck.id)" class="app-button-primary">
                        Study again
                    </Link>
                    <Link :href="route('decks.show', deck.id)" class="app-button-secondary">
                        Review deck
                    </Link>
                    <Link :href="route('dashboard')" class="app-button-secondary">
                        Return to dashboard
                    </Link>
                </div>
            </section>

            <section class="app-surface rounded-[28px] p-6">
                <h2 class="text-xl font-bold text-white">Answer breakdown</h2>

                <div class="mt-6 space-y-3">
                    <div
                        v-for="answer in answers"
                        :key="answer.id"
                        class="app-surface-soft rounded-3xl p-5"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ answer.card?.front_text }}</p>
                                <p class="mt-2 text-sm leading-6 app-muted">{{ answer.card?.back_text }}</p>
                            </div>
                            <span
                                class="rounded-xl px-3 py-1 text-xs font-semibold"
                                :class="answer.result === 'knew' ? 'bg-emerald-500/10 text-emerald-300' : 'bg-rose-500/10 text-rose-300'"
                            >
                                {{ answer.result === 'knew' ? 'Knew it' : 'Didn’t know' }}
                            </span>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
