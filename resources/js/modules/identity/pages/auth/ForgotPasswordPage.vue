<script setup lang="ts">
import { onMounted } from 'vue';
import { useForm } from '@/shared/composables/useForm';
import { authService } from '@/modules/identity/api/AuthService';

const form = useForm({
    email: '',
});

async function onSubmit(): Promise<void> {
    try {
        await form.submit(async (data) => {
            return await authService.requestPasswordReset(data.email);
        });
    } catch {
        // Errors are mapped onto the form.
    }
}

onMounted(() => {
    document.title = 'Forgot password';
});
import AuthPageLayout from '@/modules/identity/layouts/AuthPageLayout.vue';
import ForgotPasswordForm from '@/modules/identity/components/auth/ForgotPasswordForm.vue';
</script>

<template>
    <AuthPageLayout
        title="Forgot password"
        description="Enter your email to receive a password reset link"
    >
        <ForgotPasswordForm :form="form" @submit="onSubmit" />
    </AuthPageLayout>
</template>
