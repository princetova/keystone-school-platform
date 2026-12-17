<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { mountDiscovery } from './discovery-motion.mjs';

const experience = ref<HTMLElement | null>(null);
let dispose: (() => void) | undefined;
onMounted(() => {
    if (experience.value) dispose = mountDiscovery(experience.value);
});
onBeforeUnmount(() => dispose?.());
</script>

<template>
    <div class="kp-discovery" id="kp-discovery" ref="experience">
        <div
            aria-label="Welcome to Keystone"
            class="splash"
            id="splash"
            role="status"
        >
            <div class="splash-inner">
                <img
                    alt=""
                    data-photo="crest"
                    decoding="async"
                    src="/media/branding/keystone-crest.png"
                />
                <h2>Keystone British Schools</h2>
                <small>Discover the extraordinary within</small>
                <div class="loadline"></div>
            </div>
            <button class="skip" id="skipSplash">Skip introduction</button>
        </div>
        <section aria-label="Discover Keystone" class="journey" id="journey">
            <div class="viewport" id="viewport">
                <div class="track" id="track">
                    <section
                        class="panel hero"
                        data-chapter="Discover"
                        id="opening"
                    >
                        <picture class="discovery-hero-picture">
                            <source
                                media="(max-width: 900px)"
                                srcset="/media/discovery-v5/hero-mobile.webp"
                            />
                            <img
                                fetchpriority="high"
                                alt="AI-assisted editorial illustration of five Keystone students in aspirational outfits"
                                data-photo="hero"
                                decoding="async"
                                src="/media/discovery-v5/hero.webp"
                            />
                        </picture>
                        <div class="hero-content">
                            <div>
                                <div class="eyebrow">A place to become</div>
                                <p>
                                    Education is more than what we know. It is
                                    who we become, the friendships we make and
                                    the purpose we discover along the way.
                                </p>
                            </div>
                            <h1>BELONG<span>.</span></h1>
                        </div>
                        <a
                            class="hero-caption"
                            data-go="identity"
                            href="#identity"
                            ><span class="line"></span> Scroll to discover
                            <span aria-hidden="true">↓</span></a
                        >
                    </section>
                    <section
                        class="panel intro"
                        data-chapter="Our identity"
                        id="identity"
                    >
                        <div class="reveal">
                            <div class="eyebrow">01 / Our identity</div>
                            <h2>More than<br />a school.</h2>
                            <p>
                                At Keystone British Schools, learning is about
                                building knowledge, character and confidence. We
                                believe every child has something meaningful to
                                contribute.
                            </p>
                            <details>
                                <summary>Discover our purpose</summary>
                                <p>
                                    Our motto guides the journey: Nurturing
                                    Excellent Children for Society &amp; Heaven.
                                    We encourage curiosity, creativity,
                                    responsibility and compassion.
                                </p>
                            </details>
                        </div>
                    </section>
                    <div
                        aria-label="Keystone student portrait"
                        class="panel portrait-stage"
                    >
                        <span aria-hidden="true" class="stage-wall"></span
                        ><span aria-hidden="true" class="stage-floor"></span
                        ><span aria-hidden="true" class="stage-base"></span
                        ><span class="stage-word">Confidence / Character</span
                        ><img
                            loading="lazy"
                            alt="AI-assisted studio portrait of a smiling Keystone student in black top and red tartan skirt"
                            data-photo="welcome-cutout"
                            decoding="async"
                            src="/media/discovery-v5/welcome-cutout.webp"
                        />
                    </div>
                    <section
                        class="panel schools"
                        data-chapter="Our learning"
                        id="learning"
                    >
                        <div class="eyebrow">02 / The learning journey</div>
                        <h2 class="reveal">Our learning.</h2>
                        <div class="school-grid">
                            <article class="school-card reveal">
                                <img
                                    loading="lazy"
                                    alt="Two smiling students in matching blue school uniforms"
                                    data-photo="friends"
                                    decoding="async"
                                    src="/media/discovery-v5/friends.webp"
                                />
                                <h3>Junior school</h3>
                                <p>
                                    Build strong foundations, discover new
                                    interests and develop the confidence to ask
                                    questions.
                                </p>
                                <a
                                    class="btn"
                                    data-expand="academic"
                                    data-go="academic"
                                    href="#academic"
                                    >Explore <span>↗</span></a
                                >
                            </article>
                            <article class="school-card reveal">
                                <img
                                    loading="lazy"
                                    alt="Students exploring science with a microscope"
                                    data-photo="science"
                                    decoding="async"
                                    src="/media/discovery-v5/science.webp"
                                />
                                <h3>Senior school</h3>
                                <p>
                                    Deepen understanding, explore ideas and
                                    prepare for the next chapter of learning.
                                </p>
                                <a
                                    class="btn"
                                    data-expand="academic"
                                    data-go="academic"
                                    href="#academic"
                                    >Explore <span>↗</span></a
                                >
                            </article>
                            <article class="school-card reveal">
                                <img
                                    loading="lazy"
                                    alt="Student carrying books"
                                    data-photo="books"
                                    decoding="async"
                                    src="/media/discovery-v5/books.webp"
                                />
                                <h3>Creative learning</h3>
                                <p>
                                    Think independently, create with purpose and
                                    grow through practical experiences.
                                </p>
                                <a
                                    class="btn"
                                    data-expand="arts"
                                    data-go="arts"
                                    href="#arts"
                                    >Explore <span>↗</span></a
                                >
                            </article>
                        </div>
                    </section>
                    <section
                        aria-label="Moving gallery of real school photographs"
                        class="panel mosaic"
                        data-chapter="Life in motion"
                        id="moments"
                    >
                        <div class="reel">
                            <div
                                class="reel-inner"
                                data-reel="science,science-pair,science-practical,science-group,books,white-uniforms"
                            ></div>
                        </div>
                        <div class="reel">
                            <div
                                class="reel-inner"
                                data-reel="friends-lunch,boys-lunch,girls-lunch,boys-table,family-day,community-outing"
                            ></div>
                        </div>
                        <div class="reel">
                            <div
                                class="reel-inner"
                                data-reel="group-original,celebration,friends,dance,football,portrait"
                            ></div>
                        </div>
                        <button
                            aria-pressed="false"
                            class="mosaic-label"
                            id="galleryPause"
                            type="button"
                        >
                            Pause photo gallery
                        </button>
                    </section>
                    <section
                        class="panel philosophy"
                        data-chapter="Find your passion"
                        id="possibilities"
                    >
                        <div class="reveal">
                            <div class="eyebrow">
                                03 / Our approach to learning
                            </div>
                            <h2>Be curious.<br /><em>Be bold.</em></h2>
                            <p>
                                Ask another question. Try a new idea. Find a way
                                to express yourself. Growth happens when we
                                discover what we are capable of, both inside and
                                outside the classroom.
                            </p>
                            <p
                                class="eyebrow"
                                style="font-size: 11px; margin-top: 30px"
                            >
                                Explore the student portraits
                                <span aria-hidden="true">→</span>
                            </p>
                        </div>
                    </section>
                    <section
                        class="panel passion academic"
                        data-chapter="Academics"
                        id="academic"
                    >
                        <span class="tag">01 / Academics</span>
                        <div aria-hidden="true" class="info" id="academic-info">
                            <h2 class="vertical-title">Academics</h2>
                            <div class="info-body">
                                <strong
                                    >Curiosity is the beginning of
                                    understanding.</strong
                                >
                                <p>
                                    Reading, mathematics, science and technology
                                    encourage students to think clearly, connect
                                    ideas and develop the skills to meet new
                                    challenges. Our approach values thoughtful
                                    questions and practical learning.
                                </p>
                                <a
                                    class="btn"
                                    data-go="learning"
                                    href="#learning"
                                    >Our learning ↗</a
                                >
                            </div>
                        </div>
                        <img
                            loading="lazy"
                            alt="AI-assisted studio concept of a Keystone student carrying textbooks"
                            class="student"
                            data-photo="academics-cutout"
                            decoding="async"
                            src="/media/discovery-v5/academics-cutout.webp"
                        /><button
                            aria-controls="academic-info"
                            aria-expanded="false"
                            aria-label="Expand academics"
                            class="plus"
                        >
                            +
                        </button>
                    </section>
                    <section
                        class="panel passion arts"
                        data-chapter="Creative expression"
                        id="arts"
                    >
                        <span class="tag">02 / Creative expression</span>
                        <div aria-hidden="true" class="info" id="arts-info">
                            <h2 class="vertical-title">The arts</h2>
                            <div class="info-body">
                                <strong
                                    >Find your voice. Share your
                                    imagination.</strong
                                >
                                <p>
                                    Creative expression allows students to
                                    explore ideas through movement, performance,
                                    design and the visual arts. Every new
                                    project is an opportunity to try something
                                    different and develop confidence.
                                </p>
                                <a class="btn" data-go="moments" href="#moments"
                                    >School moments ↗</a
                                >
                            </div>
                        </div>
                        <img
                            loading="lazy"
                            alt="AI-assisted costume concept of a student in a blue and ivory dance costume"
                            class="student"
                            data-photo="arts-costume-concept"
                            decoding="async"
                            src="/media/discovery-v5/arts-costume-concept.webp"
                        /><button
                            aria-controls="arts-info"
                            aria-expanded="false"
                            aria-label="Expand creative expression"
                            class="plus"
                        >
                            +</button
                        ><span class="concept-label">Costume concept</span>
                    </section>
                    <section
                        class="panel passion sports"
                        data-chapter="Sports"
                        id="sports"
                    >
                        <span class="tag">03 / Sports</span>
                        <div aria-hidden="true" class="info" id="sports-info">
                            <h2 class="vertical-title">Sports</h2>
                            <div class="info-body">
                                <strong>Learn to work together.</strong>
                                <p>
                                    Movement, play and healthy competition
                                    encourage perseverance, teamwork and
                                    self-discipline. The lessons of sporting
                                    activity extend beyond a game: they shape
                                    how we react to challenges and support one
                                    another.
                                </p>
                                <a class="btn" data-go="moments" href="#moments"
                                    >School moments ↗</a
                                >
                            </div>
                        </div>
                        <img
                            loading="lazy"
                            alt="AI-assisted portrait concept of the approved student in a white Real Madrid football kit with a ball"
                            class="student"
                            data-photo="sports-costume-concept"
                            decoding="async"
                            src="/media/discovery-v5/sports-costume-concept.webp"
                        /><button
                            aria-controls="sports-info"
                            aria-expanded="false"
                            aria-label="Expand sports"
                            class="plus"
                        >
                            +</button
                        ><span class="concept-label">Costume concept</span>
                    </section>
                    <section
                        class="panel facts"
                        data-chapter="Our foundations"
                        id="values"
                    >
                        <div class="eyebrow">04 / What matters</div>
                        <h2 class="reveal">Our foundations.</h2>
                        <div class="facts-grid">
                            <article class="fact reveal" tabindex="0">
                                <strong>01.</strong>
                                <div class="fact-frame">
                                    <img
                                        loading="lazy"
                                        alt="Students working together in a science lesson"
                                        data-photo="science"
                                        decoding="async"
                                        src="/media/discovery-v5/science.webp"
                                    />
                                </div>
                                <h3>Understanding</h3>
                                <p>
                                    Learn by asking, exploring and connecting
                                    ideas.
                                </p>
                            </article>
                            <article class="fact reveal" tabindex="0">
                                <strong>02.</strong>
                                <div class="fact-frame">
                                    <img
                                        loading="lazy"
                                        alt="Student expressing herself through movement"
                                        data-photo="dance"
                                        decoding="async"
                                        src="/media/discovery-v5/dance.webp"
                                    />
                                </div>
                                <h3>Expression</h3>
                                <p>
                                    Discover your abilities and develop your
                                    creativity.
                                </p>
                            </article>
                            <article class="fact reveal" tabindex="0">
                                <strong>03.</strong>
                                <div class="fact-frame">
                                    <img
                                        loading="lazy"
                                        alt="Keystone students celebrating together"
                                        data-photo="community"
                                        decoding="async"
                                        src="/media/discovery-v5/community.webp"
                                    />
                                </div>
                                <h3>Community</h3>
                                <p>Build friendships and grow in character.</p>
                            </article>
                        </div>
                    </section>
                    <div
                        aria-label="Keystone student on a blue podium"
                        class="panel portrait-stage vision-stage"
                    >
                        <span aria-hidden="true" class="stage-wall"></span
                        ><span aria-hidden="true" class="stage-floor"></span
                        ><span aria-hidden="true" class="stage-base"></span
                        ><span class="stage-word">Purpose / Wisdom</span
                        ><img
                            loading="lazy"
                            alt="AI-assisted studio portrait of a Keystone student in black top and red tartan skirt"
                            data-photo="vision-cutout"
                            decoding="async"
                            src="/media/discovery-v5/vision-cutout.webp"
                        />
                    </div>
                    <section
                        class="panel vision"
                        data-chapter="Our vision"
                        id="vision"
                    >
                        <div class="vision-text reveal">
                            <div class="eyebrow">05 / Our vision</div>
                            <h2>Built for<br />purpose.</h2>
                            <p>
                                Our vision is to ensure that parents &amp;
                                guardians get their desires and aspirations, and
                                that children are equipped and poised to become
                                KEYSTONES of their homes and society, through
                                the wisdom of God.
                            </p>
                            <a class="btn" data-go="next" href="#next"
                                >Continue to The School
                                <span aria-hidden="true">↗</span></a
                            >
                        </div>
                    </section>
                    <section
                        class="panel final"
                        data-chapter="The School"
                        id="next"
                    >
                        <img
                            loading="lazy"
                            alt="Actual Keystone British Schools campus panorama"
                            data-photo="campus-panorama"
                            decoding="async"
                            src="/media/discovery-v5/campus-panorama.webp"
                        />
                        <div class="final-copy reveal">
                            <div class="eyebrow">The journey continues</div>
                            <h2>The School.</h2>
                            <p>
                                Discover our identity, our educational approach
                                and the values that connect the Keystone
                                community.
                            </p>
                            <a class="btn glass" href="/the-school#the-school"
                                >Enter The School
                                <span aria-hidden="true">↗</span></a
                            >
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </div>
</template>

<style src="../../../css/keystone-discovery-v5.css"></style>
