<script setup>
import { Link } from '@inertiajs/vue3';
import BadgePill from './BadgePill.vue';

defineProps({
    deck: Object,
    href: String,
});
</script>

<template>
    <Link :href="href" class="block group relative bg-white dark:bg-gray-800 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 dark:border-gray-700 h-full flex flex-col translate-y-0 hover:-translate-y-1">
        <div class="p-6 flex-1 flex flex-col">
            <div class="flex justify-between items-start mb-4">
                <BadgePill v-if="deck.category" color="indigo">{{ deck.category }}</BadgePill>
                <div v-else></div>
                
                <div v-if="deck.favorites_count !== undefined" class="text-sm text-gray-500 flex items-center gap-1.5 font-bold bg-gray-50 dark:bg-gray-700/50 px-2.5 py-1 rounded-full">
                    <svg class="w-4 h-4 text-rose-500 fill-current" viewBox="0 0 20 20"><path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" fill-rule="evenodd"></path></svg>
                    {{ deck.favorites_count }}
                </div>
            </div>
            
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-indigo-600 transition-colors">{{ deck.title }}</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2 mb-6 flex-1">{{ deck.description || 'No description provided.' }}</p>
            
            <div class="flex items-center justify-between mt-auto">
                <span class="text-xs font-bold text-indigo-500 bg-indigo-50 dark:bg-indigo-900/30 px-3 py-1.5 rounded-lg">{{ deck.cards_count !== undefined ? deck.cards_count + ' cards' : (deck.cards ? deck.cards.length + ' cards' : '') }}</span>
                <span v-if="deck.user" class="text-xs text-gray-500 font-medium">By {{ deck.user.name }}</span>
            </div>
        </div>
    </Link>
</template>
