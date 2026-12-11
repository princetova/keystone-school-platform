<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, BookOpenText, CheckCircle2 } from '@lucide/vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import '../../../css/keystone-lessons.css';
import type { AcademicContext, StudentIdentity } from '../../types/student-workspace';
defineOptions({layout:[]});
type Lesson={id:number;title:string;topic:string;term:string;subject:string;grade:string;session:string;published_at:string|null};
defineProps<{student:StudentIdentity;academic_context:AcademicContext;lessons:Lesson[];status:string|null}>();
</script>
<template><Head title="Lessons | Keystone Student Workspace"/><StudentPortalLayout :student="student" :academic-context="academic_context" active="academics" page-kicker="MY ACADEMICS" page-title="Published lessons"><div class="klessons"><p v-if="status" class="klessons__notice" role="status"><CheckCircle2 :size="17" aria-hidden="true"/> {{status}}</p><header class="klessons__hero"><div><p class="klessons__eyebrow">LEARNING MATERIALS</p><h1>Lessons for your current class.</h1><p>Only school-approved lessons connected to your verified enrollment appear here.</p></div><BookOpenText :size="42" aria-hidden="true"/></header><div v-if="lessons.length" class="klessons__list"><Link v-for="lesson in lessons" :key="lesson.id" :href="`/student/lessons/${lesson.id}`" class="klessons__row"><span class="klessons__state" data-state="published">Published</span><div><strong>{{lesson.title}}</strong><small>{{lesson.subject}} · {{lesson.grade}} · {{lesson.topic}} · {{lesson.term}}</small></div><ArrowRight :size="18" aria-hidden="true"/></Link></div><section v-else class="klessons__panel"><h2>No approved lessons yet</h2><p>Your teacher’s published lesson materials will appear here after the school review process is complete.</p></section></div></StudentPortalLayout></template>
