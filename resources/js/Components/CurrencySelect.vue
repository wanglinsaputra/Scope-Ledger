<script setup>
import { computed, onMounted, ref, watch } from 'vue';

const props = defineProps({
    modelValue: { type: String, required: true },
    currencies: { type: Array, required: true },
    id: { type: String, default: 'currency' },
});

const emit = defineEmits(['update:modelValue']);

const open = ref(false);
const query = ref('');
const container = ref(null);

const filtered = computed(() => {
    const q = query.value.trim().toLowerCase();
    if (!q) return props.currencies;
    return props.currencies.filter((c) => c.toLowerCase().includes(q));
});

const select = (code) => {
    emit('update:modelValue', code);
    open.value = false;
    query.value = '';
};

const toggle = () => {
    open.value = !open.value;
    if (open.value) query.value = '';
};

const onDocClick = (e) => {
    if (container.value && !container.value.contains(e.target)) open.value = false;
};

onMounted(() => document.addEventListener('click', onDocClick));

watch(() => open.value, (v) => {
    if (v) query.value = '';
});
</script>

<template>
    <div ref="container" class="relative">
        <button
            type="button"
            :id="id"
            @click="toggle"
            class="flex w-full items-center justify-between rounded-md border border-ink/15 bg-white px-3 py-2.5 text-left text-sm text-ink shadow-sm focus:border-leaf focus:ring-leaf"
            aria-haspopup="listbox"
            :aria-expanded="open"
        >
            <span class="font-mono">{{ modelValue }}</span>
            <svg class="h-4 w-4 text-ink/40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <transition
            enter-active-class="transition duration-100 ease-out"
            enter-from-class="opacity-0 -translate-y-1"
            leave-active-class="transition duration-75 ease-in"
            leave-to-class="opacity-0"
        >
            <div v-if="open" class="absolute z-20 mt-1.5 w-full overflow-hidden rounded-lg border border-ink/10 bg-white shadow-xl">
                <div class="border-b border-ink/5 p-2">
                    <input
                        v-model="query"
                        type="text"
                        placeholder="Search currency…"
                        class="w-full rounded-md border-ink/15 bg-paper px-3 py-1.5 text-sm focus:border-leaf focus:ring-leaf"
                        aria-label="Search currency"
                    />
                </div>
                <ul role="listbox" class="max-h-56 overflow-y-auto p-1">
                    <li v-for="c in filtered" :key="c">
                        <button
                            type="button"
                            role="option"
                            :aria-selected="c === modelValue"
                            @click="select(c)"
                            class="flex w-full items-center justify-between rounded-md px-3 py-2 text-sm text-ink transition hover:bg-paper"
                            :class="c === modelValue ? 'bg-leaf/8 font-medium text-leaf' : ''"
                        >
                            <span class="font-mono">{{ c }}</span>
                            <svg v-if="c === modelValue" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    </li>
                    <li v-if="!filtered.length" class="px-3 py-2 text-sm text-ink/50">No match.</li>
                </ul>
            </div>
        </transition>
    </div>
</template>