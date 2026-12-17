<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
import '../../../../css/keystone-enquiries.css';
defineProps<{ status?: string; canResetPassword?: boolean }>();
const form = useForm({ email: '', password: '', remember: false });
function submit() {
    form.post('/login', { onFinish: () => form.reset('password') });
}
</script>
<template>
    <Head title="Admissions Staff Sign In" />
    <article class="ke-enquiry">
        <div class="ke-enquiry__wrap">
            <p class="ke-enquiry__eyebrow">Protected admissions register</p>
            <h1>Admissions staff sign in.</h1>
            <p class="ke-enquiry__lead">
                Access is limited to school-authorized admissions staff.
                Applicant, student, parent and teacher portals are not yet
                released.
            </p>
            <div class="ke-enquiry__login">
                <p v-if="status" class="ke-enquiry__notice" role="status">
                    {{ status }}
                </p>
                <form @submit.prevent="submit">
                    <div class="ke-enquiry__fields">
                        <div>
                            <label for="staff-email">Staff email</label
                            ><input
                                id="staff-email"
                                v-model="form.email"
                                type="email"
                                autocomplete="username"
                                required
                                :aria-invalid="!!form.errors.email"
                                aria-describedby="staff-email-error"
                            />
                            <p
                                v-if="form.errors.email"
                                id="staff-email-error"
                                class="ke-enquiry__error"
                                role="alert"
                            >
                                {{ form.errors.email }}
                            </p>
                        </div>
                        <div>
                            <label for="staff-password">Password</label
                            ><input
                                id="staff-password"
                                v-model="form.password"
                                type="password"
                                autocomplete="current-password"
                                required
                                :aria-invalid="!!form.errors.password"
                            />
                            <p
                                v-if="form.errors.password"
                                class="ke-enquiry__error"
                            >
                                {{ form.errors.password }}
                            </p>
                        </div>
                    </div>
                    <div class="ke-enquiry__actions">
                        <button
                            type="submit"
                            class="ke-enquiry__button"
                            :disabled="form.processing"
                        >
                            {{
                                form.processing ? 'Signing in…' : 'Sign in'
                            }}</button
                        ><Link v-if="canResetPassword" href="/forgot-password"
                            >Set or recover your password</Link
                        >
                    </div>
                </form>
                <div style="margin-top: 28px"><PasskeyVerify /></div>
                <p>
                    For an admission enquiry,
                    <Link href="/admissions/enquiry"
                        >contact the admissions team here</Link
                    >.
                </p>
            </div>
        </div>
    </article>
</template>
