<script setup>
import { Link } from '@inertiajs/vue3';
import AppIcon from '@/Components/AppIcon.vue';

defineProps({
    deck: {
        type: Object,
        required: true,
    },
    index: {
        type: Number,
        default: 0,
    },
    topBadge: {
        type: String,
        default: '',
    },
    metaLeft: {
        type: String,
        default: '',
    },
    metaRight: {
        type: String,
        default: '',
    },
    primaryHref: {
        type: String,
        required: true,
    },
    primaryLabel: {
        type: String,
        required: true,
    },
    secondaryHref: {
        type: String,
        default: '',
    },
    secondaryLabel: {
        type: String,
        default: '',
    },
});

const deckGradients = [
    'from-sky-500 via-cyan-500 to-blue-700',
    'from-violet-500 via-fuchsia-500 to-indigo-700',
    'from-emerald-500 via-teal-500 to-cyan-700',
    'from-amber-500 via-orange-500 to-rose-600',
];

const deckGradient = (index) => deckGradients[index % deckGradients.length];
</script>

<template>
    <article
        class="relative flex h-full min-h-[330px] flex-col overflow-hidden rounded-[var(--app-radius-lg)] border border-white/10 bg-[#162831] p-6 shadow-[var(--app-shadow-md)]"
    >
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.14),transparent_28%)]"></div>
        <div class="absolute inset-0 bg-gradient-to-br opacity-95" :class="deckGradient(index)"></div>
        <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(7,17,24,0.08)_0%,rgba(7,17,24,0.32)_42%,rgba(7,17,24,0.72)_100%)]"></div>
        <div class="flex items-start justify-between gap-4">
            <div class="relative z-10">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-white/80">{{ deck.category || 'General' }}</p>
                <h2 class="mt-3 text-xl font-bold text-white">{{ deck.title }}</h2>
            </div>
            <span
                v-if="topBadge"
                class="relative z-10 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-white/90 backdrop-blur"
            >
                {{ topBadge }}
            </span>
        </div>

        <div class="relative z-10 mt-10 flex h-24 items-end">
            <div class="rounded-xl border border-white/10 bg-black/10 p-3 backdrop-blur-sm">
                <AppIcon name="cards" class="h-8 w-8 text-white/80" />
            </div>
        </div>

        <div class="relative z-10 mt-6 flex flex-1 flex-col">
            <p class="line-clamp-3 text-sm leading-6 text-slate-100/85">
                {{ deck.description || 'No description yet.' }}
            </p>

            <div class="mt-6 flex items-center justify-between text-sm text-white/70">
                <span>{{ metaLeft }}</span>
                <span>{{ metaRight }}</span>
            </div>

            <div class="mt-auto pt-6">
                <slot name="actions">
                    <div class="flex gap-3">
                        <Link
                            :href="primaryHref"
                            class="flex-1 rounded-lg bg-white/90 px-4 py-2.5 text-center text-sm font-bold text-slate-950 transition hover:bg-white"
                        >
                            {{ primaryLabel }}
                        </Link>
                        <Link
                            v-if="secondaryHref && secondaryLabel"
                            :href="secondaryHref"
                            class="flex-1 rounded-lg border border-white/15 bg-white/5 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-white/10"
                        >
                            {{ secondaryLabel }}
                        </Link>
                    </div>
                </slot>
            </div>
        </div>
    </article>
</template>
