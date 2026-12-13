<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2, ShieldCheck } from '@lucide/vue';
import '../../../css/keystone-admin-portal.css';

defineOptions({ layout: [] });

const props = defineProps<{
    result: {
        id: number; version_number: number; status: string; student: string; registration_number: string;
        metadata: Record<string, string | null>; response_mode: 'digital' | 'hybrid'; paper_theory_status: string | null; sections: Record<string, { obtained: string; maximum: string }>;
        totals: { obtained: string; maximum: string; percentage: string }; questions: Record<string, unknown[]>;
        reason: string | null; events: Array<{ type: string; from: string | null; to: string | null; actor: string; created_at: string; context: Record<string, unknown> | null }>;
    };
    capabilities: { can_approve: boolean; can_publish: boolean };
    status: string | null;
}>();

const transition = (href: string, reasonRequired = false): void => {
    if (!reasonRequired && !window.confirm(href.includes('/publish') ? 'Publish this approved result to the authorized student and guardian views?' : 'Approve this result for publication?')) return;
    const reason = reasonRequired ? window.prompt('Enter an audited reason:') : null;
    if (reasonRequired && !reason?.trim()) return;
    router.post(href, reasonRequired ? { reason } : {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="Result review | Keystone British Schools" />
    <div class="kap krd"><main class="kap__main" tabindex="-1"><Link href="/admin/results" class="kap__text-link"><ArrowLeft :size="15" aria-hidden="true" /> Results centre</Link><header class="krd__hero"><div><p class="kap__kicker">Immutable result snapshot / v{{ result.version_number }}</p><h1>{{ result.student }}</h1><p>{{ result.registration_number }} · {{ result.metadata.subject ?? 'Subject pending' }} · {{ result.metadata.session ?? 'Session pending' }}</p></div><span class="krd__status">{{ result.status.replaceAll('_', ' ') }}</span></header><p v-if="status" class="kap__notice" role="status"><CheckCircle2 :size="17" aria-hidden="true" />{{ status }}</p><section class="krd__summary"><div><span>Examination</span><strong>{{ result.metadata.title }}</strong></div><div><span>Total</span><strong>{{ result.totals.obtained }} / {{ result.totals.maximum }}</strong></div><div><span>Percentage</span><strong>{{ result.totals.percentage }}%</strong></div></section><section class="krd__sections"><article v-for="(section, key) in result.sections" :key="key"><span>{{ key }}</span><strong>{{ section.obtained }} / {{ section.maximum }}</strong></article></section><section class="krd__actions"><button v-if="capabilities.can_approve && result.status === 'awaiting_admin_review'" class="kap__button" type="button" @click="transition(`/admin/results/${result.id}/approve`)">Approve result</button><button v-if="capabilities.can_publish && result.status === 'approved'" class="kap__button" type="button" @click="transition(`/admin/results/${result.id}/publish`)">Publish result</button><button v-if="capabilities.can_approve && ['awaiting_admin_review','approved'].includes(result.status)" class="kap__button kap__button--quiet" type="button" @click="transition(`/admin/results/${result.id}/return`, true)">Return for correction</button><button v-if="capabilities.can_approve && ['awaiting_admin_review','approved'].includes(result.status)" class="kap__button kap__button--quiet" type="button" @click="transition(`/admin/results/${result.id}/withhold`, true)">Withhold</button></section><section class="krd__audit"><div class="kap__panel-head"><div><p class="kap__kicker">Audit trail</p><h2>Moderation history</h2></div><ShieldCheck :size="21" aria-hidden="true" /></div><ol><li v-for="event in result.events" :key="`${event.type}-${event.created_at}`"><strong>{{ event.type.replaceAll('_',' ') }}</strong><span>{{ event.actor }} · {{ event.created_at }}</span></li></ol></section></main></div>
</template>

<style scoped>
.krd{min-height:100vh;background:#f6f3eb}.krd__hero{display:flex;justify-content:space-between;gap:2rem;align-items:end;margin:1.4rem 0}.krd__hero h1{margin:.2rem 0;font:700 clamp(2.3rem,5vw,4.5rem)/1 Lora,serif;color:#071a3d}.krd__hero p{color:#687187}.krd__status{border:1px solid rgba(23,72,199,.2);padding:.55rem .8rem;color:#1748c7;text-transform:uppercase;font-size:.7rem;letter-spacing:.1em}.krd__summary,.krd__sections{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin:1rem 0}.krd__summary>div,.krd__sections article,.krd__audit{border:1px solid rgba(16,26,49,.14);background:rgba(255,255,255,.78);padding:1.2rem}.krd__summary span,.krd__sections span{display:block;text-transform:uppercase;letter-spacing:.1em;font-size:.68rem;color:#687187}.krd__summary strong{display:block;margin-top:.45rem;font:700 1.4rem Lora,serif;color:#071a3d}.krd__actions{display:flex;flex-wrap:wrap;gap:.6rem;margin:1.5rem 0}.krd__audit h2{margin:.2rem 0;font:700 1.5rem Lora,serif;color:#071a3d}.krd__audit ol{margin:1rem 0 0;padding-left:1.2rem}.krd__audit li{padding:.65rem 0;border-top:1px solid rgba(16,26,49,.1)}.krd__audit li span{display:block;color:#687187;font-size:.85rem}@media(max-width:680px){.krd__hero{display:block}.krd__status{display:inline-block;margin-top:.75rem}.krd__summary,.krd__sections{grid-template-columns:1fr 1fr}}
</style>
