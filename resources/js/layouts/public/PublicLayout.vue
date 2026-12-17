<script setup lang="ts">
import { usePage as useDiscoveryPage } from '@inertiajs/vue3';
import { computed as discoveryComputed } from 'vue';
import PublicHeader from '@/components/public/PublicHeader.vue';
import PublicFooter from '@/components/public/PublicFooter.vue';
const discoveryPage = useDiscoveryPage();
const discoveryLayout = discoveryComputed(
    () =>
        discoveryPage.component === 'Welcome' &&
        ['/', '/discover-keystone'].includes(
            discoveryPage.url.split(/[?#]/)[0] ?? '/',
        ),
);
</script>

<template>
    <div
        id="top"
        class="kp-site"
        :class="{ 'kp-discovery-layout': discoveryLayout }"
    >
        <a class="kp-skip-link" href="#main-content">Skip to content</a>
        <PublicHeader />
        <main id="main-content" tabindex="-1"><slot /></main>
        <PublicFooter v-if="!discoveryLayout" />
    </div>
</template>

<style src="../../../css/keystone-public.css"></style>
<style src="../../../css/keystone-public-refinements.css"></style>
<style src="../../../css/keystone-brand-refinements.css"></style>
<style src="../../../css/keystone-refurbishment.css"></style>
<style src="../../../css/keystone-glass-recovery.css"></style>
<style src="../../../css/keystone-phase01w.css"></style>
<style src="../../../css/keystone-public-polish.css"></style>

<style>
@media (max-width: 480px) {
    .kp-site .kp-header__actions > .kp-portal-link {
        display: none;
    }
}
</style>
