<script setup lang="ts">
import { computed, ref } from 'vue';

/** Editorial subject explorer. Illustrations demonstrate interaction; they are not live lessons. */
const disciplines = [
    {
        id: 'mathematics',
        number: '01',
        name: 'Mathematics',
        caption: 'Find the logic in every pattern.',
        kicker: 'PATTERNS / REASONING',
        title: 'A question becomes a possibility.',
        detail: 'Move one number and watch the curve respond. Learning becomes clearer when an idea can be explored.',
    },
    {
        id: 'science',
        number: '02',
        name: 'Science',
        caption: 'Look closer. Ask what happens next.',
        kicker: 'OBSERVE / QUESTION',
        title: 'Discovery starts with a closer look.',
        detail: 'From tiny particles to big questions, curiosity turns observation into understanding.',
    },
    {
        id: 'language',
        number: '03',
        name: 'Languages',
        caption: 'Give an idea its own voice.',
        kicker: 'EXPRESS / CONNECT',
        title: 'Every thought deserves a voice.',
        detail: 'Reading, writing and conversation give learners more ways to understand the world.',
    },
    {
        id: 'technology',
        number: '04',
        name: 'Digital Technology',
        caption: 'Turn an idea into something useful.',
        kicker: 'THINK / BUILD',
        title: 'Create more than you consume.',
        detail: 'Digital confidence begins with problem-solving, experimentation and purposeful making.',
    },
] as const;
const selectedIndex = ref(0);
const chosen = computed(
    () => disciplines[selectedIndex.value] ?? disciplines[0],
);
const graphLevel = ref(2);
const graphPath = computed(() => {
    const points: string[] = [];
    for (let i = 0; i <= 90; i++) {
        const x = -4.5 + i * 0.1;
        const screenX = 280 + x * 48;
        const screenY = 215 - (x * x - graphLevel.value * 2) * 11;
        points.push(
            `${i === 0 ? 'M' : 'L'}${screenX.toFixed(2)} ${screenY.toFixed(2)}`,
        );
    }
    return points.join(' ');
});
const selectedLabel = computed(
    () => `${chosen.value.name}: ${chosen.value.title}`,
);
function choose(index: number): void {
    selectedIndex.value = index;
}
function changeGraph(delta: number): void {
    graphLevel.value = Math.max(1, Math.min(4, graphLevel.value + delta));
}
</script>

<template>
    <section id="academics" class="kp-acad" aria-labelledby="kp-acad-title">
        <div class="kp-acad__shell">
            <div class="kp-acad__mast">
                <span class="kp-acad__eyebrow"
                    ><i aria-hidden="true"></i> 02 / ACADEMICS</span
                >
                <span class="kp-acad__chapter"
                    >A SCHOOL OF IDEAS <span aria-hidden="true">✳</span> A WORLD
                    OF POSSIBILITIES</span
                >
            </div>
            <div class="kp-acad__intro">
                <h2 id="kp-acad-title">
                    Learning is<br /><em>an active verb.</em>
                </h2>
                <p>
                    We want learning to be something students
                    <strong>do</strong> — investigate, discuss, test, and make
                    sense of. Take a look at the kinds of questions that can
                    open a subject up.
                </p>
            </div>
            <div class="kp-acad__lab">
                <div
                    class="kp-acad__index"
                    aria-label="Explore academic subjects"
                >
                    <p class="kp-acad__micro">
                        SELECT A DISCIPLINE <span>↘</span>
                    </p>
                    <button
                        v-for="(subject, index) in disciplines"
                        :key="subject.id"
                        type="button"
                        class="kp-acad__option"
                        :class="{ 'is-selected': selectedIndex === index }"
                        :aria-pressed="selectedIndex === index"
                        @click="choose(index)"
                    >
                        <span class="kp-acad__option-no">{{
                            subject.number
                        }}</span>
                        <span class="kp-acad__option-main"
                            ><strong>{{ subject.name }}</strong
                            ><small>{{ subject.caption }}</small></span
                        >
                        <span class="kp-acad__option-arrow" aria-hidden="true"
                            >↗</span
                        >
                    </button>
                    <p class="kp-acad__index-note">
                        <span aria-hidden="true">✳</span> Four illustrative
                        disciplines. This is a design preview, not the school's
                        complete subject catalogue.
                    </p>
                </div>
                <div
                    class="kp-acad__display"
                    role="region"
                    aria-label="Interactive academic concept demonstration"
                >
                    <div class="kp-acad__display-head">
                        <span>THE IDEA LAB / INTERACTIVE PREVIEW</span
                        ><span>{{ chosen.number }} / 04</span>
                    </div>
                    <div class="kp-acad__visual" :aria-label="selectedLabel">
                        <template v-if="chosen.id === 'mathematics'">
                            <div class="kp-acad__diagram-label">
                                FUNCTION STUDY / 001
                            </div>
                            <svg
                                class="kp-acad__graph"
                                viewBox="0 0 560 330"
                                role="img"
                                aria-label="A plotted quadratic curve changing as its constant is adjusted"
                            >
                                <defs>
                                    <pattern
                                        id="kp-acad-grid"
                                        width="48"
                                        height="48"
                                        patternUnits="userSpaceOnUse"
                                    >
                                        <path
                                            d="M 48 0 L 0 0 0 48"
                                            fill="none"
                                            stroke="#9cb7e0"
                                            stroke-opacity=".2"
                                            stroke-width="1"
                                        />
                                    </pattern>
                                </defs>
                                <rect
                                    x="0"
                                    y="0"
                                    width="560"
                                    height="330"
                                    fill="url(#kp-acad-grid)"
                                />
                                <path
                                    d="M 280 15 V 317 M 12 215 H 548"
                                    stroke="#d9e7ff"
                                    stroke-width="1.3"
                                    stroke-opacity=".6"
                                />
                                <path
                                    :d="graphPath"
                                    stroke="#ffb474"
                                    stroke-width="4"
                                    fill="none"
                                    stroke-linecap="round"
                                />
                                <circle
                                    :cx="280"
                                    :cy="215 + graphLevel * 22"
                                    r="6"
                                    fill="#ffb474"
                                />
                                <text
                                    x="525"
                                    y="198"
                                    fill="#d0dcef"
                                    font-size="13"
                                >
                                    x
                                </text>
                                <text
                                    x="294"
                                    y="24"
                                    fill="#d0dcef"
                                    font-size="13"
                                >
                                    y
                                </text>
                            </svg>
                            <div class="kp-acad__formula">
                                <span>y = x² − {{ graphLevel * 2 }}</span>
                                <div class="kp-acad__step">
                                    <button
                                        type="button"
                                        :disabled="graphLevel === 1"
                                        aria-label="Decrease graph constant"
                                        @click="changeGraph(-1)"
                                    >
                                        −</button
                                    ><span>ADJUST</span
                                    ><button
                                        type="button"
                                        :disabled="graphLevel === 4"
                                        aria-label="Increase graph constant"
                                        @click="changeGraph(1)"
                                    >
                                        +
                                    </button>
                                </div>
                            </div>
                        </template>
                        <template v-else-if="chosen.id === 'science'">
                            <div class="kp-acad__diagram-label">
                                OBSERVATION / 002
                            </div>
                            <div class="kp-acad__molecule" aria-hidden="true">
                                <div
                                    class="kp-acad__molecule-ring kp-acad__molecule-ring--a"
                                ></div>
                                <div
                                    class="kp-acad__molecule-ring kp-acad__molecule-ring--b"
                                ></div>
                                <div
                                    class="kp-acad__molecule-ring kp-acad__molecule-ring--c"
                                ></div>
                                <div class="kp-acad__molecule-nucleus">?</div>
                                <span
                                    class="kp-acad__particle kp-acad__particle--1"
                                ></span
                                ><span
                                    class="kp-acad__particle kp-acad__particle--2"
                                ></span
                                ><span
                                    class="kp-acad__particle kp-acad__particle--3"
                                ></span>
                            </div>
                            <p class="kp-acad__visual-foot">
                                OBSERVE
                                <span aria-hidden="true">→</span> QUESTION
                                <span aria-hidden="true">→</span> INVESTIGATE
                            </p>
                        </template>
                        <template v-else-if="chosen.id === 'language'">
                            <div class="kp-acad__diagram-label">
                                EXPRESSION / 003
                            </div>
                            <div class="kp-acad__wordplay">
                                <span>Words</span
                                ><span aria-hidden="true">↗</span
                                ><strong>shape<br /><em>worlds.</em></strong>
                            </div>
                            <p class="kp-acad__visual-foot">
                                READ / THINK / EXPRESS
                            </p>
                        </template>
                        <template v-else>
                            <div class="kp-acad__diagram-label">
                                CREATIVE LOGIC / 004
                            </div>
                            <div
                                class="kp-acad__terminal"
                                aria-label="Illustrative pseudocode"
                            >
                                <div>
                                    <i></i><i></i><i></i
                                    ><span>idea.js / illustration</span>
                                </div>
                                <code
                                    ><span>const</span> curiosity =
                                    <b>true</b>;<br /><span>if</span>
                                    (curiosity) {<br />&nbsp;&nbsp;ask();<br />&nbsp;&nbsp;experiment();<br />&nbsp;&nbsp;<em
                                        >buildSomethingNew();</em
                                    ><br />}</code
                                >
                            </div>
                            <p class="kp-acad__visual-foot">
                                IDEA → LOGIC → POSSIBILITY
                            </p>
                        </template>
                    </div>
                    <div
                        class="kp-acad__glass"
                        aria-live="polite"
                        aria-atomic="true"
                    >
                        <div>
                            <span>{{ chosen.kicker }}</span>
                            <h3>{{ chosen.title }}</h3>
                        </div>
                        <p>{{ chosen.detail }}</p>
                    </div>
                </div>
            </div>
            <div class="kp-acad__bottom">
                <span>THINKING IS A PRACTICE.</span
                ><span>NOT A PASSIVE EXPERIENCE.</span
                ><span aria-hidden="true">↘</span>
            </div>
        </div>
    </section>
</template>

<style src="../../../css/keystone-academics.css"></style>
