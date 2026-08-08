<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CurrencySelect from '@/Components/CurrencySelect.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    projects: Array,
    currencies: Array,
});

const { auth } = usePage().props;

const form = useForm({
    name: '',
    description: '',
    client_name: '',
    currency: auth.user.currency || 'USD',
    rate: 0,
});

const submit = () => form.post(route('projects.store'));
</script>

<template>
    <AuthenticatedLayout>
        <Head>
            <title>{{ t('projects.title') }} — {{ t('app_name') }}</title>
            <meta name="description" :content="t('projects.subtitle')" />
        </Head>
        <div class="grid gap-8 lg:grid-cols-[1fr_360px] lg:items-start">
            <section :aria-label="t('projects.title')">
                <header class="mb-6">
                    <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ t('projects.title') }}</h1>
                    <p class="font-mono text-sm text-ink/50">{{ t('projects.subtitle') }}</p>
                </header>

                <div v-if="projects.length" class="space-y-3">
                    <a v-for="p in projects" :key="p.id" :href="route('projects.show', p.id)"
                        class="block rounded-sm border border-ink/10 bg-white p-5 shadow-receipt transition hover:border-leaf/40">
                        <div class="flex items-baseline justify-between gap-4">
                            <h2 class="font-semibold text-ink">{{ p.name }}</h2>
                            <span class="font-mono text-xs uppercase tracking-widest text-leaf">{{ p.currency }}</span>
                        </div>
                        <p v-if="p.client_name" class="mt-1 text-sm text-ink/60">{{ t('projects.client') }}: {{ p.client_name }}</p>
                        <p class="mt-3 font-mono text-xs text-ink/40">{{ p.log_items_count }} {{ t('projects.items') }} · {{ p.updated_at }}</p>
                    </a>
                </div>
                <p v-else class="rounded border border-dashed border-ink/20 p-6 text-center font-mono text-sm text-ink/50">
                    {{ t('projects.no_items') }}
                </p>
            </section>

            <aside :aria-label="t('projects.create_title')" class="rounded-md border border-ink/10 bg-paper p-6 shadow-receipt">
                <h2 class="mb-4 text-lg font-semibold text-ink">{{ t('projects.create_title') }}</h2>
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium text-ink/80">{{ t('projects.project_name') }}</label>
                        <input id="name" type="text" v-model="form.name" required maxlength="255"
                            class="w-full rounded-sm border-ink/20 bg-white px-3 py-2 text-sm text-ink focus:border-leaf focus:ring-leaf" />
                        <p v-if="form.errors.name" class="mt-1 text-xs text-stamp">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label for="client" class="mb-1 block text-sm font-medium text-ink/80">{{ t('projects.client') }}</label>
                        <input id="client" type="text" v-model="form.client_name" maxlength="255"
                            class="w-full rounded-sm border-ink/20 bg-white px-3 py-2 text-sm text-ink focus:border-leaf focus:ring-leaf" />
                    </div>
                    <div>
                        <label for="currency" class="mb-1 block text-sm font-medium text-ink/80">{{ t('projects.currency') }}</label>
                        <CurrencySelect id="currency" v-model="form.currency" :currencies="currencies" />
                    </div>
                    <div>
                        <label for="rate" class="mb-1 block text-sm font-medium text-ink/80">{{ t('projects.hourly_rate') }}</label>
                        <input id="rate" type="number" v-model.number="form.rate" min="0" step="0.01"
                            class="w-full font-mono rounded-sm border border-ink/20 bg-white px-3 py-2 text-sm text-ink focus:border-leaf focus:ring-leaf" />
                    </div>
                    <div>
                        <label for="desc" class="mb-1 block text-sm font-medium text-ink/80">{{ t('projects.notes') }}</label>
                        <textarea id="desc" v-model="form.description" rows="3" maxlength="2000"
                            class="w-full rounded-sm border-ink/20 bg-white px-3 py-2 text-sm text-ink focus:border-leaf focus:ring-leaf"></textarea>
                    </div>
                    <button type="submit" :disabled="form.processing"
                        class="w-full rounded-sm bg-ink px-4 py-2.5 text-sm font-medium text-paper transition hover:opacity-90 disabled:opacity-50">
                        {{ form.processing ? t('projects.saving') : t('projects.create_project') }}
                    </button>
                </form>
            </aside>
        </div>
    </AuthenticatedLayout>
</template>