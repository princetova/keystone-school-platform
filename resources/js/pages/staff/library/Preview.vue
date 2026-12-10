<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, BookOpen } from '@lucide/vue';
import '../../../..//css/keystone-learning-hub.css';
defineProps<{
    preview: boolean;
    book: {
        title: string;
        author: string;
        category: string;
        reading_level: string | null;
        description: string | null;
        chapters: {
            id: number;
            chapter_number: number;
            title: string;
            body: string;
        }[];
    };
}>();
</script>
<template>
    <Head :title="`Preview: ${book.title}`" />
    <div class="klm-preview">
        <header>
            <Link href="/staff/library" class="klm-back"
                ><ArrowLeft :size="15" aria-hidden="true" /> Library
                management</Link
            >
            <p class="klm-kicker">EDITORIAL PREVIEW / NOT PUBLIC</p>
            <h1>{{ book.title }}</h1>
            <p>
                By {{ book.author }} · {{ book.category
                }}<span v-if="book.reading_level">
                    · {{ book.reading_level }}</span
                >
            </p>
            <div class="klm-preview__badge">
                <BookOpen :size="16" aria-hidden="true" /> Staff preview
            </div>
        </header>
        <p v-if="book.description" class="klm-preview__description">
            {{ book.description }}
        </p>
        <article
            v-for="chapter in book.chapters"
            :key="chapter.id"
            class="klm-preview__chapter"
        >
            <p class="klm-kicker">CHAPTER {{ chapter.chapter_number }}</p>
            <h2>{{ chapter.title }}</h2>
            <p
                v-for="(paragraph, index) in chapter.body
                    .split(/\n\s*\n/)
                    .filter(Boolean)"
                :key="index"
            >
                {{ paragraph }}
            </p>
        </article>
    </div>
</template>
