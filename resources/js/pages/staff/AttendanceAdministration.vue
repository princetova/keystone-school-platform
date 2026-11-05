<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import {
    CalendarDays,
    CheckCircle2,
    Clock3,
    MapPinCheck,
    ShieldCheck,
    UsersRound,
} from '@lucide/vue';
import '../../../css/keystone-staff-attendance.css';
defineOptions({ layout: [] });
interface Teacher {
    id: number;
    name: string;
}
interface Point {
    id: number;
    name: string;
    status: string;
    verification_method: string;
    verifier_url: string | null;
    coverage_notes: string | null;
    verifiers: Array<{
        id: number;
        name: string;
        status: string;
        fingerprint: string;
    }>;
}
interface AttendanceRecord {
    id: number;
    teacher_name: string;
    date: string;
    day: string;
    checked_in_at: string;
    captured_at: string;
    status: string;
    late_status: string;
    point_name: string;
    verification_method: string;
}
const props = defineProps<{
    timezone: string;
    today: string;
    filters: { date: string; teacher: number | null; late_only: boolean };
    overview: Record<string, number | boolean>;
    records: AttendanceRecord[];
    teachers: Teacher[];
    reporting_points: Point[];
    workdays: any[];
    exceptions: any[];
    corrections: any[];
    enforcement_approved: boolean;
}>();
const pointForm = useForm({
    name: '',
    instructions: '',
    verification_method: 'signed_network',
    verifier_url: '',
    status: 'draft',
    coverage_notes: '',
});
const verifierForm = useForm({
    attendance_reporting_point_id: '',
    name: '',
    method: 'signed_network',
    public_key: '',
    status: 'pilot',
});
const workdayForm = useForm({
    attendance_reporting_point_id: '',
    work_date: props.today,
    opens_at: '06:30',
    late_after: '07:30',
    attendance_cutoff: '08:00',
    closes_at: '09:00',
    teacher_record_ids: [] as number[],
});
const exceptionForm = useForm({
    teacher_record_id: '',
    date_from: props.today,
    date_to: props.today,
    type: 'approved_leave',
    reason: '',
});
function filter(event: Event): void {
    const form = new FormData(event.target as HTMLFormElement);
    router.get(
        '/staff/attendance',
        {
            date: form.get('date'),
            teacher: form.get('teacher') || undefined,
            late_only: form.get('late_only') ? 1 : undefined,
        },
        { preserveState: true },
    );
}
function localTime(value: string): string {
    return new Intl.DateTimeFormat('en-NG', {
        dateStyle: 'medium',
        timeStyle: 'short',
        timeZone: props.timezone,
    }).format(new Date(value));
}
</script>
<template>
    <Head title="Staff Attendance Administration | Keystone British Schools" />
    <div class="ksa-shell ksa-admin">
        <a class="ksa-skip" href="#attendance-admin"
            >Skip to attendance register</a
        >
        <header class="ksa-topbar">
            <Link href="/" class="ksa-brand"
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="44"
                    height="48"
                    alt=""
                /><span
                    ><strong>KEYSTONE</strong
                    ><small>ATTENDANCE ADMINISTRATION</small></span
                ></Link
            ><Link href="/dashboard" class="ksa-back"
                >Application dashboard</Link
            >
        </header>
        <main id="attendance-admin" class="ksa-page" tabindex="-1">
            <section class="ksa-hero">
                <p class="ksa-eyebrow">PROTECTED STAFF REGISTER</p>
                <h1>Attendance <em>oversight.</em></h1>
                <p>
                    Server-controlled records, authorized exceptions and audited
                    corrections. Reporting timezone: {{ timezone }}.
                </p>
            </section>
            <div v-if="!enforcement_approved" class="ksa-banner">
                <ShieldCheck :size="22" aria-hidden="true" />
                <div>
                    <strong>Strict location enforcement is inactive.</strong
                    ><span
                        >It can only be enabled after the reporting point,
                        verifier infrastructure and lodge-exclusion coverage
                        test are approved.</span
                    >
                </div>
            </div>
            <section class="ksa-metrics" aria-label="Attendance overview">
                <article>
                    <UsersRound /><span>Scheduled</span
                    ><strong>{{ overview.scheduled }}</strong>
                </article>
                <article>
                    <CheckCircle2 /><span>Present</span
                    ><strong>{{ overview.present }}</strong>
                </article>
                <article>
                    <Clock3 /><span>Late</span
                    ><strong>{{ overview.late }}</strong>
                </article>
                <article>
                    <CalendarDays /><span>{{
                        overview.cutoff_passed ? 'Absent' : 'Pending'
                    }}</span
                    ><strong>{{
                        overview.cutoff_passed
                            ? overview.absent
                            : overview.pending
                    }}</strong>
                </article>
            </section>
            <section class="ksa-panel">
                <div class="ksa-section-head">
                    <div>
                        <p class="ksa-kicker">ATTENDANCE HISTORY</p>
                        <h2>Official register</h2>
                    </div>
                    <form class="ksa-filter" @submit.prevent="filter">
                        <input
                            name="date"
                            type="date"
                            :value="filters.date"
                        /><select name="teacher" :value="filters.teacher ?? ''">
                            <option value="">All staff</option>
                            <option
                                v-for="teacher in teachers"
                                :key="teacher.id"
                                :value="teacher.id"
                            >
                                {{ teacher.name }}
                            </option></select
                        ><label
                            ><input
                                name="late_only"
                                type="checkbox"
                                :checked="filters.late_only"
                            />
                            Late only</label
                        ><button>Apply</button>
                    </form>
                </div>
                <div class="ksa-table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Teacher</th>
                                <th>Date</th>
                                <th>Official time</th>
                                <th>Status</th>
                                <th>Reporting point</th>
                                <th>Verification</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="record in records" :key="record.id">
                                <td data-label="Teacher">
                                    {{ record.teacher_name }}
                                </td>
                                <td data-label="Date">
                                    {{ record.day }}, {{ record.date }}
                                </td>
                                <td data-label="Official time">
                                    {{ localTime(record.checked_in_at) }}
                                </td>
                                <td data-label="Status">
                                    <span class="ksa-tag"
                                        >{{ record.status }} ·
                                        {{
                                            record.late_status.replace('_', ' ')
                                        }}</span
                                    >
                                </td>
                                <td data-label="Reporting point">
                                    {{ record.point_name }}
                                </td>
                                <td data-label="Verification">
                                    {{
                                        record.verification_method.replace(
                                            '_',
                                            ' ',
                                        )
                                    }}
                                </td>
                            </tr>
                            <tr v-if="!records.length">
                                <td colspan="6">
                                    No matching attendance records.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <div class="ksa-admin-grid">
                <section class="ksa-panel">
                    <p class="ksa-kicker">REPORTING POINT</p>
                    <h2>Define a pilot location</h2>
                    <form
                        @submit.prevent="
                            pointForm.post('/staff/attendance/reporting-points')
                        "
                    >
                        <label
                            >Name<input
                                v-model="pointForm.name"
                                required
                                maxlength="120" /></label
                        ><label
                            >Verifier URL<input
                                v-model="pointForm.verifier_url"
                                type="url"
                                placeholder="https://onsite-verifier.school.local" /></label
                        ><label
                            >Method<select
                                v-model="pointForm.verification_method"
                            >
                                <option value="signed_network">
                                    Dedicated network verifier
                                </option>
                                <option value="managed_station">
                                    Managed attendance station
                                </option>
                            </select></label
                        ><label
                            >Instructions<textarea
                                v-model="pointForm.instructions"
                                maxlength="500"
                            ></textarea></label
                        ><button
                            class="ksa-primary"
                            :disabled="pointForm.processing"
                        >
                            Save non-enforcing point</button
                        ><small
                            v-for="error in pointForm.errors"
                            :key="error"
                            class="ksa-error"
                            >{{ error }}</small
                        >
                    </form>
                </section>
                <section class="ksa-panel">
                    <p class="ksa-kicker">CRYPTOGRAPHIC VERIFIER</p>
                    <h2>Register a verifier key</h2>
                    <form
                        @submit.prevent="
                            verifierForm.post('/staff/attendance/verifiers')
                        "
                    >
                        <label
                            >Reporting point<select
                                v-model="
                                    verifierForm.attendance_reporting_point_id
                                "
                                required
                            >
                                <option value="">Choose point</option>
                                <option
                                    v-for="point in reporting_points"
                                    :key="point.id"
                                    :value="String(point.id)"
                                >
                                    {{ point.name }}
                                </option>
                            </select></label
                        ><label
                            >Name<input
                                v-model="verifierForm.name"
                                required /></label
                        ><label
                            >Base64 Ed25519 public key<textarea
                                v-model="verifierForm.public_key"
                                required
                            ></textarea></label
                        ><label
                            >Status<select v-model="verifierForm.status">
                                <option value="disabled">Disabled</option>
                                <option value="pilot">Pilot</option>
                                <option value="active">Active</option>
                            </select></label
                        ><button
                            class="ksa-primary"
                            :disabled="verifierForm.processing"
                        >
                            Register verifier</button
                        ><small
                            v-for="error in verifierForm.errors"
                            :key="error"
                            class="ksa-error"
                            >{{ error }}</small
                        >
                    </form>
                </section>
                <section class="ksa-panel">
                    <p class="ksa-kicker">SCHEDULE</p>
                    <h2>Create a workday</h2>
                    <form
                        @submit.prevent="
                            workdayForm.post('/staff/attendance/workdays')
                        "
                    >
                        <label
                            >Reporting point<select
                                v-model="
                                    workdayForm.attendance_reporting_point_id
                                "
                                required
                            >
                                <option value="">Choose point</option>
                                <option
                                    v-for="point in reporting_points"
                                    :key="point.id"
                                    :value="String(point.id)"
                                >
                                    {{ point.name }}
                                </option>
                            </select></label
                        ><label
                            >Date<input
                                v-model="workdayForm.work_date"
                                type="date"
                                required
                        /></label>
                        <div class="ksa-fields">
                            <label
                                >Opens<input
                                    v-model="workdayForm.opens_at"
                                    type="time"
                                    required /></label
                            ><label
                                >Late after<input
                                    v-model="workdayForm.late_after"
                                    type="time" /></label
                            ><label
                                >Cutoff<input
                                    v-model="workdayForm.attendance_cutoff"
                                    type="time"
                                    required /></label
                            ><label
                                >Closes<input
                                    v-model="workdayForm.closes_at"
                                    type="time"
                                    required
                            /></label>
                        </div>
                        <fieldset>
                            <legend>Scheduled teachers</legend>
                            <label
                                v-for="teacher in teachers"
                                :key="teacher.id"
                                class="ksa-check"
                                ><input
                                    v-model="workdayForm.teacher_record_ids"
                                    type="checkbox"
                                    :value="teacher.id"
                                />{{ teacher.name }}</label
                            >
                        </fieldset>
                        <button
                            class="ksa-primary"
                            :disabled="workdayForm.processing"
                        >
                            Schedule workday</button
                        ><small
                            v-for="error in workdayForm.errors"
                            :key="error"
                            class="ksa-error"
                            >{{ error }}</small
                        >
                    </form>
                </section>
                <section class="ksa-panel">
                    <p class="ksa-kicker">AUTHORIZED EXCEPTION</p>
                    <h2>Record leave or duty</h2>
                    <form
                        @submit.prevent="
                            exceptionForm.post('/staff/attendance/exceptions')
                        "
                    >
                        <label
                            >Teacher<select
                                v-model="exceptionForm.teacher_record_id"
                                required
                            >
                                <option value="">Choose teacher</option>
                                <option
                                    v-for="teacher in teachers"
                                    :key="teacher.id"
                                    :value="String(teacher.id)"
                                >
                                    {{ teacher.name }}
                                </option>
                            </select></label
                        ><label
                            >Type<select v-model="exceptionForm.type">
                                <option value="approved_leave">
                                    Approved leave
                                </option>
                                <option value="authorized_absence">
                                    Authorized absence
                                </option>
                                <option value="off_campus_duty">
                                    Off-campus duty
                                </option>
                                <option value="network_outage">
                                    Network outage
                                </option>
                            </select></label
                        >
                        <div class="ksa-fields">
                            <label
                                >From<input
                                    v-model="exceptionForm.date_from"
                                    type="date" /></label
                            ><label
                                >To<input
                                    v-model="exceptionForm.date_to"
                                    type="date"
                            /></label>
                        </div>
                        <label
                            >Reason<textarea
                                v-model="exceptionForm.reason"
                                required
                                minlength="10"
                            ></textarea></label
                        ><button
                            class="ksa-primary"
                            :disabled="exceptionForm.processing"
                        >
                            Record exception</button
                        ><small
                            v-for="error in exceptionForm.errors"
                            :key="error"
                            class="ksa-error"
                            >{{ error }}</small
                        >
                    </form>
                </section>
            </div>
            <section class="ksa-panel">
                <p class="ksa-kicker">CURRENT CONFIGURATION</p>
                <h2>Reporting points and verifiers</h2>
                <div class="ksa-card-list">
                    <article v-for="point in reporting_points" :key="point.id">
                        <MapPinCheck aria-hidden="true" />
                        <div>
                            <strong>{{ point.name }}</strong
                            ><span
                                >{{ point.status }} ·
                                {{
                                    point.verification_method.replace('_', ' ')
                                }}</span
                            ><small
                                v-for="verifier in point.verifiers"
                                :key="verifier.id"
                                >{{ verifier.name }} — {{ verifier.status }} —
                                {{ verifier.fingerprint.slice(0, 12) }}…</small
                            >
                        </div>
                    </article>
                    <p v-if="!reporting_points.length">
                        No reporting point has been configured.
                    </p>
                </div>
            </section>
        </main>
    </div>
</template>
