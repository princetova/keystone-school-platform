<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useCinematicReveal } from '@/composables/useCinematicReveal';
import schoolLifePhotos from '@/data/phase01w-school-life.json';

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
const photos = schoolLifePhotos as Photo[];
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
    <Head title="Student Life" />
    <article ref="pageRoot" class="kw-page kw-life">
        <header class="kw-hero kw-life__hero">
            <div class="kw-hero__media" aria-hidden="true">
                <img
                    src="/media/phase01w/student-life-editorial-hero.png"
                    alt=""
                    width="1920"
                    height="1280"
                    fetchpriority="high"
                />
            </div>
            <div class="kw-hero__veil"></div>
            <div class="kw-shell kw-hero__content">
                <p class="kw-kicker kw-reveal">
                    STUDENT LIFE / BEYOND THE LESSON
                </p>
                <h1 class="kw-reveal">
                    Life happens<br /><em>in full colour.</em>
                </h1>
                <p class="kw-hero__intro kw-reveal">
                    Learning, friendship, movement and the everyday moments that
                    make a school community feel like home.
                </p>
                <a class="kw-text-link kw-reveal" href="#photo-story">
                    Explore 81 school moments <span aria-hidden="true">↓</span>
                </a>
            </div>
        </header>

        <section id="photo-story" class="kw-section kw-section--paper">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal">
                    <p class="kw-kicker">THE SCHOOL, AS LIVED</p>
                    <h2>One community.<br /><em>81 real moments.</em></h2>
                </div>
                <p class="kw-lead kw-reveal">
                    This visual story uses only approved Keystone photographs.
                    Filter the collection to move between learning, community
                    and life outside the classroom.
                </p>
            </div>
            <div
                class="kw-shell kw-photo-controls kw-reveal"
                aria-label="Filter photo story"
            >
                <button
                    v-for="filter in photoFilters"
                    :key="filter"
                    type="button"
                    :class="{ 'is-active': activePhotoFilter === filter }"
                    :aria-pressed="activePhotoFilter === filter"
                    @click="activePhotoFilter = filter"
                >
                    {{ filter }}
                </button>
                <span aria-live="polite"
                    >{{ visiblePhotos.length }} photographs</span
                >
            </div>
            <div class="kw-photo-grid">
                <figure
                    v-for="(photo, index) in visiblePhotos"
                    :key="photo.id"
                    class="kw-photo kw-reveal"
                    :class="{ 'kw-photo--wide': index % 7 === 0 }"
                >
                    <button class="kw-photo__open" type="button" :aria-label="`View ${photo.caption}`" @click="openPhoto(photo)">
                        <img :src="photoUrl(photo)" :alt="photo.alt" :width="photo.width" :height="photo.height" loading="lazy" />
                    </button>
                    <figcaption>
                        <span
                            >{{ String(photo.id).padStart(2, '0') }} /
                            {{ photo.category }}</span
                        >
                        <strong>{{ photo.caption }}</strong>
                    </figcaption>
                </figure>
            </div>

            <section class="kw-life-reel" aria-labelledby="kw-life-reel-title">
                <div class="kw-shell kw-editorial-split">
                    <div class="kw-reveal"><p class="kw-kicker">THE REEL / EVERYDAY CONNECTIONS</p><h2 id="kw-life-reel-title">The moments<br /><em>in between.</em></h2></div>
                    <p class="kw-lead kw-reveal">A moving line of approved photographs: friendship, learning, celebration and the life around the lesson.</p>
                </div>
                <div class="kw-life-reel__track" aria-label="Student life photo reel">
                    <img v-for="photo in photos.slice(0, 12)" :key="`reel-${photo.id}`" :src="photoUrl(photo)" :alt="photo.alt" loading="lazy" />
                    <img v-for="photo in photos.slice(0, 12)" :key="`reel-repeat-${photo.id}`" :src="photoUrl(photo)" alt="" aria-hidden="true" loading="lazy" />
                </div>
            </section>

            <div class="kw-shell kw-life-spotlight">
                <article class="kw-life-spotlight__card kw-reveal">
                    <img src="/media/phase01w/school-life/51-papilo-football-stage.png" alt="Papilo on the world stage" loading="lazy" />
                    <div><p class="kw-kicker">A KEYSTONE STORY</p><h3>Dreams need room to run.</h3><p>From a school field to the world stage, possibility often starts with one encouraged step.</p></div>
                </article>
                <article class="kw-life-spotlight__card kw-reveal">
                    <img src="/media/phase01w/school-life/67-visiting-day-familiar-faces.png" alt="Families and learners together on Visiting Day" loading="lazy" />
                    <div><p class="kw-kicker">VISITING DAY</p><h3>The joy of coming together.</h3><p>School life reaches beyond the classroom when familiar faces share the day.</p></div>
                </article>
            </div>
        </section>

        <section class="kw-section kw-section--navy kw-life__motion">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal">
                    <p class="kw-kicker">THE DAY, IN MOTION</p>
                    <h2>Some moments<br /><em>need movement.</em></h2>
                </div>
                <p class="kw-lead kw-reveal">
                    The approved poster frames are ready. The corresponding
                    school videos have not been supplied, so each item clearly
                    remains unavailable instead of playing fabricated footage.
                </p>
            </div>
            <div class="kw-video-rail" aria-label="School video placeholders">
                <figure
                    v-for="(poster, index) in videoPosters"
                    :key="poster"
                    class="kw-video-poster kw-reveal"
                >
                    <img
                        :src="`/media/phase01w/school-life/videos/${poster}`"
                        :alt="`Approved school video poster ${index + 1}`"
                        width="720"
                        height="960"
                        loading="lazy"
                    />
                    <figcaption>
                        <span aria-hidden="true">▶</span>
                        <strong>Video awaiting approved media</strong>
                    </figcaption>
                </figure>
            </div>
        </section>

        <div v-if="selectedPhoto" class="kw-lightbox" role="dialog" aria-modal="true" aria-label="Expanded student life photograph" @click.self="closePhoto">
            <button type="button" class="kw-lightbox__close" aria-label="Close photograph" @click="closePhoto">×</button>
            <img :src="photoUrl(selectedPhoto)" :alt="selectedPhoto.alt" />
            <p>{{ selectedPhoto.caption }}</p>
        </div>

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
    </article>
</template>
