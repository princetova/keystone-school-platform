<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';
import {
    admissionsEmail,
    admissionsLines,
    admissionsWhatsApp,
} from '@/lib/admissionsContacts';
import '../../../../css/keystone-enquiries.css';

const props = defineProps<{ submission_token: string }>();
const form = useForm({
    parent_name: '',
    phone: '',
    email: '',
    intended_grade: '',
    boarding_preference: '',
    message: '',
    privacy_acknowledged: false,
    submission_token: props.submission_token,
    website: '',
});
const errorSummary = ref<HTMLElement | null>(null);
const fields = [
    {
        key: 'parent_name',
        label: 'Parent or guardian’s full name',
        autocomplete: 'name',
        type: 'text',
        max: 150,
    },
    {
        key: 'phone',
        label: 'Phone number',
        autocomplete: 'tel',
        type: 'tel',
        max: 32,
    },
    {
        key: 'email',
        label: 'Email address',
        autocomplete: 'email',
        type: 'email',
        max: 254,
    },
    {
        key: 'intended_grade',
        label: 'Intended grade or class',
        autocomplete: 'off',
        type: 'text',
        max: 80,
    },
] as const;
function submit() {
    if (form.processing) return;
    form.post('/admissions/enquiry', {
        preserveScroll: true,
        onError: () => nextTick(() => errorSummary.value?.focus()),
    });
}
</script>
<template>
    <Head title="Make an Admission Enquiry" />
    <article class="ke-enquiry">
        <div class="ke-enquiry__wrap">
            <p class="ke-enquiry__eyebrow">Keystone / Admissions</p>
            <h1>Let’s start a conversation.</h1>
            <p class="ke-enquiry__lead">
                Tell us a little about the place you are looking for. Our
                admissions team can guide you on the next steps.
            </p>
            <div class="ke-enquiry__grid">
                <form novalidate @submit.prevent="submit">
                    <section
                        v-if="Object.keys(form.errors).length"
                        ref="errorSummary"
                        class="ke-enquiry__summary"
                        role="alert"
                        tabindex="-1"
                        aria-labelledby="enquiry-errors-title"
                    >
                        <h2 id="enquiry-errors-title">
                            Please check your details.
                        </h2>
                        <ul>
                            <li v-for="(error, key) in form.errors" :key="key">
                                <span
                                    v-if="
                                        key === 'submission_token' ||
                                        key === 'website'
                                    "
                                    >{{ error }}
                                    <Link href="/admissions/enquiry"
                                        >Reload the form</Link
                                    ></span
                                ><a v-else :href="`#${key}`">{{ error }}</a>
                            </li>
                        </ul>
                    </section>
                    <div class="ke-enquiry__fields">
                        <div v-for="field in fields" :key="field.key">
                            <label :for="field.key"
                                >{{ field.label }}
                                <span aria-hidden="true">*</span></label
                            >
                            <input
                                :id="field.key"
                                v-model="form[field.key]"
                                :type="field.type"
                                :autocomplete="field.autocomplete"
                                :maxlength="field.max"
                                required
                                :aria-invalid="!!form.errors[field.key]"
                                :aria-describedby="
                                    form.errors[field.key]
                                        ? `${field.key}-error`
                                        : field.key === 'phone'
                                          ? 'phone-hint'
                                          : undefined
                                "
                            />
                            <p
                                v-if="field.key === 'phone'"
                                id="phone-hint"
                                class="ke-enquiry__hint"
                            >
                                11-digit Nigerian number, or an international
                                number starting with +.
                            </p>
                            <p
                                v-if="form.errors[field.key]"
                                :id="`${field.key}-error`"
                                class="ke-enquiry__error"
                            >
                                {{ form.errors[field.key] }}
                            </p>
                        </div>
                        <div class="ke-enquiry__field--full">
                            <label for="boarding_preference"
                                >Day or boarding preference
                                <span aria-hidden="true">*</span></label
                            >
                            <select
                                id="boarding_preference"
                                v-model="form.boarding_preference"
                                required
                                :aria-invalid="
                                    !!form.errors.boarding_preference
                                "
                                :aria-describedby="
                                    form.errors.boarding_preference
                                        ? 'boarding_preference-error'
                                        : undefined
                                "
                            >
                                <option value="" disabled>
                                    Select your preference
                                </option>
                                <option value="day">Day</option>
                                <option value="boarding">Boarding</option>
                                <option value="not_sure">Not sure yet</option>
                            </select>
                            <p
                                v-if="form.errors.boarding_preference"
                                id="boarding_preference-error"
                                class="ke-enquiry__error"
                            >
                                {{ form.errors.boarding_preference }}
                            </p>
                        </div>
                        <div class="ke-enquiry__field--full">
                            <label for="message"
                                >Your enquiry or message
                                <span aria-hidden="true">*</span></label
                            >
                            <textarea
                                id="message"
                                v-model="form.message"
                                maxlength="4000"
                                required
                                :aria-invalid="!!form.errors.message"
                                :aria-describedby="
                                    form.errors.message
                                        ? 'message-error'
                                        : 'message-hint'
                                "
                            />
                            <p id="message-hint" class="ke-enquiry__hint">
                                Please leave out sensitive medical,
                                identification or payment details. Maximum 4,000
                                characters.
                            </p>
                            <p
                                v-if="form.errors.message"
                                id="message-error"
                                class="ke-enquiry__error"
                            >
                                {{ form.errors.message }}
                            </p>
                        </div>
                    </div>
                    <div class="ke-enquiry__trap" aria-hidden="true">
                        <label for="website">Website</label
                        ><input
                            id="website"
                            v-model="form.website"
                            type="text"
                            tabindex="-1"
                            autocomplete="off"
                        />
                    </div>
                    <div class="ke-enquiry__privacy">
                        <p>
                            We use these details to respond to your admission
                            enquiry. They are stored securely and shared with
                            authorized admissions staff by email. After saving,
                            WhatsApp opens with your full enquiry ready for you
                            to review and press Send. You can send it separately
                            to either of the school’s two WhatsApp lines.
                            Submitting this form does not create an applicant
                            account or guarantee a school place.
                        </p>
                        <label
                            class="ke-enquiry__check"
                            for="privacy_acknowledged"
                            ><input
                                id="privacy_acknowledged"
                                v-model="form.privacy_acknowledged"
                                type="checkbox"
                                :aria-invalid="
                                    !!form.errors.privacy_acknowledged
                                "
                                aria-describedby="privacy_acknowledged-error"
                            /><span
                                >I have read the privacy notice and would like
                                the school to contact me about this
                                enquiry.</span
                            ></label
                        >
                        <p
                            v-if="form.errors.privacy_acknowledged"
                            id="privacy_acknowledged-error"
                            class="ke-enquiry__error"
                        >
                            {{ form.errors.privacy_acknowledged }}
                        </p>
                    </div>
                    <p id="whatsapp-next-step" class="ke-enquiry__hint">
                        After saving, we’ll open WhatsApp Line 1 (08032200728)
                        with your full enquiry. Press Send there. Line 2 is also
                        available on your saved confirmation page.
                    </p>
                    <div class="ke-enquiry__actions">
                        <button
                            class="ke-enquiry__button"
                            type="submit"
                            :disabled="form.processing"
                            aria-describedby="whatsapp-next-step"
                        >
                            {{
                                form.processing
                                    ? 'Receiving your enquiry…'
                                    : 'Send admission enquiry'
                            }}
                            <span aria-hidden="true">↗</span></button
                        ><Link href="/admissions">Return to Admissions</Link>
                    </div>
                </form>
                <aside
                    class="ke-enquiry__aside"
                    aria-labelledby="admissions-contact-title"
                >
                    <h2 id="admissions-contact-title">Prefer to talk?</h2>
                    <p>
                        Contact our admissions team directly on either school
                        WhatsApp line.
                    </p>
                    <a
                        v-for="line in admissionsLines"
                        :key="line.number"
                        :href="admissionsWhatsApp(line.number)"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="ke-enquiry__button ke-enquiry__button--light"
                        >{{ line.label }} · {{ line.display }}</a
                    >
                    <p>
                        <a :href="`mailto:${admissionsEmail}`">{{
                            admissionsEmail
                        }}</a>
                    </p>
                    <hr />
                    <h2>Apply online</h2>
                    <p>
                        Online applications are not yet available. You can make
                        an enquiry now, and the team will guide you on the
                        available admission process.
                    </p>
                </aside>
            </div>
        </div>
    </article>
</template>
