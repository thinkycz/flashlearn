<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Forgot Password" />

        <div class="space-y-3">
            <h1 class="text-2xl font-extrabold tracking-tight text-white">Reset your password</h1>
            <p class="text-sm leading-7 text-[var(--app-text-muted)]">
                Enter the email address attached to your account and we’ll send a secure reset link.
            </p>
        </div>

        <div
            v-if="status"
            role="status"
            class="mt-6 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-200"
        >
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="mt-8 space-y-6">
            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="email"
                    :aria-invalid="Boolean(form.errors.email)"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="space-y-4">
                <PrimaryButton
                    class="w-full"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Send reset link
                </PrimaryButton>
                <Link :href="route('login')" class="block text-center text-sm font-semibold text-[var(--app-text-muted)] transition hover:text-white">
                    Back to log in
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>
