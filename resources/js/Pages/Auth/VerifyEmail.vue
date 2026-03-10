<script setup>
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
    <GuestLayout>
        <Head title="Email Verification" />

        <div class="space-y-3">
            <h1 class="text-3xl font-black tracking-tight text-white">Verify your email</h1>
            <p class="text-sm leading-7 text-[var(--app-text-muted)]">
                Check your inbox and click the verification link we just sent. If it didn’t arrive, you can request another one here.
            </p>
        </div>

        <div
            class="mt-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-300"
            v-if="verificationLinkSent"
        >
            A fresh verification link has been sent to your email address.
        </div>

        <form @submit.prevent="submit" class="mt-8">
            <div class="flex items-center justify-between gap-4">
                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Resend verification email
                </PrimaryButton>

                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="text-sm font-semibold text-[var(--app-text-muted)] transition hover:text-white"
                    >Log Out</Link
                >
            </div>
        </form>
    </GuestLayout>
</template>
