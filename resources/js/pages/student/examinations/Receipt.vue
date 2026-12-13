<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2, ShieldCheck } from '@lucide/vue';
import '../../../../css/keystone-cbt.css';

defineOptions({ layout: [] });
const props = defineProps<{
    attempt: {
        id: number;
        title: string;
        subject: string;
        submitted_at: string | null;
        submission_reason: string | null;
        receipt_code: string | null;
        response_mode: 'digital' | 'hybrid';
        paper_theory_status: string | null;
    };
}>();
const submitted = props.attempt.submitted_at
    ? new Intl.DateTimeFormat('en-NG', {
          dateStyle: 'full',
          timeStyle: 'medium',
          timeZone: 'Africa/Lagos',
      }).format(new Date(props.attempt.submitted_at))
    : 'Pending';
</script>

<template>
    <Head title="Examination submission receipt | Keystone" />
    <main class="kcbt-receipt">
        <section aria-labelledby="receipt-title">
            <img
                src="/media/branding/keystone-crest.png"
                width="58"
                height="62"
                alt=""
            />
            <p>SERVER-CONFIRMED SUBMISSION</p>
            <CheckCircle2 :size="48" aria-hidden="true" />
            <h1 id="receipt-title">
                {{ attempt.response_mode === 'hybrid' ? 'Your objective examination is submitted.' : 'Your examination is submitted.' }}
            </h1>
            <p>
                The server has frozen your last acknowledged answers. This
                attempt cannot be reopened or changed.
                <template v-if="attempt.response_mode === 'hybrid'">
                    Your paper-theory script remains pending teacher assessment.
                </template>
            </p>
            <dl>
                <div>
                    <dt>Examination</dt>
                    <dd>{{ attempt.subject }} · {{ attempt.title }}</dd>
                </div>
                <div>
                    <dt>Submitted</dt>
                    <dd>{{ submitted }}</dd>
                </div>
                <div>
                    <dt>Submission</dt>
                    <dd>
                        {{
                            attempt.submission_reason === 'deadline'
                                ? 'Automatically finalized at the server deadline'
                                : 'Confirmed by you and the server'
                        }}
                    </dd>
                </div>
                <div v-if="attempt.response_mode === 'hybrid'">
                    <dt>Paper theory</dt>
                    <dd>{{ attempt.paper_theory_status?.replaceAll('_', ' ') }}</dd>
                </div>
                <div>
                    <dt>Receipt</dt>
                    <dd class="kcbt-receipt__code">
                        {{ attempt.receipt_code }}
                    </dd>
                </div>
            </dl>
            <div class="kcbt-receipt__assurance">
                <ShieldCheck :size="18" aria-hidden="true" />Saved answers
                remain private. Results are not published in this phase.
            </div>
            <Link href="/student/examinations"
                ><ArrowLeft :size="17" aria-hidden="true" />Return to
                examinations</Link
            >
        </section>
    </main>
</template>
