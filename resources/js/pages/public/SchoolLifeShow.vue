<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

type Media = {
    id: number;
    role: 'featured' | 'gallery';
    url: string;
    alt_text: string;
};
type Entry = {
    title: string;
    slug: string;
    excerpt: string | null;
    body: string;
    status: string;
    published_at: string | null;
    published_label: string | null;
    category: { name: string; slug: string } | null;
    media: Media[];
};
const props = defineProps<{ entry: Entry; preview: boolean }>();
const featured = computed(
    () => props.entry.media.find((media) => media.role === 'featured') ?? null,
);
const gallery = computed(() =>
    props.entry.media.filter((media) => media.role === 'gallery'),
);
</script>

<template>
    <Head :title="entry.title" />
    <article class="ksl-page ksl-article">
        <div v-if="preview" class="ksl-preview" role="status">
            Staff preview · This {{ entry.status }} entry is not necessarily
            public.
        </div>
        <header class="ksl-article__header ksl-shell">
            <Link href="/school-life" class="ksl-back"
                ><span aria-hidden="true">←</span> School Life</Link
            >
            <div class="ksl-article__meta">
                <span>{{ entry.category?.name ?? 'School Life' }}</span>
                <time
                    v-if="entry.published_at"
                    :datetime="entry.published_at"
                    >{{ entry.published_label }}</time
                >
                <span v-else-if="preview">{{ entry.status }}</span>
            </div>
            <h1>{{ entry.title }}</h1>
            <p v-if="entry.excerpt" class="ksl-article__standfirst">
                {{ entry.excerpt }}
            </p>
        </header>

        <figure v-if="featured" class="ksl-article__featured ksl-shell">
            <img
                :src="featured.url"
                :alt="featured.alt_text"
                width="1600"
                height="1000"
            />
        </figure>

        <div class="ksl-article__body ksl-shell">
            <div class="ksl-article__copy">{{ entry.body }}</div>
            <aside
                class="ksl-article__aside"
                aria-label="Publication information"
            >
                <span>Published by</span>
                <strong>Keystone British Schools</strong>
                <p>
                    Only authorized school staff can create or publish content
                    on this website.
                </p>
            </aside>
        </div>

        <section
            v-if="gallery.length"
            class="ksl-gallery ksl-shell"
            aria-labelledby="gallery-heading"
        >
            <p class="ksl-kicker">From this story</p>
            <h2 id="gallery-heading">Gallery</h2>
            <div class="ksl-gallery__grid">
                <figure v-for="media in gallery" :key="media.id">
                    <img
                        :src="media.url"
                        :alt="media.alt_text"
                        width="1000"
                        height="750"
                        loading="lazy"
                    />
                </figure>
            </div>
        </section>

        <footer class="ksl-article__footer ksl-shell">
            <Link href="/school-life" class="ksl-button"
                >Explore more School Life</Link
            >
        </footer>
    </article>
</template>

<style src="../../../css/keystone-school-life.css"></style>
