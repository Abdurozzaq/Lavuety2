<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: String,
});

const form = useForm({
    email: '',
});

function submit() {
    form.post(route('password.email'));
}
</script>

<template>
    <GuestLayout>
        <Head title="Forgot password" />

        <v-card-title class="text-h5 font-weight-bold">Reset password</v-card-title>
        <v-card-subtitle class="text-medium-emphasis mb-4">
            Enter your email and we will send a reset link if an account exists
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
            <v-btn type="submit" color="primary" block size="large" :loading="form.processing">
                Email reset link
            </v-btn>
        </v-form>

        <v-divider class="my-6 opacity-25" />

        <div class="text-center text-body-2">
            <Link :href="route('login')" class="text-primary font-weight-semibold text-decoration-none">
                Back to log in
            </Link>
        </div>
    </GuestLayout>
</template>
