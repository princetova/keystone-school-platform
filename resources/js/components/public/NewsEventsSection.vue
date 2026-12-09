<script setup lang="ts">
/** Display-only public newsroom. Parent must pass approved published records. */
interface PublicStory {
    id: string;
    url: string;
    category: string;
    eyebrow: string;
    title: string;
    summary: string;
    issueLabel?: string;
}
interface PublicEvent {
    id: string;
    url: string;
    dateLabel: string;
    type: string;
    title: string;
    note?: string | null;
}
withDefaults(
    defineProps<{ stories?: PublicStory[]; events?: PublicEvent[] }>(),
    { stories: () => [], events: () => [] },
);
</script>

<template>
    <section id="news-events" class="kp-news" aria-labelledby="kp-news-title">
        <div class="kp-news__container">
            <div class="kp-news__topline">
                <span class="kp-news__bullet" aria-hidden="true"></span
                ><span>06 / NEWS &amp; EVENTS</span
                ><span class="kp-news__topline-right"
                    >THE KEYSTONE EDITION
                    <span aria-hidden="true">✳</span></span
                >
            </div>
            <header class="kp-news__heading">
                <div>
                    <span class="kp-news__eyebrow">A COMMUNITY IN MOTION</span>
                    <h2 id="kp-news-title">
                        Every day, a story<br /><em>worth telling.</em>
                    </h2>
                </div>
                <div class="kp-news__heading-aside">
                    <span class="kp-news__issue-no">K / 06</span>
                    <p>
                        When the school publishes verified news and events, this
                        is where the community will find them.
                    </p>
                </div>
            </header>
            <!-- Editorial ribbon: school values, not fabricated news. Decorative repetitions are hidden from assistive technology. -->
            <div class="kp-news__ticker-stage">
                <div
                    class="kp-news__ticker"
                    role="img"
                    aria-label="Keystone editorial themes: Curious minds, stronger together, learning in motion, a world of possibility"
                >
                    <div class="kp-news__ticker-viewport">
                        <div class="kp-news__ticker-track" aria-hidden="true">
                            <div class="kp-news__ticker-group">
                                <span>CURIOUS MINDS</span><i>✳</i
                                ><span>STRONGER TOGETHER</span><i>✳</i
                                ><span>LEARNING IN MOTION</span><i>✳</i
                                ><span>A WORLD OF POSSIBILITY</span><i>✳</i>
                            </div>
                            <div class="kp-news__ticker-group">
                                <span>CURIOUS MINDS</span><i>✳</i
                                ><span>STRONGER TOGETHER</span><i>✳</i
                                ><span>LEARNING IN MOTION</span><i>✳</i
                                ><span>A WORLD OF POSSIBILITY</span><i>✳</i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="kp-news__rule">
                <span>THE KEYSTONE JOURNAL</span
                ><span>IDEAS / PEOPLE / MOMENTS</span
                ><span>OFFICIAL PUBLIC UPDATES</span>
            </div>
            <div class="kp-news__editorial kp-news__editorial--curated">
                <div class="kp-news__feature">
                    <div
                        class="kp-news__feature-art kp-news__feature-art--editorial"
                        aria-hidden="true"
                    >
                        <div class="kp-news__art-top">
                            <span>OPEN PAGES / FUTURE STORIES</span
                            ><span>✶</span>
                        </div>
                        <div class="kp-news__art-symbol">
                            <img
                                src="/media/branding/keystone-crest.png"
                                alt=""
                                width="311"
                                height="328"
                                loading="lazy"
                            />
                        </div>
                        <div class="kp-news__glass-stamp">
                            <span>THE SCHOOL JOURNAL</span
                            ><b>Stories with purpose.</b><i>✳</i>
                        </div>
                        <div class="kp-news__art-bottom">
                            <span>THE NEXT STORY BEGINS HERE</span
                            ><span>KEYSTONE</span>
                        </div>
                    </div>
                    <div class="kp-news__feature-body">
                        <div class="kp-news__story-meta">
                            <span>OUR COMMUNITY / NEWSROOM</span
                            ><span>PUBLICATION STATUS</span>
                        </div>
                        <h3>Good stories deserve to be told well.</h3>
                        <p>
                            This space is reserved for verified school
                            announcements, student achievements and community
                            moments. No example stories are being presented as
                            real news.
                        </p>
                        <span class="kp-news__story-end"
                            >PUBLIC CONTENT APPEARS ONLY AFTER SCHOOL
                            APPROVAL</span
                        >
                    </div>
                </div>
                <div class="kp-news__index">
                    <div class="kp-news__index-head">
                        <span>RECENT STORIES</span
                        ><span
                            >{{
                                String(stories.length).padStart(2, '0')
                            }}
                            PUBLISHED</span
                        >
                    </div>
                    <p
                        v-if="!stories.length"
                        class="kp-news__index-empty kp-news__index-empty--large"
                    >
                        No public news has been published yet.<br /><small
                            >Approved updates will appear here.</small
                        >
                    </p>
                    <article
                        v-for="story in stories"
                        :key="story.id"
                        class="kp-news__published-item"
                    >
                        <small
                            >{{ story.category }} / {{ story.eyebrow }}</small
                        >
                        <h3>
                            <a :href="story.url">{{ story.title }}</a>
                        </h3>
                        <p>{{ story.summary }}</p>
                    </article>
                    <div class="kp-news__index-notice">
                        <span class="kp-news__notice-mark" aria-hidden="true"
                            >✳</span
                        >
                        <p>
                            Only school-approved information should be displayed
                            here. Open any published headline to read its
                            complete article.
                        </p>
                    </div>
                </div>
            </div>
            <div class="kp-news__events">
                <div class="kp-news__events-head">
                    <span class="kp-news__events-kicker"
                        >THE SCHOOL CALENDAR</span
                    >
                    <h3>On the <em>horizon.</em></h3>
                    <p>
                        Upcoming public events will be shared here when
                        confirmed.
                    </p>
                </div>
                <div class="kp-news__events-list">
                    <p
                        v-if="!events.length"
                        class="kp-news__events-empty kp-news__events-empty--large"
                    >
                        No public events have been announced yet.
                    </p>
                    <div
                        v-for="event in events"
                        :key="event.id"
                        class="kp-news__event"
                    >
                        <span class="kp-news__event-date">{{
                            event.dateLabel
                        }}</span>
                        <div>
                            <small>{{ event.type }}</small
                            ><strong
                                ><a :href="event.url">{{
                                    event.title
                                }}</a></strong
                            ><span v-if="event.note">{{ event.note }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="kp-news__more" aria-label="Explore the newsroom">
                <a href="/news">All news <span aria-hidden="true">↗</span></a>
                <a href="/events"
                    >All events <span aria-hidden="true">↗</span></a
                >
            </nav>
            <div class="kp-news__bottom">
                <span>GOOD STORIES KEEP A COMMUNITY CONNECTED.</span
                ><span>All public content is subject to school approval.</span>
            </div>
        </div>
    </section>
</template>

<style src="../../../css/keystone-news-events.css"></style>
