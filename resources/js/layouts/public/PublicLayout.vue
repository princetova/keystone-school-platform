<script setup lang="ts">
import PublicFooter from '@/components/public/PublicFooter.vue';
import PublicHeader from '@/components/public/PublicHeader.vue';
</script>

<template>
    <div class="public-site">
        <a
            href="#main-content"
            class="public-focus fixed top-3 left-3 z-[100] -translate-y-24 bg-white px-4 py-3 text-sm font-bold text-keystone-navy transition-transform focus:translate-y-0"
        >
            Skip to content
        </a>
        <PublicHeader />
        <main id="main-content">
            <slot />
        </main>
        <PublicFooter />
    </div>
</template>
