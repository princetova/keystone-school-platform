<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useCinematicReveal } from '@/composables/useCinematicReveal';

const pageRoot = ref<HTMLElement | null>(null);
const activePathway = ref(0);
const subjectTrack = ref<HTMLElement | null>(null);
const pathways = [
    { title: 'Junior School', meta: 'GRADES 7–9 · FIND YOUR FOUNDATION', description: 'Explore essential subjects, strengthen understanding and develop the confidence to ask better questions.', image: '/media/phase01w/campus.webp', alt: 'Keystone school campus building' },
    { title: 'Senior School', meta: 'GRADES 10–12 · THINK FURTHER', description: 'Engage more deeply with disciplines, independent study and preparation for opportunities ahead.', image: '/media/phase01w/students-studio.webp', alt: 'Keystone senior students working together' },
    { title: 'Digital & Creative Learning', meta: 'IDEAS · TOOLS · REAL WORK', description: 'Translate curiosity into digital skills, design thinking and work students can actually show.', image: '/media/phase01w/digital-learners.webp', alt: 'Keystone learners using digital tools' },
];
const selectedPathway = computed(() => pathways[activePathway.value] ?? pathways[0]!);
function scrollSubjects(direction: number) {
    subjectTrack.value?.scrollBy({ left: direction * 320, behavior: 'smooth' });
}
const subjects = [
    {
        title: 'Science & discovery',
        image: '/media/phase01w/subjects/01-science-discovery.png',
    },
    {
        title: 'Mathematics & logic',
        image: '/media/phase01w/subjects/02-mathematics-logic.png',
    },
    {
        title: 'Language & literature',
        image: '/media/phase01w/subjects/03-language-literature.png',
    },
    {
        title: 'Digital technology',
        image: '/media/phase01w/subjects/04-digital-technology.png',
    },
    {
        title: 'People & society',
        image: '/media/phase01w/subjects/05-people-society.png',
    },
    {
        title: 'Arts & design',
        image: '/media/phase01w/subjects/06-arts-design.png',
    },
];

useCinematicReveal(pageRoot);
</script>

<template>
    <Head title="Academics" />
    <article ref="pageRoot" class="kw-page kw-academics">
        <header class="kw-hero kw-academics__hero">
            <div class="kw-hero__media" aria-hidden="true">
                <img
                    src="/media/phase01w/digital-learners.webp"
                    alt=""
                    width="1920"
                    height="1280"
                    fetchpriority="high"
                />
            </div>
            <div class="kw-hero__veil"></div>
            <div class="kw-shell kw-hero__content">
                <p class="kw-kicker kw-reveal">
                    ACADEMICS / A LIVING CURRICULUM
                </p>
                <h1 class="kw-reveal">A mind<br /><em>in motion.</em></h1>
                <p class="kw-hero__intro kw-reveal">
                    Great learning does not stand still. It asks, tests, creates
                    and keeps moving forward.
                </p>
            </div>
        </header>

        <section class="kw-section kw-section--paper">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal">
                    <p class="kw-kicker">THE LEARNING JOURNEY</p>
                    <h2>Growing minds.<br /><em>New horizons.</em></h2>
                </div>
                <p class="kw-lead kw-reveal">
                    From strong foundations to greater independence, each stage
                    is designed to help learners think with confidence and meet
                    new challenges with purpose.
                </p>
            </div>
            <div class="kw-shell kw-academic-pathways kw-reveal" id="pathways">
                <div class="kw-academic-pathways__items" aria-label="Explore learning pathways">
                    <button v-for="(pathway, index) in pathways" :key="pathway.title" type="button" class="kw-academic-pathway" :class="{ 'is-active': activePathway === index }" :aria-pressed="activePathway === index" @click="activePathway = index">
                        <span>{{ String(index + 1).padStart(2, '0') }}</span>
                        <strong>{{ pathway.title }}</strong>
                        <small>{{ pathway.meta }}</small>
                        <em>{{ pathway.description }}</em>
                    </button>
                </div>
                <figure class="kw-academic-pathways__display">
                    <img :src="selectedPathway.image" :alt="selectedPathway.alt" width="1600" height="1067" loading="lazy" />
                    <figcaption><span>PATHWAY {{ String(activePathway + 1).padStart(2, '0') }} / 03</span><strong>{{ selectedPathway.title }}</strong><p>{{ selectedPathway.description }}</p></figcaption>
                </figure>
            </div>
        </section>

        <section class="kw-section kw-section--navy">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal">
                    <p class="kw-kicker">A BROADER VIEW</p>
                    <h2>Many subjects.<br /><em>One bigger picture.</em></h2>
                </div>
                <p class="kw-lead kw-reveal">
                    Disciplines connect. Learners build knowledge while
                    discovering how ideas travel between the laboratory, the
                    page, the screen and the wider world.
                </p>
            </div>
            <div ref="subjectTrack" class="kw-shell kw-subject-grid kw-subject-track" tabindex="0" role="region" aria-label="Academic subject areas, horizontally scrollable">
                <article
                    v-for="(subject, index) in subjects"
                    :key="subject.title"
                    class="kw-subject kw-reveal"
                >
                    <img
                        :src="subject.image"
                        :alt="`${subject.title} at Keystone British Schools`"
                        width="960"
                        height="720"
                        loading="lazy"
                    />
                    <div>
                        <span>0{{ index + 1 }}</span>
                        <h3>{{ subject.title }}</h3>
                    </div>
                </article>
            </div>
            <div class="kw-shell kw-subject-controls">
                <button type="button" aria-label="Scroll subjects left" @click="scrollSubjects(-1)">←</button>
                <span>SWIPE OR USE THE ARROWS</span>
                <button type="button" aria-label="Scroll subjects right" @click="scrollSubjects(1)">→</button>
            </div>
        </section>

        <section class="kw-section kw-film">
            <div class="kw-shell kw-film__grid">
                <div class="kw-film__poster kw-reveal">
                    <img
                        src="/media/phase01w/film-poster.jpg"
                        alt="Keystone classroom film poster"
                        width="1280"
                        height="720"
                        loading="lazy"
                    />
                    <div class="kw-media-notice">
                        <span aria-hidden="true">▶</span>
                        <p>
                            <strong>Classroom film</strong>
                            <small>Approved video is not yet available.</small>
                        </p>
                    </div>
                </div>
                <div class="kw-reveal">
                    <p class="kw-kicker">SEE LEARNING IN PRACTICE</p>
                    <h2>Less watching.<br /><em>More making.</em></h2>
                    <p class="kw-lead">
                        The page is ready for the approved school film when it
                        is supplied. No substitute footage has been used.
                    </p>
                    <Link class="kw-button" href="/admissions">
                        Explore admissions <span aria-hidden="true">↗</span>
                    </Link>
                </div>
            </div>
        </section>
    </article>
</template>
