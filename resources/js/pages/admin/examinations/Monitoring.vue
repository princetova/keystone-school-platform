<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { AlertTriangle, ArrowUpRight, CheckCircle2, Clock3, RefreshCw, ShieldCheck } from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import '../../../../css/keystone-admin-portal.css';

defineOptions({ layout: [] });

type Examination = {
    id: number; title: string; subject: string; grade: string; session: string;
    opens_at: string; closes_at: string; duration_minutes: number;
    group: 'upcoming' | 'active' | 'completed'; eligible: number; started: number;
    submitted: number; in_progress: number; not_started: number; attention: number;
};
type MonitoringRow = {
    student: string; registration_number: string; class: string; status: string;
    start_time: string | null; last_server_contact: string | null;
    time_remaining_seconds: number | null; submission_status: string;
    reported_problems: Array<{ category: string; question_index: number; reported_at: string | null }>;
};

const props = defineProps<{
    examinations: Examination[];
    groups: { upcoming: Examination[]; active: Examination[]; completed: Examination[]; attention: Examination[] };
    selected_examination: Examination | null;
    monitoring: { rows: MonitoringRow[]; pagination: { current_page: number; last_page: number; from: number | null; to: number | null; total: number } } | null;
    filters: { examination: number | null; status: string; search: string };
    stale_after_seconds: number; last_updated_at: string;
}>();

const statusOptions = ['not_started', 'in_progress_recent', 'in_progress_stale', 'submitted', 'finalized_by_deadline', 'requires_attention'];
const refreshing = ref(false);
const pollingError = ref(false);
let pollTimer: number | undefined;
const selectedId = computed(() => props.selected_examination?.id ?? null);
const formatTime = (value: string | null): string => value ? new Intl.DateTimeFormat('en-NG', { timeStyle: 'short', timeZone: 'Africa/Lagos' }).format(new Date(value)) : '—';
const formatDateTime = (value: string): string => new Intl.DateTimeFormat('en-NG', { dateStyle: 'medium', timeStyle: 'short', timeZone: 'Africa/Lagos' }).format(new Date(value));
const statusLabel = (value: string): string => value.replaceAll('_', ' ');
const remaining = (value: number | null): string => value === null ? '—' : `${Math.floor(value / 60)}m ${value % 60}s`;
const poll = (): void => {
    if (document.hidden || refreshing.value) return;
    refreshing.value = true;
    router.get('/admin/examinations/monitoring', props.filters, { only: ['examinations', 'groups', 'selected_examination', 'monitoring', 'last_updated_at'], preserveState: true, preserveScroll: true, replace: true, onSuccess: () => { pollingError.value = false; }, onError: () => { pollingError.value = true; }, onFinish: () => { refreshing.value = false; } });
};
const openExamination = (id: number): void => { router.get('/admin/examinations/monitoring', { examination: id }, { preserveState: true, preserveScroll: true }); };
const applyFilters = (event: Event): void => { const form = event.currentTarget as HTMLFormElement; const data = Object.fromEntries(new FormData(form).entries()); router.get('/admin/examinations/monitoring', { ...data, examination: selectedId.value }, { preserveState: true, preserveScroll: true }); };
const page = (value: number): void => router.get('/admin/examinations/monitoring', { ...props.filters, page: value }, { preserveState: true, preserveScroll: true });
onMounted(() => { pollTimer = window.setInterval(poll, 20000); document.addEventListener('visibilitychange', poll); });
onUnmounted(() => { if (pollTimer) window.clearInterval(pollTimer); document.removeEventListener('visibilitychange', poll); });
</script>

<template>
    <Head title="Examination monitoring | Keystone British Schools" />
    <div class="kap kem">
        <main class="kap__main" tabindex="-1">
            <header class="kem__topbar"><div><p class="kap__kicker">Administrative portal / live operations</p><h1>Examination Monitoring Centre</h1><p>Observe server-derived participation without exposing answers or changing an active attempt.</p></div><Link href="/admin" class="kap__button">Back to administration <ArrowUpRight :size="16" aria-hidden="true" /></Link></header>
            <div class="kem__trust"><ShieldCheck :size="18" aria-hidden="true" /><span><strong>Observation only</strong><small>No timing, answer or submission controls are available here.</small></span><span class="kem__refresh"><RefreshCw :size="15" :class="{ 'is-spinning': refreshing }" aria-hidden="true" />{{ refreshing ? 'Refreshing…' : `Updated ${formatDateTime(last_updated_at)}` }}</span></div>
            <p v-if="pollingError" class="kem__warning" role="alert"><AlertTriangle :size="17" aria-hidden="true" />Live refresh failed. The figures below may be stale; retry shortly.</p>
            <section class="kem__groups" aria-label="Examination groups">
                <button v-for="item in groups.active" :key="`active-${item.id}`" type="button" class="kem__exam is-active" :aria-pressed="selectedId === item.id" @click="openExamination(item.id)"><span class="kem__eyebrow">ACTIVE NOW</span><strong>{{ item.title }}</strong><small>{{ item.subject }} · {{ item.grade }}</small><b>{{ item.in_progress }} in progress · {{ item.attention }} attention</b></button>
                <button v-for="item in groups.upcoming" :key="`upcoming-${item.id}`" type="button" class="kem__exam" :aria-pressed="selectedId === item.id" @click="openExamination(item.id)"><span class="kem__eyebrow">UPCOMING</span><strong>{{ item.title }}</strong><small>{{ formatDateTime(item.opens_at) }} · {{ item.subject }}</small><b>{{ item.eligible }} eligible students</b></button>
                <button v-for="item in groups.completed" :key="`completed-${item.id}`" type="button" class="kem__exam" :aria-pressed="selectedId === item.id" @click="openExamination(item.id)"><span class="kem__eyebrow">COMPLETED</span><strong>{{ item.title }}</strong><small>{{ item.subject }} · {{ item.grade }}</small><b>{{ item.submitted }} submitted · {{ item.attention }} attention</b></button>
                <p v-if="!examinations.length" class="kem__empty">No scheduled examinations are available to this administrator.</p>
            </section>
            <section v-if="selected_examination" class="kem__detail" aria-labelledby="monitoring-title">
                <header class="kem__detail-head"><div><p class="kap__kicker">{{ selected_examination.subject }} · {{ selected_examination.grade }} · {{ selected_examination.session }}</p><h2 id="monitoring-title">{{ selected_examination.title }}</h2><p>{{ formatDateTime(selected_examination.opens_at) }} — {{ formatDateTime(selected_examination.closes_at) }} · {{ selected_examination.duration_minutes }} minutes</p></div><Clock3 :size="27" aria-hidden="true" /></header>
                <div class="kem__summary" aria-label="Participation overview"><article><span>Eligible</span><strong>{{ selected_examination.eligible }}</strong></article><article><span>Started</span><strong>{{ selected_examination.started }}</strong></article><article><span>In progress</span><strong>{{ selected_examination.in_progress }}</strong></article><article><span>Not started</span><strong>{{ selected_examination.not_started }}</strong></article><article><span>Submitted</span><strong>{{ selected_examination.submitted }}</strong></article><article><span>Attention</span><strong>{{ selected_examination.attention }}</strong></article></div>
                <form class="kem__filters" @submit.prevent="applyFilters"><label>Student search<input name="search" type="search" :value="filters.search" placeholder="Name or registration number" /></label><label>Status<select name="status" :value="filters.status"><option value="">All statuses</option><option v-for="value in statusOptions" :key="value" :value="value">{{ statusLabel(value) }}</option></select></label><button type="submit" class="kap__button">Apply filters</button></form>
                <div v-if="monitoring?.rows.length" class="kem__table-wrap"><table class="kem__table"><caption class="sr-only">Student examination monitoring</caption><thead><tr><th scope="col">Student</th><th scope="col">Class</th><th scope="col">Examination status</th><th scope="col">Start / last contact</th><th scope="col">Time remaining</th><th scope="col">Problems</th></tr></thead><tbody><tr v-for="row in monitoring.rows" :key="row.registration_number"><td><strong>{{ row.student }}</strong><small>{{ row.registration_number }}</small></td><td>{{ row.class }}</td><td><span class="kem__status" :data-status="row.status">{{ statusLabel(row.status) }}</span></td><td><span>{{ formatTime(row.start_time) }}</span><small>Contact {{ formatTime(row.last_server_contact) }}</small></td><td>{{ remaining(row.time_remaining_seconds) }}</td><td><span v-if="row.reported_problems.length" class="kem__problem">{{ row.reported_problems.length }} reported</span><span v-else>—</span></td></tr></tbody></table></div>
                <div v-else class="kem__empty"><CheckCircle2 :size="22" aria-hidden="true" /><span>No eligible students match the current monitoring filters.</span></div>
                <nav v-if="monitoring && monitoring.pagination.last_page > 1" class="krp__pagination" aria-label="Monitoring pages"><button v-for="value in monitoring.pagination.last_page" :key="value" type="button" :aria-current="value === monitoring.pagination.current_page ? 'page' : undefined" :disabled="value === monitoring.pagination.current_page" @click="page(value)">{{ value }}</button></nav>
            </section>
        </main>
    </div>
</template>

<style scoped>
.kem{min-height:100vh;background:#f6f3eb}.kem__topbar{display:flex;justify-content:space-between;align-items:end;gap:2rem;margin-bottom:1.25rem}.kem__topbar h1{margin:.25rem 0;font:700 clamp(2rem,5vw,4.4rem)/1 Lora,serif;color:#071a3d}.kem__topbar p:not(.kap__kicker){max-width:44rem;color:#687187}.kem__trust,.kem__warning{display:flex;align-items:center;gap:.7rem;border:1px solid rgba(23,72,199,.18);background:rgba(255,255,255,.72);padding:.85rem 1.1rem;margin-bottom:1rem;color:#1748c7}.kem__trust span:nth-child(2){display:grid}.kem__trust small{display:block;color:#687187}.kem__refresh{margin-left:auto;font-size:.75rem;color:#687187;display:flex;align-items:center;gap:.35rem}.kem__warning{color:#a04224;border-color:rgba(160,66,36,.2)}.kem__groups{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.75rem;margin:1rem 0}.kem__exam{min-height:145px;text-align:left;border:1px solid rgba(16,26,49,.14);border-left:3px solid #b87931;background:rgba(255,255,255,.74);padding:1rem;cursor:pointer;color:#071a3d;display:grid;align-content:start;gap:.35rem}.kem__exam:hover,.kem__exam:focus-visible,.kem__exam[aria-pressed=true]{border-color:#1748c7;outline:0;box-shadow:0 0 0 2px rgba(23,72,199,.14)}.kem__exam.is-active{border-left-color:#1748c7}.kem__exam strong{font:700 1.15rem Lora,serif}.kem__exam small,.kem__exam b{color:#687187;font-size:.78rem;font-weight:500}.kem__eyebrow,.kap__kicker{font-size:.67rem;letter-spacing:.12em;text-transform:uppercase;color:#1748c7;font-weight:700}.kem__detail{background:rgba(255,255,255,.78);border:1px solid rgba(16,26,49,.14);padding:clamp(1rem,2.5vw,2rem)}.kem__detail-head{display:flex;justify-content:space-between;gap:1rem;align-items:start}.kem__detail-head h2{margin:.2rem 0;font:700 clamp(1.7rem,3vw,2.8rem)/1.05 Lora,serif;color:#071a3d}.kem__detail-head p:not(.kap__kicker){color:#687187}.kem__summary{display:grid;grid-template-columns:repeat(6,1fr);gap:.5rem;margin:1.25rem 0}.kem__summary article{border-top:2px solid #1748c7;padding:.6rem .7rem;background:#f9faf8}.kem__summary span{display:block;color:#687187;font-size:.67rem;text-transform:uppercase;letter-spacing:.08em}.kem__summary strong{display:block;color:#071a3d;font-size:1.45rem}.kem__filters{display:flex;flex-wrap:wrap;gap:.7rem;align-items:end;margin-bottom:1rem}.kem__filters label{display:grid;gap:.25rem;color:#687187;font-size:.75rem}.kem__filters input,.kem__filters select{min-width:14rem;border:1px solid rgba(16,26,49,.2);padding:.55rem;background:#fff;color:#071a3d}.kem__table-wrap{overflow-x:auto}.kem__table{width:100%;border-collapse:collapse;min-width:780px}.kem__table th,.kem__table td{text-align:left;border-top:1px solid rgba(16,26,49,.12);padding:.8rem .5rem;vertical-align:top;font-size:.82rem}.kem__table th{color:#687187;text-transform:uppercase;letter-spacing:.08em;font-size:.65rem}.kem__table td strong,.kem__table td small{display:block}.kem__table td small{color:#687187;margin-top:.2rem}.kem__status{display:inline-flex;padding:.25rem .4rem;border-left:2px solid #1748c7;color:#1748c7;font-size:.69rem;text-transform:uppercase;letter-spacing:.04em}.kem__status[data-status=in_progress_stale]{border-color:#a04224;color:#a04224}.kem__status[data-status=requires_attention]{border-color:#b87931;color:#8b5a1d}.kem__status[data-status=submitted],.kem__status[data-status=finalized_by_deadline]{border-color:#217346;color:#217346}.kem__problem{color:#a04224}.kem__empty{display:flex;align-items:center;gap:.6rem;padding:1.3rem 0;color:#687187}.is-spinning{animation:kem-spin 1s linear infinite}@keyframes kem-spin{to{transform:rotate(360deg)}}@media(prefers-reduced-motion:reduce){.is-spinning{animation:none}}@media(max-width:900px){.kem__groups{grid-template-columns:repeat(2,minmax(0,1fr))}.kem__summary{grid-template-columns:repeat(3,1fr)}}@media(max-width:620px){.kem__topbar{display:block}.kem__topbar .kap__button{display:inline-flex;margin-top:.75rem}.kem__groups{grid-template-columns:1fr}.kem__summary{grid-template-columns:repeat(2,1fr)}.kem__filters label,.kem__filters input,.kem__filters select{width:100%;min-width:0}.kem__filters .kap__button{width:100%;justify-content:center}.kem__refresh{margin-left:0;margin-top:.45rem}.kem__trust{align-items:start;flex-wrap:wrap}.kem__detail-head{display:block}.kem__detail-head>svg{display:none}}
</style>
