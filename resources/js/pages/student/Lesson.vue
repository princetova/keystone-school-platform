<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2, Download, ExternalLink } from '@lucide/vue';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import '../../../css/keystone-lessons.css';
import type { AcademicContext, StudentIdentity } from '../../types/student-workspace';
import { computed, onMounted } from 'vue';
defineOptions({layout:[]});
type Resource={id:number;name:string;size_bytes:number|null;resource_type:string;external_url:string|null;download_url:string|null};
const props=defineProps<{student:StudentIdentity;academic_context:AcademicContext;lesson:{id:number;title:string;topic:string;term:string;subject:string;grade:string;session:string;published_at:string|null;content:Record<string,string>;resources:Resource[]};progress:boolean;status?:string|null}>();
const complete=():void=>router.post(`/student/lessons/${props.lesson.id}/complete`,{}, {preserveScroll:true});
const open=():void=>router.post(`/student/lessons/${props.lesson.id}/open`,{}, {preserveScroll:true});
onMounted(open);
const contentEntries = computed(() => Object.entries(props.lesson.content).filter(([, value]) => value));
</script>
<template><Head :title="`${lesson.title} | Keystone Lessons`"/><StudentPortalLayout :student="student" :academic-context="academic_context" active="academics" page-kicker="LESSON READER" :page-title="lesson.title"><div class="klessons"><Link href="/student/lessons" class="klessons__button klessons__button--quiet"><ArrowLeft :size="16" aria-hidden="true"/> All lessons</Link><header class="klessons__hero"><div><p class="klessons__eyebrow">{{lesson.subject}} · {{lesson.grade}}</p><h1>{{lesson.title}}</h1><p>{{lesson.topic}} · {{lesson.term}}</p></div><button v-if="!progress" class="klessons__button" type="button" @click="complete"><CheckCircle2 :size="17" aria-hidden="true"/> Mark complete</button><span v-else class="klessons__state" data-state="published">Completed</span></header><section class="klessons__panel"><div v-for="entry in contentEntries" :key="entry[0]" class="klessons__content"><h2>{{String(entry[0]).replaceAll('_',' ')}}</h2><p>{{entry[1]}}</p></div></section><section v-if="lesson.resources.length" class="klessons__panel"><p class="klessons__eyebrow">SUPPORTING MATERIAL</p><div v-for="resource in lesson.resources" :key="resource.id" class="klessons__resource"><span>{{resource.name}}</span><a v-if="resource.download_url" :href="resource.download_url"><Download :size="16" aria-hidden="true"/> Download</a><a v-else :href="resource.external_url??'#'" target="_blank" rel="noopener noreferrer"><ExternalLink :size="16" aria-hidden="true"/> Open link</a></div></section></div></StudentPortalLayout></template>
