<script setup lang="ts">
withDefaults(
    defineProps<{
        imageSrc: string;
        imageAlt: string;
        videoSrc?: string;
        videoPoster?: string;
    }>(),
    {
        videoSrc: undefined,
        videoPoster: undefined,
    },
);
</script>

<template>
    <div class="absolute inset-0 overflow-hidden bg-keystone-navy">
        <img
            :src="imageSrc"
            :alt="imageAlt"
            class="h-full w-full object-cover object-center"
            fetchpriority="high"
        />
        <video
            v-if="videoSrc"
            class="absolute inset-0 h-full w-full object-cover"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            :poster="videoPoster || imageSrc"
            aria-hidden="true"
        >
            <source :src="videoSrc" />
        </video>
        <div
            class="absolute inset-0 bg-[linear-gradient(90deg,rgba(7,26,61,0.95)_0%,rgba(7,26,61,0.78)_46%,rgba(7,26,61,0.18)_100%)]"
        />
        <div
            class="absolute inset-0 bg-[linear-gradient(180deg,rgba(7,26,61,0.34)_0%,transparent_35%,rgba(7,26,61,0.72)_100%)]"
        />
    </div>
</template>
