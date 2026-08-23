<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import AppIcon from '@/Components/AppIcon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useFilteredIndexNavigation } from '@/Composables/useFilteredIndexNavigation';

const props = defineProps({
    decks: { type: Object, required: true },
    filters: { type: Object, default: () => ({ search: '', category: '', sort: 'newest' }) },
    categories: { type: Array, default: () => [] },
});

const filterString = (value, fallback = '') => typeof value === 'string' ? value : fallback;
const page = usePage();
const search = ref(filterString(props.filters.search));
const category = ref(filterString(props.filters.category));
const sort = ref(filterString(props.filters.sort, 'newest'));
const favoriteDeckId = ref(null);
const favoriteError = ref('');
const authUserId = computed(() => page.props.auth?.user?.id ?? null);
const hasFilters = computed(() => Boolean(search.value || category.value) || sort.value !== 'newest');

const { isNavigating, performVisit, debouncedVisit } = useFilteredIndexNavigation({
    routeName: 'public.decks.index',
    params: () => ({ search: search.value, category: category.value, sort: sort.value }),
    only: ['decks', 'filters', 'categories'],
});

watch(search, () => debouncedVisit());
watch([category, sort], () => performVisit());

const clearFilters = () => {
    search.value = '';
    category.value = '';
    sort.value = 'newest';
};

const isOwnDeck = (deck) => Boolean(deck.is_owner || (authUserId.value && deck.user?.id === authUserId.value));
const toggleFavorite = (deck) => {
    favoriteError.value = '';
    favoriteDeckId.value = deck.id;
    router.post(route('public.decks.favorite', deck.id), {}, {
        preserveScroll: true,
        only: ['decks'],
        onError: () => {
            favoriteError.value = 'We could not update that saved deck. Please try again.';
        },
        onFinish: () => {
            favoriteDeckId.value = null;
        },
    });
};
</script>

<template>
    <Head title="Community Decks" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="app-title">Community decks</h1>
                <p class="mt-2 text-sm app-muted">Find a focused deck, preview its cards, and start studying.</p>
            </div>
        </template>

        <div class="space-y-6">
            <section class="app-surface p-5" aria-labelledby="community-filters-heading">
                <h2 id="community-filters-heading" class="sr-only">Filter community decks</h2>
                <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_13rem_13rem_auto] lg:items-end">
                    <div>
                        <label for="community-search" class="block text-sm font-semibold text-slate-200">Search</label>
                        <div class="relative mt-2">
                            <AppIcon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" />
                            <input id="community-search" v-model="search" type="search" autocomplete="off" placeholder="Search public decks" class="app-input w-full pl-10" />
                        </div>
                    </div>
                    <div>
                        <label for="community-category" class="block text-sm font-semibold text-slate-200">Category</label>
                        <select id="community-category" v-model="category" class="app-input mt-2 w-full">
                            <option value="">All categories</option>
                            <option v-for="item in categories" :key="item" :value="item">{{ item }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="community-sort" class="block text-sm font-semibold text-slate-200">Sort by</label>
                        <select id="community-sort" v-model="sort" class="app-input mt-2 w-full">
                            <option value="newest">Newest</option>
                            <option value="popular">Most saved</option>
                        </select>
                    </div>
                    <button v-if="hasFilters" type="button" class="app-button-secondary" @click="clearFilters">Clear</button>
                </div>
                <p class="mt-3 min-h-5 text-sm app-muted" aria-live="polite">
                    <span v-if="isNavigating">Updating results…</span>
                    <span v-else>{{ decks.total ?? decks.data.length }} {{ (decks.total ?? decks.data.length) === 1 ? 'deck' : 'decks' }}</span>
                </p>
                <p v-if="favoriteError" class="mt-2 text-sm text-rose-300" role="alert">{{ favoriteError }}</p>
            </section>

            <section v-if="decks.data.length" class="grid gap-4 md:grid-cols-2 xl:grid-cols-3" aria-label="Community decks" :aria-busy="isNavigating">
                <article v-for="deck in decks.data" :key="deck.id" class="app-surface flex min-h-64 flex-col p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-sky-400">{{ deck.category || 'General' }}</p>
                            <h2 class="mt-2 line-clamp-2 text-lg font-bold text-white">{{ deck.title }}</h2>
                        </div>
                        <span class="shrink-0 text-xs font-semibold app-muted">{{ deck.cards_count ?? 0 }} cards</span>
                    </div>
                    <p class="mt-3 line-clamp-3 text-sm leading-6 app-muted">{{ deck.description || 'No description yet.' }}</p>
                    <p class="mt-4 text-sm app-muted">By {{ deck.user?.name ?? 'Community member' }} · {{ deck.favorites_count ?? 0 }} saves</p>
                    <div class="mt-auto flex flex-wrap gap-2 pt-5">
                        <Link :href="route('decks.show', deck.id)" class="app-button-primary flex-1 text-center">View deck</Link>
                        <button
                            v-if="authUserId && !isOwnDeck(deck)"
                            type="button"
                            class="app-button-secondary inline-flex items-center gap-2"
                            :disabled="favoriteDeckId === deck.id"
                            :aria-label="deck.is_favorited ? `Remove ${deck.title} from saved decks` : `Save ${deck.title}`"
                            @click="toggleFavorite(deck)"
                        >
                            <AppIcon :name="deck.is_favorited ? 'bookmark-filled' : 'bookmark'" class="h-4 w-4" />
                            {{ deck.is_favorited ? 'Saved' : 'Save' }}
                        </button>
                    </div>
                </article>
            </section>

            <section v-else class="app-surface border-dashed p-8 text-center">
                <h2 class="text-xl font-bold text-white">No matching decks</h2>
                <p class="mx-auto mt-2 max-w-md text-sm app-muted">Try a broader search or clear the filters.</p>
                <button v-if="hasFilters" type="button" class="app-button-secondary mt-5" @click="clearFilters">Clear filters</button>
            </section>

            <nav v-if="decks.last_page > 1" class="app-surface flex items-center justify-between gap-4 p-4 text-sm" aria-label="Community deck pages">
                <Link v-if="decks.prev_page_url" :href="decks.prev_page_url" class="app-button-secondary">Previous</Link>
                <span v-else class="w-20" />
                <span class="app-muted">Page {{ decks.current_page }} of {{ decks.last_page }}</span>
                <Link v-if="decks.next_page_url" :href="decks.next_page_url" class="app-button-secondary">Next</Link>
                <span v-else class="w-20" />
            </nav>
        </div>
    </AuthenticatedLayout>
</template>
