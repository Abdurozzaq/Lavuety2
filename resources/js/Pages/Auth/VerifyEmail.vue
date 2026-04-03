<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: String,
});

const form = useForm({});

function submit() {
    form.post(route('verification.send'));
}
</script>

<template>
    <GuestLayout>
        <Head title="Email verification" />

        <v-card-title class="text-h5 font-weight-bold">Verify your email</v-card-title>
        <v-card-subtitle class="text-medium-emphasis">
            Thanks for joining Lavuety 2. Confirm your email to unlock your dashboard.
        </v-card-subtitle>

        <v-alert v-if="status === 'verification-link-sent'" type="success" variant="tonal" class="mb-4" density="comfortable" rounded="lg">
            A fresh link has been sent to your inbox.
        </v-alert>

        <v-form @submit.prevent="submit">
            <v-btn type="submit" color="primary" block size="large" :loading="form.processing">
                Resend verification email
            </v-btn>
        </v-form>

        <v-divider class="my-6 opacity-25" />

        <div class="text-center text-body-2">
            <Link
                :href="route('logout')"
                method="post"
                as="button"
                class="text-medium-emphasis text-decoration-none font-weight-medium"
            >
                Log out
            </Link>
        </div>
    </GuestLayout>
</template>
