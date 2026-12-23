import './bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import App from './App.vue';
import router from './router';

const vueRoot = document.getElementById('vue-app');

if (vueRoot) {
    const app = createApp(App);

    app.use(createPinia());
    app.use(router);

    router.afterEach((to) => {
        document.querySelectorAll('.sidebar-link').forEach((link) => {
            const target = link.getAttribute('href');
            link.classList.toggle('active', target === `#${to.path}`);
        });
    });

    app.mount(vueRoot);
}
