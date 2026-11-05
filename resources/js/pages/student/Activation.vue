<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, nextTick, ref } from 'vue';
import '../../../css/keystone-student-activation.css';

defineOptions({ layout: [] });

type ActivationState = 'valid' | 'invalid' | 'expired' | 'used';

const props = defineProps<{
    state: ActivationState;
    activationToken: string | null;
    student: {
        maskedEmail: string;
    } | null;
    expiresAt: string | null;
}>();

const showPassword = ref(false);
const errorSummary = ref<HTMLElement | null>(null);
const form = useForm({
    first_name: '',
    last_name: '',
    registration_number: '',
    parent_registered_phone: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const errors = computed(() =>
    Object.entries(form.errors).map(([field, message]) => ({
        field,
        message: String(message),
    })),
);

const stateCopy = computed(() => {
    if (props.state === 'expired') {
        return {
            eyebrow: 'INVITATION EXPIRED',
            title: 'This activation window has closed.',
            body: 'Ask an authorized school staff member to issue a new invitation. This link cannot be extended or reused.',
        };
    }
    if (props.state === 'used') {
        return {
            eyebrow: 'INVITATION ALREADY USED',
            title: 'This student account is already active.',
            body: 'Sign in with the account password. If you did not complete this activation, contact the school through an official channel.',
        };
    }
    return {
        eyebrow: 'INVITATION NOT VALID',
        title: 'We cannot use this activation link.',
        body: 'The credential may have been replaced or entered incorrectly. Request a new invitation from an authorized school staff member.',
    };
});

const expiryLabel = computed(() =>
    props.expiresAt
        ? new Intl.DateTimeFormat(undefined, {
              dateStyle: 'medium',
              timeStyle: 'short',
          }).format(new Date(props.expiresAt))
        : '',
);

function targetFor(field: string) {
    if (field === 'password_confirmation') return 'ksa-password-confirmation';
    if (field === 'credential') return 'ksa-form-title';
    return `ksa-${field.replaceAll('_', '-')}`;
}

function submit() {
    if (!props.activationToken || form.processing) return;
    form.post(`/student/activate/${props.activationToken}`, {
        preserveScroll: true,
        onError: () => void nextTick(() => errorSummary.value?.focus()),
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head title="Activate student account | Keystone British Schools" />
    <main class="ksa">
        <div class="ksa__aura" aria-hidden="true"></div>
        <header class="ksa__header">
            <Link
                href="/"
                class="ksa__brand"
                aria-label="Keystone British Schools homepage"
            >
                <img
                    src="/media/branding/keystone-crest.png"
                    width="46"
                    height="49"
                    alt=""
                />
                <span
                    ><strong>KEYSTONE</strong
                    ><small>BRITISH SCHOOLS</small></span
                >
            </Link>
            <Link href="/login" class="ksa__login"
                >Portal sign in <span aria-hidden="true">↗</span></Link
            >
        </header>

        <div v-if="state === 'valid' && student" class="ksa__layout">
            <section class="ksa__context" aria-labelledby="ksa-page-title">
                <p class="ksa__eyebrow">
                    <i aria-hidden="true"></i> STUDENT ACCESS / ACTIVATION
                </p>
                <h1 id="ksa-page-title">
                    Your Keystone<br /><em>workspace begins here.</em>
                </h1>
                <p class="ksa__lead">
                    This private invitation connects one school-verified student
                    record to one secure account.
                </p>
                <dl class="ksa__record">
                    <div>
                        <dt>Account email</dt>
                        <dd>{{ student.maskedEmail }}</dd>
                    </div>
                    <div>
                        <dt>Invitation expires</dt>
                        <dd>{{ expiryLabel }}</dd>
                    </div>
                </dl>
                <p class="ksa__privacy">
                    Your identity details are checked against the
                    school-authorized record. They cannot replace this private,
                    expiring, one-time invitation.
                </p>
            </section>

            <section class="ksa__glass" aria-labelledby="ksa-form-title">
                <div class="ksa__panel-meta">
                    <span>SECURE ACCOUNT SETUP</span><span>01 / 01</span>
                </div>
                <h2 id="ksa-form-title">Create your sign-in.</h2>
                <p>
                    Confirm the school-authorized identity details, then create
                    your private password.
                </p>

                <form novalidate @submit.prevent="submit">
                    <div
                        v-if="errors.length"
                        ref="errorSummary"
                        class="ksa__errors"
                        role="alert"
                        tabindex="-1"
                        aria-labelledby="ksa-error-title"
                    >
                        <h3 id="ksa-error-title">
                            Please correct the following.
                        </h3>
                        <ul>
                            <li v-for="error in errors" :key="error.field">
                                <a :href="`#${targetFor(error.field)}`">{{
                                    error.message
                                }}</a>
                            </li>
                        </ul>
                    </div>

                    <div class="ksa__field-grid">
                        <div>
                            <label for="ksa-first-name">First name</label>
                            <input
                                id="ksa-first-name"
                                v-model="form.first_name"
                                name="first_name"
                                autocomplete="given-name"
                                maxlength="60"
                                required
                                :aria-invalid="Boolean(form.errors.first_name)"
                                :aria-describedby="
                                    form.errors.first_name
                                        ? 'ksa-first-name-error'
                                        : undefined
                                "
                            />
                            <p
                                v-if="form.errors.first_name"
                                id="ksa-first-name-error"
                                class="ksa__field-error"
                                role="alert"
                            >
                                {{ form.errors.first_name }}
                            </p>
                        </div>
                        <div>
                            <label for="ksa-last-name">Last name</label>
                            <input
                                id="ksa-last-name"
                                v-model="form.last_name"
                                name="last_name"
                                autocomplete="family-name"
                                maxlength="60"
                                required
                                :aria-invalid="Boolean(form.errors.last_name)"
                                :aria-describedby="
                                    form.errors.last_name
                                        ? 'ksa-last-name-error'
                                        : undefined
                                "
                            />
                            <p
                                v-if="form.errors.last_name"
                                id="ksa-last-name-error"
                                class="ksa__field-error"
                                role="alert"
                            >
                                {{ form.errors.last_name }}
                            </p>
                        </div>
                    </div>

                    <label for="ksa-registration-number"
                        >Registration number</label
                    >
                    <input
                        id="ksa-registration-number"
                        v-model="form.registration_number"
                        name="registration_number"
                        autocomplete="username"
                        autocapitalize="characters"
                        placeholder="KS/KJ/26/0001"
                        maxlength="16"
                        required
                        :aria-invalid="Boolean(form.errors.registration_number)"
                        :aria-describedby="
                            form.errors.registration_number
                                ? 'ksa-registration-number-error'
                                : 'ksa-registration-number-help'
                        "
                    />
                    <p id="ksa-registration-number-help" class="ksa__help">
                        Use the permanent number issued by the school.
                    </p>
                    <p
                        v-if="form.errors.registration_number"
                        id="ksa-registration-number-error"
                        class="ksa__field-error"
                        role="alert"
                    >
                        {{ form.errors.registration_number }}
                    </p>

                    <label for="ksa-parent-registered-phone"
                        >Parent's registered phone number</label
                    >
                    <input
                        id="ksa-parent-registered-phone"
                        v-model="form.parent_registered_phone"
                        name="parent_registered_phone"
                        type="tel"
                        inputmode="numeric"
                        autocomplete="tel-national"
                        pattern="0[0-9]{10}"
                        minlength="11"
                        maxlength="11"
                        required
                        :aria-invalid="
                            Boolean(form.errors.parent_registered_phone)
                        "
                        :aria-describedby="
                            form.errors.parent_registered_phone
                                ? 'ksa-parent-registered-phone-error'
                                : 'ksa-parent-registered-phone-help'
                        "
                    />
                    <p id="ksa-parent-registered-phone-help" class="ksa__help">
                        Exactly 11 numerical digits in Nigerian local format.
                    </p>
                    <p
                        v-if="form.errors.parent_registered_phone"
                        id="ksa-parent-registered-phone-error"
                        class="ksa__field-error"
                        role="alert"
                    >
                        {{ form.errors.parent_registered_phone }}
                    </p>

                    <label for="ksa-email">Verified student email</label>
                    <input
                        id="ksa-email"
                        v-model="form.email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        maxlength="254"
                        required
                        :aria-invalid="Boolean(form.errors.email)"
                        :aria-describedby="
                            form.errors.email
                                ? 'ksa-email-error'
                                : 'ksa-email-help'
                        "
                    />
                    <p id="ksa-email-help" class="ksa__help">
                        Enter the full address represented by
                        {{ student.maskedEmail }}.
                    </p>
                    <p
                        v-if="form.errors.email"
                        id="ksa-email-error"
                        class="ksa__field-error"
                        role="alert"
                    >
                        {{ form.errors.email }}
                    </p>

                    <label for="ksa-password">Create a password</label>
                    <div class="ksa__password">
                        <input
                            id="ksa-password"
                            v-model="form.password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            autocomplete="new-password"
                            minlength="12"
                            required
                            :aria-invalid="Boolean(form.errors.password)"
                        />
                        <button
                            type="button"
                            :aria-label="
                                showPassword ? 'Hide password' : 'Show password'
                            "
                            :aria-pressed="showPassword"
                            @click="showPassword = !showPassword"
                        >
                            {{ showPassword ? 'HIDE' : 'SHOW' }}
                        </button>
                    </div>
                    <p class="ksa__help">
                        Use at least 12 characters. Password managers and paste
                        are supported.
                    </p>
                    <p
                        v-if="form.errors.password"
                        class="ksa__field-error"
                        role="alert"
                    >
                        {{ form.errors.password }}
                    </p>

                    <label for="ksa-password-confirmation"
                        >Confirm password</label
                    >
                    <input
                        id="ksa-password-confirmation"
                        v-model="form.password_confirmation"
                        name="password_confirmation"
                        :type="showPassword ? 'text' : 'password'"
                        autocomplete="new-password"
                        minlength="12"
                        required
                        :aria-invalid="
                            Boolean(form.errors.password_confirmation)
                        "
                    />
                    <p
                        v-if="form.errors.password_confirmation"
                        class="ksa__field-error"
                        role="alert"
                    >
                        {{ form.errors.password_confirmation }}
                    </p>

                    <button
                        class="ksa__submit"
                        type="submit"
                        :disabled="form.processing"
                    >
                        {{
                            form.processing
                                ? 'Activating securely…'
                                : 'Activate student account'
                        }}
                        <span aria-hidden="true">↗</span>
                    </button>
                </form>
            </section>
        </div>

        <section v-else class="ksa__state" aria-labelledby="ksa-state-title">
            <p class="ksa__eyebrow">
                <i aria-hidden="true"></i> {{ stateCopy.eyebrow }}
            </p>
            <h1 id="ksa-state-title">{{ stateCopy.title }}</h1>
            <p>{{ stateCopy.body }}</p>
            <div class="ksa__state-actions">
                <Link href="/login" class="ksa__submit"
                    >Sign in <span aria-hidden="true">↗</span></Link
                >
                <Link href="/" class="ksa__quiet"
                    >Return to school website</Link
                >
            </div>
        </section>

        <footer class="ksa__footer">
            <span>KEYSTONE BRITISH SCHOOLS</span>
            <span>Nurturing Excellent Children for Society &amp; Heaven.</span>
        </footer>
    </main>
</template>
