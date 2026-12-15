<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useCinematicReveal } from '@/composables/useCinematicReveal';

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
type Photo = {
    id: number;
    file: string;
    alt: string;
    caption: string;
    category: string;
    filter: string;
    width: number;
    height: number;
    story: string;
};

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

const pageRoot = ref<HTMLElement | null>(null);
const activePhotoFilter = ref('All');
const selectedPhoto = ref<Photo | null>(null);
const photoFilters = ['All', 'Together', 'Learning', 'Outside'];
const photos: Photo[] = [];
const visiblePhotos = computed(() =>
    activePhotoFilter.value === 'All'
        ? photos
        : photos.filter((photo) => photo.filter === activePhotoFilter.value),
);
const videoPosters = [
    '01-digital-workshop-poster.jpg',
    '02-students-in-motion-poster.jpg',
    '03-building-confidence-poster.jpg',
    '04-creative-computing-poster.jpg',
    '05-our-community-poster.jpg',
    '06-learning-together-poster.jpg',
    '07-hands-on-discovery-poster.jpg',
    '08-keeping-our-surroundings-clean-poster.jpg',
    '09-student-presentation-poster.jpg',
    '10-presentation-part-1-poster.jpg',
    '11-presentation-part-2-poster.jpg',
];

function photoUrl(photo: Photo): string {
    return `/${photo.file.replace('assets/', 'media/phase01w/')}`;
}

function paginationLabel(label: string): string {
    return label.replace('&laquo;', '').replace('&raquo;', '').trim();
}
function openPhoto(photo: Photo): void {
    selectedPhoto.value = photo;
}
function closePhoto(): void {
    selectedPhoto.value = null;
}

useCinematicReveal(pageRoot);
</script>
<template>
    <div v-if="entries?.data?.length || active_category" class="kw-page">
        <section class="kw-section kw-published">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal">
                    <p class="kw-kicker">PUBLISHED BY KEYSTONE</p>
                    <h2>Verified stories<br /><em>from school life.</em></h2>
                </div>
                <p class="kw-lead kw-reveal">
                    Authorized staff publish these entries through Website
                    Management. Draft and scheduled content stays private.
                </p>
            </div>

            <nav
                v-if="categories.length"
                class="kw-shell kw-cms-filters"
                aria-label="Filter published Student Life stories"
            >
                <Link
                    href="/school-life"
                    :aria-current="
                        active_category === null ? 'page' : undefined
                    "
                    preserve-scroll
                >
                    All stories
                </Link>
                <Link
                    v-for="category in categories"
                    :key="category.slug"
                    :href="`/school-life?category=${encodeURIComponent(category.slug)}`"
                    :aria-current="
                        active_category === category.slug ? 'page' : undefined
                    "
                    preserve-scroll
                >
                    {{ category.name }} <span>{{ category.count }}</span>
                </Link>
            </nav>

            <div v-if="entries.data.length" class="kw-shell kw-story-grid">
                <article
                    v-for="entry in entries.data"
                    :key="entry.slug"
                    class="kw-story kw-reveal"
                >
                    <Link
                        :href="`/school-life/${entry.slug}`"
                        class="kw-story__media"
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
                        <span
                            v-else
                            class="kw-story__placeholder"
                            aria-hidden="true"
                            >KS</span
                        >
                    </Link>
                    <div>
                        <p class="kw-story__meta">
                            <span>{{
                                entry.category?.name ?? 'Student Life'
                            }}</span>
                            <time
                                v-if="entry.published_at"
                                :datetime="entry.published_at"
                                >{{ entry.published_label }}</time
                            >
                        </p>
                        <h3>
                            <Link :href="`/school-life/${entry.slug}`">{{
                                entry.title
                            }}</Link>
                        </h3>
                        <p v-if="entry.excerpt">{{ entry.excerpt }}</p>
                        <Link
                            :href="`/school-life/${entry.slug}`"
                            class="kw-text-link"
                            >Read story ↗</Link
                        >
                    </div>
                </article>
            </div>
            <div v-else class="kw-shell kw-empty kw-reveal" role="status">
                <p class="kw-kicker">PUBLICATION NOTICE</p>
                <h3>
                    {{
                        active_category
                            ? 'No stories in this category.'
                            : 'School Life stories are being prepared.'
                    }}
                </h3>
                <p>
                    Only verified entries published by authorized school staff
                    will appear here.
                </p>
            </div>

            <nav
                v-if="entries.links.length > 3"
                class="kw-shell kw-pagination"
                aria-label="Student Life pages"
            >
                <template
                    v-for="link in entries.links"
                    :key="`${link.label}-${link.url}`"
                >
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        :aria-current="link.active ? 'page' : undefined"
                        preserve-scroll
                    >
                        {{ paginationLabel(link.label) }}
                    </Link>
                    <span v-else aria-disabled="true">{{
                        paginationLabel(link.label)
                    }}</span>
                </template>
            </nav>
        </section>
    </div>
</template>
