<script setup>
import SplitAuthLayout from '@/Layouts/SplitAuthLayout.vue';
</script>

<template>
    <SplitAuthLayout title="Account access" subtitle="Stay in sync with the same polished FlashLearn experience across every auth flow." activeTab="">
        <slot />
    </SplitAuthLayout>
</template>
