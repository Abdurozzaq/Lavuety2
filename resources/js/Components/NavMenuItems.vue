<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    items: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <template v-for="item in items" :key="item.id">
        <Link
            v-if="item.route_name"
            :href="route(item.route_name)"
            class="lv-nav-link text-decoration-none d-block"
        >
            <v-list-item
                :prepend-icon="item.icon"
                :title="item.label"
                rounded="md"
                class="lv-nav-item mb-0"
                :active="route().current(item.route_name)"
                color="primary"
                active-class="lv-nav-item--active"
            />
        </Link>
        <div
            v-if="!item.route_name && item.children && item.children.length"
            class="nav-group"
        >
            <div class="nav-group__head">
                <v-icon size="16" class="nav-group__icon">{{ item.icon }}</v-icon>
                <span class="nav-group__label">{{ item.label }}</span>
            </div>
            <div class="nav-group__body">
                <NavMenuItems :items="item.children" />
            </div>
        </div>
        <div
            v-else-if="item.route_name && item.children && item.children.length"
            class="nav-group__body nav-group__body--nested"
        >
            <NavMenuItems :items="item.children" />
        </div>
    </template>
</template>

<style scoped>
.lv-nav-link :deep(.lv-nav-item) {
    min-height: 38px !important;
    padding-inline: 12px !important;
    margin-bottom: 4px;
    border: 1px solid transparent;
    border-radius: 10px !important;
    transition:
        background-color 0.15s ease,
        border-color 0.15s ease,
        color 0.15s ease,
        box-shadow 0.15s ease,
        transform 0.15s ease;
}

.lv-nav-link :deep(.lv-nav-item .v-list-item-title) {
    font-size: 0.8rem !important;
    font-weight: 500 !important;
    letter-spacing: 0.005em !important;
    line-height: 1.35 !important;
}

.lv-nav-link :deep(.lv-nav-item .v-list-item__prepend > .v-icon) {
    font-size: 17px !important;
    opacity: 0.74;
    margin-inline-end: 0 !important;
}

.lv-nav-link :deep(.lv-nav-item .v-list-item__prepend) {
    width: 20px !important;
    min-width: 20px !important;
    justify-content: center;
    margin-inline-end: 12px !important;
}

.lv-nav-link :deep(.lv-nav-item:not(.lv-nav-item--active):not(.v-list-item--active):hover) {
    background: rgba(var(--v-theme-primary), 0.045) !important;
    border-color: rgba(var(--v-theme-primary), 0.08) !important;
}

.lv-nav-link :deep(.lv-nav-item.lv-nav-item--active),
.lv-nav-link :deep(.lv-nav-item.v-list-item--active) {
    font-weight: 600 !important;
    background:
        linear-gradient(90deg, rgba(var(--v-theme-primary), 0.12), rgba(var(--v-theme-primary), 0.05)) !important;
    border-color: rgba(var(--v-theme-primary), 0.16) !important;
    box-shadow:
        inset 3px 0 0 rgb(var(--v-theme-primary)),
        0 1px 2px rgba(15, 23, 42, 0.04);
}

.lv-nav-link :deep(.lv-nav-item.lv-nav-item--active .v-list-item__prepend > .v-icon),
.lv-nav-link :deep(.lv-nav-item.v-list-item--active .v-list-item__prepend > .v-icon) {
    opacity: 1;
    color: rgb(var(--v-theme-primary));
}

.nav-group {
    margin-bottom: 14px;
}

.nav-group:last-child {
    margin-bottom: 0;
}

.nav-group__head {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0 0.75rem 0.45rem;
}

.nav-group__icon {
    opacity: 0.42;
    flex-shrink: 0;
}

.nav-group__label {
    font-size: 0.625rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    line-height: 1.2;
    opacity: 0.46;
}

.nav-group__body {
    padding-left: 0;
    border-left: 1px solid rgba(var(--v-theme-on-surface), 0.06);
}

.nav-group__body--nested {
    margin-top: 2px;
    margin-bottom: 6px;
}
</style>
