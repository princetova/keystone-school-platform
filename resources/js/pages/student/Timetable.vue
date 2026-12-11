<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import StudentPortalLayout from '../../layouts/student/StudentPortalLayout.vue';
import type { AcademicContext, StudentIdentity } from '../../types/student-workspace';
import '../../../css/keystone-timetable.css';
defineOptions({ layout: [] });
interface Entry { id:number; day:number; label:string; starts_at:string; ends_at:string; subject:string|null; teacher:string|null; block_type:string }
const props = defineProps<{student:StudentIdentity; academic_context:AcademicContext; entries:Entry[]}>();
const days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
</script>
<template>
    <Head title="My timetable | Keystone British Schools" />
    <StudentPortalLayout :student="props.student" :academic-context="props.academic_context" active="timetable" page-kicker="MY ACADEMICS" page-title="Weekly timetable">
        <div class="ktimetable"><div class="ktimetable__intro"><div><p class="ktimetable__eyebrow">VERIFIED PUBLISHED SCHEDULE</p><h1>Your school week, clearly mapped.</h1><p class="ktimetable__muted">Only the current published timetable for your verified enrollment is shown.</p></div></div>
            <div class="ktimetable__surface"><div v-if="entries.length" class="ktimetable__grid"><section v-for="(day,index) in days" :key="day" class="ktimetable__day"><h2>{{ day }}</h2><article v-for="entry in entries.filter((item) => item.day === index + 1)" :key="entry.id" class="ktimetable__entry" :class="{'ktimetable__entry--break': entry.block_type !== 'teaching'}"><strong>{{ entry.subject ?? entry.label }}</strong><small>{{ entry.starts_at }}–{{ entry.ends_at }} · {{ entry.teacher ?? 'School day block' }}</small></article><p v-if="!entries.some((item) => item.day === index + 1)" class="ktimetable__empty">No scheduled blocks.</p></section></div><p v-else class="ktimetable__empty">No published timetable is available for your current verified enrollment yet.</p></div>
        </div>
    </StudentPortalLayout>
</template>
