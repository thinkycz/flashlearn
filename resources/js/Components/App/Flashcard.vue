<script setup>
import { ref } from 'vue';

const props = defineProps({
    front: String,
    back: String,
    image: String,
});

const isFlipped = ref(false);

const checkFlip = () => {
    isFlipped.value = !isFlipped.value;
};

// expose flip so parent can reset it on next card
defineExpose({
    reset() {
        isFlipped.value = false;
    },
    isFlipped
});
</script>

<template>
    <div class="relative w-full max-w-3xl mx-auto h-[400px] sm:h-[480px] perspective-1000 cursor-pointer group" @click="checkFlip">
        <div :class="[
            'w-full h-full relative preserve-3d transition-transform duration-500 ease-out',
            isFlipped ? 'rotate-y-180' : ''
        ]">
            <!-- Front -->
            <div class="absolute w-full h-full backface-hidden bg-white dark:bg-gray-800 rounded-[2.5rem] shadow-xl border-2 border-gray-100 dark:border-gray-700 p-8 sm:p-14 flex flex-col items-center justify-center text-center transform transition-transform group-hover:scale-[1.02]">
                <img v-if="image" :src="image" class="max-h-48 object-contain mb-8 rounded-2xl shadow-sm" />
                <h2 class="text-3xl sm:text-5xl font-extrabold text-gray-900 dark:text-white leading-tight break-words max-w-full">{{ front }}</h2>
                <div class="absolute bottom-8 text-xs font-bold text-gray-400 uppercase tracking-[0.2em] bg-gray-50 dark:bg-gray-800/80 px-4 py-2 rounded-full shadow-sm">Tap to flip</div>
            </div>
            
            <!-- Back -->
            <div class="absolute w-full h-full backface-hidden bg-indigo-50 dark:bg-indigo-900/30 rounded-[2.5rem] shadow-xl border-2 border-indigo-200 dark:border-indigo-800 p-8 sm:p-14 flex flex-col items-center justify-center rotate-y-180 text-center">
                <p class="text-2xl sm:text-4xl font-bold text-indigo-950 dark:text-indigo-100 leading-normal break-words max-w-full">{{ back }}</p>
                <div class="absolute bottom-8 text-xs font-bold text-indigo-400 dark:text-indigo-400 uppercase tracking-[0.2em] bg-indigo-100 dark:bg-indigo-900/50 px-4 py-2 rounded-full shadow-sm">Front Side ↩</div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.perspective-1000 {
    perspective: 1000px;
}
.preserve-3d {
    transform-style: preserve-3d;
}
.backface-hidden {
    backface-visibility: hidden;
}
.rotate-y-180 {
    transform: rotateY(180deg);
}
</style>
