<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Download,
    Paperclip,
    Send,
    ShieldCheck,
    Trash2,
} from '@lucide/vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
} from '../../types/student-workspace';
import type {
    StoredFile,
    SubmissionStatus,
} from '../../types/assignment-workspace';
import '../../../css/keystone-assignments.css';

defineOptions({ layout: [] });
const props = defineProps<{
    status: string | null;
    student: StudentIdentity;
    academic_context: AcademicContext;
    assignment: {
        id: number;
        title: string;
        subject: string;
        grade: string;
        session: string;
        term: string;
        due_at: string;
        published_at: string | null;
        status: SubmissionStatus;
        instructions: string;
        maximum_marks: number;
        teacher: string;
        can_edit: boolean;
        materials: StoredFile[];
    };
    submission: {
        id: number;
        status: SubmissionStatus;
        typed_response: string | null;
        submitted_at: string | null;
        attachments: StoredFile[];
        feedback: string | null;
        awarded_marks: number | null;
        feedback_released_at: string | null;
    } | null;
}>();
const draft = useForm({
    typed_response: props.submission?.typed_response ?? '',
});
const upload = useForm<{ attachment: File | null }>({ attachment: null });
const save = (): void =>
    draft.put(`/student/assignments/${props.assignment.id}/draft`, {
        preserveScroll: true,
    });
const attach = (): void =>
    upload.post(`/student/assignments/${props.assignment.id}/attachments`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => upload.reset(),
    });
const remove = (id: number): void =>
    router.delete(
        `/student/assignments/${props.assignment.id}/attachments/${id}`,
        { preserveScroll: true },
    );
const submit = (): void =>
    router.post(
        `/student/assignments/${props.assignment.id}/submit`,
        {},
        { preserveScroll: true },
    );
const onFile = (event: Event): void => {
    upload.attachment = (event.target as HTMLInputElement).files?.[0] ?? null;
};
const formatDate = (value: string | null): string =>
    value
        ? new Intl.DateTimeFormat('en-NG', {
              dateStyle: 'medium',
              timeStyle: 'short',
              timeZone: 'Africa/Lagos',
          }).format(new Date(value))
        : 'Not available';
const label = (value: SubmissionStatus): string =>
    ({
        not_submitted: 'Not submitted',
        draft: 'Draft in progress',
        submitted: 'Submitted',
        under_review: 'Under review',
        reviewed: 'Reviewed',
        overdue: 'Overdue',
    })[value];
</script>

<template>
    <Head :title="`${assignment.title} | Keystone Assignments`" />
    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="assignments"
        page-kicker="ASSIGNMENT"
        page-title="Assignment detail and submission"
    >
        <div class="ksa ksa--student">
            <div v-if="status" class="ksa__notice" role="status">
                <ShieldCheck :size="19" aria-hidden="true" />{{ status }}
            </div>
            <Link href="/student/assignments" class="ksa__back"
                ><ArrowLeft :size="16" aria-hidden="true" />My assignments</Link
            >
            <header class="ksa__detail-head">
                <div>
                    <span
                        class="ksa__submission-state"
                        :data-state="submission?.status ?? assignment.status"
                        >{{
                            label(submission?.status ?? assignment.status)
                        }}</span
                    >
                    <p class="ksa__eyebrow">
                        {{ assignment.subject }} · {{ assignment.grade }}
                    </p>
                    <h1>{{ assignment.title }}</h1>
                    <p>
                        {{ assignment.term }} · {{ assignment.session }} ·
                        {{ assignment.teacher }}
                    </p>
                </div>
                <div class="ksa__deadline">
                    <span>DEADLINE · AFRICA/LAGOS</span
                    ><strong>{{ formatDate(assignment.due_at) }}</strong
                    ><small>{{ assignment.maximum_marks }} maximum marks</small>
                </div>
            </header>
            <div class="ksa__detail-grid">
                <section class="ksa__panel">
                    <div class="ksa__section-head">
                        <div>
                            <p class="ksa__eyebrow">THE BRIEF</p>
                            <h2>Instructions</h2>
                        </div>
                    </div>
                    <div class="ksa__response">
                        {{ assignment.instructions }}
                    </div>
                    <div v-if="assignment.materials.length">
                        <h3 class="ksa__subheading">Learning materials</h3>
                        <ul class="ksa__files">
                            <li
                                v-for="file in assignment.materials"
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
                    </div>
                </section>
                <section class="ksa__panel">
                    <div class="ksa__section-head">
                        <div>
                            <p class="ksa__eyebrow">YOUR WORK</p>
                            <h2>
                                {{
                                    assignment.can_edit
                                        ? 'Private submission draft'
                                        : 'Submitted response'
                                }}
                            </h2>
                        </div>
                        <Paperclip :size="24" aria-hidden="true" />
                    </div>
                    <form class="ksa__form" @submit.prevent="save">
                        <label
                            ><span>Typed response</span
                            ><textarea
                                v-model.trim="draft.typed_response"
                                rows="11"
                                maxlength="20000"
                                :disabled="!assignment.can_edit"
                                placeholder="Write your response here, or attach a permitted file."
                            ></textarea
                            ><small
                                v-if="draft.errors.typed_response"
                                class="ksa__error"
                                >{{ draft.errors.typed_response }}</small
                            ></label
                        ><button
                            v-if="assignment.can_edit"
                            class="ksa__button ksa__button--secondary"
                            type="submit"
                            :disabled="draft.processing"
                        >
                            {{
                                draft.processing
                                    ? 'Saving…'
                                    : 'Save private draft'
                            }}
                        </button>
                    </form>
                    <ul
                        v-if="submission?.attachments.length"
                        class="ksa__files"
                    >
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
                                ><Download :size="17" aria-hidden="true" /></a
                            ><button
                                v-if="assignment.can_edit"
                                type="button"
                                :aria-label="`Remove ${file.name}`"
                                @click="remove(file.id)"
                            >
                                <Trash2 :size="17" aria-hidden="true" />
                            </button>
                        </li>
                    </ul>
                    <form
                        v-if="assignment.can_edit"
                        class="ksa__upload"
                        @submit.prevent="attach"
                    >
                        <label
                            ><span
                                >Attach PDF, Word document or image · maximum 10
                                MB</span
                            ><input
                                required
                                type="file"
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                @change="onFile" /></label
                        ><small
                            v-if="upload.errors.attachment"
                            class="ksa__error"
                            >{{ upload.errors.attachment }}</small
                        ><button
                            class="ksa__button ksa__button--secondary"
                            type="submit"
                            :disabled="upload.processing"
                        >
                            {{
                                upload.processing ? 'Uploading…' : 'Attach file'
                            }}
                        </button>
                    </form>
                    <div v-if="assignment.can_edit" class="ksa__submit-zone">
                        <p>
                            <strong>Ready to submit?</strong> Submitted work
                            cannot be edited or replaced.
                        </p>
                        <button
                            class="ksa__button ksa__button--primary"
                            type="button"
                            @click="submit"
                        >
                            <Send :size="17" aria-hidden="true" />Submit
                            assignment
                        </button>
                    </div>
                    <p v-else-if="submission?.submitted_at" class="ksa__lock">
                        <ShieldCheck :size="17" aria-hidden="true" />Server
                        received your work
                        {{ formatDate(submission.submitted_at) }}.
                    </p>
                </section>
            </div>
            <section
                v-if="submission?.feedback_released_at"
                class="ksa__feedback"
                aria-labelledby="feedback-title"
            >
                <div>
                    <p class="ksa__eyebrow">RELEASED TEACHER FEEDBACK</p>
                    <h2 id="feedback-title">Review complete</h2>
                    <p>
                        {{
                            submission.feedback ||
                            'Your teacher released marks without written feedback.'
                        }}
                    </p>
                </div>
                <div v-if="submission.awarded_marks !== null" class="ksa__mark">
                    <strong>{{ submission.awarded_marks }}</strong
                    ><span>of {{ assignment.maximum_marks }}</span>
                </div>
            </section>
        </div>
    </StudentPortalLayout>
</template>
