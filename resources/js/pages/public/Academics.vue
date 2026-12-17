<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { mountReference } from './reference/academics';
const pageRoot = ref<HTMLElement | null>(null);
let dispose: (() => void) | undefined;
onMounted(() => {
    if (pageRoot.value) dispose = mountReference(pageRoot.value);
});
onBeforeUnmount(() => dispose?.());
</script>
<template>
    <Head title="Academics" />
    <article ref="pageRoot" class="ka-page kref-academics">
        <section
            class="ka-hero"
            aria-labelledby="academics-heading"
            id="academics-top"
        >
            <div class="ka-hero__copy">
                <p class="ka-kicker ka-reveal">
                    <span class="ka-kicker__dash"></span> KEYSTONE BRITISH
                    SCHOOLS <span class="ka-slash">/</span> ACADEMICS
                </p>
                <h1 class="ka-hero__title ka-reveal" id="academics-heading">
                    A mind<br />in <em>motion.</em>
                </h1>
                <p class="ka-hero__lead ka-reveal">
                    An education built around curiosity, character and the
                    courage to try. Here, learning is something students
                    <strong>do</strong>—not simply something they watch.
                </p>
                <div class="ka-hero__buttons ka-reveal">
                    <a class="ka-button ka-button--blue" href="#pathways"
                        >Discover our learning pathways
                        <span aria-hidden="true">↗</span></a
                    ><a class="ka-button-text" href="#learning-in-action"
                        >See learning in action
                        <span aria-hidden="true">↘</span></a
                    >
                </div>
                <div class="ka-hero__bottom ka-reveal">
                    <span>THE ACADEMIC EXPERIENCE</span
                    ><span>07 — 12 &nbsp; / &nbsp; JUNIOR & SENIOR SCHOOL</span>
                </div>
            </div>
            <div
                class="ka-hero__visual"
                aria-label="Keystone students together"
            >
                <div class="ka-hero__image-wrap">
                    <img
                        src="/media/phase01w/students-studio.webp"
                        alt="Group of Keystone students in their red, black and white school outfits"
                        width="2048"
                        height="1365"
                        fetchpriority="high"
                        decoding="async"
                    />
                </div>
                <div class="ka-hero__corner">
                    <span class="ka-hero__circle" aria-hidden="true">↗</span>
                    <div>
                        <strong>EVERY STUDENT.</strong
                        ><span>MORE ROOM TO GROW.</span>
                    </div>
                </div>
                <div class="ka-hero__vertical">
                    THE POWER OF POSSIBILITY &nbsp;—&nbsp; 01 / 04
                </div>
            </div>
            <div class="ka-scroll-cue">
                <span>KEEP EXPLORING</span
                ><span class="ka-scroll-cue__line" aria-hidden="true"></span
                ><span>SCROLL TO EXPERIENCE <b aria-hidden="true">↓</b></span>
            </div>
        </section>

        <section class="ka-statement" aria-labelledby="statement-heading">
            <div class="ka-statement__aside ka-reveal">
                <span class="ka-section-num">01 — THE APPROACH</span>
                <div class="ka-statement__mark" aria-hidden="true">✳</div>
            </div>
            <div class="ka-statement__main">
                <h2 id="statement-heading" class="ka-reveal">
                    Great learning<br />doesn't stand <em>still.</em>
                </h2>
                <div class="ka-statement__row">
                    <p class="ka-reveal">
                        At Keystone, meaningful learning joins a strong academic
                        foundation with the confidence to ask, explore, make,
                        reflect and begin again.
                    </p>
                    <p class="ka-reveal">
                        Our approach makes room for subject knowledge, practical
                        skills and the personal growth that shapes young people
                        beyond the classroom.
                    </p>
                </div>
            </div>
        </section>

        <section
            class="ka-pathways"
            id="pathways"
            aria-labelledby="pathways-heading"
        >
            <div class="ka-pathways__top">
                <p class="ka-label ka-reveal">02 / THE JOURNEY</p>
                <div class="ka-pathways__head">
                    <h2 class="ka-reveal" id="pathways-heading">
                        Growing minds.<br /><em>New horizons.</em>
                    </h2>
                    <p class="ka-reveal">
                        From confident foundations to deeper exploration, each
                        stage of learning opens the next door.
                    </p>
                </div>
            </div>
            <div class="ka-pathways__grid">
                <div
                    class="ka-pathways__items"
                    aria-label="Explore learning pathways"
                >
                    <button
                        class="ka-pathway is-active"
                        type="button"
                        data-pathway="junior"
                        aria-pressed="true"
                    >
                        <span class="ka-pathway__number">01</span
                        ><span class="ka-pathway__body"
                            ><strong>Junior School</strong
                            ><small>GRADES 7–9 · FIND YOUR FOUNDATION</small
                            ><span class="ka-pathway__description"
                                >Explore essential subjects, strengthen
                                understanding and develop the confidence to ask
                                better questions.</span
                            ></span
                        ><span class="ka-pathway__arrow" aria-hidden="true"
                            >↗</span
                        >
                    </button>
                    <button
                        class="ka-pathway"
                        type="button"
                        data-pathway="senior"
                        aria-pressed="false"
                    >
                        <span class="ka-pathway__number">02</span
                        ><span class="ka-pathway__body"
                            ><strong>Senior School</strong
                            ><small>GRADES 10–12 · THINK FURTHER</small
                            ><span class="ka-pathway__description"
                                >Engage more deeply with disciplines,
                                independent study and preparation for
                                opportunities ahead.</span
                            ></span
                        ><span class="ka-pathway__arrow" aria-hidden="true"
                            >↗</span
                        >
                    </button>
                    <button
                        class="ka-pathway"
                        type="button"
                        data-pathway="digital"
                        aria-pressed="false"
                    >
                        <span class="ka-pathway__number">03</span
                        ><span class="ka-pathway__body"
                            ><strong>Digital & Creative Learning</strong
                            ><small>IDEAS · TOOLS · REAL WORK</small
                            ><span class="ka-pathway__description"
                                >Translate curiosity into digital skills, design
                                thinking and work students can actually
                                show.</span
                            ></span
                        ><span class="ka-pathway__arrow" aria-hidden="true"
                            >↗</span
                        >
                    </button>
                </div>
                <div class="ka-pathways__display" aria-live="polite">
                    <div class="ka-pathways__photo">
                        <img
                            id="pathway-image"
                            src="/media/phase01w/campus.webp"
                            alt="Keystone school campus building"
                            width="2048"
                            height="1152"
                            loading="lazy"
                        />
                    </div>
                    <div class="ka-pathways__overlay">
                        <span id="pathway-index">PATHWAY 01 / 03</span>
                        <div>
                            <strong id="pathway-heading"
                                >Where strong foundations begin.</strong
                            >
                            <p id="pathway-text">
                                A balanced beginning: core learning, growing
                                confidence and a willingness to explore.
                            </p>
                        </div>
                    </div>
                    <div class="ka-pathways__progress">
                        <span id="pathway-progress"></span>
                    </div>
                </div>
            </div>
            <div class="ka-pathways__bottom">
                <span>THREE PERSPECTIVES. ONE SHARED PURPOSE.</span
                ><span
                    >CLICK A PATHWAY TO EXPLORE
                    <b aria-hidden="true">↗</b></span
                >
            </div>
        </section>

        <section
            class="ka-video-section"
            id="learning-in-action"
            aria-labelledby="video-heading"
        >
            <div class="ka-video-section__header">
                <p class="ka-label ka-label--dark ka-reveal">
                    03 / ACADEMICS IN ACTION
                </p>
                <h2 class="ka-reveal" id="video-heading">
                    Less watching.<br /><em>More making.</em>
                </h2>
                <p class="ka-reveal">
                    Learning comes alive when students have the space to
                    practise. Watch a real moment of students working with
                    digital tools at Keystone.
                </p>
            </div>
            <div class="ka-film-shell ka-reveal">
                <div class="ka-film-glow" aria-hidden="true"></div>
                <div class="ka-film">
                    <video
                        id="academicsFilm"
                        poster="/media/phase01w/film-poster.jpg"
                        preload="metadata"
                        playsinline
                        muted
                        loop
                        aria-label="Real Keystone students practising digital skills on their laptops"
                    >
                        <source
                            src="/media/phase01w/keystone-classroom-film.mp4"
                            type="video/mp4"
                        />
                        Your browser does not support embedded video.
                    </video>
                    <div class="ka-film__top">
                        <span
                            ><i class="ka-rec-dot" aria-hidden="true"></i>
                            KEYSTONE / LEARNING LAB</span
                        ><span>ACTUAL SCHOOL FOOTAGE</span>
                    </div>
                    <button
                        class="ka-film__play"
                        type="button"
                        id="filmToggle"
                        aria-label="Play video"
                    >
                        <span class="ka-film__icon" aria-hidden="true">▶</span
                        ><span class="ka-film__word">PLAY FILM</span>
                    </button>
                    <div class="ka-film__bottom">
                        <span>WHEN IDEAS BECOME SKILLS</span
                        ><span>HD FILM · DESIGNED FOR CLARITY</span>
                    </div>
                </div>
            </div>
            <div class="ka-film-footnote">
                <span>REAL MOMENTS, REAL STUDENTS.</span
                ><span>FILMED AT KEYSTONE BRITISH SCHOOLS.</span>
            </div>
        </section>

        <section
            class="ka-disciplines"
            id="disciplines"
            aria-labelledby="disciplines-heading"
        >
            <div class="ka-disciplines__header">
                <div>
                    <p class="ka-label ka-label--dark ka-reveal">
                        04 / WHERE CURIOSITY LEADS
                    </p>
                    <h2 class="ka-reveal" id="disciplines-heading">
                        Many subjects.<br /><em>One bigger picture.</em>
                    </h2>
                </div>
                <div class="ka-disciplines__nav">
                    <p>
                        Move across the subjects that shape a well-rounded
                        education.
                    </p>
                    <div>
                        <button
                            type="button"
                            id="subjectsPrev"
                            aria-label="Scroll subjects left"
                        >
                            ←</button
                        ><button
                            type="button"
                            id="subjectsNext"
                            aria-label="Scroll subjects right"
                        >
                            →
                        </button>
                    </div>
                </div>
            </div>
            <div
                class="ka-subject-track"
                id="subjectTrack"
                tabindex="0"
                role="region"
                aria-label="Academic subject areas, horizontally scrollable"
            >
                <article class="ka-subject ka-subject--science">
                    <img
                        class="ka-subject__art"
                        src="/media/optimized/phase01w/subjects/01-science-discovery.webp"
                        alt="Science & Discovery. Observe. Question. Experiment."
                        loading="lazy"
                        decoding="async"
                    />
                </article>
                <article class="ka-subject ka-subject--math">
                    <img
                        class="ka-subject__art"
                        src="/media/optimized/phase01w/subjects/02-mathematics-logic.webp"
                        alt="Mathematics & Logic. Make sense of complex ideas."
                        loading="lazy"
                        decoding="async"
                    />
                </article>
                <article class="ka-subject ka-subject--language">
                    <img
                        class="ka-subject__art"
                        src="/media/optimized/phase01w/subjects/03-language-literature.webp"
                        alt="Language & Literature. Find your voice and use it well."
                        loading="lazy"
                        decoding="async"
                    />
                </article>
                <article class="ka-subject ka-subject--digital">
                    <img
                        class="ka-subject__art"
                        src="/media/optimized/phase01w/subjects/04-digital-technology.webp"
                        alt="Digital Technology. Think, build and communicate digitally."
                        loading="lazy"
                        decoding="async"
                    />
                </article>
                <article class="ka-subject ka-subject--human">
                    <img
                        class="ka-subject__art"
                        src="/media/optimized/phase01w/subjects/05-people-society.webp"
                        alt="People & Society. See the world with perspective."
                        loading="lazy"
                        decoding="async"
                    />
                </article>
                <article class="ka-subject ka-subject--art">
                    <img
                        class="ka-subject__art"
                        src="/media/optimized/phase01w/subjects/06-arts-design.webp"
                        alt="Arts & Design. Put imagination to work."
                        loading="lazy"
                        decoding="async"
                    />
                </article>
            </div>
            <div class="ka-subject-caption">
                <span>SWIPE OR USE THE ARROWS <b aria-hidden="true">↗</b></span
                ><span id="subjectCounter">01 — 06</span>
            </div>
        </section>

        <section class="ka-next" aria-labelledby="next-heading">
            <p class="ka-label ka-label--dark">THE JOURNEY CONTINUES</p>
            <h2 id="next-heading">
                See the school<br /><em>behind the learning.</em>
            </h2>
            <div class="ka-next__buttons">
                <a class="ka-button ka-button--blue" href="/the-school"
                    >Enter The School <span aria-hidden="true">↗</span></a
                ><a class="ka-button-text" href="/"
                    >Return to Discovery <span aria-hidden="true">↑</span></a
                >
            </div>
            <div class="ka-next__ghost" aria-hidden="true">KEYSTONE</div>
        </section>
    </article>
</template>
<style src="../../../css/keystone-reference-academics.css"></style>
