<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowUpRight,
    BarChart3,
    BookOpen,
    Bookmark,
    CheckCircle2,
    ClipboardList,
    Clock,
    FileText,
    GraduationCap,
    LayoutDashboard,
    Library,
    LogOut,
    Menu,
    ShieldCheck,
    UserRound,
    X,
} from '@lucide/vue';
import type { LucideIcon } from '@lucide/vue';
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import '../../../css/keystone-student-portal.css';

defineOptions({ layout: [] });

type AvailabilityStatus = 'not_assigned' | 'not_available' | 'verified';
type OverviewStatus = 'not_connected' | 'available';

interface StudentIdentity {
    first_name: string;
    last_name: string;
    full_name: string;
    registration_number: string;
    admission_section: 'junior' | 'senior';
    admission_year: number;
}

interface AcademicContextItem {
    status: AvailabilityStatus;
    label: string | null;
}

interface AcademicOverviewItem {
    status: OverviewStatus;
    count: number | null;
}

interface SubjectSummary {
    id: number;
    name: string;
    code: string | null;
}

interface UpcomingExamination {
    id: number;
    subject: string;
    title: string;
    opens_at: string;
    closes_at: string;
    duration_minutes: number;
    status: 'scheduled' | 'available' | 'closed';
}

interface NavigationItem {
    label: string;
    icon: LucideIcon;
    kind: 'anchor' | 'route' | 'planned';
    target?: string;
    current?: boolean;
}

defineProps<{
    student: StudentIdentity;
    academic_context: {
        grade: AcademicContextItem;
        session: AcademicContextItem;
    };
    academic_overview: {
        subjects: AcademicOverviewItem;
        assignments: AcademicOverviewItem;
        activities: AcademicOverviewItem;
    };
    subjects: SubjectSummary[];
    upcoming_examinations: UpcomingExamination[];
    status: string | null;
}>();

const navigationItems: NavigationItem[] = [
    {
        label: 'Dashboard',
        icon: LayoutDashboard,
        kind: 'anchor',
        target: '#dashboard',
        current: true,
    },
    {
        label: 'My Academics',
        icon: GraduationCap,
        kind: 'anchor',
        target: '#my-academics',
    },
    {
        label: 'Examinations',
        icon: FileText,
        kind: 'route',
        target: '/student/examinations',
    },
    { label: 'Assignments', icon: ClipboardList, kind: 'planned' },
    {
        label: 'Keystone Library',
        icon: Library,
        kind: 'anchor',
        target: '#library',
    },
    {
        label: 'Practice Centre',
        icon: BookOpen,
        kind: 'anchor',
        target: '#practice-centre',
    },
    { label: 'My Results', icon: BarChart3, kind: 'planned' },
    {
        label: 'My Profile',
        icon: UserRound,
        kind: 'route',
        target: '/settings/profile',
    },
];

const mobileNavigationOpen = ref(false);
const menuButton = ref<HTMLButtonElement | null>(null);
const sidebar = ref<HTMLElement | null>(null);
const pageRoot = ref<HTMLElement | null>(null);
let revealObserver: IntersectionObserver | null = null;

const closeMobileNavigation = (restoreFocus = false): void => {
    mobileNavigationOpen.value = false;

    if (restoreFocus) {
        nextTick(() => menuButton.value?.focus());
    }
};

const handleDocumentKeydown = (event: KeyboardEvent): void => {
    if (!mobileNavigationOpen.value) {
        return;
    }

    if (event.key === 'Escape') {
        event.preventDefault();
        closeMobileNavigation(true);
        return;
    }

    if (event.key !== 'Tab' || sidebar.value === null) {
        return;
    }

    const focusable = Array.from(
        sidebar.value.querySelectorAll<HTMLElement>(
            'a[href], button:not([disabled])',
        ),
    );

    if (focusable.length === 0) {
        return;
    }

    const first = focusable[0];
    const last = focusable[focusable.length - 1];

    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
};

watch(mobileNavigationOpen, async (isOpen) => {
    document.body.style.overflow = isOpen ? 'hidden' : '';

    if (isOpen) {
        await nextTick();
        sidebar.value
            ?.querySelector<HTMLElement>('a[href], button:not([disabled])')
            ?.focus();
    }
});

onMounted(() => {
    document.addEventListener('keydown', handleDocumentKeydown);

    const revealItems = pageRoot.value?.querySelectorAll<HTMLElement>(
        '[data-dashboard-reveal]',
    );
    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)',
    ).matches;

    if (reduceMotion || !('IntersectionObserver' in window)) {
        revealItems?.forEach((item) => item.classList.add('is-visible'));
        return;
    }

    revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                revealObserver?.unobserve(entry.target);
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -36px' },
    );

    revealItems?.forEach((item) => revealObserver?.observe(item));
});

onUnmounted(() => {
    document.removeEventListener('keydown', handleDocumentKeydown);
    document.body.style.overflow = '';
    revealObserver?.disconnect();
});
</script>

<template>
    <Head title="Student dashboard | Keystone British Schools" />

    <div ref="pageRoot" class="ksd">
        <a class="ksd__skip-link" href="#dashboard-content"
            >Skip to dashboard content</a
        >
        <div class="ksd__ambient ksd__ambient--one" aria-hidden="true"></div>
        <div class="ksd__ambient ksd__ambient--two" aria-hidden="true"></div>

        <button
            v-if="mobileNavigationOpen"
            class="ksd__backdrop"
            type="button"
            aria-label="Close student navigation"
            @click="closeMobileNavigation(true)"
        ></button>

        <aside
            id="student-navigation"
            ref="sidebar"
            class="ksd__sidebar"
            :class="{ 'is-open': mobileNavigationOpen }"
            aria-label="Student portal navigation"
        >
            <div class="ksd__sidebar-head">
                <Link
                    href="/"
                    class="ksd__brand"
                    aria-label="Keystone British Schools homepage"
                    @click="closeMobileNavigation()"
                >
                    <img
                        src="/media/branding/keystone-crest.png"
                        width="46"
                        height="49"
                        alt=""
                    />
                    <span>
                        <strong>KEYSTONE</strong>
                        <small>STUDENT PORTAL</small>
                    </span>
                </Link>
                <button
                    class="ksd__drawer-close"
                    type="button"
                    aria-label="Close student navigation"
                    @click="closeMobileNavigation(true)"
                >
                    <X :size="20" aria-hidden="true" />
                </button>
            </div>

            <p class="ksd__nav-label">YOUR WORKSPACE</p>
            <nav class="ksd__nav" aria-label="Student workspace">
                <template v-for="item in navigationItems" :key="item.label">
                    <a
                        v-if="item.kind === 'anchor'"
                        :href="item.target"
                        class="ksd__nav-item"
                        :class="{ 'is-current': item.current }"
                        :aria-current="item.current ? 'page' : undefined"
                        @click="closeMobileNavigation()"
                    >
                        <component
                            :is="item.icon"
                            :size="18"
                            :stroke-width="1.8"
                            aria-hidden="true"
                        />
                        <span>{{ item.label }}</span>
                    </a>
                    <Link
                        v-else-if="item.kind === 'route'"
                        :href="item.target ?? '/'"
                        class="ksd__nav-item"
                        @click="closeMobileNavigation()"
                    >
                        <component
                            :is="item.icon"
                            :size="18"
                            :stroke-width="1.8"
                            aria-hidden="true"
                        />
                        <span>{{ item.label }}</span>
                    </Link>
                    <span
                        v-else
                        class="ksd__nav-item ksd__nav-item--planned"
                        aria-disabled="true"
                    >
                        <component
                            :is="item.icon"
                            :size="18"
                            :stroke-width="1.8"
                            aria-hidden="true"
                        />
                        <span>{{ item.label }}</span>
                        <small>PLANNED</small>
                    </span>
                </template>
            </nav>

            <div class="ksd__sidebar-foot">
                <div class="ksd__student-chip">
                    <span aria-hidden="true">{{ student.first_name[0] }}</span>
                    <p>
                        <strong>{{ student.full_name }}</strong>
                        <small>{{ student.registration_number }}</small>
                    </p>
                </div>
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="ksd__signout"
                >
                    <LogOut :size="17" aria-hidden="true" />
                    Sign out
                </Link>
            </div>
        </aside>

        <div class="ksd__workspace">
            <header class="ksd__mobile-bar">
                <button
                    ref="menuButton"
                    class="ksd__menu-button"
                    type="button"
                    aria-label="Open student navigation"
                    aria-controls="student-navigation"
                    :aria-expanded="mobileNavigationOpen"
                    @click="mobileNavigationOpen = true"
                >
                    <Menu :size="21" aria-hidden="true" />
                </button>
                <Link
                    href="/"
                    class="ksd__mobile-brand"
                    aria-label="Keystone British Schools homepage"
                >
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
                    class="ksd__mobile-profile"
                    aria-label="Open my profile"
                >
                    <UserRound :size="19" aria-hidden="true" />
                </Link>
            </header>

            <header class="ksd__topbar">
                <div>
                    <p>STUDENT PORTAL</p>
                    <span>Dashboard / Academic workspace</span>
                </div>
                <div class="ksd__top-actions">
                    <Link href="/" class="ksd__school-link">
                        School website
                        <ArrowUpRight :size="15" aria-hidden="true" />
                    </Link>
                    <Link href="/settings/profile" class="ksd__profile-link">
                        <span aria-hidden="true">{{
                            student.first_name[0]
                        }}</span>
                        <p>
                            <strong>{{ student.first_name }}</strong>
                            <small>{{ student.registration_number }}</small>
                        </p>
                    </Link>
                </div>
            </header>

            <main id="dashboard-content" class="ksd__main" tabindex="-1">
                <section
                    id="dashboard"
                    class="ksd__welcome"
                    aria-labelledby="dashboard-title"
                    data-dashboard-reveal
                >
                    <div class="ksd__welcome-copy">
                        <p class="ksd__eyebrow">
                            <span aria-hidden="true"></span>
                            AUTHORIZED STUDENT WORKSPACE
                        </p>
                        <h1 id="dashboard-title">
                            Welcome back,
                            <em>{{ student.first_name }}.</em>
                        </h1>
                        <p>
                            Your private Keystone workspace is connected to the
                            school-issued identity
                            <strong>{{ student.registration_number }}</strong
                            >. New academic areas will appear only after their
                            records and permissions are approved.
                        </p>
                        <p v-if="status" class="ksd__success" role="status">
                            <CheckCircle2 :size="17" aria-hidden="true" />
                            {{ status }}
                        </p>
                    </div>

                    <dl class="ksd__identity-strip">
                        <div>
                            <dt>Current grade</dt>
                            <dd v-if="academic_context.grade.label">
                                {{ academic_context.grade.label }}
                            </dd>
                            <dd v-else>Not yet assigned</dd>
                            <small v-if="academic_context.grade.label"
                                >Verified school enrollment</small
                            >
                            <small v-else
                                >Awaiting a verified school record</small
                            >
                        </div>
                        <div>
                            <dt>Academic session</dt>
                            <dd v-if="academic_context.session.label">
                                {{ academic_context.session.label }}
                            </dd>
                            <dd v-else>Not available</dd>
                            <small v-if="academic_context.session.label"
                                >Verified current academic session</small
                            >
                            <small v-else
                                >No approved session record connected</small
                            >
                        </div>
                        <div>
                            <dt>Admission record</dt>
                            <dd>
                                {{ student.admission_section }} school ·
                                {{ student.admission_year }}
                            </dd>
                            <small>Verified identity information</small>
                        </div>
                    </dl>
                </section>

                <section
                    class="ksd__overview"
                    aria-labelledby="overview-title"
                    data-dashboard-reveal
                >
                    <div class="ksd__section-heading">
                        <div>
                            <p class="ksd__eyebrow">ACADEMIC OVERVIEW</p>
                            <h2 id="overview-title">
                                Your learning, in one place.
                            </h2>
                        </div>
                        <span>FOUNDATION VIEW</span>
                    </div>

                    <div class="ksd__metrics">
                        <article>
                            <GraduationCap :size="22" aria-hidden="true" />
                            <p>Subjects</p>
                            <strong
                                v-if="academic_overview.subjects.count !== null"
                            >
                                {{ academic_overview.subjects.count }}
                            </strong>
                            <strong v-else>Not connected</strong>
                            <small
                                v-if="academic_overview.subjects.count !== null"
                                >Verified for your grade and current
                                session.</small
                            >
                            <small v-else
                                >No approved subject offerings are
                                connected.</small
                            >
                        </article>
                        <article>
                            <ClipboardList :size="22" aria-hidden="true" />
                            <p>Assignments</p>
                            <strong
                                v-if="
                                    academic_overview.assignments.count !== null
                                "
                            >
                                {{ academic_overview.assignments.count }}
                            </strong>
                            <strong v-else>Not connected</strong>
                            <small
                                >No assignment data source has been
                                approved.</small
                            >
                        </article>
                        <article>
                            <Clock :size="22" aria-hidden="true" />
                            <p>Recent activity</p>
                            <strong
                                v-if="
                                    academic_overview.activities.count !== null
                                "
                            >
                                {{ academic_overview.activities.count }}
                            </strong>
                            <strong v-else>Not connected</strong>
                            <small
                                >Activity will be shown only from verified
                                portal events.</small
                            >
                        </article>
                    </div>
                </section>

                <section
                    id="my-academics"
                    class="ksd__academics"
                    aria-labelledby="academics-title"
                    data-dashboard-reveal
                >
                    <div class="ksd__section-heading">
                        <div>
                            <p class="ksd__eyebrow">MY ACADEMICS</p>
                            <h2 id="academics-title">
                                Your verified subject offering.
                            </h2>
                        </div>
                        <span v-if="subjects.length > 0"
                            >{{ subjects.length }}
                            {{
                                subjects.length === 1 ? 'SUBJECT' : 'SUBJECTS'
                            }}</span
                        >
                    </div>

                    <ul v-if="subjects.length > 0" class="ksd__subject-list">
                        <li v-for="subject in subjects" :key="subject.id">
                            <span aria-hidden="true"></span>
                            <div>
                                <strong>{{ subject.name }}</strong>
                                <small v-if="subject.code">{{
                                    subject.code
                                }}</small>
                            </div>
                        </li>
                    </ul>

                    <div v-else class="ksd__academic-empty" role="status">
                        <BookOpen :size="23" aria-hidden="true" />
                        <div>
                            <strong
                                >No verified subjects are available yet.</strong
                            >
                            <p>
                                Subjects appear only after the school connects
                                an approved offering to your current grade and
                                academic session.
                            </p>
                        </div>
                    </div>
                </section>

                <section
                    id="examinations"
                    class="ksd__examinations"
                    aria-labelledby="examinations-title"
                    data-dashboard-reveal
                >
                    <div class="ksd__exam-mark" aria-hidden="true">
                        <FileText :size="28" :stroke-width="1.5" />
                    </div>
                    <div>
                        <p class="ksd__eyebrow">EXAMINATIONS</p>
                        <h2 id="examinations-title">
                            Your scheduled examinations.
                        </h2>
                        <p v-if="upcoming_examinations.length === 0">
                            No approved examination is currently scheduled for
                            your verified session and grade.
                        </p>
                        <ul v-else class="ksd__exam-list">
                            <li
                                v-for="exam in upcoming_examinations"
                                :key="exam.id"
                            >
                                <div>
                                    <strong
                                        >{{ exam.subject }} ·
                                        {{ exam.title }}</strong
                                    ><small
                                        >{{
                                            new Date(
                                                exam.opens_at,
                                            ).toLocaleString('en-NG', {
                                                timeZone: 'Africa/Lagos',
                                                dateStyle: 'medium',
                                                timeStyle: 'short',
                                            })
                                        }}
                                        ·
                                        {{ exam.duration_minutes }}
                                        minutes</small
                                    >
                                </div>
                                <span>{{ exam.status }}</span>
                            </li>
                        </ul>
                    </div>
                    <span class="ksd__phase-tag">
                        <ShieldCheck :size="15" aria-hidden="true" />
                        SECURE CBT WORKSPACE
                    </span>
                    <Link
                        href="/student/examinations"
                        class="ksd__primary-link"
                    >
                        Open examinations
                        <ArrowUpRight :size="17" aria-hidden="true" />
                    </Link>
                </section>

                <section
                    class="ksd__pathways"
                    aria-labelledby="pathways-title"
                    data-dashboard-reveal
                >
                    <div class="ksd__section-heading">
                        <div>
                            <p class="ksd__eyebrow">LEARNING PATHWAYS</p>
                            <h2 id="pathways-title">
                                Designed to grow with you.
                            </h2>
                        </div>
                    </div>

                    <div class="ksd__pathway-grid">
                        <article id="library" class="ksd__pathway">
                            <div class="ksd__pathway-icon">
                                <Library :size="24" aria-hidden="true" />
                            </div>
                            <p>KEYSTONE LEARNING HUB</p>
                            <h3>Digital Library</h3>
                            <span>
                                Books, saved reading and progress will live here
                                after the library catalogue and permissions are
                                approved.
                            </span>
                            <footer>
                                <Bookmark :size="15" aria-hidden="true" />
                                Planned module
                            </footer>
                        </article>

                        <article id="practice-centre" class="ksd__pathway">
                            <div class="ksd__pathway-icon">
                                <BookOpen :size="24" aria-hidden="true" />
                            </div>
                            <p>KEYSTONE LEARNING HUB</p>
                            <h3>Practice Centre</h3>
                            <span>
                                Practice questions and feedback will be
                                introduced only with an approved question bank
                                and learning model.
                            </span>
                            <footer>
                                <ShieldCheck :size="15" aria-hidden="true" />
                                Planned module
                            </footer>
                        </article>
                    </div>
                </section>

                <section
                    class="ksd__profile-panel"
                    aria-labelledby="profile-panel-title"
                    data-dashboard-reveal
                >
                    <div>
                        <p class="ksd__eyebrow">ACCOUNT &amp; SECURITY</p>
                        <h2 id="profile-panel-title">
                            Your account stays yours.
                        </h2>
                        <p>
                            Review your account profile and use the existing
                            protected security controls without leaving your
                            authenticated Keystone session.
                        </p>
                    </div>
                    <Link href="/settings/profile" class="ksd__primary-link">
                        Open my profile
                        <ArrowUpRight :size="17" aria-hidden="true" />
                    </Link>
                </section>
            </main>

            <footer class="ksd__footer">
                <span>KEYSTONE BRITISH SCHOOLS</span>
                <span
                    >Nurturing Excellent Children for Society &amp;
                    Heaven.</span
                >
            </footer>
        </div>
    </div>
</template>
