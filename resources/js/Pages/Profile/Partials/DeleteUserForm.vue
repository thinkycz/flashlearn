<script setup>
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);
const deleteTrigger = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;

    nextTick(() => passwordInput.value.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;

    form.clearErrors();
    form.reset();
    nextTick(() => deleteTrigger.value?.$el?.focus?.() ?? deleteTrigger.value?.focus?.());
};
</script>

<template>
    <section class="space-y-6">
        <header>
            <h2 class="text-xl font-bold text-white">
                Delete account
            </h2>

            <p class="mt-2 text-sm text-[var(--app-text-muted)]">
                Permanently remove your account, decks, saved items, and study history.
            </p>
        </header>

        <DangerButton ref="deleteTrigger" @click="confirmUserDeletion">Delete account</DangerButton>

        <Modal aria-label="Delete account confirmation" :show="confirmingUserDeletion" @close="closeModal">
            <div class="bg-[var(--app-surface)] p-6 text-white">
                <h2
                    class="text-lg font-bold text-white"
                >
                    Delete your account?
                </h2>

                <p class="mt-3 text-sm leading-6 text-[var(--app-text-muted)]">
                    This cannot be undone. Enter your password to confirm that you want to permanently remove your account and all of its data.
                </p>

                <div class="mt-6">
                    <InputLabel
                        for="delete-account-password"
                        value="Password"
                    />

                    <TextInput
                        id="delete-account-password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="mt-2 block w-full"
                        autocomplete="current-password"
                        :aria-invalid="Boolean(form.errors.password)"
                        @keyup.enter="deleteUser"
                    />

                    <InputError :message="form.errors.password" class="mt-2" />
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <SecondaryButton @click="closeModal">
                        Cancel
                    </SecondaryButton>

                    <DangerButton
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        {{ form.processing ? 'Deleting…' : 'Delete account' }}
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </section>
</template>
