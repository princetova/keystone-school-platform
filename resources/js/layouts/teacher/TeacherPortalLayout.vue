<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    ClipboardCheck,
    ClipboardList,
    CalendarDays,
    Bell,
    Clock3,
    FileText,
    LayoutDashboard,
    LogOut,
    Menu,
    UserRound,
    X,
} from '@lucide/vue';
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import '../../../css/keystone-teacher-portal.css';

defineOptions({ layout: [] });

defineProps<{
    teacher: { first_name: string; full_name: string; email: string };
    active: 'dashboard' | 'assignments' | 'lessons' | 'timetable' | 'examinations' | 'attendance';
    pageTitle: string;
}>();

const open = ref(false);
const menu = ref<HTMLButtonElement | null>(null);
const drawer = ref<HTMLElement | null>(null);
const page = usePage<{ notification_summary?: { unread_count: number; href: string } }>();
const close = (restore = false): void => {
    open.value = false;
    if (restore) void nextTick(() => menu.value?.focus());
};
const onKeydown = (event: KeyboardEvent): void => {
    if (!open.value) return;
    if (event.key === 'Escape') {
        event.preventDefault();
        close(true);
        return;
    }
    if (event.key !== 'Tab' || drawer.value === null) return;
    const focusable = Array.from(
        drawer.value.querySelectorAll<HTMLElement>(
            'a[href],button:not([disabled])',
        ),
    );
    const first = focusable[0];
    const last = focusable.at(-1);
    if (!first || !last) return;
    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
};
watch(open, async (value) => {
    document.body.style.overflow = value ? 'hidden' : '';
    if (value) {
        await nextTick();
        drawer.value
            ?.querySelector<HTMLElement>('a[href],button:not([disabled])')
            ?.focus();
    }
});
onMounted(() => document.addEventListener('keydown', onKeydown));
onUnmounted(() => {
    document.removeEventListener('keydown', onKeydown);
    document.body.style.overflow = '';
});
</script>

<template>
    <div class="ktp">
        <a href="#teacher-content" class="ktp__skip"
            >Skip to teacher workspace</a
        >
        <button
            v-if="open"
            class="ktp__scrim"
            type="button"
            aria-label="Close teacher navigation"
            @click="close(true)"
        ></button>
        <aside
            ref="drawer"
            class="ktp__sidebar"
            :class="{ 'is-open': open }"
            aria-label="Teacher navigation"
        >
            <div class="ktp__sidebar-head">
                <Link href="/" class="ktp__brand"
                    ><img
                        src="/media/branding/keystone-crest.png"
                        width="45"
                        height="48"
                        alt=""
                    /><span
                        ><strong>KEYSTONE</strong
                        ><small>TEACHER PORTAL</small></span
                    ></Link
                >
                <button
                    type="button"
                    aria-label="Close teacher navigation"
                    @click="close(true)"
                >
                    <X :size="20" aria-hidden="true" />
                </button>
            </div>
            <p class="ktp__nav-label">YOUR WORKSPACE</p>
            <nav>
                <Link
                    href="/teacher"
                    :class="{ 'is-current': active === 'dashboard' }"
                    @click="close()"
                    ><LayoutDashboard :size="18" aria-hidden="true" />
                    Dashboard</Link
                >
                <Link
                    href="/teacher/assignments"
                    :class="{ 'is-current': active === 'assignments' }"
                    @click="close()"
                    ><ClipboardList :size="18" aria-hidden="true" />
                    Assignments</Link
                >
                <Link
                    href="/staff/lessons"
                    :class="{ 'is-current': active === 'lessons' }"
                    @click="close()"
                    ><ClipboardList :size="18" aria-hidden="true" />
                    Lessons</Link
                >
                <Link
                    href="/staff/timetable"
                    :class="{ 'is-current': active === 'timetable' }"
                    @click="close()"
                    ><CalendarDays :size="18" aria-hidden="true" />
                    Timetable</Link
                >
                <Link href="/notifications" @click="close()"
                    ><Bell :size="18" aria-hidden="true" /> Notifications
                    <small v-if="page.props.notification_summary?.unread_count" class="ktp__nav-badge">{{ page.props.notification_summary.unread_count }}</small></Link
                >
                <Link
                    href="/teacher/examinations"
                    :class="{ 'is-current': active === 'examinations' }"
                    @click="close()"
                    ><FileText :size="18" aria-hidden="true" />
                    Examinations</Link
                >
                <Link href="/teacher/examinations/scripts" @click="close()"
                    ><ClipboardCheck :size="18" aria-hidden="true" /> Submitted
                    scripts</Link
                >
                <Link
                    href="/teacher/attendance"
                    :class="{ 'is-current': active === 'attendance' }"
                    @click="close()"
                    ><Clock3 :size="18" aria-hidden="true" /> Attendance</Link
                >
                <Link href="/settings/profile" @click="close()"
                    ><UserRound :size="18" aria-hidden="true" /> My
                    Profile</Link
                >
            </nav>
            <div class="ktp__sidebar-foot">
                <div>
                    <span aria-hidden="true">{{ teacher.first_name[0] }}</span>
                    <p>
                        <strong>{{ teacher.full_name }}</strong
                        ><small>{{ teacher.email }}</small>
                    </p>
                </div>
                <Link href="/logout" method="post" as="button"
                    ><LogOut :size="17" aria-hidden="true" /> Sign out</Link
                >
            </div>
        </aside>
        <div class="ktp__workspace">
            <header class="ktp__mobile-bar">
                <button
                    ref="menu"
                    type="button"
                    aria-label="Open teacher navigation"
                    :aria-expanded="open"
                    @click="open = true"
                >
                    <Menu :size="21" aria-hidden="true" />
                </button>
                <img
                    src="/media/branding/keystone-crest.png"
                    width="34"
                    height="36"
                    alt=""
                />
                <Link href="/settings/profile" aria-label="Open my profile"
                    ><UserRound :size="19" aria-hidden="true"
                /></Link>
            </header>
            <header class="ktp__topbar">
                <div>
                    <p>TEACHER PORTAL</p>
                    <span>{{ pageTitle }}</span>
                </div>
                <div>
                    <Link href="/">School website</Link
                    ><Link href="/settings/profile" class="ktp__profile"
                        ><span aria-hidden="true">{{
                            teacher.first_name[0]
                        }}</span>
                        <p>
                            <strong>{{ teacher.first_name }}</strong
                            ><small>{{ teacher.email }}</small>
                        </p></Link
                    >
                </div>
            </header>
            <main id="teacher-content" class="ktp__main" tabindex="-1">
                <slot />
            </main>
        </div>
    </div>
</template>
