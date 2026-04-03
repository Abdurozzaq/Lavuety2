<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});

const page = usePage();
const user = page.props.auth.user;

const profileForm = useForm({
    name: user.name,
    email: user.email,
    theme: user.theme || 'light',
    avatar: null,
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const deleteForm = useForm({
    password: '',
});

const deleteOpen = ref(false);

function submitProfile() {
    profileForm
        .transform((data) => ({ ...data, _method: 'patch' }))
        .post(route('profile.update'), {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => profileForm.reset('avatar'),
        });
}

function submitPassword() {
    passwordForm.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
    });
}

function submitDelete() {
    deleteForm.delete(route('profile.destroy'), {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Profile" />

    <AuthenticatedLayout>
        <template #title>Profile &amp; settings</template>
        <template #subtitle>Account, security, and access</template>

        <v-row>
            <v-col cols="12" lg="7">
                <v-card class="pa-8 mb-6" border rounded="lg">
                    <div class="text-overline text-medium-emphasis font-weight-medium mb-1">Account</div>
                    <div class="text-h6 font-weight-bold mb-4">Profile</div>
                    <v-alert
                        v-if="status === 'verification-link-sent'"
                        type="info"
                        variant="tonal"
                        class="mb-4"
                        density="comfortable"
                        rounded="lg"
                    >
                        Verification link sent.
                    </v-alert>
                    <v-form @submit.prevent="submitProfile">
                        <div class="d-flex align-center gap-4 mb-4 flex-wrap">
                            <v-avatar size="80" rounded="lg" color="primary" variant="tonal">
                                <v-img v-if="user.avatar_url" :src="user.avatar_url" cover />
                                <span v-else class="text-h5 font-weight-bold">{{ user.name.charAt(0) }}</span>
                            </v-avatar>
                            <v-file-input
                                v-model="profileForm.avatar"
                                label="Avatar"
                                prepend-icon="mdi-camera-outline"
                                hide-details="auto"
                                accept="image/*"
                                class="flex-grow-1 pl-4"
                                style="min-width: 200px"
                                :error-messages="profileForm.errors.avatar"
                            />
                        </div>
                        <br />
                        <v-text-field
                            v-model="profileForm.name"
                            label="Name"
                            :error-messages="profileForm.errors.name"
                        />
                        <v-text-field
                            v-model="profileForm.email"
                            label="Email"
                            type="email"
                            :error-messages="profileForm.errors.email"
                        />
                        <v-select
                            v-model="profileForm.theme"
                            label="Theme preference"
                            :items="[
                                { title: 'Light', value: 'light' },
                                { title: 'Dark', value: 'dark' },
                            ]"
                            class="mb-2"
                        />
                        <div v-if="mustVerifyEmail && user.email_verified_at === null" class="text-caption text-warning mb-4">
                            Email unverified.
                            <Link
                                :href="route('verification.send')"
                                method="post"
                                as="button"
                                class="text-primary font-weight-medium text-decoration-none"
                            >
                                Resend link
                            </Link>
                        </div>
                        <v-btn type="submit" color="primary" :loading="profileForm.processing">
                            Save profile
                        </v-btn>
                    </v-form>
                </v-card>

                <v-card class="pa-8" border rounded="lg">
                    <div class="text-overline text-medium-emphasis font-weight-medium mb-1">Security</div>
                    <div class="text-h6 font-weight-bold mb-4">Update password</div>
                    <v-form @submit.prevent="submitPassword">
                        <v-text-field
                            v-model="passwordForm.current_password"
                            label="Current password"
                            type="password"
                            autocomplete="current-password"
                            :error-messages="passwordForm.errors.current_password"
                        />
                        <v-text-field
                            v-model="passwordForm.password"
                            label="New password"
                            type="password"
                            autocomplete="new-password"
                            :error-messages="passwordForm.errors.password"
                        />
                        <v-text-field
                            v-model="passwordForm.password_confirmation"
                            label="Confirm password"
                            type="password"
                            autocomplete="new-password"
                        />
                        <v-btn type="submit" color="primary" variant="tonal" :loading="passwordForm.processing">
                            Update password
                        </v-btn>
                    </v-form>
                </v-card>
            </v-col>

            <v-col cols="12" lg="5">
                <v-card class="pa-8 rounded-lg border-error" variant="outlined" elevation="0">
                    <div class="text-overline text-error font-weight-medium mb-1">Irreversible</div>
                    <div class="text-h6 font-weight-bold mb-2 text-error">Danger zone</div>
                    <p class="text-body-2 text-medium-emphasis mb-4">
                        Permanently delete your Lavuety 2 account and data from this demo app.
                    </p>
                    <v-btn color="error" variant="tonal" @click="deleteOpen = true">
                        Delete account
                    </v-btn>
                </v-card>

                <v-card class="pa-8 mt-6" border rounded="lg">
                    <div class="text-overline text-medium-emphasis font-weight-medium mb-1">Authorization</div>
                    <div class="text-h6 font-weight-bold mb-3">Access</div>
                    <div class="text-body-2">
                        <span class="text-medium-emphasis">Roles:</span>
                        {{ (user.roles || []).join(', ') || '—' }}
                    </div>
                    <div class="text-caption text-medium-emphasis mt-3">
                        Effective permissions: {{ user.permissions?.length ?? 0 }} (roles + direct grants)
                    </div>
                </v-card>
            </v-col>
        </v-row>

        <v-dialog v-model="deleteOpen" max-width="420">
            <v-card rounded="lg" border>
                <v-card-title class="text-h6 font-weight-bold">Delete account?</v-card-title>
                <v-card-text>
                    <p class="text-body-2 text-medium-emphasis mb-4">
                        This cannot be undone. Enter your password to confirm.
                    </p>
                    <v-text-field
                        v-model="deleteForm.password"
                        label="Password"
                        type="password"
                        :error-messages="deleteForm.errors.password"
                    />
                </v-card-text>
                <v-card-actions>
                    <v-spacer />
                    <v-btn variant="text" @click="deleteOpen = false">Cancel</v-btn>
                    <v-btn color="error" :loading="deleteForm.processing" @click="submitDelete">Delete</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </AuthenticatedLayout>
</template>
