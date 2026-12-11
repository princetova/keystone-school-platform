<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import TeacherPortalLayout from '../../layouts/teacher/TeacherPortalLayout.vue';
import '../../../css/keystone-timetable.css';
defineOptions({ layout: [] });
interface Entry { id:number; day:number; label:string; starts_at:string; ends_at:string; subject:string|null; teacher:string|null; block_type:string }
const props = defineProps<{teacher:{first_name:string;full_name:string;email:string};entries:Entry[]}>();
const days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
</script>
<template><Head title="My timetable | Keystone British Schools"/><TeacherPortalLayout :teacher="props.teacher" active="timetable" page-title="My timetable"><div class="ktimetable"><div class="ktimetable__intro"><div><p class="ktimetable__eyebrow">ASSIGNED TEACHING SCHEDULE</p><h1>Your published timetable.</h1><p class="ktimetable__muted">This view is limited to published blocks attached to your active teaching assignments.</p></div></div><div class="ktimetable__surface"><div v-if="entries.length" class="ktimetable__grid"><section v-for="(day,index) in days" :key="day" class="ktimetable__day"><h2>{{ day }}</h2><article v-for="entry in entries.filter((item) => item.day === index + 1)" :key="entry.id" class="ktimetable__entry"><strong>{{ entry.subject ?? entry.label }}</strong><small>{{ entry.starts_at }}–{{ entry.ends_at }}</small></article></section></div><p v-else class="ktimetable__empty">No published teaching blocks are assigned to you yet.</p></div></div></TeacherPortalLayout></template>
