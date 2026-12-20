import { defineStore } from 'pinia';
import { ref } from 'vue';
import { settingsService } from '@/modules/identity/api/SettingsService';
import type { UserPreferences } from '@/modules/identity/types/settings/preferences';

export const usePreferencesStore = defineStore('preferences', () => {
    const preferences = ref<UserPreferences | null>(null);
    const isLoading = ref(false);
    const isSaving = ref(false);

    const loadPreferences = async (signal?: AbortSignal): Promise<void> => {
        isLoading.value = true;

        try {
            preferences.value = await settingsService.fetchPreferences({
                signal,
            });
        } finally {
            isLoading.value = false;
        }
    };

    const saveTimezone = async (timezone: string): Promise<void> => {
        isSaving.value = true;

        try {
            preferences.value = await settingsService.updatePreferences({
                timezone,
            });
        } finally {
            isSaving.value = false;
        }
    };

    return {
        preferences,
        isLoading,
        isSaving,
        loadPreferences,
        saveTimezone,
    };
});
