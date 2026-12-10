<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpen,
    ClipboardList,
    FileQuestion,
    Library,
    Sparkles,
} from '@lucide/vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
} from '../../types/student-workspace';
import '../../../css/keystone-learning-hub.css';

defineOptions({ layout: [] });

defineProps<{
    student: StudentIdentity;
    academic_context: AcademicContext;
    bookshelf: { title: string; slug: string }[];
    history: { title: string; slug: string; progress_percent: number }[];
}>();
</script>

<template>
    <Head title="Learning Hub | Keystone British Schools" />
    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="learning-hub"
        page-kicker="KEYSTONE LEARNING HUB"
        page-title="A quieter place to learn"
    >
        <section class="klh-hero" aria-labelledby="hub-title">
            <div>
                <p class="ksw__eyebrow">
                    <Sparkles :size="16" aria-hidden="true" /> YOUR READING AND
                    PRACTICE SPACE
                </p>
                <h1 id="hub-title">
                    Follow your curiosity,<br /><em>one chapter at a time.</em>
                </h1>
                <p>
                    Discover approved Keystone publications, return to your
                    bookshelf and keep your learning history close.
                </p>
                <Link
                    href="/student/library"
                    class="ksw__button ksw__button--light"
                    >Open the digital library
                    <ArrowRight :size="17" aria-hidden="true"
                /></Link>
            </div>
            <div class="klh-hero__mark" aria-hidden="true">
                <Library :size="72" stroke-width="1" /><span
                    >READ<br />WELL</span
                >
            </div>
        </section>

        <section class="klh-modules" aria-labelledby="modules-title">
            <header class="ksw__section-heading">
                <div>
                    <p class="ksw__eyebrow">THE HUB</p>
                    <h2 id="modules-title">Choose your next move</h2>
                </div>
                <p>
                    Some areas are being built carefully. Only live features are
                    linked.
                </p>
            </header>
            <div class="klh-module-grid">
                <Link
                    href="/student/library"
                    class="klh-module klh-module--primary"
                    ><BookOpen :size="26" aria-hidden="true" /><span
                        ><small>AVAILABLE NOW</small
                        ><strong>Keystone Digital Library</strong
                        ><em>Books, stories and your reading progress</em></span
                    ><ArrowRight :size="18" aria-hidden="true"
                /></Link>
                <Link
                    href="/student/practice-centre"
                    class="klh-module klh-module--primary"
                >
                    <FileQuestion :size="26" aria-hidden="true" /><span
                        ><small>AVAILABLE NOW</small
                        ><strong>Past Questions &amp; Practice</strong
                        ><em
                            >Practise approved questions at your own pace.</em
                        ></span
                    ><ArrowRight :size="18" aria-hidden="true" />
                </Link>
                <Link
                    href="/student/quiz-academy"
                    class="klh-module klh-module--primary"
                >
                    <ClipboardList :size="26" aria-hidden="true" /><span
                        ><small>AVAILABLE NOW</small
                        ><strong>Quiz Academy</strong
                        ><em
                            >Quick, topic and timed challenges from your
                            approved question bank.</em
                        ></span
                    ><ArrowRight :size="18" aria-hidden="true" />
                </Link>
            </div>
        </section>

        <section class="klh-shelves" aria-label="Personal reading shelves">
            <div class="klh-shelf">
                <header>
                    <p class="ksw__eyebrow">MY BOOKSHELF</p>
                    <h2>Saved for later</h2>
                </header>
                <div v-if="bookshelf.length" class="klh-shelf__list">
                    <Link
                        v-for="book in bookshelf"
                        :key="book.slug"
                        :href="`/student/library/${book.slug}`"
                        >{{ book.title }}
                        <ArrowRight :size="15" aria-hidden="true"
                    /></Link>
                </div>
                <div v-else class="ksw__empty">
                    <Library :size="26" aria-hidden="true" />
                    <h3>Your shelf is waiting</h3>
                    <p>Save a published book while browsing the library.</p>
                </div>
            </div>
            <div class="klh-shelf">
                <header>
                    <p class="ksw__eyebrow">CONTINUE READING</p>
                    <h2>Pick up where you left off</h2>
                </header>
                <div v-if="history.length" class="klh-shelf__list">
                    <Link
                        v-for="book in history"
                        :key="book.slug"
                        :href="`/student/library/${book.slug}`"
                        ><span
                            >{{ book.title
                            }}<small
                                >{{ Math.round(book.progress_percent) }}%
                                complete</small
                            ></span
                        ><ArrowRight :size="15" aria-hidden="true"
                    /></Link>
                </div>
                <div v-else class="ksw__empty">
                    <BookOpen :size="26" aria-hidden="true" />
                    <h3>No reading history yet</h3>
                    <p>Open a book to begin your first chapter.</p>
                </div>
            </div>
        </section>
    </StudentPortalLayout>
</template>
