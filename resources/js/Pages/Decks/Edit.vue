<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppIcon from '@/Components/AppIcon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({ deck: { type: Object, required: true } });
const clientError = ref('');
const form = useForm({
    title: props.deck.title,
    description: props.deck.description ?? '',
    category: props.deck.category ?? '',
    visibility: props.deck.visibility ?? 'private',
    cards: (props.deck.cards ?? []).length
        ? props.deck.cards.map((card) => ({ id: card.id, front_text: card.front_text, back_text: card.back_text }))
        : [{ front_text: '', back_text: '' }],
});

const addCard = () => form.cards.push({ front_text: '', back_text: '' });
const removeCard = (index) => {
    if (form.cards.length > 1) form.cards.splice(index, 1);
};
const moveCard = (index, offset) => {
    const target = index + offset;
    if (target < 0 || target >= form.cards.length) return;
    const [card] = form.cards.splice(index, 1);
    form.cards.splice(target, 0, card);
};

const submit = () => {
    clientError.value = '';
    form.clearErrors();
    const cards = form.cards.filter((card) => card.front_text.trim() || card.back_text.trim());
    const incompleteIndex = cards.findIndex((card) => !card.front_text.trim() || !card.back_text.trim());

    if (!cards.length) {
        clientError.value = 'Keep at least one card with both a front and an answer.';
        return;
    }
    if (incompleteIndex !== -1) {
        clientError.value = `Complete both sides of card ${incompleteIndex + 1} before saving.`;
        return;
    }

    form.transform((data) => ({ ...data, cards })).put(route('decks.update', props.deck.id), {
        preserveScroll: true,
        onError: () => {
            clientError.value = 'Some details need your attention. Review the highlighted fields.';
        },
    });
};
</script>

<template>
    <Head :title="`Edit ${deck.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="app-title">Edit deck</h1>
                    <p class="mt-2 text-sm app-muted">Update the details or change the order of your cards.</p>
                </div>
                <Link :href="route('decks.show', deck.id)" class="text-sm font-semibold text-sky-400 hover:text-sky-300">Back to deck</Link>
            </div>
        </template>

        <form class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_18rem]" novalidate @submit.prevent="submit">
            <div class="space-y-6">
                <section class="app-surface p-5 sm:p-6" aria-labelledby="details-heading">
                    <h2 id="details-heading" class="text-xl font-bold text-white">Deck details</h2>
                    <div class="mt-5 grid gap-5">
                        <div>
                            <label for="deck-title" class="block text-sm font-semibold text-slate-200">Title</label>
                            <input id="deck-title" v-model="form.title" type="text" required maxlength="255" autocomplete="off" class="app-input mt-2 w-full" :aria-invalid="Boolean(form.errors.title)" :aria-describedby="form.errors.title ? 'deck-title-error' : undefined" />
                            <p id="deck-title-error" v-if="form.errors.title" class="mt-2 text-sm text-rose-300">{{ form.errors.title }}</p>
                        </div>
                        <div>
                            <label for="deck-description" class="block text-sm font-semibold text-slate-200">Description <span class="font-normal app-muted">(optional)</span></label>
                            <textarea id="deck-description" v-model="form.description" rows="4" maxlength="1000" class="app-input mt-2 w-full" :aria-invalid="Boolean(form.errors.description)" :aria-describedby="form.errors.description ? 'deck-description-error' : undefined" />
                            <p id="deck-description-error" v-if="form.errors.description" class="mt-2 text-sm text-rose-300">{{ form.errors.description }}</p>
                        </div>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="deck-category" class="block text-sm font-semibold text-slate-200">Category <span class="font-normal app-muted">(optional)</span></label>
                                <input id="deck-category" v-model="form.category" type="text" maxlength="80" autocomplete="off" class="app-input mt-2 w-full" :aria-invalid="Boolean(form.errors.category)" :aria-describedby="form.errors.category ? 'deck-category-error' : undefined" />
                                <p id="deck-category-error" v-if="form.errors.category" class="mt-2 text-sm text-rose-300">{{ form.errors.category }}</p>
                            </div>
                            <div>
                                <label for="deck-visibility" class="block text-sm font-semibold text-slate-200">Who can see it?</label>
                                <select id="deck-visibility" v-model="form.visibility" class="app-input mt-2 w-full" :aria-invalid="Boolean(form.errors.visibility)" :aria-describedby="form.errors.visibility ? 'deck-visibility-help deck-visibility-error' : 'deck-visibility-help'">
                                    <option value="public">Everyone</option>
                                    <option value="private">Only me</option>
                                </select>
                                <p id="deck-visibility-help" class="mt-2 text-xs app-muted">Public decks appear in Community.</p>
                                <p id="deck-visibility-error" v-if="form.errors.visibility" class="mt-2 text-sm text-rose-300">{{ form.errors.visibility }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="app-surface p-5 sm:p-6" aria-labelledby="cards-heading">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 id="cards-heading" class="text-xl font-bold text-white">Cards</h2>
                            <p class="mt-1 text-sm app-muted">Order here is the order used for full-deck practice.</p>
                        </div>
                        <button type="button" class="app-button-secondary inline-flex items-center gap-2" @click="addCard"><AppIcon name="plus" class="h-4 w-4" /> Add card</button>
                    </div>

                    <div class="mt-5 space-y-4">
                        <fieldset v-for="(card, index) in form.cards" :key="card.id ?? `new-${index}`" class="app-surface-soft p-4 sm:p-5">
                            <legend class="sr-only">Card {{ index + 1 }}</legend>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <p aria-hidden="true" class="text-sm font-semibold text-white">Card {{ index + 1 }}</p>
                                <div class="flex items-center gap-1">
                                    <button type="button" class="rounded-lg p-2 app-muted hover:bg-white/5 hover:text-white disabled:opacity-30" :disabled="index === 0" :aria-label="`Move card ${index + 1} up`" @click="moveCard(index, -1)"><AppIcon name="arrow-up" class="h-4 w-4" /></button>
                                    <button type="button" class="rounded-lg p-2 app-muted hover:bg-white/5 hover:text-white disabled:opacity-30" :disabled="index === form.cards.length - 1" :aria-label="`Move card ${index + 1} down`" @click="moveCard(index, 1)"><AppIcon name="arrow-down" class="h-4 w-4" /></button>
                                    <button type="button" class="rounded-lg px-2 py-1.5 text-sm font-semibold text-rose-300 hover:bg-rose-500/10 disabled:opacity-30" :disabled="form.cards.length === 1" :aria-label="`Remove card ${index + 1}`" @click="removeCard(index)">Remove</button>
                                </div>
                            </div>
                            <div class="mt-4 grid gap-4 md:grid-cols-2">
                                <div>
                                    <label :for="`card-${index}-front`" class="block text-sm font-semibold text-slate-200">Prompt</label>
                                    <textarea :id="`card-${index}-front`" v-model="card.front_text" rows="3" class="app-input mt-2 w-full" :aria-invalid="Boolean(form.errors[`cards.${index}.front_text`])" :aria-describedby="form.errors[`cards.${index}.front_text`] ? `card-${index}-front-error` : undefined" />
                                    <p :id="`card-${index}-front-error`" v-if="form.errors[`cards.${index}.front_text`]" class="mt-2 text-sm text-rose-300">{{ form.errors[`cards.${index}.front_text`] }}</p>
                                </div>
                                <div>
                                    <label :for="`card-${index}-back`" class="block text-sm font-semibold text-slate-200">Answer</label>
                                    <textarea :id="`card-${index}-back`" v-model="card.back_text" rows="3" class="app-input mt-2 w-full" :aria-invalid="Boolean(form.errors[`cards.${index}.back_text`])" :aria-describedby="form.errors[`cards.${index}.back_text`] ? `card-${index}-back-error` : undefined" />
                                    <p :id="`card-${index}-back-error`" v-if="form.errors[`cards.${index}.back_text`]" class="mt-2 text-sm text-rose-300">{{ form.errors[`cards.${index}.back_text`] }}</p>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                </section>
            </div>

            <aside class="xl:sticky xl:top-28 xl:self-start">
                <div class="app-surface p-5">
                    <h2 class="font-bold text-white">Save changes</h2>
                    <p class="mt-2 text-sm leading-6 app-muted">Removing a card takes it out of future sessions. Past results keep a text snapshot.</p>
                    <p v-if="clientError || form.errors.cards" class="mt-4 rounded-lg bg-rose-500/10 p-3 text-sm text-rose-200" role="alert">{{ clientError || form.errors.cards }}</p>
                    <div class="mt-5 grid gap-3">
                        <button type="submit" :disabled="form.processing" class="app-button-primary w-full disabled:opacity-60">{{ form.processing ? 'Saving…' : 'Save changes' }}</button>
                        <Link :href="route('decks.show', deck.id)" class="app-button-secondary text-center">Cancel</Link>
                    </div>
                </div>
            </aside>
        </form>
    </AuthenticatedLayout>
</template>
