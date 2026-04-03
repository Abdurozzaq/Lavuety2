import './bootstrap';
import 'vuetify/styles';
import '@mdi/font/css/materialdesignicons.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import { createVuetify } from 'vuetify';
import { VApp } from 'vuetify/components';

const appName = import.meta.env.VITE_APP_NAME || 'Lavuety 2';

const vuetify = createVuetify({
    theme: {
        defaultTheme: 'light',
        themes: {
            light: {
                dark: false,
                colors: {
                    primary: '#5B4FCF',
                    secondary: '#64748B',
                    accent: '#0D9488',
                    error: '#DC2626',
                    info: '#2563EB',
                    success: '#059669',
                    warning: '#D97706',
                    background: '#F1F5F9',
                    surface: '#FFFFFF',
                    'surface-variant': '#F8FAFC',
                    'on-surface': '#0F172A',
                    'on-surface-variant': '#64748B',
                    'on-primary': '#FFFFFF',
                },
            },
            dark: {
                dark: true,
                colors: {
                    primary: '#9485FF',
                    secondary: '#94A3B8',
                    accent: '#2DD4BF',
                    error: '#F87171',
                    info: '#60A5FA',
                    success: '#34D399',
                    warning: '#FBBF24',
                    background: '#0B0F14',
                    surface: '#141A22',
                    'surface-variant': '#1E2430',
                    'on-surface': '#E2E8F0',
                    'on-surface-variant': '#94A3B8',
                    'on-primary': '#0F172A',
                },
            },
        },
    },
    defaults: {
        VBtn: {
            rounded: 'lg',
            elevation: 0,
        },
        VCard: {
            rounded: 'lg',
            elevation: 0,
        },
        VTextField: {
            variant: 'outlined',
            density: 'comfortable',
            class: 'mb-3',
        },
        VSelect: {
            variant: 'outlined',
            density: 'comfortable',
            class: 'mb-3',
        },
        VTextarea: {
            variant: 'outlined',
            density: 'comfortable',
            class: 'mb-3',
        },
        VAutocomplete: {
            variant: 'outlined',
            density: 'comfortable',
            class: 'mb-3',
        },
        VCombobox: {
            variant: 'outlined',
            density: 'comfortable',
            class: 'mb-3',
        },
        VFileInput: {
            variant: 'outlined',
            density: 'comfortable',
            class: 'mb-3',
        },
        VSwitch: {
            class: 'mb-3',
        },
    },
});

createInertiaApp({
    title: (title) => (title ? `${title} · ${appName}` : appName),
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        return createApp({
            render: () =>
                h(VApp, null, {
                    default: () => h(App, props),
                }),
        })
            .use(plugin)
            .use(ZiggyVue)
            .use(vuetify)
            .mount(el);
    },
    progress: {
        color: '#5B4FCF',
    },
});
