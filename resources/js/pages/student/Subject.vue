<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    BookOpenCheck,
    FileText,
    ShieldCheck,
    UserRound,
} from '@lucide/vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
    StudentSubject,
} from '../../types/student-workspace';

defineOptions({ layout: [] });

defineProps<{
    student: StudentIdentity;
    academic_context: AcademicContext;
    subject: StudentSubject;
    resources: {
        status: 'not_available' | 'available';
        items: { id: number; title: string; topic: string; published_at: string | null }[];
    };
}>();
</script>

<template>
    <Head :title="`${subject.name} | Keystone British Schools`" />

    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="academics"
        page-kicker="MY SUBJECTS"
        :page-title="subject.name"
    >
        <Link href="/student/academics" class="ksw__back-link">
            <ArrowLeft :size="16" aria-hidden="true" />
            Back to all subjects
        </Link>

        <section class="kss-hero" aria-labelledby="subject-title">
            <div>
                <p class="ksw__eyebrow">
                    {{ subject.code ?? 'VERIFIED SUBJECT' }}
                </p>
                <h1 id="subject-title">{{ subject.name }}</h1>
                <p>
                    This subject is available because it belongs to your
                    verified
                    {{ academic_context.grade.label }} enrollment for
                    {{ academic_context.session.label }}.
                </p>
            </div>
            <span
                ><ShieldCheck :size="20" aria-hidden="true" /> Authorized
                offering</span
            >
        </section>

        <div class="kss-grid">
            <section class="kss-teachers" aria-labelledby="teachers-title">
                <header>
                    <UserRound :size="24" aria-hidden="true" />
                    <div>
                        <p class="ksw__eyebrow">TEACHING CONNECTION</p>
                        <h2 id="teachers-title">Assigned teacher</h2>
                    </div>
                </header>
                <ul v-if="subject.teachers.length">
                    <li v-for="teacher in subject.teachers" :key="teacher.id">
                        <span>{{ teacher.name[0] }}</span
                        ><strong>{{ teacher.name }}</strong
                        ><small>School-authorized teacher</small>
                    </li>
                </ul>
                <div v-else class="ksw__empty">
                    <h3>No teacher assigned yet</h3>
                    <p>
                        The school has not connected an active teaching
                        assignment to this offering.
                    </p>
                </div>
            </section>

            <section class="kss-resources" aria-labelledby="resources-title">
                <header>
                    <BookOpenCheck :size="24" aria-hidden="true" />
                    <div>
                        <p class="ksw__eyebrow">SUBJECT RESOURCES</p>
                        <h2 id="resources-title">Learning materials</h2>
                    </div>
                </header>
                <div v-if="resources.items.length" class="ksw__empty ksw__empty--bordered">
                    <Link v-for="lesson in resources.items" :key="lesson.id" :href="`/student/lessons/${lesson.id}`" class="ksw__text-link">
                        {{ lesson.title }} · {{ lesson.topic }} <ArrowRight :size="16" aria-hidden="true" />
                    </Link>
                </div>
                <div v-else class="ksw__empty ksw__empty--bordered">
                    <h3>No approved resources yet</h3>
                    <p>
                        Lesson notes, worksheets and downloads are not displayed
                        until an authorized publishing and access model is
                        available.
                    </p>
                </div>
            </section>
        </div>

        <section class="kss-next">
            <div>
                <p class="ksw__eyebrow">KEEP MOVING</p>
                <h2>Continue in your authorized workspace.</h2>
            </div>
            <div>
                <Link
                    href="/student/assignments"
                    class="ksw__button ksw__button--royal"
                    >Assignments <ArrowRight :size="16" aria-hidden="true"
                /></Link>
                <Link href="/student/examinations" class="ksw__text-link"
                    ><FileText :size="16" aria-hidden="true" /> Examination
                    centre</Link
                >
            </div>
        </section>
    </StudentPortalLayout>
</template>
