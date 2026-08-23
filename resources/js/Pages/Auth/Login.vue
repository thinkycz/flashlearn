<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import SplitAuthLayout from '@/Layouts/SplitAuthLayout.vue';

defineProps({
    canResetPassword: {
        type: Boolean,
        default: false,
    },
    status: {
        type: String,
        default: '',
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <SplitAuthLayout title="Welcome back" subtitle="Log in to continue your study plan." active-tab="login">
        <Head title="Log in" />

        <div v-if="status" role="status" class="mb-6 rounded-lg border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-200">
            {{ status }}
        </div>

        <form class="space-y-5" @submit.prevent="submit">
            <div>
                <label for="email" class="app-label">Email address</label>
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    class="app-field"
                    :aria-invalid="Boolean(form.errors.email)"
                    :aria-describedby="form.errors.email ? 'email-error' : undefined"
                    autocomplete="email"
                    required
                    autofocus
                />
                <InputError id="email-error" class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <div class="flex items-center justify-between gap-4">
                    <label for="password" class="app-label">Password</label>
                    <Link v-if="canResetPassword" :href="route('password.request')" class="mb-2 text-sm font-semibold text-[var(--app-secondary)] transition hover:text-white">
                        Forgot password?
                    </Link>
                </div>
                <input
                    id="password"
                    v-model="form.password"
                    type="password"
                    class="app-field"
                    :aria-invalid="Boolean(form.errors.password)"
                    :aria-describedby="form.errors.password ? 'password-error' : undefined"
                    autocomplete="current-password"
                    required
                />
                <InputError id="password-error" class="mt-2" :message="form.errors.password" />
            </div>

            <label class="inline-flex cursor-pointer items-center gap-3 text-sm text-[var(--app-text-muted)]">
                <input v-model="form.remember" type="checkbox" class="rounded border-[var(--app-border)] bg-black/30 text-[var(--app-primary)] focus:ring-[var(--app-secondary)]" />
                Keep me logged in
            </label>

            <button type="submit" :disabled="form.processing" class="app-button-primary w-full">
                {{ form.processing ? 'Logging in…' : 'Log in' }}
            </button>
        </form>
    </SplitAuthLayout>
</template>
