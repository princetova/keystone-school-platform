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
import '../../../css/keystone-teacher-activation.css';

defineOptions({ layout: [] });

const props = defineProps<{
    state: 'valid' | 'invalid' | 'expired' | 'used';
    activation_token: string | null;
    teacher: { masked_email: string } | null;
    expires_at: string | null;
}>();

const errorSummary = ref<HTMLElement | null>(null);
const form = useForm<{
    first_name: string;
    last_name: string;
    email: string;
    password: string;
    password_confirmation: string;
    credential?: string;
}>({
    first_name: '',
    last_name: '',
    email: '',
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
    form.post(`/teacher/activate/${props.activation_token}`, {
        preserveScroll: true,
        onError: () => void nextTick(() => errorSummary.value?.focus()),
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head title="Activate teacher account | Keystone British Schools" />
    <main class="kta">
        <header class="kta__header">
            <Link
                href="/"
                class="kta__brand"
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
                    ><small>TEACHER ACCOUNT ACTIVATION</small></span
                >
            </Link>
            <span class="kta__secure"
                ><ShieldCheck :size="17" aria-hidden="true" /> PRIVATE SCHOOL
                INVITATION</span
            >
        </header>

        <section class="kta__layout" aria-labelledby="activation-title">
            <div class="kta__intro">
                <p class="kta__eyebrow">AUTHORIZED STAFF ACCESS / 03B.3</p>
                <h1 id="activation-title">
                    Prepare your private <em>teacher workspace.</em>
                </h1>
                <p>
                    This page works only with the one-time invitation issued
                    against a school-authorized teacher record. Your email or
                    name alone cannot create teacher access.
                </p>
                <dl>
                    <div>
                        <dt>Authentication</dt>
                        <dd>Existing Keystone Fortify account system</dd>
                    </div>
                    <div>
                        <dt>Administrative access</dt>
                        <dd>Not granted to teacher accounts</dd>
                    </div>
                    <div>
                        <dt>Assignment access</dt>
                        <dd>Only active school-authorized offerings</dd>
                    </div>
                </dl>
            </div>

            <div class="kta__surface">
                <template v-if="state === 'valid'">
                    <div class="kta__surface-heading">
                        <KeyRound :size="24" aria-hidden="true" />
                        <div>
                            <p>ONE-TIME CREDENTIAL</p>
                            <h2>Confirm your authorized identity.</h2>
                        </div>
                    </div>
                    <p class="kta__email">
                        Invitation delivered to
                        <strong>{{ teacher?.masked_email }}</strong>
                    </p>
                    <p v-if="expiry" class="kta__expiry">
                        <Clock3 :size="15" aria-hidden="true" /> Expires
                        {{ expiry }}
                    </p>

                    <div
                        v-if="Object.keys(form.errors).length"
                        ref="errorSummary"
                        class="kta__errors"
                        role="alert"
                        tabindex="-1"
                    >
                        <strong>Activation was not completed.</strong>
                        <p>
                            Correct the highlighted information and try again.
                        </p>
                    </div>

                    <form @submit.prevent="activate">
                        <div class="kta__row">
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
                            class="kta__field-error"
                        >
                            {{ form.errors.first_name }}
                        </p>
                        <p
                            v-if="form.errors.last_name"
                            class="kta__field-error"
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
                        <p v-if="form.errors.email" class="kta__field-error">
                            {{ form.errors.email }}
                        </p>
                        <label
                            >New private password<input
                                v-model="form.password"
                                type="password"
                                autocomplete="new-password"
                                :aria-invalid="Boolean(form.errors.password)"
                            /><small
                                >Use at least 12 characters. Password managers
                                and paste are supported.</small
                            ></label
                        >
                        <p v-if="form.errors.password" class="kta__field-error">
                            {{ form.errors.password }}
                        </p>
                        <label
                            >Confirm password<input
                                v-model="form.password_confirmation"
                                type="password"
                                autocomplete="new-password"
                        /></label>
                        <p
                            v-if="form.errors.credential"
                            class="kta__field-error"
                        >
                            {{ form.errors.credential }}
                        </p>
                        <button type="submit" :disabled="form.processing">
                            {{
                                form.processing
                                    ? 'Activating securely…'
                                    : 'Activate teacher account'
                            }}
                        </button>
                    </form>
                </template>

                <div v-else class="kta__state" role="status">
                    <CheckCircle2
                        v-if="state === 'used'"
                        :size="34"
                        aria-hidden="true"
                    />
                    <TriangleAlert v-else :size="34" aria-hidden="true" />
                    <h2>
                        {{
                            state === 'used'
                                ? 'This invitation has already been used.'
                                : state === 'expired'
                                  ? 'This invitation has expired.'
                                  : 'This invitation is not valid.'
                        }}
                    </h2>
                    <p>
                        {{
                            state === 'used'
                                ? 'Sign in with the teacher account that was activated.'
                                : 'Contact an authorized school administrator through an official channel for a new invitation.'
                        }}
                    </p>
                    <Link href="/login">Go to secure sign in</Link>
                </div>
            </div>
        </section>
    </main>
</template>
