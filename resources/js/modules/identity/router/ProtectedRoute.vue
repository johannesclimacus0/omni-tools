<script setup lang="ts">
import { useAuthStore } from '@/modules/identity/stores/auth/index';
import { getPostAuthPath, locationToPath } from '@/modules/identity/utils/navigation';
import { watchEffect } from 'vue';
import { RouterView, useRoute, useRouter } from 'vue-router';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();

watchEffect(() => {
    if (auth.isLoading) {
        return;
    }

    if (!auth.isAuthenticated) {
        void router.replace({
            path: '/login',
            state: { from: locationToPath(route) },
        });
    }
});
</script>

<template>
    <RouterView v-if="!auth.isLoading && auth.isAuthenticated" />
</template>
