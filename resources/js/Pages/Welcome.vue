<script setup>
import { Head, router } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String,
    appName: { type: String, default: 'Lavuety 2' },
    appTagline: { type: String, default: 'Enterprise Starter Kit' },
});
</script>

<template>
    <Head title="Welcome" />

    <div class="welcome-hero fill-height">
        <v-container class="py-12 py-md-16" fluid>
            <v-row justify="center">
                <v-col cols="12" lg="10" xl="9">
                    <div class="text-center mb-12 mb-md-16">
                        <v-avatar color="primary" size="88" rounded="lg" class="mb-6 welcome-hero-avatar">
                            <span class="text-h4 font-weight-bold" style="color: rgb(var(--v-theme-on-primary))">L2</span>
                        </v-avatar>
                        <h1 class="text-h3 text-md-h2 font-weight-bold text-primary mb-4">
                            {{ appName }}
                        </h1>
                        <p class="text-h6 text-md-h5 text-medium-emphasis font-weight-regular mx-auto welcome-lead">
                            {{ appTagline }}
                        </p>
                        <div class="d-flex flex-wrap justify-center gap-3 mt-10">
                            <v-btn
                                v-if="canLogin"
                                :href="route('login')"
                                color="primary"
                                size="large"
                                prepend-icon="mdi-login"
                                @click.prevent="router.visit(route('login'))"
                                class="mr-2"
                            >
                                Log in
                            </v-btn>
                            <v-btn
                                v-if="canRegister"
                                :href="route('register')"
                                variant="tonal"
                                color="primary"
                                size="large"
                                prepend-icon="mdi-account-plus"
                                @click.prevent="router.visit(route('register'))"
                            >
                                Join
                            </v-btn>
                        </div>
                    </div>

                    <v-row>
                        <v-col cols="12" md="4">
                            <v-card class="feature-tile pa-6 h-100" elevation="1" border>
                                <div class="feature-icon-wrap mb-4">
                                    <v-icon color="primary" size="32">mdi-shield-account-outline</v-icon>
                                </div>
                                <h3 class="text-h6 font-weight-bold mb-3">Roles &amp; permissions</h3>
                                <p class="text-body-2 text-medium-emphasis mb-0">
                                    Spatie-powered RBAC with per-menu access and optional user-level overrides.
                                </p>
                            </v-card>
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-card class="feature-tile pa-6 h-100" elevation="1" border>
                                <div class="feature-icon-wrap mb-4">
                                    <v-icon color="primary" size="32">mdi-menu-open</v-icon>
                                </div>
                                <h3 class="text-h6 font-weight-bold mb-3">Menu master</h3>
                                <p class="text-body-2 text-medium-emphasis mb-0">
                                    Navigation is driven from the database and filtered by what you can access.
                                </p>
                            </v-card>
                        </v-col>
                        <v-col cols="12" md="4">
                            <v-card class="feature-tile pa-6 h-100" elevation="1" border>
                                <div class="feature-icon-wrap mb-4">
                                    <v-icon color="primary" size="32">mdi-theme-light-dark</v-icon>
                                </div>
                                <h3 class="text-h6 font-weight-bold mb-3">Light &amp; dark</h3>
                                <p class="text-body-2 text-medium-emphasis mb-0">
                                    Vuetify theming tuned for a calm, product-style interface.
                                </p>
                            </v-card>
                        </v-col>
                    </v-row>

                    <p class="text-center text-caption text-medium-emphasis mt-14 mb-0">
                        Laravel {{ laravelVersion }} · PHP {{ phpVersion }}
                    </p>
                </v-col>
            </v-row>
        </v-container>
    </div>
</template>

<style scoped>
.welcome-hero {
    min-height: 100vh;
    background:
        radial-gradient(ellipse 100% 60% at 50% 0%, rgba(var(--v-theme-primary), 0.08), transparent 50%),
        linear-gradient(180deg, rgb(var(--v-theme-background)) 0%, rgb(var(--v-theme-surface)) 100%);
}

.welcome-lead {
    max-width: 36rem;
}

.feature-tile {
    transition: box-shadow 0.2s ease, transform 0.2s ease;
}

.feature-tile:hover {
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08) !important;
}

.feature-icon-wrap {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(var(--v-theme-primary), 0.1);
}
</style>
