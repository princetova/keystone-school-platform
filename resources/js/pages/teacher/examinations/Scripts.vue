<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, ClipboardCheck, Inbox, ShieldCheck } from '@lucide/vue';
import TeacherPortalLayout from '../../../layouts/teacher/TeacherPortalLayout.vue';
import '../../../../css/keystone-examination-scripts.css';

defineOptions({ layout: [] });

defineProps<{
    teacher: { first_name: string; full_name: string; email: string };
    scripts: Array<{
        id: number;
        title: string;
        subject: string;
        grade: string;
        session: string;
        student: string;
        registration_number: string | null;
        submitted_at: string | null;
        submission_reason: string | null;
        response_mode: 'digital' | 'hybrid';
        marking_status: string;
        objective_total: string | null;
        theory_status: string;
    }>;
}>();

function label(value: string): string {
    return value.replaceAll('_', ' ');
}
</script>

<template>
    <Head title="Submitted Examination Scripts | Keystone British Schools" />
    <TeacherPortalLayout
        :teacher="teacher"
        active="examinations"
        page-title="Submitted scripts"
    >
        <div class="kescripts">
            <section class="kescripts__hero">
                <div>
                    <p class="kescripts__eyebrow">
                        AUTHORIZED SCRIPT MANAGEMENT
                    </p>
                    <h1>Read the work. <em>Mark with care.</em></h1>
                    <p>
                        Submitted scripts from your active teaching assignments,
                        with objective marking status and digital or paper-theory
                        assessment state.
                    </p>
                </div>
                <div class="kescripts__hero-mark" aria-hidden="true">
                    <ClipboardCheck :size="30" />
                    <span>SERVER<br />CONFIRMED</span>
                </div>
            </section>

            <section class="kescripts__notice" aria-label="Marking boundary">
                <ShieldCheck :size="20" aria-hidden="true" />
                <p>
                    Objective marks are calculated from the immutable approved
                    examination version. Digital papers use question-level
                    theory marking; hybrid papers use a controlled paper-score
                    assessment.
                </p>
            </section>

            <section class="kescripts__panel" aria-labelledby="scripts-title">
                <div class="kescripts__panel-head">
                    <div>
                        <p class="kescripts__eyebrow">YOUR ASSIGNMENTS</p>
                        <h2 id="scripts-title">Submitted scripts</h2>
                    </div>
                    <span class="kescripts__count"
                        >{{ scripts.length }} scripts</span
                    >
                </div>

                <div v-if="!scripts.length" class="kescripts__empty">
                    <Inbox :size="28" aria-hidden="true" />
                    <strong>No submitted scripts yet.</strong>
                    <p>
                        Scripts appear here only after an eligible student has
                        completed an examination assigned to you.
                    </p>
                </div>

                <div v-else class="kescripts__table-wrap">
                    <table>
                        <caption class="sr-only">
                            Submitted examination scripts
                        </caption>
                        <thead>
                            <tr>
                                <th scope="col">Student / paper</th>
                                <th scope="col">Class and subject</th>
                                <th scope="col">Objective marking</th>
                                <th scope="col">Theory</th>
                                <th scope="col">
                                    <span class="sr-only">Open</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="script in scripts" :key="script.id">
                                <td>
                                    <strong>{{ script.student }}</strong>
                                    <small>{{
                                        script.registration_number
                                    }}</small>
                                    <span>{{ script.title }}</span>
                                    <small>{{ script.response_mode === 'hybrid' ? 'ONLINE OBJECTIVE + PAPER THEORY' : 'DIGITAL OBJECTIVE + THEORY' }}</small>
                                </td>
                                <td>
                                    <strong>{{ script.subject }}</strong>
                                    <small
                                        >{{ script.grade }} ·
                                        {{ script.session }}</small
                                    >
                                </td>
                                <td>
                                    <span
                                        class="kescripts__status"
                                        :class="`is-${script.marking_status}`"
                                    >
                                        {{ label(script.marking_status) }}
                                    </span>
                                    <small
                                        v-if="script.objective_total !== null"
                                        >{{
                                            script.objective_total
                                        }}
                                        marks</small
                                    >
                                </td>
                                <td>
                                    <span
                                        class="kescripts__status"
                                        :class="`is-${script.theory_status}`"
                                    >
                                        {{ label(script.theory_status) }}
                                    </span>
                                </td>
                                <td>
                                    <Link
                                        class="kescripts__open"
                                        :href="`/teacher/examinations/scripts/${script.id}`"
                                    >
                                        Open
                                        <ArrowRight
                                            :size="16"
                                            aria-hidden="true"
                                        />
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </TeacherPortalLayout>
</template>
