<script setup>
defineProps({
    title: {
        type: String,
        required: true
    },
    message: {
        type: String,
        default: 'No items found.'
    },
});
</script>

<template>
    <div class="text-center py-20 px-6 bg-white dark:bg-gray-800 rounded-3xl border-2 border-dashed border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="mx-auto w-20 h-20 bg-gray-50 dark:bg-gray-900 rounded-full flex items-center justify-center mb-5 text-gray-400">
            <slot name="icon">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </slot>
        </div>
        <h3 class="text-xl font-extrabold text-gray-900 dark:text-white">{{ title }}</h3>
        <p class="mt-2 text-md text-gray-500 dark:text-gray-400 mb-8 max-w-sm mx-auto">{{ message }}</p>
        <slot name="action" />
    </div>
</template>
