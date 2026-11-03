<script setup lang="ts">
import { computed, ref } from 'vue';

/** Original fictional prose for a non-production library reader preview. */
const pages = [
    {
        chapter: '01 / THE QUESTION',
        passage:
            'The little light on Ada’s desk refused to glow. She checked the wire, then the switch, then the battery one more time. Across the room, the rain tapped at the windows. “Perhaps the light isn’t broken,” she thought. “Perhaps I haven’t asked the right question yet.”',
    },
    {
        chapter: '02 / THE DISCOVERY',
        passage:
            'She opened her notebook and drew what she could see. One line connected the battery to the lamp. Another disappeared behind the wooden frame. Ada traced it slowly. There, hidden beneath a fold of tape, was a gap no wider than a grain of rice.',
    },
    {
        chapter: '03 / THE FIRST SPARK',
        passage:
            'Ada joined the wire carefully and pressed the switch. A warm circle of light appeared on the ceiling. It was a small thing, a single lamp in a quiet room. But she smiled, because the best part had not been the light. It had been finding her own way to it.',
    },
] as const;
const pageIndex = ref(0);
const selectedPage = computed(() => pages[pageIndex.value] ?? pages[0]);
function turn(delta: number): void {
    pageIndex.value = Math.max(
        0,
        Math.min(pages.length - 1, pageIndex.value + delta),
    );
}
</script>

<template>
    <section
        id="digital-learning"
        class="kp-digital"
        aria-labelledby="kp-digital-title"
    >
        <div class="kp-digital__shell">
            <div class="kp-digital__overline">
                <span><i aria-hidden="true"></i> 03 / THE DIGITAL FUTURE</span
                ><span>DESIGN PREVIEW / IN DEVELOPMENT</span>
            </div>
            <div class="kp-digital__grid">
                <div class="kp-digital__copy">
                    <p class="kp-digital__kicker">
                        A WORLD OF LEARNING BEYOND THE BELL
                    </p>
                    <h2 id="kp-digital-title">
                        The next chapter<br />is <em>interactive.</em>
                    </h2>
                    <p class="kp-digital__intro">
                        We're designing a connected space where students can
                        read original stories, practise what they've learned,
                        and return to their work with confidence.
                    </p>
                    <div
                        class="kp-digital__plan"
                        aria-label="Planned digital learning areas"
                    >
                        <div>
                            <span>01</span><strong>Keystone Library</strong
                            ><small>Original stories and reading journeys</small
                            ><b>PLANNED</b>
                        </div>
                        <div>
                            <span>02</span
                            ><strong>Practice &amp; Quizzes</strong
                            ><small>Questions, explanations and revision</small
                            ><b>PLANNED</b>
                        </div>
                        <div>
                            <span>03</span
                            ><strong>Electronic Examinations</strong
                            ><small>Objective and handwritten theory work</small
                            ><b>PLANNED</b>
                        </div>
                    </div>
                </div>
                <div class="kp-digital__stage">
                    <div class="kp-digital__halo" aria-hidden="true"></div>
                    <div
                        class="kp-digital__paper-shadow"
                        aria-hidden="true"
                    ></div>
                    <div
                        class="kp-digital__reader"
                        aria-label="Keystone Library interactive fictional reading preview"
                    >
                        <div class="kp-digital__reader-head">
                            <span class="kp-digital__reader-logo"
                                ><img
                                    src="/media/branding/keystone-crest.png"
                                    alt=""
                                    width="311"
                                    height="328"
                                    loading="lazy" /></span
                            ><span>KEYSTONE LIBRARY</span
                            ><span>READING PREVIEW</span>
                        </div>
                        <div class="kp-digital__reader-body">
                            <div class="kp-digital__reader-meta">
                                <span>ORIGINAL STORY / DRAFT</span
                                ><span>VOL. 001</span>
                            </div>
                            <h3>The First<br /><em>Spark.</em></h3>
                            <div class="kp-digital__reader-chapter">
                                {{ selectedPage.chapter }}
                            </div>
                            <p
                                :key="pageIndex"
                                class="kp-digital__passage"
                                aria-live="polite"
                            >
                                {{ selectedPage.passage }}
                            </p>
                        </div>
                        <div class="kp-digital__reader-controls">
                            <span
                                >PAGE
                                {{ String(pageIndex + 1).padStart(2, '0') }}
                                <i>/</i> 03</span
                            >
                            <div
                                class="kp-digital__progress"
                                aria-hidden="true"
                            >
                                <span
                                    :style="{
                                        width: `${((pageIndex + 1) / pages.length) * 100}%`,
                                    }"
                                ></span>
                            </div>
                            <div class="kp-digital__arrows">
                                <button
                                    type="button"
                                    aria-label="Previous story page"
                                    :disabled="pageIndex === 0"
                                    @click="turn(-1)"
                                >
                                    ←</button
                                ><button
                                    type="button"
                                    aria-label="Next story page"
                                    :disabled="pageIndex === pages.length - 1"
                                    @click="turn(1)"
                                >
                                    →
                                </button>
                            </div>
                        </div>
                    </div>
                    <span class="kp-digital__stage-aside"
                        >STORIES / IDEAS / IMAGINATION</span
                    >
                </div>
            </div>
            <div class="kp-digital__footer">
                <span>A LEARNING ECOSYSTEM IN THE MAKING</span
                ><span>READ <b>✳</b> PRACTISE <b>✳</b> GROW</span>
            </div>
        </div>
    </section>
</template>

<style src="../../../css/keystone-digital.css"></style>
