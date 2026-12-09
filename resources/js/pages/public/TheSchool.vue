<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useCinematicReveal } from '@/composables/useCinematicReveal';

const pageRoot = ref<HTMLElement | null>(null);
useCinematicReveal(pageRoot);
</script>

<template>
    <Head title="The School" />
    <article ref="pageRoot" class="kw-page kw-school">
        <header class="kw-hero kw-school__hero">
            <div class="kw-hero__media" aria-hidden="true">
                <img
                    src="/media/phase01w/students-studio.webp"
                    alt=""
                    width="1920"
                    height="1280"
                    fetchpriority="high"
                />
            </div>
            <div class="kw-hero__veil"></div>
            <div class="kw-shell kw-hero__content">
                <p class="kw-kicker kw-reveal">THE SCHOOL / KEYSTONE</p>
                <h1 class="kw-reveal">
                    Let curiosity<br />lead <em>the way.</em>
                </h1>
                <p class="kw-hero__intro kw-reveal">
                    A learning community where knowledge, character and purpose
                    grow together.
                </p>
                <a class="kw-text-link kw-reveal" href="#foundation">
                    Discover our foundation <span aria-hidden="true">↓</span>
                </a>
            </div>
        </header>

        <section id="foundation" class="kw-section kw-section--paper">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal">
                    <p class="kw-kicker">OUR FOUNDATION / WHAT GUIDES US</p>
                    <h2>A school with<br /><em>clear purpose.</em></h2>
                </div>
                <p class="kw-lead kw-reveal">
                    Our vision and mission guide the way we teach, care and help
                    every child grow.
                </p>
            </div>
            <div class="kw-shell kw-purpose-grid">
                <article class="kw-purpose kw-reveal">
                    <span>01 / OUR VISION</span>
                    <h3>Our <em>vision.</em></h3>
                    <p>
                        To see parents’ and guardians’ hopes and aspirations
                        fulfilled, and to equip children to become keystones of
                        their homes and society through the wisdom of God.
                    </p>
                </article>
                <article class="kw-purpose kw-purpose--blue kw-reveal">
                    <span>02 / OUR MISSION</span>
                    <h3>Our <em>mission.</em></h3>
                    <p>
                        To transform lives by inspiring positive, godly growth
                        and developing excellent, confident learners who can
                        compete academically and grow spiritually within Nigeria
                        and beyond. Through reverence for God, sound moral
                        values, and a commitment to learning, we strive to make
                        Keystone a caring and welcoming community where every
                        individual is valued.
                    </p>
                </article>
            </div>
        </section>

        <section class="kw-section kw-leadership">
            <div class="kw-shell kw-leadership__grid">
                <figure class="kw-leadership__portrait kw-reveal">
                    <img
                        src="/media/phase01w/branding/Director_and_Proprietress_4K.webp"
                        alt="Director and Proprietress of Keystone British Schools standing together"
                        width="1431"
                        height="1920"
                        loading="lazy"
                    />
                    <figcaption>
                        THE DIRECTOR &amp; MUMMY TOBY / PROPRIETRESS
                    </figcaption>
                </figure>
                <div class="kw-leadership__copy kw-reveal">
                    <p class="kw-kicker">OUR SCHOOL LEADERSHIP</p>
                    <h2>A vision built<br /><em>together.</em></h2>
                    <p class="kw-lead">
                        Behind Keystone British Schools are people who believe
                        that education should shape knowledge, character and
                        purpose.
                    </p>
                    <p>
                        We acknowledge our Director and Mummy Toby, our
                        Proprietress, for their leadership, commitment and care
                        for the Keystone community, as we continue nurturing
                        excellent children for society and heaven.
                    </p>
                </div>
            </div>
        </section>

        <section class="kw-section kw-section--navy">
            <div class="kw-shell kw-editorial-split">
                <div class="kw-reveal">
                    <p class="kw-kicker">LEARNING IN MOTION</p>
                    <h2>Beyond the lesson.<br /><em>Into life.</em></h2>
                </div>
                <p class="kw-lead kw-reveal">
                    Keystone invites learners to question, make, collaborate and
                    take what they discover beyond the classroom.
                </p>
            </div>
            <div class="kw-shell kw-paths">
                <Link href="/academics" class="kw-path kw-reveal">
                    <span>01</span>
                    <strong>Explore academics</strong>
                    <small>How learning takes shape at Keystone.</small>
                </Link>
                <Link href="/school-life" class="kw-path kw-reveal">
                    <span>02</span>
                    <strong>Experience school life</strong>
                    <small>Belonging, activity and shared moments.</small>
                </Link>
                <Link href="/admissions" class="kw-path kw-reveal">
                    <span>03</span>
                    <strong>Begin your journey</strong>
                    <small>A clear route into the Keystone community.</small>
                </Link>
            </div>
        </section>
    </article>
</template>
