<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';
import {
    ArrowLeft,
    CheckCircle2,
    Clock3,
    FileWarning,
    LockKeyhole,
} from '@lucide/vue';
import TeacherPortalLayout from '../../../layouts/teacher/TeacherPortalLayout.vue';
import '../../../../css/keystone-examination-scripts.css';

defineOptions({ layout: [] });

type Point = { x: number; y: number };
type Annotation = { id: string; type: string; points?: Point[]; x?: number; y?: number; width?: number; height?: number; text?: string };
type TheoryDraft = { status: string; awarded_marks: string | number | null; maximum_marks: string | number | null; comments: string; annotations: Annotation[] };
type PaperTheoryDraft = { status: string; awarded_marks: string | number | null; maximum_marks: string | number | null; teacher_comments: string; exception_reason: string };
type Tool = 'pen' | 'tick' | 'cross' | 'underline' | 'circle' | 'eraser' | 'comment';

const props = defineProps<{
    teacher: { first_name: string; full_name: string; email: string };
    script: {
        id: number;
        title: string;
        type: string | null;
        response_mode: 'digital' | 'hybrid';
        submitted_at: string | null;
        submission_reason: string | null;
        student: { name: string; registration_number: string | null };
        offering: { session: string; grade: string; subject: string };
        marking: {
            status: string;
            objective_total: string | null;
            objective_question_count: number;
            marked_question_count: number;
            error_code: string | null;
        };
        questions: Array<{
            index: number;
            number_label: string;
            question_type: string;
            prompt: string;
            maximum_marks: string | number | null;
            objective_option_key: string | null;
            theory_text: string | null;
            handwriting_strokes: unknown[];
            awarded_marks: string | null;
            marking_outcome: string | null;
            theory_mark: TheoryDraft;
        }>;
        paper_theory: PaperTheoryDraft | null;
        problem_reports: Array<{
            question_index: number;
            category: string;
            explanation: string | null;
        }>;
    };
}>();

const selectedIndex = ref<number | null>(null);
const tool = ref<Tool>('pen');
const tools: Array<[Tool, string]> = [['pen', 'Red pen'], ['tick', 'Tick'], ['cross', 'Cross'], ['underline', 'Underline'], ['circle', 'Circle'], ['eraser', 'Eraser']];
const drafts = reactive<Record<number, TheoryDraft>>({});
const feedback = ref<string | null>(null);
const drawing = ref(false);
const activeStroke = ref<Point[]>([]);
const redoStack = ref<Annotation[]>([]);
const paperDraft = reactive<PaperTheoryDraft>({
    status: props.script.paper_theory?.status ?? 'awaiting_paper_script',
    awarded_marks: props.script.paper_theory?.awarded_marks ?? null,
    maximum_marks: props.script.paper_theory?.maximum_marks ?? null,
    teacher_comments: props.script.paper_theory?.teacher_comments ?? '',
    exception_reason: props.script.paper_theory?.exception_reason ?? '',
});

const theoryQuestions = computed(() => props.script.questions.filter((question) => question.question_type === 'theory'));
const selectedQuestion = computed(() => props.script.questions.find((question) => question.index === selectedIndex.value) ?? null);
const overallTheoryStatus = computed(() => {
    if (!theoryQuestions.value.length) return 'not applicable';
    if (theoryQuestions.value.every((question) => ['teacher_finalized', 'awaiting_admin_review'].includes(question.theory_mark.status))) return 'awaiting admin review';
    if (theoryQuestions.value.some((question) => ['draft_saved', 'marking_in_progress'].includes(question.theory_mark.status))) return 'draft saved';
    return 'unmarked';
});

function draftFor(question: (typeof props.script.questions)[number]): TheoryDraft {
    if (!drafts[question.index]) {
        drafts[question.index] = {
            status: question.theory_mark.status,
            awarded_marks: question.theory_mark.awarded_marks,
            maximum_marks: question.theory_mark.maximum_marks,
            comments: question.theory_mark.comments ?? '',
            annotations: [...(question.theory_mark.annotations ?? [])],
        };
    }
    return drafts[question.index];
}

function selectQuestion(index: number): void {
    selectedIndex.value = index;
    feedback.value = null;
}

function saveTheory(finalize = false): void {
    const question = selectedQuestion.value;
    if (!question) return;
    const draft = draftFor(question);
    const url = `/teacher/examinations/scripts/${props.script.id}/theory/${question.index}`;
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            draft.status = finalize ? 'awaiting_admin_review' : 'draft_saved';
            feedback.value = finalize ? 'Question finalized for administrative review.' : 'Draft saved securely.';
        },
        onError: (errors: Record<string, string>) => {
            feedback.value = Object.values(errors)[0] ?? 'The mark could not be saved.';
        },
    };
    if (finalize) {
        router.post(`${url}/finalize`, {}, options);
    } else {
        router.put(url, { awarded_marks: draft.awarded_marks, comments: draft.comments, annotations: draft.annotations }, options);
    }
}

function savePaperTheory(finalize = false): void {
    const url = `/teacher/examinations/scripts/${props.script.id}/paper-theory`;
    const options = {
        preserveScroll: true,
        onSuccess: () => { feedback.value = finalize ? 'Paper-theory score finalized.' : 'Paper-theory draft saved securely.'; },
        onError: (errors: Record<string, string>) => { feedback.value = Object.values(errors)[0] ?? 'The paper-theory assessment could not be saved.'; },
    };
    if (finalize) router.post(`${url}/finalize`, {}, options);
    else router.put(url, { status: paperDraft.status, awarded_marks: paperDraft.awarded_marks, teacher_comments: paperDraft.teacher_comments, exception_reason: paperDraft.exception_reason }, options);
}

function addShape(type: Annotation['type']): void {
    const question = selectedQuestion.value;
    if (!question) return;
    draftFor(question).annotations.push({ id: `${Date.now()}-${Math.random()}`, type, x: 420, y: 250, width: 140, height: 90, points: type === 'tick' ? [{ x: 420, y: 290 }, { x: 470, y: 340 }, { x: 560, y: 220 }] : type === 'cross' ? [{ x: 420, y: 220 }, { x: 560, y: 340 }, { x: 560, y: 220 }, { x: 420, y: 340 }] : undefined });
}

function startInk(event: PointerEvent): void {
    if (!selectedQuestion.value) return;
    if (tool.value === 'eraser') {
        const removed = draftFor(selectedQuestion.value).annotations.pop();
        if (removed) redoStack.value.push(removed);
        return;
    }
    if (tool.value === 'comment') return;
    drawing.value = true;
    activeStroke.value = [point(event)];
}

function moveInk(event: PointerEvent): void {
    if (drawing.value) activeStroke.value.push(point(event));
}

function endInk(): void {
    if (!drawing.value || !selectedQuestion.value) return;
    drawing.value = false;
    const draft = draftFor(selectedQuestion.value);
    if (tool.value === 'pen' && activeStroke.value.length > 1) {
        draft.annotations.push({ id: `${Date.now()}-${Math.random()}`, type: 'stroke', points: [...activeStroke.value] });
    } else if (['tick', 'cross'].includes(tool.value)) {
        draft.annotations.push({ id: `${Date.now()}-${Math.random()}`, type: tool.value, points: activeStroke.value.length > 1 ? [...activeStroke.value] : undefined, x: activeStroke.value[0]?.x ?? 420, y: activeStroke.value[0]?.y ?? 250, width: 140, height: 90 });
    } else if (tool.value === 'underline' || tool.value === 'circle') {
        draft.annotations.push({ id: `${Date.now()}-${Math.random()}`, type: tool.value, x: activeStroke.value[0]?.x ?? 420, y: activeStroke.value[0]?.y ?? 250, width: 180, height: 90 });
    }
    redoStack.value = [];
    activeStroke.value = [];
}

function point(event: PointerEvent): Point {
    const element = event.currentTarget as SVGSVGElement;
    const bounds = element.getBoundingClientRect();
    return { x: Math.max(0, Math.min(1000, ((event.clientX - bounds.left) / bounds.width) * 1000)), y: Math.max(0, Math.min(700, ((event.clientY - bounds.top) / bounds.height) * 700)) };
}

function points(value: Point[] | undefined): string {
    return (value ?? []).map((item) => `${item.x},${item.y}`).join(' ');
}

function removeAnnotation(id: string): void {
    const question = selectedQuestion.value;
    if (!question) return;
    const draft = draftFor(question);
    draft.annotations = draft.annotations.filter((annotation) => annotation.id !== id);
}

function undo(): void {
    if (selectedQuestion.value) {
        const removed = draftFor(selectedQuestion.value).annotations.pop();
        if (removed) redoStack.value.push(removed);
    }
}

function redo(): void {
    if (selectedQuestion.value) {
        const restored = redoStack.value.pop();
        if (restored) draftFor(selectedQuestion.value).annotations.push(restored);
    }
}

function date(value: string | null): string {
    return value
        ? new Date(value).toLocaleString('en-NG', {
              dateStyle: 'medium',
              timeStyle: 'short',
          })
        : '—';
}
</script>

<template>
    <Head :title="`${script.student.name} Script | Keystone British Schools`" />
    <TeacherPortalLayout
        :teacher="teacher"
        active="examinations"
        page-title="Script review"
    >
        <div class="kescripts">
            <div class="kescripts__backline">
                <Link href="/teacher/examinations/scripts"
                    ><ArrowLeft :size="16" aria-hidden="true" /> Back to
                    submitted scripts</Link
                >
            </div>
            <section class="kescripts__hero kescripts__hero--script">
                <div>
                    <p class="kescripts__eyebrow">
                        SERVER-CONFIRMED SUBMISSION
                    </p>
                    <h1>
                        {{ script.student.name }}<em>{{ script.title }}</em>
                    </h1>
                    <p>
                        {{ script.offering.subject }} ·
                        {{ script.offering.grade }} ·
                        {{ script.offering.session }}
                    </p>
                </div>
                <div class="kescripts__student-id">
                    <span>REGISTRATION NUMBER</span>
                    <strong>{{ script.student.registration_number }}</strong>
                    <small>Submitted {{ date(script.submitted_at) }}</small>
                </div>
            </section>

            <section class="kescripts__stats" aria-label="Marking status">
                <article>
                    <CheckCircle2 :size="19" aria-hidden="true" /><span
                        >Objective status</span
                    ><strong>{{
                        script.marking.status.replaceAll('_', ' ')
                    }}</strong>
                </article>
                <article>
                    <span>Objective total</span
                    ><strong>{{
                        script.marking.objective_total ?? 'Pending'
                    }}</strong
                    ><small
                        >{{
                            script.marking.objective_question_count
                        }}
                        questions</small
                    >
                </article>
                <article>
                    <Clock3 :size="19" aria-hidden="true" /><span
                        >Theory workflow</span
                    ><strong>{{ overallTheoryStatus }}</strong><small>Private staff review</small>
                </article>
            </section>

            <section
                v-if="script.marking.status === 'failed'"
                class="kescripts__warning"
                role="alert"
            >
                <FileWarning :size="20" aria-hidden="true" />
                <p>
                    Automatic objective marking needs authorized review. No
                    score has been released to the student.
                </p>
            </section>

            <section class="kescripts__answers" aria-labelledby="answers-title">
                <div class="kescripts__panel-head">
                    <div>
                        <p class="kescripts__eyebrow">
                            IMMUTABLE RESPONSE RECORD
                        </p>
                        <h2 id="answers-title">Submitted answers</h2>
                    </div>
                    <span class="kescripts__confidential"
                        ><LockKeyhole :size="15" aria-hidden="true" /> Private
                        staff view</span
                    >
                </div>
                <article
                    v-for="question in script.questions"
                    :key="question.index"
                    class="kescripts__answer"
                >
                    <header>
                        <span>Question {{ question.number_label }}</span
                        ><strong>{{
                            question.question_type === 'objective'
                                ? `${question.awarded_marks ?? '0.00'} / ${question.maximum_marks}`
                                : 'Theory response'
                        }}</strong>
                    </header>
                    <h3>{{ question.prompt }}</h3>
                    <p
                        v-if="question.question_type === 'objective'"
                        class="kescripts__response"
                    >
                        <span>Selected option</span
                        ><strong>{{
                            question.objective_option_key ?? 'Unanswered'
                        }}</strong>
                    </p>
                    <div v-else class="kescripts__theory">
                        <div class="kescripts__theory-copy">
                            <p v-if="question.theory_text" class="kescripts__typed-answer">
                                {{ question.theory_text }}
                            </p>
                            <p v-else-if="question.handwriting_strokes.length">
                                Handwritten response captured and preserved below.
                            </p>
                            <p v-else class="is-muted">No theory response submitted.</p>
                        </div>
                        <button v-if="script.response_mode !== 'hybrid'" class="kescripts__mark-button" type="button" @click="selectQuestion(question.index)">
                            {{ selectedIndex === question.index ? 'Marking this response' : 'Open marking tools' }}
                        </button>
                    </div>
                </article>
            </section>

            <section v-if="script.response_mode === 'hybrid' && script.paper_theory" class="kescripts__marking-workspace" aria-labelledby="paper-theory-title">
                <div class="kescripts__panel-head"><div><p class="kescripts__eyebrow">PAPER THEORY MARKING</p><h2 id="paper-theory-title">Physical script assessment</h2></div><span class="kescripts__confidential"><LockKeyhole :size="15" aria-hidden="true" /> Original paper remains with the school</span></div>
                <p class="is-muted">Confirm receipt of the paper script before entering the awarded total. The server will block scores outside the approved theory maximum.</p>
                <div class="kescripts__marking-fields">
                    <label>Paper-script status<select v-model="paperDraft.status"><option value="paper_script_received">Paper script received</option><option value="marking_in_progress">Marking in progress</option><option value="marked">Marked</option><option value="missing_or_exception">Missing or exceptional</option></select></label>
                    <label>Theory score <input v-model="paperDraft.awarded_marks" inputmode="decimal" type="number" min="0" :max="paperDraft.maximum_marks ?? 0" step="0.01" /></label><span class="kescripts__maximum">/ {{ paperDraft.maximum_marks }}</span>
                    <label class="kescripts__comment-field">Teacher comments <textarea v-model="paperDraft.teacher_comments" rows="3" maxlength="5000" /></label>
                    <label v-if="paperDraft.status === 'missing_or_exception'" class="kescripts__comment-field">Exception reason <textarea v-model="paperDraft.exception_reason" rows="3" maxlength="2000" required /></label>
                </div>
                <div class="kescripts__marking-actions"><span class="kescripts__save-state" role="status">{{ feedback ?? paperDraft.status.replaceAll('_', ' ') }}</span><button type="button" class="kescripts__save-button" @click="savePaperTheory(false)">Save paper assessment</button><button type="button" class="kescripts__finalize-button" :disabled="paperDraft.awarded_marks === null || paperDraft.awarded_marks === '' || paperDraft.status === 'missing_or_exception'" @click="savePaperTheory(true)">Finalize paper score</button></div>
            </section>

            <section v-if="selectedQuestion" class="kescripts__marking-workspace" aria-labelledby="marking-tools-title">
                <div class="kescripts__panel-head">
                    <div>
                        <p class="kescripts__eyebrow">DIGITAL RED-PEN WORKSPACE</p>
                        <h2 id="marking-tools-title">Question {{ selectedQuestion.number_label }} marking</h2>
                    </div>
                    <span class="kescripts__confidential"><LockKeyhole :size="15" aria-hidden="true" /> Original response is read-only</span>
                </div>
                <div class="kescripts__toolbar" role="toolbar" aria-label="Theory annotation tools">
                    <button v-for="item in tools" :key="item[0]" type="button" :class="{ 'is-active': tool === item[0] }" @click="tool = item[0]">{{ item[1] }}</button>
                    <button type="button" @click="addShape('comment')">Text comment</button>
                    <button type="button" @click="undo">Undo</button>
                    <button type="button" @click="redo">Redo</button>
                </div>
                <div class="kescripts__canvas-wrap">
                    <svg class="kescripts__canvas" viewBox="0 0 1000 700" role="img" aria-label="Read-only student response with separate teacher annotations" @pointerdown="startInk" @pointermove="moveInk" @pointerup="endInk" @pointerleave="endInk">
                        <rect width="1000" height="700" fill="#fffdf8" />
                        <g class="kescripts__student-strokes">
                            <polyline v-for="(stroke, index) in selectedQuestion.handwriting_strokes" :key="`student-${index}`" :points="points((stroke as { points?: Point[] }).points)" />
                        </g>
                        <g class="kescripts__teacher-annotations">
                            <template v-for="annotation in draftFor(selectedQuestion).annotations" :key="annotation.id">
                                <polyline v-if="annotation.points" :points="points(annotation.points)" @dblclick="removeAnnotation(annotation.id)" />
                                <rect v-else-if="annotation.type === 'circle'" :x="annotation.x" :y="annotation.y" :width="annotation.width" :height="annotation.height" rx="48" @dblclick="removeAnnotation(annotation.id)" />
                                <text v-else-if="annotation.type === 'comment'" :x="annotation.x" :y="annotation.y" @dblclick="removeAnnotation(annotation.id)">COMMENT</text>
                                <line v-else-if="annotation.type === 'underline'" :x1="annotation.x" :y1="annotation.y" :x2="(annotation.x ?? 0) + (annotation.width ?? 140)" :y2="annotation.y" @dblclick="removeAnnotation(annotation.id)" />
                            </template>
                        </g>
                    </svg>
                </div>
                <div class="kescripts__marking-fields">
                    <label>Awarded marks <input v-model="draftFor(selectedQuestion).awarded_marks" inputmode="decimal" type="number" min="0" :max="selectedQuestion.theory_mark.maximum_marks ?? selectedQuestion.maximum_marks ?? 0" step="0.25" /></label>
                    <span class="kescripts__maximum">/ {{ selectedQuestion.theory_mark.maximum_marks ?? selectedQuestion.maximum_marks }}</span>
                    <label class="kescripts__comment-field">Teacher comments <textarea v-model="draftFor(selectedQuestion).comments" rows="3" maxlength="5000" /></label>
                </div>
                <div class="kescripts__marking-actions">
                    <span class="kescripts__save-state" role="status">{{ feedback ?? draftFor(selectedQuestion).status.replaceAll('_', ' ') }}</span>
                    <button type="button" class="kescripts__save-button" @click="saveTheory(false)">Save draft</button>
                    <button type="button" class="kescripts__finalize-button" :disabled="draftFor(selectedQuestion).awarded_marks === null || draftFor(selectedQuestion).awarded_marks === ''" @click="saveTheory(true)">Finalize question</button>
                </div>
            </section>

            <section
                v-if="script.problem_reports.length"
                class="kescripts__reports"
                aria-labelledby="reports-title"
            >
                <div class="kescripts__panel-head">
                    <div>
                        <p class="kescripts__eyebrow">STUDENT REPORTS</p>
                        <h2 id="reports-title">Question problems</h2>
                    </div>
                </div>
                <ul>
                    <li
                        v-for="report in script.problem_reports"
                        :key="report.question_index"
                    >
                        <strong
                            >Question {{ report.question_index }} ·
                            {{ report.category.replaceAll('_', ' ') }}</strong
                        ><span>{{
                            report.explanation || 'No additional explanation.'
                        }}</span>
                    </li>
                </ul>
            </section>
        </div>
    </TeacherPortalLayout>
</template>
