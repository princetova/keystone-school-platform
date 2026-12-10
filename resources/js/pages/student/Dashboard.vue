<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpenCheck,
    CalendarClock,
    CheckCircle2,
    ClipboardList,
    FileText,
    GraduationCap,
    Library,
    ShieldCheck,
    Sparkles,
} from '@lucide/vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
    StudentSubject,
} from '../../types/student-workspace';

defineOptions({ layout: [] });

interface AcademicOverviewItem {
    status: 'not_connected' | 'not_available' | 'available';
    count: number | null;
}

interface UpcomingExamination {
    id: number;
    subject: string;
    title: string;
    opens_at: string;
    closes_at: string;
    duration_minutes: number;
    status: 'scheduled' | 'available' | 'closed';
}

defineProps<{
    student: StudentIdentity;
    academic_context: AcademicContext;
    academic_overview: {
        subjects: AcademicOverviewItem;
        assignments: AcademicOverviewItem;
        activities: AcademicOverviewItem;
    };
    subjects: StudentSubject[];
    upcoming_examinations: UpcomingExamination[];
    availability: {
        timetable: 'not_available';
        learning_materials: 'not_available';
    };
    status: string | null;
}>();

const formatDate = (value: string): string =>
    new Intl.DateTimeFormat('en-NG', {
        day: 'numeric',
        month: 'short',
        hour: 'numeric',
        minute: '2-digit',
        timeZone: 'Africa/Lagos',
    }).format(new Date(value));
</script>

<template>
    <Head title="Student dashboard | Keystone British Schools" />

    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="dashboard"
        page-kicker="STUDENT PORTAL"
        page-title="Your learning dashboard"
    >
        <p v-if="status" class="ksw__notice" role="status">
            <CheckCircle2 :size="18" aria-hidden="true" />
            {{ status }}
        </p>

        <section class="ksd-hero" aria-labelledby="dashboard-title">
            <div class="ksd-hero__copy">
                <p class="ksw__eyebrow">
                    <Sparkles :size="16" aria-hidden="true" />
                    VERIFIED ACADEMIC WORKSPACE
                </p>
                <h1 id="dashboard-title">
                    Make today count,
                    <em>{{ student.first_name }}.</em>
                </h1>
                <p>
                    Your subjects, academic identity and examination access are
                    drawn from Keystone's authorized school records.
                </p>
                <div class="ksd-hero__actions">
                    <Link
                        href="/student/academics"
                        class="ksw__button ksw__button--light"
                    >
                        Explore my subjects
                        <ArrowRight :size="17" aria-hidden="true" />
                    </Link>
                    <Link
                        href="/student/examinations"
                        class="ksw__text-link ksw__text-link--light"
                    >
                        Open examination centre
                        <ArrowRight :size="15" aria-hidden="true" />
                    </Link>
                </div>
            </div>
            <dl class="ksd-hero__identity">
                <div>
                    <dt>Registration</dt>
                    <dd>{{ student.registration_number }}</dd>
                </div>
                <div>
                    <dt>Current class</dt>
                    <dd>
                        {{
                            academic_context.grade.label ?? 'Awaiting placement'
                        }}
                    </dd>
                </div>
                <div>
                    <dt>Academic session</dt>
                    <dd>
                        {{ academic_context.session.label ?? 'Not assigned' }}
                    </dd>
                </div>
                <div class="ksd-hero__verified">
                    <ShieldCheck :size="18" aria-hidden="true" />
                    School-verified identity
                </div>
            </dl>
        </section>

        <section class="ksd-launchpad" aria-labelledby="launchpad-title">
            <header class="ksw__section-heading">
                <div>
                    <p class="ksw__eyebrow">LEARNING LAUNCHPAD</p>
                    <h2 id="launchpad-title">Where would you like to begin?</h2>
                </div>
                <p>Direct routes into your authorized student experience.</p>
            </header>
            <div class="ksd-launchpad__grid">
                <Link
                    href="/student/academics"
                    class="ksd-launchpad__item ksd-launchpad__item--royal"
                >
                    <GraduationCap :size="25" aria-hidden="true" />
                    <span>
                        <small>ACADEMICS</small>
                        <strong>Browse my subjects</strong>
                        <em>{{ subjects.length }} connected</em>
                    </span>
                    <ArrowRight :size="19" aria-hidden="true" />
                </Link>
                <Link href="/student/assignments" class="ksd-launchpad__item">
                    <ClipboardList :size="25" aria-hidden="true" />
                    <span>
                        <small>ASSIGNMENTS</small>
                        <strong>Open my assignments</strong>
                        <em
                            >{{
                                academic_overview.assignments.count ?? 0
                            }}
                            published</em
                        >
                    </span>
                    <ArrowRight :size="19" aria-hidden="true" />
                </Link>
                <Link href="/student/examinations" class="ksd-launchpad__item">
                    <FileText :size="25" aria-hidden="true" />
                    <span>
                        <small>EXAMINATIONS</small>
                        <strong>Enter the CBT centre</strong>
                        <em>{{ upcoming_examinations.length }} upcoming</em>
                    </span>
                    <ArrowRight :size="19" aria-hidden="true" />
                </Link>
                <Link
                    href="/student/learning-hub"
                    class="ksd-launchpad__item ksd-launchpad__item--royal"
                >
                    <Library :size="25" aria-hidden="true" />
                    <span>
                        <small>LEARNING HUB</small>
                        <strong>Keystone Learning Hub</strong>
                        <em>Read, save and continue</em>
                    </span>
                    <ArrowRight :size="19" aria-hidden="true" />
                </Link>
            </div>
        </section>

        <div class="ksd-columns">
            <section class="ksd-subjects" aria-labelledby="subjects-title">
                <header
                    class="ksw__section-heading ksw__section-heading--compact"
                >
                    <div>
                        <p class="ksw__eyebrow">MY ACADEMICS</p>
                        <h2 id="subjects-title">Current subjects</h2>
                    </div>
                    <Link href="/student/academics" class="ksw__text-link">
                        View all
                        <ArrowRight :size="15" aria-hidden="true" />
                    </Link>
                </header>

                <div v-if="subjects.length" class="ksd-subjects__list">
                    <Link
                        v-for="(subject, index) in subjects.slice(0, 6)"
                        :key="subject.offering_id"
                        :href="`/student/academics/subjects/${subject.offering_id}`"
                        class="ksd-subject-row"
                    >
                        <span class="ksd-subject-row__index">{{
                            String(index + 1).padStart(2, '0')
                        }}</span>
                        <span class="ksd-subject-row__name">
                            <strong>{{ subject.name }}</strong>
                            <small>
                                {{ subject.code ?? 'No subject code' }} ·
                                {{
                                    subject.teachers[0]?.name ??
                                    'Teacher not assigned'
                                }}
                            </small>
                        </span>
                        <ArrowRight :size="17" aria-hidden="true" />
                    </Link>
                </div>
                <div v-else class="ksw__empty">
                    <BookOpenCheck :size="28" aria-hidden="true" />
                    <h3>No verified subjects yet</h3>
                    <p>
                        Your school-authorized offerings will appear after your
                        current enrollment is connected.
                    </p>
                </div>
            </section>

            <aside class="ksd-exams" aria-labelledby="exams-title">
                <header>
                    <p class="ksw__eyebrow">EXAMINATION CENTRE</p>
                    <h2 id="exams-title">Upcoming access</h2>
                </header>
                <div
                    v-if="upcoming_examinations.length"
                    class="ksd-exams__list"
                >
                    <article
                        v-for="exam in upcoming_examinations.slice(0, 3)"
                        :key="exam.id"
                    >
                        <span class="ksd-exams__status">{{ exam.status }}</span>
                        <h3>{{ exam.title }}</h3>
                        <p>{{ exam.subject }}</p>
                        <dl>
                            <div>
                                <dt>Opens</dt>
                                <dd>{{ formatDate(exam.opens_at) }}</dd>
                            </div>
                            <div>
                                <dt>Duration</dt>
                                <dd>{{ exam.duration_minutes }} min</dd>
                            </div>
                        </dl>
                    </article>
                </div>
                <div v-else class="ksw__empty ksw__empty--dark">
                    <CalendarClock :size="27" aria-hidden="true" />
                    <h3>No upcoming examination</h3>
                    <p>
                        Only approved schedules for which you are eligible will
                        appear here.
                    </p>
                </div>
                <Link
                    href="/student/examinations"
                    class="ksw__button ksw__button--outline-light"
                >
                    Open examination centre
                    <ArrowRight :size="17" aria-hidden="true" />
                </Link>
            </aside>
        </div>

        <section class="ksd-availability" aria-labelledby="availability-title">
            <div>
                <p class="ksw__eyebrow">HONEST AVAILABILITY</p>
                <h2 id="availability-title">
                    More learning tools are being prepared.
                </h2>
            </div>
            <ul>
                <li>
                    <CalendarClock :size="19" aria-hidden="true" /><span
                        ><strong>Timetable</strong>Not connected to an approved
                        school timetable yet.</span
                    >
                </li>
                <li>
                    <BookOpenCheck :size="19" aria-hidden="true" /><span
                        ><strong>Learning materials</strong>No approved
                        lesson-resource records are available yet.</span
                    >
                </li>
            </ul>
        </section>
    </StudentPortalLayout>
</template>
