import App from '@/app/App.vue';
import { router } from '@/app/router/index';
import { createPinia } from 'pinia';
import { createApp } from 'vue';
import { configureEcho } from '@laravel/echo-vue';

configureEcho({
    broadcaster: 'reverb',
});

createApp(App).use(createPinia()).use(router).mount('#app');
