<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    BookOpen,
    CheckCircle2,
    ClipboardList,
    Clock3,
    ChevronRight,
    FileText,
    GraduationCap,
    LayoutDashboard,
    LogOut,
    Menu,
    ShieldCheck,
    UserRound,
    UsersRound,
    X,
} from '@lucide/vue';
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import '../../../css/keystone-teacher-portal.css';

defineOptions({ layout: [] });

interface Assignment {
    id: number;
    offering_id: number;
    subject: { id: number; name: string; code: string | null };
    grade: { id: number; name: string; code: string | null };
    session: { id: number; name: string };
}
interface ClassSummary {
    key: string;
    grade: { id: number; name: string; code: string | null };
    session: { id: number; name: string };
    subjects: Array<{ id: number; name: string; code: string | null }>;
    students: Array<{ id: number; name: string; registration_number: string }>;
}

defineProps<{
    status: string | null;
    teacher: {
        first_name: string;
        last_name: string;
        full_name: string;
        email: string;
    };
    current_session: { id: number; name: string } | null;
    assignments: Assignment[];
    classes: ClassSummary[];
}>();

const drawerOpen = ref(false);
const menuButton = ref<HTMLButtonElement | null>(null);
const drawer = ref<HTMLElement | null>(null);
function closeDrawer(restore = false): void {
    drawerOpen.value = false;
    if (restore) void nextTick(() => menuButton.value?.focus());
}
function keydown(event: KeyboardEvent): void {
    if (!drawerOpen.value) return;
    if (event.key === 'Escape') {
        event.preventDefault();
        closeDrawer(true);
        return;
    }
    if (event.key !== 'Tab' || drawer.value === null) return;
    const focusable = Array.from(
        drawer.value.querySelectorAll<HTMLElement>(
            'a[href],button:not([disabled])',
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
watch(drawerOpen, async (open) => {
    document.body.style.overflow = open ? 'hidden' : '';
    if (open) {
        await nextTick();
        drawer.value
            ?.querySelector<HTMLElement>('a[href],button:not([disabled])')
            ?.focus();
    }
});
onMounted(() => document.addEventListener('keydown', keydown));
onUnmounted(() => {
    document.removeEventListener('keydown', keydown);
    document.body.style.overflow = '';
});
</script>

<template>
    <Head title="Teacher Portal | Keystone British Schools" />
    <div class="ktp">
        <a href="#teacher-content" class="ktp__skip"
            >Skip to teacher workspace</a
        >
        <button
            v-if="drawerOpen"
            class="ktp__scrim"
            type="button"
            aria-label="Close teacher navigation"
            @click="closeDrawer(true)"
        ></button>
        <aside
            ref="drawer"
            class="ktp__sidebar"
            :class="{ 'is-open': drawerOpen }"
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
                ><button
                    type="button"
                    aria-label="Close teacher navigation"
                    @click="closeDrawer(true)"
                >
                    <X :size="20" aria-hidden="true" />
                </button>
            </div>
            <p class="ktp__nav-label">YOUR WORKSPACE</p>
            <nav>
                <a href="#dashboard" class="is-current" @click="closeDrawer()"
                    ><LayoutDashboard :size="18" aria-hidden="true" />
                    Dashboard</a
                ><a href="#classes" @click="closeDrawer()"
                    ><UsersRound :size="18" aria-hidden="true" /> My Classes</a
                ><a href="#subjects" @click="closeDrawer()"
                    ><BookOpen :size="18" aria-hidden="true" /> My Subjects</a
                ><Link href="/teacher/assignments" @click="closeDrawer()"
                    ><ClipboardList :size="18" aria-hidden="true" />
                    Assignments</Link
                ><Link href="/teacher/examinations" @click="closeDrawer()"
                    ><FileText :size="18" aria-hidden="true" />
                    Examinations</Link
                ><Link href="/teacher/attendance" @click="closeDrawer()"
                    ><Clock3 :size="18" aria-hidden="true" /> Attendance</Link
                ><Link href="/settings/profile" @click="closeDrawer()"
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
                    ref="menuButton"
                    type="button"
                    aria-label="Open teacher navigation"
                    :aria-expanded="drawerOpen"
                    @click="drawerOpen = true"
                >
                    <Menu :size="21" aria-hidden="true" /></button
                ><img
                    src="/media/branding/keystone-crest.png"
                    width="34"
                    height="36"
                    alt=""
                /><Link href="/settings/profile" aria-label="Open my profile"
                    ><UserRound :size="19" aria-hidden="true"
                /></Link>
            </header>
            <header class="ktp__topbar">
                <div>
                    <p>TEACHER PORTAL</p>
                    <span>Dashboard / Authorized teaching workspace</span>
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
                <section
                    id="dashboard"
                    class="ktp__welcome"
                    aria-labelledby="teacher-dashboard-title"
                >
                    <div>
                        <p class="ktp__eyebrow">
                            <span aria-hidden="true"></span> AUTHORIZED TEACHER
                            WORKSPACE
                        </p>
                        <h1 id="teacher-dashboard-title">
                            Welcome, <em>{{ teacher.first_name }}.</em>
                        </h1>
                        <p>
                            Your workspace is limited to the subject offerings
                            assigned to your school-authorized teacher record.
                            Revoked or unrelated assignments cannot expose
                            student information.
                        </p>
                        <p v-if="status" class="ktp__status" role="status">
                            <CheckCircle2 :size="17" aria-hidden="true" />{{
                                status
                            }}
                        </p>
                    </div>
                    <dl>
                        <div>
                            <dt>Current academic session</dt>
                            <dd>
                                {{ current_session?.name ?? 'Not selected' }}
                            </dd>
                            <small>School-controlled session record</small>
                        </div>
                        <div>
                            <dt>Assigned subjects</dt>
                            <dd>{{ assignments.length }}</dd>
                            <small
                                >Active offerings in the current session</small
                            >
                        </div>
                        <div>
                            <dt>Authorized classes</dt>
                            <dd>{{ classes.length }}</dd>
                            <small>Derived from active assignments</small>
                        </div>
                    </dl>
                </section>

                <section
                    id="subjects"
                    class="ktp__section"
                    aria-labelledby="subjects-title"
                >
                    <div class="ktp__heading">
                        <div>
                            <p class="ktp__eyebrow">MY SUBJECTS</p>
                            <h2 id="subjects-title">
                                Approved teaching assignments.
                            </h2>
                        </div>
                        <GraduationCap :size="30" aria-hidden="true" />
                    </div>
                    <div v-if="assignments.length" class="ktp__assignment-list">
                        <article
                            v-for="assignment in assignments"
                            :key="assignment.id"
                        >
                            <span>{{
                                assignment.subject.code ?? 'SUBJECT'
                            }}</span>
                            <div>
                                <h3>{{ assignment.subject.name }}</h3>
                                <p>
                                    {{ assignment.grade.name }} ·
                                    {{ assignment.session.name }}
                                </p>
                            </div>
                            <ShieldCheck
                                :size="20"
                                aria-label="Active assignment"
                            />
                        </article>
                    </div>
                    <div v-else class="ktp__empty">
                        <BookOpen :size="25" aria-hidden="true" />
                        <div>
                            <h3>No current teaching assignments.</h3>
                            <p>
                                Subjects appear only after an authorized
                                administrator connects your teacher record to an
                                approved current-session offering.
                            </p>
                        </div>
                    </div>
                </section>

                <section
                    id="classes"
                    class="ktp__section"
                    aria-labelledby="classes-title"
                >
                    <div class="ktp__heading">
                        <div>
                            <p class="ktp__eyebrow">MY CLASSES</p>
                            <h2 id="classes-title">
                                Students within your authorized scope.
                            </h2>
                        </div>
                        <UsersRound :size="30" aria-hidden="true" />
                    </div>
                    <div v-if="classes.length" class="ktp__classes">
                        <article
                            v-for="classroom in classes"
                            :key="classroom.key"
                        >
                            <header>
                                <div>
                                    <span>{{ classroom.session.name }}</span>
                                    <h3>{{ classroom.grade.name }}</h3>
                                    <p>
                                        {{
                                            classroom.subjects
                                                .map((subject) => subject.name)
                                                .join(' · ')
                                        }}
                                    </p>
                                </div>
                                <strong
                                    >{{ classroom.students.length }}
                                    {{
                                        classroom.students.length === 1
                                            ? 'student'
                                            : 'students'
                                    }}</strong
                                >
                            </header>
                            <ul v-if="classroom.students.length">
                                <li
                                    v-for="student in classroom.students"
                                    :key="student.id"
                                >
                                    <span aria-hidden="true">{{
                                        student.name[0]
                                    }}</span>
                                    <div>
                                        <strong>{{ student.name }}</strong
                                        ><small>{{
                                            student.registration_number
                                        }}</small>
                                    </div>
                                </li>
                            </ul>
                            <p v-else class="ktp__class-empty">
                                No verified student enrollment is connected to
                                this grade and session.
                            </p>
                        </article>
                    </div>
                    <div v-else class="ktp__empty">
                        <UsersRound :size="25" aria-hidden="true" />
                        <div>
                            <h3>No authorized classes are available.</h3>
                            <p>
                                Class lists are derived only from active
                                teaching assignments and verified student
                                enrollments.
                            </p>
                        </div>
                    </div>
                </section>

                <section
                    id="examinations"
                    class="ktp__exams"
                    aria-labelledby="exams-title"
                >
                    <FileText :size="30" aria-hidden="true" />
                    <div>
                        <p class="ktp__eyebrow">EXAMINATIONS</p>
                        <h2 id="exams-title">
                            Build a structured examination draft.
                        </h2>
                        <p>
                            Create objective and theory questions manually or
                            extract them from the approved Word template. Every
                            draft remains private and must be reviewed before it
                            can be submitted for future administrative approval.
                        </p>
                    </div>
                    <Link href="/teacher/examinations"
                        ><ShieldCheck :size="15" aria-hidden="true" /> OPEN
                        EXAMINATION BUILDER</Link
                    >
                </section>
                <section class="ktp__profile-panel">
                    <div>
                        <p class="ktp__eyebrow">PROFILE &amp; SECURITY</p>
                        <h2>Protect your teacher account.</h2>
                        <p>
                            Use the existing Keystone profile, passkey, MFA,
                            recovery and session controls.
                        </p>
                    </div>
                    <Link href="/settings/profile"
                        >Open my profile
                        <ChevronRight :size="17" aria-hidden="true"
                    /></Link>
                </section>
            </main>
            <footer>
                <span>KEYSTONE BRITISH SCHOOLS</span
                ><span
                    >Nurturing Excellent Children for Society &amp;
                    Heaven.</span
                >
            </footer>
        </div>
    </div>
</template>
