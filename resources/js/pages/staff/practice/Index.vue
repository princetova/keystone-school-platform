<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowRight, FileQuestion, Plus, ShieldCheck } from '@lucide/vue';
import { computed } from 'vue';
import '../../../../css/keystone-practice-centre.css';

defineOptions({ layout: [] });
type Question = {
    id: number;
    grade: string;
    subject: string;
    topic: string;
    difficulty: string;
    collection_name: string;
    source_label: string;
    status: string;
    version_number: number;
    updated_at: string | null;
};
type PageLink = { url: string | null; label: string; active: boolean };
const props = defineProps<{
    questions: { data: Question[]; links: PageLink[]; total: number };
    active_status: string | null;
    status?: string | null;
}>();
const statuses = ['all', 'draft', 'review', 'published', 'archived'];
const activeStatus = computed(() => props.active_status ?? 'all');
function filter(status: string): void {
    router.get(
        '/staff/practice-questions',
        status === 'all' ? {} : { status },
        { preserveState: true, replace: true },
    );
}
function label(value: string): string {
    return value.replace('&laquo;', '').replace('&raquo;', '').trim();
}
</script>

<template>
    <Head title="Practice Question Management | Keystone" />
    <div class="kpc-staff-shell">
        <a class="kpc-skip" href="#practice-admin"
            >Skip to question management</a
        >
        <header class="kpc-staff-header">
            <Link href="/" class="kpc-staff-brand"
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="42"
                    height="44"
                    alt=""
                /><span
                    ><strong>KEYSTONE</strong
                    ><small>PRACTICE CENTRE</small></span
                ></Link
            ><Link href="/student/learning-hub" class="ksw__text-link"
                >Student Learning Hub <ArrowRight :size="15" aria-hidden="true"
            /></Link>
        </header>
        <main id="practice-admin" class="kpc-staff-main">
            <section class="kpc-staff-hero">
                <div>
                    <p class="ksw__eyebrow">
                        <ShieldCheck :size="15" aria-hidden="true" /> AUTHORIZED
                        CONTENT WORKSPACE
                    </p>
                    <h1>Practice question management</h1>
                    <p>
                        Prepare original Keystone questions and verified past
                        questions for independent publisher review.
                    </p>
                </div>
                <Link
                    href="/staff/practice-questions/create"
                    class="ksw__button ksw__button--royal"
                    ><Plus :size="17" aria-hidden="true" /> New question</Link
                >
            </section>
            <p v-if="status" class="kpc-status" role="status">{{ status }}</p>
            <nav class="kpc-staff-tabs" aria-label="Question status filters">
                <button
                    v-for="statusName in statuses"
                    :key="statusName"
                    type="button"
                    :class="{ active: activeStatus === statusName }"
                    @click="filter(statusName)"
                >
                    {{ statusName.replace('_', ' ') }}
                </button>
            </nav>
            <section class="kpc-staff-list" aria-label="Practice questions">
                <div
                    v-if="questions.data.length"
                    v-for="question in questions.data"
                    :key="question.id"
                    class="kpc-staff-row"
                >
                    <div>
                        <div class="kpc-staff-row__meta">
                            <span>{{ question.status }}</span
                            ><span
                                >{{ question.grade }} ·
                                {{ question.subject }}</span
                            ><span>v{{ question.version_number }}</span>
                        </div>
                        <h2>{{ question.topic }}</h2>
                        <p>
                            {{ question.collection_name }} ·
                            {{ question.source_label }}
                        </p>
                    </div>
                    <Link
                        :href="`/staff/practice-questions/${question.id}/edit`"
                        class="ksw__button ksw__button--outline"
                        >Open <ArrowRight :size="15" aria-hidden="true"
                    /></Link>
                </div>
                <div v-else class="ksw__empty">
                    <FileQuestion :size="30" aria-hidden="true" />
                    <h2>No questions in this view</h2>
                    <p>
                        Create a draft when approved source material is ready.
                    </p>
                </div>
            </section>
            <nav
                v-if="questions.links.length > 3"
                class="kpc-pagination"
                aria-label="Question pages"
            >
                <Link
                    v-for="link in questions.links"
                    :key="link.label"
                    :href="link.url ?? '#'"
                    :class="{ active: link.active, disabled: !link.url }"
                    >{{ label(link.label) }}</Link
                >
            </nav>
        </main>
    </div>
</template>
