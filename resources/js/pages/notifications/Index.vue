<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import '../../../css/keystone-notifications.css';
defineOptions({ layout: [] });
interface Notice { id:number; title:string; body:string; category:string; priority:string; publish_at:string|null; author:string; is_read:boolean }
defineProps<{notifications:Notice[];unread_count:number}>();
function date(value:string|null):string{return value?new Intl.DateTimeFormat('en-NG',{dateStyle:'medium',timeStyle:'short'}).format(new Date(value)):'Publication pending';}
</script>
<template><Head title="Notifications | Keystone British Schools"/><main class="knf"><div class="knf__head"><div><p class="knf__eyebrow">PRIVATE SCHOOL COMMUNICATION</p><h1>Notifications</h1><p class="knf__muted">Only announcements you are currently authorized to receive appear here.</p></div><span class="knf__tag">{{ unread_count }} unread</span></div><div v-if="notifications.length" class="knf__list"><Link v-for="notice in notifications" :key="notice.id" :href="`/notifications/${notice.id}`" class="knf__item" :class="{'is-read': notice.is_read}"><strong>{{ notice.title }}</strong><small>{{ notice.category }} · {{ date(notice.publish_at) }} · {{ notice.author }}</small><p>{{ notice.body.slice(0,180) }}{{ notice.body.length > 180 ? '…' : '' }}</p><span v-if="!notice.is_read" class="knf__tag">Unread</span></Link></div><p v-else class="knf__empty">No authorized announcements are available.</p></main></template>
