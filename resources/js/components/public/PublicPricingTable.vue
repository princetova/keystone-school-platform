<script setup lang="ts">
import { ArrowRight } from '@lucide/vue';

type FeeGroup = {
    number: string;
    name: string;
    status: string;
    description: string;
    items: string[];
    featured?: boolean;
};

// Original Vue adaptation of the public three-column comparison pattern used by
// 21st pricing components. No school fee or availability is asserted here.
const feeGroups: FeeGroup[] = [
    {
        number: '01',
        name: 'Application',
        status: 'Amount pending',
        description:
            'A dedicated place for verified entry costs and their terms when the school approves them.',
        items: [
            'Application charge',
            'Assessment-related costs',
            'Required documentation',
        ],
    },
    {
        number: '02',
        name: 'Tuition',
        status: 'Schedule pending',
        description:
            'The central fee schedule will explain approved amounts, payment timing and what is included.',
        items: [
            'Programme-specific amount',
            'Payment calendar',
            'Included learning services',
        ],
        featured: true,
    },
    {
        number: '03',
        name: 'Optional services',
        status: 'Details pending',
        description:
            'Any approved optional costs will be separated clearly from core tuition before publication.',
        items: ['Transport', 'Meals', 'Activities and clubs'],
    },
];
</script>

<template>
    <div class="border-y border-keystone-navy/18 lg:grid lg:grid-cols-3">
        <article
            v-for="group in feeGroups"
            :key="group.name"
            class="relative flex min-h-[34rem] flex-col border-keystone-navy/18 px-6 py-8 sm:px-8 lg:border-r lg:px-9 lg:py-10 last:lg:border-r-0"
            :class="
                group.featured
                    ? 'bg-keystone-navy text-white'
                    : 'bg-transparent text-keystone-navy'
            "
        >
            <div
                v-if="group.featured"
                class="absolute inset-x-0 top-0 h-1 bg-keystone-gold"
                aria-hidden="true"
            />

            <div class="flex items-center justify-between gap-4">
                <span
                    class="text-[0.65rem] font-bold tracking-[0.2em] uppercase"
                    :class="
                        group.featured
                            ? 'text-keystone-gold'
                            : 'text-keystone-orange'
                    "
                >
                    Fee category
                </span>
                <span
                    class="text-xs font-bold tracking-[0.12em]"
                    :class="
                        group.featured ? 'text-white/45' : 'text-keystone-slate'
                    "
                >
                    {{ group.number }}
                </span>
            </div>

            <h3 class="public-display mt-10 text-4xl leading-none sm:text-5xl">
                {{ group.name }}
            </h3>
            <p
                class="mt-7 border-b pb-7 text-xl font-semibold"
                :class="
                    group.featured
                        ? 'border-white/18 text-white'
                        : 'border-keystone-navy/15 text-keystone-royal'
                "
            >
                {{ group.status }}
            </p>
            <p
                class="mt-6 text-sm leading-7"
                :class="
                    group.featured ? 'text-white/65' : 'text-keystone-slate'
                "
            >
                {{ group.description }}
            </p>

            <ul class="mt-8 space-y-0" :aria-label="`${group.name} details`">
                <li
                    v-for="item in group.items"
                    :key="item"
                    class="flex min-h-14 items-center gap-3 border-t text-sm"
                    :class="
                        group.featured
                            ? 'border-white/14 text-white/80'
                            : 'border-keystone-navy/12 text-keystone-ink'
                    "
                >
                    <span
                        class="size-1.5 shrink-0 rounded-full"
                        :class="
                            group.featured
                                ? 'bg-keystone-gold'
                                : 'bg-keystone-orange'
                        "
                        aria-hidden="true"
                    />
                    {{ item }}
                </li>
            </ul>

            <a
                href="#admissions"
                class="public-focus mt-auto inline-flex min-h-11 items-center justify-between gap-3 border-t pt-6 text-sm font-bold"
                :class="
                    group.featured
                        ? 'border-white/25 text-keystone-gold'
                        : 'border-keystone-navy/25 text-keystone-navy'
                "
            >
                Read the admissions note
                <ArrowRight class="size-4" aria-hidden="true" />
            </a>
        </article>
    </div>
</template>
