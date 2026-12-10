<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    CheckCircle2,
    CircleHelp,
    Send,
    Sparkles,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
} from '../../types/student-workspace';
import '../../../css/keystone-practice-centre.css';

defineOptions({ layout: [] });
type Option = { option_key: string; content: string };
type SessionQuestion = {
    id: number;
    sequence: number;
    prompt: string;
    options: Option[];
    selected_option_key: string | null;
    correct_option_key?: string;
    explanation?: string | null;
    is_correct?: boolean | null;
};
type Session = {
    id: number;
    status: string;
    subject: string;
    grade: string;
    topic: string | null;
    collection_name: string | null;
    question_count: number;
    answered_count: number;
    correct_count: number;
    score_percent: number | null;
    started_at: string;
    submitted_at: string | null;
    questions: SessionQuestion[];
};
const props = defineProps<{
    student: StudentIdentity;
    academic_context: AcademicContext;
    session: Session;
    status?: string | null;
}>();
const current = ref(0);
const sessionSubmitted = computed(() => props.session.status === 'submitted');
const question = computed(() => props.session.questions[current.value]);
function save(optionKey: string): void {
    if (!question.value || sessionSubmitted.value) return;
    router.post(
        `/student/practice-centre/sessions/${props.session.id}/questions/${question.value.id}/answer`,
        { option_key: optionKey },
        { preserveScroll: true, preserveState: true },
    );
}
function submit(): void {
    if (sessionSubmitted.value) return;
    router.post(`/student/practice-centre/sessions/${props.session.id}/submit`);
}
</script>

<template>
    <Head :title="`${session.subject} Practice | Keystone British Schools`" />
    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="learning-hub"
        page-kicker="PRACTICE CENTRE / SESSION"
        :page-title="session.subject"
    >
        <section class="kpc-session-head" aria-labelledby="session-title">
            <div>
                <Link href="/student/practice-centre" class="ksw__text-link"
                    ><ArrowLeft :size="15" aria-hidden="true" /> Practice
                    Centre</Link
                >
                <p class="ksw__eyebrow">
                    <Sparkles :size="15" aria-hidden="true" />
                    {{ session.grade }} ·
                    {{ session.topic ?? 'Focused practice' }}
                </p>
                <h1 id="session-title">
                    {{
                        sessionSubmitted
                            ? 'Review your practice'
                            : 'Work through the questions'
                    }}
                </h1>
                <p>
                    {{
                        sessionSubmitted
                            ? 'Your answers are saved below with the correct answer and explanation.'
                            : 'Choose an answer, move at your own pace and submit when you are ready.'
                    }}
                </p>
            </div>
            <div
                class="kpc-session-score"
                :class="{ 'is-complete': sessionSubmitted }"
            >
                <strong v-if="sessionSubmitted"
                    >{{ Math.round(session.score_percent ?? 0) }}%</strong
                ><strong v-else
                    >{{ session.answered_count }}/{{
                        session.question_count
                    }}</strong
                ><span>{{
                    sessionSubmitted
                        ? `${session.correct_count} correct`
                        : 'answered'
                }}</span>
            </div>
        </section>
        <div class="kpc-session-layout">
            <aside
                class="kpc-question-nav"
                aria-label="Practice question navigation"
            >
                <p class="ksw__eyebrow">QUESTIONS</p>
                <button
                    v-for="(item, index) in session.questions"
                    :key="item.id"
                    type="button"
                    :class="{
                        active: current === index,
                        answered: item.selected_option_key,
                    }"
                    :aria-label="`Open question ${item.sequence}`"
                    @click="current = index"
                >
                    <span>{{ String(item.sequence).padStart(2, '0') }}</span
                    ><CheckCircle2
                        v-if="item.selected_option_key"
                        :size="15"
                        aria-hidden="true"
                    />
                </button>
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
                    <CircleHelp :size="19" aria-hidden="true" />
                    <div>
                        <strong>Worked explanation</strong>
                        <p>
                            {{
                                question.explanation ||
                                'No explanation was provided for this question.'
                            }}
                        </p>
                    </div>
                </div>
                <div class="kpc-question-actions">
                    <button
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
                        <Send :size="16" aria-hidden="true" /> Submit practice</button
                    ><Link
                        v-else
                        href="/student/practice-centre"
                        class="ksw__button ksw__button--royal"
                        >Practise again
                        <ArrowRight :size="16" aria-hidden="true"
                    /></Link>
                </div>
            </section>
        </div>
    </StudentPortalLayout>
</template>
