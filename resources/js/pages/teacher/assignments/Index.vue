<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    ArrowRight,
    CalendarClock,
    ClipboardList,
    Plus,
    ShieldCheck,
} from '@lucide/vue';
import TeacherPortalLayout from '../../../layouts/teacher/TeacherPortalLayout.vue';
import type { AssignmentListItem } from '../../../types/assignment-workspace';
import '../../../../css/keystone-assignments.css';

defineOptions({ layout: [] });
const props = defineProps<{
    status: string | null;
    teacher: { first_name: string; full_name: string; email: string };
    scopes: Array<{
        id: number;
        label: string;
        subject: string;
        grade: string;
        session: string;
    }>;
    assignments: AssignmentListItem[];
}>();
const form = useForm({
    teaching_assignment_id: '',
    term: '',
    title: '',
    instructions: '',
    maximum_marks: '',
    due_at: '',
});
const submit = (): void =>
    form.post('/teacher/assignments', { preserveScroll: true });
const formatDate = (value: string): string =>
    new Intl.DateTimeFormat('en-NG', {
        dateStyle: 'medium',
        timeStyle: 'short',
        timeZone: 'Africa/Lagos',
    }).format(new Date(value));
</script>

<template>
    <Head title="Assignments | Keystone Teacher Portal" />
    <TeacherPortalLayout
        :teacher="teacher"
        active="assignments"
        page-title="Assignments / Create, publish and review"
    >
        <div class="ksa">
            <div v-if="status" class="ksa__notice" role="status">
                <ShieldCheck :size="19" aria-hidden="true" />{{ status }}
            </div>
            <header class="ksa__hero">
                <div>
                    <p class="ksa__eyebrow">ASSIGNMENT MANAGEMENT</p>
                    <h1>Plan work. Publish with confidence.</h1>
                    <p>
                        Create only within your verified classes and subjects.
                        Publication gives eligible students one protected
                        submission workspace.
                    </p>
                </div>
                <div class="ksa__hero-stat">
                    <ClipboardList :size="28" aria-hidden="true" /><strong>{{
                        assignments.length
                    }}</strong
                    ><span
                        >assignment{{
                            assignments.length === 1 ? '' : 's'
                        }}</span
                    >
                </div>
            </header>

            <div class="ksa__index-grid">
                <section class="ksa__panel" aria-labelledby="create-title">
                    <div class="ksa__section-head">
                        <div>
                            <p class="ksa__eyebrow">NEW DRAFT</p>
                            <h2 id="create-title">Create an assignment</h2>
                        </div>
                        <Plus :size="25" aria-hidden="true" />
                    </div>
                    <form class="ksa__form" @submit.prevent="submit">
                        <label
                            ><span>Class and subject</span
                            ><select
                                v-model="form.teaching_assignment_id"
                                required
                            >
                                <option value="" disabled>
                                    Select an authorized teaching scope
                                </option>
                                <option
                                    v-for="scope in scopes"
                                    :key="scope.id"
                                    :value="scope.id"
                                >
                                    {{ scope.label }} · {{ scope.session }}
                                </option></select
                            ><small
                                v-if="form.errors.teaching_assignment_id"
                                class="ksa__error"
                                >{{ form.errors.teaching_assignment_id }}</small
                            ></label
                        >
                        <div class="ksa__fields">
                            <label
                                ><span>Term</span
                                ><input
                                    v-model.trim="form.term"
                                    required
                                    maxlength="80"
                                    placeholder="Use the school's term label"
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
                                    inputmode="decimal"
                                /><small
                                    v-if="form.errors.maximum_marks"
                                    class="ksa__error"
                                    >{{ form.errors.maximum_marks }}</small
                                ></label
                            >
                        </div>
                        <label
                            ><span>Assignment title</span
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
                                rows="6"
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
                        <button
                            class="ksa__button ksa__button--primary"
                            type="submit"
                            :disabled="form.processing"
                        >
                            <Plus :size="17" aria-hidden="true" />{{
                                form.processing
                                    ? 'Creating…'
                                    : 'Create private draft'
                            }}
                        </button>
                    </form>
                </section>

                <section
                    class="ksa__panel ksa__panel--list"
                    aria-labelledby="list-title"
                >
                    <div class="ksa__section-head">
                        <div>
                            <p class="ksa__eyebrow">YOUR WORK</p>
                            <h2 id="list-title">Assignment register</h2>
                        </div>
                        <CalendarClock :size="25" aria-hidden="true" />
                    </div>
                    <div v-if="assignments.length" class="ksa__assignment-list">
                        <Link
                            v-for="assignment in assignments"
                            :key="assignment.id"
                            :href="`/teacher/assignments/${assignment.id}`"
                            class="ksa__assignment-row"
                        >
                            <span
                                class="ksa__state"
                                :data-state="assignment.state"
                                >{{ assignment.state }}</span
                            >
                            <div>
                                <strong>{{ assignment.title }}</strong
                                ><small
                                    >{{ assignment.subject }} ·
                                    {{ assignment.grade }} ·
                                    {{ assignment.term }}</small
                                >
                            </div>
                            <div class="ksa__row-meta">
                                <span>{{ formatDate(assignment.due_at) }}</span
                                ><small
                                    >{{ assignment.submission_count }} /
                                    {{ assignment.eligible_count }}
                                    submitted</small
                                >
                            </div>
                            <ArrowRight :size="18" aria-hidden="true" />
                        </Link>
                    </div>
                    <div v-else class="ksa__empty">
                        <ClipboardList :size="30" aria-hidden="true" />
                        <h3>No assignments yet.</h3>
                        <p>
                            Your first draft will remain private until you
                            explicitly publish it.
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </TeacherPortalLayout>
</template>
