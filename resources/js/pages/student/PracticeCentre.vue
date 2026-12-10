<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    ArrowRight,
    CheckCircle2,
    FileQuestion,
    History,
    Search,
    Sparkles,
} from '@lucide/vue';
import { reactive } from 'vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
} from '../../types/student-workspace';
import '../../../css/keystone-practice-centre.css';

defineOptions({ layout: [] });

type Question = {
    id: number;
    grade: string;
    subject: string;
    topic: string;
    difficulty: string;
    question_type: string;
    collection_name: string;
    source_label: string;
    version_number: number;
    prompt_preview: string;
};
type PageLink = { url: string | null; label: string; active: boolean };
type HistoryItem = {
    id: number;
    subject: string;
    grade: string;
    topic: string | null;
    collection_name: string | null;
    score_percent: number;
    correct_count: number;
    question_count: number;
    submitted_at: string | null;
};
const props = defineProps<{
    student: StudentIdentity;
    academic_context: AcademicContext;
    questions: { data: Question[]; links: PageLink[]; total: number };
    filters: Record<string, string | null>;
    options: {
        grade: { id: number; name: string } | null;
        subjects: { id: number; name: string; code: string | null }[];
        topics: string[];
        collections: string[];
        difficulties: string[];
    };
    history: { data: HistoryItem[]; links: PageLink[]; total: number };
    status?: string | null;
}>();
const filters = reactive({
    search: props.filters.search ?? '',
    subject_id: props.filters.subject_id ?? '',
    topic: props.filters.topic ?? '',
    difficulty: props.filters.difficulty ?? '',
    collection_name: props.filters.collection_name ?? '',
});
const start = useForm({
    subject_id: '',
    topic: '',
    difficulty: '',
    collection_name: '',
    question_count: 5,
});
function search(): void {
    router.get('/student/practice-centre', filters, {
        preserveState: true,
        replace: true,
    });
}
function begin(): void {
    start.post('/student/practice-centre/sessions');
}
function setSubject(subjectId: string): void {
    start.subject_id = subjectId;
    filters.subject_id = subjectId;
    search();
}
function pageLabel(value: string): string {
    return value.replace('&laquo;', '').replace('&raquo;', '').trim();
}
</script>

<template>
    <Head title="Practice Centre | Keystone British Schools" />
    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="learning-hub"
        page-kicker="KEYSTONE LEARNING HUB / PRACTICE"
        page-title="Practise with purpose"
    >
        <section class="kpc-hero" aria-labelledby="practice-title">
            <div>
                <p class="ksw__eyebrow">
                    <Sparkles :size="16" aria-hidden="true" /> APPROVED PRACTICE
                    SPACE
                </p>
                <h1 id="practice-title">
                    Questions that make the next idea <em>clearer.</em>
                </h1>
                <p>
                    Work through approved questions for your current class. Your
                    practice scores stay private and never change official
                    school results.
                </p>
            </div>
            <div class="kpc-hero__badge" aria-hidden="true">
                <FileQuestion :size="54" stroke-width="1.2" /><span
                    >YOUR<br />PACE</span
                >
            </div>
        </section>

        <section class="kpc-workspace" aria-labelledby="browse-title">
            <div class="kpc-panel kpc-panel--filters">
                <header>
                    <p class="ksw__eyebrow">BROWSE APPROVED QUESTIONS</p>
                    <h2 id="browse-title">Choose your practice lane</h2>
                    <p v-if="options.grade">
                        Your grade is verified as
                        <strong>{{ options.grade.name }}</strong
                        >.
                    </p>
                    <p v-else>
                        No current academic enrollment is available for practice
                        yet.
                    </p>
                </header>
                <form class="kpc-filter-grid" @submit.prevent="search">
                    <label class="kpc-field kpc-field--wide"
                        ><span>Search</span>
                        <div class="kpc-input-icon">
                            <Search :size="17" aria-hidden="true" /><input
                                v-model="filters.search"
                                type="search"
                                placeholder="Search a question or topic"
                            /></div
                    ></label>
                    <label class="kpc-field"
                        ><span>Subject</span
                        ><select v-model="filters.subject_id">
                            <option value="">All subjects</option>
                            <option
                                v-for="subject in options.subjects"
                                :key="subject.id"
                                :value="subject.id"
                            >
                                {{ subject.name }}
                            </option>
                        </select></label
                    >
                    <label class="kpc-field"
                        ><span>Topic</span
                        ><select v-model="filters.topic">
                            <option value="">All topics</option>
                            <option
                                v-for="topic in options.topics"
                                :key="topic"
                                :value="topic"
                            >
                                {{ topic }}
                            </option>
                        </select></label
                    >
                    <label class="kpc-field"
                        ><span>Difficulty</span
                        ><select v-model="filters.difficulty">
                            <option value="">Any level</option>
                            <option
                                v-for="difficulty in options.difficulties"
                                :key="difficulty"
                                :value="difficulty"
                            >
                                {{ difficulty }}
                            </option>
                        </select></label
                    >
                    <label class="kpc-field"
                        ><span>Collection</span
                        ><select v-model="filters.collection_name">
                            <option value="">Any collection</option>
                            <option
                                v-for="collection in options.collections"
                                :key="collection"
                                :value="collection"
                            >
                                {{ collection }}
                            </option>
                        </select></label
                    >
                    <button
                        class="ksw__button ksw__button--royal kpc-filter-button"
                        type="submit"
                    >
                        Apply filters
                        <ArrowRight :size="16" aria-hidden="true" />
                    </button>
                </form>
            </div>

            <div class="kpc-panel kpc-panel--start">
                <header>
                    <p class="ksw__eyebrow">START A SESSION</p>
                    <h2>Five focused questions</h2>
                    <p>
                        Untimed practice. Submit when you are ready to see the
                        worked explanations.
                    </p>
                </header>
                <form @submit.prevent="begin">
                    <label class="kpc-field"
                        ><span>Subject</span
                        ><select v-model="start.subject_id" required>
                            <option value="" disabled>Select a subject</option>
                            <option
                                v-for="subject in options.subjects"
                                :key="subject.id"
                                :value="subject.id"
                            >
                                {{ subject.name }}
                            </option>
                        </select></label
                    >
                    <label class="kpc-field"
                        ><span>Topic (optional)</span
                        ><select v-model="start.topic">
                            <option value="">Any approved topic</option>
                            <option
                                v-for="topic in options.topics"
                                :key="topic"
                                :value="topic"
                            >
                                {{ topic }}
                            </option>
                        </select></label
                    >
                    <label class="kpc-field"
                        ><span>Questions</span
                        ><select v-model.number="start.question_count">
                            <option :value="5">5 questions</option>
                            <option :value="10">10 questions</option>
                            <option :value="20">20 questions</option>
                        </select></label
                    >
                    <button
                        class="ksw__button ksw__button--royal"
                        type="submit"
                        :disabled="start.processing || !options.subjects.length"
                    >
                        Begin practice
                        <ArrowRight :size="16" aria-hidden="true" />
                    </button>
                    <p
                        v-if="Object.keys(start.errors).length"
                        class="kpc-error"
                        role="alert"
                    >
                        {{ Object.values(start.errors)[0] }}
                    </p>
                </form>
            </div>
        </section>

        <section class="kpc-list-section" aria-labelledby="question-list-title">
            <header class="ksw__section-heading">
                <div>
                    <p class="ksw__eyebrow">{{ questions.total }} APPROVED</p>
                    <h2 id="question-list-title">Question bank</h2>
                </div>
                <Link href="/student/learning-hub" class="ksw__text-link"
                    >Back to Learning Hub
                    <ArrowRight :size="15" aria-hidden="true"
                /></Link>
            </header>
            <div v-if="questions.data.length" class="kpc-question-grid">
                <article
                    v-for="question in questions.data"
                    :key="question.id"
                    class="kpc-question-card"
                >
                    <div class="kpc-question-card__meta">
                        <span>{{ question.subject }}</span
                        ><span>{{ question.difficulty }}</span>
                    </div>
                    <h3>{{ question.prompt_preview }}</h3>
                    <p>{{ question.topic }} · {{ question.collection_name }}</p>
                    <small
                        >{{ question.source_label }} · Version
                        {{ question.version_number }}</small
                    >
                </article>
            </div>
            <div v-else class="ksw__empty kpc-empty">
                <FileQuestion :size="30" aria-hidden="true" />
                <h3>No approved questions match yet</h3>
                <p>
                    Try another filter, or return when an authorized publisher
                    has released a question for your current subject set.
                </p>
            </div>
            <nav
                v-if="questions.links.length > 3"
                class="kpc-pagination"
                aria-label="Question pages"
            >
                <Link
                    v-for="link in questions.links"
                    :key="link.label"
                    :href="link.url ?? '#'"
                    :class="{ active: link.active, disabled: !link.url }"
                    >{{ pageLabel(link.label) }}</Link
                >
            </nav>
        </section>

        <section class="kpc-history" aria-labelledby="history-title">
            <header class="ksw__section-heading">
                <div>
                    <p class="ksw__eyebrow">
                        <History :size="15" aria-hidden="true" /> PRIVATE TO YOU
                    </p>
                    <h2 id="history-title">Practice history</h2>
                </div>
            </header>
            <div v-if="history.data.length" class="kpc-history-list">
                <Link
                    v-for="item in history.data"
                    :key="item.id"
                    :href="`/student/practice-centre/sessions/${item.id}`"
                    class="kpc-history-row"
                    ><span
                        ><strong>{{ item.subject }}</strong
                        ><small
                            >{{ item.topic ?? 'Mixed topics' }} ·
                            {{
                                item.submitted_at
                                    ? new Date(
                                          item.submitted_at,
                                      ).toLocaleDateString()
                                    : ''
                            }}</small
                        ></span
                    ><span class="kpc-history-score"
                        ><CheckCircle2 :size="17" aria-hidden="true" />
                        {{ Math.round(item.score_percent) }}%</span
                    ><ArrowRight :size="17" aria-hidden="true"
                /></Link>
            </div>
            <div v-else class="ksw__empty">
                <History :size="28" aria-hidden="true" />
                <h3>Your history will appear here</h3>
                <p>
                    Complete a practice session to keep a private record of your
                    progress.
                </p>
            </div>
        </section>
    </StudentPortalLayout>
</template>
