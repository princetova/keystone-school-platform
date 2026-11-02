<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight } from '@lucide/vue';
import { login } from '@/routes';

const currentYear = new Date().getFullYear();

const schoolLinks = [
    { label: 'Our School', href: '#school' },
    { label: 'Learning', href: '#academics' },
    { label: 'Student Life', href: '#student-life' },
    { label: 'Campus', href: '#campus' },
];
</script>

<template>
    <footer class="bg-keystone-ink text-white">
        <div class="public-shell public-section pb-8!">
            <div
                class="grid gap-14 border-b border-white/15 pb-16 lg:grid-cols-[1.4fr_0.6fr_0.8fr] lg:gap-20"
            >
                <div>
                    <div class="flex items-center gap-4">
                        <img
                            src="/media/keystone/crest-extracted-reference.png"
                            alt="Keystone British Schools temporary crest reference"
                            class="h-16 w-16 object-contain"
                        />
                        <p
                            class="public-display max-w-sm text-2xl leading-tight"
                        >
                            Keystone British Schools
                        </p>
                    </div>
                    <p
                        class="mt-8 max-w-xl text-lg leading-relaxed text-white/68"
                    >
                        Nurturing Excellent Children for Society &amp; Heaven.
                    </p>
                </div>

                <div>
                    <p
                        class="text-[0.68rem] font-bold tracking-[0.18em] text-keystone-gold uppercase"
                    >
                        Explore
                    </p>
                    <nav class="mt-5 flex flex-col gap-3" aria-label="Footer">
                        <a
                            v-for="link in schoolLinks"
                            :key="link.href"
                            :href="link.href"
                            class="public-focus w-fit text-sm text-white/68 transition-colors hover:text-white"
                        >
                            {{ link.label }}
                        </a>
                    </nav>
                </div>

                <div>
                    <p
                        class="text-[0.68rem] font-bold tracking-[0.18em] text-keystone-gold uppercase"
                    >
                        School access
                    </p>
                    <Link
                        :href="login()"
                        class="public-focus public-link-line mt-5 text-sm"
                    >
                        Portal login
                        <ArrowUpRight class="size-4" aria-hidden="true" />
                    </Link>
                    <p class="mt-6 text-sm leading-relaxed text-white/48">
                        Verified contact details and social channels will be
                        added when supplied by the school.
                    </p>
                </div>
            </div>

            <div
                class="flex flex-col gap-4 pt-8 text-[0.68rem] tracking-[0.06em] text-white/45 sm:flex-row sm:items-center sm:justify-between"
            >
                <p>© {{ currentYear }} Keystone British Schools.</p>
                <a href="#top" class="public-focus w-fit uppercase">
                    Return to top
                </a>
            </div>
        </div>
    </footer>
</template>
