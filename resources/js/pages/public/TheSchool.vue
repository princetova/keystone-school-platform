<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AcademicsSection from '@/components/public/AcademicsSection.vue';
import DigitalLearningSection from '@/components/public/DigitalLearningSection.vue';
import OurSchoolSection from '@/components/public/OurSchoolSection.vue';
import StudentLifeSection from '@/components/public/StudentLifeSection.vue';
import { useHomepageReveal } from '@/composables/useHomepageReveal';

const ideas = [
    {
        keyword: 'QUESTION',
        line: 'Let questions open new doors.',
        number: '01',
    },
    {
        keyword: 'DISCOVER',
        line: 'Follow ideas beyond the obvious.',
        number: '02',
    },
    {
        keyword: 'IMAGINE',
        line: 'Turn imagination into possibility.',
        number: '03',
    },
    {
        keyword: 'BECOME',
        line: 'Build character and discover purpose.',
        number: '04',
    },
] as const;

const selected = ref(0);
const activeIdea = computed(() => ideas[selected.value] ?? ideas[0]);
const pointer = ref({ x: 0, y: 0 });

function moveField(event: MouseEvent): void {
    const element = event.currentTarget as HTMLElement;
    const rect = element.getBoundingClientRect();
    pointer.value = {
        x: ((event.clientX - rect.left) / rect.width - 0.5) * 18,
        y: ((event.clientY - rect.top) / rect.height - 0.5) * 18,
    };
}

function resetField(): void {
    pointer.value = { x: 0, y: 0 };
}

useHomepageReveal();
</script>

<template>
    <Head title="The School" />
    <article class="kp-school-page">
        <section class="kp-hero" aria-labelledby="kp-hero-title">
            <div class="kp-hero__copy">
                <p class="kp-eyebrow">
                    <span class="kp-eyebrow__glyph" aria-hidden="true">✳</span>
                    KEYSTONE BRITISH SCHOOLS
                    <span class="kp-eyebrow__slash">/</span> A NEW PERSPECTIVE
                    ON LEARNING
                </p>
                <h1 id="kp-hero-title">
                    Let <em>curiosity</em><br />lead the way<span
                        class="kp-hero__dot"
                        >.</span
                    >
                </h1>
                <p class="kp-hero__description">
                    Great learning begins with the courage to ask. A place to
                    discover new ideas, develop character, and grow into
                    possibility.
                </p>
                <div class="kp-hero__actions">
                    <a href="#the-school" class="kp-button-primary"
                        >Discover Keystone <span aria-hidden="true">↗</span></a
                    ><a href="/admissions" class="kp-text-link"
                        >Explore admissions <span aria-hidden="true">↗</span></a
                    >
                </div>
                <div class="kp-hero__signature">
                    <span
                        class="kp-hero__signature-line"
                        aria-hidden="true"
                    ></span
                    ><span
                        >Nurturing Excellent Children<br />for Society &amp;
                        Heaven.</span
                    >
                </div>
            </div>
            <div
                class="kp-hero__field"
                @mousemove="moveField"
                @mouseleave="resetField"
            >
                <div class="kp-field__top">
                    <span>THE ART OF BECOMING</span
                    ><span>FIG. 001 — INFINITE POSSIBILITY</span>
                </div>
                <div
                    class="kp-field__art"
                    :style="{
                        '--pointer-x': `${pointer.x}px`,
                        '--pointer-y': `${pointer.y}px`,
                    }"
                >
                    <svg
                        class="kp-field__rings"
                        viewBox="0 0 560 560"
                        fill="none"
                        aria-hidden="true"
                        preserveAspectRatio="xMidYMid meet"
                    >
                        <circle
                            cx="280"
                            cy="280"
                            r="213"
                            stroke="currentColor"
                            stroke-opacity=".18"
                        />
                        <circle
                            cx="280"
                            cy="280"
                            r="168"
                            stroke="currentColor"
                            stroke-opacity=".32"
                            stroke-dasharray="3 11"
                        />
                        <circle
                            cx="280"
                            cy="280"
                            r="108"
                            stroke="currentColor"
                            stroke-opacity=".34"
                        />
                        <path
                            d="M66 280H494 M280 66V494"
                            stroke="currentColor"
                            stroke-opacity=".14"
                        />
                        <path
                            d="M105 420C166 332 369 350 456 149"
                            stroke="#F5A56A"
                            stroke-width="1.5"
                            stroke-opacity=".85"
                        />
                        <path
                            d="M109 160C185 190 388 358 452 412"
                            stroke="currentColor"
                            stroke-opacity=".32"
                        />
                        <circle cx="105" cy="420" r="4" fill="#F5A56A" />
                        <circle cx="456" cy="149" r="4" fill="#F5A56A" />
                        <path
                            d="M272 54L280 32L288 54L310 62L288 70L280 92L272 70L250 62Z"
                            fill="#E5B56F"
                        />
                        <path
                            d="M467 307L473 294L479 307L492 313L479 319L473 332L467 319L454 313Z"
                            fill="#F5A56A"
                        />
                    </svg>
                    <span class="kp-field__core" aria-hidden="true"
                        ><img
                            src="/media/branding/keystone-crest.png"
                            alt=""
                            width="311"
                            height="328"
                    /></span>
                    <button
                        v-for="(label, index) in [
                            'ASK',
                            'EXPLORE',
                            'CREATE',
                            'GROW',
                        ]"
                        :key="label"
                        class="kp-field__node"
                        :class="[
                            `kp-field__node--${['one', 'two', 'three', 'four'][index]}`,
                            { 'is-active': selected === index },
                        ]"
                        type="button"
                        :aria-pressed="selected === index"
                        @click="selected = index"
                    >
                        <span>0{{ index + 1 }}</span
                        >{{ label }}
                    </button>
                </div>
                <div class="kp-field__bottom" aria-live="polite">
                    <div>
                        <span class="kp-field__counter"
                            >{{ activeIdea.number }} / 04 ·
                            {{ activeIdea.keyword }}</span
                        >
                        <p>{{ activeIdea.line }}</p>
                    </div>
                    <span class="kp-field__interaction"
                        >SELECT A THOUGHT
                        <span aria-hidden="true">↗</span></span
                    >
                </div>
            </div>
            <div class="kp-hero__scroll">
                <span>SCROLL TO DISCOVER</span><span aria-hidden="true">↓</span>
            </div>
        </section>

        <section class="kp-manifesto" aria-label="School philosophy">
            <div class="kp-manifesto__viewport">
                <div class="kp-manifesto__line">
                    <span>CURIOUS MINDS</span
                    ><span class="kp-manifesto__star">✳</span
                    ><span>STRONG CHARACTER</span
                    ><span class="kp-manifesto__star">✳</span
                    ><span>LASTING PURPOSE</span><span>CURIOUS MINDS</span
                    ><span class="kp-manifesto__star">✳</span
                    ><span>STRONG CHARACTER</span
                    ><span class="kp-manifesto__star">✳</span
                    ><span>LASTING PURPOSE</span>
                </div>
                <div class="kp-manifesto__line" aria-hidden="true">
                    <span>CURIOUS MINDS</span
                    ><span class="kp-manifesto__star">✳</span
                    ><span>STRONG CHARACTER</span
                    ><span class="kp-manifesto__star">✳</span
                    ><span>LASTING PURPOSE</span><span>CURIOUS MINDS</span
                    ><span class="kp-manifesto__star">✳</span
                    ><span>STRONG CHARACTER</span
                    ><span class="kp-manifesto__star">✳</span
                    ><span>LASTING PURPOSE</span>
                </div>
            </div>
        </section>
        <OurSchoolSection />

        <section
            id="our-vision-and-mission"
            class="kp-values"
            aria-labelledby="kp-values-title"
        >
            <div class="kp-values__shell">
                <div class="kp-values__heading">
                    <div>
                        <p class="kp-values__eyebrow">
                            OUR FOUNDATION / WHAT GUIDES US
                        </p>
                        <h2 id="kp-values-title">
                            A school with<br /><em>clear purpose.</em>
                        </h2>
                    </div>
                    <p class="kp-values__caption">
                        Our vision and mission guide the way we teach, care and
                        help every child grow.
                    </p>
                </div>
                <div class="kp-values__grid">
                    <article class="kp-values__card kp-values__card--vision">
                        <span class="kp-values__index"
                            ><span>OUR VISION</span><span>01 / 02</span></span
                        >
                        <div>
                            <h3>Our <em>vision.</em></h3>
                            <p>
                                To see parents’ and guardians’ hopes and
                                aspirations fulfilled, and to equip children to
                                become keystones of their homes and society
                                through the wisdom of God.
                            </p>
                        </div>
                    </article>
                    <article class="kp-values__card kp-values__card--mission">
                        <span class="kp-values__index"
                            ><span>OUR MISSION</span><span>02 / 02</span></span
                        >
                        <div>
                            <h3>Our <em>mission.</em></h3>
                            <p>
                                To transform lives by inspiring positive, godly
                                growth and developing excellent, confident
                                learners who can compete academically and grow
                                spiritually within Nigeria and beyond. Through
                                reverence for God, sound moral values, and a
                                commitment to learning, we strive to make
                                Keystone a caring and welcoming community where
                                every individual is valued.
                            </p>
                        </div>
                    </article>
                </div>
                <div class="kp-values__bottom">
                    <span
                        >Nurturing Excellent Children for Society &amp;
                        Heaven.</span
                    ><span>KNOWLEDGE ✳ CHARACTER ✳ PURPOSE</span>
                </div>
            </div>
        </section>

        <section
            id="our-proprietress"
            class="kp-proprietress"
            aria-labelledby="kp-proprietress-title"
        >
            <div class="kp-proprietress__shell">
                <figure class="kp-proprietress__portrait">
                    <div class="kp-proprietress__photo-wrap">
                        <img
                            src="/media/phase01w/branding/Director_and_Proprietress_4K.webp"
                            alt="Director and Proprietress of Keystone British Schools, standing together"
                            width="1431"
                            height="1920"
                            loading="lazy"
                            decoding="async"
                        />
                    </div>
                    <figcaption>
                        THE DIRECTOR &amp; MUMMY TOBY / PROPRIETRESS
                    </figcaption>
                </figure>
                <div class="kp-proprietress__copy">
                    <p class="kp-proprietress__eyebrow">
                        OUR SCHOOL LEADERSHIP
                    </p>
                    <h2 id="kp-proprietress-title">
                        A vision built<br /><em>together.</em>
                    </h2>
                    <p class="kp-proprietress__lead">
                        Behind Keystone British Schools are people who believe
                        that education should shape knowledge, character and
                        purpose.
                    </p>
                    <p class="kp-proprietress__detail">
                        We acknowledge our Director and Mummy Toby, our
                        Proprietress, for their leadership, commitment and care
                        for the Keystone community, as we continue nurturing
                        excellent children for society and heaven.
                    </p>
                    <div class="kp-proprietress__signature">
                        <span
                            class="kp-proprietress__signature-line"
                            aria-hidden="true"
                        ></span>
                        <div>
                            <strong>THE DIRECTOR &amp; MUMMY TOBY</strong
                            ><small
                                >DIRECTOR &amp; PROPRIETRESS · KEYSTONE BRITISH
                                SCHOOLS</small
                            >
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <AcademicsSection />
        <DigitalLearningSection />
        <StudentLifeSection />
    </article>
</template>

<style src="../../../css/keystone-the-school.css"></style>
