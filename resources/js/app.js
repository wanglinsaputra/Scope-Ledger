import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import { createI18n } from 'vue-i18n';
import reveal from './directives/reveal';
import en from './locales/en.json';
import id from './locales/id.json';

const appName = import.meta.env.VITE_APP_NAME || 'Scope Ledger';

const messages = { en, id };

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        const i18n = createI18n({
            legacy: false,
            globalInjection: true,
            fallbackLocale: 'en',
            locale: props.initialPage.props.locale || 'en',
            messages,
        });

        const app = createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .use(i18n)
            .directive('reveal', reveal)
            .mount(el);

        document.addEventListener('inertia:success', (event) => {
            const locale = event.detail.page.props.locale;
            if (locale) i18n.global.locale.value = locale;
        });

        return app;
    },
    progress: {
        color: '#3A6B5C',
    },
});