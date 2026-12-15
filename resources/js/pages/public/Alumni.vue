<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { mountReference } from './reference/alumni';
const pageRoot = ref<HTMLElement | null>(null);
let dispose: (() => void) | undefined;
onMounted(() => {
    if (pageRoot.value) dispose = mountReference(pageRoot.value);
});
onBeforeUnmount(() => dispose?.());
</script>
<template>
    <Head title="Alumni" />
    <article ref="pageRoot" class="kref-alumni">
        <section class="hero" aria-labelledby="alumni-heading">
            <div class="hero-content">
                <p class="kicker reveal">KEYSTONE BRITISH SCHOOLS / ALUMNI</p>
                <h1 id="alumni-heading" class="reveal">
                    Once a Keystone.<span class="break"
                        ><em>Always</em> a Keystone.</span
                    >
                </h1>
                <p class="lead reveal">
                    The lessons, friendships and memories we carry do not end at
                    graduation. They become part of every journey that follows.
                </p>
                <div class="actions reveal">
                    <a href="/the-school#the-school" class="btn"
                        >Return to The School
                        <span aria-hidden="true">↗</span></a
                    ><a href="/school-life" class="link"
                        >Explore Student Life
                        <span aria-hidden="true">↗</span></a
                    >
                </div>
            </div>
            <div
                class="art"
                aria-label="Decorative Keystone school crest on a royal-blue background"
                role="img"
            >
                <img
                    class="watermark"
                    src="/media/phase01w/reference-76451c105d996842.webp"
                    alt=""
                />
                <div class="spark" aria-hidden="true"></div>
                <div class="vertical">THE KEYSTONE CONNECTION</div>
                <div class="caption">
                    <span>A STORY STILL UNFOLDING</span
                    ><span>THE JOURNEY CONTINUES ↗</span>
                </div>
            </div>
        </section>
        <section class="notice-wrap" aria-labelledby="coming-heading">
            <div class="notice reveal">
                <p class="eyebrow">A new chapter / in preparation</p>
                <h2 id="coming-heading">The stories are coming together.</h2>
                <p>
                    We're preparing a space for the voices, memories and
                    journeys of former Keystone students. Alumni features will
                    appear here as their stories are gathered and approved for
                    sharing.
                </p>
                <p class="fine">For now, the connection remains.</p>
            </div>
        </section>
    </article>
</template>
<style src="../../../css/keystone-reference-alumni.css"></style>
