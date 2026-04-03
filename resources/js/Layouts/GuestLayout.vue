<script setup>
import { onMounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useTheme } from 'vuetify';

const page = usePage();
const theme = useTheme();

onMounted(() => {
    const stored = localStorage.getItem('lavuety-theme');
    const initial = stored || page.props.auth?.user?.theme || 'light';
    theme.global.name.value = initial;
});
</script>

<template>
    <div class="guest-auth-layout">
        <aside class="guest-auth-brand d-none d-md-flex flex-column align-center justify-center pa-8">
            <Link href="/" class="text-decoration-none d-inline-flex flex-column align-center text-center gap-4">
                <v-avatar color="primary" size="80" rounded="lg">
                    <span class="text-h4 font-weight-bold" style="color: rgb(var(--v-theme-on-primary))">L2</span>
                </v-avatar>
                <div>
                    <div class="text-h4 font-weight-bold text-primary">Lavuety 2</div>
                    <div class="text-body-1 text-medium-emphasis mt-2">Connect. Share. Grow.</div>
                </div>
            </Link>
        </aside>

        <div class="guest-auth-panel d-flex flex-column flex-grow-1">
            <div class="d-md-none text-center pt-8 pb-2 px-4">
                <Link href="/" class="text-decoration-none d-inline-flex align-center gap-3">
                    <v-avatar color="primary" size="56" rounded="lg">
                        <span class="text-h5 font-weight-bold" style="color: rgb(var(--v-theme-on-primary))">L2</span>
                    </v-avatar>
                    <div class="text-start pl-2">
                        <div class="text-h5 font-weight-bold text-primary">Lavuety 2</div>
                        <div class="text-body-2 text-medium-emphasis">Connect. Share. Grow.</div>
                    </div>
                </Link>
            </div>

            <div class="guest-auth-panel__body flex-grow-1 d-flex flex-column justify-center align-center pa-4 pb-8 pb-md-8">
                <div class="w-100 guest-card-wrap">
                    <v-card class="guest-auth-card rounded-lg" border>
                        <slot />
                    </v-card>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.guest-auth-layout {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    min-height: 100dvh;
    width: 100%;
}

@media (min-width: 960px) {
    .guest-auth-layout {
        flex-direction: row;
        align-items: stretch;
    }
}

.guest-auth-brand {
    flex: 1 1 42%;
    max-width: 100%;
    background:
        radial-gradient(ellipse 120% 80% at 50% -20%, rgba(var(--v-theme-primary), 0.14), transparent 55%),
        linear-gradient(180deg, rgb(var(--v-theme-background)) 0%, rgb(var(--v-theme-surface-variant)) 100%);
    border-right: 1px solid rgba(var(--v-border-color), var(--v-border-opacity));
}

.guest-auth-panel {
    flex: 1 1 58%;
    min-height: 0;
    background: rgb(var(--v-theme-surface));
}

@media (min-width: 960px) {
    .guest-auth-panel {
        min-height: 100vh;
        min-height: 100dvh;
    }
}

.guest-card-wrap {
    max-width: 440px;
}

.guest-auth-card {
    padding: 1.75rem 1.75rem 2rem;
}

@media (min-width: 600px) {
    .guest-auth-card {
        padding: 2.25rem 2.5rem 2.5rem;
    }
}
</style>
