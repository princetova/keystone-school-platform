<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useCinematicReveal } from '@/composables/useCinematicReveal';

type AdmissionsContact = {
    name: string;
    role: string;
    phone: string;
    phoneHref: string;
    email: string;
    portrait: string;
};

const pageRoot = ref<HTMLElement | null>(null);
const activeContact = ref(0);
const contacts: AdmissionsContact[] = [
    {
        name: 'Christine Nzubechi',
        role: 'Head of Science Department',
        phone: '+234 802 499 5042',
        phoneHref: 'tel:+2348024995042',
        email: 'okorojichristine@gmail.com',
        portrait: '/media/phase01w/keystone-admissions-people/01-christine.png',
    },
    {
        name: 'Oliver Robert',
        role: 'Dean of Studies',
        phone: '+234 903 608 3708',
        phoneHref: 'tel:+2349036083708',
        email: 'xaviolivertwist@gmail.com',
        portrait: '/media/phase01w/keystone-admissions-people/02-oliver.png',
    },
    {
        name: 'Lilian Chigozie',
        role: 'General Supervisor',
        phone: '+234 703 532 4622',
        phoneHref: 'tel:+2347035324622',
        email: 'lilianchukwudi3@gmail.com',
        portrait: '/media/phase01w/keystone-admissions-people/03-lilian.png',
    },
    {
        name: 'Anastacia Nwoke',
        role: 'School Administrator',
        phone: '+234 814 451 0729',
        phoneHref: 'tel:+2348144510729',
        email: 'princetova2009@gmail.com',
        portrait: '/media/phase01w/keystone-admissions-people/04-anastacia.png',
    },
];
const selectedContact = computed<AdmissionsContact>(
    () => contacts[activeContact.value] ?? contacts[0]!,
);

function moveContact(direction: number): void {
    activeContact.value =
        (activeContact.value + direction + contacts.length) % contacts.length;
}

useCinematicReveal(pageRoot);
</script>

<template>
    <Head title="Admissions" />
    <article ref="pageRoot" class="kw-page kw-admissions">
        <header class="kw-hero kw-admissions__hero">
            <picture class="kw-hero__media" aria-hidden="true">
                <source
                    media="(max-width: 680px)"
                    srcset="
                        /media/phase01w/keystone-admissions-building-mobile.webp
                    "
                />
                <img
                    src="/media/phase01w/keystone-admissions-building.webp"
                    alt=""
                    width="1920"
                    height="1280"
                    fetchpriority="high"
                />
            </picture>
            <div class="kw-hero__veil"></div>
            <div class="kw-shell kw-hero__content">
                <p class="kw-kicker kw-reveal">ADMISSIONS / YOUR FIRST STEP</p>
                <h1 class="kw-reveal">It starts<br />with <em>a hello.</em></h1>
                <p class="kw-hero__intro kw-reveal">
                    Begin with a clear conversation, meet the people ready to
                    help, and continue through the existing secure applicant
                    journey.
                </p>
                <div class="kw-actions kw-reveal">
                    <Link class="kw-button kw-button--light" href="/register">
                        Start an application <span aria-hidden="true">↗</span>
                    </Link>
                    <Link class="kw-text-link" href="/login">
                        Applicant sign in <span aria-hidden="true">↗</span>
                    </Link>
                </div>
            </div>
        </header>

        <section class="kw-section kw-section--paper">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal">
                    <p class="kw-kicker">A SIMPLE JOURNEY</p>
                    <h2>A clear path.<br /><em>A bright start.</em></h2>
                </div>
                <p class="kw-lead kw-reveal">
                    The public route is intentionally straightforward. School
                    staff can answer your questions before you create a secure
                    applicant account.
                </p>
            </div>
            <ol class="kw-shell kw-steps">
                <li class="kw-reveal">
                    <span>01</span>
                    <h3>Explore Keystone.</h3>
                    <p>
                        Understand the school, academics and life beyond
                        lessons.
                    </p>
                </li>
                <li class="kw-reveal">
                    <span>02</span>
                    <h3>Begin the conversation.</h3>
                    <p>
                        Speak with an approved school contact when you need
                        clarity.
                    </p>
                </li>
                <li class="kw-reveal">
                    <span>03</span>
                    <h3>Share your details.</h3>
                    <p>
                        Create and verify an applicant account before private
                        access.
                    </p>
                </li>
                <li class="kw-reveal">
                    <span>04</span>
                    <h3>Stay connected.</h3>
                    <p>
                        Save or submit your preliminary interest through the
                        secure dashboard.
                    </p>
                </li>
            </ol>
        </section>

        <section class="kw-section kw-section--navy kw-contacts">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal">
                    <p class="kw-kicker">PEOPLE BEFORE PAPERWORK</p>
                    <h2>
                        Before the paperwork,<br /><em>there are people.</em>
                    </h2>
                </div>
                <p class="kw-lead kw-reveal">
                    Choose a member of the admissions support team. The details
                    shown here come from the approved school reference.
                </p>
            </div>
            <div class="kw-shell kw-contact-wheel kw-reveal" aria-live="polite">
                <div class="kw-contact-wheel__portrait">
                    <button v-for="(contact, index) in contacts" :key="contact.name" type="button" class="kw-contact-orbit__person" :class="{ 'is-active': index === activeContact }" :style="{ '--orbit-index': index }" :aria-label="`Show ${contact.name}`" @click="activeContact = index">
                        <img :src="contact.portrait" :alt="contact.name" width="800" height="1000" />
                    </button>
                    <span class="kw-contact-orbit__ring" aria-hidden="true"></span>
                    <span class="kw-contact-orbit__label" aria-hidden="true">MEET THE PEOPLE<br />BEHIND THE HELLO</span>
                </div>
                <div class="kw-contact-wheel__copy">
                    <span>
                        {{ String(activeContact + 1).padStart(2, '0') }} /
                        {{ String(contacts.length).padStart(2, '0') }}
                    </span>
                    <Transition name="kw-contact" mode="out-in">
                        <div :key="selectedContact.name">
                            <h3>{{ selectedContact.name }}</h3>
                            <p>{{ selectedContact.role }}</p>
                            <a :href="selectedContact.phoneHref">{{
                                selectedContact.phone
                            }}</a>
                            <a :href="`mailto:${selectedContact.email}`">{{
                                selectedContact.email
                            }}</a>
                        </div>
                    </Transition>
                    <div class="kw-contact-wheel__controls">
                        <button
                            type="button"
                            aria-label="Previous admissions contact"
                            @click="moveContact(-1)"
                        >
                            ←
                        </button>
                        <button
                            type="button"
                            aria-label="Next admissions contact"
                            @click="moveContact(1)"
                        >
                            →
                        </button>
                    </div>
                </div>
                <div
                    class="kw-contact-wheel__list"
                    aria-label="Admissions contacts"
                >
                    <button
                        v-for="(contact, index) in contacts"
                        :key="contact.name"
                        type="button"
                        :class="{ 'is-active': index === activeContact }"
                        :aria-pressed="index === activeContact"
                        @click="activeContact = index"
                    >
                        <span>{{ String(index + 1).padStart(2, '0') }}</span>
                        {{ contact.name }}
                    </button>
                </div>
            </div>
        </section>

        <section id="learning-pathways" class="kw-section kw-section--paper kw-admissions-pathways">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal"><p class="kw-kicker">MANY BEGINNINGS</p><h2>Find the route<br /><em>that fits.</em></h2></div>
                <p class="kw-lead kw-reveal">Every family starts with a different question. These are the clearest places to begin.</p>
            </div>
            <div class="kw-shell kw-admissions-pathways__grid">
                <Link class="kw-admissions-path" href="/the-school#the-school"><span>01</span><h3>Understand the school</h3><p>See the people, purpose and rhythm behind Keystone.</p><b aria-hidden="true">↗</b></Link>
                <Link class="kw-admissions-path" href="/academics"><span>02</span><h3>Explore learning</h3><p>Discover the journey from strong foundations to deeper study.</p><b aria-hidden="true">↗</b></Link>
                <Link class="kw-admissions-path" href="/school-life"><span>03</span><h3>Experience school life</h3><p>Meet the moments that make belonging feel real.</p><b aria-hidden="true">↗</b></Link>
            </div>
        </section>

        <section id="questions" class="kw-section kw-section--navy kw-admissions-faq">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal"><p class="kw-kicker">GOOD QUESTIONS</p><h2>Clarity is part<br /><em>of the welcome.</em></h2></div>
                <div class="kw-admissions-faq__copy kw-reveal"><p class="kw-lead">Start with the school, the learning journey or a conversation with the approved contacts above. The secure applicant route is available whenever you are ready.</p><Link href="/register" class="kw-button kw-button--light">Create applicant account <span aria-hidden="true">↗</span></Link></div>
            </div>
        </section>

        <section class="kw-section kw-admissions__close">
            <div class="kw-shell kw-admissions__close-grid">
                <div class="kw-reveal">
                    <p class="kw-kicker">YOUR NEXT CHAPTER</p>
                    <h2>
                        Your child’s next chapter<br /><em
                            >starts with hello.</em
                        >
                    </h2>
                </div>
                <div class="kw-reveal">
                    <p class="kw-lead">
                        New applicants can create a public applicant account.
                        Existing applicants can return to their secure space.
                    </p>
                    <div class="kw-actions">
                        <Link class="kw-button" href="/register"
                            >Create applicant account ↗</Link
                        >
                        <Link class="kw-button kw-button--outline" href="/login"
                            >Applicant sign in ↗</Link
                        >
                    </div>
                </div>
            </div>
        </section>
    </article>
</template>
