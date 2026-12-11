<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2, FileText, ShieldCheck } from '@lucide/vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type { AcademicContext, StudentIdentity } from '../../types/student-workspace';

defineOptions({ layout: [] });

interface Result {
    id: number;
    title: string;
    subject: string;
    session: string;
    grade: string;
    published_at: string | null;
    objective: { obtained: string; maximum: string } | null;
    theory: { obtained: string; maximum: string } | null;
    total_obtained: string;
    total_maximum: string;
    percentage: string;
}

defineProps<{
    student: StudentIdentity;
    results: Result[];
    status: string | null;
}>();

const academicContext: AcademicContext = {
    grade: { status: 'not_assigned', label: null },
    session: { status: 'not_available', label: null },
};

const formatDate = (value: string | null): string =>
    value
        ? new Intl.DateTimeFormat('en-NG', { dateStyle: 'medium', timeZone: 'Africa/Lagos' }).format(new Date(value))
        : 'Not available';
</script>

<template>
    <Head title="My results | Keystone British Schools" />
    <StudentPortalLayout :student="student" :academic-context="academicContext" active="results" page-kicker="STUDENT PORTAL" page-title="My results">
        <p v-if="status" class="ksw__notice" role="status"><CheckCircle2 :size="18" aria-hidden="true" />{{ status }}</p>
        <section class="ksr-hero" aria-labelledby="results-title">
            <div>
                <p class="ksw__eyebrow"><ShieldCheck :size="16" aria-hidden="true" /> AUTHORIZED RELEASES ONLY</p>
                <h1 id="results-title">Published examination results.</h1>
                <p>Only results explicitly approved and released by Keystone are shown here.</p>
            </div>
            <Link href="/student" class="ksw__text-link"><ArrowLeft :size="15" aria-hidden="true" /> Back to dashboard</Link>
        </section>
        <section v-if="results.length" class="ksr-list" aria-label="Published examination results">
            <article v-for="result in results" :key="result.id" class="ksr-card">
                <div class="ksr-card__heading"><div><p class="ksw__eyebrow">{{ result.subject }} · {{ result.grade }}</p><h2>{{ result.title }}</h2><p>{{ result.session }} · Published {{ formatDate(result.published_at) }}</p></div><FileText :size="23" aria-hidden="true" /></div>
                <dl class="ksr-card__totals"><div><dt>Total</dt><dd>{{ result.total_obtained }} / {{ result.total_maximum }}</dd></div><div><dt>Percentage</dt><dd>{{ result.percentage }}%</dd></div><div><dt>Objective</dt><dd>{{ result.objective?.obtained ?? '—' }} / {{ result.objective?.maximum ?? '—' }}</dd></div><div><dt>Theory</dt><dd>{{ result.theory?.obtained ?? '—' }} / {{ result.theory?.maximum ?? '—' }}</dd></div></dl>
            </article>
        </section>
        <section v-else class="ksr-empty"><FileText :size="30" aria-hidden="true" /><h2>No published results yet.</h2><p>When a result has passed Keystone's moderation and publication steps, it will appear here.</p></section>
    </StudentPortalLayout>
</template>

<style scoped>
.ksr-hero,.ksr-card,.ksr-empty{border:1px solid rgba(16,26,49,.14);background:rgba(255,253,247,.82);padding:clamp(1.25rem,3vw,2.5rem);box-shadow:0 18px 44px rgba(7,26,61,.08)}
.ksr-hero{display:flex;justify-content:space-between;gap:2rem;align-items:end;margin-bottom:1.5rem}.ksr-hero h1{max-width:34rem;margin:.35rem 0;font:700 clamp(2rem,4vw,3.6rem)/1.05 Lora,serif;color:#071a3d}.ksr-hero p:not(.ksw__eyebrow){max-width:38rem;color:#687187}.ksr-list{display:grid;gap:1rem}.ksr-card__heading{display:flex;justify-content:space-between;gap:1rem}.ksr-card h2{margin:.25rem 0;font:700 1.45rem/1.2 Lora,serif;color:#071a3d}.ksr-card__heading p:last-child{margin:0;color:#687187}.ksr-card__totals{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin:1.5rem 0 0;padding-top:1rem;border-top:1px solid rgba(16,26,49,.12)}.ksr-card__totals dt{font-size:.7rem;letter-spacing:.12em;text-transform:uppercase;color:#687187}.ksr-card__totals dd{margin:.2rem 0 0;font-weight:700;color:#071a3d}.ksr-empty{text-align:center}.ksr-empty h2{font:700 1.5rem Lora,serif;color:#071a3d}.ksr-empty p{color:#687187}@media(max-width:700px){.ksr-hero{display:block}.ksr-hero .ksw__text-link{display:inline-flex;margin-top:1rem}.ksr-card__totals{grid-template-columns:repeat(2,1fr)}}
</style>
