<script setup>
import { ref } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();
const showingNavigationDropdown = ref(false);
</script>

<template>
    <div>
        <div class="min-h-screen bg-paper">
            <nav class="border-b border-ink/10 bg-white">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between">
                        <div class="flex">
                            <div class="flex shrink-0 items-center">
                                <Link href="/dashboard" class="font-mono font-semibold tracking-tight text-ink">
                                    Scope<span class="text-leaf">Ledger</span>
                                </Link>
                            </div>
                        </div>

                        <div class="hidden sm:ms-6 sm:flex sm:items-center">
                            <div class="relative ms-3">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button type="button" class="inline-flex items-center rounded-sm px-3 py-2 text-sm font-medium leading-4 text-ink transition hover:bg-paper focus:outline-none">
                                                {{ $page.props.auth.user.name }}
                                                <svg class="-me-0.5 ms-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>
                                    <template #content>
                                        <DropdownLink :href="route('projects.index')">
                                            {{ t('nav.projects') }}
                                        </DropdownLink>
                                        <DropdownLink :href="route('upgrade.index')">
                                            {{ t('nav.upgrade') }}
                                        </DropdownLink>
                                        <DropdownLink :href="route('settings.edit')">
                                            {{ t('nav.settings') }}
                                        </DropdownLink>
                                        <DropdownLink :href="route('profile.edit')">
                                            {{ t('nav.profile') }}
                                        </DropdownLink>
                                        <DropdownLink :href="route('logout')" method="post" as="button">
                                            {{ t('nav.logout') }}
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <div class="flex items-center sm:hidden">
                            <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="inline-flex items-center justify-center rounded-md p-2 text-ink hover:bg-paper focus:outline-none">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="sm:hidden">
                    <div class="space-y-1 px-4 pb-3 pt-2">
                        <ResponsiveNavLink :href="route('projects.index')">{{ t('nav.projects') }}</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('upgrade.index')">{{ t('nav.upgrade') }}</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('settings.edit')">{{ t('nav.settings') }}</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('profile.edit')">{{ t('nav.profile') }}</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('logout')" method="post" as="button">{{ t('nav.logout') }}</ResponsiveNavLink>
                    </div>
                </div>
            </nav>

            <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <slot />
            </main>

            <footer class="border-t border-ink/10 bg-white py-6">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 text-xs text-ink/50 sm:px-6 lg:px-8">
                    <span class="font-mono uppercase tracking-widest">Scope Ledger</span>
                    <nav class="flex items-center gap-5" aria-label="Legal">
                        <Link :href="route('terms')" class="transition hover:text-ink">{{ t('common.terms') }}</Link>
                        <Link :href="route('privacy')" class="transition hover:text-ink">{{ t('common.privacy') }}</Link>
                        <span class="font-mono">&copy; {{ new Date().getFullYear() }} Scope Ledger</span>
                    </nav>
                </div>
            </footer>
        </div>
    </div>
</template>