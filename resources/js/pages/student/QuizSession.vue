<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    CheckCircle2,
    CircleHelp,
    Flag,
    Send,
    Timer,
    XCircle,
} from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
} from '../../types/student-workspace';
import '../../../css/keystone-practice-centre.css';

defineOptions({ layout: [] });
type Option = { option_key: string; content: string };
type Question = {
    id: number;
    sequence: number;
    prompt: string;
    options: Option[];
    selected_option_key: string | null;
    marked_for_review: boolean;
    correct_option_key?: string;
    explanation?: string | null;
    is_correct?: boolean | null;
};
type Session = {
    id: number;
    mode: string;
    status: string;
    subject: string;
    grade: string;
    topic: string | null;
    question_count: number;
    duration_seconds: number | null;
    answered_count: number;
    correct_count: number;
    score_percent: number | null;
    started_at: string;
    deadline_at: string | null;
    submitted_at: string | null;
    questions: Question[];
};
const props = defineProps<{
    student: StudentIdentity;
    academic_context: AcademicContext;
    session: Session;
    status?: string | null;
}>();
const current = ref(0);
const remaining = ref(0);
const autoSubmitted = ref(false);
let timer: number | undefined;
const sessionSubmitted = computed(
    () =>
        props.session.status === 'submitted' ||
        props.session.status === 'expired',
);
const question = computed(() => props.session.questions[current.value]);
const modeLabel = computed(() =>
    props.session.mode === 'quiz_timed'
        ? 'Timed Challenge'
        : props.session.mode === 'quiz_topic'
          ? 'Topic Challenge'
          : 'Quick Practice',
);

function updateRemaining(): void {
    if (!props.session.deadline_at || sessionSubmitted.value) return;
    remaining.value = Math.max(
        0,
        Math.ceil(
            (new Date(props.session.deadline_at).getTime() - Date.now()) / 1000,
        ),
    );
    if (remaining.value === 0 && !autoSubmitted.value) {
        autoSubmitted.value = true;
        router.post(
            `/student/quiz-academy/sessions/${props.session.id}/submit`,
        );
    }
}
function save(optionKey: string): void {
    if (!question.value || sessionSubmitted.value) return;
    router.post(
        `/student/quiz-academy/sessions/${props.session.id}/questions/${question.value.id}/answer`,
        { option_key: optionKey },
        { preserveScroll: true, preserveState: true },
    );
    question.value.selected_option_key = optionKey;
}
function toggleReview(): void {
    if (!question.value || sessionSubmitted.value) return;
    question.value.marked_for_review = !question.value.marked_for_review;
    router.post(
        `/student/quiz-academy/sessions/${props.session.id}/questions/${question.value.id}/review`,
        { marked: question.value.marked_for_review },
        { preserveScroll: true, preserveState: true },
    );
}
function submit(): void {
    if (
        !sessionSubmitted.value &&
        window.confirm(
            'Submit this quiz? You will not be able to change your answers afterwards.',
        )
    )
        router.post(
            `/student/quiz-academy/sessions/${props.session.id}/submit`,
        );
}
function formatTime(seconds: number): string {
    return `${Math.floor(seconds / 60)
        .toString()
        .padStart(2, '0')}:${(seconds % 60).toString().padStart(2, '0')}`;
}
onMounted(() => {
    updateRemaining();
    timer = window.setInterval(updateRemaining, 1000);
});
onUnmounted(() => {
    if (timer) window.clearInterval(timer);
});
</script>

<template>
    <Head :title="`${modeLabel} | Quiz Academy`" />
    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="learning-hub"
        page-kicker="KEYSTONE LEARNING HUB / QUIZ ACADEMY"
        :page-title="modeLabel"
    >
        <section class="kpc-session-head">
            <div>
                <p class="ksw__eyebrow">
                    {{ modeLabel }} · {{ session.subject }}
                </p>
                <h1>{{ session.topic || 'Stay curious. Keep moving.' }}</h1>
                <p>
                    {{
                        sessionSubmitted
                            ? 'Your server-recorded result and worked explanations are ready.'
                            : 'Your answers are saved as you move. Correct answers remain hidden until you finalize.'
                    }}
                </p>
            </div>
            <div
                v-if="session.deadline_at && !sessionSubmitted"
                class="kqa-timer"
                :class="{ urgent: remaining <= 60 }"
                role="timer"
                :aria-label="`Time remaining ${formatTime(remaining)}`"
            >
                <Timer :size="20" aria-hidden="true" /><strong>{{
                    formatTime(remaining)
                }}</strong
                ><small>server deadline</small>
            </div>
            <div v-else-if="sessionSubmitted" class="kqa-result-badge">
                <strong>{{ Math.round(session.score_percent ?? 0) }}%</strong
                ><small>{{
                    session.status === 'expired'
                        ? 'Finalized at deadline'
                        : 'Quiz result'
                }}</small>
            </div>
        </section>
        <div class="kqa-session-layout">
            <aside
                class="kpc-question-nav"
                aria-label="Quiz question navigation"
            >
                <div class="kqa-nav-summary">
                    <strong
                        >{{ session.answered_count }}/{{
                            session.question_count
                        }}</strong
                    ><span>answered</span>
                </div>
                <button
                    v-for="item in session.questions"
                    :key="item.id"
                    type="button"
                    :class="{
                        active: item.sequence === question?.sequence,
                        answered: item.selected_option_key,
                        review: item.marked_for_review,
                    }"
                    :aria-label="`Question ${item.sequence}${item.marked_for_review ? ', marked for review' : ''}`"
                    @click="current = item.sequence - 1"
                >
                    <span>{{ item.sequence }}</span
                    ><Flag
                        v-if="item.marked_for_review"
                        :size="13"
                        aria-hidden="true"
                    /></button
                ><Link href="/student/quiz-academy" class="ksw__text-link"
                    ><ArrowLeft :size="15" aria-hidden="true" /> Exit to
                    academy</Link
                >
            </aside>
            <section
                v-if="question"
                class="kpc-question-stage"
                aria-live="polite"
            >
                <div class="kpc-question-stage__top">
                    <span
                        >QUESTION {{ question.sequence }} OF
                        {{ session.question_count }}</span
                    ><span
                        v-if="sessionSubmitted"
                        :class="
                            question.is_correct
                                ? 'kpc-correct'
                                : 'kpc-incorrect'
                        "
                        >{{
                            question.is_correct ? 'Correct' : 'Review this one'
                        }}</span
                    ><span
                        v-else-if="question.marked_for_review"
                        class="kqa-review-label"
                        ><Flag :size="14" aria-hidden="true" /> Marked for
                        review</span
                    >
                </div>
                <h2>{{ question.prompt }}</h2>
                <div
                    class="kpc-options"
                    role="radiogroup"
                    :aria-label="`Answers for question ${question.sequence}`"
                >
                    <label
                        v-for="option in question.options"
                        :key="option.option_key"
                        class="kpc-option"
                        :class="{
                            selected:
                                question.selected_option_key ===
                                option.option_key,
                            correct:
                                sessionSubmitted &&
                                question.correct_option_key ===
                                    option.option_key,
                            incorrect:
                                sessionSubmitted &&
                                question.selected_option_key ===
                                    option.option_key &&
                                !question.is_correct,
                        }"
                        ><input
                            type="radio"
                            :name="`question-${question.id}`"
                            :value="option.option_key"
                            :checked="
                                question.selected_option_key ===
                                option.option_key
                            "
                            :disabled="sessionSubmitted"
                            @change="save(option.option_key)"
                        /><span class="kpc-option__key">{{
                            option.option_key
                        }}</span
                        ><span>{{ option.content }}</span></label
                    >
                </div>
                <div v-if="sessionSubmitted" class="kpc-explanation">
                    <CheckCircle2
                        v-if="question.is_correct"
                        :size="19"
                        aria-hidden="true"
                    /><XCircle v-else :size="19" aria-hidden="true" />
                    <div>
                        <strong>{{
                            question.is_correct
                                ? 'Good reasoning'
                                : 'Worked explanation'
                        }}</strong>
                        <p>
                            {{
                                question.explanation ||
                                'No explanation was provided for this question.'
                            }}
                        </p>
                    </div>
                </div>
                <div class="kqa-session-actions">
                    <button
                        class="ksw__button ksw__button--outline"
                        type="button"
                        :disabled="sessionSubmitted"
                        @click="toggleReview"
                    >
                        <Flag :size="16" aria-hidden="true" />
                        {{
                            question.marked_for_review
                                ? 'Remove review mark'
                                : 'Mark for review'
                        }}</button
                    ><span class="kqa-session-actions__spacer"></span
                    ><button
                        class="ksw__button ksw__button--outline"
                        type="button"
                        :disabled="current === 0"
                        @click="current--"
                    >
                        <ArrowLeft :size="16" aria-hidden="true" />
                        Previous</button
                    ><button
                        v-if="current < session.questions.length - 1"
                        class="ksw__button ksw__button--royal"
                        type="button"
                        @click="current++"
                    >
                        Next
                        <ArrowRight :size="16" aria-hidden="true" /></button
                    ><button
                        v-else-if="!sessionSubmitted"
                        class="ksw__button ksw__button--gold"
                        type="button"
                        @click="submit"
                    >
                        <Send :size="16" aria-hidden="true" /> Submit quiz</button
                    ><Link
                        v-else
                        href="/student/quiz-academy"
                        class="ksw__button ksw__button--royal"
                        >New quiz <ArrowRight :size="16" aria-hidden="true"
                    /></Link>
                </div>
            </section>
        </div>
    </StudentPortalLayout>
</template>
