<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import SplitAuthLayout from '@/Layouts/SplitAuthLayout.vue';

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
    <SplitAuthLayout title="Create your account" subtitle="Start a deck or study one from the community." active-tab="register">
        <Head title="Create account" />

        <form class="space-y-5" @submit.prevent="submit">
            <div>
                <label for="name" class="app-label">Name</label>
                <input
                    id="name"
                    v-model="form.name"
                    type="text"
                    class="app-field"
                    :aria-invalid="Boolean(form.errors.name)"
                    :aria-describedby="form.errors.name ? 'name-error' : undefined"
                    autocomplete="name"
                    required
                    autofocus
                />
                <InputError id="name-error" class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <label for="register-email" class="app-label">Email address</label>
                <input
                    id="register-email"
                    v-model="form.email"
                    type="email"
                    class="app-field"
                    :aria-invalid="Boolean(form.errors.email)"
                    :aria-describedby="form.errors.email ? 'register-email-error' : undefined"
                    autocomplete="email"
                    required
                />
                <InputError id="register-email-error" class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <label for="register-password" class="app-label">Password</label>
                <input
                    id="register-password"
                    v-model="form.password"
                    type="password"
                    class="app-field"
                    :aria-invalid="Boolean(form.errors.password)"
                    :aria-describedby="form.errors.password ? 'register-password-error' : undefined"
                    autocomplete="new-password"
                    required
                />
                <InputError id="register-password-error" class="mt-2" :message="form.errors.password" />
            </div>

            <div>
                <label for="password-confirmation" class="app-label">Confirm password</label>
                <input
                    id="password-confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    class="app-field"
                    :aria-invalid="Boolean(form.errors.password_confirmation)"
                    :aria-describedby="form.errors.password_confirmation ? 'password-confirmation-error' : undefined"
                    autocomplete="new-password"
                    required
                />
                <InputError id="password-confirmation-error" class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <button type="submit" :disabled="form.processing" class="app-button-primary w-full">
                {{ form.processing ? 'Creating account…' : 'Create account' }}
            </button>
        </form>
    </SplitAuthLayout>
</template>
