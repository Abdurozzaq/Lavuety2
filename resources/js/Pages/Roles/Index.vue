<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    roles: Array,
    permissions: Array,
});

const dialog = ref(false);
const editingId = ref(null);

const form = useForm({
    name: '',
    permissions: [],
});

const permissionItems = computed(() =>
    (props.permissions || []).map((p) => ({
        title: p,
        value: p,
    }))
);

function openCreate() {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    form.permissions = [];
    dialog.value = true;
}

function openEdit(row) {
    editingId.value = row.id;
    form.name = row.name;
    form.permissions = [...(row.permissions || [])];
    form.clearErrors();
    dialog.value = true;
}

function closeDialog() {
    dialog.value = false;
}

function submit() {
    if (editingId.value) {
        form.put(route('roles.update', editingId.value), {
            preserveScroll: true,
            onSuccess: closeDialog,
        });
    } else {
        form.post(route('roles.store'), {
            preserveScroll: true,
            onSuccess: closeDialog,
        });
    }
}

function destroy(id) {
    if (confirm('Hapus peran ini?')) {
        router.delete(route('roles.destroy', id), { preserveScroll: true });
    }
}

const isSuperAdminRow = (name) => name === 'super_admin';
</script>

<template>
    <Head title="Peran" />

    <AuthenticatedLayout>
        <template #title>Peran</template>
        <template #subtitle>Buat peran dan tetapkan izin; pengguna ditugaskan di manajemen pengguna</template>

        <v-card class="rounded-lg overflow-hidden" border>
            <v-toolbar density="comfortable" color="surface" class="border-b px-6 py-5 px-sm-8">
                <div class="d-flex flex-column gap-1 flex-grow-1 min-w-0">
                    <span class="text-subtitle-1 font-weight-bold">Daftar peran</span>
                    <span class="text-body-2 text-medium-emphasis">
                        Nama peran menggunakan huruf kecil, angka, dan garis bawah (snake_case).
                    </span>
                </div>
                <v-spacer />
                <v-btn color="primary" prepend-icon="mdi-plus" class="align-self-center ms-2" @click="openCreate">
                    Peran baru
                </v-btn>
            </v-toolbar>

            <div v-if="!roles?.length" class="pa-12 text-center">
                <v-avatar color="primary" variant="tonal" size="64" rounded="lg" class="mb-4">
                    <v-icon size="32">mdi-shield-outline</v-icon>
                </v-avatar>
                <div class="text-h6 font-weight-bold mb-2">Belum ada peran</div>
                <v-btn color="primary" prepend-icon="mdi-plus" @click="openCreate">Peran baru</v-btn>
            </div>

            <v-table v-else class="roles-table" hover fixed-header height="520">
                <thead>
                    <tr>
                        <th class="text-start font-weight-semibold">Nama</th>
                        <th class="text-end font-weight-semibold">Pengguna</th>
                        <th class="text-start font-weight-semibold">Izin</th>
                        <th class="text-end font-weight-semibold" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in roles" :key="row.id">
                        <td class="font-weight-medium">{{ row.name }}</td>
                        <td class="text-end">{{ row.users_count }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 py-1">
                                <v-chip
                                    v-for="p in row.permissions.slice(0, 4)"
                                    :key="p"
                                    size="x-small"
                                    variant="tonal"
                                >
                                    {{ p }}
                                </v-chip>
                                <v-chip
                                    v-if="row.permissions.length > 4"
                                    size="x-small"
                                    variant="outlined"
                                >
                                    +{{ row.permissions.length - 4 }}
                                </v-chip>
                                <span v-if="!row.permissions?.length" class="text-medium-emphasis text-caption">—</span>
                            </div>
                        </td>
                        <td class="text-end text-no-wrap">
                            <v-btn icon size="small" variant="text" color="primary" @click="openEdit(row)">
                                <v-icon>mdi-pencil-outline</v-icon>
                            </v-btn>
                            <v-btn
                                icon
                                size="small"
                                variant="text"
                                color="error"
                                :disabled="isSuperAdminRow(row.name) || row.users_count > 0"
                                @click="destroy(row.id)"
                            >
                                <v-icon>mdi-delete-outline</v-icon>
                            </v-btn>
                        </td>
                    </tr>
                </tbody>
            </v-table>
        </v-card>

        <v-dialog v-model="dialog" max-width="640" scrollable>
            <v-card rounded="lg" border>
                <v-card-title class="text-h6 font-weight-bold">
                    {{ editingId ? 'Edit peran' : 'Peran baru' }}
                </v-card-title>
                <v-card-text>
                    <v-text-field
                        v-model="form.name"
                        label="Nama peran"
                        hint="contoh: content_editor"
                        persistent-hint
                        :disabled="editingId && form.name === 'super_admin'"
                        :error-messages="form.errors.name"
                    />
                    <v-select
                        v-model="form.permissions"
                        class="mt-4"
                        label="Izin"
                        :items="permissionItems"
                        multiple
                        chips
                        closable-chips
                        :error-messages="form.errors.permissions"
                    />
                </v-card-text>
                <v-card-actions>
                    <v-spacer />
                    <v-btn variant="text" @click="closeDialog">Batal</v-btn>
                    <v-btn color="primary" :loading="form.processing" @click="submit">Simpan</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </AuthenticatedLayout>
</template>

<style scoped>
.roles-table :deep(thead th) {
    background: rgb(var(--v-theme-surface)) !important;
    box-shadow: 0 1px 0 rgba(var(--v-border-color), var(--v-border-opacity));
}

.roles-table :deep(tbody tr:nth-child(even)) {
    background: rgba(var(--v-theme-surface-variant), 0.55);
}
</style>
