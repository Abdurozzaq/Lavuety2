<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <v-card-title class="text-h5 font-weight-bold">Welcome back</v-card-title>
        <v-card-subtitle class="text-medium-emphasis mb-4">
            Sign in to continue to your workspace
        </v-card-subtitle>

        <v-alert v-if="status" type="success" variant="tonal" class="mb-4" density="comfortable" rounded="lg">
            {{ status }}
        </v-alert>

        <v-form @submit.prevent="submit">
            <v-text-field
                v-model="form.email"
                label="Email"
                type="email"
                autocomplete="username"
                :error-messages="form.errors.email"
            />
            <v-text-field
                v-model="form.password"
                label="Password"
                type="password"
                autocomplete="current-password"
                :error-messages="form.errors.password"
            />
            <div class="d-flex align-center justify-space-between mb-2 flex-wrap gap-2">
                <v-checkbox v-model="form.remember" label="Remember me" hide-details density="compact" color="primary" />
                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="text-caption font-weight-medium text-primary text-decoration-none"
                >
                    Forgot password?
                </Link>
            </div>
            <v-btn type="submit" color="primary" block size="large" :loading="form.processing" class="mt-2">
                Log in
            </v-btn>
        </v-form>

        <v-divider class="my-6 opacity-25" />

        <div class="text-center text-body-2">
            <span class="text-medium-emphasis">New here?</span>
            <Link :href="route('register')" class="text-primary ms-1 font-weight-semibold text-decoration-none">
                Create an account
            </Link>
        </div>
    </GuestLayout>
</template>
