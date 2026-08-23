<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppIcon from '@/Components/AppIcon.vue';

const props = defineProps({
    deck: { type: Object, required: true },
    session: { type: Object, required: true },
    card: { type: Object, required: true },
    total: { type: Number, required: true },
    // Inertia payload keys mirror the backend response contract.
    // eslint-disable-next-line vue/prop-name-casing
    current_index: { type: Number, required: true },
    // eslint-disable-next-line vue/prop-name-casing
    answered_count: { type: Number, required: true },
});

const isRevealed = ref(false);
const answerLocked = ref(false);
const form = useForm({ card_id: props.card.id, result: '' });
const progressPercent = computed(() => props.total ? Math.round((props.answered_count / props.total) * 100) : 0);
const remaining = computed(() => Math.max(props.total - props.answered_count, 0));

const revealAnswer = () => {
    if (!form.processing) isRevealed.value = true;
};

const submitAnswer = (result) => {
    if (!isRevealed.value || form.processing || answerLocked.value) return;

    answerLocked.value = true;
    form.card_id = props.card.id;
    form.result = result;
    form.post(route('study.answer', [props.deck.id, props.session.id]), {
        preserveScroll: true,
        onError: () => {
            answerLocked.value = false;
        },
        onFinish: () => {
            answerLocked.value = false;
        },
    });
};

const handleKeydown = (event) => {
    if (event.repeat || event.defaultPrevented || form.processing) return;

    const target = event.target;
    const isTyping = target instanceof HTMLElement && (
        ['INPUT', 'TEXTAREA', 'SELECT'].includes(target.tagName) || target.isContentEditable
    );
    const isInteractive = target instanceof HTMLElement && Boolean(target.closest('button, a'));

    if (isTyping) return;

    if (event.code === 'Space' && !isInteractive) {
        event.preventDefault();
        isRevealed.value = !isRevealed.value;
        return;
    }

    if (!isRevealed.value) return;
    if (event.code === 'Digit1') {
        event.preventDefault();
        submitAnswer('didnt_know');
    }
    if (event.code === 'Digit2') {
        event.preventDefault();
        submitAnswer('knew');
    }
};

watch(() => props.card.id, (cardId) => {
    isRevealed.value = false;
    answerLocked.value = false;
    form.card_id = cardId;
    form.result = '';
    form.clearErrors();
});

onMounted(() => window.addEventListener('keydown', handleKeydown));
onUnmounted(() => window.removeEventListener('keydown', handleKeydown));
</script>

<template>
    <Head :title="`Studying ${deck.title}`" />

    <div class="min-h-screen bg-[var(--app-bg)] text-white">
        <header class="border-b border-[var(--app-border)] bg-[var(--app-bg)]/95">
            <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div class="min-w-0">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-sky-400">Study session</p>
                    <h1 class="mt-1 truncate text-lg font-bold text-white sm:text-xl">{{ deck.title }}</h1>
                </div>
                <Link :href="route('decks.show', deck.id)" class="app-button-secondary shrink-0">Exit</Link>
            </div>
        </header>

        <main class="mx-auto max-w-5xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <section class="app-surface p-5 sm:p-6" aria-labelledby="study-progress-heading">
                <div class="flex items-end justify-between gap-4 text-sm">
                    <div>
                        <h2 id="study-progress-heading" class="font-semibold text-white">Card {{ current_index }} of {{ total }}</h2>
                        <p class="mt-1 app-muted">{{ remaining }} remaining</p>
                    </div>
                    <span class="font-semibold text-sky-400">{{ progressPercent }}%</span>
                </div>
                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-800" role="progressbar" :aria-valuenow="progressPercent" aria-valuemin="0" aria-valuemax="100" aria-label="Session progress">
                    <div class="h-full rounded-full bg-sky-500 transition-[width] motion-reduce:transition-none" :style="{ width: `${progressPercent}%` }" />
                </div>
            </section>

            <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_18rem]">
                <section aria-labelledby="card-side-label">
                    <button
                        type="button"
                        class="study-card app-surface flex min-h-[24rem] w-full flex-col p-6 text-left transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 sm:min-h-[28rem] sm:p-8"
                        :class="isRevealed ? 'border-sky-500/40 bg-sky-500/5' : 'hover:border-sky-500/40'"
                        :aria-expanded="isRevealed"
                        aria-controls="study-card-content"
                        @click="isRevealed = !isRevealed"
                    >
                        <div class="flex items-center justify-between gap-4">
                            <p id="card-side-label" class="text-xs font-bold uppercase tracking-[0.2em] text-sky-400">{{ isRevealed ? 'Answer' : 'Prompt' }}</p>
                            <span class="inline-flex items-center gap-2 text-xs font-semibold app-muted"><AppIcon name="rotate" class="h-4 w-4" /> {{ isRevealed ? 'Show prompt' : 'Show answer' }}</span>
                        </div>
                        <div id="study-card-content" class="flex flex-1 items-center justify-center py-8" aria-live="polite">
                            <p v-if="isRevealed" class="max-w-2xl whitespace-pre-line text-center text-xl font-semibold leading-relaxed text-white sm:text-2xl">{{ card.back_text }}</p>
                            <p v-else class="max-w-2xl whitespace-pre-line text-center text-2xl font-bold leading-snug text-white sm:text-4xl">{{ card.front_text }}</p>
                        </div>
                        <p class="text-center text-xs font-semibold uppercase tracking-[0.16em] app-muted">Tap the card or press Space</p>
                    </button>
                </section>

                <aside class="space-y-4" aria-label="Answer controls">
                    <div v-if="!isRevealed" class="app-surface p-5">
                        <h2 class="font-bold text-white">Think of the answer</h2>
                        <p class="mt-2 text-sm leading-6 app-muted">Commit to a guess before revealing the back of the card.</p>
                        <button type="button" class="app-button-primary mt-5 w-full" @click="revealAnswer">Reveal answer</button>
                    </div>

                    <div v-else class="space-y-3">
                        <p class="text-sm font-semibold text-white">How did you do?</p>
                        <button type="button" class="w-full rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-left hover:border-rose-400 disabled:opacity-60" :disabled="form.processing || answerLocked" @click="submitAnswer('didnt_know')">
                            <span class="block font-bold text-rose-200">Didn’t know</span>
                            <span class="mt-1 block text-sm text-rose-100/70">Review it again sooner</span>
                            <span class="mt-2 block text-xs font-semibold text-rose-200/70">Press 1</span>
                        </button>
                        <button type="button" class="w-full rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-4 text-left hover:border-emerald-400 disabled:opacity-60" :disabled="form.processing || answerLocked" @click="submitAnswer('knew')">
                            <span class="block font-bold text-emerald-200">Knew it</span>
                            <span class="mt-1 block text-sm text-emerald-100/70">Space the next review out</span>
                            <span class="mt-2 block text-xs font-semibold text-emerald-200/70">Press 2</span>
                        </button>
                    </div>

                    <p v-if="form.errors.card_id || form.errors.result" class="rounded-xl bg-rose-500/10 p-4 text-sm text-rose-200" role="alert">{{ form.errors.card_id || form.errors.result }}</p>
                    <p v-if="form.processing" class="text-center text-sm app-muted" aria-live="polite">Saving answer…</p>
                </aside>
            </div>
        </main>
    </div>
</template>

<style scoped>
@media (prefers-reduced-motion: reduce) {
    .study-card,
    .study-card * {
        transition-duration: 0.01ms !important;
    }
}
</style>
