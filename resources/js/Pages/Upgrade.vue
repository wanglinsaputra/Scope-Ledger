<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    isPro: Boolean,
    price: Number,
    currency: String,
    lastPayment: Object,
});

const { auth } = usePage().props;
const form = useForm({});
const checkout = () => form.post(route('upgrade.checkout'));

const perks = [
    t('upgrade.perk_1'),
    t('upgrade.perk_2'),
    t('upgrade.perk_3'),
];
</script>

<template>
    <AuthenticatedLayout>
        <Head>
            <title>{{ t('upgrade.title') }} — {{ t('app_name') }}</title>
        </Head>

        <div class="mx-auto max-w-3xl">
            <header class="mb-8">
                <h1 class="text-3xl font-semibold tracking-tight text-ink">{{ t('upgrade.title') }}</h1>
                <p class="mt-2 text-[15px] text-ink/60">{{ t('upgrade.subtitle') }}</p>
            </header>

            <div class="grid gap-6 md:grid-cols-[1fr_320px] md:items-start">
                <div class="rounded-2xl border border-ink/8 bg-white p-8 shadow-[0_24px_48px_-24px_rgba(28,31,38,0.25)]">
                    <div class="flex items-baseline justify-between">
                        <h2 class="text-lg font-semibold tracking-tight text-ink">{{ t('upgrade.pro') }}</h2>
                        <span class="font-mono text-3xl font-semibold tracking-tight text-leaf">{{ currency }} {{ price }}</span>
                    </div>
                    <p class="mt-1 text-sm text-ink/50">{{ t('upgrade.rate_hint') }}</p>

                    <ul class="mt-6 space-y-3 border-t border-ink/8 pt-6">
                        <li v-for="perk in perks" :key="perk" class="flex items-start gap-3 text-sm text-ink/80">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-leaf/10 text-[11px] text-leaf">✓</span>
                            {{ perk }}
                        </li>
                    </ul>

                    <div v-if="lastPayment" class="mt-6 rounded-lg bg-paper p-4 font-mono text-xs text-ink/60">
                        {{ t('upgrade.last_payment') }} <span class="uppercase">{{ lastPayment.status }}</span> · {{ lastPayment.currency }} {{ lastPayment.amount }}
                    </div>
                </div>

                <aside class="space-y-4">
                    <div v-if="isPro" class="rounded-2xl border border-leaf/30 bg-leaf/5 p-6 text-center">
                        <p class="font-mono text-xs uppercase tracking-[0.25em] text-leaf">{{ t('upgrade.current_plan') }}</p>
                        <p class="mt-2 text-xl font-semibold text-ink">Pro</p>
                        <p class="mt-1 text-sm text-ink/60">{{ t('upgrade.watermark_unlocked') }}</p>
                    </div>
                    <div v-else class="rounded-2xl border border-ink/10 bg-paper p-6">
                        <p class="font-mono text-xs uppercase tracking-[0.25em] text-ink/50">{{ t('upgrade.current_plan') }}</p>
                        <p class="mt-2 text-xl font-semibold text-ink">{{ t('upgrade.free') }}</p>
                        <button @click="checkout" :disabled="form.processing"
                            class="mt-4 w-full rounded-full bg-ink px-6 py-3 text-sm font-medium text-paper transition hover:bg-ink/85 disabled:opacity-50">
                            {{ form.processing ? t('upgrade.redirecting') : t('upgrade.upgrade_crypto') }}
                        </button>
                        <p class="mt-3 text-center font-mono text-[11px] text-ink/50">{{ t('upgrade.secured') }}</p>
                    </div>
                    <Link :href="route('projects.index')" class="block text-center text-sm text-ink/60 underline decoration-ink/30 underline-offset-4 hover:text-ink">
                        {{ t('upgrade.back') }}
                    </Link>
                </aside>
            </div>
        </div>
    </AuthenticatedLayout>
</template>