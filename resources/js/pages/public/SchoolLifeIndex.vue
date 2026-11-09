<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

type Category = { name: string; slug: string; count: number };
type Entry = {
    title: string;
    slug: string;
    excerpt: string | null;
    published_at: string | null;
    published_label: string | null;
    category: { name: string; slug: string } | null;
    featured_media: { url: string; alt_text: string } | null;
};
type PaginationLink = { url: string | null; label: string; active: boolean };

defineProps<{
    entries: {
        data: Entry[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
    categories: Category[];
    active_category: string | null;
}>();

function paginationLabel(label: string): string {
    return label.replace('&laquo;', '').replace('&raquo;', '').trim();
}
</script>

<template>
    <Head title="School Life" />
    <article class="ksl-page">
        <header class="ksl-masthead">
            <div class="ksl-shell ksl-masthead__grid">
                <div>
                    <p class="ksl-eyebrow">
                        Keystone British Schools / School Life
                    </p>
                    <h1>Life beyond<br /><em>the lesson.</em></h1>
                </div>
                <p class="ksl-masthead__intro">
                    Verified stories and updates from the life of the school are
                    published here by authorized staff.
                </p>
            </div>
        </header>

        <section
            class="ksl-shell ksl-listing"
            aria-labelledby="school-life-stories"
        >
            <div class="ksl-listing__head">
                <div>
                    <p class="ksl-kicker">Published by Keystone</p>
                    <h2 id="school-life-stories">School Life stories</h2>
                </div>
                <p v-if="entries.total > 0" aria-live="polite">
                    Showing {{ entries.from }}–{{ entries.to }} of
                    {{ entries.total }}
                </p>
            </div>

            <nav
                v-if="categories.length"
                class="ksl-filters"
                aria-label="Filter School Life stories by category"
            >
                <Link
                    href="/school-life"
                    :class="{ 'is-active': active_category === null }"
                    preserve-scroll
                >
                    All stories
                </Link>
                <Link
                    v-for="category in categories"
                    :key="category.slug"
                    :href="`/school-life?category=${encodeURIComponent(category.slug)}`"
                    :class="{ 'is-active': active_category === category.slug }"
                    preserve-scroll
                >
                    {{ category.name }} <span>{{ category.count }}</span>
                </Link>
            </nav>

            <div v-if="entries.data.length" class="ksl-stories">
                <article
                    v-for="(entry, index) in entries.data"
                    :key="entry.slug"
                    class="ksl-story"
                    :class="{ 'ksl-story--lead': index === 0 }"
                >
                    <Link
                        :href="`/school-life/${entry.slug}`"
                        class="ksl-story__media"
                        :aria-label="`Read ${entry.title}`"
                    >
                        <img
                            v-if="entry.featured_media"
                            :src="entry.featured_media.url"
                            :alt="entry.featured_media.alt_text"
                            width="1200"
                            height="800"
                            loading="lazy"
                        />
                        <span v-else class="ksl-story__placeholder"
                            ><span>KS</span></span
                        >
                    </Link>
                    <div class="ksl-story__content">
                        <div class="ksl-story__meta">
                            <span>{{
                                entry.category?.name ?? 'School Life'
                            }}</span>
                            <time
                                v-if="entry.published_at"
                                :datetime="entry.published_at"
                                >{{ entry.published_label }}</time
                            >
                        </div>
                        <h3>
                            <Link :href="`/school-life/${entry.slug}`">{{
                                entry.title
                            }}</Link>
                        </h3>
                        <p v-if="entry.excerpt">{{ entry.excerpt }}</p>
                        <Link
                            :href="`/school-life/${entry.slug}`"
                            class="ksl-read-link"
                        >
                            Read story <span aria-hidden="true">↗</span>
                        </Link>
                    </div>
                </article>
            </div>

            <div v-else class="ksl-empty" role="status">
                <p class="ksl-kicker">Nothing published yet</p>
                <h2>
                    {{
                        active_category
                            ? 'No stories in this category.'
                            : 'School Life stories are being prepared.'
                    }}
                </h2>
                <p>
                    Authorized school staff will publish verified stories here.
                    No placeholder activities or events have been invented.
                </p>
                <Link
                    v-if="active_category"
                    href="/school-life"
                    class="ksl-button"
                    >View all School Life</Link
                >
                <Link v-else href="/" class="ksl-button"
                    >Return to the homepage</Link
                >
            </div>

            <nav
                v-if="entries.links.length > 3"
                class="ksl-pagination"
                aria-label="School Life pagination"
            >
                <template
                    v-for="link in entries.links"
                    :key="`${link.label}-${link.url}`"
                >
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        :aria-current="link.active ? 'page' : undefined"
                        :class="{ 'is-active': link.active }"
                        preserve-scroll
                        >{{ paginationLabel(link.label) }}</Link
                    >
                    <span v-else aria-disabled="true">{{
                        paginationLabel(link.label)
                    }}</span>
                </template>
            </nav>
        </section>
    </article>
</template>

<style src="../../../css/keystone-school-life.css"></style>
