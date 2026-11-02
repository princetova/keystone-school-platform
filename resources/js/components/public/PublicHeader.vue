<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight, Menu, X } from '@lucide/vue';
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { dashboard, login } from '@/routes';

const navigation = [
    { label: 'Our School', href: '#school' },
    { label: 'Learning', href: '#academics' },
    { label: 'Digital Future', href: '#digital-learning' },
    { label: 'Campus', href: '#campus' },
    { label: 'Fees', href: '#fees' },
    { label: 'Admissions', href: '#admissions' },
];

const mobileOpen = ref(false);
const scrolled = ref(false);

const closeMenu = () => {
    mobileOpen.value = false;
};

const navigateFromMenu = async (href: string) => {
    closeMenu();
    await nextTick();

    const target = document.querySelector<HTMLElement>(href);

    if (!target) {
        return;
    }

    window.history.pushState(null, '', href);
    target.scrollIntoView({
        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches
            ? 'auto'
            : 'smooth',
        block: 'start',
    });
};

const updateScrolledState = () => {
    scrolled.value = window.scrollY > 24;
};

const handleEscape = (event: KeyboardEvent) => {
    if (event.key === 'Escape') {
        closeMenu();
    }
};

watch(mobileOpen, (isOpen) => {
    document.body.style.overflow = isOpen ? 'hidden' : '';
});

onMounted(() => {
    updateScrolledState();
    window.addEventListener('scroll', updateScrolledState, { passive: true });
    window.addEventListener('keydown', handleEscape);
});

onBeforeUnmount(() => {
    document.body.style.overflow = '';
    window.removeEventListener('scroll', updateScrolledState);
    window.removeEventListener('keydown', handleEscape);
});
</script>

<template>
    <header
        class="fixed inset-x-0 top-0 z-50 text-white transition-colors duration-300"
        :class="
            scrolled || mobileOpen
                ? 'bg-keystone-navy shadow-[0_1px_0_rgba(255,255,255,0.12)]'
                : 'bg-transparent'
        "
    >
        <div
            class="public-shell flex h-20 items-center justify-between gap-6 lg:h-24"
        >
            <a
                href="#top"
                class="public-focus flex shrink-0 items-center gap-3"
                aria-label="Keystone British Schools home"
                @click="closeMenu"
            >
                <img
                    src="/media/keystone/crest-extracted-reference.png"
                    alt="Keystone British Schools temporary crest reference"
                    class="h-12 w-12 object-contain lg:h-14 lg:w-14"
                />
                <span class="hidden sm:block">
                    <span
                        class="public-display block text-[0.98rem] leading-none tracking-[-0.02em] lg:text-[1.08rem]"
                    >
                        Keystone British Schools
                    </span>
                    <span
                        class="mt-1 block text-[0.56rem] font-bold tracking-[0.2em] text-white/65 uppercase"
                    >
                        Nurturing excellence
                    </span>
                </span>
            </a>

            <nav
                class="hidden items-center gap-6 text-[0.76rem] font-bold tracking-[0.06em] uppercase xl:flex"
                aria-label="Primary navigation"
            >
                <a
                    v-for="item in navigation"
                    :key="item.href"
                    :href="item.href"
                    class="public-focus py-3 text-white/78 transition-colors duration-200 hover:text-white"
                >
                    {{ item.label }}
                </a>
            </nav>

            <div class="flex items-center gap-3">
                <Link
                    :href="$page.props.auth.user ? dashboard() : login()"
                    class="public-focus hidden items-center gap-2 border border-white/45 px-4 py-2.5 text-xs font-bold tracking-[0.08em] uppercase transition-colors duration-200 hover:border-white hover:bg-white hover:text-keystone-navy sm:inline-flex"
                >
                    {{ $page.props.auth.user ? 'Dashboard' : 'Portal login' }}
                    <ArrowUpRight class="size-3.5" aria-hidden="true" />
                </Link>
                <button
                    type="button"
                    class="public-focus inline-flex size-11 items-center justify-center border border-white/40 xl:hidden"
                    :aria-expanded="mobileOpen"
                    aria-controls="public-mobile-menu"
                    :aria-label="
                        mobileOpen ? 'Close navigation' : 'Open navigation'
                    "
                    @click="mobileOpen = !mobileOpen"
                >
                    <X v-if="mobileOpen" class="size-5" aria-hidden="true" />
                    <Menu v-else class="size-5" aria-hidden="true" />
                </button>
            </div>
        </div>

        <Transition name="public-menu">
            <div
                v-if="mobileOpen"
                id="public-mobile-menu"
                class="min-h-[calc(100vh-5rem)] bg-keystone-navy px-[var(--public-gutter)] pt-10 pb-12 xl:hidden"
            >
                <nav
                    class="mx-auto flex max-w-3xl flex-col"
                    aria-label="Mobile navigation"
                >
                    <a
                        v-for="(item, index) in navigation"
                        :key="item.href"
                        :href="item.href"
                        class="public-focus public-display flex items-center justify-between border-b border-white/15 py-5 text-2xl"
                        @click.prevent="navigateFromMenu(item.href)"
                    >
                        <span>{{ item.label }}</span>
                        <span
                            class="font-public text-[0.65rem] tracking-[0.18em] text-white/45"
                        >
                            0{{ index + 1 }}
                        </span>
                    </a>
                    <Link
                        :href="$page.props.auth.user ? dashboard() : login()"
                        class="public-focus mt-8 inline-flex items-center justify-center gap-2 bg-keystone-orange px-5 py-4 text-sm font-bold tracking-[0.08em] uppercase"
                        @click="closeMenu"
                    >
                        {{
                            $page.props.auth.user
                                ? 'Open dashboard'
                                : 'Portal login'
                        }}
                        <ArrowUpRight class="size-4" aria-hidden="true" />
                    </Link>
                </nav>
            </div>
        </Transition>
    </header>
</template>

<style scoped>
.public-menu-enter-active,
.public-menu-leave-active {
    transition:
        opacity 260ms ease,
        transform 340ms cubic-bezier(0.2, 0.8, 0.2, 1);
}

.public-menu-enter-from,
.public-menu-leave-to {
    opacity: 0;
    transform: translateY(-1rem);
}
</style>
