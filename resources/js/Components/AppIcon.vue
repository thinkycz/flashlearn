<script setup>
import { computed } from 'vue';

const props = defineProps({
    name: {
        type: String,
        required: true,
    },
    label: {
        type: String,
        default: '',
    },
});

const paths = {
    home: ['M3 10.5 12 3l9 7.5', 'M5 9.75V21h14V9.75', 'M9 21v-6h6v6'],
    dashboard: ['M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
    cards: ['M6 7.5h13A2.5 2.5 0 0 1 21.5 10v8.5A2.5 2.5 0 0 1 19 21H6a2.5 2.5 0 0 1-2.5-2.5V10A2.5 2.5 0 0 1 6 7.5Z', 'M6.5 7.5V5A2 2 0 0 1 8.5 3h9A2 2 0 0 1 19.5 5v2.5'],
    globe: ['M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z', 'M3.6 9h16.8M3.6 15h16.8M12 3c2.2 2.4 3.3 5.4 3.3 9S14.2 18.6 12 21c-2.2-2.4-3.3-5.4-3.3-9S9.8 5.4 12 3Z'],
    user: ['M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z', 'M4.5 21a7.5 7.5 0 0 1 15 0'],
    settings: ['M12 15.25A3.25 3.25 0 1 0 12 8.75a3.25 3.25 0 0 0 0 6.5Z', 'M19.4 15a1.7 1.7 0 0 0 .34 1.88l.05.05-1.85 3.2-.07-.02a1.7 1.7 0 0 0-1.8.18l-.62.36a1.7 1.7 0 0 0-.82 1.7v.08h-3.7v-.08a1.7 1.7 0 0 0-.82-1.7l-.62-.36a1.7 1.7 0 0 0-1.8-.18l-.07.02-1.85-3.2.05-.05A1.7 1.7 0 0 0 4.6 15v-.72a1.7 1.7 0 0 0-.98-1.53l-.07-.02v-3.7l.07-.02a1.7 1.7 0 0 0 .98-1.53v-.72a1.7 1.7 0 0 0-.34-1.88l-.05-.05 1.85-3.2.07.02a1.7 1.7 0 0 0 1.8-.18l.62-.36a1.7 1.7 0 0 0 .82-1.7v-.08h3.7v.08a1.7 1.7 0 0 0 .82 1.7l.62.36a1.7 1.7 0 0 0 1.8.18l.07-.02 1.85 3.2-.05.05a1.7 1.7 0 0 0-.34 1.88v.72a1.7 1.7 0 0 0 .98 1.53l.07.02v3.7l-.07.02a1.7 1.7 0 0 0-.98 1.53V15Z'],
    logout: ['M14 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7a2 2 0 0 0 2-2v-3', 'm10 12 8-0.01M16 9l3 3-3 3'],
    menu: ['M4 6h16M4 12h16M4 18h16'],
    close: ['M5 5l14 14M19 5 5 19'],
    'chevron-down': ['m6 9 6 6 6-6'],
    'chevron-left': ['m15 18-6-6 6-6'],
    'chevron-right': ['m9 6 6 6-6 6'],
    'arrow-right': ['M4 12h16m-6-6 6 6-6 6'],
    'arrow-left': ['M20 12H4m6-6-6 6 6 6'],
    plus: ['M12 5v14M5 12h14'],
    search: ['m20 20-4.4-4.4', 'M10.8 17.6a6.8 6.8 0 1 0 0-13.6 6.8 6.8 0 0 0 0 13.6Z'],
    play: ['M8 5.5v13l10-6.5L8 5.5Z'],
    edit: ['m4 20 4.2-.9L19 6.3 16.7 4 3.9 14.8 3 19l1 1Z', 'm14.8 6 2.3 2.3'],
    delete: ['M4 7h16M9 7V4h6v3m3 0-1 14H7L6 7m4 4v6m4-6v6'],
    bookmark: ['M6 4.5A1.5 1.5 0 0 1 7.5 3h9A1.5 1.5 0 0 1 18 4.5V21l-6-4-6 4V4.5Z'],
    lock: ['M6 10h12v11H6z', 'M8.5 10V7.5a3.5 3.5 0 0 1 7 0V10'],
    mail: ['M3 6h18v12H3z', 'm3 7 9 6 9-6'],
    rotate: ['M20 7v5h-5', 'M19 12a7 7 0 1 1-2.05-4.95L20 10'],
    check: ['m5 12 4 4L19 6'],
    clock: ['M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z', 'M12 7v5l3 2'],
    'arrow-up': ['m6 11 6-6 6 6M12 5v14'],
    'arrow-down': ['m6 13 6 6 6-6M12 19V5'],
    folder: ['M3 6.5h7l2 2h9v11H3z'],
    repeat: ['M17 2l4 4-4 4', 'M3 11V9a3 3 0 0 1 3-3h15M7 22l-4-4 4-4', 'M21 13v2a3 3 0 0 1-3 3H3'],
    chart: ['M4 20V10m6 10V4m6 16v-7m5 7H2'],
    star: ['m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z'],
};

const path = computed(() => paths[props.name] ?? paths.cards);
const filled = computed(() => props.name === 'bookmark-filled');
</script>

<template>
    <svg
        viewBox="0 0 24 24"
        :fill="filled ? 'currentColor' : 'none'"
        :stroke="filled ? 'none' : 'currentColor'"
        stroke-width="1.8"
        stroke-linecap="round"
        stroke-linejoin="round"
        :aria-hidden="label ? undefined : 'true'"
        :role="label ? 'img' : undefined"
        focusable="false"
    >
        <title v-if="label">{{ label }}</title>
        <path v-if="filled" d="M6 4.5A1.5 1.5 0 0 1 7.5 3h9A1.5 1.5 0 0 1 18 4.5V21l-6-4-6 4V4.5Z" />
        <path v-for="segment in path" v-else :key="segment" :d="segment" />
    </svg>
</template>
