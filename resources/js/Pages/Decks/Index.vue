<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    decks: Object,
    filters: {
        type: Object,
        default: () => ({}),
    },
});

const search = ref(props.filters.search || '');
const sort = ref(props.filters.sort || 'latest');
const deckGradients = [
    'from-sky-500 via-cyan-500 to-blue-700',
    'from-violet-500 via-fuchsia-500 to-indigo-700',
    'from-emerald-500 via-teal-500 to-cyan-700',
    'from-amber-500 via-orange-500 to-rose-600',
];
const deckGradient = (index) => deckGradients[index % deckGradients.length];

let timeout;

watch(search, (value) => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        router.get(route('decks.index'), { search: value, sort: sort.value }, { preserveState: true, replace: true });
    }, 250);
});

watch(sort, (value) => {
    router.get(route('decks.index'), { search: search.value, sort: value }, { preserveState: true, replace: true });
});
</script>

<template>
    <Head title="My Decks" />

    <AuthenticatedLayout :hide-sidebar="true">
        <template #header>
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-white">My decks</h1>
                    <p class="mt-2 text-sm font-medium text-slate-400">Create, edit, and revisit the decks you own.</p>
                </div>
                <Link :href="route('decks.create')" class="inline-flex items-center justify-center rounded-full bg-sky-500 px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-sky-400">
                    Create deck
                </Link>
            </div>
        </template>

        <div class="space-y-6">
            <section class="app-surface p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="relative w-full lg:max-w-xl">
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search your decks"
                            class="w-full rounded-xl border border-[var(--app-border)] bg-[var(--app-surface-soft)] px-4 py-3 text-sm text-white outline-none transition focus:border-sky-500"
                        />
                    </div>

                    <select
                        v-model="sort"
                        class="rounded-xl border border-[var(--app-border)] bg-[var(--app-surface-soft)] px-4 py-3 text-sm text-white outline-none transition focus:border-sky-500"
                    >
                        <option value="latest">Recently updated</option>
                        <option value="oldest">Oldest first</option>
                        <option value="title">Title A-Z</option>
                    </select>
                </div>
            </section>

            <section v-if="decks.data.length" class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                <article
                    v-for="(deck, index) in decks.data"
                    :key="deck.id"
                    class="relative flex h-full min-h-[360px] flex-col overflow-hidden rounded-[30px] border border-white/10 bg-[#162831] p-6 shadow-[0_22px_70px_rgba(2,12,18,0.24)]"
                >
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.14),transparent_28%)]"></div>
                    <div class="absolute inset-0 bg-gradient-to-br opacity-95" :class="deckGradient(index)"></div>
                    <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(7,17,24,0.08)_0%,rgba(7,17,24,0.32)_42%,rgba(7,17,24,0.72)_100%)]"></div>
                    <div class="flex items-start justify-between gap-4">
                        <div class="relative z-10">
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-white/80">{{ deck.category || 'General' }}</p>
                            <h2 class="mt-3 text-xl font-bold text-white">{{ deck.title }}</h2>
                        </div>
                        <span class="relative z-10 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold text-white/90 backdrop-blur">
                            {{ deck.visibility }}
                        </span>
                    </div>

                    <div class="relative z-10 mt-10 flex h-24 items-end">
                        <div class="rounded-3xl border border-white/12 bg-black/10 px-4 py-3 backdrop-blur-sm">
                            <span class="material-symbols-outlined text-4xl text-white/80">style</span>
                        </div>
                    </div>

                    <div class="relative z-10 mt-6 flex flex-1 flex-col">
                        <p class="line-clamp-3 text-sm leading-6 text-slate-100/85">
                            {{ deck.description || 'No description yet.' }}
                        </p>

                        <div class="mt-6 flex items-center justify-between text-sm text-white/70">
                            <span>{{ deck.cards_count }} cards</span>
                            <span>{{ deck.favorites_count }} saves</span>
                        </div>

                        <div class="mt-auto pt-6">
                            <div class="flex gap-3">
                                <Link :href="route('decks.show', deck.id)" class="flex-1 rounded-2xl bg-white/90 px-4 py-2.5 text-center text-sm font-bold text-slate-950 transition hover:bg-white">
                                    Open
                                </Link>
                                <Link :href="route('decks.edit', deck.id)" class="flex-1 rounded-2xl border border-white/15 bg-white/5 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-white/10">
                                    Edit
                                </Link>
                            </div>
                        </div>
                    </div>
                </article>
            </section>

            <section v-else class="rounded-3xl border border-dashed border-[var(--app-border)] bg-[var(--app-surface)] p-10 text-center">
                <h2 class="text-xl font-bold text-white">No decks found</h2>
                <p class="mt-2 text-sm text-slate-400">Try a different search or create your first deck.</p>
                <Link :href="route('decks.create')" class="mt-6 inline-flex rounded-xl bg-[#0da6f2] px-5 py-3 text-sm font-bold text-white transition hover:brightness-110">
                    Create deck
                </Link>
            </section>

            <section v-if="decks.last_page > 1" class="app-surface flex items-center justify-between p-4 text-sm text-slate-400">
                <Link v-if="decks.prev_page_url" :href="decks.prev_page_url" class="rounded-xl border border-[var(--app-border)] px-4 py-2 font-semibold text-white transition hover:bg-slate-700/40">
                    Previous
                </Link>
                <div v-else />

                <span>Page {{ decks.current_page }} of {{ decks.last_page }}</span>

                <Link v-if="decks.next_page_url" :href="decks.next_page_url" class="rounded-xl border border-[var(--app-border)] px-4 py-2 font-semibold text-white transition hover:bg-slate-700/40">
                    Next
                </Link>
                <div v-else />
            </section>
        </div>
    </AuthenticatedLayout>
</template>
