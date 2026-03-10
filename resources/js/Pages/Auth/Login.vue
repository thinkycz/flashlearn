<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import SplitAuthLayout from '@/Layouts/SplitAuthLayout.vue';
import InputError from '@/Components/InputError.vue';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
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
    <SplitAuthLayout title="Welcome back!" subtitle="Ready to master new skills today?" activeTab="login">
        <Head title="Log in" />

        <div v-if="status" class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-300">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div>
                <label for="email" class="app-label">Email Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-[var(--app-text-soft)]">mail</span>
                    </div>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        class="app-field block w-full pl-12"
                        placeholder="name@example.com"
                        required
                        autofocus
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between">
                    <label for="password" class="app-label mb-0">Password</label>
                    <Link v-if="canResetPassword" :href="route('password.request')" class="text-sm font-semibold text-[var(--app-secondary)] hover:text-white">
                        Forgot password?
                    </Link>
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-[var(--app-text-soft)]">lock</span>
                    </div>
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        class="app-field block w-full pl-12 tracking-[0.2em]"
                        placeholder="••••••••"
                        required
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <button type="submit" :disabled="form.processing" class="app-button-primary w-full disabled:cursor-not-allowed disabled:opacity-50">
                Sign In
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </button>
        </form>

        <div class="mt-10">
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-[var(--app-border)]"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="bg-[#13232c] px-4 font-medium text-[var(--app-text-soft)]">Shipped auth behavior</span>
                </div>
            </div>

            <div class="mt-8 rounded-2xl border border-[var(--app-border)] bg-[var(--app-surface-soft)]/70 px-4 py-4 text-sm text-[var(--app-text-muted)]">
                Some Stitch variants showed social sign-in buttons, but the production app uses secure email/password auth only.
            </div>

            <p class="mt-10 text-center text-xs font-medium text-[var(--app-text-soft)]">
                By signing in, you agree to our Terms of Service and Privacy Policy.
            </p>
        </div>
    </SplitAuthLayout>
</template>
