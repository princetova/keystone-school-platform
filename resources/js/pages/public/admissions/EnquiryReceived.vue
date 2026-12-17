<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import { claimAdmissionWhatsAppHandoff } from '@/lib/admissionEnquiryHandoff';
import { admissionsEmail } from '@/lib/admissionsContacts';
import '../../../../css/keystone-enquiries.css';
const props = defineProps<{
    reference: string;
    whatsapp: {
        message: string;
        primary_href: string;
        secondary_href: string;
        auto_open: boolean;
    };
}>();
const opening = ref(false);
const copyNotice = ref('');
onMounted(() => {
    try {
        if (
            claimAdmissionWhatsAppHandoff(
                props.reference,
                props.whatsapp.auto_open,
                window.sessionStorage,
            )
        ) {
            opening.value = true;
            window.location.assign(props.whatsapp.primary_href);
        }
    } catch {
        opening.value = false;
    }
});
async function copyMessage() {
    try {
        await navigator.clipboard.writeText(props.whatsapp.message);
        copyNotice.value = 'Your full enquiry has been copied.';
    } catch {
        copyNotice.value =
            'Select and copy the message below if copying is unavailable on this device.';
    }
}
</script>
<template>
    <Head title="Enquiry Received" />
    <article class="ke-enquiry">
        <div class="ke-enquiry__wrap">
            <p class="ke-enquiry__eyebrow">Keystone / Admissions</p>
            <h1>Your enquiry is received.</h1>
            <div class="ke-enquiry__grid">
                <section aria-labelledby="receipt-title">
                    <h2 id="receipt-title">Thank you for getting in touch.</h2>
                    <p>
                        Your enquiry is saved for the admissions team. Keep your
                        reference when contacting us.
                    </p>
                    <p class="ke-enquiry__hint">Your enquiry reference</p>
                    <strong
                        class="ke-enquiry__reference"
                        data-testid="enquiry-reference"
                        >{{ reference }}</strong
                    >
                    <p>
                        This records an admission enquiry. The admissions team
                        will advise you about the next steps and the school’s
                        current application process.
                    </p>
                    <p>
                        Your enquiry stays saved even if you close WhatsApp or
                        do not send the message.
                    </p>
                    <div class="ke-enquiry__actions">
                        <Link href="/admissions" class="ke-enquiry__button"
                            >Return to Admissions</Link
                        ><Link href="/">Discover Keystone</Link>
                    </div>
                </section>
                <aside class="ke-enquiry__aside">
                    <h2>Send your WhatsApp message.</h2>
                    <p role="status" aria-live="polite">
                        {{
                            opening
                                ? 'Opening WhatsApp with your full enquiry ready…'
                                : 'Your full enquiry is ready to share on WhatsApp.'
                        }}
                    </p>
                    <p>
                        <strong>Press Send inside WhatsApp</strong> to share it
                        with admissions. Opening a chat does not send the
                        message.
                    </p>
                    <a :href="whatsapp.primary_href" class="ke-enquiry__button"
                        >Open WhatsApp Line 1 · 08032200728</a
                    >
                    <a
                        :href="whatsapp.secondary_href"
                        class="ke-enquiry__button ke-enquiry__button--light"
                        >Send to WhatsApp Line 2 · 07072055517</a
                    >
                    <p class="ke-enquiry__hint">
                        To reach both school lines, send to each conversation
                        separately.
                    </p>
                    <details>
                        <summary>Review or copy your full message</summary>
                        <label for="whatsapp-enquiry-draft"
                            >Your full WhatsApp message</label
                        >
                        <textarea
                            id="whatsapp-enquiry-draft"
                            :value="whatsapp.message"
                            readonly
                            rows="10"
                        />
                        <button
                            type="button"
                            class="ke-enquiry__button ke-enquiry__button--light"
                            @click="copyMessage"
                        >
                            Copy full enquiry
                        </button>
                        <p role="status" aria-live="polite">{{ copyNotice }}</p>
                    </details>
                    <p>
                        <a :href="`mailto:${admissionsEmail}`">{{
                            admissionsEmail
                        }}</a>
                    </p>
                </aside>
            </div>
        </div>
    </article>
</template>
