<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    roleName: String,
    displayRole: String,
    stats: Array,
    roleDistribution: Array,
    recentUsers: Array,
    overview: Object,
});

const page = usePage();
const userName = computed(() => page.props.auth?.user?.name || 'Team');

function barPct(item) {
    return `${Math.max(item?.percentage || 0, 4)}%`;
}

const now = new Date();
const greeting = computed(() => {
    const h = now.getHours();
    if (h < 12) return 'Good morning';
    if (h < 18) return 'Good afternoon';
    return 'Good evening';
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #title>Dashboard</template>
        <template #subtitle>Overview</template>

        <!-- Topbar strip -->
        <div class="db-topbar mb-5">
            <div class="db-topbar__left">
                <div class="db-topbar__greeting">{{ greeting }}, {{ userName }}</div>
                <div class="db-topbar__meta">
                    {{ overview.totalUsers }} total users &middot;
                    {{ overview.totalMenus }} menu entries &middot;
                    <span class="db-topbar__new">{{ overview.newUsersThisWeek }} new this week</span>
                </div>
            </div>
            <v-chip
                size="small"
                color="primary"
                variant="flat"
                class="font-weight-semibold db-role-chip"
            >
                {{ displayRole }}
            </v-chip>
        </div>

        <!-- KPI row -->
        <v-row dense class="mb-4">
            <v-col
                v-for="(stat, i) in stats"
                :key="i"
                cols="12" sm="6" xl="3"
            >
                <div class="kpi-card">
                    <div class="kpi-card__head">
                        <span class="kpi-card__label">{{ stat.label }}</span>
                        <v-icon size="18" color="primary" class="kpi-card__icon">{{ stat.icon }}</v-icon>
                    </div>
                    <div class="kpi-card__value">{{ stat.value }}</div>
                    <div class="kpi-card__note">{{ stat.note }}</div>
                </div>
            </v-col>
        </v-row>

        <!-- Charts + Users row -->
        <v-row dense>
            <!-- Role distribution -->
            <v-col cols="12" lg="4">
                <div class="db-panel h-100">
                    <div class="db-panel__header">
                        <div class="db-panel__title">Role Distribution</div>
                        <div class="db-panel__sub">{{ overview.totalUsers }} total</div>
                    </div>
                    <div class="db-panel__body">
                        <div
                            v-for="item in roleDistribution"
                            :key="item.label"
                            class="bar-row"
                        >
                            <div class="bar-row__meta">
                                <span class="bar-row__label">{{ item.label }}</span>
                                <span class="bar-row__count">{{ item.value }}</span>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill" :style="{ width: barPct(item) }" />
                            </div>
                        </div>
                    </div>
                </div>
            </v-col>

            <!-- Recent users -->
            <v-col cols="12" lg="8">
                <div class="db-panel h-100">
                    <div class="db-panel__header">
                        <div class="db-panel__title">Recent Registrations</div>
                        <div class="db-panel__sub">Latest {{ recentUsers.length }} accounts</div>
                    </div>

                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th class="d-none d-md-table-cell">Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th class="text-right">Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(member, i) in recentUsers"
                                :key="`${member.email}-${i}`"
                                class="user-row"
                            >
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar">{{ member.name.charAt(0) }}</div>
                                        <span class="user-name">{{ member.name }}</span>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell user-email">{{ member.email }}</td>
                                <td>
                                    <span class="badge badge--neutral">{{ member.role }}</span>
                                </td>
                                <td>
                                    <span
                                        class="badge"
                                        :class="member.verified ? 'badge--ok' : 'badge--warn'"
                                    >
                                        {{ member.verified ? 'Verified' : 'Pending' }}
                                    </span>
                                </td>
                                <td class="user-time text-right">{{ member.joined_at }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </v-col>
        </v-row>
    </AuthenticatedLayout>
</template>

<style scoped>
/* ── Topbar ── */
.db-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 1rem 1.25rem;
    border: 1px solid rgba(var(--v-theme-on-surface), 0.08);
    border-radius: 4px;
    background: rgb(var(--v-theme-surface));
}

.db-topbar__greeting {
    font-size: 1rem;
    font-weight: 700;
    letter-spacing: -0.01em;
    line-height: 1.3;
}

.db-topbar__meta {
    margin-top: 0.25rem;
    font-size: 0.75rem;
    opacity: 0.58;
    letter-spacing: 0.01em;
}

.db-topbar__new {
    color: rgb(var(--v-theme-primary));
    font-weight: 600;
    opacity: 1;
}

.db-role-chip {
    flex-shrink: 0;
    border-radius: 3px !important;
    letter-spacing: 0.04em;
    font-size: 0.6875rem !important;
}

/* ── KPI cards ── */
.kpi-card {
    padding: 1.1rem 1.25rem;
    border: 1px solid rgba(var(--v-theme-on-surface), 0.08);
    border-radius: 4px;
    background: rgb(var(--v-theme-surface));
    height: 100%;
    transition: border-color 0.15s ease;
}

.kpi-card:hover {
    border-color: rgba(var(--v-theme-primary), 0.22);
}

.kpi-card__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.6rem;
}

.kpi-card__label {
    font-size: 0.6875rem;
    font-weight: 700;
    letter-spacing: 0.09em;
    text-transform: uppercase;
    opacity: 0.52;
}

.kpi-card__icon {
    opacity: 0.6;
}

.kpi-card__value {
    font-size: 1.875rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1;
    margin-bottom: 0.5rem;
}

.kpi-card__note {
    font-size: 0.75rem;
    opacity: 0.56;
    line-height: 1.4;
}

/* ── Panel (shared wrapper) ── */
.db-panel {
    border: 1px solid rgba(var(--v-theme-on-surface), 0.08);
    border-radius: 4px;
    background: rgb(var(--v-theme-surface));
    overflow: hidden;
}

.db-panel__header {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 0.5rem;
    padding: 0.875rem 1.25rem;
    border-bottom: 1px solid rgba(var(--v-theme-on-surface), 0.07);
}

.db-panel__title {
    font-size: 0.8125rem;
    font-weight: 700;
    letter-spacing: 0.01em;
}

.db-panel__sub {
    font-size: 0.6875rem;
    opacity: 0.5;
}

.db-panel__body {
    padding: 1rem 1.25rem;
    display: flex;
    flex-direction: column;
    gap: 0.9rem;
}

/* ── Bar chart ── */
.bar-row__meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.4rem;
}

.bar-row__label {
    font-size: 0.8rem;
    font-weight: 500;
}

.bar-row__count {
    font-size: 0.75rem;
    font-weight: 600;
    opacity: 0.58;
}

.bar-track {
    height: 6px;
    border-radius: 999px;
    background: rgba(var(--v-theme-on-surface), 0.07);
    overflow: hidden;
}

.bar-fill {
    height: 100%;
    border-radius: inherit;
    background: rgb(var(--v-theme-primary));
    transition: width 0.4s ease;
}

/* ── User table ── */
.user-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.8125rem;
}

.user-table thead th {
    padding: 0.6rem 1.25rem;
    font-size: 0.625rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    opacity: 0.46;
    text-align: left;
    white-space: nowrap;
}

.user-row {
    border-top: 1px solid rgba(var(--v-theme-on-surface), 0.06);
    transition: background 0.12s ease;
}

.user-row:hover {
    background: rgba(var(--v-theme-on-surface), 0.025);
}

.user-row td {
    padding: 0.75rem 1.25rem;
    vertical-align: middle;
}

.user-cell {
    display: flex;
    align-items: center;
    gap: 0.65rem;
}

.user-avatar {
    flex-shrink: 0;
    width: 30px;
    height: 30px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(var(--v-theme-primary), 0.12);
    color: rgb(var(--v-theme-primary));
    font-size: 0.75rem;
    font-weight: 700;
}

.user-name {
    font-weight: 600;
    white-space: nowrap;
}

.user-email {
    opacity: 0.55;
    font-size: 0.75rem;
}

.user-time {
    opacity: 0.45;
    font-size: 0.75rem;
    white-space: nowrap;
}

/* ── Badges ── */
.badge {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 3px;
    font-size: 0.6875rem;
    font-weight: 600;
    letter-spacing: 0.03em;
    white-space: nowrap;
}

.badge--neutral {
    background: rgba(var(--v-theme-on-surface), 0.07);
    color: rgb(var(--v-theme-on-surface));
}

.badge--ok {
    background: rgba(76, 175, 80, 0.12);
    color: #2e7d32;
}

.badge--warn {
    background: rgba(251, 140, 0, 0.12);
    color: #e65100;
}

.v-theme--dark .badge--ok {
    color: #81c784;
}

.v-theme--dark .badge--warn {
    color: #ffb74d;
}
</style>
