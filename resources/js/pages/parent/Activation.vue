<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    CheckCircle2,
    Clock3,
    KeyRound,
    ShieldCheck,
    TriangleAlert,
} from '@lucide/vue';
import { computed, nextTick, ref } from 'vue';
import '../../../css/keystone-parent-activation.css';

defineOptions({ layout: [] });

const props = defineProps<{
    state: 'valid' | 'invalid' | 'expired' | 'used';
    activation_token: string | null;
    guardian: { masked_email: string } | null;
    expires_at: string | null;
}>();

const errorSummary = ref<HTMLElement | null>(null);
const form = useForm<{
    first_name: string;
    last_name: string;
    email: string;
    registered_phone: string;
    student_registration_number: string;
    password: string;
    password_confirmation: string;
    credential?: string;
}>({
    first_name: '',
    last_name: '',
    email: '',
    registered_phone: '',
    student_registration_number: '',
    password: '',
    password_confirmation: '',
});

const expiry = computed(() =>
    props.expires_at
        ? new Intl.DateTimeFormat('en-NG', {
              dateStyle: 'medium',
              timeStyle: 'short',
          }).format(new Date(props.expires_at))
        : null,
);

function activate(): void {
    if (form.processing || props.activation_token === null) return;
    form.post(`/parent/activate/${props.activation_token}`, {
        preserveScroll: true,
        onError: () => void nextTick(() => errorSummary.value?.focus()),
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head title="Activate parent account | Keystone British Schools" />
    <main class="kpa">
        <header class="kpa__header">
            <Link
                href="/"
                class="kpa__brand"
                aria-label="Keystone British Schools homepage"
            >
                <img
                    src="/media/branding/keystone-crest.png"
                    width="48"
                    height="51"
                    alt=""
                />
                <span
                    ><strong>KEYSTONE</strong
                    ><small>PARENT ACCOUNT ACTIVATION</small></span
                >
            </Link>
            <span class="kpa__secure"
                ><ShieldCheck :size="17" aria-hidden="true" /> SCHOOL-ISSUED
                INVITATION</span
            >
        </header>

        <section class="kpa__layout" aria-labelledby="activation-title">
            <div class="kpa__intro">
                <p class="kpa__eyebrow">PARENT &amp; GUARDIAN ACCESS / 03C</p>
                <h1 id="activation-title">
                    A private view of your child's <em>Keystone journey.</em>
                </h1>
                <p>
                    Activation works only with a one-time invitation issued by
                    authorized school staff. Identity details help us match the
                    correct record; they never grant access on their own.
                </p>
                <dl>
                    <div>
                        <dt>Access</dt>
                        <dd>Only children explicitly linked by the school</dd>
                    </div>
                    <div>
                        <dt>Privacy</dt>
                        <dd>Every parent account is isolated and verified</dd>
                    </div>
                    <div>
                        <dt>Authentication</dt>
                        <dd>Existing Keystone Fortify security</dd>
                    </div>
                </dl>
            </div>

            <div class="kpa__surface">
                <template v-if="state === 'valid'">
                    <div class="kpa__surface-heading">
                        <KeyRound :size="24" aria-hidden="true" />
                        <div>
                            <p>ONE-TIME CREDENTIAL</p>
                            <h2>Confirm your authorized identity.</h2>
                        </div>
                    </div>
                    <p class="kpa__email">
                        Invitation delivered to
                        <strong>{{ guardian?.masked_email }}</strong>
                    </p>
                    <p v-if="expiry" class="kpa__expiry">
                        <Clock3 :size="15" aria-hidden="true" /> Expires
                        {{ expiry }}
                    </p>

                    <div
                        v-if="Object.keys(form.errors).length"
                        ref="errorSummary"
                        class="kpa__errors"
                        role="alert"
                        tabindex="-1"
                    >
                        <strong>Activation was not completed.</strong>
                        <p>
                            Correct the highlighted information and try again.
                        </p>
                        <p v-if="form.errors.credential">
                            {{ form.errors.credential }}
                        </p>
                    </div>

                    <form @submit.prevent="activate">
                        <div class="kpa__row">
                            <label
                                >First name<input
                                    v-model.trim="form.first_name"
                                    type="text"
                                    autocomplete="given-name"
                                    :aria-invalid="
                                        Boolean(form.errors.first_name)
                                    "
                            /></label>
                            <label
                                >Last name<input
                                    v-model.trim="form.last_name"
                                    type="text"
                                    autocomplete="family-name"
                                    :aria-invalid="
                                        Boolean(form.errors.last_name)
                                    "
                            /></label>
                        </div>
                        <p
                            v-if="form.errors.first_name"
                            class="kpa__field-error"
                        >
                            {{ form.errors.first_name }}
                        </p>
                        <p
                            v-if="form.errors.last_name"
                            class="kpa__field-error"
                        >
                            {{ form.errors.last_name }}
                        </p>

                        <label
                            >Email address<input
                                v-model.trim="form.email"
                                type="email"
                                autocomplete="email"
                                :aria-invalid="Boolean(form.errors.email)"
                        /></label>
                        <p v-if="form.errors.email" class="kpa__field-error">
                            {{ form.errors.email }}
                        </p>

                        <div class="kpa__row">
                            <label
                                >Registered phone<input
                                    v-model.trim="form.registered_phone"
                                    type="tel"
                                    inputmode="numeric"
                                    autocomplete="tel"
                                    maxlength="11"
                                    placeholder="08012345678"
                                    :aria-invalid="
                                        Boolean(form.errors.registered_phone)
                                    "
                            /></label>
                            <label
                                >Child's registration number<input
                                    v-model.trim="
                                        form.student_registration_number
                                    "
                                    type="text"
                                    autocapitalize="characters"
                                    autocomplete="off"
                                    placeholder="KS/KJ/26/0001"
                                    :aria-invalid="
                                        Boolean(
                                            form.errors
                                                .student_registration_number,
                                        )
                                    "
                            /></label>
                        </div>
                        <p
                            v-if="form.errors.registered_phone"
                            class="kpa__field-error"
                        >
                            {{ form.errors.registered_phone }}
                        </p>
                        <p
                            v-if="form.errors.student_registration_number"
                            class="kpa__field-error"
                        >
                            {{ form.errors.student_registration_number }}
                        </p>

                        <div class="kpa__row">
                            <label
                                >Password<input
                                    v-model="form.password"
                                    type="password"
                                    autocomplete="new-password"
                                    :aria-invalid="
                                        Boolean(form.errors.password)
                                    "
                            /></label>
                            <label
                                >Confirm password<input
                                    v-model="form.password_confirmation"
                                    type="password"
                                    autocomplete="new-password"
                            /></label>
                        </div>
                        <p v-if="form.errors.password" class="kpa__field-error">
                            {{ form.errors.password }}
                        </p>
                        <p class="kpa__hint">
                            Use at least 12 characters. You can add passkeys or
                            two-factor authentication after activation.
                        </p>
                        <button type="submit" :disabled="form.processing">
                            {{
                                form.processing
                                    ? 'Activating securely…'
                                    : 'Activate parent account'
                            }}
                        </button>
                    </form>
                </template>

                <div v-else class="kpa__state" role="status">
                    <CheckCircle2
                        v-if="state === 'used'"
                        :size="34"
                        aria-hidden="true"
                    />
                    <TriangleAlert v-else :size="34" aria-hidden="true" />
                    <h2>
                        {{
                            state === 'used'
                                ? 'This invitation has been used.'
                                : state === 'expired'
                                  ? 'This invitation has expired.'
                                  : 'This invitation is not valid.'
                        }}
                    </h2>
                    <p>
                        {{
                            state === 'used'
                                ? 'Sign in with the parent account that was created from this invitation.'
                                : 'Contact authorized school staff. Personal details cannot replace a valid school-issued invitation.'
                        }}
                    </p>
                    <Link href="/login" class="kpa__state-link"
                        >Go to Keystone login</Link
                    >
                </div>
            </div>
        </section>
    </main>
</template>
