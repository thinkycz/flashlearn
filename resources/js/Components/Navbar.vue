<script setup>
import { Link } from '@inertiajs/vue3';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

defineProps({
    canLogin: {
        type: Boolean,
        default: true,
    },
    canRegister: {
        type: Boolean,
        default: true,
    },
});
</script>

<template>
    <nav class="fixed top-0 z-50 w-full border-b border-[var(--app-border)] bg-[#101c22]/84 backdrop-blur-md">
        <div class="app-container flex h-20 items-center justify-between">
            <div class="flex items-center gap-8">
                <Link :href="route('home')" class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 p-1 shadow-lg shadow-sky-950/20 ring-1 ring-white/10">
                        <ApplicationLogo class="h-full w-full" />
                    </div>
                    <div>
                        <span class="block text-xl font-black tracking-tight text-white">FlashLearn</span>
                        <span class="hidden text-[11px] font-bold uppercase tracking-[0.24em] text-[var(--app-text-soft)] md:block">Smart study system</span>
                    </div>
                </Link>

                <div class="hidden items-center gap-2 rounded-full border border-[var(--app-border)] bg-white/5 p-1 text-sm font-medium text-slate-300 md:flex">
                    <Link :href="$page.props.auth.user ? route('dashboard') : route('home')" class="rounded-full px-4 py-2 transition hover:bg-white/5 hover:text-white">Home</Link>
                    <Link :href="$page.props.auth.user ? route('decks.index') : route('public.decks.index')" class="rounded-full px-4 py-2 transition hover:bg-white/5 hover:text-white">Decks</Link>
                    <Link :href="route('public.decks.index')" class="rounded-full px-4 py-2 transition hover:bg-white/5 hover:text-white">Community</Link>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <template v-if="$page.props.auth.user">
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button type="button" class="inline-flex items-center gap-3 rounded-full border border-[var(--app-border)] bg-[var(--app-surface)] px-3 py-2 text-sm font-semibold text-slate-200 transition hover:border-[var(--app-border-strong)] hover:text-white">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[var(--app-primary)]/15 text-[var(--app-secondary)]">
                                    {{ $page.props.auth.user.name.charAt(0).toUpperCase() }}
                                </span>
                                {{ $page.props.auth.user.name }}
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('dashboard')">Dashboard</DropdownLink>
                            <DropdownLink :href="route('profile.show', $page.props.auth.user.id)">Profile</DropdownLink>
                            <DropdownLink :href="route('profile.edit')">Settings</DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
                        </template>
                    </Dropdown>
                </template>

                <template v-else-if="canLogin">
                    <Link :href="route('login')" class="text-sm font-semibold text-slate-300 hover:text-white transition">Log in</Link>
                    <Link v-if="canRegister" :href="route('register')" class="app-button-primary rounded-full px-5 py-2.5">
                        Sign up
                    </Link>
                </template>
            </div>
        </div>
    </nav>
</template>
