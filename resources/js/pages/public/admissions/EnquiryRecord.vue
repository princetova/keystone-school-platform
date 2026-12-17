<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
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
    phone: string;
    email: string;
    intended_grade: string;
    boarding_preference: string;
    message: string;
    status: string;
    created_at: string;
};
type Delivery = {
    id: number;
    channel: string;
    recipient: string;
    part_index: number;
    part_count: number;
    status: string;
    attempts: number;
    accepted_at: string | null;
    last_error: string | null;
};
type Activity = {
    id: number;
    event: string;
    from_status: string | null;
    to_status: string | null;
    note: string | null;
    created_at: string;
    actor_user_id: number | null;
};
const props = defineProps<{
    enquiry: Entry;
    notifications: Delivery[];
    activities: Activity[];
    notice?: string;
}>();
const form = useForm({ status: props.enquiry.status, note: '' });
const retry = useForm({});
function save() {
    form.patch(`/admin/admission-enquiries/${props.enquiry.id}`, {
        preserveScroll: true,
        onSuccess: () => form.reset('note'),
    });
}
</script>
<template>
    <Head :title="enquiry.reference" />
    <article class="ke-enquiry">
        <div class="ke-enquiry__wrap">
            <p class="ke-enquiry__eyebrow">Admissions / Confidential enquiry</p>
            <h1>{{ enquiry.reference }}</h1>
            <p>
                <Link href="/admin/admission-enquiries"
                    >← Enquiry register</Link
                >
            </p>
            <p v-if="notice" role="status" class="ke-enquiry__notice">
                {{ notice }}
            </p>
            <div class="ke-enquiry__grid">
                <section>
                    <span class="ke-enquiry__tag">{{
                        enquiryStatus(enquiry.status)
                    }}</span>
                    <dl class="ke-enquiry__record">
                        <div>
                            <dt>Parent or guardian</dt>
                            <dd>{{ enquiry.parent_name }}</dd>
                        </div>
                        <div>
                            <dt>Received · Lagos</dt>
                            <dd>{{ enquiryDate(enquiry.created_at) }}</dd>
                        </div>
                        <div>
                            <dt>Phone</dt>
                            <dd>
                                <a :href="`tel:${enquiry.phone}`">{{
                                    enquiry.phone
                                }}</a>
                            </dd>
                        </div>
                        <div>
                            <dt>Email</dt>
                            <dd>
                                <a :href="`mailto:${enquiry.email}`">{{
                                    enquiry.email
                                }}</a>
                            </dd>
                        </div>
                        <div>
                            <dt>Intended grade</dt>
                            <dd>{{ enquiry.intended_grade }}</dd>
                        </div>
                        <div>
                            <dt>Preference</dt>
                            <dd>
                                {{
                                    enquiry.boarding_preference.replaceAll(
                                        '_',
                                        ' ',
                                    )
                                }}
                            </dd>
                        </div>
                    </dl>
                    <h2>Enquiry message</h2>
                    <p class="ke-enquiry__message">{{ enquiry.message }}</p>
                    <h2 style="margin-top: 36px">Conversation history</h2>
                    <ol class="ke-enquiry__history">
                        <li v-for="activity in activities" :key="activity.id">
                            <strong>{{
                                activity.event.replaceAll('_', ' ')
                            }}</strong
                            ><span v-if="activity.to_status">
                                · {{ enquiryStatus(activity.to_status) }}</span
                            ><br /><span class="ke-enquiry__hint"
                                >{{ enquiryDate(activity.created_at) }} ·
                                {{
                                    activity.actor_user_id
                                        ? `Staff account ${activity.actor_user_id}`
                                        : 'School service'
                                }}</span
                            >
                            <p v-if="activity.note">{{ activity.note }}</p>
                        </li>
                    </ol>
                </section>
                <aside class="ke-enquiry__aside">
                    <h2>Record a follow-up.</h2>
                    <form @submit.prevent="save">
                        <label for="record-status">Enquiry status</label
                        ><select id="record-status" v-model="form.status">
                            <option
                                v-for="status in enquiryStatuses"
                                :key="status.value"
                                :value="status.value"
                            >
                                {{ status.label }}
                            </option>
                        </select>
                        <p v-if="form.errors.status" class="ke-enquiry__error">
                            {{ form.errors.status }}
                        </p>
                        <label for="record-note" style="margin-top: 22px"
                            >Private staff note · optional</label
                        ><textarea
                            id="record-note"
                            v-model="form.note"
                            maxlength="2000"
                        />
                        <p v-if="form.errors.note" class="ke-enquiry__error">
                            {{ form.errors.note }}
                        </p>
                        <button
                            class="ke-enquiry__button"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? 'Saving…' : 'Save follow-up' }}
                        </button>
                    </form>
                    <hr />
                    <h2>Notifications</h2>
                    <p class="ke-enquiry__hint">
                        These states are separate from receipt of the enquiry.
                        “Accepted” means handed to the provider; it does not
                        confirm an inbox or handset delivery.
                    </p>
                    <ul class="ke-enquiry__history">
                        <li
                            v-for="delivery in notifications"
                            :key="delivery.id"
                        >
                            <strong>{{
                                delivery.channel === 'email'
                                    ? 'Email'
                                    : 'WhatsApp'
                            }}</strong
                            ><span v-if="delivery.part_count > 1">
                                · Part {{ delivery.part_index }}/{{
                                    delivery.part_count
                                }} </span
                            ><br /><span style="overflow-wrap: anywhere">{{
                                delivery.recipient
                            }}</span
                            ><br /><span>{{
                                delivery.status === 'manual_required'
                                    ? 'Parent sends in WhatsApp · delivery not tracked'
                                    : delivery.status === 'unconfigured'
                                      ? 'Historical API configuration required'
                                      : delivery.status
                            }}</span>
                            <p v-if="delivery.last_error">
                                {{ delivery.last_error }}
                            </p>
                        </li>
                    </ul>
                    <button
                        class="ke-enquiry__button ke-enquiry__button--light"
                        type="button"
                        :disabled="retry.processing"
                        @click="
                            retry.post(
                                `/admin/admission-enquiries/${enquiry.id}/notifications/retry`,
                                { preserveScroll: true },
                            )
                        "
                    >
                        {{
                            retry.processing
                                ? 'Checking…'
                                : 'Retry pending notifications'
                        }}
                    </button>
                </aside>
            </div>
        </div>
    </article>
</template>
