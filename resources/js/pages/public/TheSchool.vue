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

        <section id="campus" class="kw-section kw-leadership">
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

        <section id="academics" class="kw-section kw-school-feature kw-school-feature--paper">
            <div class="kw-shell kw-school-feature__grid">
                <div class="kw-school-feature__copy kw-reveal">
                    <p class="kw-kicker">ACADEMICS / THE JOURNEY</p>
                    <h2>Learning with<br /><em>room to grow.</em></h2>
                    <p class="kw-lead">From confident foundations to deeper exploration, each stage opens the next door.</p>
                    <Link href="/academics" class="kw-button">Explore academics <span aria-hidden="true">↗</span></Link>
                </div>
                <figure class="kw-school-feature__media kw-reveal">
                    <img src="/media/phase01w/digital-learners.webp" alt="Keystone learners working together with digital tools" width="1600" height="1067" loading="lazy" />
                    <figcaption>01 / THE ACADEMIC EXPERIENCE</figcaption>
                </figure>
            </div>
        </section>

        <section id="digital-learning" class="kw-section kw-school-feature kw-school-feature--navy">
            <div class="kw-shell kw-school-feature__grid kw-school-feature__grid--reverse">
                <div class="kw-school-feature__copy kw-reveal">
                    <p class="kw-kicker">DIGITAL LEARNING / IDEAS IN PRACTICE</p>
                    <h2>Curiosity becomes<br /><em>something real.</em></h2>
                    <p class="kw-lead">Learners make, test and communicate with the tools that help ideas travel beyond the classroom.</p>
                    <Link href="/academics#learning-in-action" class="kw-text-link">See learning in action <span aria-hidden="true">↗</span></Link>
                </div>
                <figure class="kw-school-feature__media kw-reveal">
                    <img src="/media/phase01w/science-learners.webp" alt="Keystone learners exploring a practical lesson" width="1600" height="1067" loading="lazy" />
                    <figcaption>02 / LEARNING BY DOING</figcaption>
                </figure>
            </div>
        </section>

        <section id="student-life" class="kw-section kw-school-feature kw-school-feature--paper">
            <div class="kw-shell kw-school-feature__grid">
                <div class="kw-school-feature__copy kw-reveal">
                    <p class="kw-kicker">STUDENT LIFE / BEYOND THE LESSON</p>
                    <h2>Life happens<br /><em>in full colour.</em></h2>
                    <p class="kw-lead">Friendship, movement and the everyday moments that make a school community feel like home.</p>
                    <Link href="/school-life" class="kw-button">Explore student life <span aria-hidden="true">↗</span></Link>
                </div>
                <figure class="kw-school-feature__media kw-reveal">
                    <img src="/media/phase01w/student-life-editorial-hero.png" alt="Keystone student life in full colour" width="1672" height="941" loading="lazy" />
                    <figcaption>03 / ONE COMMUNITY, MANY MOMENTS</figcaption>
                </figure>
            </div>
        </section>

        <section id="admissions" class="kw-section kw-school-feature kw-school-feature--navy">
            <div class="kw-shell kw-school-feature__grid kw-school-feature__grid--reverse">
                <div class="kw-school-feature__copy kw-reveal">
                    <p class="kw-kicker">ADMISSIONS / YOUR FIRST STEP</p>
                    <h2>It starts with<br /><em>a hello.</em></h2>
                    <p class="kw-lead">Begin with a clear conversation and continue through the secure applicant journey.</p>
                    <Link href="/admissions" class="kw-text-link">Explore admissions <span aria-hidden="true">↗</span></Link>
                </div>
                <figure class="kw-school-feature__media kw-reveal">
                    <img src="/media/phase01w/keystone-admissions-building.webp" alt="Keystone British Schools campus building" width="1152" height="2048" loading="lazy" />
                    <figcaption>04 / A CLEAR PATH, A BRIGHT START</figcaption>
                </figure>
            </div>
        </section>

        <section id="alumni" class="kw-section kw-school-feature kw-school-feature--paper">
            <div class="kw-shell kw-school-feature__grid">
                <div class="kw-school-feature__copy kw-reveal">
                    <p class="kw-kicker">ALUMNI / A LIFELONG CONNECTION</p>
                    <h2>Once a Keystone.<br /><em>Always a Keystone.</em></h2>
                    <p class="kw-lead">A quiet space held for the stories and programme to come.</p>
                    <Link href="/alumni" class="kw-button">Visit alumni <span aria-hidden="true">↗</span></Link>
                </div>
                <figure class="kw-school-feature__media kw-reveal">
                    <img src="/media/phase01w/portrait-four.webp" alt="Keystone alumni portrait" width="1200" height="1600" loading="lazy" />
                    <figcaption>05 / THE CONNECTION CONTINUES</figcaption>
                </figure>
            </div>
        </section>
    </article>
</template>
