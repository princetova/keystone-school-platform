<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowLeft,
    CheckCircle2,
    Clock3,
    MapPinCheck,
    ShieldCheck,
    TriangleAlert,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import '../../../css/keystone-staff-attendance.css';

defineOptions({ layout: [] });
interface Workday {
    date: string;
    opens_at: string;
    late_after: string | null;
    closes_at: string;
    point_name: string;
    point_instructions: string | null;
    verification_method: string;
    enforcement_ready: boolean;
}
interface RecordData {
    date: string;
    checked_in_at: string;
    effective_check_in_at: string | null;
    status: string;
    late_status: string;
    point_name: string;
    verification_method: string;
}
const props = defineProps<{
    teacher: { first_name: string; full_name: string };
    timezone: string;
    workday: Workday | null;
    latest_record: RecordData | null;
}>();
const busy = ref(false);
const message = ref('');
const failed = ref(false);
const todayRecord = computed(() =>
    props.latest_record?.date === props.workday?.date
        ? props.latest_record
        : null,
);

function xsrfToken(): string {
    const match = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/);
    return match ? decodeURIComponent(match[1]) : '';
}
async function json(url: string, body: unknown = {}): Promise<any> {
    const response = await fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-XSRF-TOKEN': xsrfToken(),
        },
        body: JSON.stringify(body),
    });
    const data = await response.json().catch(() => ({}));
    if (!response.ok)
        throw new Error(
            data?.errors?.attendance?.[0] ??
                data?.message ??
                'The request could not be completed.',
        );
    return data;
}
async function registerAttendance(): Promise<void> {
    busy.value = true;
    failed.value = false;
    message.value = 'Requesting a short-lived attendance challenge…';
    try {
        const challenge = await json('/teacher/attendance/challenge');
        message.value = 'Verifying the designated onsite connection…';
        let attestation: any;
        try {
            const verifierResponse = await fetch(challenge.verifier_url, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    version: 'keystone-attendance-v1',
                    challenge_id: challenge.challenge_id,
                    nonce: challenge.nonce,
                    teacher_id: challenge.teacher_id,
                    workday_id: challenge.workday_id,
                }),
            });
            if (!verifierResponse.ok) throw new Error();
            attestation = await verifierResponse.json();
        } catch {
            throw new Error(
                'The approved onsite verifier could not be reached. Move to the designated reporting point or follow the authorized exception process.',
            );
        }
        const result = await json('/teacher/attendance/check-in', {
            ...attestation,
            challenge_id: challenge.challenge_id,
            nonce: challenge.nonce,
        });
        message.value = result.message;
        failed.value = false;
        router.reload({ only: ['latest_record'] });
    } catch (error) {
        failed.value = true;
        message.value =
            error instanceof Error
                ? error.message
                : 'Attendance could not be registered.';
    } finally {
        busy.value = false;
    }
}
function time(value: string | null | undefined): string {
    return value
        ? new Intl.DateTimeFormat('en-NG', {
              hour: '2-digit',
              minute: '2-digit',
              timeZone: props.timezone,
          }).format(new Date(value))
        : '—';
}
</script>

<template>
    <Head title="Register Staff Attendance | Keystone British Schools" />
    <div class="ksa-shell">
        <a class="ksa-skip" href="#attendance-content"
            >Skip to attendance content</a
        >
        <header class="ksa-topbar">
            <Link href="/teacher" class="ksa-brand"
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="44"
                    height="48"
                    alt=""
                /><span
                    ><strong>KEYSTONE</strong
                    ><small>TEACHER PORTAL</small></span
                ></Link
            ><Link href="/teacher" class="ksa-back"
                ><ArrowLeft :size="17" aria-hidden="true" />Back to
                workspace</Link
            >
        </header>
        <main id="attendance-content" class="ksa-page" tabindex="-1">
            <section class="ksa-hero">
                <p class="ksa-eyebrow">AUTHORIZED STAFF ATTENDANCE</p>
                <h1>
                    Good morning, <em>{{ teacher.first_name }}.</em>
                </h1>
                <p>
                    Register at the school’s designated reporting point. Your
                    official time is recorded by the server in {{ timezone }}.
                </p>
            </section>
            <div class="ksa-grid">
                <section
                    class="ksa-panel ksa-checkin"
                    aria-labelledby="register-title"
                >
                    <div class="ksa-icon">
                        <MapPinCheck :size="26" aria-hidden="true" />
                    </div>
                    <p class="ksa-kicker">DESIGNATED REPORTING POINT</p>
                    <h2 id="register-title">
                        {{ workday?.point_name ?? 'No workday scheduled' }}
                    </h2>
                    <p>
                        {{
                            workday?.point_instructions ??
                            'Your account does not have an attendance workday scheduled for today.'
                        }}
                    </p>
                    <dl v-if="workday">
                        <div>
                            <dt>Check-in window</dt>
                            <dd>
                                {{ workday.opens_at }} – {{ workday.closes_at }}
                            </dd>
                        </div>
                        <div>
                            <dt>Late after</dt>
                            <dd>
                                {{ workday.late_after ?? 'Not configured' }}
                            </dd>
                        </div>
                        <div>
                            <dt>Verification</dt>
                            <dd>
                                {{
                                    workday.verification_method.replace(
                                        '_',
                                        ' ',
                                    )
                                }}
                            </dd>
                        </div>
                    </dl>
                    <div v-if="todayRecord" class="ksa-state is-success">
                        <CheckCircle2 :size="22" aria-hidden="true" />
                        <div>
                            <strong>Attendance registered</strong
                            ><span
                                >{{
                                    time(
                                        todayRecord.effective_check_in_at ??
                                            todayRecord.checked_in_at,
                                    )
                                }}
                                ·
                                {{
                                    todayRecord.late_status.replace('_', ' ')
                                }}</span
                            >
                        </div>
                    </div>
                    <button
                        v-else
                        type="button"
                        class="ksa-primary"
                        :disabled="busy || !workday?.enforcement_ready"
                        @click="registerAttendance"
                    >
                        <Clock3 :size="19" aria-hidden="true" />{{
                            busy ? 'Verifying presence…' : 'Register attendance'
                        }}
                    </button>
                    <p
                        v-if="workday && !workday.enforcement_ready"
                        class="ksa-notice"
                    >
                        <TriangleAlert :size="18" aria-hidden="true" />Location
                        enforcement is not yet approved for live use. Use the
                        school’s authorized exception process.
                    </p>
                    <p
                        v-if="message"
                        class="ksa-feedback"
                        :class="{ 'is-error': failed }"
                        role="status"
                        aria-live="polite"
                    >
                        {{ message }}
                    </p>
                </section>
                <aside class="ksa-panel ksa-assurance">
                    <ShieldCheck :size="28" aria-hidden="true" />
                    <h2>Privacy and assurance</h2>
                    <p>
                        The system checks a short-lived signed response from the
                        approved onsite verifier. It does not continuously track
                        your location.
                    </p>
                    <ul>
                        <li>
                            GPS, Wi-Fi name and browser claims are not accepted
                            as proof.
                        </li>
                        <li>Your timestamp is controlled by the server.</li>
                        <li>Teachers cannot edit attendance records.</li>
                        <li>Network outages require an audited exception.</li>
                    </ul>
                </aside>
            </div>
        </main>
    </div>
</template>
