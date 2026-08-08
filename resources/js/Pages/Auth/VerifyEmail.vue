<script setup>
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<template>
    <GuestLayout>
        <Head :title="t('auth.email_verification')" />

        <div class="mb-4 text-[15px] leading-relaxed text-ink/60">
            {{ t('auth.verify_intro') }}
        </div>

        <div
            class="mb-4 text-sm font-medium text-leaf"
            v-if="verificationLinkSent"
        >
            {{ t('auth.verify_sent') }}
        </div>

        <form @submit.prevent="submit">
            <div class="mt-4 flex items-center justify-between">
                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    {{ t('auth.resend_verification') }}
                </PrimaryButton>

                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="rounded-md text-[15px] leading-relaxed text-ink/60 underline hover:text-ink focus:outline-none"
                    >{{ t('nav.logout') }}</Link
                >
            </div>
        </form>
    </GuestLayout>
</template>