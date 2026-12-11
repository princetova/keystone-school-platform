<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    CheckCircle2,
    Clock3,
    FileWarning,
    LockKeyhole,
} from '@lucide/vue';
import TeacherPortalLayout from '../../../layouts/teacher/TeacherPortalLayout.vue';
import '../../../../css/keystone-examination-scripts.css';

defineOptions({ layout: [] });

defineProps<{
    teacher: { first_name: string; full_name: string; email: string };
    script: {
        id: number;
        title: string;
        type: string | null;
        submitted_at: string | null;
        submission_reason: string | null;
        student: { name: string; registration_number: string | null };
        offering: { session: string; grade: string; subject: string };
        marking: {
            status: string;
            objective_total: string | null;
            objective_question_count: number;
            marked_question_count: number;
            error_code: string | null;
        };
        questions: Array<{
            index: number;
            number_label: string;
            question_type: string;
            prompt: string;
            maximum_marks: string | number | null;
            objective_option_key: string | null;
            theory_text: string | null;
            handwriting_strokes: unknown[];
            awarded_marks: string | null;
            marking_outcome: string | null;
        }>;
        problem_reports: Array<{
            question_index: number;
            category: string;
            explanation: string | null;
        }>;
    };
}>();

function date(value: string | null): string {
    return value
        ? new Date(value).toLocaleString('en-NG', {
              dateStyle: 'medium',
              timeStyle: 'short',
          })
        : '—';
}
</script>

<template>
    <Head :title="`${script.student.name} Script | Keystone British Schools`" />
    <TeacherPortalLayout
        :teacher="teacher"
        active="examinations"
        page-title="Script review"
    >
        <div class="kescripts">
            <div class="kescripts__backline">
                <Link href="/teacher/examinations/scripts"
                    ><ArrowLeft :size="16" aria-hidden="true" /> Back to
                    submitted scripts</Link
                >
            </div>
            <section class="kescripts__hero kescripts__hero--script">
                <div>
                    <p class="kescripts__eyebrow">
                        SERVER-CONFIRMED SUBMISSION
                    </p>
                    <h1>
                        {{ script.student.name }}<em>{{ script.title }}</em>
                    </h1>
                    <p>
                        {{ script.offering.subject }} ·
                        {{ script.offering.grade }} ·
                        {{ script.offering.session }}
                    </p>
                </div>
                <div class="kescripts__student-id">
                    <span>REGISTRATION NUMBER</span>
                    <strong>{{ script.student.registration_number }}</strong>
                    <small>Submitted {{ date(script.submitted_at) }}</small>
                </div>
            </section>

            <section class="kescripts__stats" aria-label="Marking status">
                <article>
                    <CheckCircle2 :size="19" aria-hidden="true" /><span
                        >Objective status</span
                    ><strong>{{
                        script.marking.status.replaceAll('_', ' ')
                    }}</strong>
                </article>
                <article>
                    <span>Objective total</span
                    ><strong>{{
                        script.marking.objective_total ?? 'Pending'
                    }}</strong
                    ><small
                        >{{
                            script.marking.objective_question_count
                        }}
                        questions</small
                    >
                </article>
                <article>
                    <Clock3 :size="19" aria-hidden="true" /><span
                        >Theory workflow</span
                    ><strong>Awaiting marking</strong><small>Phase 03B.8</small>
                </article>
            </section>

            <section
                v-if="script.marking.status === 'failed'"
                class="kescripts__warning"
                role="alert"
            >
                <FileWarning :size="20" aria-hidden="true" />
                <p>
                    Automatic objective marking needs authorized review. No
                    score has been released to the student.
                </p>
            </section>

            <section class="kescripts__answers" aria-labelledby="answers-title">
                <div class="kescripts__panel-head">
                    <div>
                        <p class="kescripts__eyebrow">
                            IMMUTABLE RESPONSE RECORD
                        </p>
                        <h2 id="answers-title">Submitted answers</h2>
                    </div>
                    <span class="kescripts__confidential"
                        ><LockKeyhole :size="15" aria-hidden="true" /> Private
                        staff view</span
                    >
                </div>
                <article
                    v-for="question in script.questions"
                    :key="question.index"
                    class="kescripts__answer"
                >
                    <header>
                        <span>Question {{ question.number_label }}</span
                        ><strong>{{
                            question.question_type === 'objective'
                                ? `${question.awarded_marks ?? '0.00'} / ${question.maximum_marks}`
                                : 'Theory response'
                        }}</strong>
                    </header>
                    <h3>{{ question.prompt }}</h3>
                    <p
                        v-if="question.question_type === 'objective'"
                        class="kescripts__response"
                    >
                        <span>Selected option</span
                        ><strong>{{
                            question.objective_option_key ?? 'Unanswered'
                        }}</strong>
                    </p>
                    <div v-else class="kescripts__theory">
                        <p v-if="question.theory_text">
                            {{ question.theory_text }}
                        </p>
                        <p v-else-if="question.handwriting_strokes.length">
                            Handwritten response captured and preserved for
                            authorized marking.
                        </p>
                        <p v-else class="is-muted">
                            No theory response submitted.
                        </p>
                    </div>
                </article>
            </section>

            <section
                v-if="script.problem_reports.length"
                class="kescripts__reports"
                aria-labelledby="reports-title"
            >
                <div class="kescripts__panel-head">
                    <div>
                        <p class="kescripts__eyebrow">STUDENT REPORTS</p>
                        <h2 id="reports-title">Question problems</h2>
                    </div>
                </div>
                <ul>
                    <li
                        v-for="report in script.problem_reports"
                        :key="report.question_index"
                    >
                        <strong
                            >Question {{ report.question_index }} ·
                            {{ report.category.replaceAll('_', ' ') }}</strong
                        ><span>{{
                            report.explanation || 'No additional explanation.'
                        }}</span>
                    </li>
                </ul>
            </section>
        </div>
    </TeacherPortalLayout>
</template>
