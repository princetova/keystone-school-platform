<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpenCheck,
    CalendarDays,
    Clock3,
    GraduationCap,
    History,
    Sparkles,
    UserRound,
} from '@lucide/vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
    StudentSubject,
} from '../../types/student-workspace';

defineOptions({ layout: [] });

interface EnrollmentHistoryItem {
    id: number;
    session: string;
    grade: string;
    status: string;
    is_current: boolean;
    effective_on: string | null;
    ended_at: string | null;
}

defineProps<{
    student: StudentIdentity;
    academic_context: AcademicContext;
    subjects: StudentSubject[];
    enrollment_history: EnrollmentHistoryItem[];
    availability: {
        timetable: 'not_available';
        learning_materials: 'available';
    };
}>();
</script>

<template>
    <Head title="My academics | Keystone British Schools" />

    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="academics"
        page-kicker="MY ACADEMICS"
        page-title="Academic workspace"
    >
        <section class="ksa-intro" aria-labelledby="academics-title">
            <div>
                <p class="ksw__eyebrow">
                    <Sparkles :size="16" aria-hidden="true" /> VERIFIED
                    ENROLLMENT
                </p>
                <h1 id="academics-title">
                    Your learning path, clearly organized.
                </h1>
                <p>
                    Every subject below belongs to your current verified class
                    and academic session. Other grades cannot be selected from
                    this workspace.
                </p>
            </div>
            <dl>
                <div>
                    <dt>Current class</dt>
                    <dd>{{ academic_context.grade.label ?? 'Pending' }}</dd>
                </div>
                <div>
                    <dt>Session</dt>
                    <dd>{{ academic_context.session.label ?? 'Pending' }}</dd>
                </div>
                <div>
                    <dt>Subject count</dt>
                    <dd>{{ subjects.length }}</dd>
                </div>
            </dl>
        </section>

        <section class="ksa-directory" aria-labelledby="directory-title">
            <header class="ksw__section-heading">
                <div>
                    <p class="ksw__eyebrow">SUBJECT DIRECTORY</p>
                    <h2 id="directory-title">My subjects</h2>
                </div>
                <p>
                    Open a subject to see its verified teacher connection and
                    resource status.
                </p>
            </header>

            <div v-if="subjects.length" class="ksa-directory__grid">
                <Link
                    v-for="(subject, index) in subjects"
                    :key="subject.offering_id"
                    :href="`/student/academics/subjects/${subject.offering_id}`"
                    class="ksa-subject"
                >
                    <span class="ksa-subject__number">{{
                        String(index + 1).padStart(2, '0')
                    }}</span>
                    <div>
                        <p>{{ subject.code ?? 'SUBJECT' }}</p>
                        <h3>{{ subject.name }}</h3>
                        <span>
                            <UserRound :size="15" aria-hidden="true" />
                            {{
                                subject.teachers
                                    .map((teacher) => teacher.name)
                                    .join(', ') || 'Teacher not assigned'
                            }}
                        </span>
                    </div>
                    <ArrowRight :size="19" aria-hidden="true" />
                </Link>
            </div>
            <div v-else class="ksw__empty ksw__empty--bordered">
                <GraduationCap :size="30" aria-hidden="true" />
                <h3>No subject offerings are connected</h3>
                <p>
                    Your authorized subjects will appear when the school
                    connects offerings to your current class.
                </p>
            </div>
        </section>

        <div class="ksa-lower-grid">
            <section class="ksa-history" aria-labelledby="history-title">
                <header>
                    <History :size="22" aria-hidden="true" />
                    <div>
                        <p class="ksw__eyebrow">ACADEMIC HISTORY</p>
                        <h2 id="history-title">Enrollment record</h2>
                    </div>
                </header>
                <div class="ksa-history__table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Session</th>
                                <th>Class</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="entry in enrollment_history"
                                :key="entry.id"
                            >
                                <td>{{ entry.session }}</td>
                                <td>{{ entry.grade }}</td>
                                <td>
                                    <span
                                        :class="{
                                            'is-current': entry.is_current,
                                        }"
                                        >{{
                                            entry.is_current
                                                ? 'Current'
                                                : entry.status
                                        }}</span
                                    >
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="ksa-availability">
                <section id="timetable" tabindex="-1">
                    <CalendarDays :size="24" aria-hidden="true" />
                    <div>
                        <p class="ksw__eyebrow">TIMETABLE</p>
                        <h2>Not available yet</h2>
                        <span
                            >No authenticated timetable records currently exist
                            for this workspace.</span
                        >
                    </div>
                </section>
                <section id="learning-materials" tabindex="-1">
                    <BookOpenCheck :size="24" aria-hidden="true" />
                    <div>
                        <p class="ksw__eyebrow">LEARNING MATERIALS</p>
                        <h2>Approved lessons</h2>
                        <span
                            >Open the lesson reader for materials approved for
                            your current class.</span
                        >
                    </div>
                    <Link href="/student/lessons" class="ksa-availability__link">
                        Browse lessons <ArrowRight :size="16" aria-hidden="true" />
                    </Link>
                </section>
                <Link
                    href="/student/assignments"
                    class="ksa-availability__link"
                >
                    <Clock3 :size="18" aria-hidden="true" />
                    Check assignment availability
                    <ArrowRight :size="16" aria-hidden="true" />
                </Link>
            </div>
        </div>
    </StudentPortalLayout>
</template>
