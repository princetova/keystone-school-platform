<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    CalendarClock,
    ClipboardList,
    ShieldCheck,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type {
    AcademicContext,
    StudentIdentity,
} from '../../types/student-workspace';
import type {
    AssignmentListItem,
    SubmissionStatus,
} from '../../types/assignment-workspace';
import '../../../css/keystone-assignments.css';

defineOptions({ layout: [] });
const props = defineProps<{
    status: string | null;
    student: StudentIdentity;
    academic_context: AcademicContext;
    assignments: AssignmentListItem[];
}>();
const filter = ref<'all' | 'open' | 'submitted' | 'reviewed'>('all');
const filters = ['all', 'open', 'submitted', 'reviewed'] as const;
const visible = computed(() =>
    props.assignments.filter((item) => {
        if (filter.value === 'all') return true;
        if (filter.value === 'open')
            return ['not_submitted', 'draft'].includes(item.status ?? '');
        if (filter.value === 'submitted')
            return ['submitted', 'under_review'].includes(item.status ?? '');
        return item.status === 'reviewed';
    }),
);
const labels: Record<SubmissionStatus, string> = {
    not_submitted: 'Not submitted',
    draft: 'Draft in progress',
    submitted: 'Submitted',
    under_review: 'Under review',
    reviewed: 'Reviewed',
    overdue: 'Overdue',
};
const formatDate = (value: string): string =>
    new Intl.DateTimeFormat('en-NG', {
        dateStyle: 'medium',
        timeStyle: 'short',
        timeZone: 'Africa/Lagos',
    }).format(new Date(value));
</script>

<template>
    <Head title="My Assignments | Keystone British Schools" />
    <StudentPortalLayout
        :student="student"
        :academic-context="academic_context"
        active="assignments"
        page-kicker="ASSIGNMENTS"
        page-title="My assignment workspace"
    >
        <div class="ksa ksa--student">
            <div v-if="status" class="ksa__notice" role="status">
                <ShieldCheck :size="19" aria-hidden="true" />{{ status }}
            </div>
            <header class="ksa__hero">
                <div>
                    <p class="ksa__eyebrow">MY ASSIGNMENTS</p>
                    <h1>Stay clear on what comes next.</h1>
                    <p>
                        Open each brief, save private draft work and submit only
                        when you are ready. Server-confirmed submissions are
                        preserved.
                    </p>
                </div>
                <div class="ksa__hero-stat">
                    <ClipboardList :size="28" aria-hidden="true" /><strong>{{
                        assignments.length
                    }}</strong
                    ><span
                        >published task{{
                            assignments.length === 1 ? '' : 's'
                        }}</span
                    >
                </div>
            </header>
            <section
                class="ksa__panel ksa__panel--wide"
                aria-labelledby="my-assignments-title"
            >
                <div class="ksa__section-head">
                    <div>
                        <p class="ksa__eyebrow">CURRENT WORK</p>
                        <h2 id="my-assignments-title">Assignment register</h2>
                    </div>
                    <CalendarClock :size="25" aria-hidden="true" />
                </div>
                <div class="ksa__filters" aria-label="Filter assignments">
                    <button
                        v-for="option in filters"
                        :key="option"
                        type="button"
                        :class="{ 'is-active': filter === option }"
                        :aria-pressed="filter === option"
                        @click="filter = option"
                    >
                        {{ option }}
                    </button>
                </div>
                <div v-if="visible.length" class="ksa__student-list">
                    <Link
                        v-for="assignment in visible"
                        :key="assignment.id"
                        :href="`/student/assignments/${assignment.id}`"
                        class="ksa__student-row"
                    >
                        <span
                            class="ksa__submission-state"
                            :data-state="assignment.status"
                            >{{
                                labels[assignment.status ?? 'not_submitted']
                            }}</span
                        >
                        <div>
                            <p>{{ assignment.subject }}</p>
                            <strong>{{ assignment.title }}</strong
                            ><small
                                >{{ assignment.term }} ·
                                {{ assignment.session }}</small
                            >
                        </div>
                        <div class="ksa__row-meta">
                            <span>Due</span
                            ><strong>{{
                                formatDate(assignment.due_at)
                            }}</strong>
                        </div>
                        <ArrowRight :size="19" aria-hidden="true" />
                    </Link>
                </div>
                <div v-else class="ksa__empty">
                    <ClipboardList :size="30" aria-hidden="true" />
                    <h3>
                        {{
                            assignments.length
                                ? 'No assignments match this filter.'
                                : 'No published assignments yet.'
                        }}
                    </h3>
                    <p>
                        {{
                            assignments.length
                                ? 'Choose another status to continue.'
                                : 'Assignments for your verified enrollment will appear here after a teacher publishes them.'
                        }}
                    </p>
                </div>
            </section>
        </div>
    </StudentPortalLayout>
</template>
