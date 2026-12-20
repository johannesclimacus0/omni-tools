import { authRoutes, settingsRoutes, VerifiedRoute } from '@/modules/identity';
import AppShell from '@/app/layouts/AppShell.vue';
import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
    {
        path: '/',
        component: AppShell,
        children: [
            { path: '', redirect: '/login' },
            ...authRoutes,
            {
                path: '',
                component: VerifiedRoute,
                children: [
                    {
                        path: 'dashboard',
                        name: 'dashboard',
                        component: () => import('@/app/pages/DashboardPage.vue'),
                    },
                    ...settingsRoutes,
                ],
            },
            {
                path: ':pathMatch(.*)*',
                name: 'not-found',
                component: () => import('@/app/pages/NotFoundPage.vue'),
            },
        ],
    },
];

export const router = createRouter({
    history: createWebHistory(),
    routes: routes,
});
