import GuestRoute from '@/modules/identity/router/GuestRoute.vue';
import ProtectedRoute from '@/modules/identity/router/ProtectedRoute.vue';
import type { RouteRecordRaw } from 'vue-router';

export const authRoutes: RouteRecordRaw[] = [
    {
        path: '',
        component: GuestRoute,
        children: [
            {
                path: 'login',
                name: 'login',
                component: () => import('@/modules/identity/pages/auth/LoginPage.vue'),
            },
            {
                path: 'register',
                name: 'register',
                component: () => import('@/modules/identity/pages/auth/RegisterPage.vue'),
            },
            {
                path: 'forgot-password',
                name: 'forgot-password',
                component: () => import('@/modules/identity/pages/auth/ForgotPasswordPage.vue'),
            },
            {
                path: 'reset-password/:token',
                name: 'reset-password',
                component: () => import('@/modules/identity/pages/auth/ResetPasswordPage.vue'),
            },
            {
                path: 'two-factor-challenge',
                name: 'two-factor-challenge',
                component: () => import('@/modules/identity/pages/auth/TwoFactorChallengePage.vue'),
            },
        ],
    },
    {
        path: '',
        component: ProtectedRoute,
        children: [
            {
                path: 'verify-email',
                name: 'verify-email',
                component: () => import('@/modules/identity/pages/auth/VerifyEmailPage.vue'),
            },
            {
                path: 'confirm-password',
                name: 'confirm-password',
                component: () => import('@/modules/identity/pages/auth/ConfirmPasswordPage.vue'),
            },
        ],
    },
];

export const settingsRoutes: RouteRecordRaw[] = [
    { path: 'settings', redirect: '/settings/profile' },
    {
        path: 'settings/profile',
        name: 'settings.profile',
        component: () => import('@/modules/identity/pages/settings/ProfileSettingsPage.vue'),
    },
    {
        path: 'settings/security',
        name: 'settings.security',
        component: () => import('@/modules/identity/pages/settings/SecuritySettingsPage.vue'),
    },
    {
        path: 'settings/preferences',
        name: 'settings.preferences',
        component: () => import('@/modules/identity/pages/settings/PreferencesSettingsPage.vue'),
    },
    { path: 'settings/password', redirect: '/settings/security' },
    { path: 'settings/two-factor', redirect: '/settings/security' },
];
