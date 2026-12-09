<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

type Category = { id: number; name: string };
type Media = {
    id: number;
    role: 'featured' | 'gallery';
    url: string;
    alt_text: string;
    original_name: string;
};
type Entry = {
    id: number;
    title: string;
    slug: string;
    content_type: 'school_life' | 'news' | 'event';
    event_starts_at: string | null;
    event_ends_at: string | null;
    event_location: string | null;
    excerpt: string | null;
    body: string;
    status: 'draft' | 'published' | 'archived';
    category_id: number | null;
    published_at: string | null;
    updated_at: string | null;
    media: Media[];
};
type AuditEvent = {
    action: string;
    from_status: string | null;
    to_status: string | null;
    actor: string | null;
    created_at: string | null;
};

const props = defineProps<{
    entry: Entry | null;
    content_type: 'school_life' | 'news' | 'event';
    categories: Category[];
    events: AuditEvent[];
    status: string | null;
}>();
const currentType = computed(
    () => props.entry?.content_type ?? props.content_type,
);
const typeLabel = computed(() =>
    currentType.value === 'event'
        ? 'Event'
        : currentType.value === 'news'
          ? 'News'
          : 'School Life',
);
const publicPath = computed(() =>
    currentType.value === 'event'
        ? '/events'
        : currentType.value === 'news'
          ? '/news'
          : '/school-life',
);
const isEditing = computed(() => props.entry !== null);
const locked = computed(() => props.entry?.status === 'archived');
const form = useForm({
    content_type: props.entry?.content_type ?? props.content_type,
    event_starts_at: props.entry?.event_starts_at ?? '',
    event_ends_at: props.entry?.event_ends_at ?? '',
    event_location: props.entry?.event_location ?? '',
    title: props.entry?.title ?? '',
    excerpt: props.entry?.excerpt ?? '',
    body: props.entry?.body ?? '',
    category_id: props.entry?.category_id ?? (null as number | null),
});
const categoryForm = useForm({ name: '', content_type: currentType.value });
const mediaForm = useForm<{
    role: 'featured' | 'gallery';
    alt_text: string;
    media: File | null;
}>({ role: 'featured', alt_text: '', media: null });

function submit(): void {
    if (props.entry) {
        form.put(`/staff/website/entries/${props.entry.id}`, {
            preserveScroll: true,
        });
    } else {
        form.post('/staff/website/entries');
    }
}
function createCategory(): void {
    categoryForm.post('/staff/website/categories', {
        preserveScroll: true,
        onSuccess: () => categoryForm.reset(),
    });
}
function selectMedia(event: Event): void {
    mediaForm.media = (event.target as HTMLInputElement).files?.[0] ?? null;
}
function uploadMedia(): void {
    if (!props.entry) return;
    mediaForm.post(`/staff/website/entries/${props.entry.id}/media`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => mediaForm.reset('alt_text', 'media'),
    });
}
function transition(action: 'publish' | 'unpublish' | 'archive'): void {
    if (!props.entry) return;
    if (
        action === 'archive' &&
        !window.confirm(
            'Archive this entry? It will be removed from the public website and cannot be edited.',
        )
    )
        return;
    router.post(
        `/staff/website/entries/${props.entry.id}/${action}`,
        {},
        { preserveScroll: action !== 'archive' },
    );
}
function removeMedia(media: Media): void {
    if (!props.entry || !window.confirm(`Remove ${media.original_name}?`))
        return;
    router.delete(
        `/staff/website/entries/${props.entry.id}/media/${media.id}`,
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head
        :title="entry ? `Edit ${entry.title}` : `Create ${typeLabel} draft`"
    />
    <div class="kwe-shell">
        <header class="kwe-heading">
            <div>
                <Link href="/staff/website" class="kwe-back"
                    ><span aria-hidden="true">←</span> Website management</Link
                >
                <p>
                    {{ typeLabel }} publisher /
                    {{ entry?.status ?? 'new draft' }}
                </p>
                <h1>
                    {{ entry ? 'Edit the story' : 'Create a verified story' }}
                </h1>
                <code v-if="entry"
                    >Permanent URL: {{ publicPath }}/{{ entry.slug }}</code
                >
            </div>
            <div v-if="entry" class="kwe-actions">
                <Link :href="`/staff/website/entries/${entry.id}/preview`"
                    >Preview</Link
                >
                <button
                    v-if="entry.status === 'draft'"
                    type="button"
                    @click="transition('publish')"
                >
                    Publish
                </button>
                <button
                    v-if="entry.status === 'published'"
                    type="button"
                    @click="transition('unpublish')"
                >
                    Unpublish
                </button>
                <button
                    v-if="entry.status !== 'archived'"
                    type="button"
                    class="danger"
                    @click="transition('archive')"
                >
                    Archive
                </button>
            </div>
        </header>

        <p v-if="status" class="kwe-notice" role="status">{{ status }}</p>
        <p v-if="locked" class="kwe-warning" role="status">
            This entry is archived and read-only. Its audit history and
            permanent slug are preserved.
        </p>

        <div class="kwe-grid">
            <main>
                <nav
                    v-if="!entry"
                    class="kwe-side"
                    aria-label="Choose editorial content type"
                    style="
                        display: flex;
                        flex-wrap: wrap;
                        gap: 1rem;
                        margin-bottom: 1.25rem;
                    "
                >
                    <Link href="/staff/website/create?type=school_life"
                        >School Life</Link
                    >
                    <Link href="/staff/website/create?type=news">News</Link>
                    <Link href="/staff/website/create?type=event">Event</Link>
                </nav>
                <form class="kwe-panel" @submit.prevent="submit">
                    <div class="kwe-panel__head">
                        <span>01</span>
                        <h2>Editorial content</h2>
                    </div>
                    <div class="kwe-field">
                        <label for="title">Title</label>
                        <input
                            id="title"
                            v-model.trim="form.title"
                            :disabled="locked"
                            required
                            maxlength="180"
                            autocomplete="off"
                        />
                        <InputError :message="form.errors.title" />
                    </div>
                    <div class="kwe-field">
                        <label for="category">Category</label>
                        <select
                            id="category"
                            v-model="form.category_id"
                            :disabled="locked"
                        >
                            <option :value="null">Uncategorized</option>
                            <option
                                v-for="category in categories"
                                :key="category.id"
                                :value="category.id"
                            >
                                {{ category.name }}
                            </option>
                        </select>
                        <InputError :message="form.errors.category_id" />
                    </div>
                    <div class="kwe-field">
                        <label for="excerpt">Short introduction</label>
                        <textarea
                            id="excerpt"
                            v-model.trim="form.excerpt"
                            :disabled="locked"
                            rows="3"
                            maxlength="500"
                            aria-describedby="excerpt-help"
                        ></textarea>
                        <small id="excerpt-help"
                            >Optional. Used on the public listing page.</small
                        >
                        <InputError :message="form.errors.excerpt" />
                    </div>
                    <div class="kwe-field">
                        <label for="body">Story</label>
                        <textarea
                            id="body"
                            v-model.trim="form.body"
                            :disabled="locked"
                            rows="18"
                            required
                            maxlength="50000"
                            aria-describedby="body-help"
                        ></textarea>
                        <small id="body-help"
                            >Plain text only. Paragraph breaks are preserved and
                            scripts or HTML are never executed.</small
                        >
                        <InputError :message="form.errors.body" />
                    </div>
                    <div
                        v-if="currentType === 'event'"
                        class="kwe-field"
                        role="group"
                        aria-label="Event schedule"
                    >
                        <label for="event-start"
                            >Event begins (Africa/Lagos)</label
                        >
                        <input
                            id="event-start"
                            v-model="form.event_starts_at"
                            type="datetime-local"
                            :disabled="locked"
                            required
                        />
                        <InputError :message="form.errors.event_starts_at" />
                        <label for="event-end"
                            >Event ends (optional, Africa/Lagos)</label
                        >
                        <input
                            id="event-end"
                            v-model="form.event_ends_at"
                            type="datetime-local"
                            :disabled="locked"
                        />
                        <InputError :message="form.errors.event_ends_at" />
                        <label for="event-location"
                            >Venue or location (optional)</label
                        >
                        <input
                            id="event-location"
                            v-model.trim="form.event_location"
                            maxlength="160"
                            :disabled="locked"
                        />
                        <InputError :message="form.errors.event_location" />
                    </div>
                    <InputError :message="form.errors.content_type" />
                    <button
                        v-if="!locked"
                        class="kwe-primary"
                        type="submit"
                        :disabled="form.processing"
                    >
                        {{
                            form.processing
                                ? 'Saving…'
                                : entry
                                  ? 'Save changes'
                                  : 'Create draft'
                        }}
                    </button>
                </form>

                <section
                    v-if="entry && !locked"
                    class="kwe-panel"
                    aria-labelledby="media-title"
                >
                    <div class="kwe-panel__head">
                        <span>02</span>
                        <h2 id="media-title">Approved media</h2>
                    </div>
                    <form
                        class="kwe-media-form"
                        enctype="multipart/form-data"
                        @submit.prevent="uploadMedia"
                    >
                        <div class="kwe-field">
                            <label for="media-role">Placement</label>
                            <select id="media-role" v-model="mediaForm.role">
                                <option value="featured">Featured image</option>
                                <option value="gallery">Gallery image</option>
                            </select>
                        </div>
                        <div class="kwe-field">
                            <label for="media-file">Image file</label>
                            <input
                                id="media-file"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                required
                                @change="selectMedia"
                            />
                            <small
                                >JPG, PNG or WebP; maximum 5 MB and 6000 × 6000
                                pixels.</small
                            >
                            <InputError :message="mediaForm.errors.media" />
                        </div>
                        <div class="kwe-field">
                            <label for="alt-text">Alternative text</label>
                            <input
                                id="alt-text"
                                v-model.trim="mediaForm.alt_text"
                                required
                                maxlength="180"
                                aria-describedby="alt-help"
                            />
                            <small id="alt-help"
                                >Describe what the image shows for people who
                                cannot see it.</small
                            >
                            <InputError :message="mediaForm.errors.alt_text" />
                        </div>
                        <button
                            class="kwe-secondary"
                            type="submit"
                            :disabled="mediaForm.processing"
                        >
                            {{
                                mediaForm.processing
                                    ? 'Uploading…'
                                    : 'Upload media'
                            }}
                        </button>
                    </form>
                    <div v-if="entry.media.length" class="kwe-media-list">
                        <figure v-for="media in entry.media" :key="media.id">
                            <img
                                :src="media.url"
                                :alt="media.alt_text"
                                width="320"
                                height="220"
                            />
                            <figcaption>
                                <strong>{{ media.role }}</strong
                                ><span>{{ media.original_name }}</span
                                ><button
                                    type="button"
                                    @click="removeMedia(media)"
                                >
                                    Remove
                                </button>
                            </figcaption>
                        </figure>
                    </div>
                </section>
            </main>

            <aside>
                <form
                    v-if="!locked"
                    class="kwe-side"
                    @submit.prevent="createCategory"
                >
                    <h2>Add a category</h2>
                    <label for="new-category">Category name</label>
                    <input
                        id="new-category"
                        v-model.trim="categoryForm.name"
                        required
                        maxlength="80"
                    />
                    <InputError :message="categoryForm.errors.name" />
                    <button type="submit" :disabled="categoryForm.processing">
                        Add category
                    </button>
                </form>
                <section
                    v-if="entry"
                    class="kwe-side"
                    aria-labelledby="audit-title"
                >
                    <h2 id="audit-title">Audit trail</h2>
                    <ol v-if="events.length" class="kwe-audit">
                        <li
                            v-for="(event, index) in events"
                            :key="`${event.created_at}-${index}`"
                        >
                            <strong>{{
                                event.action.replaceAll('_', ' ')
                            }}</strong>
                            <span>{{
                                event.actor ?? 'Former authorized user'
                            }}</span>
                            <time
                                v-if="event.created_at"
                                :datetime="event.created_at"
                                >{{
                                    new Date(event.created_at).toLocaleString()
                                }}</time
                            >
                        </li>
                    </ol>
                </section>
            </aside>
        </div>
    </div>
</template>

<style scoped>
.kwe-shell {
    max-width: 84rem;
    margin: 0 auto;
    padding: clamp(1.25rem, 4vw, 3rem);
    color: #0b1430;
}
.kwe-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 2rem;
    padding: 1rem 0 2rem;
    border-bottom: 1px solid #ccd3df;
}
.kwe-back {
    display: inline-flex;
    gap: 0.5rem;
    margin-bottom: 2rem;
    color: #123fbd;
    font-weight: 800;
    text-decoration: none;
}
.kwe-heading p {
    margin: 0 0 0.6rem;
    color: #123fbd;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}
.kwe-heading h1 {
    margin: 0;
    font-family: Lora, Georgia, serif;
    font-size: clamp(2.2rem, 5vw, 4.25rem);
    line-height: 1;
}
.kwe-heading code {
    display: block;
    max-width: 42rem;
    margin-top: 1rem;
    color: #5e6877;
    overflow-wrap: anywhere;
}
.kwe-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: end;
    gap: 0.5rem;
}
.kwe-actions :is(a, button),
.kwe-secondary,
.kwe-side button {
    min-height: 2.75rem;
    padding: 0.65rem 1rem;
    border: 1px solid #123fbd;
    background: #fff;
    color: #123fbd;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
}
.kwe-actions button:not(.danger) {
    background: #123fbd;
    color: #fff;
}
.kwe-actions .danger {
    border-color: #a63535;
    color: #8d2c2c;
}
.kwe-notice,
.kwe-warning {
    margin: 1.5rem 0 0;
    padding: 1rem 1.25rem;
    border-left: 4px solid #123fbd;
    background: #eaf0ff;
}
.kwe-warning {
    border-color: #d9a441;
    background: #fff5d9;
}
.kwe-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(16rem, 21rem);
    align-items: start;
    gap: clamp(1.5rem, 4vw, 4rem);
    padding-top: 2rem;
}
.kwe-panel,
.kwe-side {
    margin: 0 0 2rem;
    padding: clamp(1.25rem, 3vw, 2.25rem);
    border: 1px solid #ccd3df;
    background: rgba(255, 255, 255, 0.72);
    backdrop-filter: blur(14px);
}
.kwe-panel__head {
    display: flex;
    align-items: baseline;
    gap: 1rem;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #ccd3df;
}
.kwe-panel__head span {
    color: #d9a441;
    font-weight: 900;
}
.kwe-panel h2,
.kwe-side h2 {
    margin: 0;
    font-family: Lora, Georgia, serif;
    font-size: 1.5rem;
}
.kwe-field {
    margin-bottom: 1.35rem;
}
.kwe-field label,
.kwe-side label {
    display: block;
    margin-bottom: 0.5rem;
    font-size: 0.78rem;
    font-weight: 800;
}
.kwe-field :is(input, textarea, select),
.kwe-side input {
    width: 100%;
    min-height: 2.85rem;
    padding: 0.75rem;
    border: 1px solid #aeb8c8;
    border-radius: 0;
    background: #fff;
    color: #0b1430;
    font: inherit;
}
.kwe-field textarea {
    line-height: 1.6;
    resize: vertical;
}
.kwe-field :is(input, textarea, select):disabled {
    background: #eef1f5;
    color: #5e6877;
    cursor: not-allowed;
}
.kwe-field small {
    display: block;
    margin-top: 0.4rem;
    color: #5e6877;
    line-height: 1.5;
}
.kwe-primary {
    min-height: 3rem;
    padding: 0.75rem 1.2rem;
    border: 0;
    background: #123fbd;
    color: #fff;
    font-weight: 800;
    cursor: pointer;
}
.kwe-primary:disabled,
.kwe-secondary:disabled,
.kwe-side button:disabled {
    opacity: 0.55;
    cursor: wait;
}
.kwe-media-form {
    display: grid;
    grid-template-columns: 0.5fr 1fr 1fr auto;
    align-items: end;
    gap: 1rem;
}
.kwe-media-form .kwe-field {
    margin: 0;
}
.kwe-media-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
    margin-top: 2rem;
}
.kwe-media-list figure {
    margin: 0;
    border: 1px solid #ccd3df;
}
.kwe-media-list img {
    width: 100%;
    aspect-ratio: 3 / 2;
    object-fit: cover;
}
.kwe-media-list figcaption {
    display: grid;
    gap: 0.35rem;
    padding: 0.85rem;
    overflow-wrap: anywhere;
}
.kwe-media-list figcaption strong {
    color: #123fbd;
    font-size: 0.7rem;
    text-transform: uppercase;
}
.kwe-media-list figcaption button {
    justify-self: start;
    padding: 0.35rem 0;
    border: 0;
    background: transparent;
    color: #8d2c2c;
    font-weight: 800;
    cursor: pointer;
}
.kwe-side h2 {
    margin-bottom: 1rem;
}
.kwe-side button {
    margin-top: 1rem;
}
.kwe-audit {
    margin: 0;
    padding: 0;
    list-style: none;
}
.kwe-audit li {
    display: grid;
    gap: 0.25rem;
    padding: 0.85rem 0;
    border-top: 1px solid #d7dde6;
}
.kwe-audit strong {
    font-size: 0.75rem;
    text-transform: capitalize;
}
.kwe-audit span,
.kwe-audit time {
    color: #5e6877;
    font-size: 0.75rem;
}
.kwe-shell :is(a, button, input, textarea, select):focus-visible {
    outline: 3px solid #d9a441;
    outline-offset: 3px;
}
@supports not (backdrop-filter: blur(1px)) {
    .kwe-panel,
    .kwe-side {
        background: #fff;
    }
}
@media (max-width: 980px) {
    .kwe-grid {
        grid-template-columns: 1fr;
    }
    .kwe-media-form {
        grid-template-columns: 1fr 1fr;
        align-items: start;
    }
}
@media (max-width: 650px) {
    .kwe-heading {
        align-items: stretch;
        flex-direction: column;
    }
    .kwe-actions {
        justify-content: start;
    }
    .kwe-actions :is(a, button) {
        flex: 1;
    }
    .kwe-media-form,
    .kwe-media-list {
        grid-template-columns: 1fr;
    }
}
</style>
