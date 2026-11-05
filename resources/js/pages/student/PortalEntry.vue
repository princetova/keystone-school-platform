<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import '../../../css/keystone-student-portal.css';

defineOptions({ layout: [] });

defineProps<{
    student: {
        first_name: string;
        last_name: string;
        registration_number: string;
        admission_section: 'junior' | 'senior';
        admission_year: number;
    };
    status: string | null;
}>();
</script>

<template>
    <Head title="Student portal entry | Keystone British Schools" />
    <main class="kse">
        <div class="kse__aura" aria-hidden="true"></div>
        <header class="kse__header">
            <Link
                href="/"
                class="kse__brand"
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
                    ><small>STUDENT PORTAL</small></span
                >
            </Link>
            <nav aria-label="Student account actions">
                <Link href="/" class="kse__school"
                    >School website <span aria-hidden="true">↗</span></Link
                >
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="kse__logout"
                    >Sign out</Link
                >
            </nav>
        </header>

        <section class="kse__hero" aria-labelledby="kse-title">
            <p class="kse__eyebrow">
                <i aria-hidden="true"></i> AUTHORIZED STUDENT WORKSPACE
            </p>
            <h1 id="kse-title">
                Welcome, <em>{{ student.first_name }}.</em>
            </h1>
            <p class="kse__lead">
                Your student identity is active and this private workspace is
                connected to school record
                <strong>{{ student.registration_number }}</strong
                >.
            </p>
            <p v-if="status" class="kse__success" role="status">{{ status }}</p>
        </section>

        <section class="kse__boundary" aria-labelledby="kse-boundary-title">
            <div class="kse__number">01</div>
            <div>
                <p class="kse__eyebrow">PHASE 03A / FOUNDATION</p>
                <h2 id="kse-boundary-title">Account access is ready.</h2>
                <p>
                    This page verifies student authentication, routing and
                    record-level authorization only. Your authorized identity is
                    {{ student.first_name }} {{ student.last_name }}, admitted
                    to the {{ student.admission_section }} section in
                    {{ student.admission_year }}. Academic subjects, results,
                    assignments, examinations and the complete dashboard have
                    not been introduced.
                </p>
            </div>
            <span class="kse__state">ACCOUNT ACTIVE</span>
        </section>

        <aside class="kse__notice" aria-label="Student portal status">
            <strong>What happens next?</strong>
            <p>
                Additional Student Portal areas will appear only after their
                data, permissions and interfaces are separately approved.
            </p>
        </aside>

        <footer class="kse__footer">
            <span>KEYSTONE BRITISH SCHOOLS</span
            ><span>Nurturing Excellent Children for Society &amp; Heaven.</span>
        </footer>
    </main>
</template>
