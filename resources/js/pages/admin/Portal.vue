<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowUpRight,
    CheckCircle2,
    ClipboardCheck,
    LayoutDashboard,
    Menu,
    ShieldCheck,
    X,
} from '@lucide/vue';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import '../../../css/keystone-admin-portal.css';

defineOptions({ layout: [] });

type Metric = {
    available: boolean;
    primary: number | null;
    secondary: number | null;
    primary_label: string;
    secondary_label: string;
    reason?: string;
};
type Module = {
    key: string;
    label: string;
    description: string;
    href: string;
    enabled: boolean;
};

const props = defineProps<{
    administrator: { name: string; first_name: string; email: string };
    current_session: { id: number; name: string } | null;
    overview: {
        students: Metric;
        staff: Metric;
        academics: Metric;
        examinations: Metric;
        results: Metric;
        website: Metric;
        resources: Metric;
        timetables: Metric;
        announcements: Metric;
        finance: Metric;
    };
    pending_actions: Array<{
        key: string;
        label: string;
        count: number;
        href: string;
        description: string;
    }>;
    responsibilities: string[];
    modules: Module[];
    unavailable_modules: Array<{ key: string; label: string; reason: string }>;
    status?: string | null;
}>();

const open = ref(false);
const menuButton = ref<HTMLButtonElement | null>(null);
const navigation = ref<HTMLElement | null>(null);
const initials = props.administrator.first_name.slice(0, 1).toUpperCase();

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

const attention = computed(() => {
    if (props.pending_actions.length) {
        return props.pending_actions.map((item) => ({
            label: item.label,
            detail: `${item.count} item${item.count === 1 ? '' : 's'} · ${item.description}`,
            href: item.href,
        }));
    }
    const items: Array<{ label: string; detail: string; href: string }> = [];
    if (
        props.overview.examinations.available &&
        (props.overview.examinations.primary ?? 0) > 0
    ) {
        items.push({
            label: 'Examinations need review',
            detail: `${props.overview.examinations.primary} submitted paper${props.overview.examinations.primary === 1 ? '' : 's'}`,
            href: '/staff/examinations',
        });
    }
    if (
        props.overview.results.available &&
        (props.overview.results.primary ?? 0) > 0
    ) {
        items.push({
            label: 'Results need moderation',
            detail: `${props.overview.results.primary} result${props.overview.results.primary === 1 ? '' : 's'} awaiting review`,
            href: '/admin/results',
        });
    }
    if (
        props.overview.website.available &&
        (props.overview.website.primary ?? 0) > 0
    ) {
        items.push({
            label: 'Website drafts are waiting',
            detail: `${props.overview.website.primary} unpublished entr${props.overview.website.primary === 1 ? 'y' : 'ies'}`,
            href: '/staff/website',
        });
    }
    if (
        props.overview.resources.available &&
        (props.overview.resources.primary ?? 0) > 0
    ) {
        items.push({
            label: 'Learning resources need review',
            detail: `${props.overview.resources.primary} item${props.overview.resources.primary === 1 ? '' : 's'} in review`,
            href: props.modules.some(
                (module) => module.key === 'library' && module.enabled,
            )
                ? '/staff/library'
                : '/staff/practice-questions',
        });
    }
    return items;
});

const availableModules = computed(() =>
    props.modules.filter((module) => module.enabled),
);
</script>

<template>
    <Head title="Administrative portal" />
    <div class="kap">
        <a class="kap__skip" href="#admin-main"
            >Skip to administrative workspace</a
        >
        <button
            v-if="open"
            class="kap__scrim"
            type="button"
            aria-label="Close administrative navigation"
            @click="closeMenu(true)"
        />

        <aside
            id="admin-navigation"
            ref="navigation"
            class="kap__sidebar"
            :class="{ 'is-open': open }"
            aria-label="Administrative navigation"
        >
            <div class="kap__brand-row">
                <Link href="/" class="kap__brand" @click="closeMenu()">
                    <img
                        src="/media/branding/keystone-crest.png"
                        width="42"
                        height="46"
                        alt=""
                    />
                    <span
                        ><strong>KEYSTONE</strong
                        ><small>ADMINISTRATION</small></span
                    >
                </Link>
                <button
                    class="kap__close"
                    type="button"
                    aria-label="Close administrative navigation"
                    @click="closeMenu(true)"
                >
                    <X :size="20" aria-hidden="true" />
                </button>
            </div>
            <div class="kap__sidebar-label">Operations console</div>
            <nav class="kap__nav" aria-label="Administrative modules">
                <Link
                    href="/admin"
                    class="kap__nav-link is-active"
                    @click="closeMenu()"
                    ><LayoutDashboard :size="17" aria-hidden="true" /><span
                        >Overview</span
                    ></Link
                >
                <template v-for="module in modules" :key="module.key">
                    <Link
                        v-if="module.enabled"
                        :href="module.href"
                        class="kap__nav-link"
                        @click="closeMenu()"
                        ><ArrowUpRight :size="17" aria-hidden="true" /><span>{{
                            module.label
                        }}</span></Link
                    >
                </template>
            </nav>
            <div class="kap__sidebar-section">
                <span>Other systems</span>
                <Link
                    href="/staff"
                    class="kap__nav-link kap__nav-link--quiet"
                    @click="closeMenu()"
                    ><ShieldCheck :size="17" aria-hidden="true" /><span
                        >Staff workspace</span
                    ></Link
                >
            </div>
            <div class="kap__account">
                <span class="kap__avatar" aria-hidden="true">{{
                    initials
                }}</span>
                <span
                    ><strong>{{ administrator.name }}</strong
                    ><small>{{ administrator.email }}</small></span
                >
            </div>
        </aside>

        <div class="kap__shell">
            <header class="kap__topbar">
                <button
                    ref="menuButton"
                    class="kap__menu"
                    type="button"
                    aria-label="Open administrative navigation"
                    aria-controls="admin-navigation"
                    :aria-expanded="open"
                    @click="open = true"
                >
                    <Menu :size="21" aria-hidden="true" />
                </button>
                <div class="kap__crumb">
                    <span>Keystone British Schools</span
                    ><strong>Administrative portal</strong>
                </div>
                <div class="kap__security">
                    <ShieldCheck :size="17" aria-hidden="true" /> Authorized
                    administrator
                </div>
            </header>

            <main id="admin-main" class="kap__main" tabindex="-1">
                <section class="kap__hero" aria-labelledby="admin-heading">
                    <div>
                        <p class="kap__kicker">Operations console / 03F.1</p>
                        <h1 id="admin-heading">
                            Good morning,
                            <em>{{ administrator.first_name }}.</em>
                        </h1>
                        <p>
                            School operations, arranged around the decisions
                            that need your attention.
                        </p>
                    </div>
                    <div class="kap__session">
                        <span>Current academic session</span
                        ><strong>{{
                            current_session?.name ?? 'No session configured'
                        }}</strong
                        ><small
                            >All figures are scoped to your approved
                            capabilities.</small
                        >
                    </div>
                </section>

                <p v-if="status" class="kap__notice" role="status">
                    <CheckCircle2 :size="17" aria-hidden="true" />{{ status }}
                </p>

                <section class="kap__metrics" aria-label="Operations overview">
                    <article
                        v-for="(metric, key) in overview"
                        :key="key"
                        class="kap__metric"
                        :class="{ 'is-unavailable': !metric.available }"
                    >
                        <div class="kap__metric-top">
                            <span>{{ key }}</span
                            ><span
                                class="kap__metric-dot"
                                :class="{ 'is-muted': !metric.available }"
                                aria-hidden="true"
                            />
                        </div>
                        <template v-if="metric.available"
                            ><strong>{{ metric.primary }}</strong>
                            <div class="kap__metric-label">
                                {{ metric.primary_label }}
                            </div>
                            <div class="kap__metric-secondary">
                                <b>{{ metric.secondary }}</b>
                                {{ metric.secondary_label }}
                            </div></template
                        >
                        <template v-else
                            ><strong>—</strong>
                            <div class="kap__metric-label">
                                {{ metric.primary_label }}
                            </div>
                            <div class="kap__metric-secondary">
                                {{ metric.reason }}
                            </div></template
                        >
                    </article>
                </section>

                <div class="kap__grid">
                    <section
                        class="kap__panel kap__panel--attention"
                        aria-labelledby="attention-heading"
                    >
                        <div class="kap__panel-head">
                            <div>
                                <p class="kap__kicker">Live queue</p>
                                <h2 id="attention-heading">
                                    Attention required
                                </h2>
                            </div>
                            <span>{{ attention.length }} open</span>
                        </div>
                        <div
                            v-if="attention.length"
                            class="kap__attention-list"
                        >
                            <Link
                                v-for="item in attention"
                                :key="item.href"
                                :href="item.href"
                                class="kap__attention-item"
                                ><span class="kap__attention-icon"
                                    ><ClipboardCheck
                                        :size="18"
                                        aria-hidden="true" /></span
                                ><span
                                    ><strong>{{ item.label }}</strong
                                    ><small>{{ item.detail }}</small></span
                                ><ArrowUpRight :size="17" aria-hidden="true"
                            /></Link>
                        </div>
                        <div v-else class="kap__empty">
                            <CheckCircle2 :size="21" aria-hidden="true" />
                            <div>
                                <strong
                                    >No supported actions are waiting</strong
                                >
                                <p>
                                    New approvals and publishing tasks will
                                    appear here when authorized records require
                                    attention.
                                </p>
                            </div>
                        </div>
                    </section>

                    <aside
                        class="kap__panel kap__panel--scope"
                        aria-labelledby="scope-heading"
                    >
                        <p class="kap__kicker">Permission scope</p>
                        <h2 id="scope-heading">Your responsibilities</h2>
                        <ul v-if="responsibilities.length">
                            <li v-for="item in responsibilities" :key="item">
                                <CheckCircle2 :size="15" aria-hidden="true" />{{
                                    item
                                }}
                            </li>
                        </ul>
                        <p v-else class="kap__muted">
                            No operational capabilities have been assigned yet.
                        </p>
                    </aside>
                </div>

                <section
                    class="kap__panel kap__panel--modules"
                    aria-labelledby="modules-heading"
                >
                    <div class="kap__panel-head">
                        <div>
                            <p class="kap__kicker">Authorized systems</p>
                            <h2 id="modules-heading">
                                Open a management workspace
                            </h2>
                        </div>
                        <span>{{ availableModules.length }} available</span>
                    </div>
                    <div
                        v-if="availableModules.length"
                        class="kap__module-grid"
                    >
                        <Link
                            v-for="module in availableModules"
                            :key="module.key"
                            :href="module.href"
                            class="kap__module"
                            ><span class="kap__module-index">{{
                                String(
                                    availableModules.indexOf(module) + 1,
                                ).padStart(2, '0')
                            }}</span
                            ><span
                                ><strong>{{ module.label }}</strong
                                ><small>{{ module.description }}</small></span
                            ><ArrowUpRight :size="18" aria-hidden="true"
                        /></Link>
                    </div>
                    <div v-else class="kap__empty">
                        <ShieldCheck :size="21" aria-hidden="true" />
                        <div>
                            <strong>No operational module is assigned</strong>
                            <p>
                                Portal access is active, but an administrator
                                must be provisioned with the specific
                                capabilities required for each management
                                system.
                            </p>
                        </div>
                    </div>
                </section>

                <section
                    class="kap__panel kap__panel--deferred"
                    aria-labelledby="deferred-heading"
                >
                    <div class="kap__panel-head">
                        <div>
                            <p class="kap__kicker">Product boundary</p>
                            <h2 id="deferred-heading">Not yet available</h2>
                        </div>
                        <span>Future approvals</span>
                    </div>
                    <div class="kap__deferred-grid">
                        <div
                            v-for="module in unavailable_modules"
                            :key="module.key"
                        >
                            <span class="kap__deferred-mark">—</span
                            ><strong>{{ module.label }}</strong>
                            <p>{{ module.reason }}</p>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</template>
