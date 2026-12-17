<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { mountReference } from './reference/news-events';
import PublishedNews from './reference/PublishedNews.vue';
const pageRoot = ref<HTMLElement | null>(null);
let dispose: (() => void) | undefined;
onMounted(() => {
    if (pageRoot.value) dispose = mountReference(pageRoot.value);
});
onBeforeUnmount(() => dispose?.());
</script>
<template>
    <Head title="News & Events" />
    <article
        v-if="$attrs.mode !== 'events'"
        ref="pageRoot"
        class="kc2-page kref-news-events"
        tabindex="-1"
    >
        <section aria-labelledby="chronicle-heading" class="kc2-hero">
            <div class="kc2-container kc2-hero__shell">
                <div class="kc2-hero__top">
                    <span class="kc2-smallline"
                        ><b></b> KEYSTONE BRITISH SCHOOLS / NEWS &amp;
                        EVENTS</span
                    ><span class="kc2-issue"
                        >THE CHRONICLE <span>— 02</span></span
                    >
                </div>
                <div class="kc2-hero__body">
                    <div class="kc2-hero__title kc2-rise">
                        <h1 id="chronicle-heading">
                            Every visit<br />leaves <em>a lesson.</em>
                        </h1>
                    </div>
                    <div class="kc2-hero__aside kc2-rise">
                        <span aria-hidden="true" class="kc2-star">✳</span>
                        <p>
                            A fresh look at learning beyond the classroom.
                            Follow our latest industry excursion, alongside
                            moments of care and discovery from the Keystone
                            community.
                        </p>
                        <a class="kc2-textlink" href="#micro-tissues"
                            >Explore our latest story
                            <span aria-hidden="true">↘</span></a
                        >
                    </div>
                </div>
                <div class="kc2-hero__bottom">
                    <span>REAL EXPERIENCES. REAL PEOPLE.</span
                    ><span class="kc2-scrollhint">SCROLL TO DISCOVER ↓</span>
                </div>
            </div>
        </section>
        <div aria-hidden="true" class="kc2-rail">
            <div class="kc2-rail__inside">
                CURIOSITY <span>✳</span> COMPASSION <span>✳</span> CONNECTION
                <span>✳</span> GROWTH <span>✳</span> CURIOSITY
                <span>✳</span> COMPASSION <span>✳</span> CONNECTION
                <span>✳</span> GROWTH <span>✳</span>
            </div>
        </div>
        <section
            id="ss3-jamb-preparation"
            class="kc2-jamb"
            aria-labelledby="jamb-preparation-title"
        >
            <div class="kc2-container kc2-jamb__inner">
                <div class="kc2-jamb__copy">
                    <p class="kc2-jamb__eyebrow">SS3 / JAMB PREPARATION</p>
                    <h2 id="jamb-preparation-title">
                        Prepare with purpose. <em>Practise with confidence.</em>
                    </h2>
                    <p>
                        SS3 students can now visit Keystone's JAMB preparatory
                        website for focused study and computer-based practice.
                    </p>
                </div>
                <div class="kc2-jamb__action">
                    <a
                        href="https://keystonebritishjambcbt.infinityfree.io/"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-describedby="jamb-link-note"
                        class="kc2-jamb__link"
                    >
                        Open JAMB Practice <span aria-hidden="true">↗</span>
                    </a>
                    <p id="jamb-link-note">
                        Separate JAMB preparation website.<br />Opens in a new
                        tab.
                    </p>
                </div>
            </div>
        </section>
        <section
            aria-labelledby="km-title"
            class="km-excursion"
            id="micro-tissues"
        >
            <div class="kc2-container">
                <div class="km-topline kc2-rise">
                    <span class="km-rule"></span
                    ><span>01 / THE LATEST FROM KEYSTONE</span
                    ><time datetime="2026-12-03">03 DECEMBER 2026</time>
                </div>
                <div class="km-intro">
                    <div class="kc2-rise">
                        <div class="km-eyebrow">
                            FIELD TRIP · REAL EXPERIENCES
                        </div>
                        <h2 id="km-title">A day inside <em>the making.</em></h2>
                    </div>
                    <div class="km-dek kc2-rise">
                        <h3>Our visit to Micro Tissues Paper Company</h3>
                        <p>
                            On 3 December 2026, Keystone students visited Micro
                            Tissues Paper Company for their termly excursion.
                            Beyond the classroom, they encountered an industrial
                            setting, saw equipment and materials up close, and
                            shared a memorable experience of learning together.
                        </p>
                        <a class="km-jumplink" href="#km-film"
                            >Watch moments from the visit
                            <span aria-hidden="true">↘</span></a
                        >
                    </div>
                </div>
                <div
                    aria-label="Photographs from the Micro Tissues excursion"
                    class="km-photo-grid"
                >
                    <figure class="km-photo km-photo--large kc2-rise">
                        <img
                            alt="Keystone students standing together with staff inside the Micro Tissues paper facility"
                            decoding="async"
                            height="1080"
                            loading="eager"
                            src="/media/phase01w/reference-ab6dd0a616d475ee.webp"
                            width="810"
                        />
                        <figcaption>
                            <span>01 / AT THE FACILITY</span
                            ><span>Micro Tissues · 03.12.2026</span>
                        </figcaption>
                    </figure>
                    <figure class="km-photo km-photo--small kc2-rise">
                        <img
                            alt="Keystone students gathered in another area of the paper facility"
                            decoding="async"
                            height="960"
                            loading="lazy"
                            src="/media/phase01w/reference-d1cbfc63ff0c981e.webp"
                            width="540"
                        />
                        <figcaption>
                            <span>02 / THE EXPERIENCE</span
                            ><span>Learning beyond the classroom</span>
                        </figcaption>
                    </figure>
                </div>
                <div class="km-footer-phrase kc2-rise">
                    <span>BEYOND THE CLASSROOM</span
                    ><strong>Curiosity doesn't stop at the school gate.</strong
                    ><span>THE KEYSTONE CHRONICLE / 2026</span>
                </div>
            </div>
            <div class="km-film" id="km-film">
                <div class="kc2-container">
                    <div class="km-film-head kc2-rise">
                        <div>
                            <p class="km-film-tag">
                                THE VIDEO JOURNAL · FIVE ORIGINAL CLIPS
                            </p>
                            <h3>The day, <em>in motion.</em></h3>
                            <p>
                                Five full-length clips from the excursion,
                                preserved in the original recording order.
                            </p>
                        </div>
                        <div class="km-film-counter">01 <span>—</span> 05</div>
                    </div>

                    <div class="km-video-grid">
                        <article class="km-video-card kc2-rise">
                            <div class="km-video-card-top">
                                <span>01 / 05</span><span>03:10</span>
                            </div>
                            <video
                                aria-label="Inside the facility. Original excursion video 1 of 5"
                                controls
                                data-video-name="Vid 20261203 120604.mp4"
                                playsinline
                                poster="/media/phase01w/reference-88bbdc9ada039625.webp"
                                preload="none"
                                src="/media/phase01w/chronicle/micro-tissues-01.mp4"
                            ></video>
                            <div class="km-video-card-bottom">
                                <h4>Inside the facility</h4>
                                <span>MICRO TISSUES EXCURSION</span>
                            </div>
                        </article>
                        <article class="km-video-card kc2-rise">
                            <div class="km-video-card-top">
                                <span>02 / 05</span><span>03:15</span>
                            </div>
                            <video
                                aria-label="A closer look at the equipment. Original excursion video 2 of 5"
                                controls
                                data-video-name="Vid2 20261203 120604.mp4"
                                playsinline
                                poster="/media/phase01w/reference-4a6e87c3877dbfdf.webp"
                                preload="none"
                                src="/media/phase01w/chronicle/micro-tissues-02.mp4"
                            ></video>
                            <div class="km-video-card-bottom">
                                <h4>A closer look at the equipment</h4>
                                <span>MICRO TISSUES EXCURSION</span>
                            </div>
                        </article>
                        <article class="km-video-card kc2-rise">
                            <div class="km-video-card-top">
                                <span>03 / 05</span><span>00:05</span>
                            </div>
                            <video
                                aria-label="A closer look. Original excursion video 3 of 5"
                                controls
                                data-video-name="Vid3 20261203 120141.mp4"
                                playsinline
                                poster="/media/phase01w/reference-da9112636ec7855c.webp"
                                preload="none"
                                src="/media/phase01w/chronicle/micro-tissues-03.mp4"
                            ></video>
                            <div class="km-video-card-bottom">
                                <h4>A closer look</h4>
                                <span>MICRO TISSUES EXCURSION</span>
                            </div>
                        </article>
                        <article class="km-video-card kc2-rise">
                            <div class="km-video-card-top">
                                <span>04 / 05</span><span>02:30</span>
                            </div>
                            <video
                                aria-label="Observing the production environment. Original excursion video 4 of 5"
                                controls
                                data-video-name="Vid4 20261203 120141.mp4"
                                playsinline
                                poster="/media/phase01w/reference-7457b1343c61d1e5.webp"
                                preload="none"
                                src="/media/phase01w/chronicle/micro-tissues-04.mp4"
                            ></video>
                            <div class="km-video-card-bottom">
                                <h4>Observing the production environment</h4>
                                <span>MICRO TISSUES EXCURSION</span>
                            </div>
                        </article>
                        <article class="km-video-card kc2-rise">
                            <div class="km-video-card-top">
                                <span>05 / 05</span><span>00:30</span>
                            </div>
                            <video
                                aria-label="Behind the scenes. Original excursion video 5 of 5"
                                controls
                                data-video-name="Vid5 20261203 121347.mp4"
                                playsinline
                                poster="/media/phase01w/reference-f6bc09e853a04b06.webp"
                                preload="none"
                                src="/media/phase01w/chronicle/micro-tissues-05.mp4"
                            ></video>
                            <div class="km-video-card-bottom">
                                <h4>Behind the scenes</h4>
                                <span>MICRO TISSUES EXCURSION</span>
                            </div>
                        </article>
                    </div>
                    <p class="km-film-note">
                        Web-ready versions of all five clips are available in
                        the video package. The original recordings are
                        unchanged. If opening only this HTML file, use Choose
                        video files to play the originals from your device.
                    </p>
                </div>
            </div>
        </section>
        <section
            aria-labelledby="community-title"
            class="kc2-story kc2-story--one"
            id="stories"
        >
            <div class="kc2-container kc2-story__grid">
                <div class="kc2-media kc2-rise">
                    <div aria-hidden="true" class="kc2-media__corner"></div>
                    <figure>
                        <img
                            alt="A group of children together during Keystone's orphanage-home visit"
                            decoding="async"
                            height="658"
                            loading="eager"
                            src="/media/phase01w/reference-a5b5ed2c63272add.webp"
                            width="904"
                        />
                        <figcaption>
                            <span>02</span> A VISIT THAT MATTERS
                        </figcaption>
                    </figure>
                </div>
                <div class="kc2-story__copy kc2-rise">
                    <p class="kc2-kicker">
                        <span>02 / COMMUNITY &amp; CARE</span
                        ><span class="kc2-rule"></span> FROM OUR ARCHIVE
                    </p>
                    <h2 id="community-title">
                        Where kindness<br />becomes <em>a lesson.</em>
                    </h2>
                    <p class="kc2-lead">
                        Our visit to an orphanage home reminds us that growing
                        up is about more than what we learn in books.
                    </p>
                    <p>
                        Meeting people, sharing time and seeing life from
                        another perspective are experiences that stay with
                        students beyond the school day. This moment is part of
                        Keystone's story of community and care.
                    </p>
                    <a class="kc2-forward" href="#pharmacy-excursion"
                        >Discover the next story
                        <span aria-hidden="true">↗</span></a
                    >
                </div>
            </div>
        </section>
        <section
            aria-labelledby="excursion-title"
            class="kc2-story kc2-story--two"
            id="pharmacy-excursion"
        >
            <div class="kc2-container kc2-story__grid">
                <div class="kc2-story__copy kc2-rise">
                    <p class="kc2-kicker">
                        <span>03 / EXCURSION &amp; DISCOVERY</span
                        ><span class="kc2-rule"></span> FROM OUR ARCHIVE
                    </p>
                    <h2 id="excursion-title">
                        Curiosity,<br /><em>out in the world.</em>
                    </h2>
                    <p class="kc2-lead">
                        A closer look at the pharmaceutical industry gave
                        students a chance to encounter learning beyond the
                        classroom.
                    </p>
                    <p>
                        In their laboratory coats and hair coverings, our
                        learners explored a professional setting connected to
                        science and health. It is one of the experiences that
                        makes learning memorable.
                    </p>
                    <div class="kc2-video-intro">
                        <span aria-hidden="true" class="kc2-video-dot"></span>
                        <div>
                            <strong>A moment from the excursion</strong
                            ><span>Short original video · 7 seconds</span>
                        </div>
                    </div>
                </div>
                <div class="kc2-media kc2-media--pharma kc2-rise">
                    <figure>
                        <img
                            alt="Keystone students wearing protective coats and blue hair coverings during a pharmaceutical industry excursion"
                            decoding="async"
                            height="768"
                            loading="lazy"
                            src="/media/phase01w/reference-450c4d9e02993242.webp"
                            width="1020"
                        />
                        <figcaption>
                            <span>03</span> LEARNING BEYOND THE CLASSROOM
                        </figcaption>
                    </figure>
                    <div class="kc2-video">
                        <video
                            aria-label="Brief video from the pharmaceutical excursion"
                            controls
                            playsinline
                            poster="/media/phase01w/reference-c28f833ba32e8cdc.webp"
                            preload="metadata"
                        >
                            <source
                                src="/media/phase01w/reference-4ecc3fbf8ce3a772.mp4"
                                type="video/mp4"
                            />
                            Your browser does not support video playback.
                        </video>
                    </div>
                </div>
            </div>
        </section>
        <section class="kc2-closing">
            <div class="kc2-container kc2-closing__inner">
                <span>THE KEYSTONE CHRONICLE</span>
                <p>
                    Every picture has a story.<br /><em
                        >Every experience, a purpose.</em
                    >
                </p>
                <a href="/school-life"
                    >Discover student life <span aria-hidden="true">↗</span></a
                >
            </div>
        </section>
    </article>
    <PublishedNews v-bind="$attrs as any" />
</template>
<style src="../../../css/keystone-reference-news-events.css"></style>
