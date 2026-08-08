<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatCurrency } from '@/utils/formatCurrency';
import { Link, Head, router, useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { computed, onMounted, ref, watch } from 'vue';

const { t } = useI18n();

const props = defineProps({ project: Object, isPro: Boolean, currencies: Array });

const { auth, locale } = usePage().props;
const uiLocale = locale || auth.user?.locale || 'en';
const currency = props.project.currency;

const form = useForm({
    title: '',
    description: '',
    scope: 'extra',
    hours: null,
    amount: null,
    date: new Date().toISOString().slice(0, 10),
});

const editForm = useForm({
    title: '',
    description: '',
    scope: 'extra',
    hours: null,
    amount: null,
    date: new Date().toISOString().slice(0, 10),
});

const editingId = ref(null);
const totals = computed(() => {
    const items = props.project.log_items ?? [];
    const extra = items.filter((i) => i.scope === 'extra');
    const hours = extra.reduce((s, i) => s + Number(i.hours || 0), 0);
    const ratev = Number(props.project.rate || 0);
    const amount = extra.reduce(
        (s, i) => s + (Number(i.amount || 0) || (Number(i.hours || 0) * ratev)),
        0,
    );
    return { hours, amount, count: extra.length };
});

const submit = () => form.post(route('log-items.store', props.project.id), {
    preserveScroll: true,
    onSuccess: () => form.reset('title', 'description', 'hours', 'amount', 'scope', 'date'),
});

const toggle = (item) => router.post(route('log-items.toggle', [props.project.id, item.id]), {}, { preserveScroll: true });

const toggleWatermark = () => router.post(route('projects.watermark', props.project.id), {}, { preserveScroll: true });

const remove = (item) => {
    if (confirm(t('projects.confirm_delete_item', { title: item.title }))) {
        router.delete(route('log-items.destroy', [props.project.id, item.id]), { preserveScroll: true });
    }
};

const startEdit = (item) => {
    editingId.value = item.id;
    editForm.title = item.title;
    editForm.description = item.description ?? '';
    editForm.scope = item.scope;
    editForm.hours = item.hours ?? null;
    editForm.amount = item.amount ?? null;
    editForm.date = item.date;
};

const cancelEdit = () => {
    editingId.value = null;
    editForm.reset();
};

const saveEdit = (item) => {
    editForm.patch(route('log-items.update', [props.project.id, item.id]), {
        preserveScroll: true,
        onSuccess: () => cancelEdit(),
    });
};

const deleteProject = () => {
    if (confirm(t('projects.confirm_delete_project', { name: props.project.name }))) {
        router.delete(route('projects.destroy', props.project.id));
    }
};

const copyLink = () => navigator.clipboard.writeText(window.location.origin + route('receipt.show', props.project.token));

const formatAmount = (item) => {
    if (item.scope !== 'extra') return '';
    const amount = Number(item.amount || 0) || (Number(item.hours || 0) * Number(props.project.rate || 0));
    return formatCurrency(amount, currency, uiLocale);
};

const animatedAmount = ref(0);

const animateTo = (target) => {
    animatedAmount.value = 0;
    const start = performance.now();
    const duration = 500;
    const tick = (now) => {
        const p = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - p, 3);
        animatedAmount.value = target * eased;
        if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
};

watch(() => totals.value.amount, (v) => {
    if (document && !document.hidden) animateTo(v);
});
onMounted(() => {
    if (totals.value.amount) animateTo(totals.value.amount);
});
</script>

<template>
    <AuthenticatedLayout>
        <Head>
            <title>{{ project.name }} — {{ t('app_name') }}</title>
            <meta name="description" :content="project.name" />
        </Head>
        <div class="mb-6 flex flex-wrap items-baseline justify-between gap-3">
            <div>
                <Link :href="route('projects.index')" class="font-mono text-xs uppercase tracking-widest text-ink/50 hover:text-leaf">{{ t('receipt.breadcrumb') }}</Link>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ project.name }}</h1>
                <p v-if="project.client_name" class="font-mono text-sm text-ink/50">{{ t('projects.client') }}: {{ project.client_name }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-sm border border-ink/15 px-2 py-1 font-mono text-xs uppercase tracking-widest text-leaf">{{ currency }}</span>
                <button v-if="isPro" @click="toggleWatermark" class="rounded-sm border border-ink/20 px-3 py-1.5 text-xs font-medium text-ink hover:bg-white">
                    {{ project.watermark_enabled ? t('projects.watermark_on') : t('projects.watermark_off') }}
                </button>
                <button @click="copyLink" class="rounded-sm border border-ink/20 px-3 py-1.5 text-xs font-medium text-ink hover:bg-white">{{ t('projects.copy_link') }}</button>
                <a :href="route('receipt.show', project.token)" target="_blank" class="rounded-sm bg-ink px-3 py-1.5 text-xs font-medium text-paper hover:opacity-90">{{ t('projects.open_receipt') }}</a>
                <button @click="deleteProject" class="rounded-sm border border-stamp/40 px-3 py-1.5 text-xs font-medium text-stamp hover:bg-stamp/5">{{ t('projects.delete_project') }}</button>
            </div>
        </div>

        <div class="grid gap-8 lg:grid-cols-[1fr_340px] lg:items-start">
            <section aria-label="Log items" class="space-y-3">
                <div v-for="item in project.log_items" :key="item.id"
                    class="rounded-sm border border-ink/10 bg-white p-4 shadow-receipt">
                    <template v-if="editingId === item.id">
                        <form @submit.prevent="saveEdit(item)" class="space-y-3">
                            <input v-model="editForm.title" required maxlength="255" class="w-full rounded-sm border-ink/20 px-3 py-2 text-sm focus:border-leaf focus:ring-leaf" />
                            <input v-model="editForm.description" maxlength="2000" :placeholder="t('projects.notes')" class="w-full rounded-sm border-ink/20 px-3 py-2 text-sm focus:border-leaf focus:ring-leaf" />
                            <div class="grid grid-cols-3 gap-3">
                                <select v-model="editForm.scope" class="rounded-sm border-ink/20 px-2 py-2 text-sm focus:border-leaf">
                                    <option value="extra">{{ t('projects.extra') }}</option>
                                    <option value="in-scope">{{ t('projects.in_scope') }}</option>
                                </select>
                                <input v-model.number="editForm.hours" type="number" min="0" step="0.25" :placeholder="t('projects.hours_label')" class="rounded-sm border-ink/20 px-2 py-2 font-mono text-sm focus:border-leaf" />
                                <input v-model.number="editForm.amount" type="number" min="0" step="0.01" :placeholder="t('projects.amount_label')" class="rounded-sm border-ink/20 px-2 py-2 font-mono text-sm focus:border-leaf" />
                            </div>
                            <input v-model="editForm.date" type="date" required class="rounded-sm border-ink/20 px-2 py-2 text-sm focus:border-leaf" />
                            <div class="flex gap-2">
                                <button type="submit" :disabled="editForm.processing" class="rounded-sm bg-leaf px-3 py-1.5 text-xs font-medium text-white disabled:opacity-50">{{ t('projects.save') }}</button>
                                <button type="button" @click="cancelEdit" class="rounded-sm border border-ink/20 px-3 py-1.5 text-xs text-ink">{{ t('projects.cancel') }}</button>
                            </div>
                        </form>
                    </template>
                    <template v-else>
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-medium text-ink" :class="item.scope === 'in-scope' ? 'line-through text-ink/40' : ''">{{ item.title }}</p>
                                <p v-if="item.description" class="text-sm text-ink/60">{{ item.description }}</p>
                                <p class="mt-1 font-mono text-xs text-ink/50">
                                    {{ item.date }} <template v-if="item.hours">· {{ item.hours }} {{ t('projects.hours') }}</template>
                                    <span class="ml-2 uppercase tracking-wider" :class="item.scope === 'extra' ? 'text-stamp' : 'text-leaf'">{{ item.scope }}</span>
                                </p>
                            </div>
                            <div class="flex shrink-0 flex-col items-end gap-1">
                                <span class="font-mono text-sm tracking-tighter" :class="item.scope === 'in-scope' ? 'text-ink/30 line-through' : 'text-ink'">
                                    {{ item.scope === 'extra' ? formatAmount(item) : t('projects.included') }}
                                </span>
                                <div class="flex gap-2">
                                    <button @click="startEdit(item)" class="font-mono text-[11px] uppercase text-ink/50 hover:text-leaf">{{ t('projects.edit') }}</button>
                                    <button @click="toggle(item)" class="font-mono text-[11px] uppercase text-ink/50 hover:text-leaf">{{ t('projects.toggle') }}</button>
                                    <button @click="remove(item)" class="font-mono text-[11px] uppercase text-ink/50 hover:text-stamp">{{ t('projects.delete') }}</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                <p v-if="!project.log_items.length" class="rounded border border-dashed border-ink/20 p-6 text-center font-mono text-sm text-ink/50">
                    {{ t('projects.no_items') }}
                </p>
            </section>

            <aside class="space-y-4 lg:sticky lg:top-4">
                <div class="rounded-md border border-ink/10 bg-paper p-5 shadow-receipt">
                    <p class="font-mono text-xs uppercase tracking-[0.25em] text-ink/50">{{ t('projects.running_total') }}</p>
                    <p class="mt-2 font-mono text-3xl font-semibold tracking-tighter text-leaf">
                        {{ formatCurrency(animatedAmount, currency, uiLocale) }}
                    </p>
                    <p class="mt-1 font-mono text-xs text-ink/50">{{ totals.count }} {{ t('projects.extras') }} · {{ totals.hours }} {{ t('projects.hours') }}</p>
                </div>

                <div class="rounded-md border border-ink/10 bg-paper p-6 shadow-receipt">
                    <h2 class="mb-4 text-lg font-semibold text-ink">{{ t('projects.quick_log') }}</h2>
                    <form @submit.prevent="submit" class="space-y-3">
                        <div>
                            <label for="ititle" class="mb-1 block text-sm font-medium text-ink/80">{{ t('projects.title_label') }}</label>
                            <input id="ititle" v-model="form.title" required maxlength="255" class="w-full rounded-sm border-ink/20 bg-white px-3 py-2 text-sm focus:border-leaf focus:ring-leaf" />
                            <p v-if="form.errors.title" class="mt-1 text-xs text-stamp">{{ form.errors.title }}</p>
                        </div>
                        <div>
                            <label for="iscope" class="mb-1 block text-sm font-medium text-ink/80">{{ t('projects.scope_label') }}</label>
                            <select id="iscope" v-model="form.scope" class="w-full rounded-sm border-ink/20 bg-white px-3 py-2 text-sm focus:border-leaf focus:ring-leaf">
                                <option value="extra">{{ t('projects.out_of_scope') }}</option>
                                <option value="in-scope">{{ t('projects.in_scope_opt') }}</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="ihours" class="mb-1 block text-sm font-medium text-ink/80">{{ t('projects.hours_label') }}</label>
                                <input id="ihours" type="number" min="0" step="0.25" v-model.number="form.hours" class="w-full font-mono rounded-sm border-ink/20 bg-white px-3 py-2 text-sm focus:border-leaf focus:ring-leaf" />
                            </div>
                            <div>
                                <label for="iamount" class="mb-1 block text-sm font-medium text-ink/80">{{ t('projects.amount_label') }}</label>
                                <input id="iamount" type="number" min="0" step="0.01" v-model.number="form.amount" class="w-full font-mono rounded-sm border-ink/20 bg-white px-3 py-2 text-sm focus:border-leaf focus:ring-leaf" />
                                <p v-if="form.errors.amount" class="mt-1 text-xs text-stamp">{{ form.errors.amount }}</p>
                            </div>
                        </div>
                        <div>
                            <label for="idate" class="mb-1 block text-sm font-medium text-ink/80">{{ t('projects.date_label') }}</label>
                            <input id="idate" type="date" v-model="form.date" required class="w-full rounded-sm border-ink/20 bg-white px-3 py-2 text-sm focus:border-leaf focus:ring-leaf" />
                        </div>
                        <button type="submit" :disabled="form.processing" class="w-full rounded-sm bg-leaf px-4 py-2.5 text-sm font-medium text-white transition hover:opacity-90 disabled:opacity-50">
                            {{ form.processing ? t('projects.saving') : t('projects.add_item') }}
                        </button>
                    </form>
                </div>
            </aside>
        </div>
    </AuthenticatedLayout>
</template>