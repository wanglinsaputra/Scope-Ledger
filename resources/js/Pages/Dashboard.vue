<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

defineProps({ projects: Array });
</script>

<template>
    <AuthenticatedLayout>
        <Head>
            <title>{{ t('dashboard.title') }} — {{ t('app_name') }}</title>
        </Head>
        <header class="mb-6 flex flex-wrap items-baseline justify-between gap-3">
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ t('dashboard.title') }}</h1>
            <Link :href="route('projects.index')" class="rounded-sm bg-ink px-4 py-2 text-xs font-medium text-paper hover:opacity-90">{{ t('dashboard.new_project') }}</Link>
        </header>

        <section :aria-label="t('dashboard.recent')" class="space-y-3">
            <h2 class="font-mono text-xs uppercase tracking-widest text-ink/50">{{ t('dashboard.recent') }}</h2>
            <a v-for="p in projects" :key="p.id" :href="route('projects.show', p.id)"
                class="block rounded-sm border border-ink/10 bg-white p-5 shadow-receipt transition hover:border-leaf/40">
                <div class="flex items-baseline justify-between gap-4">
                    <h3 class="font-semibold text-ink">{{ p.name }}</h3>
                    <span class="font-mono text-xs uppercase tracking-widest text-leaf">{{ p.currency }}</span>
                </div>
                <p class="mt-2 font-mono text-xs text-ink/40">{{ p.log_items_count }} {{ t('dashboard.items') }}</p>
            </a>
            <p v-if="!projects.length" class="rounded border border-dashed border-ink/20 p-6 text-center font-mono text-sm text-ink/50">
                {{ t('dashboard.none') }} <Link :href="route('projects.index')" class="text-leaf underline">{{ t('dashboard.create_first') }}</Link>
            </p>
        </section>
    </AuthenticatedLayout>
</template>