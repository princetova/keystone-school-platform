<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import {
    ArrowDown,
    ArrowRight,
    Compass,
    Laptop,
    Library,
    PenTool,
} from '@lucide/vue';
import HeroMedia from '@/components/public/HeroMedia.vue';
import PublicPricingTable from '@/components/public/PublicPricingTable.vue';
import RevealOnScroll from '@/components/public/RevealOnScroll.vue';

const learningPrinciples = [
    {
        number: '01',
        title: 'Curiosity before convention',
        copy: 'Learning begins with thoughtful questions, close attention and the confidence to explore ideas deeply.',
    },
    {
        number: '02',
        title: 'Understanding through practice',
        copy: 'Knowledge becomes meaningful when learners can apply it, communicate it and see where it leads.',
    },
    {
        number: '03',
        title: 'Character alongside achievement',
        copy: 'Academic ambition is strongest when it develops with responsibility, empathy and purpose.',
    },
];

const digitalPlans = [
    {
        icon: Library,
        title: 'Keystone Learning Hub',
        copy: 'A planned home for the digital library, revision resources, past questions and guided practice.',
    },
    {
        icon: Laptop,
        title: 'Connected school portals',
        copy: 'Future student, parent and teacher experiences designed around clear, role-aware access.',
    },
    {
        icon: PenTool,
        title: 'Electronic assessment',
        copy: 'A carefully engineered examination vision, including offline continuity and handwritten theory answers.',
    },
];
</script>

<template>
    <Head title="Keystone British Schools">
        <meta
            name="description"
            content="Keystone British Schools — nurturing excellent children for society and heaven."
        />
    </Head>

    <section
        id="top"
        class="relative flex min-h-[780px] items-end overflow-hidden bg-keystone-navy text-white sm:min-h-[860px] lg:min-h-screen"
        aria-labelledby="hero-title"
    >
        <HeroMedia
            image-src="/media/keystone/campus-facade-landscape.webp"
            image-alt="The grey and red school building at Keystone British Schools"
        />

        <div
            class="public-shell relative z-10 grid w-full gap-10 pt-40 pb-16 sm:pb-20 lg:grid-cols-[minmax(0,1fr)_18rem] lg:items-end lg:pb-20"
        >
            <div class="max-w-5xl">
                <p
                    class="mb-6 text-[0.7rem] font-bold tracking-[0.22em] text-keystone-gold uppercase sm:text-xs"
                >
                    Keystone British Schools
                </p>
                <h1
                    id="hero-title"
                    class="public-display max-w-5xl text-[clamp(3.25rem,8vw,7.8rem)] leading-[0.91] text-balance"
                >
                    Excellence,<br />nurtured with
                    <span class="text-keystone-gold">purpose.</span>
                </h1>
                <p
                    class="mt-7 max-w-2xl text-base leading-relaxed text-white/78 sm:text-lg lg:text-xl"
                >
                    Nurturing Excellent Children for Society &amp; Heaven.
                </p>
                <div class="mt-10 flex flex-wrap items-center gap-6">
                    <a
                        href="#school"
                        class="public-focus inline-flex items-center gap-3 bg-keystone-orange px-6 py-4 text-sm font-bold tracking-[0.08em] uppercase transition-transform duration-200 hover:-translate-y-1"
                    >
                        Discover Keystone
                        <ArrowDown class="size-4" aria-hidden="true" />
                    </a>
                    <a
                        href="#admissions"
                        class="public-focus public-link-line text-sm text-white"
                    >
                        Admissions overview
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </a>
                </div>
            </div>

            <div
                class="hidden border-l border-white/30 pl-6 text-sm leading-relaxed text-white/62 lg:block"
            >
                <span
                    class="block text-[0.65rem] font-bold tracking-[0.18em] text-keystone-gold uppercase"
                >
                    A considered beginning
                </span>
                <p class="mt-3">
                    A school experience shaped around learning, character and
                    the future each child is growing toward.
                </p>
            </div>
        </div>

        <div
            class="absolute right-0 bottom-0 hidden h-32 w-px bg-white/30 sm:block"
        />
    </section>

    <section
        id="school"
        class="public-section scroll-mt-24 bg-keystone-cream"
        aria-labelledby="school-title"
    >
        <div
            class="public-shell grid items-start gap-14 lg:grid-cols-[0.85fr_1.15fr] lg:gap-24"
        >
            <RevealOnScroll image class="lg:pt-20">
                <div class="relative ml-auto max-w-xl">
                    <img
                        src="/media/keystone/campus-courtyard-portrait.webp"
                        alt="An upward courtyard view of the Keystone school building"
                        class="aspect-[3/4] w-full object-cover"
                        decoding="async"
                        fetchpriority="low"
                    />
                    <div
                        class="absolute -right-4 -bottom-5 bg-keystone-royal px-6 py-5 text-white sm:-right-8"
                    >
                        <span
                            class="block text-[0.62rem] font-bold tracking-[0.2em] text-white/60 uppercase"
                        >
                            Our promise
                        </span>
                        <span class="public-display mt-1 block text-xl">
                            Every child matters.
                        </span>
                    </div>
                </div>
            </RevealOnScroll>

            <RevealOnScroll :delay="120">
                <p class="public-eyebrow">Our school</p>
                <h2
                    id="school-title"
                    class="public-display mt-6 max-w-3xl text-[clamp(2.6rem,5.4vw,5.5rem)] leading-[0.98] text-keystone-navy"
                >
                    Education should shape more than a result.
                </h2>
                <div
                    class="mt-10 grid gap-8 border-t border-keystone-navy/15 pt-8 sm:grid-cols-[1fr_1.2fr]"
                >
                    <p
                        class="public-display text-2xl leading-snug text-keystone-royal"
                    >
                        It should awaken confidence, curiosity and conscience.
                    </p>
                    <div
                        class="space-y-5 text-base leading-relaxed text-keystone-slate"
                    >
                        <p>
                            Keystone British Schools is building an educational
                            experience where academic excellence and personal
                            formation belong together.
                        </p>
                        <p>
                            Our digital home begins with the same intention: to
                            communicate clearly, welcome thoughtfully and grow
                            responsibly as the school evolves.
                        </p>
                    </div>
                </div>
            </RevealOnScroll>
        </div>
    </section>

    <section
        id="academics"
        class="public-section scroll-mt-24 overflow-hidden bg-keystone-royal text-white"
        aria-labelledby="academics-title"
    >
        <div class="public-shell">
            <RevealOnScroll>
                <div
                    class="grid gap-8 border-b border-white/22 pb-12 lg:grid-cols-[0.65fr_1.35fr] lg:items-end"
                >
                    <p class="public-eyebrow text-keystone-gold!">
                        Academic experience
                    </p>
                    <h2
                        id="academics-title"
                        class="public-display text-[clamp(2.8rem,6vw,6.4rem)] leading-[0.94]"
                    >
                        Learning with depth, direction and delight.
                    </h2>
                </div>
            </RevealOnScroll>

            <div class="mt-14 grid gap-14 lg:grid-cols-[1fr_0.92fr] lg:gap-24">
                <div>
                    <RevealOnScroll
                        v-for="(principle, index) in learningPrinciples"
                        :key="principle.number"
                        :delay="index * 90"
                    >
                        <article
                            class="grid gap-4 border-b border-white/18 py-8 sm:grid-cols-[4rem_1fr]"
                        >
                            <span
                                class="text-xs font-bold tracking-[0.18em] text-keystone-gold"
                            >
                                {{ principle.number }}
                            </span>
                            <div>
                                <h3 class="public-display text-2xl sm:text-3xl">
                                    {{ principle.title }}
                                </h3>
                                <p
                                    class="mt-3 max-w-xl leading-relaxed text-white/68"
                                >
                                    {{ principle.copy }}
                                </p>
                            </div>
                        </article>
                    </RevealOnScroll>
                </div>

                <RevealOnScroll image :delay="180">
                    <div class="relative lg:mt-20">
                        <img
                            src="/media/keystone/campus-entrance-portrait.webp"
                            alt="The entrance exterior of Keystone British Schools"
                            class="aspect-[4/5] w-full object-cover object-top"
                            decoding="async"
                            fetchpriority="low"
                        />
                        <div
                            class="absolute -bottom-1 -left-1 h-32 w-3 bg-keystone-orange"
                        />
                    </div>
                </RevealOnScroll>
            </div>
        </div>
    </section>

    <section
        id="digital-learning"
        class="public-section scroll-mt-24 bg-keystone-sand"
        aria-labelledby="digital-title"
    >
        <div class="public-shell">
            <RevealOnScroll>
                <div class="grid gap-8 lg:grid-cols-[0.65fr_1.35fr]">
                    <div>
                        <p class="public-eyebrow">Planned ecosystem</p>
                        <p
                            class="mt-7 max-w-sm text-sm leading-relaxed text-keystone-slate"
                        >
                            The capabilities below are part of Keystone's
                            approved platform vision. They are not yet presented
                            as operational services.
                        </p>
                    </div>
                    <div>
                        <h2
                            id="digital-title"
                            class="public-display text-[clamp(2.8rem,6vw,6.4rem)] leading-[0.94] text-keystone-navy"
                        >
                            A digital environment designed around learning.
                        </h2>
                    </div>
                </div>
            </RevealOnScroll>

            <div class="mt-16 border-t border-keystone-navy/18">
                <RevealOnScroll
                    v-for="(item, index) in digitalPlans"
                    :key="item.title"
                    :delay="index * 90"
                >
                    <article
                        class="grid gap-5 border-b border-keystone-navy/18 py-8 sm:grid-cols-[4rem_0.8fr_1.2fr] sm:items-start lg:py-10"
                    >
                        <component
                            :is="item.icon"
                            class="size-7 text-keystone-orange"
                            :stroke-width="1.5"
                            aria-hidden="true"
                        />
                        <h3
                            class="public-display text-2xl text-keystone-royal lg:text-3xl"
                        >
                            {{ item.title }}
                        </h3>
                        <p
                            class="max-w-2xl leading-relaxed text-keystone-slate"
                        >
                            {{ item.copy }}
                        </p>
                    </article>
                </RevealOnScroll>
            </div>
        </div>
    </section>

    <section
        id="student-life"
        class="scroll-mt-24 bg-keystone-ink text-white"
        aria-labelledby="life-title"
    >
        <div class="grid lg:grid-cols-[0.8fr_1.2fr]">
            <RevealOnScroll image>
                <div class="relative h-full min-h-[26rem] overflow-hidden">
                    <img
                        src="/media/keystone/campus-night-original.webp"
                        alt="Keystone's campus illuminated at night"
                        class="absolute inset-0 h-full w-full object-cover"
                        decoding="async"
                        fetchpriority="low"
                    />
                    <div
                        class="absolute inset-0 bg-[linear-gradient(180deg,rgba(11,20,48,0.08),rgba(11,20,48,0.8))]"
                    />
                </div>
            </RevealOnScroll>

            <div class="public-section px-[var(--public-gutter)] lg:px-20">
                <RevealOnScroll :delay="120">
                    <p class="public-eyebrow text-keystone-gold!">
                        Student life
                    </p>
                    <h2
                        id="life-title"
                        class="public-display mt-6 max-w-3xl text-[clamp(2.8rem,6vw,6rem)] leading-[0.95]"
                    >
                        The fullest school story happens beyond a timetable.
                    </h2>
                    <p
                        class="mt-8 max-w-2xl text-lg leading-relaxed text-white/66"
                    >
                        This space is prepared for verified stories of clubs,
                        activities, achievements and community life. Approved
                        student photography will be added only with the right
                        permissions in place.
                    </p>
                    <div
                        class="public-display mt-12 flex flex-wrap gap-x-8 gap-y-4 border-t border-white/16 pt-8 text-2xl text-keystone-gold sm:text-3xl"
                    >
                        <span>Create.</span>
                        <span>Contribute.</span>
                        <span>Belong.</span>
                    </div>
                </RevealOnScroll>
            </div>
        </div>
    </section>

    <section
        id="campus"
        class="public-section scroll-mt-24 bg-keystone-cream"
        aria-labelledby="campus-title"
    >
        <div class="public-shell">
            <RevealOnScroll>
                <div
                    class="grid gap-8 lg:grid-cols-[0.55fr_1.45fr] lg:items-end"
                >
                    <p class="public-eyebrow">Our environment</p>
                    <h2
                        id="campus-title"
                        class="public-display text-[clamp(2.8rem,6vw,6.4rem)] leading-[0.94] text-keystone-navy"
                    >
                        A campus with a character of its own.
                    </h2>
                </div>
            </RevealOnScroll>

            <div
                class="mt-14 grid gap-5 lg:grid-cols-12 lg:grid-rows-[25rem_18rem]"
            >
                <RevealOnScroll image class="lg:col-span-12">
                    <figure class="h-full">
                        <img
                            src="/media/keystone/campus-panorama.webp"
                            alt="A panoramic view across the Keystone school courtyard"
                            class="h-full min-h-[21rem] w-full object-cover"
                            decoding="async"
                            fetchpriority="low"
                        />
                        <figcaption class="mt-3 text-xs text-keystone-slate">
                            The school courtyard and main building.
                        </figcaption>
                    </figure>
                </RevealOnScroll>
                <RevealOnScroll image :delay="100" class="lg:col-span-7">
                    <img
                        src="/media/keystone/campus-facade-landscape.webp"
                        alt="The main façade of Keystone British Schools"
                        class="h-full min-h-[18rem] w-full object-cover"
                        decoding="async"
                        fetchpriority="low"
                    />
                </RevealOnScroll>
                <RevealOnScroll :delay="180" class="lg:col-span-5">
                    <div
                        class="flex h-full min-h-[18rem] flex-col justify-between bg-keystone-navy p-8 text-white lg:p-10"
                    >
                        <Compass
                            class="size-9 text-keystone-gold"
                            :stroke-width="1.4"
                            aria-hidden="true"
                        />
                        <div>
                            <p class="public-display text-3xl leading-tight">
                                See the school through authentic views.
                            </p>
                            <p
                                class="mt-4 text-sm leading-relaxed text-white/62"
                            >
                                Additional facilities and verified campus
                                details will be documented as approved material
                                becomes available.
                            </p>
                        </div>
                    </div>
                </RevealOnScroll>
            </div>
        </div>
    </section>

    <section
        id="fees"
        class="public-section scroll-mt-24 bg-white"
        aria-labelledby="fees-title"
    >
        <div class="public-shell">
            <div class="grid gap-10 lg:grid-cols-[0.6fr_1.4fr] lg:items-end">
                <RevealOnScroll>
                    <p class="public-eyebrow">Fee transparency</p>
                    <p
                        class="mt-6 max-w-sm text-sm leading-7 text-keystone-slate"
                    >
                        A 21st-inspired comparison structure prepared for
                        verified school figures. It is not a published fee
                        schedule or an offer.
                    </p>
                </RevealOnScroll>
                <RevealOnScroll :delay="90">
                    <h2
                        id="fees-title"
                        class="public-display text-[clamp(2.8rem,6vw,6.4rem)] leading-[0.94] text-keystone-navy"
                    >
                        A clear view of school costs.
                    </h2>
                </RevealOnScroll>
            </div>

            <RevealOnScroll :delay="140" class="mt-14 lg:mt-20">
                <PublicPricingTable />
            </RevealOnScroll>

            <p class="mt-6 max-w-4xl text-xs leading-6 text-keystone-slate">
                The categories above are disclosure placeholders only. Actual
                categories, amounts, inclusions, payment terms and availability
                will be published only after formal school approval.
            </p>
        </div>
    </section>

    <section
        id="admissions"
        class="scroll-mt-24 bg-keystone-orange text-white"
        aria-labelledby="admissions-title"
    >
        <div
            class="public-shell public-section grid gap-12 lg:grid-cols-[1.25fr_0.75fr] lg:items-end"
        >
            <RevealOnScroll>
                <p
                    class="text-xs font-bold tracking-[0.18em] text-keystone-navy uppercase"
                >
                    Admissions preview
                </p>
                <h2
                    id="admissions-title"
                    class="public-display mt-6 max-w-4xl text-[clamp(3rem,7vw,7.2rem)] leading-[0.9]"
                >
                    Is Keystone the right next chapter?
                </h2>
            </RevealOnScroll>
            <RevealOnScroll :delay="120">
                <div class="border-l border-white/35 pl-7">
                    <p class="text-lg leading-relaxed text-white/82">
                        Verified application dates, fees, requirements and
                        availability have not yet been supplied. This section
                        will become the entrance to a clear admissions journey
                        once those details are approved.
                    </p>
                    <a
                        href="#school"
                        class="public-focus public-link-line mt-8 text-sm"
                    >
                        Explore our school vision
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </a>
                </div>
            </RevealOnScroll>
        </div>
    </section>
</template>
