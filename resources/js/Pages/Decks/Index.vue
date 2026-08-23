<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppIcon from '@/Components/AppIcon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useFilteredIndexNavigation } from '@/Composables/useFilteredIndexNavigation';

const props = defineProps({
    decks: { type: Object, required: true },
    filters: { type: Object, default: () => ({ search: '', sort: 'latest' }) },
});

const filterString = (value, fallback = '') => typeof value === 'string' ? value : fallback;
const search = ref(filterString(props.filters.search));
const sort = ref(filterString(props.filters.sort, 'latest'));
const hasFilters = computed(() => Boolean(search.value) || sort.value !== 'latest');

const { isNavigating, performVisit, debouncedVisit } = useFilteredIndexNavigation({
    routeName: 'decks.index',
    params: () => ({ search: search.value, sort: sort.value }),
    only: ['decks', 'filters'],
});

watch(search, () => debouncedVisit());
watch(sort, () => performVisit());

const clearFilters = () => {
    search.value = '';
    sort.value = 'latest';
};
</script>

<template>
    <Head title="My Decks" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="app-title">My decks</h1>
                    <p class="mt-2 text-sm app-muted">Create, edit, and study decks you own.</p>
                </div>
                <Link :href="route('decks.create')" class="app-button-primary inline-flex items-center justify-center gap-2 self-start sm:self-auto">
                    <AppIcon name="plus" class="h-4 w-4" /> Create deck
                </Link>
            </div>
        </template>

        <div class="space-y-6">
            <section class="app-surface p-5" aria-labelledby="deck-filters-heading">
                <h2 id="deck-filters-heading" class="sr-only">Filter your decks</h2>
                <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_14rem_auto] md:items-end">
                    <div>
                        <label for="deck-search" class="block text-sm font-semibold text-slate-200">Search</label>
                        <div class="relative mt-2">
                            <AppIcon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" />
                            <input id="deck-search" v-model="search" type="search" autocomplete="off" placeholder="Search titles and descriptions" class="app-input w-full pl-10" />
                        </div>
                    </div>
                    <div>
                        <label for="deck-sort" class="block text-sm font-semibold text-slate-200">Sort by</label>
                        <select id="deck-sort" v-model="sort" class="app-input mt-2 w-full">
                            <option value="latest">Recently updated</option>
                            <option value="oldest">Oldest first</option>
                            <option value="title">Title A–Z</option>
                        </select>
                    </div>
                    <button v-if="hasFilters" type="button" class="app-button-secondary" @click="clearFilters">Clear</button>
                </div>
                <p class="mt-3 min-h-5 text-sm app-muted" aria-live="polite">
                    <span v-if="isNavigating">Updating results…</span>
                    <span v-else>{{ decks.total ?? decks.data.length }} {{ (decks.total ?? decks.data.length) === 1 ? 'deck' : 'decks' }}</span>
                </p>
            </section>

            <section v-if="decks.data.length" class="grid gap-4 md:grid-cols-2 xl:grid-cols-3" aria-label="Your decks" :aria-busy="isNavigating">
                <article v-for="deck in decks.data" :key="deck.id" class="app-surface flex min-h-56 flex-col p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-sky-400">{{ deck.category || 'General' }}</p>
                            <h2 class="mt-2 line-clamp-2 text-lg font-bold text-white">{{ deck.title }}</h2>
                        </div>
                        <span class="rounded-full border border-[var(--app-border)] px-2.5 py-1 text-xs font-semibold capitalize app-muted">{{ deck.visibility }}</span>
                    </div>
                    <p class="mt-3 line-clamp-2 text-sm leading-6 app-muted">{{ deck.description || 'No description yet.' }}</p>
                    <p class="mt-4 text-sm app-muted">{{ deck.cards_count ?? 0 }} cards · {{ deck.favorites_count ?? 0 }} saves</p>
                    <div class="mt-auto flex gap-3 pt-5">
                        <Link :href="route('decks.show', deck.id)" class="app-button-primary flex-1 text-center">Open</Link>
                        <Link :href="route('decks.edit', deck.id)" class="app-button-secondary inline-flex items-center justify-center gap-2"><AppIcon name="edit" class="h-4 w-4" /> Edit</Link>
                    </div>
                </article>
            </section>

            <section v-else class="app-surface border-dashed p-8 text-center">
                <h2 class="text-xl font-bold text-white">{{ hasFilters ? 'No matching decks' : 'Create your first deck' }}</h2>
                <p class="mx-auto mt-2 max-w-md text-sm app-muted">
                    {{ hasFilters ? 'Try a different search or clear the filters.' : 'A small, focused deck is a great place to start.' }}
                </p>
                <button v-if="hasFilters" type="button" class="app-button-secondary mt-5" @click="clearFilters">Clear filters</button>
                <Link v-else :href="route('decks.create')" class="app-button-primary mt-5 inline-flex">Create deck</Link>
            </section>

            <nav v-if="decks.last_page > 1" class="app-surface flex items-center justify-between gap-4 p-4 text-sm" aria-label="Deck pages">
                <Link v-if="decks.prev_page_url" :href="decks.prev_page_url" class="app-button-secondary">Previous</Link>
                <span v-else class="w-20" />
                <span class="app-muted">Page {{ decks.current_page }} of {{ decks.last_page }}</span>
                <Link v-if="decks.next_page_url" :href="decks.next_page_url" class="app-button-secondary">Next</Link>
                <span v-else class="w-20" />
            </nav>
        </div>
    </AuthenticatedLayout>
</template>
