<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    BookOpen,
    CheckCircle2,
    Eye,
    FileImage,
    Plus,
    Send,
    Trash2,
} from '@lucide/vue';
import { computed } from 'vue';
import '../../../../css/keystone-learning-hub.css';

type Chapter = {
    id: number;
    chapter_number: number;
    title: string;
    body: string;
};
type AuditEvent = {
    action: string;
    from_status: string | null;
    to_status: string | null;
    actor: string | null;
    created_at: string | null;
};
type Book = {
    id: number;
    title: string;
    slug: string;
    author: string;
    category: string;
    reading_level: string | null;
    subject: string | null;
    description: string | null;
    status: string;
    cover_name: string | null;
    chapters: Chapter[];
    events: AuditEvent[];
};
const props = defineProps<{ book: Book | null; status: string | null }>();
const form = useForm({
    title: props.book?.title ?? '',
    author: props.book?.author ?? '',
    category: props.book?.category ?? '',
    reading_level: props.book?.reading_level ?? '',
    subject: props.book?.subject ?? '',
    description: props.book?.description ?? '',
});
const chapterForm = useForm({ chapter_number: 1, title: '', body: '' });
const coverForm = useForm<{ cover: File | null }>({ cover: null });
const locked = computed(
    () =>
        props.book?.status === 'published' || props.book?.status === 'archived',
);
function save(): void {
    if (props.book)
        form.put(`/staff/library/${props.book.id}`, { preserveScroll: true });
    else form.post('/staff/library');
}
function addChapter(): void {
    if (!props.book) return;
    chapterForm.post(`/staff/library/${props.book.id}/chapters`, {
        preserveScroll: true,
        onSuccess: () => chapterForm.reset('title', 'body'),
    });
}
function uploadCover(event: globalThis.Event): void {
    coverForm.cover = (event.target as HTMLInputElement).files?.[0] ?? null;
    if (props.book && coverForm.cover)
        coverForm.post(`/staff/library/${props.book.id}/cover`, {
            forceFormData: true,
            preserveScroll: true,
        });
}
function transition(action: 'submit-review' | 'publish' | 'archive'): void {
    if (!props.book) return;
    if (action === 'archive' && !window.confirm('Archive this publication?'))
        return;
    router.post(
        `/staff/library/${props.book.id}/${action}`,
        {},
        { preserveScroll: action !== 'archive' },
    );
}
</script>
<template>
    <Head :title="book ? `Edit ${book.title}` : 'Create library book'" />
    <div class="klm-shell">
        <header class="klm-heading">
            <div>
                <Link href="/staff/library" class="klm-back"
                    >← Digital library</Link
                >
                <p>
                    Original Keystone publication /
                    {{ book?.status ?? 'new draft' }}
                </p>
                <h1>
                    {{ book ? 'Prepare the manuscript' : 'Start a new book' }}
                </h1>
            </div>
            <div v-if="book" class="klm-actions">
                <Link :href="`/staff/library/${book.id}/preview`"
                    ><Eye :size="16" aria-hidden="true" /> Preview</Link
                ><button
                    v-if="book.status === 'draft'"
                    type="button"
                    @click="transition('submit-review')"
                >
                    <Send :size="16" aria-hidden="true" /> Submit for review</button
                ><button
                    v-if="book.status === 'review'"
                    type="button"
                    @click="transition('publish')"
                >
                    <CheckCircle2 :size="16" aria-hidden="true" />
                    Publish</button
                ><button
                    v-if="book.status !== 'archived'"
                    type="button"
                    class="danger"
                    @click="transition('archive')"
                >
                    Archive
                </button>
            </div>
        </header>
        <p v-if="status" class="klm-notice" role="status">{{ status }}</p>
        <div class="klm-editor-grid">
            <main>
                <form class="klm-panel" @submit.prevent="save">
                    <div class="klm-panel__head">
                        <span>01</span>
                        <h2>Publication identity</h2>
                    </div>
                    <div class="klm-fields">
                        <label
                            >Title<input
                                v-model.trim="form.title"
                                :disabled="locked"
                                required
                                maxlength="180" /><InputError
                                :message="form.errors.title" /></label
                        ><label
                            >Author / editorial credit<input
                                v-model.trim="form.author"
                                :disabled="locked"
                                required
                                maxlength="160" /><InputError
                                :message="form.errors.author" /></label
                        ><label
                            >Category<input
                                v-model.trim="form.category"
                                :disabled="locked"
                                required
                                maxlength="80"
                                placeholder="African Literature" /><InputError
                                :message="form.errors.category" /></label
                        ><label
                            >Reading level<input
                                v-model.trim="form.reading_level"
                                :disabled="locked"
                                maxlength="80"
                                placeholder="Junior secondary" /></label
                        ><label
                            >Relevant subject<input
                                v-model.trim="form.subject"
                                :disabled="locked"
                                maxlength="120"
                                placeholder="English Language" /></label
                        ><label class="full"
                            >Description<textarea
                                v-model.trim="form.description"
                                :disabled="locked"
                                rows="3"
                                maxlength="500"
                            ></textarea>
                        </label>
                    </div>
                    <button v-if="!locked" class="klm-primary" type="submit">
                        Save manuscript
                    </button>
                </form>
                <section v-if="book" class="klm-panel">
                    <div class="klm-panel__head">
                        <span>02</span>
                        <h2>Chapters</h2>
                    </div>
                    <article
                        v-for="chapter in book.chapters"
                        :key="chapter.id"
                        class="klm-chapter-row"
                    >
                        <span>{{
                            String(chapter.chapter_number).padStart(2, '0')
                        }}</span>
                        <div>
                            <strong>{{ chapter.title }}</strong>
                            <p>{{ chapter.body.slice(0, 160) }}…</p>
                        </div>
                    </article>
                    <form
                        v-if="!locked"
                        class="klm-chapter-form"
                        @submit.prevent="addChapter"
                    >
                        <label
                            >Chapter number<input
                                v-model.number="chapterForm.chapter_number"
                                type="number"
                                min="1"
                                required /></label
                        ><label
                            >Chapter title<input
                                v-model.trim="chapterForm.title"
                                required
                                maxlength="180" /></label
                        ><label class="full"
                            >Manuscript text<textarea
                                v-model.trim="chapterForm.body"
                                rows="10"
                                minlength="20"
                                required
                            ></textarea></label
                        ><button class="klm-secondary" type="submit">
                            <Plus :size="16" aria-hidden="true" /> Add chapter
                        </button>
                    </form>
                    <div v-if="!book.chapters.length" class="klm-empty">
                        <BookOpen :size="25" aria-hidden="true" />
                        <p>
                            Add the first chapter before submitting for review.
                        </p>
                    </div>
                </section>
            </main>
            <aside class="klm-side">
                <section class="klm-panel">
                    <div class="klm-panel__head">
                        <span>03</span>
                        <h2>Cover image</h2>
                    </div>
                    <p class="klm-help">
                        Upload a validated image to private editorial storage.
                        It will be used only after publication.
                    </p>
                    <label v-if="book && !locked" class="klm-upload"
                        ><FileImage :size="22" aria-hidden="true" />{{
                            book.cover_name
                                ? 'Replace cover'
                                : 'Choose cover image'
                        }}<input
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            @change="uploadCover"
                    /></label>
                    <p v-if="book?.cover_name" class="klm-file">
                        {{ book.cover_name }}
                    </p>
                    <div v-if="!book" class="klm-empty">
                        <p>Save the manuscript first to add a cover.</p>
                    </div>
                </section>
                <section v-if="book" class="klm-panel">
                    <div class="klm-panel__head">
                        <span>04</span>
                        <h2>Publication trail</h2>
                    </div>
                    <ul class="klm-events">
                        <li
                            v-for="event in book.events"
                            :key="`${event.action}-${event.created_at}`"
                        >
                            <strong>{{
                                event.action.replaceAll('_', ' ')
                            }}</strong
                            ><span>{{ event.actor ?? 'Staff' }}</span>
                        </li>
                    </ul>
                </section>
            </aside>
        </div>
    </div>
</template>
