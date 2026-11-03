<script setup lang="ts">
import PublicHeader from '@/components/public/PublicHeader.vue';
import PublicFooter from '@/components/public/PublicFooter.vue';
</script>

<template>
    <div id="top" class="kp-site">
        <a class="kp-skip-link" href="#main-content">Skip to content</a>
        <PublicHeader />
        <main id="main-content" tabindex="-1"><slot /></main>
        <PublicFooter />
    </div>
</template>
