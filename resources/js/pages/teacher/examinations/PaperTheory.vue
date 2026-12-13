<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Printer } from '@lucide/vue';
import '../../../../css/keystone-examination-builder.css';

defineOptions({ layout: [] });

defineProps<{
    paper: {
        title: string;
        session: string;
        grade: string;
        subject: string;
        version: number;
        instructions: string;
        questions: Array<{ number_label: string; prompt: string; marks: string | number }>;
    };
}>();

function printPage(): void {
    window.print();
}
</script>

<template>
    <Head :title="`${paper.title} · Paper theory master`" />
    <main class="kex kex--printable">
        <header class="kex__top kex__no-print">
            <Link href="/teacher/examinations" class="kex__brand"><img src="/media/branding/keystone-crest.png" width="44" height="48" alt="" /><span><strong>KEYSTONE</strong><small>PAPER THEORY MASTER</small></span></Link>
            <div class="kex__actions"><Link href="/teacher/examinations"><ArrowLeft :size="17" aria-hidden="true" /> Examinations</Link><button type="button" class="kex__secondary" @click="printPage"><Printer :size="17" aria-hidden="true" /> Print</button></div>
        </header>
        <article class="kex__print-sheet">
            <div class="kex__print-heading">
                <img src="/media/branding/keystone-crest.png" width="70" height="76" alt="Keystone British Schools crest" />
                <div><p class="kex__eyebrow">KEYSTONE BRITISH SCHOOLS</p><h1>{{ paper.title }}</h1><p>{{ paper.subject }} · {{ paper.grade }} · {{ paper.session }}</p></div>
            </div>
            <div class="kex__print-meta"><span>Approved version {{ paper.version }}</span><span>Student registration number: ____________________</span></div>
            <section><h2>Instructions</h2><p>{{ paper.instructions }}</p></section>
            <section class="kex__paper-questions" aria-label="Theory questions">
                <article v-for="question in paper.questions" :key="question.number_label"><header><strong>{{ question.number_label }}</strong><span>{{ question.marks }} marks</span></header><p>{{ question.prompt }}</p><div class="kex__answer-lines"><i v-for="line in 5" :key="line"></i></div></article>
            </section>
            <footer>Paper master — answers and objective keys are not included.</footer>
        </article>
    </main>
</template>

<style scoped>
.kex--printable { min-height: 100vh; }
.kex__actions { display: flex; gap: 1rem; align-items: center; }
.kex__print-sheet { max-width: 52rem; margin: 2rem auto; padding: 3rem; color: #0b1731; background: #fffdf8; }
.kex__print-heading { display: flex; gap: 1.5rem; align-items: center; padding-bottom: 1.5rem; border-bottom: 2px solid #0b1731; }
.kex__print-heading h1 { margin: 0.2rem 0; font-family: Lora, Georgia, serif; }
.kex__print-meta { display: flex; justify-content: space-between; gap: 1rem; margin: 1.5rem 0; font-size: .8rem; }
.kex__print-sheet section { margin-top: 1.75rem; }
.kex__print-sheet h2 { font-family: Lora, Georgia, serif; }
.kex__paper-questions article { padding: 1rem 0 1.5rem; border-top: 1px solid rgb(11 23 49 / 25%); }
.kex__paper-questions header { display: flex; justify-content: space-between; }
.kex__answer-lines { display: grid; gap: 1.1rem; margin-top: 1.25rem; }
.kex__answer-lines i { display: block; border-bottom: 1px solid rgb(11 23 49 / 32%); }
.kex__print-sheet footer { margin-top: 2rem; padding-top: 1rem; border-top: 1px solid rgb(11 23 49 / 25%); font-size: .75rem; }
@media print { .kex__no-print { display: none; } .kex__print-sheet { margin: 0; max-width: none; padding: 0; } }
</style>
