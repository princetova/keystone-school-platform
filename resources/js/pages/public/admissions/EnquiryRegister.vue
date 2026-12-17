<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    enquiryDate,
    enquiryStatus,
    enquiryStatuses,
} from '@/lib/admissionsContacts';
import '../../../../css/keystone-enquiries.css';
type Entry = {
    id: number;
    reference: string;
    parent_name: string;
    intended_grade: string;
    boarding_preference: string;
    status: string;
    created_at: string;
};
defineProps<{
    entries: {
        data: Entry[];
        current_page: number;
        last_page: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    active_status: string;
    notice?: string;
}>();
function filter(event: Event) {
    const status = (event.target as HTMLSelectElement).value;
    router.get('/admin/admission-enquiries', status ? { status } : {}, {
        preserveState: true,
    });
}
</script>
<template>
    <Head title="Admissions Enquiry Register" />
    <article class="ke-enquiry">
        <div class="ke-enquiry__wrap">
            <p class="ke-enquiry__eyebrow">Admissions / Staff register</p>
            <h1>Every conversation matters.</h1>
            <p class="ke-enquiry__lead">
                Review received enquiries, record follow-up and keep each
                conversation’s history together.
            </p>
            <p v-if="notice" class="ke-enquiry__notice" role="status">
                {{ notice }}
            </p>
            <div class="ke-enquiry__toolbar">
                <div>
                    <label for="status-filter">Filter by enquiry status</label
                    ><select
                        id="status-filter"
                        :value="active_status"
                        @change="filter"
                    >
                        <option value="">All statuses</option>
                        <option
                            v-for="status in enquiryStatuses"
                            :key="status.value"
                            :value="status.value"
                        >
                            {{ status.label }}
                        </option>
                    </select>
                </div>
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="ke-enquiry__button ke-enquiry__button--light"
                    >Sign out</Link
                >
            </div>
            <p>
                {{ entries.total }}
                {{ entries.total === 1 ? 'enquiry' : 'enquiries' }} in this
                view.
            </p>
            <ul v-if="entries.data.length" class="ke-enquiry__list">
                <li v-for="entry in entries.data" :key="entry.id">
                    <div>
                        <Link :href="`/admin/admission-enquiries/${entry.id}`"
                            ><strong>{{ entry.reference }}</strong></Link
                        >
                        <p>{{ entry.parent_name }}</p>
                    </div>
                    <div>
                        <p>
                            {{ entry.intended_grade }} ·
                            {{ entry.boarding_preference.replaceAll('_', ' ') }}
                        </p>
                        <p class="ke-enquiry__hint">
                            {{ enquiryDate(entry.created_at) }} · Lagos
                        </p>
                    </div>
                    <span class="ke-enquiry__tag">{{
                        enquiryStatus(entry.status)
                    }}</span>
                </li>
            </ul>
            <p v-else class="ke-enquiry__notice">
                No enquiries match this view.
            </p>
            <nav
                class="ke-enquiry__actions"
                aria-label="Enquiry register pages"
            >
                <Link
                    v-if="entries.prev_page_url"
                    :href="entries.prev_page_url"
                    class="ke-enquiry__button ke-enquiry__button--light"
                    >Previous page</Link
                ><span
                    >Page {{ entries.current_page }} of
                    {{ entries.last_page }}</span
                ><Link
                    v-if="entries.next_page_url"
                    :href="entries.next_page_url"
                    class="ke-enquiry__button ke-enquiry__button--light"
                    >Next page</Link
                >
            </nav>
        </div>
    </article>
</template>
