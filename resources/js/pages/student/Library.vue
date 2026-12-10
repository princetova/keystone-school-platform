<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowRight, BookOpen, Search, SlidersHorizontal } from '@lucide/vue';
import { reactive } from 'vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
} from '../../types/student-workspace';
import '../../../css/keystone-learning-hub.css';

defineOptions({ layout: [] });
type Book = {
    id: number;
    slug: string;
    title: string;
    author: string;
    category: string;
    reading_level: string | null;
    subject: string | null;
    description: string | null;
    cover_url: string | null;
    chapters_count: number;
    progress_percent: number;
    on_bookshelf: boolean;
};
type PageLink = { url: string | null; label: string; active: boolean };
const props = defineProps<{
    student: StudentIdentity;
    academic_context: AcademicContext;
    books: { data: Book[]; links: PageLink[]; total: number };
    filters: Record<string, string | null>;
    categories: string[];
    reading_levels: string[];
}>();
const form = reactive({
    search: props.filters.search ?? '',
    category: props.filters.category ?? '',
    reading_level: props.filters.reading_level ?? '',
    subject: props.filters.subject ?? '',
});
function search(): void {
    router.get('/student/library', form, {
        preserveState: true,
        replace: true,
    });
}
function label(value: string): string {
    return value.replace('&laquo;', '').replace('&raquo;', '').trim();
}
</script>

<template>
    <Head title="Digital Library | Keystone British Schools" />
    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="learning-hub"
        page-kicker="DIGITAL LIBRARY"
        page-title="Read something worth keeping"
    >
        <section class="klh-library-head" aria-labelledby="library-title">
            <div>
                <p class="ksw__eyebrow">ORIGINAL KEYSTONE PUBLICATIONS</p>
                <h1 id="library-title">The digital library</h1>
                <p>
                    Browse reviewed stories and educational books written for
                    curious Keystone learners.
                </p>
            </div>
            <Link href="/student/learning-hub" class="ksw__text-link"
                >Back to Learning Hub <ArrowRight :size="15" aria-hidden="true"
            /></Link>
        </section>
        <form class="klh-filters" @submit.prevent="search">
            <label class="klh-search"
                ><Search :size="18" aria-hidden="true" /><span class="sr-only"
                    >Search books</span
                ><input
                    v-model="form.search"
                    type="search"
                    placeholder="Search title, author or category" /></label
            ><label
                ><span class="sr-only">Category</span
                ><select v-model="form.category">
                    <option value="">All categories</option>
                    <option
                        v-for="category in categories"
                        :key="category"
                        :value="category"
                    >
                        {{ category }}
                    </option>
                </select></label
            ><label
                ><span class="sr-only">Reading level</span
                ><select v-model="form.reading_level">
                    <option value="">All reading levels</option>
                    <option
                        v-for="level in reading_levels"
                        :key="level"
                        :value="level"
                    >
                        {{ level }}
                    </option>
                </select></label
            ><button class="ksw__button ksw__button--royal" type="submit">
                <SlidersHorizontal :size="17" aria-hidden="true" /> Filter
            </button>
        </form>
        <div class="klh-results-head">
            <span
                >{{ books.total }} published
                {{ books.total === 1 ? 'book' : 'books' }}</span
            ><Link href="/student/library">Clear filters</Link>
        </div>
        <section
            v-if="books.data.length"
            class="klh-book-grid"
            aria-label="Published books"
        >
            <Link
                v-for="book in books.data"
                :key="book.slug"
                :href="`/student/library/${book.slug}`"
                class="klh-book"
                ><div class="klh-book__cover">
                    <img
                        v-if="book.cover_url"
                        :src="book.cover_url"
                        :alt="`${book.title} cover`"
                        loading="lazy"
                    />
                    <BookOpen :size="31" /><span>{{ book.category }}</span>
                </div>
                <div class="klh-book__body">
                    <p>
                        {{ book.reading_level ?? 'All readers' }}
                        <span v-if="book.subject">· {{ book.subject }}</span>
                    </p>
                    <h2>{{ book.title }}</h2>
                    <h3>By {{ book.author }}</h3>
                    <span class="klh-book__meta"
                        >{{ book.chapters_count }} chapters
                        <span v-if="book.progress_percent"
                            >· {{ Math.round(book.progress_percent) }}%
                            read</span
                        ></span
                    >
                </div>
                <ArrowRight
                    class="klh-book__arrow"
                    :size="18"
                    aria-hidden="true"
            /></Link>
        </section>
        <div v-else class="klh-empty">
            <BookOpen :size="32" aria-hidden="true" />
            <h2>No approved books yet</h2>
            <p>
                The library will appear here as original Keystone publications
                complete editorial review.
            </p>
        </div>
        <nav
            v-if="books.links.length > 3"
            class="klh-pagination"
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
                ><span v-else aria-disabled="true">{{
                    label(link.label)
                }}</span></template
            >
        </nav>
    </StudentPortalLayout>
</template>
