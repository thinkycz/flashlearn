<script setup>
import { computed, nextTick, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppIcon from '@/Components/AppIcon.vue';
import Modal from '@/Components/Modal.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    deck: { type: Object, required: true },
    isOwner: { type: Boolean, default: false },
    isFavorited: { type: Boolean, default: false },
    progress: { type: Object, default: null },
});

const cards = computed(() => props.deck.cards ?? []);
const owner = computed(() => props.isOwner || props.deck.is_owner);
const deleteModalOpen = ref(false);
const deleteTrigger = ref(null);
const favoriteError = ref('');
const favoriteForm = useForm({});
const deleteForm = useForm({});

const completionRate = computed(() => {
    if (!props.progress || !cards.value.length) return 0;
    return Math.round(((props.progress.mastered_count ?? 0) / cards.value.length) * 100);
});

const toggleFavorite = () => {
    favoriteError.value = '';
    favoriteForm.post(route('decks.favorite', props.deck.id), {
        preserveScroll: true,
        onError: () => {
            favoriteError.value = 'We could not update this saved deck. Please try again.';
        },
    });
};

const openDeleteModal = () => {
    deleteModalOpen.value = true;
};

const closeDeleteModal = () => {
    if (deleteForm.processing) return;
    deleteModalOpen.value = false;
    deleteForm.clearErrors();
    nextTick(() => deleteTrigger.value?.focus());
};

const destroyDeck = () => {
    deleteForm.delete(route('decks.destroy', props.deck.id), {
        preserveScroll: true,
        onError: () => {
            deleteForm.setError('delete', 'The deck could not be deleted. Please try again.');
        },
    });
};
</script>

<template>
    <Head :title="deck.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-sky-400">{{ deck.category || 'General' }}</p>
                    <h1 class="app-title mt-2 break-words">{{ deck.title }}</h1>
                    <p class="mt-2 text-sm app-muted">
                        By {{ deck.user?.name || 'Community member' }} · {{ cards.length || deck.cards_count || 0 }} cards · {{ deck.visibility }}
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <button
                        v-if="$page.props.auth?.user && !owner"
                        type="button"
                        class="app-button-secondary inline-flex items-center gap-2"
                        :disabled="favoriteForm.processing"
                        @click="toggleFavorite"
                    >
                        <AppIcon :name="isFavorited ? 'bookmark-filled' : 'bookmark'" class="h-4 w-4" />
                        {{ isFavorited ? 'Saved' : 'Save deck' }}
                    </button>
                    <Link v-if="$page.props.auth?.user && cards.length" :href="route('study.show', deck.id)" class="app-button-primary inline-flex items-center gap-2">
                        <AppIcon name="play" class="h-4 w-4" /> Study
                    </Link>
                    <Link v-else-if="!$page.props.auth?.user" :href="route('login')" class="app-button-primary">Log in to study</Link>
                </div>
            </div>
            <p v-if="favoriteError" class="mt-4 text-sm text-rose-300" role="alert">{{ favoriteError }}</p>
        </template>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_19rem]">
            <div class="space-y-6">
                <section class="app-surface p-5 sm:p-6" aria-labelledby="about-heading">
                    <h2 id="about-heading" class="text-xl font-bold text-white">About this deck</h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 app-muted">{{ deck.description || 'No description has been added yet.' }}</p>
                </section>

                <section class="app-surface p-5 sm:p-6" aria-labelledby="cards-heading">
                    <div>
                        <h2 id="cards-heading" class="text-xl font-bold text-white">Card preview</h2>
                        <p class="mt-1 text-sm app-muted">Open a card to check its answer before studying.</p>
                    </div>
                    <div v-if="cards.length" class="mt-5 space-y-3">
                        <details v-for="(card, index) in cards" :key="card.id" class="app-surface-soft group p-4">
                            <summary class="flex cursor-pointer list-none items-start justify-between gap-4 font-semibold text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400">
                                <span><span class="mr-2 text-sm app-muted">{{ index + 1 }}.</span>{{ card.front_text }}</span>
                                <span class="shrink-0 text-sm font-medium text-sky-400 group-open:hidden">Show answer</span>
                                <span class="hidden shrink-0 text-sm font-medium text-sky-400 group-open:inline">Hide answer</span>
                            </summary>
                            <div class="mt-4 border-t border-[var(--app-border)] pt-4">
                                <p class="text-xs font-bold uppercase tracking-[0.16em] app-muted">Answer</p>
                                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-200">{{ card.back_text }}</p>
                            </div>
                        </details>
                    </div>
                    <div v-else class="mt-5 rounded-xl border border-dashed border-[var(--app-border)] p-5 text-sm app-muted">
                        This deck has no cards yet.
                        <Link v-if="owner" :href="route('decks.edit', deck.id)" class="ml-1 font-semibold text-sky-400">Add a card</Link>
                    </div>
                </section>
            </div>

            <aside class="space-y-6">
                <section class="app-surface p-5" aria-labelledby="deck-summary-heading">
                    <h2 id="deck-summary-heading" class="font-bold text-white">Deck summary</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-4"><dt class="app-muted">Cards</dt><dd class="font-semibold text-white">{{ cards.length || deck.cards_count || 0 }}</dd></div>
                        <div class="flex items-center justify-between gap-4"><dt class="app-muted">Saves</dt><dd class="font-semibold text-white">{{ deck.favorites_count ?? 0 }}</dd></div>
                        <div class="flex items-center justify-between gap-4"><dt class="app-muted">Visibility</dt><dd class="font-semibold capitalize text-white">{{ deck.visibility }}</dd></div>
                    </dl>
                </section>

                <section v-if="progress" class="app-surface p-5" aria-labelledby="progress-heading">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <h2 id="progress-heading" class="font-bold text-white">Your progress</h2>
                            <p class="mt-2 text-2xl font-bold text-white">{{ progress.mastered_count ?? 0 }} <span class="text-sm font-medium app-muted">mastered</span></p>
                        </div>
                        <span class="text-sm font-semibold text-sky-400">{{ completionRate }}%</span>
                    </div>
                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-800" role="progressbar" :aria-valuenow="completionRate" aria-valuemin="0" aria-valuemax="100" aria-label="Deck mastery">
                        <div class="h-full rounded-full bg-sky-500" :style="{ width: `${completionRate}%` }" />
                    </div>
                    <p class="mt-3 text-sm app-muted">{{ progress.due_count ?? 0 }} due · {{ progress.studied_count ?? 0 }} studied</p>
                </section>

                <section v-if="owner" class="app-surface p-5" aria-labelledby="owner-actions-heading">
                    <h2 id="owner-actions-heading" class="font-bold text-white">Manage deck</h2>
                    <div class="mt-4 grid gap-3">
                        <Link :href="route('decks.edit', deck.id)" class="app-button-secondary inline-flex items-center justify-center gap-2"><AppIcon name="edit" class="h-4 w-4" /> Edit deck</Link>
                        <button ref="deleteTrigger" type="button" class="inline-flex items-center justify-center gap-2 rounded-xl border border-rose-500/40 px-4 py-3 text-sm font-semibold text-rose-300 hover:bg-rose-500/10" @click="openDeleteModal">
                            <AppIcon name="delete" class="h-4 w-4" /> Delete deck
                        </button>
                    </div>
                </section>
            </aside>
        </div>

        <Modal aria-label="Delete deck confirmation" :show="deleteModalOpen" max-width="md" :closeable="!deleteForm.processing" @close="closeDeleteModal">
            <div class="bg-[var(--app-surface)] p-6 text-white">
                <h2 class="text-xl font-bold">Delete “{{ deck.title }}”?</h2>
                <p class="mt-3 text-sm leading-6 app-muted">This permanently removes the deck and its cards. Past session results keep their text, but the deck cannot be restored.</p>
                <p v-if="deleteForm.errors.delete" class="mt-4 text-sm text-rose-300" role="alert">{{ deleteForm.errors.delete }}</p>
                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" class="app-button-secondary" :disabled="deleteForm.processing" @click="closeDeleteModal">Cancel</button>
                    <button type="button" class="rounded-xl bg-rose-700 px-4 py-3 text-sm font-bold text-white hover:bg-rose-600 disabled:opacity-60" :disabled="deleteForm.processing" @click="destroyDeck">{{ deleteForm.processing ? 'Deleting…' : 'Delete deck' }}</button>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
