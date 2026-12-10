<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Eye,
    Plus,
    Save,
    Send,
    ShieldCheck,
    Trash2,
} from '@lucide/vue';
import { computed } from 'vue';
import '../../../../css/keystone-practice-centre.css';

defineOptions({ layout: [] });
type Option = { option_key: string; content: string };
type AuditEvent = {
    action: string;
    from_status: string | null;
    to_status: string | null;
    version_number: number | null;
    actor: string | null;
    created_at: string;
};
type Question = {
    id: number;
    grade: string;
    subject: string;
    topic: string;
    difficulty: string;
    collection_name: string;
    source_label: string;
    status: string;
    version_number: number;
    school_grade_id: number;
    subject_id: number;
    question_type: string;
    source_type: string;
    source_reference: string | null;
    rights_verified: boolean;
    prompt: string | null;
    explanation: string | null;
    correct_option_key: string | null;
    options: Option[];
    events: AuditEvent[];
};
const props = defineProps<{
    question: Question | null;
    grades: { id: number; name: string }[];
    subjects: { id: number; name: string }[];
}>();
const editing = computed(() => props.question !== null);
const form = useForm({
    school_grade_id: props.question?.school_grade_id ?? '',
    subject_id: props.question?.subject_id ?? '',
    topic: props.question?.topic ?? '',
    difficulty: props.question?.difficulty ?? 'medium',
    question_type: 'objective',
    collection_name: props.question?.collection_name ?? '',
    source_type: props.question?.source_type ?? 'keystone_original',
    source_label: props.question?.source_label ?? 'KEYSTONE PRACTICE QUESTIONS',
    source_reference: props.question?.source_reference ?? '',
    rights_verified: props.question?.rights_verified ?? false,
    prompt: props.question?.prompt ?? '',
    explanation: props.question?.explanation ?? '',
    correct_option_key: props.question?.correct_option_key ?? 'A',
    options: props.question?.options?.length
        ? props.question.options.map((option) => ({ ...option }))
        : [
              { option_key: 'A', content: '' },
              { option_key: 'B', content: '' },
              { option_key: 'C', content: '' },
              { option_key: 'D', content: '' },
          ],
});
function save(): void {
    if (editing.value)
        form.put(`/staff/practice-questions/${props.question?.id}`);
    else form.post('/staff/practice-questions');
}
function addOption(): void {
    if (form.options.length >= 8) return;
    form.options.push({
        option_key: String.fromCharCode(65 + form.options.length),
        content: '',
    });
}
function removeOption(index: number): void {
    if (form.options.length <= 2) return;
    form.options.splice(index, 1);
    form.options.forEach((option, optionIndex) => {
        option.option_key = String.fromCharCode(65 + optionIndex);
    });
    if (
        !form.options.some(
            (option) => option.option_key === form.correct_option_key,
        )
    )
        form.correct_option_key = form.options[0]?.option_key ?? 'A';
}
function action(path: string): void {
    if (props.question)
        router.post(`/staff/practice-questions/${props.question.id}/${path}`);
}
</script>

<template>
    <Head
        :title="
            editing
                ? 'Edit Practice Question | Keystone'
                : 'New Practice Question | Keystone'
        "
    />
    <div class="kpc-staff-shell">
        <header class="kpc-staff-header">
            <Link href="/staff/practice-questions" class="kpc-staff-brand"
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="42"
                    height="44"
                    alt=""
                /><span
                    ><strong>KEYSTONE</strong
                    ><small>PRACTICE CENTRE</small></span
                ></Link
            ><Link href="/staff/practice-questions" class="ksw__text-link"
                ><ArrowLeft :size="15" aria-hidden="true" /> Question
                register</Link
            >
        </header>
        <main class="kpc-staff-main">
            <section class="kpc-staff-hero">
                <div>
                    <p class="ksw__eyebrow">
                        <ShieldCheck :size="15" aria-hidden="true" />
                        {{
                            editing
                                ? `VERSION ${question?.version_number}`
                                : 'DRAFT QUESTION'
                        }}
                    </p>
                    <h1>
                        {{
                            editing
                                ? 'Refine a practice question'
                                : 'Prepare a practice question'
                        }}
                    </h1>
                    <p>
                        Every question is reviewed independently before it is
                        discoverable by students.
                    </p>
                </div>
                <span v-if="question" class="kpc-status-pill">{{
                    question.status
                }}</span>
            </section>
            <form class="kpc-editor" @submit.prevent="save">
                <section class="kpc-editor-panel">
                    <header>
                        <p class="ksw__eyebrow">ACADEMIC SCOPE</p>
                        <h2>Where does this belong?</h2>
                    </header>
                    <div class="kpc-editor-grid">
                        <label class="kpc-field"
                            ><span>Grade</span
                            ><select v-model="form.school_grade_id" required>
                                <option value="" disabled>Select grade</option>
                                <option
                                    v-for="grade in grades"
                                    :key="grade.id"
                                    :value="grade.id"
                                >
                                    {{ grade.name }}
                                </option>
                            </select></label
                        ><label class="kpc-field"
                            ><span>Subject</span
                            ><select v-model="form.subject_id" required>
                                <option value="" disabled>
                                    Select subject
                                </option>
                                <option
                                    v-for="subject in subjects"
                                    :key="subject.id"
                                    :value="subject.id"
                                >
                                    {{ subject.name }}
                                </option>
                            </select></label
                        ><label class="kpc-field"
                            ><span>Topic</span
                            ><input
                                v-model="form.topic"
                                required
                                maxlength="160"
                                placeholder="e.g. Linear equations" /></label
                        ><label class="kpc-field"
                            ><span>Difficulty</span
                            ><select v-model="form.difficulty">
                                <option value="easy">Easy</option>
                                <option value="medium">Medium</option>
                                <option value="hard">Hard</option>
                            </select></label
                        ><label class="kpc-field kpc-field--wide"
                            ><span>Practice collection</span
                            ><input
                                v-model="form.collection_name"
                                required
                                maxlength="160"
                                placeholder="e.g. Algebra Foundations"
                        /></label>
                    </div>
                </section>
                <section class="kpc-editor-panel">
                    <header>
                        <p class="ksw__eyebrow">QUESTION CONTENT</p>
                        <h2>Write the objective question</h2>
                    </header>
                    <label class="kpc-field"
                        ><span>Question text</span
                        ><textarea
                            v-model="form.prompt"
                            required
                            rows="5"
                            maxlength="10000"
                            placeholder="Write the question clearly."
                        ></textarea>
                    </label>
                    <div class="kpc-options-editor">
                        <div class="kpc-options-editor__head">
                            <h3>Answer options</h3>
                            <button
                                class="kpc-inline-button"
                                type="button"
                                @click="addOption"
                            >
                                <Plus :size="15" aria-hidden="true" /> Add
                                option
                            </button>
                        </div>
                        <div
                            v-for="(option, index) in form.options"
                            :key="option.option_key"
                            class="kpc-option-edit"
                        >
                            <strong>{{ option.option_key }}</strong
                            ><input
                                v-model="option.content"
                                required
                                maxlength="5000"
                                :aria-label="`Option ${option.option_key}`"
                            /><button
                                v-if="form.options.length > 2"
                                type="button"
                                :aria-label="`Remove option ${option.option_key}`"
                                @click="removeOption(index)"
                            >
                                <Trash2 :size="16" aria-hidden="true" />
                            </button>
                        </div>
                        <label class="kpc-field"
                            ><span>Correct answer</span
                            ><select v-model="form.correct_option_key" required>
                                <option
                                    v-for="option in form.options"
                                    :key="option.option_key"
                                    :value="option.option_key"
                                >
                                    Option {{ option.option_key }}
                                </option>
                            </select></label
                        >
                    </div>
                    <label class="kpc-field"
                        ><span>Worked explanation</span
                        ><textarea
                            v-model="form.explanation"
                            rows="4"
                            maxlength="20000"
                            placeholder="Explain the reasoning students should see after submitting."
                        ></textarea>
                    </label>
                </section>
                <section class="kpc-editor-panel">
                    <header>
                        <p class="ksw__eyebrow">SOURCE AND RIGHTS</p>
                        <h2>Keep provenance clear</h2>
                    </header>
                    <div class="kpc-editor-grid">
                        <label class="kpc-field"
                            ><span>Source type</span
                            ><select v-model="form.source_type">
                                <option value="keystone_original">
                                    Keystone original
                                </option>
                                <option value="verified_past_question">
                                    Verified past question
                                </option>
                            </select></label
                        ><label class="kpc-field"
                            ><span>Source label</span
                            ><input
                                v-model="form.source_label"
                                required
                                maxlength="180"
                                :readonly="
                                    form.source_type === 'keystone_original'
                                " /></label
                        ><label class="kpc-field kpc-field--wide"
                            ><span>Provenance reference</span
                            ><input
                                v-model="form.source_reference"
                                maxlength="500"
                                placeholder="Archive reference, publisher or rights note"
                        /></label>
                    </div>
                    <label class="kpc-check"
                        ><input
                            v-model="form.rights_verified"
                            type="checkbox"
                        /><span
                            ><strong
                                >I confirm the source and publication rights
                                have been checked.</strong
                            ><small
                                >Questions cannot move to review or publication
                                without this confirmation.</small
                            ></span
                        ></label
                    >
                </section>
                <p
                    v-if="Object.keys(form.errors).length"
                    class="kpc-error"
                    role="alert"
                >
                    {{ Object.values(form.errors)[0] }}
                </p>
                <div class="kpc-editor-actions">
                    <button
                        class="ksw__button ksw__button--royal"
                        type="submit"
                        :disabled="form.processing"
                    >
                        <Save :size="16" aria-hidden="true" />
                        {{
                            editing ? 'Save new version' : 'Save draft'
                        }}</button
                    ><Link
                        v-if="question"
                        :href="`/staff/practice-questions/${question.id}/preview`"
                        class="ksw__button ksw__button--outline"
                        ><Eye :size="16" aria-hidden="true" /> Preview</Link
                    ><button
                        v-if="question && question.status === 'draft'"
                        class="ksw__button ksw__button--gold"
                        type="button"
                        @click="action('submit-review')"
                    >
                        <Send :size="16" aria-hidden="true" /> Submit for review
                    </button>
                </div>
            </form>
            <section v-if="question?.events.length" class="kpc-audit">
                <header>
                    <p class="ksw__eyebrow">AUDIT TRAIL</p>
                    <h2>Publication history</h2>
                </header>
                <div
                    v-for="event in question.events"
                    :key="`${event.action}-${event.created_at}`"
                >
                    <span>{{ event.action.replaceAll('_', ' ') }}</span
                    ><small
                        >v{{ event.version_number ?? '—' }} ·
                        {{ event.actor ?? 'System' }} ·
                        {{ new Date(event.created_at).toLocaleString() }}</small
                    >
                </div>
            </section>
        </main>
    </div>
</template>
