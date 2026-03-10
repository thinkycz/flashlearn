<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    deck: Object,
    isOwner: Boolean,
    isFavorited: Boolean,
    progress: Object,
});

const favoriteForm = useForm({});
const deleteForm = useForm({});

const completionRate = computed(() => {
    if (!props.progress || !props.deck.cards.length) {
        return 0;
    }

    return Math.round((props.progress.mastered_count / props.deck.cards.length) * 100);
});

const toggleFavorite = () => {
    favoriteForm.post(route('decks.favorite', props.deck.id), { preserveScroll: true });
};

const destroyDeck = () => {
    if (window.confirm('Delete this deck? This cannot be undone.')) {
        deleteForm.delete(route('decks.destroy', props.deck.id));
    }
};
</script>

<template>
    <Head :title="deck.title" />

    <AuthenticatedLayout :hide-sidebar="true">
        <template #header>
            <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-sky-400">{{ deck.category || 'General' }}</p>
                    <h1 class="mt-2 app-title">{{ deck.title }}</h1>
                    <p class="mt-2 text-sm app-muted">
                        By {{ deck.user?.name || 'Unknown creator' }} • {{ deck.cards.length }} cards • {{ deck.visibility }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        v-if="$page.props.auth.user"
                        @click="toggleFavorite"
                        :disabled="favoriteForm.processing"
                        class="rounded-xl border px-4 py-2 text-sm font-semibold transition"
                        :class="isFavorited ? 'border-rose-400/60 bg-rose-500/10 text-rose-300' : 'app-button-secondary'"
                    >
                        {{ isFavorited ? 'Saved' : 'Save deck' }}
                    </button>

                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('study.show', deck.id)"
                        class="app-button-primary"
                    >
                        Study deck
                    </Link>
                    <Link
                        v-else
                        :href="route('login')"
                        class="app-button-primary"
                    >
                        Log in to study
                    </Link>
                </div>
            </div>
        </template>

        <div class="grid gap-8 xl:grid-cols-[1.4fr_0.9fr]">
            <section class="space-y-8">
                <div class="app-surface rounded-[28px] p-6">
                    <h2 class="text-xl font-bold text-white">About this deck</h2>
                    <p class="mt-4 text-sm leading-7 app-muted">
                        {{ deck.description || 'No description has been added yet.' }}
                    </p>
                </div>

                <div class="app-surface rounded-[28px] p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-white">Cards</h2>
                            <p class="mt-1 text-sm app-muted">Preview every card in this deck.</p>
                        </div>
                    </div>

                    <div class="mt-6 space-y-3">
                        <div
                            v-for="card in deck.cards"
                            :key="card.id"
                            class="app-surface-soft rounded-3xl p-5"
                        >
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7fa0af]">Front</p>
                            <p class="mt-2 text-base font-semibold text-white">{{ card.front_text }}</p>
                            <p class="mt-4 text-xs font-bold uppercase tracking-[0.2em] text-[#7fa0af]">Back</p>
                            <p class="mt-2 text-sm leading-6 app-muted">{{ card.back_text }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <aside class="space-y-6">
                <div class="app-surface rounded-[28px] p-6">
                    <h2 class="text-xl font-bold text-white">Deck stats</h2>
                    <dl class="mt-6 space-y-4 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="app-muted">Cards</dt>
                            <dd class="font-semibold text-white">{{ deck.cards.length }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="app-muted">Saves</dt>
                            <dd class="font-semibold text-white">{{ deck.favorites_count }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="app-muted">Visibility</dt>
                            <dd class="font-semibold text-white">{{ deck.visibility }}</dd>
                        </div>
                    </dl>
                </div>

                <div v-if="progress" class="app-surface rounded-[28px] p-6">
                    <h2 class="text-xl font-bold text-white">Your progress</h2>
                    <div class="app-surface-soft mt-6 rounded-3xl p-4">
                        <div class="flex items-end justify-between">
                            <div>
                                <p class="text-sm app-muted">Mastered cards</p>
                                <p class="mt-2 text-3xl font-extrabold text-white">{{ progress.mastered_count }}</p>
                            </div>
                            <p class="text-sm font-semibold text-sky-400">{{ completionRate }}%</p>
                        </div>
                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-[#12232b]">
                            <div class="h-full rounded-full bg-[var(--app-primary)]" :style="{ width: `${completionRate}%` }" />
                        </div>
                        <p class="mt-4 text-sm app-muted">
                            {{ progress.due_count }} cards due now • {{ progress.studied_count }} cards studied overall
                        </p>
                    </div>
                </div>

                <div v-if="isOwner" class="app-surface rounded-[28px] p-6">
                    <h2 class="text-xl font-bold text-white">Owner actions</h2>
                    <div class="mt-6 space-y-3">
                        <Link :href="route('decks.edit', deck.id)" class="app-button-secondary block text-center">
                            Edit deck
                        </Link>
                        <button
                            @click="destroyDeck"
                            :disabled="deleteForm.processing"
                            class="block w-full rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm font-semibold text-rose-300 transition hover:border-rose-400"
                        >
                            Delete deck
                        </button>
                    </div>
                </div>
            </aside>
        </div>
    </AuthenticatedLayout>
</template>
