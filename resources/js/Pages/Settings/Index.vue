<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    groups: Object,
});

const GROUP_META = {
    app: { label: 'Application', icon: 'mdi-application-outline', desc: 'Name, tagline, and public-facing information.' },
    company: { label: 'Company', icon: 'mdi-office-building-outline', desc: 'Contact details and company identity.' },
    system: { label: 'System', icon: 'mdi-server-outline', desc: 'Operational flags and system defaults.' },
};

const groupOrder = ['app', 'company', 'system'];

const orderedGroups = computed(() =>
    groupOrder
        .filter((g) => props.groups[g])
        .map((g) => ({ key: g, ...GROUP_META[g], items: props.groups[g] }))
);

// Flatten all items into one form payload
const flatItems = computed(() =>
    orderedGroups.value.flatMap((g) => g.items)
);

const form = useForm({
    configs: flatItems.value.map((item) => ({
        key: item.key,
        value: item.value ?? '',
    })),
});

function valueFor(key) {
    const entry = form.configs.find((c) => c.key === key);
    return entry?.value ?? '';
}

function setValueFor(key, val) {
    const entry = form.configs.find((c) => c.key === key);
    if (entry) entry.value = val;
}

function boolFor(key) {
    return valueFor(key) === '1' || valueFor(key) === 'true';
}

function setBoolFor(key, val) {
    setValueFor(key, val ? '1' : '0');
}

const saving = ref(false);

function save() {
    form.put(route('settings.update'), {
        onStart: () => (saving.value = true),
        onFinish: () => (saving.value = false),
    });
}
</script>

<template>
    <Head title="Global Configuration" />

    <AuthenticatedLayout>
        <template #title>Global Configuration</template>
        <template #subtitle>Manage application and company settings</template>

        <form @submit.prevent="save">
            <div class="cfg-layout">
                <!-- Main config panels -->
                <div class="cfg-panels">
                    <div
                        v-for="group in orderedGroups"
                        :key="group.key"
                        class="cfg-panel"
                    >
                        <div class="cfg-panel__head">
                            <div class="d-flex align-center gap-3">
                                <div class="cfg-panel__icon-wrap">
                                    <v-icon size="18">{{ group.icon }}</v-icon>
                                </div>
                                <div class="pl-3">
                                    <div class="cfg-panel__title">{{ group.label }}</div>
                                    <div class="cfg-panel__desc">{{ group.desc }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="cfg-panel__body">
                            <div
                                v-for="item in group.items"
                                :key="item.key"
                                class="cfg-field"
                            >
                                <label class="cfg-field__label">
                                    {{ item.label }}
                                    <span v-if="item.is_public" class="cfg-field__public">Public</span>
                                </label>
                                <span class="cfg-field__key">{{ item.key }}</span>

                                <!-- Boolean toggle -->
                                <div v-if="item.type === 'boolean'" class="cfg-field__toggle">
                                    <v-switch
                                        :model-value="boolFor(item.key)"
                                        color="primary"
                                        density="compact"
                                        hide-details
                                        @update:model-value="(v) => setBoolFor(item.key, v)"
                                    />
                                    <span class="cfg-field__bool-label">
                                        {{ boolFor(item.key) ? 'Enabled' : 'Disabled' }}
                                    </span>
                                </div>

                                <!-- Textarea for long text -->
                                <v-textarea
                                    v-else-if="item.type === 'text'"
                                    :model-value="valueFor(item.key)"
                                    variant="outlined"
                                    density="compact"
                                    rows="3"
                                    auto-grow
                                    hide-details="auto"
                                    class="cfg-field__input"
                                    :error-messages="form.errors[`configs.${flatItems.findIndex(f => f.key === item.key)}.value`]"
                                    @update:model-value="(v) => setValueFor(item.key, v)"
                                />

                                <!-- Text / URL / Email / string -->
                                <v-text-field
                                    v-else
                                    :model-value="valueFor(item.key)"
                                    :type="item.type === 'email' ? 'email' : item.type === 'url' ? 'url' : 'text'"
                                    variant="outlined"
                                    density="compact"
                                    hide-details="auto"
                                    class="cfg-field__input"
                                    :error-messages="form.errors[`configs.${flatItems.findIndex(f => f.key === item.key)}.value`]"
                                    @update:model-value="(v) => setValueFor(item.key, v)"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sticky sidebar action -->
                <div class="cfg-sidebar">
                    <div class="cfg-action-card">
                        <div class="cfg-action-card__title">Save Changes</div>
                        <div class="cfg-action-card__desc">
                            Changes apply immediately. Public fields may be visible to non-authenticated users.
                        </div>
                        <v-btn
                            type="submit"
                            color="primary"
                            variant="flat"
                            block
                            :loading="saving"
                            :disabled="form.processing"
                            class="cfg-save-btn mt-4"
                        >
                            Save Configuration
                        </v-btn>
                        <v-btn
                            variant="text"
                            block
                            class="mt-2"
                            :disabled="form.processing || saving"
                            @click="form.reset()"
                        >
                            Reset
                        </v-btn>
                    </div>

                    <div class="cfg-info-card mt-3">
                        <div class="cfg-info-card__head">
                            <v-icon size="15" class="mr-1">mdi-information-outline</v-icon>
                            Field Types
                        </div>
                        <ul class="cfg-info-card__list">
                            <li><code>string</code> — single-line text</li>
                            <li><code>text</code> — multi-line paragraph</li>
                            <li><code>url</code> — full URL with scheme</li>
                            <li><code>email</code> — email address</li>
                            <li><code>boolean</code> — on / off toggle</li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </AuthenticatedLayout>
</template>

<style scoped>
/* ── Layout ── */
.cfg-layout {
    display: grid;
    grid-template-columns: 1fr 260px;
    gap: 1.25rem;
    align-items: start;
}

.cfg-panels {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

/* ── Panel ── */
.cfg-panel {
    border: 1px solid rgba(var(--v-theme-on-surface), 0.08);
    border-radius: 4px;
    background: rgb(var(--v-theme-surface));
    overflow: hidden;
}

.cfg-panel__head {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid rgba(var(--v-theme-on-surface), 0.07);
    background: rgba(var(--v-theme-on-surface), 0.015);
}

.cfg-panel__icon-wrap {
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(var(--v-theme-on-surface), 0.1);
    border-radius: 4px;
    color: rgb(var(--v-theme-primary));
}

.cfg-panel__title {
    font-size: 0.875rem;
    font-weight: 700;
    line-height: 1.2;
}

.cfg-panel__desc {
    margin-top: 0.15rem;
    font-size: 0.75rem;
    opacity: 0.55;
    line-height: 1.4;
}

.cfg-panel__body {
    padding: 0;
}

/* ── Field row ── */
.cfg-field {
    display: grid;
    grid-template-columns: 220px 1fr;
    grid-template-rows: auto auto;
    column-gap: 1.5rem;
    row-gap: 0;
    align-items: center;
    padding: 0.9rem 1.25rem;
    border-bottom: 1px solid rgba(var(--v-theme-on-surface), 0.05);
}

.cfg-field:last-child {
    border-bottom: none;
}

.cfg-field__label {
    grid-column: 1;
    grid-row: 1;
    font-size: 0.8125rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.cfg-field__public {
    display: inline-flex;
    padding: 1px 6px;
    border-radius: 3px;
    font-size: 0.625rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    background: rgba(var(--v-theme-primary), 0.1);
    color: rgb(var(--v-theme-primary));
}

.cfg-field__key {
    grid-column: 1;
    grid-row: 2;
    font-size: 0.6875rem;
    font-family: 'Courier New', monospace;
    opacity: 0.45;
    margin-top: 0.2rem;
}

.cfg-field__input {
    grid-column: 2;
    grid-row: 1 / 3;
}

.cfg-field__toggle {
    grid-column: 2;
    grid-row: 1 / 3;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.cfg-field__bool-label {
    font-size: 0.8125rem;
    font-weight: 500;
    opacity: 0.7;
}

/* ── Sidebar ── */
.cfg-sidebar {
    position: sticky;
    top: 80px;
}

.cfg-action-card {
    padding: 1.25rem;
    border: 1px solid rgba(var(--v-theme-on-surface), 0.08);
    border-radius: 4px;
    background: rgb(var(--v-theme-surface));
}

.cfg-action-card__title {
    font-size: 0.875rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.cfg-action-card__desc {
    font-size: 0.75rem;
    opacity: 0.58;
    line-height: 1.55;
}

.cfg-save-btn {
    border-radius: 3px !important;
    letter-spacing: 0.02em;
    font-weight: 600;
}

.cfg-info-card {
    padding: 1rem 1.25rem;
    border: 1px solid rgba(var(--v-theme-on-surface), 0.07);
    border-radius: 4px;
    background: rgba(var(--v-theme-on-surface), 0.018);
}

.cfg-info-card__head {
    display: flex;
    align-items: center;
    font-size: 0.75rem;
    font-weight: 700;
    opacity: 0.6;
    margin-bottom: 0.65rem;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.cfg-info-card__list {
    padding-left: 1rem;
    margin: 0;
    list-style: disc;
}

.cfg-info-card__list li {
    font-size: 0.75rem;
    opacity: 0.65;
    line-height: 1.7;
}

.cfg-info-card__list code {
    font-family: 'Courier New', monospace;
    font-weight: 700;
    opacity: 1;
}

/* ── Responsive ── */
@media (max-width: 960px) {
    .cfg-layout {
        grid-template-columns: 1fr;
    }

    .cfg-sidebar {
        position: static;
        order: -1;
    }

    .cfg-action-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .cfg-action-card__desc {
        flex: 1 1 200px;
        margin-bottom: 0;
    }
}

@media (max-width: 640px) {
    .cfg-field {
        grid-template-columns: 1fr;
        grid-template-rows: auto auto auto;
        gap: 0.4rem;
    }

    .cfg-field__input,
    .cfg-field__toggle {
        grid-column: 1;
        grid-row: 3;
    }
}
</style>
