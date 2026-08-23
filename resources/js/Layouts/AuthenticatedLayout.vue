<script setup>
import Navbar from '@/Components/Navbar.vue';
</script>

<template>
    <div class="app-shell flex min-h-screen flex-col">
        <Navbar />

        <div
            v-if="$page.props.flash?.success || $page.props.flash?.error || $page.props.flash?.status"
            class="app-container fixed inset-x-0 top-20 z-40"
            aria-live="polite"
            aria-atomic="true"
        >
            <div
                class="ml-auto max-w-md rounded-lg border px-4 py-3 text-sm font-semibold shadow-xl"
                :class="$page.props.flash?.error
                    ? 'border-rose-400/30 bg-rose-950/95 text-rose-100'
                    : 'border-emerald-400/30 bg-emerald-950/95 text-emerald-100'"
                :role="$page.props.flash?.error ? 'alert' : 'status'"
            >
                {{ $page.props.flash.error || $page.props.flash.success || $page.props.flash.status }}
            </div>
        </div>

        <main class="app-container flex-1 pb-12 pt-24">
            <header v-if="$slots.header" class="mb-8">
                <slot name="header" />
            </header>
            <slot />
        </main>
    </div>
</template>
