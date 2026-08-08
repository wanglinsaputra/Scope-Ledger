<script setup>
defineProps({
    type: {
        type: String,
        default: 'button',
    },
});
</script>

<template>
    <button
        :type="type"
        class="inline-flex items-center rounded-md border border-ink/15 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-ink shadow-sm transition hover:bg-paper focus:outline-none focus:ring-2 focus:ring-leaf focus:ring-offset-2 disabled:opacity-25"
    >
        <slot />
    </button>
</template>
