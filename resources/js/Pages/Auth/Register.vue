<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <v-card-title class="text-h5 font-weight-bold">Create your account</v-card-title>
        <v-card-subtitle class="text-medium-emphasis">
            Join Lavuety 2 — you will verify your email after signing up
        </v-card-subtitle>

        <v-form @submit.prevent="submit" class="mt-4">
            <v-text-field
                v-model="form.name"
                label="Name"
                autocomplete="name"
                :error-messages="form.errors.name"
            />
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
                Register
            </v-btn>
        </v-form>

        <v-divider class="my-6 opacity-25" />

        <div class="text-center text-body-2">
            <span class="text-medium-emphasis">Already registered?</span>
            <Link :href="route('login')" class="text-primary ms-1 font-weight-semibold text-decoration-none">
                Log in
            </Link>
        </div>
    </GuestLayout>
</template>
