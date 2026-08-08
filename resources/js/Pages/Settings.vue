<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const props = defineProps({
    currencies: Array,
    locales: Array,
});

const { t } = useI18n();
const { auth } = usePage().props;

const currentLocale = (auth.user.locale || 'en').split(/[-_]/)[0].toLowerCase();

const form = useForm({
    currency: auth.user.currency || 'USD',
    locale: currentLocale === 'id' ? 'id' : 'en',
});

const submit = () => form.patch(route('settings.update'));
</script>

<template>
    <AuthenticatedLayout>
        <Head>
            <title>{{ t('settings.title') }} — {{ t('app_name') }}</title>
        </Head>

        <div class="mx-auto max-w-2xl">
            <header class="mb-8">
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ t('settings.title') }}</h1>
                <p class="mt-1 text-[15px] text-ink/60">{{ t('settings.subtitle') }}</p>
            </header>

            <form @submit.prevent="submit" class="rounded-2xl border border-ink/8 bg-white p-8 shadow-[0_24px_48px_-24px_rgba(28,31,38,0.25)]">
                <div>
                    <label for="currency" class="mb-1 block text-sm font-medium text-ink/80">{{ t('settings.currency') }}</label>
                    <select id="currency" v-model="form.currency" class="w-full rounded-md border-ink/15 bg-white px-3 py-2.5 text-sm focus:border-leaf focus:ring-leaf">
                        <option v-for="c in currencies" :key="c" :value="c">{{ c }}</option>
                    </select>
                    <p class="mt-1 text-xs text-ink/50">{{ t('settings.currency_hint') }}</p>
                </div>

                <div class="mt-6">
                    <label for="locale" class="mb-1 block text-sm font-medium text-ink/80">{{ t('settings.language') }}</label>
                    <select id="locale" v-model="form.locale" class="w-full rounded-md border-ink/15 bg-white px-3 py-2.5 text-sm focus:border-leaf focus:ring-leaf">
                        <option v-for="l in locales" :key="l.code" :value="l.code">{{ l.name }}</option>
                    </select>
                    <p class="mt-1 text-xs text-ink/50">{{ t('settings.language_hint') }}</p>
                </div>

                <div class="mt-8 flex items-center gap-4">
                    <button type="submit" :disabled="form.processing" class="rounded-full bg-ink px-6 py-2.5 text-sm font-medium text-paper transition hover:bg-ink/85 disabled:opacity-50">
                        {{ form.processing ? t('settings.saving') : t('settings.save') }}
                    </button>
                    <p v-if="form.recentlySuccessful" class="text-sm text-leaf">{{ t('settings.saved') }}</p>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>