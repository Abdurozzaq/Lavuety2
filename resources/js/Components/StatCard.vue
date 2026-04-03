<script setup>
defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], required: true },
    trend: { type: String, default: '' },
    icon: { type: String, required: true },
});
</script>

<template>
    <v-card class="stat-card pa-6 h-100" border>
        <div class="d-flex justify-space-between align-start gap-3">
            <div class="min-w-0">
                <div class="text-caption text-medium-emphasis text-uppercase letter-spacing-05">{{ label }}</div>
                <div class="text-h5 font-weight-bold mt-2">{{ value }}</div>
                <v-chip
                    v-if="trend"
                    size="small"
                    class="mt-3"
                    variant="tonal"
                    color="primary"
                >
                    {{ trend }}
                </v-chip>
            </div>
            <v-avatar :icon="icon" color="primary" variant="tonal" size="52" rounded="lg" />
        </div>
    </v-card>
</template>

<style scoped>
.letter-spacing-05 {
    letter-spacing: 0.05em;
}
</style>
