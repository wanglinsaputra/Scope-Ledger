<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen flex-col items-center justify-center bg-paper px-4 py-10">
        <Link href="/" class="mb-8 block text-2xl font-semibold tracking-tight text-ink">
            Scope<span class="text-leaf">Ledger</span>
        </Link>

        <div class="w-full max-w-md rounded-2xl border border-ink/8 bg-white p-8 shadow-[0_2px_4px_rgba(28,31,38,0.04),0_24px_48px_-24px_rgba(28,31,38,0.25)]">
            <slot />
        </div>
    </div>
</template>