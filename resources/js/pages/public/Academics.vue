<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useCinematicReveal } from '@/composables/useCinematicReveal';

const pageRoot = ref<HTMLElement | null>(null);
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
            <div class="kw-shell kw-levels">
                <article class="kw-level kw-reveal">
                    <img
                        src="/media/phase01w/science-learners.webp"
                        alt="Keystone learners exploring science together"
                        width="1200"
                        height="900"
                        loading="lazy"
                    />
                    <div>
                        <span>FOUNDATIONS</span>
                        <h3>Early Years &amp; Primary</h3>
                    </div>
                </article>
                <article class="kw-level kw-reveal">
                    <img
                        src="/media/phase01w/campus.webp"
                        alt="Keystone campus learning environment"
                        width="1200"
                        height="900"
                        loading="lazy"
                    />
                    <div>
                        <span>DISCOVERY</span>
                        <h3>Junior Secondary</h3>
                    </div>
                </article>
                <article class="kw-level kw-reveal">
                    <img
                        src="/media/phase01w/students-studio.webp"
                        alt="Keystone students working in a studio setting"
                        width="1200"
                        height="900"
                        loading="lazy"
                    />
                    <div>
                        <span>DIRECTION</span>
                        <h3>Senior Secondary</h3>
                    </div>
                </article>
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
            <div class="kw-shell kw-subject-grid">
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
