import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { InertiaProgress } from '@inertiajs/progress';
import { createRouter, createWebHistory } from 'vue-router';
import routes from './routes';

const router = createRouter({
    history: createWebHistory(),
    routes,
});

createInertiaApp({
	resolve: name => {
		const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
		return pages[`./Pages/${name}.vue`]
	},	
	setup({ el, App, props, plugin }) {
		createApp({ render: () => h(App, props) })
		.use(plugin)
		.mount(el)
	},
});

InertiaProgress.init();