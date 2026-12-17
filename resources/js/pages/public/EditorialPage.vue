<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import editorialPages from '@/data/keystoneEditorial.json';
import '../../../css/keystone-editorial.css';

const props = defineProps<{ page: string }>();
type EditorialKey = keyof typeof editorialPages;
const keys = Object.keys(editorialPages) as EditorialKey[];
const selectedPage = computed(() =>
    keys.includes(props.page as EditorialKey)
        ? editorialPages[props.page as EditorialKey]
        : editorialPages.discover,
);
const relatedPages = computed(() =>
    selectedPage.value.related.map(
        (key: string) => editorialPages[key as EditorialKey],
    ),
);
const showMedia = computed(
    () =>
        selectedPage.value.key === 'discover' ||
        selectedPage.value.key === 'life',
);
const revealTarget = ref<HTMLElement | null>(null);
let revealObserver: IntersectionObserver | null = null;

onMounted(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const target = revealTarget.value;
    if (!target || !('IntersectionObserver' in window)) return;
    const elements = Array.from(
        target.querySelectorAll<HTMLElement>('[data-ep-reveal]'),
    );
    if (!elements.length) return;
    revealObserver = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in-view');
                    revealObserver?.unobserve(entry.target);
                }
            }
        },
        { threshold: 0.12, rootMargin: '0px 0px -35px 0px' },
    );
    elements.forEach((element) => revealObserver?.observe(element));
});
onBeforeUnmount(() => revealObserver?.disconnect());
</script>

<template>
    <Head :title="`${selectedPage.title} | Keystone British Schools`">
        <meta name="description" :content="selectedPage.subtitle" />
    </Head>
    <article ref="revealTarget" class="kp-ep" :data-page="selectedPage.key">
        <section
            class="kp-ep__hero"
            :aria-labelledby="'ep-title-' + selectedPage.key"
        >
            <img
                class="kp-ep__hero-image"
                :src="selectedPage.hero"
                :alt="selectedPage.heroAlt"
                fetchpriority="high"
            />
            <div class="kp-ep__hero-shade" aria-hidden="true"></div>
            <div class="kp-ep__hero-inner">
                <div class="kp-ep__breadcrumbs">
                    <Link href="/">Home</Link><span aria-hidden="true">/</span
                    ><span>{{ selectedPage.kicker }}</span>
                </div>
                <p class="kp-ep__eyebrow kp-ep__eyebrow--white">
                    <span
                        class="kp-ep__eyebrow-marker"
                        aria-hidden="true"
                    ></span
                    >{{ selectedPage.kicker }}
                </p>
                <h1 :id="'ep-title-' + selectedPage.key">
                    {{ selectedPage.title
                    }}<span class="kp-ep__hero-end">.</span>
                </h1>
                <p class="kp-ep__hero-subtitle">{{ selectedPage.subtitle }}</p>
                <div class="kp-ep__hero-actions">
                    <a
                        href="#the-experience"
                        class="kp-ep__button kp-ep__button--glass"
                        >Discover the experience
                        <span aria-hidden="true">↗</span></a
                    ><Link
                        href="/admissions/plan-your-visit"
                        class="kp-ep__textlink"
                        >Plan a visit <span aria-hidden="true">↗</span></Link
                    >
                </div>
            </div>
            <div class="kp-ep__hero-caption">
                <span>KEYSTONE / OWERRI, NIGERIA</span
                ><span>SCROLL TO DISCOVER ↓</span>
            </div>
        </section>

        <nav class="kp-ep__chapters-nav" aria-label="On this page">
            <div class="kp-ep__shell kp-ep__chapters-nav-inner">
                <span class="kp-ep__chapters-nav-label">EXPLORE</span>
                <a
                    v-for="(chapter, index) in selectedPage.chapters"
                    :key="chapter.title"
                    :href="`#chapter-${index + 1}`"
                    ><small>0{{ index + 1 }}</small> {{ chapter.title }}</a
                >
                <a class="kp-ep__chapters-nav-cta" href="#questions"
                    >Questions <span aria-hidden="true">↗</span></a
                >
            </div>
        </nav>

        <section
            id="the-experience"
            class="kp-ep__opening kp-ep__shell"
            aria-labelledby="ep-introduction"
            data-ep-reveal
        >
            <div class="kp-ep__opening-kicker">
                <span class="kp-ep__small-rule"></span
                ><span>THE KEYSTONE PERSPECTIVE</span>
            </div>
            <div class="kp-ep__opening-main">
                <h2 id="ep-introduction">{{ selectedPage.introTitle }}</h2>
                <div class="kp-ep__opening-prose">
                    <p>{{ selectedPage.introBody }}</p>
                    <span class="kp-ep__opening-emblem" aria-hidden="true"
                        >✳</span
                    >
                </div>
            </div>
        </section>

        <section class="kp-ep__facts" aria-label="Explore the priorities">
            <div class="kp-ep__shell kp-ep__facts-inner">
                <div
                    v-for="(fact, index) in selectedPage.stats"
                    :key="index"
                    class="kp-ep__fact"
                    data-ep-reveal
                >
                    <span class="kp-ep__fact-number">0{{ index + 1 }}</span
                    ><strong>{{ fact.value }}</strong
                    ><span>{{ fact.label }}</span>
                </div>
            </div>
        </section>

        <section class="kp-ep__chapters" aria-label="In detail">
            <article
                v-for="(chapter, index) in selectedPage.chapters"
                :id="`chapter-${index + 1}`"
                :key="chapter.title"
                class="kp-ep__chapter"
                :class="{ 'kp-ep__chapter--reverse': index % 2 === 1 }"
            >
                <div class="kp-ep__chapter-image-wrap" data-ep-reveal>
                    <img
                        :src="chapter.image"
                        :alt="chapter.alt"
                        loading="lazy"
                    /><span class="kp-ep__image-index"
                        >KEYSTONE / 0{{ index + 1 }}</span
                    >
                </div>
                <div class="kp-ep__chapter-copy" data-ep-reveal>
                    <p class="kp-ep__eyebrow">{{ chapter.eyebrow }}</p>
                    <h2>{{ chapter.title }}</h2>
                    <p class="kp-ep__chapter-text">{{ chapter.body }}</p>
                    <ul class="kp-ep__points">
                        <li v-for="point in chapter.points" :key="point">
                            <span aria-hidden="true">↗</span>{{ point }}
                        </li>
                    </ul>
                </div>
            </article>
        </section>

        <section
            v-if="showMedia"
            class="kp-ep__media"
            aria-labelledby="ep-media-heading"
        >
            <div class="kp-ep__shell kp-ep__media-grid">
                <div class="kp-ep__media-intro" data-ep-reveal>
                    <p class="kp-ep__eyebrow kp-ep__eyebrow--white">
                        A CLOSER LOOK / REAL SCHOOL FOOTAGE
                    </p>
                    <h2 id="ep-media-heading">
                        See the spaces.<br /><em>Feel the place.</em>
                    </h2>
                    <p>
                        These short video clips were supplied by the school for
                        local design review. Confirm media clearance before
                        public launch.
                    </p>
                    <Link
                        href="/admissions/plan-your-visit"
                        class="kp-ep__button kp-ep__button--outline"
                        >Plan a visit <span aria-hidden="true">↗</span></Link
                    >
                </div>
                <div class="kp-ep__reels">
                    <figure>
                        <video
                            controls
                            playsinline
                            preload="metadata"
                            poster="/media/editorial/classroom-still.webp"
                        >
                            <source
                                src="/media/editorial/classroom-tour.mp4"
                                type="video/mp4"
                            />
                        </video>
                        <figcaption>01 / Classroom spaces</figcaption>
                    </figure>
                    <figure>
                        <video
                            controls
                            playsinline
                            preload="metadata"
                            poster="/media/editorial/campus-tour-still.webp"
                        >
                            <source
                                src="/media/editorial/campus-exterior-tour.mp4"
                                type="video/mp4"
                            />
                        </video>
                        <figcaption>02 / Campus exterior</figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <section
            id="questions"
            class="kp-ep__faq kp-ep__shell"
            aria-labelledby="ep-faq-heading"
        >
            <div class="kp-ep__faq-header" data-ep-reveal>
                <p class="kp-ep__eyebrow">GOOD QUESTIONS / CLEAR ANSWERS</p>
                <h2 id="ep-faq-heading">
                    What you might<br /><em>want to know.</em>
                </h2>
                <p>
                    We only publish details confirmed by the school. Please ask
                    about anything not yet listed.
                </p>
            </div>
            <div class="kp-ep__faq-items" data-ep-reveal>
                <details v-for="(item, index) in selectedPage.faq" :key="index">
                    <summary>
                        <span>0{{ index + 1 }}</span
                        >{{ item.question
                        }}<span class="kp-ep__faq-plus" aria-hidden="true"
                            >+</span
                        >
                    </summary>
                    <p>{{ item.answer }}</p>
                </details>
            </div>
        </section>

        <section
            class="kp-ep__invitation"
            aria-labelledby="ep-next"
            data-ep-reveal
        >
            <div class="kp-ep__shell kp-ep__invitation-inner">
                <div>
                    <p class="kp-ep__eyebrow kp-ep__eyebrow--white">
                        A PERSONAL INVITATION
                    </p>
                    <h2 id="ep-next">{{ selectedPage.ctaTitle }}</h2>
                    <p>{{ selectedPage.ctaBody }}</p>
                </div>
                <div class="kp-ep__invitation-actions">
                    <Link
                        href="/admissions/enquiry"
                        class="kp-ep__button kp-ep__button--light"
                        >Begin an admissions enquiry
                        <span aria-hidden="true">↗</span></Link
                    ><Link
                        href="/admissions/plan-your-visit"
                        class="kp-ep__textlink"
                        >Plan a visit <span aria-hidden="true">↗</span></Link
                    >
                </div>
            </div>
        </section>

        <section
            class="kp-ep__next kp-ep__shell"
            aria-labelledby="ep-explore-more"
        >
            <div class="kp-ep__next-header">
                <p class="kp-ep__eyebrow">MORE TO DISCOVER</p>
                <h2 id="ep-explore-more">Keep exploring Keystone.</h2>
            </div>
            <div class="kp-ep__next-grid">
                <Link
                    v-for="(related, index) in relatedPages"
                    :key="related.key"
                    :href="related.url"
                    class="kp-ep__next-card"
                    ><span>0{{ index + 1 }} / EXPLORE</span
                    ><strong>{{ related.title }}</strong
                    ><span aria-hidden="true">↗</span></Link
                >
            </div>
            <Link href="/school-life" class="kp-ep__archive"
                >Visit School Life stories
                <span aria-hidden="true">↗</span></Link
            >
        </section>
    </article>
</template>
