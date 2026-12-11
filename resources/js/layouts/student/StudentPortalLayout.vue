<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    ArrowUpRight,
    Bell,
    BookOpenCheck,
    CalendarDays,
    ClipboardList,
    FileText,
    GraduationCap,
    LayoutDashboard,
    Library,
    LogOut,
    Menu,
    Sparkles,
    UserRound,
    X,
} from '@lucide/vue';
import type { LucideIcon } from '@lucide/vue';
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import type {
    AcademicContext,
    StudentIdentity,
} from '../../types/student-workspace';
import '../../../css/keystone-student-portal.css';

defineOptions({ layout: [] });

type StudentArea =
    | 'dashboard'
    | 'academics'
    | 'timetable'
    | 'assignments'
    | 'examinations'
    | 'results'
    | 'learning-hub'
    | 'profile';

interface NavigationItem {
    label: string;
    href?: string;
    icon: LucideIcon;
    area?: StudentArea;
    status?: 'planned';
}

const props = defineProps<{
    student: StudentIdentity;
    academicContext: AcademicContext;
    active: StudentArea;
    pageTitle: string;
    pageKicker: string;
}>();

const primaryNavigation: NavigationItem[] = [
    {
        label: 'Dashboard',
        href: '/student',
        icon: LayoutDashboard,
        area: 'dashboard',
    },
    {
        label: 'My academics',
        href: '/student/academics',
        icon: GraduationCap,
        area: 'academics',
    },
    {
        label: 'Assignments',
        href: '/student/assignments',
        icon: ClipboardList,
        area: 'assignments',
    },
    {
        label: 'Examination centre',
        href: '/student/examinations',
        icon: FileText,
        area: 'examinations',
    },
    {
        label: 'My results',
        href: '/student/results',
        icon: FileText,
        area: 'results',
    },
];

const learningNavigation: NavigationItem[] = [
    {
        label: 'Timetable',
        href: '/student/timetable',
        icon: CalendarDays,
        area: 'timetable',
    },
    {
        label: 'Learning materials',
        href: '/student/lessons',
        icon: BookOpenCheck,
        area: 'academics',
    },
    {
        label: 'Keystone Learning Hub',
        href: '/student/learning-hub',
        icon: Library,
        area: 'learning-hub',
    },
];

const navigationOpen = ref(false);
const navigation = ref<HTMLElement | null>(null);
const menuButton = ref<HTMLButtonElement | null>(null);
const page = usePage<{ notification_summary?: { unread_count: number; href: string } }>();

const closeNavigation = (restoreFocus = false): void => {
    navigationOpen.value = false;

    if (restoreFocus) {
        nextTick(() => menuButton.value?.focus());
    }
};

const handleKeydown = (event: KeyboardEvent): void => {
    if (!navigationOpen.value) return;

    if (event.key === 'Escape') {
        event.preventDefault();
        closeNavigation(true);
        return;
    }

    if (event.key !== 'Tab' || navigation.value === null) return;

    const focusable = Array.from(
        navigation.value.querySelectorAll<HTMLElement>(
            'a[href], button:not([disabled])',
        ),
    );
    const first = focusable[0];
    const last = focusable[focusable.length - 1];

    if (first === undefined || last === undefined) return;

    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
};

watch(navigationOpen, async (isOpen) => {
    document.body.style.overflow = isOpen ? 'hidden' : '';

    if (isOpen) {
        await nextTick();
        navigation.value
            ?.querySelector<HTMLElement>('a[href], button:not([disabled])')
            ?.focus();
    }
});

onMounted(() => document.addEventListener('keydown', handleKeydown));
onUnmounted(() => {
    document.removeEventListener('keydown', handleKeydown);
    document.body.style.overflow = '';
});
</script>

<template>
    <div class="ksw">
        <a class="ksw__skip" href="#student-main">Skip to main content</a>
        <div class="ksw__aurora ksw__aurora--one" aria-hidden="true"></div>
        <div class="ksw__aurora ksw__aurora--two" aria-hidden="true"></div>

        <button
            v-if="navigationOpen"
            class="ksw__backdrop"
            type="button"
            aria-label="Close student navigation"
            @click="closeNavigation(true)"
        ></button>

        <aside
            id="student-navigation"
            ref="navigation"
            class="ksw__sidebar"
            :class="{ 'is-open': navigationOpen }"
            aria-label="Student portal navigation"
        >
            <div class="ksw__brand-row">
                <Link
                    href="/student"
                    class="ksw__brand"
                    aria-label="Keystone Student Portal dashboard"
                    @click="closeNavigation()"
                >
                    <img
                        src="/media/branding/keystone-crest.png"
                        width="48"
                        height="51"
                        alt=""
                    />
                    <span>
                        <strong>KEYSTONE</strong>
                        <small>STUDENT WORKSPACE</small>
                    </span>
                </Link>
                <button
                    class="ksw__close"
                    type="button"
                    aria-label="Close student navigation"
                    @click="closeNavigation(true)"
                >
                    <X :size="20" aria-hidden="true" />
                </button>
            </div>

            <div class="ksw__pulse" aria-label="Verified academic context">
                <Sparkles :size="17" aria-hidden="true" />
                <p>
                    <span>Current learning track</span>
                    <strong>{{
                        academicContext.grade.label ?? 'Pending placement'
                    }}</strong>
                </p>
            </div>

            <nav class="ksw__nav" aria-label="Student workspace">
                <p class="ksw__nav-label">Workspace</p>
                <template v-for="item in primaryNavigation" :key="item.label">
                    <Link
                        :href="item.href ?? '/student'"
                        class="ksw__nav-link"
                        :class="{ 'is-current': props.active === item.area }"
                        :aria-current="
                            props.active === item.area ? 'page' : undefined
                        "
                        @click="closeNavigation()"
                    >
                        <component
                            :is="item.icon"
                            :size="18"
                            :stroke-width="1.8"
                            aria-hidden="true"
                        />
                        <span>{{ item.label }}</span>
                    </Link>
                </template>

                <p class="ksw__nav-label ksw__nav-label--spaced">Learning</p>
                <template v-for="item in learningNavigation" :key="item.label">
                    <span
                        v-if="item.status === 'planned'"
                        class="ksw__nav-link ksw__nav-link--planned"
                        aria-disabled="true"
                    >
                        <component
                            :is="item.icon"
                            :size="18"
                            :stroke-width="1.8"
                            aria-hidden="true"
                        />
                        <span>{{ item.label }}</span>
                        <small>FUTURE</small>
                    </span>
                    <Link
                        v-else
                        :href="item.href ?? '/student'"
                        class="ksw__nav-link"
                        @click="closeNavigation()"
                    >
                        <component
                            :is="item.icon"
                            :size="18"
                            :stroke-width="1.8"
                            aria-hidden="true"
                        />
                        <span>{{ item.label }}</span>
                    </Link>
                </template>
                <Link href="/notifications" class="ksw__nav-link" @click="closeNavigation()">
                    <Bell :size="18" :stroke-width="1.8" aria-hidden="true" />
                    <span>Notifications</span>
                    <small v-if="page.props.notification_summary?.unread_count" class="ksw__nav-badge">{{ page.props.notification_summary.unread_count }}</small>
                </Link>
            </nav>

            <div class="ksw__sidebar-foot">
                <Link
                    href="/settings/profile"
                    class="ksw__identity"
                    @click="closeNavigation()"
                >
                    <span aria-hidden="true">{{ student.first_name[0] }}</span>
                    <p>
                        <strong>{{ student.full_name }}</strong>
                        <small>{{ student.registration_number }}</small>
                    </p>
                    <UserRound :size="17" aria-hidden="true" />
                </Link>
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="ksw__signout"
                >
                    <LogOut :size="17" aria-hidden="true" />
                    Sign out
                </Link>
            </div>
        </aside>

        <div class="ksw__workspace">
            <header class="ksw__mobile-bar">
                <button
                    ref="menuButton"
                    class="ksw__mobile-action"
                    type="button"
                    aria-label="Open student navigation"
                    aria-controls="student-navigation"
                    :aria-expanded="navigationOpen"
                    @click="navigationOpen = true"
                >
                    <Menu :size="21" aria-hidden="true" />
                </button>
                <Link href="/student" class="ksw__mobile-brand">
                    <img
                        src="/media/branding/keystone-crest.png"
                        width="34"
                        height="36"
                        alt=""
                    />
                    <span>KEYSTONE</span>
                </Link>
                <Link
                    href="/settings/profile"
                    class="ksw__mobile-action"
                    aria-label="Open my profile"
                >
                    <UserRound :size="19" aria-hidden="true" />
                </Link>
            </header>

            <header class="ksw__topbar">
                <div>
                    <p>{{ pageKicker }}</p>
                    <strong>{{ pageTitle }}</strong>
                </div>
                <div class="ksw__top-actions">
                    <span class="ksw__session">
                        {{ academicContext.session.label ?? 'Session pending' }}
                    </span>
                    <Link href="/" class="ksw__school-link">
                        School website
                        <ArrowUpRight :size="15" aria-hidden="true" />
                    </Link>
                </div>
            </header>

            <main id="student-main" class="ksw__main" tabindex="-1">
                <slot />
            </main>
        </div>
    </div>
</template>
