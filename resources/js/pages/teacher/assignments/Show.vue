<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Download,
    FilePlus2,
    Send,
    ShieldCheck,
    Trash2,
    UsersRound,
} from '@lucide/vue';
import TeacherPortalLayout from '../../../layouts/teacher/TeacherPortalLayout.vue';
import type {
    AssignmentState,
    StoredFile,
} from '../../../types/assignment-workspace';
import '../../../../css/keystone-assignments.css';

defineOptions({ layout: [] });
interface SubmissionRow {
    id: number;
    student_name: string;
    registration_number: string;
    status: string;
    submitted_at: string | null;
    attachment_count: number;
    awarded_marks: number | null;
}
const props = defineProps<{
    status: string | null;
    teacher: { first_name: string; full_name: string; email: string };
    assignment: {
        id: number;
        title: string;
        state: AssignmentState;
        term: string;
        subject: string;
        grade: string;
        session: string;
        instructions: string;
        maximum_marks: number;
        due_at: string;
        due_at_input: string;
        published_at: string | null;
        eligible_count: number;
        submission_count: number;
        materials: StoredFile[];
        submissions: SubmissionRow[];
    };
}>();
const form = useForm({
    term: props.assignment.term,
    title: props.assignment.title,
    instructions: props.assignment.instructions,
    maximum_marks: props.assignment.maximum_marks,
    due_at: props.assignment.due_at_input,
});
const material = useForm<{ material: File | null }>({ material: null });
const save = (): void =>
    form.put(`/teacher/assignments/${props.assignment.id}`, {
        preserveScroll: true,
    });
const publish = (): void =>
    router.post(
        `/teacher/assignments/${props.assignment.id}/publish`,
        {},
        { preserveScroll: true },
    );
const upload = (): void =>
    material.post(`/teacher/assignments/${props.assignment.id}/materials`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => material.reset(),
    });
const remove = (id: number): void =>
    router.delete(
        `/teacher/assignments/${props.assignment.id}/materials/${id}`,
        { preserveScroll: true },
    );
const formatDate = (value: string | null): string =>
    value
        ? new Intl.DateTimeFormat('en-NG', {
              dateStyle: 'medium',
              timeStyle: 'short',
              timeZone: 'Africa/Lagos',
          }).format(new Date(value))
        : 'Not available';
</script>

<template>
    <Head :title="`${assignment.title} | Keystone Assignments`" />
    <TeacherPortalLayout
        :teacher="teacher"
        active="assignments"
        page-title="Assignments / Detail and submissions"
    >
        <div class="ksa">
            <div v-if="status" class="ksa__notice" role="status">
                <ShieldCheck :size="19" aria-hidden="true" />{{ status }}
            </div>
            <Link href="/teacher/assignments" class="ksa__back"
                ><ArrowLeft :size="16" aria-hidden="true" />Assignment
                register</Link
            >
            <header class="ksa__detail-head">
                <div>
                    <span class="ksa__state" :data-state="assignment.state">{{
                        assignment.state
                    }}</span>
                    <p class="ksa__eyebrow">
                        {{ assignment.subject }} · {{ assignment.grade }}
                    </p>
                    <h1>{{ assignment.title }}</h1>
                    <p>
                        {{ assignment.session }} · {{ assignment.term }} · due
                        {{ formatDate(assignment.due_at) }}
                    </p>
                </div>
                <div class="ksa__metrics">
                    <span
                        ><strong>{{ assignment.eligible_count }}</strong>
                        eligible</span
                    ><span
                        ><strong>{{ assignment.submission_count }}</strong>
                        received</span
                    >
                </div>
            </header>

            <div class="ksa__detail-grid">
                <section
                    class="ksa__panel"
                    aria-labelledby="assignment-content-title"
                >
                    <div class="ksa__section-head">
                        <div>
                            <p class="ksa__eyebrow">ASSIGNMENT BRIEF</p>
                            <h2 id="assignment-content-title">
                                {{
                                    assignment.state === 'draft'
                                        ? 'Edit private draft'
                                        : 'Published instructions'
                                }}
                            </h2>
                        </div>
                    </div>
                    <form
                        v-if="assignment.state === 'draft'"
                        class="ksa__form"
                        @submit.prevent="save"
                    >
                        <div class="ksa__fields">
                            <label
                                ><span>Term</span
                                ><input
                                    v-model.trim="form.term"
                                    required
                                    maxlength="80"
                                /><small
                                    v-if="form.errors.term"
                                    class="ksa__error"
                                    >{{ form.errors.term }}</small
                                ></label
                            ><label
                                ><span>Maximum marks</span
                                ><input
                                    v-model="form.maximum_marks"
                                    required
                                    type="number"
                                    min="0.01"
                                    max="10000"
                                    step="0.01"
                                /><small
                                    v-if="form.errors.maximum_marks"
                                    class="ksa__error"
                                    >{{ form.errors.maximum_marks }}</small
                                ></label
                            >
                        </div>
                        <label
                            ><span>Title</span
                            ><input
                                v-model.trim="form.title"
                                required
                                maxlength="180"
                            /><small
                                v-if="form.errors.title"
                                class="ksa__error"
                                >{{ form.errors.title }}</small
                            ></label
                        >
                        <label
                            ><span>Instructions</span
                            ><textarea
                                v-model.trim="form.instructions"
                                required
                                rows="9"
                                maxlength="20000"
                            ></textarea
                            ><small
                                v-if="form.errors.instructions"
                                class="ksa__error"
                                >{{ form.errors.instructions }}</small
                            ></label
                        >
                        <label
                            ><span>Deadline · Africa/Lagos</span
                            ><input
                                v-model="form.due_at"
                                required
                                type="datetime-local"
                            /><small
                                v-if="form.errors.due_at"
                                class="ksa__error"
                                >{{ form.errors.due_at }}</small
                            ></label
                        >
                        <div class="ksa__actions">
                            <button
                                class="ksa__button ksa__button--secondary"
                                type="submit"
                                :disabled="form.processing"
                            >
                                {{
                                    form.processing ? 'Saving…' : 'Save changes'
                                }}</button
                            ><button
                                class="ksa__button ksa__button--primary"
                                type="button"
                                @click="publish"
                            >
                                <Send :size="17" aria-hidden="true" />Publish to
                                eligible students
                            </button>
                        </div>
                    </form>
                    <div v-else class="ksa__published-copy">
                        <p>{{ assignment.instructions }}</p>
                        <dl>
                            <div>
                                <dt>Maximum marks</dt>
                                <dd>{{ assignment.maximum_marks }}</dd>
                            </div>
                            <div>
                                <dt>Published</dt>
                                <dd>
                                    {{ formatDate(assignment.published_at) }}
                                </dd>
                            </div>
                        </dl>
                        <p class="ksa__lock">
                            <ShieldCheck
                                :size="17"
                                aria-hidden="true"
                            />Published assignment content is locked to protect
                            the issued brief.
                        </p>
                    </div>
                </section>

                <aside class="ksa__panel" aria-labelledby="materials-title">
                    <div class="ksa__section-head">
                        <div>
                            <p class="ksa__eyebrow">PRIVATE FILES</p>
                            <h2 id="materials-title">Learning materials</h2>
                        </div>
                        <FilePlus2 :size="24" aria-hidden="true" />
                    </div>
                    <ul v-if="assignment.materials.length" class="ksa__files">
                        <li v-for="file in assignment.materials" :key="file.id">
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
                                v-if="assignment.state === 'draft'"
                                type="button"
                                :aria-label="`Remove ${file.name}`"
                                @click="remove(file.id)"
                            >
                                <Trash2 :size="17" aria-hidden="true" />
                            </button>
                        </li>
                    </ul>
                    <p v-else class="ksa__muted">
                        No learning material attached.
                    </p>
                    <form
                        v-if="assignment.state === 'draft'"
                        class="ksa__upload"
                        @submit.prevent="upload"
                    >
                        <label
                            ><span>Add a file · maximum 10 MB</span
                            ><input
                                required
                                type="file"
                                accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png"
                                @input="
                                    material.material =
                                        ($event.target as HTMLInputElement)
                                            .files?.[0] ?? null
                                " /></label
                        ><small
                            v-if="material.errors.material"
                            class="ksa__error"
                            >{{ material.errors.material }}</small
                        ><button
                            class="ksa__button ksa__button--secondary"
                            type="submit"
                            :disabled="material.processing"
                        >
                            {{
                                material.processing
                                    ? 'Uploading…'
                                    : 'Attach material'
                            }}
                        </button>
                    </form>
                </aside>
            </div>

            <section
                class="ksa__panel ksa__panel--wide"
                aria-labelledby="submissions-title"
            >
                <div class="ksa__section-head">
                    <div>
                        <p class="ksa__eyebrow">STUDENT WORK</p>
                        <h2 id="submissions-title">Submission register</h2>
                    </div>
                    <UsersRound :size="25" aria-hidden="true" />
                </div>
                <div
                    v-if="assignment.submissions.length"
                    class="ksa__table-wrap"
                >
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Status</th>
                                <th>Received</th>
                                <th>Files</th>
                                <th>
                                    <span class="ksa__sr-only">Action</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="submission in assignment.submissions"
                                :key="submission.id"
                            >
                                <td>
                                    <strong>{{
                                        submission.student_name
                                    }}</strong
                                    ><small>{{
                                        submission.registration_number
                                    }}</small>
                                </td>
                                <td>
                                    <span
                                        class="ksa__submission-state"
                                        :data-state="submission.status"
                                        >{{
                                            submission.status.replace('_', ' ')
                                        }}</span
                                    >
                                </td>
                                <td>
                                    {{ formatDate(submission.submitted_at) }}
                                </td>
                                <td>{{ submission.attachment_count }}</td>
                                <td>
                                    <Link
                                        :href="`/teacher/assignments/${assignment.id}/submissions/${submission.id}`"
                                        >Review
                                        <ArrowRight
                                            :size="15"
                                            aria-hidden="true"
                                    /></Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="ksa__empty">
                    <UsersRound :size="29" aria-hidden="true" />
                    <h3>No student work received.</h3>
                    <p>
                        Draft activity stays private to each student. Submitted
                        work appears here.
                    </p>
                </div>
            </section>
        </div>
    </TeacherPortalLayout>
</template>
