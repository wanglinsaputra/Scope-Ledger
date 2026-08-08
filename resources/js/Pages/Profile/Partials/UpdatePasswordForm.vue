<script setup>
import InputError from '@/Components/InputError.vue';
import PasswordInput from '@/Components/PasswordInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const { t } = useI18n();

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-medium text-ink">
                {{ t('profile.update_password') }}
            </h2>

            <p class="mt-1 text-sm text-ink/60">
                {{ t('profile.password_hint') }}
                secure.
            </p>
        </header>

        <form @submit.prevent="updatePassword" class="mt-6 space-y-6">
            <div>
                <PasswordInput
                    ref="currentPasswordInput"
                    id="current_password"
                    :label="t('profile.current_password')"
                    v-model="form.current_password"
                    autocomplete="current-password"
                    :error="form.errors.current_password"
                />
            </div>

            <div>
                <PasswordInput
                    ref="passwordInput"
                    id="password"
                    :label="t('profile.new_password')"
                    v-model="form.password"
                    autocomplete="new-password"
                    :error="form.errors.password"
                />
            </div>

            <div>
                <PasswordInput
                    id="password_confirmation"
                    :label="t('profile.confirm_password')"
                    v-model="form.password_confirmation"
                    autocomplete="new-password"
                    :error="form.errors.password_confirmation"
                />
            </div>

            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing">{{ t('profile.save') }}</PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-sm text-ink/60"
                    >
                        {{ t('profile.saved') }}
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
