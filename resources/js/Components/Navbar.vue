<script setup>
import { computed, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AppIcon from '@/Components/AppIcon.vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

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

const page = usePage();
const mobileOpen = ref(false);
const user = computed(() => page.props.auth?.user ?? null);

const navItems = computed(() => user.value
    ? [
        { label: 'Dashboard', href: route('dashboard'), matches: ['/dashboard'] },
        { label: 'My Decks', href: route('decks.index'), matches: ['/decks', '/study'] },
        { label: 'Community', href: route('public.decks.index'), matches: ['/community'] },
    ]
    : [
        { label: 'Home', href: route('home'), exact: '/' },
        { label: 'Browse decks', href: route('public.decks.index'), matches: ['/community', '/decks/'] },
    ]);

const isActive = (item) => {
    const path = page.url.split('?')[0];

    if (item.exact) {
        return path === item.exact;
    }

    return item.matches?.some((match) => path.startsWith(match));
};

watch(() => page.url, () => {
    mobileOpen.value = false;
});
</script>

<template>
    <nav aria-label="Primary navigation" class="fixed inset-x-0 top-0 z-50 border-b border-[var(--app-border)] bg-[#0d1920]/95 backdrop-blur-md">
        <div class="app-container flex h-16 items-center justify-between gap-4">
            <Link :href="route('home')" class="flex shrink-0 items-center gap-2.5 rounded-lg" aria-label="FlashLearn home">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/5 p-0.5 ring-1 ring-white/10">
                    <ApplicationLogo class="h-full w-full" />
                </span>
                <span class="text-lg font-extrabold tracking-tight text-white">FlashLearn</span>
            </Link>

            <div class="hidden items-center gap-1 md:flex">
                <Link
                    v-for="item in navItems"
                    :key="item.label"
                    :href="item.href"
                    class="rounded-lg px-3.5 py-2 text-sm font-semibold transition"
                    :class="isActive(item) ? 'bg-white/10 text-white' : 'text-[var(--app-text-muted)] hover:bg-white/5 hover:text-white'"
                    :aria-current="isActive(item) ? 'page' : undefined"
                >
                    {{ item.label }}
                </Link>
            </div>

            <div class="ml-auto hidden items-center gap-3 md:flex">
                <template v-if="user">
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button
                                type="button"
                                class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[var(--app-border)] bg-[var(--app-surface)] px-2.5 py-1.5 text-sm font-semibold text-white transition hover:border-[var(--app-border-strong)]"
                            >
                                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-sky-400/15 text-xs font-extrabold text-[var(--app-secondary)]">
                                    {{ user.name.charAt(0).toUpperCase() }}
                                </span>
                                <span class="max-w-32 truncate">{{ user.name }}</span>
                                <AppIcon name="chevron-down" class="h-4 w-4 text-[var(--app-text-soft)]" />
                            </button>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('profile.show', user.id)">Profile</DropdownLink>
                            <DropdownLink :href="route('profile.edit')">Settings</DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button">Log out</DropdownLink>
                        </template>
                    </Dropdown>
                </template>

                <template v-else-if="canLogin">
                    <Link :href="route('login')" class="rounded-lg px-3 py-2 text-sm font-semibold text-[var(--app-text-muted)] transition hover:text-white">
                        Log in
                    </Link>
                    <Link v-if="canRegister" :href="route('register')" class="app-button-primary min-h-10 px-4 py-2">
                        Create account
                    </Link>
                </template>
            </div>

            <button
                type="button"
                class="ml-auto inline-flex h-11 w-11 items-center justify-center rounded-lg border border-[var(--app-border)] bg-[var(--app-surface)] text-white md:hidden"
                :aria-expanded="mobileOpen"
                aria-controls="mobile-navigation"
                :aria-label="mobileOpen ? 'Close navigation' : 'Open navigation'"
                @click="mobileOpen = !mobileOpen"
            >
                <AppIcon :name="mobileOpen ? 'close' : 'menu'" class="h-5 w-5" />
            </button>
        </div>

        <div v-show="mobileOpen" id="mobile-navigation" class="border-t border-[var(--app-border)] bg-[#0d1920] md:hidden">
            <div class="app-container space-y-1 py-3">
                <Link
                    v-for="item in navItems"
                    :key="item.label"
                    :href="item.href"
                    class="block rounded-lg px-3 py-3 text-sm font-semibold transition"
                    :class="isActive(item) ? 'bg-white/10 text-white' : 'text-[var(--app-text-muted)] hover:bg-white/5 hover:text-white'"
                    :aria-current="isActive(item) ? 'page' : undefined"
                >
                    {{ item.label }}
                </Link>

                <div class="mt-2 border-t border-[var(--app-border)] pt-2">
                    <template v-if="user">
                        <Link :href="route('profile.show', user.id)" class="block rounded-lg px-3 py-3 text-sm font-semibold text-[var(--app-text-muted)] hover:bg-white/5 hover:text-white">Profile</Link>
                        <Link :href="route('profile.edit')" class="block rounded-lg px-3 py-3 text-sm font-semibold text-[var(--app-text-muted)] hover:bg-white/5 hover:text-white">Settings</Link>
                        <Link :href="route('logout')" method="post" as="button" class="block w-full rounded-lg px-3 py-3 text-left text-sm font-semibold text-[var(--app-text-muted)] hover:bg-white/5 hover:text-white">Log out</Link>
                    </template>
                    <template v-else-if="canLogin">
                        <Link :href="route('login')" class="block rounded-lg px-3 py-3 text-sm font-semibold text-[var(--app-text-muted)] hover:bg-white/5 hover:text-white">Log in</Link>
                        <Link v-if="canRegister" :href="route('register')" class="mt-2 flex min-h-11 items-center justify-center rounded-lg bg-[var(--app-secondary)] px-4 text-sm font-bold text-slate-950">Create account</Link>
                    </template>
                </div>
            </div>
        </div>
    </nav>
</template>
