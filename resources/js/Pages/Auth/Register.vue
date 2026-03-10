<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import SplitAuthLayout from '@/Layouts/SplitAuthLayout.vue';
import InputError from '@/Components/InputError.vue';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <SplitAuthLayout title="Create an account" subtitle="Join millions of learners today" activeTab="register">
        <Head title="Register" />

        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <label for="name" class="app-label">Full Name</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-[var(--app-text-soft)]">person</span>
                    </div>
                    <input id="name" v-model="form.name" type="text" class="app-field block w-full pl-12" placeholder="John Doe" required autofocus />
                </div>
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <label for="email" class="app-label">Email Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-[var(--app-text-soft)]">mail</span>
                    </div>
                    <input id="email" v-model="form.email" type="email" class="app-field block w-full pl-12" placeholder="name@example.com" required />
                </div>
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="password" class="app-label">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-[var(--app-text-soft)]">lock</span>
                        </div>
                        <input id="password" v-model="form.password" type="password" class="app-field block w-full pl-12 tracking-[0.2em]" placeholder="••••••" required />
                    </div>
                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <div>
                    <label for="password_confirmation" class="app-label">Confirm</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-[var(--app-text-soft)]">verified_user</span>
                        </div>
                        <input id="password_confirmation" v-model="form.password_confirmation" type="password" class="app-field block w-full pl-12 tracking-[0.2em]" placeholder="••••••" required />
                    </div>
                    <InputError class="mt-2" :message="form.errors.password_confirmation" />
                </div>
            </div>

            <button type="submit" :disabled="form.processing" class="app-button-primary mt-4 w-full disabled:cursor-not-allowed disabled:opacity-50">
                Create Account
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="pb-5 text-xs font-medium text-[var(--app-text-soft)]">
                By creating an account, you agree to our Terms of Service and Privacy Policy.
            </p>
        </div>
    </SplitAuthLayout>
</template>
