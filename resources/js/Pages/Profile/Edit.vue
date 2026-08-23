<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    profile: { type: Object, required: true },
    status: { type: String, default: '' },
});

const statusMessage = computed(() => ({
    'password-updated': 'Password updated.',
    'profile-updated': 'Profile updated.',
}[props.status] ?? props.status));
</script>

<template>
    <Head title="Settings" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h1 class="app-title">Settings</h1>
                <p class="mt-2 text-sm font-medium text-slate-400">Manage your account details and security.</p>
            </div>
        </template>

        <div class="mx-auto max-w-3xl space-y-6">
            <p v-if="statusMessage" class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm font-semibold text-emerald-200" role="status">
                {{ statusMessage }}
            </p>
            <div class="app-surface p-6 sm:p-8">
                <UpdateProfileInformationForm :profile="profile" class="max-w-xl" />
            </div>

            <div class="app-surface p-6 sm:p-8">
                <UpdatePasswordForm class="max-w-xl" />
            </div>

            <div class="app-surface p-6 sm:p-8">
                <DeleteUserForm class="max-w-xl" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
