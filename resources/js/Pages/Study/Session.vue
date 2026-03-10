<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    deck: Object,
    session: Object,
    card: Object,
    total: Number,
    current_index: Number,
    answered_count: Number,
});

const isRevealed = ref(false);

const form = useForm({
    card_id: props.card.id,
    result: '',
});

const submitAnswer = (result) => {
    if (!isRevealed.value || form.processing) {
        return;
    }

    form.transform((data) => ({
        ...data,
        card_id: props.card.id,
        result,
    })).post(route('study.answer', [props.deck.id, props.session.id]));
};

const handleKeydown = (event) => {
    if (event.code === 'Space') {
        event.preventDefault();
        isRevealed.value = !isRevealed.value;
    }

    if (!isRevealed.value) {
        return;
    }

    if (event.code === 'Digit1') submitAnswer('didnt_know');
    if (event.code === 'Digit2') submitAnswer('knew');
};

onMounted(() => window.addEventListener('keydown', handleKeydown));
onUnmounted(() => window.removeEventListener('keydown', handleKeydown));
</script>

<template>
    <Head :title="`Studying ${deck.title}`" />

    <div class="min-h-screen bg-[var(--app-bg)] font-['Lexend',sans-serif] text-white">
        <header class="border-b border-[var(--app-border)] bg-[#101c22]/90 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-5 sm:px-6 lg:px-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.24em] text-sky-400">Study session</p>
                    <h1 class="mt-2 text-2xl font-extrabold text-white">{{ deck.title }}</h1>
                </div>
                <Link :href="route('decks.show', deck.id)" class="app-button-secondary">
                    Exit
                </Link>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="app-surface overflow-hidden rounded-[34px] p-6 md:p-8">
                <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                    <div>
                        <p class="text-sm app-muted">Card {{ current_index }} of {{ total }}</p>
                        <p class="mt-2 text-sm text-[#7fa0af]">{{ answered_count }} answered so far</p>
                    </div>
                    <div class="text-sm app-muted">{{ total - current_index + 1 }} remaining</div>
                </div>

                <div class="mt-5 h-2 overflow-hidden rounded-full bg-[#12232b]">
                    <div class="h-full rounded-full bg-[var(--app-primary)]" :style="{ width: `${(answered_count / total) * 100}%` }" />
                </div>

                <div class="mt-10 grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
                    <div class="relative [perspective:1800px]">
                        <div class="absolute inset-0 rounded-[34px] bg-[radial-gradient(circle_at_center,rgba(13,166,242,0.22),transparent_68%)] blur-2xl"></div>
                        <button
                            type="button"
                            @click="isRevealed = !isRevealed"
                            class="study-card relative h-[460px] w-full rounded-[34px] text-left transition-transform duration-700"
                            :class="{ 'is-flipped': isRevealed }"
                        >
                            <div class="study-card-face study-card-front overflow-hidden rounded-[34px] border border-cyan-300/20 bg-[linear-gradient(160deg,#0da6f2_0%,#4f46e5_56%,#101c22_100%)] p-8 shadow-[0_28px_80px_rgba(13,166,242,0.25)]">
                                <div class="flex h-full flex-col justify-between">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <p class="text-xs font-black uppercase tracking-[0.28em] text-white/70">Front</p>
                                            <p class="mt-3 max-w-sm text-3xl font-black leading-tight text-white sm:text-4xl">{{ card.front_text }}</p>
                                        </div>
                                        <span class="material-symbols-outlined rounded-2xl bg-white/15 p-3 text-white">style</span>
                                    </div>
                                    <div class="space-y-4">
                                        <div class="h-2 w-full overflow-hidden rounded-full bg-white/15">
                                            <div class="h-full w-1/2 rounded-full bg-white/80"></div>
                                        </div>
                                        <p class="text-xs font-bold uppercase tracking-[0.24em] text-white/70">Tap or press space to flip</p>
                                    </div>
                                </div>
                            </div>

                            <div class="study-card-face study-card-back overflow-hidden rounded-[34px] border border-cyan-300/20 bg-[linear-gradient(160deg,#13232c_0%,#1f3842_48%,#0da6f2_100%)] p-8 shadow-[0_28px_80px_rgba(13,166,242,0.22)]">
                                <div class="flex h-full flex-col justify-between">
                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.28em] text-cyan-100/70">Back</p>
                                        <p class="mt-4 text-lg leading-8 text-white/95 sm:text-xl">{{ card.back_text }}</p>
                                    </div>
                                    <div class="rounded-[28px] border border-white/15 bg-white/10 px-5 py-4 backdrop-blur">
                                        <p class="text-xs font-black uppercase tracking-[0.24em] text-cyan-100/70">Decide now</p>
                                        <p class="mt-2 text-sm text-white/85">Did you know it confidently, or should it come back soon?</p>
                                    </div>
                                </div>
                            </div>
                        </button>
                    </div>

                    <aside class="space-y-4">
                        <div class="rounded-[30px] border border-[var(--app-border)] bg-[linear-gradient(180deg,rgba(255,255,255,0.06),rgba(255,255,255,0)),var(--app-surface-soft)] p-6">
                            <p class="text-xs font-black uppercase tracking-[0.24em] text-[var(--app-secondary)]">Session flow</p>
                            <ul class="mt-4 space-y-3 text-sm leading-6 text-[var(--app-text-muted)]">
                                <li>Reveal each answer only after you’ve committed to a guess.</li>
                                <li>Press <span class="font-bold text-white">1</span> for “didn’t know” and <span class="font-bold text-white">2</span> for “knew it”.</li>
                                <li>Correct answers improve mastery and earn XP.</li>
                            </ul>
                        </div>

                        <div v-if="!isRevealed" class="rounded-[30px] border border-dashed border-[var(--app-border-strong)] bg-[var(--app-surface-soft)]/55 p-6 text-center">
                            <button @click="isRevealed = true" class="app-button-primary w-full">
                                Reveal answer
                            </button>
                            <p class="mt-4 text-xs font-bold uppercase tracking-[0.22em] text-[var(--app-text-soft)]">Press space to reveal</p>
                        </div>

                        <div v-else class="grid gap-4">
                            <button
                                @click="submitAnswer('didnt_know')"
                                :disabled="form.processing"
                                class="rounded-[30px] border border-rose-400/30 bg-[linear-gradient(145deg,rgba(251,113,133,0.2),rgba(251,113,133,0.06))] px-6 py-5 text-left transition hover:-translate-y-0.5 hover:border-rose-300 disabled:opacity-60"
                            >
                                <span class="block text-sm font-black uppercase tracking-[0.22em] text-rose-200">Didn’t know it</span>
                                <span class="mt-3 block text-sm text-rose-100/75">Bring this card back soon and reinforce it again.</span>
                            </button>
                            <button
                                @click="submitAnswer('knew')"
                                :disabled="form.processing"
                                class="rounded-[30px] border border-emerald-400/30 bg-[linear-gradient(145deg,rgba(45,212,191,0.22),rgba(45,212,191,0.08))] px-6 py-5 text-left transition hover:-translate-y-0.5 hover:border-emerald-300 disabled:opacity-60"
                            >
                                <span class="block text-sm font-black uppercase tracking-[0.22em] text-emerald-200">I knew it</span>
                                <span class="mt-3 block text-sm text-emerald-100/75">Earn XP, strengthen recall, and push this further out.</span>
                            </button>
                        </div>
                    </aside>
                </div>
            </div>
        </main>
    </div>
</template>

<style scoped>
.study-card {
    transform-style: preserve-3d;
}

.study-card.is-flipped {
    transform: rotateY(180deg);
}

.study-card-face {
    position: absolute;
    inset: 0;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
}

.study-card-back {
    transform: rotateY(180deg);
}
</style>
