import './bootstrap';
import '../css/app.css';
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createPinia } from 'pinia';
// import { ZiggyVue } from '../../vendor/tightenco/ziggy/dist/vue.m'; // Si tu utilises Ziggy pour les routes
import { ZiggyVue } from 'ziggy-js';
const appName = import.meta.env.VITE_APP_NAME || 'Digitweb';
const pinia = createPinia();

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(pinia) // Activation du store
            .use(ZiggyVue)
            .mount(el);
    },
    progress: {
        color: '#0ea5e9', // Lagon Bleu (notre couleur primaire)
        showSpinner: true,
    },
});