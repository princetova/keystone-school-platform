import { onBeforeUnmount, onMounted, type Ref } from 'vue';

export function useCinematicReveal(root: Ref<HTMLElement | null>): void {
    let observer: IntersectionObserver | null = null;

    onMounted(() => {
        const element = root.value;

        if (!element) return;

        const reveals = Array.from(
            element.querySelectorAll<HTMLElement>('.kw-reveal, .ka-reveal'),
        );
        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)',
        ).matches;

        if (reducedMotion || !('IntersectionObserver' in window)) {
            reveals.forEach((item) => item.classList.add('is-visible'));
            return;
        }

        element.classList.add('kw-motion-ready');
        observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    entry.target.classList.add('is-visible');
                    observer?.unobserve(entry.target);
                });
            },
            { rootMargin: '0px 0px -10% 0px', threshold: 0.12 },
        );

        reveals.forEach((item) => observer?.observe(item));
    });

    onBeforeUnmount(() => observer?.disconnect());
}
