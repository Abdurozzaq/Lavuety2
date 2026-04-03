<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    email: String,
    token: String,
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <GuestLayout>
        <Head title="Reset password" />

        <v-card-title class="text-h5 font-weight-bold">Choose a new password</v-card-title>
        <v-card-subtitle class="text-medium-emphasis">
            Use a strong password you have not used elsewhere
        </v-card-subtitle>

        <v-form @submit.prevent="submit">
            <v-text-field
                v-model="form.email"
                label="Email"
                type="email"
                :error-messages="form.errors.email"
            />
            <v-text-field
                v-model="form.password"
                label="New password"
                type="password"
                autocomplete="new-password"
                :error-messages="form.errors.password"
            />
            <v-text-field
                v-model="form.password_confirmation"
                label="Confirm password"
                type="password"
                autocomplete="new-password"
            />
            <v-btn type="submit" color="primary" block size="large" class="mt-2" :loading="form.processing">
                Reset password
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
