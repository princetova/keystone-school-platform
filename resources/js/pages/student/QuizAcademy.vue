<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    ArrowRight,
    BarChart3,
    CheckCircle2,
    Clock3,
    History,
    LockKeyhole,
    Sparkles,
    Target,
    Timer,
} from '@lucide/vue';
import { computed, reactive } from 'vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
} from '../../types/student-workspace';
import '../../../css/keystone-practice-centre.css';

defineOptions({ layout: [] });

type Mode = {
    key: string;
    label: string;
    description: string;
    duration_seconds: number | null;
    coming_soon?: boolean;
};
type Subject = {
    id: number;
    name: string;
    code: string | null;
    question_count: number;
};
type Topic = { subject_id: number; subject: string; topic: string };
type HistoryItem = {
    id: number;
    mode: string;
    status: string;
    mode_label: string;
    subject: string;
    topic: string | null;
    score_percent: number;
    correct_count: number;
    question_count: number;
    submitted_at: string | null;
};
type Progress = {
    completed_quizzes: number;
    subjects_practised: number;
    topics_practised: number;
    average_score: number;
    trend: number[];
};

const props = defineProps<{
    student: StudentIdentity;
    academic_context: AcademicContext;
    grade: { id: number; name: string } | null;
    subjects: Subject[];
    topics: Topic[];
    modes: Mode[];
    progress: Progress;
    history: {
        data: HistoryItem[];
        links: { url: string | null; label: string; active: boolean }[];
        total: number;
    };
}>();

const selectedMode = reactive({ key: 'quiz_quick' });
const form = useForm({
    mode: 'quiz_quick',
    subject_id: '',
    topic: '',
    question_count: 5,
    duration_seconds: 300,
});
const availableTopics = computed(() =>
    props.topics.filter(
        (topic) =>
            !form.subject_id ||
            String(topic.subject_id) === String(form.subject_id),
    ),
);
const activeMode = computed(() =>
    props.modes.find((mode) => mode.key === selectedMode.key),
);

function chooseMode(mode: Mode): void {
    if (mode.coming_soon) return;
    selectedMode.key = mode.key;
    form.mode = mode.key;
    if (mode.key !== 'quiz_topic') form.topic = '';
}

function start(): void {
    form.post('/student/quiz-academy/sessions');
}

function pageLabel(value: string): string {
    return value.replace('&laquo;', '').replace('&raquo;', '').trim();
}

function modeIcon(mode: string) {
    return mode === 'quiz_timed'
        ? Timer
        : mode === 'quiz_topic'
          ? Target
          : Sparkles;
}
</script>

<template>
    <Head title="Quiz Academy | Keystone British Schools" />
    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="learning-hub"
        page-kicker="KEYSTONE LEARNING HUB / QUIZ ACADEMY"
        page-title="Make progress visible"
    >
        <section class="kpc-hero kqa-hero" aria-labelledby="quiz-title">
            <div>
                <p class="ksw__eyebrow">
                    <Sparkles :size="16" aria-hidden="true" /> QUIZ ACADEMY
                </p>
                <h1 id="quiz-title">A sharper way to <em>practise.</em></h1>
                <p>
                    Choose a mode, stay with the question, and leave with a
                    result you can use. Every quiz uses approved questions for
                    your current learning track.
                </p>
            </div>
            <div
                class="kqa-hero__signal"
                aria-label="Verified learning context"
            >
                <span>YOUR TRACK</span
                ><strong>{{ grade?.name ?? 'Pending placement' }}</strong
                ><small
                    >Private activity · separate from official results</small
                >
            </div>
        </section>

        <section class="kqa-progress" aria-labelledby="progress-title">
            <div class="ksw__section-heading">
                <div>
                    <p class="ksw__eyebrow">
                        <BarChart3 :size="15" aria-hidden="true" /> LEARNING
                        PROGRESS
                    </p>
                    <h2 id="progress-title">What your activity says</h2>
                </div>
                <Link href="/student/practice-centre" class="ksw__text-link"
                    >Past question bank
                    <ArrowRight :size="15" aria-hidden="true"
                /></Link>
            </div>
            <div class="kqa-progress__grid">
                <article>
                    <span>Completed quizzes</span
                    ><strong>{{ progress.completed_quizzes }}</strong
                    ><small>Finished and server-recorded</small>
                </article>
                <article>
                    <span>Subjects practised</span
                    ><strong>{{ progress.subjects_practised }}</strong
                    ><small>Across your current subjects</small>
                </article>
                <article>
                    <span>Topics practised</span
                    ><strong>{{ progress.topics_practised }}</strong
                    ><small>Distinct topics completed</small>
                </article>
                <article>
                    <span>Average score</span
                    ><strong>{{ Math.round(progress.average_score) }}%</strong
                    ><small>From recorded quiz attempts</small>
                </article>
            </div>
            <div
                v-if="progress.trend.length"
                class="kqa-trend"
                aria-label="Recent quiz scores"
            >
                <span
                    v-for="(score, index) in progress.trend"
                    :key="`${score}-${index}`"
                    :style="{ height: `${Math.max(12, score)}%` }"
                    :title="`${Math.round(score)} percent`"
                ></span>
            </div>
            <p v-else class="kqa-muted">
                Complete your first quiz to begin a real progress record.
            </p>
        </section>

        <section class="kqa-builder" aria-labelledby="builder-title">
            <div class="kqa-builder__intro">
                <p class="ksw__eyebrow">START A QUIZ</p>
                <h2 id="builder-title">Pick your challenge</h2>
                <p>
                    Three focused modes are ready. Future modes remain visible
                    as planned extensions, never as pretend functionality.
                </p>
            </div>
            <div class="kqa-modes" role="list" aria-label="Quiz modes">
                <button
                    v-for="mode in modes"
                    :key="mode.key"
                    type="button"
                    class="kqa-mode"
                    :class="{
                        active: selectedMode.key === mode.key,
                        disabled: mode.coming_soon,
                    }"
                    :disabled="mode.coming_soon"
                    @click="chooseMode(mode)"
                >
                    <component
                        :is="modeIcon(mode.key)"
                        :size="22"
                        aria-hidden="true"
                    /><span
                        ><strong>{{ mode.label }}</strong
                        ><small>{{ mode.description }}</small></span
                    ><LockKeyhole
                        v-if="mode.coming_soon"
                        :size="16"
                        aria-label="Coming soon"
                    />
                </button>
            </div>
            <form class="kqa-form" @submit.prevent="start">
                <label class="kpc-field"
                    ><span>Subject</span
                    ><select v-model="form.subject_id" required>
                        <option value="" disabled>Select a subject</option>
                        <option
                            v-for="subject in subjects"
                            :key="subject.id"
                            :value="subject.id"
                            :disabled="subject.question_count < 3"
                        >
                            {{ subject.name }} ·
                            {{ subject.question_count }} available
                        </option>
                    </select></label
                >
                <label
                    v-if="selectedMode.key === 'quiz_topic'"
                    class="kpc-field"
                    ><span>Topic</span
                    ><select v-model="form.topic" required>
                        <option value="" disabled>Select a topic</option>
                        <option
                            v-for="topic in availableTopics"
                            :key="`${topic.subject_id}-${topic.topic}`"
                            :value="topic.topic"
                        >
                            {{ topic.topic }}
                        </option>
                    </select></label
                >
                <label class="kpc-field"
                    ><span>Questions</span
                    ><select v-model.number="form.question_count">
                        <option :value="5">5 questions</option>
                        <option :value="10">10 questions</option>
                        <option :value="15">15 questions</option>
                    </select></label
                >
                <label
                    v-if="selectedMode.key === 'quiz_timed'"
                    class="kpc-field"
                    ><span>Time limit</span
                    ><select v-model.number="form.duration_seconds">
                        <option :value="300">5 minutes</option>
                        <option :value="600">10 minutes</option>
                        <option :value="900">15 minutes</option>
                    </select></label
                >
                <div class="kqa-form__actions">
                    <p v-if="activeMode">
                        <Clock3 :size="16" aria-hidden="true" />
                        {{ activeMode.label }} · server-recorded attempt
                    </p>
                    <button
                        class="ksw__button ksw__button--royal"
                        type="submit"
                        :disabled="form.processing || !subjects.length"
                    >
                        Begin quiz <ArrowRight :size="16" aria-hidden="true" />
                    </button>
                </div>
                <p
                    v-if="Object.keys(form.errors).length"
                    class="kpc-error"
                    role="alert"
                >
                    {{ Object.values(form.errors)[0] }}
                </p>
            </form>
        </section>

        <section class="kqa-history" aria-labelledby="quiz-history-title">
            <header class="ksw__section-heading">
                <div>
                    <p class="ksw__eyebrow">
                        <History :size="15" aria-hidden="true" /> PRIVATE RECORD
                    </p>
                    <h2 id="quiz-history-title">Quiz history</h2>
                </div>
            </header>
            <div v-if="history.data.length" class="kqa-history__list">
                <Link
                    v-for="item in history.data"
                    :key="item.id"
                    :href="`/student/quiz-academy/sessions/${item.id}`"
                    class="kqa-history__row"
                    ><span
                        ><strong>{{ item.mode_label }}</strong
                        ><small
                            >{{ item.subject
                            }}<template v-if="item.topic">
                                · {{ item.topic }}</template
                            >
                            ·
                            {{
                                item.submitted_at
                                    ? new Date(
                                          item.submitted_at,
                                      ).toLocaleDateString()
                                    : ''
                            }}</small
                        ></span
                    ><span :class="{ 'is-expired': item.status === 'expired' }"
                        ><CheckCircle2 :size="17" aria-hidden="true" />
                        {{ Math.round(item.score_percent) }}%</span
                    ><ArrowRight :size="17" aria-hidden="true"
                /></Link>
            </div>
            <div v-else class="ksw__empty">
                <History :size="28" aria-hidden="true" />
                <h3>Your quiz record starts here</h3>
                <p>
                    Complete a Quick Practice, Topic Challenge or Timed
                    Challenge to build a private history.
                </p>
            </div>
            <nav
                v-if="history.links.length > 3"
                class="kpc-pagination"
                aria-label="Quiz history pages"
            >
                <Link
                    v-for="link in history.links"
                    :key="link.label"
                    :href="link.url ?? '#'"
                    :class="{ active: link.active, disabled: !link.url }"
                    >{{ pageLabel(link.label) }}</Link
                >
            </nav>
        </section>
    </StudentPortalLayout>
</template>
