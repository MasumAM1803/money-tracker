import './bootstrap';
import '../css/app.css';
import 'preline';
import 'flowbite';
import 'vue3-easy-data-table/dist/style.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy/dist/vue.m';
import Vue3EasyDataTable from 'vue3-easy-data-table';
import VueTailwindDatepicker from 'vue-tailwind-datepicker';
import VueApexCharts from "vue3-apexcharts";

const appName = window.document.getElementsByTagName('title')[0]?.innerText || 'Money Tracker';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        // return createApp({ render: () => h(App, props) })
        const VueApp = createApp({ render: () => h(App, props) });
        VueApp.component('EasyDataTable', Vue3EasyDataTable);
        VueApp.component('apexchart', VueApexCharts)
        return VueApp.use(plugin)
            .use(ZiggyVue, Ziggy)
            .use(VueTailwindDatepicker)
            .use(VueApexCharts)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
