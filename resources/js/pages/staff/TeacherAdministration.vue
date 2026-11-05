<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    BookOpen,
    CheckCircle2,
    History,
    LogOut,
    Search,
    ShieldCheck,
    UserPlus,
    UsersRound,
} from '@lucide/vue';
import { computed, nextTick, ref } from 'vue';
import '../../../css/keystone-teacher-administration.css';

defineOptions({ layout: [] });

interface Teacher {
    id: number;
    name: string;
    email: string;
    state: 'invited' | 'active' | 'deactivated';
    activated_at: string | null;
}
interface Offering {
    id: number;
    session_name: string;
    is_current_session: boolean;
    grade_name: string;
    subject_name: string;
    subject_code: string | null;
}
interface Assignment {
    id: number;
    teacher_record_id: number;
    teacher_name: string;
    teacher_email: string;
    academic_offering_id: number;
    session_name: string;
    grade_name: string;
    subject_name: string;
    status: string;
    is_current_record: boolean;
    is_current_session: boolean;
    assigned_at: string;
    revoked_at: string | null;
    reason: string | null;
}

const props = defineProps<{
    status: string | null;
    permissions: { can_provision: boolean; can_manage_assignments: boolean };
    activation_ttl_minutes: number;
    teachers: Teacher[];
    offerings: Offering[];
    assignments: Assignment[];
}>();

const errorSummary = ref<HTMLElement | null>(null);
const search = ref('');
const currentOnly = ref(true);
const inviteForm = useForm({
    first_name: '',
    last_name: '',
    teacher_email: '',
});
const assignmentForm = useForm({
    teacher_record_id: null as number | null,
    academic_offering_id: null as number | null,
    reason: '',
});
const correctionForm = useForm({
    assignment_id: null as number | null,
    academic_offering_id: null as number | null,
    reason: '',
});
const revocationForm = useForm({
    assignment_id: null as number | null,
    reason: '',
});

const activeTeachers = computed(() =>
    props.teachers.filter((teacher) => teacher.state !== 'deactivated'),
);
const currentAssignments = computed(() =>
    props.assignments.filter((assignment) => assignment.is_current_record),
);
const filteredAssignments = computed(() => {
    const query = search.value.trim().toLowerCase();
    return props.assignments.filter((assignment) => {
        if (currentOnly.value && !assignment.is_current_record) return false;
        return (
            !query ||
            [
                assignment.teacher_name,
                assignment.teacher_email,
                assignment.session_name,
                assignment.grade_name,
                assignment.subject_name,
            ].some((value) => value.toLowerCase().includes(query))
        );
    });
});
const ttlCopy = computed(() =>
    props.activation_ttl_minutes % 1440 === 0
        ? `${props.activation_ttl_minutes / 1440} day`
        : `${props.activation_ttl_minutes} minutes`,
);

function focusErrors(): void {
    void nextTick(() => errorSummary.value?.focus());
}
function invite(): void {
    inviteForm.post('/staff/teachers', {
        preserveScroll: true,
        onError: focusErrors,
        onSuccess: () => inviteForm.reset(),
    });
}
function assign(): void {
    assignmentForm.post('/staff/teaching-assignments', {
        preserveScroll: true,
        onError: focusErrors,
        onSuccess: () => assignmentForm.reset(),
    });
}
function correct(): void {
    if (correctionForm.assignment_id === null) return;
    correctionForm.put(
        `/staff/teaching-assignments/${correctionForm.assignment_id}`,
        {
            preserveScroll: true,
            onError: focusErrors,
            onSuccess: () => correctionForm.reset(),
        },
    );
}
function revoke(): void {
    if (revocationForm.assignment_id === null) return;
    revocationForm.delete(
        `/staff/teaching-assignments/${revocationForm.assignment_id}`,
        {
            preserveScroll: true,
            onError: focusErrors,
            onSuccess: () => revocationForm.reset(),
        },
    );
}
function formatDate(value: string | null): string {
    return value
        ? new Intl.DateTimeFormat('en-NG', { dateStyle: 'medium' }).format(
              new Date(value),
          )
        : 'Not available';
}
</script>

<template>
    <Head title="Teacher administration | Keystone British Schools" />
    <div class="ktm">
        <a href="#teacher-administration-content" class="ktm__skip"
            >Skip to content</a
        >
        <header class="ktm__header">
            <Link
                href="/"
                class="ktm__brand"
                aria-label="Keystone British Schools homepage"
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="45"
                    height="48"
                    alt=""
                /><span
                    ><strong>KEYSTONE</strong
                    ><small>TEACHER ADMINISTRATION</small></span
                ></Link
            >
            <nav aria-label="Staff actions">
                <Link href="/staff/academics">Academic records</Link
                ><Link href="/logout" method="post" as="button"
                    ><LogOut :size="16" aria-hidden="true" /> Sign out</Link
                >
            </nav>
        </header>

        <main
            id="teacher-administration-content"
            class="ktm__main"
            tabindex="-1"
        >
            <section class="ktm__intro" aria-labelledby="teacher-admin-title">
                <div>
                    <p class="ktm__eyebrow">
                        <ShieldCheck :size="15" aria-hidden="true" /> AUTHORIZED
                        STAFF OPERATIONS / 03B.3
                    </p>
                    <h1 id="teacher-admin-title">
                        Teacher access and <em>teaching authority.</em>
                    </h1>
                    <p>
                        Provision school-authorized teacher accounts and connect
                        teachers only to approved session, grade and subject
                        offerings. Every correction or revocation preserves
                        history.
                    </p>
                </div>
                <dl>
                    <div>
                        <dt>Authorized teacher records</dt>
                        <dd>{{ teachers.length }}</dd>
                    </div>
                    <div>
                        <dt>Active assignments</dt>
                        <dd>{{ currentAssignments.length }}</dd>
                    </div>
                    <div>
                        <dt>Current-session offerings</dt>
                        <dd>
                            {{
                                offerings.filter(
                                    (offering) => offering.is_current_session,
                                ).length
                            }}
                        </dd>
                    </div>
                </dl>
            </section>
            <p v-if="status" class="ktm__status" role="status">
                <CheckCircle2 :size="18" aria-hidden="true" /> {{ status }}
            </p>
            <div
                v-if="
                    Object.keys(inviteForm.errors).length ||
                    Object.keys(assignmentForm.errors).length ||
                    Object.keys(correctionForm.errors).length ||
                    Object.keys(revocationForm.errors).length
                "
                ref="errorSummary"
                class="ktm__errors"
                role="alert"
                tabindex="-1"
            >
                <strong>The requested change was not completed.</strong>
                <p>Review the relevant form and try again.</p>
            </div>

            <section
                class="ktm__section"
                aria-labelledby="teacher-identity-title"
            >
                <div class="ktm__section-heading">
                    <div>
                        <p class="ktm__eyebrow">TEACHER IDENTITY</p>
                        <h2 id="teacher-identity-title">
                            School-authorized access only.
                        </h2>
                    </div>
                    <UserPlus :size="30" aria-hidden="true" />
                </div>
                <div class="ktm__identity-layout">
                    <form
                        v-if="permissions.can_provision"
                        class="ktm__panel"
                        @submit.prevent="invite"
                    >
                        <div class="ktm__panel-heading">
                            <span>01</span>
                            <div>
                                <h3>Issue one invitation</h3>
                                <p>
                                    Private, one-time and valid for
                                    {{ ttlCopy }}.
                                </p>
                            </div>
                        </div>
                        <div class="ktm__field-row">
                            <label
                                >First name<input
                                    v-model.trim="inviteForm.first_name"
                                    type="text"
                                    autocomplete="off"
                                    :aria-invalid="
                                        Boolean(inviteForm.errors.first_name)
                                    " /></label
                            ><label
                                >Last name<input
                                    v-model.trim="inviteForm.last_name"
                                    type="text"
                                    autocomplete="off"
                                    :aria-invalid="
                                        Boolean(inviteForm.errors.last_name)
                                    "
                            /></label>
                        </div>
                        <label
                            >School-authorized email<input
                                v-model.trim="inviteForm.teacher_email"
                                type="email"
                                autocomplete="off"
                                :aria-invalid="
                                    Boolean(inviteForm.errors.teacher_email)
                                "
                        /></label>
                        <p
                            v-for="error in inviteForm.errors"
                            :key="error"
                            class="ktm__field-error"
                        >
                            {{ error }}
                        </p>
                        <button type="submit" :disabled="inviteForm.processing">
                            {{
                                inviteForm.processing
                                    ? 'Sending securely…'
                                    : 'Send teacher invitation'
                            }}
                        </button>
                    </form>
                    <div v-else class="ktm__permission-note">
                        <ShieldCheck :size="24" aria-hidden="true" />
                        <div>
                            <h3>Provisioning permission not assigned</h3>
                            <p>
                                Your account may manage teaching assignments but
                                cannot issue teacher activation invitations.
                            </p>
                        </div>
                    </div>
                    <div class="ktm__teacher-register">
                        <article v-for="teacher in teachers" :key="teacher.id">
                            <span :class="`is-${teacher.state}`">{{
                                teacher.state
                            }}</span>
                            <div>
                                <h3>{{ teacher.name }}</h3>
                                <p>{{ teacher.email }}</p>
                            </div>
                            <small>{{
                                teacher.activated_at
                                    ? formatDate(teacher.activated_at)
                                    : 'Awaiting activation'
                            }}</small>
                        </article>
                        <p v-if="teachers.length === 0" class="ktm__empty">
                            No teacher record has been provisioned.
                        </p>
                    </div>
                </div>
            </section>

            <section
                v-if="permissions.can_manage_assignments"
                class="ktm__section ktm__section--navy"
                aria-labelledby="assignment-title"
            >
                <div class="ktm__section-heading">
                    <div>
                        <p class="ktm__eyebrow">TEACHING ASSIGNMENTS</p>
                        <h2 id="assignment-title">
                            Connect people to approved offerings.
                        </h2>
                    </div>
                    <BookOpen :size="30" aria-hidden="true" />
                </div>
                <div class="ktm__forms-grid">
                    <form
                        class="ktm__panel ktm__panel--glass"
                        @submit.prevent="assign"
                    >
                        <div class="ktm__panel-heading">
                            <span>02</span>
                            <div>
                                <h3>Create assignment</h3>
                                <p>Teacher + existing academic offering.</p>
                            </div>
                        </div>
                        <label
                            >Teacher<select
                                v-model.number="
                                    assignmentForm.teacher_record_id
                                "
                            >
                                <option :value="null" disabled>
                                    Select teacher
                                </option>
                                <option
                                    v-for="teacher in activeTeachers"
                                    :key="teacher.id"
                                    :value="teacher.id"
                                >
                                    {{ teacher.name }} — {{ teacher.state }}
                                </option>
                            </select></label
                        ><label
                            >Academic offering<select
                                v-model.number="
                                    assignmentForm.academic_offering_id
                                "
                            >
                                <option :value="null" disabled>
                                    Select offering
                                </option>
                                <option
                                    v-for="offering in offerings"
                                    :key="offering.id"
                                    :value="offering.id"
                                >
                                    {{ offering.session_name }} —
                                    {{ offering.grade_name }} —
                                    {{ offering.subject_name }}
                                </option>
                            </select></label
                        ><label
                            >Administrative note <small>Optional</small
                            ><textarea
                                v-model.trim="assignmentForm.reason"
                                rows="3"
                                maxlength="500"
                            ></textarea>
                        </label>
                        <p
                            v-for="error in assignmentForm.errors"
                            :key="error"
                            class="ktm__field-error"
                        >
                            {{ error }}
                        </p>
                        <button
                            type="submit"
                            :disabled="assignmentForm.processing"
                        >
                            {{
                                assignmentForm.processing
                                    ? 'Saving…'
                                    : 'Record assignment'
                            }}
                        </button>
                    </form>
                    <form
                        class="ktm__panel ktm__panel--glass"
                        @submit.prevent="correct"
                    >
                        <div class="ktm__panel-heading">
                            <span>03</span>
                            <div>
                                <h3>Correct assignment</h3>
                                <p>Supersedes; never erases history.</p>
                            </div>
                        </div>
                        <label
                            >Active assignment<select
                                v-model.number="correctionForm.assignment_id"
                            >
                                <option :value="null" disabled>
                                    Select assignment
                                </option>
                                <option
                                    v-for="assignment in currentAssignments"
                                    :key="assignment.id"
                                    :value="assignment.id"
                                >
                                    {{ assignment.teacher_name }} —
                                    {{ assignment.grade_name }} —
                                    {{ assignment.subject_name }}
                                </option>
                            </select></label
                        ><label
                            >Corrected offering<select
                                v-model.number="
                                    correctionForm.academic_offering_id
                                "
                            >
                                <option :value="null" disabled>
                                    Select corrected offering
                                </option>
                                <option
                                    v-for="offering in offerings"
                                    :key="offering.id"
                                    :value="offering.id"
                                >
                                    {{ offering.session_name }} —
                                    {{ offering.grade_name }} —
                                    {{ offering.subject_name }}
                                </option>
                            </select></label
                        ><label
                            >Correction reason<textarea
                                v-model.trim="correctionForm.reason"
                                rows="3"
                                maxlength="500"
                                required
                            ></textarea>
                        </label>
                        <p
                            v-for="error in correctionForm.errors"
                            :key="error"
                            class="ktm__field-error"
                        >
                            {{ error }}
                        </p>
                        <button
                            type="submit"
                            :disabled="
                                correctionForm.processing ||
                                correctionForm.assignment_id === null
                            "
                        >
                            {{
                                correctionForm.processing
                                    ? 'Saving…'
                                    : 'Record correction'
                            }}
                        </button>
                    </form>
                    <form
                        class="ktm__panel ktm__panel--glass"
                        @submit.prevent="revoke"
                    >
                        <div class="ktm__panel-heading">
                            <span>04</span>
                            <div>
                                <h3>Revoke assignment</h3>
                                <p>Removes access while retaining history.</p>
                            </div>
                        </div>
                        <label
                            >Active assignment<select
                                v-model.number="revocationForm.assignment_id"
                            >
                                <option :value="null" disabled>
                                    Select assignment
                                </option>
                                <option
                                    v-for="assignment in currentAssignments"
                                    :key="assignment.id"
                                    :value="assignment.id"
                                >
                                    {{ assignment.teacher_name }} —
                                    {{ assignment.grade_name }} —
                                    {{ assignment.subject_name }}
                                </option>
                            </select></label
                        ><label
                            >Revocation reason<textarea
                                v-model.trim="revocationForm.reason"
                                rows="4"
                                maxlength="500"
                                required
                            ></textarea>
                        </label>
                        <p
                            v-for="error in revocationForm.errors"
                            :key="error"
                            class="ktm__field-error"
                        >
                            {{ error }}
                        </p>
                        <button
                            type="submit"
                            class="ktm__danger"
                            :disabled="
                                revocationForm.processing ||
                                revocationForm.assignment_id === null
                            "
                        >
                            {{
                                revocationForm.processing
                                    ? 'Revoking…'
                                    : 'Revoke assignment'
                            }}
                        </button>
                    </form>
                </div>
            </section>

            <section class="ktm__section" aria-labelledby="register-title">
                <div class="ktm__section-heading">
                    <div>
                        <p class="ktm__eyebrow">ASSIGNMENT HISTORY</p>
                        <h2 id="register-title">
                            Current authority and preserved records.
                        </h2>
                    </div>
                    <History :size="30" aria-hidden="true" />
                </div>
                <div class="ktm__filters">
                    <label
                        ><span class="sr-only">Search assignments</span
                        ><Search :size="17" aria-hidden="true" /><input
                            v-model="search"
                            type="search"
                            placeholder="Search teacher, subject, grade or session" /></label
                    ><label class="ktm__check"
                        ><input v-model="currentOnly" type="checkbox" /> Current
                        records only</label
                    >
                </div>
                <div class="ktm__table-wrap">
                    <table>
                        <caption class="sr-only">
                            Teaching assignment register
                        </caption>
                        <thead>
                            <tr>
                                <th>Teacher</th>
                                <th>Session</th>
                                <th>Grade</th>
                                <th>Subject</th>
                                <th>Record</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="assignment in filteredAssignments"
                                :key="assignment.id"
                            >
                                <td data-label="Teacher">
                                    <strong>{{
                                        assignment.teacher_name
                                    }}</strong
                                    ><small>{{
                                        assignment.teacher_email
                                    }}</small>
                                </td>
                                <td data-label="Session">
                                    {{ assignment.session_name }}
                                </td>
                                <td data-label="Grade">
                                    {{ assignment.grade_name }}
                                </td>
                                <td data-label="Subject">
                                    {{ assignment.subject_name }}
                                </td>
                                <td data-label="Record">
                                    <span
                                        :class="{
                                            'is-current':
                                                assignment.is_current_record,
                                        }"
                                        >{{
                                            assignment.is_current_record
                                                ? 'ACTIVE'
                                                : assignment.status.toUpperCase()
                                        }}</span
                                    ><small v-if="assignment.reason">{{
                                        assignment.reason
                                    }}</small>
                                </td>
                            </tr>
                            <tr v-if="filteredAssignments.length === 0">
                                <td colspan="5" class="ktm__empty">
                                    No teaching assignment matches this view.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <section class="ktm__boundary">
                <UsersRound :size="26" aria-hidden="true" />
                <div>
                    <h2>Authority remains narrow.</h2>
                    <p>
                        Teacher accounts receive no academic-management,
                        provisioning or assignment-management capability.
                        Assignments authorize only the connected subject
                        offering and its verified class roster.
                    </p>
                </div>
            </section>
        </main>
    </div>
</template>
