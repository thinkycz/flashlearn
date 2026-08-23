<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    profileUser: { type: Object, required: true },
    isOwner: { type: Boolean, default: false },
    stats: { type: Object, default: () => ({}) },
    createdDecks: { type: Array, default: () => [] },
    favoriteDecks: { type: Array, default: () => [] },
    recentSessions: { type: Array, default: () => [] },
    studyDays: { type: Array, default: () => [] },
});

const maxStudyXp = computed(() => Math.max(...props.studyDays.map((day) => Number(day.xp) || 0), 1));
const joinedLabel = computed(() => {
    const value = props.profileUser.joined_at ?? props.profileUser.created_at;
    if (!value) return '';
    const date = new Date(value);
    return Number.isNaN(date.getTime()) ? String(value) : date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
});
const dayHeight = (day) => Math.max(((Number(day.xp) || 0) / maxStudyXp.value) * 100, day.xp ? 12 : 3);
</script>

<template>
    <Head :title="`${profileUser.name} Profile`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sky-500/15 text-xl font-bold text-sky-300" aria-hidden="true">
                        {{ profileUser.name.charAt(0).toUpperCase() }}
                    </div>
                    <div>
                        <h1 class="app-title">{{ profileUser.name }}</h1>
                        <p v-if="joinedLabel" class="mt-1 text-sm app-muted">Joined {{ joinedLabel }}</p>
                    </div>
                </div>
                <Link v-if="isOwner" :href="route('profile.edit')" class="app-button-secondary self-start sm:self-auto">Account settings</Link>
            </div>
        </template>

        <div class="space-y-6">
            <section class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5" aria-label="Profile summary">
                <div v-if="isOwner" class="app-surface p-4"><p class="text-xs font-semibold uppercase tracking-wide app-muted">Streak</p><p class="mt-2 text-2xl font-bold text-white">{{ stats.current_streak ?? 0 }} <span class="text-sm font-medium app-muted">days</span></p></div>
                <div v-if="isOwner" class="app-surface p-4"><p class="text-xs font-semibold uppercase tracking-wide app-muted">XP</p><p class="mt-2 text-2xl font-bold text-white">{{ stats.total_xp ?? 0 }}</p></div>
                <div class="app-surface p-4"><p class="text-xs font-semibold uppercase tracking-wide app-muted">{{ isOwner ? 'Decks' : 'Public decks' }}</p><p class="mt-2 text-2xl font-bold text-white">{{ stats.decks_count ?? 0 }}</p></div>
                <div v-if="isOwner" class="app-surface p-4"><p class="text-xs font-semibold uppercase tracking-wide app-muted">Saved</p><p class="mt-2 text-2xl font-bold text-white">{{ stats.favorites_count ?? 0 }}</p></div>
                <div v-if="isOwner" class="app-surface p-4"><p class="text-xs font-semibold uppercase tracking-wide app-muted">Mastered</p><p class="mt-2 text-2xl font-bold text-white">{{ stats.mastered_cards ?? 0 }}</p></div>
            </section>

            <section v-if="isOwner" class="app-surface p-5 sm:p-6" aria-labelledby="activity-heading">
                <div>
                    <h2 id="activity-heading" class="text-xl font-bold text-white">Last 7 days</h2>
                    <p class="mt-1 text-sm app-muted">XP earned from completed study sessions.</p>
                </div>
                <div v-if="studyDays.length" class="mt-5 grid h-44 grid-cols-7 items-end gap-2 sm:gap-3" role="img" :aria-label="`Study activity for the last seven days. ${studyDays.map((day) => `${day.label}: ${day.xp ?? 0} XP`).join(', ')}.`">
                    <div v-for="day in studyDays" :key="day.date" class="flex h-full min-w-0 flex-col justify-end text-center">
                        <span class="mb-2 text-xs font-semibold text-slate-300">{{ day.xp ?? 0 }}</span>
                        <div class="mx-auto w-full max-w-12 rounded-t-md bg-sky-500/80" :style="{ height: `${dayHeight(day)}%` }" />
                        <span class="mt-2 truncate text-xs app-muted">{{ day.label }}</span>
                    </div>
                </div>
                <p v-else class="mt-5 text-sm app-muted">No completed sessions in the last seven days.</p>
            </section>

            <div class="grid gap-6 xl:grid-cols-[minmax(0,1.2fr)_minmax(18rem,0.8fr)]">
                <section class="app-surface p-5 sm:p-6" aria-labelledby="created-decks-heading">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <h2 id="created-decks-heading" class="text-xl font-bold text-white">Created decks</h2>
                            <p class="mt-1 text-sm app-muted">{{ isOwner ? 'Your public and private decks.' : `Public decks from ${profileUser.name}.` }}</p>
                        </div>
                        <Link v-if="isOwner" :href="route('decks.index')" class="text-sm font-semibold text-sky-400 hover:text-sky-300">Manage</Link>
                    </div>
                    <div v-if="createdDecks.length" class="mt-5 grid gap-3 sm:grid-cols-2">
                        <Link v-for="deck in createdDecks" :key="deck.id" :href="route('decks.show', deck.id)" class="app-surface-soft p-4 transition hover:border-sky-500/40">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-sky-400">{{ deck.category || 'General' }}</p>
                            <h3 class="mt-2 font-semibold text-white">{{ deck.title }}</h3>
                            <p class="mt-2 text-sm app-muted">{{ deck.cards_count ?? 0 }} cards<span v-if="isOwner"> · {{ deck.visibility }}</span></p>
                        </Link>
                    </div>
                    <p v-else class="mt-5 text-sm app-muted">No decks to show yet.</p>
                </section>

                <div v-if="isOwner" class="space-y-6">
                    <section class="app-surface p-5 sm:p-6" aria-labelledby="saved-decks-heading">
                        <h2 id="saved-decks-heading" class="text-xl font-bold text-white">Saved decks</h2>
                        <div v-if="favoriteDecks.length" class="mt-4 divide-y divide-[var(--app-border)]">
                            <Link v-for="deck in favoriteDecks" :key="deck.id" :href="route('decks.show', deck.id)" class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                <div class="min-w-0"><h3 class="truncate font-semibold text-white">{{ deck.title }}</h3><p class="mt-1 text-sm app-muted">{{ deck.cards_count ?? 0 }} cards</p></div>
                                <span class="text-sm font-semibold text-sky-400">Open</span>
                            </Link>
                        </div>
                        <p v-else class="mt-4 text-sm app-muted">No saved decks yet.</p>
                    </section>

                    <section class="app-surface p-5 sm:p-6" aria-labelledby="recent-sessions-heading">
                        <h2 id="recent-sessions-heading" class="text-xl font-bold text-white">Recent sessions</h2>
                        <div v-if="recentSessions.length" class="mt-4 divide-y divide-[var(--app-border)]">
                            <div v-for="session in recentSessions" :key="session.id" class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                <div class="min-w-0"><h3 class="truncate font-semibold text-white">{{ session.deck?.title ?? 'Study session' }}</h3><p class="mt-1 text-sm app-muted">{{ session.knew_count ?? 0 }}/{{ session.total_cards ?? 0 }} knew · {{ session.xp_earned ?? 0 }} XP</p></div>
                                <Link v-if="session.deck?.id" :href="route('study.results', [session.deck.id, session.id])" class="text-sm font-semibold text-sky-400 hover:text-sky-300">Results</Link>
                            </div>
                        </div>
                        <p v-else class="mt-4 text-sm app-muted">No completed sessions yet.</p>
                    </section>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
