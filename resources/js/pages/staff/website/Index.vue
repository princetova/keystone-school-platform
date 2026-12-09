<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

type Entry = {
    id: number;
    title: string;
    slug: string;
    content_type: 'school_life' | 'news' | 'event';
    status: 'draft' | 'published' | 'archived';
    category: string | null;
    published_at: string | null;
    updated_at: string | null;
};
type PaginationLink = { url: string | null; label: string; active: boolean };

defineProps<{
    contents: { data: Entry[]; links: PaginationLink[]; total: number };
    active_type: 'school_life' | 'news' | 'event';
    active_status: string | null;
    status: string | null;
}>();

const types = [
    { id: 'school_life', label: 'School Life' },
    { id: 'news', label: 'News' },
    { id: 'event', label: 'Events' },
];
function label(value: string): string {
    return value.replace('&laquo;', '').replace('&raquo;', '').trim();
}
</script>

<template>
    <Head title="Website Management" />
    <div class="kwm-shell">
        <header class="kwm-heading">
            <div>
                <p>Authorized staff / Website publishing</p>
                <h1>Website publishing</h1>
                <span
                    >Draft, review and publish School Life stories, news and
                    school events.</span
                >
            </div>
            <Link
                :href="`/staff/website/create?type=${active_type}`"
                class="kwm-primary"
                >Create a draft</Link
            >
        </header>

        <p v-if="status" class="kwm-notice" role="status">{{ status }}</p>

        <nav class="kwm-filters" aria-label="Editorial section">
            <Link
                v-for="type in types"
                :key="type.id"
                :href="`/staff/website?type=${type.id}`"
                :class="{ active: active_type === type.id }"
                >{{ type.label }}</Link
            >
        </nav>

        <nav
            class="kwm-filters"
            aria-label="Filter content by publication status"
        >
            <Link
                :href="`/staff/website?type=${active_type}`"
                :class="{ active: active_status === null }"
                >All</Link
            >
            <Link
                v-for="value in ['draft', 'published', 'archived']"
                :key="value"
                :href="`/staff/website?type=${active_type}&status=${value}`"
                :class="{ active: active_status === value }"
            >
                {{ value }}
            </Link>
        </nav>

        <section aria-labelledby="content-list-heading">
            <div class="kwm-list-head">
                <h2 id="content-list-heading">Editorial register</h2>
                <span>{{ contents.total }} total</span>
            </div>
            <div v-if="contents.data.length" class="kwm-list">
                <article
                    v-for="entry in contents.data"
                    :key="entry.id"
                    class="kwm-row"
                >
                    <div>
                        <div class="kwm-row__meta">
                            <span :class="`status-${entry.status}`">{{
                                entry.status
                            }}</span>
                            <span>{{ entry.category ?? 'Uncategorized' }}</span>
                        </div>
                        <h3>{{ entry.title }}</h3>
                        <code
                            >/{{
                                entry.content_type === 'school_life'
                                    ? 'school-life'
                                    : entry.content_type === 'event'
                                      ? 'events'
                                      : 'news'
                            }}/{{ entry.slug }}</code
                        >
                    </div>
                    <Link :href="`/staff/website/entries/${entry.id}/edit`"
                        >Open editor <span aria-hidden="true">→</span></Link
                    >
                </article>
            </div>
            <div v-else class="kwm-empty">
                <h3>No matching entries</h3>
                <p>
                    Create a verified draft in this section or change the
                    current filter.
                </p>
            </div>
        </section>

        <nav
            v-if="contents.links.length > 3"
            class="kwm-pages"
            aria-label="Editorial register pages"
        >
            <template
                v-for="link in contents.links"
                :key="`${link.label}-${link.url}`"
            >
                <Link
                    v-if="link.url"
                    :href="link.url"
                    :aria-current="link.active ? 'page' : undefined"
                    :class="{ active: link.active }"
                    >{{ label(link.label) }}</Link
                >
                <span v-else aria-disabled="true">{{ label(link.label) }}</span>
            </template>
        </nav>
    </div>
</template>

<style scoped>
.kwm-shell {
    max-width: 76rem;
    margin: 0 auto;
    padding: clamp(1.25rem, 4vw, 3rem);
    color: #0b1430;
}
.kwm-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 2rem;
    padding: 1rem 0 2rem;
    border-bottom: 1px solid #ccd3df;
}
.kwm-heading p {
    margin: 0 0 0.6rem;
    color: #123fbd;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}
.kwm-heading h1 {
    margin: 0;
    font-family: Lora, Georgia, serif;
    font-size: clamp(2.2rem, 5vw, 4.25rem);
    line-height: 1;
}
.kwm-heading span {
    display: block;
    max-width: 42rem;
    margin-top: 1rem;
    color: #5e6877;
    line-height: 1.6;
}
.kwm-primary {
    display: inline-flex;
    min-height: 2.9rem;
    align-items: center;
    justify-content: center;
    padding: 0.75rem 1.1rem;
    background: #123fbd;
    color: #fff;
    font-weight: 800;
    text-decoration: none;
}
.kwm-notice {
    margin: 1.5rem 0 0;
    padding: 1rem 1.25rem;
    border-left: 4px solid #123fbd;
    background: #eaf0ff;
}
.kwm-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    padding: 2rem 0;
}
.kwm-filters a {
    min-height: 2.65rem;
    padding: 0.65rem 1rem;
    border: 1px solid #ccd3df;
    color: inherit;
    font-size: 0.78rem;
    font-weight: 800;
    text-decoration: none;
    text-transform: capitalize;
}
.kwm-filters a.active {
    border-color: #071a3d;
    background: #071a3d;
    color: #fff;
}
.kwm-list-head {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 1rem;
    padding-bottom: 1rem;
}
.kwm-list-head h2 {
    margin: 0;
    font-family: Lora, Georgia, serif;
    font-size: 1.75rem;
}
.kwm-list-head span {
    color: #5e6877;
    font-size: 0.78rem;
    font-weight: 800;
    text-transform: uppercase;
}
.kwm-list {
    border-top: 1px solid #ccd3df;
}
.kwm-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
    padding: 1.5rem 0;
    border-bottom: 1px solid #ccd3df;
}
.kwm-row__meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem 1rem;
    color: #5e6877;
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}
.kwm-row__meta span:first-child {
    color: #123fbd;
}
.kwm-row__meta .status-archived {
    color: #8d2c2c;
}
.kwm-row h3 {
    margin: 0.65rem 0 0.35rem;
    font-family: Lora, Georgia, serif;
    font-size: 1.35rem;
}
.kwm-row code {
    color: #5e6877;
    font-size: 0.78rem;
    overflow-wrap: anywhere;
}
.kwm-row > a {
    flex: none;
    color: #123fbd;
    font-weight: 800;
    text-decoration: none;
}
.kwm-empty {
    padding: 4rem 0;
    border-block: 1px solid #ccd3df;
}
.kwm-empty h3 {
    margin: 0;
    font-family: Lora, Georgia, serif;
    font-size: 2rem;
}
.kwm-empty p {
    color: #5e6877;
}
.kwm-pages {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
    padding-top: 2rem;
}
.kwm-pages :is(a, span) {
    display: grid;
    min-width: 2.7rem;
    min-height: 2.7rem;
    padding: 0.6rem;
    place-items: center;
    border: 1px solid #ccd3df;
    color: inherit;
    text-decoration: none;
}
.kwm-pages a.active {
    background: #071a3d;
    color: #fff;
}
.kwm-shell :is(a, button):focus-visible {
    outline: 3px solid #d9a441;
    outline-offset: 3px;
}
@media (max-width: 650px) {
    .kwm-heading,
    .kwm-row {
        align-items: stretch;
        flex-direction: column;
    }
    .kwm-primary {
        width: 100%;
    }
}
</style>
