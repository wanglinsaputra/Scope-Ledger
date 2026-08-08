<script setup>
import { onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    words: { type: Array, required: true },
    typeSpeed: { type: Number, default: 70 },
    deleteSpeed: { type: Number, default: 40 },
    holdMs: { type: Number, default: 1800 },
});

const displayed = ref('');
let wordIndex = 0;
let charIndex = 0;
let deleting = false;
let timer = null;

const reduced = typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const tick = () => {
    const word = props.words[wordIndex];

    if (reduced) {
        displayed.value = word;
        return;
    }

    if (!deleting) {
        charIndex++;
        displayed.value = word.slice(0, charIndex);
        if (charIndex === word.length) {
            deleting = true;
            timer = setTimeout(tick, props.holdMs);
            return;
        }
        timer = setTimeout(tick, props.typeSpeed);
        return;
    }

    charIndex--;
    displayed.value = word.slice(0, charIndex);
    if (charIndex === 0) {
        deleting = false;
        wordIndex = (wordIndex + 1) % props.words.length;
    }
    timer = setTimeout(tick, props.deleteSpeed);
};

onMounted(() => tick());
onUnmounted(() => clearTimeout(timer));
</script>

<template>
    <span class="relative whitespace-nowrap">
        <span class="text-leaf">{{ displayed }}<span class="cursor" aria-hidden="true">|</span></span>
    </span>
</template>

<style scoped>
.cursor {
    opacity: 1;
    animation: blink 1s step-end infinite;
    font-weight: 400;
}
@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0; }
}
</style>