<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, BookOpenText, Plus, ShieldCheck } from '@lucide/vue';
import TeacherPortalLayout from '../../../layouts/teacher/TeacherPortalLayout.vue';
import '../../../../css/keystone-lessons.css';
defineOptions({ layout: [] });
type Lesson = { id:number; title:string; topic:string; state:string; term:string; subject:string; grade:string; session:string; updated_at:string|null; published_at:string|null };
const props = defineProps<{ lessons: Lesson[]; scopes: {id:number;label:string;grade:string;subject:string;session:string}[]; active_state:string|null; status:string|null; can_review:boolean; can_publish:boolean; teacher:{first_name:string;full_name:string;email:string} }>();
const states = ['draft','submitted','under_review','approved','published','returned','archived'];
const stateLabel = (v:string):string => v.replace('_',' ');
</script>
<template>
 <Head title="Lesson management | Keystone Staff Portal" />
 <TeacherPortalLayout :teacher="teacher" active="lessons" page-title="Lesson management / Author and publish">
  <div class="klessons">
   <p v-if="status" class="klessons__notice" role="status"><ShieldCheck :size="17" aria-hidden="true"/> {{ status }}</p>
   <header class="klessons__hero"><div><p class="klessons__eyebrow">LEARNING MATERIALS</p><h1>Lessons with a clear path to publication.</h1><p>Author only within verified teaching scopes. Review and publication remain explicit school responsibilities.</p></div><Link href="/staff/lessons/create" class="klessons__button"><Plus :size="17" aria-hidden="true"/> New lesson</Link></header>
   <nav class="klessons__filters" aria-label="Filter lessons"><Link href="/staff/lessons" :class="{active:active_state===null}">All</Link><Link v-for="state in states" :key="state" :href="`/staff/lessons?state=${state}`" :class="{active:active_state===state}">{{ stateLabel(state) }}</Link></nav>
   <section aria-labelledby="lesson-register"><div class="klessons__panel"><p class="klessons__eyebrow">REGISTER</p><h2 id="lesson-register">{{ lessons.length }} lesson{{ lessons.length===1?'':'s' }}</h2></div><div v-if="lessons.length" class="klessons__list"><Link v-for="lesson in lessons" :key="lesson.id" :href="`/staff/lessons/${lesson.id}`" class="klessons__row"><span class="klessons__state" :data-state="lesson.state">{{ stateLabel(lesson.state) }}</span><div><strong>{{ lesson.title }}</strong><small>{{ lesson.subject }} · {{ lesson.grade }} · {{ lesson.topic }} · {{ lesson.term }}</small></div><ArrowRight :size="18" aria-hidden="true"/></Link></div><div v-else class="klessons__panel"><BookOpenText :size="30" aria-hidden="true"/><h3>No lesson records yet.</h3><p>Start with a private draft connected to one of your current teaching assignments.</p></div></section>
  </div>
 </TeacherPortalLayout>
</template>
