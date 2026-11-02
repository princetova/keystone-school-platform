<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import type { CSSProperties } from 'vue';

const props = withDefaults(
    defineProps<{
        delay?: number;
        image?: boolean;
    }>(),
    {
        delay: 0,
        image: false,
    },
);

const element = ref<HTMLElement | null>(null);
const isVisible = ref(false);
let observer: IntersectionObserver | null = null;
let hasFallbackListeners = false;

const removeFallbackListeners = () => {
    if (!hasFallbackListeners) {
        return;
    }

    window.removeEventListener('scroll', revealIfVisible);
    window.removeEventListener('resize', revealIfVisible);
    hasFallbackListeners = false;
};

const revealIfVisible = () => {
    const target = element.value;

    if (!target || isVisible.value) {
        return;
    }

    const bounds = target.getBoundingClientRect();
    const revealLine = window.innerHeight * 0.88;

    if (bounds.top <= revealLine && bounds.bottom >= 0) {
        isVisible.value = true;
        observer?.disconnect();
        removeFallbackListeners();
    }
};

const addFallbackListeners = () => {
    if (hasFallbackListeners) {
        return;
    }

    window.addEventListener('scroll', revealIfVisible, { passive: true });
    window.addEventListener('resize', revealIfVisible, { passive: true });
    hasFallbackListeners = true;
};

const revealStyle = computed(
    () =>
        ({
            '--reveal-delay': `${props.delay}ms`,
        }) as CSSProperties,
);

onMounted(() => {
    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)',
    ).matches;

    if (reducedMotion || !('IntersectionObserver' in window)) {
        isVisible.value = true;
        return;
    }

    observer = new IntersectionObserver(
        ([entry]) => {
            if (entry?.isIntersecting) {
                isVisible.value = true;
                observer?.disconnect();
                removeFallbackListeners();
            }
        },
        { rootMargin: '0px 0px -12% 0px', threshold: 0.12 },
    );

    if (element.value) {
        observer.observe(element.value);
        addFallbackListeners();
        revealIfVisible();
    }
});

onBeforeUnmount(() => {
    observer?.disconnect();
    removeFallbackListeners();
});
</script>

<template>
    <div
        ref="element"
        :style="revealStyle"
        :class="[
            image ? 'public-image-reveal' : 'public-reveal',
            { 'is-visible': isVisible },
        ]"
    >
        <slot />
    </div>
</template>
