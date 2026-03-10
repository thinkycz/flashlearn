<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    profileUser: Object,
    isOwner: Boolean,
    stats: Object,
    createdDecks: Array,
    favoriteDecks: Array,
    recentSessions: Array,
    studyDays: Array,
});

const maxStudyXp = computed(() => {
    const values = props.studyDays.map((day) => day.xp);
    return Math.max(...values, 1);
});
</script>

<template>
    <Head :title="`${profileUser.name} Profile`" />

    <AuthenticatedLayout :hide-sidebar="true">
        <template #header>
            <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <h1 class="app-title">{{ profileUser.name }}</h1>
                    <p class="mt-2 text-sm font-medium app-muted">
                        Joined {{ new Date(profileUser.created_at).toLocaleDateString('en-US', { month: 'long', year: 'numeric' }) }}
                    </p>
                </div>
                <Link v-if="isOwner" :href="route('profile.edit')" class="app-button-primary">
                    Edit settings
                </Link>
            </div>
        </template>

        <div class="grid gap-8 xl:grid-cols-[0.95fr_1.25fr]">
            <aside class="space-y-6">
                <div class="app-surface rounded-[28px] p-8">
                    <div class="flex h-20 w-20 items-center justify-center rounded-[26px] bg-sky-500/15 text-3xl font-extrabold text-sky-300">
                        {{ profileUser.name.charAt(0).toUpperCase() }}
                    </div>

                    <div class="mt-6 space-y-3 text-sm">
                        <div v-if="isOwner" class="flex items-center justify-between">
                            <span class="app-muted">Current streak</span>
                            <span class="font-semibold text-white">{{ stats.current_streak }}</span>
                        </div>
                        <div v-if="isOwner" class="flex items-center justify-between">
                            <span class="app-muted">Total XP</span>
                            <span class="font-semibold text-white">{{ stats.total_xp }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="app-muted">{{ isOwner ? 'Decks created' : 'Public decks' }}</span>
                            <span class="font-semibold text-white">{{ stats.decks_count }}</span>
                        </div>
                        <div v-if="isOwner" class="flex items-center justify-between">
                            <span class="app-muted">Saved decks</span>
                            <span class="font-semibold text-white">{{ stats.favorites_count }}</span>
                        </div>
                        <div v-if="isOwner" class="flex items-center justify-between">
                            <span class="app-muted">Cards mastered</span>
                            <span class="font-semibold text-white">{{ stats.mastered_cards }}</span>
                        </div>
                    </div>
                </div>

                <div v-if="isOwner" class="app-surface rounded-[28px] p-6">
                    <h2 class="text-xl font-bold text-white">Recent study activity</h2>
                    <div v-if="studyDays.length" class="mt-6 flex items-end justify-between gap-3">
                        <div v-for="day in studyDays" :key="day.date" class="flex flex-1 flex-col items-center gap-3">
                            <div class="flex h-32 w-full items-end">
                                <div class="w-full rounded-t-xl bg-sky-500/80" :style="{ height: `${Math.max((day.xp / maxStudyXp) * 100, day.xp ? 18 : 6)}%` }" />
                            </div>
                            <div class="text-center">
                                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7fa0af]">{{ day.label }}</p>
                                <p class="mt-1 text-xs app-muted">{{ day.xp }} XP</p>
                            </div>
                        </div>
                    </div>
                    <p v-else class="mt-4 text-sm app-muted">No completed study sessions yet.</p>
                </div>
            </aside>

            <section class="space-y-8">
                <div class="app-surface rounded-[28px] p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-white">Created decks</h2>
                            <p class="mt-1 text-sm app-muted">
                                {{ isOwner ? `Public and private decks owned by ${profileUser.name}.` : `Public decks shared by ${profileUser.name}.` }}
                            </p>
                        </div>
                        <Link v-if="isOwner" :href="route('decks.index')" class="text-sm font-semibold text-sky-400 hover:text-sky-300 transition">
                            Manage decks
                        </Link>
                    </div>

                    <div v-if="createdDecks.length" class="mt-6 grid gap-4 md:grid-cols-2">
                        <Link
                            v-for="deck in createdDecks"
                            :key="deck.id"
                            :href="route('decks.show', deck.id)"
                            class="app-surface-soft rounded-3xl p-5 transition hover:border hover:border-[var(--app-border)]"
                        >
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-sky-400">{{ deck.category || 'General' }}</p>
                            <h3 class="mt-3 font-bold text-white">{{ deck.title }}</h3>
                            <p class="mt-2 text-sm app-muted">{{ deck.cards_count }} cards • {{ deck.visibility }}</p>
                        </Link>
                    </div>
                    <p v-else class="mt-6 text-sm app-muted">No decks created yet.</p>
                </div>

                <div v-if="isOwner" class="app-surface rounded-[28px] p-6">
                    <h2 class="text-xl font-bold text-white">Saved decks</h2>

                    <div v-if="favoriteDecks.length" class="mt-6 space-y-4">
                        <Link
                            v-for="deck in favoriteDecks"
                            :key="deck.id"
                            :href="route('decks.show', deck.id)"
                            class="app-surface-soft flex items-center justify-between gap-4 rounded-3xl px-5 py-4 transition hover:border hover:border-[var(--app-border)]"
                        >
                            <div>
                                <h3 class="font-bold text-white">{{ deck.title }}</h3>
                                <p class="mt-1 text-sm app-muted">{{ deck.user?.name }} • {{ deck.cards_count }} cards</p>
                            </div>
                            <span class="text-sm font-semibold text-sky-400">Open</span>
                        </Link>
                    </div>
                    <p v-else class="mt-6 text-sm app-muted">No saved decks yet.</p>
                </div>

                <div v-if="isOwner" class="app-surface rounded-[28px] p-6">
                    <h2 class="text-xl font-bold text-white">Recent sessions</h2>

                    <div v-if="recentSessions.length" class="mt-6 space-y-4">
                        <div
                            v-for="session in recentSessions"
                            :key="session.id"
                            class="app-surface-soft rounded-3xl px-5 py-4"
                        >
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-bold text-white">{{ session.deck?.title }}</p>
                                    <p class="mt-1 text-sm app-muted">
                                        {{ session.knew_count }} correct • {{ session.xp_earned }} XP
                                    </p>
                                </div>
                                <Link :href="route('study.results', [session.deck_id, session.id])" class="text-sm font-semibold text-sky-400 hover:text-sky-300 transition">
                                    View results
                                </Link>
                            </div>
                        </div>
                    </div>
                    <p v-else class="mt-6 text-sm app-muted">No completed sessions yet.</p>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
