<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import GoogleButton from '@/Components/GoogleButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PasswordInput from '@/Components/PasswordInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const form = useForm({
    name: '',
    username: '',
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
    <GuestLayout>
        <Head title="{{ t('auth.create_account') }}" />

        <div class="mb-8">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ t('auth.create_account') }}</h1>
            <p class="mt-1.5 text-[15px] text-ink/60">{{ t('auth.register_subtitle') }}</p>
        </div>

        <GoogleButton class="mb-6" />

        <div class="mb-6 flex items-center gap-3" aria-hidden="true">
            <span class="h-px flex-1 bg-ink/10"></span>
            <span class="text-xs uppercase tracking-widest text-ink/40">or</span>
            <span class="h-px flex-1 bg-ink/10"></span>
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="name" :value="t('auth.name')" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="mt-4">
                <InputLabel for="username" :value="t('auth.username')" />

                <TextInput
                    id="username"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.username"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.username" />
            </div>

            <div class="mt-4">
                <InputLabel for="email" :value="t('auth.email')" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <PasswordInput
                    id="password"
                    :label="t('auth.password')"
                    v-model="form.password"
                    autocomplete="new-password"
                    :error="form.errors.password"
                />
            </div>

            <div class="mt-4">
                <PasswordInput
                    id="password_confirmation"
                    :label="t('auth.confirm_password')"
                    v-model="form.password_confirmation"
                    autocomplete="new-password"
                    :error="form.errors.password_confirmation"
                />
            </div>

            <div class="mt-6 flex items-center justify-between">
                <Link :href="route('login')" class="text-sm text-ink/60 underline decoration-ink/30 underline-offset-4 transition hover:text-ink">
                    {{ t('auth.already_registered') }}
                </Link>

                <PrimaryButton
                    class="ms-4 py-3 text-sm normal-case tracking-normal"
                    :class="{ 'opacity-50': form.processing }"
                    :disabled="form.processing"
                >
                    {{ form.processing ? t('auth.creating') : t('auth.create') }}
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
