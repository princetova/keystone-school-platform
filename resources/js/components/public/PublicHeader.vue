<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';

type PublicNavigationItem = {
    label: string;
    href: string;
    number: string;
    route: string;
};

const navigation: PublicNavigationItem[] = [
    {
        label: 'Discover',
        href: '/discover-keystone',
        route: '/discover-keystone',
        number: '00',
    },
    {
        label: 'The School',
        href: '/the-school',
        route: '/the-school',
        number: '01',
    },
    {
        label: 'Academics',
        href: '/academics',
        route: '/academics',
        number: '02',
    },
    {
        label: 'Student Life',
        href: '/school-life',
        route: '/school-life',
        number: '03',
    },
    {
        label: 'Admissions',
        href: '/admissions',
        route: '/admissions',
        number: '04',
    },
    {
        label: 'News & Events',
        href: '/news',
        route: '/news',
        number: '05',
    },
    {
        label: 'Alumni',
        href: '/alumni',
        route: '/alumni',
        number: '06',
    },
];
const menuOpen = ref(false);
const hasScrolled = ref(false);
const currentSection = ref('');
const menuButton = ref<HTMLButtonElement | null>(null);
const menuPanel = ref<HTMLElement | null>(null);
let priorOverflow = '';
let scrollFrame: number | null = null;

function synchronizeHeaderState() {
    hasScrolled.value = window.scrollY > 18;

    if (['/', '/discover-keystone'].includes(window.location.pathname)) {
        currentSection.value = '/discover-keystone';
        return;
    }
    const path = window.location.pathname;
    const directMatch = navigation.find((item) => path === item.route);

    if (directMatch) {
        currentSection.value = directMatch.route;
        return;
    }

    currentSection.value = path.startsWith('/school-life')
        ? '/school-life'
        : path.startsWith('/news') || path.startsWith('/events')
          ? '/news'
          : path.startsWith('/academics')
            ? '/academics'
            : path.startsWith('/admissions')
              ? '/admissions'
              : '';
}
function isCurrent(item: PublicNavigationItem) {
    return currentSection.value === item.route;
}
function updateScrollState() {
    if (scrollFrame !== null) return;

    scrollFrame = window.requestAnimationFrame(() => {
        synchronizeHeaderState();
        scrollFrame = null;
    });
}
function closeMenu() {
    menuOpen.value = false;
}
function onKeydown(event: KeyboardEvent) {
    if (!menuOpen.value) return;
    if (event.key === 'Escape') {
        closeMenu();
        nextTick(() => menuButton.value?.focus());
        return;
    }
    if (event.key !== 'Tab' || !menuPanel.value) return;
    const focusables = Array.from(
        menuPanel.value.querySelectorAll<HTMLElement>(
            'a[href],button:not([disabled])',
        ),
    );
    if (focusables.length === 0) return;
    const first = focusables[0];
    const last = focusables[focusables.length - 1];
    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last?.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first?.focus();
    }
}
function onResize() {
    if (window.innerWidth >= 1024) closeMenu();
}
function onViewportChange() {
    onResize();
    updateScrollState();
}
watch(menuOpen, async (isOpen) => {
    if (isOpen) {
        priorOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        await nextTick();
        menuPanel.value?.querySelector<HTMLElement>('a[href]')?.focus();
    } else {
        document.body.style.overflow = priorOverflow;
    }
});
onMounted(() => {
    synchronizeHeaderState();
    window.addEventListener('scroll', updateScrollState, { passive: true });
    window.addEventListener('resize', onViewportChange);
    document.addEventListener('keydown', onKeydown);
});
onBeforeUnmount(() => {
    document.body.style.overflow = priorOverflow;
    if (scrollFrame !== null) window.cancelAnimationFrame(scrollFrame);
    window.removeEventListener('scroll', updateScrollState);
    window.removeEventListener('resize', onViewportChange);
    document.removeEventListener('keydown', onKeydown);
});
</script>

<template>
    <header
        class="kp-header"
        :class="{
            'kp-header--scrolled': hasScrolled,
            'kp-header--open': menuOpen,
        }"
    >
        <div class="kp-header__inner">
            <Link
                href="/"
                class="kp-brand"
                aria-label="Keystone British Schools — home"
                @click="closeMenu"
            >
                <span class="kp-brand__symbol" aria-hidden="true">
                    <img
                        src="/media/branding/keystone-crest.png"
                        alt=""
                        width="311"
                        height="328"
                    />
                </span>
                <span class="kp-brand__type"
                    ><strong>Keystone</strong><span>BRITISH SCHOOLS</span></span
                >
            </Link>
            <nav class="kp-header__nav" aria-label="Primary navigation">
                <component
                    :is="Link"
                    v-for="item in navigation"
                    :key="item.href"
                    :href="item.href"
                    :class="{ 'is-current': isCurrent(item) }"
                    :aria-current="isCurrent(item) ? 'page' : undefined"
                    >{{ item.label }}</component
                >
            </nav>
            <div class="kp-header__actions">
                <Link
                    href="/login"
                    class="kp-portal-link"
                    aria-label="Portal login"
                    ><span>Portal login</span
                    ><span class="kp-arrow" aria-hidden="true">↗</span></Link
                >
                <button
                    ref="menuButton"
                    class="kp-menu-button"
                    type="button"
                    :aria-expanded="menuOpen"
                    aria-controls="kp-mobile-navigation"
                    :aria-label="
                        menuOpen ? 'Close navigation' : 'Open navigation'
                    "
                    @click="menuOpen = !menuOpen"
                >
                    <span
                        :class="{ 'kp-menu-button__line--top-open': menuOpen }"
                    ></span>
                    <span
                        :class="{
                            'kp-menu-button__line--bottom-open': menuOpen,
                        }"
                    ></span>
                </button>
            </div>
        </div>
        <div
            v-if="menuOpen"
            id="kp-mobile-navigation"
            ref="menuPanel"
            class="kp-mobile-menu"
            role="dialog"
            aria-modal="true"
            aria-label="Site navigation"
        >
            <nav
                class="kp-mobile-menu__nav"
                aria-label="Mobile primary navigation"
            >
                <component
                    :is="Link"
                    v-for="item in navigation"
                    :key="item.href"
                    :href="item.href"
                    :class="{ 'is-current': isCurrent(item) }"
                    :aria-current="isCurrent(item) ? 'page' : undefined"
                    @click="closeMenu"
                >
                    <span class="kp-mobile-menu__number">{{
                        item.number
                    }}</span>
                    <span>{{ item.label }}</span>
                    <span class="kp-mobile-menu__arrow" aria-hidden="true"
                        >↗</span
                    >
                </component>
            </nav>
            <div class="kp-mobile-menu__bottom">
                <p>A place for curiosity, character and purpose.</p>
                <Link href="/login" @click="closeMenu"
                    >Enter your portal <span aria-hidden="true">↗</span></Link
                >
            </div>
        </div>
    </header>
</template>
