<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import '../../../css/keystone-notifications.css';
defineOptions({ layout: [] });
interface Notice { id:number; title:string; body:string; category:string; priority:string; publish_at:string|null; expires_at:string|null; author:string; related_route:string|null; related_href:string|null; is_read:boolean }
const props = defineProps<{notification:Notice}>();
function markRead():void{router.post(`/notifications/${props.notification.id}/read`);}
function date(value:string|null):string{return value?new Intl.DateTimeFormat('en-NG',{dateStyle:'medium',timeStyle:'short'}).format(new Date(value)):'Publication pending';}
</script>
<template><Head :title="`${props.notification.title} | Keystone`"/><main class="knf"><Link href="/notifications" class="knf__back">← Back to notifications</Link><article><p class="knf__eyebrow">{{ props.notification.category }} · {{ props.notification.priority }}</p><h1>{{ props.notification.title }}</h1><p class="knf__muted">Published {{ date(props.notification.publish_at) }} by {{ props.notification.author }}</p><div class="knf__body">{{ props.notification.body }}</div><p v-if="!props.notification.is_read"><button type="button" class="knf__tag" @click="markRead">Mark as read</button></p><Link v-if="props.notification.related_href" :href="props.notification.related_href" class="knf__back">Open related school workspace →</Link></article></main></template>
