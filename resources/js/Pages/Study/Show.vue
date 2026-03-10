<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    deck: Object,
    progress: Object,
});

const form = useForm({});

const startStudy = () => {
    form.post(route('study.start', props.deck.id));
};
</script>

<template>
    <Head :title="`Study ${deck.title}`" />

    <AuthenticatedLayout :hide-sidebar="true">
        <template #header>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h1 class="app-title">Study deck</h1>
                    <p class="mt-2 text-sm font-medium app-muted">Start a session for {{ deck.title }}.</p>
                </div>
                <Link :href="route('decks.show', deck.id)" class="text-sm font-semibold text-sky-400 hover:text-sky-300 transition">
                    Back to deck
                </Link>
            </div>
        </template>

        <div class="grid gap-8 xl:grid-cols-[1.2fr_0.8fr]">
            <section class="overflow-hidden rounded-[34px] border border-cyan-300/15 bg-[linear-gradient(145deg,#13232c_0%,#1b3340_52%,#0da6f2_100%)] p-8 shadow-[0_24px_70px_rgba(13,166,242,0.18)]">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-white/75">{{ deck.category || 'General' }}</p>
                <h2 class="mt-4 text-3xl font-extrabold text-white">{{ deck.title }}</h2>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-cyan-100/80">
                    {{ deck.description || 'No description yet.' }}
                </p>

                <div class="mt-8 grid gap-4 md:grid-cols-3">
                    <div class="rounded-[28px] border border-white/12 bg-white/10 p-5 backdrop-blur">
                        <p class="text-sm text-white/70">Cards in session</p>
                        <p class="mt-2 text-3xl font-extrabold text-white">{{ deck.cards.length }}</p>
                    </div>
                    <div class="rounded-[28px] border border-white/12 bg-white/10 p-5 backdrop-blur">
                        <p class="text-sm text-white/70">Studied before</p>
                        <p class="mt-2 text-3xl font-extrabold text-white">{{ progress.studied_count }}</p>
                    </div>
                    <div class="rounded-[28px] border border-white/12 bg-white/10 p-5 backdrop-blur">
                        <p class="text-sm text-white/70">Due now</p>
                        <p class="mt-2 text-3xl font-extrabold text-white">{{ progress.due_count }}</p>
                    </div>
                </div>
            </section>

            <aside class="app-surface rounded-[32px] p-8">
                <h2 class="text-xl font-bold text-white">Session rules</h2>
                <ul class="mt-6 space-y-3 text-sm leading-6 app-muted">
                    <li>Reveal the answer, then mark whether you knew it.</li>
                    <li>Correct answers earn XP and improve your card mastery.</li>
                    <li>The deck must have at least one card to begin.</li>
                </ul>

                <form @submit.prevent="startStudy" class="mt-8">
                    <button type="submit" :disabled="form.processing || deck.cards.length === 0" class="app-button-primary w-full disabled:opacity-60">
                        Start session
                    </button>
                </form>

                <p v-if="form.errors.deck" class="mt-4 text-sm text-rose-400">
                    {{ form.errors.deck }}
                </p>

                <p v-if="deck.cards.length === 0" class="mt-4 text-sm text-rose-400">
                    Add at least one card before studying this deck.
                </p>
            </aside>
        </div>
    </AuthenticatedLayout>
</template>
