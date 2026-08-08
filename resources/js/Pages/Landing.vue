<script setup>
import { computed, ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';
import { formatCurrency } from '@/utils/formatCurrency';
import Typewriter from '@/Components/Typewriter.vue';

const { t, tm } = useI18n();
const { props: pageProps } = usePage();

defineProps({ canLogin: Boolean, canRegister: Boolean });

const scrolled = ref(false);
const enable = typeof window !== 'undefined';

const onScroll = () => {
    scrolled.value = window.scrollY > 8;
};

if (enable) {
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

const headlineWords = computed(() => tm('landing.headline_words'));

const features = computed(() => [
    { title: t('landing.feature_1_title'), copy: t('landing.feature_1_copy'), accent: 'leaf' },
    { title: t('landing.feature_2_title'), copy: t('landing.feature_2_copy'), accent: 'ink' },
    { title: t('landing.feature_3_title'), copy: t('landing.feature_3_copy'), accent: 'stamp' },
]);

const steps = computed(() => [
    { n: '01', title: t('landing.step_1_title'), copy: t('landing.step_1_copy') },
    { n: '02', title: t('landing.step_2_title'), copy: t('landing.step_2_copy') },
    { n: '03', title: t('landing.step_3_title'), copy: t('landing.step_3_copy') },
]);

const mockItems = computed(() => [
    {
        title: 'Extra landing page',
        meta: '2025-06-12 · 3.5 h',
        amount: formatCurrency(525, 'USD', 'en-US'),
    },
    {
        title: 'Unplanned data migration',
        meta: '2025-06-14 · 2 h',
        amount: formatCurrency(300, 'USD', 'en-US'),
    },
    {
        title: 'Logo revision (round 4)',
        meta: '2025-06-15 · flat',
        amount: formatCurrency(150, 'USD', 'en-US'),
    },
]);

const total = computed(() =>
    formatCurrency(975, 'USD', 'en-US'),
);
</script>

<template>
    <Head>
        <title>{{ t('app_name') }} — {{ t('landing.nav_features') }}</title>
        <meta name="description" :content="t('landing.subhead')" />
        <meta name="robots" content="index,follow" />
        <link rel="canonical" href="/" />
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "Scope Ledger",
            "url": "/"
        }
        </script>
    </Head>

    <div class="min-h-screen bg-paper text-ink">
        <nav :class="scrolled ? 'glass-nav border-b border-ink/5 shadow-[0_1px_0_rgba(28,31,38,0.04)]' : 'bg-transparent border-b border-transparent'"
            class="fixed inset-x-0 top-0 z-50 h-16 transition-all duration-300">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
                <span class="text-[15px] font-semibold tracking-tight">Scope<span class="text-leaf">Ledger</span></span>
                <nav class="hidden items-center gap-7 text-sm text-ink/60 md:flex" aria-label="Landing">
                    <a href="#how" class="transition hover:text-ink">{{ t('landing.nav_how') }}</a>
                    <a href="#features" class="transition hover:text-ink">{{ t('landing.nav_features') }}</a>
                </nav>
                <div class="flex items-center gap-2">
                    <template v-if="canLogin">
                        <Link :href="route('login')" class="rounded-full px-4 py-2 text-sm font-medium text-ink transition hover:bg-ink/[0.06]">{{ t('nav.log_in') }}</Link>
                        <Link :href="route('register')" class="rounded-full bg-ink px-5 py-2 text-sm font-medium text-paper shadow-sm transition hover:bg-ink/85">{{ t('nav.sign_up') }}</Link>
                    </template>
                    <template v-else>
                        <Link :href="route('dashboard')" class="rounded-full bg-ink px-5 py-2 text-sm font-medium text-paper shadow-sm transition hover:bg-ink/85">{{ t('nav.open_dashboard') }}</Link>
                    </template>
                </div>
            </div>
        </nav>

        <main>
            <section class="relative overflow-hidden px-4 pt-36 pb-24 sm:px-6 lg:pt-44 lg:pb-32">
                <div v-reveal class="mx-auto max-w-3xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full border border-ink/10 bg-white px-4 py-1.5 text-xs font-medium tracking-wide text-ink/70 shadow-sm">
                        {{ t('landing.for_fixed') }}
                    </span>
                    <h1 v-reveal :delay="1" class="mx-auto mt-8 text-balance text-5xl font-semibold leading-[1.05] tracking-tight sm:text-6xl lg:text-7xl">
                        {{ t('landing.headline_1') }}
                        <span class="block"><Typewriter :words="headlineWords" /></span>
                    </h1>
                    <p v-reveal :delay="2" class="mx-auto mt-6 max-w-xl text-pretty text-lg leading-relaxed text-ink/60 sm:text-xl">
                        {{ t('landing.subhead') }}
                    </p>
                    <div v-reveal :delay="3" class="mt-10 flex flex-wrap items-center justify-center gap-3">
                        <Link :href="route('register')" class="rounded-full bg-leaf px-7 py-3.5 text-[15px] font-medium text-white shadow-[0_8px_24px_-8px_rgba(58,107,92,0.5)] transition hover:bg-leaf/90 active:scale-[0.98]">
                            {{ t('landing.start_free') }}
                        </Link>
                        <a href="#how" class="rounded-full border border-ink/15 bg-white px-7 py-3.5 text-[15px] font-medium text-ink transition hover:border-ink/30 active:scale-[0.98]">
                            {{ t('landing.how_works') }}
                        </a>
                    </div>
                </div>

                <div v-reveal :delay="4" class="relative mx-auto mt-20 max-w-2xl sm:mt-24">
                    <div class="absolute -inset-x-8 -top-10 bottom-0 -z-10 rounded-[3rem] bg-gradient-to-b from-leaf/5 to-transparent blur-2xl" aria-hidden="true"></div>
                    <div class="receipt-mock relative rounded-[1.75rem] border border-ink/5 bg-white px-8 py-8 sm:px-10">
                        <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-[1.75rem] select-none" aria-hidden="true">
                            <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 -rotate-[-28deg] w-[140%] opacity-[0.05]">
                                <p class="text-center font-mono text-lg font-semibold tracking-[0.5em] text-ink whitespace-nowrap">SCOPE LEDGER</p>
                                <p class="mt-6 text-center font-mono text-lg font-semibold tracking-[0.5em] text-ink whitespace-nowrap">SCOPE LEDGER</p>
                            </div>
                        </div>
                        <div class="flex items-baseline justify-between">
                            <div>
                                <p class="text-sm font-semibold tracking-tight">Acme Website Redesign</p>
                                <p class="mt-0.5 font-mono text-xs text-ink/50">{{ t('landing.client') }}: Acme Corp</p>
                            </div>
                            <span class="rounded-full bg-leaf/10 px-3 py-1 font-mono text-[11px] font-medium uppercase tracking-widest text-leaf">USD</span>
                        </div>
                        <div class="relative mt-6 space-y-3 border-t border-dashed border-ink/10 pt-6">
                            <div v-for="(item, i) in mockItems" :key="item.title"
                                class="flex items-start justify-between gap-4 text-sm"
                                :class="{ 'opacity-45': i === 2 }">
                                <div>
                                    <p class="font-medium text-ink">{{ item.title }}</p>
                                    <p class="mt-0.5 font-mono text-xs text-ink/50">{{ item.meta }}</p>
                                </div>
                                <p class="shrink-0 font-mono text-sm tracking-tighter text-ink">{{ item.amount }}</p>
                            </div>
                        </div>
                        <div class="relative mt-6 flex items-baseline justify-between border-t-2 border-dashed border-ink/15 pt-6">
                            <span class="font-mono text-[11px] uppercase tracking-[0.25em] text-ink/50">Total due</span>
                            <span class="font-mono text-2xl font-semibold tracking-tight text-leaf">{{ total }}</span>
                        </div>
                        <div class="relative mt-6 flex justify-center">
                            <span class="inline-block border-2 border-leaf/50 px-3 py-1 font-mono text-[10px] uppercase tracking-[0.25em] text-leaf">Recorded</span>
                        </div>
                    </div>
                </div>
            </section>

            <section id="how" aria-label="{{ t('landing.nav_how') }}" class="border-t border-ink/5 bg-white px-6 py-24 sm:px-6">
                <div class="mx-auto max-w-6xl">
                    <h2 v-reveal class="max-w-xl text-balance text-3xl font-semibold tracking-tight sm:text-4xl">{{ t('landing.how_title') }}</h2>
                    <p v-reveal :delay="1" class="mt-4 max-w-2xl text-pretty text-lg text-ink/60">{{ t('landing.how_sub') }}</p>
                    <div class="mt-14 grid gap-6 md:grid-cols-3">
                        <div v-for="(s, i) in steps" :key="s.n" v-reveal class="group rounded-2xl border border-ink/8 bg-paper p-8 transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_48px_-24px_rgba(28,31,38,0.25)]">
                            <p class="font-mono text-3xl font-semibold text-leaf/40 transition group-hover:text-leaf">{{ s.n }}</p>
                            <h3 class="mt-5 text-lg font-semibold tracking-tight">{{ s.title }}</h3>
                            <p class="mt-2 text-pretty text-[15px] leading-relaxed text-ink/60">{{ s.copy }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="features" aria-label="{{ t('landing.nav_features') }}" class="px-6 py-24 sm:px-6">
                <div class="mx-auto max-w-6xl">
                    <div class="grid gap-px overflow-hidden rounded-3xl border border-ink/8 bg-ink/8 md:grid-cols-3">
                        <div v-for="(f, i) in features" :key="f.title" v-reveal
                            class="bg-paper p-10 transition duration-300 hover:bg-white">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full border border-ink/10 bg-white">
                                <span class="font-mono text-sm font-medium" :class="`text-${f.accent}`">0{{ i + 1 }}</span>
                            </div>
                            <h3 class="mt-6 text-lg font-semibold tracking-tight">{{ f.title }}</h3>
                            <p class="mt-2 text-pretty text-[15px] leading-relaxed text-ink/60">{{ f.copy }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="relative overflow-hidden px-6 pb-28 pt-24 sm:px-6">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 v-reveal class="text-balance text-3xl font-semibold tracking-tight sm:text-4xl">{{ t('landing.cta_title') }}</h2>
                    <p v-reveal :delay="1" class="mx-auto mt-4 max-w-xl text-pretty text-lg text-ink/60">{{ t('landing.cta_sub') }}</p>
                    <div v-reveal :delay="2" class="mt-9 flex justify-center">
                        <Link :href="route('register')" class="group inline-flex items-center gap-2 rounded-full bg-ink px-8 py-4 text-[15px] font-medium text-paper shadow-lg transition hover:bg-ink/85 active:scale-[0.98]">
                            {{ t('landing.cta_button') }}
                            <span class="transition-transform group-hover:translate-x-0.5" aria-hidden="true">→</span>
                        </Link>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-ink/10 bg-white py-10">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-6 text-sm text-ink/50 sm:flex-row">
                <span class="font-mono text-xs uppercase tracking-widest">Scope Ledger</span>
                <nav class="flex items-center gap-6 text-xs" aria-label="{{ t('common.terms') }}">
                    <Link :href="route('terms')" class="transition hover:text-ink">{{ t('common.terms') }}</Link>
                    <Link :href="route('privacy')" class="transition hover:text-ink">{{ t('common.privacy') }}</Link>
                    <span class="font-mono">&copy; {{ new Date().getFullYear() }} Scope Ledger</span>
                </nav>
            </div>
        </footer>
    </div>
</template>