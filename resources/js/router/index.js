import { createRouter, createWebHashHistory } from 'vue-router';

import DashboardView from '../views/DashboardView.vue';
import ModuleView from '../views/ModuleView.vue';

const routes = [
    {
        path: '/',
        name: 'dashboard',
        component: DashboardView,
        meta: { title: 'داشبورد' },
    },
    {
        path: '/accounting',
        name: 'accounting',
        component: ModuleView,
        meta: { title: 'حسابداری و مالی' },
    },
    {
        path: '/payments',
        name: 'payments',
        component: ModuleView,
        meta: { title: 'دریافت و پرداخت' },
    },
    {
        path: '/sales',
        name: 'sales',
        component: ModuleView,
        meta: { title: 'فروش' },
    },
    {
        path: '/purchases',
        name: 'purchases',
        component: ModuleView,
        meta: { title: 'خرید' },
    },
    {
        path: '/inventory',
        name: 'inventory',
        component: ModuleView,
        meta: { title: 'انبار و کالا' },
    },
    {
        path: '/contacts',
        name: 'contacts',
        component: ModuleView,
        meta: { title: 'اشخاص' },
    },
    {
        path: '/reports',
        name: 'reports',
        component: ModuleView,
        meta: { title: 'گزارش‌ها' },
    },
    {
        path: '/settings',
        name: 'settings',
        component: ModuleView,
        meta: { title: 'تنظیمات' },
    },
];

const router = createRouter({
    history: createWebHashHistory(),
    routes,
});

export default router;
