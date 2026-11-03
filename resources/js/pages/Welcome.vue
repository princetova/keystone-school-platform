<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const ideas = [
    {
        keyword: 'QUESTION',
        title: 'Ask',
        line: 'Let questions open new doors.',
        number: '01',
    },
    {
        keyword: 'DISCOVER',
        title: 'Explore',
        line: 'Follow ideas beyond the obvious.',
        number: '02',
    },
    {
        keyword: 'IMAGINE',
        title: 'Create',
        line: 'Turn imagination into possibility.',
        number: '03',
    },
    {
        keyword: 'BECOME',
        title: 'Grow',
        line: 'Build character and discover purpose.',
        number: '04',
    },
] as const;
const selected = ref<0 | 1 | 2 | 3>(0);
const activeIdea = computed(() => ideas[selected.value]);
const pointer = ref({ x: 0, y: 0 });
function moveField(event: MouseEvent) {
    const element = event.currentTarget as HTMLElement;
    const rect = element.getBoundingClientRect();
    pointer.value = {
        x: ((event.clientX - rect.left) / rect.width - 0.5) * 18,
        y: ((event.clientY - rect.top) / rect.height - 0.5) * 18,
    };
}
function resetField() {
    pointer.value = { x: 0, y: 0 };
}
const chapters = [
    {
        id: 'the-school',
        index: '01',
        label: 'The School',
        note: 'A foundation built around purpose.',
    },
    {
        id: 'academics',
        index: '02',
        label: 'Academics',
        note: 'Learning that encourages discovery.',
    },
    {
        id: 'student-life',
        index: '03',
        label: 'Student Life',
        note: 'More than a classroom experience.',
    },
    {
        id: 'admissions',
        index: '04',
        label: 'Admissions',
        note: 'Where a new chapter begins.',
    },
    {
        id: 'news-events',
        index: '05',
        label: 'News & Events',
        note: 'Stories from our school community.',
    },
    {
        id: 'alumni',
        index: '06',
        label: 'Alumni',
        note: 'A connection beyond graduation.',
    },
];
</script>

<template>
    <Head title="Keystone British Schools — Let Curiosity Lead" />
    <section class="kp-hero" aria-labelledby="kp-hero-title">
        <div class="kp-hero__copy">
            <p class="kp-eyebrow">
                <span class="kp-eyebrow__glyph" aria-hidden="true">✳</span>
                KEYSTONE BRITISH SCHOOLS
                <span class="kp-eyebrow__slash">/</span> A NEW PERSPECTIVE ON
                LEARNING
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
                >
                <a href="#admissions" class="kp-text-link"
                    >Explore admissions <span aria-hidden="true">↗</span></a
                >
            </div>
            <div class="kp-hero__signature">
                <span class="kp-hero__signature-line" aria-hidden="true"></span
                ><span
                    >Nurturing Excellent Children<br />for Society &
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
                        stroke-width="1"
                    />
                    <circle
                        cx="280"
                        cy="280"
                        r="168"
                        stroke="currentColor"
                        stroke-opacity=".32"
                        stroke-width="1"
                        stroke-dasharray="3 11"
                    />
                    <circle
                        cx="280"
                        cy="280"
                        r="108"
                        stroke="currentColor"
                        stroke-opacity=".34"
                        stroke-width="1"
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
                        stroke-width="1"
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
                    ><span>k</span><i>✳</i></span
                >
                <button
                    class="kp-field__node kp-field__node--one"
                    type="button"
                    :class="{ 'is-active': selected === 0 }"
                    :aria-pressed="selected === 0"
                    @click="selected = 0"
                >
                    <span>01</span>ASK
                </button>
                <button
                    class="kp-field__node kp-field__node--two"
                    type="button"
                    :class="{ 'is-active': selected === 1 }"
                    :aria-pressed="selected === 1"
                    @click="selected = 1"
                >
                    <span>02</span>EXPLORE
                </button>
                <button
                    class="kp-field__node kp-field__node--three"
                    type="button"
                    :class="{ 'is-active': selected === 2 }"
                    :aria-pressed="selected === 2"
                    @click="selected = 2"
                >
                    <span>03</span>CREATE
                </button>
                <button
                    class="kp-field__node kp-field__node--four"
                    type="button"
                    :class="{ 'is-active': selected === 3 }"
                    :aria-pressed="selected === 3"
                    @click="selected = 3"
                >
                    <span>04</span>GROW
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
                    >SELECT A THOUGHT <span aria-hidden="true">↗</span></span
                >
            </div>
        </div>
        <div class="kp-hero__scroll">
            <span>SCROLL TO DISCOVER</span><span aria-hidden="true">↓</span>
        </div>
    </section>

    <section class="kp-manifesto" aria-label="School philosophy">
        <div class="kp-manifesto__line">
            <span>CURIOUS MINDS</span
            ><span class="kp-manifesto__star" aria-hidden="true">✳</span
            ><span>STRONG CHARACTER</span
            ><span class="kp-manifesto__star" aria-hidden="true">✳</span
            ><span>LASTING PURPOSE</span>
        </div>
    </section>

    <section class="kp-chapters" aria-labelledby="kp-chapters-title">
        <div class="kp-chapters__heading">
            <p class="kp-eyebrow">
                A SCHOOL OF MANY POSSIBILITIES
                <span class="kp-eyebrow__slash">/</span> 01—06
            </p>
            <h2 id="kp-chapters-title">Find your<br /><em>way in.</em></h2>
            <p>
                Every journey through Keystone begins somewhere. Choose what
                matters to you.
            </p>
        </div>
        <div class="kp-chapters__directory">
            <div
                v-for="chapter in chapters"
                :id="chapter.id"
                :key="chapter.id"
                class="kp-chapter"
                tabindex="-1"
            >
                <span class="kp-chapter__index">{{ chapter.index }}</span>
                <div>
                    <h3>{{ chapter.label }}</h3>
                    <p>{{ chapter.note }}</p>
                </div>
                <span class="kp-chapter__arrow" aria-hidden="true">↗</span>
            </div>
        </div>
    </section>
</template>

<style src="../../css/keystone-public.css"></style>
