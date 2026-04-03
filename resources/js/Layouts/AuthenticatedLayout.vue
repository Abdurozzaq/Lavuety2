<script setup>
import { ref, computed, onMounted, watch, useSlots } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { useDisplay, useTheme } from 'vuetify';
import NavMenuItems from '@/Components/NavMenuItems.vue';

const slots = useSlots();
const page = usePage();

/**
 * Profile entry from menu master (navMenus), only when that row exists and user can access it.
 */
function findMenuByRoute(items, routeName) {
    if (!items?.length || !routeName) {
        return null;
    }
    for (const item of items) {
        if (item.route_name === routeName) {
            return item;
        }
        if (item.children?.length) {
            const nested = findMenuByRoute(item.children, routeName);
            if (nested) {
                return nested;
            }
        }
    }
    return null;
}

const profileMenuFromMaster = computed(() =>
    findMenuByRoute(page.props.navMenus || [], 'profile.edit')
);
const theme = useTheme();
const display = useDisplay();
const drawer = ref(true);
const snackbar = ref(false);
const snackbarText = ref('');
const snackbarColor = ref('success');

onMounted(() => {
    const stored = localStorage.getItem('lavuety-theme');
    const initial = stored || page.props.auth?.user?.theme || 'light';
    theme.global.name.value = initial;
});

watch(
    () => page.props.auth?.user?.theme,
    (t) => {
        if (t) {
            theme.global.name.value = t;
            localStorage.setItem('lavuety-theme', t);
        }
    }
);

watch(
    () => page.props.flash?.success,
    (msg) => {
        if (msg) {
            snackbarText.value = msg;
            snackbarColor.value = 'success';
            snackbar.value = true;
        }
    }
);

watch(
    () => page.props.flash?.error,
    (msg) => {
        if (msg) {
            snackbarText.value = msg;
            snackbarColor.value = 'error';
            snackbar.value = true;
        }
    }
);

function toggleTheme() {
    const next = theme.global.current.value.dark ? 'light' : 'dark';
    theme.global.name.value = next;
    localStorage.setItem('lavuety-theme', next);
    if (page.props.auth?.user) {
        router.patch(route('profile.theme'), { theme: next }, {
            preserveState: true,
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <v-layout class="min-h-screen">
        <v-navigation-drawer
            v-model="drawer"
            :permanent="display.mdAndUp.value"
            :temporary="display.smAndDown.value"
            width="228"
            class="lv-shell-drawer lv-shell-drawer--compact"
            elevation="0"
        >
            <div class="lv-sidebar-shell">
                <div class="lv-sidebar-brand-wrap pa-3">
                    <div class="lv-sidebar-brand">
                        <v-avatar color="primary" size="36" rounded="md" class="lv-sidebar-brand__avatar">
                            <span class="text-caption font-weight-bold" style="color: rgb(var(--v-theme-on-primary))">L2</span>
                        </v-avatar>
                        <div class="flex-grow-1 min-w-0">
                            <div class="lv-sidebar-brand__title text-truncate">Lavuety 2</div>
                            <div class="lv-sidebar-brand__meta text-truncate">Secure finance workspace</div>
                        </div>
                    </div>
                </div>

                <div class="lv-sidebar-section px-3 pt-1 pb-2">
                    <span class="lv-sidebar-section__label">Main Navigation</span>
                </div>

                <v-list class="lv-sidebar-list px-2 pb-3 pt-0" nav density="compact">
                    <NavMenuItems :items="$page.props.navMenus" />
                </v-list>

                <div class="lv-sidebar-footer pa-3 pt-2">
                    <div class="lv-sidebar-footer__card">
                        <div class="lv-sidebar-footer__eyebrow">Session</div>
                        <div class="lv-sidebar-footer__title">Secure access enabled</div>
                        <div class="lv-sidebar-footer__meta">Enterprise-grade workspace</div>
                    </div>
                </div>
            </div>
        </v-navigation-drawer>

        <v-app-bar flat class="lv-shell-app-bar" elevation="0" height="64">
            <v-app-bar-nav-icon
                v-if="display.smAndDown.value"
                class="me-1"
                @click="drawer = !drawer"
            />
            <div class="d-flex flex-column justify-center flex-grow-1 min-w-0 ms-0 ms-md-2 gap-1 py-1 pl-6">
                <div class="text-subtitle-2 font-weight-semibold text-truncate app-bar-title">
                    <slot name="title" />
                </div>
                <div
                    v-if="slots.subtitle"
                    class="text-caption text-medium-emphasis text-truncate app-bar-subtitle"
                >
                    <slot name="subtitle" />
                </div>
            </div>
            <v-spacer />
            <v-btn icon variant="text" class="text-medium-emphasis" @click="toggleTheme">
                <v-icon>{{ theme.global.current.value.dark ? 'mdi-weather-sunny' : 'mdi-weather-night' }}</v-icon>
            </v-btn>
            <v-menu location="bottom end" content-class="user-menu-popover">
                <template #activator="{ props }">
                    <v-btn
                        v-bind="props"
                        class="ms-1 user-menu-trigger"
                        variant="text"
                        size="small"
                        rounded="lg"
                    >
                        <v-avatar size="32" class="me-1 me-sm-2">
                            <v-img v-if="$page.props.auth.user.avatar_url" :src="$page.props.auth.user.avatar_url" cover />
                            <span v-else class="text-caption font-weight-medium">{{ $page.props.auth.user.name.charAt(0) }}</span>
                        </v-avatar>
                        <span class="d-none d-sm-inline user-menu-trigger__name">{{ $page.props.auth.user.name }}</span>
                        <v-icon class="ms-1" size="18">mdi-chevron-down</v-icon>
                    </v-btn>
                </template>
                <v-list
                    class="user-menu-list py-1 px-1 rounded-lg"
                    min-width="196"
                    density="compact"
                    nav
                    tabindex="-1"
                    elevation="0"
                >
                    <Link
                        v-if="profileMenuFromMaster?.route_name"
                        :href="route(profileMenuFromMaster.route_name)"
                        class="text-decoration-none text-high-emphasis"
                    >
                        <v-list-item
                            class="user-menu-list__item"
                            :prepend-icon="profileMenuFromMaster.icon || 'mdi-account-circle-outline'"
                            :title="profileMenuFromMaster.label"
                            rounded="md"
                        />
                    </Link>
                    <v-divider v-if="profileMenuFromMaster" class="my-1 border-opacity-25" />
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="text-decoration-none w-100 text-start text-high-emphasis"
                    >
                        <v-list-item
                            class="user-menu-list__item"
                            prepend-icon="mdi-logout-variant"
                            title="Log out"
                            rounded="md"
                        />
                    </Link>
                </v-list>
            </v-menu>
        </v-app-bar>

        <v-main class="bg-background">
            <v-container fluid class="py-6 px-4 px-md-8">
                <div class="app-shell-main mx-auto" style="max-width: 1600px">
                    <slot />
                </div>
            </v-container>
        </v-main>

        <v-snackbar
            v-model="snackbar"
            :color="snackbarColor"
            location="top end"
            rounded="lg"
            timeout="4000"
            class="mt-4"
        >
            {{ snackbarText }}
        </v-snackbar>
    </v-layout>
</template>

<style scoped>
.lv-sidebar-shell {
    display: flex;
    min-height: 100%;
    flex-direction: column;
}

.lv-sidebar-brand-wrap {
    padding-bottom: 0.75rem;
}

.lv-sidebar-brand {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 0.9rem;
    border: 1px solid rgba(var(--v-theme-on-surface), 0.08);
    border-radius: 14px;
    background:
        linear-gradient(180deg, rgba(var(--v-theme-primary), 0.045), rgba(var(--v-theme-primary), 0.015)),
        rgb(var(--v-theme-surface));
}

.lv-sidebar-brand__avatar {
    box-shadow: 0 8px 20px rgba(var(--v-theme-primary), 0.18);
}

.lv-sidebar-brand__title {
    font-size: 0.875rem;
    font-weight: 600;
    letter-spacing: 0.005em;
    line-height: 1.25;
}

.lv-sidebar-brand__meta {
    margin-top: 0.2rem;
    font-size: 0.6875rem;
    font-weight: 500;
    letter-spacing: 0.01em;
    opacity: 0.66;
    line-height: 1.35;
}

.lv-sidebar-section__label {
    font-size: 0.625rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    opacity: 0.48;
}

.lv-sidebar-footer {
    margin-top: auto;
}

.lv-sidebar-footer__card {
    padding: 0.875rem 0.95rem;
    border: 1px solid rgba(var(--v-theme-on-surface), 0.08);
    border-radius: 14px;
    background: rgba(var(--v-theme-on-surface), 0.018);
}

.lv-sidebar-footer__eyebrow {
    font-size: 0.625rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    opacity: 0.46;
}

.lv-sidebar-footer__title {
    margin-top: 0.35rem;
    font-size: 0.8125rem;
    font-weight: 600;
    line-height: 1.3;
}

.lv-sidebar-footer__meta {
    margin-top: 0.2rem;
    font-size: 0.6875rem;
    line-height: 1.35;
    opacity: 0.62;
}

.app-bar-title {
    line-height: 1.3;
    letter-spacing: 0.01em;
}

.app-bar-subtitle {
    line-height: 1.35;
    font-size: 0.6875rem;
    opacity: 0.88;
}

.user-menu-trigger {
    text-transform: none;
    letter-spacing: normal;
    min-height: 40px !important;
    padding-inline: 8px 10px !important;
}

.user-menu-trigger__name {
    font-size: 0.8125rem;
    font-weight: 500;
    max-width: 140px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.user-menu-list :deep(.user-menu-list__item) {
    min-height: 34px !important;
    padding-top: 4px !important;
    padding-bottom: 4px !important;
}

.user-menu-list :deep(.user-menu-list__item .v-list-item-title) {
    font-size: 0.8125rem !important;
    font-weight: 500 !important;
    line-height: 1.25 !important;
}

.user-menu-list :deep(.user-menu-list__item .v-list-item__prepend > .v-icon) {
    font-size: 18px !important;
    opacity: 0.88;
}
</style>
