<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    BookOpenCheck,
    ChevronRight,
    FilePlus2,
    ShieldCheck,
} from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import '../../../../css/keystone-examination-builder.css';
defineOptions({ layout: [] });
interface Offering {
    id: number;
    session: string;
    grade: string;
    subject: string;
    subject_code: string | null;
}
interface Draft {
    id: number;
    title: string;
    type: string;
    response_mode: 'digital' | 'hybrid';
    duration_minutes: number;
    state: string;
    revision_number: number;
    session: string;
    grade: string;
    subject: string;
    updated_at: string | null;
}
const props = defineProps<{
    teacher: { first_name: string; full_name: string };
    offerings: Offering[];
    drafts: Draft[];
}>();
const session = ref('');
const grade = ref('');
const sessions = computed(() => [
    ...new Set(props.offerings.map((item) => item.session)),
]);
const grades = computed(() => [
    ...new Set(
        props.offerings
            .filter((item) => !session.value || item.session === session.value)
            .map((item) => item.grade),
    ),
]);
const subjects = computed(() =>
    props.offerings.filter(
        (item) => item.session === session.value && item.grade === grade.value,
    ),
);
const form = useForm({
    academic_offering_id: '',
    examination_type: 'Midterm',
    response_mode: 'digital',
    title: '',
    duration_minutes: 60,
    expected_objective_count: 20,
    expected_theory_count: 5,
    expected_total_marks: 100,
});
watch(session, () => {
    grade.value = '';
    form.academic_offering_id = '';
});
watch(grade, () => {
    form.academic_offering_id = '';
});
function midterm(): void {
    form.examination_type = 'Midterm';
    form.expected_objective_count = 20;
    form.expected_theory_count = 5;
}
function submit(): void {
    form.post('/teacher/examinations');
}
function stateLabel(value: string): string {
    return value.replaceAll('_', ' ');
}
</script>
<template>
    <Head title="Teacher Examination Builder | Keystone British Schools" />
    <div class="kex">
        <a class="kex__skip" href="#examination-content"
            >Skip to examination builder</a
        >
        <header class="kex__top">
            <Link href="/teacher" class="kex__brand"
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="44"
                    height="48"
                    alt=""
                /><span
                    ><strong>KEYSTONE</strong
                    ><small>TEACHER EXAMINATIONS</small></span
                ></Link
            ><Link href="/teacher"
                ><ArrowLeft :size="17" aria-hidden="true" />Teacher
                workspace</Link
            >
        </header>
        <main id="examination-content" class="kex__page" tabindex="-1">
            <section class="kex__hero">
                <p class="kex__eyebrow">AUTHORIZED EXAMINATION AUTHORING</p>
                <h1>Create with <em>accuracy.</em></h1>
                <p>
                    Build drafts only for your active teaching assignments. This
                    phase prepares papers for administrative review; it does not
                    approve, publish, schedule or expose questions to students.
                </p>
            </section>
            <div class="kex__layout">
                <section class="kex__panel" aria-labelledby="create-title">
                    <div class="kex__heading">
                        <FilePlus2 aria-hidden="true" />
                        <div>
                            <p class="kex__eyebrow">NEW DRAFT</p>
                            <h2 id="create-title">Examination details</h2>
                        </div>
                    </div>
                    <div v-if="!offerings.length" class="kex__empty">
                        <ShieldCheck aria-hidden="true" />
                        <div>
                            <strong>No active teaching assignments.</strong>
                            <p>
                                An authorized session, grade and subject
                                assignment is required before you can create an
                                examination.
                            </p>
                        </div>
                    </div>
                    <form v-else @submit.prevent="submit">
                        <div class="kex__fields">
                            <label
                                >Academic session<select
                                    v-model="session"
                                    required
                                >
                                    <option value="">Select session</option>
                                    <option
                                        v-for="item in sessions"
                                        :key="item"
                                    >
                                        {{ item }}
                                    </option>
                                </select></label
                            ><label
                                >Assigned grade<select
                                    v-model="grade"
                                    required
                                    :disabled="!session"
                                >
                                    <option value="">Select grade</option>
                                    <option v-for="item in grades" :key="item">
                                        {{ item }}
                                    </option>
                                </select></label
                            ><label
                                >Assigned subject<select
                                    v-model="form.academic_offering_id"
                                    required
                                    :disabled="!grade"
                                >
                                    <option value="">Select subject</option>
                                    <option
                                        v-for="item in subjects"
                                        :key="item.id"
                                        :value="String(item.id)"
                                    >
                                        {{ item.subject
                                        }}{{
                                            item.subject_code
                                                ? ` (${item.subject_code})`
                                                : ''
                                        }}
                                    </option>
                                </select></label
                            >
                        </div>
                        <label
                            >Examination title<input
                                v-model="form.title"
                                required
                                maxlength="180"
                                placeholder="e.g. JS1 English Midterm Examination"
                        /></label>
                        <div class="kex__fields">
                            <label
                                >Examination type<input
                                    v-model="form.examination_type"
                                    required
                                    maxlength="40" /></label
                            ><label
                                >Duration (minutes)<input
                                    v-model.number="form.duration_minutes"
                                    type="number"
                                    min="5"
                                    max="480"
                                    required /></label
                            ><button
                                type="button"
                                class="kex__secondary"
                                @click="midterm"
                            >
                                Use midterm template
                            </button>
                        </div>
                        <label>Response mode<select v-model="form.response_mode" required><option value="digital">Digital objective + digital theory</option><option value="hybrid">Hybrid objective + paper theory</option></select><small>Hybrid mode keeps theory on approved paper and requires teacher mark entry after the script is received.</small></label>
                        <div class="kex__fields">
                            <label
                                >Objective count<input
                                    v-model.number="
                                        form.expected_objective_count
                                    "
                                    type="number"
                                    min="0"
                                    max="200"
                                    required /></label
                            ><label
                                >Theory count<input
                                    v-model.number="form.expected_theory_count"
                                    type="number"
                                    min="0"
                                    max="50"
                                    required
                                /><small
                                    >Midterm supports 4–5 theory
                                    questions.</small
                                ></label
                            ><label
                                >Total marks<input
                                    v-model.number="form.expected_total_marks"
                                    type="number"
                                    min="0.5"
                                    max="1000"
                                    step="0.5"
                                    required
                            /></label>
                        </div>
                        <div
                            v-if="Object.keys(form.errors).length"
                            class="kex__errors"
                            role="alert"
                        >
                            <strong>Correct these details:</strong>
                            <ul>
                                <li v-for="error in form.errors" :key="error">
                                    {{ error }}
                                </li>
                            </ul>
                        </div>
                        <button
                            class="kex__primary"
                            :disabled="form.processing"
                        >
                            <FilePlus2 :size="18" aria-hidden="true" />{{
                                form.processing
                                    ? 'Creating draft…'
                                    : 'Create examination draft'
                            }}
                        </button>
                    </form>
                </section>
                <aside class="kex__panel kex__guide">
                    <BookOpenCheck aria-hidden="true" />
                    <p class="kex__eyebrow">WORD IMPORT CONTRACT</p>
                    <h2>Template first.</h2>
                    <p>
                        DOCX import accepts the documented Keystone template.
                        Every extraction is a review aid—not proof of
                        correctness.
                    </p>
                    <ol>
                        <li>Upload a private `.docx` file.</li>
                        <li>Review questions, answers, marks and warnings.</li>
                        <li>Confirm the import explicitly.</li>
                        <li>Correct and validate before submission.</li>
                    </ol>
                    <p>
                        <strong>Authoring guide:</strong>
                        <code>docs/KEYSTONE_EXAMINATION_WORD_TEMPLATE.md</code>
                    </p>
                </aside>
            </div>
            <section class="kex__drafts" aria-labelledby="drafts-title">
                <div class="kex__section-head">
                    <div>
                        <p class="kex__eyebrow">MY EXAMINATIONS</p>
                        <h2 id="drafts-title">Draft register</h2>
                    </div>
                    <span
                        >{{ drafts.length }}
                        {{ drafts.length === 1 ? 'paper' : 'papers' }}</span
                    >
                </div>
                <div v-if="drafts.length" class="kex__draft-list">
                    <Link
                        v-for="draft in drafts"
                        :key="draft.id"
                        :href="`/teacher/examinations/${draft.id}/edit`"
                        ><span class="kex__state">{{
                            stateLabel(draft.state)
                        }}</span>
                        <div>
                            <h3>{{ draft.title }}</h3>
                            <p>
                                {{ draft.session }} · {{ draft.grade }} ·
                                {{ draft.subject }}
                            </p>
                            <small
                                >{{ draft.type }} ·
                                {{ draft.response_mode === 'hybrid' ? 'hybrid paper theory' : 'digital theory' }} ·
                                {{ draft.duration_minutes }} minutes · revision
                                {{ draft.revision_number }}</small
                            >
                        </div>
                        <ChevronRight aria-hidden="true"
                    /></Link>
                </div>
                <div v-else class="kex__empty">
                    <FilePlus2 aria-hidden="true" />
                    <div>
                        <strong>No examination drafts yet.</strong>
                        <p>
                            Create the first draft from an active assignment.
                            Nothing is visible to students.
                        </p>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>
