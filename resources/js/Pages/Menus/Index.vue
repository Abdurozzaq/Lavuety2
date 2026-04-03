<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    menus: Array,
    permissions: Array,
});

const dialog = ref(false);
const editingId = ref(null);

const form = useForm({
    label: '',
    icon: 'mdi-circle-outline',
    route_name: '',
    permission_name: '',
    sort_order: 0,
    parent_id: null,
    is_active: true,
});

const parentChoices = computed(() => {
    const exclude = editingId.value;
    return props.menus
        .filter((m) => m.id !== exclude)
        .map((m) => ({ title: m.label, value: m.id }));
});

function openCreate() {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    form.is_active = true;
    form.sort_order = 0;
    form.icon = 'mdi-circle-outline';
    dialog.value = true;
}

function openEdit(row) {
    editingId.value = row.id;
    form.label = row.label;
    form.icon = row.icon;
    form.route_name = row.route_name || '';
    form.permission_name = row.permission_name;
    form.sort_order = row.sort_order;
    form.parent_id = row.parent_id;
    form.is_active = row.is_active;
    form.clearErrors();
    dialog.value = true;
}

function closeDialog() {
    dialog.value = false;
}

function submit() {
    if (editingId.value) {
        form.put(route('menus.update', editingId.value), {
            preserveScroll: true,
            onSuccess: closeDialog,
        });
    } else {
        form.post(route('menus.store'), {
            preserveScroll: true,
            onSuccess: closeDialog,
        });
    }
}

function destroy(id) {
    if (confirm('Remove this menu item?')) {
        router.delete(route('menus.destroy', id), { preserveScroll: true });
    }
}

</script>

<template>
    <Head title="Menu master" />

    <AuthenticatedLayout>
        <template #title>Menu master</template>
        <template #subtitle>Configure navigation items and permissions</template>

        <v-card class="rounded-lg overflow-hidden" border>
            <v-toolbar density="comfortable" color="surface" class="border-b px-6 py-5 px-sm-8">
                <div class="d-flex flex-column gap-1 flex-grow-1 min-w-0">
                    <span class="text-subtitle-1 font-weight-bold">Navigation items</span>
                    <span class="text-body-2 text-medium-emphasis">
                        Each row maps to a permission; users only see entries they can access.
                    </span>
                </div>
                <v-spacer />
                <v-btn color="primary" prepend-icon="mdi-plus" class="align-self-center ms-2" @click="openCreate">
                    Add menu
                </v-btn>
            </v-toolbar>

            <div v-if="!menus?.length" class="pa-12 text-center">
                <v-avatar color="primary" variant="tonal" size="64" rounded="lg" class="mb-4">
                    <v-icon size="32">mdi-menu-open</v-icon>
                </v-avatar>
                <div class="text-h6 font-weight-bold mb-2">No menu items yet</div>
                <p class="text-body-2 text-medium-emphasis mb-6 mx-auto" style="max-width: 360px">
                    Create your first entry to drive the sidebar. Link each item to a route and permission.
                </p>
                <v-btn color="primary" prepend-icon="mdi-plus" @click="openCreate">
                    Add menu
                </v-btn>
            </div>

            <v-table v-else class="menu-table" hover fixed-header height="520">
                <thead>
                    <tr>
                        <th class="text-start font-weight-semibold">Label</th>
                        <th class="text-start font-weight-semibold">Route</th>
                        <th class="text-start font-weight-semibold">Permission</th>
                        <th class="text-end font-weight-semibold">Order</th>
                        <th class="text-center font-weight-semibold">Active</th>
                        <th class="text-end font-weight-semibold" width="120">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="item in menus"
                        :key="item.id"
                    >
                        <td class="font-weight-medium">{{ item.label }}</td>
                        <td class="text-medium-emphasis">{{ item.route_name || '—' }}</td>
                        <td>
                            <code class="permission-code text-caption">{{ item.permission_name }}</code>
                        </td>
                        <td class="text-end">{{ item.sort_order }}</td>
                        <td class="text-center">
                            <v-chip size="small" :color="item.is_active ? 'success' : 'default'" variant="tonal">
                                {{ item.is_active ? 'Yes' : 'No' }}
                            </v-chip>
                        </td>
                        <td class="text-end text-no-wrap">
                            <v-btn icon size="small" variant="text" color="primary" @click="openEdit(item)">
                                <v-icon>mdi-pencil-outline</v-icon>
                            </v-btn>
                            <v-btn icon size="small" variant="text" color="error" @click="destroy(item.id)">
                                <v-icon>mdi-delete-outline</v-icon>
                            </v-btn>
                        </td>
                    </tr>
                </tbody>
            </v-table>
        </v-card>

        <v-dialog v-model="dialog" max-width="560" scrollable>
            <v-card rounded="lg" border>
                <v-card-title class="text-h6 font-weight-bold">
                    {{ editingId ? 'Edit menu' : 'New menu' }}
                </v-card-title>
                <v-card-text>
                    <v-text-field
                        v-model="form.label"
                        label="Label"
                        :error-messages="form.errors.label"
                    />
                    <v-text-field
                        v-model="form.icon"
                        label="MDI icon"
                        hint="e.g. mdi-view-dashboard"
                        persistent-hint
                        :error-messages="form.errors.icon"
                    />
                    <v-text-field
                        v-model="form.route_name"
                        label="Route name (Ziggy)"
                        :error-messages="form.errors.route_name"
                    />
                    <v-combobox
                        v-model="form.permission_name"
                        label="Permission"
                        :items="permissions"
                        :error-messages="form.errors.permission_name"
                    />
                    <v-text-field
                        v-model.number="form.sort_order"
                        label="Sort order"
                        type="number"
                        :error-messages="form.errors.sort_order"
                    />
                    <v-select
                        v-model="form.parent_id"
                        label="Parent menu"
                        :items="parentChoices"
                        clearable
                        :error-messages="form.errors.parent_id"
                    />
                    <v-switch v-model="form.is_active" label="Active" color="primary" hide-details class="mt-2" />
                </v-card-text>
                <v-card-actions>
                    <v-spacer />
                    <v-btn variant="text" @click="closeDialog">Cancel</v-btn>
                    <v-btn color="primary" :loading="form.processing" @click="submit">Save</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </AuthenticatedLayout>
</template>

<style scoped>
.permission-code {
    padding: 2px 8px;
    border-radius: 6px;
    background: rgba(var(--v-theme-primary), 0.08);
    color: rgb(var(--v-theme-primary));
}

.menu-table :deep(thead th) {
    background: rgb(var(--v-theme-surface)) !important;
    box-shadow: 0 1px 0 rgba(var(--v-border-color), var(--v-border-opacity));
}

.menu-table :deep(tbody tr:nth-child(even)) {
    background: rgba(var(--v-theme-surface-variant), 0.55);
}
</style>
