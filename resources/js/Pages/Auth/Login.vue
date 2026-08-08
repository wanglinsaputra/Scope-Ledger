<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GoogleButton from '@/Components/GoogleButton.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PasswordInput from '@/Components/PasswordInput.vue';
import { useI18n } from 'vue-i18n';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const { t } = useI18n();

const form = useForm({
    login: '',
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
    <GuestLayout>
        <Head :title="t('auth.login')" />

        <div class="mb-8">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ t('auth.welcome_back') }}</h1>
            <p class="mt-1.5 text-[15px] text-ink/60">{{ t('auth.login_subtitle') }}</p>
        </div>

        <div v-if="status" class="mb-4 text-sm font-medium text-leaf">
            {{ status }}
        </div>

        <GoogleButton class="mb-6" />

        <div class="mb-6 flex items-center gap-3" aria-hidden="true">
            <span class="h-px flex-1 bg-ink/10"></span>
            <span class="text-xs uppercase tracking-widest text-ink/40">or</span>
            <span class="h-px flex-1 bg-ink/10"></span>
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="login" :value="t('auth.email_or_username')" />

                <TextInput
                    id="login"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.login"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.login" />
            </div>

            <div class="mt-4">
                <PasswordInput
                    id="password"
                    :label="t('auth.password')"
                    v-model="form.password"
                    autocomplete="current-password"
                    :error="form.errors.password"
                />
            </div>

            <div class="mt-4 flex items-center justify-between">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span class="ms-2 text-sm text-ink/60">{{ t('auth.remember_me') }}</span>
                </label>

                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="text-sm text-ink/60 underline decoration-ink/30 underline-offset-4 transition hover:text-ink"
                >
                    {{ t('auth.forgot_password') }}
                </Link>
            </div>

            <div class="mt-7">
                <PrimaryButton
                    class="w-full justify-center py-3 text-sm normal-case tracking-normal"
                    :class="{ 'opacity-50': form.processing }"
                    :disabled="form.processing"
                >
                    {{ form.processing ? t('auth.logging_in') : t('auth.login') }}
                </PrimaryButton>
            </div>

            <p class="mt-6 text-center text-sm text-ink/60">
                {{ t('auth.no_account') }}
                <Link :href="route('register')" class="font-medium text-leaf underline decoration-leaf/30 underline-offset-4 transition hover:text-ink">
                    {{ t('auth.register_free') }}
                </Link>
            </p>
        </form>
    </GuestLayout>
</template>
