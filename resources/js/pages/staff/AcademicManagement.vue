<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    ArrowUpRight,
    BookOpen,
    CheckCircle2,
    GraduationCap,
    History,
    Layers3,
    LogOut,
    Search,
    ShieldCheck,
    Users,
} from '@lucide/vue';
import { computed, nextTick, ref } from 'vue';
import '../../../css/keystone-academic-management.css';

defineOptions({ layout: [] });

interface AcademicSession {
    id: number;
    name: string;
    starts_on: string | null;
    ends_on: string | null;
    is_current: boolean;
}

interface Grade {
    id: number;
    name: string;
    code: string | null;
    sort_order: number | null;
    is_active: boolean;
}

interface Subject {
    id: number;
    name: string;
    code: string | null;
    is_active: boolean;
}

interface Student {
    id: number;
    name: string;
    registration_number: string;
}

interface Offering {
    id: number;
    academic_session_id: number;
    school_grade_id: number;
    subject_id: number;
    session_name: string;
    grade_name: string;
    subject_name: string;
    subject_code: string | null;
}

interface Enrollment {
    id: number;
    student_record_id: number;
    student_name: string;
    registration_number: string;
    academic_session_id: number;
    session_name: string;
    school_grade_id: number;
    grade_name: string;
    status: string;
    is_current_record: boolean;
    is_current_session: boolean;
    effective_on: string | null;
    ended_at: string | null;
    reason: string | null;
    created_at: string | null;
}

const props = defineProps<{
    status: string | null;
    sessions: AcademicSession[];
    grades: Grade[];
    subjects: Subject[];
    students: Student[];
    offerings: Offering[];
    enrollments: Enrollment[];
}>();

const errorSummary = ref<HTMLElement | null>(null);
const search = ref('');
const currentOnly = ref(true);

const sessionForm = useForm({
    name: '',
    starts_on: '',
    ends_on: '',
    make_current: false,
});
const currentSessionForm = useForm({});
const gradeForm = useForm({
    name: '',
    code: '',
    sort_order: null as number | null,
});
const subjectForm = useForm({ name: '', code: '' });
const offeringForm = useForm({
    academic_session_id: null as number | null,
    school_grade_id: null as number | null,
    subject_id: null as number | null,
});
const enrollmentForm = useForm({
    student_record_id: null as number | null,
    academic_session_id: null as number | null,
    school_grade_id: null as number | null,
    effective_on: '',
    reason: '',
});
const correctionForm = useForm({
    enrollment_id: null as number | null,
    school_grade_id: null as number | null,
    reason: '',
});

const currentSession = computed(
    () => props.sessions.find((session) => session.is_current) ?? null,
);
const activeGrades = computed(() =>
    props.grades.filter((grade) => grade.is_active),
);
const activeSubjects = computed(() =>
    props.subjects.filter((subject) => subject.is_active),
);
const correctableEnrollments = computed(() =>
    props.enrollments.filter((enrollment) => enrollment.is_current_record),
);
const filteredEnrollments = computed(() => {
    const query = search.value.trim().toLowerCase();

    return props.enrollments.filter((enrollment) => {
        if (currentOnly.value && !enrollment.is_current_record) return false;
        if (!query) return true;

        return [
            enrollment.student_name,
            enrollment.registration_number,
            enrollment.session_name,
            enrollment.grade_name,
        ].some((value) => value.toLowerCase().includes(query));
    });
});

function focusErrors(): void {
    void nextTick(() => errorSummary.value?.focus());
}

function submitSession(): void {
    sessionForm.post('/staff/academics/sessions', {
        preserveScroll: true,
        onError: focusErrors,
        onSuccess: () => sessionForm.reset(),
    });
}

function setCurrentSession(session: AcademicSession): void {
    if (session.is_current || currentSessionForm.processing) return;
    currentSessionForm.put(`/staff/academics/sessions/${session.id}/current`, {
        preserveScroll: true,
        onError: focusErrors,
    });
}

function submitGrade(): void {
    gradeForm.post('/staff/academics/grades', {
        preserveScroll: true,
        onError: focusErrors,
        onSuccess: () => gradeForm.reset(),
    });
}

function submitSubject(): void {
    subjectForm.post('/staff/academics/subjects', {
        preserveScroll: true,
        onError: focusErrors,
        onSuccess: () => subjectForm.reset(),
    });
}

function submitOffering(): void {
    offeringForm.post('/staff/academics/offerings', {
        preserveScroll: true,
        onError: focusErrors,
        onSuccess: () => offeringForm.reset(),
    });
}

function submitEnrollment(): void {
    enrollmentForm.post('/staff/academics/enrollments', {
        preserveScroll: true,
        onError: focusErrors,
        onSuccess: () => enrollmentForm.reset(),
    });
}

function submitCorrection(): void {
    if (correctionForm.enrollment_id === null) return;

    correctionForm.put(
        `/staff/academics/enrollments/${correctionForm.enrollment_id}`,
        {
            preserveScroll: true,
            onError: focusErrors,
            onSuccess: () => correctionForm.reset(),
        },
    );
}

function formatDate(value: string | null): string {
    if (!value) return 'Not supplied';
    return new Intl.DateTimeFormat('en-NG', { dateStyle: 'medium' }).format(
        new Date(`${value}T00:00:00`),
    );
}
</script>

<template>
    <Head title="Academic enrollment | Keystone British Schools" />
    <div class="kam">
        <a class="kam__skip-link" href="#academic-management-content"
            >Skip to content</a
        >

        <header class="kam__header">
            <Link
                href="/"
                class="kam__brand"
                aria-label="Keystone British Schools homepage"
            >
                <img
                    src="/media/branding/keystone-crest.png"
                    width="45"
                    height="48"
                    alt=""
                />
                <span
                    ><strong>KEYSTONE</strong
                    ><small>ACADEMIC RECORDS</small></span
                >
            </Link>
            <nav aria-label="Staff account actions">
                <Link href="/staff/student-activations"
                    >Student activations</Link
                >
                <Link href="/" class="kam__site-link"
                    >School website <ArrowUpRight :size="15" aria-hidden="true"
                /></Link>
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="kam__logout"
                    ><LogOut :size="16" aria-hidden="true" /> Sign out</Link
                >
            </nav>
        </header>

        <main id="academic-management-content" class="kam__main" tabindex="-1">
            <section
                class="kam__intro"
                aria-labelledby="academic-management-title"
            >
                <div>
                    <p class="kam__eyebrow">
                        <ShieldCheck :size="15" aria-hidden="true" /> AUTHORIZED
                        SCHOOL OPERATIONS / 03B.2
                    </p>
                    <h1 id="academic-management-title">
                        Academic identity, <em>without rewriting history.</em>
                    </h1>
                    <p>
                        Manage verified sessions, grades, subject offerings and
                        student enrollment. Corrections create a new record;
                        permanent registration numbers remain unchanged.
                    </p>
                </div>
                <dl>
                    <div>
                        <dt>Current session</dt>
                        <dd>{{ currentSession?.name ?? 'Not selected' }}</dd>
                    </div>
                    <div>
                        <dt>Verified students</dt>
                        <dd>{{ students.length }}</dd>
                    </div>
                    <div>
                        <dt>Current enrollments</dt>
                        <dd>{{ correctableEnrollments.length }}</dd>
                    </div>
                </dl>
            </section>

            <p v-if="status" class="kam__status" role="status">
                <CheckCircle2 :size="18" aria-hidden="true" /> {{ status }}
            </p>
            <div
                v-if="
                    Object.keys(sessionForm.errors).length ||
                    Object.keys(gradeForm.errors).length ||
                    Object.keys(subjectForm.errors).length ||
                    Object.keys(offeringForm.errors).length ||
                    Object.keys(enrollmentForm.errors).length ||
                    Object.keys(correctionForm.errors).length ||
                    Object.keys(currentSessionForm.errors).length
                "
                ref="errorSummary"
                class="kam__errors"
                role="alert"
                tabindex="-1"
            >
                <strong>Please review the highlighted form fields.</strong>
                <p>No academic record was changed for the rejected request.</p>
            </div>

            <section class="kam__section" aria-labelledby="catalogue-title">
                <div class="kam__section-heading">
                    <div>
                        <p class="kam__eyebrow">ACADEMIC CATALOGUE</p>
                        <h2 id="catalogue-title">
                            Define the approved structure.
                        </h2>
                    </div>
                    <Layers3 :size="30" aria-hidden="true" />
                </div>
                <div class="kam__catalogue-grid">
                    <form class="kam__panel" @submit.prevent="submitSession">
                        <div class="kam__panel-heading">
                            <span>01</span>
                            <div>
                                <h3>Academic session</h3>
                                <p>Dates are optional until approved.</p>
                            </div>
                        </div>
                        <label
                            >Session name<input
                                v-model.trim="sessionForm.name"
                                type="text"
                                autocomplete="off"
                                placeholder="e.g. 2026/2027"
                                :aria-invalid="
                                    Boolean(sessionForm.errors.name)
                                "
                        /></label>
                        <p
                            v-if="sessionForm.errors.name"
                            class="kam__field-error"
                        >
                            {{ sessionForm.errors.name }}
                        </p>
                        <div class="kam__field-row">
                            <label
                                >Starts on<input
                                    v-model="sessionForm.starts_on"
                                    type="date"
                                    :aria-invalid="
                                        Boolean(sessionForm.errors.starts_on)
                                    " /></label
                            ><label
                                >Ends on<input
                                    v-model="sessionForm.ends_on"
                                    type="date"
                                    :aria-invalid="
                                        Boolean(sessionForm.errors.ends_on)
                                    "
                            /></label>
                        </div>
                        <p
                            v-if="sessionForm.errors.starts_on"
                            class="kam__field-error"
                        >
                            {{ sessionForm.errors.starts_on }}
                        </p>
                        <p
                            v-if="sessionForm.errors.ends_on"
                            class="kam__field-error"
                        >
                            {{ sessionForm.errors.ends_on }}
                        </p>
                        <label class="kam__check"
                            ><input
                                v-model="sessionForm.make_current"
                                type="checkbox"
                            />
                            Set as current session</label
                        >
                        <button
                            type="submit"
                            :disabled="sessionForm.processing"
                        >
                            {{
                                sessionForm.processing
                                    ? 'Saving…'
                                    : 'Create session'
                            }}
                        </button>
                    </form>

                    <form class="kam__panel" @submit.prevent="submitGrade">
                        <div class="kam__panel-heading">
                            <span>02</span>
                            <div>
                                <h3>School grade</h3>
                                <p>No automatic promotion rules.</p>
                            </div>
                        </div>
                        <label
                            >Grade name<input
                                v-model.trim="gradeForm.name"
                                type="text"
                                autocomplete="off"
                                placeholder="Approved grade name"
                                :aria-invalid="Boolean(gradeForm.errors.name)"
                        /></label>
                        <p
                            v-if="gradeForm.errors.name"
                            class="kam__field-error"
                        >
                            {{ gradeForm.errors.name }}
                        </p>
                        <div class="kam__field-row">
                            <label
                                >Code <small>Optional</small
                                ><input
                                    v-model.trim="gradeForm.code"
                                    type="text"
                                    autocomplete="off" /></label
                            ><label
                                >Display order <small>Optional</small
                                ><input
                                    v-model.number="gradeForm.sort_order"
                                    type="number"
                                    min="0"
                                    max="9999"
                            /></label>
                        </div>
                        <button type="submit" :disabled="gradeForm.processing">
                            {{
                                gradeForm.processing
                                    ? 'Saving…'
                                    : 'Create grade'
                            }}
                        </button>
                    </form>

                    <form class="kam__panel" @submit.prevent="submitSubject">
                        <div class="kam__panel-heading">
                            <span>03</span>
                            <div>
                                <h3>Subject</h3>
                                <p>Connect it to a grade below.</p>
                            </div>
                        </div>
                        <label
                            >Subject name<input
                                v-model.trim="subjectForm.name"
                                type="text"
                                autocomplete="off"
                                placeholder="Approved subject name"
                                :aria-invalid="
                                    Boolean(subjectForm.errors.name)
                                "
                        /></label>
                        <p
                            v-if="subjectForm.errors.name"
                            class="kam__field-error"
                        >
                            {{ subjectForm.errors.name }}
                        </p>
                        <label
                            >Subject code <small>Optional</small
                            ><input
                                v-model.trim="subjectForm.code"
                                type="text"
                                autocomplete="off"
                        /></label>
                        <button
                            type="submit"
                            :disabled="subjectForm.processing"
                        >
                            {{
                                subjectForm.processing
                                    ? 'Saving…'
                                    : 'Create subject'
                            }}
                        </button>
                    </form>
                </div>

                <div class="kam__session-strip" aria-label="Academic sessions">
                    <article
                        v-for="session in sessions"
                        :key="session.id"
                        :class="{ 'is-current': session.is_current }"
                    >
                        <div>
                            <span>{{
                                session.is_current ? 'CURRENT' : 'SESSION'
                            }}</span>
                            <h3>{{ session.name }}</h3>
                            <p>
                                {{ formatDate(session.starts_on) }} —
                                {{ formatDate(session.ends_on) }}
                            </p>
                        </div>
                        <button
                            v-if="!session.is_current"
                            type="button"
                            :disabled="currentSessionForm.processing"
                            @click="setCurrentSession(session)"
                        >
                            Make current
                        </button>
                    </article>
                    <p v-if="sessions.length === 0" class="kam__empty">
                        No academic session has been created.
                    </p>
                </div>
            </section>

            <section
                class="kam__section kam__section--blue"
                aria-labelledby="connections-title"
            >
                <div class="kam__section-heading">
                    <div>
                        <p class="kam__eyebrow">VERIFIED CONNECTIONS</p>
                        <h2 id="connections-title">
                            Offer subjects and enroll students.
                        </h2>
                    </div>
                    <GraduationCap :size="30" aria-hidden="true" />
                </div>
                <div class="kam__operations-grid">
                    <form
                        class="kam__panel kam__panel--glass"
                        @submit.prevent="submitOffering"
                    >
                        <div class="kam__panel-heading">
                            <BookOpen :size="23" aria-hidden="true" />
                            <div>
                                <h3>Subject offering</h3>
                                <p>Session + grade + subject.</p>
                            </div>
                        </div>
                        <label
                            >Academic session<select
                                v-model.number="
                                    offeringForm.academic_session_id
                                "
                                :aria-invalid="
                                    Boolean(
                                        offeringForm.errors.academic_session_id,
                                    )
                                "
                            >
                                <option :value="null" disabled>
                                    Select a session
                                </option>
                                <option
                                    v-for="session in sessions"
                                    :key="session.id"
                                    :value="session.id"
                                >
                                    {{ session.name
                                    }}{{
                                        session.is_current ? ' — current' : ''
                                    }}
                                </option>
                            </select></label
                        >
                        <label
                            >Grade<select
                                v-model.number="offeringForm.school_grade_id"
                                :aria-invalid="
                                    Boolean(offeringForm.errors.school_grade_id)
                                "
                            >
                                <option :value="null" disabled>
                                    Select a grade
                                </option>
                                <option
                                    v-for="grade in activeGrades"
                                    :key="grade.id"
                                    :value="grade.id"
                                >
                                    {{ grade.name }}
                                </option>
                            </select></label
                        >
                        <label
                            >Subject<select
                                v-model.number="offeringForm.subject_id"
                                :aria-invalid="
                                    Boolean(offeringForm.errors.subject_id)
                                "
                            >
                                <option :value="null" disabled>
                                    Select a subject
                                </option>
                                <option
                                    v-for="subject in activeSubjects"
                                    :key="subject.id"
                                    :value="subject.id"
                                >
                                    {{ subject.name }}
                                </option>
                            </select></label
                        >
                        <p
                            v-for="error in offeringForm.errors"
                            :key="error"
                            class="kam__field-error"
                        >
                            {{ error }}
                        </p>
                        <button
                            type="submit"
                            :disabled="offeringForm.processing"
                        >
                            {{
                                offeringForm.processing
                                    ? 'Saving…'
                                    : 'Assign subject offering'
                            }}
                        </button>
                    </form>

                    <form
                        class="kam__panel kam__panel--glass"
                        @submit.prevent="submitEnrollment"
                    >
                        <div class="kam__panel-heading">
                            <Users :size="23" aria-hidden="true" />
                            <div>
                                <h3>Student enrollment</h3>
                                <p>Use this for placement or promotion.</p>
                            </div>
                        </div>
                        <label
                            >Verified student<select
                                v-model.number="
                                    enrollmentForm.student_record_id
                                "
                                :aria-invalid="
                                    Boolean(
                                        enrollmentForm.errors.student_record_id,
                                    )
                                "
                            >
                                <option :value="null" disabled>
                                    Select a student
                                </option>
                                <option
                                    v-for="student in students"
                                    :key="student.id"
                                    :value="student.id"
                                >
                                    {{ student.name }} —
                                    {{ student.registration_number }}
                                </option>
                            </select></label
                        >
                        <div class="kam__field-row">
                            <label
                                >Academic session<select
                                    v-model.number="
                                        enrollmentForm.academic_session_id
                                    "
                                >
                                    <option :value="null" disabled>
                                        Select session
                                    </option>
                                    <option
                                        v-for="session in sessions"
                                        :key="session.id"
                                        :value="session.id"
                                    >
                                        {{ session.name }}
                                    </option>
                                </select></label
                            ><label
                                >Grade<select
                                    v-model.number="
                                        enrollmentForm.school_grade_id
                                    "
                                >
                                    <option :value="null" disabled>
                                        Select grade
                                    </option>
                                    <option
                                        v-for="grade in activeGrades"
                                        :key="grade.id"
                                        :value="grade.id"
                                    >
                                        {{ grade.name }}
                                    </option>
                                </select></label
                            >
                        </div>
                        <label
                            >Effective date <small>Optional</small
                            ><input
                                v-model="enrollmentForm.effective_on"
                                type="date"
                        /></label>
                        <label
                            >Reason or note <small>Optional</small
                            ><textarea
                                v-model.trim="enrollmentForm.reason"
                                rows="3"
                                maxlength="1000"
                                placeholder="Use approved wording only"
                            ></textarea>
                        </label>
                        <p
                            v-for="error in enrollmentForm.errors"
                            :key="error"
                            class="kam__field-error"
                        >
                            {{ error }}
                        </p>
                        <button
                            type="submit"
                            :disabled="enrollmentForm.processing"
                        >
                            {{
                                enrollmentForm.processing
                                    ? 'Saving…'
                                    : 'Record verified enrollment'
                            }}
                        </button>
                    </form>

                    <form
                        class="kam__panel kam__panel--glass"
                        @submit.prevent="submitCorrection"
                    >
                        <div class="kam__panel-heading">
                            <History :size="23" aria-hidden="true" />
                            <div>
                                <h3>Enrollment correction</h3>
                                <p>Supersedes; never deletes history.</p>
                            </div>
                        </div>
                        <label
                            >Current enrollment<select
                                v-model.number="correctionForm.enrollment_id"
                                :aria-invalid="
                                    Boolean(correctionForm.errors.enrollment_id)
                                "
                            >
                                <option :value="null" disabled>
                                    Select an enrollment
                                </option>
                                <option
                                    v-for="enrollment in correctableEnrollments"
                                    :key="enrollment.id"
                                    :value="enrollment.id"
                                >
                                    {{ enrollment.registration_number }} —
                                    {{ enrollment.session_name }} —
                                    {{ enrollment.grade_name }}
                                </option>
                            </select></label
                        >
                        <label
                            >Corrected grade<select
                                v-model.number="correctionForm.school_grade_id"
                                :aria-invalid="
                                    Boolean(
                                        correctionForm.errors.school_grade_id,
                                    )
                                "
                            >
                                <option :value="null" disabled>
                                    Select corrected grade
                                </option>
                                <option
                                    v-for="grade in activeGrades"
                                    :key="grade.id"
                                    :value="grade.id"
                                >
                                    {{ grade.name }}
                                </option>
                            </select></label
                        >
                        <label
                            >Correction reason<textarea
                                v-model.trim="correctionForm.reason"
                                rows="4"
                                maxlength="1000"
                                placeholder="Required audit reason"
                                :aria-invalid="
                                    Boolean(correctionForm.errors.reason)
                                "
                            ></textarea>
                        </label>
                        <p
                            v-for="error in correctionForm.errors"
                            :key="error"
                            class="kam__field-error"
                        >
                            {{ error }}
                        </p>
                        <button
                            type="submit"
                            :disabled="
                                correctionForm.processing ||
                                correctionForm.enrollment_id === null
                            "
                        >
                            {{
                                correctionForm.processing
                                    ? 'Saving…'
                                    : 'Record correction'
                            }}
                        </button>
                    </form>
                </div>
            </section>

            <section class="kam__section" aria-labelledby="class-list-title">
                <div class="kam__section-heading">
                    <div>
                        <p class="kam__eyebrow">ENROLLMENT REGISTER</p>
                        <h2 id="class-list-title">
                            Current records and preserved history.
                        </h2>
                    </div>
                    <History :size="30" aria-hidden="true" />
                </div>
                <div class="kam__filters">
                    <label
                        ><span class="sr-only">Search enrollment register</span
                        ><Search :size="17" aria-hidden="true" /><input
                            v-model="search"
                            type="search"
                            placeholder="Search student, number, session or grade" /></label
                    ><label class="kam__check"
                        ><input v-model="currentOnly" type="checkbox" /> Current
                        records only</label
                    >
                </div>
                <div class="kam__table-wrap">
                    <table>
                        <caption class="sr-only">
                            Student academic enrollment register
                        </caption>
                        <thead>
                            <tr>
                                <th scope="col">Student</th>
                                <th scope="col">Session</th>
                                <th scope="col">Grade</th>
                                <th scope="col">Record</th>
                                <th scope="col">Effective</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="enrollment in filteredEnrollments"
                                :key="enrollment.id"
                            >
                                <td data-label="Student">
                                    <strong>{{
                                        enrollment.student_name
                                    }}</strong
                                    ><small>{{
                                        enrollment.registration_number
                                    }}</small>
                                </td>
                                <td data-label="Session">
                                    {{ enrollment.session_name
                                    }}<small
                                        v-if="enrollment.is_current_session"
                                        >Current school session</small
                                    >
                                </td>
                                <td data-label="Grade">
                                    {{ enrollment.grade_name }}
                                </td>
                                <td data-label="Record">
                                    <span
                                        class="kam__record-state"
                                        :class="{
                                            'is-current':
                                                enrollment.is_current_record,
                                        }"
                                        >{{
                                            enrollment.is_current_record
                                                ? 'CURRENT'
                                                : 'SUPERSEDED'
                                        }}</span
                                    ><small v-if="enrollment.reason">{{
                                        enrollment.reason
                                    }}</small>
                                </td>
                                <td data-label="Effective">
                                    {{ formatDate(enrollment.effective_on) }}
                                </td>
                            </tr>
                            <tr v-if="filteredEnrollments.length === 0">
                                <td colspan="5" class="kam__empty">
                                    No enrollment record matches this view.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="kam__boundary" aria-labelledby="boundary-title">
                <ShieldCheck :size="26" aria-hidden="true" />
                <div>
                    <h2 id="boundary-title">Authorization boundary</h2>
                    <p>
                        This desk does not grant portal roles, exam eligibility
                        or teacher permissions. It records school-authorized
                        academic identity for later policy checks.
                    </p>
                </div>
            </section>
        </main>
    </div>
</template>
