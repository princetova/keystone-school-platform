<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import '../../../css/keystone-admissions-interest.css';

defineOptions({ layout: [] });

interface Interest {
    programme_interest: string | null;
    message: string | null;
    status: 'draft' | 'submitted';
    updated_at: string | null;
    submitted_at: string | null;
}

const props = defineProps<{
    applicant: { name: string; email: string };
    interest: Interest | null;
}>();

const page = usePage();
const statusError = computed(
    () => (page.props.errors as Record<string, string> | undefined)?.status,
);

const form = useForm({
    programme_interest: props.interest?.programme_interest ?? '',
    message: props.interest?.message ?? '',
});

const submitted = computed(() => props.interest?.status === 'submitted');
const isDraft = computed(() => !submitted.value);
const statusLabel = computed(() =>
    submitted.value
        ? 'Interest recorded'
        : props.interest
          ? 'Draft saved'
          : 'Not started',
);

const saveDraft = () => {
    if (form.processing || submitted.value) return;
    form.post('/admissions/interest/draft', {
        preserveScroll: true,
    });
};

const submit = () => {
    if (form.processing || submitted.value) return;
    if (
        !window.confirm(
            'Submit your preliminary admissions interest? You will not be able to edit it afterward.',
        )
    ) {
        return;
    }
    form.post('/admissions/interest/submit', { preserveScroll: true });
};
</script>

<template>
    <Head title="Admissions Interest | Keystone British Schools" />

    <main class="ksp-interest">
        <div class="ksp-interest__aurora" aria-hidden="true"></div>
        <div class="ksp-interest__shell">
            <header class="ksp-interest__top">
                <div class="ksp-interest__brand">
                    <img
                        src="/media/branding/keystone-crest.png"
                        width="45"
                        height="48"
                        alt="Keystone British Schools crest"
                    />
                    <span>KEYSTONE <small>BRITISH SCHOOLS</small></span>
                </div>
                <nav class="ksp-interest__nav" aria-label="Account actions">
                    <Link href="/admissions/account" class="ksp-interest__back"
                        >← Applicant workspace</Link
                    >
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="ksp-interest__logout"
                        >Sign out</Link
                    >
                </nav>
            </header>

            <section
                class="ksp-interest__intro"
                aria-labelledby="interest-heading"
            >
                <div>
                    <p class="ksp-interest__eyebrow">
                        ADMISSIONS · PRELIMINARY ENQUIRY
                    </p>
                    <h1 id="interest-heading">
                        Every journey<br /><em>begins with a question.</em>
                    </h1>
                    <p class="ksp-interest__summary">
                        Tell Keystone what area of study you are interested in.
                        Save your draft or send a preliminary enquiry. This is
                        <strong>not</strong> the full school admission
                        application.
                    </p>
                </div>
                <div class="ksp-interest__mark" aria-hidden="true">
                    <span>01</span><i></i><span>02</span>
                </div>
            </section>

            <div class="ksp-interest__columns">
                <section
                    class="ksp-interest__panel"
                    aria-labelledby="enquiry-form-heading"
                >
                    <div class="ksp-interest__panel-top">
                        <div>
                            <p class="ksp-interest__eyebrow">
                                YOUR ENQUIRY / 01
                            </p>
                            <h2 id="enquiry-form-heading">
                                Admission interest
                            </h2>
                        </div>
                        <span
                            class="ksp-interest__status"
                            :data-submitted="submitted"
                            >{{ statusLabel }}</span
                        >
                    </div>

                    <div
                        v-if="submitted"
                        class="ksp-interest__notice"
                        role="status"
                    >
                        <strong
                            >Your preliminary interest has been
                            recorded.</strong
                        >
                        <p>
                            This request is now read-only. School review and
                            formal application processing have not been enabled
                            yet.
                        </p>
                    </div>
                    <div
                        v-if="statusError"
                        role="alert"
                        class="ksp-interest__error"
                    >
                        {{ statusError }}
                    </div>

                    <form
                        class="ksp-interest__form"
                        novalidate
                        @submit.prevent="saveDraft"
                    >
                        <label for="interest-programme"
                            >Programme or level of interest
                            <span v-if="isDraft"
                                >REQUIRED TO SUBMIT</span
                            ></label
                        >
                        <input
                            id="interest-programme"
                            v-model="form.programme_interest"
                            name="programme_interest"
                            type="text"
                            maxlength="120"
                            autocomplete="off"
                            :disabled="submitted || form.processing"
                            :aria-invalid="
                                Boolean(form.errors.programme_interest)
                            "
                            :aria-describedby="
                                form.errors.programme_interest
                                    ? 'programme-error'
                                    : 'programme-help'
                            "
                            placeholder="e.g. Secondary education"
                        />
                        <p id="programme-help" class="ksp-interest__help">
                            Use your own words; official programmes will be
                            published separately.
                        </p>
                        <p
                            v-if="form.errors.programme_interest"
                            id="programme-error"
                            class="ksp-interest__error"
                            role="alert"
                        >
                            {{ form.errors.programme_interest }}
                        </p>

                        <label for="interest-message"
                            >Your question or message
                            <span class="ksp-interest__optional"
                                >OPTIONAL</span
                            ></label
                        >
                        <textarea
                            id="interest-message"
                            v-model="form.message"
                            name="message"
                            maxlength="1500"
                            rows="5"
                            :disabled="submitted || form.processing"
                            :aria-invalid="Boolean(form.errors.message)"
                            :aria-describedby="
                                form.errors.message
                                    ? 'message-error'
                                    : 'message-help'
                            "
                            placeholder="What would you like to know about applying?"
                        />
                        <div class="ksp-interest__counter">
                            <span id="message-help"
                                >Do not enter children's names, medical details
                                or documents.</span
                            ><span>{{ form.message.length }} / 1500</span>
                        </div>
                        <p
                            v-if="form.errors.message"
                            id="message-error"
                            class="ksp-interest__error"
                            role="alert"
                        >
                            {{ form.errors.message }}
                        </p>

                        <div v-if="isDraft" class="ksp-interest__actions">
                            <button
                                type="submit"
                                class="ksp-interest__button ksp-interest__button--quiet"
                                :disabled="form.processing"
                            >
                                {{
                                    form.processing ? 'Working…' : 'Save draft'
                                }}
                            </button>
                            <button
                                type="button"
                                class="ksp-interest__button ksp-interest__button--primary"
                                :disabled="
                                    form.processing ||
                                    !form.programme_interest.trim()
                                "
                                @click="submit"
                            >
                                Submit interest
                                <span aria-hidden="true">↗</span>
                            </button>
                        </div>
                        <p v-else class="ksp-interest__read-only">
                            Submitted on
                            {{
                                interest?.submitted_at
                                    ? new Date(
                                          interest.submitted_at,
                                      ).toLocaleDateString()
                                    : '—'
                            }}
                        </p>
                    </form>
                </section>

                <aside
                    class="ksp-interest__aside"
                    aria-label="Enquiry information"
                >
                    <div class="ksp-interest__glass">
                        <p class="ksp-interest__eyebrow">YOUR ACCOUNT</p>
                        <p class="ksp-interest__name">{{ applicant.name }}</p>
                        <p class="ksp-interest__email">{{ applicant.email }}</p>
                        <span class="ksp-interest__line"></span>
                        <p class="ksp-interest__eyebrow">WHAT HAPPENS NEXT?</p>
                        <ol class="ksp-interest__steps">
                            <li>
                                <span>01</span>
                                <p>
                                    <strong>Express interest</strong
                                    ><small
                                        >Save and submit this preliminary
                                        request.</small
                                    >
                                </p>
                            </li>
                            <li>
                                <span>02</span>
                                <p>
                                    <strong>Official application</strong
                                    ><small
                                        >Available after school requirements are
                                        configured.</small
                                    >
                                </p>
                            </li>
                            <li>
                                <span>03</span>
                                <p>
                                    <strong>School review</strong
                                    ><small
                                        >Decisions and review workflows will
                                        follow later.</small
                                    >
                                </p>
                            </li>
                        </ol>
                    </div>
                    <p class="ksp-interest__privacy">
                        Your responses are linked to your verified applicant
                        account. This form does not enroll a student, promise
                        admission or send an email notification.
                    </p>
                </aside>
            </div>
            <footer class="ksp-interest__footer">
                <span>KEYSTONE BRITISH SCHOOLS</span
                ><span
                    >Nurturing Excellent Children for Society &amp;
                    Heaven.</span
                >
            </footer>
        </div>
    </main>
</template>
