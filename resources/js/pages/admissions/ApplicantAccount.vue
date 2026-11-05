<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import '../../../css/keystone-applicant-account.css';

defineOptions({ layout: [] });

type InterestSummary = {
    status: 'draft' | 'submitted';
    programme_interest: string | null;
    updated_at: string | null;
    submitted_at: string | null;
};

const props = defineProps<{
    applicant: { name: string };
    interestSummary: InterestSummary | null;
    formalApplicationsEnabled: boolean;
}>();

const interestAction = computed(() => {
    if (props.interestSummary?.status === 'submitted')
        return 'View your submitted enquiry';
    if (props.interestSummary?.status === 'draft') return 'Continue your draft';
    return 'Start a preliminary enquiry';
});

const interestState = computed(() => {
    if (props.interestSummary?.status === 'submitted') return 'SUBMITTED';
    if (props.interestSummary?.status === 'draft') return 'DRAFT SAVED';
    return 'NOT STARTED';
});
</script>

<template>
    <Head title="Your admissions account | Keystone British Schools" />
    <main class="kaa">
        <div class="kaa__glow" aria-hidden="true"></div>
        <div class="kaa__shell">
            <header class="kaa__header">
                <Link
                    href="/"
                    class="kaa__identity"
                    aria-label="Keystone British Schools homepage"
                >
                    <img
                        src="/media/branding/keystone-crest.png"
                        width="43"
                        height="46"
                        alt=""
                    />
                    <span>KEYSTONE <small>BRITISH SCHOOLS</small></span>
                </Link>
                <nav class="kaa__nav" aria-label="Account actions">
                    <Link class="kaa__home" href="/"
                        >School website <span aria-hidden="true">↗</span></Link
                    >
                    <Link
                        class="kaa__logout"
                        href="/logout"
                        method="post"
                        as="button"
                        >Sign out</Link
                    >
                </nav>
            </header>

            <section class="kaa__intro" aria-labelledby="kaa-title">
                <p class="kaa__eyebrow">
                    <span class="kaa__dot" aria-hidden="true"></span> ADMISSIONS
                    / YOUR ACCOUNT
                </p>
                <h1 id="kaa-title">
                    Welcome, <em>{{ applicant.name }}.</em>
                </h1>
                <p>
                    Your private starting point for getting to know Keystone
                    British Schools and preparing for our admissions process.
                </p>
            </section>

            <div class="kaa__grid">
                <section
                    class="kaa__card kaa__card--primary"
                    aria-labelledby="kaa-enquiry-title"
                >
                    <div class="kaa__card-top">
                        <span>01 / PRELIMINARY ENQUIRY</span
                        ><span
                            class="kaa__badge"
                            :data-status="
                                interestSummary?.status ?? 'not-started'
                            "
                            >{{ interestState }}</span
                        >
                    </div>
                    <h2 id="kaa-enquiry-title">Begin the conversation.</h2>
                    <p v-if="interestSummary?.status === 'submitted'">
                        Your enquiry has been recorded. You can view it, but it
                        cannot be edited after submission.
                    </p>
                    <p v-else-if="interestSummary?.status === 'draft'">
                        You have a saved enquiry draft. Continue editing when
                        you're ready.
                    </p>
                    <p v-else>
                        Tell us your area of interest and any questions. You can
                        save a draft before submitting it.
                    </p>
                    <p
                        v-if="interestSummary?.programme_interest"
                        class="kaa__programme"
                    >
                        Interest: {{ interestSummary.programme_interest }}
                    </p>
                    <Link class="kaa__action" href="/admissions/interest"
                        >{{ interestAction }}
                        <span aria-hidden="true">↗</span></Link
                    >
                </section>

                <section
                    class="kaa__card kaa__card--secondary"
                    aria-labelledby="kaa-form-title"
                >
                    <div class="kaa__card-top">
                        <span>02 / FORMAL ADMISSIONS</span
                        ><span class="kaa__muted">NOT YET OPEN</span>
                    </div>
                    <h2 id="kaa-form-title">An application comes next.</h2>
                    <p>
                        The official admissions application and required
                        documentation will become available when the school's
                        process is approved.
                    </p>
                    <p class="kaa__note">
                        Your account and any preliminary enquiry do
                        <strong>not</strong> mean that a child has applied, been
                        accepted, or enrolled.
                    </p>
                    <span class="kaa__disabled" aria-disabled="true"
                        >Formal application unavailable</span
                    >
                </section>
            </div>
            <footer class="kaa__footer">
                <span>KEYSTONE BRITISH SCHOOLS</span
                ><span
                    >Nurturing Excellent Children for Society &amp;
                    Heaven.</span
                >
            </footer>
        </div>
    </main>
</template>
