<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

const year = new Date().getFullYear();
type FooterLink = { label: string; href: string; inertia?: boolean };
const schoolLinks: FooterLink[] = [
    { label: 'The School', href: '/#the-school' },
    { label: 'Academics', href: '/#academics' },
    { label: 'School Life', href: '/school-life', inertia: true },
    { label: 'Campus', href: '/#campus' },
];
const communityLinks: FooterLink[] = [
    { label: 'News & Events', href: '/#news-events' },
    { label: 'Admissions', href: '/#admissions' },
    { label: 'Alumni', href: '/#alumni' },
    { label: 'Digital Learning', href: '/#digital-learning' },
];
</script>

<template>
    <footer id="portal" class="kp-end" aria-label="School website footer">
        <div class="kp-end__shell">
            <div class="kp-end__grid">
                <div class="kp-end__brand">
                    <a
                        href="#top"
                        class="kp-end__brand-lockup"
                        aria-label="Keystone British Schools — back to top"
                    >
                        <img
                            src="/media/branding/keystone-crest.png"
                            alt=""
                            width="311"
                            height="328"
                            loading="lazy"
                        />
                        <span class="kp-end__brand-name"
                            ><strong>Keystone</strong
                            ><small>BRITISH SCHOOLS</small></span
                        >
                    </a>
                    <p>
                        Nurturing Excellent Children<br />for Society &amp;
                        Heaven.
                    </p>
                </div>

                <nav class="kp-end__navigation" aria-label="Footer navigation">
                    <div class="kp-end__nav-group">
                        <h2>Explore</h2>
                        <component
                            :is="link.inertia ? Link : 'a'"
                            v-for="link in schoolLinks"
                            :key="link.href"
                            :href="link.href"
                            >{{ link.label }}</component
                        >
                    </div>
                    <div class="kp-end__nav-group">
                        <h2>Community</h2>
                        <component
                            :is="'a'"
                            v-for="link in communityLinks"
                            :key="link.href"
                            :href="link.href"
                            >{{ link.label }}</component
                        >
                    </div>
                </nav>

                <div class="kp-end__access">
                    <span class="kp-end__eyebrow">YOUR KEYSTONE SPACE</span>
                    <p>Pick up where you left off.</p>
                    <Link href="/login" class="kp-end__portal-link"
                        >Portal login <span aria-hidden="true">↗</span></Link
                    >
                </div>
            </div>

            <div class="kp-end__bottom">
                <span>© {{ year }} Keystone British Schools</span>
                <span class="kp-end__quiet">Learn. Grow. Belong. Achieve.</span>
                <a href="#top" class="kp-end__back"
                    >Back to top <span aria-hidden="true">↑</span></a
                >
            </div>
        </div>
    </footer>
</template>

<style src="../../../css/keystone-footer.css"></style>
