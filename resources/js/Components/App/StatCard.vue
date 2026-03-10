<script setup>
import { computed } from 'vue';

const props = defineProps({
    title: String,
    value: [String, Number],
    color: {
        type: String,
        default: 'indigo'
    }
});

const colorClasses = computed(() => {
    const map = {
        indigo: 'bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400',
        amber: 'bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400',
        green: 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400',
        blue: 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400',
    };
    return map[props.color] || map['indigo'];
});
</script>

<template>
    <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center gap-5 transition-all hover:shadow-md">
        <div :class="['w-14 h-14 rounded-2xl flex items-center justify-center', colorClasses]">
            <slot name="icon" />
        </div>
        <div>
            <p class="text-sm font-bold text-gray-500 dark:text-gray-400 mb-1 tracking-wide uppercase">{{ title }}</p>
            <h4 class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ value }}</h4>
        </div>
    </div>
</template>
