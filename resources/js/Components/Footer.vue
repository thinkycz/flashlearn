<script setup>
import { Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
</script>

<template>
    <footer class="border-t border-[var(--app-border)] bg-[#0f1a20]">
        <div class="app-container py-10">
            <div class="grid gap-8 md:grid-cols-[1.2fr_0.8fr_0.8fr_0.8fr]">
                <div>
                    <Link :href="route('home')" class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white/5 p-1 ring-1 ring-white/10">
                            <ApplicationLogo class="h-full w-full" />
                        </span>
                        <span class="text-lg font-black tracking-tight text-white">FlashLearn</span>
                    </Link>
                    <p class="mt-4 max-w-sm text-sm text-[var(--app-text-muted)]">
                        Build decks, study with spaced repetition, and keep every learning streak moving in one calm, focused workspace.
                    </p>
                </div>

                <div class="text-sm">
                    <h3 class="font-bold text-white">Explore</h3>
                    <div class="mt-4 space-y-3 text-[var(--app-text-muted)]">
                        <Link :href="route('public.decks.index')" class="block transition hover:text-white">Community</Link>
                        <Link :href="route('home')" class="block transition hover:text-white">Landing</Link>
                    </div>
                </div>

                <div class="text-sm">
                    <h3 class="font-bold text-white">Product</h3>
                    <div class="mt-4 space-y-3 text-[var(--app-text-muted)]">
                        <Link :href="$page.props.auth.user ? route('dashboard') : route('login')" class="block transition hover:text-white">Dashboard</Link>
                        <Link :href="$page.props.auth.user ? route('decks.index') : route('register')" class="block transition hover:text-white">My Decks</Link>
                    </div>
                </div>

                <div class="text-sm">
                    <h3 class="font-bold text-white">Account</h3>
                    <div class="mt-4 space-y-3 text-[var(--app-text-muted)]">
                        <Link v-if="$page.props.auth.user" :href="route('profile.show', $page.props.auth.user.id)" class="block transition hover:text-white">Profile</Link>
                        <Link v-if="$page.props.auth.user" :href="route('profile.edit')" class="block transition hover:text-white">Settings</Link>
                        <Link v-else :href="route('login')" class="block transition hover:text-white">Log in</Link>
                    </div>
                </div>
            </div>

            <div class="mt-10 flex flex-col gap-3 border-t border-[var(--app-border)] pt-6 text-sm text-[var(--app-text-soft)] md:flex-row md:items-center md:justify-between">
                <p>© 2026 FlashLearn. One unified study experience.</p>
                <p>Built for flashcards, mastery, and long-term recall.</p>
            </div>
        </div>
    </footer>
</template>
