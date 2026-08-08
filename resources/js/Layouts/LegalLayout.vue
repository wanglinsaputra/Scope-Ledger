<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-paper text-ink">
        <nav class="border-b border-ink/10 bg-white">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
                <Link href="/" class="text-[15px] font-semibold tracking-tight">Scope<span class="text-leaf">Ledger</span></Link>
                <Link href="/" class="text-sm text-ink/60 transition hover:text-ink">Back to home</Link>
            </div>
        </nav>

        <main class="mx-auto max-w-2xl px-4 py-16 sm:px-6">
            <article class="text-[15px] leading-relaxed text-ink/80">
                <slot />
            </article>
        </main>

        <footer class="border-t border-ink/10 bg-white py-8">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-6 text-sm text-ink/50">
                <span class="font-mono text-xs uppercase tracking-widest">Scope Ledger</span>
                <span class="font-mono text-xs">&copy; {{ new Date().getFullYear() }} Scope Ledger</span>
            </div>
        </footer>
    </div>
</template>