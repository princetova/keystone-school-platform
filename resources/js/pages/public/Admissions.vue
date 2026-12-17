<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { admissionsEmail, admissionsWhatsApp } from '@/lib/admissionsContacts';
import { mountReference } from './reference/admissions';
const pageRoot = ref<HTMLElement | null>(null);
let dispose: (() => void) | undefined;
onMounted(() => {
    if (pageRoot.value) dispose = mountReference(pageRoot.value);
});
onBeforeUnmount(() => dispose?.());
</script>
<template>
    <Head title="Admissions" />
    <article ref="pageRoot" class="ad-page kref-admissions">
        <section class="ad-hero" aria-labelledby="ad-title">
            <div class="ad-hero__left">
                <div class="ad-eyebrow ad-hero__eyebrow">
                    KEYSTONE / ADMISSIONS
                </div>
                <h1 class="ad-serif" id="ad-title">
                    <span>It starts</span><span>with a <em>hello.</em></span>
                </h1>
                <p class="ad-hero__lead">
                    An education can change a child's future. The first step is
                    simply getting to know one another. Come discover a school
                    where learning, character and belonging grow together.
                </p>
                <div class="ad-hero__actions">
                    <a class="ad-btn ad-btn--blue" href="/admissions/enquiry"
                        >Make an Admission Enquiry
                        <span aria-hidden="true">↗</span></a
                    ><a
                        class="ad-btn ad-btn--light"
                        :href="admissionsWhatsApp('2348032200728')"
                        target="_blank"
                        rel="noopener noreferrer"
                        >Contact Admissions via WhatsApp
                        <span aria-hidden="true">↗</span></a
                    >
                </div>
                <p class="ad-hero__login">
                    Apply Online — not yet available. Start with an admission
                    enquiry.
                </p>
            </div>
            <div
                class="ad-hero__right ad-hero__right--building"
                aria-label="Keystone British Schools campus building"
            >
                <figure
                    class="ad-hero__campus"
                    aria-label="Keystone British Schools' multi-storey school building"
                >
                    <picture>
                        <source
                            media="(max-width: 650px)"
                            srcset="
                                /media/phase01w/keystone-admissions-building-mobile.webp
                            "
                            type="image/webp"
                        />
                        <img
                            src="/media/phase01w/keystone-admissions-building.webp"
                            width="1152"
                            height="2048"
                            alt="Keystone British Schools campus building, with its distinctive balconies, arches and tall grey façade"
                            fetchpriority="high"
                            decoding="async"
                        />
                    </picture>
                </figure>
                <div class="ad-hero__seal" aria-hidden="true">
                    A WARMER<br />WELCOME
                </div>
                <div class="ad-hero__index" aria-hidden="true">
                    WELCOME / KEYSTONE
                </div>
                <div class="ad-hero__caption">A PLACE TO BEGIN.</div>
            </div>
        </section>
        <div class="ad-strip" aria-hidden="true">
            <div class="ad-strip__track">
                <span>DISCOVER</span><span>✳</span><span>CONNECT</span
                ><span>✳</span><span>APPLY</span><span>✳</span><span>GROW</span
                ><span>✳</span><span>BELONG</span><span>✳</span
                ><span>DISCOVER</span><span>✳</span><span>CONNECT</span
                ><span>✳</span><span>APPLY</span><span>✳</span><span>GROW</span
                ><span>✳</span><span>BELONG</span><span>✳</span>
            </div>
        </div>
        <section
            class="ad-section ad-container ad-intro"
            id="the-journey"
            aria-labelledby="ad-journey-title"
        >
            <div class="ad-reveal">
                <p class="ad-eyebrow" style="margin-bottom: 28px">
                    01 / YOUR JOURNEY
                </p>
                <h2 class="ad-heading" id="ad-journey-title">
                    A clear path.<br /><em>A bright start.</em>
                </h2>
                <p class="ad-intro__copy">
                    Admissions should feel like the beginning of a relationship,
                    not a maze. Start by exploring Keystone, then send an
                    admission enquiry when you're ready to take the next step.
                </p>
            </div>
            <ol class="ad-steps">
                <li class="ad-step">
                    <span class="ad-step__no">01</span>
                    <div>
                        <h3>Explore Keystone.</h3>
                        <p>
                            Get to know our values, classrooms and life beyond
                            the timetable. See what makes our community yours to
                            discover.
                        </p>
                    </div>
                    <span class="ad-step__arrow">↗</span>
                </li>
                <li class="ad-step">
                    <span class="ad-step__no">02</span>
                    <div>
                        <h3>Begin the conversation.</h3>
                        <p>
                            Send an admission enquiry or contact the admissions
                            team directly on either school WhatsApp line.
                        </p>
                    </div>
                    <span class="ad-step__arrow">↗</span>
                </li>
                <li class="ad-step">
                    <span class="ad-step__no">03</span>
                    <div>
                        <h3>Share your details.</h3>
                        <p>
                            Tell the school about the child and level of study
                            you have in mind. The admissions team can guide you
                            on the next requirements.
                        </p>
                    </div>
                    <span class="ad-step__arrow">↗</span>
                </li>
                <li class="ad-step">
                    <span class="ad-step__no">04</span>
                    <div>
                        <h3>Stay connected.</h3>
                        <p>
                            Keep your enquiry reference. The admissions team can
                            respond using the contact details you provide.
                        </p>
                    </div>
                    <span class="ad-step__arrow">↗</span>
                </li>
            </ol>
        </section>

        <section
            class="ad-people ad-people--wheel"
            id="our-people"
            aria-labelledby="ad-people-title"
        >
            <div class="kw-pin" id="kw-pin">
                <header class="kw-head">
                    <div class="kw-headline">
                        <span class="ad-eyebrow kw-eyebrow"
                            >02 / THE PEOPLE OF KEYSTONE</span
                        >
                        <h2 id="ad-people-title">
                            Before the paperwork,<br /><em
                                >there are people.</em
                            >
                        </h2>
                    </div>
                    <p>Four people. Four perspectives. One community.</p>
                </header>
                <div class="kw-stage">
                    <div
                        class="kw-wheel"
                        id="kw-wheel"
                        aria-label="Rotating wheel of four Keystone staff portraits"
                    >
                        <div class="kw-wheel-backdrop" aria-hidden="true">
                            <div
                                class="kw-wheel-ring kw-wheel-ring--outer"
                            ></div>
                            <div
                                class="kw-wheel-ring kw-wheel-ring--inner"
                            ></div>
                            <div class="kw-wheel-spokes" id="kw-wheel-spokes">
                                <span></span><span></span><span></span
                                ><span></span>
                            </div>
                            <div class="kw-hub">
                                <span>KEYSTONE<br />PEOPLE</span
                                ><strong>04</strong>
                            </div>
                            <div
                                class="kw-wheel-spark kw-wheel-spark--one"
                            ></div>
                            <div
                                class="kw-wheel-spark kw-wheel-spark--two"
                            ></div>
                        </div>
                        <div class="kw-wheel-portraits" id="kw-wheel-portraits">
                            <figure
                                class="kw-person"
                                data-person="0"
                                style="--z-index: 10"
                                aria-hidden="true"
                            >
                                <img
                                    src="/media/optimized/phase01w/keystone-admissions-people/01-christine.webp"
                                    alt=""
                                    draggable="false"
                                    loading="lazy"
                                    decoding="async"
                                />
                                <figcaption>01</figcaption>
                            </figure>
                            <figure
                                class="kw-person"
                                data-person="1"
                                style="--z-index: 11"
                                aria-hidden="true"
                            >
                                <img
                                    src="/media/optimized/phase01w/keystone-admissions-people/02-oliver.webp"
                                    alt=""
                                    draggable="false"
                                    loading="lazy"
                                    decoding="async"
                                />
                                <figcaption>02</figcaption>
                            </figure>
                            <figure
                                class="kw-person"
                                data-person="2"
                                style="--z-index: 12"
                                aria-hidden="true"
                            >
                                <img
                                    src="/media/optimized/phase01w/keystone-admissions-people/03-lilian.webp"
                                    alt=""
                                    draggable="false"
                                    loading="lazy"
                                    decoding="async"
                                />
                                <figcaption>03</figcaption>
                            </figure>
                            <figure
                                class="kw-person"
                                data-person="3"
                                style="--z-index: 13"
                                aria-hidden="true"
                            >
                                <img
                                    src="/media/optimized/phase01w/keystone-admissions-people/04-anastacia.webp"
                                    alt=""
                                    draggable="false"
                                    loading="lazy"
                                    decoding="async"
                                />
                                <figcaption>04</figcaption>
                            </figure>
                        </div>
                    </div>
                    <div class="kw-bio-column">
                        <span class="kw-bio-eyebrow"
                            >MEET THE PEOPLE BEHIND THE EXPERIENCE
                            <span aria-hidden="true">↗</span></span
                        >
                        <div class="kw-bios" id="kw-bios">
                            <article
                                class="kw-bio"
                                data-bio="0"
                                data-active="true"
                                aria-label="Head Of Science Department: Christine Nzubechi"
                            >
                                <div class="kw-index">
                                    <span>01</span><i></i><span>04</span>
                                </div>
                                <p class="kw-role">
                                    HEAD OF SCIENCE DEPARTMENT
                                </p>
                                <h3>CHRISTINE<br /><em>NZUBECHI</em></h3>
                                <p class="kw-description">
                                    Encouraging inquiry, curiosity and
                                    discovery.
                                </p>
                                <div
                                    class="kw-contacts"
                                    aria-label="Contact options for Christine Nzubechi"
                                >
                                    <a
                                        class="kw-contact kw-contact--phone"
                                        href="tel:+2348024995042"
                                        aria-label="Call Christine Nzubechi"
                                        ><span
                                            class="kw-contact-icon"
                                            aria-hidden="true"
                                            >↗</span
                                        ><span>PHONE</span></a
                                    ><a
                                        class="kw-contact kw-contact--email"
                                        href="mailto:okorojichristine@gmail.com"
                                        aria-label="Email Christine Nzubechi"
                                        ><span
                                            class="kw-contact-icon"
                                            aria-hidden="true"
                                            >↗</span
                                        ><span>EMAIL</span></a
                                    >
                                </div>
                            </article>
                            <article
                                class="kw-bio"
                                data-bio="1"
                                inert
                                aria-label="Dean Of Studies: Oliver Robert"
                            >
                                <div class="kw-index">
                                    <span>02</span><i></i><span>04</span>
                                </div>
                                <p class="kw-role">DEAN OF STUDIES</p>
                                <h3>OLIVER<br /><em>ROBERT</em></h3>
                                <p class="kw-description">
                                    Supporting a purposeful, well-rounded
                                    academic experience.
                                </p>
                                <div
                                    class="kw-contacts"
                                    aria-label="Contact options for Oliver Robert"
                                >
                                    <a
                                        class="kw-contact kw-contact--phone"
                                        href="tel:+2349036083708"
                                        aria-label="Call Oliver Robert"
                                        ><span
                                            class="kw-contact-icon"
                                            aria-hidden="true"
                                            >↗</span
                                        ><span>PHONE</span></a
                                    ><a
                                        class="kw-contact kw-contact--email"
                                        href="mailto:xaviolivertwist@gmail.com"
                                        aria-label="Email Oliver Robert"
                                        ><span
                                            class="kw-contact-icon"
                                            aria-hidden="true"
                                            >↗</span
                                        ><span>EMAIL</span></a
                                    >
                                </div>
                            </article>
                            <article
                                class="kw-bio"
                                data-bio="2"
                                inert
                                aria-label="General Supervisor: Lilian Chigozie"
                            >
                                <div class="kw-index">
                                    <span>03</span><i></i><span>04</span>
                                </div>
                                <p class="kw-role">GENERAL SUPERVISOR</p>
                                <h3>LILIAN<br /><em>CHIGOZIE</em></h3>
                                <p class="kw-description">
                                    Helping the school day run with care and
                                    consistency.
                                </p>
                                <div
                                    class="kw-contacts"
                                    aria-label="Contact options for Lilian Chigozie"
                                >
                                    <a
                                        class="kw-contact kw-contact--phone"
                                        href="tel:+2347035324622"
                                        aria-label="Call Lilian Chigozie"
                                        ><span
                                            class="kw-contact-icon"
                                            aria-hidden="true"
                                            >↗</span
                                        ><span>PHONE</span></a
                                    ><a
                                        class="kw-contact kw-contact--email"
                                        href="mailto:lilianchukwudi3@gmail.com"
                                        aria-label="Email Lilian Chigozie"
                                        ><span
                                            class="kw-contact-icon"
                                            aria-hidden="true"
                                            >↗</span
                                        ><span>EMAIL</span></a
                                    >
                                </div>
                            </article>
                            <article
                                class="kw-bio"
                                data-bio="3"
                                inert
                                aria-label="School Administrator: Anastacia Nwoke"
                            >
                                <div class="kw-index">
                                    <span>04</span><i></i><span>04</span>
                                </div>
                                <p class="kw-role">SCHOOL ADMINISTRATOR</p>
                                <h3>ANASTACIA<br /><em>NWOKE</em></h3>
                                <p class="kw-description">
                                    Helping families find their way into the
                                    Keystone community.
                                </p>
                                <div
                                    class="kw-contacts"
                                    aria-label="Contact options for Anastacia Nwoke"
                                >
                                    <a
                                        class="kw-contact kw-contact--phone"
                                        href="tel:+2348144510729"
                                        aria-label="Call Anastacia Nwoke"
                                        ><span
                                            class="kw-contact-icon"
                                            aria-hidden="true"
                                            >↗</span
                                        ><span>PHONE</span></a
                                    ><a
                                        class="kw-contact kw-contact--email"
                                        href="mailto:princetova2009@gmail.com"
                                        aria-label="Email Anastacia Nwoke"
                                        ><span
                                            class="kw-contact-icon"
                                            aria-hidden="true"
                                            >↗</span
                                        ><span>EMAIL</span></a
                                    >
                                </div>
                            </article>
                        </div>
                        <div
                            class="kw-controls"
                            aria-label="Staff profile navigation"
                        >
                            <button
                                type="button"
                                id="kw-prev"
                                aria-label="Previous staff member"
                            >
                                ←
                            </button>
                            <span class="kw-controls-line"></span>
                            <span
                                class="kw-live-index"
                                id="kw-live-index"
                                aria-live="polite"
                                >01 / 04</span
                            >
                            <span class="kw-controls-line"></span>
                            <button
                                type="button"
                                id="kw-next"
                                aria-label="Next staff member"
                            >
                                →
                            </button>
                        </div>
                    </div>
                </div>
                <footer class="kw-foot">
                    <span
                        >KEystone / OUR PEOPLE
                        <span class="kw-foot-arrow" aria-hidden="true">✳</span>
                        GET TO KNOW US</span
                    >
                    <div
                        class="kw-progress"
                        role="progressbar"
                        aria-label="Staff wheel progress"
                        aria-valuemin="1"
                        aria-valuemax="4"
                        aria-valuenow="1"
                        id="kw-progress"
                    >
                        <span id="kw-fill"></span>
                    </div>
                </footer>
            </div>
        </section>

        <section
            class="ad-section ad-container ad-paths"
            id="learning-pathways"
            aria-labelledby="ad-paths-title"
        >
            <div class="ad-paths__intro">
                <div class="ad-reveal">
                    <p class="ad-eyebrow" style="margin-bottom: 23px">
                        03 / FIND YOUR PLACE
                    </p>
                    <h2 class="ad-heading" id="ad-paths-title">
                        Many beginnings.<br /><em>One Keystone.</em>
                    </h2>
                </div>
                <p class="ad-reveal">
                    Every stage of learning deserves thoughtful guidance.
                    Discover the pathways, then ask about the right entry point
                    for your child.
                </p>
            </div>
            <div class="ad-paths__grid">
                <a class="ad-path ad-reveal" href="#questions"
                    ><span class="ad-path__no">01 / BUILD THE FOUNDATION</span>
                    <div class="ad-path__orb"></div>
                    <div>
                        <h3>Early Years<br />&amp; Primary</h3>
                        <p>
                            Where curiosity, confidence and the joy of discovery
                            begin.
                        </p>
                    </div>
                    <span class="ad-path__arrow" aria-hidden="true">↗</span></a
                >
                <a class="ad-path ad-reveal" href="/academics"
                    ><span class="ad-path__no">02 / FIND YOUR VOICE</span>
                    <div class="ad-path__orb"></div>
                    <div>
                        <h3>Junior<br />Secondary</h3>
                        <p>
                            A time to question boldly, learn widely and grow in
                            independence.
                        </p>
                    </div>
                    <span class="ad-path__arrow" aria-hidden="true">↗</span></a
                >
                <a class="ad-path ad-reveal" href="/academics"
                    ><span class="ad-path__no">03 / MOVE WITH PURPOSE</span>
                    <div class="ad-path__orb"></div>
                    <div>
                        <h3>Senior<br />Secondary</h3>
                        <p>
                            Depth, responsibility and preparation for what comes
                            next.
                        </p>
                    </div>
                    <span class="ad-path__arrow" aria-hidden="true">↗</span></a
                >
            </div>
        </section>
        <section class="ad-quote" aria-label="The Keystone promise">
            <div class="ad-quote__words">
                <p class="ad-eyebrow ad-reveal" style="color: #ffba79">
                    LEARNING / CHARACTER / COMMUNITY
                </p>
                <blockquote class="ad-reveal">
                    The school your child joins today should help shape
                    <em>who they become tomorrow.</em>
                </blockquote>
                <span
                    style="
                        font-size: 12px;
                        letter-spacing: 0.15em;
                        color: #bfcde5;
                        margin-top: 29px;
                    "
                    class="ad-reveal"
                    >NURTURING EXCELLENT CHILDREN FOR SOCIETY &amp;
                    HEAVEN.</span
                >
            </div>
            <div class="ad-quote__image">
                <img
                    src="/media/phase01w/students-studio.webp"
                    alt="Keystone students learning together"
                    loading="lazy"
                />
            </div>
        </section>
        <section
            class="ad-section ad-container ad-faq"
            id="questions"
            aria-labelledby="ad-faq-title"
        >
            <div class="ad-reveal">
                <p class="ad-eyebrow" style="margin-bottom: 24px">
                    04 / BEFORE YOU BEGIN
                </p>
                <h2 class="ad-heading" id="ad-faq-title">
                    Good questions.<br /><em>Clear answers.</em>
                </h2>
                <p class="ad-intro__copy">
                    The details matter. Here are a few useful starting points as
                    you explore admission to Keystone.
                </p>
            </div>
            <div class="ad-faq__answers ad-reveal">
                <details>
                    <summary>How do I get started?</summary>
                    <p>
                        Select “Make an Admission Enquiry” or contact the
                        admissions team on WhatsApp. Online applications are not
                        yet available; the team will guide you on the current
                        process.
                    </p>
                </details>
                <details>
                    <summary>Can I enquire before applying?</summary>
                    <p>
                        Yes. Explore the school website and contact the
                        admissions team with questions about the intended grade,
                        entry requirements or available places before you begin.
                    </p>
                </details>
                <details>
                    <summary>What are the fees and required documents?</summary>
                    <p>
                        Ask the school for the current fee schedule and
                        requirements for your child's intended grade. Fees and
                        admission requirements may differ by level and session.
                    </p>
                </details>
                <details>
                    <summary>Do you offer boarding?</summary>
                    <p>
                        Keystone has boarding arrangements. Please confirm
                        availability and the current boarding requirements
                        directly with the school for your child's level.
                    </p>
                </details>
                <details>
                    <summary>
                        Does making an enquiry guarantee admission?
                    </summary>
                    <p>
                        An enquiry starts a conversation with the school. A
                        place remains subject to the school's requirements and
                        decisions.
                    </p>
                </details>
            </div>
        </section>
        <section class="ad-final" id="apply" aria-labelledby="ad-final-title">
            <div class="ad-container ad-final__row">
                <div class="ad-reveal">
                    <p
                        class="ad-eyebrow"
                        style="color: #f4b777; margin-bottom: 26px"
                    >
                        THIS COULD BE YOUR BEGINNING
                    </p>
                    <h2 class="ad-heading" id="ad-final-title">
                        Your child's next chapter<br />starts with
                        <em>hello.</em>
                    </h2>
                </div>
                <div class="ad-final__actions ad-reveal">
                    <a href="/admissions/enquiry" class="ad-btn ad-btn--light"
                        >Make an Admission Enquiry
                        <span aria-hidden="true">↗</span></a
                    ><a
                        :href="admissionsWhatsApp('2348032200728')"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="ad-btn"
                        style="border: 1px solid #fff8; color: #fff"
                        >WhatsApp Line 1 · 08032200728
                        <span aria-hidden="true">↗</span></a
                    >
                    <a
                        :href="admissionsWhatsApp('2347072055517')"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="ad-btn"
                        style="border: 1px solid #fff8; color: #fff"
                        >WhatsApp Line 2 · 07072055517
                        <span aria-hidden="true">↗</span></a
                    >
                    <p class="ad-micro" style="color: #c8d6e8">
                        Apply Online — not yet available. You can also email
                        <a
                            :href="`mailto:${admissionsEmail}`"
                            style="color: inherit; text-decoration: underline"
                            >{{ admissionsEmail }}</a
                        >.
                    </p>
                </div>
            </div>
        </section>
    </article>
</template>
<style src="../../../css/keystone-reference-admissions.css"></style>
