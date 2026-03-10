<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    deck: Object,
});

const form = useForm({
    title: props.deck.title,
    description: props.deck.description ?? '',
    category: props.deck.category ?? '',
    visibility: props.deck.visibility,
    cards: props.deck.cards.map((card) => ({
        id: card.id,
        front_text: card.front_text,
        back_text: card.back_text,
    })),
});

const addCard = () => {
    form.cards.push({ front_text: '', back_text: '' });
};

const removeCard = (index) => {
    if (form.cards.length > 1) {
        form.cards.splice(index, 1);
    }
};

const submit = () => {
    form
        .transform((data) => ({
            ...data,
            cards: data.cards.filter((card) => card.front_text.trim() || card.back_text.trim()),
        }))
        .put(route('decks.update', props.deck.id));
};
</script>

<template>
    <Head :title="`Edit ${deck.title}`" />

    <AuthenticatedLayout :hide-sidebar="true">
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h1 class="app-title">Edit deck</h1>
                    <p class="mt-2 text-sm font-medium app-muted">Update details, cards, and visibility.</p>
                </div>
                <Link :href="route('decks.show', deck.id)" class="text-sm font-semibold text-sky-400 hover:text-sky-300 transition">
                    Back to deck
                </Link>
            </div>
        </template>

        <form @submit.prevent="submit" class="grid gap-8 xl:grid-cols-[1.1fr_0.9fr]">
            <section class="space-y-6">
                <div class="app-surface rounded-[28px] p-6">
                    <h2 class="text-xl font-bold text-white">Deck details</h2>

                    <div class="mt-6 grid gap-5">
                        <div>
                            <label class="text-sm font-semibold text-[#d7e7ef]">Title</label>
                            <input v-model="form.title" type="text" class="mt-2 w-full rounded-2xl border border-[var(--app-border)] bg-[var(--app-surface-soft)] px-4 py-3 text-sm text-white outline-none focus:border-[var(--app-primary)]" />
                            <p v-if="form.errors.title" class="mt-2 text-sm text-rose-400">{{ form.errors.title }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-semibold text-[#d7e7ef]">Description</label>
                            <textarea v-model="form.description" rows="5" class="mt-2 w-full rounded-2xl border border-[var(--app-border)] bg-[var(--app-surface-soft)] px-4 py-3 text-sm text-white outline-none focus:border-[var(--app-primary)]" />
                            <p v-if="form.errors.description" class="mt-2 text-sm text-rose-400">{{ form.errors.description }}</p>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label class="text-sm font-semibold text-[#d7e7ef]">Category</label>
                                <input v-model="form.category" type="text" class="mt-2 w-full rounded-2xl border border-[var(--app-border)] bg-[var(--app-surface-soft)] px-4 py-3 text-sm text-white outline-none focus:border-[var(--app-primary)]" />
                                <p v-if="form.errors.category" class="mt-2 text-sm text-rose-400">{{ form.errors.category }}</p>
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-[#d7e7ef]">Visibility</label>
                                <select v-model="form.visibility" class="mt-2 w-full rounded-2xl border border-[var(--app-border)] bg-[var(--app-surface-soft)] px-4 py-3 text-sm text-white outline-none focus:border-[var(--app-primary)]">
                                    <option value="public">Public</option>
                                    <option value="private">Private</option>
                                </select>
                                <p v-if="form.errors.visibility" class="mt-2 text-sm text-rose-400">{{ form.errors.visibility }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="app-surface rounded-[28px] p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-white">Cards</h2>
                            <p class="mt-1 text-sm app-muted">Keep the deck accurate and study-ready.</p>
                        </div>
                        <button type="button" @click="addCard" class="app-button-secondary">
                            Add card
                        </button>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div v-for="(card, index) in form.cards" :key="card.id ?? `new-${index}`" class="app-surface-soft rounded-3xl p-5">
                            <div class="flex items-center justify-between gap-4">
                                <p class="text-sm font-semibold text-white">Card {{ index + 1 }}</p>
                                <button type="button" @click="removeCard(index)" class="text-sm font-semibold app-muted transition hover:text-white">
                                    Remove
                                </button>
                            </div>

                            <div class="mt-4 grid gap-4 md:grid-cols-2">
                                <div>
                                    <label class="text-sm font-semibold text-[#d7e7ef]">Front</label>
                                    <textarea v-model="card.front_text" rows="3" class="mt-2 w-full rounded-2xl border border-[var(--app-border)] bg-[#13232c] px-4 py-3 text-sm text-white outline-none focus:border-[var(--app-primary)]" />
                                    <p v-if="form.errors[`cards.${index}.front_text`]" class="mt-2 text-sm text-rose-400">
                                        {{ form.errors[`cards.${index}.front_text`] }}
                                    </p>
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-[#d7e7ef]">Back</label>
                                    <textarea v-model="card.back_text" rows="3" class="mt-2 w-full rounded-2xl border border-[var(--app-border)] bg-[#13232c] px-4 py-3 text-sm text-white outline-none focus:border-[var(--app-primary)]" />
                                    <p v-if="form.errors[`cards.${index}.back_text`]" class="mt-2 text-sm text-rose-400">
                                        {{ form.errors[`cards.${index}.back_text`] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <aside class="space-y-6">
                <div class="app-surface rounded-[28px] p-6">
                    <h2 class="text-xl font-bold text-white">Save changes</h2>
                    <p class="mt-3 text-sm leading-6 app-muted">
                        Changes apply immediately to the deck and its cards.
                    </p>

                    <div class="mt-6 space-y-3">
                        <button type="submit" :disabled="form.processing" class="app-button-primary w-full disabled:opacity-60">
                            Update deck
                        </button>
                        <Link :href="route('decks.show', deck.id)" class="app-button-secondary block w-full text-center">
                            Cancel
                        </Link>
                    </div>
                </div>
            </aside>
        </form>
    </AuthenticatedLayout>
</template>
