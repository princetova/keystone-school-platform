<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Download, Send, ShieldCheck } from '@lucide/vue';
import TeacherPortalLayout from '../../../layouts/teacher/TeacherPortalLayout.vue';
import type { StoredFile } from '../../../types/assignment-workspace';
import '../../../../css/keystone-assignments.css';

defineOptions({ layout: [] });
const props = defineProps<{
    status: string | null;
    teacher: { first_name: string; full_name: string; email: string };
    assignment: {
        id: number;
        title: string;
        subject: string;
        maximum_marks: number;
    };
    submission: {
        id: number;
        student_name: string;
        registration_number: string;
        status: string;
        typed_response: string | null;
        submitted_at: string | null;
        feedback: string | null;
        awarded_marks: number | null;
        feedback_released_at: string | null;
        attachments: StoredFile[];
    };
}>();
const form = useForm({
    feedback: props.submission.feedback ?? '',
    awarded_marks: props.submission.awarded_marks,
});
const save = (): void =>
    form.put(
        `/teacher/assignments/${props.assignment.id}/submissions/${props.submission.id}/review`,
        { preserveScroll: true },
    );
const release = (): void =>
    router.post(
        `/teacher/assignments/${props.assignment.id}/submissions/${props.submission.id}/release`,
        {},
        { preserveScroll: true },
    );
const formatDate = (value: string | null): string =>
    value
        ? new Intl.DateTimeFormat('en-NG', {
              dateStyle: 'medium',
              timeStyle: 'short',
              timeZone: 'Africa/Lagos',
          }).format(new Date(value))
        : 'Not submitted';
</script>

<template>
    <Head :title="`Review ${submission.student_name} | Keystone Assignments`" />
    <TeacherPortalLayout
        :teacher="teacher"
        active="assignments"
        page-title="Assignments / Review student work"
    >
        <div class="ksa">
            <div v-if="status" class="ksa__notice" role="status">
                <ShieldCheck :size="19" aria-hidden="true" />{{ status }}
            </div>
            <Link
                :href="`/teacher/assignments/${assignment.id}`"
                class="ksa__back"
                ><ArrowLeft :size="16" aria-hidden="true" />{{
                    assignment.title
                }}</Link
            >
            <header class="ksa__detail-head">
                <div>
                    <span
                        class="ksa__submission-state"
                        :data-state="submission.status"
                        >{{ submission.status.replace('_', ' ') }}</span
                    >
                    <p class="ksa__eyebrow">{{ assignment.subject }}</p>
                    <h1>{{ submission.student_name }}</h1>
                    <p>
                        {{ submission.registration_number }} · received
                        {{ formatDate(submission.submitted_at) }}
                    </p>
                </div>
                <div class="ksa__hero-stat">
                    <strong>{{ assignment.maximum_marks }}</strong
                    ><span>maximum marks</span>
                </div>
            </header>
            <div class="ksa__review-grid">
                <section class="ksa__panel">
                    <div class="ksa__section-head">
                        <div>
                            <p class="ksa__eyebrow">STUDENT RESPONSE</p>
                            <h2>Submitted work</h2>
                        </div>
                    </div>
                    <div class="ksa__response">
                        {{
                            submission.typed_response ||
                            'No typed response was provided.'
                        }}
                    </div>
                    <ul v-if="submission.attachments.length" class="ksa__files">
                        <li
                            v-for="file in submission.attachments"
                            :key="file.id"
                        >
                            <div>
                                <strong>{{ file.name }}</strong
                                ><small
                                    >{{
                                        Math.ceil(file.size_bytes / 1024)
                                    }}
                                    KB</small
                                >
                            </div>
                            <a
                                :href="file.download_url"
                                :aria-label="`Download ${file.name}`"
                                ><Download :size="17" aria-hidden="true"
                            /></a>
                        </li>
                    </ul>
                </section>
                <section class="ksa__panel">
                    <div class="ksa__section-head">
                        <div>
                            <p class="ksa__eyebrow">TEACHER REVIEW</p>
                            <h2>
                                {{
                                    submission.feedback_released_at
                                        ? 'Released feedback'
                                        : 'Private draft feedback'
                                }}
                            </h2>
                        </div>
                    </div>
                    <form class="ksa__form" @submit.prevent="save">
                        <label
                            ><span>Written feedback</span
                            ><textarea
                                v-model.trim="form.feedback"
                                rows="9"
                                maxlength="10000"
                                :disabled="!!submission.feedback_released_at"
                            ></textarea
                            ><small
                                v-if="form.errors.feedback"
                                class="ksa__error"
                                >{{ form.errors.feedback }}</small
                            ></label
                        ><label
                            ><span
                                >Awarded marks · maximum
                                {{ assignment.maximum_marks }}</span
                            ><input
                                v-model="form.awarded_marks"
                                type="number"
                                min="0"
                                :max="assignment.maximum_marks"
                                step="0.01"
                                :disabled="!!submission.feedback_released_at"
                            /><small
                                v-if="form.errors.awarded_marks"
                                class="ksa__error"
                                >{{ form.errors.awarded_marks }}</small
                            ></label
                        >
                        <div
                            v-if="!submission.feedback_released_at"
                            class="ksa__actions"
                        >
                            <button
                                class="ksa__button ksa__button--secondary"
                                type="submit"
                                :disabled="form.processing"
                            >
                                {{
                                    form.processing
                                        ? 'Saving…'
                                        : 'Save private review'
                                }}</button
                            ><button
                                class="ksa__button ksa__button--primary"
                                type="button"
                                @click="release"
                            >
                                <Send :size="17" aria-hidden="true" />Release to
                                student
                            </button>
                        </div>
                        <p v-else class="ksa__lock">
                            <ShieldCheck
                                :size="17"
                                aria-hidden="true"
                            />Released
                            {{ formatDate(submission.feedback_released_at) }}.
                            The review is now locked.
                        </p>
                    </form>
                </section>
            </div>
        </div>
    </TeacherPortalLayout>
</template>
