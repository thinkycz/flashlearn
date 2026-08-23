<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    href: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Link
        :href="href"
        class="block w-full px-4 py-2.5 text-start text-sm font-medium text-[var(--app-text-muted)] transition hover:bg-white/5 hover:text-white"
    >
        <slot />
    </Link>
</template>
