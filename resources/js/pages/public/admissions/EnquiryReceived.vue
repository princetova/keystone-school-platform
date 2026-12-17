<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    admissionsEmail,
    admissionsLines,
    admissionsWhatsApp,
} from '@/lib/admissionsContacts';
import '../../../../css/keystone-enquiries.css';
defineProps<{ reference: string }>();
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
                        Keep your reference when contacting the admissions team.
                        We can respond using the details you provided.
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
                    <div class="ke-enquiry__actions">
                        <Link href="/admissions" class="ke-enquiry__button"
                            >Return to Admissions</Link
                        ><Link href="/">Discover Keystone</Link>
                    </div>
                </section>
                <aside class="ke-enquiry__aside">
                    <h2>Continue the conversation.</h2>
                    <p>
                        Your WhatsApp message will include your reference. You
                        can review it before sending.
                    </p>
                    <a
                        v-for="line in admissionsLines"
                        :key="line.number"
                        :href="admissionsWhatsApp(line.number, reference)"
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
                </aside>
            </div>
        </div>
    </article>
</template>
