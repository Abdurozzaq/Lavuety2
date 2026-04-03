<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
});

function submit() {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset(),
    });
}
</script>

<template>
    <GuestLayout>
        <Head title="Confirm password" />

        <v-card-title class="text-h5 font-weight-bold">Confirm access</v-card-title>
        <v-card-subtitle class="text-medium-emphasis">
            Enter your password to continue to this sensitive action
        </v-card-subtitle>

        <v-form @submit.prevent="submit">
            <v-text-field
                v-model="form.password"
                label="Password"
                type="password"
                autocomplete="current-password"
                :error-messages="form.errors.password"
            />
            <v-btn type="submit" color="primary" block size="large" class="mt-2" :loading="form.processing">
                Confirm
            </v-btn>
        </v-form>
    </GuestLayout>
</template>
