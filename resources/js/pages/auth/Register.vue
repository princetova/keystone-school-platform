<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, nextTick, ref } from 'vue';
import '../../../css/keystone-admissions-register.css';

/**
 * Public registration is for ADMISSIONS APPLICANTS ONLY.
 * It does not enroll a child or grant protected portal access.
 */
defineOptions({ layout: [] });

const step = ref<1 | 2>(1);
const showPassword = ref(false);
const localError = ref('');
const errorSummary = ref<HTMLElement | null>(null);
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    registration_intent: 'admissions',
    applicant_account_acknowledged: false,
});

const safeName = computed(() => form.name.trim());
const safeEmail = computed(() => form.email.trim());
const fieldErrors = computed(() =>
    Object.entries(form.errors)
        .filter(([, message]) => Boolean(message))
        .map(([field, message]) => ({ field, message: String(message) })),
);

function focusErrors() {
    void nextTick(() => errorSummary.value?.focus());
}

function errorTarget(field: string) {
    if (field === 'password_confirmation') return 'kar-confirm';
    if (
        field === 'applicant_account_acknowledged' ||
        field === 'registration_intent'
    ) {
        return 'kar-applicant_account_acknowledged';
    }

    return `kar-${field}`;
}

function review() {
    localError.value = '';
    form.clearErrors();
    if (safeName.value.length < 2) {
        localError.value = 'Enter your full name.';
        focusErrors();
        return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(safeEmail.value)) {
        localError.value = 'Enter a valid email address.';
        focusErrors();
        return;
    }
    if (form.password.length < 12) {
        localError.value = 'Use a password of at least 12 characters.';
        focusErrors();
        return;
    }
    if (form.password !== form.password_confirmation) {
        localError.value = 'The passwords do not match.';
        focusErrors();
        return;
    }
    if (!form.applicant_account_acknowledged) {
        localError.value =
            'Confirm that you understand this is an admissions applicant account.';
        focusErrors();
        return;
    }
    step.value = 2;
}

function submit() {
    if (form.processing) return;
    localError.value = '';
    form.name = safeName.value;
    form.email = safeEmail.value;
    form.post('/register', {
        preserveScroll: true,
        onError: () => {
            step.value = 1;
            focusErrors();
        },
        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },
    });
}
</script>

<template>
    <Head title="Admissions — Create an applicant account" />
    <main class="kar">
        <header class="kar__header">
            <Link
                href="/"
                class="kar__brand"
                aria-label="Keystone British Schools homepage"
            >
                <img
                    src="/media/branding/keystone-crest.png"
                    width="48"
                    height="51"
                    alt=""
                />
                <span
                    ><strong>Keystone</strong
                    ><small>BRITISH SCHOOLS</small></span
                >
            </Link>
            <Link href="/login" class="kar__top-link"
                >Already have an account? <b>Sign in ↗</b></Link
            >
        </header>

        <div class="kar__content">
            <section class="kar__story" aria-labelledby="kar-title">
                <p class="kar__eyebrow">
                    <i aria-hidden="true" /> ADMISSIONS / ACCOUNT SETUP
                </p>
                <h1 id="kar-title">
                    Your next chapter<br />starts with <em>possibility.</em>
                </h1>
                <p class="kar__intro">
                    Create a secure account to begin an admissions journey with
                    Keystone British Schools.
                </p>
                <div class="kar__steps" aria-label="Applicant account steps">
                    <div class="is-current"><span>01</span> Your details</div>
                    <div><span>02</span> Verify your email</div>
                    <div><span>03</span> Begin a preliminary enquiry</div>
                </div>
                <div class="kar__disclaimer">
                    <span class="kar__asterisk" aria-hidden="true">✳</span>
                    <p>
                        An applicant account is <strong>not</strong> a formal
                        application or enrollment. Student, teacher, parent and
                        administrator access is provisioned separately.
                    </p>
                </div>
            </section>

            <section class="kar__panel-wrap" aria-labelledby="kar-panel-title">
                <div class="kar__halo" aria-hidden="true"></div>
                <div class="kar__glass">
                    <div class="kar__panel-top">
                        <span>01 / ADMISSIONS ACCESS</span
                        ><span>KEYSTONE ✳</span>
                    </div>
                    <div class="kar__progress">
                        <i :class="{ 'is-current': step === 1 }"></i
                        ><i :class="{ 'is-current': step === 2 }"></i>
                    </div>
                    <h2 id="kar-panel-title">
                        {{
                            step === 1
                                ? 'Create an account.'
                                : 'Review your details.'
                        }}
                    </h2>
                    <p class="kar__panel-copy">
                        {{
                            step === 1
                                ? 'Enter your own contact information, not your child’s school records.'
                                : 'Make sure these details are correct before creating your account.'
                        }}
                    </p>

                    <form
                        @submit.prevent="step === 1 ? review() : submit()"
                        novalidate
                    >
                        <div
                            v-if="localError || fieldErrors.length"
                            ref="errorSummary"
                            class="kar__error-summary"
                            role="alert"
                            tabindex="-1"
                            aria-labelledby="kar-error-title"
                        >
                            <h3 id="kar-error-title">
                                Please correct the following.
                            </h3>
                            <p v-if="localError">{{ localError }}</p>
                            <ul v-if="fieldErrors.length">
                                <li
                                    v-for="error in fieldErrors"
                                    :key="error.field"
                                >
                                    <a :href="`#${errorTarget(error.field)}`">{{
                                        error.message
                                    }}</a>
                                </li>
                            </ul>
                        </div>
                        <template v-if="step === 1">
                            <div class="kar__field">
                                <label for="kar-name">Your full name</label>
                                <input
                                    id="kar-name"
                                    v-model="form.name"
                                    autocomplete="name"
                                    name="name"
                                    type="text"
                                    maxlength="120"
                                    placeholder="Full name"
                                    :aria-invalid="!!form.errors.name"
                                    required
                                />
                                <p v-if="form.errors.name" role="alert">
                                    {{ form.errors.name }}
                                </p>
                            </div>
                            <div class="kar__field">
                                <label for="kar-email">Email address</label>
                                <input
                                    id="kar-email"
                                    v-model="form.email"
                                    autocomplete="email"
                                    name="email"
                                    type="email"
                                    maxlength="254"
                                    placeholder="name@example.com"
                                    :aria-invalid="!!form.errors.email"
                                    required
                                />
                                <p v-if="form.errors.email" role="alert">
                                    {{ form.errors.email }}
                                </p>
                            </div>
                            <div class="kar__field">
                                <label for="kar-password"
                                    >Create a password</label
                                >
                                <div class="kar__password">
                                    <input
                                        id="kar-password"
                                        v-model="form.password"
                                        autocomplete="new-password"
                                        name="password"
                                        :type="
                                            showPassword ? 'text' : 'password'
                                        "
                                        minlength="12"
                                        placeholder="At least 12 characters"
                                        :aria-invalid="!!form.errors.password"
                                        required
                                    />
                                    <button
                                        type="button"
                                        :aria-pressed="showPassword"
                                        :aria-label="
                                            showPassword
                                                ? 'Hide password'
                                                : 'Show password'
                                        "
                                        @click="showPassword = !showPassword"
                                    >
                                        {{ showPassword ? 'HIDE' : 'SHOW' }}
                                    </button>
                                </div>
                                <p v-if="form.errors.password" role="alert">
                                    {{ form.errors.password }}
                                </p>
                            </div>
                            <div class="kar__field">
                                <label for="kar-confirm"
                                    >Confirm password</label
                                >
                                <input
                                    id="kar-confirm"
                                    v-model="form.password_confirmation"
                                    autocomplete="new-password"
                                    name="password_confirmation"
                                    :type="showPassword ? 'text' : 'password'"
                                    minlength="12"
                                    placeholder="Repeat your password"
                                    :aria-invalid="
                                        !!form.errors.password_confirmation
                                    "
                                    required
                                />
                                <p
                                    v-if="form.errors.password_confirmation"
                                    role="alert"
                                >
                                    {{ form.errors.password_confirmation }}
                                </p>
                            </div>
                            <label class="kar__ack"
                                ><input
                                    id="kar-applicant_account_acknowledged"
                                    v-model="
                                        form.applicant_account_acknowledged
                                    "
                                    type="checkbox"
                                    :aria-invalid="
                                        !!form.errors
                                            .applicant_account_acknowledged
                                    "
                                /><span
                                    >I understand this creates a limited
                                    admissions applicant account, not a formal
                                    application or enrolled student
                                    account.</span
                                ></label
                            >
                            <p class="kar__helper">
                                Email verification is required before you can
                                access your admissions account.
                            </p>
                            <p
                                v-if="
                                    form.errors.registration_intent ||
                                    form.errors.applicant_account_acknowledged
                                "
                                class="kar__error"
                                role="alert"
                            >
                                {{
                                    form.errors.registration_intent ||
                                    form.errors.applicant_account_acknowledged
                                }}
                            </p>
                            <button type="submit" class="kar__submit">
                                Review details <span aria-hidden="true">↗</span>
                            </button>
                        </template>
                        <template v-else>
                            <dl class="kar__review">
                                <div>
                                    <dt>Name</dt>
                                    <dd>{{ safeName }}</dd>
                                </div>
                                <div>
                                    <dt>Email</dt>
                                    <dd>{{ safeEmail }}</dd>
                                </div>
                                <div>
                                    <dt>Password</dt>
                                    <dd>Provided · hidden</dd>
                                </div>
                                <div>
                                    <dt>Account type</dt>
                                    <dd>Admissions applicant only</dd>
                                </div>
                            </dl>
                            <div class="kar__actions">
                                <button
                                    type="button"
                                    class="kar__back"
                                    :disabled="form.processing"
                                    @click="step = 1"
                                >
                                    ← Edit details
                                </button>
                                <button
                                    type="submit"
                                    class="kar__submit"
                                    :disabled="form.processing"
                                >
                                    {{
                                        form.processing
                                            ? 'Creating account…'
                                            : 'Create account'
                                    }}
                                    <span aria-hidden="true">↗</span>
                                </button>
                            </div>
                        </template>
                    </form>
                    <p class="kar__bottom">
                        PRIVATE BY DESIGN
                        <span aria-hidden="true">✳</span> PROTECTED BY KEYSTONE
                    </p>
                </div>
            </section>
        </div>
        <footer class="kar__footer">
            <span>Keystone British Schools</span
            ><span>Nurturing Excellent Children for Society &amp; Heaven.</span>
        </footer>
    </main>
</template>
