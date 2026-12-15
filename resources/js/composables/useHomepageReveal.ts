import { onBeforeUnmount, onMounted } from 'vue';

const revealSelectors = [
    '.kp-school__story',
    '.kp-school__canvas',
    '.kp-values__heading',
    '.kp-values__grid',
    '.kp-proprietress__portrait',
    '.kp-proprietress__copy',
    '.kp-acad__intro',
    '.kp-acad__lab',
    '.kp-digital__copy',
    '.kp-digital__stage',
    '.kp-life__intro',
    '.kp-life__gallery',
    '.kp-campus__intro',
    '.kp-campus__map',
    '.kp-news__heading',
    '.kp-news__editorial',
    '.kp-admit__intro',
    '.kp-admit__stage',
    '.kp-alumni__copy',
    '.kp-alumni__art',
] as const;

export function useHomepageReveal() {
    let observer: IntersectionObserver | null = null;
    let motionPreference: MediaQueryList | null = null;
    let siteRoot: HTMLElement | null = null;
    let revealItems: HTMLElement[] = [];

    const revealAll = () => {
        observer?.disconnect();
        siteRoot?.classList.remove('kp-motion-ready');
        revealItems.forEach((item) => item.classList.add('is-visible'));
    };

    const configureMotion = () => {
        revealAll();

        if (
            !siteRoot ||
            motionPreference?.matches ||
            !('IntersectionObserver' in window)
        ) {
            return;
        }

        revealItems.forEach((item) => {
            item.classList.add('kp-home-reveal');
            item.classList.remove('is-visible');
        });
        siteRoot.classList.add('kp-motion-ready');

        observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    entry.target.classList.add('is-visible');
                    observer?.unobserve(entry.target);
                });
            },
            { threshold: 0.13, rootMargin: '0px 0px -7% 0px' },
        );

        revealItems.forEach((item) => observer?.observe(item));
    };

    const onMotionPreferenceChange = () => configureMotion();

    onMounted(() => {
        siteRoot = document.querySelector<HTMLElement>('.kp-site');
        revealItems = revealSelectors.flatMap((selector) =>
            Array.from(document.querySelectorAll<HTMLElement>(selector)),
        );
        motionPreference = window.matchMedia(
            '(prefers-reduced-motion: reduce)',
        );
        motionPreference.addEventListener('change', onMotionPreferenceChange);
        configureMotion();
    });

    onBeforeUnmount(() => {
        observer?.disconnect();
        motionPreference?.removeEventListener(
            'change',
            onMotionPreferenceChange,
        );
        siteRoot?.classList.remove('kp-motion-ready');
        revealItems.forEach((item) => {
            item.classList.remove('kp-home-reveal', 'is-visible');
        });
    });
}
