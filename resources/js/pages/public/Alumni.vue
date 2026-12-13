<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useCinematicReveal } from '@/composables/useCinematicReveal';

const pageRoot = ref<HTMLElement | null>(null);
useCinematicReveal(pageRoot);
</script>

<template>
    <Head title="Alumni" />
    <article ref="pageRoot" class="kw-page kw-alumni">
        <header class="kw-alumni__hero">
            <div class="kw-alumni__image" aria-hidden="true"><img src="/media/branding/keystone-crest.png" alt="" width="311" height="328" fetchpriority="high" /></div>
            <div class="kw-shell kw-alumni__copy">
                <p class="kw-kicker kw-reveal">
                    ALUMNI / A LIFELONG CONNECTION
                </p>
                <h1 class="kw-reveal">
                    Once a Keystone.<br /><em>Always a Keystone.</em>
                </h1>
                <p class="kw-lead kw-reveal">The stories are coming together. This space is being held quietly until an approved alumni programme, content and publishing process are ready.</p>
                <div class="kw-actions kw-reveal">
                    <Link class="kw-button" href="/the-school">Return to The School ↗</Link>
                    <Link class="kw-button kw-button--outline" href="/school-life">Explore Student Life ↗</Link>
                </div>
            </div>
        </header>
        <section class="kw-section kw-section--navy kw-alumni__note">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal">
                    <p class="kw-kicker">A CONSIDERED BEGINNING</p>
                    <h2>The stories are<br /><em>coming together.</em></h2>
                </div>
                <p class="kw-lead kw-reveal">
                    No profiles, membership claims, galleries or separate alumni
                    accounts have been invented. Future additions will follow
                    verified school information and approved privacy boundaries.
                </p>
            </div>
        </section>
    </article>
</template>
