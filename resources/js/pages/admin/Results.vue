<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowUpRight, CheckCircle2, ClipboardCheck, ShieldCheck } from '@lucide/vue';
import '../../../css/keystone-admin-portal.css';

defineOptions({ layout: [] });

interface ResultRow {
    attempt_id: number;
    result_id: number | null;
    status: string;
    issues: string[];
    student: string;
    registration_number: string;
    title: string;
    subject: string;
    grade: string;
    session: string;
    submitted_at: string | null;
    total_obtained: string | null;
    total_maximum: string | null;
    percentage: string | null;
}

const props = defineProps<{
    results: ResultRow[];
    filters: { status: string; session: number | null; grade: number | null; subject: number | null; examination: number | null };
    filter_options: { sessions: Array<{ id: number; name: string }>; grades: Array<{ id: number; name: string }>; subjects: Array<{ id: number; name: string }> };
    summary: { eligible: number; submitted: number; completed: number; pending: number; exceptions: number; awaiting_review: number; approved: number; published: number };
    pagination: { current_page: number; last_page: number; from: number | null; to: number | null; total: number };
    capabilities: { can_approve: boolean; can_publish: boolean };
    status: string | null;
}>();

const statusOptions = ['marking_in_progress', 'exception', 'awaiting_admin_review', 'approved', 'published', 'returned', 'withheld'];
const applyFilters = (event: Event): void => {
    const form = event.currentTarget as HTMLFormElement;
    const data = new FormData(form);
    router.get('/admin/results', Object.fromEntries(data.entries()), { preserveState: true, preserveScroll: true });
};

const transition = (href: string, reasonRequired = false): void => {
    if (!reasonRequired && !window.confirm(href.includes('/publish') ? 'Publish this approved result to the authorized student and guardian views?' : 'Approve this result for publication?')) return;
    const reason = reasonRequired ? window.prompt('Enter an audited reason:') : null;
    if (reasonRequired && !reason?.trim()) return;
    router.post(href, reasonRequired ? { reason } : {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="Results centre | Keystone British Schools" />
    <div class="kap krp">
        <main class="kap__main" tabindex="-1">
            <header class="krp__topbar"><div><p class="kap__kicker">Administrative portal / moderation</p><h1>Results centre</h1><p>Review server-calculated examination snapshots before any student or guardian release.</p></div><Link href="/admin" class="kap__button">Back to administration <ArrowUpRight :size="16" aria-hidden="true" /></Link></header>
            <p v-if="status" class="kap__notice" role="status"><CheckCircle2 :size="17" aria-hidden="true" />{{ status }}</p>
            <div class="krp__trust"><ShieldCheck :size="18" aria-hidden="true" /><span><strong>Default-deny result release</strong><small>Only approved capabilities can moderate or publish.</small></span></div>
            <section class="krp__summary" aria-label="Result overview">
                <article><span>Eligible</span><strong>{{ summary.eligible }}</strong></article><article><span>Submitted</span><strong>{{ summary.submitted }}</strong></article><article><span>Completed</span><strong>{{ summary.completed }}</strong></article><article><span>Pending marking</span><strong>{{ summary.pending }}</strong></article><article><span>Exceptions</span><strong>{{ summary.exceptions }}</strong></article><article><span>Awaiting review</span><strong>{{ summary.awaiting_review }}</strong></article><article><span>Approved</span><strong>{{ summary.approved }}</strong></article><article><span>Published</span><strong>{{ summary.published }}</strong></article>
            </section>
            <section class="krp__table-wrap" aria-labelledby="result-list-heading">
                <form class="krp__filters" @submit.prevent="applyFilters"><label>Status<select name="status" :value="filters.status"><option value="">All statuses</option><option v-for="status in statusOptions" :key="status" :value="status">{{ status.replaceAll('_', ' ') }}</option></select></label><label>Session<select name="session" :value="filters.session ?? ''"><option value="">All sessions</option><option v-for="session in filter_options.sessions" :key="session.id" :value="session.id">{{ session.name }}</option></select></label><label>Grade<select name="grade" :value="filters.grade ?? ''"><option value="">All grades</option><option v-for="grade in filter_options.grades" :key="grade.id" :value="grade.id">{{ grade.name }}</option></select></label><label>Subject<select name="subject" :value="filters.subject ?? ''"><option value="">All subjects</option><option v-for="subject in filter_options.subjects" :key="subject.id" :value="subject.id">{{ subject.name }}</option></select></label><button class="kap__button" type="submit">Apply filters</button></form>
                <div class="kap__panel-head"><div><p class="kap__kicker">Assessment queue</p><h2 id="result-list-heading">Submitted examination outcomes</h2></div><span>{{ pagination.from ?? 0 }}–{{ pagination.to ?? 0 }} of {{ pagination.total }}</span></div>
                <div v-if="results.length" class="krp__list">
                    <article v-for="item in results" :key="item.attempt_id" class="krp__row">
                        <div class="krp__row-main"><span class="krp__status" :data-status="item.status">{{ item.status.replaceAll('_', ' ') }}</span><h3>{{ item.student }}</h3><p>{{ item.registration_number }} · {{ item.subject }} · {{ item.grade }} · {{ item.session }}</p><small>{{ item.title }}</small><ul v-if="item.issues.length"><li v-for="issue in item.issues" :key="issue">{{ issue }}</li></ul></div>
                        <div class="krp__score"><strong v-if="item.result_id">{{ item.total_obtained }} / {{ item.total_maximum }}</strong><strong v-else>—</strong><span v-if="item.percentage">{{ item.percentage }}%</span></div>
                        <div class="krp__actions"><Link v-if="item.result_id" :href="`/admin/results/${item.result_id}`" class="kap__text-link">Open review <ArrowUpRight :size="15" aria-hidden="true" /></Link><span v-else class="krp__pending">Not ready for moderation</span></div>
                    </article>
                </div>
                <div v-else class="kap__empty"><ClipboardCheck :size="24" aria-hidden="true" /><div><strong>No submitted examinations are waiting.</strong><p>Completed, exception-free marking will appear here for moderation.</p></div></div>
                <nav v-if="pagination.last_page > 1" class="krp__pagination" aria-label="Results pages"><button v-for="page in pagination.last_page" :key="page" type="button" :aria-current="page === pagination.current_page ? 'page' : undefined" :disabled="page === pagination.current_page" @click="router.get('/admin/results', { ...filters, page })">{{ page }}</button></nav>
            </section>
        </main>
    </div>
</template>

<style scoped>
.krp{min-height:100vh;background:#f6f3eb}.krp__topbar{display:flex;justify-content:space-between;align-items:end;gap:2rem;margin-bottom:1.25rem}.krp__topbar h1{margin:.25rem 0;font:700 clamp(2.2rem,5vw,4.5rem)/1 Lora,serif;color:#071a3d}.krp__topbar p:not(.kap__kicker){max-width:42rem;color:#687187}.krp__trust{display:flex;gap:.7rem;align-items:center;border:1px solid rgba(23,72,199,.18);background:rgba(255,255,255,.7);padding:1rem 1.25rem;margin-bottom:1rem;color:#1748c7}.krp__trust span{display:grid}.krp__trust small{color:#687187}.krp__table-wrap{background:rgba(255,255,255,.78);border:1px solid rgba(16,26,49,.14);padding:clamp(1rem,2.5vw,2rem)}.krp__list{display:grid;gap:.75rem}.krp__row{display:grid;grid-template-columns:minmax(0,1fr) 130px 160px;gap:1rem;align-items:center;border-top:1px solid rgba(16,26,49,.12);padding:1.15rem 0}.krp__row h3{margin:.35rem 0 .15rem;font:700 1.25rem Lora,serif;color:#071a3d}.krp__row p,.krp__row small{color:#687187}.krp__row ul{margin:.5rem 0 0;padding-left:1.1rem;color:#a04224;font-size:.83rem}.krp__status{font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;color:#1748c7}.krp__status[data-status=published]{color:#217346}.krp__status[data-status=withheld],.krp__status[data-status=exception]{color:#a04224}.krp__score{display:grid;text-align:right}.krp__score strong{font-size:1.2rem;color:#071a3d}.krp__score span{color:#687187}.krp__actions{text-align:right}.krp__pending{font-size:.8rem;color:#687187}@media(max-width:760px){.krp__topbar{display:block}.krp__topbar .kap__button{display:inline-flex;margin-top:.75rem}.krp__row{grid-template-columns:1fr 92px}.krp__actions{grid-column:1/-1;text-align:left}.krp__score{text-align:left}}
.krp__summary{display:grid;grid-template-columns:repeat(4,1fr);gap:.7rem;margin:1rem 0}.krp__summary article{border:1px solid rgba(16,26,49,.14);background:rgba(255,255,255,.7);padding:.8rem 1rem}.krp__summary span{display:block;color:#687187;font-size:.68rem;text-transform:uppercase;letter-spacing:.08em}.krp__summary strong{display:block;color:#071a3d;font-size:1.4rem}.krp__filters{display:flex;flex-wrap:wrap;align-items:end;gap:.7rem;margin-bottom:1.2rem}.krp__filters label{display:grid;gap:.25rem;color:#687187;font-size:.75rem}.krp__filters select{min-width:9rem;border:1px solid rgba(16,26,49,.2);background:#fff;padding:.55rem;color:#071a3d}.krp__pagination{display:flex;flex-wrap:wrap;gap:.35rem;margin-top:1.2rem}.krp__pagination button{border:1px solid rgba(16,26,49,.18);background:#fff;padding:.45rem .7rem;color:#1748c7}.krp__pagination button[aria-current=page]{background:#1748c7;color:#fff}@media(max-width:760px){.krp__summary{grid-template-columns:repeat(2,1fr)}.krp__filters{align-items:stretch}.krp__filters label,.krp__filters select{width:100%}}
</style>
