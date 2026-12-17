<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { mountReference } from './reference/school-life';
import PublishedSchoolLife from './reference/PublishedSchoolLife.vue';
const pageRoot = ref<HTMLElement | null>(null);
let dispose: (() => void) | undefined;
onMounted(() => {
    if (pageRoot.value) dispose = mountReference(pageRoot.value);
});
onBeforeUnmount(() => dispose?.());
</script>
<template>
    <Head title="Student Life" />
    <article ref="pageRoot" class="sl-page kref-school-life">
        <section class="sl-hero-editorial" aria-labelledby="sl-title">
            <h1 class="sl-hero-editorial__sr" id="sl-title">
                Life, in full colour. — Student Life at Keystone British Schools
            </h1>
            <picture class="sl-hero-editorial__picture">
                <img
                    class="sl-hero-editorial__image"
                    src="/media/optimized/phase01w/student-life-editorial-hero.webp"
                    width="1672"
                    height="941"
                    loading="eager"
                    fetchpriority="high"
                    decoding="async"
                    alt="Life, in full colour — Keystone Student Life. A smiling student in a red headscarf against Keystone blue and gold, with the Keystone crest softly traced behind her."
                />
            </picture>
            <div class="sl-hero-editorial__mobile-copy">
                <span class="sl-eyebrow"
                    >KEYSTONE BRITISH SCHOOLS / STUDENT LIFE</span
                >
                <h2>Life, <em>in full</em> colour.</h2>
                <p>Real students. Real moments. A vibrant school life.</p>
            </div>
            <div class="sl-hero-editorial__actions">
                <a class="sl-action" href="#gallery"
                    >Explore our moments <span aria-hidden="true">↗</span></a
                ><a class="sl-text-link" href="#the-reel"
                    >See life in motion ↓</a
                >
            </div>
        </section>
        <div aria-hidden="true" class="sl-motion-strip">
            <div class="sl-motion-strip__track">
                <span>FRIENDSHIP</span><span class="dot">✳</span>
                <span>DISCOVERY</span><span class="dot">✳</span>
                <span>CREATIVITY</span><span class="dot">✳</span>
                <span>BELONGING</span><span class="dot">✳</span>
                <span>CELEBRATION</span><span class="dot">✳</span>
                <span>TOGETHER</span><span class="dot">✳</span
                ><span>FRIENDSHIP</span><span class="dot">✳</span>
                <span>DISCOVERY</span><span class="dot">✳</span>
                <span>CREATIVITY</span><span class="dot">✳</span>
                <span>BELONGING</span><span class="dot">✳</span>
                <span>CELEBRATION</span><span class="dot">✳</span>
                <span>TOGETHER</span><span class="dot">✳</span>
            </div>
        </div>
        <section
            aria-labelledby="sl-intro-title"
            class="sl-intro"
            id="our-approach"
        >
            <div>
                <span class="sl-eyebrow sl-reveal"
                    >01 / BEYOND THE TIMETABLE</span
                >
                <h2 class="sl-reveal" id="sl-intro-title">
                    More than<br /><em>a school day.</em>
                </h2>
                <p class="sl-reveal">
                    The classroom matters. So do the conversations between
                    lessons, the joy of trying something new, the moments of
                    teamwork and the friendships that carry us forward.
                </p>
                <p class="sl-reveal">
                    School life at Keystone brings learning and community
                    together—academically, socially, emotionally and beyond.
                </p>
                <div class="sl-intro__small sl-reveal">
                    Seen through our own photographs
                </div>
            </div>
            <figure class="sl-intro__photo sl-reveal">
                <img
                    alt="Every day, a new story — Keystone British Schools photograph"
                    decoding="async"
                    height="329"
                    loading="lazy"
                    src="/media/phase01w/school-life/17-classmates-together.png"
                    width="452"
                />
            </figure>
        </section>
        <section class="sl-reel" id="the-reel" aria-labelledby="sl-reel-title">
            <div class="sl-reel__head">
                <div>
                    <span class="sl-eyebrow sl-reveal">02 / IN THE MOMENT</span>
                    <h2 class="sl-reveal" id="sl-reel-title">
                        The days<br /><em>in between.</em>
                    </h2>
                </div>
                <div class="sl-reel__aside sl-reveal">
                    <p>All 81 moments, moving together in an endless loop.</p>
                </div>
            </div>
            <div class="sl-reel__lane" aria-label="Moving school photographs">
                <div class="sl-reel__track">
                    <div class="sl-reel__group">
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/01-choir-community.png"
                                alt="Shared spirit — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Shared spirit</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/03-friendship-portrait-full.webp"
                                alt="A picture of belonging — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="2048"
                                height="1365"
                            /><span>A picture of belonging</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/05-computer-workshop.png"
                                alt="Learning by doing — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Learning by doing</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/07-discovery-at-work.png"
                                alt="An idea takes shape — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>An idea takes shape</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/09-school-friends.png"
                                alt="The friends we make — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The friends we make</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/11-student-community.png"
                                alt="Better together — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Better together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/13-special-gathering.png"
                                alt="Together for the moment — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Together for the moment</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/15-achievement-day.png"
                                alt="A moment to celebrate — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A moment to celebrate</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/17-classmates-together.png"
                                alt="Every day, a new story — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Every day, a new story</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/19-formal-school-occasion.png"
                                alt="Dressed for the moment — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Dressed for the moment</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/21-collective-environmental-action.png"
                                alt="One community, one planet — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>One community, one planet</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/23-environmental-awareness.png"
                                alt="Small actions, shared purpose — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Small actions, shared purpose</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/25-learning-together-indoors.png"
                                alt="Listening, learning, together — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Listening, learning, together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/27-approved-hairstyles-guide.png"
                                alt="The details of school life — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="494"
                                height="329"
                            /><span>The details of school life</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/29-team-spirit-track.png"
                                alt="Together on the field — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Together on the field</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/31-coaches-and-team.png"
                                alt="The team around the game — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The team around the game</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/33-ready-for-the-match.png"
                                alt="Ready, set, together — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Ready, set, together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/35-first-learning-milestones.png"
                                alt="Small hands, big beginnings — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Small hands, big beginnings</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/37-digital-learning-together.png"
                                alt="Learning, side by side — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Learning, side by side</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/39-student-event-portrait.png"
                                alt="A moment in the spotlight — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A moment in the spotlight</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/41-between-school-moments.png"
                                alt="The moments in between — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The moments in between</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/43-festive-group-portrait.png"
                                alt="Season of smiles — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Season of smiles</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/45-sharing-a-table.png"
                                alt="The joy of being together — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The joy of being together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/47-generations-together.png"
                                alt="A moment to treasure — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A moment to treasure</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/49-community-portrait.png"
                                alt="A smile worth keeping — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="532"
                            /><span>A smile worth keeping</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/51-papilo-football-stage.png"
                                alt="Papilo on the world stage — editorial football reference image"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Papilo on the world stage</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/53-young-football-dreamer.png"
                                alt="The dream starts somewhere — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The dream starts somewhere</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/55-shared-meal-outdoors.png"
                                alt="Together at the table — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Together at the table</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/57-digital-learning-team.png"
                                alt="We made something — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>We made something</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/59-technology-work-on-display.png"
                                alt="A screen full of possibilities — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A screen full of possibilities</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/61-student-leadership-portrait.png"
                                alt="Growing in confidence — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Growing in confidence</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/63-conversation-over-lunch.png"
                                alt="Time to catch up — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Time to catch up</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/65-lunch-and-laughter.png"
                                alt="Shared moments — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Shared moments</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/67-visiting-day-familiar-faces.png"
                                alt="Welcome to our Visiting Day — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Welcome to our Visiting Day</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/69-visiting-day-together.png"
                                alt="The joy of coming together — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The joy of coming together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/71-visiting-day-moments.png"
                                alt="A day of connection — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A day of connection</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/73-girls-in-blue.png"
                                alt="Friends in blue — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Friends in blue</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/75-school-outing-group.png"
                                alt="Moments beyond the classroom — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Moments beyond the classroom</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/77-friends-at-market-square.png"
                                alt="A smile along the way — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A smile along the way</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/79-market-square-memories.png"
                                alt="Another picture to keep — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Another picture to keep</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/81-joy-in-the-courtyard.png"
                                alt="A cheerful group of Keystone pupils gathered together outdoors — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Joy in the courtyard</span>
                        </div>
                    </div>
                    <div class="sl-reel__group" aria-hidden="true">
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/01-choir-community.png"
                                alt="Shared spirit — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Shared spirit</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/03-friendship-portrait-full.webp"
                                alt="A picture of belonging — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="2048"
                                height="1365"
                            /><span>A picture of belonging</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/05-computer-workshop.png"
                                alt="Learning by doing — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Learning by doing</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/07-discovery-at-work.png"
                                alt="An idea takes shape — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>An idea takes shape</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/09-school-friends.png"
                                alt="The friends we make — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The friends we make</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/11-student-community.png"
                                alt="Better together — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Better together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/13-special-gathering.png"
                                alt="Together for the moment — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Together for the moment</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/15-achievement-day.png"
                                alt="A moment to celebrate — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A moment to celebrate</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/17-classmates-together.png"
                                alt="Every day, a new story — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Every day, a new story</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/19-formal-school-occasion.png"
                                alt="Dressed for the moment — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Dressed for the moment</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/21-collective-environmental-action.png"
                                alt="One community, one planet — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>One community, one planet</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/23-environmental-awareness.png"
                                alt="Small actions, shared purpose — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Small actions, shared purpose</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/25-learning-together-indoors.png"
                                alt="Listening, learning, together — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Listening, learning, together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/27-approved-hairstyles-guide.png"
                                alt="The details of school life — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="494"
                                height="329"
                            /><span>The details of school life</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/29-team-spirit-track.png"
                                alt="Together on the field — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Together on the field</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/31-coaches-and-team.png"
                                alt="The team around the game — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The team around the game</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/33-ready-for-the-match.png"
                                alt="Ready, set, together — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Ready, set, together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/35-first-learning-milestones.png"
                                alt="Small hands, big beginnings — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Small hands, big beginnings</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/37-digital-learning-together.png"
                                alt="Learning, side by side — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Learning, side by side</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/39-student-event-portrait.png"
                                alt="A moment in the spotlight — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A moment in the spotlight</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/41-between-school-moments.png"
                                alt="The moments in between — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The moments in between</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/43-festive-group-portrait.png"
                                alt="Season of smiles — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Season of smiles</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/45-sharing-a-table.png"
                                alt="The joy of being together — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The joy of being together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/47-generations-together.png"
                                alt="A moment to treasure — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A moment to treasure</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/49-community-portrait.png"
                                alt="A smile worth keeping — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="532"
                            /><span>A smile worth keeping</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/51-papilo-football-stage.png"
                                alt="Papilo on the world stage — editorial football reference image"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Papilo on the world stage</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/53-young-football-dreamer.png"
                                alt="The dream starts somewhere — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The dream starts somewhere</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/55-shared-meal-outdoors.png"
                                alt="Together at the table — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Together at the table</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/57-digital-learning-team.png"
                                alt="We made something — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>We made something</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/59-technology-work-on-display.png"
                                alt="A screen full of possibilities — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A screen full of possibilities</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/61-student-leadership-portrait.png"
                                alt="Growing in confidence — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Growing in confidence</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/63-conversation-over-lunch.png"
                                alt="Time to catch up — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Time to catch up</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/65-lunch-and-laughter.png"
                                alt="Shared moments — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Shared moments</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/67-visiting-day-familiar-faces.png"
                                alt="Welcome to our Visiting Day — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Welcome to our Visiting Day</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/69-visiting-day-together.png"
                                alt="The joy of coming together — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The joy of coming together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/71-visiting-day-moments.png"
                                alt="A day of connection — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A day of connection</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/73-girls-in-blue.png"
                                alt="Friends in blue — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Friends in blue</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/75-school-outing-group.png"
                                alt="Moments beyond the classroom — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Moments beyond the classroom</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/77-friends-at-market-square.png"
                                alt="A smile along the way — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A smile along the way</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/79-market-square-memories.png"
                                alt="Another picture to keep — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Another picture to keep</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/81-joy-in-the-courtyard.png"
                                alt="A cheerful group of Keystone pupils gathered together outdoors — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Joy in the courtyard</span>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="sl-reel__lane sl-reel__lane--reverse"
                aria-label="Moving school photographs"
            >
                <div class="sl-reel__track">
                    <div class="sl-reel__group">
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/02-school-community.png"
                                alt="Our people — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Our people</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/04-sporting-day.png"
                                alt="The joy of playing — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The joy of playing</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/06-everyday-connections.png"
                                alt="Between the moments — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Between the moments</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/08-outside-classroom.png"
                                alt="Moments beyond the classroom — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Moments beyond the classroom</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/10-special-occasion.png"
                                alt="A day to remember — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A day to remember</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/12-friends-on-the-move.png"
                                alt="Where memories begin — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Where memories begin</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/14-festive-day.png"
                                alt="A season of joy — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A season of joy</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/16-our-school-community.png"
                                alt="Our shared story — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Our shared story</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/18-school-community-outdoors.png"
                                alt="Life in full colour — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Life in full colour</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/20-community-portrait.png"
                                alt="Faces behind the moments — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="339"
                                height="456"
                            /><span>Faces behind the moments</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/22-environmental-goals-team.png"
                                alt="Learning to care for our world — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Learning to care for our world</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/24-learning-with-guidance.png"
                                alt="Guidance in action — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Guidance in action</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/26-school-and-community-gathering.png"
                                alt="A gathering to remember — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A gathering to remember</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/28-music-demonstration.png"
                                alt="The sound of discovery — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The sound of discovery</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/30-shared-school-portrait.png"
                                alt="People make the place — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>People make the place</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/32-young-learners.png"
                                alt="Our younger faces — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Our younger faces</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/34-early-years-celebration.png"
                                alt="Joy in the early years — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Joy in the early years</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/36-school-community-portrait.png"
                                alt="United in uniform — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="508"
                                height="329"
                            /><span>United in uniform</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/38-young-performers-lineup.png"
                                alt="Our youngest on the carpet — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Our youngest on the carpet</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/40-stage-performance.png"
                                alt="The joy of performing — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The joy of performing</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/42-playground-adventure.png"
                                alt="Up, down, and full of joy — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Up, down, and full of joy</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/44-friends-on-an-outing.png"
                                alt="Friends beyond the classroom — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Friends beyond the classroom</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/46-early-years-milestone-poster.png"
                                alt="A class to remember — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A class to remember</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/48-students-on-an-outing.png"
                                alt="Together beyond the gates — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Together beyond the gates</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/50-early-graduation-celebration.png"
                                alt="A bright beginning — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A bright beginning</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/52-papilo-arsenal-football.png"
                                alt="A football story remembered — editorial football reference image"
                                loading="lazy"
                                decoding="async"
                                width="348"
                                height="532"
                            /><span>A football story remembered</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/54-young-player-portrait.png"
                                alt="Ready to play — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Ready to play</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/56-sharing-lunch.png"
                                alt="A moment to share — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A moment to share</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/58-learners-with-laptops.png"
                                alt="Ideas on display — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Ideas on display</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/60-school-outing-cafe.png"
                                alt="Away from the classroom — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Away from the classroom</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/62-friends-around-the-table.png"
                                alt="Around the table — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Around the table</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/64-a-table-of-friends.png"
                                alt="Good company — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Good company</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/66-dining-out-together.png"
                                alt="A day out together — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A day out together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/68-visiting-day-courtyard.png"
                                alt="Our courtyard, full of life — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Our courtyard, full of life</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/70-visiting-day-conversations.png"
                                alt="Conversations to remember — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Conversations to remember</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/72-student-team-lineup.png"
                                alt="Standing together — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Standing together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/74-outing-at-the-mall.png"
                                alt="Outside our usual setting — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Outside our usual setting</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/76-three-friends-outing.png"
                                alt="A moment for three — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A moment for three</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/78-market-square-visit.png"
                                alt="Out and about — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Out and about</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/80-a-young-voice.png"
                                alt="A young learner speaking into a microphone with classmates gathered nearby — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A young voice heard</span>
                        </div>
                    </div>
                    <div class="sl-reel__group" aria-hidden="true">
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/02-school-community.png"
                                alt="Our people — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Our people</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/04-sporting-day.png"
                                alt="The joy of playing — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The joy of playing</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/06-everyday-connections.png"
                                alt="Between the moments — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Between the moments</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/08-outside-classroom.png"
                                alt="Moments beyond the classroom — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Moments beyond the classroom</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/10-special-occasion.png"
                                alt="A day to remember — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A day to remember</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/12-friends-on-the-move.png"
                                alt="Where memories begin — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Where memories begin</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/14-festive-day.png"
                                alt="A season of joy — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A season of joy</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/16-our-school-community.png"
                                alt="Our shared story — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Our shared story</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/18-school-community-outdoors.png"
                                alt="Life in full colour — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Life in full colour</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/20-community-portrait.png"
                                alt="Faces behind the moments — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="339"
                                height="456"
                            /><span>Faces behind the moments</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/22-environmental-goals-team.png"
                                alt="Learning to care for our world — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Learning to care for our world</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/24-learning-with-guidance.png"
                                alt="Guidance in action — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Guidance in action</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/26-school-and-community-gathering.png"
                                alt="A gathering to remember — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A gathering to remember</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/28-music-demonstration.png"
                                alt="The sound of discovery — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The sound of discovery</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/30-shared-school-portrait.png"
                                alt="People make the place — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>People make the place</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/32-young-learners.png"
                                alt="Our younger faces — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Our younger faces</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/34-early-years-celebration.png"
                                alt="Joy in the early years — Keystone British Schools school-life photograph or school guide"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Joy in the early years</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/36-school-community-portrait.png"
                                alt="United in uniform — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="508"
                                height="329"
                            /><span>United in uniform</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/38-young-performers-lineup.png"
                                alt="Our youngest on the carpet — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Our youngest on the carpet</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/40-stage-performance.png"
                                alt="The joy of performing — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>The joy of performing</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/42-playground-adventure.png"
                                alt="Up, down, and full of joy — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Up, down, and full of joy</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/44-friends-on-an-outing.png"
                                alt="Friends beyond the classroom — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Friends beyond the classroom</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/46-early-years-milestone-poster.png"
                                alt="A class to remember — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A class to remember</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/48-students-on-an-outing.png"
                                alt="Together beyond the gates — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Together beyond the gates</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/50-early-graduation-celebration.png"
                                alt="A bright beginning — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A bright beginning</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/52-papilo-arsenal-football.png"
                                alt="A football story remembered — editorial football reference image"
                                loading="lazy"
                                decoding="async"
                                width="348"
                                height="532"
                            /><span>A football story remembered</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/54-young-player-portrait.png"
                                alt="Ready to play — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Ready to play</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/56-sharing-lunch.png"
                                alt="A moment to share — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A moment to share</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/58-learners-with-laptops.png"
                                alt="Ideas on display — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Ideas on display</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/60-school-outing-cafe.png"
                                alt="Away from the classroom — school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Away from the classroom</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/62-friends-around-the-table.png"
                                alt="Around the table — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Around the table</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/64-a-table-of-friends.png"
                                alt="Good company — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Good company</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/66-dining-out-together.png"
                                alt="A day out together — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A day out together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/68-visiting-day-courtyard.png"
                                alt="Our courtyard, full of life — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Our courtyard, full of life</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/70-visiting-day-conversations.png"
                                alt="Conversations to remember — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Conversations to remember</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/72-student-team-lineup.png"
                                alt="Standing together — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Standing together</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/74-outing-at-the-mall.png"
                                alt="Outside our usual setting — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Outside our usual setting</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/76-three-friends-outing.png"
                                alt="A moment for three — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A moment for three</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/78-market-square-visit.png"
                                alt="Out and about — Keystone British Schools school-life photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>Out and about</span>
                        </div>
                        <div class="sl-reel__tile">
                            <img
                                src="/media/phase01w/school-life/80-a-young-voice.png"
                                alt="A young learner speaking into a microphone with classmates gathered nearby — Keystone British Schools photograph"
                                loading="lazy"
                                decoding="async"
                                width="452"
                                height="329"
                            /><span>A young voice heard</span>
                        </div>
                    </div>
                </div>
            </div>
            <p class="sl-reel__hint">
                81 photographs · one unfolding Keystone story
            </p>
        </section>
        <section aria-labelledby="sl-stories-title" class="sl-stories">
            <div class="sl-stories__inner">
                <div class="sl-stories__head">
                    <div>
                        <span class="sl-eyebrow sl-reveal"
                            >03 / WHAT MAKES US</span
                        >
                        <h2 class="sl-reveal" id="sl-stories-title">
                            So many ways<br /><em>to belong.</em>
                        </h2>
                    </div>
                    <p class="sl-reveal">
                        Every photograph tells a little story: where our
                        students learn, laugh, try, celebrate and spend time
                        together.
                    </p>
                </div>
                <div class="sl-story-grid">
                    <article
                        class="sl-story-card sl-story-card--tall sl-reveal"
                    >
                        <img
                            alt="A picture of belonging — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/03-friendship-portrait-full.webp"
                            width="452"
                        />
                        <div class="sl-story-card__content">
                            <span class="sl-story-card__number"
                                >01 / COMMUNITY</span
                            >
                            <h3>Friendships<br />that stay.</h3>
                            <p>
                                The little moments of belonging make a
                                difference.
                            </p>
                        </div>
                    </article>
                    <article class="sl-story-card sl-reveal">
                        <img
                            alt="The joy of playing — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/04-sporting-day.png"
                            width="452"
                        />
                        <div class="sl-story-card__content">
                            <span class="sl-story-card__number"
                                >02 / PLAY &amp; MOVEMENT</span
                            >
                            <h3>Room to play.</h3>
                            <p>
                                Energy, teamwork and the freedom to give it a
                                try.
                            </p>
                        </div>
                    </article>
                    <article class="sl-story-card sl-reveal">
                        <img
                            alt="Learning by doing — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/05-computer-workshop.png"
                            width="452"
                        />
                        <div class="sl-story-card__content">
                            <span class="sl-story-card__number"
                                >03 / LEARNING TOGETHER</span
                            >
                            <h3>Curiosity, shared.</h3>
                            <p>
                                Working together and discovering what's
                                possible.
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <section
            aria-labelledby="papilo-title"
            class="sl-papilo"
            id="papilo-spotlight"
        >
            <div aria-hidden="true" class="sl-papilo__orb"></div>
            <div aria-hidden="true" class="sl-papilo__ticker">
                <span>BEYOND THE PITCH</span><span>●</span
                ><span>DISCIPLINE</span><span>●</span><span>DREAMS</span
                ><span>●</span><span>GIVING BACK</span><span>●</span
                ><span>BEYOND THE PITCH</span>
            </div>
            <div class="sl-papilo__inner">
                <div class="sl-papilo__copy">
                    <span class="sl-papilo__eyebrow sl-reveal"
                        ><i aria-hidden="true"></i> OUR PARTNERSHIP /
                        PAPILO</span
                    >
                    <span class="sl-papilo__overline sl-reveal"
                        >KEYSTONE BRITISH SCHOOLS × NWANKWO KANU</span
                    >
                    <h2 class="sl-reveal" id="papilo-title">
                        The courage<br />to <em>dream.</em>
                    </h2>
                    <p class="sl-papilo__lead sl-reveal">
                        <strong
                            >Keystone British Schools is proud of its
                            partnership with Nwankwo Kanu — “Papilo”.</strong
                        >
                        His remarkable football journey and commitment to
                        inspiring young people reflect the courage, discipline
                        and determination we celebrate in our students.
                        Together, we champion the belief that every young person
                        should have the confidence to dream and the opportunity
                        to grow.
                    </p>
                    <div
                        aria-label="An original message to students inspired by Papilo’s journey"
                        class="sl-papilo__message sl-reveal"
                    >
                        <span>FOR EVERY KEYSTONE DREAMER</span>
                        <p>
                            Greatness is not one perfect moment. It is the
                            practice nobody sees, the courage to try again, and
                            the decision to lift others as you rise.
                        </p>
                        <small
                            >Keystone editorial message inspired by his story —
                            not a quotation from Kanu.</small
                        >
                    </div>
                    <a
                        class="sl-papilo__link sl-reveal"
                        href="https://www.kanuheartfoundationng.com/about/kanu-nwankwo/"
                        rel="noopener noreferrer"
                        target="_blank"
                        >Discover the Kanu Heart Foundation
                        <span aria-hidden="true">↗</span></a
                    >
                </div>
                <div class="sl-papilo__visual sl-reveal">
                    <div class="sl-papilo__frame sl-papilo__frame--hero">
                        <img
                            alt="Archival Arsenal football photograph included in the Papilo editorial feature"
                            decoding="async"
                            height="532"
                            loading="lazy"
                            src="/media/phase01w/school-life/52-papilo-arsenal-football.png"
                            width="348"
                        />
                    </div>
                    <div class="sl-papilo__frame sl-papilo__frame--aside">
                        <img
                            alt="Archival photograph of football figure at a FIFA event"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/51-papilo-football-stage.png"
                            width="452"
                        />
                    </div>
                    <span aria-hidden="true" class="sl-papilo__vertical"
                        >PAPILO / MORE THAN A GAME</span
                    >
                    <span aria-hidden="true" class="sl-papilo__round"
                        >02<br /><small>STORIES</small></span
                    >
                </div>
            </div>
            <div aria-hidden="true" class="sl-papilo__bottom">
                <span>01 / A STORY OF POSSIBILITY</span
                ><span>↗ ALWAYS FORWARD</span>
            </div>
        </section>

        <section
            class="sl-visit"
            id="visiting-day"
            aria-labelledby="sl-visit-heading"
        >
            <div class="sl-visit__inner">
                <div class="sl-visit__copy">
                    <span class="sl-eyebrow sl-reveal"
                        >04 / A DAY TOGETHER</span
                    >
                    <h2 class="sl-reveal" id="sl-visit-heading">
                        Welcome to our<br /><em>Visiting Day.</em>
                    </h2>
                    <p class="sl-reveal">
                        Some of the loveliest school memories are made in
                        conversation. Our courtyard comes alive with visitors,
                        familiar faces and moments around the table.
                    </p>
                    <a class="sl-visit__link sl-reveal" href="#gallery"
                        >Explore the Visiting Day photographs
                        <span aria-hidden="true">↗</span></a
                    >
                </div>
                <div
                    class="sl-visit__pictures"
                    aria-label="Photographs from visiting day"
                >
                    <figure class="sl-visit__picture sl-visit__picture--main">
                        <img
                            src="/media/phase01w/school-life/68-visiting-day-courtyard.png"
                            alt="School community spending time together in the courtyard"
                            width="452"
                            height="329"
                            loading="lazy"
                            decoding="async"
                        />
                        <figcaption>Shared time, shared stories</figcaption>
                    </figure>
                    <figure class="sl-visit__picture sl-visit__picture--top">
                        <img
                            src="/media/phase01w/school-life/67-visiting-day-familiar-faces.png"
                            alt="Visitors and students seated around a table"
                            width="452"
                            height="329"
                            loading="lazy"
                            decoding="async"
                        />
                    </figure>
                    <figure class="sl-visit__picture sl-visit__picture--bottom">
                        <img
                            src="/media/phase01w/school-life/70-visiting-day-conversations.png"
                            alt="Visitor and student seated side by side"
                            width="452"
                            height="329"
                            loading="lazy"
                            decoding="async"
                        />
                    </figure>
                </div>
            </div>
        </section>
        <!-- Keystone Student Life: motion-film gallery, 8 user-supplied videos. -->
        <section
            class="sl-films"
            id="life-in-motion"
            aria-labelledby="sl-films-title"
        >
            <div class="sl-films__container">
                <div class="sl-films__intro">
                    <div>
                        <span class="sl-films__eyebrow"
                            >FILMS / LIFE IN MOTION</span
                        >
                        <h2 id="sl-films-title">Moments that <em>move.</em></h2>
                    </div>
                    <p>
                        Some memories are better seen in motion. Real school
                        moments, real sound and the little experiences that
                        bring our community together.
                    </p>
                </div>
                <div class="sl-films__grid">
                    <article class="sl-film">
                        <div class="sl-film__screen">
                            <video
                                controls
                                playsinline
                                preload="none"
                                poster="/media/phase01w/school-life/videos/01-digital-workshop-poster.jpg"
                                aria-label="Play video: A classroom in motion"
                                controlslist="nodownload"
                            >
                                <source
                                    src="/media/phase01w/school-life/videos/01-digital-workshop.mp4"
                                    type="video/mp4"
                                />
                                Your browser does not support this video.
                                <a
                                    href="/media/phase01w/school-life/videos/01-digital-workshop.mp4"
                                    >Open the video</a
                                >.
                            </video>
                        </div>
                        <div class="sl-film__caption">
                            <span class="sl-film__tag"
                                >01 / DIGITAL LEARNING</span
                            >
                            <h3>A classroom in motion</h3>
                            <p>
                                A look inside a technology learning session,
                                where students work at their computers.
                            </p>
                        </div>
                    </article>
                    <article class="sl-film">
                        <div class="sl-film__screen">
                            <video
                                controls
                                playsinline
                                preload="none"
                                poster="/media/phase01w/school-life/videos/02-students-in-motion-poster.jpg"
                                aria-label="Play video: Learning to balance"
                                controlslist="nodownload"
                            >
                                <source
                                    src="/media/phase01w/school-life/videos/02-students-in-motion.mp4"
                                    type="video/mp4"
                                />
                                Your browser does not support this video.
                                <a
                                    href="/media/phase01w/school-life/videos/02-students-in-motion.mp4"
                                    >Open the video</a
                                >.
                            </video>
                        </div>
                        <div class="sl-film__caption">
                            <span class="sl-film__tag"
                                >02 / EVERYDAY MOMENTS</span
                            >
                            <h3>Learning to balance</h3>
                            <p>
                                A light-hearted outdoor moment as students
                                practise balancing and moving with confidence.
                            </p>
                        </div>
                    </article>
                    <article class="sl-film sl-film--portrait">
                        <div class="sl-film__screen">
                            <video
                                controls
                                playsinline
                                preload="none"
                                poster="/media/phase01w/school-life/videos/03-building-confidence-poster.jpg"
                                aria-label="Play video: Confidence in motion"
                                controlslist="nodownload"
                            >
                                <source
                                    src="/media/phase01w/school-life/videos/03-building-confidence.mp4"
                                    type="video/mp4"
                                />
                                Your browser does not support this video.
                                <a
                                    href="/media/phase01w/school-life/videos/03-building-confidence.mp4"
                                    >Open the video</a
                                >.
                            </video>
                        </div>
                        <div class="sl-film__caption">
                            <span class="sl-film__tag">03 / PORTRAIT FILM</span>
                            <h3>Confidence in motion</h3>
                            <p>
                                A portrait-format glimpse of students exploring
                                movement and balance together.
                            </p>
                        </div>
                    </article>
                    <article class="sl-film">
                        <div class="sl-film__screen">
                            <video
                                controls
                                playsinline
                                preload="none"
                                poster="/media/phase01w/school-life/videos/04-creative-computing-poster.jpg"
                                aria-label="Play video: Creative computing"
                                controlslist="nodownload"
                            >
                                <source
                                    src="/media/phase01w/school-life/videos/04-creative-computing.mp4"
                                    type="video/mp4"
                                />
                                Your browser does not support this video.
                                <a
                                    href="/media/phase01w/school-life/videos/04-creative-computing.mp4"
                                    >Open the video</a
                                >.
                            </video>
                        </div>
                        <div class="sl-film__caption">
                            <span class="sl-film__tag"
                                >04 / DIGITAL LEARNING</span
                            >
                            <h3>Creative computing</h3>
                            <p>
                                Students exploring digital activities and
                                hands-on computer work.
                            </p>
                        </div>
                    </article>
                    <article class="sl-film">
                        <div class="sl-film__screen">
                            <video
                                controls
                                playsinline
                                preload="none"
                                poster="/media/phase01w/school-life/videos/05-our-community-poster.jpg"
                                aria-label="Play video: Beyond the classroom"
                                controlslist="nodownload"
                            >
                                <source
                                    src="/media/phase01w/school-life/videos/05-our-community.mp4"
                                    type="video/mp4"
                                />
                                Your browser does not support this video.
                                <a
                                    href="/media/phase01w/school-life/videos/05-our-community.mp4"
                                    >Open the video</a
                                >.
                            </video>
                        </div>
                        <div class="sl-film__caption">
                            <span class="sl-film__tag"
                                >05 / BEYOND THE CLASSROOM</span
                            >
                            <h3>Beyond the classroom</h3>
                            <p>
                                Keystone students taking part in activities
                                outside the classroom.
                            </p>
                        </div>
                    </article>
                    <article class="sl-film">
                        <div class="sl-film__screen">
                            <video
                                controls
                                playsinline
                                preload="none"
                                poster="/media/phase01w/school-life/videos/06-learning-together-poster.jpg"
                                aria-label="Play video: The journey together"
                                controlslist="nodownload"
                            >
                                <source
                                    src="/media/phase01w/school-life/videos/06-learning-together.mp4"
                                    type="video/mp4"
                                />
                                Your browser does not support this video.
                                <a
                                    href="/media/phase01w/school-life/videos/06-learning-together.mp4"
                                    >Open the video</a
                                >.
                            </video>
                        </div>
                        <div class="sl-film__caption">
                            <span class="sl-film__tag"
                                >06 / BEYOND THE CLASSROOM</span
                            >
                            <h3>The journey together</h3>
                            <p>
                                Students together during an outdoor group
                                activity.
                            </p>
                        </div>
                    </article>
                    <article class="sl-film">
                        <div class="sl-film__screen">
                            <video
                                controls
                                playsinline
                                preload="none"
                                poster="/media/phase01w/school-life/videos/07-hands-on-discovery-poster.jpg"
                                aria-label="Play video: Learning through doing"
                                controlslist="nodownload"
                            >
                                <source
                                    src="/media/phase01w/school-life/videos/07-hands-on-discovery.mp4"
                                    type="video/mp4"
                                />
                                Your browser does not support this video.
                                <a
                                    href="/media/phase01w/school-life/videos/07-hands-on-discovery.mp4"
                                    >Open the video</a
                                >.
                            </video>
                        </div>
                        <div class="sl-film__caption">
                            <span class="sl-film__tag"
                                >07 / BEYOND THE CLASSROOM</span
                            >
                            <h3>Learning through doing</h3>
                            <p>
                                A close-up of students taking part in practical
                                activities.
                            </p>
                        </div>
                    </article>
                    <article class="sl-film">
                        <div class="sl-film__screen">
                            <video
                                controls
                                playsinline
                                preload="none"
                                poster="/media/phase01w/school-life/videos/08-keeping-our-surroundings-clean-poster.jpg"
                                aria-label="Play video: A part to play"
                                controlslist="nodownload"
                            >
                                <source
                                    src="/media/phase01w/school-life/videos/08-keeping-our-surroundings-clean.mp4"
                                    type="video/mp4"
                                />
                                Your browser does not support this video.
                                <a
                                    href="/media/phase01w/school-life/videos/08-keeping-our-surroundings-clean.mp4"
                                    >Open the video</a
                                >.
                            </video>
                        </div>
                        <div class="sl-film__caption">
                            <span class="sl-film__tag"
                                >08 / BEYOND THE CLASSROOM</span
                            >
                            <h3>A part to play</h3>
                            <p>
                                Students working with their hands during an
                                outdoor activity.
                            </p>
                        </div>
                    </article>

                    <article class="sl-film">
                        <div class="sl-film__screen">
                            <video
                                controls
                                playsinline
                                preload="none"
                                poster="/media/phase01w/school-life/videos/09-student-presentation-poster.jpg"
                                aria-label="Play video: A moment to speak"
                                controlslist="nodownload"
                            >
                                <source
                                    src="/media/phase01w/school-life/videos/09-student-presentation.mp4"
                                    type="video/mp4"
                                />
                                Your browser does not support this video.
                                <a
                                    href="/media/phase01w/school-life/videos/09-student-presentation.mp4"
                                    >Open the video</a
                                >.
                            </video>
                        </div>
                        <div class="sl-film__caption">
                            <span class="sl-film__tag"
                                >09 / STUDENT VOICES</span
                            >
                            <h3>A moment to speak</h3>
                            <p>
                                Students share presentations and encouragement
                                as their classmates listen and take part
                                together.
                            </p>
                        </div>
                    </article>
                </div>

                <div
                    class="sl-presentation"
                    aria-labelledby="sl-presentation-heading"
                >
                    <header class="sl-presentation__head">
                        <span class="sl-films__eyebrow"
                            >SPECIAL PRESENTATION / FULL RECORDING</span
                        >
                        <h3 id="sl-presentation-heading">
                            A presentation worth remembering.
                        </h3>
                        <p>
                            Watch the complete 10-minute, 15-second student
                            presentation in two consecutive parts. Every moment
                            is included; begin with Part 1 and continue with
                            Part 2.
                        </p>
                    </header>
                    <div class="sl-presentation__grid">
                        <article class="sl-film">
                            <div class="sl-film__screen">
                                <video
                                    controls
                                    playsinline
                                    preload="none"
                                    poster="/media/phase01w/school-life/videos/10-presentation-part-1-poster.jpg"
                                    aria-label="Watch full student presentation, part 1 of 2, five minutes seven seconds"
                                >
                                    <source
                                        src="/media/phase01w/school-life/videos/10-complete-presentation-part-1.mp4"
                                        type="video/mp4"
                                    />
                                    Your browser does not support this video.
                                    <a
                                        href="/media/phase01w/school-life/videos/10-complete-presentation-part-1.mp4"
                                        >Open Part 1</a
                                    >.
                                </video>
                            </div>
                            <div class="sl-film__caption">
                                <span class="sl-film__tag"
                                    >10 / PART 01 · 05:07</span
                                >
                                <h3>Student Presentation — Part 1</h3>
                                <p>
                                    The presentation begins. Watch the first
                                    half of the original performance, with its
                                    complete picture and sound.
                                </p>
                            </div>
                        </article>
                        <article class="sl-film">
                            <div class="sl-film__screen">
                                <video
                                    controls
                                    playsinline
                                    preload="none"
                                    poster="/media/phase01w/school-life/videos/11-presentation-part-2-poster.jpg"
                                    aria-label="Watch full student presentation, part 2 of 2, five minutes eight seconds"
                                >
                                    <source
                                        src="/media/phase01w/school-life/videos/11-complete-presentation-part-2.mp4"
                                        type="video/mp4"
                                    />
                                    Your browser does not support this video.
                                    <a
                                        href="/media/phase01w/school-life/videos/11-complete-presentation-part-2.mp4"
                                        >Open Part 2</a
                                    >.
                                </video>
                            </div>
                            <div class="sl-film__caption">
                                <span class="sl-film__tag"
                                    >11 / PART 02 · 05:08</span
                                >
                                <h3>Student Presentation — Part 2</h3>
                                <p>
                                    Continue from Part 1 and enjoy the remainder
                                    of the presentation without any deliberate
                                    cuts or omissions.
                                </p>
                            </div>
                        </article>
                    </div>
                </div>
                <div class="sl-films__footer">
                    <span
                        >Nine short school films, plus the complete presentation
                        in two parts.</span
                    ><span>Tap play to watch · Sound available</span>
                </div>
            </div>
        </section>

        <section
            aria-labelledby="sl-gallery-title"
            class="sl-gallery"
            id="gallery"
        >
            <div class="sl-gallery__inner">
                <div class="sl-gallery__head">
                    <div>
                        <span class="sl-eyebrow sl-reveal"
                            >05 / THE GALLERY</span
                        >
                        <h2 class="sl-reveal" id="sl-gallery-title">
                            Every picture<br /><em>has a story.</em>
                        </h2>
                    </div>
                    <p class="sl-gallery__note sl-reveal">
                        Moments from Keystone’s collection, plus two archival
                        football images in our Papilo inspiration feature.
                        Select a photograph to explore its story.
                    </p>
                </div>
                <div
                    aria-label="Filter school life photographs"
                    class="sl-filters"
                >
                    <button
                        aria-pressed="true"
                        class="sl-filter is-active"
                        data-filter="All"
                        type="button"
                    >
                        All moments</button
                    ><button
                        aria-pressed="false"
                        class="sl-filter"
                        data-filter="Learning"
                        type="button"
                    >
                        Learning</button
                    ><button
                        aria-pressed="false"
                        class="sl-filter"
                        data-filter="Together"
                        type="button"
                    >
                        Together</button
                    ><button
                        aria-pressed="false"
                        class="sl-filter"
                        data-filter="Events"
                        type="button"
                    >
                        Celebrations</button
                    ><button
                        aria-pressed="false"
                        class="sl-filter"
                        data-filter="Outside"
                        type="button"
                    >
                        Beyond the classroom</button
                    ><button
                        aria-pressed="false"
                        class="sl-filter"
                        data-filter="Inspiration"
                        type="button"
                    >
                        Inspiration</button
                    ><button
                        aria-pressed="false"
                        class="sl-filter"
                        data-filter="Visiting"
                        type="button"
                    >
                        Visiting Day
                    </button>
                </div>
                <div class="sl-gallery-grid" id="gallery-grid">
                    <button
                        aria-label="View photo 1: Shared spirit"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="0"
                        type="button"
                    >
                        <img
                            alt="Shared spirit — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/01-choir-community.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Shared spirit</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 2: Our people"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="1"
                        type="button"
                    >
                        <img
                            alt="Our people — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/02-school-community.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Our people</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 3: A picture of belonging"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="2"
                        type="button"
                    >
                        <img
                            alt="A picture of belonging — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/03-friendship-portrait-full.webp"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A picture of belonging</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 4: The joy of playing"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="3"
                        type="button"
                    >
                        <img
                            alt="The joy of playing — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/04-sporting-day.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>The joy of playing</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 5: Learning by doing"
                        class="sl-photo"
                        data-cats="Learning"
                        data-photo="4"
                        type="button"
                    >
                        <img
                            alt="Learning by doing — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/05-computer-workshop.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Learning by doing</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 6: Between the moments"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="5"
                        type="button"
                    >
                        <img
                            alt="Between the moments — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/06-everyday-connections.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Between the moments</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 7: An idea takes shape"
                        class="sl-photo"
                        data-cats="Learning"
                        data-photo="6"
                        type="button"
                    >
                        <img
                            alt="An idea takes shape — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/07-discovery-at-work.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>An idea takes shape</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 8: Moments beyond the classroom"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="7"
                        type="button"
                    >
                        <img
                            alt="Moments beyond the classroom — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/08-outside-classroom.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Moments beyond the classroom</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 9: The friends we make"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="8"
                        type="button"
                    >
                        <img
                            alt="The friends we make — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/09-school-friends.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>The friends we make</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 10: A day to remember"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="9"
                        type="button"
                    >
                        <img
                            alt="A day to remember — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/10-special-occasion.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A day to remember</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 11: Better together"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="10"
                        type="button"
                    >
                        <img
                            alt="Better together — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/11-student-community.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Better together</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 12: Where memories begin"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="11"
                        type="button"
                    >
                        <img
                            alt="Where memories begin — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/12-friends-on-the-move.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Where memories begin</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 13: Together for the moment"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="12"
                        type="button"
                    >
                        <img
                            alt="Together for the moment — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/13-special-gathering.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Together for the moment</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 14: A season of joy"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="13"
                        type="button"
                    >
                        <img
                            alt="A season of joy — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/14-festive-day.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A season of joy</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 15: A moment to celebrate"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="14"
                        type="button"
                    >
                        <img
                            alt="A moment to celebrate — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/15-achievement-day.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A moment to celebrate</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 16: Our shared story"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="15"
                        type="button"
                    >
                        <img
                            alt="Our shared story — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/16-our-school-community.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Our shared story</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 17: Every day, a new story"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="16"
                        type="button"
                    >
                        <img
                            alt="Every day, a new story — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/17-classmates-together.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Every day, a new story</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 18: Life in full colour"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="17"
                        type="button"
                    >
                        <img
                            alt="Life in full colour — Keystone British Schools photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/18-school-community-outdoors.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Life in full colour</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 19: Dressed for the moment"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="18"
                        type="button"
                    >
                        <img
                            alt="Dressed for the moment — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/19-formal-school-occasion.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Dressed for the moment</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 20: Faces behind the moments"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="19"
                        type="button"
                    >
                        <img
                            alt="Faces behind the moments — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="456"
                            loading="lazy"
                            src="/media/phase01w/school-life/20-community-portrait.png"
                            width="339"
                        /><span class="sl-photo__label"
                            ><span>Faces behind the moments</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 21: One community, one planet"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="20"
                        type="button"
                    >
                        <img
                            alt="One community, one planet — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/21-collective-environmental-action.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>One community, one planet</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 22: Learning to care for our world"
                        class="sl-photo"
                        data-cats="Learning"
                        data-photo="21"
                        type="button"
                    >
                        <img
                            alt="Learning to care for our world — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/22-environmental-goals-team.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Learning to care for our world</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 23: Small actions, shared purpose"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="22"
                        type="button"
                    >
                        <img
                            alt="Small actions, shared purpose — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/23-environmental-awareness.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Small actions, shared purpose</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 24: Guidance in action"
                        class="sl-photo"
                        data-cats="Learning"
                        data-photo="23"
                        type="button"
                    >
                        <img
                            alt="Guidance in action — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/24-learning-with-guidance.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Guidance in action</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 25: Listening, learning, together"
                        class="sl-photo"
                        data-cats="Learning"
                        data-photo="24"
                        type="button"
                    >
                        <img
                            alt="Listening, learning, together — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/25-learning-together-indoors.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Listening, learning, together</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 26: A gathering to remember"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="25"
                        type="button"
                    >
                        <img
                            alt="A gathering to remember — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/26-school-and-community-gathering.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A gathering to remember</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 27: The details of school life"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="26"
                        type="button"
                    >
                        <img
                            alt="The details of school life — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/27-approved-hairstyles-guide.png"
                            width="494"
                        /><span class="sl-photo__label"
                            ><span>The details of school life</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 28: The sound of discovery"
                        class="sl-photo"
                        data-cats="Learning"
                        data-photo="27"
                        type="button"
                    >
                        <img
                            alt="The sound of discovery — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/28-music-demonstration.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>The sound of discovery</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 29: Together on the field"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="28"
                        type="button"
                    >
                        <img
                            alt="Together on the field — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/29-team-spirit-track.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Together on the field</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 30: People make the place"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="29"
                        type="button"
                    >
                        <img
                            alt="People make the place — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/30-shared-school-portrait.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>People make the place</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 31: The team around the game"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="30"
                        type="button"
                    >
                        <img
                            alt="The team around the game — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/31-coaches-and-team.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>The team around the game</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 32: Our younger faces"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="31"
                        type="button"
                    >
                        <img
                            alt="Our younger faces — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/32-young-learners.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Our younger faces</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 33: Ready, set, together"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="32"
                        type="button"
                    >
                        <img
                            alt="Ready, set, together — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/33-ready-for-the-match.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Ready, set, together</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 34: Joy in the early years"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="33"
                        type="button"
                    >
                        <img
                            alt="Joy in the early years — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/34-early-years-celebration.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Joy in the early years</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 35: Small hands, big beginnings"
                        class="sl-photo"
                        data-cats="Learning"
                        data-photo="34"
                        type="button"
                    >
                        <img
                            alt="Small hands, big beginnings — Keystone British Schools school-life photograph or school guide"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/35-first-learning-milestones.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Small hands, big beginnings</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 36: United in uniform"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="35"
                        type="button"
                    >
                        <img
                            alt="United in uniform — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/36-school-community-portrait.png"
                            width="508"
                        /><span class="sl-photo__label"
                            ><span>United in uniform</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 37: Learning, side by side"
                        class="sl-photo"
                        data-cats="Learning"
                        data-photo="36"
                        type="button"
                    >
                        <img
                            alt="Learning, side by side — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/37-digital-learning-together.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Learning, side by side</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 38: Our youngest on the carpet"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="37"
                        type="button"
                    >
                        <img
                            alt="Our youngest on the carpet — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/38-young-performers-lineup.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Our youngest on the carpet</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 39: A moment in the spotlight"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="38"
                        type="button"
                    >
                        <img
                            alt="A moment in the spotlight — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/39-student-event-portrait.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A moment in the spotlight</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 40: The joy of performing"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="39"
                        type="button"
                    >
                        <img
                            alt="The joy of performing — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/40-stage-performance.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>The joy of performing</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 41: The moments in between"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="40"
                        type="button"
                    >
                        <img
                            alt="The moments in between — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/41-between-school-moments.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>The moments in between</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 42: Up, down, and full of joy"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="41"
                        type="button"
                    >
                        <img
                            alt="Up, down, and full of joy — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/42-playground-adventure.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Up, down, and full of joy</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 43: Season of smiles"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="42"
                        type="button"
                    >
                        <img
                            alt="Season of smiles — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/43-festive-group-portrait.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Season of smiles</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 44: Friends beyond the classroom"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="43"
                        type="button"
                    >
                        <img
                            alt="Friends beyond the classroom — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/44-friends-on-an-outing.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Friends beyond the classroom</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 45: The joy of being together"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="44"
                        type="button"
                    >
                        <img
                            alt="The joy of being together — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/45-sharing-a-table.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>The joy of being together</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 46: A class to remember"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="45"
                        type="button"
                    >
                        <img
                            alt="A class to remember — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/46-early-years-milestone-poster.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A class to remember</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 47: A moment to treasure"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="46"
                        type="button"
                    >
                        <img
                            alt="A moment to treasure — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/47-generations-together.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A moment to treasure</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 48: Together beyond the gates"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="47"
                        type="button"
                    >
                        <img
                            alt="Together beyond the gates — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/48-students-on-an-outing.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Together beyond the gates</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 49: A smile worth keeping"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="48"
                        type="button"
                    >
                        <img
                            alt="A smile worth keeping — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="532"
                            loading="lazy"
                            src="/media/phase01w/school-life/49-community-portrait.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A smile worth keeping</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 50: A bright beginning"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="49"
                        type="button"
                    >
                        <img
                            alt="A bright beginning — school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/50-early-graduation-celebration.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A bright beginning</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 51: Papilo on the world stage"
                        class="sl-photo"
                        data-cats="Inspiration"
                        data-photo="50"
                        type="button"
                    >
                        <img
                            alt="Papilo on the world stage — editorial football reference image"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/51-papilo-football-stage.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Papilo on the world stage</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 52: A football story remembered"
                        class="sl-photo"
                        data-cats="Inspiration"
                        data-photo="51"
                        type="button"
                    >
                        <img
                            alt="A football story remembered — editorial football reference image"
                            decoding="async"
                            height="532"
                            loading="lazy"
                            src="/media/phase01w/school-life/52-papilo-arsenal-football.png"
                            width="348"
                        /><span class="sl-photo__label"
                            ><span>A football story remembered</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 53: The dream starts somewhere"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="52"
                        type="button"
                    >
                        <img
                            alt="The dream starts somewhere — school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/53-young-football-dreamer.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>The dream starts somewhere</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 54: Ready to play"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="53"
                        type="button"
                    >
                        <img
                            alt="Ready to play — school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/54-young-player-portrait.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Ready to play</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 55: Together at the table"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="54"
                        type="button"
                    >
                        <img
                            alt="Together at the table — school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/55-shared-meal-outdoors.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Together at the table</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 56: A moment to share"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="55"
                        type="button"
                    >
                        <img
                            alt="A moment to share — school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/56-sharing-lunch.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A moment to share</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 57: We made something"
                        class="sl-photo"
                        data-cats="Learning"
                        data-photo="56"
                        type="button"
                    >
                        <img
                            alt="We made something — school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/57-digital-learning-team.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>We made something</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 58: Ideas on display"
                        class="sl-photo"
                        data-cats="Learning"
                        data-photo="57"
                        type="button"
                    >
                        <img
                            alt="Ideas on display — school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/58-learners-with-laptops.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Ideas on display</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 59: A screen full of possibilities"
                        class="sl-photo"
                        data-cats="Learning"
                        data-photo="58"
                        type="button"
                    >
                        <img
                            alt="A screen full of possibilities — school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/59-technology-work-on-display.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A screen full of possibilities</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 60: Away from the classroom"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="59"
                        type="button"
                    >
                        <img
                            alt="Away from the classroom — school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/60-school-outing-cafe.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Away from the classroom</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 61: Growing in confidence"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="60"
                        type="button"
                    >
                        <img
                            alt="Growing in confidence — school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/61-student-leadership-portrait.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Growing in confidence</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 62: Around the table"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="61"
                        type="button"
                    >
                        <img
                            alt="Around the table — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/62-friends-around-the-table.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Around the table</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 63: Time to catch up"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="62"
                        type="button"
                    >
                        <img
                            alt="Time to catch up — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/63-conversation-over-lunch.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Time to catch up</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 64: Good company"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="63"
                        type="button"
                    >
                        <img
                            alt="Good company — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/64-a-table-of-friends.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Good company</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 65: Shared moments"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="64"
                        type="button"
                    >
                        <img
                            alt="Shared moments — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/65-lunch-and-laughter.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Shared moments</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 66: A day out together"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="65"
                        type="button"
                    >
                        <img
                            alt="A day out together — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/66-dining-out-together.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A day out together</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 67: Welcome to our Visiting Day"
                        class="sl-photo"
                        data-cats="Events Visiting"
                        data-photo="66"
                        type="button"
                    >
                        <img
                            alt="Welcome to our Visiting Day — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/67-visiting-day-familiar-faces.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Welcome to our Visiting Day</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 68: Our courtyard, full of life"
                        class="sl-photo"
                        data-cats="Events Visiting"
                        data-photo="67"
                        type="button"
                    >
                        <img
                            alt="Our courtyard, full of life — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/68-visiting-day-courtyard.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Our courtyard, full of life</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 69: The joy of coming together"
                        class="sl-photo"
                        data-cats="Events Visiting"
                        data-photo="68"
                        type="button"
                    >
                        <img
                            alt="The joy of coming together — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/69-visiting-day-together.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>The joy of coming together</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 70: Conversations to remember"
                        class="sl-photo"
                        data-cats="Events Visiting"
                        data-photo="69"
                        type="button"
                    >
                        <img
                            alt="Conversations to remember — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/70-visiting-day-conversations.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Conversations to remember</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 71: A day of connection"
                        class="sl-photo"
                        data-cats="Events Visiting"
                        data-photo="70"
                        type="button"
                    >
                        <img
                            alt="A day of connection — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/71-visiting-day-moments.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A day of connection</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 72: Standing together"
                        class="sl-photo"
                        data-cats="Events"
                        data-photo="71"
                        type="button"
                    >
                        <img
                            alt="Standing together — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/72-student-team-lineup.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Standing together</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 73: Friends in blue"
                        class="sl-photo"
                        data-cats="Together"
                        data-photo="72"
                        type="button"
                    >
                        <img
                            alt="Friends in blue — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/73-girls-in-blue.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Friends in blue</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 74: Outside our usual setting"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="73"
                        type="button"
                    >
                        <img
                            alt="Outside our usual setting — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/74-outing-at-the-mall.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Outside our usual setting</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 75: Moments beyond the classroom"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="74"
                        type="button"
                    >
                        <img
                            alt="Moments beyond the classroom — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/75-school-outing-group.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Moments beyond the classroom</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 76: A moment for three"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="75"
                        type="button"
                    >
                        <img
                            alt="A moment for three — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/76-three-friends-outing.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A moment for three</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 77: A smile along the way"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="76"
                        type="button"
                    >
                        <img
                            alt="A smile along the way — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/77-friends-at-market-square.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>A smile along the way</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 78: Out and about"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="77"
                        type="button"
                    >
                        <img
                            alt="Out and about — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/78-market-square-visit.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Out and about</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        aria-label="View photo 79: Another picture to keep"
                        class="sl-photo"
                        data-cats="Outside"
                        data-photo="78"
                        type="button"
                    >
                        <img
                            alt="Another picture to keep — Keystone British Schools school-life photograph"
                            decoding="async"
                            height="329"
                            loading="lazy"
                            src="/media/phase01w/school-life/79-market-square-memories.png"
                            width="452"
                        /><span class="sl-photo__label"
                            ><span>Another picture to keep</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        type="button"
                        class="sl-photo"
                        data-photo="79"
                        data-cats="Events"
                        aria-label="View photo 80: A young voice heard"
                    >
                        <img
                            src="/media/phase01w/school-life/80-a-young-voice.png"
                            alt="A young learner speaking into a microphone with classmates gathered nearby — Keystone British Schools photograph"
                            width="452"
                            height="329"
                            loading="lazy"
                            decoding="async"
                        /><span class="sl-photo__label"
                            ><span>A young voice heard</span
                            ><span aria-hidden="true">↗</span></span
                        ></button
                    ><button
                        type="button"
                        class="sl-photo"
                        data-photo="80"
                        data-cats="Together"
                        aria-label="View photo 81: Joy in the courtyard"
                    >
                        <img
                            src="/media/phase01w/school-life/81-joy-in-the-courtyard.png"
                            alt="A cheerful group of Keystone pupils gathered together outdoors — Keystone British Schools photograph"
                            width="452"
                            height="329"
                            loading="lazy"
                            decoding="async"
                        /><span class="sl-photo__label"
                            ><span>Joy in the courtyard</span
                            ><span aria-hidden="true">↗</span></span
                        >
                    </button>
                </div>
                <div class="sl-gallery__counter">
                    <div class="sl-gallery__count">
                        <span id="gallery-counter">81</span> moments on display
                    </div>
                    <span>CLICK ANY PHOTO TO EXPLORE ↗</span>
                </div>
            </div>
        </section>
        <section aria-labelledby="sl-conclusion-title" class="sl-conclusion">
            <div>
                <span class="sl-eyebrow sl-hero__eyebrow"
                    >STILL WRITING OUR STORY</span
                >
                <h2 id="sl-conclusion-title">
                    There's more<br /><em>to discover.</em>
                </h2>
                <p>
                    Each new term brings another set of experiences. Come
                    explore where learning meets life.
                </p>
                <div class="sl-conclusion__links">
                    <a class="sl-action" href="/academics"
                        >Explore Academics <span aria-hidden="true">↗</span></a
                    ><a href="/the-school">Enter The School ↗</a>
                </div>
            </div>
            <div class="sl-conclusion__pic">
                <img
                    alt="Together for the moment — Keystone British Schools photograph"
                    decoding="async"
                    height="329"
                    loading="lazy"
                    src="/media/phase01w/school-life/13-special-gathering.png"
                    width="452"
                />
            </div>
        </section>

        <dialog
            aria-label="Student Life photo viewer"
            class="sl-gallery-dialog"
            id="sl-lightbox"
        >
            <div class="sl-dialog-shell">
                <div class="sl-dialog-head">
                    <span id="sl-dialog-index">01 / 81</span
                    ><button
                        aria-label="Close photo viewer"
                        class="sl-dialog-close"
                        id="sl-dialog-close"
                        type="button"
                    >
                        ×
                    </button>
                </div>
                <div class="sl-dialog-frame">
                    <img alt="" id="sl-dialog-img" />
                </div>
                <div class="sl-dialog-bottom">
                    <div class="sl-dialog-caption">
                        <strong id="sl-dialog-title"></strong>
                        <p
                            aria-live="polite"
                            class="sl-dialog-story"
                            id="sl-dialog-story"
                        ></p>
                    </div>
                    <div class="sl-dialog-nav">
                        <button
                            aria-label="Previous photo"
                            id="sl-dialog-prev"
                            type="button"
                        >
                            ←</button
                        ><button
                            aria-label="Next photo"
                            id="sl-dialog-next"
                            type="button"
                        >
                            →
                        </button>
                    </div>
                </div>
            </div>
        </dialog>
    </article>
    <PublishedSchoolLife v-bind="$attrs as any" />
</template>
<style src="../../../css/keystone-reference-school-life.css"></style>
