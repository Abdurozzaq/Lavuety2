<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    users: Array,
    roleOptions: Array,
});

const dialogRoles = ref(false);
const dialogProfile = ref(false);
const dialogPassword = ref(false);
const editingUser = ref(null);

const showPassword = ref(false);
const showPasswordConfirm = ref(false);

const rolesForm = useForm({
    roles: [],
});

const profileForm = useForm({
    name: '',
    email: '',
});

const passwordForm = useForm({
    password: '',
    password_confirmation: '',
});

function openRoles(user) {
    closeAllDialogs();
    editingUser.value = user;
    rolesForm.roles = [...(user.roles || [])];
    rolesForm.clearErrors();
    dialogRoles.value = true;
}

function openProfile(user) {
    closeAllDialogs();
    editingUser.value = user;
    profileForm.name = user.name;
    profileForm.email = user.email;
    profileForm.clearErrors();
    dialogProfile.value = true;
}

function openPassword(user) {
    closeAllDialogs();
    editingUser.value = user;
    passwordForm.reset();
    passwordForm.clearErrors();
    showPassword.value = false;
    showPasswordConfirm.value = false;
    dialogPassword.value = true;
}

function closeAllDialogs() {
    dialogRoles.value = false;
    dialogProfile.value = false;
    dialogPassword.value = false;
    editingUser.value = null;
}

function submitRoles() {
    if (!editingUser.value) {
        return;
    }
    rolesForm.patch(route('users.updateRoles', editingUser.value.id), {
        preserveScroll: true,
        onSuccess: closeAllDialogs,
    });
}

function submitProfile() {
    if (!editingUser.value) {
        return;
    }
    profileForm.patch(route('users.update', editingUser.value.id), {
        preserveScroll: true,
        onSuccess: closeAllDialogs,
    });
}

function submitPassword() {
    if (!editingUser.value) {
        return;
    }
    passwordForm.patch(route('users.updatePassword', editingUser.value.id), {
        preserveScroll: true,
        onSuccess: closeAllDialogs,
    });
}

const roleItems = () =>
    (props.roleOptions || []).map((r) => ({
        title: r.name,
        value: r.name,
    }));
</script>

<template>
    <Head title="Manajemen pengguna" />

    <AuthenticatedLayout>
        <template #title>Manajemen pengguna</template>
        <template #subtitle>Profil, kata sandi, dan peran untuk setiap pengguna</template>

        <v-card class="rounded-lg overflow-hidden" border>
            <v-toolbar density="comfortable" color="surface" class="border-b px-6 py-5 px-sm-8">
                <div class="d-flex flex-column gap-1 flex-grow-1 min-w-0">
                    <span class="text-subtitle-1 font-weight-bold">Pengguna</span>
                    <span class="text-body-2 text-medium-emphasis">
                        Peran mengatur izin menu dan fitur sesuai yang didefinisikan di master peran.
                    </span>
                </div>
            </v-toolbar>

            <div v-if="!users?.length" class="pa-12 text-center">
                <v-avatar color="primary" variant="tonal" size="64" rounded="lg" class="mb-4">
                    <v-icon size="32">mdi-account-outline</v-icon>
                </v-avatar>
                <div class="text-h6 font-weight-bold mb-2">Belum ada pengguna</div>
            </div>

            <v-table v-else class="users-table" hover fixed-header height="520">
                <thead>
                    <tr>
                        <th class="text-start font-weight-semibold">Nama</th>
                        <th class="text-start font-weight-semibold">Email</th>
                        <th class="text-start font-weight-semibold">Peran</th>
                        <th class="text-end font-weight-semibold" width="168">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="u in users" :key="u.id">
                        <td class="font-weight-medium">{{ u.name }}</td>
                        <td class="text-medium-emphasis">{{ u.email }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <v-chip
                                    v-for="r in u.roles"
                                    :key="r"
                                    size="small"
                                    color="primary"
                                    variant="tonal"
                                >
                                    {{ r }}
                                </v-chip>
                                <span v-if="!u.roles?.length" class="text-medium-emphasis text-caption">—</span>
                            </div>
                        </td>
                        <td class="text-end text-no-wrap">
                            <v-tooltip text="Edit profil" location="top">
                                <template #activator="{ props: tip }">
                                    <v-btn
                                        v-bind="tip"
                                        icon
                                        size="small"
                                        variant="text"
                                        color="primary"
                                        @click="openProfile(u)"
                                    >
                                        <v-icon>mdi-card-account-details-outline</v-icon>
                                    </v-btn>
                                </template>
                            </v-tooltip>
                            <v-tooltip text="Setel kata sandi" location="top">
                                <template #activator="{ props: tip }">
                                    <v-btn
                                        v-bind="tip"
                                        icon
                                        size="small"
                                        variant="text"
                                        color="primary"
                                        @click="openPassword(u)"
                                    >
                                        <v-icon>mdi-key-variant</v-icon>
                                    </v-btn>
                                </template>
                            </v-tooltip>
                            <v-tooltip text="Atur peran" location="top">
                                <template #activator="{ props: tip }">
                                    <v-btn
                                        v-bind="tip"
                                        icon
                                        size="small"
                                        variant="text"
                                        color="primary"
                                        @click="openRoles(u)"
                                    >
                                        <v-icon>mdi-shield-account-outline</v-icon>
                                    </v-btn>
                                </template>
                            </v-tooltip>
                        </td>
                    </tr>
                </tbody>
            </v-table>
        </v-card>

        <v-dialog v-model="dialogRoles" max-width="520" scrollable>
            <v-card rounded="lg" border>
                <v-card-title class="text-h6 font-weight-bold">Atur peran</v-card-title>
                <v-card-text v-if="editingUser">
                    <div class="text-body-2 text-medium-emphasis mb-4">
                        {{ editingUser.name }}
                        <span class="text-caption d-block">{{ editingUser.email }}</span>
                    </div>
                    <v-select
                        v-model="rolesForm.roles"
                        label="Peran"
                        :items="roleItems()"
                        multiple
                        chips
                        closable-chips
                        :error-messages="rolesForm.errors.roles"
                    />
                </v-card-text>
                <v-card-actions>
                    <v-spacer />
                    <v-btn variant="text" @click="closeAllDialogs">Batal</v-btn>
                    <v-btn color="primary" :loading="rolesForm.processing" @click="submitRoles">Simpan</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>

        <v-dialog v-model="dialogProfile" max-width="520" scrollable>
            <v-card rounded="lg" border>
                <v-card-title class="text-h6 font-weight-bold">Edit profil</v-card-title>
                <v-card-text>
                    <v-text-field
                        v-model="profileForm.name"
                        label="Nama"
                        autocomplete="name"
                        :error-messages="profileForm.errors.name"
                    />
                    <v-text-field
                        v-model="profileForm.email"
                        label="Email"
                        type="email"
                        autocomplete="email"
                        class="mt-2"
                        :error-messages="profileForm.errors.email"
                    />
                    <p class="text-caption text-medium-emphasis mt-2 mb-0">
                        Jika email diubah, status verifikasi email akan direset.
                    </p>
                </v-card-text>
                <v-card-actions>
                    <v-spacer />
                    <v-btn variant="text" @click="closeAllDialogs">Batal</v-btn>
                    <v-btn color="primary" :loading="profileForm.processing" @click="submitProfile">Simpan</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>

        <v-dialog v-model="dialogPassword" max-width="520" scrollable>
            <v-card rounded="lg" border>
                <v-card-title class="text-h6 font-weight-bold">Setel kata sandi</v-card-title>
                <v-card-text v-if="editingUser">
                    <p class="text-body-2 text-medium-emphasis mb-4">
                        Paksa kata sandi baru untuk <strong>{{ editingUser.name }}</strong> ({{ editingUser.email }}).
                        Pengguna harus masuk dengan kata sandi ini berikutnya.
                    </p>
                    <v-text-field
                        v-model="passwordForm.password"
                        label="Kata sandi baru"
                        :type="showPassword ? 'text' : 'password'"
                        autocomplete="new-password"
                        :append-inner-icon="showPassword ? 'mdi-eye-off' : 'mdi-eye'"
                        @click:append-inner="showPassword = !showPassword"
                        :error-messages="passwordForm.errors.password"
                    />
                    <v-text-field
                        v-model="passwordForm.password_confirmation"
                        label="Konfirmasi kata sandi"
                        :type="showPasswordConfirm ? 'text' : 'password'"
                        autocomplete="new-password"
                        class="mt-2"
                        :append-inner-icon="showPasswordConfirm ? 'mdi-eye-off' : 'mdi-eye'"
                        @click:append-inner="showPasswordConfirm = !showPasswordConfirm"
                        :error-messages="passwordForm.errors.password_confirmation"
                    />
                </v-card-text>
                <v-card-actions>
                    <v-spacer />
                    <v-btn variant="text" @click="closeAllDialogs">Batal</v-btn>
                    <v-btn color="primary" :loading="passwordForm.processing" @click="submitPassword">Simpan</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </AuthenticatedLayout>
</template>

<style scoped>
.users-table :deep(thead th) {
    background: rgb(var(--v-theme-surface)) !important;
    box-shadow: 0 1px 0 rgba(var(--v-border-color), var(--v-border-opacity));
}

.users-table :deep(tbody tr:nth-child(even)) {
    background: rgba(var(--v-theme-surface-variant), 0.55);
}
</style>
