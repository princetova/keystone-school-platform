<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    CheckCircle2,
    Link2,
    Send,
    ShieldCheck,
    UserRoundCheck,
    XCircle,
} from '@lucide/vue';
import { nextTick, ref } from 'vue';
import '../../../css/keystone-guardian-administration.css';

defineOptions({ layout: [] });

interface ChildLink {
    link_id: number;
    name: string;
    registration_number: string;
    authorized_at: string;
    revoked_at: string | null;
}
interface Guardian {
    id: number;
    name: string;
    email: string | null;
    registered_phone: string;
    state: 'active' | 'invited';
    activated_at: string | null;
    children: ChildLink[];
}
defineProps<{
    guardians: Guardian[];
    activation_ttl_minutes: number;
    status: string | null;
}>();

const errorSummary = ref<HTMLElement | null>(null);
const form = useForm({
    first_name: '',
    last_name: '',
    guardian_email: '',
    registered_phone: '',
    student_registration_number: '',
});
const revocations = ref<Record<number, string>>({});
const invite = (): void =>
    form.post('/staff/guardians', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => void nextTick(() => errorSummary.value?.focus()),
    });
const revoke = (linkId: number): void => {
    const reason = revocations.value[linkId]?.trim();
    if (!reason) return;
    useForm({ reason }).delete(`/staff/guardians/links/${linkId}`, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Guardian accounts | Keystone staff" />
    <main class="kga">
        <header class="kga__header">
            <Link href="/" class="kga__brand"
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="48"
                    height="51"
                    alt=""
                /><span
                    ><strong>KEYSTONE</strong
                    ><small>GUARDIAN ACCOUNT ADMINISTRATION</small></span
                ></Link
            >
            <span
                ><ShieldCheck :size="17" aria-hidden="true" /> AUTHORIZED STAFF
                ONLY</span
            >
        </header>
        <div class="kga__shell">
            <section class="kga__intro">
                <p>PHASE 03C / IDENTITY &amp; ACCESS</p>
                <h1>
                    Authorize parent access with a
                    <em>school-issued invitation.</em>
                </h1>
                <p>
                    Child registration and contact details are identity-matching
                    information only. A parent account is created only after
                    this staff workflow issues a one-time, expiring credential.
                </p>
            </section>
            <div v-if="status" class="kga__status" role="status">
                <CheckCircle2 :size="18" aria-hidden="true" />{{ status }}
            </div>

            <section class="kga__grid">
                <form class="kga__form" @submit.prevent="invite">
                    <div class="kga__section-head">
                        <UserRoundCheck :size="23" aria-hidden="true" />
                        <div>
                            <p>ISSUE OR LINK ACCESS</p>
                            <h2>Authorized guardian details</h2>
                        </div>
                    </div>
                    <div
                        v-if="Object.keys(form.errors).length"
                        ref="errorSummary"
                        class="kga__errors"
                        role="alert"
                        tabindex="-1"
                    >
                        <strong>The invitation was not issued.</strong>
                        <p>Review the school-authorized identity details.</p>
                    </div>
                    <div class="kga__row">
                        <label
                            >First name<input
                                v-model.trim="form.first_name"
                                autocomplete="given-name"
                                :aria-invalid="
                                    Boolean(form.errors.first_name)
                                " /></label
                        ><label
                            >Last name<input
                                v-model.trim="form.last_name"
                                autocomplete="family-name"
                                :aria-invalid="Boolean(form.errors.last_name)"
                        /></label>
                    </div>
                    <p v-if="form.errors.first_name" class="kga__error">
                        {{ form.errors.first_name }}
                    </p>
                    <p v-if="form.errors.last_name" class="kga__error">
                        {{ form.errors.last_name }}
                    </p>
                    <label
                        >Guardian email<input
                            v-model.trim="form.guardian_email"
                            type="email"
                            autocomplete="email"
                            :aria-invalid="Boolean(form.errors.guardian_email)"
                    /></label>
                    <p v-if="form.errors.guardian_email" class="kga__error">
                        {{ form.errors.guardian_email }}
                    </p>
                    <div class="kga__row">
                        <label
                            >Registered phone<input
                                v-model.trim="form.registered_phone"
                                type="tel"
                                inputmode="numeric"
                                maxlength="11"
                                placeholder="08012345678"
                                :aria-invalid="
                                    Boolean(form.errors.registered_phone)
                                " /></label
                        ><label
                            >Student registration number<input
                                v-model.trim="form.student_registration_number"
                                placeholder="KS/KJ/26/0001"
                                autocapitalize="characters"
                                :aria-invalid="
                                    Boolean(
                                        form.errors.student_registration_number,
                                    )
                                "
                        /></label>
                    </div>
                    <p v-if="form.errors.registered_phone" class="kga__error">
                        {{ form.errors.registered_phone }}
                    </p>
                    <p
                        v-if="form.errors.student_registration_number"
                        class="kga__error"
                    >
                        {{ form.errors.student_registration_number }}
                    </p>
                    <p class="kga__note">
                        Invitation expires after
                        {{ activation_ttl_minutes }} minutes. Existing active
                        guardians receive the new child link without a second
                        account.
                    </p>
                    <button type="submit" :disabled="form.processing">
                        <Send :size="17" aria-hidden="true" />{{
                            form.processing
                                ? 'Issuing securely…'
                                : 'Issue invitation or link child'
                        }}
                    </button>
                </form>

                <section
                    class="kga__register"
                    aria-labelledby="guardian-register-title"
                >
                    <div class="kga__section-head">
                        <Link2 :size="23" aria-hidden="true" />
                        <div>
                            <p>AUTHORIZED RELATIONSHIPS</p>
                            <h2 id="guardian-register-title">
                                Guardian register
                            </h2>
                        </div>
                    </div>
                    <div v-if="guardians.length" class="kga__table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Guardian</th>
                                    <th>State</th>
                                    <th>Authorized children</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="guardian in guardians"
                                    :key="guardian.id"
                                >
                                    <td>
                                        <strong>{{ guardian.name }}</strong
                                        ><small>{{
                                            guardian.email ??
                                            'Legacy record — invitation not issued'
                                        }}</small
                                        ><small>{{
                                            guardian.registered_phone
                                        }}</small>
                                    </td>
                                    <td>
                                        <span
                                            class="kga__badge"
                                            :class="`is-${guardian.state}`"
                                            >{{ guardian.state }}</span
                                        >
                                    </td>
                                    <td>
                                        <div
                                            v-for="child in guardian.children"
                                            :key="child.link_id"
                                            class="kga__child"
                                            :class="{
                                                'is-revoked': child.revoked_at,
                                            }"
                                        >
                                            <div>
                                                <strong>{{ child.name }}</strong
                                                ><small>{{
                                                    child.registration_number
                                                }}</small
                                                ><span v-if="child.revoked_at"
                                                    >Revoked</span
                                                >
                                            </div>
                                            <form
                                                v-if="!child.revoked_at"
                                                @submit.prevent="
                                                    revoke(child.link_id)
                                                "
                                            >
                                                <label
                                                    :for="`reason-${child.link_id}`"
                                                    class="sr-only"
                                                    >Reason for revoking
                                                    {{ child.name }}</label
                                                ><input
                                                    :id="`reason-${child.link_id}`"
                                                    v-model="
                                                        revocations[
                                                            child.link_id
                                                        ]
                                                    "
                                                    minlength="10"
                                                    maxlength="500"
                                                    required
                                                    placeholder="Reason for revocation"
                                                /><button
                                                    type="submit"
                                                    aria-label="Revoke this guardian relationship"
                                                >
                                                    <XCircle
                                                        :size="16"
                                                        aria-hidden="true"
                                                    />Revoke
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div v-else class="kga__empty">
                        No guardian invitations or authorized relationships
                        exist yet.
                    </div>
                </section>
            </section>
        </div>
    </main>
</template>
