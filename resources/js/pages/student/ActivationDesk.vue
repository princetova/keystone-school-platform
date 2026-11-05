<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, nextTick, ref } from 'vue';
import '../../../css/keystone-student-activation.css';

defineOptions({ layout: [] });

type RecentRecord = {
    registration_number: string;
    name: string;
    email: string;
    state: 'invited' | 'activated';
    created_at: string | null;
};

const props = defineProps<{
    status: string | null;
    activationTtlMinutes: number;
    recentRecords: RecentRecord[];
}>();

const errorSummary = ref<HTMLElement | null>(null);
const form = useForm({
    first_name: '',
    last_name: '',
    admission_section: 'junior',
    admission_year: new Date().getFullYear(),
    parent_registered_phone: '',
    student_email: '',
});

const errors = computed(() =>
    Object.entries(form.errors).map(([field, message]) => ({
        field,
        message: String(message),
    })),
);
const expiryCopy = computed(() => {
    if (props.activationTtlMinutes % 1440 === 0)
        return `${props.activationTtlMinutes / 1440} day`;
    if (props.activationTtlMinutes % 60 === 0)
        return `${props.activationTtlMinutes / 60} hours`;
    return `${props.activationTtlMinutes} minutes`;
});

function issue() {
    if (form.processing) return;
    form.post('/staff/student-activations', {
        preserveScroll: true,
        onError: () => void nextTick(() => errorSummary.value?.focus()),
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <Head title="Student activation desk | Keystone British Schools" />
    <main class="ksd">
        <header class="ksd__header">
            <Link
                href="/"
                class="ksd__brand"
                aria-label="Keystone British Schools homepage"
            >
                <img
                    src="/media/branding/keystone-crest.png"
                    width="44"
                    height="47"
                    alt=""
                />
                <span
                    ><strong>KEYSTONE</strong
                    ><small>STUDENT ACTIVATION DESK</small></span
                >
            </Link>
            <Link href="/logout" method="post" as="button" class="ksd__logout"
                >Sign out</Link
            >
        </header>

        <div class="ksd__layout">
            <section class="ksd__intro" aria-labelledby="ksd-title">
                <p class="ksd__eyebrow">AUTHORIZED SCHOOL ACCESS / 03A</p>
                <h1 id="ksd-title">
                    Issue one secure<br /><em>student invitation.</em>
                </h1>
                <p>
                    Verify the student's identity before issuing a permanent
                    registration number and private one-time activation link.
                </p>
                <div class="ksd__rules">
                    <h2>Security boundary</h2>
                    <ul>
                        <li>
                            Only specifically authorized, verified accounts can
                            issue invitations.
                        </li>
                        <li>
                            Registration numbers identify records—they are not
                            passwords or activation credentials.
                        </li>
                        <li>
                            A new invitation revokes any earlier unused
                            invitation for the same record.
                        </li>
                        <li>
                            Every issue, blocked attempt and successful
                            activation is recorded.
                        </li>
                    </ul>
                </div>
            </section>

            <section class="ksd__glass" aria-labelledby="ksd-form-title">
                <div class="ksd__meta">
                    <span>STUDENT RECORD</span
                    ><span>LINK EXPIRES IN {{ expiryCopy }}</span>
                </div>
                <h2 id="ksd-form-title">Verify and issue.</h2>
                <p class="ksd__copy">
                    Enter only details already confirmed by the school. The
                    registration number is generated safely and never changes
                    automatically when the student advances.
                </p>

                <p v-if="status" class="ksd__success" role="status">
                    {{ status }}
                </p>
                <form novalidate @submit.prevent="issue">
                    <div
                        v-if="errors.length"
                        ref="errorSummary"
                        class="ksd__errors"
                        role="alert"
                        tabindex="-1"
                        aria-labelledby="ksd-error-title"
                    >
                        <h3 id="ksd-error-title">
                            The invitation was not issued.
                        </h3>
                        <ul>
                            <li v-for="error in errors" :key="error.field">
                                <a :href="`#ksd-${error.field}`">{{
                                    error.message
                                }}</a>
                            </li>
                        </ul>
                    </div>

                    <div class="ksd__field-grid">
                        <div>
                            <label for="ksd-first_name">First name</label>
                            <input
                                id="ksd-first_name"
                                v-model="form.first_name"
                                name="first_name"
                                autocomplete="off"
                                maxlength="60"
                                required
                                :aria-invalid="Boolean(form.errors.first_name)"
                                :aria-describedby="
                                    form.errors.first_name
                                        ? 'ksd-first-name-error'
                                        : undefined
                                "
                            />
                            <p
                                v-if="form.errors.first_name"
                                id="ksd-first-name-error"
                                class="ksd__field-error"
                                role="alert"
                            >
                                {{ form.errors.first_name }}
                            </p>
                        </div>
                        <div>
                            <label for="ksd-last_name">Last name</label>
                            <input
                                id="ksd-last_name"
                                v-model="form.last_name"
                                name="last_name"
                                autocomplete="off"
                                maxlength="60"
                                required
                                :aria-invalid="Boolean(form.errors.last_name)"
                                :aria-describedby="
                                    form.errors.last_name
                                        ? 'ksd-last-name-error'
                                        : undefined
                                "
                            />
                            <p
                                v-if="form.errors.last_name"
                                id="ksd-last-name-error"
                                class="ksd__field-error"
                                role="alert"
                            >
                                {{ form.errors.last_name }}
                            </p>
                        </div>
                        <div>
                            <label for="ksd-admission_section"
                                >Admission section</label
                            >
                            <select
                                id="ksd-admission_section"
                                v-model="form.admission_section"
                                name="admission_section"
                                required
                                :aria-invalid="
                                    Boolean(form.errors.admission_section)
                                "
                            >
                                <option value="junior">Junior school</option>
                                <option value="senior">Senior school</option>
                            </select>
                            <p
                                v-if="form.errors.admission_section"
                                class="ksd__field-error"
                                role="alert"
                            >
                                {{ form.errors.admission_section }}
                            </p>
                        </div>
                        <div>
                            <label for="ksd-admission_year"
                                >Admission year</label
                            >
                            <input
                                id="ksd-admission_year"
                                v-model="form.admission_year"
                                name="admission_year"
                                type="number"
                                min="2000"
                                max="2099"
                                inputmode="numeric"
                                required
                                :aria-invalid="
                                    Boolean(form.errors.admission_year)
                                "
                            />
                            <p
                                v-if="form.errors.admission_year"
                                class="ksd__field-error"
                                role="alert"
                            >
                                {{ form.errors.admission_year }}
                            </p>
                        </div>
                    </div>

                    <label for="ksd-parent_registered_phone"
                        >Parent's registered phone number</label
                    >
                    <input
                        id="ksd-parent_registered_phone"
                        v-model="form.parent_registered_phone"
                        name="parent_registered_phone"
                        type="tel"
                        inputmode="numeric"
                        autocomplete="off"
                        pattern="0[0-9]{10}"
                        minlength="11"
                        maxlength="11"
                        required
                        :aria-invalid="
                            Boolean(form.errors.parent_registered_phone)
                        "
                        :aria-describedby="
                            form.errors.parent_registered_phone
                                ? 'ksd-parent-phone-error'
                                : 'ksd-parent-phone-help'
                        "
                    />
                    <p id="ksd-parent-phone-help" class="ksd__help">
                        Exactly 11 digits in Nigerian local format.
                    </p>
                    <p
                        v-if="form.errors.parent_registered_phone"
                        id="ksd-parent-phone-error"
                        class="ksd__field-error"
                        role="alert"
                    >
                        {{ form.errors.parent_registered_phone }}
                    </p>

                    <label for="ksd-student_email">Student account email</label>
                    <input
                        id="ksd-student_email"
                        v-model="form.student_email"
                        name="student_email"
                        type="email"
                        autocomplete="off"
                        maxlength="254"
                        required
                        :aria-invalid="Boolean(form.errors.student_email)"
                    />
                    <p class="ksd__help">
                        The one-time activation link will be sent to this
                        address.
                    </p>
                    <p
                        v-if="form.errors.student_email"
                        class="ksd__field-error"
                        role="alert"
                    >
                        {{ form.errors.student_email }}
                    </p>

                    <button
                        type="submit"
                        class="ksd__submit"
                        :disabled="form.processing"
                    >
                        {{
                            form.processing
                                ? 'Issuing invitation…'
                                : 'Issue activation invitation'
                        }}
                        <span aria-hidden="true">↗</span>
                    </button>
                </form>
            </section>
        </div>

        <section class="ksd__recent" aria-labelledby="ksd-recent-title">
            <div>
                <p class="ksd__eyebrow">RECENTLY VERIFIED BY YOU</p>
                <h2 id="ksd-recent-title">Activation record</h2>
            </div>
            <p v-if="recentRecords.length === 0" class="ksd__empty">
                No student invitations have been issued by this account.
            </p>
            <div v-else class="ksd__table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Registration number</th>
                            <th scope="col">Student</th>
                            <th scope="col">Email</th>
                            <th scope="col">State</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="record in recentRecords"
                            :key="record.registration_number"
                        >
                            <td>{{ record.registration_number }}</td>
                            <td>{{ record.name }}</td>
                            <td>{{ record.email }}</td>
                            <td>
                                <span :data-state="record.state">{{
                                    record.state
                                }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        <footer class="ksd__footer">
            <span>KEYSTONE BRITISH SCHOOLS</span
            ><span>Restricted activation workspace</span>
        </footer>
    </main>
</template>
