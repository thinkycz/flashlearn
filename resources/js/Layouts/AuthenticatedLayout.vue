<script setup>
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import Sidebar from '@/Components/Sidebar.vue';

defineProps({
    hideSidebar: {
        type: Boolean,
        default: false,
    }
});
</script>

<template>
    <div class="app-shell flex flex-col selection:bg-sky-500/30">
        <Navbar />

        <div class="app-container flex flex-1 gap-8 py-8" :class="$slots.header ? 'pt-28' : 'pt-32'">
            <Sidebar v-if="!hideSidebar" />

            <main class="w-full flex-1 space-y-8">
                <header v-if="$slots.header" class="app-surface app-grid-bg overflow-hidden px-6 py-8 sm:px-8">
                    <slot name="header" />
                </header>
                <slot />
            </main>
        </div>

        <Footer />
    </div>
</template>
