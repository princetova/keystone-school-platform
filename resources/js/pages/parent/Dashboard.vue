<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Bell,
    BookOpen,
    CalendarDays,
    CheckCircle2,
    ChevronRight,
    Clock3,
    GraduationCap,
    LayoutDashboard,
    LogOut,
    Menu,
    Settings,
    ShieldCheck,
    UserRound,
    UsersRound,
    WalletCards,
    X,
} from '@lucide/vue';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import '../../../css/keystone-parent-portal.css';

defineOptions({ layout: [] });

interface Child {
    id: number;
    full_name: string;
    registration_number: string;
    grade: string | null;
    selected: boolean;
}
interface Announcement {
    id: number;
    title: string;
    excerpt: string | null;
    published_at: string | null;
    url: string;
}
interface CalendarItem {
    id: number;
    title: string;
    starts_at: string;
    location: string | null;
    url: string;
}
interface Subject {
    id: number;
    name: string;
    code: string | null;
}
interface TimetableItem {
    id: number;
    day: number;
    label: string;
    starts_at: string;
    ends_at: string;
    subject: string | null;
    teacher: string | null;
    block_type: string;
}

const props = defineProps<{
    guardian: { first_name: string; last_name: string; full_name: string };
    children: Child[];
    student: {
        id: number;
        first_name: string;
        last_name: string;
        full_name: string;
        registration_number: string;
        admission_section: 'junior' | 'senior';
        admission_year: number;
    };
    academic_context: {
        grade: string | null;
        session: string | null;
        status: 'verified' | 'not_available';
    };
    subjects: Subject[];
    attendance: { status: 'not_available'; message: string };
    results: {
        status: 'not_available' | 'available';
        message: string | null;
        items: Array<{
            id: number;
            title: string;
            subject: string;
            session: string;
            published_at: string | null;
            total_obtained: string;
            total_maximum: string;
            percentage: string;
        }>;
    };
    notifications: { status: 'not_available' | 'available'; count: number | null };
    announcements: Announcement[];
    calendar: CalendarItem[];
    timetable: TimetableItem[];
    status: string | null;
}>();

const navigationOpen = ref(false);
const menuButton = ref<HTMLButtonElement | null>(null);
const sidebar = ref<HTMLElement | null>(null);
const pageRoot = ref<HTMLElement | null>(null);
let observer: IntersectionObserver | null = null;
const selectedChild = computed(
    () => props.children.find((child) => child.selected) ?? props.children[0],
);

function switchChild(event: Event): void {
    const id = Number((event.target as HTMLSelectElement).value);
    if (id === props.student.id) return;
    router.get(
        '/parent',
        { child: id },
        { preserveState: false, preserveScroll: false },
    );
}
function closeNavigation(restore = false): void {
    navigationOpen.value = false;
    if (restore) void nextTick(() => menuButton.value?.focus());
}
function keydown(event: KeyboardEvent): void {
    if (!navigationOpen.value || sidebar.value === null) return;
    if (event.key === 'Escape') {
        event.preventDefault();
        closeNavigation(true);
        return;
    }
    if (event.key !== 'Tab') return;
    const focusable = Array.from(
        sidebar.value.querySelectorAll<HTMLElement>(
            'a[href],button:not([disabled]),select:not([disabled])',
        ),
    );
    if (!focusable.length) return;
    const first = focusable[0],
        last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
}
watch(navigationOpen, async (open) => {
    document.body.style.overflow = open ? 'hidden' : '';
    if (open) {
        await nextTick();
        sidebar.value?.querySelector<HTMLElement>('a[href],select')?.focus();
    }
});
onMounted(() => {
    document.addEventListener('keydown', keydown);
    const items = pageRoot.value?.querySelectorAll<HTMLElement>(
        '[data-parent-reveal]',
    );
    if (
        window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
        !('IntersectionObserver' in window)
    ) {
        items?.forEach((item) => item.classList.add('is-visible'));
        return;
    }
    observer = new IntersectionObserver(
        (entries) =>
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer?.unobserve(entry.target);
                }
            }),
        { threshold: 0.1, rootMargin: '0px 0px -24px' },
    );
    items?.forEach((item) => observer?.observe(item));
});
onUnmounted(() => {
    document.removeEventListener('keydown', keydown);
    document.body.style.overflow = '';
    observer?.disconnect();
});

const formatDate = (
    value: string | null,
    options: Intl.DateTimeFormatOptions = { dateStyle: 'medium' },
): string =>
    value
        ? new Intl.DateTimeFormat('en-NG', options).format(new Date(value))
        : '';
</script>

<template>
    <Head title="Parent portal | Keystone British Schools" />
    <div ref="pageRoot" class="kpp">
        <button
            ref="menuButton"
            class="kpp__mobile-menu"
            type="button"
            :aria-expanded="navigationOpen"
            aria-controls="parent-sidebar"
            aria-label="Open parent portal navigation"
            @click="navigationOpen = true"
        >
            <Menu :size="22" aria-hidden="true" />
        </button>
        <button
            v-if="navigationOpen"
            class="kpp__scrim"
            type="button"
            aria-label="Close navigation"
            @click="closeNavigation(true)"
        />

        <aside
            id="parent-sidebar"
            ref="sidebar"
            class="kpp__sidebar"
            :class="{ 'is-open': navigationOpen }"
        >
            <div class="kpp__brand">
                <img
                    src="/media/branding/keystone-crest.png"
                    width="50"
                    height="53"
                    alt=""
                />
                <span
                    ><strong>KEYSTONE</strong><small>PARENT PORTAL</small></span
                >
                <button
                    type="button"
                    class="kpp__close"
                    aria-label="Close navigation"
                    @click="closeNavigation(true)"
                >
                    <X :size="21" aria-hidden="true" />
                </button>
            </div>

            <div class="kpp__guardian">
                <span
                    >{{ guardian.first_name.charAt(0)
                    }}{{ guardian.last_name.charAt(0) }}</span
                >
                <div>
                    <small>Signed in as</small
                    ><strong>{{ guardian.full_name }}</strong>
                </div>
            </div>
            <label class="kpp__child-switch"
                ><span>Viewing child</span
                ><select :value="selectedChild?.id" @change="switchChild">
                    <option
                        v-for="child in children"
                        :key="child.id"
                        :value="child.id"
                    >
                        {{ child.full_name }} · {{ child.registration_number }}
                    </option>
                </select></label
            >

            <nav aria-label="Parent portal">
                <a
                    class="is-current"
                    href="#overview"
                    @click="closeNavigation()"
                    ><LayoutDashboard
                        :size="18"
                        aria-hidden="true"
                    />Overview</a
                >
                <a href="#academics" @click="closeNavigation()"
                    ><GraduationCap :size="18" aria-hidden="true" />Academics</a
                >
                <a href="#attendance" @click="closeNavigation()"
                    ><Clock3 :size="18" aria-hidden="true" />Attendance</a
                >
                <a href="#timetable" @click="closeNavigation()"
                    ><Clock3 :size="18" aria-hidden="true" />Timetable</a
                >
                <a href="#results" @click="closeNavigation()"
                    ><GraduationCap :size="18" aria-hidden="true" />Results</a
                >
                <a href="#announcements" @click="closeNavigation()"
                    ><Bell :size="18" aria-hidden="true" />Announcements</a
                >
                    <Link href="/parent/fees" @click="closeNavigation()"
                        ><WalletCards :size="18" aria-hidden="true" />School fees</Link
                    >
                <Link href="/notifications" @click="closeNavigation()"
                    ><Bell :size="18" aria-hidden="true" />Notifications</Link
                >
                <a href="#calendar" @click="closeNavigation()"
                    ><CalendarDays :size="18" aria-hidden="true" />Calendar</a
                >
                <Link href="/settings/profile" @click="closeNavigation()"
                    ><Settings :size="18" aria-hidden="true" />Account
                    settings</Link
                >
            </nav>
            <Link href="/logout" method="post" as="button" class="kpp__logout"
                ><LogOut :size="18" aria-hidden="true" />Sign out</Link
            >
        </aside>

        <main class="kpp__main">
            <header class="kpp__topbar">
                <div>
                    <p>PARENT &amp; GUARDIAN WORKSPACE</p>
                    <h1>Good day, {{ guardian.first_name }}.</h1>
                </div>
                <div class="kpp__trust">
                    <ShieldCheck :size="18" aria-hidden="true" /><span
                        ><strong>Authorized family view</strong
                        ><small
                            >{{ children.length }}
                            {{ children.length === 1 ? 'child' : 'children' }}
                            linked</small
                        ></span
                    >
                </div>
            </header>

            <div v-if="status" class="kpp__status" role="status">
                <CheckCircle2 :size="18" aria-hidden="true" />{{ status }}
            </div>

            <section
                id="overview"
                class="kpp__identity"
                data-parent-reveal
                aria-labelledby="child-heading"
            >
                <div>
                    <p class="kpp__eyebrow">CURRENTLY VIEWING</p>
                    <h2 id="child-heading">{{ student.full_name }}</h2>
                    <p>
                        {{ student.registration_number }} ·
                        {{
                            student.admission_section === 'junior'
                                ? 'Junior School'
                                : 'Senior School'
                        }}
                    </p>
                </div>
                <dl>
                    <div>
                        <dt>Current class</dt>
                        <dd>{{ academic_context.grade ?? 'Not assigned' }}</dd>
                    </div>
                    <div>
                        <dt>Academic session</dt>
                        <dd>
                            {{ academic_context.session ?? 'Not available' }}
                        </dd>
                    </div>
                </dl>
            </section>

            <section
                class="kpp__metrics"
                data-parent-reveal
                aria-label="Student overview"
            >
                <article>
                    <span>01</span>
                    <div>
                        <small>Subjects</small
                        ><strong>{{ subjects.length || '—' }}</strong>
                        <p>
                            {{
                                subjects.length
                                    ? 'Current verified offering'
                                    : 'Not connected'
                            }}
                        </p>
                    </div>
                </article>
                <article>
                    <span>02</span>
                    <div>
                        <small>Attendance</small><strong>—</strong>
                        <p>Records not connected</p>
                    </div>
                </article>
                <article>
                    <span>03</span>
                    <div>
                        <small>Released results</small><strong>{{ results.items.length || '—' }}</strong>
                        <p>{{ results.items.length ? 'Published academic results' : 'No released results' }}</p>
                    </div>
                </article>
                <article>
                    <span>04</span>
                    <div>
                        <small>Notifications</small><strong>{{ notifications.count ?? '—' }}</strong>
                        <p>{{ notifications.count ? 'Unread school announcements' : 'No unread announcements' }}</p>
                    </div>
                </article>
            </section>

            <div class="kpp__content-grid">
                <section
                    id="academics"
                    class="kpp__panel kpp__panel--wide"
                    data-parent-reveal
                    aria-labelledby="academics-heading"
                >
                    <div class="kpp__panel-head">
                        <div>
                            <p class="kpp__eyebrow">ACADEMIC OVERVIEW</p>
                            <h2 id="academics-heading">Current subjects</h2>
                        </div>
                        <BookOpen :size="22" aria-hidden="true" />
                    </div>
                    <ul v-if="subjects.length" class="kpp__subjects">
                        <li v-for="subject in subjects" :key="subject.id">
                            <span>{{ subject.code ?? 'KBS' }}</span
                            ><strong>{{ subject.name }}</strong>
                        </li>
                    </ul>
                    <div v-else class="kpp__empty">
                        <GraduationCap :size="25" aria-hidden="true" />
                        <div>
                            <strong
                                >No current subject offering is
                                connected.</strong
                            >
                            <p>
                                The portal will show only verified school
                                enrollment data.
                            </p>
                        </div>
                    </div>
                </section>

                <section
                    id="attendance"
                    class="kpp__panel"
                    data-parent-reveal
                    aria-labelledby="attendance-heading"
                >
                    <div class="kpp__panel-head">
                        <div>
                            <p class="kpp__eyebrow">ATTENDANCE</p>
                            <h2 id="attendance-heading">School attendance</h2>
                        </div>
                        <Clock3 :size="22" aria-hidden="true" />
                    </div>
                    <div class="kpp__empty">
                        <span class="kpp__unavailable">NOT CONNECTED</span>
                        <p>{{ attendance.message }}</p>
                    </div>
                </section>

                <section
                    id="results"
                    class="kpp__panel kpp__panel--wide"
                    data-parent-reveal
                    aria-labelledby="results-heading"
                >
                    <div class="kpp__panel-head">
                        <div>
                            <p class="kpp__eyebrow">ACADEMIC RESULTS</p>
                            <h2 id="results-heading">Published results</h2>
                        </div>
                        <GraduationCap :size="22" aria-hidden="true" />
                    </div>
                    <div v-if="results.items.length" class="kpp__feed">
                        <article v-for="result in results.items" :key="result.id">
                            <time>{{ formatDate(result.published_at) }}</time>
                            <strong>{{ result.title }}</strong>
                            <p>{{ result.subject }} · {{ result.session }} · {{ result.total_obtained }} / {{ result.total_maximum }} ({{ result.percentage }}%)</p>
                        </article>
                    </div>
                    <div v-else class="kpp__empty">
                        <GraduationCap :size="25" aria-hidden="true" />
                        <div><strong>No released results.</strong><p>{{ results.message }}</p></div>
                    </div>
                </section>

                <section
                    id="announcements"
                    class="kpp__panel kpp__panel--wide"
                    data-parent-reveal
                    aria-labelledby="announcements-heading"
                >
                    <div class="kpp__panel-head">
                        <div>
                            <p class="kpp__eyebrow">SCHOOL UPDATES</p>
                            <h2 id="announcements-heading">
                                Published announcements
                            </h2>
                        </div>
                        <Bell :size="22" aria-hidden="true" />
                    </div>
                    <div v-if="announcements.length" class="kpp__feed">
                        <a
                            v-for="item in announcements"
                            :key="item.id"
                            :href="item.url"
                            ><time>{{ formatDate(item.published_at) }}</time
                            ><strong>{{ item.title }}</strong>
                            <p>{{ item.excerpt }}</p>
                            <ChevronRight :size="18" aria-hidden="true"
                        /></a>
                    </div>
                    <div v-else class="kpp__empty">
                        <Bell :size="25" aria-hidden="true" />
                        <div>
                            <strong>No published announcements.</strong>
                            <p>School-published updates will appear here.</p>
                        </div>
                    </div>
                </section>

                <section
                    id="timetable"
                    class="kpp__panel kpp__panel--wide"
                    data-parent-reveal
                    aria-labelledby="timetable-heading"
                >
                    <div class="kpp__panel-head">
                        <div>
                            <p class="kpp__eyebrow">VERIFIED SCHEDULE</p>
                            <h2 id="timetable-heading">Weekly timetable</h2>
                        </div>
                        <Clock3 :size="22" aria-hidden="true" />
                    </div>
                    <div v-if="timetable.length" class="kpp__feed">
                        <article v-for="item in timetable" :key="item.id">
                            <time>{{ ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'][item.day - 1] }} · {{ item.starts_at }}–{{ item.ends_at }}</time>
                            <strong>{{ item.subject ?? item.label }}</strong>
                            <p>{{ item.teacher ?? 'School day block' }}</p>
                        </article>
                    </div>
                    <div v-else class="kpp__empty">
                        <Clock3 :size="25" aria-hidden="true" />
                        <div><strong>No published timetable yet.</strong><p>The school will publish the verified schedule for this child here.</p></div>
                    </div>
                </section>

                <section
                    id="calendar"
                    class="kpp__panel"
                    data-parent-reveal
                    aria-labelledby="calendar-heading"
                >
                    <div class="kpp__panel-head">
                        <div>
                            <p class="kpp__eyebrow">UPCOMING</p>
                            <h2 id="calendar-heading">School calendar</h2>
                        </div>
                        <CalendarDays :size="22" aria-hidden="true" />
                    </div>
                    <div v-if="calendar.length" class="kpp__calendar">
                        <a
                            v-for="item in calendar"
                            :key="item.id"
                            :href="item.url"
                            ><time
                                ><b>{{
                                    formatDate(item.starts_at, {
                                        day: '2-digit',
                                    })
                                }}</b
                                >{{
                                    formatDate(item.starts_at, {
                                        month: 'short',
                                    })
                                }}</time
                            ><span
                                ><strong>{{ item.title }}</strong
                                ><small>{{
                                    item.location ?? 'Location to be confirmed'
                                }}</small></span
                            ></a
                        >
                    </div>
                    <div v-else class="kpp__empty">
                        <CalendarDays :size="25" aria-hidden="true" />
                        <div>
                            <strong>No upcoming published events.</strong>
                            <p>Verified school events will appear here.</p>
                        </div>
                    </div>
                </section>
            </div>

            <footer class="kpp__footer">
                <img
                    src="/media/branding/keystone-crest.png"
                    width="28"
                    height="30"
                    alt=""
                />
                <p>Knowledge · Character · Excellence</p>
                <span>Private family workspace</span>
            </footer>
        </main>
    </div>
</template>
