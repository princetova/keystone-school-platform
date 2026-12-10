<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    ClipboardList,
    GraduationCap,
    ShieldCheck,
} from '@lucide/vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
} from '../../types/student-workspace';

defineOptions({ layout: [] });

defineProps<{
    student: StudentIdentity;
    academic_context: AcademicContext;
    assignments: { status: 'not_available'; items: [] };
}>();
</script>

<template>
    <Head title="Assignments | Keystone British Schools" />

    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="assignments"
        page-kicker="ASSIGNMENTS"
        page-title="Assignment workspace"
    >
        <section class="ksas-empty" aria-labelledby="assignments-title">
            <div class="ksas-empty__mark">
                <ClipboardList :size="36" aria-hidden="true" />
            </div>
            <p class="ksw__eyebrow">HONEST AVAILABILITY</p>
            <h1 id="assignments-title">Assignments are not connected yet.</h1>
            <p>
                Keystone currently records which teachers are assigned to
                subjects, but it does not yet have an approved workflow for
                teachers to publish homework or for students to submit work. No
                assignment data has been invented.
            </p>
            <div class="ksas-empty__boundary">
                <ShieldCheck :size="20" aria-hidden="true" />
                <span
                    ><strong>Your access remains protected.</strong> Future
                    assignments will be limited to your verified class, subjects
                    and deadlines.</span
                >
            </div>
            <div class="ksas-empty__actions">
                <Link
                    href="/student/academics"
                    class="ksw__button ksw__button--royal"
                >
                    <GraduationCap :size="18" aria-hidden="true" />
                    Browse my subjects
                    <ArrowRight :size="16" aria-hidden="true" />
                </Link>
                <Link href="/student" class="ksw__text-link"
                    >Return to dashboard</Link
                >
            </div>
        </section>
    </StudentPortalLayout>
</template>
