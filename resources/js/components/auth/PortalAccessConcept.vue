<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

type Audience = 'student' | 'parent' | 'staff' | 'alumni';
type LoginDetails = { email: string; password: string; remember: boolean };

const props = withDefaults(
    defineProps<{
        submitting?: boolean;
        errors?: { email?: string; password?: string; general?: string };
        demo?: boolean;
    }>(),
    { submitting: false, demo: true },
);

const emit = defineEmits<{
    submit: [details: LoginDetails];
    recoverPassword: [];
}>();

const email = ref('');
const password = ref('');
const remember = ref(false);
const passwordVisible = ref(false);
const helpAudience = ref<Audience>('student');
const feedback = ref('');

const audienceHelp: Record<Audience, string> = {
    student:
        'Student access is issued through a separate school-authorized process. It cannot be created here.',
    parent: 'Parent access requires a separately verified guardian relationship. It cannot be created here.',
    staff: 'Teachers and administrators receive authorized invitations. Staff accounts cannot be self-created.',
    alumni: 'Alumni access requires a separately verified connection with Keystone. It cannot be created here.',
};
const helpText = computed(() => audienceHelp[helpAudience.value]);
const audienceChoices: { key: Audience; label: string }[] = [
    { key: 'student', label: 'Student' },
    { key: 'parent', label: 'Parent' },
    { key: 'staff', label: 'Staff' },
    { key: 'alumni', label: 'Alumni' },
];

function clearPassword() {
    password.value = '';
}
defineExpose({ clearPassword });

function requestRecovery() {
    if (props.demo) {
        feedback.value =
            'This preview has no backend. Password recovery will use the existing Laravel recovery flow when integrated.';
        return;
    }
    emit('recoverPassword');
}
function submit() {
    feedback.value = '';
    if (!email.value.trim() || !password.value.trim()) {
        feedback.value =
            'Enter your email address or student registration number and password to continue.';
        return;
    }
    const username = email.value.trim();
    const isEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(username);
    const isRegistrationNumber = /^KS\/K[JS]\/\d{2}\/\d{4}$/i.test(username);
    if (!isEmail && !isRegistrationNumber) {
        feedback.value =
            'Enter a valid email address or registration number such as KS/KJ/26/0001.';
        return;
    }
    if (props.demo) {
        feedback.value =
            'UI preview only. Your credentials were not transmitted. Authentication requires the approved Laravel integration.';
        return;
    }
    emit('submit', {
        email: email.value.trim(),
        password: password.value,
        remember: remember.value,
    });
}
</script>

<template>
    <main class="kpa" id="keystone-access">
        <header class="kpa__header">
            <Link
                href="/"
                class="kpa__brand"
                aria-label="Keystone British Schools home"
            >
                <img
                    src="/media/branding/keystone-crest.png"
                    alt=""
                    width="53"
                    height="57"
                />
                <span class="kpa__brand-type"
                    ><strong>Keystone</strong><span>BRITISH SCHOOLS</span></span
                >
            </Link>
            <Link href="/" class="kpa__back"
                >Back to school site <span aria-hidden="true">↗</span></Link
            >
        </header>

        <div class="kpa__body">
            <section
                class="kpa__editorial"
                aria-labelledby="kpa-editorial-title"
            >
                <div class="kpa__overline">
                    <i aria-hidden="true" /> THE KEYSTONE EXPERIENCE / 01
                </div>
                <h1 id="kpa-editorial-title">
                    One school.<br />Every <em>possibility.</em>
                </h1>
                <p class="kpa__lede">
                    A thoughtful doorway into your Keystone experience—whether
                    you're here to learn, support, teach, or reconnect.
                </p>
                <div class="kpa__rule">ONE IDENTITY. THE RIGHT WORKSPACE.</div>
                <div class="kpa__editorial-foot">
                    <span
                        >Nurturing Excellent Children<br />for Society &amp;
                        Heaven.</span
                    >
                    <span class="kpa__index" aria-hidden="true"
                        >01<span style="color: #e7a176">.</span></span
                    >
                </div>
            </section>

            <section class="kpa__scene" aria-labelledby="kpa-login-title">
                <div class="kpa__glow" aria-hidden="true" />
                <div class="kpa__panel">
                    <div class="kpa__panel-top">
                        <span>SECURE ACCESS / KEYSTONE</span
                        ><b aria-hidden="true">✳</b>
                    </div>
                    <h2 id="kpa-login-title">Welcome back.</h2>
                    <p class="kpa__panel-sub">
                        Sign in with your existing Keystone account to continue.
                    </p>
                    <div class="kpa__passkey">
                        <slot name="passkey" />
                    </div>
                    <form class="kpa__form" novalidate @submit.prevent="submit">
                        <div class="kpa__field">
                            <label for="keystone-email"
                                >Email or student registration number</label
                            >
                            <div class="kpa__inputwrap">
                                <input
                                    id="keystone-email"
                                    v-model="email"
                                    type="text"
                                    autocomplete="username"
                                    required
                                    placeholder="you@example.com or KS/KJ/26/0001"
                                    :aria-invalid="Boolean(errors?.email)"
                                />
                            </div>
                            <p
                                v-if="errors?.email"
                                class="kpa__status"
                                role="alert"
                            >
                                {{ errors.email }}
                            </p>
                        </div>
                        <div class="kpa__field">
                            <label for="keystone-password">Password</label>
                            <div class="kpa__inputwrap">
                                <input
                                    id="keystone-password"
                                    v-model="password"
                                    :type="
                                        passwordVisible ? 'text' : 'password'
                                    "
                                    autocomplete="current-password"
                                    required
                                    placeholder="Enter your password"
                                    :aria-invalid="Boolean(errors?.password)"
                                />
                                <button
                                    type="button"
                                    :aria-pressed="passwordVisible"
                                    :aria-label="
                                        passwordVisible
                                            ? 'Hide password'
                                            : 'Show password'
                                    "
                                    @click="passwordVisible = !passwordVisible"
                                >
                                    {{ passwordVisible ? 'HIDE' : 'SHOW' }}
                                </button>
                            </div>
                            <p
                                v-if="errors?.password"
                                class="kpa__status"
                                role="alert"
                            >
                                {{ errors.password }}
                            </p>
                        </div>
                        <div class="kpa__form-meta">
                            <label class="kpa__remember"
                                ><input v-model="remember" type="checkbox" />
                                Keep me signed in</label
                            >
                            <button
                                class="kpa__recovery"
                                type="button"
                                @click="requestRecovery"
                            >
                                Forgot password?
                            </button>
                        </div>
                        <button
                            class="kpa__submit"
                            type="submit"
                            :disabled="submitting"
                        >
                            <span>{{
                                submitting
                                    ? 'Signing in…'
                                    : 'Access your Keystone space'
                            }}</span
                            ><span aria-hidden="true">↗</span>
                        </button>
                    </form>
                    <p
                        v-if="feedback || errors?.general"
                        class="kpa__status"
                        role="status"
                        aria-live="polite"
                    >
                        {{ errors?.general || feedback }}
                    </p>
                    <p class="kpa__admissions-entry">
                        New to Keystone admissions?
                        <Link href="/register"
                            >Create an applicant account ↗</Link
                        >
                    </p>
                    <div class="kpa__helper">
                        <span class="kpa__helper-title"
                            >NEED HELP GETTING ACCESS?</span
                        >
                        <div
                            class="kpa__roles"
                            role="group"
                            aria-label="Account access guidance"
                        >
                            <button
                                v-for="choice in audienceChoices"
                                :key="choice.key"
                                type="button"
                                :aria-pressed="helpAudience === choice.key"
                                @click="helpAudience = choice.key"
                            >
                                {{ choice.label }}
                            </button>
                        </div>
                        <p class="kpa__helper-copy" aria-live="polite">
                            {{ helpText }}
                        </p>
                    </div>
                </div>
            </section>
        </div>
        <footer class="kpa__footer">
            <span
                >© {{ new Date().getFullYear() }} Keystone British Schools</span
            ><span v-if="demo"
                >Design candidate · Authentication not connected</span
            ><span v-else>Secure account access</span>
        </footer>
    </main>
</template>

<style src="../../../css/keystone-portal-access.css"></style>
