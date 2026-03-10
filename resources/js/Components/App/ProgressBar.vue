<script setup>
import { computed } from 'vue';

const props = defineProps({
    current: Number,
    total: Number,
});

const percentage = computed(() => {
    if (props.total === 0) return 0;
    return Math.min(100, Math.floor((props.current / props.total) * 100));
});
</script>

<template>
    <div class="w-full bg-gray-100 rounded-full h-4 dark:bg-gray-800 overflow-hidden shadow-inner border border-gray-200 dark:border-gray-700">
        <div class="bg-indigo-500 hover:bg-indigo-400 h-full rounded-full transition-all duration-500 ease-out relative" :style="{ width: percentage + '%' }">
            <div class="absolute inset-0 bg-white/20 w-full h-1/3 rounded-t-full"></div>
        </div>
    </div>
</template>
