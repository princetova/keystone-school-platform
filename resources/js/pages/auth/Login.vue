<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
import PortalAccessConcept from '@/components/auth/PortalAccessConcept.vue';

/**
 * Real Inertia / Fortify login using the existing POST /login endpoint.
 * We deliberately do not assign a role, select a portal, or create accounts.
 * The school role-based destination remains a separate architectural decision.
 */
defineOptions({ layout: [] });

defineProps<{
    status?: string;
    canResetPassword?: boolean;
}>();

type LoginDetails = { email: string; password: string; remember: boolean };
type PortalAccessInstance = { clearPassword: () => void };
const portal = ref<PortalAccessInstance | null>(null);
const form = useForm({ email: '', password: '', remember: false });

function submitLogin(details: LoginDetails) {
    if (form.processing) return;
    form.clearErrors();
    form.email = details.email;
    form.password = details.password;
    form.remember = details.remember;
    form.post('/login', {
        preserveScroll: true,
        onFinish: () => {
            form.reset('password');
            portal.value?.clearPassword();
        },
    });
}

function recoverPassword() {
    router.visit('/forgot-password');
}
</script>

<template>
    <Head title="Secure portal sign in" />
    <p v-if="status" class="keystone-login-status" role="status">
        {{ status }}
    </p>
    <PortalAccessConcept
        ref="portal"
        :demo="false"
        :submitting="form.processing"
        :errors="{ email: form.errors.email, password: form.errors.password }"
        @submit="submitLogin"
        @recover-password="recoverPassword"
    >
        <template #passkey>
            <PasskeyVerify
                label="Sign in with a passkey"
                loading-label="Authenticating…"
                separator="Or continue with password"
            />
        </template>
    </PortalAccessConcept>
</template>

<style scoped>
.keystone-login-status {
    padding: 0.8rem 1.25rem;
    background: #eaf7ef;
    color: #174c2b;
    border-bottom: 1px solid #a6cdb2;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem;
}
</style>
