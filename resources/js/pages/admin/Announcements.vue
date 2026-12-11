<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import '../../../css/keystone-notifications.css';
defineOptions({ layout: [] });
interface Notice { id:number; title:string; category:string; priority:string; state:string; publish_at:string|null; author:string; is_read:boolean }
defineProps<{announcements:{data:Notice[]};scope:'admin'|'staff';status?:string|null}>();
</script>
<template><Head title="School announcements | Keystone"/><main class="knf"><div class="knf__head"><div><p class="knf__eyebrow">{{ scope === 'admin' ? 'ADMINISTRATIVE PORTAL' : 'STAFF PORTAL' }}</p><h1>School announcements</h1><p class="knf__muted">Private, audience-scoped communication with explicit review and publication.</p></div><Link href="/admin/announcements/create" class="knf__back">Create announcement →</Link></div><p v-if="status" role="status">{{ status }}</p><div v-if="announcements.data.length" class="knf__list"><Link v-for="notice in announcements.data" :key="notice.id" :href="`/admin/announcements/${notice.id}/edit`" class="knf__item"><strong>{{ notice.title }}</strong><small>{{ notice.category }} · {{ notice.state.replaceAll('_',' ') }} · {{ notice.author }}</small><span class="knf__tag">{{ notice.priority }}</span></Link></div><p v-else class="knf__empty">No announcements have been created.</p></main></template>
