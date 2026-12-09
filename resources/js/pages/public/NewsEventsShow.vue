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
    content_type: 'news' | 'event';
    excerpt: string | null;
    body: string;
    status: string;
    published_at: string | null;
    published_label: string | null;
    event_starts_at: string | null;
    event_ends_at: string | null;
    event_date_label: string | null;
    event_end_label: string | null;
    event_location: string | null;
    category: { name: string; slug: string } | null;
    media: Media[];
};
const props = defineProps<{ entry: Entry; preview: boolean }>();
const isEvent = computed(() => props.entry.content_type === 'event');
const backPath = computed(() => (isEvent.value ? '/events' : '/news'));
const featured = computed(
    () => props.entry.media.find((media) => media.role === 'featured') ?? null,
);
const gallery = computed(() =>
    props.entry.media.filter((media) => media.role === 'gallery'),
);
</script>
<template>
    <Head :title="entry.title" />
    <article class="kn-page kn-article">
        <div v-if="preview" class="kn-preview" role="status">
            Staff-only preview · {{ entry.status }} · not necessarily public
        </div>
        <header class="kn-shell kn-article__header">
            <Link :href="backPath" class="kn-back"
                >← {{ isEvent ? 'School Events' : 'School News' }}</Link
            >
            <p class="kn-eyebrow">
                {{
                    entry.category?.name ??
                    (isEvent ? 'SCHOOL EVENT' : 'SCHOOL NEWS')
                }}
            </p>
            <h1>{{ entry.title }}</h1>
            <p v-if="entry.excerpt" class="kn-article__intro">
                {{ entry.excerpt }}
            </p>
            <div class="kn-article__details">
                <p v-if="isEvent && entry.event_starts_at">
                    <strong>Begins:</strong>
                    <time :datetime="entry.event_starts_at"
                        >{{ entry.event_date_label }} (WAT)</time
                    >
                </p>
                <p v-if="isEvent && entry.event_ends_at">
                    <strong>Ends:</strong>
                    <time :datetime="entry.event_ends_at"
                        >{{ entry.event_end_label }} (WAT)</time
                    >
                </p>
                <p v-if="isEvent && entry.event_location">
                    <strong>Location:</strong> {{ entry.event_location }}
                </p>
                <p v-if="!isEvent && entry.published_at">
                    <strong>Published:</strong>
                    <time :datetime="entry.published_at">{{
                        entry.published_label
                    }}</time>
                </p>
            </div>
        </header>
        <figure v-if="featured" class="kn-shell kn-article__featured">
            <img :src="featured.url" :alt="featured.alt_text" />
        </figure>
        <div class="kn-shell kn-article__body">
            <div class="kn-article__copy">{{ entry.body }}</div>
            <aside>
                <span>OFFICIAL KEYSTONE UPDATE</span>
                <p>
                    Published and maintained by authorized Keystone British
                    Schools staff.
                </p>
            </aside>
        </div>
        <section
            v-if="gallery.length"
            class="kn-shell kn-gallery"
            aria-label="Article gallery"
        >
            <h2>Gallery</h2>
            <div>
                <figure v-for="item in gallery" :key="item.id">
                    <img :src="item.url" :alt="item.alt_text" loading="lazy" />
                </figure>
            </div>
        </section>
        <footer class="kn-shell kn-article__footer">
            <Link :href="backPath"
                >← More {{ isEvent ? 'events' : 'news' }}</Link
            >
        </footer>
    </article>
</template>
<style src="../../../css/keystone-newsroom.css"></style>
