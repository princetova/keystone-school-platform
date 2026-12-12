<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowUpRight,
    BookOpen,
    CheckCircle2,
    ClipboardCheck,
    ChevronRight,
    Clock3,
    GraduationCap,
    Menu,
    ShieldCheck,
    UsersRound,
    X,
} from '@lucide/vue';
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import '../../../css/keystone-staff-portal.css';

defineOptions({ layout: [] });

const props = defineProps<{
    staff: {
        name: string;
        first_name: string;
        email: string;
        is_teacher: boolean;
    };
    current_session: { id: number; name: string } | null;
    responsibilities: string[];
    assignments: Array<{ subject: string; grade: string }>;
    classes: Array<{ grade: string; session: string; subjects: string[] }>;
    attendance: { date: string; status: string; checked_in_at: string } | null;
    teaching_periods: number;
    work_queue: Array<{
        key: string;
        label: string;
        count: number;
        href: string;
        description: string;
    }>;
    modules: Array<{
        key: string;
        label: string;
        description: string;
        href: string;
        enabled: boolean;
    }>;
    status?: string | null;
}>();

const open = ref(false);
const menuButton = ref<HTMLButtonElement | null>(null);
const navigation = ref<HTMLElement | null>(null);

const closeMenu = (restore = false): void => {
    open.value = false;
    if (restore) void nextTick(() => menuButton.value?.focus());
};

const onKeydown = (event: KeyboardEvent): void => {
    if (!open.value) return;
    if (event.key === 'Escape') {
        event.preventDefault();
        closeMenu(true);
        return;
    }
    if (event.key !== 'Tab' || navigation.value === null) return;
    const focusable = Array.from(
        navigation.value.querySelectorAll<HTMLElement>(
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
        navigation.value
            ?.querySelector<HTMLElement>('a[href],button:not([disabled])')
            ?.focus();
    }
});

onMounted(() => document.addEventListener('keydown', onKeydown));
onUnmounted(() => {
    document.removeEventListener('keydown', onKeydown);
    document.body.style.overflow = '';
});

const initials = (props.staff.first_name || props.staff.name)
    .slice(0, 1)
    .toUpperCase();
</script>

<template>
    <Head title="Staff workspace" />
    <div class="ksp">
        <a class="ksp__skip" href="#staff-main">Skip to staff workspace</a>
        <button
            v-if="open"
            class="ksp__scrim"
            type="button"
            aria-label="Close staff navigation"
            @click="closeMenu(true)"
        />

        <aside
            id="staff-navigation"
            ref="navigation"
            class="ksp__sidebar"
            :class="{ 'is-open': open }"
            aria-label="Staff navigation"
        >
            <div class="ksp__brand-row">
                <Link href="/" class="ksp__brand" @click="closeMenu()">
                    <img
                        src="/media/branding/keystone-crest.png"
                        width="42"
                        height="46"
                        alt=""
                    />
                    <span
                        ><strong>KEYSTONE</strong
                        ><small>STAFF WORKSPACE</small></span
                    >
                </Link>
                <button
                    class="ksp__close"
                    type="button"
                    aria-label="Close staff navigation"
                    @click="closeMenu(true)"
                >
                    <X :size="20" aria-hidden="true" />
                </button>
            </div>

            <p class="ksp__eyebrow">Authorized workspace</p>
            <nav class="ksp__nav" aria-label="Staff modules">
                <Link
                    href="/staff"
                    class="ksp__nav-link is-active"
                    @click="closeMenu()"
                >
                    <span class="ksp__nav-mark"
                        ><GraduationCap :size="17" aria-hidden="true"
                    /></span>
                    <span>Workspace overview</span>
                </Link>
                <template v-for="module in modules" :key="module.key">
                    <Link
                        v-if="module.enabled"
                        :href="module.href"
                        class="ksp__nav-link"
                        @click="closeMenu()"
                    >
                        <span class="ksp__nav-mark"
                            ><ArrowUpRight :size="17" aria-hidden="true"
                        /></span>
                        <span>{{ module.label }}</span>
                    </Link>
                    <span
                        v-else
                        class="ksp__nav-link is-disabled"
                        aria-disabled="true"
                    >
                        <span class="ksp__nav-mark"
                            ><Clock3 :size="17" aria-hidden="true"
                        /></span>
                        <span
                            >{{ module.label
                            }}<small>Pending approval</small></span
                        >
                    </span>
                </template>
            </nav>

            <div class="ksp__sidebar-foot">
                <Link
                    href="/settings/profile"
                    class="ksp__profile-link"
                    @click="closeMenu()"
                >
                    <span class="ksp__avatar" aria-hidden="true">{{
                        initials
                    }}</span>
                    <span
                        ><strong>{{ staff.name }}</strong
                        ><small>Account settings</small></span
                    >
                    <ChevronRight :size="16" aria-hidden="true" />
                </Link>
            </div>
        </aside>

        <div class="ksp__content-shell">
            <header class="ksp__topbar">
                <button
                    ref="menuButton"
                    class="ksp__menu"
                    type="button"
                    aria-label="Open staff navigation"
                    aria-controls="staff-navigation"
                    :aria-expanded="open"
                    @click="open = true"
                >
                    <Menu :size="21" aria-hidden="true" />
                </button>
                <div class="ksp__topbar-context">
                    <span>Keystone British Schools</span
                    ><strong>Staff workspace</strong>
                </div>
                <div class="ksp__topbar-status">
                    <ShieldCheck :size="17" aria-hidden="true" /> Verified
                    access
                </div>
            </header>

            <main id="staff-main" class="ksp__main" tabindex="-1">
                <section class="ksp__intro" aria-labelledby="staff-heading">
                    <div>
                        <p class="ksp__eyebrow">
                            Good to see you, {{ staff.first_name }}
                        </p>
                        <h1 id="staff-heading">
                            Your work, <em>clearly arranged.</em>
                        </h1>
                        <p class="ksp__intro-copy">
                            A single place for the responsibilities and school
                            systems you are authorized to use.
                        </p>
                    </div>
                    <div class="ksp__session">
                        <span>Current academic session</span>
                        <strong>{{
                            current_session?.name ?? 'No session configured'
                        }}</strong>
                    </div>
                </section>

                <p v-if="status" class="ksp__notice" role="status">
                    <CheckCircle2 :size="18" aria-hidden="true" /> {{ status }}
                </p>

                <section class="ksp__summary-grid" aria-label="Staff summary">
                    <article class="ksp__summary ksp__summary--blue">
                        <span class="ksp__summary-icon"
                            ><BookOpen :size="19" aria-hidden="true"
                        /></span>
                        <div>
                            <span>Active assignments</span
                            ><strong>{{ assignments.length }}</strong
                            ><small>Current session</small>
                        </div>
                    </article>
                    <article class="ksp__summary ksp__summary--gold">
                        <span class="ksp__summary-icon"
                            ><UsersRound :size="19" aria-hidden="true"
                        /></span>
                        <div>
                            <span>Teaching classes</span
                            ><strong>{{ classes.length }}</strong
                            ><small>Authorized access only</small>
                        </div>
                    </article>
                    <article class="ksp__summary ksp__summary--ink">
                        <span class="ksp__summary-icon"
                            ><ShieldCheck :size="19" aria-hidden="true"
                        /></span>
                        <div>
                            <span>Attendance record</span
                            ><strong>{{
                                attendance ? 'Recorded' : 'Not recorded'
                            }}</strong
                            ><small>{{
                                attendance?.date ?? 'No check-in yet'
                            }}</small>
                        </div>
                    </article>
                    <article class="ksp__summary ksp__summary--blue">
                        <span class="ksp__summary-icon"
                            ><Clock3 :size="19" aria-hidden="true"
                        /></span>
                        <div>
                            <span>Teaching periods</span
                            ><strong>{{ teaching_periods }}</strong
                            ><small>Published timetable</small>
                        </div>
                    </article>
                </section>

                <section
                    class="ksp__panel ksp__panel--queue"
                    aria-labelledby="queue-heading"
                >
                    <div class="ksp__panel-heading">
                        <div>
                            <p class="ksp__eyebrow">Work queue</p>
                            <h2 id="queue-heading">Tasks that need you</h2>
                        </div>
                        <span>{{ work_queue.length }} open</span>
                    </div>
                    <div v-if="work_queue.length" class="ksp__queue-list">
                        <Link
                            v-for="item in work_queue"
                            :key="item.key"
                            :href="item.href"
                            class="ksp__queue-item"
                        >
                            <span class="ksp__queue-count">{{ item.count }}</span>
                            <span><strong>{{ item.label }}</strong><small>{{ item.description }}</small></span>
                            <ArrowUpRight :size="17" aria-hidden="true" />
                        </Link>
                    </div>
                    <div v-else class="ksp__empty-state">
                        <ClipboardCheck :size="21" aria-hidden="true" />
                        <div>
                            <strong>No open tasks</strong>
                            <p>New lesson, assignment, examination and announcement work will appear here when it is assigned to you.</p>
                        </div>
                    </div>
                </section>

                <div class="ksp__workspace-grid">
                    <section
                        class="ksp__panel ksp__panel--modules"
                        aria-labelledby="modules-heading"
                    >
                        <div class="ksp__panel-heading">
                            <div>
                                <p class="ksp__eyebrow">
                                    Your authorized tools
                                </p>
                                <h2 id="modules-heading">Continue your work</h2>
                            </div>
                            <span
                                >{{
                                    modules.filter((module) => module.enabled)
                                        .length
                                }}
                                available</span
                            >
                        </div>
                        <div class="ksp__module-list">
                            <template
                                v-for="module in modules"
                                :key="`card-${module.key}`"
                            >
                                <Link
                                    v-if="module.enabled"
                                    :href="module.href"
                                    class="ksp__module-card"
                                >
                                    <span
                                        ><strong>{{ module.label }}</strong
                                        ><small>{{
                                            module.description
                                        }}</small></span
                                    ><ArrowUpRight
                                        :size="19"
                                        aria-hidden="true"
                                    />
                                </Link>
                                <div v-else class="ksp__module-card is-pending">
                                    <span
                                        ><strong>{{ module.label }}</strong
                                        ><small>{{
                                            module.description
                                        }}</small></span
                                    ><span class="ksp__pending"
                                        >Pending approval</span
                                    >
                                </div>
                            </template>
                        </div>
                    </section>

                    <aside
                        class="ksp__panel ksp__panel--responsibilities"
                        aria-labelledby="responsibilities-heading"
                    >
                        <p class="ksp__eyebrow">Role scope</p>
                        <h2 id="responsibilities-heading">
                            Your responsibilities
                        </h2>
                        <ul
                            v-if="responsibilities.length"
                            class="ksp__responsibility-list"
                        >
                            <li
                                v-for="responsibility in responsibilities"
                                :key="responsibility"
                            >
                                <CheckCircle2 :size="16" aria-hidden="true" />{{
                                    responsibility
                                }}
                            </li>
                        </ul>
                        <p v-else class="ksp__empty">
                            No additional responsibilities have been assigned.
                        </p>
                        <Link href="/settings/profile" class="ksp__quiet-link"
                            >Review account settings
                            <ArrowUpRight :size="15" aria-hidden="true"
                        /></Link>
                    </aside>
                </div>

                <section
                    class="ksp__panel ksp__panel--teaching"
                    aria-labelledby="teaching-heading"
                >
                    <div class="ksp__panel-heading">
                        <div>
                            <p class="ksp__eyebrow">Current academic session</p>
                            <h2 id="teaching-heading">Teaching overview</h2>
                        </div>
                        <Link
                            v-if="staff.is_teacher"
                            href="/teacher"
                            class="ksp__quiet-link"
                            >Open teacher dashboard
                            <ArrowUpRight :size="15" aria-hidden="true"
                        /></Link>
                    </div>
                    <div
                        v-if="staff.is_teacher && assignments.length"
                        class="ksp__teaching-grid"
                    >
                        <div>
                            <span class="ksp__data-label"
                                >Assigned subjects</span
                            >
                            <ul class="ksp__tag-list">
                                <li
                                    v-for="assignment in assignments"
                                    :key="`${assignment.grade}-${assignment.subject}`"
                                >
                                    {{ assignment.subject }}
                                    <small>{{ assignment.grade }}</small>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <span class="ksp__data-label"
                                >Authorized classes</span
                            >
                            <ul class="ksp__class-list">
                                <li
                                    v-for="classroom in classes"
                                    :key="classroom.grade"
                                >
                                    <strong>{{ classroom.grade }}</strong
                                    ><span>{{
                                        classroom.subjects.join(' · ')
                                    }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div v-else class="ksp__empty-state">
                        <GraduationCap :size="22" aria-hidden="true" />
                        <div>
                            <strong>No teaching assignments to show</strong>
                            <p>
                                When an authorized assignment is connected to
                                your account, it will appear here.
                            </p>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</template>
