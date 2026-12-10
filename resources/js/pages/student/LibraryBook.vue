<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Bookmark,
    BookmarkCheck,
    BookOpen,
    Minus,
    Plus,
    RotateCcw,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
} from '../../types/student-workspace';
import '../../../css/keystone-learning-hub.css';

defineOptions({ layout: [] });
type Chapter = {
    id: number;
    chapter_number: number;
    title: string;
    body: string;
};
type BookmarkItem = {
    id: number;
    chapter_id: number;
    chapter_number: number;
    position: number;
    label: string | null;
};
const props = defineProps<{
    student: StudentIdentity;
    academic_context: AcademicContext;
    book: {
        id: number;
        slug: string;
        title: string;
        author: string;
        category: string;
        reading_level: string | null;
        subject: string | null;
        description: string | null;
        cover_url: string | null;
        chapters: Chapter[];
    };
    progress: {
        chapter_id: number | null;
        position: number;
        progress_percent: number;
    } | null;
    bookmarks: BookmarkItem[];
    on_bookshelf: boolean;
}>();
const selectedChapter = ref(
    props.progress?.chapter_id ?? props.book.chapters[0]?.id ?? 0,
);
const textScale = ref(1);
const theme = ref<'paper' | 'night' | 'sand'>('paper');
const chapter = computed(
    () =>
        props.book.chapters.find((item) => item.id === selectedChapter.value) ??
        props.book.chapters[0],
);
const index = computed(() =>
    Math.max(
        0,
        props.book.chapters.findIndex((item) => item.id === chapter.value?.id),
    ),
);
const paragraphs = computed(() =>
    (chapter.value?.body ?? '').split(/\n\s*\n/).filter(Boolean),
);
const percent = computed(() =>
    props.book.chapters.length
        ? Math.round(((index.value + 1) / props.book.chapters.length) * 100)
        : 0,
);
const savedBookmark = computed(() =>
    props.bookmarks.some(
        (item) => item.chapter_id === chapter.value?.id && item.position === 0,
    ),
);
function saveProgress(): void {
    if (!chapter.value) return;
    router.post(
        `/student/library/${props.book.slug}/progress`,
        {
            chapter_id: chapter.value.id,
            position: 0,
            progress_percent: percent.value,
        },
        { preserveScroll: true, preserveState: true },
    );
}
function chooseChapter(item: Chapter): void {
    selectedChapter.value = item.id;
    saveProgress();
}
function toggleBookmark(): void {
    if (!chapter.value) return;
    router.post(
        `/student/library/${props.book.slug}/bookmarks`,
        {
            chapter_id: chapter.value.id,
            position: 0,
            label: chapter.value.title,
        },
        { preserveScroll: true, preserveState: true },
    );
}
function toggleShelf(): void {
    router.post(
        `/student/library/${props.book.slug}/bookshelf`,
        {},
        { preserveScroll: true, preserveState: true },
    );
}
</script>

<template>
    <Head :title="`${book.title} | Digital Library`" />
    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="learning-hub"
        page-kicker="DIGITAL LIBRARY / READER"
        :page-title="book.title"
    >
        <div class="klh-reader-shell">
            <header class="klh-reader-intro">
                <Link href="/student/library" class="ksw__text-link"
                    ><ArrowLeft :size="15" aria-hidden="true" /> Library
                    catalogue</Link
                >
                <p class="ksw__eyebrow">
                    {{ book.category }}
                    <span v-if="book.reading_level"
                        >· {{ book.reading_level }}</span
                    >
                </p>
                <div class="klh-reader-intro__title">
                    <img
                        v-if="book.cover_url"
                        :src="book.cover_url"
                        :alt="`${book.title} cover`"
                    />
                    <div>
                        <h1>{{ book.title }}</h1>
                        <p class="klh-reader-intro__byline">
                            By {{ book.author }}
                            <span v-if="book.subject"
                                >· {{ book.subject }}</span
                            >
                        </p>
                    </div>
                </div>
                <p v-if="book.description">{{ book.description }}</p>
                <div class="klh-reader-actions">
                    <button
                        class="ksw__button ksw__button--royal"
                        type="button"
                        @click="toggleShelf"
                    >
                        <BookOpen :size="17" aria-hidden="true" />
                        {{
                            on_bookshelf
                                ? 'On my bookshelf'
                                : 'Save to bookshelf'
                        }}</button
                    ><span class="klh-reader-progress" role="status"
                        >{{ percent }}% through this book</span
                    >
                </div>
            </header>
            <div class="klh-reader-layout">
                <aside class="klh-chapters" aria-label="Book chapters">
                    <p class="ksw__eyebrow">CONTENTS</p>
                    <button
                        v-for="item in book.chapters"
                        :key="item.id"
                        type="button"
                        :class="{ active: item.id === chapter?.id }"
                        @click="chooseChapter(item)"
                    >
                        <span>{{
                            String(item.chapter_number).padStart(2, '0')
                        }}</span
                        >{{ item.title }}
                    </button>
                    <div v-if="!book.chapters.length" class="ksw__empty">
                        <BookOpen :size="24" aria-hidden="true" />
                        <p>No chapters are available.</p>
                    </div>
                </aside>
                <article
                    class="klh-reader"
                    :class="`klh-reader--${theme}`"
                    :style="{ '--reader-scale': textScale }"
                >
                    <header class="klh-reader__toolbar">
                        <div>
                            <span>Chapter {{ chapter?.chapter_number }}</span
                            ><strong>{{ chapter?.title }}</strong>
                        </div>
                        <div class="klh-reader__tools">
                            <button
                                type="button"
                                aria-label="Decrease text size"
                                @click="
                                    textScale = Math.max(0.9, textScale - 0.1)
                                "
                            >
                                <Minus :size="16" aria-hidden="true" /></button
                            ><span aria-live="polite"
                                >{{ Math.round(textScale * 100) }}%</span
                            ><button
                                type="button"
                                aria-label="Increase text size"
                                @click="
                                    textScale = Math.min(1.3, textScale + 0.1)
                                "
                            >
                                <Plus :size="16" aria-hidden="true" /></button
                            ><button
                                type="button"
                                :aria-pressed="theme === 'paper'"
                                @click="theme = 'paper'"
                            >
                                Paper</button
                            ><button
                                type="button"
                                :aria-pressed="theme === 'sand'"
                                @click="theme = 'sand'"
                            >
                                Warm</button
                            ><button
                                type="button"
                                :aria-pressed="theme === 'night'"
                                @click="theme = 'night'"
                            >
                                Night</button
                            ><button
                                type="button"
                                :aria-pressed="savedBookmark"
                                @click="toggleBookmark"
                            >
                                <BookmarkCheck
                                    v-if="savedBookmark"
                                    :size="17"
                                    aria-hidden="true"
                                /><Bookmark
                                    v-else
                                    :size="17"
                                    aria-hidden="true"
                                /><span class="sr-only"
                                    >Bookmark this chapter</span
                                >
                            </button>
                        </div>
                    </header>
                    <div class="klh-reader__body">
                        <p
                            v-for="(paragraph, paragraphIndex) in paragraphs"
                            :key="paragraphIndex"
                        >
                            {{ paragraph }}
                        </p>
                        <div v-if="!paragraphs.length" class="ksw__empty">
                            <p>This chapter has no published text.</p>
                        </div>
                    </div>
                    <footer class="klh-reader__footer">
                        <button
                            v-if="index > 0"
                            type="button"
                            @click="chooseChapter(book.chapters[index - 1])"
                        >
                            <ArrowLeft :size="16" aria-hidden="true" /> Previous
                            chapter</button
                        ><span
                            >Chapter {{ index + 1 }} of
                            {{ book.chapters.length }}</span
                        ><button
                            v-if="index < book.chapters.length - 1"
                            type="button"
                            @click="chooseChapter(book.chapters[index + 1])"
                        >
                            Next chapter
                            <ArrowRight :size="16" aria-hidden="true" /></button
                        ><button v-else type="button" @click="saveProgress">
                            <RotateCcw :size="16" aria-hidden="true" /> Mark
                            progress
                        </button>
                    </footer>
                </article>
            </div>
        </div>
    </StudentPortalLayout>
</template>
