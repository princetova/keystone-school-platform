<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    ArrowDown,
    ArrowLeft,
    ArrowUp,
    CheckCircle2,
    FileCheck2,
    FileText,
    Plus,
    Save,
    Send,
    ShieldAlert,
    Trash2,
    UploadCloud,
} from '@lucide/vue';
import { computed, reactive, ref } from 'vue';
import '../../../../css/keystone-examination-builder.css';

defineOptions({ layout: [] });

interface Option {
    [key: string]: string | number | undefined;
    id?: number;
    option_key: string;
    content: string;
}
interface Question {
    id: number;
    parent_question_id: number | null;
    question_type: string;
    sequence: number;
    number_label: string;
    prompt: string;
    marks: string;
    correct_option_key: string | null;
    source: string;
    import_warning: string | null;
    options: Option[];
}
interface ImportJob {
    id: string;
    filename: string;
    status: string;
    warnings: string[];
    errors: string[];
    parsed_questions: Array<Record<string, unknown>>;
    assets: Array<{ name: string; type: string; warning: string }>;
    confirmed_at: string | null;
}
interface QuestionEdit {
    number_label: string;
    prompt: string;
    marks: number;
    correct_option_key: string;
    options: Option[];
}

const props = defineProps<{
    status: string | null;
    can_edit: boolean;
    draft: {
        id: number;
        title: string;
        examination_type: string;
        response_mode: 'digital' | 'hybrid';
        duration_minutes: number;
        expected_objective_count: number;
        expected_theory_count: number;
        expected_total_marks: string;
        state: string;
        revision_number: number;
        submitted_at: string | null;
        offering: { session: string; grade: string; subject: string };
    };
    questions: Question[];
    imports: ImportJob[];
    validation_errors: string[];
    revisions: Array<{ number: number; reason: string; created_at: string }>;
    review_events: Array<{
        action: string;
        reason: string | null;
        to_state: string;
        created_at: string;
    }>;
}>();

const metadata = useForm({
    examination_type: props.draft.examination_type,
    response_mode: props.draft.response_mode,
    title: props.draft.title,
    duration_minutes: props.draft.duration_minutes,
    expected_objective_count: props.draft.expected_objective_count,
    expected_theory_count: props.draft.expected_theory_count,
    expected_total_marks: Number(props.draft.expected_total_marks),
});
const question = useForm({
    parent_question_id: '' as string | number,
    question_type: 'objective',
    number_label: '',
    prompt: '',
    marks: 1,
    correct_option_key: 'A',
    options: [
        { option_key: 'A', content: '' },
        { option_key: 'B', content: '' },
        { option_key: 'C', content: '' },
        { option_key: 'D', content: '' },
    ] as Option[],
});
const upload = useForm<{ document: File | null }>({ document: null });
const edits = reactive<Record<number, QuestionEdit>>({});

for (const item of props.questions) {
    edits[item.id] = {
        number_label: item.number_label,
        prompt: item.prompt,
        marks: Number(item.marks),
        correct_option_key: item.correct_option_key ?? '',
        options: item.options.map((option) => ({ ...option })),
    };
}

const orderedRoots = ref(
    props.questions
        .filter((item) => item.parent_question_id === null)
        .sort((a, b) => a.sequence - b.sequence),
);
const theoryParents = computed(() =>
    props.questions.filter(
        (item) =>
            item.question_type === 'theory' && item.parent_question_id === null,
    ),
);
const totalMarks = computed(() =>
    props.questions.reduce((sum, item) => sum + Number(item.marks), 0),
);

function subquestions(parentId: number): Question[] {
    return props.questions
        .filter((candidate) => candidate.parent_question_id === parentId)
        .sort((a, b) => a.sequence - b.sequence);
}
function normalizeOptionKeys(options: Option[]): void {
    options.forEach((option, index) => {
        option.option_key = String.fromCharCode(65 + index);
    });
}
function resetQuestionType(): void {
    if (question.question_type === 'theory') {
        question.correct_option_key = '';
        question.options = [];
    } else if (!question.options.length) {
        question.options = [
            { option_key: 'A', content: '' },
            { option_key: 'B', content: '' },
        ];
    }
}
function addOption(): void {
    if (question.options.length < 8)
        question.options.push({
            option_key: String.fromCharCode(65 + question.options.length),
            content: '',
        });
}
function removeNewOption(index: number): void {
    question.options.splice(index, 1);
    normalizeOptionKeys(question.options);
    if (
        !question.options.some(
            (option) => option.option_key === question.correct_option_key,
        )
    )
        question.correct_option_key = question.options[0]?.option_key ?? '';
}
function addEditOption(item: Question): void {
    const edit = edits[item.id];
    if (edit.options.length < 8)
        edit.options.push({
            option_key: String.fromCharCode(65 + edit.options.length),
            content: '',
        });
}
function removeEditOption(item: Question, index: number): void {
    const edit = edits[item.id];
    if (edit.options.length <= 2) return;
    edit.options.splice(index, 1);
    normalizeOptionKeys(edit.options);
    if (
        !edit.options.some(
            (option) => option.option_key === edit.correct_option_key,
        )
    )
        edit.correct_option_key = edit.options[0]?.option_key ?? '';
}
function createQuestion(): void {
    question.post(`/teacher/examinations/${props.draft.id}/questions`, {
        preserveScroll: true,
        onSuccess: () => question.reset('number_label', 'prompt'),
    });
}
function saveQuestion(item: Question): void {
    router.put(
        `/teacher/examinations/${props.draft.id}/questions/${item.id}`,
        {
            ...edits[item.id],
            question_type: item.question_type,
            parent_question_id: item.parent_question_id,
        },
        { preserveScroll: true },
    );
}
function removeQuestion(item: Question): void {
    if (
        confirm(
            `Remove question ${item.number_label}? This will create a revision record.`,
        )
    )
        router.delete(
            `/teacher/examinations/${props.draft.id}/questions/${item.id}`,
            { preserveScroll: true },
        );
}
function move(index: number, direction: -1 | 1): void {
    const next = index + direction;
    if (next < 0 || next >= orderedRoots.value.length) return;
    [orderedRoots.value[index], orderedRoots.value[next]] = [
        orderedRoots.value[next],
        orderedRoots.value[index],
    ];
    router.put(
        `/teacher/examinations/${props.draft.id}/question-order`,
        { question_ids: orderedRoots.value.map((item) => item.id) },
        { preserveScroll: true },
    );
}
function fileChanged(event: Event): void {
    upload.document = (event.target as HTMLInputElement).files?.[0] ?? null;
}
function uploadDocument(): void {
    upload.post(`/teacher/examinations/${props.draft.id}/imports`, {
        forceFormData: true,
        preserveScroll: true,
    });
}
function confirmImport(job: ImportJob): void {
    router.post(
        `/teacher/examinations/${props.draft.id}/imports/${job.id}/confirm`,
        { confirmed: true },
        { preserveScroll: true },
    );
}
function validateDraft(): void {
    router.post(
        `/teacher/examinations/${props.draft.id}/validate`,
        {},
        { preserveScroll: true },
    );
}
function submitDraft(): void {
    if (
        confirm(
            'Submit this paper for future administrative approval? It will become read-only and will not be published or scheduled.',
        )
    )
        router.post(
            `/teacher/examinations/${props.draft.id}/submit`,
            {},
            { preserveScroll: true },
        );
}
</script>

<template>
    <Head :title="`${draft.title} | Examination Editor`" />
    <div class="kex">
        <a class="kex__skip" href="#editor-content">Skip to question editor</a>
        <header class="kex__top">
            <Link href="/teacher/examinations" class="kex__brand"
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="44"
                    height="48"
                    alt=""
                /><span
                    ><strong>KEYSTONE</strong
                    ><small>EXAMINATION EDITOR</small></span
                ></Link
            >
            <Link href="/teacher/examinations"
                ><ArrowLeft :size="17" aria-hidden="true" />All
                examinations</Link
            >
        </header>
        <main id="editor-content" class="kex__page" tabindex="-1">
            <section class="kex__editor-hero">
                <div>
                    <p class="kex__eyebrow">
                        {{ draft.offering.session }} ·
                        {{ draft.offering.grade }} ·
                        {{ draft.offering.subject }}
                    </p>
                    <h1>{{ draft.title }}</h1>
                    <p>
                        {{ draft.examination_type }} ·
                        {{ draft.duration_minutes }} minutes · revision
                        {{ draft.revision_number }}
                    </p>
                </div>
                <span class="kex__state">{{
                    draft.state.replaceAll('_', ' ')
                }}</span>
            </section>
            <p v-if="status" class="kex__success" role="status">
                <CheckCircle2 :size="18" aria-hidden="true" />{{ status }}
            </p>
            <p
                v-if="draft.response_mode === 'hybrid' && ['approved', 'scheduled', 'available', 'closed'].includes(draft.state)"
                class="kex__notice"
            >
                <Link :href="`/teacher/examinations/${draft.id}/paper-theory`"
                    >Open printable paper-theory master</Link
                >
            </p>
            <div v-if="!can_edit" class="kex__locked">
                <ShieldAlert aria-hidden="true" />
                <div>
                    <strong>This examination is read-only.</strong>
                    <p>
                        It has been submitted, or your teaching assignment is no
                        longer active. No question, upload or submission
                        operation is permitted.
                    </p>
                </div>
            </div>
            <div class="kex__editor-grid">
                <div class="kex__editor-main">
                    <section class="kex__panel">
                        <div class="kex__section-head">
                            <div>
                                <p class="kex__eyebrow">PAPER SETTINGS</p>
                                <h2>Draft metadata</h2>
                            </div>
                            <span
                                >{{ totalMarks.toFixed(2) }} /
                                {{
                                    Number(draft.expected_total_marks).toFixed(
                                        2,
                                    )
                                }}
                                marks</span
                            >
                        </div>
                        <form
                            @submit.prevent="
                                metadata.put(
                                    `/teacher/examinations/${draft.id}`,
                                    { preserveScroll: true },
                                )
                            "
                        >
                            <label
                                >Title<input
                                    v-model="metadata.title"
                                    :disabled="!can_edit"
                                    required
                            /></label>
                            <div class="kex__fields">
                                <label
                                    >Type<input
                                        v-model="metadata.examination_type"
                                        :disabled="!can_edit" /></label
                                ><label
                                    >Duration<input
                                        v-model.number="
                                            metadata.duration_minutes
                                        "
                                        type="number"
                                        min="5"
                                        max="480"
                                        :disabled="!can_edit" /></label
                                ><label
                                    >Objective count<input
                                        v-model.number="
                                            metadata.expected_objective_count
                                        "
                                        type="number"
                                        min="0"
                                        :disabled="!can_edit" /></label
                                ><label
                                    >Theory count<input
                                        v-model.number="
                                            metadata.expected_theory_count
                                        "
                                        type="number"
                                        min="0"
                                        :disabled="!can_edit" /></label
                                ><label
                                    >Total marks<input
                                        v-model.number="
                                            metadata.expected_total_marks
                                        "
                                        type="number"
                                        min="0.5"
                                        step="0.5"
                                        :disabled="!can_edit"
                                /></label>
                            </div>
                            <label>Response mode<select v-model="metadata.response_mode" :disabled="!can_edit"><option value="digital">Digital objective + digital theory</option><option value="hybrid">Hybrid objective + paper theory</option></select><small>Once submitted and approved, this mode is pinned to every scheduled student attempt.</small></label>
                            <div
                                v-if="Object.keys(metadata.errors).length"
                                class="kex__errors"
                                role="alert"
                            >
                                <ul>
                                    <li
                                        v-for="error in metadata.errors"
                                        :key="error"
                                    >
                                        {{ error }}
                                    </li>
                                </ul>
                            </div>
                            <button
                                v-if="can_edit"
                                class="kex__primary"
                                :disabled="metadata.processing"
                            >
                                <Save :size="17" aria-hidden="true" />Save
                                metadata
                            </button>
                        </form>
                    </section>

                    <section v-if="can_edit" class="kex__panel">
                        <div class="kex__heading">
                            <Plus aria-hidden="true" />
                            <div>
                                <p class="kex__eyebrow">MANUAL AUTHORING</p>
                                <h2>Add a structured question</h2>
                            </div>
                        </div>
                        <form @submit.prevent="createQuestion">
                            <div class="kex__fields">
                                <label
                                    >Question type<select
                                        v-model="question.question_type"
                                        @change="resetQuestionType"
                                    >
                                        <option value="objective">
                                            Objective
                                        </option>
                                        <option value="theory">Theory</option>
                                    </select></label
                                ><label
                                    v-if="question.question_type === 'theory'"
                                    >Parent theory question<select
                                        v-model="question.parent_question_id"
                                    >
                                        <option value="">
                                            Top-level question
                                        </option>
                                        <option
                                            v-for="parent in theoryParents"
                                            :key="parent.id"
                                            :value="parent.id"
                                        >
                                            {{ parent.number_label }} —
                                            {{ parent.prompt.slice(0, 55) }}
                                        </option>
                                    </select></label
                                ><label for="question-number"
                                    >Number<input
                                        id="question-number"
                                        v-model="question.number_label"
                                        required
                                        placeholder="1 or 1a" /></label
                                ><label
                                    >Marks<input
                                        v-model.number="question.marks"
                                        type="number"
                                        min="0"
                                        step="0.5"
                                        required
                                /></label>
                            </div>
                            <label
                                >Question text<textarea
                                    v-model="question.prompt"
                                    required
                                    maxlength="10000"
                                ></textarea>
                            </label>
                            <div
                                v-if="question.question_type === 'objective'"
                                class="kex__options"
                            >
                                <div
                                    v-for="(option, index) in question.options"
                                    :key="option.option_key"
                                >
                                    <label :for="`new-option-${index}`"
                                        >Option {{ option.option_key }}</label
                                    ><input
                                        :id="`new-option-${index}`"
                                        v-model="option.content"
                                        required
                                    /><button
                                        v-if="question.options.length > 2"
                                        type="button"
                                        :aria-label="`Remove option ${option.option_key}`"
                                        @click="removeNewOption(index)"
                                    >
                                        <Trash2 :size="16" aria-hidden="true" />
                                    </button>
                                </div>
                                <button
                                    type="button"
                                    class="kex__secondary"
                                    :disabled="question.options.length >= 8"
                                    @click="addOption"
                                >
                                    Add option</button
                                ><label
                                    >Correct answer<select
                                        v-model="question.correct_option_key"
                                    >
                                        <option value="">Select key</option>
                                        <option
                                            v-for="option in question.options"
                                            :key="option.option_key"
                                        >
                                            {{ option.option_key }}
                                        </option>
                                    </select></label
                                >
                            </div>
                            <div
                                v-if="Object.keys(question.errors).length"
                                class="kex__errors"
                                role="alert"
                            >
                                <strong>Question could not be saved:</strong>
                                <ul>
                                    <li
                                        v-for="error in question.errors"
                                        :key="error"
                                    >
                                        {{ error }}
                                    </li>
                                </ul>
                            </div>
                            <button
                                class="kex__primary"
                                :disabled="question.processing"
                            >
                                <Plus :size="17" aria-hidden="true" />Add
                                question
                            </button>
                        </form>
                    </section>

                    <section class="kex__panel">
                        <div class="kex__section-head">
                            <div>
                                <p class="kex__eyebrow">QUESTION EDITOR</p>
                                <h2>Review and correct</h2>
                            </div>
                            <span>{{ questions.length }} records</span>
                        </div>
                        <div v-if="questions.length" class="kex__question-list">
                            <article
                                v-for="(item, index) in orderedRoots"
                                :key="item.id"
                            >
                                <header>
                                    <span
                                        >{{ item.question_type }}
                                        {{ item.number_label }}</span
                                    >
                                    <div v-if="can_edit">
                                        <button
                                            type="button"
                                            :disabled="index === 0"
                                            :aria-label="`Move question ${item.number_label} up`"
                                            @click="move(index, -1)"
                                        >
                                            <ArrowUp
                                                :size="16"
                                                aria-hidden="true"
                                            /></button
                                        ><button
                                            type="button"
                                            :disabled="
                                                index ===
                                                orderedRoots.length - 1
                                            "
                                            :aria-label="`Move question ${item.number_label} down`"
                                            @click="move(index, 1)"
                                        >
                                            <ArrowDown
                                                :size="16"
                                                aria-hidden="true"
                                            /></button
                                        ><button
                                            type="button"
                                            :aria-label="`Delete question ${item.number_label}`"
                                            @click="removeQuestion(item)"
                                        >
                                            <Trash2
                                                :size="16"
                                                aria-hidden="true"
                                            />
                                        </button>
                                    </div>
                                </header>
                                <form @submit.prevent="saveQuestion(item)">
                                    <div class="kex__fields">
                                        <label
                                            >Number<input
                                                v-model="
                                                    edits[item.id].number_label
                                                "
                                                :disabled="!can_edit" /></label
                                        ><label
                                            >Marks<input
                                                v-model.number="
                                                    edits[item.id].marks
                                                "
                                                type="number"
                                                min="0"
                                                step="0.5"
                                                :disabled="!can_edit" /></label
                                        ><label
                                            v-if="
                                                item.question_type ===
                                                'objective'
                                            "
                                            >Correct key<select
                                                v-model="
                                                    edits[item.id]
                                                        .correct_option_key
                                                "
                                                :disabled="!can_edit"
                                            >
                                                <option value="">
                                                    Missing
                                                </option>
                                                <option
                                                    v-for="option in edits[
                                                        item.id
                                                    ].options"
                                                    :key="option.option_key"
                                                >
                                                    {{ option.option_key }}
                                                </option>
                                            </select></label
                                        >
                                    </div>
                                    <label
                                        >Question text<textarea
                                            v-model="edits[item.id].prompt"
                                            :disabled="!can_edit"
                                        ></textarea>
                                    </label>
                                    <div
                                        v-if="
                                            item.question_type === 'objective'
                                        "
                                        class="kex__options"
                                    >
                                        <div
                                            v-for="(
                                                option, optionIndex
                                            ) in edits[item.id].options"
                                            :key="option.option_key"
                                        >
                                            <label
                                                :for="`option-${item.id}-${optionIndex}`"
                                                >Option
                                                {{ option.option_key }}</label
                                            ><input
                                                :id="`option-${item.id}-${optionIndex}`"
                                                v-model="option.content"
                                                :disabled="!can_edit"
                                            /><button
                                                v-if="
                                                    can_edit &&
                                                    edits[item.id].options
                                                        .length > 2
                                                "
                                                type="button"
                                                :aria-label="`Remove option ${option.option_key} from question ${item.number_label}`"
                                                @click="
                                                    removeEditOption(
                                                        item,
                                                        optionIndex,
                                                    )
                                                "
                                            >
                                                <Trash2
                                                    :size="16"
                                                    aria-hidden="true"
                                                />
                                            </button>
                                        </div>
                                        <button
                                            v-if="can_edit"
                                            type="button"
                                            class="kex__secondary"
                                            :disabled="
                                                edits[item.id].options.length >=
                                                8
                                            "
                                            @click="addEditOption(item)"
                                        >
                                            Add option
                                        </button>
                                    </div>
                                    <p
                                        v-if="item.import_warning"
                                        class="kex__warning"
                                    >
                                        <ShieldAlert
                                            :size="16"
                                            aria-hidden="true"
                                        />{{ item.import_warning }}
                                    </p>
                                    <button
                                        v-if="can_edit"
                                        class="kex__secondary"
                                    >
                                        <Save
                                            :size="16"
                                            aria-hidden="true"
                                        />Save question
                                    </button>
                                </form>
                                <form
                                    v-for="child in subquestions(item.id)"
                                    :key="child.id"
                                    class="kex__subquestion"
                                    @submit.prevent="saveQuestion(child)"
                                >
                                    <div class="kex__fields">
                                        <label
                                            >Subquestion<input
                                                v-model="
                                                    edits[child.id].number_label
                                                "
                                                :disabled="!can_edit" /></label
                                        ><label
                                            >Marks<input
                                                v-model.number="
                                                    edits[child.id].marks
                                                "
                                                type="number"
                                                min="0"
                                                step="0.5"
                                                :disabled="!can_edit"
                                        /></label>
                                    </div>
                                    <label
                                        >Question text<textarea
                                            v-model="edits[child.id].prompt"
                                            :disabled="!can_edit"
                                        ></textarea>
                                    </label>
                                    <div
                                        v-if="can_edit"
                                        class="kex__subquestion-actions"
                                    >
                                        <button class="kex__secondary">
                                            <Save
                                                :size="16"
                                                aria-hidden="true"
                                            />Save subquestion</button
                                        ><button
                                            type="button"
                                            class="kex__danger"
                                            @click="removeQuestion(child)"
                                        >
                                            <Trash2
                                                :size="16"
                                                aria-hidden="true"
                                            />Remove
                                        </button>
                                    </div>
                                </form>
                            </article>
                        </div>
                        <div v-else class="kex__empty">
                            <FileText aria-hidden="true" />
                            <div>
                                <strong>No questions yet.</strong>
                                <p>
                                    Add questions manually or upload a
                                    template-compliant Word document.
                                </p>
                            </div>
                        </div>
                    </section>

                    <section class="kex__panel kex__preview">
                        <p class="kex__eyebrow">PAPER PREVIEW</p>
                        <h2>{{ draft.title }}</h2>
                        <p>
                            {{ draft.offering.grade }} ·
                            {{ draft.offering.subject }} ·
                            {{ draft.duration_minutes }} minutes
                        </p>
                        <ol>
                            <li v-for="item in orderedRoots" :key="item.id">
                                <strong>{{ item.number_label }}.</strong>
                                {{ edits[item.id]?.prompt }}
                                <span>[{{ edits[item.id]?.marks }} marks]</span>
                                <ol
                                    v-if="item.question_type === 'objective'"
                                    type="A"
                                >
                                    <li
                                        v-for="option in edits[item.id]
                                            ?.options"
                                        :key="option.option_key"
                                    >
                                        {{ option.content }}
                                    </li>
                                </ol>
                                <ol
                                    v-else-if="subquestions(item.id).length"
                                    type="a"
                                >
                                    <li
                                        v-for="child in subquestions(item.id)"
                                        :key="child.id"
                                    >
                                        {{ edits[child.id]?.prompt }}
                                        <span
                                            >[{{
                                                edits[child.id]?.marks
                                            }}
                                            marks]</span
                                        >
                                    </li>
                                </ol>
                            </li>
                        </ol>
                    </section>
                </div>

                <aside class="kex__editor-side">
                    <section v-if="can_edit" class="kex__panel">
                        <UploadCloud aria-hidden="true" />
                        <p class="kex__eyebrow">WORD TO CBT</p>
                        <h2>Private DOCX import</h2>
                        <p>
                            Maximum 5 MB. External content is never fetched.
                            Equations and images are flagged for manual review.
                        </p>
                        <form @submit.prevent="uploadDocument">
                            <label
                                >Word document<input
                                    type="file"
                                    accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                    required
                                    @change="fileChanged" /></label
                            ><progress
                                v-if="upload.progress"
                                :value="upload.progress.percentage"
                                max="100"
                            >
                                {{ upload.progress.percentage }}%
                            </progress>
                            <p
                                v-if="upload.errors.document"
                                class="kex__warning"
                                role="alert"
                            >
                                {{ upload.errors.document }}
                            </p>
                            <button
                                class="kex__primary"
                                :disabled="
                                    upload.processing || !upload.document
                                "
                            >
                                <UploadCloud :size="17" aria-hidden="true" />{{
                                    upload.processing
                                        ? 'Processing safely…'
                                        : 'Upload and extract'
                                }}
                            </button>
                        </form>
                    </section>
                    <section
                        v-for="job in imports"
                        :key="job.id"
                        class="kex__panel kex__import"
                    >
                        <span class="kex__state">{{
                            job.status.replaceAll('_', ' ')
                        }}</span>
                        <h2>{{ job.filename }}</h2>
                        <p>
                            {{ job.parsed_questions.length }} extracted question
                            records.
                        </p>
                        <div
                            v-if="job.errors.length"
                            class="kex__errors"
                            role="alert"
                        >
                            <strong>Import failed:</strong>
                            <ul>
                                <li v-for="error in job.errors" :key="error">
                                    {{ error }}
                                </li>
                            </ul>
                        </div>
                        <div v-if="job.warnings.length" class="kex__warnings">
                            <strong>Teacher review required:</strong>
                            <ul>
                                <li
                                    v-for="warning in job.warnings"
                                    :key="warning"
                                >
                                    {{ warning }}
                                </li>
                            </ul>
                        </div>
                        <div v-if="job.assets.length" class="kex__warnings">
                            <strong>Private embedded assets:</strong>
                            <ul>
                                <li
                                    v-for="asset in job.assets"
                                    :key="asset.name"
                                >
                                    {{ asset.name }} — {{ asset.warning }}
                                </li>
                            </ul>
                        </div>
                        <button
                            v-if="
                                can_edit &&
                                !job.confirmed_at &&
                                ['parsed', 'review_required'].includes(
                                    job.status,
                                )
                            "
                            class="kex__primary"
                            @click="confirmImport(job)"
                        >
                            <FileCheck2 :size="17" aria-hidden="true" />I
                            reviewed this import — replace draft questions
                        </button>
                    </section>
                    <section class="kex__panel">
                        <p class="kex__eyebrow">VALIDATION GATE</p>
                        <h2>Before submission</h2>
                        <div
                            v-if="validation_errors.length"
                            class="kex__errors"
                            role="alert"
                            tabindex="-1"
                        >
                            <strong
                                >{{ validation_errors.length }} issues
                                remain:</strong
                            >
                            <ul>
                                <li
                                    v-for="error in validation_errors"
                                    :key="error"
                                >
                                    {{ error }}
                                </li>
                            </ul>
                        </div>
                        <p v-else class="kex__success">
                            <CheckCircle2
                                :size="17"
                                aria-hidden="true"
                            />Counts, answer keys and marks are valid.
                        </p>
                        <button
                            v-if="
                                can_edit &&
                                ['draft', 'returned_for_corrections'].includes(
                                    draft.state,
                                )
                            "
                            class="kex__secondary"
                            @click="validateDraft"
                        >
                            <FileCheck2 :size="17" aria-hidden="true" />Validate
                            and mark ready</button
                        ><button
                            v-if="
                                can_edit && draft.state === 'ready_for_review'
                            "
                            class="kex__primary"
                            @click="submitDraft"
                        >
                            <Send :size="17" aria-hidden="true" />Submit for
                            administrative approval
                        </button>
                        <p class="kex__fine">
                            Submission does not approve, publish or schedule
                            this paper.
                        </p>
                    </section>
                    <section class="kex__panel">
                        <p class="kex__eyebrow">ADMINISTRATIVE REVIEW</p>
                        <h2>Approval decisions</h2>
                        <p v-if="review_events.length === 0" class="kex__fine">
                            No administrative decision has been recorded.
                        </p>
                        <ol v-else class="kex__revisions">
                            <li
                                v-for="item in review_events"
                                :key="item.created_at"
                            >
                                <strong>{{
                                    item.action.replaceAll('_', ' ')
                                }}</strong>
                                <span>{{
                                    item.reason ||
                                    item.to_state.replaceAll('_', ' ')
                                }}</span>
                            </li>
                        </ol>
                    </section>
                    <section class="kex__panel">
                        <p class="kex__eyebrow">REVISION HISTORY</p>
                        <h2>Saved progress</h2>
                        <ol class="kex__revisions">
                            <li v-for="item in revisions" :key="item.number">
                                <strong>R{{ item.number }}</strong
                                ><span>{{ item.reason }}</span>
                            </li>
                        </ol>
                    </section>
                </aside>
            </div>
        </main>
    </div>
</template>
