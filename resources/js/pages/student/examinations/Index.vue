<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    CheckCircle2,
    Clock3,
    FileText,
    History,
    Play,
    ShieldCheck,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import '../../../../css/keystone-cbt.css';

defineOptions({ layout: [] });

interface ExaminationItem {
    id: number;
    attempt_id: number | null;
    title: string;
    subject: string;
    instructions: string | null;
    opens_at: string;
    closes_at: string;
    duration_minutes: number;
    status: string;
    deadline_at: string | null;
    submitted_at: string | null;
    receipt_code: string | null;
}
type ExaminationGroup = 'upcoming' | 'available' | 'in_progress' | 'history';

const props = defineProps<{
    student: { full_name: string; registration_number: string };
    groups: Record<ExaminationGroup, ExaminationItem[]>;
    status: string | null;
}>();

const starting = ref<number | null>(null);
const page = usePage();
const error = computed(
    () => (page.props.errors as Record<string, string>).examination,
);
const start = (item: ExaminationItem): void => {
    starting.value = item.id;
    router.post(
        `/student/examinations/${item.id}/start`,
        {},
        { onFinish: () => (starting.value = null) },
    );
};
const formatDate = (value: string | null): string =>
    value
        ? new Intl.DateTimeFormat('en-NG', {
              dateStyle: 'medium',
              timeStyle: 'short',
              timeZone: 'Africa/Lagos',
          }).format(new Date(value))
        : '—';
const sections: Array<{
    key: ExaminationGroup;
    label: string;
    icon: typeof Clock3;
}> = [
    { key: 'upcoming', label: 'Upcoming', icon: Clock3 },
    { key: 'available', label: 'Available', icon: Play },
    { key: 'in_progress', label: 'In progress', icon: FileText },
    { key: 'history', label: 'Submitted / History', icon: History },
];
</script>

<template>
    <Head title="My examinations | Keystone" />
    <div class="kcbt-listing">
        <a class="kcbt-skip" href="#examination-list">Skip to examinations</a>
        <header class="kcbt-listing__header">
            <Link href="/student" class="kcbt-brand"
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="44"
                    height="47"
                    alt=""
                /><span
                    ><strong>KEYSTONE</strong
                    ><small>STUDENT EXAMINATIONS</small></span
                ></Link
            >
            <div>
                <span>{{ student.full_name }}</span
                ><small>{{ student.registration_number }}</small>
            </div>
        </header>
        <main id="examination-list" class="kcbt-listing__main">
            <Link href="/student" class="kcbt-back"
                ><ArrowLeft :size="17" aria-hidden="true" />Dashboard</Link
            >
            <section class="kcbt-listing__intro">
                <p>AUTHORIZED EXAMINATION WORKSPACE</p>
                <h1>Your examinations.</h1>
                <span
                    ><ShieldCheck :size="18" aria-hidden="true" />Only
                    examinations linked to your verified enrollment appear
                    here.</span
                >
            </section>
            <p v-if="status" class="kcbt-notice" role="status">{{ status }}</p>
            <p v-if="error" class="kcbt-error" role="alert">{{ error }}</p>

            <section
                v-for="section in sections"
                :key="section.key"
                class="kcbt-group"
                :aria-labelledby="`group-${section.key}`"
            >
                <header>
                    <component
                        :is="section.icon"
                        :size="19"
                        aria-hidden="true"
                    />
                    <h2 :id="`group-${section.key}`">{{ section.label }}</h2>
                    <span>{{ props.groups[section.key].length }}</span>
                </header>
                <div v-if="props.groups[section.key].length" class="kcbt-cards">
                    <article
                        v-for="item in props.groups[section.key]"
                        :key="item.id"
                        class="kcbt-card"
                    >
                        <div>
                            <p>{{ item.subject }}</p>
                            <h3>{{ item.title }}</h3>
                            <dl>
                                <div>
                                    <dt>Opens</dt>
                                    <dd>{{ formatDate(item.opens_at) }}</dd>
                                </div>
                                <div>
                                    <dt>Closes</dt>
                                    <dd>{{ formatDate(item.closes_at) }}</dd>
                                </div>
                                <div>
                                    <dt>Duration</dt>
                                    <dd>{{ item.duration_minutes }} minutes</dd>
                                </div>
                            </dl>
                            <p
                                v-if="item.instructions"
                                class="kcbt-card__instructions"
                            >
                                {{ item.instructions }}
                            </p>
                        </div>
                        <button
                            v-if="section.key === 'available'"
                            type="button"
                            :disabled="starting === item.id"
                            @click="start(item)"
                        >
                            <Play :size="17" aria-hidden="true" />{{
                                starting === item.id
                                    ? 'Authorizing…'
                                    : 'Start examination'
                            }}
                        </button>
                        <Link
                            v-else-if="
                                section.key === 'in_progress' && item.attempt_id
                            "
                            :href="`/student/examinations/attempts/${item.attempt_id}`"
                            class="kcbt-action"
                            ><FileText :size="17" aria-hidden="true" />Resume
                            examination</Link
                        >
                        <Link
                            v-else-if="
                                section.key === 'history' && item.attempt_id
                            "
                            :href="`/student/examinations/attempts/${item.attempt_id}`"
                            class="kcbt-action kcbt-action--quiet"
                            ><CheckCircle2 :size="17" aria-hidden="true" />View
                            receipt</Link
                        >
                        <span v-else class="kcbt-state">{{
                            item.status.replaceAll('_', ' ')
                        }}</span>
                    </article>
                </div>
                <p v-else class="kcbt-empty">
                    No examinations in this section.
                </p>
            </section>
        </main>
    </div>
</template>
