export default {
    mounted(el, binding) {
        el.classList.add('reveal');
        if (binding.value?.delay) {
            el.classList.add(`reveal-delay-${binding.value.delay}`);
        }

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            el.classList.add('is-visible');
            return;
        }

        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        el.classList.add('is-visible');
                        io.disconnect();
                    }
                });
            },
            { threshold: 0.15, rootMargin: '0px 0px -40px 0px' },
        );

        io.observe(el);
    },
    unmounted(el) {},
};