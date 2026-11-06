<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    Check,
    ChevronDown,
    Clock3,
    LogOut,
    RotateCcw,
    ShieldCheck,
    X,
} from '@lucide/vue';
import '../../../../css/keystone-examination-approval.css';

defineOptions({ layout: [] });
type Question = {
    id: number;
    question_type: string;
    sequence: number;
    number_label: string;
    prompt: string;
    marks: string;
    correct_option_key: string | null;
    import_warning: string | null;
    options: Array<{ option_key: string; content: string }>;
};
type Paper = {
    id: number;
    title: string;
    type: string;
    state: string;
    duration_minutes: number;
    revision_number: number;
    expected_total_marks: string;
    submitted_at: string | null;
    teacher: string;
    session: string;
    grade: string;
    subject: string;
    questions: Question[];
    events: Array<{
        action: string;
        reason: string | null;
        from_state: string;
        to_state: string;
        created_at: string;
    }>;
};
defineProps<{ papers: Paper[]; status: string | null }>();

const decision = useForm({ decision: 'approve', reason: '' });
const schedule = useForm({
    opens_at: '',
    closes_at: '',
    duration_minutes: 60,
    instructions: '',
});
const decide = (paper: Paper, action: string) => {
    decision.decision = action;
    decision.post(`/staff/examinations/${paper.id}/decision`, {
        preserveScroll: true,
    });
};
const schedulePaper = (paper: Paper) =>
    schedule.post(`/staff/examinations/${paper.id}/schedule`, {
        preserveScroll: true,
    });
</script>

<template>
    <Head title="Examination approval centre | Keystone" />
    <div class="kea">
        <a href="#approval-content" class="kea__skip">Skip to approvals</a>
        <header class="kea__header">
            <Link href="/" class="kea__brand"
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="42"
                    height="45"
                    alt=""
                /><span
                    ><strong>KEYSTONE</strong
                    ><small>EXAMINATION APPROVAL CENTRE</small></span
                ></Link
            >
            <nav aria-label="Staff navigation">
                <Link href="/teacher">Teacher portal</Link
                ><Link href="/logout" method="post" as="button"
                    ><LogOut :size="16" aria-hidden="true" />Sign out</Link
                >
            </nav>
        </header>
        <main id="approval-content" class="kea__main">
            <section class="kea__intro">
                <p>AUTHORIZED STAFF WORKSPACE</p>
                <h1>Review, approve and schedule.</h1>
                <span
                    ><ShieldCheck :size="18" />Default-deny administrative
                    access</span
                >
            </section>
            <p v-if="status" class="kea__status" role="status">{{ status }}</p>
            <div v-if="papers.length" class="kea__list">
                <article
                    v-for="paper in papers"
                    :key="paper.id"
                    class="kea__paper"
                >
                    <header>
                        <div>
                            <p>
                                {{ paper.session }} · {{ paper.grade }} ·
                                {{ paper.subject }}
                            </p>
                            <h2>{{ paper.title }}</h2>
                            <span
                                >{{ paper.teacher }} · {{ paper.type }} ·
                                {{ paper.duration_minutes }} min ·
                                {{ paper.expected_total_marks }} marks</span
                            >
                        </div>
                        <strong>{{ paper.state.replaceAll('_', ' ') }}</strong>
                    </header>
                    <details>
                        <summary>
                            Full paper preview <ChevronDown :size="18" />
                        </summary>
                        <ol class="kea__questions">
                            <li
                                v-for="question in paper.questions"
                                :key="question.id"
                            >
                                <p>
                                    <b>{{ question.number_label }}.</b>
                                    {{ question.prompt }}
                                    <em>{{ question.marks }} marks</em>
                                </p>
                                <ul v-if="question.options.length">
                                    <li
                                        v-for="option in question.options"
                                        :key="option.option_key"
                                        :class="{
                                            'is-answer':
                                                option.option_key ===
                                                question.correct_option_key,
                                        }"
                                    >
                                        {{ option.option_key }}.
                                        {{ option.content }}
                                    </li>
                                </ul>
                                <small v-if="question.import_warning"
                                    >Warning:
                                    {{ question.import_warning }}</small
                                >
                            </li>
                        </ol>
                    </details>
                    <section
                        v-if="paper.state === 'submitted_for_approval'"
                        class="kea__actions"
                        aria-label="Review decision"
                    >
                        <label
                            >Decision reason
                            <textarea
                                v-model="decision.reason"
                                :aria-describedby="`reason-help-${paper.id}`"
                                rows="3"
                                placeholder="Required when corrections are requested or the paper is rejected"
                            ></textarea></label
                        ><small :id="`reason-help-${paper.id}`"
                            >Approval does not publish questions to
                            students.</small
                        >
                        <div>
                            <button
                                type="button"
                                class="kea__approve"
                                :disabled="decision.processing"
                                @click="decide(paper, 'approve')"
                            >
                                <Check :size="17" />Approve exact revision</button
                            ><button
                                type="button"
                                :disabled="decision.processing"
                                @click="decide(paper, 'return')"
                            >
                                <RotateCcw :size="17" />Request corrections</button
                            ><button
                                type="button"
                                class="kea__reject"
                                :disabled="decision.processing"
                                @click="decide(paper, 'reject')"
                            >
                                <X :size="17" />Reject
                            </button>
                        </div>
                    </section>
                    <form
                        v-if="paper.state === 'approved'"
                        class="kea__schedule"
                        @submit.prevent="schedulePaper(paper)"
                    >
                        <h3><Clock3 :size="18" />Schedule approved version</h3>
                        <label
                            >Opens (Africa/Lagos)<input
                                v-model="schedule.opens_at"
                                type="datetime-local"
                                required /></label
                        ><label
                            >Closes (Africa/Lagos)<input
                                v-model="schedule.closes_at"
                                type="datetime-local"
                                required /></label
                        ><label
                            >Duration (minutes)<input
                                v-model.number="schedule.duration_minutes"
                                type="number"
                                min="5"
                                max="480"
                                required /></label
                        ><label
                            >Student instructions<textarea
                                v-model="schedule.instructions"
                                rows="2"
                            ></textarea></label
                        ><button type="submit" :disabled="schedule.processing">
                            Create protected schedule
                        </button>
                        <p>
                            Students receive metadata only. The full duration
                            must fit inside the opening window.
                        </p>
                    </form>
                    <details v-if="paper.events.length" class="kea__audit">
                        <summary>Audit trail</summary>
                        <ol>
                            <li
                                v-for="event in paper.events"
                                :key="event.created_at"
                            >
                                <strong>{{ event.action }}</strong> ·
                                {{ event.to_state }} ·
                                {{
                                    new Date(event.created_at).toLocaleString()
                                }}
                                <p v-if="event.reason">{{ event.reason }}</p>
                            </li>
                        </ol>
                    </details>
                </article>
            </div>
            <section v-else class="kea__empty">
                <ShieldCheck :size="24" />
                <h2>No papers await review.</h2>
                <p>
                    Submitted teacher papers will appear here. Drafts are never
                    exposed.
                </p>
            </section>
        </main>
    </div>
</template>
