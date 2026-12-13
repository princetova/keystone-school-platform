<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import {
    AlertTriangle,
    Bookmark,
    Check,
    ChevronLeft,
    ChevronRight,
    Clock3,
    Eraser,
    Flag,
    RotateCcw,
    Save,
    Send,
} from '@lucide/vue';
import {
    computed,
    nextTick,
    onMounted,
    onUnmounted,
    reactive,
    ref,
    watch,
} from 'vue';
import '../../../../css/keystone-cbt.css';
import {
    useOfflineExam,
    type OfflineAnswer,
    type OfflinePackage,
} from '@/composables/useOfflineExam';

defineOptions({ layout: [] });

interface Point {
    x: number;
    y: number;
    pressure: number;
    time: number;
}
interface Stroke {
    points: Point[];
}
interface Question {
    index: number;
    question_type: 'objective' | 'theory';
    number_label: string;
    prompt: string;
    options: Array<{ option_key: string; content: string }>;
}
interface Answer {
    objective_option_key: string | null;
    theory_text: string | null;
    handwriting_strokes: Stroke[];
    client_sequence: number;
    server_saved_at: string | null;
}
type SaveState =
    | 'saved_locally'
    | 'synchronizing'
    | 'synchronized'
    | 'not_saved'
    | 'conflict';
interface ServerAcknowledgement {
    status?: string;
    server_saved_at?: string | null;
    stale?: boolean;
    client_sequence?: number;
    message?: string;
    errors?: Record<string, string[]>;
}

const props = defineProps<{
    attempt: {
        id: number;
        approved_version_id: number;
        title: string;
        subject: string;
        deadline_at: string;
        server_now: string;
        student: { full_name: string; registration_number: string };
        response_mode: 'digital' | 'hybrid';
    };
    questions: Question[];
    answers: Record<string, Answer>;
    flags: Record<string, boolean>;
    reports: Record<string, { category: string; explanation: string | null }>;
}>();

const answers = reactive<Record<number, Answer>>({});
const flags = reactive<Record<number, boolean>>({});
const saveStates = reactive<Record<number, SaveState>>({});
for (const question of props.questions) {
    const existing = props.answers[String(question.index)];
    answers[question.index] = existing
        ? {
              ...existing,
              handwriting_strokes: existing.handwriting_strokes ?? [],
          }
        : {
              objective_option_key: null,
              theory_text: null,
              handwriting_strokes: [],
              client_sequence: 0,
              server_saved_at: null,
          };
    flags[question.index] = Boolean(props.flags[String(question.index)]);
    saveStates[question.index] = existing ? 'synchronized' : 'synchronized';
}

const currentIndex = ref(1);
const currentQuestion = computed(() => props.questions[currentIndex.value - 1]);
const currentQuestionIndex = computed(() => currentQuestion.value?.index ?? currentIndex.value);
const currentAnswer = computed(() => answers[currentQuestionIndex.value]);
const reportOpen = ref(false);
const reportCategory = ref(
    props.reports[String(currentQuestionIndex.value)]?.category ?? 'unclear_question',
);
const reportExplanation = ref(
    props.reports[String(currentQuestionIndex.value)]?.explanation ?? '',
);
const reportStatus = ref('');
const submitDialog = ref<HTMLDialogElement | null>(null);
const canvas = ref<HTMLCanvasElement | null>(null);
const remainingSeconds = ref(0);
const submitting = ref(false);
const submissionError = ref('');
const serverOffset = new Date(props.attempt.server_now).getTime() - Date.now();
const offlineExam = useOfflineExam(props.attempt.id);
const connectionOnline = ref(navigator.onLine);
const offlineReady = ref(false);
const storageError = ref('');
const syncStatus = ref<
    'idle' | 'syncing' | 'synchronized' | 'pending' | 'conflict'
>('idle');
const pendingCount = ref(0);
const submissionPending = ref(false);
let submissionIntentId: string | null = null;
let timer: number | undefined;
let heartbeatTimer: number | undefined;
const saveTimers = new Map<number, number>();
let drawing: Stroke | null = null;

const xsrfToken = (): string => {
    const match = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/);
    return match ? decodeURIComponent(match[1]) : '';
};
async function request(
    url: string,
    method: string,
    body: unknown,
): Promise<ServerAcknowledgement> {
    const response = await fetch(url, {
        method,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-XSRF-TOKEN': xsrfToken(),
        },
        body: JSON.stringify(body),
    });
    const payload = await response.json().catch(() => ({}));
    const acknowledgement = payload as ServerAcknowledgement;
    if (!response.ok)
        throw new Error(
            acknowledgement.message ||
                Object.values(acknowledgement.errors ?? {})
                    .flat()
                    .join(' ') ||
                'The server did not acknowledge this request.',
        );
    return acknowledgement;
}

function changed(index: number, immediate = false): void {
    answers[index].client_sequence += 1;
    saveStates[index] = 'saved_locally';
    const existing = saveTimers.get(index);
    if (existing) window.clearTimeout(existing);
    if (immediate) void saveAnswer(index);
    else
        saveTimers.set(
            index,
            window.setTimeout(() => void saveAnswer(index), 700),
        );
}
async function saveAnswer(index: number): Promise<void> {
    const answer = answers[index];
    const sequence = answer.client_sequence;
    saveStates[index] = 'saved_locally';
    try {
        if (offlineReady.value) {
            await offlineExam.saveAnswer(index, answer as OfflineAnswer);
            if (answer.client_sequence !== sequence) return void changed(index);
            if (connectionOnline.value) await synchronizePending();
            if (syncStatus.value !== 'conflict')
                saveStates[index] = connectionOnline.value
                    ? 'synchronized'
                    : 'saved_locally';
            return;
        }
        const ack = await request(
            `/student/examinations/attempts/${props.attempt.id}/answers/${index}`,
            'PUT',
            {
                client_sequence: sequence,
                objective_option_key: answer.objective_option_key,
                theory_text: answer.theory_text,
                handwriting_strokes: answer.handwriting_strokes,
            },
        );
        answer.server_saved_at = ack.server_saved_at ?? null;
        if (ack.stale) {
            if (answer.client_sequence === sequence)
                saveStates[index] = 'conflict';
            return;
        }
        if (answer.client_sequence === sequence)
            saveStates[index] = 'synchronized';
        else void changed(index);
    } catch {
        saveStates[index] = 'not_saved';
    }
}
async function synchronizePending(batchCount = 0): Promise<void> {
    if (!offlineReady.value || !connectionOnline.value) return;
    syncStatus.value = 'syncing';
    try {
        const result = await offlineExam.synchronize(
            props.attempt.approved_version_id,
            submissionIntentId,
        );
        pendingCount.value = (await offlineExam.pendingOperations()).length;
        const rejected = result.results.some(
            (item) => item.state === 'rejected' || item.state === 'stale',
        );
        syncStatus.value = rejected
            ? 'conflict'
            : pendingCount.value
              ? 'pending'
              : 'synchronized';
        result.results.forEach((item) => {
            const operation = item.question_index
                ? props.questions.find(
                      (question) => question.index === item.question_index,
                  )
                : undefined;
            if (operation && item.state !== 'acknowledged')
                saveStates[operation.index] = 'conflict';
        });
        if (!rejected && pendingCount.value > 0 && batchCount < 20) {
            await synchronizePending(batchCount + 1);
            return;
        }
        if (result.submission?.state === 'confirmed') {
            submissionPending.value = false;
            window.location.assign(
                `/student/examinations/attempts/${props.attempt.id}`,
            );
        }
    } catch {
        pendingCount.value = (
            await offlineExam.pendingOperations().catch(() => [] as never[])
        ).length;
        syncStatus.value = pendingCount.value ? 'pending' : 'conflict';
    }
}
const chooseOption = (key: string): void => {
    currentAnswer.value.objective_option_key = key;
    changed(currentQuestionIndex.value, true);
};
const retrySave = (): void => {
    saveStates[currentQuestionIndex.value] = 'saved_locally';
    void saveAnswer(currentQuestionIndex.value);
};

async function toggleReview(): Promise<void> {
    const index = currentQuestionIndex.value;
    const next = !flags[index];
    try {
        await request(
            `/student/examinations/attempts/${props.attempt.id}/review/${index}`,
            'PUT',
            { marked: next },
        );
        flags[index] = next;
    } catch {
        reportStatus.value = 'The review marker was not saved. Try again.';
    }
}
async function sendReport(): Promise<void> {
    reportStatus.value = 'Sending…';
    try {
        await request(
            `/student/examinations/attempts/${props.attempt.id}/reports/${currentQuestionIndex.value}`,
            'POST',
            {
                category: reportCategory.value,
                explanation: reportExplanation.value,
            },
        );
        reportStatus.value = 'Report saved. Your timer continues.';
    } catch (error) {
        reportStatus.value =
            error instanceof Error ? error.message : 'Report not saved.';
    }
}
async function sendHeartbeat(): Promise<void> {
    if (submitting.value) return;
    try {
        const acknowledgement = await request(
            `/student/examinations/attempts/${props.attempt.id}/heartbeat`,
            'PUT',
            {},
        );
        if (acknowledgement.status === 'submitted' && !submitting.value) {
            submitting.value = true;
            router.reload({ replace: true });
        }
    } catch {
        // A missed heartbeat is intentionally non-blocking; the server remains authoritative.
    }
}

const answered = (index: number): boolean => {
    const answer = answers[index];
    return Boolean(
        answer.objective_option_key ||
        answer.theory_text?.trim() ||
        answer.handwriting_strokes.length,
    );
};
const unansweredCount = computed(
    () => props.questions.filter((q) => !answered(q.index)).length,
);
const go = (index: number): void => {
    currentIndex.value = Math.min(Math.max(index, 1), props.questions.length);
    reportOpen.value = false;
};
const remainingLabel = computed(
    () =>
        `${String(Math.floor(remainingSeconds.value / 60)).padStart(2, '0')}:${String(remainingSeconds.value % 60).padStart(2, '0')}`,
);
function updateTimer(): void {
    remainingSeconds.value = Math.max(
        0,
        Math.ceil(
            (new Date(props.attempt.deadline_at).getTime() -
                (Date.now() + serverOffset)) /
                1000,
        ),
    );
    if (remainingSeconds.value === 0 && !submitting.value) {
        submitting.value = true;
        router.post(
            `/student/examinations/attempts/${props.attempt.id}/submit`,
            { confirmed: true },
            { replace: true },
        );
    }
}
async function submit(): Promise<void> {
    submitting.value = true;
    submissionError.value = '';
    saveTimers.forEach((timerId) => window.clearTimeout(timerId));
    saveTimers.clear();
    const pending = props.questions
        .map((question) => question.index)
        .filter(
            (index) =>
                saveStates[index] === 'not_saved' ||
                saveStates[index] === 'conflict',
        );
    if (!connectionOnline.value) {
        if (offlineReady.value) {
            submissionIntentId = await offlineExam.createSubmissionIntent();
            submissionPending.value = true;
            submitting.value = false;
            syncStatus.value = 'pending';
            return;
        }
        submitting.value = false;
        submissionError.value =
            'This device cannot store an offline submission safely. Reconnect before submitting.';
        return;
    }
    await Promise.all(pending.map((index) => saveAnswer(index)));
    if (offlineReady.value) await synchronizePending();
    if (
        pending.some(
            (index) =>
                saveStates[index] === 'not_saved' ||
                saveStates[index] === 'conflict',
        ) ||
        pendingCount.value > 0
    ) {
        submitting.value = false;
        submissionError.value =
            'One or more answers were not acknowledged by the server. Retry the save before submitting.';
        return;
    }
    router.post(
        `/student/examinations/attempts/${props.attempt.id}/submit`,
        { confirmed: true },
        {
            replace: true,
            onError: () => {
                submitting.value = false;
                submissionError.value =
                    'The server did not confirm submission. Your examination remains open; try again.';
            },
        },
    );
}

function canvasPoint(event: PointerEvent): Point {
    const rect = canvas.value!.getBoundingClientRect();
    return {
        x: Math.min(1, Math.max(0, (event.clientX - rect.left) / rect.width)),
        y: Math.min(1, Math.max(0, (event.clientY - rect.top) / rect.height)),
        pressure: event.pressure || 0.5,
        time: Date.now(),
    };
}
function pointerDown(event: PointerEvent): void {
    if (currentQuestion.value.question_type !== 'theory') return;
    canvas.value?.setPointerCapture(event.pointerId);
    drawing = { points: [canvasPoint(event)] };
    currentAnswer.value.handwriting_strokes.push(drawing);
    drawCanvas();
}
function pointerMove(event: PointerEvent): void {
    if (!drawing) return;
    drawing.points.push(canvasPoint(event));
    drawCanvas();
}
function pointerUp(): void {
    if (!drawing) return;
    drawing = null;
    changed(currentQuestionIndex.value);
}
function drawCanvas(): void {
    const element = canvas.value;
    if (!element) return;
    const rect = element.getBoundingClientRect();
    const ratio = window.devicePixelRatio || 1;
    if (
        element.width !== Math.round(rect.width * ratio) ||
        element.height !== Math.round(rect.height * ratio)
    ) {
        element.width = Math.round(rect.width * ratio);
        element.height = Math.round(rect.height * ratio);
    }
    const context = element.getContext('2d');
    if (!context) return;
    context.setTransform(ratio, 0, 0, ratio, 0, 0);
    context.clearRect(0, 0, rect.width, rect.height);
    context.strokeStyle = '#132c50';
    context.lineCap = 'round';
    context.lineJoin = 'round';
    for (const stroke of currentAnswer.value.handwriting_strokes) {
        if (stroke.points.length < 2) continue;
        context.beginPath();
        stroke.points.forEach((point, i) => {
            context.lineWidth = 1.4 + point.pressure * 2.6;
            const x = point.x * rect.width,
                y = point.y * rect.height;
            if (i === 0) {
                context.moveTo(x, y);
            } else {
                context.lineTo(x, y);
            }
        });
        context.stroke();
    }
}
function undoStroke(): void {
    currentAnswer.value.handwriting_strokes.pop();
    drawCanvas();
    changed(currentQuestionIndex.value);
}
function clearStrokes(): void {
    if (!window.confirm('Clear all handwriting for this question?')) return;
    currentAnswer.value.handwriting_strokes = [];
    drawCanvas();
    changed(currentQuestionIndex.value);
}

watch(currentIndex, async () => {
    reportCategory.value =
        props.reports[String(currentQuestionIndex.value)]?.category ?? 'unclear_question';
    reportExplanation.value = props.reports[String(currentQuestionIndex.value)]?.explanation ?? '';
    reportStatus.value = '';
    await nextTick();
    drawCanvas();
});
async function initializeOffline(): Promise<void> {
    try {
        await navigator.serviceWorker?.register('/examination-sw.js', {
            scope: '/',
        });
        const response = await request(
            `/student/examinations/attempts/${props.attempt.id}/offline/prepare`,
            'POST',
            {},
        );
        const offlinePackage = (
            response as ServerAcknowledgement & {
                offline_package?: OfflinePackage;
            }
        ).offline_package;
        if (!offlinePackage)
            throw new Error(
                'The server did not provide an offline examination package.',
            );
        await offlineExam.prepare(offlinePackage);
        await offlineExam.setApprovedVersion(props.attempt.approved_version_id);
        const localAnswers = await offlineExam.loadAnswers();
        Object.entries(localAnswers).forEach(([index, answer]) => {
            const local = answer as Answer;
            if (
                (local.client_sequence ?? 0) >=
                (answers[Number(index)]?.client_sequence ?? 0)
            )
                answers[Number(index)] = {
                    ...local,
                    handwriting_strokes: (local.handwriting_strokes ??
                        []) as Stroke[],
                };
        });
        submissionIntentId = await offlineExam.getSubmissionIntent();
        offlineReady.value = true;
        pendingCount.value = (await offlineExam.pendingOperations()).length;
        if (connectionOnline.value) await synchronizePending();
    } catch (error) {
        storageError.value =
            error instanceof Error
                ? error.message
                : 'Offline preparation could not be completed.';
    }
}
const onOnline = (): void => {
    connectionOnline.value = true;
    void synchronizePending();
};
const onOffline = (): void => {
    connectionOnline.value = false;
    syncStatus.value = 'pending';
};
const beforeUnload = (event: BeforeUnloadEvent): void => {
    if (
        Object.values(saveStates).some(
            (state) => state === 'not_saved' || state === 'conflict',
        )
    ) {
        event.preventDefault();
        event.returnValue = '';
    }
};
onMounted(() => {
    void initializeOffline();
    updateTimer();
    timer = window.setInterval(updateTimer, 1000);
    heartbeatTimer = window.setInterval(() => void sendHeartbeat(), 30000);
    window.addEventListener('beforeunload', beforeUnload);
    window.addEventListener('resize', drawCanvas);
    window.addEventListener('online', onOnline);
    window.addEventListener('offline', onOffline);
    nextTick(drawCanvas);
});
onUnmounted(() => {
    if (timer) window.clearInterval(timer);
    if (heartbeatTimer) window.clearInterval(heartbeatTimer);
    saveTimers.forEach((value) => window.clearTimeout(value));
    window.removeEventListener('beforeunload', beforeUnload);
    window.removeEventListener('resize', drawCanvas);
    window.removeEventListener('online', onOnline);
    window.removeEventListener('offline', onOffline);
});
</script>

<template>
    <Head :title="`${attempt.subject} examination | Keystone`" />
    <div class="kcbt-attempt">
        <a class="kcbt-skip" href="#question-workspace"
            >Skip to current question</a
        >
        <header class="kcbt-attempt__header">
            <div class="kcbt-brand">
                <img
                    src="/media/branding/keystone-crest.png"
                    width="38"
                    height="41"
                    alt=""
                /><span
                    ><strong>{{ attempt.subject }}</strong
                    ><small>{{ attempt.title }}</small></span
                >
            </div>
            <div
                class="kcbt-timer"
                :class="{ 'is-urgent': remainingSeconds <= 300 }"
                role="timer"
                aria-live="off"
            >
                <Clock3 :size="19" aria-hidden="true" /><span
                    ><small>TIME REMAINING</small
                    ><strong>{{ remainingLabel }}</strong></span
                >
            </div>
            <div class="kcbt-student">
                <strong>{{ attempt.student.full_name }}</strong
                ><small>{{ attempt.student.registration_number }}</small>
            </div>
        </header>

        <section
            class="kcbt-offline-status"
            aria-label="Examination connection and save status"
        >
            <span
                :class="connectionOnline ? 'is-online' : 'is-offline'"
                role="status"
                >{{ connectionOnline ? 'ONLINE' : 'OFFLINE' }}</span
            >
            <span>{{
                offlineReady
                    ? 'Offline readiness confirmed'
                    : 'Preparing local recovery…'
            }}</span>
            <span v-if="storageError" class="is-error">{{ storageError }}</span>
            <span v-else-if="syncStatus === 'conflict'" class="is-error"
                >A saved answer needs review before it can be
                synchronized.</span
            >
            <span v-else-if="submissionPending" class="is-warning"
                >Submission intent stored locally; server receipt is still
                pending.</span
            >
            <span v-else>{{
                pendingCount
                    ? `${pendingCount} answer(s) awaiting synchronization`
                    : syncStatus === 'synchronized'
                      ? 'Synchronized with server'
                      : 'Saved locally and ready'
            }}</span>
        </section>

        <section v-if="attempt.response_mode === 'hybrid'" class="kcbt-hybrid-notice" role="note">
            <strong>Hybrid examination</strong>
            <span>Your objective questions will be answered on Keystone CBT. Your theory examination will be completed on paper and marked by your teacher.</span>
        </section>

        <main id="question-workspace" class="kcbt-attempt__layout">
            <aside class="kcbt-navigator" aria-label="Question navigation">
                <p>QUESTIONS</p>
                <div>
                    <button
                        v-for="question in questions"
                        :key="question.index"
                        type="button"
                        :class="{
                            current: question.index === currentQuestionIndex,
                            answered: answered(question.index),
                            flagged: flags[question.index],
                        }"
                        :aria-current="
                            question.index === currentQuestionIndex ? 'step' : undefined
                        "
                        :aria-label="`Question ${question.index}${answered(question.index) ? ', answered' : ''}${flags[question.index] ? ', marked for review' : ''}`"
                        @click="go(questions.findIndex((item) => item.index === question.index) + 1)"
                    >
                        {{ question.number_label }}
                    </button>
                </div>
                <ul>
                    <li><span class="answered"></span>Answered</li>
                    <li><span class="flagged"></span>Review</li>
                </ul>
            </aside>

            <section class="kcbt-question" aria-labelledby="question-title">
                <header>
                    <div>
                        <p>
                            QUESTION {{ currentIndex }} OF
                            {{ questions.length }}
                        </p>
                        <h1 id="question-title">
                            {{
                                currentQuestion.question_type === 'objective'
                                    ? 'Choose one answer.'
                                    : 'Write your answer.'
                            }}
                        </h1>
                    </div>
                    <div
                        class="kcbt-save"
                        :class="`is-${saveStates[currentQuestionIndex]}`"
                        role="status"
                        aria-atomic="true"
                    >
                        <Save :size="16" aria-hidden="true" /><span>{{
                            saveStates[currentQuestionIndex] === 'synchronizing'
                                ? 'Synchronizing…'
                                : saveStates[currentQuestionIndex] === 'synchronized'
                                  ? 'Synchronized'
                                  : saveStates[currentQuestionIndex] === 'saved_locally'
                                    ? 'Saved locally'
                                    : saveStates[currentQuestionIndex] === 'conflict'
                                      ? 'Needs reconciliation'
                                      : 'Not saved'
                        }}</span
                        ><button
                            v-if="saveStates[currentQuestionIndex] === 'not_saved'"
                            type="button"
                            @click="retrySave"
                        >
                            Retry
                        </button>
                    </div>
                </header>
                <article class="kcbt-prompt">
                    <span>{{ currentQuestion.number_label }}</span>
                    <p>{{ currentQuestion.prompt }}</p>
                </article>

                <fieldset
                    v-if="currentQuestion.question_type === 'objective'"
                    class="kcbt-options"
                >
                    <legend>Select one option</legend>
                    <label
                        v-for="option in currentQuestion.options"
                        :key="option.option_key"
                        :class="{
                            selected:
                                currentAnswer.objective_option_key ===
                                option.option_key,
                        }"
                        ><input
                            type="radio"
                            :name="`question-${currentIndex}`"
                            :value="option.option_key"
                            :checked="
                                currentAnswer.objective_option_key ===
                                option.option_key
                            "
                            @change="chooseOption(option.option_key)"
                        /><strong>{{ option.option_key }}</strong
                        ><span>{{ option.content }}</span></label
                    >
                </fieldset>

                <div v-else class="kcbt-theory">
                    <label :for="`theory-${currentIndex}`"
                        >Typed answer<textarea
                            :id="`theory-${currentIndex}`"
                            v-model="currentAnswer.theory_text"
                            rows="8"
                            maxlength="20000"
                            @input="changed(currentIndex)"
                            placeholder="Type your explanation, calculations or working here."
                        ></textarea>
                    </label>
                    <section
                        class="kcbt-handwriting"
                        aria-labelledby="handwriting-title"
                    >
                        <header>
                            <div>
                                <h2 id="handwriting-title">
                                    Handwriting workspace
                                </h2>
                                <p>
                                    Use a mouse, touchscreen or pen tablet.
                                    Strokes are saved with this theory answer.
                                </p>
                            </div>
                            <div>
                                <button
                                    type="button"
                                    :disabled="
                                        !currentAnswer.handwriting_strokes
                                            .length
                                    "
                                    @click="undoStroke"
                                >
                                    <RotateCcw
                                        :size="16"
                                        aria-hidden="true"
                                    />Undo</button
                                ><button
                                    type="button"
                                    :disabled="
                                        !currentAnswer.handwriting_strokes
                                            .length
                                    "
                                    @click="clearStrokes"
                                >
                                    <Eraser
                                        :size="16"
                                        aria-hidden="true"
                                    />Clear
                                </button>
                            </div>
                        </header>
                        <canvas
                            ref="canvas"
                            width="900"
                            height="420"
                            tabindex="0"
                            aria-label="Handwriting surface for this theory question"
                            @pointerdown="pointerDown"
                            @pointermove="pointerMove"
                            @pointerup="pointerUp"
                            @pointercancel="pointerUp"
                        ></canvas
                        ><small
                            >{{
                                currentAnswer.handwriting_strokes.length
                            }}
                            stroke(s) · saved locally first; server
                            acknowledgment is shown above</small
                        >
                    </section>
                </div>

                <div class="kcbt-question__tools">
                    <button
                        type="button"
                        :class="{ active: flags[currentQuestionIndex] }"
                        @click="toggleReview"
                    >
                        <Bookmark :size="17" aria-hidden="true" />{{
                            flags[currentQuestionIndex]
                                ? 'Marked for review'
                                : 'Mark for review'
                        }}</button
                    ><button type="button" @click="reportOpen = !reportOpen">
                        <Flag :size="17" aria-hidden="true" />Report question
                        problem
                    </button>
                </div>
                <form
                    v-if="reportOpen"
                    class="kcbt-report"
                    @submit.prevent="sendReport"
                >
                    <h2>
                        <AlertTriangle :size="18" aria-hidden="true" />Report a
                        question problem
                    </h2>
                    <p>
                        This records the concern without changing the question,
                        score or timer.
                    </p>
                    <label
                        >Issue category<select v-model="reportCategory">
                            <option value="unclear_question">
                                Unclear question
                            </option>
                            <option value="missing_media">
                                Missing image or diagram
                            </option>
                            <option value="incorrect_options">
                                Incorrect answer options
                            </option>
                            <option value="formatting_problem">
                                Formatting problem
                            </option>
                        </select></label
                    ><label
                        >Optional explanation<textarea
                            v-model="reportExplanation"
                            rows="3"
                            maxlength="2000"
                        ></textarea></label
                    ><button type="submit">Save report</button
                    ><span role="status">{{ reportStatus }}</span>
                </form>

                <footer class="kcbt-question__footer">
                    <button
                        type="button"
                        :disabled="currentIndex === 1"
                        @click="go(currentIndex - 1)"
                    >
                        <ChevronLeft
                            :size="18"
                            aria-hidden="true"
                        />Previous</button
                    ><button
                        type="button"
                        class="kcbt-submit-open"
                        @click="submitDialog?.showModal()"
                    >
                        <Send :size="17" aria-hidden="true" />Submit examination</button
                    ><button
                        type="button"
                        :disabled="currentIndex === questions.length"
                        @click="go(currentIndex + 1)"
                    >
                        Next<ChevronRight :size="18" aria-hidden="true" />
                    </button>
                </footer>
            </section>
        </main>

        <dialog
            ref="submitDialog"
            class="kcbt-submit-dialog"
            aria-labelledby="submit-title"
        >
            <form method="dialog">
                <p>FINAL SUBMISSION</p>
                <h2 id="submit-title">Submit this examination?</h2>
                <strong
                    >{{ unansweredCount }} unanswered question{{
                        unansweredCount === 1 ? '' : 's'
                    }}</strong
                >
                <p>
                    Review any unanswered or marked questions first. After the
                    server confirms submission, answers are frozen and cannot be
                    reopened.
                </p>
                <p
                    v-if="submissionError"
                    class="kcbt-submit-dialog__error"
                    role="alert"
                >
                    {{ submissionError }}
                </p>
                <div>
                    <button type="submit">Continue reviewing</button
                    ><button
                        type="button"
                        :disabled="submitting"
                        @click="submit"
                    >
                        <Check :size="17" aria-hidden="true" />{{
                            submitting
                                ? 'Saving and submitting…'
                                : 'Confirm final submission'
                        }}
                    </button>
                </div>
            </form>
        </dialog>
    </div>
</template>
