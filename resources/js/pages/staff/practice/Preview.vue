<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    CheckCircle2,
    FileQuestion,
    ShieldCheck,
} from '@lucide/vue';
import '../../../../css/keystone-practice-centre.css';

defineOptions({ layout: [] });
type Question = {
    grade: string;
    subject: string;
    topic: string;
    difficulty: string;
    collection_name: string;
    source_label: string;
    prompt: string;
    explanation: string | null;
    correct_option_key: string;
    options: { option_key: string; content: string }[];
};
defineProps<{ question: Question }>();
</script>

<template>
    <Head title="Practice Question Preview | Keystone" />
    <div class="kpc-staff-shell">
        <header class="kpc-staff-header">
            <Link href="/staff/practice-questions" class="kpc-staff-brand"
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="42"
                    height="44"
                    alt=""
                /><span
                    ><strong>KEYSTONE</strong
                    ><small>PRACTICE CENTRE</small></span
                ></Link
            ><Link href="/staff/practice-questions" class="ksw__text-link"
                ><ArrowLeft :size="15" aria-hidden="true" /> Question
                register</Link
            >
        </header>
        <main class="kpc-staff-main">
            <section class="kpc-preview">
                <p class="ksw__eyebrow">
                    <ShieldCheck :size="15" aria-hidden="true" /> STAFF PREVIEW
                    · {{ question.grade }} · {{ question.subject }}
                </p>
                <div class="kpc-preview__meta">
                    <span>{{ question.topic }}</span
                    ><span>{{ question.difficulty }}</span
                    ><span>{{ question.collection_name }}</span>
                </div>
                <h1>{{ question.prompt }}</h1>
                <div class="kpc-preview__options">
                    <div
                        v-for="option in question.options"
                        :key="option.option_key"
                    >
                        <strong>{{ option.option_key }}</strong
                        ><span>{{ option.content }}</span
                        ><CheckCircle2
                            v-if="
                                question.correct_option_key ===
                                option.option_key
                            "
                            :size="18"
                            aria-label="Correct answer"
                        />
                    </div>
                </div>
                <aside class="kpc-explanation">
                    <FileQuestion :size="19" aria-hidden="true" />
                    <div>
                        <strong>Worked explanation</strong>
                        <p>
                            {{
                                question.explanation ||
                                'No explanation supplied.'
                            }}
                        </p>
                    </div>
                </aside>
                <p class="kpc-preview__source">{{ question.source_label }}</p>
            </section>
        </main>
    </div>
</template>
