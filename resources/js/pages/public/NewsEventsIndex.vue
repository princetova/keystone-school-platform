<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { ref } from 'vue';
import { useCinematicReveal } from '@/composables/useCinematicReveal';

type Entry = {
    title: string;
    slug: string;
    excerpt: string | null;
    published_at: string | null;
    published_label: string | null;
    event_starts_at: string | null;
    event_date_label: string | null;
    event_location: string | null;
    category: { name: string; slug: string } | null;
    featured_media: { url: string; alt_text: string } | null;
};
type Category = { name: string; slug: string; count: number };
type PaginationLink = { url: string | null; label: string; active: boolean };
const props = defineProps<{
    mode: 'news' | 'events';
    entries: {
        data: Entry[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
    categories: Category[];
    active_category: string | null;
    active_view: 'upcoming' | 'past' | null;
}>();
const title = computed(() =>
    props.mode === 'news' ? 'News & Announcements' : 'School Events',
);
const basePath = computed(() => (props.mode === 'news' ? '/news' : '/events'));
const pageRoot = ref<HTMLElement | null>(null);
useCinematicReveal(pageRoot);
function paginationLabel(label: string): string {
    return label.replace('&laquo;', '').replace('&raquo;', '').trim();
}
</script>

<template>
    <Head :title="title" />
    <article ref="pageRoot" class="kn-page kw-page kw-newsroom">
        <header class="kn-hero">
            <div class="kn-shell kn-hero__inner">
                <p class="kn-eyebrow">KEYSTONE BRITISH SCHOOLS / THE CHRONICLE</p>
                <h1>
                    {{ mode === 'news' ? 'Every visit leaves' : 'Coming together' }}<br /><em>{{ mode === 'news' ? 'a lesson.' : 'at Keystone.' }}</em>
                </h1>
                <p>
                    {{
                        mode === 'news'
                            ? 'A living record of the people, places and ideas that shape Keystone British Schools.'
                            : 'School activities and events confirmed for public viewing.'
                    }}
                </p>
                <nav class="kn-switch" aria-label="Newsroom sections">
                    <Link
                        href="/news"
                        :aria-current="mode === 'news' ? 'page' : undefined"
                        >News & Announcements ↗</Link
                    >
                    <Link
                        href="/events"
                        :aria-current="mode === 'events' ? 'page' : undefined"
                        >School Events ↗</Link
                    >
                </nav>
            </div>
        </header>
        <template v-if="mode === 'news'">
            <section class="kw-chronicle-intro kw-reveal" aria-labelledby="chronicle-intro-title">
                <div class="kn-shell kw-chronicle-intro__grid">
                    <div><p class="kn-eyebrow">THE KEYSTONE CHRONICLE / 03 DECEMBER 2026</p><h2 id="chronicle-intro-title">Learning travels<br /><em>farther than the classroom.</em></h2></div>
                    <p>When Keystone learners step into a paper facility, a pharmaceutical environment or a community visit, curiosity becomes experience. These verified stories hold the moments as they happened.</p>
                </div>
            </section>
            <section id="micro-tissues" class="kw-chronicle-story kw-chronicle-story--blue kw-reveal">
                <div class="kn-shell kw-chronicle-story__grid"><div><p class="kn-eyebrow">FIELD NOTES / MICRO TISSUES PAPER COMPANY</p><h2>Inside the making<br /><em>of something real.</em></h2><p>On 3 December 2026, Keystone learners visited Micro Tissues Paper Company to look closely at the work, systems and people behind a working facility.</p></div><figure class="kw-chronicle-media-fallback"><span class="kn-eyebrow">MEDIA NOTE</span><strong>Approved Micro Tissues imagery remains tied to the original reference package.</strong><p>No substitute photograph or fabricated footage is shown here.</p></figure></div>
            </section>
            <section class="kw-chronicle-story kw-reveal">
                <div class="kn-shell kw-chronicle-story__grid kw-chronicle-story__grid--reverse"><figure><img src="/media/phase01w/chronicle/orphanage-community-visit.webp" alt="Keystone learners together during an orphanage-home visit" loading="lazy" /></figure><div><p class="kn-eyebrow">COMMUNITY / BEYOND THE GATE</p><h2>Showing up<br /><em>for one another.</em></h2><p>Some lessons are built through presence: meeting people, listening carefully and carrying a little more responsibility back into school life.</p></div></div>
            </section>
            <section class="kw-chronicle-story kw-chronicle-story--warm kw-reveal">
                <div class="kn-shell kw-chronicle-story__grid"><div><p class="kn-eyebrow">EXCURSION / PHARMACEUTICAL INDUSTRY</p><h2>Curiosity meets<br /><em>the working world.</em></h2><p>Protective coats, new environments and a closer look at the disciplines that turn knowledge into practice.</p></div><figure><img src="/media/phase01w/chronicle/pharmacy-excursion.webp" alt="Keystone students wearing protective coats during a pharmaceutical industry excursion" loading="lazy" /><figcaption>03 / LEARNING IN PRACTICE</figcaption></figure></div>
            </section>
        </template>
        <section class="kn-shell kn-body" aria-labelledby="kn-list-title">
            <div class="kn-section-head">
                <div>
                    <p class="kn-eyebrow">OFFICIALLY PUBLISHED</p>
                    <h2 id="kn-list-title">{{ title }}</h2>
                </div>
                <span v-if="entries.total"
                    >{{ entries.from }}–{{ entries.to }} of
                    {{ entries.total }}</span
                >
            </div>
            <nav
                v-if="mode === 'news' && categories.length"
                class="kn-filters"
                aria-label="Filter news by category"
            >
                <Link
                    href="/news"
                    :aria-current="
                        active_category === null ? 'page' : undefined
                    "
                    >All news</Link
                >
                <Link
                    v-for="category in categories"
                    :key="category.slug"
                    :href="`/news?category=${encodeURIComponent(category.slug)}`"
                    :aria-current="
                        active_category === category.slug ? 'page' : undefined
                    "
                    >{{ category.name }} <span>{{ category.count }}</span></Link
                >
            </nav>
            <nav
                v-if="mode === 'events'"
                class="kn-filters"
                aria-label="Filter school events"
            >
                <Link
                    href="/events"
                    :aria-current="
                        active_view === 'upcoming' ? 'page' : undefined
                    "
                    >Upcoming & ongoing</Link
                >
                <Link
                    href="/events?view=past"
                    :aria-current="active_view === 'past' ? 'page' : undefined"
                    >Past events</Link
                >
            </nav>
            <div v-if="entries.data.length" class="kn-grid">
                <article
                    v-for="entry in entries.data"
                    :key="entry.slug"
                    class="kn-card"
                >
                    <Link
                        :href="`${basePath}/${entry.slug}`"
                        class="kn-card__media"
                        :aria-label="`Read ${entry.title}`"
                    >
                        <img
                            v-if="entry.featured_media"
                            :src="entry.featured_media.url"
                            :alt="entry.featured_media.alt_text"
                            loading="lazy"
                        />
                        <div
                            v-else
                            class="kn-card__placeholder"
                            aria-hidden="true"
                        >
                            <span>KS</span><small>THE KEYSTONE JOURNAL</small>
                        </div>
                    </Link>
                    <div class="kn-card__copy">
                        <p class="kn-card__meta">
                            <span>{{
                                entry.category?.name ??
                                (mode === 'news'
                                    ? 'School News'
                                    : 'School Event')
                            }}</span
                            ><time
                                v-if="mode === 'news' && entry.published_at"
                                :datetime="entry.published_at"
                                >{{ entry.published_label }}</time
                            ><time
                                v-else-if="entry.event_starts_at"
                                :datetime="entry.event_starts_at"
                                >{{ entry.event_date_label }}</time
                            >
                        </p>
                        <h3>
                            <Link :href="`${basePath}/${entry.slug}`">{{
                                entry.title
                            }}</Link>
                        </h3>
                        <p v-if="entry.excerpt">{{ entry.excerpt }}</p>
                        <p
                            v-if="mode === 'events' && entry.event_location"
                            class="kn-card__location"
                        >
                            Venue: {{ entry.event_location }}
                        </p>
                        <Link
                            :href="`${basePath}/${entry.slug}`"
                            class="kn-read"
                            >{{
                                mode === 'events'
                                    ? 'Event details'
                                    : 'Read article'
                            }}
                            <span aria-hidden="true">↗</span></Link
                        >
                    </div>
                </article>
            </div>
            <div v-else class="kn-empty" role="status">
                <p class="kn-eyebrow">PUBLICATION NOTICE</p>
                <h3>
                    {{
                        mode === 'events'
                            ? 'No events in this view yet.'
                            : 'News is being prepared.'
                    }}
                </h3>
                <p>
                    Only verified school information is shown here. Please check
                    again after an authorized update.
                </p>
                <Link href="/">Return to the homepage ↗</Link>
            </div>
            <nav
                v-if="entries.links.length > 3"
                class="kn-pagination"
                aria-label="Newsroom pages"
            >
                <template
                    v-for="link in entries.links"
                    :key="`${link.label}-${link.url}`"
                >
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        :aria-current="link.active ? 'page' : undefined"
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
<style src="../../../css/keystone-newsroom.css"></style>
