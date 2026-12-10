<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { BookOpen, Plus, Search } from '@lucide/vue';
import '../../../..//css/keystone-learning-hub.css';

type Book = {
    id: number;
    title: string;
    slug: string;
    author: string;
    category: string;
    reading_level: string | null;
    status: string;
    chapters_count: number;
    published_at: string | null;
    updated_at: string | null;
};
type PageLink = { url: string | null; label: string; active: boolean };
defineProps<{
    books: { data: Book[]; links: PageLink[]; total: number };
    active_status: string | null;
    status: string | null;
}>();
const statuses = ['draft', 'review', 'published', 'archived'];
function label(value: string): string {
    return value.replace('&laquo;', '').replace('&raquo;', '').trim();
}
</script>
<template>
    <Head title="Learning Library Management" />
    <div class="klm-shell">
        <header class="klm-heading">
            <div>
                <p>Authorized staff / Learning Hub</p>
                <h1>Digital library</h1>
                <span
                    >Create original Keystone books, prepare chapters and
                    publish reviewed reading.</span
                >
            </div>
            <Link href="/staff/library/create" class="klm-primary"
                ><Plus :size="17" aria-hidden="true" /> New book</Link
            >
        </header>
        <p v-if="status" class="klm-notice" role="status">{{ status }}</p>
        <nav class="klm-filters" aria-label="Filter library books">
            <Link
                href="/staff/library"
                :class="{ active: active_status === null }"
                >All</Link
            ><Link
                v-for="value in statuses"
                :key="value"
                :href="`/staff/library?status=${value}`"
                :class="{ active: active_status === value }"
                >{{ value }}</Link
            >
        </nav>
        <section aria-labelledby="library-register-title">
            <div class="klm-list-head">
                <h2 id="library-register-title">Publication register</h2>
                <span>{{ books.total }} total</span>
            </div>
            <div v-if="books.data.length" class="klm-list">
                <article
                    v-for="book in books.data"
                    :key="book.id"
                    class="klm-row"
                >
                    <div>
                        <div class="klm-meta">
                            <span :class="`status-${book.status}`">{{
                                book.status
                            }}</span
                            ><span>{{ book.category }}</span
                            ><span>{{ book.chapters_count }} chapters</span>
                        </div>
                        <h3>{{ book.title }}</h3>
                        <p>
                            By {{ book.author
                            }}<span v-if="book.reading_level">
                                · {{ book.reading_level }}</span
                            >
                        </p>
                    </div>
                    <Link :href="`/staff/library/${book.id}/edit`"
                        >Open manuscript <span aria-hidden="true">→</span></Link
                    >
                </article>
            </div>
            <div v-else class="klm-empty">
                <BookOpen :size="31" aria-hidden="true" />
                <h3>No library publications</h3>
                <p>
                    Start an original Keystone manuscript to build the approved
                    catalogue.
                </p>
            </div>
        </section>
        <nav
            v-if="books.links.length > 3"
            class="klm-pages"
            aria-label="Library pages"
        >
            <template
                v-for="link in books.links"
                :key="`${link.label}-${link.url}`"
                ><Link
                    v-if="link.url"
                    :href="link.url"
                    :aria-current="link.active ? 'page' : undefined"
                    >{{ label(link.label) }}</Link
                ><span v-else>{{ label(link.label) }}</span></template
            >
        </nav>
    </div>
</template>
